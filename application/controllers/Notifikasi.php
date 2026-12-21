<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends CI_Controller
{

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
        $id_pembayaran = (int) ($notif->id_pembayaran ?? 0);

        // Invoice DP menggunakan id_request, bukan id_pesanan.
        $id_request = (int) ($notif->id_request ?? 0);

        if ($id_request > 0) {
            if ($jenis === 'request_ditolak') {
                redirect('request_custom/detail/'.$id_request);
            }

            if (in_array($jenis, ['konfirmasi_request', 'request_disetujui'], TRUE)
                || ($jenis === 'pembayaran_ditolak'
                    && $pembayaran === 'uang_muka_custom')) {
                $this->load->model('Request_custom_model');

                $invoice = $this->Request_custom_model->get_invoice_dp(
                    $id_request,
                    (int) $this->session->userdata('id_user')
                );

                if ($invoice && !empty($invoice->id_pembayaran)
                    && !in_array($invoice->status_request, ['Pending', 'Ditolak'], TRUE)) {
                    redirect('request_custom/invoice_dp/'.$id_request);
                }

                redirect('request_custom/detail/'.$id_request);
            }
        }

        if ($id_pesanan > 0) {
            // Pemenuhan custom: nota hanya tersedia untuk pesanan selesai dan lunas.
            if ($notif->tipe_pesanan === 'custom' && in_array($jenis,
                ['pesanan_dikirim', 'pesanan_siap_diambil', 'pesanan_selesai'], TRUE)) {
                $this->load->model('pesanan_model');
                $pesanan = $this->pesanan_model->get_detail_custom(
                    $id_pesanan, (int) $this->session->userdata('id_user')
                );
                if ($pesanan && ($id_request === 0 ||
                    (int) $pesanan->id_request === $id_request)) {
                    if ($jenis === 'pesanan_selesai') {
                        $nota = $this->pesanan_model->get_nota_custom(
                            $id_pesanan, (int) $this->session->userdata('id_user')
                        );
                        if ($nota && (int) $nota->id_pesanan === $id_pesanan &&
                            ($id_request === 0 || (int) $nota->id_request === $id_request)) {
                            redirect('pesanan/nota_custom/'.$id_pesanan);
                            return;
                        }
                    }
                    // Nota belum valid atau notifikasi pengiriman: buka detail pesanan.
                    redirect('pesanan/detail/'.$id_pesanan);
                    return;
                }
                $data['notif'] = $notif;
                $this->load->view('customer/notifikasi_detail', $data);
                return;
            }

            // Tagihan pelunasan dan pembayaran pelunasan yang ditolak.
            if ($jenis === 'tagihan_pelunasan' ||
                ($jenis === 'pembayaran_ditolak' && $pembayaran === 'pelunasan_custom')) {
                $this->load->model('pesanan_model');
                $invoice = $this->pesanan_model->get_invoice_pelunasan(
                    $id_pesanan,
                    (int) $this->session->userdata('id_user')
                );

                if ($invoice && ($id_pembayaran === 0 ||
                    (int) $invoice->id_pembayaran === $id_pembayaran)) {
                    redirect('pesanan/invoice_pelunasan/'.$id_pesanan);
                    return;
                }

                // Referensi tagihan tidak valid: tampilkan notifikasi milik customer.
                $data['notif'] = $notif;
                $this->load->view('customer/notifikasi_detail', $data);
                return;
            }
            if (in_array($jenis, ['pembayaran_berhasil', 'dp_berhasil'], TRUE)
                && $status === 'berhasil') {
                if ($pembayaran === 'pelunasan_custom') {
                    if ($id_pembayaran > 0) {
                        $this->load->model('pesanan_model');
                        $kwitansi = $this->pesanan_model->get_kwitansi_pelunasan(
                            $id_pembayaran,
                            (int) $this->session->userdata('id_user')
                        );

                        if ($kwitansi && (int) $kwitansi->id_pesanan === $id_pesanan) {
                            redirect('pesanan/kwitansi_pelunasan/'.$id_pembayaran);
                            return;
                        }
                    }

                    // Referensi tidak valid: tampilkan notifikasi yang sudah divalidasi kepemilikannya.
                    $data['notif'] = $notif;
                    $this->load->view('customer/notifikasi_detail', $data);
                    return;
                }
                if ($pembayaran === 'uang_muka_custom') {
                    // Kwitansi DP menggunakan ID pembayaran, bukan ID pesanan.
                    if ($id_pembayaran > 0) {
                        $this->load->model('Request_custom_model');

                        $kwitansi = $this->Request_custom_model->get_kwitansi_dp(
                            $id_pembayaran,
                            (int) $this->session->userdata('id_user')
                        );

                        if ($kwitansi && (int) $kwitansi->id_pesanan === $id_pesanan) {
                            redirect('request_custom/kwitansi_dp/'.$id_pembayaran);
                        }
                    }

                    // Referensi lama atau tidak lengkap: kembali ke detail pesanan.
                    redirect('pesanan/detail/'.$id_pesanan);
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
                    redirect('pesanan/detail/'.$id_pesanan);
                }
            }

            if ($jenis === 'pesanan_selesai') {
                if ($notif->tipe_pesanan === 'pakaian_jadi') {
                    redirect('pesanan/nota_pakaian_jadi/'.$id_pesanan);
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
