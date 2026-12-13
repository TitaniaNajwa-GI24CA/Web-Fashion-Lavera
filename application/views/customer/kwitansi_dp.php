<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nominal_dp = (float) $pesanan->jumlah_dp;

$nomor_kwitansi = 'KWT-' . $pesanan->kode_dp;

$tanggal_dp = !empty($pesanan->tanggal_dp)
    ? date('d M Y', strtotime($pesanan->tanggal_dp))
    : '-';

$metode_dp = strtolower($pesanan->metode_dp ?? '');

if($metode_dp == 'transfer'){
    $metode_pembayaran = 'Bank Transfer';
}elseif($metode_dp == 'cash'){
    $metode_pembayaran = 'Cash';
}else{
    $metode_pembayaran = '-';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Lavéra — Down Payment Receipt
    </title>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="<?= base_url('assets/css/invoice.css'); ?>">

</head>

<body>

<div class="invoice-wrapper">

    <div class="invoice-paper">

        <div class="invoice-frame">

            <div class="invoice-inner">

                <!-- BRAND HEADER -->

                <header class="brand-header">

                    <svg class="ornament ornament-left"
                         viewBox="0 0 120 160"
                         fill="none">

                        <g stroke="currentColor"
                           stroke-width="0.9">

                            <path d="M10 160 Q65 90 30 8"/>
                            <path d="M24 138 Q95 115 104 32"/>
                            <path d="M34 100 Q2 90 9 55 Q40 66 34 100"/>
                            <path d="M41 80 Q74 50 63 28 Q38 45 41 80"/>
                            <path d="M36 51 Q4 35 12 13 Q40 25 36 51"/>
                            <path d="M66 112 Q50 80 73 67 Q89 93 66 112"/>
                            <path d="M85 89 Q118 75 111 52 Q88 57 85 89"/>
                            <path d="M98 61 Q79 32 98 13 Q114 39 98 61"/>

                        </g>

                    </svg>

                    <svg class="ornament ornament-right"
                         viewBox="0 0 120 160"
                         fill="none">

                        <g stroke="currentColor"
                           stroke-width="0.9">

                            <path d="M10 160 Q65 90 30 8"/>
                            <path d="M24 138 Q95 115 104 32"/>
                            <path d="M34 100 Q2 90 9 55 Q40 66 34 100"/>
                            <path d="M41 80 Q74 50 63 28 Q38 45 41 80"/>
                            <path d="M36 51 Q4 35 12 13 Q40 25 36 51"/>
                            <path d="M66 112 Q50 80 73 67 Q89 93 66 112"/>
                            <path d="M85 89 Q118 75 111 52 Q88 57 85 89"/>
                            <path d="M98 61 Q79 32 98 13 Q114 39 98 61"/>

                        </g>

                    </svg>

                    <div class="brand-content">

                        <img
                            src="<?= base_url('assets/img/logo-lavera.png'); ?>"
                            class="brand-logo"
                            alt="Lavera"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
                        >

                        <div class="brand-name"
                             style="display:none;">
                            Lavéra
                        </div>

                        <p class="brand-subtitle">
                            Atelier &amp; Custom Wear
                        </p>

                        <div class="brand-divider">✧</div>

                        <div class="brand-tagline">
                            Crafted exclusively for you.
                        </div>

                    </div>

                </header>

                <!-- RECEIPT CONTENT -->

                <main class="invoice-content">

                    <!-- RECEIPT HEADING -->

                    <div class="invoice-heading">

                        <div>

                            <h1>Down Payment Receipt</h1>

                            <p>Official Payment Receipt</p>

                        </div>

                        <div class="invoice-status paid">

                            <i class="fa-solid fa-circle-check"></i>

                            Payment Verified

                        </div>

                    </div>

                    <!-- CUSTOMER INFORMATION -->

                    <div class="invoice-information">

                        <div class="customer-info">

                            <div class="section-label">
                                Received From
                            </div>

                            <div class="customer-name">

                                <?= html_escape($pesanan->nama_user); ?>

                            </div>

                            <p>

                                <?= nl2br(html_escape($pesanan->alamat ?? '-')); ?>

                            </p>

                            <p>

                                <?= html_escape($pesanan->no_telepon ?? '-'); ?>

                            </p>

                            <p>

                                <?= html_escape($pesanan->email ?? '-'); ?>

                            </p>

                        </div>

                        <!-- RECEIPT DETAILS -->

                        <div class="invoice-details">

                            <div class="section-label">
                                Receipt Details
                            </div>

                            <div class="detail-row">

                                <span>Receipt No.</span>

                                <strong>

                                    <?= html_escape($nomor_kwitansi); ?>

                                </strong>

                            </div>

                            <div class="detail-row">

                                <span>Order No.</span>

                                <strong>

                                    <?= html_escape($pesanan->kode_pesanan); ?>

                                </strong>

                            </div>

                            <div class="detail-row">

                                <span>Payment Date</span>

                                <strong><?= $tanggal_dp; ?></strong>

                            </div>

                            <div class="detail-row">

                                <span>Payment Type</span>

                                <strong>Down Payment</strong>

                            </div>

                            <div class="detail-row">

                                <span>Payment Method</span>

                                <strong><?= $metode_pembayaran; ?></strong>

                            </div>

                        </div>

                    </div>

                    <!-- PAYMENT SUMMARY -->

                    <div class="invoice-summary">

                        <div class="summary-details">

                            <div class="section-label">
                                Payment Summary
                            </div>

                            <div class="summary-row">

                                <span>Jenis Pesanan</span>

                                <strong>Custom Wear</strong>

                            </div>

                            <div class="summary-row">

                                <span>Kode Pembayaran</span>

                                <strong>

                                    <?= html_escape($pesanan->kode_dp); ?>

                                </strong>

                            </div>

                            <div class="summary-row">

                                <span>Uang Muka Diterima</span>

                                <strong>

                                    Rp <?= number_format($nominal_dp, 0, ',', '.'); ?>

                                </strong>

                            </div>

                            <div class="summary-row">

                                <span>Status Pembayaran DP</span>

                                <strong style="color:#52745c;">

                                    Lunas

                                </strong>

                            </div>

                        </div>

                        <!-- TOTAL RECEIVED -->

                        <div class="total-box">

                            <div class="total-label">

                                TOTAL PAYMENT RECEIVED

                            </div>

                            <div class="total-amount">

                                Rp <?= number_format($nominal_dp, 0, ',', '.'); ?>

                            </div>

                            <div class="total-caption">

                                Indonesian Rupiah · IDR

                            </div>

                        </div>

                    </div>

                    <!-- PAYMENT CONFIRMATION -->

                    <div class="invoice-bottom">

                        <div class="payment-information">

                            <div class="section-label">

                                Payment Confirmation

                            </div>

                            <p class="bank-name"
                               style="color:#52745c;">

                                <i class="fa-solid fa-circle-check"></i>

                                Payment Successful

                            </p>

                            <p>

                                Pembayaran uang muka telah diterima
                                dan berhasil diverifikasi oleh kasir.

                            </p>

                        </div>

                        <div class="invoice-notes">

                            <div class="section-label">

                                A Little Note

                            </div>

                            <p>

                                Kwitansi ini merupakan bukti penerimaan
                                pembayaran uang muka atas pesanan
                                custom Lavéra.

                            </p>

                            <p>

                                Dokumen ini diterbitkan secara elektronik
                                oleh sistem.

                            </p>

                        </div>

                    </div>

                </main>

                <!-- FOOTER -->

                <footer class="invoice-footer">

                    <div class="footer-ornament">♡</div>

                    <div class="thank-you">

                        Made with love, made for you.

                    </div>

                    <p class="footer-description">

                        Thank you for being part of the Lavéra story.

                    </p>

                    <div class="footer-brand">

                        LAVÉRA

                    </div>

                </footer>

            </div>

        </div>

    </div>

    <!-- DOWNLOAD PDF -->

    <div class="invoice-toolbar">

        <button type="button"
                class="toolbar-btn primary"
                onclick="window.print()">

            <i class="fa-solid fa-download"></i>

            Download PDF

        </button>

    </div>

</div>

</body>

</html>