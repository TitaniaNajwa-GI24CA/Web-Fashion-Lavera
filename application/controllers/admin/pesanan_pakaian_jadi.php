<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_pakaian_jadi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('admin/pesanan_pakaian_jadi_model');
        $this->load->model('admin/Dashboard_model', 'dashboard_model');

        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'admin'){
            redirect('staff-login');
        }
    }

    public function index()
    {
        $data = $this->admin_data();
        $data['page_title'] = 'Pesanan Pakaian Jadi';
        $data['page_subtitle'] = 'Kelola pesanan pakaian jadi dari customer Lavéra.';
        $data['pesanan'] = $this->pesanan_pakaian_jadi_model->get_all();
        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar', $data);
        $this->load->view('admin/pesanan/pesanan_pakaian_jadi', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function update_status()
    {
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $id = filter_var($this->input->post('id_pesanan'), FILTER_VALIDATE_INT);
        $status = $this->input->post('status_pesanan', true);
        $resi = $this->input->post('no_resi', true);
        if (!$id || $id < 1 || !is_string($status)) {
            show_error('Data pesanan tidak valid.', 400);
        }

        // Pembatalan memerlukan pengembalian stok dan penutupan tagihan.
        $messages = [
            'diproses' => ['pesanan_diproses', 'Pesanan Diproses', 'sedang diproses.'],
            'siap_diambil' => ['pesanan_siap_diambil', 'Pesanan Siap Diambil', 'siap diambil di toko.'],
            'dikirim' => ['pesanan_dikirim', 'Pesanan Dikirim', 'telah dikirim.']
        ];
        if (!isset($messages[$status])) {
            $this->kembali(false, 'Perubahan status tidak diizinkan.');
            return;
        }
        $update = ['status_pesanan' => $status];
        $this->db->trans_begin();
        $locked = $this->db->query(
            'SELECT id_pesanan FROM tbl_pesanan WHERE id_pesanan = ? AND tipe_pesanan = ? FOR UPDATE',
            [$id, 'pakaian_jadi']
        );
        if (!$locked || !$locked->row()) {
            $this->db->trans_rollback();
            show_404();
            return;
        }
        $pesanan = $this->pesanan_pakaian_jadi_model->get_detail($id);
        // Kedua metode memakai status existing dikirim; metode membedakan maknanya.
        $penyerahan = $pesanan && $status === 'dikirim' && $pesanan->metode_pengambilan === 'pickup';
        if ($pesanan && $status === 'dikirim') {
            if ($penyerahan) {
                if ($pesanan->status_pesanan !== 'siap_diambil') {
                    $this->db->trans_rollback();
                    $this->kembali(false, 'Pesanan pickup harus Siap Diambil sebelum diserahkan.');
                    return;
                }
            } elseif ($pesanan->metode_pengambilan === 'delivery') {
                if (!is_string($resi) || trim($resi) === '' || strlen(trim($resi)) > 100) {
                    $this->db->trans_rollback();
                    $this->kembali(false, 'Nomor resi wajib diisi, maksimal 100 karakter.');
                    return;
                }
                $update['no_resi'] = trim($resi);
            } else {
                $this->db->trans_rollback();
                $this->kembali(false, 'Metode pengambilan tidak valid.');
                return;
            }
        }
        if (!$pesanan || !$pesanan->id_user ||
            !$this->pesanan_pakaian_jadi_model->update_status($id, $update)) {
            $this->db->trans_rollback();
            $this->kembali(false, 'Status tidak dapat diubah. Periksa pelunasan dan tahapan pesanan.');
            return;
        }

        list($jenis, $judul, $pesan) = $messages[$status];
        if ($penyerahan) {
            $judul = 'Pesanan Sudah Diserahkan';
            $pesan = 'telah diserahkan di toko. Silakan konfirmasi penerimaan untuk menyelesaikan pesanan.';
        }
        $ok = $this->db->insert('tbl_notifikasi', [
            'id_user' => $pesanan->id_user,
            'id_pesanan' => $id,
            'id_pembayaran' => $pesanan->id_pembayaran,
            'target_role' => 'customer',
            'jenis_notifikasi' => $jenis,
            'judul_notifikasi' => $judul,
            'pesan_notifikasi' => 'Pesanan ' . $pesanan->kode_pesanan . ' ' . $pesan,
            'status_baca' => 'belum_dibaca',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        if (!$ok || $this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->kembali(false, 'Pembaruan pesanan gagal disimpan.');
            return;
        }
        if (!$this->db->trans_commit()) {
            $this->kembali(false, 'Pembaruan pesanan gagal disimpan.');
            return;
        }
        $this->kembali(true, $penyerahan
            ? 'Penyerahan berhasil dicatat. Menunggu konfirmasi penerimaan Customer.'
            : 'Status pesanan berhasil diperbarui.');
    }

    private function kembali($success, $message)
    {
        $this->session->set_flashdata($success ? 'success' : 'error', $message);
        redirect('admin/pesanan-pakaian-jadi');
    }

    private function admin_data()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] =
            $this->dashboard_model->get_admin_profile($id_user);

        return $data;
    }

    public function detail($id_pesanan)
    {
        $data = $this->admin_data();

        $data['page_title'] = 'Detail Pesanan';
        $data['page_subtitle'] = 'Informasi lengkap pesanan customer';

        $data['pesanan'] =
            $this->pesanan_pakaian_jadi_model->get_detail($id_pesanan);

        if(!$data['pesanan']){
            show_404();
        }

        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar',$data);
        $this->load->view('admin/pesanan/detail_pesanan',$data);
        $this->load->view('admin/layouts/footer');
    }
}