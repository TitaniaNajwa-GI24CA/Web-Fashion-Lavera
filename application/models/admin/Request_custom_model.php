<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_custom_model extends CI_Model
{
    private function query_request()
    {
        return $this->db
            ->select('
                tbl_request_custom.*,
                tbl_custom.kategori_custom,
                tbl_custom.gambar_referensi,
                tbl_users.nama_user,
                tbl_users.no_telepon,
                tbl_users.id_user,
                tbl_customer.id_customer,
                tbl_request_custom.desain_1 AS gambar_desain
            ')
            ->from('tbl_request_custom')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_request_custom.id_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->join('tbl_custom', 'tbl_custom.id_custom = tbl_request_custom.id_custom');
    }

    public function get_all()
    {
        return $this->query_request()
            ->select('(
                SELECT COUNT(*)
                FROM tbl_request_custom rc
                WHERE rc.id_customer = tbl_request_custom.id_customer
            ) AS total_request_customer', FALSE)
            ->select("(
                SELECT MIN(p.tanggal_invoice)
                FROM tbl_pembayaran p
                WHERE p.id_request = tbl_request_custom.id_request
                  AND p.jenis_pembayaran = 'uang_muka_custom'
            ) AS tanggal_validasi", FALSE)
            ->select("(
                SELECT p2.status_pembayaran
                FROM tbl_pembayaran p2
                WHERE p2.id_request = tbl_request_custom.id_request
                  AND p2.jenis_pembayaran = 'uang_muka_custom'
                ORDER BY p2.id_pembayaran DESC
                LIMIT 1
            ) AS status_dp", FALSE)
            ->order_by('tbl_request_custom.id_request', 'DESC')
            ->get()
            ->result();
    }

    public function get_by_id($id_request)
    {
        return $this->query_request()
            ->where('tbl_request_custom.id_request', (int) $id_request)
            ->get()
            ->row();
    }

    public function lock_request($id_request)
    {
        $query = $this->db->query(
            'SELECT * FROM tbl_request_custom WHERE id_request = ? FOR UPDATE',
            array((int) $id_request)
        );

        return $query ? $query->row() : NULL;
    }

    public function update($id_request, $data)
    {
        return $this->db
            ->where('id_request', (int) $id_request)
            ->update('tbl_request_custom', $data);
    }

    public function insert_notifikasi($data)
    {
        return $this->db->insert('tbl_notifikasi', $data);
    }

    public function insert_pembayaran($data)
    {
        return $this->db->insert('tbl_pembayaran', $data);
    }

    public function cek_pesanan_request($id_request)
    {
        return $this->db
            ->where('id_request', (int) $id_request)
            ->get('tbl_pesanan')
            ->row();
    }

    public function get_tagihan_dp($id_request)
    {
        return $this->db
            ->where('id_request', (int) $id_request)
            ->where('jenis_pembayaran', 'uang_muka_custom')
            ->order_by('id_pembayaran', 'DESC')
            ->limit(1)
            ->get('tbl_pembayaran')
            ->row();
    }

    // Wajib dipanggil di dalam transaksi database Controller.
    public function buat_tagihan_dp($id_request, $uang_muka)
    {
        if (!is_numeric($uang_muka)) {
            return FALSE;
        }

        $id_request = (int) $id_request;
        $uang_muka = round((float) $uang_muka, 2);

        if ($id_request <= 0 || $uang_muka <= 0 || $uang_muka > 9999999999.99) {
            return FALSE;
        }

        $request = $this->lock_request($id_request);

        if (!$request || $this->get_tagihan_dp($id_request) ||
            $this->cek_pesanan_request($id_request)) {
            return FALSE;
        }

        $data = array(
            'id_pesanan'          => NULL,
            'id_request'          => $id_request,
            'id_kasir'            => NULL,
            'kode_pembayaran'     => 'PAY-DP-' . str_pad($id_request, 8, '0', STR_PAD_LEFT),
            'jenis_pembayaran'    => 'uang_muka_custom',
            'metode_pembayaran'   => NULL,
            'jumlah_bayar'       => $uang_muka,
            'bukti_pembayaran'   => NULL,
            'status_pembayaran'  => 'belum_bayar',
            'tanggal_invoice'    => date('Y-m-d H:i:s'),
            'tanggal_pembayaran' => NULL,
            'tanggal_verifikasi' => NULL
        );

        if (!$this->insert_pembayaran($data)) {
            return FALSE;
        }

        return (int) $this->db->insert_id();
    }

    public function hitung_penawaran($estimasi_harga, $diskon_custom, $uang_muka)
    {
        if (!is_numeric($estimasi_harga) ||
            !is_numeric($diskon_custom) ||
            !is_numeric($uang_muka)) {
            return FALSE;
        }

        $estimasi_harga = round((float) $estimasi_harga, 2);
        $diskon_custom = (float) $diskon_custom;
        $uang_muka = round((float) $uang_muka, 2);

        if ($estimasi_harga <= 0 || $estimasi_harga > 9999999999.99 ||
            $diskon_custom < 0 || $diskon_custom >= 100 ||
            floor($diskon_custom) != $diskon_custom || $uang_muka <= 0) {
            return FALSE;
        }

        $potongan = round($estimasi_harga * $diskon_custom / 100, 2);
        $total_penawaran = round($estimasi_harga - $potongan, 2);

        if ($uang_muka >= $total_penawaran) {
            return FALSE;
        }

        return array(
            'estimasi_harga'  => $estimasi_harga,
            'diskon_custom'   => (int) $diskon_custom,
            'potongan'        => $potongan,
            'total_penawaran' => $total_penawaran,
            'uang_muka'       => $uang_muka,
            'sisa_pelunasan'  => round($total_penawaran - $uang_muka, 2)
        );
    }

    // Kompatibilitas sementara dengan Controller lama.
    public function insert_pesanan($data)
    {
        if (!$this->db->insert('tbl_pesanan', $data)) {
            return FALSE;
        }

        return (int) $this->db->insert_id();
    }

    public function get_pembayaran_dp($id_pesanan)
    {
        return $this->db
            ->where('id_pesanan', (int) $id_pesanan)
            ->where('jenis_pembayaran', 'uang_muka_custom')
            ->get('tbl_pembayaran')
            ->row();
    }
}
