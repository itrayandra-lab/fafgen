<?php

namespace Tests\Unit;

use App\Services\ErpService;
use PHPUnit\Framework\TestCase;

class ErpDivisionTest extends TestCase
{
    public function test_the_division_is_read_from_whichever_field_the_erp_uses(): void
    {
        $this->assertSame('Produksi', ErpService::divisionFrom(['division' => ' Produksi ']));
        $this->assertSame('Keuangan', ErpService::divisionFrom(['department' => 'Keuangan']));
        $this->assertSame('Gudang', ErpService::divisionFrom(['divisi' => ['id' => 3, 'name' => 'Gudang']]));
    }

    public function test_a_missing_or_blank_division_returns_null_so_the_old_value_stays(): void
    {
        $this->assertNull(ErpService::divisionFrom([]));
        $this->assertNull(ErpService::divisionFrom(['division' => '   ', 'department' => null]));
    }
}
