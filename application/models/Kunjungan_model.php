<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Kunjungan_model extends CI_Model {

    private $_table = "kunjungan";

    public function get_all()
    {
        $this->db->select('kunjungan.*, anak.nama');
        $this->db->from('kunjungan');
        $this->db->join('anak', 'anak.id_anak = kunjungan.anak_id');
        return $this->db->get()->result_array();
    }

    
    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }
    

    public function hapus($id)
    {
        $this->db->where('id_kunjungan', $id);
        return $this->db->delete($this->_table);
    }

    public function get_laporan()
    {
        $this->db->select('kunjungan.*, anak.nama');
        $this->db->from('kunjungan');
        $this->db->join('anak', 'anak.id_anak = kunjungan.anak_id');

        return $this->db->get()->result_array();
    }

}


?>