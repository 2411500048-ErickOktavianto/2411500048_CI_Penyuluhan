<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ortu_controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ortu_model');   // file: application/models/Ortu_model.php
        $this->load->library('session');

        // kalau belum login, lempar ke login
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index()
    {
        $data['list_ortu'] = $this->Ortu_model->get_all();

        $this->load->view('template/header');     // BUKAN templates
        $this->load->view('template/sidebar');
        $this->load->view('ortu/index', $data);   // view konten ortu
        $this->load->view('template/footer');
    }


    public function tambah_ortu(){
        $this->form_validation->set_rules('nama_ibu', 'nama_ayah', 'required');
        if($this->form_validation->run() !== FALSE){
            $this->__simpan_ortu();
        }else{
            $this->load->view('template/header');
            $this->load->view('template/sidebar');
            $this->load->view('ortu/tambah');
            $this->load->view('template/footer');
        }
    }


    private function __simpan_ortu(){
        $data = [
            'nama_ibu' => $this->input->post('nama_ibu'),
            'nama_ayah' => $this->input->post('nama_ayah'),
            'hubungan' => $this->input->post('hubungan'),
            'telp' => $this->input->post('telp'),
            'alamat' => $this->input->post('alamat'),
            'create_at' => date('Y-m-d H:i:s') 
        ];

        $simpan = $this->Ortu_model->tambah($data);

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

        redirect('ortu');
    }
}
