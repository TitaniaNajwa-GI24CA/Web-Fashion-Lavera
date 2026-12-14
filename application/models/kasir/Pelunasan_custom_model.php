<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelunasan_custom_model extends CI_Model {

    public function get_all()
    {
        return $this->db
            ->select('
                tbl_pembayaran.*,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.status_pesanan,

                tbl_request_custom.estimasi_harga,
                tbl_request_custom.uang_muka,
                tbl_request_custom.diskon_custom,
                tbl_request_custom.detail_custom,

                tbl_custom.kategori_custom,

                tbl_customer.id_customer,
                tbl_users.nama_user,
                tbl_users.no_telepon,

                tbl_request_custom.desain_1 AS gambar_desain,
                tbl_request_custom.desain_2,
                tbl_request_custom.desain_3,
                tbl_request_custom.estimasi_waktu
            ')
            ->from('tbl_pembayaran')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_pembayaran.id_pesanan')
            ->join('tbl_request_custom', 'tbl_request_custom.id_request = tbl_pembayaran.id_request AND tbl_request_custom.id_request = tbl_pesanan.id_request AND tbl_request_custom.id_customer = tbl_pesanan.id_customer')
            ->join('tbl_custom', 'tbl_custom.id_custom = tbl_request_custom.id_custom')
            ->join('tbl_customer', 'tbl_customer.id_customer = tbl_pesanan.id_customer')
            ->join('tbl_users', 'tbl_users.id_user = tbl_customer.id_user')
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->where('tbl_pembayaran.jenis_pembayaran', 'pelunasan_custom')
            ->order_by('tbl_pembayaran.id_pembayaran', 'DESC')
            ->get()
            ->result();
    }

    public function get_by_id($id_pembayaran)
    {
        return $this->db
            ->select('
                tbl_pembayaran.*,
                tbl_pesanan.kode_pesanan,
                tbl_pesanan.id_customer,
                tbl_request_custom.estimasi_harga,
                tbl_request_custom.uang_muka
            ')
            ->from('tbl_pembayaran')
            ->join('tbl_pesanan', 'tbl_pesanan.id_pesanan = tbl_pembayaran.id_pesanan')
            ->join('tbl_request_custom', 'tbl_request_custom.id_request = tbl_pembayaran.id_request AND tbl_request_custom.id_request = tbl_pesanan.id_request AND tbl_request_custom.id_customer = tbl_pesanan.id_customer')
            ->where('tbl_pembayaran.id_pembayaran', $id_pembayaran)
            ->where('tbl_pesanan.tipe_pesanan', 'custom')
            ->where('tbl_pembayaran.jenis_pembayaran', 'pelunasan_custom')
            ->get()
            ->row();
    }

    public function update($id_pembayaran, $data)
    {
        return $this->db
            ->where('id_pembayaran', $id_pembayaran)
            ->update('tbl_pembayaran', $data);
    }

    public function update_pesanan($id_pesanan, $data)
    {
        return $this->db
            ->where('id_pesanan', $id_pesanan)
            ->update('tbl_pesanan', $data);
    }

    public function insert_notifikasi($data)
    {
        return $this->db->insert('tbl_notifikasi', $data);
    }

    // Alias untuk controller lama; hanya pembayaran terverifikasi.
    public function get_kwitansi($id_pembayaran)
    {
        return $this->get_kwitansi_pelunasan($id_pembayaran);
    }

    public function get_invoice_pelunasan($id_pembayaran)
    {
        if ((int) $id_pembayaran <= 0) {
            return NULL;
        }

        // Kasir wajib divalidasi oleh controller sebelum memanggil fungsi ini.
        $referensi = $this->get_by_id((int) $id_pembayaran);
        if (!$referensi) {
            return NULL;
        }
        $invoice = $this->db
            ->select('p.*, r.detail_custom, r.estimasi_harga,
                r.diskon_custom, r.estimasi_waktu, k.kategori_custom,
                u.nama_user, u.email, u.no_telepon, c.alamat,
                b.id_pembayaran, b.kode_pembayaran, b.jenis_pembayaran,
                b.metode_pembayaran, b.jumlah_bayar, b.bukti_pembayaran,
                b.status_pembayaran, b.tanggal_invoice,
                b.tanggal_pembayaran, b.tanggal_verifikasi, b.id_kasir')
            ->from('tbl_pesanan p')
            ->join('tbl_request_custom r', 'r.id_request = p.id_request AND r.id_customer = p.id_customer')
            ->join('tbl_custom k', 'k.id_custom = r.id_custom', 'left')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_users u', 'u.id_user = c.id_user')
            ->join('tbl_pembayaran b', 'b.id_pesanan = p.id_pesanan AND b.id_request = p.id_request')
            ->where('p.id_pesanan', (int) $referensi->id_pesanan)
            ->where('p.tipe_pesanan', 'custom')
            ->where('b.jenis_pembayaran', 'pelunasan_custom')
            ->where('b.tanggal_invoice IS NOT NULL', NULL, FALSE)
            ->where('b.jumlah_bayar >', 0)
            ->limit(2)
            ->get()->result();

        // Jangan memilih tagihan secara sembarang jika terdapat duplikasi.
        if (count($invoice) !== 1 || (int) $invoice[0]->id_pembayaran !== (int) $id_pembayaran) {
            return NULL;
        }
        $invoice = $invoice[0];

        $dp = $this->db
            ->where('id_pesanan', (int) $invoice->id_pesanan)
            ->where('id_request', (int) $invoice->id_request)
            ->where('jenis_pembayaran', 'uang_muka_custom')
            ->where('status_pembayaran', 'berhasil')
            ->limit(2)->get('tbl_pembayaran')->result();

        if (count($dp) !== 1 || (float) $dp[0]->jumlah_bayar <= 0) {
            return NULL;
        }
        $dp = $dp[0];
        $invoice->id_pembayaran_dp = $dp->id_pembayaran;
        $invoice->jumlah_dp = $dp->jumlah_bayar;
        $invoice->tanggal_verifikasi_dp = $dp->tanggal_verifikasi;
        $invoice->potongan = round((float) $invoice->estimasi_harga * (float) $invoice->diskon_custom / 100, 2);
        $invoice->no_invoice = sprintf('INV-PL-%06d', $invoice->id_pembayaran);
        // Nominal invoice tidak berubah ketika pembayaran berhasil.
        $invoice->nominal_invoice_pelunasan = $invoice->jumlah_bayar;
        $invoice->total_terbayar = round((float) $dp->jumlah_bayar +
            ($invoice->status_pembayaran === 'berhasil' ? (float) $invoice->jumlah_bayar : 0), 2);
        $invoice->sisa_tagihan = max(0, round((float) $invoice->total_bayar - $invoice->total_terbayar, 2));
        $invoice->nominal_sesuai = round((float) $invoice->total_bayar - (float) $dp->jumlah_bayar, 2)
            === round((float) $invoice->jumlah_bayar, 2);
        return $invoice;
    }

    // Satu transaksi untuk verifikasi, status pelunasan, dan notifikasi.
    public function verifikasi_pelunasan($id_pembayaran, $id_user, $status)
    {
        $gagal = array('success' => FALSE, 'message' => 'Verifikasi pelunasan gagal. Periksa data dan status pembayaran.');
        if ((int) $id_pembayaran <= 0 || (int) $id_user <= 0 ||
            !in_array($status, array('berhasil', 'ditolak'), TRUE)) {
            return $gagal;
        }
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        if (!$this->db->trans_begin()) {
            $this->db->db_debug = $debug;
            return $gagal;
        }
        try {
            $q = $this->db->select('k.id_kasir')->from('tbl_kasir k')
                ->join('tbl_users u', 'u.id_user = k.id_user')
                ->where('u.id_user', (int) $id_user)->where('u.role', 'kasir')
                ->where('u.status_akun', 'aktif')->limit(2)->get();
            if (!$q || $q->num_rows() !== 1) { throw new RuntimeException('Kasir tidak valid.'); }
            $kasir = $q->row();
            $q = $this->db->get_where('tbl_pembayaran', array('id_pembayaran' => (int) $id_pembayaran, 'jenis_pembayaran' => 'pelunasan_custom'));
            if (!$q || !$q->row()) { throw new RuntimeException('Tagihan tidak tersedia.'); }
            $id_pesanan = (int) $q->row()->id_pesanan;
            // Urutan lock sama dengan konfirmasi Customer: pesanan, lalu pembayaran.
            $q = $this->db->query('SELECT * FROM tbl_pesanan WHERE id_pesanan = ? FOR UPDATE', array($id_pesanan));
            if (!$q || !$q->row()) { throw new RuntimeException('Pesanan tidak tersedia.'); }
            $pesanan = $q->row();
            $q = $this->db->query('SELECT * FROM tbl_pembayaran WHERE id_pesanan = ? FOR UPDATE', array($id_pesanan));
            if (!$q) { throw new RuntimeException('Pembayaran tidak tersedia.'); }
            $rows = $q->result();
            $dp = array(); $pl = array();
            foreach ($rows as $r) {
                if ((int) $r->id_request !== (int) $pesanan->id_request) { throw new RuntimeException('Referensi tidak sesuai.'); }
                if ($r->jenis_pembayaran === 'uang_muka_custom') { $dp[] = $r; }
                elseif ($r->jenis_pembayaran === 'pelunasan_custom') { $pl[] = $r; }
                else { throw new RuntimeException('Jenis pembayaran tidak sesuai.'); }
            }
            if (count($dp) !== 1 || count($pl) !== 1 || (int) $pl[0]->id_pembayaran !== (int) $id_pembayaran ||
                $dp[0]->status_pembayaran !== 'berhasil' || (float) $dp[0]->jumlah_bayar <= 0 ||
                $pesanan->tipe_pesanan !== 'custom' || $pesanan->status_pesanan !== 'diproses' ||
                $pesanan->status_pelunasan !== 'belum_lunas') { throw new RuntimeException('Status transaksi tidak valid.'); }
            $b = $pl[0];
            if ($b->status_pembayaran !== 'menunggu_verifikasi' || !$b->tanggal_invoice ||
                (float) $b->jumlah_bayar <= 0 ||
                round((float) $dp[0]->jumlah_bayar + (float) $b->jumlah_bayar, 2) !== round((float) $pesanan->total_bayar, 2) ||
                !in_array($b->metode_pembayaran, array('cash','transfer'), TRUE) ||
                ($b->metode_pembayaran === 'transfer' && (!$b->bukti_pembayaran || !$b->tanggal_pembayaran)) ||
                !in_array($pesanan->metode_pengambilan, array('pickup','delivery'), TRUE) ||
                ($pesanan->metode_pengambilan === 'delivery' && (!trim((string) $pesanan->alamat_pengiriman) || !trim((string) $pesanan->ekspedisi)))) {
                throw new RuntimeException('Data konfirmasi tidak lengkap atau nominal tidak sesuai.');
            }
            $q = $this->db->select('c.id_user')->from('tbl_customer c')
                ->join('tbl_request_custom r', 'r.id_customer = c.id_customer')
                ->where('c.id_customer', $pesanan->id_customer)->where('r.id_request', $pesanan->id_request)->get();
            if (!$q || $q->num_rows() !== 1) { throw new RuntimeException('Customer tidak valid.'); }
            $customer = $q->row();
            $now = date('Y-m-d H:i:s');
            $data = array('status_pembayaran' => $status, 'id_kasir' => $kasir->id_kasir, 'tanggal_verifikasi' => $now);
            if ($b->metode_pembayaran === 'cash') { $data['tanggal_pembayaran'] = $status === 'berhasil' ? $now : NULL; }
            $ok = $this->db->where('id_pembayaran', $id_pembayaran)->where('status_pembayaran', 'menunggu_verifikasi')->update('tbl_pembayaran', $data);
            if (!$ok || $this->db->affected_rows() !== 1) { throw new RuntimeException('Pembayaran gagal diperbarui.'); }
            if ($status === 'berhasil') {
                $ok = $this->db->where('id_pesanan', $id_pesanan)->where('status_pelunasan', 'belum_lunas')->update('tbl_pesanan', array('status_pelunasan' => 'lunas'));
                if (!$ok || $this->db->affected_rows() !== 1) { throw new RuntimeException('Pesanan gagal diperbarui.'); }
            }
            $notif = array('id_user' => $customer->id_user, 'id_pesanan' => $id_pesanan,
                'id_request' => $pesanan->id_request, 'id_pembayaran' => $id_pembayaran,
                'target_role' => 'customer', 'jenis_notifikasi' => $status === 'berhasil' ? 'pembayaran_berhasil' : 'pembayaran_ditolak',
                'judul_notifikasi' => $status === 'berhasil' ? 'Pelunasan Custom Berhasil' : 'Pelunasan Custom Ditolak',
                'pesan_notifikasi' => 'Pelunasan pesanan '.$pesanan->kode_pesanan.($status === 'berhasil' ? ' telah diverifikasi.' : ' ditolak. Silakan konfirmasi ulang.'),
                'status_baca' => 'belum_dibaca');
            if (!$this->insert_notifikasi($notif)) { throw new RuntimeException('Notifikasi Customer gagal.'); }
            if ($status === 'berhasil') {
                $q = $this->db->distinct()->select('u.id_user')->from('tbl_users u')->join('tbl_admin a', 'a.id_user = u.id_user')
                    ->where('u.role', 'admin')->where('u.status_akun', 'aktif')->get();
                if (!$q || !$q->num_rows()) { throw new RuntimeException('Admin aktif tidak tersedia.'); }
                foreach ($q->result() as $admin) {
                    $notif['id_user'] = $admin->id_user;
                    $notif['target_role'] = 'admin';
                    $notif['pesan_notifikasi'] = 'Pesanan '.$pesanan->kode_pesanan.' telah lunas. Silakan atur pengiriman atau pengambilan.';
                    if (!$this->insert_notifikasi($notif)) { throw new RuntimeException('Notifikasi Admin gagal.'); }
                }
            }
            if (!$this->db->trans_status() || !$this->db->trans_commit()) { throw new RuntimeException('Transaksi gagal.'); }
            return array('success' => TRUE, 'message' => 'Hasil verifikasi berhasil disimpan.', 'id_pembayaran' => (int) $id_pembayaran, 'id_pesanan' => $id_pesanan);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Verifikasi pelunasan: '.$e->getMessage());
            return $gagal;
        } finally {
            $this->db->db_debug = $debug;
        }
    }

    // Hak akses Kasir wajib diperiksa oleh controller.
    public function get_kwitansi_pelunasan($id_pembayaran)
    {
        if ((int) $id_pembayaran <= 0) {
            return NULL;
        }
        $ref = $this->db->select('b.id_pesanan, uk.nama_user AS nama_kasir')
            ->from('tbl_pembayaran b')
            ->join('tbl_pesanan p', 'p.id_pesanan = b.id_pesanan AND p.id_request = b.id_request')
            ->join('tbl_customer c', 'c.id_customer = p.id_customer')
            ->join('tbl_kasir ks', 'ks.id_kasir = b.id_kasir')
            ->join('tbl_users uk', 'uk.id_user = ks.id_user')
            ->where('b.id_pembayaran', (int) $id_pembayaran)
            ->where('p.tipe_pesanan', 'custom')
            ->where('b.jenis_pembayaran', 'pelunasan_custom')
            ->where('b.status_pembayaran', 'berhasil')
            ->get()->row();
        if (!$ref) {
            return NULL;
        }
        // Gunakan perhitungan invoice yang sama, termasuk pemeriksaan tagihan ganda.
        $data = $this->get_invoice_pelunasan((int) $id_pembayaran);
        if (!$data || (int) $data->id_pembayaran !== (int) $id_pembayaran ||
            $data->status_pembayaran !== 'berhasil' ||
            $data->status_pelunasan !== 'lunas' || !$data->nominal_sesuai ||
            (float) $data->sisa_tagihan !== 0.0 ||
            empty($data->tanggal_pembayaran) || empty($data->tanggal_verifikasi) ||
            !in_array($data->metode_pembayaran, array('cash', 'transfer'), TRUE)) {
            return NULL;
        }
        $data->nama_kasir = $ref->nama_kasir;
        $data->total_pesanan = $data->total_bayar;
        $data->nominal_pelunasan = $data->jumlah_bayar;
        $data->no_kwitansi = sprintf('KWT-PL-%06d', $data->id_pembayaran);
        return $data;
    }

}
