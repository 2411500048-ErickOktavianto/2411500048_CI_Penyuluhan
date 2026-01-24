<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Pengukuran_controller extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kunjungan_model');
        $this->load->model('Pengukuran_model');
        $this->load->model('Ortu_model');
        $this->load->model('Anak_model');
        // $this->load->library(['session', 'form_validation']);

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

   public function index()
    {
        $data['list_pengukuran'] = $this->Pengukuran_model->get_all();
        $data['kunjungan'] = $this->Kunjungan_model->get_all(); // ← DATA KUNJUNGAN
        $data['ortu'] = $this->Ortu_model->get_all(); // ← DATA ORTU
        $data['anak'] = $this->Anak_model->get_all(); // ← DATA ANAK   

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('pengukuran/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah_pengukuran(){
        $data['list_pengukuran'] = $this->Pengukuran_model->get_all();
        $data['kunjungan'] = $this->Kunjungan_model->get_all(); // ← DATA KUNJUNGAN
        $data['ortu'] = $this->Ortu_model->get_all(); // ← DATA ORTU
        $data['anak'] = $this->Anak_model->get_all(); // ← DATA ANAK   
 
        $this->form_validation->set_rules('kunjungan_id', 'Kunjungan', 'required');
        if($this->form_validation->run() !== FALSE){
            $this->__simpan_pengukuran();
        }else{
            $this->load->view('template/header');
            $this->load->view('template/sidebar');
            $this->load->view('pengukuran/tambah', $data);
            $this->load->view('template/footer');
        }
    }


    public function __simpan_pengukuran(){

        $bb = $this->input->post('bb');
        $bb = str_replace(',', '.', $bb);

        $tb = $this->input->post('tb');
        $tb = str_replace(',', '.', $tb);

        $lk = $this->input->post('lk');
        $lk = str_replace(',', '.', $lk);
        $data = [
            "ortu_id" => $this->input->post('ortu_id'),
            "anak_id" => $this->input->post('anak_id'),
            'kunjungan_id' => $this->input->post('kunjungan_id'),
            'tgl_ukur' => $this->input->post('tgl_ukur'),
            'bb' => $bb,
            'tb' => $tb,
            'lk' => $lk,
            'vaksin' => $this->input->post('vaksin'),
            'status_gizi' => $this->input->post('status_gizi'),
        ];

        $simpan = $this->Pengukuran_model->tambah($data);

        if ($simpan) {
            $this->session->set_flashdata('message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data berhasil ditambahkan
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>'
            );
        } else {
            $this->session->set_flashdata('message',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data gagal ditambahkan
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>'
            );
        }

        redirect('pengukuran');
    }   

    
    public function hapus_pengukuran($id)
    {
        $hapus = $this->Pengukuran_model->hapus($id);

        if ($hapus) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data berhasil dihapus
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>'
            );
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data gagal dihapus!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>'
            );
        }

        redirect('pengukuran');
    }
}
?>