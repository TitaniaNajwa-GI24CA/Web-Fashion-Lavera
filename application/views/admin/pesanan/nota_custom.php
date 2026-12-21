<?php
$rupiah = function ($nilai) { return 'Rp ' . number_format((float) $nilai, ((float) $nilai == floor((float) $nilai) ? 0 : 2), ',', '.'); };
$tanggal = function ($nilai) { return !empty($nilai) && strtotime($nilai) ? date('d/m/Y', strtotime($nilai)) : '-'; };
$delivery = $nota->metode_pengambilan === 'delivery';
$kembali = site_url('admin/pesanan_custom/detail/' . (int) $nota->id_pesanan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($nota->no_nota); ?></title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@500;600&display=swap');

    /* 01. Layout dan tipografi */
    .lv-nota {
        max-width: 900px;
        margin: 40px auto 60px;
        padding: 0 20px;
        color: #513630;
        font: 400 15px/1.6 'Lato', Arial, sans-serif;
    }
    .lv-nota * { box-sizing: border-box; }
    .lv-nota-paper {
        background: #fff;
        border: 1px solid #eeded8;
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 12px 36px #85564712;
    }
    .lv-nota h1, .lv-nota h2, .lv-nota p { margin: 0; }
    .lv-nota h1, .lv-nota h2 {
        font-family: 'Playfair Display', Georgia, serif;
        font-weight: 600;
    }
    .lv-nota h1 { font-size: 32px; }
    .lv-nota h2 { font-size: 28px; }
    .lv-nota-muted { color: #87665d; font-size: 13px; }

    /* 02. Header invoice */
    .lv-nota-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding-bottom: 24px;
        border-bottom: 1px solid #e8d5cd;
    }
    .lv-nota-brand { display: flex; align-items: center; gap: 14px; }
    .lv-nota-brand img {
        width: 70px;
        height: 70px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .lv-nota-heading { text-align: right; }
    .lv-nota-status { font-size: 13px; font-weight: 700; color: #87665d; }
    .lv-nota-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        padding: 26px 0;
        overflow-wrap: anywhere;
    }
    .lv-nota-info p { margin-bottom: 5px; }

    /* 03. Rincian produk dan total */
    .lv-nota-table-wrap { overflow-x: auto; }
    .lv-nota-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .lv-nota-table th { background: #fcf0f2; text-align: left; }
    .lv-nota-table th, .lv-nota-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #eededb;
        vertical-align: top;
    }
    .lv-nota-table .lv-num { text-align: right; white-space: nowrap; }
    .lv-nota-total {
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
    .lv-nota-total strong { font-size: 24px; }
    .lv-nota-note { margin-top: 20px !important; color: #87665d; font-size: 13px; }

-rw-r--r-- 1 agent agent 10050 Dec 21 14:31 /mnt/data/nota_pakaian_jadi_tombol_seragam.php
    /* 04. Tombol aksi seragam dengan Kwitansi Lavéra */
    .lv-nota-actions { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 16px; margin-top: 22px; }
    .lv-nota-actions > * {
        flex: 1 1 0;
        min-width: 0;
        min-height: 54px;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 20px;
        border: 1px solid #dcb3c1;
        border-radius: 14px;
        text-align: center;
        text-decoration: none;
        font: 700 15px 'Lato', Arial, sans-serif;
        color: #a05e77;
        cursor: pointer;
        transition: background .2s, transform .2s, box-shadow .2s;
    }
    .lv-nota-actions .lv-nota-download { background: #fae6ed; }
    .lv-nota-actions .lv-nota-confirm { background: #fff; }
    .lv-nota-actions svg { width: 20px; height: 20px; flex-shrink: 0; }
    .lv-nota-actions > *:hover {
        background: #f6dce5;
        color: #a05e77;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(160,94,119,.12);
    }
    .lv-nota-actions > *:focus-visible { outline: 2px solid #a05e77; outline-offset: 3px; }
    .lv-nota-disabled { background: #f1e8e5; color: #87665d; }
    .lv-nota-back { display: inline-block; margin-bottom: 18px; color: #87665d; text-decoration: none; }
    @media (prefers-reduced-motion: reduce) {
        .lv-nota-actions > * { transition: none; }
        .lv-nota-actions > *:hover { transform: none; }
    }
    @media (max-width: 420px) {
        .lv-nota-actions { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 8px; }
        .lv-nota-actions > * { width: 100%; min-width: 0; padding: 10px 6px; font-size: 12px; gap: 5px; }
    }


    /* 05. Responsive dan cetak */
    @media (max-width: 600px) {
        .lv-nota { padding: 0 12px; margin-top: 20px; }
        .lv-nota-paper { padding: 20px; }
        .lv-nota-brand img { width: 45px; height: 45px; }
        .lv-nota h1, .lv-nota h2 { font-size: 22px; }
        .lv-nota-info { grid-template-columns: 1fr; gap: 12px; }
        .lv-nota-actions { gap: 8px; }
        .lv-nota-actions > * { font-size: 13px; padding: 12px 8px; gap: 8px; }
        .lv-nota-actions svg { width: 17px; height: 17px; }
        .lv-nota-total strong { font-size: 19px; }
    }
    @page { size: A4; margin: 15mm; }
    @media print {
        .lv-nota { max-width: none; margin: 0; padding: 0; }
        .lv-nota-paper { border: 0; box-shadow: none; padding: 0; }
        .lv-nota-actions, .lv-nota-back, .lv-print-only-control { display: none !important; }
        .lv-nota-table-wrap { overflow: visible; }
        .lv-nota-table tr, .lv-nota-total { break-inside: avoid; }
        .lv-nota { font-size: 12px; }
        .lv-nota-header { padding-bottom: 12px; }
        .lv-nota-info { padding: 12px 0; gap: 14px; grid-template-columns: 1fr 1fr; }
        .lv-nota-table { font-size: 12px; }
        .lv-nota-table th, .lv-nota-table td { padding: 6px 8px; }
        .lv-nota-total { margin-top: 12px; padding: 12px; }
        .lv-nota-note { margin-top: 10px !important; }
        .lv-nota { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    }
</style>
<style>body { margin: 0; background: #fffaf9; } @media print { body { background: white; } }</style>
</head>
<body>
<section class="lv-nota">
    <article class="lv-nota-paper">
        <header class="lv-nota-header">
            <div class="lv-nota-brand">
                <img src="<?= html_escape(base_url('assets/img/logo-lavera.png')); ?>" alt="Logo Lavéra">
                <div><h2>Lavéra</h2><p class="lv-nota-muted">Fashion &amp; Custom Outfit</p></div>
            </div>
            <div class="lv-nota-heading">
                <h1>NOTA PENJUALAN</h1>
                <p><?= html_escape($nota->no_nota); ?></p>
                <p class="lv-nota-status">Selesai &amp; Lunas</p>
                <p class="lv-nota-muted">Tanggal Nota: <?= $tanggal($nota->tanggal_selesai ?? NULL); ?></p>
            </div>
        </header>
        <div class="lv-nota-info">
            <div>
                <p class="lv-nota-muted">Data Customer</p>
                <p><strong><?= html_escape($nota->nama_user); ?></strong></p>
                <p><?= html_escape($nota->email ?? '-'); ?></p>
                <p><?= html_escape($nota->no_telepon ?: '-'); ?></p>
                <p><?= nl2br(html_escape(($delivery ? $nota->alamat_pengiriman : $nota->alamat) ?: '-')); ?></p>
            </div>
            <div>
                <p>Kode Pesanan: <?= html_escape($nota->kode_pesanan); ?></p>
                <p>Tanggal Pesanan: <?= $tanggal($nota->tanggal_pesanan); ?></p>
                <p>Tanggal Selesai: <?= $tanggal($nota->tanggal_selesai); ?></p>
                <p>Pengambilan: <?= $delivery ? 'Delivery' : 'Pickup'; ?></p>
                <?php if ($delivery): ?>
                    <p>Ekspedisi: <?= html_escape($nota->ekspedisi ?: '-'); ?></p>
                    <p>Nomor Resi: <?= html_escape($nota->no_resi ?: '-'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="lv-nota-table-wrap">
            <table class="lv-nota-table">
                <thead><tr><th>Rincian Pesanan Custom</th><th class="lv-num">Nominal</th></tr></thead>
                <tbody>
                    <tr><td><strong><?= html_escape($nota->kategori_custom); ?></strong><div class="lv-nota-muted" style="overflow-wrap:anywhere;white-space:pre-wrap"><?= html_escape($nota->detail_custom); ?></div></td><td class="lv-num"><?= $rupiah($nota->estimasi_harga); ?></td></tr>
                    <tr><td>Diskon (<?= (int) $nota->diskon_custom; ?>%)</td><td class="lv-num">- <?= $rupiah($nota->potongan); ?></td></tr>
                    <tr><td><strong>Total Pesanan</strong></td><td class="lv-num"><strong><?= $rupiah($nota->total_pesanan); ?></strong></td></tr>
                </tbody>
            </table>
            <table class="lv-nota-table" style="margin-top:18px">
                <thead><tr><th>Rincian Pembayaran</th><th class="lv-num">Nominal</th></tr></thead>
                <tbody>
                    <tr><td>Uang Muka<div class="lv-nota-muted"><?= $tanggal($nota->tanggal_dp); ?> · <?= $nota->metode_dp === 'cash' ? 'Tunai' : 'Transfer'; ?></div></td><td class="lv-num"><?= $rupiah($nota->jumlah_dp); ?></td></tr>
                    <tr><td>Pelunasan<div class="lv-nota-muted"><?= $tanggal($nota->tanggal_pelunasan); ?> · <?= $nota->metode_pelunasan === 'cash' ? 'Tunai' : 'Transfer'; ?></div></td><td class="lv-num"><?= $rupiah($nota->jumlah_pelunasan); ?></td></tr>
                    <tr><td>Sisa Tagihan</td><td class="lv-num"><?= $rupiah($nota->sisa_tagihan); ?></td></tr>
                </tbody>
            </table>
        </div>
        <div class="lv-nota-total"><span>Total Pembayaran</span><strong><?= $rupiah($nota->total_terbayar); ?></strong></div>
        <?php if ($delivery): ?><p class="lv-nota-note">Biaya ekspedisi dibayarkan langsung kepada pihak ekspedisi dan tidak termasuk total penjualan.</p><?php endif; ?>
        <p class="lv-nota-note">Terima kasih telah berbelanja di Lavéra. Nota ini merupakan dokumen akhir pesanan yang telah selesai dan lunas.</p>
    </article>
    <div class="lv-print-only-control" style="margin-top:22px;">
        <div class="lv-nota-actions" style="display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;grid-auto-flow:column!important;gap:12px!important;width:100%!important;max-width:100%!important;margin:0!important;box-sizing:border-box;">
        <a class="lv-nota-confirm" style="grid-column:1!important;grid-row:1!important;width:100%!important;min-width:0!important;margin:0!important;box-sizing:border-box;" href="<?= html_escape($kembali); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
            Kembali
        </a>
        <a class="lv-nota-download" style="grid-column:2!important;grid-row:1!important;width:100%!important;min-width:0!important;margin:0!important;box-sizing:border-box;" href="<?= html_escape(site_url('admin/pesanan_custom/download_nota/' . (int) $nota->id_pesanan)); ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/></svg>
            Download PDF
        </a>
        </div>
    </div>
</section>
<?php if (!empty($auto_print)): ?>
<script>window.addEventListener('load', function () { window.print(); });</script>
<?php endif; ?>
</body>
</html>
