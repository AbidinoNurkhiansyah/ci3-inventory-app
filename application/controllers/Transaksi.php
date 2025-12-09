<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Transaksi_model $Transaksi_model
 * @property Barang_model $Barang_model
 */
class Transaksi extends CI_Controller {
  public function __construct(){
    parent::__construct();
    $this->load->model('Transaksi_model');
    $this->load->model('Barang_model');
    $this->load->library('session');
    $this->load->helper('url');

    if(!$this->session->userdata('username')) {
      redirect('auth');
    }
  }

  public function index(){
    $data['barang'] = $this->Barang_model->get_all();
    $data['transaksi'] = $this->Transaksi_model->get_all_with_details();
    $this->load->view('transaksi/index', $data);
  }

  public function store(){
    $post = $this->input->post(NULL, TRUE);
    if(empty($post['kode_barang']) || empty($post['qty'])){
      $this->session->set_flashdata('error','Lengkapi form.');
      redirect('transaksi');
    }
    $this->Transaksi_model->insert([
      'tanggal' => date('Y-m-d'),
      'kode_barang' => $post['kode_barang'],
      'user' => $this->session->userdata('username'),
      'qty' => (int)$post['qty']
    ]);
    $this->session->set_flashdata('success','Transaksi tersimpan.');
    redirect('transaksi');
  }
}
