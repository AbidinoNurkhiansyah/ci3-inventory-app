<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property User_model $User_model
 */

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }
    
    public function login_action()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_username($username);

        if (empty($username) || empty($password)) {
    $this->session->set_flashdata('error', 'Username dan password wajib diisi');
    redirect('auth');
        }

        if (!$user) {
            $this->session->set_flashdata('error', 'Username tidak ditemukan');
            redirect('auth');
        }

        if ($user->access !== 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak. Hanya admin yang boleh masuk.');
            redirect('auth');
        }

        if (!password_verify($password, $user->password)) {
            $this->session->set_flashdata('error', 'Password salah');
            redirect('auth');
        }

        $userdata = [
            'username' => $user->username,
            'access' => $user->access,
            'logged_in' => TRUE
        ];

        $this->session->set_userdata($userdata);
        $this->session->set_flashdata('success', 'Selamat datang, ' . $user->username);

        redirect('dashboard');
    }

    public function register()
    {
        
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('auth/register');
    }

    public function register_process()
    {
        $username  = $this->input->post('username');
        $password  = $this->input->post('password');
        $password2 = $this->input->post('password2');

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    $this->session->set_flashdata('error', 'Username hanya boleh huruf/angka');
    redirect('auth/register');
        }


        if (empty($username) || empty($password) || empty($password2)) {
    $this->session->set_flashdata('error', 'Semua field wajib diisi');
    redirect('auth/register');
        }


        if ($password !== $password2) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok');
            redirect('auth/register');
        }
        
        if ($this->User_model->get_by_username($username)) {
            $this->session->set_flashdata('error', 'Username sudah digunakan');
            redirect('auth/register');
        }
  
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'username' => $username,
            'password' => $hash,
            'access'     => 'admin'
        ];

        $this->User_model->insert($data);

        $this->session->set_flashdata('success', 'Akun admin berhasil dibuat. Silakan login.');
        redirect('auth');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
