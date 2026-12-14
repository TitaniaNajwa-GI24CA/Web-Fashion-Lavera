<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_custom_model extends CI_Model {

    public function get_customer($id_user)
    {
        return $this->db
            ->select('tbl_customer.*, tbl_users.nama_user, tbl_users.no_telepon, tbl_users.email')
            ->from('tbl_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->where('tbl_customer.id_user', $id_user)
            ->get()
            ->row();
    }

    public function get_customer_by_id($id_customer)
    {
        return $this->db
            ->select('tbl_customer.*, tbl_users.nama_user, tbl_users.no_telepon, tbl_users.email')
            ->from('tbl_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->where('tbl_customer.id_customer', $id_customer)
            ->get()
            ->row();
    }

    public function get_custom($id_custom)
    {
        return $this->db
            ->where('id_custom', $id_custom)
            ->get('tbl_custom')
            ->row();
    }

    public function insert_request($data)
    {
        $request = [
            'id_customer' => (int) $data['id_customer'],
            'id_custom' => (int) $data['id_custom'],
            'detail_custom' => trim($data['detail_custom']),
            'desain_1' => isset($data['desain_1']) ? $data['desain_1'] : NULL,
            'desain_2' => isset($data['desain_2']) ? $data['desain_2'] : NULL,
            'desain_3' => isset($data['desain_3']) ? $data['desain_3'] : NULL,
            'estimasi_harga' => NULL,
            'estimasi_waktu' => NULL,
            'diskon_custom' => 0,
            'uang_muka' => NULL,
            'status_request' => 'Pending'
        ];

        if (empty($request['desain_1']) || empty($request['detail_custom'])) {
            return FALSE;
        }

        if (!$this->db->insert('tbl_request_custom', $request)) {
            return FALSE;
        }

        return (int) $this->db->insert_id();
    }

    public function get_admin_recipients()
    {
        return $this->db
            ->select('tbl_users.id_user')
            ->where('tbl_users.role', 'admin')
            ->where('tbl_users.status_akun', 'aktif')
            ->get('tbl_users')
            ->result();
    }

    public function insert_notifikasi($data)
    {
        return $this->db->insert('tbl_notifikasi', $data);
    }
    // Riwayat pengajuan milik customer, termasuk sebelum pesanan terbentuk.
    public function get_riwayat_request($id_user)
    {
        return $this->query_riwayat_request($id_user)
            ->order_by('r.id_request', 'DESC')
            ->get()->result();
    }

    public function get_detail_request($id_request, $id_user)
    {
        return $this->query_riwayat_request($id_user)
            ->where('r.id_request', (int) $id_request)
            ->get()->row();
    }

    private function query_riwayat_request($id_user)
    {
        return $this->db
            ->select('r.*, k.kategori_custom, k.gambar_referensi,
                p.id_pesanan, b.id_pembayaran AS id_pembayaran_dp,
                b.status_pembayaran AS status_dp,
                b.jumlah_bayar AS nominal_invoice_dp,
                CASE WHEN r.estimasi_harga IS NULL THEN NULL
                    ELSE ROUND(r.estimasi_harga * (100 - r.diskon_custom) / 100, 2)
                END AS total_setelah_diskon,
                CASE WHEN r.estimasi_harga IS NULL OR r.uang_muka IS NULL THEN NULL
                    ELSE GREATEST(0, ROUND(r.estimasi_harga * (100 - r.diskon_custom) / 100, 2) - r.uang_muka)
                END AS estimasi_pelunasan', FALSE)
            ->from('tbl_request_custom r')
            ->join('tbl_customer c', 'c.id_customer = r.id_customer')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom', 'left')
            ->join('tbl_pesanan p', "p.id_pesanan = (SELECT MAX(p2.id_pesanan) FROM tbl_pesanan p2 WHERE p2.id_request = r.id_request AND p2.tipe_pesanan = 'custom')", 'left', FALSE)
            ->join('tbl_pembayaran b', "b.id_pembayaran = (SELECT MAX(b2.id_pembayaran) FROM tbl_pembayaran b2 WHERE b2.id_request = r.id_request AND b2.jenis_pembayaran = 'uang_muka_custom')", 'left', FALSE)
            ->where('c.id_user', (int) $id_user);
    }
}
