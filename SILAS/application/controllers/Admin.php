<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;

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

        $this->load->model('Struktur_model');
        $data['pengurus_terbaru'] = $this->Struktur_model->getPengurusTerbaru(5); // 5 terbaru
        $data['struktur'] = $this->Struktur_model->getAll(); // Semua data struktur

        $data['lokasi_terbaru'] = $this->db->order_by('id_lokasi', 'DESC')->get('lokasi')->row_array();
        $data['pengumuman_terbaru'] = $this->db->order_by('id_pengumuman', 'DESC')->get('pengumuman')->row_array();

        $this->load->model('Tentang_model');
        $data['konten_tentang'] = $this->Tentang_model->getSemuaTentang();

        // Tampilkan halaman dashboard admin
        $this->loadViews('admin/index', $data);
    }
    public function verifikasi()
    {
        $this->load->model('Admin_model');
        $data['title'] = 'Verifikasi Pembayaran';
        $data['pendaftar'] = $this->getUserData();
        $data['pembayaran_menunggu'] = $this->Admin_model->getPembayaranMenunggu();

        $aksi = $this->input->get('aksi');
        $id = $this->input->get('id');

        if ($aksi && $id) {
            $pendaftar = $this->db->get_where('pendaftar', ['id' => $id])->row();
            $no_wa = preg_replace('/^0/', '62', $pendaftar->telepon);

            if ($aksi === 'terima') {
                // Aktifkan akun dan status pembayaran
                $this->db->where('id', $id)->update('pendaftar', [
                    'is_active' => 1,
                    'status_pembayaran' => 'Diterima'
                ]);

                // Siapkan data pembayaran yang akan diupdate/insert
                $data_bayar = [
                    'pendaftar_id' => $id,
                    'jenis_pembayaran' => 'KTA Baru',
                    'tanggal_pembayaran' => date('Y-m-d'),
                    'bulan' => date('n'),
                    'tahun' => date('Y'),
                    'jumlah' => 100000,
                    'metode' => 'Manual',
                    'status' => 'Diterima',
                    'bukti' => $pendaftar->bukti
                ];

                // Cek apakah sudah ada pembayaran KTA Baru untuk bulan & tahun ini
                $this->db->where('pendaftar_id', $id);
                $this->db->where('jenis_pembayaran', 'KTA Baru');
                $this->db->where('bulan', date('n'));
                $this->db->where('tahun', date('Y'));
                $this->db->limit(1);
                $pembayaran = $this->db->get('pembayaran')->row();

                if ($pembayaran) {
                    $this->db->where('id_pembayaran', $pembayaran->id_pembayaran)->update('pembayaran', $data_bayar);
                } else {
                    $this->db->insert('pembayaran', $data_bayar);
                }

                // Perpanjang masa berlaku KTA 2 tahun dari sekarang
                $kta_berlaku = date('Y-m-d', strtotime('+2 years'));
                $this->db->update('pendaftar', ['kta_berlaku_hingga' => $kta_berlaku], ['id' => $id]);

                // Buat nomor anggota jika belum ada
                if (!$pendaftar->nomor_anggota) {
                    $tanggal_daftar = $pendaftar->tanggal_daftar;
                    $tahun_daftar = date('y', strtotime($tanggal_daftar));
                    $bulan_daftar = date('m', strtotime($tanggal_daftar));
                    $prefix = $tahun_daftar . $bulan_daftar;

                    $this->db->like('nomor_anggota', $prefix, 'after');
                    $jumlah = $this->db->count_all_results('pendaftar') + 1;
                    $urutan = str_pad($jumlah, 4, '0', STR_PAD_LEFT);
                    $nomor_anggota = $prefix . $urutan;

                    $this->db->update('pendaftar', ['nomor_anggota' => $nomor_anggota], ['id' => $id]);
                }

                // WhatsApp Notifikasi
                $pendaftar = $this->db->get_where('pendaftar', ['id' => $id])->row();
                $pesan = "Selamat {$pendaftar->nama}, pembayaran Anda telah diterima. Nomor anggota Anda: {$pendaftar->nomor_anggota}. Masa berlaku KTA hingga {$pendaftar->kta_berlaku_hingga}.";
                $wa_link = "https://wa.me/{$no_wa}?text=" . urlencode($pesan);

                $this->session->set_flashdata('message', '<div class="alert alert-success">Pendaftaran telah diterima dan nomor anggota telah diberikan.</div>');
                redirect($wa_link);

            } elseif ($aksi === 'tolak') {
                // Tolak pembayaran
                $this->db->where('id', $id)->update('pendaftar', [
                    'status_pembayaran' => 'Ditolak',
                    'is_active' => 0
                ]);

                $this->db->where('pendaftar_id', $id);
                $this->db->where('status', 'Menunggu');
                $this->db->update('pembayaran', ['status' => 'Ditolak']);

                $pesan = "Mohon maaf {$pendaftar->nama}, pembayaran Anda ditolak. Silakan unggah ulang bukti pembayaran yang benar.";
                $wa_link = "https://wa.me/{$no_wa}?text=" . urlencode($pesan);

                $this->session->set_flashdata('message', '<div class="alert alert-danger">Pendaftaran ditolak. Notifikasi telah dikirim via WhatsApp.</div>');
                redirect($wa_link);
            }

            redirect('admin/verifikasi');
        }

        $this->loadViews('admin/verifikasi', $data);
    }

    public function hapus_pendaftar($id)
    {
        $pendaftar = $this->db->get_where('pendaftar', ['id' => $id])->row();

        // Hapus file bukti pembayaran jika ada
        if ($pendaftar && !empty($pendaftar->bukti)) {
            $path = FCPATH . 'uploads/bukti_pembayaran/' . $pendaftar->bukti;
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Hapus dari database
        $this->db->where('id', $id);
        $this->db->delete('pendaftar');

        $this->session->set_flashdata('message', '<div class="alert alert-danger">Pendaftar telah dihapus permanen.</div>');
        redirect('admin/verifikasi');
    }

    public function verifikasi_perpanjangan()
    {
        $data['title'] = 'Verifikasi Perpanjangan KTA';

        $this->db->select('pembayaran.*, pembayaran.id_pembayaran, pendaftar.nama, pendaftar.email');
        $this->db->from('pembayaran');
        $this->db->join('pendaftar', 'pembayaran.pendaftar_id = pendaftar.id');
        $this->db->where('pembayaran.jenis_pembayaran', 'Perpanjangan');
        $this->db->where('pembayaran.status', 'Menunggu');
        $data['perpanjangan'] = $this->db->get()->result_array();

        $this->loadViews('admin/verifikasi_perpanjangan', $data);
    }


    public function setujui_perpanjangan($id_pembayaran)
    {
        $bayar = $this->db->get_where('pembayaran', ['id_pembayaran' => $id_pembayaran])->row_array();

        if ($bayar) {
            // Set status pembayaran ke Diterima
            $this->db->where('id_pembayaran', $id_pembayaran);
            $this->db->update('pembayaran', ['status' => 'Diterima']);

            // Ambil data pendaftar
            $pendaftar = $this->db->get_where('pendaftar', ['id' => $bayar['pendaftar_id']])->row();

            // Hitung masa berlaku baru
            $tanggal_lama = $pendaftar->kta_berlaku_hingga;
            if ($tanggal_lama && strtotime($tanggal_lama) > time()) {
                // Jika masih aktif, tambahkan 2 tahun dari tanggal lama
                $new_expiry = date('Y-m-d', strtotime($tanggal_lama . ' +2 years'));
            } else {
                // Jika sudah expired atau kosong, tambahkan 2 tahun dari hari ini
                $new_expiry = date('Y-m-d', strtotime('+2 years'));
            }

            // Update ke tabel pendaftar
            $this->db->where('id', $pendaftar->id);
            $this->db->update('pendaftar', [
                'kta_berlaku_hingga' => $new_expiry,
                'tanggal_perpanjangan' => date('Y-m-d'),
                'status_perpanjangan' => 'Diperpanjang'
            ]);

            // Kirim notifikasi ke WA
            $no_wa = preg_replace('/^0/', '62', $pendaftar->telepon);
            $pesan = "Halo {$pendaftar->nama}, perpanjangan KTA Anda telah diterima. Masa berlaku KTA baru hingga *{$new_expiry}*. Terima kasih telah memperpanjang keanggotaan SILAS.";
            $wa_link = "https://wa.me/{$no_wa}?text=" . urlencode($pesan);

            $this->session->set_flashdata('success', 'Perpanjangan disetujui dan notifikasi WA dikirim.');
            redirect($wa_link);
        }

        // Jika tidak ditemukan
        $this->session->set_flashdata('error', 'Data perpanjangan tidak ditemukan.');
        redirect('admin/verifikasi_perpanjangan');
    }

    public function tolak_perpanjangan($id_pembayaran)
    {
        $bayar = $this->db->get_where('pembayaran', ['id_pembayaran' => $id_pembayaran])->row_array();

        if ($bayar) {
            $this->db->where('id_pembayaran', $id_pembayaran);
            $this->db->update('pembayaran', ['status' => 'Ditolak']);

            $pendaftar = $this->db->get_where('pendaftar', ['id' => $bayar['pendaftar_id']])->row();
            $no_wa = preg_replace('/^0/', '62', $pendaftar->telepon);
            $pesan = "Halo {$pendaftar->nama}, mohon maaf, permintaan perpanjangan KTA Anda *ditolak*. Silakan hubungi admin SILAS untuk info lebih lanjut.";
            $wa_link = "https://wa.me/{$no_wa}?text=" . urlencode($pesan);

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

        // Ambil tahun dari parameter GET, default ke tahun sekarang
        $tahun = $this->input->get('tahun', true) ?? date('Y');
        $data['tahun'] = $tahun;

        // Ambil data dari database
        $data['rekap'] = $this->db->query("
        SELECT 
            bulan,
            tahun,
            COUNT(*) AS jumlah_perpanjangan,
            SUM(jumlah) AS total_uang
        FROM pembayaran
        WHERE jenis_pembayaran = 'Perpanjangan'
          AND status = 'Diterima'
          AND tahun = '$tahun'
        GROUP BY tahun, bulan
        ORDER BY bulan ASC
    ")->result_array();

        // Load view PDF
        $html = $this->load->view('admin/pdf_rekap_perpanjangan', $data, TRUE);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF dengan nama sesuai tahun
        $dompdf->stream("Rekap_Perpanjangan_KTA_$tahun.pdf", array("Attachment" => false));
    }

    public function laporan()
    {
        $data['title'] = 'Laporan & Rekap Keanggotaan';

        // Ambil filter tahun dari dropdown
        $tahun = $this->input->get('tahun') ?? date('Y');

        $data['pendaftar'] = $this->getUserData();
        $data['laporan'] = $this->Admin_model->getLaporanPembayaran($tahun); // Ubah parameternya
        $data['rekap_bulanan'] = $this->Admin_model->getRekapBulanan($tahun);
        $data['tahun'] = $tahun;

        $this->loadViews('admin/laporan', $data);
    }

    public function laporan_pdf()
    {
        require_once FCPATH . 'vendor/autoload.php';
        $tahun = $this->input->get('tahun') ?? date('Y');

        $data['title'] = 'Laporan & Rekap PDF - Tahun ' . $tahun;
        $data['laporan'] = $this->Admin_model->getLaporanPembayaran($tahun);
        $data['tahun'] = $tahun;

        $html = $this->load->view('admin/laporan_pdf', $data, TRUE);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("laporan_pembayaran_$tahun.pdf", array("Attachment" => false));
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

        // Ambil tahun dari URL jika ada, default ke tahun saat ini
        $tahun = $this->input->get('tahun', true) ?? date('Y');
        $data['tahun'] = $tahun;

        // Ambil data rekap berdasarkan tahun tersebut
        $data['rekap_bulanan'] = $this->Admin_model->getRekapBulanan($tahun);

        // Render HTML
        $html = $this->load->view('admin/rekap_bulanan_pdf', $data, true);

        // Generate PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF ke browser
        $dompdf->stream('Rekap_Bulanan_' . $tahun . '.pdf', array("Attachment" => false));
    }


    public function rekap_pembayaran($tahun = null)
    {
        $this->load->library('pdf');
        $tahun = $tahun ?? date('Y');

        $this->db->where('YEAR(tanggal_pembayaran)', $tahun);
        $data['pembayaran'] = $this->db->get('pembayaran')->result();
        $data['tahun'] = $tahun;

        $this->load->view('admin/rekap_pembayaran_pdf', $data);
        $html = $this->output->get_output();
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->render();
        $this->pdf->stream("rekap_pembayaran_$tahun.pdf", array("Attachment" => false));
    }

    public function statistik_keanggotaan()
    {
        $data['anggota'] = $this->db->get('pendaftar')->result();
        $data['title'] = 'Statistik Keanggotaan';

        $this->loadViews('admin/statistik_keanggotaan', $data);
    }
    public function pendaftaran()
    {
        $data['title'] = 'Manajemen Pendaftaran';
        $data['pendaftar'] = $this->db->where('role_id !=', 1)->get('pendaftar')->result();
        $data['user'] = $this->getUserData(); // untuk topbar_admin.php

        $this->loadViews('admin/pendaftaran', $data);
    }

    public function agenda()
    {
        $this->load->model('Agenda_model');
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

        if (empty($nama_kegiatan) && empty($tanggal) && empty($lokasi) && !empty($deskripsi)) {
            // hanya deskripsi yang wajib
            $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        } else {
            // validasi lengkap
            $this->form_validation->set_rules('nama_kegiatan', 'Nama Kegiatan', 'required');
            $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
            $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
            $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        }

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('error', validation_errors('<div class="alert alert-danger">', '</div>'));
            redirect('admin/agenda');
        } else {
            $data = [
                'nama_kegiatan' => $nama_kegiatan ?: NULL,
                'tanggal' => $tanggal ?: NULL,
                'lokasi' => $lokasi ?: NULL,
                'deskripsi' => $deskripsi
            ];

            $this->load->model('Agenda_model');
            $this->Agenda_model->insert($data);

            $this->session->set_flashdata('message', '<div class="alert alert-success">Agenda berhasil ditambahkan!</div>');
            redirect('admin/agenda');
        }
    }

    public function hapus_agenda($id)
    {
        $this->load->model('Agenda_model');
        $this->Agenda_model->delete($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Agenda telah dihapus.</div>');
        redirect('admin/agenda');
    }
    public function pengguna()
    {
        $data['title'] = 'Hak Akses Pengguna';
        $data['pendaftar'] = $this->getUserData();
        $this->load->model('Admin_model');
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
        $data['info'] = $this->db->get('pengaturan')->row_array();
        $data['user'] = $this->getUserData();

        if ($this->input->post('submit')) {
            $this->db->update('pengaturan', ['info_dashboard' => $this->input->post('info')]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Info dashboard diperbarui.</div>');
            redirect('admin');
        }

        $this->loadViews('admin/edit_info_dashboard', $data);
    }

    public function edit_anggota($id)
    {
        $data['title'] = 'Edit Anggota';
        $data['anggota'] = $this->db->get_where('pendaftar', ['id' => $id])->row_array();
        $data['user'] = $this->getUserData();

        if ($this->input->post('submit')) {
            $update = [
                'nama' => $this->input->post('nama'),
                'telepon' => $this->input->post('telepon'),
                'minat' => $this->input->post('minat')
            ];
            $this->db->update('pendaftar', $update, ['id' => $id]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data anggota diperbarui.</div>');
            redirect('admin/anggota');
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
        $this->load->model('Agenda_model');
        $data['title'] = 'Edit Agenda';
        $data['agenda'] = $this->Agenda_model->getById($id);

        if (!$data['agenda']) {
            show_404();
        }

        $this->loadViews('admin/edit_agenda', $data); // pastikan ini method untuk load template
    }

    public function update_agenda($id)
    {
        $this->load->model('Agenda_model');

        // Ambil data lama
        $agenda = $this->Agenda_model->getById($id);
        if (!$agenda) {
            show_404();
        }

        // Ambil input baru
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
        $this->load->model('Admin_model');
        $data['title'] = 'Reset Password Pendaftar';
        $data['pendaftar'] = $this->Admin_model->getAllPendaftar();

        $this->loadViews('admin/reset_password', $data);
    }


    public function reset_password_action($id)
    {
        $this->load->model('Admin_model');
        $default_password = password_hash('SILAS123', PASSWORD_DEFAULT);
        $this->Admin_model->resetPasswordPendaftar($id, $default_password);

        // Ambil data pendaftar untuk nomor WA
        $pendaftar = $this->Admin_model->getPendaftarById($id);
        $no_wa = preg_replace('/^0/', '62', $pendaftar['telepon']);

        // Siapkan pesan
        $pesan = "Halo {$pendaftar['nama']}, password akun Anda telah direset menjadi 'SILAS123'. Silakan gunakan password baru tersebut untuk login. Terima kasih.";
        $wa_link = "https://wa.me/{$no_wa}?text=" . urlencode($pesan);

        // Langsung redirect ke link WhatsApp
        redirect($wa_link);
    }

    private function getUserData()
    {
        return $this->db->get_where('pendaftar', ['email' => $this->session->userdata('email')])->row_array();
    }
    private function loadViews($view, $data = [], $with_layout = true)
    {
        // Jika $data bukan array (misal null), ubah jadi array
        if (!is_array($data)) {
            $data = [];
        }

        // Jika belum ada 'user', isi dengan data login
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
        $data['lokasi'] = $this->db->get('lokasi')->result_array();
        $this->loadViews('admin/lokasi', $data);
    }

    public function tambah_lokasi()
    {
        $data['title'] = 'Tambah Lokasi';
        $data['user'] = $this->getUserData(); // opsional jika dibutuhkan di view

        $this->form_validation->set_rules('nama_lokasi', 'Nama Lokasi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            // Tampilkan ulang form tambah lokasi dengan error
            $this->loadViews('admin/tambah_lokasi', $data);
        } else {
            $data_insert = [
                'nama_lokasi' => $this->input->post('nama_lokasi', true),
                'waktu_update' => date('Y-m-d H:i:s')
            ];

            $this->db->insert('lokasi', $data_insert);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Lokasi berhasil ditambahkan!</div>');
            redirect('admin/lokasi');
        }
    }
    public function hapus_lokasi($id)
    {
        $this->db->delete('lokasi', ['id_lokasi' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Lokasi telah dihapus.</div>');
        redirect('admin/lokasi');
    }

    public function daftar_pengumuman()
    {
        $data['title'] = 'Kelola Pengumuman';
        $data['pengumuman'] = $this->db->order_by('id_pengumuman', 'DESC')->get('pengumuman')->result_array();
        $this->loadViews('admin/daftar_pengumuman', $data);
    }

    public function tambah_pengumuman()
    {
        $data['title'] = 'Tambah Pengumuman';
        $data['user'] = $this->getUserData(); // opsional kalau view butuh

        $this->form_validation->set_rules('pesan', 'Pesan', 'required');

        if ($this->form_validation->run() == false) {
            // Tampilkan ulang form tambah pengumuman
            $this->loadViews('admin/tambah_pengumuman', $data);
        } else {
            $this->db->insert('pengumuman', [
                'pesan' => $this->input->post('pesan', true),
                'waktu' => date('Y-m-d H:i:s')
            ]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Pengumuman berhasil ditambahkan.</div>');
            redirect('admin/daftar_pengumuman');
        }
    }

    public function hapus_pengumuman($id)
    {
        $this->db->delete('pengumuman', ['id_pengumuman' => $id]);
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
        $this->load->model('Tentang_model');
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

        $this->loadViews('admin/home/edit_tentang', $data); // custom function kamu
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
        $this->load->model('Struktur_model');
        $data['title'] = 'Kelola Struktur Pengurus';
        $data['struktur'] = $this->Struktur_model->getAll();
        $data['pendaftar'] = $this->getUserData();
        $this->loadViews('admin/home/edit_struktur', $data);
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

        // Tampilkan halaman utama dengan list + modal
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

            // Buat folder kalau belum ada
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

            // Buat folder kalau belum ada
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

                // Hapus foto lama
                if (!empty($item['image']) && file_exists('./assets_home/img/Galeri/' . $item['image'])) {
                    unlink('./assets_home/img/Galeri/' . $item['image']);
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
                unlink('./assets_home/img/Galeri/' . $item['image']);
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
        $data['pendaftar'] = $this->db->get_where('pendaftar', ['status_perpanjangan' => 'diajukan'])->result();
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
        $admin = $this->db->get_where('pendaftar', ['id' => $id, 'role_id' => 1])->row_array();

        if ($admin) {
            if ($admin['foto_diri']) {
                $path = FCPATH . 'uploads/foto_diri/' . $admin['foto_diri'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $this->db->delete('pendaftar', ['id' => $id]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil dihapus.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data admin tidak ditemukan.</div>');
        }

        redirect('admin/daftar_admin');
    }

    public function daftar_admin()
    {
        $data['title'] = 'Daftar Admin';
        $data['admin'] = $this->db->get_where('pendaftar', ['role_id' => 1])->result_array();

        $this->loadViews('admin/daftar_admin', $data);
    }

    private function _upload_foto()
    {
        $config['upload_path'] = FCPATH . 'uploads/foto_diri/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 4096; // Maks 4MB
        $config['encrypt_name'] = TRUE;

        // Pastikan folder sudah ada
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        // Load dan inisialisasi upload library
        if (!isset($this->upload)) {
            $this->load->library('upload');
        }
        $this->upload->initialize($config);

        // Lakukan upload
        if ($this->upload->do_upload('foto_diri')) {
            return $this->upload->data('file_name');
        } else {
            // Jika gagal, simpan pesan error dan redirect
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
            redirect('admin/tambah_admin');
        }
    }

    public function edit_admin($id)
    {
        $this->load->model('Admin_model');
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

            // 🔽 Cek jika ada upload file baru
            if (!empty($_FILES['foto_diri']['name'])) {
                $config['upload_path'] = FCPATH . 'uploads/foto_diri/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size'] = 4096; // 4MB
                $config['encrypt_name'] = TRUE;

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                // Load & inisialisasi upload
                if (!isset($this->upload)) {
                    $this->load->library('upload');
                }
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto_diri')) {
                    $foto_baru = $this->upload->data('file_name');

                    // Hapus foto lama
                    $foto_lama = $data['admin']['foto_diri'];
                    $path_foto_lama = FCPATH . 'uploads/foto_diri/' . $foto_lama;
                    if (!empty($foto_lama) && file_exists($path_foto_lama)) {
                        unlink($path_foto_lama);
                    }

                    // Masukkan nama file baru ke dalam data update
                    $update['foto_diri'] = $foto_baru;
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
                    redirect('admin/edit_admin/' . $id);
                }
            }

            // Simpan ke database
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

        // Debug
        echo "<pre>Upload Gagal:\n" . $this->upload->display_errors() . "\nPath: " . $config['upload_path'] . "</pre>";
        exit;
    }


}
