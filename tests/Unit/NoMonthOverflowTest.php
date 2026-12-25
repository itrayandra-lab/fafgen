<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * now()->subMonth() pada tanggal 29-31 meluap ("31 September" menjadi 1 Oktober), jadi daftar bulan ganda atau
 * batas bulan bergeser. Gunakan subMonthsNoOverflow()/addMonthsNoOverflow(), atau startOfMonth() lebih dulu.
 */
class NoMonthOverflowTest extends TestCase
{
    public function test_app_code_never_shifts_months_in_a_way_that_overflows(): void
    {
        $bad = [];
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(dirname(__DIR__, 2) . '/app', \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            foreach (file($file->getPathname()) as $n => $line) {
                if (preg_match('/->(sub|add)Months?\(/', $line) && !str_contains($line, 'NoOverflow') && !preg_match('/startOfMonth\(\)->(sub|add)Months?\(/', $line)) {
                    $bad[] = str_replace(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR, '', $file->getPathname()) . ':' . ($n + 1);
                }
            }
        }

        $this->assertSame([], $bad, 'Bulan bisa meluap di: ' . implode(', ', $bad));
    }
}
