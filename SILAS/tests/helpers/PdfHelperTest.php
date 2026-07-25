<?php
use PHPUnit\Framework\TestCase;

class PdfHelperTest extends TestCase
{
    public function testPdfHelperFunctionExists()
    {
        $this->assertTrue(function_exists('generate_pdf'));
    }

    public function testDompdfClassAvailable()
    {
        $this->assertTrue(class_exists('Dompdf\Dompdf'));
    }
}
