<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminPembayaranTrait
 * Mengelola verifikasi pendaftaran baru, tolak pendaftaran, rekap bulanan, dan laporan pembayaran.
 */
trait AdminPembayaranTrait
{
    public function getPembayaranMenunggu()
    {
        return $this->db
            ->where_in('status_pembayaran', ['Menunggu', 'Ditolak'])
            ->order_by('status_pembayaran', 'asc')
            ->get('pendaftar')
            ->result_array();
    }

    public function terimaPendaftaran($id, $data_bayar, $kta_berlaku, $nomor_anggota = null)
    {
        // Update pendaftar
        $update = [
            'is_active' => 1,
            'status_pembayaran' => 'Diterima',
            'kta_berlaku_hingga' => $kta_berlaku
        ];
        if ($nomor_anggota) {
            $update['nomor_anggota'] = $nomor_anggota;
        }
        $this->db->where('id', $id)->update('pendaftar', $update);

        // Update / Insert pembayaran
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
    }

    public function tolakPendaftaran($id)
    {
        $this->db->where('id', $id)->update('pendaftar', [
            'status_pembayaran' => 'Ditolak',
            'is_active' => 0
        ]);

        $this->db->where('pendaftar_id', $id);
        $this->db->where('status', 'Menunggu');
        $this->db->update('pembayaran', ['status' => 'Ditolak']);
    }

    public function hapusPendaftar($id)
    {
        $pendaftar = $this->getPendaftarById($id);
        if ($pendaftar && !empty($pendaftar['bukti'])) {
            $path = FCPATH . 'uploads/bukti_pembayaran/' . $pendaftar['bukti'];
            if (file_exists($path)) {
                @unlink($path);
            }
        }
        $this->db->where('id', $id)->delete('pendaftar');
    }

    public function getLaporanPembayaran($tahun)
    {
        return $this->db->where('YEAR(date_created)', $tahun)
            ->order_by('date_created', 'DESC')
            ->get('pendaftar')
            ->result_array();
    }

    public function getRekapBulanan($tahun)
    {
        $result = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $this->db->select_sum('jumlah');
            $this->db->where('MONTH(tanggal_pembayaran)', $bulan);
            $this->db->where('YEAR(tanggal_pembayaran)', $tahun);
            $this->db->where('jenis_pembayaran', 'KTA Baru');
            $this->db->where('status', 'Diterima');
            $keuangan_row = $this->db->get('pembayaran')->row();
            $keuangan = ($keuangan_row && $keuangan_row->jumlah !== null) ? $keuangan_row->jumlah : 0;

            $this->db->where('MONTH(tanggal_daftar)', $bulan);
            $this->db->where('YEAR(tanggal_daftar)', $tahun);
            $this->db->where('role_id !=', 1);
            $this->db->where('status_pembayaran !=', 'Menunggu');
            $anggota_baru = $this->db->get('pendaftar')->num_rows();

            $this->db->select('pendaftar_id');
            $this->db->where('bulan', $bulan);
            $this->db->where('tahun', $tahun);
            $this->db->where('jenis_pembayaran', 'KTA Baru');
            $this->db->where('status', 'Diterima');
            $pembayaran_aktif = $this->db->get('pembayaran')->result();

            $aktif = 0;
            $tidak_aktif = 0;
            $dua_tahun_lalu = date('Y-m-d', strtotime('-2 years'));

            foreach ($pembayaran_aktif as $row) {
                $pendaftar = $this->db->get_where('pendaftar', ['id' => $row->pendaftar_id])->row();

                if ($pendaftar) {
                    if (
                        $pendaftar->is_active == 1 &&
                        $pendaftar->kta_berlaku_hingga &&
                        $pendaftar->kta_berlaku_hingga >= $dua_tahun_lalu
                    ) {
                        $aktif++;
                    } else {
                        $tidak_aktif++;
                    }
                }
            }

            $this->db->where('kta_berlaku_hingga <', $dua_tahun_lalu);
            $this->db->where('role_id !=', 1);
            $this->db->where('is_active', 1);
            $tidak_aktif_total = $this->db->get('pendaftar')->num_rows();

            $tidak_aktif_total += $tidak_aktif;

            $result[] = [
                'bulan' => $bulan,
                'keuangan' => (int) $keuangan,
                'anggota_baru' => $anggota_baru,
                'aktif' => $aktif,
                'tidak_aktif' => $tidak_aktif_total
            ];
        }

        return $result;
    }

    public function generateNomorAnggota($tanggal_daftar)
    {
        $tahun_daftar = date('y', strtotime($tanggal_daftar));
        $bulan_daftar = date('m', strtotime($tanggal_daftar));
        $prefix = $tahun_daftar . $bulan_daftar;

        $this->db->like('nomor_anggota', $prefix, 'after');
        $jumlah = $this->db->count_all_results('pendaftar') + 1;
        $urutan = str_pad($jumlah, 4, '0', STR_PAD_LEFT);
        return $prefix . $urutan;
    }

    public function getPembayaranById($id_pembayaran)
    {
        return $this->db->get_where('pembayaran', ['id_pembayaran' => $id_pembayaran])->row_array();
    }

    public function getPembayaranByTahun($tahun)
    {
        $this->db->where('YEAR(tanggal_pembayaran)', $tahun);
        return $this->db->get('pembayaran')->result();
    }
}
