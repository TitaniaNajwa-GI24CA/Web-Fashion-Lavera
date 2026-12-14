<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelunasan_custom extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('kasir/Pelunasan_custom_model');
        $this->load->model('kasir/Dashboard_kasir_model');

        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'kasir'){
            redirect('staff-login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] =
            $this->Dashboard_kasir_model->get_kasir_profile($id_user);

        $data['page_title'] = 'Pelunasan Custom';
        $data['page_subtitle'] = 'Kelola verifikasi pembayaran pelunasan custom outfit.';

        $data['pembayaran'] =
            $this->Pelunasan_custom_model->get_all();

        $this->load->view('kasir/layouts/header');
        $this->load->view('kasir/layouts/sidebar');
        $this->load->view('kasir/layouts/topbar', $data);
        $this->load->view('kasir/pembayaran/pelunasan_custom', $data);
        $this->load->view('kasir/layouts/footer');
    }

    // Verifikasi pelunasan melalui Model; transaksi dikelola oleh Model.
    public function update_status()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $user = $this->session->userdata('id_user');
        if (!is_scalar($user) || !ctype_digit((string) $user) || (int) $user < 1 ||
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'kasir') {
            show_error('Akses ditolak.', 403);
            return;
        }
        $aktif = $this->db->get_where('tbl_users', array(
            'id_user' => (int) $user, 'role' => 'kasir', 'status_akun' => 'aktif'
        ))->row();
        $profil = $this->Dashboard_kasir_model->get_kasir_profile((int) $user);
        if (!$aktif || !$profil) {
            show_error('Akses Kasir tidak valid.', 403);
            return;
        }
        $id = $this->input->post('id_pembayaran', TRUE);
        $status = $this->input->post('status_pembayaran', TRUE);
        if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1 ||
            !in_array($status, array('berhasil', 'ditolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Data verifikasi tidak valid.');
            redirect('kasir/pelunasan-custom');
            return;
        }
        $hasil = $this->Pelunasan_custom_model->verifikasi_pelunasan(
            (int) $id, (int) $user, $status
        );
        if (!empty($hasil['success'])) {
            $pesan = $status === 'berhasil'
                ? 'Pembayaran pelunasan berhasil diverifikasi. Pesanan telah lunas.'
                : 'Pembayaran pelunasan ditolak. Customer telah diberi notifikasi.';
            $this->session->set_flashdata('success', $pesan);
        } else {
            $this->session->set_flashdata('error', 'Verifikasi gagal. Periksa data dan status pembayaran.');
        }
        redirect('kasir/pelunasan-custom');
    }

    public function lihat_invoice($id_pembayaran = NULL)
    {
        $this->tampilkan_invoice_pelunasan($id_pembayaran, FALSE);
    }

    public function download_invoice($id_pembayaran = NULL)
    {
        $this->tampilkan_invoice_pelunasan($id_pembayaran, TRUE);
    }

    private function tampilkan_invoice_pelunasan($id_pembayaran, $auto_print)
    {
        if (!ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran < 1) {
            show_404();
            return;
        }

        $profil = $this->Dashboard_kasir_model->get_kasir_profile(
            $this->session->userdata('id_user')
        );
        if (!$profil) {
            show_error('Akses Kasir tidak valid.', 403);
            return;
        }

        $invoice = $this->Pelunasan_custom_model->get_invoice_pelunasan((int) $id_pembayaran);
        if (!$invoice) {
            show_404();
            return;
        }

        $data = array(
            'invoice' => $invoice,
            'page_title' => 'Invoice Pelunasan Custom',
            'no_invoice' => $invoice->no_invoice,
            'auto_print' => (bool) $auto_print,
            'print_mode' => (bool) $auto_print
        );
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('kasir/pembayaran/invoice_pelunasan_custom', $data);
    }

    public function lihat_kwitansi($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_pelunasan($id_pembayaran, FALSE);
    }

    public function download_kwitansi($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_pelunasan($id_pembayaran, TRUE);
    }

    // Pertahankan URL lama sebagai alias halaman kwitansi.
    public function cetak_kwitansi($id_pembayaran = NULL)
    {
        $this->lihat_kwitansi($id_pembayaran);
    }

    private function tampilkan_kwitansi_pelunasan($id_pembayaran, $auto_print)
    {
        $user = $this->session->userdata('id_user');
        if (!is_scalar($user) || !ctype_digit((string) $user) || (int) $user < 1 ||
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'kasir') {
            show_error('Akses ditolak.', 403);
            return;
        }
        $aktif = $this->db->get_where('tbl_users', array(
            'id_user' => (int) $user, 'role' => 'kasir', 'status_akun' => 'aktif'
        ))->row();
        $profil = $this->Dashboard_kasir_model->get_kasir_profile((int) $user);
        if (!$aktif || !$profil) {
            show_error('Akses Kasir tidak valid.', 403);
            return;
        }
        if (!is_scalar($id_pembayaran) || !ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran < 1) {
            show_404();
            return;
        }
        $kwitansi = $this->Pelunasan_custom_model->get_kwitansi_pelunasan((int) $id_pembayaran);
        if (!$kwitansi) {
            show_404();
            return;
        }
        $data = array(
            'kwitansi' => $kwitansi,
            'nama_kasir' => $kwitansi->nama_kasir,
            'no_kwitansi' => $kwitansi->no_kwitansi,
            'page_title' => 'Kwitansi Pelunasan Custom',
            'auto_print' => (bool) $auto_print,
            'print_mode' => (bool) $auto_print
        );
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('kasir/pembayaran/kwitansi_pelunasan_custom', $data);
    }
}
