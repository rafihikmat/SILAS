<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konten_model extends CI_Model
{
    // Ambil satu bagian
    public function getKonten($bagian)
    {
        $this->db->where('bagian', $bagian);
        $query = $this->db->get('konten_beranda');
        return $query->row_array();
    }

    // Ambil semua konten
    public function getSemuaKonten()
    {
        $query = $this->db->get('konten_beranda');
        $result = $query->result_array();

        $data = [];
        foreach ($result as $row) {
            $data[$row['bagian']] = $row['isi'];
        }
        return $data;
    }

    // Ambil semua konten lengkap (id, bagian, isi)
    public function getSemuaKontenLengkap()
    {
        return $this->db->get('konten_beranda')->result_array();
    }

    // Update isi konten berdasarkan ID
    public function updateKontenById($id, $isi)
    {
        $data = [
            'isi' => $isi,
            'waktu_update' => date('Y-m-d H:i:s')
        ];
        $this->db->where('id', $id);
        return $this->db->update('konten_beranda', $data);
    }
}
