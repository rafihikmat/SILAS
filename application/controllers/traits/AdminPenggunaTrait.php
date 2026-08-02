<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Trait AdminPenggunaTrait
 * Method terkait manajemen pengguna, admin, pendaftaran, dan statistik.
 */
trait AdminPenggunaTrait
{
    public function pendaftaran()
    {
        $data['title'] = 'Manajemen Pendaftaran';
        $data['pendaftar'] = $this->Admin_model->getPendaftarNonAdmin();
        $data['user'] = $this->getUserData();

        $this->loadViews('admin/pendaftaran', $data);
    }

    public function pengguna()
    {
        $data['title'] = 'Hak Akses Pengguna';
        $data['pendaftar'] = $this->getUserData();
        $data['pengguna'] = $this->Admin_model->getAllPengguna();

        $this->loadViews('admin/pengguna', $data);
    }

    public function ubah_role($id, $role_id)
    {
        if (in_array($role_id, [1, 2])) {
            $this->Admin_model->updateRole($id, $role_id);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Role pengguna berhasil diubah.</div>');
        }
        redirect('admin/pengguna');
    }

    public function ubah_status($id, $status)
    {
        $this->Admin_model->updateAktif($id, $status);
        $this->session->set_flashdata('message', '<div class="alert alert-info">Status pengguna diperbarui.</div>');
        redirect('admin/pengguna');
    }

    public function edit_anggota($id)
    {
        $data['title'] = 'Edit Anggota';
        $data['anggota'] = $this->Admin_model->getPendaftarById($id);
        $data['user'] = $this->getUserData();

        if ($this->input->post('submit')) {
            $update = [
                'nama' => $this->input->post('nama'),
                'telepon' => $this->input->post('telepon'),
                'minat' => $this->input->post('minat')
            ];
            $this->Admin_model->updatePendaftar($id, $update);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data anggota diperbarui.</div>');
            redirect('admin/pendaftaran');
        }

        $this->loadViews('admin/edit_anggota', $data);
    }

    public function statistik_keanggotaan()
    {
        $data['anggota'] = $this->Admin_model->getAllPendaftar();
        $data['title'] = 'Statistik Keanggotaan';

        $this->loadViews('admin/statistik_keanggotaan', $data);
    }

    public function reset_password()
    {
        $data['title'] = 'Reset Password Pendaftar';
        $data['pendaftar'] = $this->Admin_model->getAllPendaftar();

        $this->loadViews('admin/reset_password', $data);
    }

    public function reset_password_action($id)
    {
        $default_password = password_hash('SILAS123', PASSWORD_DEFAULT);
        $this->Admin_model->resetPasswordPendaftar($id, $default_password);

        $pendaftar = $this->Admin_model->getPendaftarById($id);
        $pesan = "Halo {$pendaftar['nama']}, password akun Anda telah direset menjadi 'SILAS123'. Silakan gunakan password baru tersebut untuk login. Terima kasih.";
        $wa_link = generate_wa_link($pendaftar['telepon'], $pesan);

        redirect($wa_link);
    }

    public function tambah_admin()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[pendaftar.email]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('telepon', 'Nomor Telepon', 'required|numeric');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Tambah Admin Baru';
            $this->loadViews('admin/tambah_admin', $data);
        } else {
            $foto = $this->_upload_foto();
            if (!$foto) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal mengunggah foto. Coba lagi.</div>');
                redirect('admin/tambah_admin');
            }

            $data = [
                'email' => $this->input->post('email'),
                'nama' => $this->input->post('nama'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'telepon' => $this->input->post('telepon'),
                'foto_diri' => $foto,
                'status' => 'Admin',
                'is_active' => 1,
                'role_id' => 1,
                'tanggal_daftar' => date('Y-m-d'),
                'date_created' => date('Y-m-d H:i:s'),
                'tempat_lahir' => '',
                'tanggal_lahir' => null,
                'jenis_kelamin' => '',
                'minat' => '',
                'bukti' => '',
                'status_pembayaran' => '',
                'kta_berlaku_hingga' => null,
                'status_perpanjangan' => '',
                'tanggal_perpanjangan' => null,
            ];

            $this->Admin_model->tambahAdmin($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil ditambahkan.</div>');
            redirect('admin/pengguna');
        }
    }

    public function hapus_admin($id)
    {
        $result = $this->Admin_model->hapusAdmin($id);
        if ($result) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil dihapus.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data admin tidak ditemukan.</div>');
        }

        redirect('admin/daftar_admin');
    }

    public function daftar_admin()
    {
        $data['title'] = 'Daftar Admin';
        $data['admin'] = $this->Admin_model->getDaftarAdmin();

        $this->loadViews('admin/daftar_admin', $data);
    }

    public function edit_admin($id)
    {
        $data['title'] = 'Edit Admin';
        $data['admin'] = $this->Admin_model->getAdminById($id);

        if (!$data['admin']) {
            show_404();
        }

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required|numeric');

        if ($this->form_validation->run() == false) {
            $this->loadViews('admin/edit_admin', $data);
        } else {
            $update = [
                'email' => $this->input->post('email'),
                'nama' => $this->input->post('nama'),
                'telepon' => $this->input->post('telepon'),
            ];

            if (!empty($_FILES['foto_diri']['name'])) {
                $config['upload_path'] = FCPATH . 'uploads/foto_diri/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size'] = 4096;
                $config['encrypt_name'] = TRUE;

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                if (!isset($this->upload)) {
                    $this->load->library('upload');
                }
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto_diri')) {
                    $foto_baru = $this->upload->data('file_name');

                    $foto_lama = $data['admin']['foto_diri'];
                    $path_foto_lama = FCPATH . 'uploads/foto_diri/' . $foto_lama;
                    if (!empty($foto_lama) && file_exists($path_foto_lama)) {
                        @unlink($path_foto_lama);
                    }

                    $update['foto_diri'] = $foto_baru;
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
                    redirect('admin/edit_admin/' . $id);
                }
            }

            $this->Admin_model->updateAdmin($id, $update);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Admin berhasil diperbarui.</div>');
            redirect('admin/daftar_admin');
        }
    }

    private function _upload_foto()
    {
        $config['upload_path'] = FCPATH . 'uploads/foto_diri/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 4096;
        $config['encrypt_name'] = TRUE;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        if (!isset($this->upload)) {
            $this->load->library('upload');
        }
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto_diri')) {
            return $this->upload->data('file_name');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
            redirect('admin/tambah_admin');
        }
    }
}
