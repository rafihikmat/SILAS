<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konfigurasi_model extends CI_Model
{
    public function getKonfigurasi()
    {
        return $this->db->get('konfigurasi')->row();
    }

    public function update($data)
    {
        $this->db->where('id', 1);
        $this->db->update('konfigurasi', $data);
    }
}
