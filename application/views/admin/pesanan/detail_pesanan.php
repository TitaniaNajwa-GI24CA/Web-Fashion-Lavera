<?php
$items = $pesanan->items ?? [];
$payment = $pesanan->status_pembayaran ?? 'belum_bayar';
$lunas = ($pesanan->status_pelunasan ?? '') === 'lunas' && $payment === 'berhasil';
$pickup = $pesanan->metode_pengambilan === 'pickup';
$payment_label = $payment === 'menunggu_verifikasi' && $pesanan->metode_pembayaran === 'cash'
    ? 'Menunggu Pembayaran Tunai' : ucwords(str_replace('_', ' ', $payment));
$money = function ($value) { return 'Rp ' . number_format((float) $value, 0, ',', '.'); };
$next = null;
if ($lunas) {
    if ($pesanan->status_pesanan === 'pending') {
        $next = 'diproses';
    } elseif ($pesanan->status_pesanan === 'diproses') {
        $next = $pickup ? 'siap_diambil' : 'dikirim';
    } elseif ($pickup && $pesanan->status_pesanan === 'siap_diambil') {
        $next = 'selesai';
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
<div class="admin-detail-wrapper">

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
                <?= html_escape(ucwords(str_replace('_',' ', $pesanan->status_pesanan))); ?>
            </span>
            <?php if ($next): ?>
                <button type="button" class="lv-edit-pencil" id="lvEditOrder" aria-label="Kelola pesanan" title="Kelola pesanan" aria-expanded="false">
                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                </button>
            <?php endif; ?>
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

        <div class="detail-side-card">
            <h3>Ringkasan Pembayaran</h3>

            <div class="summary-row">
                <span>Total Tagihan</span>
                <b>Rp <?= number_format($pesanan->total_bayar,0,',','.'); ?></b>
            </div>

            <div class="summary-row">
                <span>Metode</span>
                <b><?= html_escape(['cash' => 'Tunai', 'transfer' => 'Transfer'][$pesanan->metode_pembayaran ?? ''] ?? 'Belum dipilih'); ?></b>
            </div>

            <div class="summary-row">
                <span>Status Pelunasan</span>
                <b><?= $lunas ? 'Lunas' : 'Belum Lunas'; ?></b>
            </div>
            <div class="summary-row">
                <span>Status</span>
                <b><?= html_escape($payment_label); ?></b>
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

            <div class="info-row">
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
                            <option value="<?= html_escape($next); ?>"><?= html_escape(ucwords(str_replace('_', ' ', $next))); ?></option>
                        </select>
                    </div>
                    <?php if (!$pickup && $next === 'dikirim'): ?>
                        <div class="lv-edit-field">
                            <label for="lvOrderResi">Nomor Resi *</label>
                            <input type="text" id="lvOrderResi" name="no_resi" maxlength="100" required value="<?= html_escape($pesanan->no_resi ?? ''); ?>" placeholder="Masukkan nomor resi ekspedisi">
                        </div>
                    <?php endif; ?>
                    <div class="lv-edit-actions">
                        <button type="button" class="lv-edit-cancel" id="lvCancelEdit">Batal</button>
                        <button type="submit" class="lv-edit-save"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <div class="detail-info-card">
            <h3>Informasi Pembayaran</h3>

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

            <?php if(!empty($pesanan->bukti_pembayaran)): ?>
                <div class="detail-payment-proof">
                    <h4>Bukti Pembayaran</h4>
                    <a href="<?= html_escape(base_url('assets/img/pembayaran/' . rawurlencode(basename($pesanan->bukti_pembayaran)))); ?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?= html_escape(base_url('assets/img/pembayaran/' . rawurlencode(basename($pesanan->bukti_pembayaran)))); ?>">
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <div class="detail-action-bottom">
        <a href="<?= base_url('admin/pesanan-pakaian-jadi'); ?>" class="back-detail-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <?php if ($lunas && $pesanan->status_pesanan === 'selesai'): ?>
        <a href="<?= site_url('pesanan/nota-pakaian-jadi/'.(int) $pesanan->id_pesanan); ?>"
            target="_blank" rel="noopener noreferrer"
            class="print-detail-btn">
                <i class="fa-solid fa-print"></i>
                Cetak Nota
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
