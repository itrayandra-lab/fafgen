<?php

namespace App\Console\Commands;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MigrateAffiliatesToRaylifeParent extends Command
{
    protected $signature = 'affiliate:migrate-raylife';
    protected $description = 'Fix distributor & affiliate channels: FAFGEN as parent default, Candra/Taufan→external, orphan affiliates→FAFGEN';

    public function handle(): int
    {
        $this->info('===========================================');
        $this->info(' Fix Distributor & Affiliate Channels');
        $this->info('===========================================');

        // 1. Ensure FAFGEN distributor exists in BOTH affiliates AND distributors tables
        $raylifeDistributor = $this->ensureRaylifeDistributor();

        // 2. Migrate old distributor channels to 'external'
        $this->migrateOldChannels();

        // 3. Migrate orphan affiliates (tanpa parent) → parent = FAFGEN
        $this->migrateOrphanAffiliates($raylifeDistributor);

        // 4. Summary
        $this->showSummary($raylifeDistributor);

        return Command::SUCCESS;
    }

    private function ensureRaylifeDistributor(): Affiliate
    {
        $this->info("\n[1/4] Pastikan distributor FAFGEN (parent default) ada...");

        // Hapus user lama yang NAMANYA "FAFGEN" tapi email BUKAN raylife@raylife.id
        // (user yang dibuat UpdateRaylifeInternalSeeder dengan nama personal tapi email FAFGEN)
        // Candra & Taufan sebagai external distributor TIDAK dihapus (legitimate external users)
        $oldUsers = User::where('name', 'FAFGEN')
            ->where('email', '!=', 'raylife@raylife.id')
            ->get();
        foreach ($oldUsers as $oldUser) {
            $oldAff = Affiliate::where('user_id', $oldUser->id)->first();
            if ($oldAff) {
                $oldAff->delete();
                $this->warn("  🗑️  Hapus affiliate lama: {$oldUser->name} ({$oldUser->email})");
            }
            $oldUser->delete();
            $this->warn("  🗑️  Hapus user lama: {$oldUser->email}");
        }

        $user = User::firstOrCreate(
            ['email' => 'raylife@raylife.id'],
            [
                'name'     => 'FAFGEN',
                'username' => 'raylife',
                'password' => Hash::make('raylife2026'),
                'role'     => 'user',
            ]
        );

        if (!$user->wasRecentlyCreated && $user->name !== 'FAFGEN') {
            $user->update(['name' => 'FAFGEN']);
            $this->info("  ✅ Rename user → 'FAFGEN'");
        }

        // Create/update Affiliate record (affiliates table)
        $affiliate = Affiliate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'tier'             => 'distributor',
                'referral_code'    => Affiliate::generateReferralCode('FAFGEN'),
                'channel'          => 'raylife',
                'discount_percent'  => 20,
                'commission_rate'   => 20,
                'status'           => 'active',
                'notes'            => 'Parent default — affiliate tanpa kode referral masuk ke sini',
            ]
        );

        if (!$affiliate->wasRecentlyCreated) {
            $affiliate->update([
                'tier'           => 'distributor',
                'channel'        => 'raylife',
                'commission_rate' => 20,
                'status'         => 'active',
            ]);
        }

        // CRITICAL: Also ensure Distributor model record exists (distributors table)
        // This is required for Distributor::getDefaultDistributor() to work
        $distributorRecord = Distributor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'referral_code' => Distributor::generateReferralCode('FAFGEN'),
                'channel'      => 'raylife',
                'status'       => 'active',
                'notes'        => 'Parent default — affiliate tanpa kode referral masuk ke sini',
            ]
        );

        if (!$distributorRecord->wasRecentlyCreated) {
            $distributorRecord->update([
                'channel' => 'raylife',
                'status'  => 'active',
            ]);
        }

        $this->info("  ✅ FAFGEN distributor: affiliates ID={$affiliate->id}, code={$affiliate->referral_code}");
        $this->info("  ✅ FAFGEN Distributor record: distributors ID={$distributorRecord->id}");

        return $affiliate;
    }

    private function migrateOldChannels(): void
    {
        $this->info("\n[2/4] Migrasi channel lama ke 'external'...");

        // Distributor lama: internal → external
        $internal = Affiliate::where('tier', 'distributor')->where('channel', 'internal')->get();
        foreach ($internal as $dist) {
            $dist->update(['channel' => 'external']);
            $this->warn("  ↳ Distributor '{$dist->user->name}' (ID={$dist->id}): internal → external");
        }

        // Distributor lama: fajar/hengky/imelda → external
        $legacy = Affiliate::where('tier', 'distributor')->whereIn('channel', ['fajar', 'hengky', 'imelda'])->get();
        foreach ($legacy as $dist) {
            $oldChannel = $dist->channel;
            $dist->update(['channel' => 'external']);
            $this->warn("  ↳ Distributor '{$dist->user->name}' (ID={$dist->id}): {$oldChannel} → external");
        }

        if ($internal->isEmpty() && $legacy->isEmpty()) {
            $this->info("  ℹ️  Tidak ada channel lama yang perlu dimigrate.");
        }
    }

    private function migrateOrphanAffiliates(Affiliate $raylifeDistributor): void
    {
        $this->info("\n[3/4] Migrasi affiliate tanpa parent/distributor ke FAFGEN...");

        // Get FAFGEN Distributor model ID
        $raylifeDistributorId = Distributor::where('user_id', $raylifeDistributor->user_id)->value('id');

        // Affiliates with null parent_id OR null distributor_id
        $orphans = Affiliate::where('tier', 'affiliate')
            ->where(function ($q) {
                $q->whereNull('parent_id')
                  ->orWhereNull('distributor_id');
            })
            ->get();

        if ($orphans->isEmpty()) {
            $this->info("  ℹ️  Tidak ada affiliate orphan.");
            return;
        }

        foreach ($orphans as $orphan) {
            $oldParent = $orphan->parent_id;
            $oldDist = $orphan->distributor_id;
            $oldChannel = $orphan->channel;

            $orphan->update([
                'parent_id'      => $raylifeDistributor->id,          // affiliate parent (FAFGEN affiliate)
                'distributor_id' => $raylifeDistributorId,            // distributor model (Distributor table)
                'channel'        => 'raylife',
            ]);

            $this->warn("  ↳ Affiliate ID={$orphan->id} '{$orphan->user->name}':");
            $this->warn("    parent: " . ($oldParent ? $oldParent : "null") . " → {$raylifeDistributor->id}");
            $this->warn("    distributor: " . ($oldDist ? $oldDist : "null") . " → " . ($raylifeDistributorId ?? "null"));
            $this->warn("    channel: {$oldChannel} → raylife");
        }

        $this->info("  ✅ Total {$orphans->count()} affiliate orphan dimigrate ke FAFGEN.");
    }

    private function showSummary(Affiliate $raylifeDistributor): void
    {
        $raylifeChildren = Affiliate::where('parent_id', $raylifeDistributor->id)->count();
        $raylifeDist = Affiliate::where('tier', 'distributor')->where('channel', 'raylife')->count();
        $externalDist = Affiliate::where('tier', 'distributor')->where('channel', 'external')->count();
        $totalAffiliates = Affiliate::where('tier', 'affiliate')->count();

        $this->info("\n===========================================");
        $this->info(' Summary');
        $this->info('===========================================');
        $this->info("FAFGEN (parent default): {$raylifeDist} distributor, {$raylifeChildren} affiliate bawahan");
        $this->info("External distributors: {$externalDist}");
        $this->info("Total affiliate tanpa kode referral (di bawah FAFGEN): {$raylifeChildren}");
        $this->info("Total affiliate keseluruhan: {$totalAffiliates}");
        $this->info("🎉 Selesai!");
    }
}
