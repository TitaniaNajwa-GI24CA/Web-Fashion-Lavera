<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_custom extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Request_custom_model');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    private function get_customer()
    {
        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') !== 'customer') {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login_customer');
        }

        $customer = $this->Request_custom_model->get_customer(
            $this->session->userdata('id_user')
        );

        if (!$customer) {
            show_404();
        }

        return $customer;
    }

    public function form($id_custom = NULL)
    {
        $data['customer'] = $this->get_customer();
        $data['custom'] = $this->Request_custom_model->get_custom((int) $id_custom);

        if (!$data['custom'] || $data['custom']->status_custom !== 'aktif') {
            show_404();
        }

        $this->load->view('customer/request_custom_form', $data);
    }

    public function simpan()
    {
        $customer = $this->get_customer();

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $id_custom = (int) $this->input->post('id_custom');
        $custom = $this->Request_custom_model->get_custom($id_custom);
        $detail = $this->input->post('detail_custom', TRUE);
        $detail = is_string($detail) ? trim($detail) : '';

        if (!$custom || $custom->status_custom !== 'aktif') {
            $this->session->set_flashdata('error', 'Kategori custom tidak valid.');
            redirect('custom-outfit');
        }

        if ($detail === '') {
            $this->gagal($id_custom, 'Detail request wajib diisi.');
        }

        // Mendukung form lama selama proses migrasi ke desain_1.
        $first = isset($_FILES['desain_1']) ? 'desain_1' : 'gambar_desain';
        if (!isset($_FILES[$first]) || $_FILES[$first]['error'] === UPLOAD_ERR_NO_FILE) {
            $this->gagal($id_custom, 'Gambar desain pertama wajib diupload.');
        }

        $path = FCPATH . 'assets/img/request_custom/';
        if ((!is_dir($path) && !mkdir($path, 0755, TRUE)) || !is_writable($path)) {
            $this->gagal($id_custom, 'Folder upload tidak tersedia.');
        }

        $config = [
            'upload_path' => $path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 2048,
            'encrypt_name' => TRUE,
            'detect_mime' => TRUE
        ];

        $files = [];
        $data = [
            'id_customer' => $customer->id_customer,
            'id_custom' => $id_custom,
            'detail_custom' => $detail,
            'desain_1' => NULL,
            'desain_2' => NULL,
            'desain_3' => NULL
        ];

        foreach ([$first, 'desain_2', 'desain_3'] as $index => $field) {
            if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $this->upload->initialize($config, TRUE);
            if (!$this->upload->do_upload($field)) {
                $this->hapus_file($path, $files);
                $this->gagal($id_custom, 'Desain ' . ($index + 1) . ': ' .
                    strip_tags($this->upload->display_errors('', '')));
            }

            $filename = $this->upload->data('file_name');
            $files[] = $filename;
            $data['desain_' . ($index + 1)] = $filename;
        }

        $old_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $id_request = $this->Request_custom_model->insert_request($data);
        $ok = (bool) $id_request;

        if ($ok) {
            $admins = $this->Request_custom_model->get_admin_recipients();
            foreach ($admins as $admin) {
                $ok = $this->Request_custom_model->insert_notifikasi([
                    'id_user' => $admin->id_user,
                    'id_pesanan' => NULL,
                    'id_pembayaran' => NULL,
                    'id_request' => $id_request,
                    'target_role' => 'admin',
                    'jenis_notifikasi' => 'konfirmasi_request',
                    'judul_notifikasi' => 'Request Custom Baru',
                    'pesan_notifikasi' => $customer->nama_user .
                        ' mengirim request custom untuk kategori ' . $custom->kategori_custom . '.',
                    'status_baca' => 'belum_dibaca'
                ]);
                if (!$ok) {
                    break;
                }
            }
        }

        if (!$ok || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->db->db_debug = $old_debug;
            $this->hapus_file($path, $files);
            $this->gagal($id_custom, 'Request gagal disimpan. Silakan coba kembali.');
        }

        $committed = $this->db->trans_commit();
        $this->db->db_debug = $old_debug;
        if (!$committed) {
            $this->db->trans_rollback();
            $this->hapus_file($path, $files);
            $this->gagal($id_custom, 'Request gagal disimpan. Silakan coba kembali.');
        }

        $this->session->set_flashdata('request_success_id', (int) $id_request);
        redirect('custom-outfit');
    }

    public function riwayat()
    {
        $this->get_customer();
        redirect('riwayat-pesanan?filter=custom&subfilter=request');
    }

    public function detail($id_request = NULL)
    {
        $data['customer'] = $this->get_customer();
        $id_user = (int) $this->session->userdata('id_user');

        if (!$id_request || !ctype_digit((string) $id_request)) {
            show_404();
        }

        $data['request'] = $this->Request_custom_model
            ->get_detail_request((int) $id_request, $id_user);

        if (!$data['request']) {
            show_404();
        }

        $data['page_title'] = 'Detail Request Custom';
        $this->load->view('customer/detail_request_custom', $data);
    }

    private function gagal($id_custom, $message)
    {
        $this->session->set_flashdata('error', $message);
        redirect('request-custom/form/' . (int) $id_custom);
    }

    private function hapus_file($path, $files)
    {
        foreach ($files as $filename) {
            $file = $path . basename($filename);
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
