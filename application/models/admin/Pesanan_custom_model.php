<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_custom_model extends CI_Model {

    // Satu baris per pesanan; pembayaran DP dan pelunasan dipisahkan.
    private function query_pesanan()
    {
        return $this->db
            ->select('p.*, r.detail_custom, r.estimasi_harga, r.diskon_custom,
                r.uang_muka, r.status_request, r.tanggal_request, r.estimasi_waktu,
                r.desain_1 AS gambar_desain, r.desain_1, r.desain_2, r.desain_3,
                k.kategori_custom, u.nama_user, u.no_telepon, u.email,
                c.alamat, u.id_user,
                dp.id_pembayaran AS id_pembayaran_dp,
                dp.kode_pembayaran, dp.jenis_pembayaran, dp.metode_pembayaran,
                dp.jumlah_bayar, dp.status_pembayaran, dp.bukti_pembayaran,
                dp.tanggal_invoice AS tanggal_invoice_dp,
                dp.tanggal_verifikasi AS tanggal_verifikasi_dp,
                pl.id_pembayaran AS id_pembayaran_pelunasan,
                pl.status_pembayaran AS status_pembayaran_pelunasan,
                pl.jumlah_bayar AS nominal_pelunasan')
            ->select("COALESCE((SELECT SUM(b.jumlah_bayar) FROM tbl_pembayaran b WHERE b.id_pesanan = p.id_pesanan AND b.id_request = p.id_request AND b.status_pembayaran = 'berhasil' AND b.jenis_pembayaran IN ('uang_muka_custom','pelunasan_custom')), 0) AS total_terbayar", false)
            ->from('tbl_pesanan p')
            ->join('tbl_request_custom r', 'r.id_request = p.id_request AND r.id_customer = p.id_customer')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_pembayaran dp', "dp.id_pembayaran = (SELECT MAX(d.id_pembayaran) FROM tbl_pembayaran d WHERE d.id_pesanan = p.id_pesanan AND d.id_request = p.id_request AND d.jenis_pembayaran = 'uang_muka_custom')", 'left', false)
            ->join('tbl_pembayaran pl', "pl.id_pembayaran = (SELECT MAX(l.id_pembayaran) FROM tbl_pembayaran l WHERE l.id_pesanan = p.id_pesanan AND l.id_request = p.id_request AND l.jenis_pembayaran = 'pelunasan_custom')", 'left', false)
            ->where('p.tipe_pesanan', 'custom');
    }

    private function lengkapi($row)
    {
        if ($row) {
            $row->sisa_tagihan = max(0, round((float) $row->total_bayar - (float) $row->total_terbayar, 2));
        }
        return $row;
    }

    public function get_all()
    {
        $rows = $this->query_pesanan()->order_by('p.id_pesanan', 'DESC')->get()->result();
        return array_map(array($this, 'lengkapi'), $rows);
    }

    public function get_detail($id_pesanan)
    {
        return $this->lengkapi($this->query_pesanan()->where('p.id_pesanan', (int) $id_pesanan)->get()->row());
    }

    // Kompatibilitas controller lama: hanya izinkan mulai produksi.
    // Penyelesaian produksi wajib melalui selesaikan_produksi().
    public function update_status($id_pesanan, $data)
    {
        if (!isset($data['status_pesanan']) || $data['status_pesanan'] !== 'diproses') {
            return false;
        }
        return $this->mulai_produksi($id_pesanan) !== false;
    }

    private function lock_pesanan($id_pesanan)
    {
        return $this->db->query("SELECT * FROM tbl_pesanan WHERE id_pesanan = ? AND tipe_pesanan = 'custom' FOR UPDATE", array((int) $id_pesanan))->row();
    }

    private function pembayaran_terkunci($pesanan)
    {
        return $this->db->query('SELECT * FROM tbl_pembayaran WHERE id_pesanan = ? OR id_request = ? FOR UPDATE', array($pesanan->id_pesanan, $pesanan->id_request))->result();
    }

    private function validasi_dp($pesanan, $rows)
    {
        $dp = array();
        foreach ($rows as $b) {
            if ($b->jenis_pembayaran === 'uang_muka_custom' && $b->status_pembayaran === 'berhasil') {
                if ((int) $b->id_pesanan !== (int) $pesanan->id_pesanan || (int) $b->id_request !== (int) $pesanan->id_request) {
                    return false;
                }
                $dp[] = $b;
            }
        }
        return count($dp) === 1 && (float) $dp[0]->jumlah_bayar > 0 && (float) $dp[0]->jumlah_bayar < (float) $pesanan->total_bayar ? $dp[0] : false;
    }

    private function notifikasi_customer($p, $jenis, $judul, $pesan, $id_pembayaran = null)
    {
        $customer = $this->db->get_where('tbl_customer', array('id_customer' => $p->id_customer))->row();
        if (!$customer || !$customer->id_user) {
            return false;
        }
        return $this->db->insert('tbl_notifikasi', array(
            'id_user' => $customer->id_user,
            'id_pesanan' => $p->id_pesanan,
            'id_request' => $p->id_request,
            'id_pembayaran' => $id_pembayaran,
            'target_role' => 'customer',
            'jenis_notifikasi' => $jenis,
            'judul_notifikasi' => $judul,
            'pesan_notifikasi' => $pesan,
            'status_baca' => 'belum_dibaca',
            'created_at' => date('Y-m-d H:i:s')
        ));
    }

    private function gagal()
    {
        $this->db->trans_rollback();
        return false;
    }

    public function mulai_produksi($id_pesanan)
    {
        $this->db->trans_begin();
        $p = $this->lock_pesanan($id_pesanan);
        if (!$p || !$p->id_request || $p->status_pesanan !== 'pending' || !$this->validasi_dp($p, $this->pembayaran_terkunci($p))) {
            return $this->gagal();
        }
        if (!$this->db->where('id_pesanan', $p->id_pesanan)->update('tbl_pesanan', array('status_pesanan' => 'diproses')) ||
            !$this->notifikasi_customer($p, 'pesanan_diproses', 'Pesanan Custom Diproses', 'Produksi pesanan '.$p->kode_pesanan.' telah dimulai.') || $this->db->trans_status() === false) {
            return $this->gagal();
        }
        return $this->db->trans_commit();
    }

    // Status diproses dipertahankan sampai pelunasan dan tahap pengiriman.
    // Keberadaan invoice pelunasan menandai produksi telah selesai.
    public function selesaikan_produksi($id_pesanan)
    {
        $this->db->trans_begin();
        $p = $this->lock_pesanan($id_pesanan);
        if (!$p || !$p->id_request || !in_array($p->status_pesanan, array('diproses', 'diproduksi'), true) || $p->status_pelunasan !== 'belum_lunas') {
            return $this->gagal();
        }
        $rows = $this->pembayaran_terkunci($p);
        $dp = $this->validasi_dp($p, $rows);
        if (!$dp) {
            return $this->gagal();
        }
        foreach ($rows as $b) {
            if ($b->jenis_pembayaran === 'pelunasan_custom') {
                return $this->gagal();
            }
        }
        $sisa = round((float) $p->total_bayar - (float) $dp->jumlah_bayar, 2);
        if ($sisa <= 0) {
            return $this->gagal();
        }
        $ok = $this->db->insert('tbl_pembayaran', array(
            'id_pesanan' => $p->id_pesanan,
            'id_request' => $p->id_request,
            'id_kasir' => null,
            'kode_pembayaran' => 'PAY-PL-'.str_pad($p->id_pesanan, 8, '0', STR_PAD_LEFT),
            'jenis_pembayaran' => 'pelunasan_custom',
            'metode_pembayaran' => null,
            'jumlah_bayar' => number_format($sisa, 2, '.', ''),
            'bukti_pembayaran' => null,
            'status_pembayaran' => 'belum_bayar',
            'tanggal_invoice' => date('Y-m-d H:i:s'),
            'tanggal_pembayaran' => null,
            'tanggal_verifikasi' => null
        ));
        if (!$ok) {
            return $this->gagal();
        }
        $id = $this->db->insert_id();
        if (!$this->notifikasi_customer($p, 'tagihan_pelunasan', 'Tagihan Pelunasan Custom', 'Produksi pesanan '.$p->kode_pesanan.' selesai. Silakan lakukan pelunasan.', $id) || $this->db->trans_status() === false) {
            return $this->gagal();
        }
        return $this->db->trans_commit() ? $id : false;
    }

    // Pemenuhan hanya untuk pesanan dengan DP dan pelunasan yang sah.
    private function validasi_lunas($p, $rows)
    {
        if ($p->status_pelunasan !== 'lunas' || !$p->id_request) return false;
        $dp = $this->validasi_dp($p, $rows);
        if (!$dp) return false;
        $pl = array();
        foreach ($rows as $b) {
            if ($b->jenis_pembayaran === 'pelunasan_custom') $pl[] = $b;
        }
        if (count($pl) !== 1) return false;
        $b = $pl[0];
        return (int) $b->id_pesanan === (int) $p->id_pesanan &&
            (int) $b->id_request === (int) $p->id_request &&
            $b->status_pembayaran === 'berhasil' &&
            !empty($b->tanggal_invoice) && !empty($b->tanggal_verifikasi) &&
            (float) $b->jumlah_bayar > 0 &&
            round((float) $dp->jumlah_bayar + (float) $b->jumlah_bayar, 2) === round((float) $p->total_bayar, 2);
    }

    public function kirim_pesanan($id_pesanan, $no_resi)
    {
        if (!is_string($no_resi)) return false;
        $no_resi = trim($no_resi);
        if ($no_resi === '' || strlen($no_resi) > 100 || preg_match('/[\x00-\x1F\x7F]/', $no_resi)) return false;
        return $this->ubah_pemenuhan($id_pesanan, 'delivery', 'diproses', 'dikirim', $no_resi);
    }

    public function siap_diambil($id_pesanan)
    {
        return $this->ubah_pemenuhan($id_pesanan, 'pickup', 'diproses', 'siap_diambil');
    }

    public function konfirmasi_pengambilan($id_pesanan)
    {
        return $this->ubah_pemenuhan($id_pesanan, 'pickup', 'siap_diambil', 'dikirim');
    }

    private function ubah_pemenuhan($id_pesanan, $metode, $awal, $akhir, $no_resi = null)
    {
        if ((int) $id_pesanan <= 0) return false;
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;
        $started = false;
        try {
            if (!$this->db->trans_begin()) return false;
            $started = true;
            $p = $this->lock_pesanan($id_pesanan);
            if (!$p || $p->status_pesanan !== $awal || $p->metode_pengambilan !== $metode ||
                !empty($p->tanggal_selesai) || !$this->validasi_lunas($p, $this->pembayaran_terkunci($p))) {
                return $this->gagal();
            }
            $data = array('status_pesanan' => $akhir);
            if ($akhir === 'dikirim' && $metode === 'delivery') {
                if (trim((string) $p->alamat_pengiriman) === '' || trim((string) $p->ekspedisi) === '') return $this->gagal();
                $data['no_resi'] = $no_resi;
                $jenis = 'pesanan_dikirim';
                $judul = 'Pesanan Custom Dikirim';
                $pesan = 'Pesanan '.$p->kode_pesanan.' telah dikirim melalui '.$p->ekspedisi.'. Silakan cek detail pesanan.';
            } elseif ($akhir === 'siap_diambil') {
                $jenis = 'pesanan_siap_diambil';
                $judul = 'Pesanan Custom Siap Diambil';
                $pesan = 'Pesanan '.$p->kode_pesanan.' siap diambil di toko Lavera.';
            } elseif ($akhir === 'dikirim' && $metode === 'pickup') {
                $jenis = 'pesanan_dikirim';
                $judul = 'Pesanan Custom Sudah Diserahkan';
                $pesan = 'Pesanan '.$p->kode_pesanan.' telah diserahkan di toko Lavera. Silakan konfirmasi penerimaan.';
            } else {
                return $this->gagal();
            }
            if (!$this->db->where('id_pesanan', $p->id_pesanan)->where('status_pesanan', $awal)->update('tbl_pesanan', $data) ||
                $this->db->affected_rows() !== 1 || !$this->notifikasi_customer($p, $jenis, $judul, $pesan) ||
                $this->db->trans_status() === false) return $this->gagal();
            if (!$this->db->trans_commit()) return $this->gagal();
            return true;
        } catch (Throwable $e) {
            if ($started) $this->db->trans_rollback();
            log_message('error', 'Pemenuhan custom gagal: '.$e->getMessage());
            return false;
        } finally {
            $this->db->db_debug = $debug;
        }
    }

    // Gunakan sumber data nota yang sama dengan Customer agar nominal dan
    // seluruh validasi dokumen tidak berbeda antara kedua role.
    public function get_nota_custom($id_pesanan)
    {
        if ($this->session->userdata('login') != TRUE ||
            $this->session->userdata('role') !== 'admin' ||
            (int) $this->session->userdata('id_user') <= 0 ||
            !ctype_digit((string) $id_pesanan) || (int) $id_pesanan <= 0) {
            return NULL;
        }

        $pemilik = $this->db->select('c.id_user')
            ->from('tbl_pesanan p')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->where('p.id_pesanan', (int) $id_pesanan)
            ->where('p.tipe_pesanan', 'custom')
            ->where('p.status_pesanan', 'selesai')
            ->where('p.status_pelunasan', 'lunas')
            ->get()->row();
        if (!$pemilik || (int) $pemilik->id_user <= 0) return NULL;

        $this->load->model('pesanan_model', 'nota_custom_sumber');
        return $this->nota_custom_sumber->get_nota_custom(
            (int) $id_pesanan, (int) $pemilik->id_user
        );
    }
}
