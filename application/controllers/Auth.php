<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property User_model $User_model
 */

class Auth extends CI_Controller {
  public function __construct(){
    parent::__construct();
    $this->load->model('User_model');
    $this->load->library('session');
    $this->load->helper('url');
  }

  public function index(){
    if($this->session->userdata('username')){
      redirect('transaksi');
    }
    $this->load->view('auth/login');
  }

  public function login_action(){
    $username = $this->input->post('username', TRUE);
    $password = $this->input->post('password', TRUE);

    $user = $this->User_model->get_by_username($username);
    if(!$user){
      $this->session->set_flashdata('error','Username atau password salah.');
      redirect('auth');
    }

    if($user->access !== 'admin'){
      $this->session->set_flashdata('error','Hanya admin yang dapat login.');
      redirect('auth');
    }

    if(password_verify($password, $user->password)){
      $this->session->set_userdata(['user_id'=>$user->id, 'username'=>$user->username, 'access'=>$user->access]);
      redirect('transaksi');
    } else {
      $this->session->set_flashdata('error','Username atau password salah.');
      redirect('auth');
    }
  }

  public function logout(){
    $this->session->sess_destroy();
    redirect('auth');
  }
}
