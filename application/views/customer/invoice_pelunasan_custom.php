<?php
    $mode_cetak = !empty($auto_print);
    $payment_success = $mode_cetak ? NULL : $this->session->flashdata('payment_success');
    $payment_error = $mode_cetak ? NULL : $this->session->flashdata('error');
    $rupiah = function ($nilai) {
        return 'Rp ' . number_format($nilai, fmod((float) $nilai, 1.0) == 0 ? 0 : 2, ',', '.');
    };
    $status = $invoice->status_pembayaran;
    $metode = $invoice->metode_pembayaran;
    $label = 'Konfirmasi Pembayaran';
    $bisa_konfirmasi = !empty($invoice->boleh_konfirmasi);
    $no_invoice = $invoice->no_invoice;

    if ($status === 'berhasil') {
        $label = 'Pelunasan Terbayar';
    } elseif ($status === 'ditolak') {
        $label = 'Konfirmasi Ulang Pembayaran';
    } elseif ($status === 'menunggu_verifikasi') {
        $label = $metode === 'cash' ? 'Menunggu Pembayaran Tunai' : 'Menunggu Verifikasi';
    } elseif (!$bisa_konfirmasi) {
        $label = 'Konfirmasi Pembayaran Tidak Tersedia';
    }
    if (empty($invoice->nominal_sesuai) && in_array($status, ['belum_bayar', 'ditolak'], true)) {
        $label = 'Tagihan Perlu Diperiksa';
    }
    $tanggal = !empty($invoice->tanggal_invoice) ? $invoice->tanggal_invoice : NULL;
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $waktu = $tanggal ? strtotime($tanggal) : FALSE;
    $tanggal_tampil = $waktu ? date('d', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu) : '-';
?>
<?php if (!$mode_cetak): ?>
    <?php $this->load->view('layouts/header'); ?>
<?php else: ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($no_invoice); ?></title>
</head>
<body>
<?php endif; ?>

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
    /* 07. Modal konfirmasi pembayaran */
    .lv-payment-modal {
        width: min(520px, calc(100% - 32px));
        max-height: 88vh;
        box-sizing: border-box;
        padding: 0;
        border: 1px solid #ead6d1;
        border-radius: 22px;
        background: #fffaf9;
        color: #513630;
        box-shadow: 0 24px 80px rgba(81, 54, 48, .22);
        overflow: auto;
        position: fixed;
        inset: 50% auto auto 50%;
        transform: translate(-50%, -50%);
        margin: 0 !important;
    }
    .lv-payment-modal::backdrop {
        background: rgba(65, 42, 39, .30);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
    }
    .lv-payment-form { padding: 28px; font-family: 'Lato', Arial, sans-serif; }
    .lv-payment-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .lv-payment-heading h2 { margin: 0; font: 700 25px/1.3 'Playfair Display', Georgia, serif; }
    .lv-payment-close {
        flex: 0 0 34px; height: 34px; border: 0; border-radius: 50%;
        background: #f6e7e5; color: #805a50; font-size: 23px; cursor: pointer;
    }
    .lv-payment-total { background: #f9e9ed; padding: 14px; border-radius: 12px; margin: 20px 0; display: flex; justify-content: space-between; gap: 8px; }
    .lv-payment-form [hidden] { display: none !important; }
    .lv-payment-form label { display: block; font-weight: 700; margin: 16px 0 8px; }
    .lv-payment-form select, .lv-payment-form input[type="file"] {
        width: 100%; box-sizing: border-box; padding: 12px;
        border: 1px solid #e7d6d3; border-radius: 10px; background: white;
        font: inherit; color: #513630;
    }
    .lv-payment-info { padding: 16px; margin-top: 16px; background: #fceef1; border-radius: 12px; }
    .lv-payment-info p { margin: 8px 0; }
    .lv-payment-form #lvSubmitPayment {
        width: 100%; margin-top: 22px; padding: 14px 12px; border: 0;
        border-radius: 12px; font: 700 15px/1.5 'Lato', Arial, sans-serif;
        cursor: pointer;
    }
    .lv-payment-form #lvSubmitPayment:disabled { opacity: .65; cursor: wait; }
    @media (max-width: 600px) { .lv-payment-form { padding: 20px; } }
    @media print { .lv-payment-modal { display: none !important; } }

    .lv-payment-form textarea { width:100%; box-sizing:border-box; padding:12px; border:1px solid #e7d6d3; border-radius:10px; font:inherit; color:#513630; resize:vertical; }
    #lvProofPreview { max-width:100%; max-height:200px; object-fit:contain; margin-top:12px; }
</style>

<section class="lv-invoice">
    <?php if (!$mode_cetak): ?>
        <a class="lv-invoice-back" href="<?= site_url('pesanan/detail/' . (int) $invoice->id_pesanan); ?>">&larr; Kembali ke Detail Pesanan</a>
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
                <p class="lv-invoice-status"><?= html_escape($status === 'belum_bayar' ? 'Belum Dibayar' : $label); ?></p>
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
            <a class="lv-invoice-download" target="_blank" rel="noopener" href="<?= site_url('pesanan/download_invoice_pelunasan/' . (int) $invoice->id_pesanan); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/></svg>
                <span>Cetak / Simpan PDF</span>
            </a>
            <?php if ($bisa_konfirmasi): ?>
                <button type="button" class="lv-invoice-confirm" id="lvConfirmPayment">
                    <span><?= html_escape($label); ?></span>
                </button>
            <?php else: ?>
                <span class="lv-invoice-disabled <?= $status === 'berhasil' ? 'lv-status-paid' : (in_array($status, ['menunggu_verifikasi'], true) ? 'lv-status-waiting' : ''); ?>" role="status">
                    <?php if ($status === 'berhasil'): ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <?php endif; ?>
                    <span><?= html_escape($label); ?></span>
                </span>
            <?php endif; ?>
        </div>
        <?php if ($bisa_konfirmasi): ?>
            <dialog class="lv-payment-modal" id="lvPaymentModal" aria-labelledby="lvPaymentTitle">
            <form class="lv-payment-form" id="lvPaymentForm"
                  action="<?= site_url('pesanan/konfirmasi_pelunasan_custom'); ?>"
                  method="post" enctype="multipart/form-data">
                <div class="lv-payment-heading">
                    <h2 id="lvPaymentTitle">Konfirmasi Pelunasan</h2>
                    <button type="button" class="lv-payment-close" id="lvPaymentClose" aria-label="Tutup">&times;</button>
                </div>
                <div class="lv-payment-total"><span>Total tagihan</span><strong><?= $rupiah($invoice->nominal_invoice_pelunasan); ?></strong></div>
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>"
                           value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                <?php endif; ?>
                <input type="hidden" name="id_pesanan" value="<?= (int) $invoice->id_pesanan; ?>">
                <label for="lvPickupMethod">Metode Pengambilan</label>
                <select name="metode_pengambilan" id="lvPickupMethod" required>
                    <option value="">Pilih metode pengambilan</option>
                    <option value="pickup">Pickup / Ambil di toko</option>
                    <option value="delivery">Delivery / Pengiriman</option>
                </select>
                <div class="lv-payment-info" id="lvPickupInfo" hidden>Ambil pesanan di Jl Aria Santika No 43 A, Karawaci, Kota Tangerang, Banten setelah pesanan siap diambil.</div>
                <div id="lvDeliveryInfo" hidden>
                    <label for="lvAddress">Alamat Pengiriman</label>
                    <textarea name="alamat_pengiriman" id="lvAddress" rows="3" disabled><?= html_escape(!empty($invoice->alamat_pengiriman) ? $invoice->alamat_pengiriman : (isset($invoice->alamat) ? $invoice->alamat : '')); ?></textarea>
                    <label for="lvCourier">Ekspedisi</label>
                    <select name="ekspedisi" id="lvCourier" disabled>
                        <option value="">Pilih ekspedisi</option>
                        <?php foreach (array('J&T', 'SiCepat', 'JNE', 'Ninja') as $courier): ?>
                            <option value="<?= html_escape($courier); ?>"><?= html_escape($courier); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <label for="lvPaymentMethod">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="lvPaymentMethod" required>
                    <option value="">Pilih metode pembayaran</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="cash">Cash / Tunai</option>
                </select>
                <div class="lv-payment-info" id="lvTransferInfo" hidden>
                    <strong>Bank Central Asia (BCA)</strong>
                    <p>7435667040</p>
                    <p>A/N LAVERA FASHION</p>
                    <p>Silakan transfer sesuai nominal tagihan dan unggah bukti pembayaran.</p>
                    <?php if (is_file(FCPATH . 'assets/img/qris-lavera.png')): ?>
                        <img src="<?= base_url('assets/img/qris-lavera.png'); ?>" alt="QRIS Lavéra (simulasi)" style="display:block;max-width:180px;width:100%;height:auto;margin:12px auto;">
                    <small>QRIS simulasi — bukan kode pembayaran aktif.</small>
                    <?php endif; ?>
                    <label for="lvPaymentProof">Upload Bukti Pembayaran</label>
                    <input type="file" name="bukti_pembayaran" id="lvPaymentProof"
                           accept=".jpg,.jpeg,.png,.webp" disabled>
                    <small>JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                    <img id="lvProofPreview" alt="Preview bukti pembayaran" hidden>
                </div>
                <div class="lv-payment-info" id="lvCashInfo" hidden>
                    <strong>Pembayaran Tunai</strong>
                    <p>Silahkan bayar langsung ke store kami dengan alamat Jl Aria Santika No 43 A karawaci, Kota Tangerang, Banten.</p>
                </div>
                <button class="lv-invoice-confirm" type="submit" id="lvSubmitPayment">Konfirmasi Pembayaran</button>
            </form>
            </dialog>
        <?php endif; ?>
    <?php else: ?>
        <div class="lv-invoice-actions">
            <button type="button" class="lv-invoice-download" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    <?php endif; ?>
</section>

<script>
    (function () {
        const confirm = document.getElementById('lvConfirmPayment');
        const modal = document.getElementById('lvPaymentModal');
        if (confirm && modal) {
            let previousOverflow = '';
            confirm.addEventListener('click', function () {
                previousOverflow = document.body.style.overflow;
                modal.showModal();
                document.body.style.overflow = 'hidden';
            });
            document.getElementById('lvPaymentClose').addEventListener('click', function () {
                modal.close();
            });
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    const rect = modal.getBoundingClientRect();
                    if (event.clientX < rect.left || event.clientX > rect.right ||
                        event.clientY < rect.top || event.clientY > rect.bottom) modal.close();
                }
            });
            modal.addEventListener('close', function () {
                document.body.style.overflow = previousOverflow;
                confirm.focus();
            });
        }
        const form = document.getElementById('lvPaymentForm');
        if (form) {
            const method = document.getElementById('lvPaymentMethod');
            const proof = document.getElementById('lvPaymentProof');
            const pickup = document.getElementById('lvPickupMethod');
            const address = document.getElementById('lvAddress');
            const courier = document.getElementById('lvCourier');
            const preview = document.getElementById('lvProofPreview');
            let previewUrl = null;
            function syncPickup() {
                const delivery = pickup.value === 'delivery';
                document.getElementById('lvDeliveryInfo').hidden = !delivery;
                document.getElementById('lvPickupInfo').hidden = pickup.value !== 'pickup';
                address.disabled = courier.disabled = !delivery;
                address.required = courier.required = delivery;
            }
            function clearPreview() {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = null;
                preview.removeAttribute('src');
                preview.hidden = true;
            }
            proof.addEventListener('change', function () {
                clearPreview();
                const file = proof.files[0];
                if (!file) return;
                if (file.size > 2097152 || !/\.(jpg|jpeg|png|webp)$/i.test(file.name)) {
                    proof.value = '';
                    alert('Pilih gambar JPG, JPEG, PNG atau WEBP maksimal 2 MB.');
                    return;
                }
                previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                preview.hidden = false;
            });
            pickup.addEventListener('change', syncPickup);
            syncPickup();
            function syncPayment() {
                const transfer = method.value === 'transfer';
                document.getElementById('lvTransferInfo').hidden = !transfer;
                document.getElementById('lvCashInfo').hidden = method.value !== 'cash';
                proof.disabled = !transfer;
                proof.required = transfer;
                if (!transfer) { proof.value = ''; clearPreview(); }
            }
            method.addEventListener('change', syncPayment);
            form.addEventListener('submit', function (event) {
                if (method.value === 'transfer' && proof.files.length &&
                    proof.files[0].size > 2 * 1024 * 1024) {
                    event.preventDefault();
                    alert('Ukuran bukti pembayaran maksimal 2 MB.');
                    return;
                }
                const submit = document.getElementById('lvSubmitPayment');
                if (submit.disabled) {
                    event.preventDefault();
                    return;
                }
                submit.disabled = true;
                submit.textContent = 'Mengirim konfirmasi...';
            });
            syncPayment();
        }
        <?php if ($mode_cetak): ?>
            window.addEventListener('load', function () {
                window.print();
            });
        <?php endif; ?>
    })();
</script>

<?php if (!$mode_cetak): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const success = <?= json_encode($payment_success, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            const error = <?= json_encode($payment_error, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            if (!success && !error) return;
            if (typeof Swal === 'undefined') {
                alert(error || success);
                return;
            }
            Swal.fire({
                title: error ? 'Konfirmasi Gagal' : 'Konfirmasi Berhasil',
                text: error || success,
                icon: error ? 'error' : 'success',
                confirmButtonText: 'OK',
                buttonsStyling: false,
                backdrop: 'rgba(186, 137, 120, 0.25)',
                customClass: {
                    container: 'lavera-cart-backdrop',
                    popup: 'lavera-cart-popup',
                    actions: 'lavera-cart-actions',
                    confirmButton: 'lavera-cart-confirm'
                }
            });
        });
    </script>
    <?php $this->load->view('layouts/footer'); ?>
<?php else: ?>
</body>
</html>
<?php endif; ?>
