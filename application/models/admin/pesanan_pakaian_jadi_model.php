<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pesanan_pakaian_jadi_model extends CI_Model {

    private function query_pesanan()
    {
        // Satu baris per pesanan; ambil tagihan pakaian jadi terakhir.
        $this->db->select('p.*, u.nama_user, u.email, u.no_telepon,
            c.alamat, c.id_user, b.id_pembayaran, b.metode_pembayaran,
            b.status_pembayaran, b.bukti_pembayaran, b.tanggal_pembayaran,
            b.kode_pembayaran, b.jenis_pembayaran, b.jumlah_bayar,
            b.id_kasir, b.tanggal_verifikasi');
        $this->db->from('tbl_pesanan p');
        $this->db->join('tbl_customer c', 'c.id_customer = p.id_customer');
        $this->db->join('tbl_users u', 'u.id_user = c.id_user');
        $this->db->join('tbl_pembayaran b', "b.id_pembayaran = (SELECT MAX(bp.id_pembayaran) FROM tbl_pembayaran bp WHERE bp.id_pesanan = p.id_pesanan AND bp.jenis_pembayaran = 'pembayaran_pakaian_jadi')", 'left', false);
        $this->db->where('p.tipe_pesanan', 'pakaian_jadi');
    }

    public function get_all()
    {
        $this->query_pesanan();
        $rows = $this->db->order_by('p.id_pesanan', 'DESC')->get()->result();
        if (!$rows) {
            return [];
        }
        $ids = array_map(function ($row) { return $row->id_pesanan; }, $rows);
        $items = $this->query_items()->where_in('d.id_pesanan', $ids)
            ->order_by('d.id_detail_pesanan', 'ASC')->get()->result();
        $groups = [];
        foreach ($items as $item) {
            $groups[$item->id_pesanan][] = $item;
        }
        foreach ($rows as $row) {
            $this->lengkapi_produk($row, $groups[$row->id_pesanan] ?? []);
        }
        return $rows;
    }

    private function query_items()
    {
        return $this->db->select('d.*, j.nama_pakaian, j.ukuran, j.foto_1, j.foto_4')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi j', 'j.id_pakaian_jadi = d.id_pakaian_jadi', 'left');
    }

    public function get_items($id_pesanan)
    {
        return $this->query_items()
            ->join('tbl_pesanan p', 'p.id_pesanan = d.id_pesanan')
            ->where('p.tipe_pesanan', 'pakaian_jadi')
            ->where('d.id_pesanan', (int) $id_pesanan)
            ->order_by('d.id_detail_pesanan', 'ASC')->get()->result();
    }

    private function lengkapi_produk($row, $items)
    {
        $row->items = $items;
        $row->jumlah = 0;
        $row->subtotal = 0;
        $names = [];
        $sizes = [];
        foreach ($items as $item) {
            $row->jumlah += (int) $item->jumlah;
            $row->subtotal += (float) $item->subtotal;
            $names[] = $item->nama_pakaian ?? 'Produk tidak tersedia';
            $sizes[] = $item->ukuran ?? '-';
        }
        // Alias untuk kompatibilitas View lama. View baru memakai items.
        $row->nama_pakaian = implode(', ', $names);
        $row->ukuran = implode(', ', array_unique($sizes));
        $row->foto_1 = $items[0]->foto_1 ?? '';
        $row->foto_4 = $items[0]->foto_4 ?? '';
        $row->harga = $items[0]->harga ?? 0;
        return $row;
    }

    public function get_detail($id_pesanan)
    {
        $this->query_pesanan();
        $row = $this->db->where('p.id_pesanan', (int) $id_pesanan)->get()->row();
        return $row ? $this->lengkapi_produk($row, $this->get_items($id_pesanan)) : null;
    }

    public function update_status($id_pesanan, $data)
    {
        $row = $this->get_detail($id_pesanan);
        if (!$row || !isset($data['status_pesanan'])) {
            return false;
        }
        $next = $data['status_pesanan'];
        $pickup = $row->metode_pengambilan === 'pickup';
        $transisi = [
            'pending' => ['diproses', 'dibatalkan'],
            'diproses' => [$pickup ? 'siap_diambil' : 'dikirim'],
            'siap_diambil' => $pickup ? ['selesai'] : [],
            // Delivery hanya diselesaikan melalui konfirmasi customer.
            'dikirim' => []
        ];
        if (!in_array($next, $transisi[$row->status_pesanan] ?? [], true)) {
            return false;
        }
        if ($next === 'dibatalkan') {
            // Pembatalan tagihan yang sudah dikonfirmasi perlu alur tersendiri.
            if ($row->status_pelunasan !== 'belum_lunas' ||
                !in_array($row->status_pembayaran, [null, 'belum_bayar', 'ditolak'], true)) {
                return false;
            }
        } elseif ($row->status_pelunasan !== 'lunas' || $row->status_pembayaran !== 'berhasil') {
            return false;
        }
        $update = ['status_pesanan' => $next];
        if ($next === 'selesai') {
            if (!$pickup || $row->status_pesanan !== 'siap_diambil') {
                return false;
            }
            $this->db->set('tanggal_selesai', 'CURRENT_TIMESTAMP', false);
        }
        if ($next === 'dikirim' && isset($data['no_resi'])) {
            $update['no_resi'] = trim($data['no_resi']);
        }
        $ok = $this->db->where('id_pesanan', (int) $id_pesanan)
            ->where('tipe_pesanan', 'pakaian_jadi')
            ->where('status_pesanan', $row->status_pesanan)
            ->where('status_pelunasan', $row->status_pelunasan)
            ->where('metode_pengambilan', $row->metode_pengambilan)
            ->update('tbl_pesanan', $update);
        return $ok && $this->db->affected_rows() === 1;
    }
}
