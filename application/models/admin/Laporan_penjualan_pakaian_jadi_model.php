<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_penjualan_pakaian_jadi_model extends CI_Model
{
    private function query_pesanan($bulan = null, $tahun = null)
    {
        $this->db->from('tbl_pesanan p');
        $this->db->where('p.tipe_pesanan', 'pakaian_jadi');
        $this->db->where('p.status_pesanan', 'selesai');
        $this->db->where('p.status_pelunasan', 'lunas');
        $this->db->where("EXISTS (SELECT 1 FROM tbl_pembayaran b
            WHERE b.id_pesanan = p.id_pesanan
            AND b.jenis_pembayaran = 'pembayaran_pakaian_jadi'
            AND b.status_pembayaran = 'berhasil'
            AND b.jumlah_bayar >= p.total_bayar)", null, false);

        if (!empty($bulan)) {
            $this->db->where('MONTH(p.tanggal_selesai)', (int) $bulan);
        }

        if (!empty($tahun)) {
            $this->db->where('YEAR(p.tanggal_selesai)', (int) $tahun);
        }
    }

    public function get_laporan($bulan = null, $tahun = null)
    {
        $this->db->select('p.id_pesanan, p.kode_pesanan, p.total_bayar,
            p.tanggal_selesai, p.total_bayar AS jumlah_bayar,
            b.kode_pembayaran, b.tanggal_pembayaran, b.metode_pembayaran,
            u.nama_user');
        $this->query_pesanan($bulan, $tahun);
        $this->db->join('tbl_pembayaran b', "b.id_pembayaran = (
            SELECT MAX(b2.id_pembayaran) FROM tbl_pembayaran b2
            WHERE b2.id_pesanan = p.id_pesanan
            AND b2.jenis_pembayaran = 'pembayaran_pakaian_jadi'
            AND b2.status_pembayaran = 'berhasil'
            AND b2.jumlah_bayar >= p.total_bayar
        )", 'inner', false);
        $this->db->join('tbl_customer c', 'c.id_customer = p.id_customer', 'left');
        $this->db->join('tbl_users u', 'u.id_user = c.id_user', 'left');
        $this->db->order_by('p.tanggal_selesai', 'DESC');
        $this->db->order_by('p.id_pesanan', 'DESC');
        $laporan = $this->db->get()->result();

        if (empty($laporan)) {
            return $laporan;
        }

        $ids = array_map(function ($row) {
            return $row->id_pesanan;
        }, $laporan);

        $items = $this->db
            ->select('d.id_pesanan, d.jumlah, d.harga, d.subtotal, j.nama_pakaian, j.ukuran')
            ->from('tbl_detail_pesanan d')
            ->join('tbl_pakaian_jadi j', 'j.id_pakaian_jadi = d.id_pakaian_jadi', 'left')
            ->where_in('d.id_pesanan', $ids)
            ->order_by('d.id_detail_pesanan', 'ASC')
            ->get()->result();

        $kelompok = array();
        foreach ($items as $item) {
            $kelompok[$item->id_pesanan][] = $item;
        }

        foreach ($laporan as $row) {
            $row->items = isset($kelompok[$row->id_pesanan])
                ? $kelompok[$row->id_pesanan] : array();
            $nama = array();
            $ukuran = array();
            $row->jumlah = 0;

            foreach ($row->items as $item) {
                $nama[] = $item->nama_pakaian ?: 'Produk tidak tersedia';
                $ukuran[] = $item->ukuran ?: '-';
                $row->jumlah += (int) $item->jumlah;
            }

            $row->nama_pakaian = implode(', ', $nama);
            $row->ukuran = implode(', ', $ukuran);
        }

        return $laporan;
    }

    public function total_pendapatan($bulan = null, $tahun = null)
    {
        $this->db->select_sum('p.total_bayar', 'total');
        $this->query_pesanan($bulan, $tahun);
        $result = $this->db->get()->row();

        return $result->total ?? 0;
    }
}
