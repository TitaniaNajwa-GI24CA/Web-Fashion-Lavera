<?php
    $mode_cetak = !empty($auto_print);
    $rupiah = function ($nilai) {
        return 'Rp ' . number_format($nilai, fmod((float) $nilai, 1.0) == 0 ? 0 : 2, ',', '.');
    };
    $status = $invoice->status_pembayaran;
    $metode = $invoice->metode_pembayaran;
    $label = 'Belum Dibayar';
    $no_invoice = $invoice->no_invoice;

    if ($status === 'berhasil') {
        $label = 'Pelunasan Terbayar';
    } elseif ($status === 'ditolak') {
        $label = 'Pembayaran Ditolak';
    } elseif ($status === 'menunggu_verifikasi') {
        $label = $metode === 'cash' ? 'Menunggu Pembayaran Tunai' : 'Menunggu Verifikasi';
    } elseif ($status !== 'belum_bayar') {
        $label = 'Status Pembayaran Belum Tersedia';
    }
    if (empty($invoice->nominal_sesuai) && in_array($status, ['belum_bayar', 'ditolak'], true)) {
        $label = 'Tagihan Perlu Diperiksa';
    }
    $tanggal = !empty($invoice->tanggal_invoice) ? $invoice->tanggal_invoice : NULL;
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $waktu = $tanggal ? strtotime($tanggal) : FALSE;
    $tanggal_tampil = $waktu ? date('d', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu) : '-';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($no_invoice); ?></title>
</head>
<body>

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

    /* 04. Tombol aksi dan indikator pembayaran */
    .lv-invoice-actions {
        display: flex;
        gap: 16px;
        margin-top: 22px;
    }
    .lv-invoice-actions > * {
        flex: 1;
        min-width: 0;
        min-height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 12px;
        border: 1px solid transparent;
        border-radius: 15px;
        text-align: center;
        text-decoration: none;
        font: 700 15px/1.5 'Lato', Arial, sans-serif;
        transition: background .2s, box-shadow .2s, transform .2s;
    }
    .lv-invoice-actions svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }
    .lv-invoice-download {
        background: #fae6ed;
        color: #94536c;
        cursor: pointer;
    }
    .lv-invoice-actions .lv-invoice-download { border-color: #dcb3c1; }
    .lv-invoice-confirm {
        background: linear-gradient(135deg, #bd6586, #a76a55);
        color: #fff;
        cursor: pointer;
    }
    .lv-invoice-actions .lv-invoice-confirm {
        box-shadow: 0 5px 14px rgba(167, 106, 85, .18);
    }
    .lv-invoice-actions a:hover,
    .lv-invoice-actions button:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(133, 86, 71, .16);
    }
    .lv-invoice-actions a:focus-visible,
    .lv-invoice-actions button:focus-visible {
        outline: 2px solid #94536c;
        outline-offset: 3px;
    }
    .lv-invoice-disabled { background: #f1e8e5; color: #765b53; }
    .lv-invoice-actions .lv-status-paid {
        background: #e7efe6;
        border-color: #bfd2bc;
        color: #41684a;
    }
    .lv-invoice-actions .lv-status-waiting {
        background: #fbf0dc;
        border-color: #e9d3a8;
        color: #805d25;
    }
    @media (prefers-reduced-motion: reduce) {
        .lv-invoice-actions > * { transition: none; }
        .lv-invoice-actions a:hover,
        .lv-invoice-actions button:hover { transform: none; }
    }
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
        .lv-invoice-actions svg { width: 17px; height: 17px; }
    }
    @media (max-width: 420px) {
        .lv-invoice-actions { flex-direction: column; }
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

<section class="lv-invoice">
    <?php if (!$mode_cetak): ?>
        <a class="lv-invoice-back" href="<?= site_url('kasir/pelunasan-custom'); ?>">&larr; Kembali ke Daftar Pelunasan</a>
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
                <h1>INVOICE PELUNASAN</h1>
                <p><?= html_escape($no_invoice); ?></p>
                <p class="lv-invoice-status"><?= html_escape($label); ?></p>
            </div>
        </header>

        <!-- INFORMASI CUSTOMER DAN PESANAN -->
        <div class="lv-invoice-info">
            <div>
                <p class="lv-invoice-muted">Ditagihkan kepada</p>
                <p><strong><?= html_escape($invoice->nama_user); ?></strong></p>
                <p><?= html_escape($invoice->no_telepon); ?></p>
                <p><?= html_escape($invoice->email); ?></p>
            </div>
            <div>
                <p><span class="lv-invoice-muted">Tanggal Invoice:</span> <?= html_escape($tanggal_tampil); ?></p>
                <p><span class="lv-invoice-muted">Kode Pesanan:</span> <?= html_escape($invoice->kode_pesanan); ?></p>
                <p><span class="lv-invoice-muted">Estimasi Produksi:</span> <?= !empty($invoice->estimasi_waktu) ? (int) $invoice->estimasi_waktu . ' hari' : '-'; ?></p>
            </div>
        </div>

        <!-- RINCIAN PRODUK -->
        <div class="lv-invoice-table-wrap">
            <table class="lv-invoice-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Deskripsi</th>
                        <th class="lv-num">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><?= html_escape($invoice->kategori_custom); ?><p class="lv-invoice-muted" style="overflow-wrap:anywhere"><?= nl2br(html_escape($invoice->detail_custom)); ?></p></td>
                        <td class="lv-num"><?= $rupiah($invoice->estimasi_harga); ?></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Diskon (<?= (int) $invoice->diskon_custom; ?>%)</td>
                        <td class="lv-num">- <?= $rupiah($invoice->potongan); ?></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><strong>Total pesanan</strong></td>
                        <td class="lv-num"><strong><?= $rupiah($invoice->total_bayar); ?></strong></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Uang muka terbayar</td>
                        <td class="lv-num">- <?= $rupiah($invoice->jumlah_dp); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- TOTAL TAGIHAN -->
        <div class="lv-invoice-total">
            <span>Total Tagihan Pelunasan</span>
            <strong><?= $rupiah($invoice->nominal_invoice_pelunasan); ?></strong>
        </div>
        <p class="lv-invoice-note">Sisa tagihan saat ini: <?= $rupiah($invoice->sisa_tagihan); ?>.</p>
        <p class="lv-invoice-note">Invoice ini merupakan dokumen tagihan, bukan bukti penerimaan pembayaran.</p>
    </article>

    <!-- AKSI INVOICE -->
    <?php if (!$mode_cetak): ?>
        <div class="lv-invoice-actions">
            <a class="lv-invoice-download" target="_blank" rel="noopener" href="<?= site_url('kasir/pelunasan_custom/download_invoice/' . (int) $invoice->id_pembayaran); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/></svg>
                <span>Cetak / Simpan PDF</span>
            </a>
        </div>
    <?php else: ?>
        <div class="lv-invoice-actions">
            <button type="button" class="lv-invoice-download" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    <?php endif; ?>
</section>

<?php if ($mode_cetak): ?>
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
<?php endif; ?>
</body>
</html>
