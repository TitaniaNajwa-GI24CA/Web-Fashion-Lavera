<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$estimasi = (float) $pesanan->estimasi_harga;
$nominal_dp = (float) ($pesanan->jumlah_dp ?? $pesanan->uang_muka);
$sisa_pelunasan = max(0, $estimasi - $nominal_dp);
$status_dp = strtolower(trim($pesanan->status_dp ?? 'belum_bayar'));

$status_list = [
    'belum_bayar' => ['Awaiting Payment', 'unpaid'],
    'ditolak' => ['Payment Rejected', 'unpaid'],
    'menunggu_verifikasi' => ['Awaiting Verification', 'waiting'],
    'menunggu_pembayaran_cash' => ['Awaiting Cash Payment', 'waiting'],
    'berhasil' => ['Payment Completed', 'paid']
];

$status = $status_list[$status_dp] ?? ['Unknown Status', 'unpaid'];
$status_invoice = $status[0];
$status_class = $status[1];

$bisa_bayar = in_array($status_dp, ['belum_bayar', 'ditolak']);

$rupiah = function($nominal){
    return 'Rp '.number_format($nominal, 0, ',', '.');
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lavéra — Invoice <?= html_escape($pesanan->kode_dp ?? ''); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/invoice.css'); ?>">
</head>

<body>

<div class="invoice-wrapper">

    <?php if($this->session->flashdata('payment_success')): ?>
        <div class="payment-alert success">
            <?= html_escape($this->session->flashdata('payment_success')); ?>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
        <div class="payment-alert error">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <div class="invoice-paper">
        <div class="invoice-frame">
            <div class="invoice-inner">

                <!-- BRAND HEADER -->
                <header class="brand-header">

                    <?php foreach(['left', 'right'] as $side): ?>
                        <svg class="ornament ornament-<?= $side; ?>"
                             viewBox="0 0 120 160"
                             fill="none"
                             xmlns="http://www.w3.org/2000/svg">

                            <g stroke="currentColor" stroke-width="0.9">
                                <path d="M10 160 Q65 90 30 8"/>
                                <path d="M24 138 Q95 115 104 32"/>
                                <path d="M34 100 Q2 90 9 55 Q40 66 34 100"/>
                                <path d="M41 80 Q74 50 63 28 Q38 45 41 80"/>
                                <path d="M36 51 Q4 35 12 13 Q40 25 36 51"/>
                                <path d="M66 112 Q50 80 73 67 Q89 93 66 112"/>
                                <path d="M85 89 Q118 75 111 52 Q88 57 85 89"/>
                                <path d="M98 61 Q79 32 98 13 Q114 39 98 61"/>
                                <path d="M18 145 Q0 123 8 106 Q30 120 18 145"/>
                            </g>
                        </svg>
                    <?php endforeach; ?>

                    <div class="brand-content">
                        <img src="<?= base_url('assets/img/logo-lavera.png'); ?>"
                             class="brand-logo"
                             alt="Lavéra"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='block';">

                        <div class="brand-name" style="display:none;">Lavéra</div>

                        <p class="brand-subtitle">Atelier & Custom Wear</p>
                        <div class="brand-divider">✧</div>
                        <div class="brand-tagline">Crafted exclusively for you.</div>
                    </div>
                </header>

                <main class="invoice-content">

                    <!-- INVOICE HEADING -->
                    <div class="invoice-heading">
                        <div>
                            <h1>Down Payment Invoice</h1>
                            <p>Custom Wear</p>
                        </div>

                        <div class="invoice-status <?= $status_class; ?>">
                            <i class="fa-regular <?= $status_dp == 'berhasil'
                                ? 'fa-circle-check'
                                : ($status_dp == 'ditolak' ? 'fa-circle-xmark' : 'fa-clock'); ?>">
                            </i>

                            <?= html_escape($status_invoice); ?>
                        </div>
                    </div>

                    <!-- CUSTOMER INFORMATION -->
                    <div class="invoice-information">

                        <div class="customer-info">
                            <h3 class="section-label">Prepared Exclusively For</h3>

                            <h4 class="customer-name">
                                <?= html_escape($pesanan->nama_user); ?>
                            </h4>

                            <p><?= nl2br(html_escape($pesanan->alamat ?? '-')); ?></p>
                            <p><?= html_escape($pesanan->no_telepon ?? '-'); ?></p>
                            <p><?= html_escape($pesanan->email ?? '-'); ?></p>
                        </div>

                        <div class="invoice-details">
                            <h3 class="section-label">Invoice Details</h3>

                            <div class="detail-row">
                                <span>Invoice No.</span>
                                <strong><?= html_escape($pesanan->kode_dp ?? '-'); ?></strong>
                            </div>

                            <div class="detail-row">
                                <span>Order No.</span>
                                <strong><?= html_escape($pesanan->kode_pesanan); ?></strong>
                            </div>

                            <div class="detail-row">
                                <span>Order Date</span>
                                <strong>
                                    <?= !empty($pesanan->tanggal_pesanan)
                                        ? date('d M Y', strtotime($pesanan->tanggal_pesanan))
                                        : '-'; ?>
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Order Type</span>
                                <strong>Custom Wear</strong>
                            </div>

                            <div class="detail-row">
                                <span>Payment Type</span>
                                <strong>Down Payment</strong>
                            </div>
                        </div>

                    </div>

                    <div class="invoice-summary">

                        <div class="summary-details">
                            <div class="summary-row">
                                <span>Estimasi Harga</span>
                                <strong><?= $rupiah($estimasi); ?></strong>
                            </div>

                            <div class="summary-row">
                                <span>Diskon Custom</span>
                                <strong><?= html_escape($pesanan->diskon_custom ?? 0); ?>%</strong>
                            </div>

                            <div class="summary-row">
                                <span>Uang Muka</span>
                                <strong><?= $rupiah($nominal_dp); ?></strong>
                            </div>

                            <div class="summary-row">
                                <span>Tagihan Pelunasan</span>
                                <strong><?= $rupiah($sisa_pelunasan); ?></strong>
                            </div>
                        </div>

                        <div class="total-box">
                            <p class="total-label">TOTAL DOWN PAYMENT</p>
                            <h2 class="total-amount"><?= $rupiah($nominal_dp); ?></h2>
                            <span class="total-caption">Indonesian Rupiah · IDR</span>
                        </div>

                    </div>

                    <!-- PAYMENT INFORMATION -->
                    <div class="invoice-bottom">

                        <div class="payment-information">
                            <h3 class="section-label">Payment Details</h3>

                            <?php if($status_dp == 'berhasil'): ?>

                                <p class="bank-name">Payment Completed</p>
                                <p>Metode pembayaran: <?= html_escape(ucfirst($pesanan->metode_dp ?? '-')); ?></p>
                                <p>Pembayaran uang muka telah berhasil diverifikasi.</p>

                            <?php elseif($status_dp == 'menunggu_verifikasi'): ?>

                                <p class="bank-name">Awaiting Verification</p>
                                <p>Bukti pembayaran sedang diperiksa oleh kasir Lavéra.</p>

                            <?php elseif($status_dp == 'menunggu_pembayaran_cash'): ?>

                                <p class="bank-name">Cash Payment</p>
                                <p>Silakan menyelesaikan pembayaran melalui kasir Lavéra.</p>

                            <?php elseif($bisa_bayar): ?>

                                <p class="bank-name">Bank Central Asia</p>
                                <p class="bank-number">7435667040</p>
                                <p>A/N LAVERA FASHION</p>
                                <p>Pembayaran tunai juga tersedia melalui kasir.</p>

                            <?php else: ?>

                                <p>Silakan hubungi kasir untuk informasi pembayaran.</p>

                            <?php endif; ?>
                        </div>

                        <div class="invoice-notes">
                            <h3 class="section-label">A Little Note</h3>

                            <p>Invoice ini diterbitkan atas tagihan uang muka pesanan pakaian custom yang telah disetujui.</p>

                            <?php if($bisa_bayar): ?>
                                <p>Silakan melakukan konfirmasi pembayaran melalui tombol yang tersedia di bawah invoice.</p>
                            <?php endif; ?>

                            <p>Dokumen ini bukan merupakan kwitansi atau bukti penerimaan pembayaran.</p>
                        </div>

                    </div>

                </main>

                <!-- FOOTER -->
                <footer class="invoice-footer">
                    <div class="footer-ornament">♡</div>
                    <p class="thank-you">Made with love, made for you.</p>
                    <p class="footer-description">Thank you for being part of the Lavéra story.</p>
                    <p class="footer-brand">LAVÉRA</p>
                </footer>

            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="invoice-toolbar">
        <div class="toolbar-actions">

            <button type="button" class="toolbar-btn" onclick="window.print()">
                <i class="fa-solid fa-download"></i>
                Download PDF
            </button>

            <?php if($bisa_bayar): ?>

                <button type="button" class="toolbar-btn primary" id="openDpModal">
                    <i class="fa-solid fa-wallet"></i>
                    Konfirmasi Pembayaran
                </button>

            <?php elseif($status_dp == 'menunggu_verifikasi'): ?>

                <button type="button" class="toolbar-btn primary" disabled>
                    <i class="fa-regular fa-clock"></i>
                    Menunggu Verifikasi
                </button>

            <?php elseif($status_dp == 'menunggu_pembayaran_cash'): ?>

                <button type="button" class="toolbar-btn primary" disabled>
                    <i class="fa-regular fa-clock"></i>
                    Menunggu Pembayaran
                </button>

            <?php elseif($status_dp == 'berhasil'): ?>

                <button type="button" class="toolbar-btn primary" disabled>
                    <i class="fa-solid fa-circle-check"></i>
                    Pembayaran DP Lunas
                </button>

            <?php else: ?>

                <button type="button" class="toolbar-btn" disabled>
                    Pembayaran Tidak Tersedia
                </button>

            <?php endif; ?>

        </div>
    </div>

</div>

<!-- PAYMENT MODAL -->
<?php if($bisa_bayar): ?>

<div class="payment-confirm-modal" id="dpPaymentModal"
     role="dialog" aria-modal="true" aria-labelledby="dpModalTitle">

    <div class="payment-confirm-box">

        <button type="button" class="payment-confirm-close"
                id="closeDpModal" aria-label="Tutup">&times;</button>

        <div class="payment-confirm-header">
            <img src="<?= base_url('assets/img/logo-lavera.png'); ?>" alt="Lavéra">
            <h2 id="dpModalTitle">Konfirmasi Pembayaran</h2>
            <p>Custom Wear · Down Payment</p>
        </div>

        <div class="payment-confirm-info">

            <div class="detail-row">
                <span>Nama Customer</span>
                <strong><?= html_escape($pesanan->nama_user); ?></strong>
            </div>

            <div class="detail-row">
                <span>Nomor Pesanan</span>
                <strong><?= html_escape($pesanan->kode_pesanan); ?></strong>
            </div>

            <div class="detail-row">
                <span>Jenis Pembayaran</span>
                <strong>Uang Muka Custom</strong>
            </div>

            <div class="detail-row">
                <span>Total Tagihan</span>
                <strong><?= $rupiah($nominal_dp); ?></strong>
            </div>

        </div>

        <?= form_open_multipart('pesanan/simpan-pembayaran-custom'); ?>

            <input type="hidden" name="id_pesanan" value="<?= (int) $pesanan->id_pesanan; ?>">
            <input type="hidden" name="id_request" value="<?= (int) $pesanan->id_request; ?>">
            <input type="hidden" name="id_pembayaran" value="<?= (int) $pesanan->id_pembayaran_dp; ?>">
            <input type="hidden" name="jenis_pembayaran" value="uang_muka_custom">

            <div class="order-input-group">
                <label for="metodeDpPayment">Metode Pembayaran</label>

                <select name="metode_pembayaran" id="metodeDpPayment" required>
                    <option value="">Pilih Metode Pembayaran</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="cash">Tunai</option>
                </select>
            </div>

            <div class="payment-info" id="dpTransferInfo">
                <strong>Bank Central Asia (BCA)</strong>
                <p class="modal-bank-number">7435667040</p>
                <p>A/N LAVERA FASHION</p>
                <p>Silakan transfer sesuai nominal tagihan dan unggah bukti pembayaran.</p>
            </div>

            <div class="payment-info" id="dpCashInfo">
                <strong>Pembayaran Tunai</strong>
                <p>Silakan menyelesaikan pembayaran melalui kasir Lavéra.</p>
            </div>

            <div class="order-input-group" id="dpUploadGroup" style="display:none;">
                <label for="buktiDpPayment">Upload Bukti Pembayaran</label>

                <input type="file"
                       name="bukti_pembayaran"
                       id="buktiDpPayment"
                       accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit" class="payment-confirm-submit">
                <i class="fa-solid fa-check"></i>
                Konfirmasi Pembayaran
            </button>

        <?= form_close(); ?>

    </div>
</div>

<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function(){

    const modal = document.getElementById("dpPaymentModal");
    const open = document.getElementById("openDpModal");
    const close = document.getElementById("closeDpModal");

    if(!modal || !open || !close) return;

    function closeModal(){
        modal.classList.remove("active");
        document.body.style.overflow = "";
        open.focus();
    }

    open.addEventListener("click", function(){
        modal.classList.add("active");
        document.body.style.overflow = "hidden";
        close.focus();
    });

    close.addEventListener("click", closeModal);

    modal.addEventListener("click", function(e){
        if(e.target === modal) closeModal();
    });

    document.addEventListener("keydown", function(e){
        if(e.key === "Escape" && modal.classList.contains("active")){
            closeModal();
        }
    });

    const metode = document.getElementById("metodeDpPayment");
    const transfer = document.getElementById("dpTransferInfo");
    const cash = document.getElementById("dpCashInfo");
    const upload = document.getElementById("dpUploadGroup");
    const bukti = document.getElementById("buktiDpPayment");

    metode.addEventListener("change", function(){

        const isTransfer = this.value === "transfer";
        const isCash = this.value === "cash";

        transfer.style.display = isTransfer ? "block" : "none";
        cash.style.display = isCash ? "block" : "none";
        upload.style.display = isTransfer ? "block" : "none";

        bukti.required = isTransfer;
        bukti.disabled = !isTransfer;

        if(!isTransfer) bukti.value = "";
    });

    bukti.disabled = true;
});
</script>

</body>
</html>