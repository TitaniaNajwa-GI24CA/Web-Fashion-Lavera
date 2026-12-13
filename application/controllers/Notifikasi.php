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

        $jenis = $notif->jenis_notifikasi;
        $pembayaran = $notif->jenis_pembayaran ?? '';
        $status = $notif->status_pembayaran ?? '';
        $id_pesanan = (int) ($notif->id_pesanan ?? 0);

        // Request custom yang telah disetujui.
        if (in_array($jenis, ['konfirmasi_request', 'request_disetujui'], TRUE)) {
            if (!empty($notif->id_request)) {
                $pesanan = $this->Notifikasi_model->get_pesanan_by_request(
                    $notif->id_request, $customer->id_customer
                );
                if ($pesanan) {
                    redirect('pesanan/download_invoice_dp/'.(int) $pesanan->id_pesanan);
                }
            }
        }

        if ($id_pesanan > 0) {
            if (in_array($jenis, ['pembayaran_berhasil', 'dp_berhasil'], TRUE)
                && $status === 'berhasil') {
                if ($pembayaran === 'uang_muka_custom') {
                    redirect('pesanan/kwitansi_dp/'.$id_pesanan);
                }
                if ($pembayaran === 'pembayaran_pakaian_jadi') {
                    // Gunakan kwitansi customer setelah endpoint tersedia.
                    $controller = APPPATH.'controllers/pesanan.php';
                    if (is_file($controller) && preg_match(
                        '/public\s+function\s+kwitansi_pakaian_jadi\s*\(/i',
                        file_get_contents($controller)
                    )) {
                        redirect('pesanan/kwitansi_pakaian_jadi/'.$id_pesanan);
                    }
                    redirect('pesanan/invoice_pakaian_jadi/'.$id_pesanan);
                }
            }

            if ($jenis === 'pembayaran_ditolak') {
                if ($pembayaran === 'pembayaran_pakaian_jadi') {
                    redirect('pesanan/invoice_pakaian_jadi/'.$id_pesanan);
                }
                if ($pembayaran === 'uang_muka_custom') {
                    redirect('pesanan/download_invoice_dp/'.$id_pesanan);
                }
            }

            if ($jenis === 'pesanan_selesai') {
                if ($notif->tipe_pesanan === 'pakaian_jadi') {
                    redirect('pesanan/nota_pakaian_jadi/'.$id_pesanan);
                }
                if ($notif->tipe_pesanan === 'custom') {
                    redirect('pesanan/nota_custom/'.$id_pesanan);
                }
            }

            // Status pengiriman, pelunasan custom, dan notifikasi lainnya.
            redirect('pesanan/detail/'.$id_pesanan);
        }

        if (!empty($notif->id_request) && $jenis !== 'konfirmasi_request') {
            redirect('riwayat-pesanan');
        }

        $data['notif'] = $notif;
        $this->load->view('customer/notifikasi_detail', $data);
    }
}
