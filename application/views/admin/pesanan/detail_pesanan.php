<?php
$items = $pesanan->items ?? [];
$payment = $pesanan->status_pembayaran ?? 'belum_bayar';
$lunas = ($pesanan->status_pelunasan ?? '') === 'lunas' && $payment === 'berhasil';
$pickup = $pesanan->metode_pengambilan === 'pickup';
$payment_label = $payment === 'menunggu_verifikasi' && $pesanan->metode_pembayaran === 'cash'
    ? 'Menunggu Pembayaran Tunai' : ucwords(str_replace('_', ' ', $payment));
$money = function ($value) { return 'Rp ' . number_format((float) $value, 0, ',', '.'); };
$lvActionLabels = array('diproses' => 'Proses Pesanan', 'dikirim' => 'Kirim Pesanan', 'siap_diambil' => 'Siap Diambil');
$lvActionIcons = array('diproses' => 'fa-play', 'dikirim' => 'fa-truck', 'siap_diambil' => 'fa-box');
$next = null;
if ($lunas) {
    if ($pesanan->status_pesanan === 'pending') {
        $next = 'diproses';
    } elseif ($pesanan->status_pesanan === 'diproses') {
        $next = $pickup ? 'siap_diambil' : 'dikirim';
    } elseif ($pickup && $pesanan->status_pesanan === 'siap_diambil') {
        $next = 'dikirim';
    }
}
?>
<style>
.admin-detail-wrapper .detail-order-header h1 {
    font-family: 'Poppins', Arial, sans-serif;
    font-size: clamp(16px, 1.5vw, 21px);
    font-weight: 600;
    letter-spacing: 0;
    overflow-wrap: anywhere;
}
.admin-detail-wrapper .detail-order-grid {
    align-items: start;
    grid-template-columns: minmax(0, 1.8fr) minmax(0, .9fr);
}
.admin-detail-wrapper .detail-main-card { min-width: 0; }
.lv-product-columns {
    display: grid;
    grid-template-rows: repeat(<?= max(1, min(3, count($items))); ?>, auto);
    grid-auto-flow: column;
    grid-auto-columns: max(260px, calc((100% - 16px) / 2));
    gap: 12px 16px;
    overflow-x: auto;
    padding-bottom: 10px;
    scrollbar-color: #d8a8b9 #faedf1;
    scrollbar-width: thin;
}
.admin-detail-wrapper .lv-product-columns .detail-product-box {
    min-width: 0;
    gap: 12px;
    align-items: center;
    padding: 10px;
    border: 1px solid #f1e3e5;
    border-radius: 15px;
}
.admin-detail-wrapper .lv-product-columns .detail-product-box img {
    width: 76px;
    height: 100px;
    flex: 0 0 76px;
    border-radius: 10px;
}
.lv-product-columns .detail-product-box > div { min-width: 0; }
.admin-detail-wrapper .lv-product-columns h2 {
    font-size: 21px;
    line-height: 1.2;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}
.admin-detail-wrapper .lv-product-columns p {
    font-size: 12px;
    line-height: 1.5;
    margin-bottom: 2px;
    overflow-wrap: anywhere;
}
@media (max-width: 1000px) {
    .admin-detail-wrapper .detail-order-grid { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 600px) {
    .lv-product-columns { grid-auto-columns: 100%; }
}
.admin-detail-wrapper .detail-status-group { align-items: center; }
.lv-edit-pencil, .lv-edit-save, .lv-edit-cancel {
    border: 1px solid #e5c3ce;
    border-radius: 12px;
    padding: 11px 16px;
    background: #fae7ee;
    color: #94556c;
    font: 600 14px 'Lato', Arial, sans-serif;
    cursor: pointer;
}
.lv-edit-pencil:hover, .lv-edit-cancel:hover { background: #f5d6e1; }
.lv-edit-save { background: linear-gradient(135deg,#d98ba6,#bd806c); color: white; }
.lv-edit-field { margin-top: 16px; }
.lv-edit-field label { display: block; font-weight: 600; margin-bottom: 8px; }
.lv-edit-field input, .lv-edit-field select {
    box-sizing: border-box; width: 100%; padding: 12px;
    border: 1px solid #e5c3ce; border-radius: 10px;
    background: white; color: #4b2f28; font: inherit;
}
.lv-edit-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; margin-top: 18px; }
.admin-detail-wrapper [hidden] { display: none !important; }
</style>
<div class="admin-detail-wrapper lv-ready-detail">

    <div class="detail-order-header">
        <div>
            <p>Detail Pesanan</p>
            <h1><?= html_escape($pesanan->kode_pesanan); ?></h1>
            <span><?= date('d F Y', strtotime($pesanan->tanggal_pesanan)); ?></span>
        </div>

        <div class="detail-status-group">
            <span class="payment-status <?= html_escape($payment); ?>">
                <?= html_escape($payment_label); ?>
            </span>

            <span class="order-status <?= html_escape($pesanan->status_pesanan); ?>">
                <?= html_escape($pickup && $pesanan->status_pesanan === 'dikirim' ? 'Sudah Diserahkan' : ucwords(str_replace('_',' ', $pesanan->status_pesanan))); ?>
            </span>

        </div>
    </div>

    <div class="detail-order-grid">

        <div class="detail-main-card">
            <h3>Produk Dipesan</h3>

            <?php if (empty($items)): ?>
                <p>Rincian produk tidak tersedia.</p>
            <?php endif; ?>
            <?php if (!empty($items)): ?>
            <div class="lv-product-columns">
            <?php foreach ($items as $item): ?>
                <div class="detail-product-box">
                    <?php if (!empty($item->foto_1)): ?>
                        <img src="<?= html_escape(base_url('assets/img/produk/' . rawurlencode(basename($item->foto_1)))); ?>" alt="Foto produk">
                    <?php endif; ?>
                    <div>
                        <h2><?= html_escape($item->nama_pakaian ?? 'Produk tidak tersedia'); ?></h2>
                        <p>Ukuran: <?= html_escape($item->ukuran ?? '-'); ?></p>
                        <p>Jumlah: <?= (int) $item->jumlah; ?> pcs</p>
                        <p>Harga: <?= $money($item->harga); ?></p>
                        <p>Subtotal: <?= $money($item->subtotal); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="detail-side-card lv-ready-payment">
            <h3>Informasi Pembayaran</h3>

            <div class="info-row">
                <span>Total Tagihan</span>
                <b><?= $money($pesanan->total_bayar); ?></b>
            </div>

            <div class="info-row">
                <span>Metode Pembayaran</span>
                <b><?= html_escape(['cash' => 'Tunai', 'transfer' => 'Transfer'][$pesanan->metode_pembayaran ?? ''] ?? 'Belum dipilih'); ?></b>
            </div>

            <div class="info-row">
                <span>Kode Pembayaran</span>
                <b><?= html_escape($pesanan->kode_pembayaran ?? '-'); ?></b>
            </div>

            <div class="info-row">
                <span>Jenis Pembayaran</span>
                <b><?= html_escape(ucwords(str_replace('_',' ', $pesanan->jenis_pembayaran ?? '-'))); ?></b>
            </div>

            <div class="info-row">
                <span>Pembayaran Diterima</span>
                <b>
                    <?= $payment === 'berhasil' && isset($pesanan->jumlah_bayar)
                        ? 'Rp ' . number_format($pesanan->jumlah_bayar,0,',','.')
                        : '-'; ?>
                </b>
            </div>

            <div class="info-row">
                <span>Tanggal Pembayaran</span>
                <b>
                    <?= !empty($pesanan->tanggal_pembayaran)
                        ? date('d F Y H:i', strtotime($pesanan->tanggal_pembayaran))
                        : '-'; ?>
                </b>
            </div>

            <div class="info-row">
                <span>Status Pembayaran</span>
                <b><?= html_escape($payment_label); ?></b>
            </div>

            <div class="info-row">
                <span>Status Pelunasan</span>
                <b><?= $lunas ? 'Lunas' : 'Belum Lunas'; ?></b>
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
                <span>Alamat Pengiriman</span>
                <b><?= $pickup ? 'Pengambilan di toko' : html_escape($pesanan->alamat_pengiriman ?? '-'); ?></b>
            </div>
        </div>

        <div class="detail-info-card" id="lvShippingCard">
            <h3>Informasi Pengiriman</h3>

            <div class="info-row">
                <span>Metode Pengambilan</span>
                <b><?= $pickup ? 'Pickup' : 'Delivery'; ?></b>
            </div>

            <?php if (!$pickup): ?>
                <div class="info-row">
                    <span>Ekspedisi</span>
                    <b><?= html_escape($pesanan->ekspedisi ?? '-'); ?></b>
                </div>
                <div class="info-row">
                    <span>Nomor Resi</span>
                    <b><?= html_escape(!empty($pesanan->no_resi) ? $pesanan->no_resi : 'Belum tersedia'); ?></b>
                </div>
            <?php endif; ?>
            <?php if ($next): ?>
                <form id="lvOrderEditForm" action="<?= site_url('admin/update-status-pesanan-pakaian-jadi'); ?>" method="post" hidden>
                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                    <?php endif; ?>
                    <input type="hidden" name="id_pesanan" value="<?= (int) $pesanan->id_pesanan; ?>">
                    <div class="lv-edit-field">
                        <label for="lvNextStatus">Status Pesanan</label>
                        <select name="status_pesanan" id="lvNextStatus" required>
                            <option value="">Pilih status baru</option>
                            <option value="<?= html_escape($next); ?>"><?= html_escape($pickup && $next === 'dikirim' ? 'Sudah Diserahkan' : ucwords(str_replace('_', ' ', $next))); ?></option>
                        </select>
                    </div>
                    <?php if (!$pickup && $next === 'dikirim'): ?>
                        <div class="lv-edit-field">
                            <label for="lvOrderResi">Nomor Resi *</label>
                            <input type="text" id="lvOrderResi" name="no_resi" maxlength="100" required value="<?= html_escape($pesanan->no_resi ?? ''); ?>" placeholder="Masukkan nomor resi ekspedisi">
                        </div>
                    <?php endif; ?>
                    <div class="lv-edit-actions lv-custom-footer">
                        <button type="button" class="lv-custom-btn lv-custom-secondary" id="lvCancelEdit">Batal</button>
                        <button type="submit" class="lv-custom-btn lv-custom-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>


    </div>

    <div class="detail-action-bottom lv-custom-footer">
        <a href="<?= base_url('admin/pesanan-pakaian-jadi'); ?>" class="lv-custom-btn lv-custom-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <?php if ($next): ?>
            <button type="button" class="lv-custom-btn lv-custom-primary" id="lvEditOrder" aria-expanded="false" aria-controls="lvOrderEditForm">
                <i class="fa-solid <?= html_escape($pickup && $next === 'dikirim' ? 'fa-check' : $lvActionIcons[$next]); ?>" aria-hidden="true"></i>
                <?= html_escape($pickup && $next === 'dikirim' ? 'Konfirmasi Penyerahan' : $lvActionLabels[$next]); ?>
            </button>
        <?php endif; ?>
        <?php if ($pesanan->status_pesanan === 'dikirim' && $pickup): ?>
            <span class="lv-custom-wait">Menunggu konfirmasi penerimaan Customer.</span>
        <?php endif; ?>
        <?php if ($lunas && $pesanan->status_pesanan === 'selesai'): ?>
        <a href="<?= site_url('pesanan/nota-pakaian-jadi/'.(int) $pesanan->id_pesanan); ?>"
            target="_blank" rel="noopener noreferrer"
            class="lv-custom-btn lv-custom-primary">
                <i class="fa-solid fa-print"></i>
                Lihat Nota Penjualan
        </a>
        <?php endif; ?>
    </div>

</div>
<script>
(function () {
    const edit = document.getElementById('lvEditOrder');
    const form = document.getElementById('lvOrderEditForm');
    if (!edit || !form) return;
    const cancel = document.getElementById('lvCancelEdit');
    edit.addEventListener('click', function () {
        form.hidden = false;
        edit.setAttribute('aria-expanded', 'true');
        document.getElementById('lvShippingCard').scrollIntoView({behavior: 'smooth', block: 'center'});
        document.getElementById('lvNextStatus').focus({preventScroll: true});
    });
    cancel.addEventListener('click', function () {
        form.reset();
        form.hidden = true;
        edit.setAttribute('aria-expanded', 'false');
        edit.focus();
    });
})();
</script>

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

#rtwStatusModal.active {
    position:fixed !important;
    inset:0 !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    padding:14px;
    box-sizing:border-box;
    overflow:hidden;
}
#rtwStatusModal .produk-modal-box {
    position:relative;
    inset:auto;
    transform:none;
    margin:0;
    width:min(540px,100%);
    max-width:100%;
    max-height:calc(100vh - 28px);
    max-height:calc(100dvh - 28px);
    overflow-y:auto;
    box-sizing:border-box;
    scrollbar-width:none;
}
#rtwStatusModal .produk-modal-box::-webkit-scrollbar { display:none; width:0; }
@media(max-width:600px) {
    .lv-custom-footer.detail-action-bottom { flex-direction:column; align-items:stretch; }
    .lv-custom-footer form, .lv-custom-footer .lv-custom-btn { width:100%; }
}
</style>
<style>
/* Detail pakaian jadi: card dan footer senada dengan detail custom. */
.lv-ready-detail.admin-detail-wrapper {
    display: flex;
    flex-direction: column;
    gap: 18px;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}
.lv-ready-detail *, .lv-ready-detail *::before, .lv-ready-detail *::after { box-sizing: border-box; }
.lv-ready-detail .detail-order-header {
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
.lv-ready-detail .detail-order-header > div { min-width: 0; }
.lv-ready-detail .detail-order-header h1 { margin: 5px 0; overflow-wrap: anywhere; }
.lv-ready-detail .detail-status-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    min-width: 0;
    max-width: 100%;
}
.lv-ready-detail .detail-status-group > span {
    max-width: 100%;
    white-space: normal;
    overflow-wrap: anywhere;
    text-align: center;
}
.lv-ready-detail .detail-order-grid,
.lv-ready-detail .detail-info-grid {
    display: grid !important;
    gap: 18px;
    align-items: stretch;
    width: 100%;
    min-width: 0;
    margin: 0 !important;
    padding: 0;
}
.lv-ready-detail .detail-order-grid { grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr); }
.lv-ready-detail .detail-info-grid { grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); }
.lv-ready-detail .detail-main-card,
.lv-ready-detail .detail-side-card,
.lv-ready-detail .detail-info-card {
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
.lv-ready-detail .detail-main-card h3,
.lv-ready-detail .detail-side-card h3,
.lv-ready-detail .detail-info-card h3 {
    margin: 0 0 16px;
    font-size: 20px;
    line-height: 1.35;
}
.lv-ready-detail .info-row,
.lv-ready-detail .summary-row {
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
.lv-ready-detail .info-row > *,
.lv-ready-detail .summary-row > * {
    min-width: 0;
    max-width: 100%;
    overflow-wrap: anywhere;
    white-space: normal;
    margin: 0;
}
.lv-ready-detail .info-row > b,
.lv-ready-detail .summary-row > b { text-align: right; }
.lv-ready-detail .info-row:last-child,
.lv-ready-detail .summary-row:last-child { border-bottom: 0; }
.lv-ready-detail .info-row.lv-full-value {
    grid-template-columns: minmax(0, 1fr);
    gap: 5px;
}
.lv-ready-detail .info-row.lv-full-value > b { text-align: left; white-space: pre-wrap; font-weight: 500; }
.lv-ready-detail .lv-custom-footer.detail-action-bottom {
    margin: 0 !important;
    padding: 16px;
    border: 1px solid #eadde1;
    border-radius: 16px;
    background: #fff;
}
@media (max-width: 1000px) {
    .lv-ready-detail .detail-order-grid { grid-template-columns: minmax(0,1fr); }
}
@media (max-width: 600px) {
    .lv-ready-detail.admin-detail-wrapper,
    .lv-ready-detail .detail-order-grid, .lv-ready-detail .detail-info-grid { gap: 12px; }
    .lv-ready-detail .detail-main-card, .lv-ready-detail .detail-side-card,
    .lv-ready-detail .detail-info-card, .lv-ready-detail .detail-order-header { padding: 16px; }
    .lv-ready-detail .detail-status-group { justify-content: flex-start; }
}

/* Kedua baris memakai lebar kolom yang sama. */
.lv-ready-detail .detail-order-grid,
.lv-ready-detail .detail-info-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    align-items: stretch !important;
}
.lv-ready-detail .lv-product-columns {
    display: grid;
    grid-template-columns: minmax(0,1fr);
    grid-template-rows: none;
    grid-auto-flow: row;
    grid-auto-columns: auto;
    gap: 12px;
    overflow: visible;
    padding: 0;
    width: 100%;
    min-width: 0;
}
.lv-ready-detail .lv-product-columns .detail-product-box {
    display: flex;
    align-items: center;
    width: 100% !important;
    max-width: 100%;
    min-width: 0;
    margin: 0;
    padding: 12px;
    gap: 14px;
    border: 1px solid #eadde1;
    border-radius: 12px;
    background: #fffafa;
}
.lv-ready-detail .lv-product-columns .detail-product-box img {
    width: 76px;
    height: 100px;
    object-fit: cover;
    flex: 0 0 76px;
}
.lv-ready-detail .lv-product-columns .detail-product-box > div { min-width: 0; }
.lv-ready-detail .lv-product-columns h2 { font-size: 18px; margin: 0 0 5px; }
.lv-ready-detail .lv-custom-footer.detail-action-bottom {
    display: flex !important;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    width: 100%;
}
.lv-ready-detail .lv-custom-footer.detail-action-bottom .lv-custom-btn {
    min-height: 42px;
    min-width: 150px;
    padding: 10px 20px;
}
@media (max-width: 760px) {
    .lv-ready-detail .detail-order-grid,
    .lv-ready-detail .detail-info-grid { grid-template-columns: minmax(0,1fr) !important; }
}
@media (max-width: 600px) {
    .lv-ready-detail .lv-custom-footer.detail-action-bottom { flex-direction: column; align-items: stretch; }
    .lv-ready-detail .lv-custom-footer.detail-action-bottom .lv-custom-btn { width: 100%; min-width: 0; }
}

</style>
