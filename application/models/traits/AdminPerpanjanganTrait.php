<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminPerpanjanganTrait
 * Mengelola verifikasi perpanjangan KTA, setujui/tolak perpanjangan, rekap perpanjangan, dan hitung expiry date.
 */
trait AdminPerpanjanganTrait
{
    public function getPembayaranPerpanjanganMenunggu()
    {
        $this->db->select('pembayaran.*, pembayaran.id_pembayaran, pendaftar.nama, pendaftar.email');
        $this->db->from('pembayaran');
        $this->db->join('pendaftar', 'pembayaran.pendaftar_id = pendaftar.id');
        $this->db->where('pembayaran.jenis_pembayaran', 'Perpanjangan');
        $this->db->where('pembayaran.status', 'Menunggu');
        return $this->db->get()->result_array();
    }

    public function setujuiPerpanjangan($id_pembayaran, $pendaftar_id, $new_expiry)
    {
        $this->db->where('id_pembayaran', $id_pembayaran)->update('pembayaran', ['status' => 'Diterima']);

        $this->db->where('id', $pendaftar_id)->update('pendaftar', [
            'kta_berlaku_hingga' => $new_expiry,
            'tanggal_perpanjangan' => date('Y-m-d'),
            'status_perpanjangan' => 'Diperpanjang'
        ]);
    }

    public function tolakPerpanjangan($id_pembayaran)
    {
        $this->db->where('id_pembayaran', $id_pembayaran)->update('pembayaran', ['status' => 'Ditolak']);
    }

    public function getRekapPerpanjangan($tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        return $this->db->select('bulan, tahun, COUNT(*) AS jumlah_perpanjangan, SUM(jumlah) AS total_uang')
            ->from('pembayaran')
            ->where('jenis_pembayaran', 'Perpanjangan')
            ->where('status', 'Diterima')
            ->where('tahun', $tahun)
            ->group_by(['tahun', 'bulan'])
            ->order_by('bulan', 'ASC')
            ->get()
            ->result_array();
    }

    public function perpanjanganKtaDiajukan()
    {
        return $this->db->get_where('pendaftar', ['status_perpanjangan' => 'diajukan'])->result();
    }

    public function hitungExpiryPerpanjangan($tanggal_lama = null)
    {
        if ($tanggal_lama && strtotime($tanggal_lama) > time()) {
            return date('Y-m-d', strtotime($tanggal_lama . ' +2 years'));
        }
        return date('Y-m-d', strtotime('+2 years'));
    }
}
