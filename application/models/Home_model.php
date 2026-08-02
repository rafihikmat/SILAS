<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home_model extends CI_Model
{
    public function cari_user($keyword)
    {
        // Cek berdasarkan email
        $this->db->where('email', $keyword);

        $query = $this->db->get('pendaftar');
        return $query->row();
    }
}
