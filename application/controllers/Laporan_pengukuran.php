<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_pengukuran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengukuran_model');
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
        $this->load->view('laporan_pengukuran/index');
        $this->load->view('template/footer');
    }

    // // cetak PDF (tanpa filter)
    public function cetak()
    {
        $data['laporan'] = $this->Pengukuran_model->get_laporan();

        $html = $this->load->view('laporan_pengukuran/cetak', $data, true);
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $this->pdf->stream("laporan_kunjungan.pdf", ["Attachment" => false]);
    }
}
