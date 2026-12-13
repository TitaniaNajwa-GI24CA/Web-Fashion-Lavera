<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('kasir/dashboard_kasir_model');

        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'kasir') { 
            redirect('staff-login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['admin_profile'] =
            $this->dashboard_kasir_model->get_kasir_profile($id_user);

        $data['page_title'] = 'Dashboard Kasir';
        $data['page_subtitle'] = 'Kelola pembayaran, bukti pembayaran, dan transaksi Lavéra.';

        $data['menunggu_verifikasi'] =
            $this->dashboard_kasir_model->menunggu_verifikasi();

        $data['pembayaran_hari_ini'] =
            $this->dashboard_kasir_model->pembayaran_hari_ini();

        $data['pendapatan_hari_ini'] =
            $this->dashboard_kasir_model->pendapatan_hari_ini();

        $data['grafik_pembayaran'] =
            $this->dashboard_kasir_model->grafik_pembayaran();

        $data['notifikasi'] =
            $this->dashboard_kasir_model->get_notifikasi_kasir($id_user);

        $data['jumlah_notifikasi_baru'] =
            $this->dashboard_kasir_model->jumlah_notifikasi_baru();

        $this->load->view('kasir/layouts/header');
        $this->load->view('kasir/layouts/sidebar');
        $this->load->view('kasir/layouts/topbar', $data);
        $this->load->view('kasir/dashboard', $data);
        $this->load->view('kasir/layouts/footer');
    }
    // Tandai notifikasi milik kasir sebagai dibaca dan buka pembayaran.
    public function baca_notifikasi($id_notifikasi = null)
    {
        $id_user = (int) $this->session->userdata('id_user');

        if (!$id_user || !ctype_digit((string) $id_notifikasi) ||
            (int) $id_notifikasi < 1) {
            show_404();
            return;
        }

        $notifikasi = $this->db
            ->where('id_notifikasi', (int) $id_notifikasi)
            ->where('id_user', $id_user)
            ->where('target_role', 'kasir')
            ->get('tbl_notifikasi')
            ->row();

        if (!$notifikasi) {
            show_404();
            return;
        }

        $tujuan = 'kasir/dashboard';

        if (!empty($notifikasi->id_pembayaran)) {
            $pembayaran = $this->db
                ->where('id_pembayaran', (int) $notifikasi->id_pembayaran)
                ->get('tbl_pembayaran')
                ->row();

            if ($pembayaran) {
                $halaman = [
                    'pembayaran_pakaian_jadi' => 'kasir/pembayaran-pakaian-jadi',
                    'uang_muka_custom'       => 'kasir/pembayaran-dp-custom',
                    'pelunasan_custom'       => 'kasir/pelunasan-custom'
                ];

                if (isset($halaman[$pembayaran->jenis_pembayaran])) {
                    $tujuan = $halaman[$pembayaran->jenis_pembayaran]
                        . '?id_pembayaran=' . (int) $pembayaran->id_pembayaran;
                }
            }
        }

        $berhasil = $this->db
            ->where('id_notifikasi', (int) $id_notifikasi)
            ->where('id_user', $id_user)
            ->where('target_role', 'kasir')
            ->update('tbl_notifikasi', ['status_baca' => 'dibaca']);

        if (!$berhasil) {
            show_error('Status baca notifikasi gagal diperbarui.', 500);
            return;
        }

        redirect($tujuan);
    }
}
