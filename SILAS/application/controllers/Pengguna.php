<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;


class Pengguna extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }

        // Load semua model yang digunakan
        $this->load->model('Pengguna_model');
        $this->load->model('Agenda_model'); // ✅ Tambahkan baris ini

        // Cek masa berlaku akun
        $pendaftar = $this->Pengguna_model->getByEmail($this->session->userdata('email'));
        if (!empty($pendaftar['kta_berlaku_hingga']) && strtotime($pendaftar['kta_berlaku_hingga']) < time()) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Masa berlaku akun Anda telah habis. Silakan hubungi admin untuk memperpanjang masa berlaku.</div>');
            redirect('auth/logout');
        }
    }

    public function index()
    {
        $data['agenda'] = $this->Agenda_model->getAll();
        $this->load->model('Agenda_model');
        $this->load->model('Pengguna_model');

        $data['title'] = 'Dashboard';
        $data['pendaftar'] = $this->getUserData();
        $user_id = $data['pendaftar']['id'];

        // Anggota aktif
        $this->db->where('is_active', 1);
        $this->db->where('role_id !=', 1); // Admin tidak dihitung
        $data['anggota_aktif'] = $this->db->get('pendaftar')->result_array();

        // Jumlah anggota aktif
        $data['jumlah_anggota'] = count($data['anggota_aktif']);

        // Lokasi, pengurus, pengumuman terbaru
        $data['lokasi_terbaru'] = $this->db->order_by('id_lokasi', 'DESC')->limit(1)->get('lokasi')->row_array();

        $data['pengurus_terbaru'] = $this->db
            ->order_by('divisi', 'ASC') // atau 'id' jika tidak ada urutan
            ->get('struktur_pengurus')
            ->result(); // ambil banyak data

        $data['pengumuman_terbaru'] = $this->db->order_by('id_pengumuman', 'DESC')->limit(1)->get('pengumuman')->row_array();


        // Load ke view
        $this->loadViews('pengguna/index', $data);
    }

    public function myprofile()
    {
        $data['title'] = 'My Profile';
        $data['pendaftar'] = $this->getUserData();
        $data['pengumuman'] = $this->Pengguna_model->getPengumuman();

        // Ambil ID dari pendaftar
        $pendaftar_id = $data['pendaftar']['id'];
        $data['status_pembayaran'] = $data['pendaftar']['status_pembayaran'];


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

        // Data dasar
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
            $config['max_size'] = 4096; // dinaikkan jadi 4MB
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

                // Hapus foto lama
                if (!empty($pendaftar['foto_diri']) && file_exists('./uploads/foto_diri/' . $pendaftar['foto_diri'])) {
                    unlink('./uploads/foto_diri/' . $pendaftar['foto_diri']);
                }

                $data['foto_diri'] = $foto_baru;
            } else {
                echo $this->upload->display_errors(); // debug error di browser
                exit;
            }
        }
        // Ganti password jika diisi
        $password_lama = $this->input->post('password_lama');
        $password_baru = $this->input->post('password_baru');
        $konfirmasi = $this->input->post('konfirmasi_password');

        if (!empty($password_lama) || !empty($password_baru) || !empty($konfirmasi)) {
            if (!password_verify($password_lama, $pendaftar['password'])) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password lama salah!</div>');
                redirect('pengguna/edit');
            }

            if ($password_baru !== $konfirmasi) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Konfirmasi password tidak cocok!</div>');
                redirect('pengguna/edit');
            }

            if (strlen($password_baru) < 6) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password baru minimal 6 karakter!</div>');
                redirect('pengguna/edit');
            }

            $data['password'] = password_hash($password_baru, PASSWORD_DEFAULT);
        }

        $this->db->where('email', $email);
        $this->db->update('pendaftar', $data);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Data pribadi berhasil diperbarui!</div>');
        redirect('pengguna/myprofile');
    }

    public function riwayat()
    {
        $email = $this->session->userdata('email');
        $pendaftar = $this->db->get_where('pendaftar', ['email' => $email])->row_array();

        if (!$pendaftar) {
            show_error('Data pendaftar tidak ditemukan.');
            return;
        }

        $pendaftar_id = $pendaftar['id'];
        $this->db->where('pendaftar_id', $pendaftar_id);
        $data['riwayat'] = $this->db->get('pembayaran')->result_array();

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

        // Cek masa berlaku KTA
        if (!empty($data['pendaftar']['kta_berlaku_hingga'])) {
            $tanggal_expired = strtotime($data['pendaftar']['kta_berlaku_hingga']);
            if ($tanggal_expired < time()) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">KTA Anda sudah expired dan tidak bisa dicetak.</div>');
                redirect('pengguna/unduh_kta');
                return;
            }
        }

        $html = $this->load->view('pengguna/kta_pdf', $data, true); // <== true = return string

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->set_option('isRemoteEnabled', true); // jika mau jaga2 url
        $dompdf->setPaper('A4', 'potret');
        $dompdf->render();
        $dompdf->stream("kta_" . $data['pendaftar']['nama'] . ".pdf", array("Attachment" => false));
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


    // Helper internal
    private function getUserData()
    {
        return $this->db->get_where('pendaftar', ['email' => $this->session->userdata('email')])->row_array();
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