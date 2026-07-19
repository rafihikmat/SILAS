<?php
class Admin_model extends CI_Model
{
    public function hitungJumlahAnggota()
    {
        return $this->db->where('role_id !=', 1)->where('is_active', 1)->from('pendaftar')->count_all_results();
    }

    public function hitungBelumValidasi()
    {
        return $this->db->where('status_pembayaran', 'Menunggu')->from('pendaftar')->count_all_results();
    }

    public function hitungPendaftarBaru()
    {
        return $this->db->where('is_active', 1)->from('pendaftar')->count_all_results();
    }

    public function getPembayaranMenunggu()
    {
        return $this->db
            ->where_in('status_pembayaran', ['Menunggu', 'Ditolak'])
            ->order_by('status_pembayaran', 'asc')
            ->get('pendaftar')
            ->result_array();
    }

    public function updateStatusPembayaran($id, $status)
    {
        $this->db->set('status_pembayaran', $status);
        $this->db->where('id', $id);
        $this->db->update('pendaftar');
    }

    public function getLaporanPembayaran($tahun)
    {
        return $this->db->query("
        SELECT * FROM pendaftar 
        WHERE YEAR(date_created) = '$tahun'
        ORDER BY date_created DESC
    ")->result_array();
    }


    public function getAnggotaAktif()
    {
        return $this->db->where('is_active', 1)->get('pendaftar')->result();
    }

    public function getAllPengguna()
    {
        return $this->db->order_by('date_created', 'DESC')->get('pendaftar')->result();
    }

    public function updateRole($id, $role_id)
    {
        $this->db->where('id', $id)->update('pendaftar', ['role_id' => $role_id]);
    }

    public function updateAktif($id, $status)
    {
        $this->db->where('id', $id)->update('pendaftar', ['is_active' => $status]);
    }

    public function getLokasiTerbaru()
    {
        return $this->db->order_by('id_lokasi', 'DESC')->get('lokasi')->row_array();
    }

    public function getById($id)
    {
        return $this->db->get_where('lokasi', ['id_lokasi' => $id])->row_array();
    }

    public function getPengumumanTerbaru()
    {
        return $this->db->order_by('id_pengumuman', 'DESC')->get('pengumuman')->row_array();
    }

    public function getRekapBulanan($tahun)
    {
        $result = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            // ✅ Ambil total pemasukan dari jenis pembayaran KTA Baru
            $this->db->select_sum('jumlah');
            $this->db->where('MONTH(tanggal_pembayaran)', $bulan);
            $this->db->where('YEAR(tanggal_pembayaran)', $tahun);
            $this->db->where('jenis_pembayaran', 'KTA Baru');
            $this->db->where('status', 'Diterima');
            $keuangan_row = $this->db->get('pembayaran')->row();
            $keuangan = ($keuangan_row && $keuangan_row->jumlah !== null) ? $keuangan_row->jumlah : 0;

            // Jumlah anggota baru bulan itu (yang sudah bayar dan bukan admin)
            $this->db->where('MONTH(tanggal_daftar)', $bulan);
            $this->db->where('YEAR(tanggal_daftar)', $tahun);
            $this->db->where('role_id !=', 1); // bukan admin
            $this->db->where('status_pembayaran !=', 'Menunggu');
            $anggota_baru = $this->db->get('pendaftar')->num_rows();

            // ✅ Ambil daftar ID anggota aktif berdasarkan pembayaran 'KTA Baru' bulan itu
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

            // Hitung anggota tidak aktif lainnya (yang belum bayar KTA baru + expired)
            $this->db->where('kta_berlaku_hingga <', $dua_tahun_lalu);
            $this->db->where('role_id !=', 1); // exclude admin
            $this->db->where('is_active', 1);
            $tidak_aktif_total = $this->db->get('pendaftar')->num_rows();

            // Tambahkan yang tidak aktif berdasarkan loop tadi
            $tidak_aktif_total += $tidak_aktif;

            // Gabungkan data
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

    public function getRekapPerpanjangan($tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        return $this->db->query("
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
    }

    public function getAllPendaftar()
    {
        return $this->db->get('pendaftar')->result_array();
    }

    public function resetPasswordPendaftar($id, $hashed_password)
    {
        $this->db->set('password', $hashed_password);
        $this->db->where('id', $id);
        $this->db->update('pendaftar');
    }
    // Ambil data pendaftar berdasarkan ID
    public function getPendaftarById($id)
    {
        return $this->db->get_where('pendaftar', ['id' => $id])->row_array();
    }

    // Ambil semua pengurus dari struktur_pengurus
    public function getSemuaPengurus()
    {
        return $this->db->order_by('urutan', 'ASC')->get('struktur_pengurus')->result_array();
    }

    // Ambil pengurus terbaru untuk ditampilkan di dashboard (misal 5 terakhir ditambahkan)
    public function getPengurusTerbaru($limit = 5)
    {
        return $this->db->order_by('created_at', 'DESC')->limit($limit)->get('struktur_pengurus')->result();
    }
    public function tambahAdmin($data)
    {
        return $this->db->insert('pendaftar', $data);
    }
    public function getAdminById($id)
    {
        return $this->db->get_where('pendaftar', ['id' => $id, 'role_id' => 1])->row_array();
    }
    public function updateAdmin($id, $data)
    {
        $this->db->where('id', $id)->update('pendaftar', $data);
    }

}
