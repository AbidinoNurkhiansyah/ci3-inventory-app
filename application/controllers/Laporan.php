<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Transaksi_model $Transaksi_model
 */
class Laporan extends CI_Controller {
  public function __construct(){
    parent::__construct();
    $this->load->model('Transaksi_model');
    $this->load->library('session');
    $this->load->helper('url');
    if(!$this->session->userdata('username')) redirect('auth');
  }

  public function index(){
    // prepare daily totals for current month
    $month = date('Y-m');
    $daily = $this->Transaksi_model->daily_totals($month);
    $dates = array();
    $totals = array();
    foreach($daily as $d){
      $dates[] = $d->tanggal;
      $totals[] = (int)$d->total;
    }
    $data['dates'] = $dates;
    $data['totals'] = $totals;
    $data['daily'] = $daily;
    $this->load->view('laporan/index', $data);
  }
}
