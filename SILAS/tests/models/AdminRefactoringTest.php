<?php
use PHPUnit\Framework\TestCase;

/**
 * AdminRefactoringTest
 *
 * Test TDD untuk memverifikasi keberadaan dan keutuhan trait controller Admin,
 * sub-model/trait Admin_model, Pengumuman_model, serta integritas routing.
 */
class AdminRefactoringTest extends TestCase
{
    // ── Model Trait File Existence ──────────────────────────────────

    public function testAdminPendaftarTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'models/traits/AdminPendaftarTrait.php',
            'AdminPendaftarTrait.php must exist in models/traits/'
        );
    }

    public function testAdminPembayaranTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'models/traits/AdminPembayaranTrait.php',
            'AdminPembayaranTrait.php must exist in models/traits/'
        );
    }

    public function testAdminPerpanjanganTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'models/traits/AdminPerpanjanganTrait.php',
            'AdminPerpanjanganTrait.php must exist in models/traits/'
        );
    }

    public function testAdminManagementTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'models/traits/AdminManagementTrait.php',
            'AdminManagementTrait.php must exist in models/traits/'
        );
    }

    // ── Controller Trait File Existence ─────────────────────────────

    public function testAdminDashboardTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'controllers/traits/AdminDashboardTrait.php',
            'AdminDashboardTrait.php must exist in controllers/traits/'
        );
    }

    public function testAdminVerifikasiTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'controllers/traits/AdminVerifikasiTrait.php',
            'AdminVerifikasiTrait.php must exist in controllers/traits/'
        );
    }

    public function testAdminLaporanTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'controllers/traits/AdminLaporanTrait.php',
            'AdminLaporanTrait.php must exist in controllers/traits/'
        );
    }

    public function testAdminPenggunaTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'controllers/traits/AdminPenggunaTrait.php',
            'AdminPenggunaTrait.php must exist in controllers/traits/'
        );
    }

    public function testAdminKontenTraitFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'controllers/traits/AdminKontenTrait.php',
            'AdminKontenTrait.php must exist in controllers/traits/'
        );
    }

    // ── Pengumuman_model Existence ──────────────────────────────────

    public function testPengumumanModelFileExists()
    {
        $this->assertFileExists(
            APPPATH . 'models/Pengumuman_model.php',
            'Pengumuman_model.php must exist in models/'
        );
    }

    public function testPengumumanModelClassExists()
    {
        $this->assertTrue(
            class_exists('Pengumuman_model'),
            'Pengumuman_model class must be loadable'
        );
    }

    public function testPengumumanModelHasRequiredMethods()
    {
        $reflection = new ReflectionClass('Pengumuman_model');
        $this->assertTrue($reflection->hasMethod('getDaftarPengumuman'), 'Must have getDaftarPengumuman');
        $this->assertTrue($reflection->hasMethod('tambahPengumuman'), 'Must have tambahPengumuman');
        $this->assertTrue($reflection->hasMethod('hapusPengumuman'), 'Must have hapusPengumuman');
    }

    // ── Admin_model Uses Traits ─────────────────────────────────────

    public function testAdminModelUsesTraits()
    {
        $reflection = new ReflectionClass('Admin_model');
        $traits = $reflection->getTraitNames();

        $this->assertContains('AdminPendaftarTrait', $traits, 'Admin_model must use AdminPendaftarTrait');
        $this->assertContains('AdminPembayaranTrait', $traits, 'Admin_model must use AdminPembayaranTrait');
        $this->assertContains('AdminPerpanjanganTrait', $traits, 'Admin_model must use AdminPerpanjanganTrait');
        $this->assertContains('AdminManagementTrait', $traits, 'Admin_model must use AdminManagementTrait');
    }

    // ── Admin_model Retains All Original Public Methods ─────────────

    public function testAdminModelRetainsAllOriginalMethods()
    {
        $reflection = new ReflectionClass('Admin_model');

        $required_methods = [
            'hitungJumlahAnggota', 'hitungBelumValidasi', 'hitungPendaftarBaru',
            'getPembayaranMenunggu', 'terimaPendaftaran', 'tolakPendaftaran',
            'hapusPendaftar', 'getPembayaranPerpanjanganMenunggu',
            'setujuiPerpanjangan', 'tolakPerpanjangan',
            'getLaporanPembayaran', 'getRekapBulanan', 'getRekapPerpanjangan',
            'getAllPengguna', 'updateRole', 'updateAktif',
            'getAllPendaftar', 'resetPasswordPendaftar', 'getPendaftarById',
            'generateNomorAnggota', 'getPembayaranById', 'getPembayaranByTahun',
            'getPendaftarNonAdmin', 'getPengaturan', 'updateInfoDashboard',
            'updatePendaftar', 'hitungExpiryPerpanjangan',
            'tambahAdmin', 'getAdminById', 'updateAdmin', 'hapusAdmin', 'getDaftarAdmin',
            'perpanjanganKtaDiajukan',
        ];

        foreach ($required_methods as $method) {
            $this->assertTrue(
                $reflection->hasMethod($method),
                "Admin_model must still have method: {$method}"
            );
        }
    }

    // ── Admin_model Does NOT Have Pengumuman/Lokasi Methods Directly ─

    public function testAdminModelDelegatesPengumumanMethods()
    {
        $reflection = new ReflectionClass('Admin_model');
        $this->assertFalse(
            $reflection->hasMethod('getDaftarPengumuman'),
            'Admin_model should no longer have getDaftarPengumuman (moved to Pengumuman_model)'
        );
        $this->assertFalse(
            $reflection->hasMethod('tambahPengumuman'),
            'Admin_model should no longer have tambahPengumuman (moved to Pengumuman_model)'
        );
        $this->assertFalse(
            $reflection->hasMethod('hapusPengumuman'),
            'Admin_model should no longer have hapusPengumuman (moved to Pengumuman_model)'
        );
    }

    public function testAdminModelDelegatesLokasiMethods()
    {
        $reflection = new ReflectionClass('Admin_model');
        $this->assertFalse(
            $reflection->hasMethod('tambahLokasi'),
            'Admin_model should no longer have tambahLokasi (moved to Lokasi_model)'
        );
        $this->assertFalse(
            $reflection->hasMethod('hapusLokasi'),
            'Admin_model should no longer have hapusLokasi (moved to Lokasi_model)'
        );
    }

    // ── Lokasi_model Has Insert & Delete ────────────────────────────

    public function testLokasiModelHasInsertAndDeleteMethods()
    {
        $reflection = new ReflectionClass('Lokasi_model');
        $this->assertTrue($reflection->hasMethod('insert'), 'Lokasi_model must have insert method');
        $this->assertTrue($reflection->hasMethod('delete'), 'Lokasi_model must have delete method');
    }

    // ── Admin_model Line Count Check ────────────────────────────────

    public function testAdminModelIsSignificantlyShorter()
    {
        $content = file_get_contents(APPPATH . 'models/Admin_model.php');
        $lineCount = count(explode("\n", $content));
        $this->assertLessThan(
            50,
            $lineCount,
            "Admin_model.php should be under 50 lines after refactoring (currently {$lineCount})"
        );
    }

    // ── Expiry Calculation Still Works Via Traits ────────────────────

    public function testExpiryPerpanjanganStillWorksAfterRefactoring()
    {
        $model = new Admin_model();

        $futureDate = '2028-06-01';
        $calculatedFuture = $model->hitungExpiryPerpanjangan($futureDate);
        $this->assertEquals('2030-06-01', $calculatedFuture);

        $pastDate = '2020-01-01';
        $calculatedPast = $model->hitungExpiryPerpanjangan($pastDate);
        $expectedPast = date('Y-m-d', strtotime('+2 years'));
        $this->assertEquals($expectedPast, $calculatedPast);
    }

    // ── Controller File Size ────────────────────────────────────────

    public function testAdminControllerIsSignificantlyShorter()
    {
        $content = file_get_contents(APPPATH . 'controllers/Admin.php');
        $lineCount = count(explode("\n", $content));
        $this->assertLessThan(
            80,
            $lineCount,
            "Admin.php controller should be under 80 lines after refactoring (currently {$lineCount})"
        );
    }
}
