<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pembayaran_pakaian_jadi_model extends CI_Model {
    // Satu baris untuk setiap tagihan, tanpa duplikasi detail produk.
    public function get_all()
    {
        $rows = $this->db
            ->select('p.*, o.kode_pesanan, o.total_bayar,
                o.status_pesanan, o.status_pelunasan, o.tipe_pesanan,
                u.nama_user, u.no_telepon, c.id_customer')
            ->from('tbl_pembayaran p')
            ->join('tbl_pesanan o', 'o.id_pesanan = p.id_pesanan')
            ->join('tbl_customer c', 'c.id_customer = o.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->where('o.tipe_pesanan', 'pakaian_jadi')
            ->where('p.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where_in('p.status_pembayaran', [
                'menunggu_verifikasi', 'berhasil', 'ditolak'
            ])
            ->order_by('p.id_pembayaran', 'DESC')
            ->get()
            ->result();

        if (empty($rows)) {
            return $rows;
        }

        $ids = array_unique(array_column($rows, 'id_pesanan'));
        $details = $this->db
            ->select('d.*, b.nama_pakaian, b.ukuran, b.foto_1')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi b', 'b.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where_in('d.id_pesanan', $ids)
            ->order_by('d.id_detail_pesanan', 'ASC')
            ->get()
            ->result();

        $grouped = [];
        foreach ($details as $detail) {
            $grouped[$detail->id_pesanan][] = $detail;
        }

        foreach ($rows as $row) {
            $row->items = isset($grouped[$row->id_pesanan])
                ? $grouped[$row->id_pesanan] : [];
            $row->nama_pakaian = implode(', ', array_column($row->items, 'nama_pakaian'));
            $row->ukuran = implode(', ', array_unique(array_column($row->items, 'ukuran')));
            $row->jumlah = array_sum(array_column($row->items, 'jumlah'));
            $row->foto_1 = isset($row->items[0]) ? $row->items[0]->foto_1 : NULL;
        }

        return $rows;
    }

    // Tagihan tunai yang sudah diajukan customer, bukan pesanan tanpa tagihan.
    public function get_pesanan_belum_cash()
    {
        return $this->db
            ->select('p.id_pembayaran, o.id_pesanan, o.kode_pesanan,
                o.total_bayar, p.jumlah_bayar, u.nama_user')
            ->from('tbl_pembayaran p')
            ->join('tbl_pesanan o', 'o.id_pesanan = p.id_pesanan')
            ->join('tbl_customer c', 'c.id_customer = o.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->where('o.tipe_pesanan', 'pakaian_jadi')
            ->where('o.status_pelunasan', 'belum_lunas')
            ->where('p.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where('p.metode_pembayaran', 'cash')
            ->where('p.status_pembayaran', 'menunggu_verifikasi')
            ->order_by('p.id_pembayaran', 'DESC')
            ->get()
            ->result();
    }

    public function get_items($id_pesanan)
    {
        return $this->db
            ->select('d.*, b.nama_pakaian, b.ukuran, b.foto_1')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi b', 'b.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where('d.id_pesanan', $id_pesanan)
            ->order_by('d.id_detail_pesanan', 'ASC')
            ->get()
            ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tbl_pembayaran', $data);
    }

    public function get_by_id($id_pembayaran)
    {
        return $this->db
            ->select('
                tbl_pembayaran.*,
                tbl_pesanan.id_customer,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.status_pesanan,
                tbl_pesanan.status_pelunasan,
                tbl_customer.id_user AS id_user_customer
            ')
            ->from('tbl_pembayaran')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_pembayaran.id_pesanan')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer')
            ->where('tbl_pesanan.tipe_pesanan', 'pakaian_jadi')
            ->where('tbl_pembayaran.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where('tbl_pembayaran.id_pembayaran', $id_pembayaran)
            ->get()
            ->row();
    }

    public function update($id_pembayaran, $data)
    {
        return $this->db
            ->where('id_pembayaran', $id_pembayaran)
            ->where('jenis_pembayaran', 'pembayaran_pakaian_jadi')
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

    public function get_kwitansi($id_pembayaran)
    {
        $kwitansi = $this->db
            ->select('
                tbl_pembayaran.*,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.tanggal_pesanan,
                tbl_pesanan.total_bayar,

                tbl_detail_pesanan.jumlah,
                tbl_detail_pesanan.harga,
                tbl_detail_pesanan.subtotal,

                tbl_pakaian_jadi.nama_pakaian,
                tbl_pakaian_jadi.ukuran,

                tbl_users.nama_user,
                tbl_users.no_telepon,
                tbl_customer.alamat
            ')
            ->from('tbl_pembayaran')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_pembayaran.id_pesanan', 'left')
            ->join('tbl_detail_pesanan', 'tbl_detail_pesanan.id_pesanan = tbl_pesanan.id_pesanan', 'left')
            ->join('tbl_pakaian_jadi', 'tbl_pakaian_jadi.id_pakaian_jadi = tbl_detail_pesanan.id_pakaian_jadi', 'left')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer', 'left')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user', 'left')
            ->where('tbl_pembayaran.id_pembayaran', $id_pembayaran)
            ->where('tbl_pesanan.tipe_pesanan', 'pakaian_jadi')
            ->where('tbl_pembayaran.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where('tbl_pembayaran.status_pembayaran', 'berhasil')
            ->get()
            ->row();

        if ($kwitansi) {
            $kwitansi->items = $this->get_items($kwitansi->id_pesanan);
        }

        return $kwitansi;
    }
    // Invoice yang sama dengan customer, diakses oleh kasir berdasarkan ID tagihan.
    public function get_invoice($id_pembayaran)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'kasir') {
            return NULL;
        }

        $invoice = $this->db
            ->select('o.*, u.nama_user, u.no_telepon, c.alamat,
                p.id_pembayaran, p.kode_pembayaran, p.jenis_pembayaran,
                p.metode_pembayaran, p.jumlah_bayar, p.bukti_pembayaran,
                p.status_pembayaran, p.tanggal_invoice,
                p.tanggal_pembayaran, p.tanggal_verifikasi, p.id_kasir')
            ->from('tbl_pembayaran p')
            ->join('tbl_pesanan o', 'o.id_pesanan = p.id_pesanan')
            ->join('tbl_customer c', 'c.id_customer = o.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->where('p.id_pembayaran', $id_pembayaran)
            ->where('p.jenis_pembayaran', 'pembayaran_pakaian_jadi')
            ->where('o.tipe_pesanan', 'pakaian_jadi')
            ->get()->row();

        if (!$invoice) {
            return NULL;
        }

        $invoice->no_invoice = sprintf('INV-RTW-%06d', $invoice->id_pembayaran);
        $invoice->items = $this->get_items($invoice->id_pesanan);
        return $invoice;
    }
}
