<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_custom extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('admin/Pesanan_custom_model');
        $this->load->model('admin/Dashboard_model', 'dashboard_model');

        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'admin'){
            redirect('staff-login');
        }
    }

    public function index()
    {
        $data = $this->admin_data();
        $data['page_title'] = 'Pesanan Custom';
        $data['page_subtitle'] = 'Kelola pesanan custom outfit dari customer Lavéra.';
        $data['pesanan'] = $this->Pesanan_custom_model->get_all();
        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar', $data);
        $this->load->view('admin/pesanan/pesanan_custom', $data);
        $this->load->view('admin/layouts/footer');
    }

    // Endpoint lama dipertahankan untuk kompatibilitas form.
    public function update_status()
    {
        $id = $this->id_pesanan_post();
        $status = $this->input->post('status_pesanan', true);
        if ($status !== 'diproses') {
            $this->session->set_flashdata('error', 'Perubahan status tidak diizinkan pada tahap produksi.');
            redirect('admin/pesanan-custom');
            return;
        }
        $this->jalankan_produksi($id, false);
    }

    public function mulai_produksi()
    {
        $this->jalankan_produksi($this->id_pesanan_post(), false);
    }

    public function selesaikan_produksi()
    {
        $this->jalankan_produksi($this->id_pesanan_post(), true);
    }

    private function id_pesanan_post()
    {
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }
        $id = filter_var($this->input->post('id_pesanan', true), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        if ($id === false) {
            show_error('ID pesanan tidak valid.', 400);
        }
        return $id;
    }

    private function jalankan_produksi($id, $selesai)
    {
        if (!$this->Pesanan_custom_model->get_detail($id)) {
            show_404();
        }
        // Model menangani transaksi, locking, validasi DP dan notifikasi.
        $hasil = $selesai
            ? $this->Pesanan_custom_model->selesaikan_produksi($id)
            : $this->Pesanan_custom_model->mulai_produksi($id);

        if ($hasil) {
            $pesan = $selesai
                ? 'Produksi selesai. Tagihan pelunasan berhasil diterbitkan.'
                : 'Produksi pesanan custom berhasil dimulai.';
            $this->session->set_flashdata('success', $pesan);
        } else {
            $this->session->set_flashdata('error', 'Proses gagal. Periksa status pesanan, pembayaran DP, atau tagihan pelunasan yang sudah tersedia.');
        }
        redirect('admin/pesanan-custom');
    }

    public function kirim_pesanan()
    {
        $id = $this->id_pesanan_post();
        $resi = $this->input->post('no_resi', true);
        if (!is_string($resi) || trim($resi) === '' || strlen(trim($resi)) > 100 || preg_match('/[\x00-\x1F\x7F]/', $resi)) {
            $this->session->set_flashdata('error', 'Nomor resi tidak valid.');
            redirect('admin/pesanan-custom');
            return;
        }
        $this->jalankan_pemenuhan($id, 'kirim', trim($resi));
    }

    public function siap_diambil()
    {
        $this->jalankan_pemenuhan($this->id_pesanan_post(), 'pickup');
    }

    public function konfirmasi_pengambilan()
    {
        $this->jalankan_pemenuhan($this->id_pesanan_post(), 'serahkan');
    }

    private function jalankan_pemenuhan($id, $aksi, $resi = NULL)
    {
        if (!$this->Pesanan_custom_model->get_detail($id)) show_404();
        if ($aksi === 'kirim') {
            $hasil = $this->Pesanan_custom_model->kirim_pesanan($id, $resi);
        } elseif ($aksi === 'pickup') {
            $hasil = $this->Pesanan_custom_model->siap_diambil($id);
        } else {
            $hasil = $this->Pesanan_custom_model->konfirmasi_pengambilan($id);
        }
        $this->session->set_flashdata($hasil ? 'success' : 'error', $hasil ? 'Status pesanan berhasil diperbarui.' : 'Pemenuhan gagal. Periksa status dan pembayaran pesanan.');
        redirect('admin/pesanan-custom');
    }

    public function lihat_nota($id_pesanan = NULL)
    {
        $this->tampilkan_nota_custom($id_pesanan, FALSE);
    }

    public function download_nota($id_pesanan = NULL)
    {
        $this->tampilkan_nota_custom($id_pesanan, TRUE);
    }

    private function tampilkan_nota_custom($id_pesanan, $mode_cetak)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'admin' ||
            (int) $this->session->userdata('id_user') <= 0) {
            show_error('Akses nota tidak diizinkan.', 403);
            return;
        }
        if (!is_scalar($id_pesanan) || !ctype_digit((string) $id_pesanan) || (int) $id_pesanan <= 0) {
            show_404();
            return;
        }
        $nota = $this->Pesanan_custom_model->get_nota_custom((int) $id_pesanan);
        if (!$nota || $nota->status_pesanan !== 'selesai' || $nota->status_pelunasan !== 'lunas' || empty($nota->tanggal_selesai)) {
            show_404();
            return;
        }
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('admin/pesanan/nota_custom', array(
            'nota' => $nota,
            'role' => 'admin',
            'auto_print' => (bool) $mode_cetak
        ));
    }

    public function detail($id_pesanan)
    {
        $data = $this->admin_data();

        $data['page_title'] = 'Detail Pesanan Custom';
        $data['page_subtitle'] = 'Informasi lengkap pesanan custom outfit customer.';

        $data['pesanan'] = $this->Pesanan_custom_model->get_detail($id_pesanan);

        if(!$data['pesanan']){
            show_404();
        }

        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar', $data);
        $this->load->view('admin/pesanan/detail_pesanan_custom', $data);
        $this->load->view('admin/layouts/footer');
    }

    private function admin_data()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] =
            $this->dashboard_model->get_admin_profile($id_user);

        return $data;
    }
}
