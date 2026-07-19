<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['form_validation', 'upload']);
        $this->load->model('Pengguna_model'); // jika ada model
    }


    public function index()
    {
        if ($this->session->userdata('email')) {
            redirect('pengguna');
        }
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
        if ($this->form_validation->run() == false) {
            $data['title'] = 'Login Page';
            $this->load->view('template/auth_header', $data);
            $this->load->view('auth/login');
            $this->load->view('template/auth_footer');
        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $pendaftar = $this->db->get_where('pendaftar', ['email' => $email])->row_array();

        if ($pendaftar) {
            if ($pendaftar['is_active'] == 1) {
                if (password_verify($password, $pendaftar['password'])) {

                    // ✅ CEK MASA BERLAKU KTA
                    if ($pendaftar['role_id'] != 1 && !empty($pendaftar['kta_berlaku_hingga']) && strtotime($pendaftar['kta_berlaku_hingga']) < time()) {
                        // Nonaktifkan otomatis
                        $this->db->where('id', $pendaftar['id'])->update('pendaftar', ['is_active' => 0]);

                        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
    Masa berlaku akun Anda telah habis dan akun telah dinonaktifkan. Silakan hubungi admin untuk memperpanjang masa berlaku.
</div>');
                        redirect('auth');
                    }

                    // ✅ CEK KTA SEGERA EXPIRED (30 Hari Sebelum)
                    if (!empty($pendaftar['kta_berlaku_hingga'])) {
                        $expired_timestamp = strtotime($pendaftar['kta_berlaku_hingga']);
                        $now = time();
                        $selisih_hari = floor(($expired_timestamp - $now) / (60 * 60 * 24));

                        if ($selisih_hari <= 30 && $selisih_hari > 0) {
                            $this->session->set_flashdata('message', '<div class="alert alert-warning">
            KTA Anda akan segera berakhir dalam ' . $selisih_hari . ' hari. Silakan hubungi admin untuk memperpanjang masa berlaku.
        </div>');
                        }
                    }

                    // ✅ SIMPAN SESSION & REDIRECT SESUAI ROLE
                    $data = [
                        'email' => $pendaftar['email'],
                        'role_id' => $pendaftar['role_id'],
                    ];
                    $this->session->set_userdata($data);

                    if ($pendaftar['role_id'] == 1) {
                        redirect('admin');
                    } else {
                        redirect('pengguna');
                    }
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                    Wrong password
                </div>');
                    redirect('Auth');
                }
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                This email has not been activated
            </div>');
                redirect('Auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Email is not registered!!!
        </div>');
            redirect('Auth');
        }
    }

    public function registrasi()
    {
        if ($this->session->userdata('email')) {
            redirect('pengguna');
        }

        // VALIDASI INPUT
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|regex_match[/^[a-zA-Z\s]+$/]', [
            'regex_match' => 'Nama hanya boleh berisi huruf dan spasi.'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('password2', 'Konfirmasi Password', 'matches[password]', [
            'matches' => 'Konfirmasi password tidak sama dengan password.'
        ]);
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required');
        $this->form_validation->set_rules('tgl', 'Tanggal', 'required');
        $this->form_validation->set_rules('bln', 'Bulan', 'required');
        $this->form_validation->set_rules('thn', 'Tahun', 'required');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('telepon', 'Nomor Telepon', 'required|numeric', [
            'numeric' => 'Nomor telepon hanya boleh berisi angka.'
        ]);
        $this->form_validation->set_rules('status', 'Status', 'required');
        $this->form_validation->set_rules('minat', 'Minat', 'required');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Registrasi';
            $this->load->view('template/auth_header', $data);
            $this->load->view('auth/registrasi');
        } else {
            // Format tanggal lahir
            $tanggal_lahir = $this->input->post('thn') . '-' . $this->input->post('bln') . '-' . $this->input->post('tgl');

            // Upload file foto dan bukti pembayaran
            $foto_diri = $this->_upload_file('foto_diri', 'jpg|jpeg|png|gif');
            $bukti = $this->_upload_file('bukti_pembayaran', 'pdf|jpg|jpeg|png');

            // Jika upload gagal, jangan simpan data
            if (!$foto_diri || !$bukti) {
                redirect('auth/registrasi');
            }

            // Simpan data ke database
            $data = [
                'email' => $this->input->post('email'),
                'nama' => $this->input->post('nama'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'tempat_lahir' => $this->input->post('tempat_lahir'),
                'tanggal_lahir' => $tanggal_lahir,
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'telepon' => $this->input->post('telepon'),
                'status' => $this->input->post('status'),
                'foto_diri' => $foto_diri,
                'bukti' => $bukti,
                'minat' => $this->input->post('minat'),
                'is_active' => 0,
                'role_id' => 2,
                'date_created' => date('Y-m-d H:i:s')
            ];


            $pendaftar_id = $this->Pengguna_model->simpan($data);

            // Tambahkan ke tabel pembayaran
            $data_pembayaran = [
                'pendaftar_id' => $pendaftar_id,
                'jenis_pembayaran' => 'KTA Baru',
                'tanggal_pembayaran' => date('Y-m-d'),
                'bulan' => date('m'),
                'tahun' => date('Y'),
                'jumlah' => 100000,
                'metode' => 'Upload saat registrasi',
                'status' => 'Menunggu',
                'bukti' => $bukti
            ];

            $this->db->insert('pembayaran', $data_pembayaran);

            $this->session->set_flashdata('message', '<div class="alert alert-success">Pendaftaran berhasil dikirim!</div>');
            redirect('auth');

        }
    }

    private function _upload_file($field_name, $allowed_types)
    {
        $config['upload_path'] = FCPATH . 'uploads/' . $field_name . '/';
        $config['allowed_types'] = $allowed_types;
        $config['max_size'] = 10240;
        $config['file_name'] = time() . '-' . $_FILES[$field_name]['name'];

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $this->upload->initialize($config);

        if ($this->upload->do_upload($field_name)) {
            return $this->upload->data('file_name');
        } else {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $error . '</div>');
            return null;
        }
    }

    public function perpanjangan()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Form Perpanjangan KTA';
            $this->load->view('template/auth_header', $data);
            $this->load->view('auth/perpanjangan'); // view ini akan kita buat di langkah selanjutnya
            $this->load->view('template/auth_footer');
        } else {
            $email = $this->input->post('email');
            $pendaftar = $this->db->get_where('pendaftar', ['email' => $email])->row_array();

            if ($pendaftar) {
                $bukti = $this->_upload_file('bukti_pembayaran', 'pdf|jpg|jpeg|png');
                if (!$bukti) {
                    redirect('auth/perpanjangan');
                }

                $data_pembayaran = [
                    'pendaftar_id' => $pendaftar['id'],
                    'tanggal_pembayaran' => date('Y-m-d'),
                    'bulan' => date('m'),
                    'tahun' => date('Y'),
                    'jumlah' => 75000,
                    'metode' => $this->input->post('metode'),
                    'status' => 'Menunggu',
                    'jenis_pembayaran' => 'Perpanjangan',
                    'bukti' => $bukti
                ];
                $this->db->insert('pembayaran', $data_pembayaran);

                // Kirim notifikasi ke WhatsApp Admin
                $no_admin = '628812251733'; // ganti dengan nomor admin aktif
                $nama = $pendaftar['nama'];
                $pesan = "Halo Admin, ada permohonan perpanjangan KTA dari:\n\nNama: $nama\nEmail: $email\nSilakan segera dicek di dashboard admin.";
                $wa_link = "https://wa.me/$no_admin?text=" . urlencode($pesan);

                // Buka WhatsApp di tab baru
                $data['wa_link'] = $wa_link;
                $data['title'] = 'Permohonan Perpanjangan';
                $this->load->view('template/auth_header', $data);
                $this->load->view('auth/wa_redirect', $data); // kita buat view ini
                $this->load->view('template/auth_footer');

            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Email tidak ditemukan di sistem.</div>');
                redirect('auth/perpanjangan');
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role_id');

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
        You have been logged out!
        </div>');
        redirect('Auth');
    }

    public function blocked()
    {
        $this->load->view('auth/blocked');
    }
}
