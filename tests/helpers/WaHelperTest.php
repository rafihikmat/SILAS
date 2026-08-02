<?php
use PHPUnit\Framework\TestCase;

class WaHelperTest extends TestCase
{
    public function testFormatWaNumberLocalFormat()
    {
        $input = '08812251733';
        $expected = '628812251733';
        $this->assertEquals($expected, format_wa_number($input));
    }

    public function testFormatWaNumberInternationalFormat()
    {
        $input = '628812251733';
        $expected = '628812251733';
        $this->assertEquals($expected, format_wa_number($input));
    }

    public function testFormatWaNumberEmptyInput()
    {
        $this->assertEquals('', format_wa_number(''));
        $this->assertEquals('', format_wa_number(null));
    }

    public function testGenerateWaLink()
    {
        $phone = '08123456789';
        $message = 'Selamat Budi, pembayaran Anda diterima.';
        $link = generate_wa_link($phone, $message);

        $this->assertStringStartsWith('https://wa.me/628123456789?text=', $link);
        $this->assertStringContainsString(urlencode($message), $link);
    }
}
