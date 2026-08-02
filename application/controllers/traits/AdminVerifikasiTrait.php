<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminVerifikasiTrait
 * Method terkait verifikasi pembayaran dan perpanjangan KTA.
 */
trait AdminVerifikasiTrait
{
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

    public function perpanjangan()
    {
        $data['title'] = 'Permintaan Perpanjangan KTA';
        $data['pendaftar'] = $this->Admin_model->perpanjanganKtaDiajukan();
        $data['user'] = $this->getUserData();

        $this->loadViews('admin/perpanjangan_kta', $data);
    }
}
