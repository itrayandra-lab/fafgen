<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * Cast that encrypts data when storing and decrypts when retrieving.
 * Uses Laravel's AES-256-CBC encryption.
 *
 * Usage in model:
 *   protected $casts = [
 *       'ktp_number' => EncryptedString::class,
 *       'bank_account' => EncryptedString::class,
 *   ];
 */
class EncryptedString implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     * @return mixed
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        // If already decrypted (string without encryption markers), return as-is
        // This handles migration period where data might not be encrypted yet
        if (!$this->isEncrypted($value)) {
            return $value;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            // Log decryption failure but return null to avoid breaking the app
            \Log::warning("Failed to decrypt {$key}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     * @return string|null
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        // If already encrypted, don't re-encrypt
        if ($this->isEncrypted($value)) {
            return $value;
        }

        return Crypt::encryptString($value);
    }

    /**
     * Check if a value is already encrypted (has Laravel's encryption prefix)
     */
    private function isEncrypted(string $value): bool
    {
        // Laravel encrypted strings start with specific markers
        // AES-256-CBC + HMAC uses base64 encoding
        if (strlen($value) < 32) {
            return false;
        }

        // Laravel 10+ uses: base64: prefix
        // Laravel 9- uses: $2y$10$... (bcrypt) or direct encrypted string
        // Check if it's a valid base64 encoded encrypted string
        $decoded = base64_decode($value, true);
        if ($decoded === false) {
            return false;
        }

        // Try to detect if it's an encrypted string
        // Laravel encrypted strings typically contain 'aes' and are JSON-like
        return str_contains($decoded, 'aes') ||
               str_starts_with($value, 'eyJ') ||  // JSON with encryption
               strlen($value) > 100;              // Encrypted strings are typically longer
    }
}
