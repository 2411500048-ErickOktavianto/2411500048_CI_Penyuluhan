<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anak_model extends CI_Model {

    private $_table = "anak";

    public function get_all()
    {
        $this->db->select('anak.*, ortu.nama_ayah, ortu.nama_ibu');
        $this->db->from('anak');
        $this->db->join('ortu', 'ortu.id_ortu = anak.ortu_id');
        return $this->db->get()->result_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_anak', $id);
        return $this->db->delete($this->_table);
    }

public function get_by_id($id)
{
    $this->db->select('
        anak.*,
        ortu.nama_ayah,
        ortu.nama_ibu
    ');
    $this->db->from('anak');
    $this->db->join('ortu', 'ortu.id_ortu = anak.ortu_id');
    $this->db->where('anak.id_anak', $id);

    return $this->db->get()->row_array();
}


    public function update($id, $data)
    {
        $this->db->where('id_anak', $id);
        return $this->db->update($this->_table, $data);
    }
}
