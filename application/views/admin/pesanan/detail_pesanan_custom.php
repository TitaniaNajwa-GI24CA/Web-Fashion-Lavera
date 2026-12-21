<?php
$dp_berhasil = $pesanan->status_pembayaran === 'berhasil';
$ada_tagihan = !empty($pesanan->id_pembayaran_pelunasan);
$lunas = $pesanan->status_pelunasan === 'lunas';
$mulai = $dp_berhasil && $pesanan->status_pesanan === 'pending' && !$ada_tagihan && !$lunas;
$selesai = $dp_berhasil && $pesanan->status_pesanan === 'diproses' && !$ada_tagihan && !$lunas;
                            $siap_pemenuhan = $dp_berhasil && $ada_tagihan && $lunas &&
                                $pesanan->status_pembayaran_pelunasan === 'berhasil' &&
                                round((float) $pesanan->total_terbayar, 2) === round((float) $pesanan->total_bayar, 2) && empty($pesanan->tanggal_selesai);
                            $kirim = $siap_pemenuhan && $pesanan->status_pesanan === 'diproses' && $pesanan->metode_pengambilan === 'delivery' && trim((string) $pesanan->alamat_pengiriman) !== '' && trim((string) $pesanan->ekspedisi) !== '';
                            $pickup = $siap_pemenuhan && $pesanan->status_pesanan === 'diproses' && $pesanan->metode_pengambilan === 'pickup';
                            $ambil = $siap_pemenuhan && $pesanan->status_pesanan === 'siap_diambil' && $pesanan->metode_pengambilan === 'pickup';

$status_tampil = $pesanan->metode_pengambilan === 'pickup' && $pesanan->status_pesanan === 'dikirim' ? 'Sudah Diserahkan' : $pesanan->status_pesanan;
if ($status_tampil === 'diproses' && $ada_tagihan && $lunas) {
    $status_tampil = 'Lunas - Menunggu Pengambilan/Pengiriman';
} elseif ($status_tampil === 'diproses' && $ada_tagihan && !$lunas) {
    $status_tampil = $pesanan->status_pembayaran_pelunasan === 'menunggu_verifikasi' ? 'Menunggu Verifikasi Kasir' : 'Menunggu Pelunasan';
}
$rupiah = function($nilai) { return 'Rp '.number_format((float)$nilai, 0, ',', '.'); };

// Estimasi dihitung dari tanggal invoice DP saat request disetujui admin.
$estimasi_selesai = 'Belum tersedia';
if (!empty($pesanan->tanggal_invoice_dp) && !empty($pesanan->estimasi_waktu) && (int)$pesanan->estimasi_waktu > 0) {
    $tanggal_awal = substr((string)$pesanan->tanggal_invoice_dp, 0, 10);
    $awal = DateTime::createFromFormat('!Y-m-d', $tanggal_awal);
    if ($awal && $awal->format('Y-m-d') === $tanggal_awal) {
        $estimasi_selesai = $awal->modify('+' . (int)$pesanan->estimasi_waktu . ' days')->format('d M Y');
    }
}
$pesanan_selesai = $pesanan->status_pesanan === 'selesai';
$tanggal_pesanan_selesai = 'Belum tersedia';
if ($pesanan_selesai && !empty($pesanan->tanggal_selesai)) {
    $waktu_selesai = strtotime($pesanan->tanggal_selesai);
    if ($waktu_selesai !== false && substr((string)$pesanan->tanggal_selesai, 0, 10) !== '0000-00-00') {
        $tanggal_pesanan_selesai = date('d M Y H:i', $waktu_selesai) . ' WIB';
    }
}
?>
<div class="admin-detail-wrapper lv-custom-detail">

    <div class="detail-order-header">
        <div>
            <p>Detail Pesanan Custom</p>
            <h1><?= html_escape($pesanan->kode_pesanan); ?></h1>
            <span><?= date('d F Y H:i', strtotime($pesanan->tanggal_pesanan)); ?> WIB</span>
        </div>

        <div class="detail-status-group">
            <span class="payment-status <?= strtolower($pesanan->status_pembayaran ?? 'belum_bayar'); ?>">
                <?= ucwords(str_replace('_',' ', $pesanan->status_pembayaran ?? 'belum_bayar')); ?>
            </span>

            <span class="order-status <?= strtolower($pesanan->status_pesanan); ?>">
                <?= html_escape(ucwords(str_replace('_',' ', $status_tampil))); ?>
            </span>
        </div>
    </div>

    <div class="detail-order-grid">

        <div class="detail-main-card">
            <h3>Desain Custom</h3>

            <div class="detail-product-box">
                <div class="lv-custom-designs">
                    <?php foreach (array($pesanan->desain_1, $pesanan->desain_2, $pesanan->desain_3) as $i => $gambar): ?>
                        <?php if (!empty($gambar)): ?>
                            <a href="<?= html_escape(base_url('assets/img/request_custom/'.rawurlencode(basename($gambar)))); ?>" target="_blank" rel="noopener noreferrer">
                                <img src="<?= html_escape(base_url('assets/img/request_custom/'.rawurlencode(basename($gambar)))); ?>" alt="Desain <?= $i+1; ?>">
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="lv-custom-design-info">
                    <h2><?= html_escape($pesanan->kategori_custom); ?></h2>
                    <p>Estimasi Harga: Rp <?= number_format($pesanan->estimasi_harga,0,',','.'); ?></p>
                    <p>Diskon Custom: <?= html_escape($pesanan->diskon_custom); ?>%</p>
                    <div class="lv-custom-date">
                        <span><?= $pesanan_selesai ? 'Tanggal Pesanan Selesai' : 'Estimasi Selesai'; ?></span>
                        <strong><?= html_escape($pesanan_selesai ? $tanggal_pesanan_selesai : $estimasi_selesai); ?></strong>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <div class="detail-info-grid">

        <div class="detail-info-card">
            <h3>Data Customer</h3>

            <div class="info-row">
                <span>Nama</span>
                <b><?= html_escape($pesanan->nama_user); ?></b>
            </div>

            <div class="info-row">
                <span>Email</span>
                <b><?= html_escape($pesanan->email); ?></b>
            </div>

            <div class="info-row">
                <span>No. Telepon</span>
                <b><?= html_escape($pesanan->no_telepon); ?></b>
            </div>

            <div class="info-row lv-full-value">
                <span>Alamat</span>
                <b><?= html_escape($pesanan->alamat); ?></b>
            </div>
        </div>

        <div class="detail-info-card">
            <h3>Detail Request</h3>

            <div class="info-row">
                <span>Kategori</span>
                <b><?= html_escape($pesanan->kategori_custom); ?></b>
            </div>

            <div class="info-row">
                <span>Tanggal Request</span>
                <b><?= date('d F Y H:i', strtotime($pesanan->tanggal_request)); ?></b>
            </div>

            <div class="info-row lv-full-value">
                <span>Detail Custom</span>
                <b><?= html_escape($pesanan->detail_custom); ?></b>
            </div>
        </div>

    </div>

    <div class="lv-custom-fulfill-grid">
        <div class="detail-info-card lv-payment-card">
            <h3>Informasi Pembayaran</h3>

            <div class="lv-payment-totals">
                <div class="info-row">
                    <span>Total Custom</span>
                    <b><?= $rupiah($pesanan->total_bayar); ?></b>
                </div>
                <div class="info-row">
                    <span>Total Terbayar</span>
                    <b><?= $rupiah($pesanan->total_terbayar); ?></b>
                </div>
                <div class="info-row">
                    <span>Sisa Pelunasan</span>
                    <b><?= $rupiah($pesanan->sisa_tagihan); ?></b>
                </div>
                <div class="info-row">
                    <span>Status Pelunasan</span>
                    <b><?= $lunas ? 'Lunas' : 'Belum Lunas'; ?></b>
                </div>
            </div>

            <div class="lv-payment-section">
                <h4>Uang Muka (DP)</h4>
                <div class="info-row">
                    <span>Kode Pembayaran</span>
                    <b><?= html_escape($pesanan->kode_pembayaran ?? '-'); ?></b>
                </div>
                <div class="info-row">
                    <span>Metode</span>
                    <b><?= html_escape(ucfirst($pesanan->metode_pembayaran ?? '-')); ?></b>
                </div>
                <div class="info-row">
                    <span>Nominal DP</span>
                    <b><?= isset($pesanan->jumlah_bayar) ? $rupiah($pesanan->jumlah_bayar) : '-'; ?></b>
                </div>
                <div class="info-row">
                    <span>Status Pembayaran</span>
                    <b><?= html_escape(ucwords(str_replace('_', ' ', $pesanan->status_pembayaran ?? 'belum_bayar'))); ?></b>
                </div>
            </div>

            <div class="lv-payment-section">
                <h4>Pelunasan</h4>
                <?php if ($ada_tagihan): ?>
                    <div class="info-row">
                        <span>Nominal Invoice</span>
                        <b><?= $rupiah($pesanan->nominal_pelunasan); ?></b>
                    </div>
                    <div class="info-row">
                        <span>Status Pembayaran</span>
                        <b><?= html_escape(ucwords(str_replace('_', ' ', $pesanan->status_pembayaran_pelunasan ?? 'belum_bayar'))); ?></b>
                    </div>
                <?php else: ?>
                    <div class="info-row">
                        <span>Nominal Invoice</span>
                        <b>-</b>
                    </div>
                    <div class="info-row">
                        <span>Status Pembayaran</span>
                        <b>Belum ada tagihan</b>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <div class="detail-info-card">
        <h3>Informasi Pengambilan Pesanan</h3>
        <div class="info-row"><span>Metode Pengambilan</span><b><?= html_escape($pesanan->metode_pengambilan === 'pickup' ? 'Pickup' : ($pesanan->metode_pengambilan === 'delivery' ? 'Delivery' : 'Belum dipilih')); ?></b></div>
        <?php if ($pesanan->metode_pengambilan === 'delivery'): ?>
            <div class="info-row lv-full-value"><span>Alamat Pengiriman</span><b><?= nl2br(html_escape($pesanan->alamat_pengiriman ?? '-')); ?></b></div>
            <div class="info-row"><span>Ekspedisi</span><b><?= html_escape($pesanan->ekspedisi ?? '-'); ?></b></div>
            <div class="info-row"><span>Nomor Resi</span><b><?= html_escape($pesanan->no_resi ?: '-'); ?></b></div>
        <?php elseif ($pesanan->metode_pengambilan === 'pickup'): ?>
            <div class="info-row"><span>Lokasi Pengambilan</span><b>Toko Lavéra</b></div>
        <?php endif; ?>
    </div>

    </div>

    <div class="detail-action-bottom lv-custom-footer">
        <a href="<?= base_url('admin/pesanan-custom'); ?>" class="lv-custom-btn lv-custom-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <?php if ($mulai || $selesai): ?>
            <?= form_open('admin/pesanan_custom/'.($mulai ? 'mulai_produksi' : 'selesaikan_produksi'), array('onsubmit' => $mulai ? "return confirm('Mulai produksi pesanan ini?');" : "return confirm('Selesaikan produksi dan terbitkan tagihan pelunasan?');")); ?>
                <input type="hidden" name="id_pesanan" value="<?= (int)$pesanan->id_pesanan; ?>">
                <button type="submit" class="lv-custom-btn lv-custom-primary"><i class="fa-solid <?= $mulai ? 'fa-play' : 'fa-check'; ?>" aria-hidden="true"></i> <?= $mulai ? 'Mulai Produksi' : 'Selesai Produksi'; ?></button>
            <?= form_close(); ?>
        <?php elseif ($ada_tagihan && !$lunas): ?>
            <span class="lv-custom-wait"><?= html_escape($status_tampil); ?></span>
        <?php endif; ?>
        <?php if ($kirim): ?>
            <button type="button" class="lv-custom-btn lv-custom-primary open-custom-resi-modal"
                data-id="<?= (int) $pesanan->id_pesanan; ?>"
                data-kode="<?= html_escape($pesanan->kode_pesanan); ?>"
                data-ekspedisi="<?= html_escape($pesanan->ekspedisi); ?>">
                <i class="fa-solid fa-truck" aria-hidden="true"></i> Kirim Pesanan
            </button>
        <?php elseif ($pickup || $ambil): ?>
            <form method="post" action="<?= site_url('admin/pesanan_custom/'.($pickup ? 'siap_diambil' : 'konfirmasi_pengambilan')); ?>" onsubmit="return confirm(this.dataset.confirm);" data-confirm="<?= $pickup ? 'Pesanan sudah siap diambil?' : 'Pastikan customer telah mengambil pesanan. Konfirmasi penyerahan?' ?>">
                <input type="hidden" name="id_pesanan" value="<?= (int) $pesanan->id_pesanan; ?>">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                <?php endif; ?>
                <button type="submit" class="lv-custom-btn lv-custom-primary">
                    <i class="fa-solid <?= $pickup ? 'fa-box' : 'fa-check'; ?>" aria-hidden="true"></i> <?= $pickup ? 'Siap Diambil' : 'Konfirmasi Penyerahan'; ?>
                </button>
            </form>
        <?php endif; ?>
        <?php if ($pesanan->status_pesanan === 'dikirim'): ?>
            <span class="lv-custom-wait">Menunggu konfirmasi penerimaan Customer.</span>
        <?php endif; ?>
        <?php if ($lunas && $dp_berhasil && $ada_tagihan
            && $pesanan->status_pesanan === 'selesai'
            && $pesanan->status_pembayaran_pelunasan === 'berhasil'
            && !empty($pesanan->tanggal_selesai)
            && round((float) $pesanan->total_terbayar, 2) === round((float) $pesanan->total_bayar, 2)): ?>
            <a href="<?= site_url('admin/pesanan_custom/lihat_nota/'.(int)$pesanan->id_pesanan); ?>" target="_blank" rel="noopener noreferrer" class="lv-custom-btn lv-custom-primary"><i class="fa-solid fa-print"></i> Lihat Nota Penjualan</a>
        <?php endif; ?>
    </div>

</div>

<?php if ($kirim): ?>
<div class="produk-modal" id="customResiModal">
    <div class="produk-modal-box" role="dialog" aria-modal="true" aria-labelledby="customResiTitle">
        <button class="close-produk-modal" id="closeCustomResiModal" type="button" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo" alt="Lavera">
            <h2 id="customResiTitle">Kirim Pesanan Custom</h2>
            <p>Masukkan nomor resi pengiriman pesanan customer.</p>
        </div>
        <form action="<?= site_url('admin/pesanan_custom/kirim_pesanan'); ?>" method="post" id="customResiForm">
            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <?php endif; ?>
            <input type="hidden" name="id_pesanan" id="customResiId">
            <div class="produk-modal-grid">
                <div class="produk-input-group produk-full"><label for="customResiKode">Kode Pesanan</label><input id="customResiKode" readonly></div>
                <div class="produk-input-group produk-full"><label for="customResiMetode">Metode Pengambilan</label><input id="customResiMetode" value="Delivery" readonly></div>
                <div class="produk-input-group produk-full"><label for="customResiEkspedisi">Ekspedisi</label><input id="customResiEkspedisi" readonly></div>
                <div class="produk-input-group produk-full"><label for="customResiNomor">Nomor Resi *</label><input type="text" name="no_resi" id="customResiNomor" maxlength="100" required><small>Masukkan nomor resi yang diberikan pihak ekspedisi secara manual.</small></div>
            </div>
            <button type="submit" class="produk-submit-btn"><i class="fa-solid fa-truck"></i> Kirim Pesanan</button>
        </form>
    </div>
</div>
<script>
(function () {
    const modal = document.getElementById('customResiModal');
    const form = document.getElementById('customResiForm');
    const resi = document.getElementById('customResiNomor');
    let opener = null;
    function closeModal() { modal.classList.remove('active'); if (opener) opener.focus(); }
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.open-custom-resi-modal');
        if (!btn) return;
        opener = btn;
        document.getElementById('customResiId').value = btn.dataset.id;
        document.getElementById('customResiKode').value = btn.dataset.kode;
        document.getElementById('customResiEkspedisi').value = btn.dataset.ekspedisi;
        resi.value = '';
        resi.setCustomValidity('');
        modal.classList.add('active');
        resi.focus();
    });
    document.getElementById('closeCustomResiModal').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('active')) closeModal(); });
    resi.addEventListener('input', function () { resi.setCustomValidity(''); });
    form.addEventListener('submit', function (e) {
        resi.value = resi.value.trim();
        if (!resi.value) { e.preventDefault(); resi.setCustomValidity('Nomor resi wajib diisi.'); resi.reportValidity(); return; }
        if (!confirm('Pastikan pesanan sudah diserahkan kepada ekspedisi. Kirim pesanan ini?')) { e.preventDefault(); return; }
        form.querySelector('button[type="submit"]').disabled = true;
    });
})();
</script>

<?php endif; ?>

<style>
.lv-custom-actions, .lv-custom-footer * { box-sizing: border-box; }
.lv-custom-actions.produk-action {
    display:flex !important;
    flex-direction:column;
    align-items:stretch !important;
    justify-content:center;
    gap:7px;
    min-width:155px;
    width:100%;
}
.lv-custom-actions form, .lv-custom-footer form { margin:0 !important; padding:0; }
.lv-custom-actions form { width:100%; }
.lv-custom-actions .lv-custom-btn, .lv-custom-footer .lv-custom-btn {
    display:inline-flex !important;
    align-items:center;
    justify-content:center;
    font:inherit;
    font-size:13px;
    font-weight:600;
    line-height:1.35;
    text-align:center;
    text-decoration:none;
    white-space:normal;
    gap:8px;
    min-height:38px;
    padding:8px 12px;
    border-radius:9px;
    cursor:pointer;
    box-sizing:border-box;
}
.lv-custom-actions .lv-custom-btn { width:100%; }
.lv-custom-btn i { flex:0 0 auto; }
.lv-custom-actions .lv-custom-primary, .lv-custom-footer .lv-custom-primary {
    background:#a65b78;
    color:#fff;
    border:1px solid #a65b78;
}
.lv-custom-actions .lv-custom-primary:hover, .lv-custom-footer .lv-custom-primary:hover { background:#88455f; border-color:#88455f; }
.lv-custom-actions .lv-custom-secondary, .lv-custom-footer .lv-custom-secondary {
    background:#fff;
    color:#99546e;
    border:1px solid #e6c7d2;
}
.lv-custom-actions .lv-custom-secondary:hover, .lv-custom-footer .lv-custom-secondary:hover { background:#f9edf1; }
.lv-custom-footer.detail-action-bottom {
    display:flex !important;
    flex-wrap:wrap;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-top:20px;
}
.lv-custom-footer .lv-custom-btn { min-height:42px; min-width:150px; padding:10px 20px; }
.lv-custom-footer .lv-custom-wait {
    color:#8a6573;
    font-size:13px;
    text-align:right;
}
#customResiModal.active {
    position:fixed !important;
    inset:0 !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    padding:14px;
    box-sizing:border-box;
    overflow:hidden;
}
#customResiModal .produk-modal-box {
    position:relative;
    inset:auto;
    transform:none;
    margin:0;
    width:min(540px, 100%);
    max-width:100%;
    max-height:calc(100vh - 28px);
    max-height:calc(100dvh - 28px);
    overflow-y:auto;
    box-sizing:border-box;
    scrollbar-width:none;
}
#customResiModal .produk-modal-box::-webkit-scrollbar { display:none; width:0; }
@media (max-width:600px) {
    .lv-custom-footer.detail-action-bottom { flex-direction:column; align-items:stretch; }
    .lv-custom-footer form, .lv-custom-footer .lv-custom-btn { width:100%; }
    .lv-custom-footer .lv-custom-wait { text-align:center; }
}
</style>

<style>
/* Layout detail pesanan custom: setiap kartu independen, tanpa border bertumpuk. */
.lv-custom-detail.admin-detail-wrapper {
    display: flex;
    flex-direction: column;
    gap: 18px;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}
.lv-custom-detail *, .lv-custom-detail *::before, .lv-custom-detail *::after { box-sizing: border-box; }
.lv-custom-detail .detail-order-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    width: 100%;
    min-width: 0;
    margin: 0;
    padding: 20px;
    border: 1px solid #eadde1;
    border-radius: 16px;
    background: #fffafa;
}
.lv-custom-detail .detail-order-header > div { min-width: 0; }
.lv-custom-detail .detail-order-header h1 {
    font-family: 'Poppins', Arial, sans-serif !important;
    font-size: clamp(16px, 1.5vw, 21px) !important;
    font-weight: 600 !important;
    letter-spacing: 0;
    margin: 5px 0;
    overflow-wrap: anywhere;
}
.lv-custom-detail .detail-status-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    min-width: 0;
    max-width: 100%;
}
.lv-custom-detail .detail-status-group > span {
    max-width: 100%;
    white-space: normal;
    overflow-wrap: anywhere;
    text-align: center;
}
.lv-custom-detail .detail-order-grid,
.lv-custom-detail .detail-info-grid,
.lv-custom-detail .lv-custom-fulfill-grid {
    display: grid !important;
    gap: 18px;
    align-items: stretch;
    width: 100%;
    min-width: 0;
    margin: 0 !important;
    padding: 0;
}
.lv-custom-detail .detail-order-grid { grid-template-columns: minmax(0, 1fr) !important; }
.lv-custom-detail .detail-info-grid { grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); }
.lv-custom-detail .lv-custom-fulfill-grid { grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); }
.lv-custom-detail .detail-main-card,
.lv-custom-detail .detail-side-card,
.lv-custom-detail .detail-info-card {
    position: relative;
    float: none;
    min-width: 0;
    max-width: 100%;
    width: 100% !important;
    height: auto;
    min-height: 0;
    margin: 0 !important;
    padding: 22px;
    border: 1px solid #eadde1;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 14px rgba(125,72,90,.04);
    overflow-wrap: anywhere;
}
.lv-custom-detail .detail-main-card h3,
.lv-custom-detail .detail-side-card h3,
.lv-custom-detail .detail-info-card h3 {
    margin: 0 0 16px;
    font-size: 20px;
    line-height: 1.35;
}
.lv-custom-detail .detail-product-box {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 16px;
    min-width: 0;
    width: 100%;
    margin: 0;
    padding: 0;
    border: 0;
    background: transparent;
}
.lv-custom-detail .detail-product-box > div { min-width: 0; }
.lv-custom-detail .detail-product-box h2 { margin: 0 0 8px; overflow-wrap: anywhere; }
.lv-custom-detail .detail-product-box p { margin: 4px 0; line-height: 1.5; }
.lv-custom-detail .lv-custom-designs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 105px),1fr));
    gap: 10px;
    width: 100%;
}
.lv-custom-detail .lv-custom-designs a {
    display: block;
    min-width: 0;
    aspect-ratio: 1 / 1;
    border: 1px solid #f0e1e6;
    border-radius: 10px;
    background: #faf3f5;
    overflow: hidden;
}
.lv-custom-detail .lv-custom-designs img {
    width: 100%;
    height: 100%;
    max-width: 100%;
    object-fit: contain;
    display: block;
    border: 0;
    border-radius: 0;
    margin: 0;
}
.lv-custom-detail .info-row,
.lv-custom-detail .summary-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
    gap: 10px;
    align-items: start;
    min-width: 0;
    width: 100%;
    margin: 0;
    padding: 11px 0;
    border: 0;
    border-bottom: 1px solid #f0e4e8;
    line-height: 1.5;
}
.lv-custom-detail .info-row > *,
.lv-custom-detail .summary-row > * {
    min-width: 0;
    max-width: 100%;
    overflow-wrap: anywhere;
    white-space: normal;
    margin: 0;
}
.lv-custom-detail .info-row > b,
.lv-custom-detail .summary-row > b { text-align: right; }
.lv-custom-detail .info-row:last-child,
.lv-custom-detail .summary-row:last-child { border-bottom: 0; }
.lv-custom-detail .info-row.lv-full-value {
    grid-template-columns: minmax(0, 1fr);
    gap: 5px;
}
.lv-custom-detail .info-row.lv-full-value > b { text-align: left; white-space: pre-wrap; font-weight: 500; }
.lv-custom-detail .detail-payment-proof {
    margin: 14px 0 0;
    padding: 14px;
    border: 1px solid #f0e4e8;
    border-radius: 12px;
    background: #fdf9fa;
}
.lv-custom-detail .detail-payment-proof h4 { margin: 0 0 8px; }
.lv-custom-detail .detail-payment-proof img {
    display: block;
    width: auto;
    max-width: 100%;
    height: auto;
    max-height: 260px;
    object-fit: contain;
    margin: 0 auto;
}
.lv-custom-detail .lv-custom-footer.detail-action-bottom {
    margin: 0 !important;
    padding: 16px;
    border: 1px solid #eadde1;
    border-radius: 16px;
    background: #fff;
}
@media (max-width: 1000px) {
    .lv-custom-detail .detail-order-grid { grid-template-columns: minmax(0,1fr); }
}
@media (max-width: 600px) {
    .lv-custom-detail.admin-detail-wrapper,
    .lv-custom-detail .detail-order-grid, .lv-custom-detail .detail-info-grid,
    .lv-custom-detail .lv-custom-fulfill-grid { gap: 12px; }
    .lv-custom-detail .detail-main-card, .lv-custom-detail .detail-side-card,
    .lv-custom-detail .detail-info-card, .lv-custom-detail .detail-order-header { padding: 16px; }
    .lv-custom-detail .detail-status-group { justify-content: flex-start; }
}

/* Dua kolom sejajar; semua informasi pembayaran berada dalam satu kartu. */
.lv-custom-detail .detail-info-grid,
.lv-custom-detail .lv-custom-fulfill-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    align-items: stretch;
}
.lv-custom-detail .lv-payment-section {
    min-width: 0;
    margin: 0;
}
.lv-custom-detail .lv-payment-section + .lv-payment-section {
    margin-top: 18px;
}
.lv-custom-detail .lv-payment-section h4 {
    margin: 0 0 4px;
    padding: 10px 12px;
    background: #faf0f4;
    border-radius: 8px;
    color: #99546e;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.4;
}
@media (max-width: 760px) {
    .lv-custom-detail .detail-info-grid,
    .lv-custom-detail .lv-custom-fulfill-grid {
        grid-template-columns: minmax(0,1fr) !important;
    }
}

/* Card desain penuh: referensi gambar dan informasi request berdampingan. */
.lv-custom-detail .detail-order-grid .detail-product-box {
    display: grid !important;
    grid-template-columns: minmax(0, 2.2fr) minmax(0, 1fr) !important;
    gap: 22px;
    align-items: start;
}
.lv-custom-detail .lv-custom-designs {
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 140px), 1fr));
    max-width: 850px;
}
.lv-custom-detail .lv-custom-designs a {
    aspect-ratio: 1 / 1;
    max-height: 250px;
    width: 100%;
}
.lv-custom-detail .lv-custom-design-info { padding: 8px 0; }
.lv-custom-detail .lv-payment-totals { margin-bottom: 18px; }
@media (max-width: 760px) {
    .lv-custom-detail .detail-order-grid .detail-product-box {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 12px;
    }
}

.lv-custom-detail .lv-custom-date {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-top: 16px;
    padding: 12px 14px;
    background: #faf0f4;
    border: 1px solid #f0e1e6;
    border-radius: 10px;
    color: #99546e;
    min-width: 0;
    overflow-wrap: anywhere;
}
.lv-custom-detail .lv-custom-date span { font-size: 13px; }
.lv-custom-detail .lv-custom-date strong { font-size: 17px; font-weight: 600; }
</style>
