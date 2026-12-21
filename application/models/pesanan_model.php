<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pesanan_model extends CI_Model {

    public function get_produk($id_pakaian_jadi)
    {
        return $this->db
            ->where('id_pakaian_jadi', $id_pakaian_jadi)
            ->where('status_produk', 'Aktif')
            ->get('tbl_pakaian_jadi')
            ->row();
    }

    public function get_customer_by_user($id_user)
    {
        $this->db->select('
            tbl_users.id_user,
            tbl_users.nama_user,
            tbl_users.no_telepon,
            tbl_customer.id_customer,
            tbl_customer.alamat
        ');
        $this->db->from('tbl_users');
        $this->db->join('tbl_customer', 'tbl_customer.id_user = tbl_users.id_user', 'left');
        $this->db->where('tbl_users.id_user', $id_user);

        return $this->db->get()->row();
    }

    public function insert_pesanan($data)
    {
        $this->db->insert('tbl_pesanan', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_pesanan($data)
    {
        return $this->db->insert('tbl_detail_pesanan', $data);
    }

    public function insert_pembayaran($data)
    {
        return $this->db->insert('tbl_pembayaran', $data);
    }

    public function get_riwayat_pakaian_jadi($id_user)
    {
        $this->db->select('tbl_pesanan.*');
        $this->db->from('tbl_pesanan');
        $this->db->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer');
        $this->db->where('tbl_customer.id_user', $id_user);
        $this->db->where('tbl_pesanan.tipe_pesanan', 'pakaian_jadi');
        $this->db->order_by('tbl_pesanan.tanggal_pesanan', 'DESC');

        return $this->db->get()->result();
    }

    public function get_riwayat_custom($id_user)
    {
        return array_values(array_filter($this->get_riwayat_all($id_user), function ($order) {
            return $order->tipe_pesanan === 'custom';
        }));
    }

    public function get_riwayat_request_custom($id_user)
    {
        $this->load->model('Request_custom_model', 'request_riwayat_model');
        $requests = $this->request_riwayat_model->get_riwayat_request($id_user);

        return array_values(array_filter($requests, function ($request) {
            return empty($request->id_pesanan) || $request->status_dp !== 'berhasil';
        }));
    }

    public function get_riwayat_all($id_user)
    {
        $orders = $this->db
            ->select("p.*, r.desain_1 AS gambar_desain, r.desain_1, r.desain_2,
                r.desain_3, r.estimasi_harga, r.diskon_custom, r.uang_muka,
                r.estimasi_waktu, r.detail_custom, k.kategori_custom, k.gambar_referensi,
                COALESCE((SELECT SUM(b.jumlah_bayar) FROM tbl_pembayaran b
                    WHERE b.id_pesanan = p.id_pesanan AND b.status_pembayaran = 'berhasil'
                    AND b.jenis_pembayaran = 'uang_muka_custom'), 0) AS dp_terbayar,
                COALESCE((SELECT SUM(b.jumlah_bayar) FROM tbl_pembayaran b
                    WHERE b.id_pesanan = p.id_pesanan AND b.status_pembayaran = 'berhasil'
                    AND b.jenis_pembayaran = 'pelunasan_custom'), 0) AS pelunasan_terbayar", FALSE)
            ->from('tbl_pesanan p')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_request_custom r', 'r.id_request = p.id_request', 'left')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom', 'left')
            ->where('c.id_user', $id_user)
            ->where("(p.tipe_pesanan = 'pakaian_jadi' OR (p.tipe_pesanan = 'custom' AND EXISTS (
                SELECT 1 FROM tbl_pembayaran dp WHERE dp.id_pesanan = p.id_pesanan
                AND dp.jenis_pembayaran = 'uang_muka_custom' AND dp.status_pembayaran = 'berhasil'
            )))", NULL, FALSE)
            ->order_by('p.id_pesanan', 'DESC')
            ->get()->result();

        if (empty($orders)) return array();
        $ids = array_map(function($order) { return (int) $order->id_pesanan; }, $orders);
        $details = $this->db
            ->select('d.*, produk.nama_pakaian, produk.ukuran, produk.foto_4')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi produk', 'produk.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where_in('d.id_pesanan', $ids)
            ->order_by('d.id_detail_pesanan', 'ASC')
            ->get()->result();
        $grouped = array();
        foreach ($details as $item) {
            $grouped[$item->id_pesanan][] = $item;
        }
        foreach ($orders as $order) {
            $order->items = isset($grouped[$order->id_pesanan]) ? $grouped[$order->id_pesanan] : array();
            $order->jumlah_produk = count($order->items);
            $order->total_qty = 0;
            foreach ($order->items as $item) $order->total_qty += (int) $item->jumlah;
            $first = isset($order->items[0]) ? $order->items[0] : null;
            $order->nama_pakaian = $first ? $first->nama_pakaian : null;
            $order->foto_4 = $first ? $first->foto_4 : null;
            if ($order->tipe_pesanan === 'custom') {
                $order->nama_pakaian = $order->kategori_custom;
                $order->total_penawaran = $order->estimasi_harga === NULL ? NULL :
                    round((float) $order->estimasi_harga * (100 - (float) $order->diskon_custom) / 100, 2);
                $order->total_terbayar = round((float) $order->dp_terbayar + (float) $order->pelunasan_terbayar, 2);
                $order->sisa_pelunasan = max(0, round((float) $order->total_bayar - $order->total_terbayar, 2));
                $order->perlu_rekonsiliasi = (float) $order->total_bayar <= 0 ||
                    ($order->total_penawaran !== NULL && abs((float) $order->total_bayar - $order->total_penawaran) > 0.01);
            }
        }
        return $orders;
    }

    public function get_detail_riwayat($id_pesanan, $id_user)
    {
        return $this->db
            ->select('
                tbl_pesanan.*,
                tbl_detail_pesanan.jumlah,
                tbl_detail_pesanan.harga,
                tbl_detail_pesanan.subtotal,
                tbl_pakaian_jadi.nama_pakaian,
                tbl_pakaian_jadi.ukuran,
                tbl_pakaian_jadi.foto_4,
                tbl_users.nama_user,
                tbl_users.no_telepon,
                tbl_customer.alamat,
                tbl_pembayaran.status_pembayaran AS status_pembayaran,
                tbl_pembayaran.metode_pembayaran AS metode_pembayaran,
                tbl_pembayaran.bukti_pembayaran AS bukti_pembayaran
            ')
            ->from('tbl_pesanan')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->join('tbl_detail_pesanan', 'tbl_detail_pesanan.id_pesanan = tbl_pesanan.id_pesanan', 'left')
            ->join('tbl_pakaian_jadi', 'tbl_pakaian_jadi.id_pakaian_jadi = tbl_detail_pesanan.id_pakaian_jadi', 'left')
            ->join('tbl_pembayaran', 'tbl_pembayaran.id_pesanan = tbl_pesanan.id_pesanan', 'left')
            ->where('tbl_pesanan.id_pesanan', $id_pesanan)
            ->where('tbl_customer.id_user', $id_user)
            ->get()
            ->row();
    }
    
    public function konfirmasi_penerimaan($id_pesanan, $id_user)
    {
        if ((int) $id_pesanan <= 0 || (int) $id_user <= 0) {
            return FALSE;
        }

        $sql = "UPDATE tbl_pesanan p
                INNER JOIN tbl_customer c ON c.id_customer = p.id_customer
                SET p.status_pesanan = 'selesai',
                    p.tanggal_selesai = CURRENT_TIMESTAMP
                WHERE p.id_pesanan = ?
                  AND c.id_user = ?
                  AND p.tipe_pesanan = 'pakaian_jadi'
                  AND ((p.metode_pengambilan = 'delivery' AND p.status_pesanan = 'dikirim')
                       OR (p.metode_pengambilan = 'pickup' AND p.status_pesanan = 'dikirim'))
                  AND p.tanggal_selesai IS NULL
                  AND p.status_pelunasan = 'lunas'
                  AND EXISTS (
                      SELECT 1 FROM tbl_pembayaran b
                      WHERE b.id_pesanan = p.id_pesanan
                        AND b.jenis_pembayaran = 'pembayaran_pakaian_jadi'
                        AND b.status_pembayaran = 'berhasil'
                        AND b.jumlah_bayar >= p.total_bayar
                  )";

        $ok = $this->db->query($sql, array((int) $id_pesanan, (int) $id_user));
        return $ok && $this->db->affected_rows() === 1;
    }

    public function update_pembayaran_by_pesanan($id_pesanan, $data)
    {
        return $this->db
            ->where('id_pesanan', $id_pesanan)
            ->update('tbl_pembayaran', $data);
    }

    public function update_pesanan($id_pesanan, $data)
    {
        return $this->db
            ->where('id_pesanan', $id_pesanan)
            ->update('tbl_pesanan', $data);
    }

    public function insert_notifikasi($data)
    {
        return $this->db->insert('tbl_notifikasi', $data);
    }

    public function get_detail_produk_pesanan($id_pesanan)
    {
        return $this->db
            ->select('d.*, produk.nama_pakaian, produk.ukuran, produk.foto_4')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi produk', 'produk.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where('d.id_pesanan', (int) $id_pesanan)
            ->order_by('d.id_detail_pesanan', 'ASC')
            ->get()->result();
    }

    // DETAIL PESANAN CUSTOM: hanya pemilik pesanan.
    public function get_detail_custom($id_pesanan, $id_user)
    {
        if ((int) $id_pesanan <= 0 || (int) $id_user <= 0) {
            return NULL;
        }

        $detail = $this->db
            ->select('
                tbl_pesanan.*,
                tbl_request_custom.detail_custom,
                tbl_request_custom.estimasi_harga,
                tbl_request_custom.estimasi_waktu,
                tbl_request_custom.diskon_custom,
                tbl_request_custom.uang_muka,
                tbl_request_custom.status_request,
                tbl_request_custom.tanggal_request,
                tbl_custom.kategori_custom,
                tbl_request_custom.desain_1 AS gambar_desain,
            tbl_request_custom.desain_1,
            tbl_request_custom.desain_2,
            tbl_request_custom.desain_3,
                tbl_users.nama_user,
                tbl_users.no_telepon,
                tbl_users.email,
                tbl_customer.id_customer,
                tbl_customer.alamat,
               dp.id_pembayaran AS id_pembayaran_dp,
               dp.kode_pembayaran AS kode_dp,
               dp.status_pembayaran AS status_dp,
               dp.metode_pembayaran AS metode_dp,
               dp.jumlah_bayar AS jumlah_dp,
               dp.bukti_pembayaran AS bukti_dp,
               dp.tanggal_pembayaran AS tanggal_dp,
               dp.tanggal_invoice AS tanggal_invoice_dp,
               dp.tanggal_verifikasi AS tanggal_verifikasi_dp,

                pelunasan.id_pembayaran AS id_pembayaran_pelunasan,
                pelunasan.kode_pembayaran AS kode_pelunasan,
                pelunasan.status_pembayaran AS status_pembayaran_pelunasan,
                pelunasan.metode_pembayaran AS metode_pelunasan,
                pelunasan.jumlah_bayar AS jumlah_pelunasan,
                pelunasan.bukti_pembayaran AS bukti_pelunasan,
                pelunasan.tanggal_invoice AS tanggal_invoice_pelunasan,
                pelunasan.tanggal_pembayaran AS tanggal_pembayaran_pelunasan,
                pelunasan.tanggal_verifikasi AS tanggal_verifikasi_pelunasan
            ')
            ->from('tbl_pesanan')

            ->join(
                'tbl_request_custom',
                'tbl_request_custom.id_request = tbl_pesanan.id_request AND tbl_request_custom.id_customer = tbl_pesanan.id_customer'
            )

            ->join(
                'tbl_custom',
                'tbl_custom.id_custom = tbl_request_custom.id_custom',
                'left'
            )

            ->join(
                'tbl_customer',
                'tbl_customer.id_customer = tbl_pesanan.id_customer'
            )

            ->join(
                'tbl_users',
                'tbl_users.id_user = tbl_customer.id_user'
            )


            ->join(
                'tbl_pembayaran dp',
                "dp.id_pesanan = tbl_pesanan.id_pesanan
                AND dp.id_request = tbl_pesanan.id_request
                AND dp.jenis_pembayaran = 'uang_muka_custom'",
                'left'
            )

            ->join(
                'tbl_pembayaran pelunasan',
                "pelunasan.id_pesanan = tbl_pesanan.id_pesanan
                AND pelunasan.id_request = tbl_pesanan.id_request
                AND pelunasan.jenis_pembayaran = 'pelunasan_custom'",
                'left'
            )

            ->where('tbl_pesanan.id_pesanan', $id_pesanan)
            ->where('tbl_customer.id_user', $id_user)
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->order_by('dp.id_pembayaran', 'DESC')
            ->order_by('pelunasan.id_pembayaran', 'DESC')
            ->limit(1)
            ->get()
            ->row();

        if (!$detail) {
            return NULL;
        }

        // Hitung pembayaran yang benar-benar berhasil, bukan nominal tagihan.
        $paid = $this->db
            ->select_sum('jumlah_bayar', 'total_terbayar')
            ->where('id_pesanan', (int) $id_pesanan)
            ->where('id_request', (int) $detail->id_request)
            ->where_in('jenis_pembayaran', ['uang_muka_custom', 'pelunasan_custom'])
            ->where('status_pembayaran', 'berhasil')
            ->get('tbl_pembayaran')->row();

        $detail->total_terbayar = round((float) $paid->total_terbayar, 2);
        $detail->sisa_tagihan = max(0, round((float) $detail->total_bayar - $detail->total_terbayar, 2));
        $detail->potongan = round((float) $detail->estimasi_harga * (float) $detail->diskon_custom / 100, 2);
        $detail->no_invoice_dp = $detail->id_pembayaran_dp
            ? sprintf('INV-DP-%06d', $detail->id_pembayaran_dp) : NULL;

        return $detail;
    }

    public function get_nota_pakaian_jadi($id_pesanan, $id_user)
    {
        if (!$id_user) return NULL;
        return $this->nota_pakaian_jadi_data($id_pesanan, $id_user);
    }

    private function nota_pakaian_jadi_data($id_pesanan, $id_user = NULL)
    {
        $this->db->select('p.*, u.nama_user, u.no_telepon, c.alamat,
            b.id_pembayaran, b.kode_pembayaran, b.metode_pembayaran,
            b.jumlah_bayar, b.status_pembayaran, b.tanggal_pembayaran,
            b.tanggal_verifikasi')
            ->from('tbl_pesanan p')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_pembayaran b', 'b.id_pesanan = p.id_pesanan')
            ->where('p.id_pesanan', $id_pesanan)
            ->where('p.tipe_pesanan', 'pakaian_jadi')
            ->where('p.status_pesanan', 'selesai')
            ->where('p.status_pelunasan', 'lunas')
            ->where('b.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where('b.status_pembayaran', 'berhasil')
            ->where('b.jumlah_bayar >= p.total_bayar', NULL, FALSE);
        if ($id_user !== NULL) $this->db->where('c.id_user', $id_user);
        $nota = $this->db->order_by('b.id_pembayaran', 'DESC')->limit(1)->get()->row();
        if (!$nota) return NULL;

        $nota->items = $this->db->select('d.*, produk.nama_pakaian, produk.ukuran, produk.foto_4')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi produk', 'produk.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where('d.id_pesanan', $id_pesanan)
            ->order_by('d.id_detail_pesanan', 'ASC')->get()->result();
        if (empty($nota->items)) return NULL;
        // Kompatibilitas sementara dengan view lama yang hanya membaca satu item.
        foreach (array('nama_pakaian', 'ukuran', 'jumlah', 'harga', 'subtotal') as $field) {
            $nota->$field = $nota->items[0]->$field;
        }
        $nota->no_nota = sprintf('NOTA-RTW-%06d', $nota->id_pesanan);
        return $nota;
    }

    public function get_nota_custom($id_pesanan, $id_user)
    {
        if ((int) $id_pesanan <= 0 || (int) $id_user <= 0) return NULL;
        $nota = $this->get_invoice_pelunasan($id_pesanan, $id_user);
        if (!$nota || $nota->status_pesanan !== 'selesai' ||
            $nota->status_pelunasan !== 'lunas' || empty($nota->tanggal_selesai) ||
            !$nota->nominal_sesuai || $nota->status_pembayaran !== 'berhasil' ||
            (float) $nota->sisa_tagihan !== 0.0) return NULL;

        // Periksa semua tagihan terkait, termasuk duplikasi yang belum dibayar.
        $rows = $this->db->group_start()->where('id_pesanan', $nota->id_pesanan)
            ->or_where('id_request', $nota->id_request)->group_end()
            ->where_in('jenis_pembayaran', array('uang_muka_custom', 'pelunasan_custom'))
            ->get('tbl_pembayaran')->result();
        $dp = array(); $pl = array();
        foreach ($rows as $b) {
            if ((int) $b->id_pesanan !== (int) $nota->id_pesanan ||
                (int) $b->id_request !== (int) $nota->id_request ||
                $b->status_pembayaran !== 'berhasil' || (float) $b->jumlah_bayar <= 0 ||
                empty($b->tanggal_invoice) || empty($b->tanggal_pembayaran) ||
                empty($b->tanggal_verifikasi) ||
                !in_array($b->metode_pembayaran, array('cash', 'transfer'), TRUE)) return NULL;
            if ($b->jenis_pembayaran === 'uang_muka_custom') $dp[] = $b;
            else $pl[] = $b;
        }
        if (count($dp) !== 1 || count($pl) !== 1) return NULL;
        $dp = $dp[0]; $pl = $pl[0];
        if (round((float) $dp->jumlah_bayar + (float) $pl->jumlah_bayar, 2) !==
            round((float) $nota->total_bayar, 2) ||
            round((float) $nota->estimasi_harga - (float) $nota->potongan, 2) !==
            round((float) $nota->total_bayar, 2)) return NULL;

        $nota->no_nota = sprintf('NOTA-CUS-%06d', $nota->id_pesanan);
        $nota->tanggal_nota = $nota->tanggal_selesai;
        $nota->total_pesanan = $nota->total_bayar;
        $nota->uang_muka = $dp->jumlah_bayar;
        $nota->jumlah_dp = $dp->jumlah_bayar;
        $nota->jumlah_pelunasan = $pl->jumlah_bayar;
        $nota->total_terbayar = $nota->total_bayar;
        $nota->sisa_tagihan = 0;
        $nota->kode_dp = $dp->kode_pembayaran;
        $nota->metode_dp = $dp->metode_pembayaran;
        $nota->status_dp = $dp->status_pembayaran;
        $nota->tanggal_dp = $dp->tanggal_pembayaran;
        $nota->kode_pelunasan = $pl->kode_pembayaran;
        $nota->metode_pelunasan = $pl->metode_pembayaran;
        $nota->status_pembayaran_pelunasan = $pl->status_pembayaran;
        $nota->tanggal_pelunasan = $pl->tanggal_pembayaran;
        $nota->id_pembayaran_pelunasan = $pl->id_pembayaran;
        return $nota;
    }

    public function get_nota_pakaian_jadi_admin($id_pesanan)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'admin') return NULL;
        return $this->nota_pakaian_jadi_data($id_pesanan);
    }

    public function get_nota_custom_admin($id_pesanan)
    {
        return $this->db
            ->select('
                tbl_pesanan.*,
                tbl_request_custom.detail_custom,
                tbl_request_custom.estimasi_harga,
                tbl_request_custom.diskon_custom,
                tbl_request_custom.uang_muka,
                tbl_custom.kategori_custom,
                tbl_users.nama_user,
                tbl_users.no_telepon,
                tbl_customer.alamat,

                dp.kode_pembayaran AS kode_dp,
                dp.metode_pembayaran AS metode_dp,
                dp.status_pembayaran AS status_dp,
                dp.jumlah_bayar AS jumlah_dp,
                dp.tanggal_pembayaran AS tanggal_dp,

                pelunasan.kode_pembayaran AS kode_pelunasan,
                pelunasan.metode_pembayaran AS metode_pelunasan,
                pelunasan.status_pembayaran AS status_pelunasan,
                pelunasan.jumlah_bayar AS jumlah_pelunasan,
                pelunasan.tanggal_pembayaran AS tanggal_pelunasan
            ')
            ->from('tbl_pesanan')
            ->join('tbl_request_custom', 'tbl_request_custom.id_request = tbl_pesanan.id_request', 'left')
            ->join('tbl_custom', 'tbl_custom.id_custom = tbl_request_custom.id_custom', 'left')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->join('tbl_pembayaran dp', "dp.id_pesanan = tbl_pesanan.id_pesanan AND dp.jenis_pembayaran = 'uang_muka_custom'", 'left')
            ->join('tbl_pembayaran pelunasan', "pelunasan.id_pesanan = tbl_pesanan.id_pesanan AND pelunasan.jenis_pembayaran = 'pelunasan_custom'", 'left')
            ->where('tbl_pesanan.id_pesanan', $id_pesanan)
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->get()
            ->row();
    }

    // KERANJANG: struktur header dan detail
    public function get_cart_customer($id_customer)
    {
        return $this->db
            ->select('tbl_detail_keranjang.*, tbl_keranjang.id_customer,
                tbl_keranjang.created_at, tbl_keranjang.update_at,
                tbl_pakaian_jadi.nama_pakaian, tbl_pakaian_jadi.harga,
                tbl_pakaian_jadi.diskon_produk, tbl_pakaian_jadi.ukuran,
                tbl_pakaian_jadi.stok, tbl_pakaian_jadi.foto_4')
            ->from('tbl_detail_keranjang')
            ->join('tbl_keranjang', 'tbl_keranjang.id_keranjang = tbl_detail_keranjang.id_keranjang')
            ->join('tbl_pakaian_jadi', 'tbl_pakaian_jadi.id_pakaian_jadi = tbl_detail_keranjang.id_pakaian_jadi')
            ->where('tbl_keranjang.id_customer', $id_customer)
            ->get()
            ->result();
    }

    public function clear_cart($id_customer)
    {
        $header = $this->db->get_where('tbl_keranjang', [
            'id_customer' => $id_customer
        ])->row();

        if (!$header) {
            return TRUE;
        }

        $this->db->trans_start();
        $this->db->where('id_keranjang', $header->id_keranjang)
            ->delete('tbl_detail_keranjang');
        $this->db->where('id_keranjang', $header->id_keranjang)
            ->update('tbl_keranjang', ['update_at' => date('Y-m-d H:i:s')]);
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    // INVOICE PAKAIAN JADI: hanya pemilik pesanan
    public function get_invoice_pakaian_jadi($id_pesanan, $id_user)
    {
        $invoice = $this->db
            ->select('p.*, u.nama_user, u.no_telepon, c.alamat,
                b.id_pembayaran, b.kode_pembayaran, b.jenis_pembayaran,
                b.metode_pembayaran, b.jumlah_bayar, b.bukti_pembayaran,
                b.status_pembayaran, b.tanggal_invoice,
                b.tanggal_pembayaran, b.tanggal_verifikasi, b.id_kasir')
            ->from('tbl_pesanan p')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_pembayaran b', 'b.id_pesanan = p.id_pesanan')
            ->where('p.id_pesanan', $id_pesanan)
            ->where('c.id_user', $id_user)
            ->where('p.tipe_pesanan', 'pakaian_jadi')
            ->where('b.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->get()
            ->row();

        if (!$invoice) {
            return NULL;
        }

        $invoice->no_invoice = sprintf('INV-RTW-%06d', $invoice->id_pembayaran);
        return $invoice;
    }

    // INVOICE PELUNASAN CUSTOM: hanya pemilik pesanan.
    public function get_invoice_pelunasan($id_pesanan, $id_user)
    {
        if ((int) $id_pesanan <= 0 || (int) $id_user <= 0) {
            return NULL;
        }

        $invoice = $this->db
            ->select('p.*, r.detail_custom, r.estimasi_harga,
                r.diskon_custom, r.estimasi_waktu, k.kategori_custom,
                u.nama_user, u.email, u.no_telepon, c.alamat,
                b.id_pembayaran, b.kode_pembayaran, b.jenis_pembayaran,
                b.metode_pembayaran, b.jumlah_bayar, b.bukti_pembayaran,
                b.status_pembayaran, b.tanggal_invoice,
                b.tanggal_pembayaran, b.tanggal_verifikasi, b.id_kasir')
            ->from('tbl_pesanan p')
            ->join('tbl_request_custom r', 'r.id_request = p.id_request AND r.id_customer = p.id_customer')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom', 'left')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_pembayaran b', 'b.id_pesanan = p.id_pesanan AND b.id_request = p.id_request')
            ->where('p.id_pesanan', (int) $id_pesanan)
            ->where('c.id_user', (int) $id_user)
            ->where('p.tipe_pesanan', 'custom')
            ->where('b.jenis_pembayaran', 'pelunasan_custom')
            ->where('b.tanggal_invoice IS NOT NULL', NULL, FALSE)
            ->where('b.jumlah_bayar >', 0)
            ->limit(2)
            ->get()->result();

        // Jangan memilih tagihan secara sembarang jika terdapat duplikasi.
        if (count($invoice) !== 1) {
            return NULL;
        }
        $invoice = $invoice[0];

        $dp = $this->db
            ->where('id_pesanan', (int) $invoice->id_pesanan)
            ->where('id_request', (int) $invoice->id_request)
            ->where('jenis_pembayaran', 'uang_muka_custom')
            ->where('status_pembayaran', 'berhasil')
            ->limit(2)->get('tbl_pembayaran')->result();

        if (count($dp) !== 1 || (float) $dp[0]->jumlah_bayar <= 0) {
            return NULL;
        }
        $dp = $dp[0];
        $invoice->id_pembayaran_dp = $dp->id_pembayaran;
        $invoice->jumlah_dp = $dp->jumlah_bayar;
        $invoice->tanggal_verifikasi_dp = $dp->tanggal_verifikasi;
        $invoice->potongan = round((float) $invoice->estimasi_harga * (float) $invoice->diskon_custom / 100, 2);
        $invoice->no_invoice = sprintf('INV-PL-%06d', $invoice->id_pembayaran);
        // Nominal invoice tidak berubah ketika pembayaran berhasil.
        $invoice->nominal_invoice_pelunasan = $invoice->jumlah_bayar;
        $invoice->total_terbayar = round((float) $dp->jumlah_bayar +
            ($invoice->status_pembayaran === 'berhasil' ? (float) $invoice->jumlah_bayar : 0), 2);
        $invoice->sisa_tagihan = max(0, round((float) $invoice->total_bayar - $invoice->total_terbayar, 2));
        $invoice->nominal_sesuai = round((float) $invoice->total_bayar - (float) $dp->jumlah_bayar, 2)
            === round((float) $invoice->jumlah_bayar, 2);
        $invoice->boleh_konfirmasi = $invoice->nominal_sesuai &&
            $invoice->status_pelunasan === 'belum_lunas' &&
            in_array($invoice->status_pembayaran, array('belum_bayar', 'ditolak'), TRUE);

        return $invoice;
    }

    public function get_item_invoice_pakaian_jadi($id_pesanan, $id_user)
    {
        return $this->db
            ->select('d.*, produk.nama_pakaian, produk.ukuran, produk.foto_4')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pesanan p', 'p.id_pesanan = d.id_pesanan')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_pakaian_jadi produk', 'produk.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where('p.id_pesanan', $id_pesanan)
            ->where('c.id_user', $id_user)
            ->where('p.tipe_pesanan', 'pakaian_jadi')
            ->order_by('d.id_detail_pesanan', 'ASC')
            ->get()
            ->result();
    }

    public function kurangi_stok($id_pakaian_jadi, $jumlah)
    {
        $this->db->set('stok', 'stok - '.$jumlah, false);
        $this->db->where('id_pakaian_jadi', $id_pakaian_jadi);
        return $this->db->update('tbl_pakaian_jadi');
    }
    // KONFIRMASI PELUNASAN: satu transaksi untuk pesanan, pembayaran dan notifikasi.
    // Controller wajib memvalidasi upload dan menghapus file baru jika transaksi gagal.
    public function konfirmasi_pelunasan_custom($id_pesanan, $id_user, $metode, $pengambilan, $alamat = NULL, $ekspedisi = NULL, $bukti = NULL)
    {
        $gagal = array('success' => FALSE, 'message' => 'Konfirmasi pelunasan tidak dapat disimpan.');
        if ((int) $id_pesanan <= 0 || (int) $id_user <= 0 ||
            !in_array($metode, array('cash', 'transfer'), TRUE) ||
            !in_array($pengambilan, array('pickup', 'delivery'), TRUE)) {
            return $gagal;
        }
        $alamat = trim((string) $alamat);
        if ($pengambilan === 'delivery' && ($alamat === '' ||
            !in_array($ekspedisi, array('J&T', 'SiCepat', 'JNE', 'Ninja'), TRUE))) {
            return array('success' => FALSE, 'message' => 'Alamat dan ekspedisi wajib diisi.');
        }
        if ($metode === 'transfer' && (!is_string($bukti) ||
            !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/iD', $bukti))) {
            return array('success' => FALSE, 'message' => 'Bukti pembayaran tidak valid.');
        }
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        if (!$this->db->trans_begin()) {
            $this->db->db_debug = $debug;
            return $gagal;
        }
        try {
            // Kunci pesanan dahulu, konsisten dengan proses produksi Admin.
            $q = $this->db->query('SELECT p.id_pesanan FROM tbl_pesanan p
                JOIN tbl_customer c ON c.id_customer = p.id_customer
                WHERE p.id_pesanan = ? AND c.id_user = ? AND p.tipe_pesanan = ? FOR UPDATE',
                array((int) $id_pesanan, (int) $id_user, 'custom'));
            if (!$q || !$q->row()) {
                throw new RuntimeException('Pesanan tidak tersedia.');
            }
            $q = $this->db->query('SELECT id_pembayaran FROM tbl_pembayaran WHERE id_pesanan = ? FOR UPDATE', array((int) $id_pesanan));
            if (!$q) { throw new RuntimeException('Pembayaran tidak tersedia.'); }
            $invoice = $this->get_invoice_pelunasan($id_pesanan, $id_user);
            if (!$invoice || !$invoice->boleh_konfirmasi || $invoice->status_pesanan !== 'diproses') {
                throw new RuntimeException('Tagihan tidak dapat dikonfirmasi pada status saat ini.');
            }
            $q = $this->db->distinct()->select('u.id_user')->from('tbl_users u')
                ->join('tbl_kasir k', 'k.id_user = u.id_user')->where('u.role', 'kasir')
                ->where('u.status_akun', 'aktif')->get();
            if (!$q || !$q->num_rows()) { throw new RuntimeException('Belum ada Kasir aktif.'); }
            $kasir = $q->result();
            $ok = $this->db->where('id_pembayaran', $invoice->id_pembayaran)
                ->where('id_pesanan', $id_pesanan)->where('jenis_pembayaran', 'pelunasan_custom')
                ->where_in('status_pembayaran', array('belum_bayar', 'ditolak'))
                ->update('tbl_pembayaran', array(
                    'metode_pembayaran' => $metode,
                    'bukti_pembayaran' => $metode === 'transfer' ? $bukti : NULL,
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'tanggal_pembayaran' => $metode === 'transfer' ? date('Y-m-d H:i:s') : NULL,
                    'tanggal_verifikasi' => NULL, 'id_kasir' => NULL));
            if (!$ok || $this->db->affected_rows() !== 1) { throw new RuntimeException('Tagihan gagal diperbarui.'); }
            $ok = $this->db->where('id_pesanan', $id_pesanan)->update('tbl_pesanan', array(
                'metode_pengambilan' => $pengambilan,
                'alamat_pengiriman' => $pengambilan === 'delivery' ? $alamat : NULL,
                'ekspedisi' => $pengambilan === 'delivery' ? $ekspedisi : NULL));
            if (!$ok) { throw new RuntimeException('Metode pengambilan gagal disimpan.'); }
            foreach ($kasir as $penerima) {
                $ok = $this->db->insert('tbl_notifikasi', array(
                    'id_user' => $penerima->id_user, 'id_pesanan' => $id_pesanan,
                    'id_request' => $invoice->id_request, 'id_pembayaran' => $invoice->id_pembayaran,
                    'target_role' => 'kasir', 'jenis_notifikasi' => $metode === 'transfer' ? 'bukti_pembayaran' : 'pembayaran_tunai',
                    'judul_notifikasi' => 'Konfirmasi Pelunasan Custom',
                    'pesan_notifikasi' => $invoice->nama_user . ' mengonfirmasi pelunasan pesanan ' . $invoice->kode_pesanan . '.',
                    'status_baca' => 'belum_dibaca'));
                if (!$ok) { throw new RuntimeException('Notifikasi gagal disimpan.'); }
            }
            if (!$this->db->trans_status() || !$this->db->trans_commit()) {
                throw new RuntimeException('Transaksi gagal.');
            }
            return array('success' => TRUE, 'message' => 'Konfirmasi pelunasan berhasil dikirim.',
                'id_pembayaran' => $invoice->id_pembayaran, 'bukti_lama' => $invoice->bukti_pembayaran);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return $gagal;
        } finally {
            $this->db->db_debug = $debug;
        }
    }

    // Kwitansi pelunasan hanya untuk pembayaran berhasil milik customer.
    public function get_kwitansi_pelunasan($id_pembayaran, $id_user)
    {
        if ((int) $id_pembayaran <= 0 || (int) $id_user <= 0) {
            return NULL;
        }
        $ref = $this->db->select('b.id_pesanan, uk.nama_user AS nama_kasir')
            ->from('tbl_pembayaran b')
            ->join('tbl_pesanan p', 'p.id_pesanan = b.id_pesanan AND p.id_request = b.id_request')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_kasir ks', 'ks.id_kasir = b.id_kasir')
            ->join('tbl_users uk', 'uk.id_user = ks.id_user')
            ->where('b.id_pembayaran', (int) $id_pembayaran)
            ->where('c.id_user', (int) $id_user)
            ->where('p.tipe_pesanan', 'custom')
            ->where('b.jenis_pembayaran', 'pelunasan_custom')
            ->where('b.status_pembayaran', 'berhasil')
            ->get()->row();
        if (!$ref) {
            return NULL;
        }
        // Gunakan perhitungan invoice yang sama, termasuk pemeriksaan tagihan ganda.
        $data = $this->get_invoice_pelunasan($ref->id_pesanan, $id_user);
        if (!$data || (int) $data->id_pembayaran !== (int) $id_pembayaran ||
            $data->status_pembayaran !== 'berhasil' ||
            $data->status_pelunasan !== 'lunas' || !$data->nominal_sesuai ||
            (float) $data->sisa_tagihan !== 0.0 ||
            empty($data->tanggal_pembayaran) || empty($data->tanggal_verifikasi) ||
            !in_array($data->metode_pembayaran, array('cash', 'transfer'), TRUE)) {
            return NULL;
        }
        $data->nama_kasir = $ref->nama_kasir;
        $data->total_pesanan = $data->total_bayar;
        $data->nominal_pelunasan = $data->jumlah_bayar;
        $data->no_kwitansi = sprintf('KWT-PL-%06d', $data->id_pembayaran);
        return $data;
    }

    // Konfirmasi delivery custom: kunci pesanan dan pembayaran sebelum menyelesaikan.
    public function konfirmasi_penerimaan_custom($id_pesanan, $id_user)
    {
        if ((int) $id_pesanan <= 0 || (int) $id_user <= 0) return FALSE;
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $started = FALSE;
        try {
            if (!$this->db->trans_begin()) return FALSE;
            $started = TRUE;
            $q = $this->db->query("SELECT p.* FROM tbl_pesanan p
                JOIN tbl_customer c ON c.id_customer = p.id_customer
                WHERE p.id_pesanan = ? AND c.id_user = ? AND p.tipe_pesanan = 'custom' FOR UPDATE",
                array((int) $id_pesanan, (int) $id_user));
            $p = $q ? $q->row() : NULL;
            $siap_diterima = $p && (
                ($p->metode_pengambilan === 'delivery' && $p->status_pesanan === 'dikirim' && trim((string)$p->no_resi) !== '') ||
                ($p->metode_pengambilan === 'pickup' && $p->status_pesanan === 'dikirim')
            );
            if (!$siap_diterima || !$p->id_request || $p->status_pelunasan !== 'lunas' ||
                !empty($p->tanggal_selesai)) {
                throw new RuntimeException('Pesanan tidak dapat dikonfirmasi.');
            }
            $q = $this->db->query('SELECT * FROM tbl_pembayaran WHERE id_pesanan = ? OR id_request = ? FOR UPDATE',
                array($p->id_pesanan, $p->id_request));
            if (!$q) throw new RuntimeException('Pembayaran tidak tersedia.');
            $dp = array(); $pl = array();
            foreach ($q->result() as $b) {
                if ($b->jenis_pembayaran === 'uang_muka_custom' && $b->status_pembayaran === 'berhasil') $dp[] = $b;
                if ($b->jenis_pembayaran === 'pelunasan_custom') $pl[] = $b;
            }
            if (count($dp) !== 1 || count($pl) !== 1) throw new RuntimeException('Pembayaran tidak konsisten.');
            foreach (array($dp[0], $pl[0]) as $b) {
                if ((int) $b->id_pesanan !== (int) $p->id_pesanan ||
                    (int) $b->id_request !== (int) $p->id_request ||
                    $b->status_pembayaran !== 'berhasil' || (float) $b->jumlah_bayar <= 0 ||
                    empty($b->tanggal_verifikasi)) throw new RuntimeException('Pembayaran tidak valid.');
            }
            if (empty($pl[0]->tanggal_invoice) || round((float) $dp[0]->jumlah_bayar + (float) $pl[0]->jumlah_bayar, 2) !== round((float) $p->total_bayar, 2)) {
                throw new RuntimeException('Nominal pembayaran tidak sesuai.');
            }
            $q = $this->db->distinct()->select('u.id_user')->from('tbl_users u')
                ->join('tbl_admin a', 'a.id_user = u.id_user')->where('u.role', 'admin')
                ->where('u.status_akun', 'aktif')->get();
            if (!$q || !$q->num_rows()) throw new RuntimeException('Admin aktif tidak tersedia.');
            $admins = $q->result();
            $ok = $this->db->where('id_pesanan', $p->id_pesanan)->where('status_pesanan', $p->status_pesanan)
                ->where('status_pelunasan', 'lunas')->where('metode_pengambilan', $p->metode_pengambilan)
                ->where('tanggal_selesai IS NULL', NULL, FALSE)->update('tbl_pesanan', array(
                    'status_pesanan' => 'selesai', 'tanggal_selesai' => date('Y-m-d H:i:s')));
            if (!$ok || $this->db->affected_rows() !== 1) throw new RuntimeException('Pesanan gagal diperbarui.');
            foreach ($admins as $admin) {
                if (!$this->insert_notifikasi(array(
                    'id_user' => $admin->id_user, 'id_pesanan' => $p->id_pesanan,
                    'id_request' => $p->id_request, 'id_pembayaran' => NULL,
                    'target_role' => 'admin', 'jenis_notifikasi' => 'pesanan_selesai',
                    'judul_notifikasi' => 'Pesanan Custom Selesai',
                    'pesan_notifikasi' => 'Customer telah mengonfirmasi penerimaan pesanan '.$p->kode_pesanan.'.',
                    'status_baca' => 'belum_dibaca'))) throw new RuntimeException('Notifikasi gagal disimpan.');
            }
            if ($p->metode_pengambilan === 'pickup' && !$this->insert_notifikasi(array(
                'id_user' => (int)$id_user, 'id_pesanan' => $p->id_pesanan,
                'id_request' => $p->id_request, 'id_pembayaran' => NULL,
                'target_role' => 'customer', 'jenis_notifikasi' => 'pesanan_selesai',
                'judul_notifikasi' => 'Pesanan Custom Selesai',
                'pesan_notifikasi' => 'Pesanan '.$p->kode_pesanan.' telah selesai. Nota penjualan tersedia.',
                'status_baca' => 'belum_dibaca'))) throw new RuntimeException('Notifikasi gagal disimpan.');
            if (!$this->db->trans_status() || !$this->db->trans_commit()) throw new RuntimeException('Transaksi gagal.');
            $started = FALSE;
            return TRUE;
        } catch (Exception $e) {
            if ($started) $this->db->trans_rollback();
            return FALSE;
        } finally {
            $this->db->db_debug = $debug;
        }
    }

}