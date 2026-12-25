<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Spasi atau BOM sebelum <?php di file kelas membuat PHP error fatal ("Namespace declaration statement has to be the very first statement")
 * dan mengirim karakter nyasar ke browser. Satu karakter salah ketik cukup untuk merusak halaman.
 */
class PhpFilesStartCleanTest extends TestCase
{
    public function test_every_php_file_in_app_and_routes_starts_with_the_php_tag(): void
    {
        $bad = [];
        foreach (['app', 'routes', 'config', 'database'] as $dir) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(dirname(__DIR__, 2) . "/{$dir}", \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if ($file->getExtension() !== 'php' || str_ends_with($file->getFilename(), '.blade.php')) {
                    continue;
                }
                if (!str_starts_with((string) file_get_contents($file->getPathname()), '<?php')) {
                    $bad[] = str_replace(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR, '', $file->getPathname());
                }
            }
        }

        $this->assertSame([], $bad, 'File ini tidak diawali persis dengan <?php: ' . implode(', ', $bad));
    }
}
