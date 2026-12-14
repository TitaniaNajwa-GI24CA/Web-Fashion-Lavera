<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_dp_custom extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('kasir/Pembayaran_dp_custom_model');
        $this->load->model('kasir/Dashboard_kasir_model');

        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'kasir') {
            redirect('staff-login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] =
            $this->Dashboard_kasir_model->get_kasir_profile($id_user);

        $data['page_title'] = 'Pembayaran Uang Muka Custom';
        $data['page_subtitle'] = 'Kelola verifikasi pembayaran DP custom outfit.';

        $data['pembayaran'] =
            $this->Pembayaran_dp_custom_model->get_all();

        $this->load->view('kasir/layouts/header');
        $this->load->view('kasir/layouts/sidebar');
        $this->load->view('kasir/layouts/topbar', $data);
        $this->load->view('kasir/pembayaran/pembayaran_dp_custom', $data);
        $this->load->view('kasir/layouts/footer');
    }

    public function lihat_invoice($id_pembayaran = NULL)
    {
        $this->tampilkan_invoice_dp($id_pembayaran, FALSE);
    }

    public function download_invoice($id_pembayaran = NULL)
    {
        $this->tampilkan_invoice_dp($id_pembayaran, TRUE);
    }

    private function tampilkan_invoice_dp($id_pembayaran, $print_mode)
    {
        if (!ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran < 1) {
            show_404();
            return;
        }

        $invoice = $this->Pembayaran_dp_custom_model->get_invoice_dp(
            (int) $id_pembayaran
        );

        if (!$invoice || empty($invoice->id_pembayaran) ||
            in_array($invoice->status_request, array('Pending', 'Ditolak'), TRUE)) {
            show_404();
            return;
        }

        $data = array(
            'invoice' => $invoice,
            'page_title' => 'Invoice Uang Muka Custom',
            'no_invoice' => 'INV-DP-' . str_pad(
                $invoice->id_pembayaran, 6, '0', STR_PAD_LEFT
            ),
            'sisa_pelunasan' => max(0, round(
                (float) $invoice->total_setelah_diskon -
                (float) $invoice->nominal_invoice_dp, 2
            )),
            'print_mode' => (bool) $print_mode
        );

        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('kasir/pembayaran/invoice_dp_custom', $data);
    }

    /** Menampilkan kwitansi DP yang sudah berhasil diverifikasi. */
    public function lihat_kwitansi($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_dp($id_pembayaran, FALSE);
    }

    /** Membuka kwitansi dalam mode cetak / simpan PDF. */
    public function download_kwitansi($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_dp($id_pembayaran, TRUE);
    }

    private function tampilkan_kwitansi_dp($id_pembayaran, $print_mode)
    {
        if (!ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran < 1) {
            show_404();
            return;
        }

        $id_user = (int) $this->session->userdata('id_user');
        $kasir = $this->Pembayaran_dp_custom_model->get_kasir_by_user($id_user);
        $aktif = $this->db->get_where('tbl_users', array(
            'id_user' => $id_user,
            'role' => 'kasir',
            'status_akun' => 'aktif'
        ))->row();

        if (!$kasir || !$aktif) {
            show_error('Akses ditolak.', 403);
            return;
        }

        $kwitansi = $this->Pembayaran_dp_custom_model->get_kwitansi_dp(
            (int) $id_pembayaran
        );

        if (!$kwitansi) {
            show_404();
            return;
        }

        $data = array(
            'kwitansi' => $kwitansi,
            'page_title' => 'Kwitansi Uang Muka Custom',
            'no_invoice' => 'INV-DP-' . str_pad(
                $kwitansi->id_pembayaran, 6, '0', STR_PAD_LEFT
            ),
            'nama_kasir' => !empty($kwitansi->nama_kasir)
                ? $kwitansi->nama_kasir : 'Tidak tercatat',
            'sisa_pelunasan' => (float) $kwitansi->sisa_setelah_dp,
            'print_mode' => (bool) $print_mode
        );

        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('kasir/pembayaran/kwitansi_dp_custom', $data);
    }

    public function update_status()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $id = $this->input->post('id_pembayaran', TRUE);
        $status = $this->input->post('status_pembayaran', TRUE);
        if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1 ||
            !in_array($status, array('berhasil', 'ditolak'), TRUE)) {
            $this->hasil_verifikasi(FALSE, 'Data verifikasi tidak valid.');
            return;
        }
        $m = $this->Pembayaran_dp_custom_model;
        $user = (int) $this->session->userdata('id_user');
        $kasir = $m->get_kasir_by_user($user);
        $aktif = $this->db->get_where('tbl_users', array('id_user' => $user,
            'role' => 'kasir', 'status_akun' => 'aktif'))->row();
        if (!$kasir || !$aktif) { show_error('Akses ditolak.', 403); return; }
        $awal = $m->get_by_id((int) $id);
        if (!$awal || !$awal->id_request) {
            $this->hasil_verifikasi(FALSE, 'Tagihan DP tidak ditemukan.'); return;
        }
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $ok = FALSE;
        $mulai = FALSE;
        try {
            $mulai = $this->db->trans_begin();
            if (!$mulai) throw new RuntimeException('Transaksi gagal dimulai.');
            // Urutan lock sama dengan Model: request, kemudian pembayaran.
            $r = $m->lock_request($awal->id_request);
            $b = $m->lock_pembayaran_dp((int) $id);
            if (!$r || !$b || (int) $b->id_request !== (int) $r->id_request ||
                $r->status_request !== 'Disetujui' ||
                $b->status_pembayaran !== 'menunggu_verifikasi' ||
                !empty($b->id_pesanan) || $m->get_pesanan_by_request($r->id_request) ||
                !in_array($b->metode_pembayaran, array('cash','transfer'), TRUE)) {
                throw new RuntimeException('Tagihan tidak dapat diverifikasi atau sudah diproses.');
            }
            $customer = $m->get_user_customer($r->id_customer);
            if (!$customer || !$customer->id_user) throw new RuntimeException('Customer tidak ditemukan.');
            $now = date('Y-m-d H:i:s');
            $id_pesanan = NULL;
            $data = array('id_kasir' => (int) $kasir->id_kasir,
                'status_pembayaran' => $status, 'tanggal_verifikasi' => $now);
            if ($status === 'berhasil') {
                if ($b->metode_pembayaran === 'transfer' &&
                    (empty($b->bukti_pembayaran) || empty($b->tanggal_pembayaran))) {
                    throw new RuntimeException('Bukti atau tanggal transfer belum tersedia.');
                }
                $id_pesanan = $m->buat_pesanan_dp($r, $b);
                if (!$id_pesanan) throw new RuntimeException('Pembentukan pesanan gagal.');
                $data['id_pesanan'] = $id_pesanan;
                if ($b->metode_pembayaran === 'cash') $data['tanggal_pembayaran'] = $now;
            }
            if (!$m->simpan_hasil_verifikasi($id, $data)) throw new RuntimeException('Penyimpanan pembayaran gagal.');
            if ($status === 'berhasil' && !$m->update_status_request($r->id_request, 'Uang Muka Terverifikasi')) {
                throw new RuntimeException('Pembaruan request gagal.');
            }
            $notif = array('id_user' => (int) $customer->id_user,
                'id_pesanan' => $id_pesanan, 'id_pembayaran' => (int) $id,
                'id_request' => (int) $r->id_request, 'target_role' => 'customer',
                'jenis_notifikasi' => $status === 'berhasil' ? 'pembayaran_berhasil' : 'pembayaran_ditolak',
                'judul_notifikasi' => $status === 'berhasil' ? 'Pembayaran Uang Muka Berhasil' : 'Pembayaran Uang Muka Ditolak',
                'pesan_notifikasi' => $status === 'berhasil' ?
                    'Uang muka telah diverifikasi. Pesanan custom telah terbentuk.' :
                    'Pembayaran belum dapat diverifikasi. Silakan konfirmasi pembayaran kembali.',
                'status_baca' => 'belum_dibaca');
            if (!$m->insert_notifikasi($notif)) throw new RuntimeException('Notifikasi customer gagal.');
            if ($status === 'berhasil') {
                foreach ($m->get_admin_recipients() as $admin) {
                    $notif['id_user'] = (int) $admin->id_user;
                    $notif['target_role'] = 'admin';
                    $notif['jenis_notifikasi'] = 'pesanan_baru';
                    $notif['judul_notifikasi'] = 'Pesanan Custom Baru';
                    $notif['pesan_notifikasi'] = 'DP telah diverifikasi. Pesanan custom baru siap diproses.';
                    if (!$m->insert_notifikasi($notif)) throw new RuntimeException('Notifikasi admin gagal.');
                }
            }
            if (!$this->db->trans_status() || !$this->db->trans_commit()) {
                throw new RuntimeException('Transaksi gagal disimpan.');
            }
            $ok = TRUE;
        } catch (Throwable $e) {
            if ($mulai) $this->db->trans_rollback();
            log_message('error', 'Verifikasi DP: ' . $e->getMessage());
        } finally {
            $this->db->db_debug = $debug;
        }
        $this->hasil_verifikasi($ok, $ok ? 'Status pembayaran DP berhasil diperbarui.' :
            'Verifikasi gagal. Pastikan tagihan masih menunggu verifikasi dan data lengkap.');
    }

    private function hasil_verifikasi($ok, $pesan)
    {
        $this->session->set_flashdata($ok ? 'success' : 'error', $pesan);
        redirect('kasir/pembayaran-dp-custom');
    }
}
