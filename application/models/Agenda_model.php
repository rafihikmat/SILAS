<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Agenda_model extends CI_Model
{
    public function getAll()
    {
        return $this->db->order_by('tanggal', 'DESC')->get('agenda')->result();
    }

    public function insert($data)
    {
        $this->db->insert('agenda', $data);
    }

    public function getById($id)
    {
        return $this->db->get_where('agenda', ['id_agenda' => $id])->row();
    }


    public function update($id, $data)
    {
        $this->db->where('id_agenda', $id);
        $this->db->update('agenda', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id_agenda', $id)->delete('agenda');
    }

}
