<?php
class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('auth');
        check_admin();
    }

    public function index()
    {
        $data['total_barang'] = $this->db->count_all('barang');
        $data['total_transaksi'] = $this->db->count_all('transaksi');
        $this->load->view('dashboard', $data);
    }
}
