<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kunjungan_controller extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Anak_model');
        $this->load->model('Kunjungan_model');
        // $this->load->model('Ortu_model');
        // $this->load->library(['session', 'form_validation']);

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

   public function index()
    {
        $data['list_kunjungan'] = $this->Kunjungan_model->get_all();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('kunjungan/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah_kunjungan(){
        $data['anak'] = $this->Anak_model->get_all(); // ← DATA ANAK
        $this->form_validation->set_rules('anak_id', 'Nama Anak', 'required');
        if($this->form_validation->run() !== FALSE){
            $this->__simpan_kunjungan();
        }else{
            $this->load->view('template/header');
            $this->load->view('template/sidebar');
            $this->load->view('kunjungan/tambah', $data);
            $this->load->view('template/footer');
        }
    }

    
    private function __simpan_kunjungan(){
        $data = [
            'anak_id' => $this->input->post('anak_id'),
            'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
            'fasilitas' => $this->input->post('fasilitas'),
        ];

        $simpan = $this->Kunjungan_model->tambah($data);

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

        redirect('kunjungan');
    }


    public function hapus_kunjungan($id)
    {
        $hapus = $this->Kunjungan_model->hapus($id);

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

        redirect('kunjungan');
    }
    // public function ubah_kunjungan($id) {
    //     if ($this->input->post()) {
    //         $this->Kunjungan_model->update_kunjungan($id, $this->input->post());
    //         redirect('kunjungan');
    //     }
    //     $data['kunjungan'] = $this->Kunjungan_model->get_kunjungan($id);
    //     $this->load->view('kunjungan/ubah', $data);
    // }
}

?>