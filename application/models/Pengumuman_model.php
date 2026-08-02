<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Pengumuman_model
 * Mengelola query & manipulasi data pengumuman.
 */
class Pengumuman_model extends CI_Model
{
    public function getDaftarPengumuman()
    {
        return $this->db->order_by('id_pengumuman', 'DESC')->get('pengumuman')->result_array();
    }

    public function tambahPengumuman($data)
    {
        return $this->db->insert('pengumuman', $data);
    }

    public function hapusPengumuman($id)
    {
        return $this->db->delete('pengumuman', ['id_pengumuman' => $id]);
    }
}
