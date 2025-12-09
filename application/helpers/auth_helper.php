<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property User_model $User_model
 */
function check_admin() {
    $CI =& get_instance();
    
    if (!$CI->session->userdata('logged_in') || $CI->session->userdata('access') !== 'admin') {
        redirect('auth');
    }
}
