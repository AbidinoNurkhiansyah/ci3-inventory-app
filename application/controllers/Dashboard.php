<?php
class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('auth');
        check_admin(); 
    }

    public function index()
    {
        $this->load->view('dashboard');
    }
}
