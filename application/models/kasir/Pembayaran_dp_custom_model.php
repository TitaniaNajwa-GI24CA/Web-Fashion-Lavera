<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_dp_custom_model extends CI_Model
{

    public function get_all()
    {
        return $this->db
            ->select('
                tbl_pembayaran.*,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.status_pesanan,

                tbl_request_custom.estimasi_harga,
                tbl_request_custom.uang_muka,
                tbl_request_custom.diskon_custom,
                tbl_request_custom.detail_custom,

                tbl_custom.kategori_custom,

                tbl_customer.id_customer,
                tbl_users.nama_user,
                tbl_users.no_telepon,

                tbl_request_custom.desain_1 AS gambar_desain,
                tbl_request_custom.desain_2,
                tbl_request_custom.desain_3,
                tbl_request_custom.estimasi_waktu
            ')
            ->from('tbl_pembayaran')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_pembayaran.id_pesanan', 'left')
            ->join('tbl_request_custom', 'tbl_request_custom.id_request = tbl_pembayaran.id_request')
            ->join('tbl_custom', 'tbl_custom.id_custom = tbl_request_custom.id_custom')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_request_custom.id_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->where('tbl_pembayaran.jenis_pembayaran', 'uang_muka_custom')
            ->order_by('tbl_pembayaran.id_pembayaran', 'DESC')
            ->get()
            ->result();
    }

    public function get_by_id($id_pembayaran)
    {
        return $this->db
            ->select('
                tbl_pembayaran.*,
                tbl_pesanan.kode_pesanan,
                tbl_request_custom.id_customer,
                tbl_request_custom.diskon_custom,
                tbl_request_custom.estimasi_harga,
                tbl_request_custom.uang_muka
            ')
            ->from('tbl_pembayaran')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_pembayaran.id_pesanan', 'left')
            ->join('tbl_request_custom', 'tbl_request_custom.id_request = tbl_pembayaran.id_request')
            ->where('tbl_pembayaran.jenis_pembayaran', 'uang_muka_custom')
            ->where('tbl_pembayaran.id_pembayaran', (int) $id_pembayaran)
            ->get()
            ->row();
    }

    public function update($id_pembayaran, $data)
    {
        return $this->db
            ->where('id_pembayaran', $id_pembayaran)
            ->update('tbl_pembayaran', $data);
    }

    public function update_pesanan($id_pesanan, $data)
    {
        return $this->db
            ->where('id_pesanan', $id_pesanan)
            ->update('tbl_pesanan', $data);
    }

    public function insert_pembayaran($data)
    {
        return $this->db->insert('tbl_pembayaran', $data);
    }

    public function cek_pelunasan($id_pesanan)
    {
        return $this->db
            ->where('id_pesanan', $id_pesanan)
            ->where('jenis_pembayaran', 'pelunasan_custom')
            ->get('tbl_pembayaran')
            ->row();
    }

    public function insert_notifikasi($data)
    {
        return $this->db->insert('tbl_notifikasi', $data);
    }

    public function get_invoice_dp($id_pembayaran)
    {
        return $this->db
            ->select('r.*, k.kategori_custom, u.nama_user, u.email,
                u.no_telepon, b.id_pembayaran, b.id_pesanan,
                b.kode_pembayaran, b.jumlah_bayar AS nominal_invoice_dp,
                b.status_pembayaran AS status_dp, b.metode_pembayaran,
                b.tanggal_invoice, b.tanggal_pembayaran, b.tanggal_verifikasi,
                ROUND(r.estimasi_harga * r.diskon_custom / 100, 2) AS potongan,
                r.estimasi_harga - ROUND(r.estimasi_harga * r.diskon_custom / 100, 2) AS total_setelah_diskon', FALSE)
            ->from('tbl_request_custom r')
            ->join('tbl_customer c', 'c.id_customer = r.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom')
            ->join('tbl_pembayaran b', 'b.id_request = r.id_request')
            ->where('b.id_pembayaran', (int) $id_pembayaran)
            ->where('b.jenis_pembayaran', 'uang_muka_custom')
            ->order_by('b.id_pembayaran', 'DESC')
            ->limit(1)
            ->get()
            ->row();
    }
    // Dipanggil dalam transaksi database milik Controller.
    public function lock_request($id_request)
    {
        return $this->db->query(
            'SELECT * FROM tbl_request_custom WHERE id_request = ? FOR UPDATE',
            array((int) $id_request)
        )->row();
    }

    public function lock_pembayaran_dp($id_pembayaran)
    {
        return $this->db->query(
            "SELECT * FROM tbl_pembayaran WHERE id_pembayaran = ?
             AND jenis_pembayaran = 'uang_muka_custom' FOR UPDATE",
            array((int) $id_pembayaran)
        )->row();
    }

    public function get_kasir_by_user($id_user)
    {
        return $this->db->get_where('tbl_kasir', array(
            'id_user' => (int) $id_user
        ))->row();
    }

    public function get_pesanan_by_request($id_request)
    {
        return $this->db->get_where('tbl_pesanan', array(
            'id_request' => (int) $id_request
        ))->row();
    }

    public function hitung_total_penawaran($request)
    {
        if (!$request || !is_numeric($request->estimasi_harga) ||
            $request->estimasi_harga <= 0 || $request->diskon_custom < 0 ||
            $request->diskon_custom > 99) {
            return FALSE;
        }

        $harga = (float) $request->estimasi_harga;
        $potongan = round($harga * $request->diskon_custom / 100, 2);
        return round($harga - $potongan, 2);
    }

    // Controller wajib mengunci request terlebih dahulu, lalu pembayaran.
    // Tidak melakukan commit sendiri agar notifikasi ikut atomik.
    public function buat_pesanan_dp($request, $pembayaran)
    {
        $total = $this->hitung_total_penawaran($request);

        if (!$total || !$pembayaran ||
            (int) $request->id_request !== (int) $pembayaran->id_request ||
            $request->status_request !== 'Disetujui' ||
            $pembayaran->jenis_pembayaran !== 'uang_muka_custom' ||
            $pembayaran->status_pembayaran !== 'menunggu_verifikasi' ||
            !empty($pembayaran->id_pesanan) ||
            !is_numeric($request->uang_muka) ||
            round((float) $request->uang_muka, 2) !== round((float) $pembayaran->jumlah_bayar, 2) ||
            $pembayaran->jumlah_bayar <= 0 || $pembayaran->jumlah_bayar >= $total ||
            $this->get_pesanan_by_request($request->id_request)) {
            return FALSE;
        }

        $data = array(
            'id_customer'        => (int) $request->id_customer,
            'id_request'         => (int) $request->id_request,
            'kode_pesanan'       => 'PSN-CUS-' . str_pad($request->id_request, 8, '0', STR_PAD_LEFT),
            'total_bayar'        => $total,
            'tipe_pesanan'       => 'custom',
            'status_pesanan'     => 'pending',
            'status_pelunasan'   => 'belum_lunas',
            'metode_pengambilan' => NULL,
            'alamat_pengiriman'  => NULL,
            'ekspedisi'          => NULL,
            'no_resi'            => NULL,
            'tanggal_pesanan'    => date('Y-m-d H:i:s'),
            'tanggal_selesai'    => NULL
        );

        if (!$this->db->insert('tbl_pesanan', $data)) {
            return FALSE;
        }

        return (int) $this->db->insert_id();
    }

    public function simpan_hasil_verifikasi($id_pembayaran, $data)
    {
        $ok = $this->db->where('id_pembayaran', (int) $id_pembayaran)
            ->where('jenis_pembayaran', 'uang_muka_custom')
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->update('tbl_pembayaran', $data);

        return $ok && $this->db->affected_rows() === 1;
    }

    public function update_status_request($id_request, $status)
    {
        return $this->db->where('id_request', (int) $id_request)
            ->update('tbl_request_custom', array('status_request' => $status));
    }

    public function get_user_customer($id_customer)
    {
        return $this->db->select('id_user')
            ->get_where('tbl_customer', array('id_customer' => (int) $id_customer))
            ->row();
    }

    public function get_admin_recipients()
    {
        return $this->db->distinct()->select('id_user')->get('tbl_admin')->result();
    }

    // Kwitansi DP terverifikasi; hak akses kasir diperiksa oleh controller.
    public function get_kwitansi_dp($id_pembayaran)
    {
        if ((int) $id_pembayaran <= 0) {
            return NULL;
        }

        return $this->db
            ->select('r.*, k.kategori_custom, u.nama_user, u.email,
                u.no_telepon, b.id_pembayaran, b.id_pesanan, b.id_kasir,
                b.kode_pembayaran, b.jenis_pembayaran, b.metode_pembayaran,
                b.jumlah_bayar, b.status_pembayaran,
                b.tanggal_invoice, b.tanggal_pembayaran, b.tanggal_verifikasi,
                p.kode_pesanan, p.total_bayar AS total_pesanan,
                p.status_pelunasan, uk.nama_user AS nama_kasir,
                ROUND(r.estimasi_harga * r.diskon_custom / 100, 2) AS potongan,
                GREATEST(0, p.total_bayar - b.jumlah_bayar) AS sisa_setelah_dp', FALSE)
            ->from('tbl_pembayaran b')
            ->join('tbl_request_custom r', 'r.id_request = b.id_request')
            ->join('tbl_customer c', 'c.id_customer = r.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom')
            ->join('tbl_pesanan p', 'p.id_pesanan = b.id_pesanan AND p.id_request = r.id_request AND p.id_customer = c.id_customer')
            ->join('tbl_kasir ks', 'ks.id_kasir = b.id_kasir', 'left')
            ->join('tbl_users uk', 'uk.id_user = ks.id_user', 'left')
            ->where('b.id_pembayaran', (int) $id_pembayaran)
            ->where('b.jenis_pembayaran', 'uang_muka_custom')
            ->where('b.status_pembayaran', 'berhasil')
            ->where('p.tipe_pesanan', 'custom')
            ->limit(1)
            ->get()
            ->row();
    }
}
