<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminPendaftarTrait
 * Mengelola query & mutasi data pendaftar dan pengguna.
 */
trait AdminPendaftarTrait
{
    public function hitungJumlahAnggota()
    {
        return $this->db->where('role_id !=', 1)->where('is_active', 1)->from('pendaftar')->count_all_results();
    }

    public function hitungBelumValidasi()
    {
        return $this->db->where('status_pembayaran', 'Menunggu')->from('pendaftar')->count_all_results();
    }

    public function hitungPendaftarBaru()
    {
        return $this->db->where('is_active', 1)->from('pendaftar')->count_all_results();
    }

    public function getAllPengguna()
    {
        return $this->db->order_by('date_created', 'DESC')->get('pendaftar')->result();
    }

    public function updateRole($id, $role_id)
    {
        $this->db->where('id', $id)->update('pendaftar', ['role_id' => $role_id]);
    }

    public function updateAktif($id, $status)
    {
        $this->db->where('id', $id)->update('pendaftar', ['is_active' => $status]);
    }

    public function getAllPendaftar()
    {
        return $this->db->get('pendaftar')->result_array();
    }

    public function resetPasswordPendaftar($id, $hashed_password)
    {
        $this->db->set('password', $hashed_password);
        $this->db->where('id', $id);
        $this->db->update('pendaftar');
    }

    public function getPendaftarById($id)
    {
        return $this->db->get_where('pendaftar', ['id' => $id])->row_array();
    }

    public function getPendaftarNonAdmin()
    {
        return $this->db->where('role_id !=', 1)->get('pendaftar')->result();
    }

    public function updatePendaftar($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('pendaftar', $data);
    }

    public function getPengaturan()
    {
        return $this->db->get('pengaturan')->row_array();
    }

    public function updateInfoDashboard($info)
    {
        return $this->db->update('pengaturan', ['info_dashboard' => $info]);
    }
}
