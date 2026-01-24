<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anak_controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Anak_model');
        $this->load->model('Ortu_model');
        $this->load->library(['session', 'form_validation']);

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index()
    {
        $data['list_anak'] = $this->Anak_model->get_all();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('anak/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah_anak()
    {
        $this->form_validation->set_rules('ortu_id', 'Orang Tua', 'required');
        $this->form_validation->set_rules('nama', 'Nama Anak', 'required');
        $this->form_validation->set_rules('nik', 'NIK', 'required');
        $this->form_validation->set_rules(
            'bb_lahir',
            'Berat Badan Lahir',
            'numeric'
        );
        $this->form_validation->set_rules('jk', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['ortu'] = $this->Ortu_model->get_all();

            $this->load->view('template/header');
            $this->load->view('template/sidebar');
            $this->load->view('anak/tambah', $data);
            $this->load->view('template/footer');
        } else {
            $this->__simpan_anak();
        }
    }

    private function __simpan_anak()
    {
        $bb_lahir = $this->input->post('bb_lahir');
        $bb_lahir = str_replace(',', '.', $bb_lahir);

        $data = [
            'ortu_id'   => $this->input->post('ortu_id'),
            'nama'      => $this->input->post('nama'),
            'nik'       => $this->input->post('nik'),
            'jk'        => $this->input->post('jk'),
            'bb_lahir'  => $this->input->post('bb_lahir'),
            'tb_lahir'  => $this->input->post('tb_lahir'),
            'tgl_lahir' => $this->input->post('tgl_lahir'),
            'goldar'    => $this->input->post('goldar'),
            'create_at' => date('Y-m-d H:i:s')
        ];

        $simpan = $this->Anak_model->tambah($data);

        if ($simpan) {
            $this->session->set_flashdata('message',
                '<div class="alert alert-success">Data anak berhasil ditambahkan</div>'
            );
        } else {
            $this->session->set_flashdata('message',
                '<div class="alert alert-danger">Data anak gagal ditambahkan</div>'
            );
        }

        redirect('anak');
    }

    public function hapus_anak($id)
    {
        $hapus = $this->Anak_model->hapus($id);

        if ($hapus) {
            $this->session->set_flashdata('message',
                '<div class="alert alert-success">Data anak berhasil dihapus</div>'
            );
        } else {
            $this->session->set_flashdata('message',
                '<div class="alert alert-danger">Data anak gagal dihapus</div>'
            );
        }

        redirect('anak');
    }

    public function ubah_anak($id)
    {
        // ambil data server berdasar ID
        $anak = $this->Anak_model->get_by_id($id);
        if (!$anak) {
            show_404();
        }
        // rules form
        $this->form_validation->set_rules('ortu_id', 'Ortu ID', 'required');
        $this->form_validation->set_rules('nama', 'Nama Anak', 'required');
        $this->form_validation->set_rules('nik', 'NIK', 'required');
        $this->form_validation->set_rules('jk', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules(
            'bb_lahir',
            'Berat Badan Lahir',
            'numeric'
        );
        $this->form_validation->set_rules('tb_lahir', 'Tinggi Lahir', 'required');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('goldar', 'Golongan Darah', 'required');

        if ($this->form_validation->run() === FALSE) {
            // tampilkan form edit dengan data lama
            $data['anak'] = $anak;
            $data['ortu'] = $this->Ortu_model->get_all();
            $this->load->view('template/header');
            $this->load->view('template/sidebar');
            $this->load->view('anak/edit', $data);
            $this->load->view('template/footer');
        } else {
            // simpan perubahan
            $bb_lahir = $this->input->post('bb_lahir');
            $bb_lahir = str_replace(',', '.', $bb_lahir);
            $updateData = [
                'ortu_id'   => $this->input->post('ortu_id', TRUE),
                'nama'      => $this->input->post('nama', TRUE),
                'nik'       => $this->input->post('nik', TRUE),
                'jk'        => $this->input->post('jk', TRUE),
                'bb_lahir'  => $bb_lahir,
                'tb_lahir'  => $this->input->post('tb_lahir', TRUE),
                'tgl_lahir' => $this->input->post('tgl_lahir', TRUE),
                'goldar'    => $this->input->post('goldar', TRUE),
            ];

            $update = $this->Anak_model->update($id, $updateData);

            if ($update) {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Data berhasil diupdate
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>'
                );
            } else {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Data gagal diupdate
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>'
                );
            }

            redirect('anak');
        }

    }
}
