<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_kunjungan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kunjungan_model');
        $this->load->library('Pdf');

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    // halaman laporan (card)
    public function index()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('laporan_kunjungan/index'); // ← HAPUS $data
        $this->load->view('template/footer');
    }

    // // cetak PDF (tanpa filter)
    public function cetak()
    {
        $data['laporan'] = $this->Kunjungan_model->get_laporan();

        $html = $this->load->view('laporan_kunjungan/cetak', $data, true);

        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $this->pdf->stream("laporan_kunjungan.pdf", ["Attachment" => false]);
    }
}
