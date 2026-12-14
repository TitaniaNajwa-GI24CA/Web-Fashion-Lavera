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
    public function detail($id_pesanan)
    {
        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'customer'){
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');
        $cek = $this->pesanan_model->get_detail_riwayat($id_pesanan, $id_user);

        if(!$cek){
            show_404();
        }

        if($cek->tipe_pesanan == 'custom'){

            $data['pesanan'] =
                $this->pesanan_model->get_detail_custom($id_pesanan, $id_user);

            $this->load->view('customer/riwayat_detail_custom', $data);

        }else{

            $data['pesanan'] = $cek;

            $data['detail_produk'] =
                $this->pesanan_model->get_detail_produk_pesanan($id_pesanan);

            $this->load->view('customer/riwayat_detail', $data);
        }
    }

    // KONFIRMASI PENERIMAAN PESANAN DELIVERY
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
            $this->session->set_flashdata('error', 'Konfirmasi penerimaan gagal. Pastikan pesanan sudah dikirim dan lunas.');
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
    public function simpan_pembayaran_custom()
    {
        if(
        $this->session->userdata('login') != TRUE ||
        $this->session->userdata('role') != 'customer'
        ){
        redirect('login_customer');
        }

        $id_pesanan       = $this->input->post('id_pesanan', true);
        $id_pembayaran    = $this->input->post('id_pembayaran', true);
        $jenis_pembayaran = $this->input->post('jenis_pembayaran', true);
        $metode           = $this->input->post('metode_pembayaran', true);

        $id_user = $this->session->userdata('id_user');

        $pesanan =
            $this->pesanan_model
                ->get_detail_custom($id_pesanan, $id_user);

        if(!$pesanan){
            show_404();
        }

        $data_update = [
            'metode_pembayaran' => $metode,
            'tanggal_pembayaran' => date('Y-m-d H:i:s')
        ];

        if($metode == 'transfer'){

            if(empty($_FILES['bukti_pembayaran']['name'])){

                $this->session->set_flashdata(
                    'error',
                    'Bukti pembayaran wajib diupload.'
                );

                redirect('pesanan/detail/'.$id_pesanan);
            }

            $upload_path = FCPATH . 'assets/img/pembayaran/';

            if(!is_dir($upload_path)){
                mkdir($upload_path, 0777, true);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload');
            $this->upload->initialize($config);

            if(!$this->upload->do_upload('bukti_pembayaran')){

                $this->session->set_flashdata(
                    'error',
                    $this->upload->display_errors()
                );

                redirect('pesanan/detail/'.$id_pesanan);
            }

            $upload = $this->upload->data();

            $data_update['bukti_pembayaran']
                = $upload['file_name'];

            $data_update['status_pembayaran']
                = 'menunggu_verifikasi';
        }

        else{

            $data_update['status_pembayaran']
                = 'menunggu_pembayaran_cash';
        }

        $this->db
            ->where('id_pembayaran', $id_pembayaran)
            ->update('tbl_pembayaran', $data_update);

        $this->pesanan_model->insert_notifikasi([

            'id_customer'      => $pesanan->id_customer,
            'id_pesanan'       => $id_pesanan,
            'id_pembayaran'    => $id_pembayaran,
            'id_request'       => $pesanan->id_request,

            'target_role'      => 'kasir',

            'jenis_notifikasi' => $jenis_pembayaran,

            'judul_notifikasi' =>
                $jenis_pembayaran == 'uang_muka_custom'
                ? 'Pembayaran Uang Muka Baru'
                : 'Pembayaran Pelunasan Baru',

            'pesan_notifikasi' =>

                $pesanan->nama_user .

                (
                    $jenis_pembayaran == 'uang_muka_custom'
                    ? ' telah melakukan pembayaran uang muka untuk pesanan '
                    : ' telah melakukan pembayaran pelunasan untuk pesanan '
                )

                . $pesanan->kode_pesanan,

            'status_baca' => 'belum_dibaca'
        ]);

        $this->session->set_flashdata(
            'payment_success',
            'Pembayaran berhasil dikirim dan menunggu verifikasi kasir.'
        );

        redirect('pesanan/detail/'.$id_pesanan);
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
    public function download_invoice_dp($id_pesanan)
    {
        if(
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer'
        ){
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');

        $data['pesanan'] =
            $this->pesanan_model
                ->get_detail_custom($id_pesanan, $id_user);

        if(!$data['pesanan']){
            show_404();
        }

        if(empty($data['pesanan']->id_pembayaran_dp)){
            show_404();
        }

        $this->load->view('customer/invoice_dp', $data);
    }

    // KWITANSI DP
    public function kwitansi_dp($id_pesanan)
    {
        if(
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer'
        ){
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');

        $data['pesanan'] = $this->pesanan_model
            ->get_detail_custom($id_pesanan, $id_user);

        if(!$data['pesanan']){
            show_404();
        }

        // Memastikan pembayaran DP tersedia
        if(empty($data['pesanan']->id_pembayaran_dp)){
            show_404();
        }

        // Kwitansi hanya tersedia jika DP berhasil
        if($data['pesanan']->status_dp != 'berhasil'){
            show_404();
        }

        $this->load->view(
            'customer/kwitansi_dp',
            $data
        );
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

    // NOTA CUSTOM
    public function nota_custom($id_pesanan)
    {
        if($this->session->userdata('login') != TRUE){
            redirect('login_customer');
        }

        $role = $this->session->userdata('role');
        $id_user = $this->session->userdata('id_user');

        if($role == 'customer'){
            $data['nota'] =
                $this->pesanan_model->get_nota_custom($id_pesanan, $id_user);
        }else{
            $data['nota'] =
                $this->pesanan_model->get_nota_custom_admin($id_pesanan);
        }

        if(!$data['nota']){
            show_404();
        }

        $this->load->view('customer/nota_custom', $data);
    }
}