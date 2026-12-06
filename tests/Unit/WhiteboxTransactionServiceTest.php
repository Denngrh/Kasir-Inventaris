<?php

namespace Tests\Unit;

use App\Services\TransactionService;
use PHPUnit\Framework\TestCase;

class WhiteboxTransactionServiceTest extends TestCase
{
    private TransactionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TransactionService;
    }

    public function test_member_belanja_di_atas_100rb_mendapat_diskon_10_persen(): void
    {
        // Arrange
        $harga = 50000;
        $qty = 3; // subtotal = 150000 (>= 100000)
        $isMember = true;

        // Act
        $hasil = $this->service->hitungTotalTransaksi($harga, $qty, $isMember);

        // Assert
        $this->assertEquals(150000.0, $hasil['subtotal']);
        $this->assertEquals(15000.0, $hasil['diskon']);
        $this->assertEquals(14850.0, $hasil['pajak']);
        $this->assertEquals(149850.0, $hasil['total_bayar']);
    }

    public function test_non_member_belanja_di_atas_200rb_mendapat_diskon_5_persen(): void
    {
        // Arrange
        $harga = 100000;
        $qty = 3; // subtotal = 300000 (>= 200000)
        $isMember = false;

        // Act
        $hasil = $this->service->hitungTotalTransaksi($harga, $qty, $isMember);

        // Assert
        $this->assertEquals(300000.0, $hasil['subtotal']);
        $this->assertEquals(15000.0, $hasil['diskon']);
        $this->assertEquals(31350.0, $hasil['pajak']);
        $this->assertEquals(316350.0, $hasil['total_bayar']);
    }

    public function test_belanja_di_bawah_batas_minimal_tidak_mendapat_diskon(): void
    {
        // Arrange
        $hargaMember = 45000;
        $qtyMember = 2; // subtotal = 90000 (< 100000)

        $hargaNonMember = 75000;
        $qtyNonMember = 2; // subtotal = 150000 (< 200000)

        // Act
        $hasilMember = $this->service->hitungTotalTransaksi($hargaMember, $qtyMember, true);
        $hasilNonMember = $this->service->hitungTotalTransaksi($hargaNonMember, $qtyNonMember, false);

        // Assert
        $this->assertEquals(0.0, $hasilMember['diskon']);
        $this->assertEquals(99900.0, $hasilMember['total_bayar']);

        $this->assertEquals(0.0, $hasilNonMember['diskon']);
        $this->assertEquals(166500.0, $hasilNonMember['total_bayar']);
    }

    public function test_perhitungan_ppn_11_persen_akurat(): void
    {
        // Arrange
        $harga = 100000;
        $qty = 1; // subtotal = 100000, member diskon 10% = 10000 -> dasar pajak = 90000
        $isMember = true;

        // Act
        $hasil = $this->service->hitungTotalTransaksi($harga, $qty, $isMember);

        // Assert
        $expectedPajak = round((100000 - 10000) * 0.11, 2); // 9900.0
        $this->assertEquals($expectedPajak, $hasil['pajak']);
        $this->assertEquals(99900.0, $hasil['total_bayar']);
    }
}
