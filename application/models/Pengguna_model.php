<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna_model extends CI_Model
{
    public function getByEmail($email)
    {
        return $this->db->get_where('pendaftar', ['email' => $email])->row_array();
    }

    public function simpan($data)
    {
        $this->db->insert('pendaftar', $data);
        return $this->db->insert_id();
    }

    public function getPengumuman()
    {
        return $this->db->order_by('waktu', 'DESC')->get('pengumuman')->result_array();
    }

    public function getAnggotaAktif()
    {
        $this->db->where('is_active', 1);
        $this->db->where('role_id !=', 1);
        return $this->db->get('pendaftar')->result_array();
    }

    public function getLokasiTerbaru()
    {
        return $this->db->order_by('id_lokasi', 'DESC')->limit(1)->get('lokasi')->row_array();
    }

    public function getPengumumanTerbaru()
    {
        return $this->db->order_by('id_pengumuman', 'DESC')->limit(1)->get('pengumuman')->row_array();
    }

    public function updateProfil($email, $data)
    {
        $this->db->where('email', $email);
        return $this->db->update('pendaftar', $data);
    }

    public function getRiwayatPembayaran($pendaftar_id)
    {
        return $this->db->get_where('pembayaran', ['pendaftar_id' => $pendaftar_id])->result_array();
    }
}
