<?php
$items = $pesanan->items ?? [];
$payment = $pesanan->status_pembayaran ?? 'belum_bayar';
$lunas = ($pesanan->status_pelunasan ?? '') === 'lunas' && $payment === 'berhasil';
$pickup = $pesanan->metode_pengambilan === 'pickup';
$payment_label = $payment === 'menunggu_verifikasi' && $pesanan->metode_pembayaran === 'cash'
    ? 'Menunggu Pembayaran Tunai' : ucwords(str_replace('_', ' ', $payment));
$money = function ($value) { return 'Rp ' . number_format((float) $value, 0, ',', '.'); };
?>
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
        </div>
    </div>

    <div class="detail-order-grid">

        <div class="detail-main-card">
            <h3>Produk Dipesan</h3>

            <?php if (empty($items)): ?>
                <p>Rincian produk tidak tersedia.</p>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
                <div class="detail-product-box" style="margin-bottom: 12px;">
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

        <div class="detail-info-card">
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