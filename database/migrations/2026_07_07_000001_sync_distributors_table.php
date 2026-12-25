<?php

/**
 * ============================================================
 * IMPORTANT MIGRATION - DO NOT DELETE OR MODIFY
 *
 * Migration ini menyinkronkan data distributor dari affiliates table
 * ke distributors table. User dengan tier='distributor' di affiliates
 * WAJIB punya record di distributors table.
 *
 * Jika migration ini dihapus, distributor tidak bisa login!
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Distributor\Distributor;
use App\Models\Affiliate\Affiliate;

return new class extends Migration
{
    public function up(): void
    {
        $orphanedDistributors = Affiliate::where('tier', 'distributor')
            ->whereDoesntHave('user.distributor')
            ->with('user')
            ->get();

        $created = 0;

        foreach ($orphanedDistributors as $affiliate) {
            Distributor::create([
                'user_id'       => $affiliate->user_id,
                'referral_code' => $affiliate->referral_code ?? Distributor::generateReferralCode($affiliate->user->name ?? 'DIST'),
                'channel'       => $affiliate->channel ?? 'internal',
                'status'        => $affiliate->status ?? 'active',
                'notes'         => 'Migrated from affiliates table - ' . now()->toDateTimeString(),
            ]);
            $created++;
        }

        echo "Created {$created} distributor records.\n";
    }

    public function down(): void
    {
        echo "Rollback not supported.\n";
    }
};
