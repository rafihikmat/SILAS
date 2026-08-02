<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminDashboardTrait
 * Method terkait dashboard admin dan pengaturan info dashboard.
 */
trait AdminDashboardTrait
{
    public function index()
    {
        $data['title'] = 'Dashboard Admin';
        $data['pendaftar'] = $this->getUserData();
        $data['agenda'] = $this->Agenda_model->getAll();
        $data['galeri'] = $this->Gallery_model->get_all();
        $data['konten'] = $this->Konten_model->getSemuaKonten();
        $data['jumlah_anggota'] = $this->Admin_model->hitungJumlahAnggota();
        $data['belum_validasi'] = $this->Admin_model->hitungBelumValidasi();
        $data['pendaftar_baru'] = $this->Admin_model->hitungPendaftarBaru();

        $data['pengurus_terbaru'] = $this->Struktur_model->getPengurusTerbaru(5);
        $data['struktur'] = $this->Struktur_model->getAll();

        $data['lokasi_terbaru'] = $this->Lokasi_model->getTerbaru();
        $data['pengumuman_terbaru'] = $this->Pengguna_model->getPengumumanTerbaru();
        $data['konten_tentang'] = $this->Tentang_model->getSemuaTentang();

        $this->loadViews('admin/index', $data);
    }

    public function edit_info_dashboard()
    {
        $data['title'] = 'Edit Info Dashboard';
        $data['info'] = $this->Admin_model->getPengaturan();
        $data['user'] = $this->getUserData();

        if ($this->input->post('submit')) {
            $this->Admin_model->updateInfoDashboard($this->input->post('info'));
            $this->session->set_flashdata('message', '<div class="alert alert-success">Info dashboard diperbarui.</div>');
            redirect('admin');
        }

        $this->loadViews('admin/edit_info_dashboard', $data);
    }
}
