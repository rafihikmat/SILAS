<?php
use PHPUnit\Framework\TestCase;

class AdminControllerIntegrityTest extends TestCase
{
    public function testAdminControllerHasNoDirectDbCalls()
    {
        $controllerPath = APPPATH . 'controllers/Admin.php';
        $content = file_get_contents($controllerPath);

        $this->assertStringNotContainsString('$this->db->', $content, 'Admin controller must not call $this->db directly');
    }

    public function testAdminModelHasRequiredRefactoredMethods()
    {
        $reflection = new ReflectionClass('Admin_model');

        $this->assertTrue($reflection->hasMethod('generateNomorAnggota'), 'Admin_model must have generateNomorAnggota method');
        $this->assertTrue($reflection->hasMethod('getPembayaranById'), 'Admin_model must have getPembayaranById method');
        $this->assertTrue($reflection->hasMethod('getPembayaranByTahun'), 'Admin_model must have getPembayaranByTahun method');
        $this->assertTrue($reflection->hasMethod('getPendaftarNonAdmin'), 'Admin_model must have getPendaftarNonAdmin method');
        $this->assertTrue($reflection->hasMethod('getPengaturan'), 'Admin_model must have getPengaturan method');
        $this->assertTrue($reflection->hasMethod('updateInfoDashboard'), 'Admin_model must have updateInfoDashboard method');
        $this->assertTrue($reflection->hasMethod('updatePendaftar'), 'Admin_model must have updatePendaftar method');
        $this->assertTrue($reflection->hasMethod('hitungExpiryPerpanjangan'), 'Admin_model must have hitungExpiryPerpanjangan method');
    }

    public function testLokasiModelHasGetAllMethod()
    {
        $reflection = new ReflectionClass('Lokasi_model');
        $this->assertTrue($reflection->hasMethod('getAll'), 'Lokasi_model must have getAll method');
    }

    public function testExpiryPerpanjanganLogic()
    {
        $model = new Admin_model();

        // Future expiration date -> should add 2 years to that date
        $futureDate = '2028-06-01';
        $calculatedFuture = $model->hitungExpiryPerpanjangan($futureDate);
        $this->assertEquals('2030-06-01', $calculatedFuture);

        // Past expiration date -> should add 2 years from today
        $pastDate = '2020-01-01';
        $calculatedPast = $model->hitungExpiryPerpanjangan($pastDate);
        $expectedPast = date('Y-m-d', strtotime('+2 years'));
        $this->assertEquals($expectedPast, $calculatedPast);
    }
}
