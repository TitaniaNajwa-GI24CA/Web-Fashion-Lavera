<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model {

    public function get_customer_by_user($id_user)
    {
        return $this->db
            ->where('tbl_customer.id_user', (int) $id_user)
            ->get('tbl_customer')
            ->row();
    }

    private function get_user_id($id_customer)
    {
        $customer = $this->db
            ->select('tbl_customer.id_user')
            ->where('tbl_customer.id_customer', (int) $id_customer)
            ->get('tbl_customer')
            ->row();

        return $customer ? (int) $customer->id_user : 0;
    }

    public function get_all_customer($id_customer)
    {
        $id_user = $this->get_user_id($id_customer);

        if (!$id_user) {
            return [];
        }

        return $this->db
            ->where('tbl_notifikasi.id_user', $id_user)
            ->where('tbl_notifikasi.target_role', 'customer')
            ->order_by('tbl_notifikasi.id_notifikasi', 'DESC')
            ->get('tbl_notifikasi')
            ->result();
    }

    public function get_detail_customer($id_notifikasi, $id_customer)
    {
        $id_user = $this->get_user_id($id_customer);

        if (!$id_user) {
            return NULL;
        }

        return $this->db
            ->select('
                tbl_notifikasi.*,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.tipe_pesanan,
                tbl_pembayaran.jenis_pembayaran,
                tbl_pembayaran.status_pembayaran
            ')
            ->from('tbl_notifikasi')
            ->join(
                'tbl_pesanan',
                'tbl_pesanan.id_pesanan = tbl_notifikasi.id_pesanan',
                'left'
            )
            ->join(
                'tbl_pembayaran',
                'tbl_pembayaran.id_pembayaran = tbl_notifikasi.id_pembayaran',
                'left'
            )
            ->where('tbl_notifikasi.id_notifikasi', (int) $id_notifikasi)
            ->where('tbl_notifikasi.id_user', $id_user)
            ->where('tbl_notifikasi.target_role', 'customer')
            ->get()
            ->row();
    }

    public function mark_as_read($id_notifikasi, $id_customer)
    {
        $id_user = $this->get_user_id($id_customer);

        if (!$id_user) {
            return FALSE;
        }

        return $this->db
            ->where('id_notifikasi', (int) $id_notifikasi)
            ->where('id_user', $id_user)
            ->where('target_role', 'customer')
            ->update('tbl_notifikasi', [
                'status_baca' => 'dibaca'
            ]);
    }

    public function get_pesanan_by_request($id_request, $id_customer)
    {
        return $this->db
            ->select('tbl_pesanan.id_pesanan')
            ->from('tbl_pesanan')
            ->join(
                'tbl_request_custom',
                'tbl_request_custom.id_request = tbl_pesanan.id_request'
            )
            ->join(
                'tbl_pembayaran',
                'tbl_pembayaran.id_pesanan = tbl_pesanan.id_pesanan'
            )
            ->where('tbl_pesanan.id_request', (int) $id_request)
            ->where('tbl_pesanan.id_customer', (int) $id_customer)
            ->where('tbl_request_custom.id_customer', (int) $id_customer)
            ->where_in('tbl_request_custom.status_request', ['Disetujui', 'Uang Muka Terverifikasi'])
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->where('tbl_pembayaran.jenis_pembayaran', 'uang_muka_custom')
            ->where('tbl_pembayaran.status_pembayaran', 'berhasil')
            ->get()
            ->row();
    }

    // Notifikasi dashboard: akses dibatasi pada akun staff yang sedang login.
    private function scope_staff($id_user, $role)
    {
        return in_array($role, ['admin', 'kasir'], TRUE)
            && $this->session->userdata('login') == TRUE
            && $this->session->userdata('role') === $role
            && (int) $id_user > 0
            && (int) $id_user === (int) $this->session->userdata('id_user');
    }

    public function get_all_staff($id_user, $role)
    {
        if (!$this->scope_staff($id_user, $role)) {
            return [];
        }

        // Tanpa limit lima data: daftar lengkap akan ditampilkan dalam scroll.
        return $this->db
            ->where('id_user', (int) $id_user)
            ->where('target_role', $role)
            ->order_by('created_at', 'DESC')
            ->order_by('id_notifikasi', 'DESC')
            ->get('tbl_notifikasi')
            ->result();
    }

    public function count_unread_staff($id_user, $role)
    {
        if (!$this->scope_staff($id_user, $role)) {
            return 0;
        }

        return $this->db
            ->where('id_user', (int) $id_user)
            ->where('target_role', $role)
            ->where('status_baca', 'belum_dibaca')
            ->count_all_results('tbl_notifikasi');
    }

    public function get_detail_staff($id_notifikasi, $id_user, $role)
    {
        if (!$this->scope_staff($id_user, $role) || (int) $id_notifikasi < 1) {
            return NULL;
        }

        return $this->db
            ->select('n.*, b.jenis_pembayaran, b.status_pembayaran,
                COALESCE(n.id_pesanan, b.id_pesanan) AS referensi_pesanan,
                COALESCE(n.id_request, b.id_request) AS referensi_request,
                p.tipe_pesanan, p.kode_pesanan', FALSE)
            ->from('tbl_notifikasi n')
            ->join('tbl_pembayaran b', 'b.id_pembayaran = n.id_pembayaran', 'left')
            ->join('tbl_pesanan p', 'p.id_pesanan = COALESCE(n.id_pesanan, b.id_pesanan)', 'left', FALSE)
            ->where('n.id_notifikasi', (int) $id_notifikasi)
            ->where('n.id_user', (int) $id_user)
            ->where('n.target_role', $role)
            ->get()
            ->row();
    }

    public function mark_staff_as_read($id_notifikasi, $id_user, $role)
    {
        if (!$this->scope_staff($id_user, $role) || (int) $id_notifikasi < 1) {
            return FALSE;
        }

        return $this->db
            ->where('id_notifikasi', (int) $id_notifikasi)
            ->where('id_user', (int) $id_user)
            ->where('target_role', $role)
            ->update('tbl_notifikasi', ['status_baca' => 'dibaca']);
    }
}
