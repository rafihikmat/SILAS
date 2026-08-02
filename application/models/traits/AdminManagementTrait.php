<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminManagementTrait
 * Mengelola akun admin (tambah, edit, hapus, daftar).
 */
trait AdminManagementTrait
{
    public function tambahAdmin($data)
    {
        return $this->db->insert('pendaftar', $data);
    }

    public function getAdminById($id)
    {
        return $this->db->get_where('pendaftar', ['id' => $id, 'role_id' => 1])->row_array();
    }

    public function updateAdmin($id, $data)
    {
        $this->db->where('id', $id)->update('pendaftar', $data);
    }

    public function hapusAdmin($id)
    {
        $admin = $this->getAdminById($id);
        if ($admin) {
            if ($admin['foto_diri']) {
                $path = FCPATH . 'uploads/foto_diri/' . $admin['foto_diri'];
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
            $this->db->delete('pendaftar', ['id' => $id]);
            return true;
        }
        return false;
    }

    public function getDaftarAdmin()
    {
        return $this->db->get_where('pendaftar', ['role_id' => 1])->result_array();
    }
}
