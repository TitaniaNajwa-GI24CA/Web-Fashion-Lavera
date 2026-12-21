<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_penjualan_custom_model extends CI_Model
{
    private function boleh_akses()
    {
        return $this->session->userdata('login') == TRUE &&
            $this->session->userdata('role') === 'admin' &&
            (int) $this->session->userdata('id_user') > 0;
    }

    public function get_laporan($bulan = null, $tahun = null)
    {
        if (!$this->boleh_akses()) return array();
        if ($bulan !== null && $bulan !== '' &&
            (!is_scalar($bulan) || !ctype_digit((string) $bulan) || (int) $bulan < 1 || (int) $bulan > 12)) return array();
        if ($tahun !== null && $tahun !== '' &&
            (!is_scalar($tahun) || !ctype_digit((string) $tahun) || (int) $tahun < 1000 || (int) $tahun > 9999)) return array();

        $this->db->select('p.id_pesanan, c.id_user')
            ->from('tbl_pesanan p')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->where('p.tipe_pesanan', 'custom')
            ->where('p.status_pesanan', 'selesai')
            ->where('p.status_pelunasan', 'lunas')
            ->where('p.tanggal_selesai IS NOT NULL', null, false);
        if ($bulan !== null && $bulan !== '') $this->db->where('MONTH(p.tanggal_selesai)', (int) $bulan);
        if ($tahun !== null && $tahun !== '') $this->db->where('YEAR(p.tanggal_selesai)', (int) $tahun);
        $pesanan = $this->db->order_by('p.tanggal_selesai', 'DESC')
            ->order_by('p.id_pesanan', 'DESC')->get()->result();

        // Sumber dan validasi identik dengan nota penjualan Customer/Admin.
        $this->load->model('pesanan_model', 'laporan_custom_sumber');
        $laporan = array();
        foreach ($pesanan as $p) {
            $nota = $this->laporan_custom_sumber->get_nota_custom((int) $p->id_pesanan, (int) $p->id_user);
            if (!$nota) continue;
            // Pertahankan nama field yang dipakai view laporan lama.
            $nota->kode_pembayaran = $nota->kode_pelunasan;
            $nota->tanggal_pembayaran = $nota->tanggal_pelunasan;
            $nota->metode_pembayaran = $nota->metode_pelunasan;
            $nota->jumlah_bayar = $nota->jumlah_pelunasan;
            $nota->total_penjualan = $nota->total_pesanan;
            $laporan[] = $nota;
        }
        return $laporan;
    }

    public function ringkasan($laporan)
    {
        $hasil = array('jumlah_transaksi' => 0, 'total_harga_awal' => 0,
            'total_diskon' => 0, 'total_dp' => 0, 'total_pelunasan' => 0,
            'total_pendapatan' => 0);
        foreach ($laporan as $row) {
            $hasil['jumlah_transaksi']++;
            $hasil['total_harga_awal'] += (float) $row->estimasi_harga;
            $hasil['total_diskon'] += (float) $row->potongan;
            $hasil['total_dp'] += (float) $row->jumlah_dp;
            $hasil['total_pelunasan'] += (float) $row->jumlah_pelunasan;
            $hasil['total_pendapatan'] += (float) $row->total_penjualan;
        }
        foreach ($hasil as $key => $nilai) {
            if ($key !== 'jumlah_transaksi') $hasil[$key] = round($nilai, 2);
        }
        return $hasil;
    }

    public function total_pendapatan($bulan = null, $tahun = null)
    {
        $hasil = $this->ringkasan($this->get_laporan($bulan, $tahun));
        return $hasil['total_pendapatan'];
    }
}
