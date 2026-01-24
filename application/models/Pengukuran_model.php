<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengukuran_model extends CI_Model {

    private $_table = "pengukuran";

public function get_all()
{
    $this->db->select('
        pengukuran.*,
        kunjungan.tgl_kunjungan,
        anak.nama AS nama_anak,
        ortu.nama_ayah,
        ortu.nama_ibu
    ');
    $this->db->from('pengukuran');

    $this->db->join('kunjungan', 'kunjungan.id_kunjungan = pengukuran.kunjungan_id', 'left');
    $this->db->join('anak', 'anak.id_anak = pengukuran.anak_id', 'left');
    $this->db->join('ortu', 'ortu.id_ortu = pengukuran.ortu_id', 'left');

    return $this->db->get()->result_array();
}


    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_ukur', $id);
        return $this->db->delete($this->_table);
    }

    public function get_laporan()
    {
        $this->db->select('
            pengukuran.*,
            kunjungan.tgl_kunjungan,
            anak.nama AS nama_anak,
            ortu.nama_ayah,
            ortu.nama_ibu
        ');
        $this->db->from('pengukuran');

        $this->db->join('kunjungan', 'kunjungan.id_kunjungan = pengukuran.kunjungan_id', 'left');
        $this->db->join('anak', 'anak.id_anak = pengukuran.anak_id', 'left');
        $this->db->join('ortu', 'ortu.id_ortu = pengukuran.ortu_id', 'left');

        return $this->db->get()->result_array();
    }
}




?>