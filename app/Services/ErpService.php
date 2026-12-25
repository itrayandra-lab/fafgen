<?php
namespace App\Services;

use App\Models\User\EmployeeProfile;
use App\Models\User\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ErpService
{
    private string $baseUrl;
    private string $apiKey;
    private string $employeeCheckKey;
    private bool $enabled;
    private int $timeout;

    public function __construct()
    {
        $this->enabled          = config('erp.enabled', false);
        $this->baseUrl         = rtrim(config('erp.base_url', ''), '/');
        $this->apiKey          = config('erp.api_key', '');
        $this->employeeCheckKey = config('erp.employee_check_key', '');
        $this->timeout         = config('erp.timeout', 15);
    }

    /**
     * ERP is usable if base_url is set AND (api_key OR employee_check_key is set).
     */
    public function isEnabled(): bool
    {
        return $this->enabled
            && !empty($this->baseUrl)
            && (!empty($this->apiKey) || !empty($this->employeeCheckKey));
    }

    // ─── Legacy sync methods ────────────────────────────────────────────────

    public function getEmployees(): ?array
    {
        if (!$this->isEnabled() || empty($this->apiKey)) return null;

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-API-KEY' => $this->apiKey])
                ->get("{$this->baseUrl}/api/employees");

            if ($response->successful()) {
                return $response->json('data') ?? $response->json();
            }

            Log::warning('ERP getEmployees failed', ['status' => $response->status()]);
            return null;
        } catch (\Exception $e) {
            Log::error('ERP getEmployees error: ' . $e->getMessage());
            return null;
        }
    }

    public function checkEmployeeStatus(string $erpId): ?string
    {
        if (!$this->isEnabled() || empty($this->apiKey)) return null;

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-API-KEY' => $this->apiKey])
                ->get("{$this->baseUrl}/api/employees/{$erpId}/status");

            if ($response->successful()) {
                return $response->json('status') ?? 'unknown';
            }
            return null;
        } catch (\Exception $e) {
            Log::error('ERP checkStatus error: ' . $e->getMessage());
            return null;
        }
    }

    public function syncEmployees(): array
    {
        $employees = $this->getEmployees();
        if (!$employees) return ['synced' => 0, 'error' => 'Failed to fetch from ERP'];

        $synced = 0;
        $errors = 0;

        foreach ($employees as $emp) {
            try {
                $email = $emp['email'] ?? null;
                if (!$email) { $errors++; continue; }

                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name'     => $emp['name'] ?? 'Karyawan',
                        'username' => Str::slug($emp['name'] ?? 'karyawan') . rand(10, 99),
                        'password' => Hash::make('employee2026'),
                        'role'     => 'employee',
                    ]
                );

                if ($user->role !== 'employee') {
                    $user->update(['role' => 'employee']);
                }

                EmployeeProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'department'      => $emp['department'] ?? 'General',
                        'employee_status' => ($emp['status'] ?? 'active') === 'active' ? 'active' : 'inactive',
                        'employee_rate'   => 60,
                    ]
                );

                $synced++;
            } catch (\Exception $e) {
                Log::warning('ERP sync employee error: ' . $e->getMessage(), ['emp' => $emp]);
                $errors++;
            }
        }

        return ['synced' => $synced, 'errors' => $errors, 'total' => count($employees)];
    }

    // ─── Employee login integration (NEW) ───────────────────────────────────

    /**
     * Verify a single employee via ERP employee-check endpoint.
     * POST multipart/form-data to {baseUrl}/api/employee-check?key={employeeCheckKey}
     *
     * @param  string $username employee_id (e.g. "25137")
     * @param  string $security  credential (e.g. "rpr137")
     * @param  string $ip       client IP address
     * @return array|null          ['employee_id','name','email','ip'] or null on failure
     */
    public function verifyEmployee(string $employeeId, string $password, string $ip): ?array
    {
        if (!$this->isEnabled() || empty($this->employeeCheckKey)) {
            Log::warning('ERP verifyEmployee skipped: service not enabled or key missing');
            return null;
        }

        $url = $this->baseUrl . '/api/employee-check?key=' . $this->employeeCheckKey;

        try {
            $response = Http::timeout(10)
                ->withHeaders(['Accept' => 'application/json'])
                ->asForm()
                ->post($url, [
                    'employee_id' => $employeeId,
                    'password'    => $password,
                    'ip'          => $ip,
                ]);

            $data = $response->json();

            if ($response->successful() && ($data['success'] ?? false)) {
                Log::info('ERP verifyEmployee fields', ['keys' => array_keys((array) ($data['data'] ?? []))]);

                return $data['data'] ?? null;
            }

            Log::debug('ERP verifyEmployee failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
                'error'  => $data['message'] ?? null,
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('ERP verifyEmployee error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Auto-provision or update an employee from ERP data into the local RayStore database.
     *
     * Logic:
     *  1. Find by erp_employee_id  → found?  update password + login audit, return
     *  2. Find by email            → found?  link as employee (update role + erp_employee_id + password), return
     *  3. Neither found            → create new user with role=employee
     *
     * @param  array  $erpData       data from verifyEmployee() API
     * @param  string $plainPassword plain-text credential (will be bcrypt-hashed)
     * @param  string $loginIp      client IP for audit log
     * @return User
     */
    public function autoProvisionEmployee(array $erpData, string $plainPassword, string $loginIp): User
    {
        $employeeId = $erpData['employee_id'] ?? null;
        $email      = $erpData['email'] ?? null;

        // 1. Find by erp_employee_id (already provisioned before)
        if ($employeeId) {
            $user = User::where('erp_employee_id', $employeeId)->first();
            if ($user) {
                // ✅ JANGAN overwrite must_change_password
                // Biarkan flag apa adanya:
                // - false = user SUDAH pernah ganti password → next login langsung /store
                // - true  = user BELUM pernah ganti password → tetap redirect /profil
                // Password toko HANYA disamakan dengan password ERP selama karyawan belum menggantinya.
                // Kalau sudah menggantinya sendiri, jangan ditimpa: dulu setiap login NIK mengembalikan
                // password ke bawaan sehingga password baru "tidak pernah tersimpan".
                $update = [
                    'last_login_ip'  => $loginIp,
                    'last_erp_login' => now(),
                ];
                if ($user->must_change_password) {
                    $update['password'] = Hash::make($plainPassword);
                }
                $user->update($update);
                Log::info('Employee re-authenticated via ERP', [
                    'user_id' => $user->id,
                    'erp_employee_id' => $employeeId,
                ]);
                $this->ensureEmployeeProfile($user, $erpData);
                return $user;
            }
        }

        // 2. Find by email (registered as customer/affiliate/dropshipper before)
        // User yang SUDAH punya akun (via register/Google/etc) di-link jadi employee ERP.
        // Password TIDAK di-overwrite — biarkan password lama apa adanya.
        // only set erp_employee_id + must_change_password = true JIKA belum punya erp_employee_id.
        // Jika sudah punya (re-linked), hanya update audit fields.
        if ($email) {
            $userByEmail = User::where('email', $email)->first();
            if ($userByEmail) {
                $isFirstLink = empty($userByEmail->erp_employee_id);

                $updateData = [
                    'last_login_ip' => $loginIp,
                    'last_erp_login' => now(),
                ];
                // Karyawan yang dinonaktifkan admin tidak diaktifkan kembali hanya karena login lewat ERP
                $deactivated = EmployeeProfile::where('user_id', $userByEmail->id)->where('employee_status', 'inactive')->exists();
                if (!$deactivated) {
                    $updateData['role'] = 'employee';
                }

                // Set erp_employee_id + flag WAJIB ganti password HANYA pada first-time link
                if ($isFirstLink) {
                    $updateData['erp_employee_id'] = $employeeId;
                    $updateData['must_change_password'] = true; // password bukan ERP credential
                }

                $userByEmail->update($updateData);

                Log::info($isFirstLink
                    ? 'Existing user FIRST-TIME linked as employee via ERP'
                    : 'Existing employee re-authenticated via email match', [
                    'user_id' => $userByEmail->id,
                    'erp_employee_id' => $employeeId,
                    'first_link' => $isFirstLink,
                ]);

                $this->ensureEmployeeProfile($userByEmail, $erpData);
                return $userByEmail;
            }
        }

        // 3. Create brand new user
        $username = $employeeId ? 'rpr' . $employeeId : Str::slug($erpData['name'] ?? 'karyawan');
        if (User::where('username', $username)->exists()) {
            $username .= rand(10, 99);
        }

        $user = User::create([
            'name'                  => $erpData['name'] ?? 'Karyawan',
            'username'              => $username,
            'email'                 => $email,
            'password'              => Hash::make($plainPassword),
            'role'                  => 'employee',
            'erp_employee_id'       => $employeeId,
            'last_login_ip'         => $loginIp,
            'last_erp_login'        => now(),
            'must_change_password'  => true, // password ERP = default, harus diganti
        ]);

        Log::info('Employee auto-provisioned via ERP', [
            'user_id' => $user->id,
            'erp_employee_id' => $employeeId,
            'name' => $erpData['name'] ?? '',
        ]);

        $this->ensureEmployeeProfile($user, $erpData);
        return $user;
    }

    /**
     * Ensure the user has an active employee profile.
     */
    private function ensureEmployeeProfile(User $user, array $erpData = []): void
    {
        $division = self::divisionFrom($erpData);

        // Profil yang sudah ada tidak ditimpa (status nonaktif dari admin harus bertahan)
        $profile = EmployeeProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'department'      => $division ?? 'Umum',
                'employee_status' => 'active',
                'employee_rate'   => 60,
                'monthly_quota'  => 3,
            ]
        );

        // Divisi mengikuti ERP: bila ERP mengirim divisi, selalu diperbarui saat login (pindah divisi ikut berubah)
        if ($division !== null && $profile->department !== $division) {
            $profile->update(['department' => $division]);
        }
    }

    /** Nama divisi dari data ERP. Nama kolomnya bisa berbeda-beda, jadi beberapa kemungkinan dicoba. */
    public static function divisionFrom(array $erpData): ?string
    {
        foreach (['division', 'divisi', 'department', 'departemen', 'department_name', 'division_name', 'dept'] as $key) {
            $value = $erpData[$key] ?? null;
            if (is_array($value)) {
                $value = $value['name'] ?? null;
            }
            if (is_string($value) && trim($value) !== '') {
                return mb_substr(trim($value), 0, 100);
            }
        }

        return null;
    }
}
