<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pesanan extends CI_Controller {

    //   CONSTRUCT
    public function __construct()
    {
        parent::__construct();
        $this->load->model('pesanan_model');
    }

    // FORM
    public function form($id_pakaian_jadi = null)
    {
        if(
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer'
        ){
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');

        $customer = $this->pesanan_model->get_customer_by_user($id_user);

        if(!$customer){
            show_404();
        }

        $data['customer'] = $customer;

        if($id_pakaian_jadi != null){

            $produk = $this->pesanan_model->get_produk($id_pakaian_jadi);

            if(!$produk){
                show_404();
            }

            $data['checkout_type'] = 'single';
            $data['produk'] = $produk;
            $data['cart_items'] = [];

        }else{

            $cart_items = $this->pesanan_model->get_cart_customer($customer->id_customer);

            if(empty($cart_items)){
                $this->session->set_flashdata('error', 'Keranjang masih kosong.');
                redirect('cart');
            }

            $data['checkout_type'] = 'cart';
            $data['produk'] = null;
            $data['cart_items'] = $cart_items;
        }

        $this->load->view('customer/pesanan_form', $data);
    }

    // SIMPAN
    public function simpan()
    {
        if(
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer'
        ){
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');
        $customer = $this->pesanan_model->get_customer_by_user($id_user);

        if(!$customer){
            show_404();
        }

        $checkout_type = $this->input->post('checkout_type', true);

        if(!in_array($checkout_type, ['single', 'cart'], true)){
            show_error('Jenis checkout tidak valid.', 400);
        }

        $metode = $this->input->post('metode_pengambilan', true);
        $alamat = trim((string) $this->input->post('alamat_pengiriman', true));
        $ekspedisi = $this->input->post('ekspedisi', true);
        $kembali = $checkout_type === 'single'
            ? 'pesanan/form/'.(int) $this->input->post('id_pakaian_jadi')
            : 'pesanan/form';

        if(!in_array($metode, ['delivery', 'pickup'], true) ||
            ($metode === 'delivery' && ($alamat === '' ||
            !in_array($ekspedisi, ['J&T', 'SiCepat', 'JNE', 'Ninja'], true)))){
            $this->session->set_flashdata('error', 'Lengkapi informasi pengambilan pesanan.');
            redirect($kembali);
        }

        $items = [];
        $grand_total = 0;

        if($checkout_type == 'single'){

            $id_pakaian_jadi = $this->input->post('id_pakaian_jadi', true);
            $jumlah = (int) $this->input->post('jumlah', true);

            if($jumlah < 1){
                $jumlah = 1;
            }

            $produk = $this->pesanan_model->get_produk($id_pakaian_jadi);

            if(!$produk){
                show_404();
            }

            if($jumlah > $produk->stok){
                $this->session->set_flashdata('error', 'Jumlah pesanan melebihi stok tersedia.');
                redirect('pesanan/form/'.$id_pakaian_jadi);
            }

            $harga = $produk->harga - ($produk->harga * $produk->diskon_produk / 100);
            $subtotal = $harga * $jumlah;

            $items[] = [
                'id_pakaian_jadi' => $produk->id_pakaian_jadi,
                'jumlah'          => $jumlah,
                'harga'           => $harga,
                'subtotal'        => $subtotal
            ];

            $grand_total += $subtotal;

        }else{

            $cart_items = $this->pesanan_model->get_cart_customer($customer->id_customer);

            if(empty($cart_items)){
                $this->session->set_flashdata('error', 'Keranjang masih kosong.');
                redirect('cart');
            }

            foreach($cart_items as $c){

                if($c->jumlah < 1 || $c->jumlah > $c->stok){
                    $this->session->set_flashdata('error', 'Jumlah produk '.$c->nama_pakaian.' melebihi stok.');
                    redirect('cart');
                }

                $harga = $c->harga - ($c->harga * $c->diskon_produk / 100);
                $subtotal = $harga * $c->jumlah;

                $items[] = [
                    'id_pakaian_jadi' => $c->id_pakaian_jadi,
                    'jumlah'          => $c->jumlah,
                    'harga'           => $harga,
                    'subtotal'        => $subtotal
                ];

                $grand_total += $subtotal;
            }
        }

        $data_pesanan = [
            'id_customer'        => $customer->id_customer,
            'id_request'         => NULL,
            'kode_pesanan'       => 'PSN-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)),
            'total_bayar'        => $grand_total,
            'tipe_pesanan'       => 'pakaian_jadi',
            'status_pesanan'     => 'pending',
            'status_pelunasan'   => 'belum_lunas',
            'metode_pengambilan' => $metode,
            'alamat_pengiriman'  => $metode === 'delivery' ? $alamat : NULL,
            'ekspedisi'          => $metode === 'delivery' ? $ekspedisi : NULL
        ];

        // Simpan seluruh transaksi secara atomik.
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $id_pesanan = $this->pesanan_model->insert_pesanan($data_pesanan);
        $berhasil = $id_pesanan > 0 && $this->db->trans_status();

        foreach($items as $item){
            if(!$berhasil){
                break;
            }

            // Cegah stok negatif apabila ada checkout bersamaan.
            $jumlah = (int) $item['jumlah'];
            $berhasil = $this->db
                ->set('stok', 'stok - '.$jumlah, FALSE)
                ->where('id_pakaian_jadi', $item['id_pakaian_jadi'])
                ->where('stok >=', $jumlah)
                ->update('tbl_pakaian_jadi');

            if(!$berhasil || $this->db->affected_rows() !== 1){
                $berhasil = FALSE;
                break;
            }

            $berhasil = $this->pesanan_model->insert_detail_pesanan([
                'id_pesanan'      => $id_pesanan,
                'id_pakaian_jadi' => $item['id_pakaian_jadi'],
                'jumlah'          => $jumlah,
                'harga'           => $item['harga'],
                'subtotal'        => $item['subtotal']
            ]);
        }

        // Buat tagihan; metode pembayaran dipilih setelah pemesanan.
        if($berhasil){
            $berhasil = $this->pesanan_model->insert_pembayaran([
                'id_pesanan'         => $id_pesanan,
                'id_request'         => NULL,
                'id_kasir'           => NULL,
                'kode_pembayaran'    => 'PAY-' . date('YmdHis') . '-' . $id_pesanan,
                'jenis_pembayaran'   => 'pembayaran_pakaian_jadi',
                'metode_pembayaran'  => NULL,
                'jumlah_bayar'       => $grand_total,
                'bukti_pembayaran'   => NULL,
                'status_pembayaran'  => 'belum_bayar',
                'tanggal_invoice'   => date('Y-m-d H:i:s'),
                'tanggal_pembayaran' => NULL,
                'tanggal_verifikasi' => NULL
            ]);
        }

        // Hapus detail keranjang saja; header tetap disimpan.
        if($berhasil && $checkout_type === 'cart'){
            $this->load->model('Cart_model');
            $berhasil = $this->Cart_model->clear_cart($customer->id_customer);
        }

        if(!$berhasil || $this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $this->db->db_debug = $debug;
            $this->session->set_flashdata('error', 'Pesanan gagal disimpan. Periksa stok dan coba kembali.');
            redirect($kembali);
        }

        $committed = $this->db->trans_commit();
        $this->db->db_debug = $debug;

        if(!$committed){
            $this->session->set_flashdata('error', 'Pesanan gagal disimpan.');
            redirect($kembali);
        }

        $this->session->set_flashdata('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
        $this->session->set_flashdata('order_success_id', $id_pesanan);
        redirect('riwayat-pesanan');
    }

    // RIWAYAT
    public function riwayat()
    {
        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'customer'){
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');

        $customer = $this->pesanan_model->get_customer_by_user($id_user);
        if (!$customer || empty($customer->id_customer)) {
            show_404();
        }

        $data['riwayat'] = $this->pesanan_model->get_riwayat_all($id_user);
        $data['riwayat_request'] = $this->pesanan_model->get_riwayat_request_custom($id_user);

        // Filter awal untuk navigasi dari alert pengajuan request.
        $filter = $this->input->get('filter', TRUE);
        $subfilter = $this->input->get('subfilter', TRUE);
        $data['filter_awal'] = in_array($filter, ['semua', 'pakaian_jadi', 'custom'], TRUE)
            ? $filter : 'semua';
        $data['subfilter_awal'] = in_array($subfilter, ['request', 'pesanan'], TRUE)
            ? $subfilter : 'request';

        $this->load->view('customer/riwayat_pesanan', $data);
    }

    // DETAIL
    public function detail($id_pesanan = NULL)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer') {
            redirect('login_customer');
            return;
        }

        if (!ctype_digit((string) $id_pesanan) || (int) $id_pesanan < 1) {
            show_404();
            return;
        }

        $id_pesanan = (int) $id_pesanan;
        $id_user = (int) $this->session->userdata('id_user');
        $cek = $this->pesanan_model->get_detail_riwayat($id_pesanan, $id_user);

        if (!$cek) {
            show_404();
            return;
        }

        if ($cek->tipe_pesanan == 'custom') {
            $pesanan = $this->pesanan_model->get_detail_custom($id_pesanan, $id_user);
            if (!$pesanan) {
                show_404();
                return;
            }

            // Dokumen DP menggunakan referensi request dan pembayaran yang berbeda.
            $data['pesanan'] = $pesanan;
            $data['url_invoice_dp'] = !empty($pesanan->id_pembayaran_dp)
                ? site_url('request_custom/invoice_dp/' . (int) $pesanan->id_request) : NULL;
            $data['url_kwitansi_dp'] = !empty($pesanan->id_pembayaran_dp) &&
                $pesanan->status_dp === 'berhasil'
                ? site_url('request_custom/kwitansi_dp/' . (int) $pesanan->id_pembayaran_dp) : NULL;
            $data['status_pembayaran_pelunasan'] = $pesanan->status_pembayaran_pelunasan;

            $this->output->set_header('Cache-Control: private, no-store');
            $this->load->view('customer/riwayat_detail_custom', $data);
            return;
        }

        $data['pesanan'] = $cek;
        $data['detail_produk'] = $this->pesanan_model->get_detail_produk_pesanan($id_pesanan);
        $this->load->view('customer/riwayat_detail', $data);
    }

    // KONFIRMASI PENERIMAAN PESANAN DELIVERY / PICKUP
    public function konfirmasi_penerimaan()
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'customer') {
            redirect('login_customer');
        }

        if ($this->input->method() !== 'post') {
            show_error('Metode request tidak diizinkan.', 405);
        }

        $id_pesanan = filter_var($this->input->post('id_pesanan'), FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]);
        $id_user = (int) $this->session->userdata('id_user');
        if (!$id_pesanan || !$id_user) {
            show_error('Data pesanan tidak valid.', 400);
        }

        $pesanan = $this->pesanan_model->get_detail_riwayat($id_pesanan, $id_user);
        if (!$pesanan) {
            show_404();
        }

        $url = $this->input->post('asal', true) === 'riwayat'
            ? 'riwayat-pesanan' : 'pesanan/detail/' . $id_pesanan;
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $ok = $this->pesanan_model->konfirmasi_penerimaan($id_pesanan, $id_user);
        if ($ok) {
            $ok = $this->pesanan_model->insert_notifikasi([
                'id_user' => $id_user,
                'id_pesanan' => $id_pesanan,
                'id_pembayaran' => NULL,
                'id_request' => NULL,
                'target_role' => 'customer',
                'jenis_notifikasi' => 'pesanan_selesai',
                'judul_notifikasi' => 'Pesanan Selesai',
                'pesan_notifikasi' => 'Terima kasih! Pesanan ' . $pesanan->kode_pesanan .
                    ' telah diterima. Nota penjualan tersedia melalui notifikasi ini.',
                'status_baca' => 'belum_dibaca'
            ]);
        }

        if ($ok) {
            $query = $this->db->distinct()->select('u.id_user')
                ->from('tbl_users u')
                ->join('tbl_admin a', 'a.id_user = u.id_user')
                ->where('u.role', 'admin')->where('u.status_akun', 'aktif')->get();
            $ok = $query !== FALSE;
            if ($ok) {
                foreach ($query->result() as $admin) {
                    $ok = $this->pesanan_model->insert_notifikasi([
                        'id_user' => $admin->id_user,
                        'id_pesanan' => $id_pesanan,
                        'id_pembayaran' => NULL,
                        'id_request' => NULL,
                        'target_role' => 'admin',
                        'jenis_notifikasi' => 'pesanan_selesai',
                        'judul_notifikasi' => 'Pesanan Diterima Customer',
                        'pesan_notifikasi' => 'Customer telah mengonfirmasi penerimaan pesanan ' .
                            $pesanan->kode_pesanan . '.',
                        'status_baca' => 'belum_dibaca'
                    ]);
                    if (!$ok) { break; }
                }
            }
        }

        if (!$ok || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->db->db_debug = $debug;
            $this->session->set_flashdata('error', 'Konfirmasi penerimaan gagal. Pastikan pesanan sudah dikirim atau diserahkan di toko, dan lunas.');
            redirect($url);
        }

        $committed = $this->db->trans_commit();
        $this->db->db_debug = $debug;
        if (!$committed) {
            $this->session->set_flashdata('error', 'Konfirmasi gagal disimpan. Silakan coba kembali.');
            redirect($url);
        }
        $this->session->set_flashdata('penerimaan_success', 'Pesanan berhasil diselesaikan. Nota penjualan tersedia melalui notifikasi.');
        redirect($url);
    }

    // KONFIRMASI PEMBAYARAN
    public function konfirmasi_pembayaran()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode request tidak diizinkan.', 405);
        }

        $id_pesanan = $this->input->post('id_pesanan', true);
        $data = $this->data_invoice_pakaian_jadi($id_pesanan);
        $invoice = $data['invoice'];
        $url = 'pesanan/invoice_pakaian_jadi/' . (int) $id_pesanan;
        $metode = $this->input->post('metode_pembayaran', true);

        if (!in_array($metode, ['transfer', 'cash'], true) ||
            !in_array($invoice->status_pembayaran, ['belum_bayar', 'ditolak'], true) ||
            $invoice->status_pesanan !== 'pending' ||
            $invoice->status_pelunasan !== 'belum_lunas') {
            $this->session->set_flashdata('error', 'Konfirmasi pembayaran tidak dapat diproses.');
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
                'encrypt_name'  => TRUE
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
            ->where('id_pesanan', $id_pesanan)
            ->where('jenis_pembayaran', 'pembayaran_pakaian_jadi')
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
                    'id_pesanan'       => $id_pesanan,
                    'id_pembayaran'    => $invoice->id_pembayaran,
                    'id_request'       => NULL,
                    'target_role'      => 'kasir',
                    'jenis_notifikasi' => $metode === 'transfer' ? 'bukti_pembayaran' : 'pembayaran_tunai',
                    'judul_notifikasi' => 'Konfirmasi Pembayaran Baru',
                    'pesan_notifikasi' => $invoice->nama_user .
                        ($metode === 'transfer' ? ' mengunggah bukti pembayaran untuk ' : ' memilih pembayaran tunai untuk ') .
                        $invoice->kode_pesanan . '.',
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

        $this->db->trans_commit();
        $this->db->db_debug = $debug;

        $this->session->set_flashdata('payment_success',
            $metode === 'transfer' ? 'Bukti pembayaran berhasil dikirim.' : 'Konfirmasi pembayaran tunai berhasil dikirim.');
        redirect($url);
    }

    // SIMPAN PEMBAYARAN CUSTOM
    // Endpoint lama dinonaktifkan sampai alur pelunasan custom terintegrasi.
    // DP dikonfirmasi melalui Request_custom/konfirmasi_pembayaran_dp.
    public function simpan_pembayaran_custom()
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer') {
            redirect('login_customer');
            return;
        }
        show_error('Konfirmasi pembayaran custom melalui halaman ini belum tersedia.', 403);
    }

    // ============================================================
    // INVOICE PAKAIAN JADI
    // ============================================================
    private function data_invoice_pakaian_jadi($id_pesanan)
    {
        if (
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer'
        ) {
            redirect('login_customer');
        }

        if (!ctype_digit((string) $id_pesanan) || (int) $id_pesanan < 1) {
            show_404();
        }

        $id_user = $this->session->userdata('id_user');

        $invoice = $this->pesanan_model->get_invoice_pakaian_jadi(
            $id_pesanan,
            $id_user
        );

        if (!$invoice) {
            show_404();
        }

        $detail_produk = $this->pesanan_model->get_item_invoice_pakaian_jadi(
            $id_pesanan,
            $id_user
        );

        return [
            'invoice'       => $invoice,
            'pesanan'       => $invoice,
            'detail_produk' => $detail_produk
        ];
    }

    public function invoice_pakaian_jadi($id_pesanan = null)
    {
        $data = $this->data_invoice_pakaian_jadi($id_pesanan);
        $data['mode_cetak'] = false;

        $this->load->view('customer/invoice_pakaian_jadi', $data);
    }

    // DOWNLOAD INVOICE PAKAIAN JADI (HALAMAN CETAK PDF)
    public function download_invoice($id_pesanan = null)
    {
        $data = $this->data_invoice_pakaian_jadi($id_pesanan);
        $data['mode_cetak'] = true;

        $this->load->view('customer/invoice_pakaian_jadi', $data);
    }

    // KWITANSI PAKAIAN JADI CUSTOMER
    public function kwitansi_pakaian_jadi($id_pesanan = null)
    {
        $data = $this->data_invoice_pakaian_jadi($id_pesanan);
        $kwitansi = $data['invoice'];

        // Kwitansi hanya tersedia setelah pembayaran berhasil.
        if ($kwitansi->status_pembayaran !== 'berhasil') {
            show_404();
        }

        // Nama pemeriksa berasal dari pembayaran, bukan session login.
        $nama_kasir = 'Tidak tercatat';
        if (!empty($kwitansi->id_kasir)) {
            $kasir = $this->db
                ->select('u.nama_user')
                ->from('tbl_kasir k')
                ->join('tbl_users u', 'u.id_user = k.id_user')
                ->where('k.id_kasir', $kwitansi->id_kasir)
                ->get()
                ->row();

            if ($kasir && !empty($kasir->nama_user)) {
                $nama_kasir = $kasir->nama_user;
            }
        }

        $kwitansi->items = $data['detail_produk'];
        $data['kwitansi'] = $kwitansi;
        $data['nama_kasir'] = $nama_kasir;

        $this->load->view('customer/kwitansi_pakaian_jadi', $data);
    }

    // DOWNLOAD INVOICE DP
    // Kompatibilitas URL lama: parameter tetap id_pesanan.
    public function download_invoice_dp($id_pesanan = NULL)
    {
        $pesanan = $this->detail_custom_untuk_dokumen($id_pesanan);
        if (!$pesanan) return;
        redirect('request_custom/download_invoice_dp/' . (int) $pesanan->id_request);
    }

    public function kwitansi_dp($id_pesanan = NULL)
    {
        $pesanan = $this->detail_custom_untuk_dokumen($id_pesanan);
        if (!$pesanan) return;
        if ($pesanan->status_dp !== 'berhasil') {
            show_404();
            return;
        }
        redirect('request_custom/kwitansi_dp/' . (int) $pesanan->id_pembayaran_dp);
    }

    private function detail_custom_untuk_dokumen($id_pesanan)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer') {
            redirect('login_customer');
            return NULL;
        }
        if (!ctype_digit((string) $id_pesanan) || (int) $id_pesanan < 1) {
            show_404();
            return NULL;
        }
        $pesanan = $this->pesanan_model->get_detail_custom(
            (int) $id_pesanan, (int) $this->session->userdata('id_user')
        );
        if (!$pesanan || empty($pesanan->id_pembayaran_dp) || empty($pesanan->id_request)) {
            show_404();
            return NULL;
        }
        return $pesanan;
    }

    // NOTA PAKAIAN JADI
    public function nota_pakaian_jadi($id_pesanan = NULL)
    {
        if ($this->session->userdata('login') != TRUE) {
            redirect('login_customer');
            return;
        }

        $role = $this->session->userdata('role');
        $id_user = $this->session->userdata('id_user');
        if (!$id_user || !in_array($role, array('customer', 'admin'), TRUE)) {
            show_error('Anda tidak memiliki hak akses nota penjualan.', 403);
            return;
        }
        if (!ctype_digit((string) $id_pesanan) || (int) $id_pesanan <= 0) {
            show_404();
            return;
        }
        $id_pesanan = (int) $id_pesanan;
        if ($role === 'customer') {
            $nota = $this->pesanan_model->get_nota_pakaian_jadi($id_pesanan, $id_user);
        } else {
            $nota = $this->pesanan_model->get_nota_pakaian_jadi_admin($id_pesanan);
        }
        if (!$nota || $nota->status_pesanan !== 'selesai' ||
            $nota->status_pelunasan !== 'lunas' || $nota->status_pembayaran !== 'berhasil') {
            show_404();
            return;
        }
        $data = array('nota' => $nota, 'items' => $nota->items, 'role' => $role);
        $this->load->view('customer/nota_pakaian_jadi', $data);
    }

    // NOTA PENJUALAN CUSTOM (CUSTOMER)
    public function nota_custom($id_pesanan = NULL)
    {
        $this->tampilkan_nota_custom($id_pesanan, FALSE);
    }

    public function download_nota_custom($id_pesanan = NULL)
    {
        $this->tampilkan_nota_custom($id_pesanan, TRUE);
    }

    private function tampilkan_nota_custom($id_pesanan, $mode_cetak)
    {
        if ($this->session->userdata('login') != TRUE) {
            redirect('login_customer');
            return;
        }
        if ($this->session->userdata('role') !== 'customer') {
            show_error('Anda tidak memiliki hak akses nota penjualan customer.', 403);
            return;
        }
        $id_user = (int) $this->session->userdata('id_user');
        if ($id_user <= 0 || !is_scalar($id_pesanan) ||
            !ctype_digit((string) $id_pesanan) || (int) $id_pesanan <= 0) {
            show_404();
            return;
        }
        $nota = $this->pesanan_model->get_nota_custom((int) $id_pesanan, $id_user);
        if (!$nota || $nota->status_pesanan !== 'selesai' ||
            $nota->status_pelunasan !== 'lunas' || empty($nota->tanggal_selesai)) {
            show_404();
            return;
        }
        $data = array(
            'nota' => $nota,
            'role' => 'customer',
            'auto_print' => (bool) $mode_cetak
        );
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('customer/nota_custom', $data);
    }

    // INVOICE PELUNASAN CUSTOM (CUSTOMER)
    public function invoice_pelunasan($id_pesanan = NULL)
    {
        $this->tampilkan_invoice_pelunasan($id_pesanan, FALSE);
    }

    public function download_invoice_pelunasan($id_pesanan = NULL)
    {
        $this->tampilkan_invoice_pelunasan($id_pesanan, TRUE);
    }

    private function tampilkan_invoice_pelunasan($id_pesanan, $mode_cetak)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'customer') {
            redirect('login_customer');
            return;
        }

        $id_user = (int) $this->session->userdata('id_user');
        if ($id_user <= 0 || !ctype_digit((string) $id_pesanan) ||
            (int) $id_pesanan <= 0) {
            show_404();
            return;
        }

        $invoice = $this->pesanan_model->get_invoice_pelunasan(
            (int) $id_pesanan, $id_user
        );

        // Model memvalidasi kepemilikan, jenis pembayaran dan tagihan.
        if (!$invoice) {
            show_404();
            return;
        }

        $data['invoice'] = $invoice;
        $data['auto_print'] = (bool) $mode_cetak;
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('customer/invoice_pelunasan_custom', $data);
    }

    // KONFIRMASI PELUNASAN CUSTOM (CUSTOMER)
    public function konfirmasi_pelunasan_custom()
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'customer') {
            redirect('login_customer');
            return;
        }
        if ($this->input->method() !== 'post') {
            show_error('Metode request tidak diizinkan.', 405);
            return;
        }
        $id_user = (int) $this->session->userdata('id_user');
        $id = $this->input->post('id_pesanan');
        if ($id_user <= 0 || !is_scalar($id) || !ctype_digit((string) $id) || (int) $id <= 0) {
            show_404();
            return;
        }
        $id = (int) $id;
        $url = 'pesanan/invoice_pelunasan/' . $id;
        $invoice = $this->pesanan_model->get_invoice_pelunasan($id, $id_user);
        if (!$invoice) { show_404(); return; }
        $metode = $this->input->post('metode_pembayaran');
        $pengambilan = $this->input->post('metode_pengambilan');
        $alamat = $this->input->post('alamat_pengiriman');
        $ekspedisi = $this->input->post('ekspedisi');
        if (!$invoice->boleh_konfirmasi || $invoice->status_pesanan !== 'diproses' ||
            !in_array($metode, array('cash', 'transfer'), TRUE) ||
            !in_array($pengambilan, array('pickup', 'delivery'), TRUE)) {
            $this->session->set_flashdata('error', 'Konfirmasi tidak dapat diproses. Periksa pilihan dan status tagihan.');
            redirect($url); return;
        }
        if ($pengambilan === 'delivery') {
            if (!is_string($alamat) || trim($alamat) === '' ||
                !in_array($ekspedisi, array('J&T', 'SiCepat', 'JNE', 'Ninja'), TRUE)) {
                $this->session->set_flashdata('error', 'Alamat pengiriman dan ekspedisi wajib diisi.');
                redirect($url); return;
            }
            $alamat = trim($alamat);
        } else { $alamat = NULL; $ekspedisi = NULL; }
        $bukti = NULL;
        $path = FCPATH . 'assets/img/pembayaran/';
        if ($metode === 'transfer') {
            if (!isset($_FILES['bukti_pembayaran']['error']) ||
                $_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK ||
                !isset($_FILES['bukti_pembayaran']['size']) ||
                $_FILES['bukti_pembayaran']['size'] > 2097152) {
                $this->session->set_flashdata('error', 'Unggah bukti pembayaran yang valid, maksimal 2 MB.');
                redirect($url); return;
            }
            if ((!is_dir($path) && !mkdir($path, 0755, TRUE) && !is_dir($path)) || !is_writable($path)) {
                $this->session->set_flashdata('error', 'Folder pembayaran tidak tersedia.');
                redirect($url); return;
            }
            $this->load->library('upload');
            $this->upload->initialize(array('upload_path' => $path,
                'allowed_types' => 'jpg|jpeg|png|webp', 'max_size' => 2048,
                'encrypt_name' => TRUE, 'detect_mime' => TRUE, 'overwrite' => FALSE));
            if (!$this->upload->do_upload('bukti_pembayaran')) {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
                redirect($url); return;
            }
            $bukti = $this->upload->data('file_name');
            if (!@getimagesize($path . $bukti)) {
                @unlink($path . $bukti);
                $this->session->set_flashdata('error', 'Bukti pembayaran harus berupa gambar valid.');
                redirect($url); return;
            }
        }
        $hasil = $this->pesanan_model->konfirmasi_pelunasan_custom(
            $id, $id_user, $metode, $pengambilan, $alamat, $ekspedisi, $bukti
        );
        if (empty($hasil['success'])) {
            if ($bukti && is_file($path . $bukti)) { @unlink($path . $bukti); }
            $this->session->set_flashdata('error', isset($hasil['message']) ? $hasil['message'] : 'Konfirmasi gagal.');
            redirect($url); return;
        }
        // Bukti lama dipertahankan agar tidak menghapus arsip transaksi lain.
        $this->session->set_flashdata('payment_success', $hasil['message']);
        redirect($url);
    }

    // KWITANSI PELUNASAN CUSTOM (CUSTOMER)
    public function kwitansi_pelunasan($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_pelunasan($id_pembayaran, FALSE);
    }

    public function download_kwitansi_pelunasan($id_pembayaran = NULL)
    {
        $this->tampilkan_kwitansi_pelunasan($id_pembayaran, TRUE);
    }

    private function tampilkan_kwitansi_pelunasan($id_pembayaran, $mode_cetak)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'customer') {
            redirect('login_customer');
            return;
        }
        $id_user = (int) $this->session->userdata('id_user');
        if ($id_user <= 0 || !is_scalar($id_pembayaran) ||
            !ctype_digit((string) $id_pembayaran) || (int) $id_pembayaran <= 0) {
            show_404();
            return;
        }
        $kwitansi = $this->pesanan_model->get_kwitansi_pelunasan(
            (int) $id_pembayaran, $id_user
        );
        if (!$kwitansi) {
            show_404();
            return;
        }
        $data['kwitansi'] = $kwitansi;
        $data['auto_print'] = (bool) $mode_cetak;
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('customer/kwitansi_pelunasan_custom', $data);
    }


    // KONFIRMASI PENERIMAAN DELIVERY / PICKUP CUSTOM (CUSTOMER)
    public function konfirmasi_penerimaan_custom()
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'customer') {
            redirect('login_customer');
            return;
        }
        if ($this->input->method() !== 'post') {
            show_error('Metode request tidak diizinkan.', 405);
            return;
        }
        $raw = $this->input->post('id_pesanan');
        $id_pesanan = is_scalar($raw) ? filter_var($raw, FILTER_VALIDATE_INT,
            array('options' => array('min_range' => 1))) : FALSE;
        $id_user = (int) $this->session->userdata('id_user');
        if (!$id_pesanan || $id_user <= 0) {
            show_error('Data pesanan tidak valid.', 400);
            return;
        }
        $pesanan = $this->pesanan_model->get_detail_custom($id_pesanan, $id_user);
        if (!$pesanan) {
            show_404();
            return;
        }
        // Model menangani transaksi, row locking, validasi dan notifikasi Admin.
        $ok = $this->pesanan_model->konfirmasi_penerimaan_custom($id_pesanan, $id_user);
        if ($ok) {
            $this->session->set_flashdata('penerimaan_success',
                'Terima kasih! Pesanan custom berhasil dikonfirmasi dan telah selesai.');
        } else {
            $this->session->set_flashdata('error',
                'Konfirmasi penerimaan gagal. Pastikan pesanan sudah dikirim atau diserahkan di toko, lunas, dan belum selesai. Jika masih gagal, hubungi Admin.');
        }
        redirect('pesanan/detail/' . $id_pesanan);
    }

}
