<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna_model extends CI_Model
{
    public function getPengumuman()
    {
        return $this->db->order_by('waktu', 'DESC')->get('pengumuman')->result_array();
    }
    public function simpan($data)
    {
        $this->db->insert('pendaftar', $data);
        return $this->db->insert_id(); // Tambahkan ini untuk mengembalikan ID pendaftar
    }
    public function getByEmail($email)
    {
        return $this->db->get_where('pendaftar', ['email' => $email])->row_array();
    }

}
