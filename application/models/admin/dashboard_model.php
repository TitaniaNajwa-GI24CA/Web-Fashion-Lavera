<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dashboard_model extends CI_Model {

    public function total_pesanan()
    {
        return $this->db->count_all('tbl_pesanan');
    }

    public function total_request_custom()
    {
        return $this->db->count_all('tbl_request_custom');
    }

    public function total_pendapatan()
    {
        $this->db->select_sum('jumlah_bayar');
        $this->db->where_in('jenis_pembayaran', ['pembayaran_pakaian_jadi', 'pelunasan_custom']);
        $this->db->where('status_pembayaran', 'berhasil');
        $result = $this->db->get('tbl_pembayaran')->row();

        return $result->jumlah_bayar ?? 0;
    }

    public function pesanan_terbaru()
    {
        $this->db->select('tbl_pesanan.*, tbl_users.nama_user');
        $this->db->from('tbl_pesanan');
        $this->db->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer');
        $this->db->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user');
        $this->db->order_by('tbl_pesanan.tanggal_pesanan', 'DESC');
        $this->db->limit(5);

        return $this->db->get()->result();
    }

    public function grafik_penjualan()
    {
        $this->db->select("DATE(tanggal_pembayaran) as tanggal, SUM(jumlah_bayar) as total");
        $this->db->from('tbl_pembayaran');
        $this->db->where_in('jenis_pembayaran', ['pembayaran_pakaian_jadi', 'pelunasan_custom']);
        $this->db->where('status_pembayaran', 'berhasil');
        $this->db->group_by('DATE(tanggal_pembayaran)');
        $this->db->order_by('tanggal', 'ASC');
        $this->db->limit(7);

        return $this->db->get()->result();
    }

    // Notifikasi terbaru milik admin yang sedang login.
    public function get_notifikasi_admin($id_user = null)
    {
        if ($id_user === null) {
            $id_user = $this->session->userdata('id_user');
        }

        if (!$id_user || $this->session->userdata('role') !== 'admin') {
            return [];
        }

        if ((int) $id_user !== (int) $this->session->userdata('id_user')) {
            return [];
        }

        return $this->db
            ->where('id_user', (int) $id_user)
            ->where('target_role', 'admin')
            ->order_by('created_at', 'DESC')
            ->order_by('id_notifikasi', 'DESC')
            ->limit(5)
            ->get('tbl_notifikasi')
            ->result();
    }

    // Jumlah seluruh notifikasi yang belum dibaca.
    public function jumlah_notifikasi_baru()
    {
        $id_user = $this->session->userdata('id_user');

        if (!$id_user || $this->session->userdata('role') !== 'admin') {
            return 0;
        }

        return $this->db
            ->where('id_user', (int) $id_user)
            ->where('target_role', 'admin')
            ->where('status_baca', 'belum_dibaca')
            ->count_all_results('tbl_notifikasi');
    }

    public function get_admin_profile($id_user)
    {
        $this->db->select('tbl_users.*, tbl_admin.foto_profil');
        $this->db->from('tbl_users');
        $this->db->join('tbl_admin', 'tbl_admin.id_user = tbl_users.id_user', 'left');
        $this->db->where('tbl_users.id_user', $id_user);

        return $this->db->get()->row();
    }

    public function get_produk_pakaian_jadi()
    {
        return $this->db
            ->order_by('created_at', 'DESC')
            ->get('tbl_pakaian_jadi')
            ->result();
    }
}
