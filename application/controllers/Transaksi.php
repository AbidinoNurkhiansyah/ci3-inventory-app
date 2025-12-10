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
    
    $tanggal = !empty($post['tanggal']) ? $post['tanggal'] : date('Y-m-d');

    $this->Transaksi_model->insert([
      'tanggal' => $tanggal,
      'kode_barang' => $post['kode_barang'],
      'user' => $this->session->userdata('username'),
      'qty' => (int)$post['qty']
    ]);
    $this->session->set_flashdata('success','Transaksi tersimpan.');
    redirect('transaksi');
  }

  public function update(){
    $post = $this->input->post(NULL, TRUE);
    $id = $post['id'];

    if(empty($id) || empty($post['kode_barang']) || empty($post['qty'])){
      $this->session->set_flashdata('error','Data tidak lengkap.');
      redirect('transaksi');
    }

    $tanggal = !empty($post['tanggal']) ? $post['tanggal'] : date('Y-m-d');

    $this->Transaksi_model->update($id, [
      'tanggal' => $tanggal,
      'kode_barang' => $post['kode_barang'],
      'qty' => (int)$post['qty']
    ]);
    $this->session->set_flashdata('success','Transaksi diperbarui.');
    redirect('transaksi');
  }

  public function delete($id){
    if(empty($id)) show_404();
    $this->Transaksi_model->delete($id);
    $this->session->set_flashdata('success','Transaksi dihapus.');
    redirect('transaksi');
  }
}
