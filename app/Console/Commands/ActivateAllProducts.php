<?php

namespace App\Console\Commands;

use App\Models\Ecommerce\Product;
use Illuminate\Console\Command;

class ActivateAllProducts extends Command
{
    protected $signature = 'products:activate-all {--dry-run : Tampilkan apa yang akan diaktifkan tanpa mengubah}';
    protected $description = 'Pulihkan semua produk dari trash DAN set status aktif (kecuali draft/testing)';

    /**
     * Check if a product name indicates it is a testing product.
     * Matches: "test", "testing", "uji", "percobaan" (case-insensitive).
     */
    private function isTestingProduct(Product $product): bool
    {
        $name = strtolower($product->name ?? '');
        $testingKeywords = ['test', 'testing', 'uji', 'percobaan'];
        foreach ($testingKeywords as $keyword) {
            if (str_contains($name, $keyword)) {
                return true;
            }
        }
        return false;
    }

    public function handle(): int
    {
        $this->info('===========================================');
        $this->info('AKTIVASI MASSAL PRODUK');
        $this->info('===========================================');
        $this->newLine();

        // Fetch all products with trashed for analysis
        $allProducts = Product::withTrashed()->get();

        // Categorize products
        $trashed = $allProducts->filter(fn($p) => $p->trashed());
        $active = $allProducts->filter(fn($p) => !$p->trashed() && $p->status === 'active');
        $published = $allProducts->filter(fn($p) => !$p->trashed() && $p->status === 'published');
        $archived = $allProducts->filter(fn($p) => !$p->trashed() && $p->status === 'archived');
        $inactive = $allProducts->filter(fn($p) => !$p->trashed() && $p->status === 'inactive');
        $draft = $allProducts->filter(fn($p) => !$p->trashed() && $p->status === 'draft');
        $testing = $allProducts->filter(fn($p) => $this->isTestingProduct($p));

        // Products to restore: trashed, NOT draft, NOT testing
        $toRestore = $trashed->filter(fn($p) => $p->status !== 'draft' && !$this->isTestingProduct($p));

        // Products to normalize to active (published/archived/inactive, NOT draft, NOT testing)
        $toNormalize = $allProducts->filter(
            fn($p) => !$p->trashed()
                && !$this->isTestingProduct($p)
                && $p->status !== 'draft'
                && $p->status !== 'active'
        );

        // 1. Produk yang di-trash (soft deleted) — perlu dipulihkan
        if ($toRestore->isNotEmpty()) {
            $this->warn("Produk DI TRASH (akan dipulihkan):");
            $this->table(
                ['ID', 'Nama', 'Status DB'],
                $toRestore->map(fn($p) => [$p->id, $p->name, $p->status])->toArray()
            );
        }

        // 2. Produk aktif
        $this->line("  Sudah aktif (status='active'): {$active->count()}");

        // 3. Produk published/archived/inactive — perlu di-normalisasi ke 'active'
        if ($toNormalize->isNotEmpty()) {
            $this->newLine();
            $this->warn("Produk akan di-normalisasi ke 'active' (published/archived/inactive -> active):");
            $byStatus = $toNormalize->groupBy('status');
            foreach ($byStatus as $status => $items) {
                $this->line("    {$status}: {$items->count()} produk");
                foreach ($items as $p) {
                    $this->line("      - [{$p->id}] {$p->name}");
                }
            }
        }

        // 4. Produk testing — TIDAK disentuh
        $this->newLine();
        $this->error("Produk TESTING (TIDAK diaktifkan): {$testing->count()}");
        if ($testing->isNotEmpty()) {
            $this->table(
                ['ID', 'Nama', 'Status'],
                $testing->map(fn($p) => [$p->id, $p->name, $p->trashed() ? 'di trash' : $p->status])->toArray()
            );
        }

        // 5. Produk draft — TIDAK disentuh
        $this->newLine();
        $this->error("Produk DRAFT (TIDAK diaktifkan): {$draft->count()}");

        $this->newLine();
        $this->info("Ringkasan:");
        $this->line("  - Di trash (dipulihkan) : {$toRestore->count()}");
        $this->line("  - Published (normalisasi) : {$published->count()}");
        $this->line("  - Archived (normalisasi)  : {$archived->count()}");
        $this->line("  - Inactive (normalisasi) : {$inactive->count()}");
        $this->line("  - Testing (diabaikan)    : {$testing->count()}");
        $this->line("  - Draft (diabaikan)     : {$draft->count()}");
        $totalAction = $toRestore->count() + $toNormalize->count();
        $this->line("  TOTAL AKSI             : {$totalAction}");

        if ($this->option('dry-run')) {
            $this->newLine();
            $this->warn('[DRY RUN] Tidak ada data yang diubah.');
            return Command::SUCCESS;
        }

        if (!$this->confirm('Lanjutkan aktivasi?')) {
            $this->warn('Dibatalkan.');
            return Command::SUCCESS;
        }

        $this->newLine();
        $this->info('Memproses...');

        // Step 1: Restore trashed products (except drafts and testing by name)
        $restored = 0;
        if ($toRestore->isNotEmpty()) {
            $restored = Product::onlyTrashed()
                ->whereIn('id', $toRestore->pluck('id'))
                ->update(['deleted_at' => null]);
        }
        $this->info("  ✅ Dipulihkan dari trash  : {$restored}");

        // Step 2: Normalize all non-active, non-draft, non-testing products to 'active'
        $updated = 0;
        if ($toNormalize->isNotEmpty()) {
            $updated = Product::whereIn('id', $toNormalize->pluck('id'))
                ->update(['status' => 'active']);
        }
        $this->info("  ✅ Status diset 'active'  : {$updated}");

        // Verify
        $this->newLine();
        $totalActive = Product::where('status', 'active')->count();
        $totalTrashed = Product::onlyTrashed()->count();
        $totalDraft = Product::where('status', 'draft')->count();
        $remainingIssues = Product::whereNotIn('status', ['active', 'draft'])->count();

        $this->info('-------------------------------------------');
        $this->info("VERIFIKASI SETELAH AKTIVASI:");
        $this->info("  - Produk aktif    : {$totalActive}");
        $this->info("  - Produk trash    : {$totalTrashed}");
        $this->info("  - Produk draft    : {$totalDraft}");
        $this->info("  - Status tidak normal : {$remainingIssues}");
        $this->info('-------------------------------------------');

        $this->newLine();
        $this->info('Selesai!');

        return Command::SUCCESS;
    }
}
