<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Cart_model');
        $this->load->library('user_agent');
    }

    private function get_customer()
    {
        if(
            $this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') != 'customer'
        ){
            redirect('login_customer');
        }

        $id_user = $this->session->userdata('id_user');

        $customer = $this->Cart_model
            ->get_customer_by_user($id_user);

        if(!$customer){
            show_404();
        }

        return $customer;
    }

    public function index()
    {
        $customer = $this->get_customer();

        $data['cart_items'] = $this->Cart_model
            ->get_cart($customer->id_customer);

        $this->load->view('customer/cart', $data);
    }

    public function add($id_pakaian_jadi)
    {
        $customer = $this->get_customer();

        $produk = $this->Cart_model
            ->get_produk($id_pakaian_jadi);

        if(!$produk){
            show_404();
        }

        if($produk->stok < 1){

            $this->session->set_flashdata(
                'error',
                'Stok produk sudah habis.'
            );

            redirect('cart');
        }

        $cek = $this->Cart_model->cek_produk(
            $customer->id_customer,
            $id_pakaian_jadi
        );

        if($cek){

            if($cek->jumlah >= $produk->stok){

                $this->session->set_flashdata(
                    'error',
                    'Jumlah produk sudah mencapai batas stok.'
                );

                redirect('cart');
            }

            $hasil = $this->Cart_model->tambah_jumlah(
                $cek->id_detail_keranjang,
                $customer->id_customer
            );

        }else{

            $hasil = $this->Cart_model->insert_cart([
                'id_customer'     => $customer->id_customer,
                'id_pakaian_jadi' => $id_pakaian_jadi,
                'jumlah'          => 1
            ]);
        }

        if($hasil){
            $this->session->set_flashdata(
                'cart_success',
                'Produk berhasil ditambahkan ke keranjang belanja kamu.'
            );

        }else{

            $this->session->set_flashdata(
                'error',
                'Produk gagal ditambahkan ke keranjang.'
            );
        }

        $referrer = $this->agent->referrer();

        if(
            !empty($referrer) &&
            strpos($referrer, base_url()) === 0
        ){
            redirect($referrer);
        }

        redirect('cart');
    }

    public function update()
    {
        $customer = $this->get_customer();

        $id_detail_keranjang = $this->input
            ->post('id_detail_keranjang', true);

        $jumlah = (int) $this->input
            ->post('jumlah', true);

        $cart = $this->Cart_model->get_cart_by_id(
            $id_detail_keranjang,
            $customer->id_customer
        );

        if(!$cart){
            show_404();
        }

        if($jumlah < 1){
            $jumlah = 1;
        }

        if($jumlah > $cart->stok){

            $this->session->set_flashdata(
                'error',
                'Jumlah produk melebihi stok tersedia.'
            );

            redirect('cart');
        }

        $hasil = $this->Cart_model->update_jumlah(
            $id_detail_keranjang,
            $customer->id_customer,
            $jumlah
        );

        if(!$hasil){

            $this->session->set_flashdata(
                'error',
                'Jumlah produk gagal diperbarui.'
            );
        }

        redirect('cart');
    }

    public function delete($id_detail_keranjang)
    {
        $customer = $this->get_customer();

        $hasil = $this->Cart_model->delete_cart(
            $id_detail_keranjang,
            $customer->id_customer
        );

        if($hasil){

            $this->session->set_flashdata(
                'success',
                'Produk berhasil dihapus dari keranjang.'
            );

        }else{

            $this->session->set_flashdata(
                'error',
                'Produk gagal dihapus dari keranjang.'
            );
        }

        redirect('cart');
    }

    public function clear()
    {
        $customer = $this->get_customer();

        $hasil = $this->Cart_model->clear_cart(
            $customer->id_customer
        );

        if($hasil){

            $this->session->set_flashdata(
                'success',
                'Keranjang berhasil dikosongkan.'
            );

        }else{

            $this->session->set_flashdata(
                'error',
                'Keranjang gagal dikosongkan.'
            );
        }

        redirect('cart');
    }

    public function plus($id_detail_keranjang)
    {
        $customer = $this->get_customer();

        $cart = $this->Cart_model->get_cart_by_id(
            $id_detail_keranjang,
            $customer->id_customer
        );

        if(!$cart){
            show_404();
        }

        $jumlah_baru = $cart->jumlah + 1;

        if($jumlah_baru > $cart->stok){

            $this->session->set_flashdata(
                'error',
                'Jumlah produk sudah mencapai batas stok.'
            );

            redirect('cart');
        }

        $hasil = $this->Cart_model->update_jumlah(
            $id_detail_keranjang,
            $customer->id_customer,
            $jumlah_baru
        );

        if(!$hasil){

            $this->session->set_flashdata(
                'error',
                'Jumlah produk gagal diperbarui.'
            );
        }

        redirect('cart');
    }

    public function minus($id_detail_keranjang)
    {
        $customer = $this->get_customer();

        $cart = $this->Cart_model->get_cart_by_id(
            $id_detail_keranjang,
            $customer->id_customer
        );

        if(!$cart){
            show_404();
        }

        $jumlah_baru = $cart->jumlah - 1;

        if($jumlah_baru < 1){
            $jumlah_baru = 1;
        }

        if($jumlah_baru == $cart->jumlah){
            redirect('cart');
        }

        $hasil = $this->Cart_model->update_jumlah(
            $id_detail_keranjang,
            $customer->id_customer,
            $jumlah_baru
        );

        if(!$hasil){

            $this->session->set_flashdata(
                'error',
                'Jumlah produk gagal diperbarui.'
            );
        }

        redirect('cart');
    }
}