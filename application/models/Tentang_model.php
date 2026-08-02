<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tentang_model extends CI_Model
{
    public function getSemuaTentang()
    {
        return $this->db->get('konten_tentang')->result_array();
    }


    public function updateTentangById($id, $isi)
    {
        $data = [
            'isi' => $isi,
            'waktu_update' => date('Y-m-d H:i:s')
        ];
        $this->db->where('id', $id);
        return $this->db->update('konten_tentang', $data);
    }

    public function getTentangByBagian($bagian)
    {
        return $this->db->get_where('konten_tentang', ['bagian' => $bagian])->row_array();
    }

    public function getAllMisi()
    {
        $this->db->like('bagian', 'misi_');
        return $this->db->get('konten_tentang')->result_array();
    }

}
