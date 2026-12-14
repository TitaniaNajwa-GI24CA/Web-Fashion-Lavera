<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Kwitansi pelunasan: nominal utama adalah pembayaran pelunasan.
$rupiah = function ($nilai) {
    $nilai = (float) $nilai;
    return 'Rp ' . number_format($nilai, abs($nilai - round($nilai)) > 0.00001 ? 2 : 0, ',', '.');
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi Pelunasan Custom - <?= html_escape($kwitansi->no_kwitansi); ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body{
            margin:0;
            padding:40px;
            background:#fff0f4;
            font-family: 'Cormorant Garamond', serif;
            color:#4b2f28;
        }

        .receipt-box{
            max-width:850px;
            margin:auto;
            background:rgba(255,255,255,.96);
            border-radius:32px;
            padding:40px;
        }

        .receipt-header{
            display:flex;
            align-items:center;
            gap:40px;
            border-bottom:1px dashed #efd5dc;
            padding-bottom:26px;
            margin-bottom:30px;
        }

        .receipt-header img{
            width:145px;
        }

        .receipt-title{
            flex:1;
            text-align:center;
        }

        .receipt-title small{
            color:#e38ca5;
            font-weight:700;
        }

        .receipt-title h1{
            margin:10px 0;
            font-size:42px;
            line-height:1;
            font-family: 'Cormorant Garamond', serif;
            color:#4b2f28;
        }

        .receipt-title span{
            color:#7d6159;
            font-size:18px;
        }

        .receipt-section{
            margin-top:25px;
        }

        .receipt-section h3{
            margin-bottom:14px;
            color:#4b2f28;
        }

        .receipt-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
        }

        .receipt-info{
            background:#fff7fa;
            border-radius:18px;
            padding:16px;
        }

        .receipt-info small{
            display:block;
            color:#9b7c73;
            margin-bottom:6px;
        }

        .receipt-info b{
            color:#4b2f28;
        }

        .receipt-table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:18px;
            margin-top:12px;
        }

        .receipt-table th{
            background:#fff0f5;
            color:#9b536b;
            padding:14px;
            text-align:left;
        }

        .receipt-table td{
            padding:14px;
            border-bottom:1px solid #f4dbe2;
        }

        .receipt-total{
            margin-top:24px;
            background:linear-gradient(135deg,#fff0f5,#fff7fa);
            border-radius:22px;
            padding:20px;
            text-align:right;
        }

        .receipt-total span{
            color:#9b7c73;
        }

        .receipt-total h2{
            margin:8px 0 0;
            font-size:32px;
            color:#4b2f28;
        }

        .receipt-signature{
            margin-top:50px;
            display:flex;
            justify-content:flex-end;
        }

        .receipt-sign-box{
            min-width:220px;
            text-align:center;
        }

        .signature-space{
            height:80px;
        }

        .receipt-sign-box small{
            color:#9b7c73;
        }

        .receipt-sign-box strong{
            display:block;
            color:#4b2f28;
        }

        .receipt-sign-box span{
            font-size:13px;
            color:#9b7c73;
        }

        .print-area {
            display: flex;
            gap: 16px;
            margin-top: 30px;
            font-family: 'Lato', Arial, sans-serif;
        }

        .print-area a,
        .print-area button {
            flex: 1;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 54px;
            padding: 14px 20px;
            border: 1px solid #dcb3c1;
            border-radius: 14px;
            font: 700 15px 'Lato', Arial, sans-serif;
            color: #a05e77;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s, transform .2s, box-shadow .2s;
        }

        .print-area a { background: #fff; }
        .print-area button { background: #fae6ed; }
        .print-area svg { width: 20px; height: 20px; flex-shrink: 0; }
        .print-area a:hover,
        .print-area button:hover {
            background: #f6dce5;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(160, 94, 119, .12);
        }
        .print-area a:focus-visible,
        .print-area button:focus-visible {
            outline: 2px solid #a05e77;
            outline-offset: 3px;
        }
        @media (prefers-reduced-motion: reduce) {
            .print-area a, .print-area button { transition: none; }
            .print-area a:hover, .print-area button:hover { transform: none; }
        }
        .receipt-table-wrap{overflow-x:auto;}
        @media screen and (max-width:600px){
            body{padding:12px;}
            .receipt-box{padding:20px;border-radius:20px;}
            .receipt-header{flex-direction:column;gap:12px;}
            .receipt-title h1{font-size:32px;}
            .receipt-grid{grid-template-columns:1fr;}
            .print-area{gap:8px;}
            .print-area a,.print-area button{padding:12px 8px;font-size:13px;}
        }
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            html, body {
                margin: 0;
                padding: 0;
                background: #fff;
                font-size: 11pt;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .receipt-box {
                width: 100%;
                max-width: none;
                box-sizing: border-box;
                padding: 0;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
            }

            .receipt-header {
                gap: 20px;
                padding-bottom: 12px;
                margin-bottom: 14px;
                break-inside: avoid;
            }

            .receipt-header img { width: 100px; }
            .receipt-title h1 { font-size: 28px; margin: 5px 0; }
            .receipt-title span { font-size: 14px; }
            .receipt-section { margin-top: 12px; }
            .receipt-section h3 { margin: 0 0 7px; font-size: 14px; break-after: avoid; }
            .receipt-grid { grid-template-columns: 1fr 1fr; gap: 7px; break-inside: avoid; }
            .receipt-info { padding: 8px 10px; border-radius: 8px; }
            .receipt-info small { margin-bottom: 3px; }
            .receipt-table-wrap { overflow: visible; }
            .receipt-table { margin-top: 6px; overflow: visible; border-radius: 0; font-size: 10pt; }
            .receipt-table th, .receipt-table td { padding: 6px 8px; }
            .receipt-table thead { display: table-header-group; }
            .receipt-table tr { break-inside: avoid; }
            .receipt-total { margin-top: 12px; padding: 10px 14px; border-radius: 10px; break-inside: avoid; }
            .receipt-total h2 { margin: 4px 0 0; font-size: 24px; }
            .receipt-signature { margin-top: 18px; break-inside: avoid; }
            .receipt-sign-box { min-width: 170px; }
            .signature-space { height: 42px; }
            .print-area { display: none !important; }
        }
    </style>
</head>

<body>

<div class="receipt-box">

    <div class="receipt-header">
        <img src="<?= base_url('assets/img/logo-lavera.png'); ?>" alt="Lavéra">

        <div class="receipt-title">
            <small>Lavéra Fashion Receipt</small>
            <h1>Kwitansi Pelunasan Custom</h1>
            <span><?= html_escape($kwitansi->no_kwitansi); ?></span>
        </div>
    </div>

    <div class="receipt-section">
        <h3>Data Customer</h3>

        <div class="receipt-grid">
            <div class="receipt-info">
                <small>Nama Customer</small>
                <b><?= html_escape($kwitansi->nama_user); ?></b>
            </div>

            <div class="receipt-info">
                <small>No. Telepon</small>
                <b><?= html_escape($kwitansi->no_telepon); ?></b>
            </div>

            <div class="receipt-info">
                <small>Kode Pesanan</small>
                <b><?= html_escape($kwitansi->kode_pesanan); ?></b>
            </div>

            <div class="receipt-info">
                <small>Tanggal Pembayaran</small>
                <b><?= !empty($kwitansi->tanggal_pembayaran) ? date('d M Y H:i', strtotime($kwitansi->tanggal_pembayaran)) : '-'; ?></b>
            </div>
        </div>
    </div>

    <div class="receipt-section">
        <h3>Rincian Pesanan Custom</h3>

        <div class="receipt-grid">
            <div class="receipt-info">
                <small>Kategori Custom</small>
                <b><?= html_escape($kwitansi->kategori_custom); ?></b>
            </div>
            <div class="receipt-info">
                <small>Referensi Invoice Pelunasan</small>
                <b><?= html_escape($kwitansi->no_invoice); ?></b>
            </div>
        </div>

        <div class="receipt-table-wrap">
            <table class="receipt-table">
                <thead>
                    <tr><th>Keterangan</th><th>Nominal</th></tr>
                </thead>
                <tbody>
                    <tr><td>Harga Custom</td><td><?= $rupiah($kwitansi->estimasi_harga); ?></td></tr>
                    <tr><td>Diskon (<?= (int) $kwitansi->diskon_custom; ?>%)</td><td><?= $rupiah($kwitansi->potongan); ?></td></tr>
                    <tr><td>Total Pesanan</td><td><?= $rupiah($kwitansi->total_pesanan); ?></td></tr>
                    <tr><td>Uang Muka Terbayar</td><td><?= $rupiah($kwitansi->jumlah_dp); ?></td></tr>
                    <tr><td>Pelunasan Terbayar</td><td><?= $rupiah($kwitansi->nominal_pelunasan); ?></td></tr>
                    <tr><td>Total Pembayaran Keseluruhan</td><td><?= $rupiah($kwitansi->total_terbayar); ?></td></tr>
                    <tr><td>Sisa Tagihan</td><td><?= $rupiah($kwitansi->sisa_tagihan); ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="receipt-section">
        <h3>Informasi Pembayaran</h3>

        <div class="receipt-grid">
            <div class="receipt-info">
                <small>Metode Pembayaran</small>
                <b><?= $kwitansi->metode_pembayaran === 'cash' ? 'Tunai' : html_escape(ucfirst($kwitansi->metode_pembayaran ?? '')); ?></b>
            </div>

            <div class="receipt-info">
                <small>Status</small>
                <b>LUNAS</b>
            </div>
        </div>
    </div>

    <div class="receipt-total">
        <span>Total Pelunasan Diterima</span>
        <h2><?= $rupiah($kwitansi->nominal_pelunasan); ?></h2>
    </div>

    <div class="receipt-signature">
        <div class="receipt-sign-box">
            <small>Diverifikasi Oleh</small>
            <small><?= !empty($kwitansi->tanggal_verifikasi) ? date('d M Y H:i', strtotime($kwitansi->tanggal_verifikasi)) : 'Tanggal tidak tercatat'; ?></small>
            <div class="signature-space"></div>
            <strong><?= html_escape($kwitansi->nama_kasir); ?></strong>
            <span>Kasir Lavéra</span>
        </div>
    </div>

    <div class="print-area">
        <a href="<?= site_url('pesanan/detail/' . (int) $kwitansi->id_pesanan); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5m7-7-7 7 7 7"/>
            </svg>
            Kembali
        </a>
        <button type="button" onclick="window.print()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/>
            </svg>
            Download PDF
        </button>
    </div>

</div>

<?php if (!empty($auto_print)): ?>
<script>
    window.addEventListener('load', function () { window.print(); });
</script>
<?php endif; ?>
</body>
</html>