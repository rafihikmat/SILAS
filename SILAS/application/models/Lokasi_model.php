<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lokasi_model extends CI_Model
{
    public function getTerbaru()
    {
        return $this->db->order_by('waktu_update', 'DESC')->get('lokasi')->row_array();
    }

    public function getById($id)
    {
        return $this->db->get_where('lokasi', ['id_lokasi' => $id])->row_array();
    }

    public function update($id, $data)
    {
        $this->db->where('id_lokasi', $id);
        return $this->db->update('lokasi', $data);
    }

    public function getAll()
    {
        return $this->db->get('lokasi')->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('lokasi', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('lokasi', ['id_lokasi' => $id]);
    }
}

