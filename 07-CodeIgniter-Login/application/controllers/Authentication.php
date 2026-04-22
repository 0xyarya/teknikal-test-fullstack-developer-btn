<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Authentication extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index()
    {
        $cekSession = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
        if ($cekSession != '') {
            if ($cekSession) {
                redirect('product');
            } else {
                redirect('/');
            }
        }
        $data['title'] = 'Test Login Btn ';
        $this->form_validation->set_rules('username', 'Username', 'trim|required', [
            'required' => 'Username harus diisi.'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'trim|required', [
            'required' => 'Password harus diisi!'
        ]);
        if ($this->form_validation->run() != false) {
            $this->_login();
        } else {
            $this->load->view('auth/login', $data);
        }
    }

    public function register()
    {
		$cekSession = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
		if ($cekSession != '') {
			if ($cekSession) {
				redirect('product');
			} else {
				redirect('/');
			}
		}
        $this->form_validation->set_rules('username', 'Username', 'trim|required|is_unique[users.username]', [
            'required' => 'Username harus diisi!',
            'is_unique' => 'Maaf, username sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password1', 'Password', 'trim|required|min_length[6]|matches[password2]', [
            'required' => 'password harus diisi!',
            'min_legth' => 'Password must be longer than 6 characters',
            'matches'   => 'Password dont match!'
        ]);
        $this->form_validation->set_rules('password2', 'Password', 'trim|matches[password2]');

        if ($this->form_validation->run() == false) {
			var_dump(validation_errors()); die();
            $this->load->view('auth/register');
        } else {

            $data = [
                'username'     => $this->input->post('username', true),
                'password'  => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
            ];

            $this->db->insert('users', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success py-2" role="alert">Selamat! akun kamu berhasil dibuat.</div>');
            redirect('authentication');
        }
    }

	private function _login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $users = $this->db->get_where('users', ['username' => $username])->row_array();
        if ($users) {
			if (password_verify($password, $users['password'])) {
				$data = [
					'username' => $users['username']
				];
				$this->session->set_userdata($data);
				redirect('product');
			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger py-1" role="alert">Username atau Password salah.</div>');
				redirect('Authentication');
			}
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger py-1" role="alert">Maaf, Username anda belum terdaftar!</div>');
            redirect('Authentication');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('username');
        $this->session->set_flashdata('message', '<div class="alert alert-success py-1" role="alert">Anda telah logout.</div>');
        redirect('authentication');
    }
	
}
