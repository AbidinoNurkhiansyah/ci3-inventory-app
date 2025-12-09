<?php
class User_model extends CI_Model {

    public function get_by_username($username)
    {
        return $this->db->where('username', $username)
                        ->get('users')
                        ->row();
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }
}
