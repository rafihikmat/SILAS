<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Load the session library if not already autoloaded
		$this->load->library('session');
		$this->load->model('Konten_model');

	}

	private function _load_home_view($view_name, $data = [])
	{
		// Get role_id from session, default to 0 if not set (e.g., not logged in)
		$data['user_role'] = $this->session->userdata('role_id') ? $this->session->userdata('role_id') : 0;
		$this->load->view($view_name, $data);
	}

	public function index()
	{
		$data['konten'] = $this->Konten_model->getSemuaKonten();

		// Menentukan role user login
		if ($this->session->userdata('role_id')) {
			$data['user_role'] = $this->session->userdata('role_id');
		} else {
			$data['user_role'] = 0;
		}

		$this->_load_home_view('home', $data);
	}

	public function tentang()
	{
		$this->load->model('Tentang_model');
		$data['konten'] = $this->Tentang_model->getSemuaTentang();

		$this->_load_home_view('home/tentang', $data);
	}

	public function struktur()
	{
		$this->load->model('Struktur_model');
		$data['struktur'] = $this->Struktur_model->getAll(); // Ambil semua pengurus
		$data['user_role'] = $this->session->userdata('role_id') ?? 0;

		$this->load->view('home/struktur', $data);
	}

	public function agenda()
	{
		$this->load->model('Agenda_model');
		$data['agenda'] = $this->Agenda_model->getAll();
		$data['user_role'] = $this->session->userdata('role_id') ?? 0;

		$this->load->view('home/agenda', $data);
	}


	public function galeri()
	{
		$this->load->model('Gallery_model');
		$data['galeri'] = $this->Gallery_model->get_all();
		$this->_load_home_view('home/galeri', $data);
	}


	public function status()
	{
		// Load form validation & model	
		$this->load->library('form_validation');
		$this->load->model('Home_model');

		// Aturan validasi input
		$this->form_validation->set_rules(
			'keyword',
			'Email',
			'required|trim',
			[
				'required' => 'Email wajib diisi.'
			]
		);

		// Jika validasi gagal
		if ($this->form_validation->run() == FALSE) {
			$data['pendaftar'] = null; // supaya view tetap jalan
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