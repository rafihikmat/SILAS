<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminLaporanTrait
 * Method terkait laporan, rekap bulanan, dan PDF generation.
 */
trait AdminLaporanTrait
{
    public function laporan()
    {
        $data['title'] = 'Laporan & Rekap Keanggotaan';
        $tahun = $this->input->get('tahun') ?? date('Y');

        $data['pendaftar'] = $this->getUserData();
        $data['laporan'] = $this->Admin_model->getLaporanPembayaran($tahun);
        $data['rekap_bulanan'] = $this->Admin_model->getRekapBulanan($tahun);
        $data['tahun'] = $tahun;

        $this->loadViews('admin/laporan', $data);
    }

    public function laporan_pdf()
    {
        $tahun = $this->input->get('tahun') ?? date('Y');

        $data['title'] = 'Laporan & Rekap PDF - Tahun ' . $tahun;
        $data['laporan'] = $this->Admin_model->getLaporanPembayaran($tahun);
        $data['tahun'] = $tahun;

        generate_pdf('admin/laporan_pdf', $data, "laporan_pembayaran_$tahun.pdf", 'A4', 'portrait');
    }

    public function rekap_bulanan()
    {
        $tahun = $this->input->get('tahun') ?? date('Y');

        $data['title'] = 'Rekap Bulanan';
        $data['rekap_bulanan'] = $this->Admin_model->getRekapBulanan($tahun);

        $this->loadViews('admin/rekap_bulanan', $data);
    }

    public function rekap_bulanan_pdf()
    {
        $data['title'] = 'Rekap Bulanan';
        $data['pendaftar'] = $this->getUserData();

        $tahun = $this->input->get('tahun', true) ?? date('Y');
        $data['tahun'] = $tahun;
        $data['rekap_bulanan'] = $this->Admin_model->getRekapBulanan($tahun);

        generate_pdf('admin/rekap_bulanan_pdf', $data, 'Rekap_Bulanan_' . $tahun . '.pdf', 'A4', 'portrait');
    }

    public function rekap_pembayaran($tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        $data['pembayaran'] = $this->Admin_model->getPembayaranByTahun($tahun);
        $data['tahun'] = $tahun;

        generate_pdf('admin/rekap_pembayaran_pdf', $data, "rekap_pembayaran_$tahun.pdf", 'A4', 'landscape');
    }

    public function rekap_perpanjangan()
    {
        $data['title'] = 'Rekap Bulanan Perpanjangan';
        $tahun = $this->input->get('tahun') ?? date('Y');
        $data['rekap'] = $this->Admin_model->getRekapPerpanjangan($tahun);
        $this->loadViews('admin/rekap_perpanjangan', $data);
    }

    public function laporan_pdf_perpanjangan()
    {
        $data['title'] = 'Laporan Rekap Perpanjangan';
        $tahun = $this->input->get('tahun', true) ?? date('Y');
        $data['tahun'] = $tahun;
        $data['rekap'] = $this->Admin_model->getRekapPerpanjangan($tahun);

        generate_pdf('admin/pdf_rekap_perpanjangan', $data, "Rekap_Perpanjangan_KTA_$tahun.pdf", 'A4', 'portrait');
    }
}
