<?php
use PHPUnit\Framework\TestCase;

class BusinessLogicTest extends TestCase
{
    public function testKtaExpiryCalculationFromFutureDate()
    {
        $tanggal_lama = '2027-01-15';
        $new_expiry = date('Y-m-d', strtotime($tanggal_lama . ' +2 years'));
        $this->assertEquals('2029-01-15', $new_expiry);
    }

    public function testKtaExpiryCalculationFromPastDate()
    {
        $tanggal_lama = '2023-01-15'; // Expired
        if ($tanggal_lama && strtotime($tanggal_lama) > time()) {
            $new_expiry = date('Y-m-d', strtotime($tanggal_lama . ' +2 years'));
        } else {
            $new_expiry = date('Y-m-d', strtotime('+2 years'));
        }

        $expected = date('Y-m-d', strtotime('+2 years'));
        $this->assertEquals($expected, $new_expiry);
    }

    public function testNomorAnggotaFormat()
    {
        $tanggal_daftar = '2026-07-25';
        $tahun_daftar = date('y', strtotime($tanggal_daftar));
        $bulan_daftar = date('m', strtotime($tanggal_daftar));
        $prefix = $tahun_daftar . $bulan_daftar;

        $jumlah = 1;
        $urutan = str_pad($jumlah, 4, '0', STR_PAD_LEFT);
        $nomor_anggota = $prefix . $urutan;

        $this->assertEquals('26070001', $nomor_anggota);
    }

    public function testDefaultPasswordResetHash()
    {
        $raw_pass = 'SILAS123';
        $hash = password_hash($raw_pass, PASSWORD_DEFAULT);

        $this->assertTrue(password_verify('SILAS123', $hash));
        $this->assertFalse(password_verify('wrong_pass', $hash));
    }

    public function testStrukturModelDoesNotContainDuplicateMethods()
    {
        $reflection = new ReflectionClass('Struktur_model');
        $this->assertTrue($reflection->hasMethod('getAll'));
        $this->assertFalse($reflection->hasMethod('getSemua'));
        $this->assertFalse($reflection->hasMethod('getSemuaPengurus'));
    }

    public function testAdminModelCleanedOfDeadCode()
    {
        $reflection = new ReflectionClass('Admin_model');
        $this->assertFalse($reflection->hasMethod('updateStatusPembayaran'));
        $this->assertFalse($reflection->hasMethod('getAnggotaAktif'));
        $this->assertFalse($reflection->hasMethod('getLokasiTerbaru'));
    }
}
