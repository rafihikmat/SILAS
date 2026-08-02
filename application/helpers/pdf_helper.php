<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dompdf\Dompdf;

if (!function_exists('generate_pdf')) {
    /**
     * Render view dan output file PDF menggunakan Dompdf.
     *
     * @param string $view_name Name of the view file to render
     * @param array $data Data array passed to the view
     * @param string $filename Downloadable filename (e.g. 'laporan.pdf')
     * @param string $paper Paper size ('A4', 'letter', etc.)
     * @param string $orientation Paper orientation ('portrait' or 'landscape')
     * @param bool $attachment Stream as download attachment or inline browser preview
     * @return void
     */
    function generate_pdf($view_name, $data = [], $filename = 'document.pdf', $paper = 'A4', $orientation = 'portrait', $attachment = false)
    {
        $CI = get_instance();
        $html = $CI->load->view($view_name, $data, true);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        $dompdf->stream($filename, array("Attachment" => $attachment));
    }
}
