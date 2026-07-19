<?php
class Struktur_model extends CI_Model
{
    public function getPengurusTerbaru($limit = 5)
    {
        return $this->db->order_by('created_at', 'DESC')->limit($limit)->get('struktur_pengurus')->result();
    }

    public function getSemua()
    {
        return $this->db
            ->order_by('urutan', 'ASC')
            ->get('struktur_pengurus')
            ->result_array();
    }

    public function getById($id)
    {
        return $this->db->get_where('struktur_pengurus', ['id' => $id])->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert('struktur_pengurus', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('struktur_pengurus', $data);
    }

    public function hapus($id)
    {
        return $this->db->delete('struktur_pengurus', ['id' => $id]);
    }
    public function getAll()
    {
        return $this->db->order_by('urutan', 'ASC')->get('struktur_pengurus')->result_array();
    }
    public function getSemuaPengurus()
    {
        return $this->db->order_by('urutan', 'ASC')->get('struktur_pengurus')->result_array();
    }
}
