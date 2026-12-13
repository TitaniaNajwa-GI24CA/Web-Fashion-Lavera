<?php
$mode_cetak = !empty($print_mode);
$rupiah = function ($nilai) { return 'Rp ' . number_format($nilai, 0, ',', '.'); };
$status = $invoice->status_pembayaran;
$metode = $invoice->metode_pembayaran;
$labels = ['belum_bayar'=>'Belum Dibayar', 'berhasil'=>'Pembayaran Lunas', 'ditolak'=>'Pembayaran Ditolak', 'menunggu_verifikasi'=>$metode === 'cash' ? 'Menunggu Pembayaran Tunai' : 'Menunggu Verifikasi', 'menunggu_pembayaran_cash'=>'Menunggu Pembayaran Tunai'];
$label = $labels[$status] ?? 'Status Belum Tersedia';
$tanggal = !empty($invoice->tanggal_invoice) ? $invoice->tanggal_invoice : $invoice->tanggal_pesanan;
$bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$waktu = strtotime($tanggal);
$tanggal_tampil = $waktu ? date('d', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu) : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($invoice->no_invoice); ?></title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@500;600&display=swap');

    /* 01. Layout dan tipografi */
    .lv-invoice {
        max-width: 900px;
        margin: 40px auto 60px;
        padding: 0 20px;
        color: #513630;
        font: 400 15px/1.6 'Lato', Arial, sans-serif;
    }
    .lv-invoice * { box-sizing: border-box; }
    .lv-invoice-paper {
        background: #fff;
        border: 1px solid #eeded8;
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 12px 36px #85564712;
    }
    .lv-invoice h1, .lv-invoice h2, .lv-invoice p { margin: 0; }
    .lv-invoice h1, .lv-invoice h2 {
        font-family: 'Playfair Display', Georgia, serif;
        font-weight: 600;
    }
    .lv-invoice h1 { font-size: 32px; }
    .lv-invoice h2 { font-size: 28px; }
    .lv-invoice-muted { color: #87665d; font-size: 13px; }

    /* 02. Header invoice */
    .lv-invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding-bottom: 24px;
        border-bottom: 1px solid #e8d5cd;
    }
    .lv-invoice-brand { display: flex; align-items: center; gap: 14px; }
    .lv-invoice-brand img {
        width: 70px;
        height: 70px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .lv-invoice-heading { text-align: right; }
    .lv-invoice-status { font-size: 13px; font-weight: 700; color: #87665d; }
    .lv-invoice-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        padding: 26px 0;
        overflow-wrap: anywhere;
    }
    .lv-invoice-info p { margin-bottom: 5px; }

    /* 03. Rincian produk dan total */
    .lv-invoice-table-wrap { overflow-x: auto; }
    .lv-invoice-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .lv-invoice-table th { background: #fcf0f2; text-align: left; }
    .lv-invoice-table th, .lv-invoice-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #eededb;
        vertical-align: top;
    }
    .lv-invoice-table .lv-num { text-align: right; white-space: nowrap; }
    .lv-invoice-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-top: 24px;
        padding: 20px;
        border-radius: 14px;
        background: #fff5f6;
        font-weight: 700;
    }
    .lv-invoice-total strong { font-size: 24px; }
    .lv-invoice-note { margin-top: 20px !important; color: #87665d; font-size: 13px; }

    /* 04. Tombol aksi */
    .lv-invoice-actions { display: flex; gap: 16px; margin-top: 22px; }
    .lv-invoice-actions > * {
        flex: 1;
        min-width: 0;
        padding: 15px 12px;
        border: 0;
        border-radius: 15px;
        text-align: center;
        text-decoration: none;
        font: 700 15px/1.5 'Lato', Arial, sans-serif;
    }
    .lv-invoice-download { background: #fce6ee; color: #a65d74; }
    .lv-invoice-confirm { background: linear-gradient(135deg, #e99bb2, #c78973); color: #fff; cursor: pointer; }
    .lv-invoice-disabled { background: #f1e8e5; color: #87665d; }
    .lv-invoice-back { display: inline-block; margin-bottom: 18px; color: #87665d; text-decoration: none; }

    /* 05. Responsive dan cetak */
    @media (max-width: 600px) {
        .lv-invoice { padding: 0 12px; margin-top: 20px; }
        .lv-invoice-paper { padding: 20px; }
        .lv-invoice-brand img { width: 45px; height: 45px; }
        .lv-invoice h1, .lv-invoice h2 { font-size: 22px; }
        .lv-invoice-info { grid-template-columns: 1fr; gap: 12px; }
        .lv-invoice-actions { gap: 8px; }
        .lv-invoice-actions > * { font-size: 13px; }
        .lv-invoice-total strong { font-size: 19px; }
    }
    @page { size: A4; margin: 15mm; }
    @media print {
        .lv-invoice { max-width: none; margin: 0; padding: 0; }
        .lv-invoice-paper { border: 0; box-shadow: none; padding: 0; }
        .lv-invoice-actions, .lv-invoice-back, .lv-print-only-control { display: none !important; }
        .lv-invoice-table-wrap { overflow: visible; }
        .lv-invoice-table tr, .lv-invoice-total { break-inside: avoid; }
        .lv-invoice { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    }
</style>
<style>body { margin: 0; background: #fffaf9; } @media print { body { background: white; } }</style>
</head>
<body>
<section class="lv-invoice">
    <?php if (!$mode_cetak): ?>
        <a class="lv-invoice-back" href="<?= html_escape($kembali_url); ?>">&larr; Kembali ke Pembayaran</a>
    <?php endif; ?>

    <article class="lv-invoice-paper">
        <!-- HEADER INVOICE -->
        <header class="lv-invoice-header">
            <div class="lv-invoice-brand">
                <img src="<?= html_escape(base_url('assets/img/logo-lavera.png')); ?>" alt="Logo Lavéra">
                <div>
                    <h2>Lavéra</h2>
                    <p class="lv-invoice-muted">Fashion &amp; Custom Outfit</p>
                </div>
            </div>
            <div class="lv-invoice-heading">
                <h1>INVOICE</h1>
                <p><?= html_escape($invoice->no_invoice); ?></p>
                <p class="lv-invoice-status"><?= html_escape($label); ?></p>
            </div>
        </header>

        <!-- INFORMASI CUSTOMER DAN PESANAN -->
        <div class="lv-invoice-info">
            <div>
                <p class="lv-invoice-muted">Ditagihkan kepada</p>
                <p><strong><?= html_escape($invoice->nama_user); ?></strong></p>
                <p><?= html_escape($invoice->no_telepon ?? '-'); ?></p>
                <p><?= nl2br(html_escape(($invoice->metode_pengambilan === 'delivery' ? $invoice->alamat_pengiriman : $invoice->alamat) ?? '-')); ?></p>
            </div>
            <div>
                <p><span class="lv-invoice-muted">Tanggal Invoice:</span> <?= html_escape($tanggal_tampil); ?></p>
                <p><span class="lv-invoice-muted">Kode Pesanan:</span> <?= html_escape($invoice->kode_pesanan); ?></p>
                <p><span class="lv-invoice-muted">Pengambilan:</span> <?= $invoice->metode_pengambilan === 'delivery' ? 'Delivery' : 'Pick Up'; ?></p>
                <?php if ($invoice->metode_pengambilan === 'delivery'): ?>
                    <p><span class="lv-invoice-muted">Ekspedisi:</span> <?= html_escape($invoice->ekspedisi); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- RINCIAN PRODUK -->
        <div class="lv-invoice-table-wrap">
            <table class="lv-invoice-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Deskripsi Produk</th>
                        <th class="lv-num">Qty</th>
                        <th class="lv-num">Harga</th>
                        <th class="lv-num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1; ?></td>
                            <td>
                                <?= html_escape($item->nama_pakaian ?: 'Produk tidak tersedia'); ?>
                                <div class="lv-invoice-muted">Ukuran: <?= html_escape($item->ukuran ?: '-'); ?></div>
                            </td>
                            <td class="lv-num"><?= (int) $item->jumlah; ?></td>
                            <td class="lv-num"><?= $rupiah($item->harga); ?></td>
                            <td class="lv-num"><?= $rupiah($item->subtotal); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- TOTAL TAGIHAN -->
        <div class="lv-invoice-total">
            <span>Total Tagihan</span>
            <strong><?= $rupiah($invoice->jumlah_bayar); ?></strong>
        </div>
        <?php if ($invoice->metode_pengambilan === 'delivery'): ?>
            <p class="lv-invoice-note">Biaya ekspedisi tidak termasuk dalam tagihan produk dan dibayarkan langsung kepada pihak ekspedisi.</p>
        <?php endif; ?>
        <p class="lv-invoice-note">Invoice ini merupakan dokumen tagihan, bukan bukti penerimaan pembayaran.</p>
    </article>

    <div class="lv-invoice-actions">
        <?php if (!$mode_cetak): ?>
            <a class="lv-invoice-download" target="_blank" rel="noopener noreferrer" href="<?= html_escape(site_url('kasir/pembayaran_pakaian_jadi/download_invoice/' . (int) $invoice->id_pembayaran)); ?>">Download PDF</a>
            <a class="lv-invoice-confirm" href="<?= html_escape($kembali_url); ?>">Kembali ke Pembayaran</a>
        <?php else: ?>
            <button type="button" class="lv-invoice-download" onclick="window.print()">Cetak / Simpan PDF</button>
        <?php endif; ?>
    </div>
</section>
<?php if ($mode_cetak): ?>
<script>window.addEventListener('load', function () { window.print(); });</script>
<?php endif; ?>
</body>
</html>
