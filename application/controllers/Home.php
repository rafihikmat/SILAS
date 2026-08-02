<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Konten_model');
        $this->load->model('Tentang_model');
        $this->load->model('Struktur_model');
        $this->load->model('Agenda_model');
        $this->load->model('Gallery_model');
        $this->load->model('Home_model');
    }

    private function _load_home_view($view_name, $data = [])
    {
        $data['user_role'] = $this->session->userdata('role_id') ? $this->session->userdata('role_id') : 0;
        $this->load->view($view_name, $data);
    }

    public function index()
    {
        $data['konten'] = $this->Konten_model->getSemuaKonten();
        $this->_load_home_view('home', $data);
    }

    public function tentang()
    {
        $data['konten'] = $this->Tentang_model->getSemuaTentang();
        $this->_load_home_view('home/tentang', $data);
    }

    public function struktur()
    {
        $data['struktur'] = $this->Struktur_model->getAll();
        $data['user_role'] = $this->session->userdata('role_id') ?? 0;
        $this->load->view('home/struktur', $data);
    }

    public function agenda()
    {
        $data['agenda'] = $this->Agenda_model->getAll();
        $data['user_role'] = $this->session->userdata('role_id') ?? 0;
        $this->load->view('home/agenda', $data);
    }

    public function galeri()
    {
        $data['galeri'] = $this->Gallery_model->get_all();
        $this->_load_home_view('home/galeri', $data);
    }

    public function status()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules(
            'keyword',
            'Email',
            'required|trim',
            [
                'required' => 'Email wajib diisi.'
            ]
        );

        if ($this->form_validation->run() == FALSE) {
            $data['pendaftar'] = null;
            $this->_load_home_view('home/status', $data);
        } else {
            $keyword = $this->input->post('keyword', TRUE);
            $pendaftar = $this->Home_model->cari_user($keyword);

            if ($pendaftar) {
                $data['pendaftar'] = $pendaftar;
            } else {
                $this->session->set_flashdata('error', 'NIM atau Email tidak ditemukan.');
                $data['pendaftar'] = null;
            }

            $this->_load_home_view('home/status', $data);
        }
    }
}