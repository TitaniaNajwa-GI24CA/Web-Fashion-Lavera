<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_penjualan_custom extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'admin' ||
            (int) $this->session->userdata('id_user') <= 0) {
            redirect('staff-login');
        }

        $this->load->model('admin/Laporan_penjualan_custom_model');
        $this->load->model('admin/Dashboard_model', 'dashboard_model');
    }

    // Validasi filter yang digunakan pada halaman dan seluruh ekspor.
    private function get_filter()
    {
        $bulan = $this->input->get('bulan', true);
        $tahun = $this->input->get('tahun', true);

        if ($bulan !== null && $bulan !== '') {
            if (!is_scalar($bulan) || !ctype_digit((string) $bulan) ||
                (int) $bulan < 1 || (int) $bulan > 12) {
                show_error('Filter bulan tidak valid.', 400);
            }
        }

        if ($tahun !== null && $tahun !== '') {
            if (!is_scalar($tahun) || !preg_match('/^[0-9]{4}$/D', (string) $tahun) ||
                (int) $tahun < 1000) {
                show_error('Filter tahun tidak valid.', 400);
            }
        }

        return array($bulan, $tahun);
    }

    // Satu sumber data untuk tampilan, PDF, dan Excel.
    private function data_laporan()
    {
        list($bulan, $tahun) = $this->get_filter();

        $laporan = $this->Laporan_penjualan_custom_model
            ->get_laporan($bulan, $tahun);

        $ringkasan = $this->Laporan_penjualan_custom_model->ringkasan($laporan);

        return array_merge($ringkasan, array(
            'bulan' => $bulan,
            'tahun' => $tahun,
            'laporan' => $laporan,
            'ringkasan' => $ringkasan,
            'total_transaksi' => $ringkasan['jumlah_transaksi']
        ));
    }

    public function index()
    {
        $this->output->set_header('Cache-Control: private, no-store');
        $data = $this->data_laporan();
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] = $this->dashboard_model
            ->get_admin_profile($id_user);
        $data['page_title'] = 'Laporan Penjualan Custom';
        $data['page_subtitle'] = 'Laporan pesanan selesai dan lunas berdasarkan tanggal penyelesaian.';

        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar', $data);
        $this->load->view('admin/laporan/laporan_custom', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function download_pdf()
    {
        $this->output->set_header('Cache-Control: private, no-store');
        $data = $this->data_laporan();
        $this->load->view('admin/laporan/pdf_custom', $data);
    }

    public function download_excel()
    {
        $this->output->set_header('Cache-Control: private, no-store');
        $data = $this->data_laporan();
        $this->load->view('admin/laporan/excel_custom', $data);
    }
}
