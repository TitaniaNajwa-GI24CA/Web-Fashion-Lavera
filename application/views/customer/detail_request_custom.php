<?php
$this->load->view('layouts/header');
$r = $request;
$approved = in_array($r->status_request, ['Disetujui', 'Menunggu Uang Muka', 'Uang Muka Terverifikasi'], TRUE);
$ordered = !empty($r->id_pesanan) && $r->status_dp === 'berhasil';
$has_invoice = !empty($r->id_pembayaran_dp);
$lvTanggalValidasi = NULL;
$lvTanggalSelesai = NULL;
if (($approved || $ordered) && !empty($r->tanggal_validasi)) {
    $rawDate = substr((string) $r->tanggal_validasi, 0, 10);
    $dateValidasi = DateTimeImmutable::createFromFormat('!Y-m-d', $rawDate);
    if ($dateValidasi && $dateValidasi->format('Y-m-d') === $rawDate) {
        $lvTanggalValidasi = $dateValidasi->format('d M Y');
        if ((int) $r->estimasi_waktu > 0) {
            $lvTanggalSelesai = $dateValidasi->modify('+' . (int) $r->estimasi_waktu . ' days')->format('d M Y');
        }
    }
}
$rupiah = function ($value) {
    return $value === NULL ? 'Belum ditentukan' : 'Rp ' . number_format((float) $value, ((float) $value == floor((float) $value) ? 0 : 2), ',', '.');
};
$dp_labels = [
    'belum_bayar' => 'Belum dibayar',
    'menunggu_verifikasi' => 'Menunggu verifikasi',
    'ditolak' => 'Pembayaran ditolak',
    'berhasil' => 'DP terverifikasi'
];
?>
<style>
.lv-request-detail {
    min-height: 100vh;
    padding: 44px 20px 64px;
    background: url('<?= base_url('assets/img/background.png') ?>') center top / cover no-repeat;
    font-family: 'Lato', sans-serif;
    color: #624b46;
}
.lv-request-detail * { box-sizing: border-box; }
.lv-request-detail .rd-wrap { max-width: 1160px; margin: auto; }
.lv-request-detail h1, .lv-request-detail h2 { font-family: 'Playfair Display', serif; margin: 0 0 14px; }
.lv-request-detail .rd-muted { color: #947b76; font-size: 14px; }
.lv-request-detail .rd-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 24px; }
.lv-request-detail .rd-grid { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); gap: 20px; align-items: stretch; }
.lv-request-detail .rd-left { display: flex; flex-direction: column; gap: 20px; }
/* Ratakan batas bawah kartu Referensi Desain dengan kartu Status & Penawaran. */
.lv-request-detail .rd-left > .rd-card:last-child { flex: 1 0 auto; }

.lv-request-detail .rd-card { background: #fffdfc; border: 1px solid #eedde1; border-radius: 20px; padding: 24px; box-shadow: 0 5px 20px #805a5010; min-width: 0; }
.lv-request-detail .rd-designs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
.lv-request-detail .rd-photo { display: block; width: 100%; aspect-ratio: 1 / 1; background: #f8edf0; border-radius: 12px; overflow: hidden; }
.lv-request-detail .rd-photo img { display: block; width: 100%; height: 100%; object-fit: contain; object-position: center center; }
.lv-request-detail .rd-designs figure { margin: 0; min-width: 0; }
.lv-request-detail figcaption { text-align: center; margin-top: 8px; }
.lv-request-detail .rd-line { display: flex; justify-content: space-between; gap: 14px; padding: 12px 0; border-bottom: 1px solid #f0e4e5; overflow-wrap: anywhere; }
.lv-request-detail .rd-line strong { text-align: right; }
.lv-request-detail .rd-detail { white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.7; }
.lv-request-detail .rd-status { display: inline-block; padding: 8px 14px; border-radius: 24px; background: #f9eddb; color: #906a32; }
.lv-request-detail .rd-approved { background: #e7f1e8; color: #487354; }
.lv-request-detail .rd-rejected { background: #f8e4e5; color: #a34c59; }
.lv-request-detail .rd-total { background: #faf0f3; padding: 16px; border-radius: 12px; margin: 16px 0; }
.lv-request-detail .rd-btn { display: inline-flex; justify-content: center; align-items: center; padding: 12px 20px; border: 1px solid #dfbdc9; border-radius: 24px; background: #fff; color: #92566e; text-decoration: none; font: inherit; }
.lv-request-detail .rd-primary { background: #b77b90; border-color: #b77b90; color: #fff; width: 100%; margin-top: 16px; }
.lv-request-detail .rd-note { background: #faf0f3; padding: 14px; border-radius: 12px; line-height: 1.6; margin-top: 16px; }
.lv-request-detail .rd-disabled { opacity: .55; cursor: not-allowed; }
@media (max-width: 800px) {
    .lv-request-detail .rd-grid { grid-template-columns: 1fr; }
    .lv-request-detail .rd-left > .rd-card:last-child { flex: 0 0 auto; }
}
@media (max-width: 480px) {
    .lv-request-detail .rd-card { padding: 16px; }
    .lv-request-detail .rd-designs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
<main class="lv-request-detail">
    <div class="rd-wrap">
        <div class="rd-top">
            <div>
                <h1>Detail Request Custom</h1>
                <p class="rd-muted">REQ-<?= str_pad((string) $r->id_request, 6, '0', STR_PAD_LEFT) ?> · <?= html_escape(date('d/m/Y H:i', strtotime($r->tanggal_request))) ?></p>
            </div>
            <a class="rd-btn" href="<?= site_url('riwayat-pesanan') . '?filter=custom&subfilter=request' ?>">Kembali ke Riwayat Request</a>
        </div>
        <div class="rd-grid">
            <div class="rd-left">
                <section class="rd-card">
                    <h2>Informasi Pengajuan</h2>
                    <div class="rd-line"><span>Nama Customer</span><strong><?= html_escape($customer->nama_user) ?></strong></div>
                    <div class="rd-line"><span>No. Telepon</span><strong><?= html_escape($customer->no_telepon) ?></strong></div>
                    <div class="rd-line"><span>Kategori Custom</span><strong><?= html_escape($r->kategori_custom) ?></strong></div>
                    <h2 style="margin-top:20px">Detail Desain</h2>
                    <p class="rd-detail"><?= html_escape($r->detail_custom) ?></p>
                </section>
                <section class="rd-card">
                    <h2>Referensi Desain</h2>
                    <div class="rd-designs">
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                            <?php $field = 'desain_' . $i; ?>
                            <?php if (!empty($r->$field)): ?>
                                <?php $url = base_url('assets/img/request_custom/' . rawurlencode(basename($r->$field))); ?>
                                <figure>
                                    <a class="rd-photo" href="<?= html_escape($url) ?>" target="_blank" rel="noopener noreferrer">
                                        <img src="<?= html_escape($url) ?>" alt="Referensi desain <?= $i ?>">
                                    </a>
                                    <figcaption class="rd-muted">Desain <?= $i ?></figcaption>
                                </figure>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <?php if (empty($r->desain_1) && empty($r->desain_2) && empty($r->desain_3)): ?>
                        <p class="rd-muted">Tidak ada referensi desain tersimpan.</p>
                    <?php endif; ?>
                </section>
            </div>
            <section class="rd-card">
                <h2>Status &amp; Penawaran</h2>
                <span class="rd-status <?= $ordered || $approved ? 'rd-approved' : ($r->status_request === 'Ditolak' ? 'rd-rejected' : '') ?>"><?= html_escape($ordered ? 'Menjadi Pesanan' : $r->status_request) ?></span>
                <?php if ($approved || $ordered): ?>
                    <div class="rd-line"><span>Estimasi pengerjaan</span><strong><?= $r->estimasi_waktu === NULL ? 'Belum ditentukan' : (int) $r->estimasi_waktu . ' hari' ?></strong></div>
                    <div class="rd-line"><span>Tanggal validasi</span><strong><?= html_escape($lvTanggalValidasi ?: 'Belum tersedia') ?></strong></div>
                    <div class="rd-total">
                        <span>Estimasi tanggal selesai</span>
                        <h2 style="margin:8px 0 0;color:#9b4f6b"><?= html_escape($lvTanggalSelesai ?: 'Belum tersedia') ?></h2>
                        <p class="rd-muted" style="margin:8px 0 0">Dihitung sejak request disetujui admin.</p>
                    </div>
                    <div class="rd-line"><span>Estimasi harga</span><strong><?= $rupiah($r->estimasi_harga) ?></strong></div>
                    <div class="rd-line"><span>Diskon</span><strong><?= html_escape($r->diskon_custom) ?>%</strong></div>
                    <div class="rd-line"><span>Nominal diskon</span><strong><?= $rupiah($r->estimasi_harga === NULL || $r->total_setelah_diskon === NULL ? NULL : (float) $r->estimasi_harga - (float) $r->total_setelah_diskon) ?></strong></div>
                    <div class="rd-total">
                        <span>Total harga setelah diskon</span>
                        <h2 style="margin:8px 0 0"><?= $rupiah($r->total_setelah_diskon) ?></h2>
                    </div>
                    <div class="rd-line"><span>Tagihan uang muka</span><strong><?= $rupiah($has_invoice ? $r->nominal_invoice_dp : $r->uang_muka) ?></strong></div>
                    <div class="rd-line"><span>Sisa pelunasan setelah DP dibayar</span><strong><?= $rupiah($r->estimasi_pelunasan) ?></strong></div>
                    <div class="rd-line"><span>Status DP</span><strong><?= html_escape(isset($dp_labels[$r->status_dp]) ? $dp_labels[$r->status_dp] : 'Tagihan belum tersedia') ?></strong></div>
                    <?php if ($ordered): ?>
                        <a class="rd-btn rd-primary" href="<?= site_url('pesanan/detail/' . (int) $r->id_pesanan) ?>">Lihat Pesanan</a>
                    <?php else: ?>
                        <?php if ($has_invoice): ?>
                            <a class="rd-btn rd-primary" href="<?= site_url('request_custom/invoice_dp/' . (int) $r->id_request) ?>">
                                Lihat Invoice Uang Muka
                            </a>
                            <?php if ($r->status_dp === 'menunggu_verifikasi'): ?>
                                <p class="rd-note">Pembayaran sedang diperiksa oleh kasir.</p>
                            <?php elseif ($r->status_dp === 'ditolak'): ?>
                                <p class="rd-note">Pembayaran ditolak. Silakan cek invoice untuk informasi pembayaran.</p>
                            <?php elseif ($r->status_dp === 'berhasil'): ?>
                                <p class="rd-note">DP terverifikasi, tetapi data pesanan belum tersedia. Hubungi admin.</p>
                            <?php else: ?>
                                <p class="rd-note">Pesanan terbentuk setelah uang muka berhasil diverifikasi.</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="rd-note">Tagihan uang muka belum tersedia. Hubungi admin jika diperlukan.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php elseif ($r->status_request === 'Ditolak'): ?>
                    <p class="rd-note">Request ini tidak disetujui oleh admin.</p>
                <?php else: ?>
                    <p class="rd-note">Admin sedang memeriksa pengajuanmu. Harga, diskon, estimasi waktu dan uang muka akan tersedia setelah validasi.</p>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>
<?php $this->load->view('layouts/footer'); ?>
