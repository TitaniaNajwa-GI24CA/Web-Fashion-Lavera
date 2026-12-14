<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_custom extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Request_custom_model');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    private function get_customer()
    {
        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') !== 'customer') {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login_customer');
        }

        $customer = $this->Request_custom_model->get_customer(
            $this->session->userdata('id_user')
        );

        if (!$customer) {
            show_404();
        }

        return $customer;
    }

    public function form($id_custom = NULL)
    {
        $data['customer'] = $this->get_customer();
        $data['custom'] = $this->Request_custom_model->get_custom((int) $id_custom);

        if (!$data['custom'] || $data['custom']->status_custom !== 'aktif') {
            show_404();
        }

        $this->load->view('customer/request_custom_form', $data);
    }

    public function simpan()
    {
        $customer = $this->get_customer();

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $id_custom = (int) $this->input->post('id_custom');
        $custom = $this->Request_custom_model->get_custom($id_custom);
        $detail = $this->input->post('detail_custom', TRUE);
        $detail = is_string($detail) ? trim($detail) : '';

        if (!$custom || $custom->status_custom !== 'aktif') {
            $this->session->set_flashdata('error', 'Kategori custom tidak valid.');
            redirect('custom-outfit');
        }

        if ($detail === '') {
            $this->gagal($id_custom, 'Detail request wajib diisi.');
        }

        // Mendukung form lama selama proses migrasi ke desain_1.
        $first = isset($_FILES['desain_1']) ? 'desain_1' : 'gambar_desain';
        if (!isset($_FILES[$first]) || $_FILES[$first]['error'] === UPLOAD_ERR_NO_FILE) {
            $this->gagal($id_custom, 'Gambar desain pertama wajib diupload.');
        }

        $path = FCPATH . 'assets/img/request_custom/';
        if ((!is_dir($path) && !mkdir($path, 0755, TRUE)) || !is_writable($path)) {
            $this->gagal($id_custom, 'Folder upload tidak tersedia.');
        }

        $config = [
            'upload_path' => $path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 2048,
            'encrypt_name' => TRUE,
            'detect_mime' => TRUE
        ];

        $files = [];
        $data = [
            'id_customer' => $customer->id_customer,
            'id_custom' => $id_custom,
            'detail_custom' => $detail,
            'desain_1' => NULL,
            'desain_2' => NULL,
            'desain_3' => NULL
        ];

        foreach ([$first, 'desain_2', 'desain_3'] as $index => $field) {
            if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $this->upload->initialize($config, TRUE);
            if (!$this->upload->do_upload($field)) {
                $this->hapus_file($path, $files);
                $this->gagal($id_custom, 'Desain ' . ($index + 1) . ': ' .
                    strip_tags($this->upload->display_errors('', '')));
            }

            $filename = $this->upload->data('file_name');
            $files[] = $filename;
            $data['desain_' . ($index + 1)] = $filename;
        }

        $old_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $id_request = $this->Request_custom_model->insert_request($data);
        $ok = (bool) $id_request;

        if ($ok) {
            $admins = $this->Request_custom_model->get_admin_recipients();
            foreach ($admins as $admin) {
                $ok = $this->Request_custom_model->insert_notifikasi([
                    'id_user' => $admin->id_user,
                    'id_pesanan' => NULL,
                    'id_pembayaran' => NULL,
                    'id_request' => $id_request,
                    'target_role' => 'admin',
                    'jenis_notifikasi' => 'konfirmasi_request',
                    'judul_notifikasi' => 'Request Custom Baru',
                    'pesan_notifikasi' => $customer->nama_user .
                        ' mengirim request custom untuk kategori ' . $custom->kategori_custom . '.',
                    'status_baca' => 'belum_dibaca'
                ]);
                if (!$ok) {
                    break;
                }
            }
        }

        if (!$ok || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->db->db_debug = $old_debug;
            $this->hapus_file($path, $files);
            $this->gagal($id_custom, 'Request gagal disimpan. Silakan coba kembali.');
        }

        $committed = $this->db->trans_commit();
        $this->db->db_debug = $old_debug;
        if (!$committed) {
            $this->db->trans_rollback();
            $this->hapus_file($path, $files);
            $this->gagal($id_custom, 'Request gagal disimpan. Silakan coba kembali.');
        }

        $this->session->set_flashdata('request_success_id', (int) $id_request);
        redirect('custom-outfit');
    }

    public function riwayat()
    {
        $this->get_customer();
        redirect('riwayat-pesanan?filter=custom&subfilter=request');
    }

    public function detail($id_request = NULL)
    {
        $data['customer'] = $this->get_customer();
        $id_user = (int) $this->session->userdata('id_user');

        if (!$id_request || !ctype_digit((string) $id_request)) {
            show_404();
        }

        $data['request'] = $this->Request_custom_model
            ->get_detail_request((int) $id_request, $id_user);

        if (!$data['request']) {
            show_404();
        }

        $data['page_title'] = 'Detail Request Custom';
        $this->load->view('customer/detail_request_custom', $data);
    }

    public function invoice_dp($id_request = NULL)
    {
        $this->tampilkan_invoice_dp($id_request, FALSE);
    }

    public function download_invoice_dp($id_request = NULL)
    {
        $this->tampilkan_invoice_dp($id_request, TRUE);
    }

    private function tampilkan_invoice_dp($id_request, $print_mode)
    {
        $customer = $this->get_customer();

        if (!ctype_digit((string) $id_request) || (int) $id_request < 1) {
            show_404();
            return;
        }

        $invoice = $this->Request_custom_model->get_invoice_dp(
            (int) $id_request,
            (int) $this->session->userdata('id_user')
        );

        if (!$invoice || empty($invoice->id_pembayaran) ||
            $invoice->status_request === 'Ditolak' ||
            $invoice->status_request === 'Pending') {
            show_404();
            return;
        }

        $data = array(
            'customer' => $customer,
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
        $this->load->view('customer/invoice_dp', $data);
    }

    public function konfirmasi_pembayaran_dp()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode request tidak diizinkan.', 405);
        }

        $this->get_customer();
        $id_request = (int) $this->input->post('id_request');
        $invoice = $this->Request_custom_model->get_invoice_dp(
            $id_request,
            (int) $this->session->userdata('id_user')
        );
        $url = 'request_custom/invoice_dp/' . $id_request;
        $metode = $this->input->post('metode_pembayaran', TRUE);

        if (!$invoice) {
            show_404();
            return;
        }

        if (!in_array($metode, ['transfer', 'cash'], TRUE) ||
            !in_array($invoice->status_dp, ['belum_bayar', 'ditolak'], TRUE) ||
            $invoice->status_request !== 'Disetujui' ||
            !empty($invoice->id_pesanan) ||
            (float) $invoice->nominal_invoice_dp <= 0) {
            $this->session->set_flashdata('error', 'Konfirmasi uang muka tidak dapat diproses.');
            redirect($url);
        }

        // Cari seluruh kasir aktif sebagai penerima notifikasi.
        $kasir = $this->db->distinct()->select('u.id_user')
            ->from('tbl_users u')
            ->join('tbl_kasir k', 'k.id_user = u.id_user')
            ->where('u.role', 'kasir')
            ->where('u.status_akun', 'aktif')
            ->get()->result();

        if (empty($kasir)) {
            $this->session->set_flashdata('error', 'Belum ada kasir aktif. Silakan hubungi store.');
            redirect($url);
        }

        // Bukti pembayaran hanya diwajibkan untuk transfer.
        $bukti = NULL;
        $upload_path = FCPATH . 'assets/img/pembayaran/';

        if ($metode === 'transfer') {
            if (empty($_FILES['bukti_pembayaran']['name'])) {
                $this->session->set_flashdata('error', 'Bukti pembayaran wajib diunggah.');
                redirect($url);
            }

            if (!is_dir($upload_path) && !mkdir($upload_path, 0755, true)) {
                $this->session->set_flashdata('error', 'Folder pembayaran tidak tersedia.');
                redirect($url);
            }

            $this->load->library('upload');
            $this->upload->initialize([
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
                'detect_mime'   => TRUE
            ]);

            if (!$this->upload->do_upload('bukti_pembayaran')) {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
                redirect($url);
            }

            $bukti = $this->upload->data('file_name');
        }

        // Simpan pembayaran dan notifikasi dalam satu transaksi.
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $ok = $this->db->where('id_pembayaran', $invoice->id_pembayaran)
            ->where('id_request', $id_request)
            ->where('id_pesanan IS NULL', NULL, FALSE)
            ->where('jenis_pembayaran', 'uang_muka_custom')
            ->where_in('status_pembayaran', ['belum_bayar', 'ditolak'])
            ->update('tbl_pembayaran', [
                'metode_pembayaran'   => $metode,
                'bukti_pembayaran'    => $bukti,
                'status_pembayaran'   => 'menunggu_verifikasi',
                'tanggal_pembayaran'  => $metode === 'transfer' ? date('Y-m-d H:i:s') : NULL,
                'tanggal_verifikasi'  => NULL,
                'id_kasir'            => NULL
            ]);

        $ok = $ok && $this->db->affected_rows() === 1;

        if ($ok) {
            foreach ($kasir as $penerima) {
                $ok = $this->db->insert('tbl_notifikasi', [
                    'id_user'          => $penerima->id_user,
                    'id_pesanan'       => NULL,
                    'id_pembayaran'    => $invoice->id_pembayaran,
                    'id_request'       => $id_request,
                    'target_role'      => 'kasir',
                    'jenis_notifikasi' => $metode === 'transfer' ? 'bukti_pembayaran' : 'pembayaran_tunai',
                    'judul_notifikasi' => 'Konfirmasi Uang Muka Custom',
                    'pesan_notifikasi' => $invoice->nama_user .
                        ($metode === 'transfer' ? ' mengunggah bukti pembayaran untuk ' : ' memilih pembayaran tunai untuk ') .
                        ('request custom #' . $id_request) . '.',
                    'status_baca'      => 'belum_dibaca'
                ]);

                if (!$ok) {
                    break;
                }
            }
        }

        if (!$ok || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->db->db_debug = $debug;

            if ($bukti && is_file($upload_path . $bukti)) {
                unlink($upload_path . $bukti);
            }

            $this->session->set_flashdata('error', 'Konfirmasi gagal disimpan. Silakan coba kembali.');
            redirect($url);
        }

        $committed = $this->db->trans_commit();
        $this->db->db_debug = $debug;

        if (!$committed) {
            $this->db->trans_rollback();
            $this->hapus_file($upload_path, $bukti ? [$bukti] : []);
            $this->session->set_flashdata('error', 'Konfirmasi gagal disimpan.');
            redirect($url);
        }

        $this->session->set_flashdata('payment_success',
            $metode === 'transfer' ? 'Bukti pembayaran berhasil dikirim.' : 'Konfirmasi pembayaran tunai berhasil dikirim.');
        redirect($url);
    }

    private function gagal($id_custom, $message)
    {
        $this->session->set_flashdata('error', $message);
        redirect('request-custom/form/' . (int) $id_custom);
    }

    private function hapus_file($path, $files)
    {
        foreach ($files as $filename) {
            $file = $path . basename($filename);
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
    // KWITANSI UANG MUKA CUSTOM
    public function kwitansi_dp($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_dp($id_pembayaran, FALSE);
    }

    public function download_kwitansi_dp($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_dp($id_pembayaran, TRUE);
    }

    private function tampilkan_kwitansi_dp($id_pembayaran, $print_mode)
    {
        $customer = $this->get_customer();

        if (!ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran < 1) {
            show_404();
            return;
        }

        // Model memastikan pembayaran berhasil dan milik customer login.
        $kwitansi = $this->Request_custom_model->get_kwitansi_dp(
            (int) $id_pembayaran,
            (int) $this->session->userdata('id_user')
        );

        if (!$kwitansi) {
            show_404();
            return;
        }

        $data = array(
            'customer' => $customer,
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
        $this->load->view('customer/kwitansi_dp_custom', $data);
    }
}
