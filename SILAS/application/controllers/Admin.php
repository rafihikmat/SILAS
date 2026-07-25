<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();

        $this->load->model('Admin_model');
        $this->load->model('Lokasi_model');
        $this->load->model('Agenda_model');
        $this->load->model('Konten_model');
        $this->load->model('Struktur_model');
        $this->load->model('Gallery_model');
        $this->load->model('Tentang_model');
        $this->load->model('Pengguna_model');
    }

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

    public function verifikasi()
    {
        $data['title'] = 'Verifikasi Pembayaran';
        $data['pendaftar'] = $this->getUserData();
        $data['pembayaran_menunggu'] = $this->Admin_model->getPembayaranMenunggu();

        $aksi = $this->input->get('aksi');
        $id = $this->input->get('id');

        if ($aksi && $id) {
            $this->_prosesVerifikasi($aksi, $id);
        }

        $this->loadViews('admin/verifikasi', $data);
    }

    private function _prosesVerifikasi($aksi, $id)
    {
        $pendaftar = $this->Admin_model->getPendaftarById($id);
        if (!$pendaftar) {
            redirect('admin/verifikasi');
            return;
        }

        if ($aksi === 'terima') {
            $data_bayar = [
                'pendaftar_id' => $id,
                'jenis_pembayaran' => 'KTA Baru',
                'tanggal_pembayaran' => date('Y-m-d'),
                'bulan' => date('n'),
                'tahun' => date('Y'),
                'jumlah' => 100000,
                'metode' => 'Manual',
                'status' => 'Diterima',
                'bukti' => $pendaftar['bukti']
            ];

            $kta_berlaku = date('Y-m-d', strtotime('+2 years'));
            $nomor_anggota = null;

            if (empty($pendaftar['nomor_anggota'])) {
                $nomor_anggota = $this->Admin_model->generateNomorAnggota($pendaftar['tanggal_daftar']);
            }

            $this->Admin_model->terimaPendaftaran($id, $data_bayar, $kta_berlaku, $nomor_anggota);

            $updated_pendaftar = $this->Admin_model->getPendaftarById($id);
            $pesan = "Selamat {$updated_pendaftar['nama']}, pembayaran Anda telah diterima. Nomor anggota Anda: {$updated_pendaftar['nomor_anggota']}. Masa berlaku KTA hingga {$updated_pendaftar['kta_berlaku_hingga']}.";
            $wa_link = generate_wa_link($updated_pendaftar['telepon'], $pesan);

            $this->session->set_flashdata('message', '<div class="alert alert-success">Pendaftaran telah diterima dan nomor anggota telah diberikan.</div>');
            redirect($wa_link);

        } elseif ($aksi === 'tolak') {
            $this->Admin_model->tolakPendaftaran($id);

            $pesan = "Mohon maaf {$pendaftar['nama']}, pembayaran Anda ditolak. Silakan unggah ulang bukti pembayaran yang benar.";
            $wa_link = generate_wa_link($pendaftar['telepon'], $pesan);

            $this->session->set_flashdata('message', '<div class="alert alert-danger">Pendaftaran ditolak. Notifikasi telah dikirim via WhatsApp.</div>');
            redirect($wa_link);
        }

        redirect('admin/verifikasi');
    }

    public function hapus_pendaftar($id)
    {
        $this->Admin_model->hapusPendaftar($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Pendaftar telah dihapus permanen.</div>');
        redirect('admin/verifikasi');
    }

    public function verifikasi_perpanjangan()
    {
        $data['title'] = 'Verifikasi Perpanjangan KTA';
        $data['perpanjangan'] = $this->Admin_model->getPembayaranPerpanjanganMenunggu();
        $this->loadViews('admin/verifikasi_perpanjangan', $data);
    }

    public function setujui_perpanjangan($id_pembayaran)
    {
        $bayar = $this->Admin_model->getPembayaranById($id_pembayaran);

        if ($bayar) {
            $pendaftar = $this->Admin_model->getPendaftarById($bayar['pendaftar_id']);
            $tanggal_lama = $pendaftar['kta_berlaku_hingga'] ?? null;
            $new_expiry = $this->Admin_model->hitungExpiryPerpanjangan($tanggal_lama);

            $this->Admin_model->setujuiPerpanjangan($id_pembayaran, $pendaftar['id'], $new_expiry);

            $pesan = "Halo {$pendaftar['nama']}, perpanjangan KTA Anda telah diterima. Masa berlaku KTA baru hingga *{$new_expiry}*. Terima kasih telah memperpanjang keanggotaan SILAS.";
            $wa_link = generate_wa_link($pendaftar['telepon'], $pesan);

            $this->session->set_flashdata('success', 'Perpanjangan disetujui dan notifikasi WA dikirim.');
            redirect($wa_link);
        }

        $this->session->set_flashdata('error', 'Data perpanjangan tidak ditemukan.');
        redirect('admin/verifikasi_perpanjangan');
    }

    public function tolak_perpanjangan($id_pembayaran)
    {
        $bayar = $this->Admin_model->getPembayaranById($id_pembayaran);

        if ($bayar) {
            $this->Admin_model->tolakPerpanjangan($id_pembayaran);

            $pendaftar = $this->Admin_model->getPendaftarById($bayar['pendaftar_id']);
            $pesan = "Halo {$pendaftar['nama']}, mohon maaf, permintaan perpanjangan KTA Anda *ditolak*. Silakan hubungi admin SILAS untuk info lebih lanjut.";
            $wa_link = generate_wa_link($pendaftar['telepon'], $pesan);

            $this->session->set_flashdata('error', 'Perpanjangan ditolak dan notifikasi dikirim.');
            redirect($wa_link);
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('admin/verifikasi_perpanjangan');
        }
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

    public function statistik_keanggotaan()
    {
        $data['anggota'] = $this->Admin_model->getAllPendaftar();
        $data['title'] = 'Statistik Keanggotaan';

        $this->loadViews('admin/statistik_keanggotaan', $data);
    }

    public function pendaftaran()
    {
        $data['title'] = 'Manajemen Pendaftaran';
        $data['pendaftar'] = $this->Admin_model->getPendaftarNonAdmin();
        $data['user'] = $this->getUserData();

        $this->loadViews('admin/pendaftaran', $data);
    }

    public function agenda()
    {
        $data['title'] = 'Agenda & Kegiatan';
        $data['pendaftar'] = $this->getUserData();
        $data['agenda'] = $this->Agenda_model->getAll();

        $this->loadViews('admin/agenda', $data);
    }

    public function tambah_agenda()
    {
        $nama_kegiatan = $this->input->post('nama_kegiatan');
        $tanggal = $this->input->post('tanggal');
        $lokasi = $this->input->post('lokasi');
        $deskripsi = $this->input->post('deskripsi');

        $this->form_validation->set_rules('nama_kegiatan', 'Nama Kegiatan', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('error', validation_errors('<div class="alert alert-danger">', '</div>'));
            redirect('admin/agenda');
        } else {
            $data = [
                'nama_kegiatan' => $nama_kegiatan,
                'tanggal' => $tanggal,
                'lokasi' => $lokasi,
                'deskripsi' => $deskripsi
            ];

            $this->Agenda_model->insert($data);

            $this->session->set_flashdata('message', '<div class="alert alert-success">Agenda berhasil ditambahkan!</div>');
            redirect('admin/agenda');
        }
    }

    public function hapus_agenda($id)
    {
        $this->Agenda_model->delete($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Agenda telah dihapus.</div>');
        redirect('admin/agenda');
    }

    public function pengguna()
    {
        $data['title'] = 'Hak Akses Pengguna';
        $data['pendaftar'] = $this->getUserData();
        $data['pengguna'] = $this->Admin_model->getAllPengguna();

        $this->loadViews('admin/pengguna', $data);
    }

    public function ubah_role($id, $role_id)
    {
        if (in_array($role_id, [1, 2])) {
            $this->Admin_model->updateRole($id, $role_id);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Role pengguna berhasil diubah.</div>');
        }
        redirect('admin/pengguna');
    }

    public function ubah_status($id, $status)
    {
        $this->Admin_model->updateAktif($id, $status);
        $this->session->set_flashdata('message', '<div class="alert alert-info">Status pengguna diperbarui.</div>');
        redirect('admin/pengguna');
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

    public function edit_anggota($id)
    {
        $data['title'] = 'Edit Anggota';
        $data['anggota'] = $this->Admin_model->getPendaftarById($id);
        $data['user'] = $this->getUserData();

        if ($this->input->post('submit')) {
            $update = [
                'nama' => $this->input->post('nama'),
                'telepon' => $this->input->post('telepon'),
                'minat' => $this->input->post('minat')
            ];
            $this->Admin_model->updatePendaftar($id, $update);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data anggota diperbarui.</div>');
            redirect('admin/pendaftaran');
        }

        $this->loadViews('admin/edit_anggota', $data);
    }

    public function edit_lokasi($id)
    {
        $data['title'] = 'Edit Lokasi';
        $data['lokasi'] = $this->Lokasi_model->getById($id);
        $data['user'] = $this->getUserData();

        if ($this->input->post('submit')) {
            $update = [
                'nama_lokasi' => $this->input->post('nama_lokasi'),
                'waktu_update' => date('Y-m-d H:i:s')
            ];
            $this->Lokasi_model->update($id, $update);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Lokasi berhasil diperbarui.</div>');
            redirect('admin/lokasi');
        }

        $this->loadViews('admin/edit_lokasi', $data);
    }

    public function edit_agenda($id)
    {
        $data['title'] = 'Edit Agenda';
        $data['agenda'] = $this->Agenda_model->getById($id);

        if (!$data['agenda']) {
            show_404();
        }

        $this->loadViews('admin/edit_agenda', $data);
    }

    public function update_agenda($id)
    {
        $agenda = $this->Agenda_model->getById($id);
        if (!$agenda) {
            show_404();
        }

        $nama_kegiatan = $this->input->post('nama_kegiatan') ?: $agenda->nama_kegiatan;
        $tanggal = $this->input->post('tanggal') ?: $agenda->tanggal;
        $lokasi = $this->input->post('lokasi') ?: $agenda->lokasi;
        $deskripsi = $this->input->post('deskripsi');

        $data = [
            'nama_kegiatan' => $nama_kegiatan,
            'tanggal' => $tanggal,
            'lokasi' => $lokasi,
            'deskripsi' => $deskripsi
        ];

        $this->Agenda_model->update($id, $data);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Agenda berhasil diperbarui.</div>');
        redirect('admin/agenda');
    }

    public function reset_password()
    {
        $data['title'] = 'Reset Password Pendaftar';
        $data['pendaftar'] = $this->Admin_model->getAllPendaftar();

        $this->loadViews('admin/reset_password', $data);
    }

    public function reset_password_action($id)
    {
        $default_password = password_hash('SILAS123', PASSWORD_DEFAULT);
        $this->Admin_model->resetPasswordPendaftar($id, $default_password);

        $pendaftar = $this->Admin_model->getPendaftarById($id);
        $pesan = "Halo {$pendaftar['nama']}, password akun Anda telah direset menjadi 'SILAS123'. Silakan gunakan password baru tersebut untuk login. Terima kasih.";
        $wa_link = generate_wa_link($pendaftar['telepon'], $pesan);

        redirect($wa_link);
    }

    private function getUserData()
    {
        return $this->Pengguna_model->getByEmail($this->session->userdata('email'));
    }

    private function loadViews($view, $data = [], $with_layout = true)
    {
        if (!is_array($data)) {
            $data = [];
        }

        if (!isset($data['user']) || $data['user'] == null) {
            $data['user'] = $this->getUserData();
        }

        if ($with_layout) {
            $this->load->view('template/header', $data);
            $this->load->view('template/sidebar_admin', $data);
            $this->load->view('template/topbar_admin', $data);
        }

        $this->load->view($view, $data);

        if ($with_layout) {
            $this->load->view('template/footer');
        }
    }

    public function lokasi()
    {
        $data['title'] = 'Kelola Lokasi';
        $data['lokasi'] = $this->Lokasi_model->getAll();
        $this->loadViews('admin/lokasi', $data);
    }

    public function tambah_lokasi()
    {
        $data['title'] = 'Tambah Lokasi';
        $data['user'] = $this->getUserData();

        $this->form_validation->set_rules('nama_lokasi', 'Nama Lokasi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->loadViews('admin/tambah_lokasi', $data);
        } else {
            $data_insert = [
                'nama_lokasi' => $this->input->post('nama_lokasi', true),
                'waktu_update' => date('Y-m-d H:i:s')
            ];

            $this->Admin_model->tambahLokasi($data_insert);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Lokasi berhasil ditambahkan!</div>');
            redirect('admin/lokasi');
        }
    }

    public function hapus_lokasi($id)
    {
        $this->Admin_model->hapusLokasi($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Lokasi telah dihapus.</div>');
        redirect('admin/lokasi');
    }

    public function daftar_pengumuman()
    {
        $data['title'] = 'Kelola Pengumuman';
        $data['pengumuman'] = $this->Admin_model->getDaftarPengumuman();
        $this->loadViews('admin/daftar_pengumuman', $data);
    }

    public function tambah_pengumuman()
    {
        $data['title'] = 'Tambah Pengumuman';
        $data['user'] = $this->getUserData();

        $this->form_validation->set_rules('pesan', 'Pesan', 'required');

        if ($this->form_validation->run() == false) {
            $this->loadViews('admin/tambah_pengumuman', $data);
        } else {
            $this->Admin_model->tambahPengumuman([
                'pesan' => $this->input->post('pesan', true),
                'waktu' => date('Y-m-d H:i:s')
            ]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Pengumuman berhasil ditambahkan.</div>');
            redirect('admin/daftar_pengumuman');
        }
    }

    public function hapus_pengumuman($id)
    {
        $this->Admin_model->hapusPengumuman($id);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Pengumuman berhasil dihapus.</div>');
        redirect('admin/daftar_pengumuman');
    }

    public function edit_beranda_home()
    {
        $data['title'] = 'Edit Beranda';
        $data['konten'] = $this->Konten_model->getSemuaKontenLengkap();

        if ($this->input->post('submit')) {
            $isi = $this->input->post('isi');

            foreach ($isi as $id => $text) {
                $this->Konten_model->updateKontenById($id, $text);
            }

            $this->session->set_flashdata('message', '<div class="alert alert-success">Konten berhasil diperbarui!</div>');
            redirect('admin/edit_beranda_home');
        }

        $this->loadViews('admin/home/edit_beranda_home', $data);
    }

    public function edit_tentang()
    {
        $data['title'] = 'Edit Tentang';
        $data['konten'] = $this->Tentang_model->getSemuaTentang();

        if ($this->input->method() === 'post') {
            $isi = $this->input->post('isi');
            foreach ($isi as $id => $text) {
                $this->Tentang_model->updateTentangById($id, $text);
            }

            $this->session->set_flashdata('message', '<div class="alert alert-success">Konten Tentang berhasil diperbarui!</div>');
            redirect('admin/edit_tentang');
        }

        $this->loadViews('admin/home/edit_tentang', $data);
    }

    public function struktur()
    {
        $data['title'] = 'Kelola Struktur Pengurus';
        $data['struktur'] = $this->Struktur_model->getAll();
        $this->loadViews('admin/home/edit_struktur', $data);
    }

    public function tambah_struktur()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required');
        $this->form_validation->set_rules('divisi', 'Divisi', 'required');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('error', validation_errors('<div class="alert alert-danger">', '</div>'));
            redirect('admin/struktur');
        } else {
            $foto = $this->_uploadFotoPengurus();

            $data = [
                'nama' => $this->input->post('nama'),
                'jabatan' => $this->input->post('jabatan'),
                'divisi' => $this->input->post('divisi'),
                'foto' => $foto,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->Struktur_model->tambah($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Struktur pengurus berhasil ditambahkan!</div>');
            redirect('admin/struktur');
        }
    }

    public function hapus_struktur($id)
    {
        $this->Struktur_model->hapus($id);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Struktur pengurus berhasil dihapus!</div>');
        redirect('admin/struktur');
    }

    public function edit_struktur()
    {
        $this->struktur();
    }

    public function update_struktur($id)
    {
        $foto = $this->_uploadFotoPengurus();
        $data = [
            'nama' => $this->input->post('nama'),
            'jabatan' => $this->input->post('jabatan'),
            'divisi' => $this->input->post('divisi')
        ];

        if ($foto) {
            $data['foto'] = $foto;
        }

        $this->Struktur_model->update($id, $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Struktur pengurus berhasil diperbarui!</div>');
        redirect('admin/struktur');
    }

    public function edit_galeri()
    {
        $data['title'] = 'Kelola Galeri';
        $data['galeri'] = $this->Gallery_model->get_all();

        $this->loadViews('admin/home/edit_galeri', $data);
    }

    public function tambah_galeri()
    {
        $title = $this->input->post('title');
        $data = ['title' => $title];

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets_home/img/Galeri/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            if (!isset($this->upload)) {
                $this->load->library('upload');
            }
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $data['image'] = $this->upload->data('file_name');
            } else {
                $error = strip_tags($this->upload->display_errors());
                $this->session->set_flashdata('error', 'Gagal upload gambar: ' . $error);
                redirect('admin/edit_galeri');
                return;
            }
        } else {
            $this->session->set_flashdata('error', 'Gambar tidak dipilih.');
            redirect('admin/edit_galeri');
            return;
        }

        $this->Gallery_model->insert($data);
        $this->session->set_flashdata('success', 'Galeri berhasil ditambahkan!');
        redirect('admin/edit_galeri');
    }

    public function update_galeri($id)
    {
        $item = $this->Gallery_model->get_by_id($id);
        if (!$item) {
            $this->session->set_flashdata('error', 'Data galeri tidak ditemukan.');
            redirect('admin/edit_galeri');
            return;
        }

        $title = $this->input->post('title');
        $data = ['title' => $title];

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets_home/img/Galeri/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            if (!isset($this->upload)) {
                $this->load->library('upload');
            }
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $foto_baru = $this->upload->data('file_name');
                $data['image'] = $foto_baru;

                if (!empty($item['image']) && file_exists('./assets_home/img/Galeri/' . $item['image'])) {
                    @unlink('./assets_home/img/Galeri/' . $item['image']);
                }
            } else {
                $error = strip_tags($this->upload->display_errors());
                $this->session->set_flashdata('error', 'Gagal upload gambar: ' . $error);
                redirect('admin/edit_galeri');
                return;
            }
        }

        $this->Gallery_model->update($id, $data);
        $this->session->set_flashdata('success', 'Galeri berhasil diperbarui');
        redirect('admin/edit_galeri');
    }

    public function hapus_galeri($id)
    {
        $item = $this->Gallery_model->get_by_id($id);
        if ($item) {
            if (!empty($item['image']) && file_exists('./assets_home/img/Galeri/' . $item['image'])) {
                @unlink('./assets_home/img/Galeri/' . $item['image']);
            }
            $this->Gallery_model->delete($id);
            $this->session->set_flashdata('success', 'Galeri berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Data galeri tidak ditemukan.');
        }
        redirect('admin/edit_galeri');
    }

    public function perpanjangan()
    {
        $data['title'] = 'Permintaan Perpanjangan KTA';
        $data['pendaftar'] = $this->Admin_model->perpanjanganKtaDiajukan();
        $data['user'] = $this->getUserData();

        $this->loadViews('admin/perpanjangan_kta', $data);
    }

    public function tambah_admin()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[pendaftar.email]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('telepon', 'Nomor Telepon', 'required|numeric');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Tambah Admin Baru';
            $this->loadViews('admin/tambah_admin', $data);
        } else {
            $foto = $this->_upload_foto();
            if (!$foto) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal mengunggah foto. Coba lagi.</div>');
                redirect('admin/tambah_admin');
            }

            $data = [
                'email' => $this->input->post('email'),
                'nama' => $this->input->post('nama'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'telepon' => $this->input->post('telepon'),
                'foto_diri' => $foto,
                'status' => 'Admin',
                'is_active' => 1,
                'role_id' => 1,
                'tanggal_daftar' => date('Y-m-d'),
                'date_created' => date('Y-m-d H:i:s'),
                'tempat_lahir' => '',
                'tanggal_lahir' => null,
                'jenis_kelamin' => '',
                'minat' => '',
                'bukti' => '',
                'status_pembayaran' => '',
                'kta_berlaku_hingga' => null,
                'status_perpanjangan' => '',
                'tanggal_perpanjangan' => null,
            ];

            $this->Admin_model->tambahAdmin($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil ditambahkan.</div>');
            redirect('admin/pengguna');
        }
    }

    public function hapus_admin($id)
    {
        $result = $this->Admin_model->hapusAdmin($id);
        if ($result) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil dihapus.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data admin tidak ditemukan.</div>');
        }

        redirect('admin/daftar_admin');
    }

    public function daftar_admin()
    {
        $data['title'] = 'Daftar Admin';
        $data['admin'] = $this->Admin_model->getDaftarAdmin();

        $this->loadViews('admin/daftar_admin', $data);
    }

    private function _upload_foto()
    {
        $config['upload_path'] = FCPATH . 'uploads/foto_diri/';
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
            return $this->upload->data('file_name');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
            redirect('admin/tambah_admin');
        }
    }

    public function edit_admin($id)
    {
        $data['title'] = 'Edit Admin';
        $data['admin'] = $this->Admin_model->getAdminById($id);

        if (!$data['admin']) {
            show_404();
        }

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required|numeric');

        if ($this->form_validation->run() == false) {
            $this->loadViews('admin/edit_admin', $data);
        } else {
            $update = [
                'email' => $this->input->post('email'),
                'nama' => $this->input->post('nama'),
                'telepon' => $this->input->post('telepon'),
            ];

            if (!empty($_FILES['foto_diri']['name'])) {
                $config['upload_path'] = FCPATH . 'uploads/foto_diri/';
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

                    $foto_lama = $data['admin']['foto_diri'];
                    $path_foto_lama = FCPATH . 'uploads/foto_diri/' . $foto_lama;
                    if (!empty($foto_lama) && file_exists($path_foto_lama)) {
                        @unlink($path_foto_lama);
                    }

                    $update['foto_diri'] = $foto_baru;
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
                    redirect('admin/edit_admin/' . $id);
                }
            }

            $this->Admin_model->updateAdmin($id, $update);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil diperbarui.</div>');
            redirect('admin/daftar_admin');
        }
    }

    private function _uploadFotoPengurus()
    {
        $config['upload_path'] = FCPATH . 'uploads/foto_pengurus/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        if (!isset($this->upload)) {
            $this->load->library('upload');
        }
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            return $this->upload->data('file_name');
        }

        return null;
    }
}
