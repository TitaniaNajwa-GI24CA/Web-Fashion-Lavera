<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class produk_pakaian_jadi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('admin/produk_pakaian_jadi_model');
        $this->load->model('admin/dashboard_model');

        if($this->session->userdata('login') != TRUE || $this->session->userdata('role') != 'admin'){
            redirect('staff-login');
        }
    }

    public function index()
    {
        $data = $this->admin_data();

        $data['page_title'] = 'Data Produk Pakaian Jadi';
        $data['page_subtitle'] = 'Kelola semua produk pakaian jadi yang tersedia di Lavéra Fashion.';
        // Gunakan satu daftar produk untuk tabel dan ringkasan stok.
        $data['produk'] = $this->produk_pakaian_jadi_model
            ->get_produk_monitoring_stok();
        $data['ringkasan_stok'] = $this->produk_pakaian_jadi_model
            ->get_ringkasan_stok($data['produk']);

        $this->load->view('admin/layouts/header');
        $this->load->view('admin/layouts/sidebar');
        $this->load->view('admin/layouts/topbar', $data);
        $this->load->view('admin/produk_pakaian_jadi/index', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function simpan()
    {
        $foto = $this->upload_foto_produk();

        if($foto === false){
            redirect('admin/produk-pakaian-jadi');
        }

        $data = [
            'nama_pakaian'  => $this->input->post('nama_pakaian', true),
            'detail_model'  => $this->input->post('detail_model', true),
            'detail_bahan'  => $this->input->post('detail_bahan', true),
            'ukuran'        => $this->input->post('ukuran', true),
            'harga'         => $this->input->post('harga', true),
            'stok'          => $this->input->post('stok', true),
            'diskon_produk' => $this->input->post('diskon_produk', true),
            'foto_1'        => $foto['foto_1'],
            'foto_2'        => $foto['foto_2'],
            'foto_3'        => $foto['foto_3'],
            'foto_4'        => $foto['foto_4'],
            'status_produk' => $this->input->post('status_produk', true)
        ];

        $this->produk_pakaian_jadi_model->insert($data);

        $this->session->set_flashdata(
            'success',
            'Produk pakaian jadi berhasil ditambahkan.'
        );

        redirect('admin/produk-pakaian-jadi');
    }

    private function upload_foto_produk()
    {
        $foto = [
            'foto_1' => '',
            'foto_2' => '',
            'foto_3' => '',
            'foto_4' => ''
        ];

        $upload_path = FCPATH . 'assets/img/produk/';

        if(!is_dir($upload_path)){
            mkdir($upload_path, 0777, true);
        }

        for($i = 1; $i <= 4; $i++){

            $field = 'foto_'.$i;

            if(!empty($_FILES[$field]['name'])){

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['max_size']      = 2048;
                $config['file_name']     = 'produk_' . $i . '_' . time();

                $this->load->library('upload');
                $this->upload->initialize($config);

                if($this->upload->do_upload($field)){

                    $upload_data = $this->upload->data();
                    $foto[$field] = $upload_data['file_name'];

                } else {

                    $this->session->set_flashdata(
                        'error',
                        $this->upload->display_errors()
                    );

                    return false;
                }
            }
        }
        return $foto;
    }

    private function admin_data()
    {
        $id_user = $this->session->userdata('id_user');
        $data['admin_profile'] =
            $this->dashboard_model->get_admin_profile($id_user);

        return $data;
    }

    public function hapus($id_pakaian_jadi)
    {
        $produk = $this->produk_pakaian_jadi_model
            ->get_by_id($id_pakaian_jadi);

        if(!$produk){

            $this->session->set_flashdata(
                'error',
                'Produk tidak ditemukan.'
            );

            redirect('admin/produk-pakaian-jadi');
        }

        $folder = FCPATH . 'assets/img/produk/';

        if(!empty($produk->foto_1) &&
            file_exists($folder . $produk->foto_1))
        {
            unlink($folder . $produk->foto_1);
        }

        if(!empty($produk->foto_2) &&
            file_exists($folder . $produk->foto_2))
        {
            unlink($folder . $produk->foto_2);
        }
        if(!empty($produk->foto_3) &&
            file_exists($folder . $produk->foto_3))
        {
            unlink($folder . $produk->foto_3);
        }
        if(!empty($produk->foto_4) &&
            file_exists($folder . $produk->foto_4))
        {
            unlink($folder . $produk->foto_4);
        }
        $this->produk_pakaian_jadi_model
            ->delete($id_pakaian_jadi);

        $this->session->set_flashdata(
            'success',
            'Produk berhasil dihapus.'
        );
        redirect('admin/produk-pakaian-jadi');
    }

    public function update()
    {
        $id_pakaian_jadi =
            $this->input->post('id_pakaian_jadi', true);
        $produk =
            $this->produk_pakaian_jadi_model
            ->get_by_id($id_pakaian_jadi);

        if(!$produk){

            $this->session->set_flashdata(
                'error',
                'Produk tidak ditemukan.'
            );

            redirect('admin/produk-pakaian-jadi');
        }

        $data = [

            'nama_pakaian' =>
                $this->input->post('nama_pakaian', true),

            'detail_model' =>
                $this->input->post('detail_model', true),

            'detail_bahan' =>
                $this->input->post('detail_bahan', true),

            'ukuran' =>
                $this->input->post('ukuran', true),

            'harga' =>
                $this->input->post('harga', true),

            'stok' =>
                $this->input->post('stok', true),

            'diskon_produk' =>
                $this->input->post('diskon_produk', true),

            'status_produk' =>
                $this->input->post('status_produk', true)
        ];

        for($i = 1; $i <= 4; $i++){

            $field = 'foto_'.$i;

            if(!empty($_FILES[$field]['name'])){

                $foto_baru =
                    $this->upload_satu_foto_produk($field);

                if($foto_baru === false){
                    redirect('admin/produk-pakaian-jadi');
                }

                if(!empty($produk->$field)){

                    $path =
                        FCPATH .
                        'assets/img/produk/' .
                        $produk->$field;

                    if(file_exists($path)){
                        unlink($path);
                    }
                }

                $data[$field] = $foto_baru;
            }
        }

        $this->produk_pakaian_jadi_model
            ->update($id_pakaian_jadi, $data);

        $this->session->set_flashdata(
            'success',
            'Produk berhasil diperbarui ✨'
        );

        redirect('admin/produk-pakaian-jadi');
    }

    private function upload_satu_foto_produk($field)
    {
        $upload_path =
            FCPATH . 'assets/img/produk/';
            
        if(!is_dir($upload_path)){
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path'] =
            $upload_path;

        $config['allowed_types'] =
            'jpg|jpeg|png|webp';

        $config['max_size'] =
            2048;

        $config['encrypt_name'] =
            TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);

        if($this->upload->do_upload($field)){

            return $this->upload
                ->data('file_name');
        }

        $this->session->set_flashdata(
            'error',
            $this->upload->display_errors()
        );

        return false;
    }
}