<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pembayaran_pakaian_jadi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('kasir/pembayaran_pakaian_jadi_model');
        $this->load->model('kasir/dashboard_kasir_model');

        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'kasir'){
            redirect('staff-login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] = $this->dashboard_kasir_model->get_kasir_profile($id_user);
        $data['page_title'] = 'Pembayaran Pakaian Jadi';
        $data['page_subtitle'] = 'Kelola pembayaran pakaian jadi customer Lavéra.';

        $data['pembayaran'] = $this->pembayaran_pakaian_jadi_model->get_all();
        $data['pesanan_cash'] = $this->pembayaran_pakaian_jadi_model->get_pesanan_belum_cash();

        $this->load->view('kasir/layouts/header');
        $this->load->view('kasir/layouts/sidebar');
        $this->load->view('kasir/layouts/topbar', $data);
        $this->load->view('kasir/pembayaran/pembayaran_pakaian_jadi', $data);
        $this->load->view('kasir/layouts/footer');
    }

    // Pembayaran tunai menggunakan tagihan yang sudah tersedia.
    public function simpan_cash()
    {
        $this->wajib_post();
        $id_pesanan = (int) $this->input->post('id_pesanan');
        $tagihan = $this->db->where('id_pesanan', $id_pesanan)
            ->where('jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where('metode_pembayaran', 'cash')
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->get('tbl_pembayaran')->row();

        if (!$tagihan) {
            $this->kembali('error', 'Tagihan tunai tidak tersedia.');
            return;
        }

        $jumlah = $this->input->post('jumlah_bayar');
        if (!is_numeric($jumlah) || (float) $jumlah !== (float) $tagihan->jumlah_bayar) {
            $this->kembali('error', 'Jumlah pembayaran harus sesuai tagihan.');
            return;
        }

        $this->verifikasi((int) $tagihan->id_pembayaran, 'berhasil');
    }

    public function update_status()
    {
        $this->wajib_post();
        $this->verifikasi(
            (int) $this->input->post('id_pembayaran'),
            $this->input->post('status_pembayaran', true)
        );
    }

    private function wajib_post()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }
    }

    private function kembali($jenis, $pesan)
    {
        $this->session->set_flashdata($jenis, $pesan);
        redirect('kasir/pembayaran-pakaian-jadi');
    }

    // Verifikasi hanya dapat dilakukan terhadap tagihan yang menunggu.
    private function verifikasi($id_pembayaran, $status)
    {
        if (!in_array($status, ['berhasil', 'ditolak'], true)) {
            $this->kembali('error', 'Status verifikasi tidak valid.');
            return;
        }

        $kasir = $this->db->select('k.id_kasir')->from('tbl_kasir k')
            ->join('tbl_users u', 'u.id_user = k.id_user')
            ->where('k.id_user', (int) $this->session->userdata('id_user'))
            ->where('u.role', 'kasir')->where('u.status_akun', 'aktif')
            ->get()->row();
        if (!$kasir) {
            show_error('Akun kasir tidak aktif atau tidak tersedia.', 403);
            return;
        }

        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        try {
            $lock = $this->db->query(
                'SELECT id_pembayaran FROM tbl_pembayaran WHERE id_pembayaran = ? FOR UPDATE',
                [$id_pembayaran]
            );
            if (!$lock || !$lock->row()) {
                throw new RuntimeException('Tagihan tidak tersedia.');
            }

            $p = $this->pembayaran_pakaian_jadi_model->get_by_id($id_pembayaran);
            if (!$p || $p->status_pembayaran !== 'menunggu_verifikasi' ||
                !in_array($p->metode_pembayaran, ['cash', 'transfer'], true)) {
                throw new RuntimeException('Tagihan tidak dapat diverifikasi ulang.');
            }

            $order = $this->db->query(
                'SELECT * FROM tbl_pesanan WHERE id_pesanan = ? FOR UPDATE',
                [$p->id_pesanan]
            );
            $order = $order ? $order->row() : NULL;
            if (!$order || $order->status_pesanan !== 'pending' ||
                $order->status_pelunasan !== 'belum_lunas' ||
                (float) $order->total_bayar !== (float) $p->jumlah_bayar) {
                throw new RuntimeException('Kondisi pesanan atau nominal tagihan tidak sesuai.');
            }
            if ($status === 'berhasil' && $p->metode_pembayaran === 'transfer' &&
                empty($p->bukti_pembayaran)) {
                throw new RuntimeException('Bukti transfer belum tersedia.');
            }

            $now = date('Y-m-d H:i:s');
            $data = [
                'status_pembayaran' => $status,
                'id_kasir' => $kasir->id_kasir,
                'tanggal_verifikasi' => $now
            ];
            if ($status === 'berhasil' && $p->metode_pembayaran === 'cash') {
                $data['tanggal_pembayaran'] = $now;
            }
            if (!$this->pembayaran_pakaian_jadi_model->update($id_pembayaran, $data)) {
                throw new RuntimeException('Gagal memperbarui pembayaran.');
            }
            if (!$this->pembayaran_pakaian_jadi_model->update_pesanan($p->id_pesanan, [
                'status_pelunasan' => $status === 'berhasil' ? 'lunas' : 'belum_lunas'
            ])) {
                throw new RuntimeException('Gagal memperbarui pelunasan.');
            }

            $berhasil = $status === 'berhasil';
            $this->kirim_notifikasi($p, $p->id_user_customer, 'customer',
                $berhasil ? 'pembayaran_berhasil' : 'pembayaran_ditolak',
                $berhasil ? 'Konfirmasi Pembayaran Telah Berhasil' : 'Pembayaran Ditolak',
                $berhasil ? 'Pembayaran pesanan '.$p->kode_pesanan.' telah diverifikasi. Kwitansi dapat diakses setelah fitur kwitansi tersedia.' :
                    'Pembayaran pesanan '.$p->kode_pesanan.' ditolak. Silakan konfirmasi ulang pembayaran.');

            if ($berhasil) {
                $admins = $this->db->select('id_user')->where('role', 'admin')
                    ->where('status_akun', 'aktif')->get('tbl_users')->result();
                foreach ($admins as $admin) {
                    $this->kirim_notifikasi($p, $admin->id_user, 'admin',
                        'pembayaran_berhasil', 'Pembayaran Pesanan Berhasil',
                        'Pesanan '.$p->kode_pesanan.' telah lunas dan siap diproses.');
                }
            }

            if (!$this->db->trans_status() || !$this->db->trans_commit()) {
                throw new RuntimeException('Transaksi verifikasi gagal.');
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->db->db_debug = $debug;
            log_message('error', 'Verifikasi pembayaran: '.$e->getMessage());
            $this->kembali('error', 'Verifikasi gagal. Pastikan tagihan masih menunggu dan data pembayaran sesuai.');
            return;
        }

        $this->db->db_debug = $debug;
        $this->kembali('success', 'Status pembayaran berhasil diperbarui.');
    }

    private function kirim_notifikasi($p, $id_user, $role, $jenis, $judul, $pesan)
    {
        if (!$id_user || !$this->pembayaran_pakaian_jadi_model->insert_notifikasi([
            'id_user' => $id_user,
            'id_pesanan' => $p->id_pesanan,
            'id_pembayaran' => $p->id_pembayaran,
            'id_request' => NULL,
            'target_role' => $role,
            'jenis_notifikasi' => $jenis,
            'judul_notifikasi' => $judul,
            'pesan_notifikasi' => $pesan,
            'status_baca' => 'belum_dibaca'
        ])) {
            throw new RuntimeException('Gagal menyimpan notifikasi.');
        }
    }

    public function cetak_kwitansi($id_pembayaran)
    {
        $data['kwitansi'] =
            $this->pembayaran_pakaian_jadi_model->get_kwitansi($id_pembayaran);

        if(!$data['kwitansi']){
            show_404();
        }

        $data['nama_kasir'] =
            $this->session->userdata('nama_user') ?? 'Kasir Lavéra';

        $this->load->view('kasir/pembayaran/kwitansi_pakaian_jadi', $data);
    }
    public function lihat_invoice($id_pembayaran = NULL)
    {
        $this->tampilkan_invoice($id_pembayaran, FALSE);
    }

    public function download_invoice($id_pembayaran = NULL)
    {
        $this->tampilkan_invoice($id_pembayaran, TRUE);
    }

    private function tampilkan_invoice($id_pembayaran, $print_mode)
    {
        if (!ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran <= 0) {
            show_404();
            return;
        }

        $invoice = $this->pembayaran_pakaian_jadi_model->get_invoice((int) $id_pembayaran);
        if (!$invoice) {
            show_404();
            return;
        }

        $data = [
            'invoice' => $invoice,
            'items' => $invoice->items,
            'print_mode' => $print_mode,
            'page_title' => 'Invoice Pakaian Jadi',
            'kembali_url' => site_url('kasir/pembayaran-pakaian-jadi')
        ];
        $this->load->view('kasir/pembayaran/invoice_pakaian_jadi', $data);
    }
}