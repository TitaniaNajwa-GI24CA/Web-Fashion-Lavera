<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model {

    public function get_customer_by_user($id_user)
    {
        return $this->db
            ->where('id_user', $id_user)
            ->get('tbl_customer')
            ->row();
    }

    // Mempertahankan parameter id_customer agar controller lama tetap kompatibel.
    private function get_user_id($id_customer)
    {
        $customer = $this->db
            ->select('id_user')
            ->where('id_customer', (int) $id_customer)
            ->get('tbl_customer')
            ->row();

        return $customer ? (int) $customer->id_user : 0;
    }

    public function get_all_customer($id_customer)
    {
        return $this->db
            ->where('id_user', $this->get_user_id($id_customer))
            ->where('target_role', 'customer')
            ->order_by('id_notifikasi', 'DESC')
            ->get('tbl_notifikasi')
            ->result();
    }

    public function get_detail_customer($id_notifikasi, $id_customer)
    {
        return $this->db
            ->select('
                tbl_notifikasi.*,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.tipe_pesanan,
                tbl_pembayaran.jenis_pembayaran,
                tbl_pembayaran.status_pembayaran
            ')
            ->from('tbl_notifikasi')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_notifikasi.id_pesanan', 'left')
            ->join('tbl_pembayaran', 'tbl_pembayaran.id_pembayaran = tbl_notifikasi.id_pembayaran', 'left')
            ->where('tbl_notifikasi.id_notifikasi', $id_notifikasi)
            ->where('tbl_notifikasi.id_user', $this->get_user_id($id_customer))
            ->where('tbl_notifikasi.target_role', 'customer')
            ->get()
            ->row();
    }

    public function mark_as_read($id_notifikasi, $id_customer)
    {
        return $this->db
            ->where('id_notifikasi', $id_notifikasi)
            ->where('id_user', $this->get_user_id($id_customer))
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
            ->where('tbl_pesanan.id_request', $id_request)
            ->where('tbl_pesanan.id_customer', $id_customer)
            ->where('tbl_request_custom.id_customer', $id_customer)
            ->where('tbl_request_custom.status_request', 'Disetujui')
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->where('tbl_pembayaran.jenis_pembayaran', 'uang_muka_custom')
            ->get()
            ->row();
    }
    
}
