<?php
use PHPUnit\Framework\TestCase;

class ModelsIntegrityTest extends TestCase
{
    public function testPenggunaModelMethodsExist()
    {
        $reflection = new ReflectionClass('Pengguna_model');
        $this->assertTrue($reflection->hasMethod('getByEmail'));
        $this->assertTrue($reflection->hasMethod('simpan'));
        $this->assertTrue($reflection->hasMethod('getPengumuman'));
        $this->assertTrue($reflection->hasMethod('getAnggotaAktif'));
        $this->assertTrue($reflection->hasMethod('getLokasiTerbaru'));
        $this->assertTrue($reflection->hasMethod('updateProfil'));
        $this->assertTrue($reflection->hasMethod('getRiwayatPembayaran'));
    }

    public function testAdminModelMethodsExist()
    {
        $reflection = new ReflectionClass('Admin_model');
        $this->assertTrue($reflection->hasMethod('hitungJumlahAnggota'));
        $this->assertTrue($reflection->hasMethod('hitungBelumValidasi'));
        $this->assertTrue($reflection->hasMethod('hitungPendaftarBaru'));
        $this->assertTrue($reflection->hasMethod('getPembayaranMenunggu'));
        $this->assertTrue($reflection->hasMethod('terimaPendaftaran'));
        $this->assertTrue($reflection->hasMethod('tolakPendaftaran'));
        $this->assertTrue($reflection->hasMethod('getRekapBulanan'));
        $this->assertTrue($reflection->hasMethod('getRekapPerpanjangan'));
        $this->assertTrue($reflection->hasMethod('generateNomorAnggota'));
        $this->assertTrue($reflection->hasMethod('getPembayaranById'));
        $this->assertTrue($reflection->hasMethod('getPembayaranByTahun'));
        $this->assertTrue($reflection->hasMethod('getPendaftarNonAdmin'));
        $this->assertTrue($reflection->hasMethod('getPengaturan'));
        $this->assertTrue($reflection->hasMethod('updateInfoDashboard'));
        $this->assertTrue($reflection->hasMethod('updatePendaftar'));
        $this->assertTrue($reflection->hasMethod('hitungExpiryPerpanjangan'));
    }


    public function testKonfigurasiModelIsDeleted()
    {
        $this->assertFalse(file_exists(APPPATH . 'models/Konfigurasi_model.php'));
    }
}
