<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class produk_pakaian_jadi_model extends CI_Model {

    public function get_produk_group()
    {
        $this->db->select('
            MIN(id_pakaian_jadi) as id_pakaian_jadi,
            nama_pakaian,
            MIN(detail_model) as detail_model,
            MIN(detail_bahan) as detail_bahan,
            MIN(harga) as harga,
            MIN(diskon_produk) as diskon_produk,
            MIN(foto_1) as foto_1,
            MIN(foto_2) as foto_2,
            MIN(foto_3) as foto_3,
            MIN(foto_4) as foto_4,
            MIN(status_produk) as status_produk
        ');

        $this->db->from('tbl_pakaian_jadi');
        $this->db->where('status_produk', 'Aktif');
        $this->db->group_by('nama_pakaian');
        $this->db->order_by('MIN(id_pakaian_jadi)', 'DESC');

        return $this->db->get()->result();
    }

    public function get_all()
    {
        return $this->db
            ->order_by('id_pakaian_jadi', 'DESC')
            ->get('tbl_pakaian_jadi')
            ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tbl_pakaian_jadi', $data);
    }

    public function get_ukuran_stok_by_produk($nama_pakaian)
    {
        return $this->db
            ->select('id_pakaian_jadi, ukuran, stok')
            ->where('nama_pakaian', $nama_pakaian)
            ->where('status_produk', 'Aktif')
            ->order_by("FIELD(ukuran, 'S','M','L','XL')")
            ->get('tbl_pakaian_jadi')
            ->result();
    }

    public function delete($id_pakaian_jadi)
    {
        return $this->db
            ->where('id_pakaian_jadi', $id_pakaian_jadi)
            ->delete('tbl_pakaian_jadi');
    }

    public function get_by_id($id_pakaian_jadi)
    {
        return $this->db
            ->where('id_pakaian_jadi', $id_pakaian_jadi)
            ->get('tbl_pakaian_jadi')
            ->row();
    }

    public function update($id_pakaian_jadi, $data)
    {
        return $this->db
            ->where('id_pakaian_jadi', $id_pakaian_jadi)
            ->update('tbl_pakaian_jadi', $data);
    }

    // Batas stok dihitung per varian ukuran, bukan per nama pakaian.
    const BATAS_STOK_MINIMUM = 5;

    public function get_status_stok($stok)
    {
        $stok = (int) $stok;
        if ($stok <= 0) return 'habis';
        if ($stok <= self::BATAS_STOK_MINIMUM) return 'menipis';
        return 'aman';
    }

    // Gunakan daftar produk yang sama untuk tabel dan ringkasan.
    public function get_produk_monitoring_stok()
    {
        $produk = $this->get_all();
        foreach ($produk as $p) {
            $p->status_stok = $this->get_status_stok($p->stok);
        }
        return $produk;
    }

    public function get_ringkasan_stok($produk = NULL)
    {
        if ($produk === NULL) $produk = $this->get_produk_monitoring_stok();
        $ringkasan = array(
            'total_produk' => 0, 'total_varian' => 0, 'total_stok' => 0,
            'stok_aman' => 0, 'stok_menipis' => 0, 'stok_habis' => 0,
            'total_nonaktif' => 0, 'batas_stok' => self::BATAS_STOK_MINIMUM
        );
        $nama = array();
        foreach ($produk as $p) {
            if ($p->status_produk !== 'Aktif') {
                $ringkasan['total_nonaktif']++;
                continue;
            }
            $nama[strtolower(trim($p->nama_pakaian))] = TRUE;
            $ringkasan['total_varian']++;
            $ringkasan['total_stok'] += max(0, (int) $p->stok);
            $ringkasan['stok_' . $this->get_status_stok($p->stok)]++;
        }
        $ringkasan['total_produk'] = count($nama);
        return $ringkasan;
    }
}
