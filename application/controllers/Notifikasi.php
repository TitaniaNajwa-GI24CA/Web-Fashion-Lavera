<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Notifikasi_model');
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

        $customer = $this->Notifikasi_model
            ->get_customer_by_user($id_user);

        if(!$customer){
            show_404();
        }

        return $customer;
    }

    public function index()
    {
        $customer = $this->get_customer();

        $data['notifikasi'] = $this->Notifikasi_model
            ->get_all_customer($customer->id_customer);

        $this->load->view('customer/notifikasi', $data);
    }

    public function detail($id_notifikasi)
    {
        $customer = $this->get_customer();

        $notif = $this->Notifikasi_model
            ->get_detail_customer(
                $id_notifikasi,
                $customer->id_customer
            );

        if(!$notif){
            show_404();
        }

        // Mengubah status notifikasi menjadi dibaca
        $this->Notifikasi_model->mark_as_read(
            $id_notifikasi,
            $customer->id_customer
        );

        $notif->status_baca = 'dibaca';

        // KONFIRMASI REQUEST CUSTOM
        if($notif->jenis_notifikasi == 'konfirmasi_request'){

            if(!empty($notif->id_request)){

                $pesanan = $this->Notifikasi_model
                    ->get_pesanan_by_request(
                        $notif->id_request,
                        $customer->id_customer
                    );

                if($pesanan){
                    redirect(
                        'pesanan/download_invoice_dp/'.$pesanan->id_pesanan
                    );
                }
            }

            $data['notif'] = $notif;

            $this->load->view(
                'customer/notifikasi_detail',
                $data
            );

            return;
        }

        // PEMBAYARAN UANG MUKA BERHASIL
        if(
            $notif->jenis_notifikasi == 'dp_berhasil' &&
            $notif->jenis_pembayaran == 'uang_muka_custom' &&
            $notif->status_pembayaran == 'berhasil' &&
            !empty($notif->id_pesanan)
        ){
            redirect(
                'pesanan/kwitansi_dp/'.$notif->id_pesanan
            );
        }

        // NOTIFIKASI TERKAIT PESANAN DAN PEMBAYARAN
        if(!empty($notif->id_pesanan)){
            redirect(
                'pesanan/detail/'.$notif->id_pesanan
            );
        }

        // NOTIFIKASI TERKAIT REQUEST LAINNYA
        if(!empty($notif->id_request)){
            redirect('riwayat-pesanan');
        }

        // HALAMAN CADANGAN NOTIFIKASI
        $data['notif'] = $notif;

        $this->load->view(
            'customer/notifikasi_detail',
            $data
        );
    }
}