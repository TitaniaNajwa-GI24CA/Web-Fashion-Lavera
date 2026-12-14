<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_custom extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('admin/Request_custom_model');
        $this->load->model('admin/Dashboard_model', 'dashboard_model');

        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'admin') {
            redirect('staff-login');
        }
    }

    public function index()
    {
        $data = $this->admin_data();

        $data['page_title'] = 'Request Custom';
        $data['page_subtitle'] = 'Kelola request custom outfit dari customer Lavéra.';
        $data['request_custom'] = $this->Request_custom_model->get_all();

        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar', $data);
        $this->load->view('admin/request_custom/index', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function update()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }

        $id_request = filter_var(
            $this->input->post('id_request'),
            FILTER_VALIDATE_INT
        );
        $status = $this->input->post('status_request', TRUE);

        if (!$id_request || $id_request < 1 ||
            !in_array($status, array('Disetujui', 'Ditolak'), TRUE)) {
            $this->kembali(FALSE, 'Data validasi tidak valid.');
            return;
        }

        $model = $this->Request_custom_model;
        $data = array('status_request' => $status);
        $penawaran = NULL;

        if ($status === 'Disetujui') {
            $penawaran = $model->hitung_penawaran(
                $this->input->post('estimasi_harga'),
                $this->input->post('diskon_custom'),
                $this->input->post('uang_muka')
            );

            $hari = filter_var(
                $this->input->post('estimasi_waktu'),
                FILTER_VALIDATE_INT
            );

            if (!$penawaran || !$hari || $hari < 1 || $hari > 3650) {
                $this->kembali(FALSE, 'Periksa harga, diskon, uang muka dan estimasi waktu produksi.');
                return;
            }

            $data['estimasi_harga'] = $penawaran['estimasi_harga'];
            $data['diskon_custom'] = $penawaran['diskon_custom'];
            $data['uang_muka'] = $penawaran['uang_muka'];
            $data['estimasi_waktu'] = $hari;
        }

        $this->db->trans_begin();

        $locked = $model->lock_request($id_request);

        if (!$locked || $locked->status_request !== 'Pending' ||
            $model->cek_pesanan_request($id_request) ||
            $model->get_tagihan_dp($id_request)) {
            $this->db->trans_rollback();
            $this->kembali(FALSE, 'Request tidak ditemukan atau sudah divalidasi.');
            return;
        }

        $request = $model->get_by_id($id_request);

        if (!$request || empty($request->id_user) ||
            !$model->update($id_request, $data)) {
            $this->db->trans_rollback();
            $this->kembali(FALSE, 'Gagal menyimpan validasi request.');
            return;
        }

        $id_pembayaran = NULL;

        if ($status === 'Disetujui') {
            $id_pembayaran = $model->buat_tagihan_dp(
                $id_request,
                $penawaran['uang_muka']
            );

            if (!$id_pembayaran) {
                $this->db->trans_rollback();
                $this->kembali(FALSE, 'Gagal menerbitkan tagihan uang muka.');
                return;
            }
        }

        $disetujui = $status === 'Disetujui';

        $notifikasi = array(
            'id_user'          => (int) $request->id_user,
            'id_pesanan'       => NULL,
            'id_pembayaran'    => $id_pembayaran,
            'id_request'       => (int) $id_request,
            'target_role'      => 'customer',
            'jenis_notifikasi' => $disetujui ? 'request_disetujui' : 'request_ditolak',
            'judul_notifikasi' => $disetujui ? 'Request Custom Disetujui' : 'Request Custom Ditolak',
            'pesan_notifikasi' => 'Request custom kategori ' .
                $request->kategori_custom .
                ($disetujui
                    ? ' telah disetujui. Silakan cek tagihan uang muka kamu.'
                    : ' belum dapat disetujui. Silakan cek detail request kamu.'),
            'status_baca'      => 'belum_dibaca'
        );

        if (!$model->insert_notifikasi($notifikasi) ||
            $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->kembali(FALSE, 'Gagal menyimpan notifikasi. Validasi dibatalkan.');
            return;
        }

        if (!$this->db->trans_commit()) {
            $this->kembali(FALSE, 'Gagal menyelesaikan transaksi validasi.');
            return;
        }

        $this->kembali(
            TRUE,
            $disetujui
                ? 'Request disetujui dan tagihan uang muka berhasil diterbitkan.'
                : 'Request custom berhasil ditolak.'
        );
    }

    private function kembali($berhasil, $pesan)
    {
        $this->session->set_flashdata(
            $berhasil ? 'success' : 'error',
            $pesan
        );

        redirect('admin/request-custom');
    }

    private function admin_data()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] =
            $this->dashboard_model->get_admin_profile($id_user);

        return $data;
    }
}