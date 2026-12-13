<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart_model extends CI_Model {

    public function get_customer_by_user($id_user)
    {
        return $this->db
            ->where('id_user', $id_user)
            ->get('tbl_customer')
            ->row();
    }

    public function get_keranjang($id_customer)
    {
        return $this->db
            ->where('id_customer', $id_customer)
            ->get('tbl_keranjang')
            ->row();
    }

    public function get_or_create_keranjang($id_customer)
    {
        $keranjang = $this->get_keranjang($id_customer);

        if($keranjang){
            return $keranjang->id_keranjang;
        }

        $hasil = $this->db->query(
            'INSERT INTO tbl_keranjang
            (id_customer, created_at, update_at)
            VALUES (?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
            id_keranjang = LAST_INSERT_ID(id_keranjang)',
            [$id_customer]
        );

        if(!$hasil){
            return false;
        }

        return $this->db->insert_id();
    }

    public function update_waktu_keranjang($id_keranjang)
    {
        return $this->db
            ->where('id_keranjang', $id_keranjang)
            ->update('tbl_keranjang', [
                'update_at' => date('Y-m-d H:i:s')
            ]);
    }

    public function get_produk($id_pakaian_jadi)
    {
        return $this->db
            ->where('id_pakaian_jadi', $id_pakaian_jadi)
            ->get('tbl_pakaian_jadi')
            ->row();
    }

    public function cek_produk($id_customer, $id_pakaian_jadi)
    {
        return $this->db
            ->select('
                tbl_detail_keranjang.*,
                tbl_keranjang.id_customer
            ')
            ->from('tbl_detail_keranjang')
            ->join(
                'tbl_keranjang',
                'tbl_keranjang.id_keranjang =
                 tbl_detail_keranjang.id_keranjang'
            )
            ->where('tbl_keranjang.id_customer', $id_customer)
            ->where(
                'tbl_detail_keranjang.id_pakaian_jadi',
                $id_pakaian_jadi
            )
            ->get()
            ->row();
    }

    public function insert_cart($data)
    {
        $produk = $this->get_produk(
            $data['id_pakaian_jadi']
        );

        $jumlah = (int) $data['jumlah'];

        if(!$produk || $jumlah < 1 || $jumlah > $produk->stok){
            return false;
        }

        $this->db->trans_begin();

        $id_keranjang = $this->get_or_create_keranjang(
            $data['id_customer']
        );

        if(!$id_keranjang){
            $this->db->trans_rollback();
            return false;
        }

        $this->db->insert('tbl_detail_keranjang', [
            'id_keranjang'    => $id_keranjang,
            'id_pakaian_jadi' => $data['id_pakaian_jadi'],
            'jumlah'          => $jumlah
        ]);

        $this->update_waktu_keranjang($id_keranjang);

        if($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();

        return true;
    }

    public function tambah_jumlah(
        $id_detail_keranjang,
        $id_customer
    )
    {
        $cart = $this->get_cart_by_id(
            $id_detail_keranjang,
            $id_customer
        );

        if(!$cart){
            return false;
        }

        return $this->update_jumlah(
            $id_detail_keranjang,
            $id_customer,
            $cart->jumlah + 1
        );
    }

    public function get_cart($id_customer)
    {
        return $this->db
            ->select('
                tbl_detail_keranjang.*,
                tbl_keranjang.id_customer,
                tbl_keranjang.created_at,
                tbl_keranjang.update_at,
                tbl_pakaian_jadi.nama_pakaian,
                tbl_pakaian_jadi.ukuran,
                tbl_pakaian_jadi.harga,
                tbl_pakaian_jadi.diskon_produk,
                tbl_pakaian_jadi.stok,
                tbl_pakaian_jadi.foto_4
            ')
            ->from('tbl_detail_keranjang')
            ->join(
                'tbl_keranjang',
                'tbl_keranjang.id_keranjang =
                 tbl_detail_keranjang.id_keranjang'
            )
            ->join(
                'tbl_pakaian_jadi',
                'tbl_pakaian_jadi.id_pakaian_jadi =
                 tbl_detail_keranjang.id_pakaian_jadi'
            )
            ->where('tbl_keranjang.id_customer', $id_customer)
            ->order_by(
                'tbl_detail_keranjang.id_detail_keranjang',
                'DESC'
            )
            ->get()
            ->result();
    }

    public function update_jumlah(
        $id_detail_keranjang,
        $id_customer,
        $jumlah
    )
    {
        $cart = $this->get_cart_by_id(
            $id_detail_keranjang,
            $id_customer
        );

        if(!$cart){
            return false;
        }

        $jumlah = (int) $jumlah;

        if($jumlah < 1 || $jumlah > $cart->stok){
            return false;
        }

        $this->db->trans_start();

        $this->db
            ->where(
                'id_detail_keranjang',
                $id_detail_keranjang
            )
            ->where('id_keranjang', $cart->id_keranjang)
            ->update('tbl_detail_keranjang', [
                'jumlah' => $jumlah
            ]);

        $this->update_waktu_keranjang(
            $cart->id_keranjang
        );

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function delete_cart(
        $id_detail_keranjang,
        $id_customer
    )
    {
        $cart = $this->get_cart_by_id(
            $id_detail_keranjang,
            $id_customer
        );

        if(!$cart){
            return false;
        }

        $this->db->trans_start();

        $this->db
            ->where(
                'id_detail_keranjang',
                $id_detail_keranjang
            )
            ->where('id_keranjang', $cart->id_keranjang)
            ->delete('tbl_detail_keranjang');

        $this->update_waktu_keranjang(
            $cart->id_keranjang
        );

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function clear_cart($id_customer)
    {
        $keranjang = $this->get_keranjang($id_customer);

        if(!$keranjang){
            return true;
        }

        $this->db->trans_start();

        $this->db
            ->where(
                'id_keranjang',
                $keranjang->id_keranjang
            )
            ->delete('tbl_detail_keranjang');

        $this->update_waktu_keranjang(
            $keranjang->id_keranjang
        );

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function get_cart_by_id(
        $id_detail_keranjang,
        $id_customer
    )
    {
        return $this->db
            ->select('
                tbl_detail_keranjang.*,
                tbl_keranjang.id_customer,
                tbl_pakaian_jadi.stok
            ')
            ->from('tbl_detail_keranjang')
            ->join(
                'tbl_keranjang',
                'tbl_keranjang.id_keranjang =
                 tbl_detail_keranjang.id_keranjang'
            )
            ->join(
                'tbl_pakaian_jadi',
                'tbl_pakaian_jadi.id_pakaian_jadi =
                 tbl_detail_keranjang.id_pakaian_jadi'
            )
            ->where(
                'tbl_detail_keranjang.id_detail_keranjang',
                $id_detail_keranjang
            )
            ->where(
                'tbl_keranjang.id_customer',
                $id_customer
            )
            ->get()
            ->row();
    }
}
