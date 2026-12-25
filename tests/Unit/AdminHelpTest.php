<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminHelpTest extends TestCase
{
    public function test_every_help_entry_points_to_an_existing_admin_page(): void
    {
        foreach (config('admin-help') as $name => $help) {
            $this->assertTrue(Route::has($name), "Route {$name} tidak ada");
            $this->assertNotEmpty($help['apa']);
            $this->assertNotEmpty($help['langkah']);
        }
    }

    public function test_status_label_translates_known_values_and_keeps_unknown_ones(): void
    {
        $this->assertSame('Menunggu', statusLabel('pending'));
        $this->assertSame('Belum bayar', statusLabel('UNPAID'));
        $this->assertSame('Something', statusLabel('something'));
        $this->assertSame('', statusLabel(null));
    }
}
