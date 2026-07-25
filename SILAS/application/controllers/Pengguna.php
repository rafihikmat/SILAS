<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('email')) {
            redirect('auth');
        }

        $this->load->model('Pengguna_model');
        $this->load->model('Agenda_model');
        $this->load->model('Struktur_model');

        $pendaftar = $this->Pengguna_model->getByEmail($this->session->userdata('email'));
        if (!empty($pendaftar['kta_berlaku_hingga']) && strtotime($pendaftar['kta_berlaku_hingga']) < time()) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Masa berlaku akun Anda telah habis. Silakan hubungi admin untuk memperpanjang masa berlaku.</div>');
            redirect('auth/logout');
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['pendaftar'] = $this->getUserData();
        $data['agenda'] = $this->Agenda_model->getAll();

        $data['anggota_aktif'] = $this->Pengguna_model->getAnggotaAktif();
        $data['jumlah_anggota'] = count($data['anggota_aktif']);

        $data['lokasi_terbaru'] = $this->Pengguna_model->getLokasiTerbaru();
        $data['pengurus_terbaru'] = $this->Struktur_model->getAll();
        $data['pengumuman_terbaru'] = $this->Pengguna_model->getPengumumanTerbaru();

        $this->loadViews('pengguna/index', $data);
    }

    public function myprofile()
    {
        $data['title'] = 'My Profile';
        $data['pendaftar'] = $this->getUserData();
        $data['pengumuman'] = $this->Pengguna_model->getPengumuman();
        $data['status_pembayaran'] = $data['pendaftar']['status_pembayaran'] ?? '';

        $this->loadViews('pengguna/myprofile', $data);
    }

    public function edit()
    {
        $data['title'] = 'Edit Data Pribadi';
        $data['pendaftar'] = $this->getUserData();

        $this->loadViews('pengguna/edit_profile', $data);
    }

    public function update_data()
    {
        $email = $this->session->userdata('email');
        $pendaftar = $this->getUserData();

        $data = [
            'nama' => $this->input->post('nama'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'telepon' => $this->input->post('telepon'),
            'status' => $this->input->post('status'),
            'minat' => $this->input->post('minat')
        ];

        if (!empty($_FILES['foto_diri']['name'])) {
            $config['upload_path'] = './uploads/foto_diri/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 4096;
            $config['encrypt_name'] = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            if (!isset($this->upload)) {
                $this->load->library('upload');
            }
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto_diri')) {
                $foto_baru = $this->upload->data('file_name');

                if (!empty($pendaftar['foto_diri']) && file_exists('./uploads/foto_diri/' . $pendaftar['foto_diri'])) {
                    @unlink('./uploads/foto_diri/' . $pendaftar['foto_diri']);
                }

                $data['foto_diri'] = $foto_baru;
            } else {
                $error = strip_tags($this->upload->display_errors());
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal mengunggah foto: ' . $error . '</div>');
                redirect('pengguna/edit');
                return;
            }
        }

        $password_lama = $this->input->post('password_lama');
        $password_baru = $this->input->post('password_baru');
        $konfirmasi = $this->input->post('konfirmasi_password');

        if (!empty($password_lama) || !empty($password_baru) || !empty($konfirmasi)) {
            if (!password_verify($password_lama, $pendaftar['password'])) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password lama salah!</div>');
                redirect('pengguna/edit');
                return;
            }

            if ($password_baru !== $konfirmasi) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Konfirmasi password tidak cocok!</div>');
                redirect('pengguna/edit');
                return;
            }

            if (strlen($password_baru) < 6) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password baru minimal 6 karakter!</div>');
                redirect('pengguna/edit');
                return;
            }

            $data['password'] = password_hash($password_baru, PASSWORD_DEFAULT);
        }

        $this->Pengguna_model->updateProfil($email, $data);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Data pribadi berhasil diperbarui!</div>');
        redirect('pengguna/myprofile');
    }

    public function riwayat()
    {
        $pendaftar = $this->getUserData();

        if (!$pendaftar) {
            show_error('Data pendaftar tidak ditemukan.');
            return;
        }

        $data['riwayat'] = $this->Pengguna_model->getRiwayatPembayaran($pendaftar['id']);
        $data['title'] = 'Riwayat Pembayaran';
        $data['pendaftar'] = $pendaftar;

        $this->loadViews('pengguna/riwayat', $data);
    }

    public function cetak_kta()
    {
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }

        $data['pendaftar'] = $this->getUserData();

        if (!empty($data['pendaftar']['kta_berlaku_hingga'])) {
            $tanggal_expired = strtotime($data['pendaftar']['kta_berlaku_hingga']);
            if ($tanggal_expired < time()) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">KTA Anda sudah expired dan tidak bisa dicetak.</div>');
                redirect('pengguna/unduh_kta');
                return;
            }
        }

        generate_pdf('pengguna/kta_pdf', $data, "kta_" . $data['pendaftar']['nama'] . ".pdf", 'A4', 'portrait');
    }

    public function unduh_kta()
    {
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }

        $data['title'] = 'Kartu Anggota';
        $data['pendaftar'] = $this->getUserData();

        $this->loadViews('pengguna/unduh_kta', $data);
    }

    private function getUserData()
    {
        return $this->Pengguna_model->getByEmail($this->session->userdata('email'));
    }

    private function loadViews($view, $data = [])
    {
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/topbar', $data);
        $this->load->view($view, $data);
        $this->load->view('template/footer');
    }
}