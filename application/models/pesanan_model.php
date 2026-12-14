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
                  AND p.metode_pengambilan = 'delivery'
                  AND p.status_pesanan = 'dikirim'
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

    public function get_detail_custom($id_pesanan, $id_user)
    {
        return $this->db
            ->select('
                tbl_pesanan.*,
                tbl_request_custom.detail_custom,
                tbl_request_custom.estimasi_harga,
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

                pelunasan.id_pembayaran AS id_pembayaran_pelunasan,
                pelunasan.kode_pembayaran AS kode_pelunasan,
                pelunasan.status_pembayaran AS status_pelunasan,
                pelunasan.metode_pembayaran AS metode_pelunasan,
                pelunasan.jumlah_bayar AS jumlah_pelunasan,
                pelunasan.bukti_pembayaran AS bukti_pelunasan
            ')
            ->from('tbl_pesanan')

            ->join(
                'tbl_request_custom',
                'tbl_request_custom.id_request = tbl_pesanan.id_request',
                'left'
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
                AND dp.jenis_pembayaran = 'uang_muka_custom'",
                'left'
            )

            ->join(
                'tbl_pembayaran pelunasan',
                "pelunasan.id_pesanan = tbl_pesanan.id_pesanan
                AND pelunasan.jenis_pembayaran = 'pelunasan_custom'",
                'left'
            )

            ->where('tbl_pesanan.id_pesanan', $id_pesanan)
            ->where('tbl_customer.id_user', $id_user)
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->get()
            ->row();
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
            ->where('tbl_customer.id_user', $id_user)
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->get()
            ->row();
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
}