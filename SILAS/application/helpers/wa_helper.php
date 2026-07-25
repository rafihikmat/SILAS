<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('format_wa_number')) {
    /**
     * Format nomor hp dari format lokal (08xxx) ke internasional (628xxx).
     *
     * @param string $phone
     * @return string
     */
    function format_wa_number($phone)
    {
        $phone = trim((string)$phone);
        if (empty($phone)) {
            return '';
        }
        return preg_replace('/^0/', '62', $phone);
    }
}

if (!function_exists('generate_wa_link')) {
    /**
     * Buat URL link WhatsApp API dengan pesan yang terencode.
     *
     * @param string $phone
     * @param string $message
     * @return string
     */
    function generate_wa_link($phone, $message)
    {
        $formatted_phone = format_wa_number($phone);
        return 'https://wa.me/' . $formatted_phone . '?text=' . urlencode($message);
    }
}
