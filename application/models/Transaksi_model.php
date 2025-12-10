<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {
  public function insert($data){
    $this->db->insert('transaksi', $data);
  }

  public function update($id, $data){
    $this->db->where('id', $id);
    $this->db->update('transaksi', $data);
  }

  public function delete($id){
    $this->db->where('id', $id);
    $this->db->delete('transaksi');
  }

  public function get_all_with_details(){
    $this->db->select('t.*, b.nama_barang, b.harga, COALESCE(u.username, t.user) AS pembeli');
    $this->db->from('transaksi t');
    $this->db->join('barang b','t.kode_barang=b.kode_barang');
    $this->db->join('users u','t.user=u.username','left');
    $this->db->order_by('t.tanggal','asc');
    return $this->db->get()->result();
  }

  public function daily_totals($month_like){
    // expects 'YYYY-MM'
    $this->db->select("DATE_FORMAT(t.tanggal, '%Y-%m-%d') as tanggal, SUM(b.harga * t.qty) as total", FALSE);
    $this->db->from('transaksi t');
    $this->db->join('barang b','t.kode_barang=b.kode_barang');
    $this->db->where("t.tanggal LIKE", $month_like.'%');
    $this->db->group_by("DATE_FORMAT(t.tanggal, '%Y-%m-%d')");
    $this->db->order_by("tanggal", "ASC");
    return $this->db->get()->result();
  }
}
