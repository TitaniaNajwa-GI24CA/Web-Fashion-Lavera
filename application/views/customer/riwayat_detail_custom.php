<?php
    $this->load->view('layouts/header');
    $r = $pesanan;
    $e = function ($v) { return html_escape((string) $v); };
    $money = function ($v) { return 'Rp ' . number_format((float) $v, ((float) $v == floor((float) $v) ? 0 : 2), ',', '.'); };
    $date = function ($v) { return empty($v) ? '-' : date('d M Y', strtotime($v)); };
    $estimasi_selesai = 'Belum tersedia';
    if (!empty($r->tanggal_invoice_dp) && !empty($r->estimasi_waktu) && (int) $r->estimasi_waktu > 0) {
        $tanggal_awal = substr((string) $r->tanggal_invoice_dp, 0, 10);
        $awal = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal_awal);
        if ($awal && $awal->format('Y-m-d') === $tanggal_awal) {
            $estimasi_selesai = $awal->modify('+' . (int) $r->estimasi_waktu . ' days')->format('d M Y');
        }
    }
    $s = $r->status_pesanan;
    $dp = $r->status_dp ?? '';
    $pl = $r->status_pembayaran_pelunasan ?? '';
    $lunas = $r->status_pelunasan === 'lunas' && (float) $r->sisa_tagihan <= 0;
    $can_nota = $s === 'selesai' && $lunas && $dp === 'berhasil' && $pl === 'berhasil'
        && !empty($r->id_pesanan) && !empty($r->tanggal_selesai)
        && !empty($r->id_pembayaran_pelunasan)
        && round((float) $r->total_terbayar, 2) === round((float) $r->total_bayar, 2);
    $labels = ['pending'=>'Menunggu diproses','diproses'=>'Diproses','diproduksi'=>'Dalam produksi','siap_diambil'=>'Siap diambil','dikirim'=>'Dikirim','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'];
    $payLabels = ['belum_bayar'=>'Belum dibayar','menunggu_verifikasi'=>'Menunggu verifikasi','berhasil'=>'Berhasil','ditolak'=>'Ditolak'];
    $metode = $r->metode_pengambilan ?? '';
    $steps = ['Pesanan dibuat','Diproses',$metode === 'pickup' ? (in_array($s, array('dikirim','selesai'), true) ? 'Sudah diserahkan' : 'Siap diambil') : ($metode === 'delivery' ? 'Dikirim' : 'Pengiriman / pengambilan'),'Selesai'];
    $can_confirm = $s === 'dikirim' && ($metode === 'pickup' || ($metode === 'delivery' && !empty($r->no_resi))) && $lunas && $dp === 'berhasil' && $pl === 'berhasil' && empty($r->tanggal_selesai);
    $success = $this->session->flashdata('penerimaan_success');
    $error = $this->session->flashdata('error');
    $stages = ['pending'=>0,'diproses'=>1,'diproduksi'=>1,'dikirim'=>2,'siap_diambil'=>2,'selesai'=>3];
    $stage = $stages[$s] ?? -1;
?>
<style>
    @import url("https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@400;500;600;700&display=swap");

    .lv-order {

        max-width: 1100px;

        margin: 32px auto;

        padding: 0 18px;

        font-family: Lato,Arial,sans-serif;

        color: #503d39;

    }

    .lv-order * {

        box-sizing: border-box;

    }

    .lv-order h1 {

        font-size: 25px;

        margin: 0;

    }

    .lv-order h2 {

        font-size: 17px;

        margin: 0 0 16px;

    }

    .lv-order p {

        margin: 5px 0;

        line-height: 1.5;

    }

    .lv-order a {

        text-decoration: none;

    }

    .lv-order .lv-card {

        background: #fff;

        border: 1px solid #eee2e5;

        border-radius: 12px;

        padding: 22px;

        margin-bottom: 16px;

    }

    .lv-order .lv-head,.lv-order .lv-line,.lv-order .lv-item {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 14px;

    }

    .lv-order .lv-head {

        margin-bottom: 20px;

        flex-wrap: wrap;

    }

    .lv-order .lv-muted {

        color: #81716d;

        font-size: 13px;

    }

    .lv-order .lv-status {

        color: #a35f75;

        font-weight: 700;

    }

    .lv-order .lv-track {

        display: flex;

        justify-content: space-between;

        margin: 24px 0 8px;

    }

    .lv-order .lv-step {

        flex: 1;

        text-align: center;

        position: relative;

        font-size: 12px;

        color: #8b7d79;

    }

    .lv-order .lv-step:before {

        content: "";

        position: absolute;

        top: 17px;

        left: -50%;

        width: 100%;

        height: 2px;

        background: #eadfe2;

    }

    .lv-order .lv-step:first-child:before {

        display: none;

    }

    .lv-order .lv-step.done:before {

        background: #b77b90;

    }

    .lv-order .lv-dot {

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        width: 36px;

        height: 36px;

        border: 1px solid #e3d6da;

        border-radius: 50%;

        background: #fff;

        margin: 0 auto 8px;

    }

    .lv-order .done .lv-dot {

        background: #b77b90;

        color: white;

        border-color: #b77b90;

    }

    .lv-order .lv-grid {

        display: grid;

        grid-template-columns: minmax(0,1.7fr) minmax(0,1fr);

        gap: 16px;

        align-items: start;

    }

    .lv-order .lv-item {

        padding: 14px 0;

        border-bottom: 1px solid #f1e8eb;

    }

    .lv-order .lv-item:last-child {

        border: 0;

    }

    .lv-order .lv-item img {

        width: 72px;

        height: 88px;

        object-fit: cover;

        border-radius: 7px;

    }

    .lv-order .lv-product {

        flex: 1;

        min-width: 0;

    }

    .lv-order .lv-line {

        margin: 12px 0;

        align-items: flex-start;

    }

    .lv-order .lv-btn {

        display: inline-block;

        border: 1px solid #b77b90;

        border-radius: 7px;

        padding: 10px 15px;

        color: #a35f75;

        font-size: 14px;

    }

    .lv-order .lv-primary {

        background: #b77b90;

        color: #fff;

    }

    .lv-order .lv-actions {

        display: flex;

        gap: 8px;

        flex-wrap: wrap;

        margin-top: 18px;

    }

    .lv-order .lv-total {

        border-top: 1px solid #eee2e5;

        padding-top: 14px;

        font-size: 18px;

    }

    .lv-order .lv-wrap {

        overflow-wrap: anywhere;

    }

    @media (max-width:700px) {

        .lv-order .lv-grid {
            grid-template-columns: 1fr;
        }
        .lv-order .lv-card {
            padding: 15px;
        }
        .lv-order .lv-item {
            gap: 9px;
        }
        .lv-order .lv-item img {
            width: 55px;
            height: 70px;
        }

    }

    .lv-order {

        max-width: 1180px;

        margin: 42px auto;

        color: #493b38;

    }

    .lv-order h1 {

        font-family: "Playfair Display",Georgia,serif;

        font-size: 34px;

        font-weight: 600;

    }

    .lv-order h2 {

        font-size: 16px;

        letter-spacing: .2px;

    }

    .lv-order .lv-card {

        border-radius: 18px;

        padding: 26px;

        box-shadow: 0 8px 30px rgba(95,55,65,.055);

    }

    .lv-order>.lv-card {

        background: linear-gradient(120deg,#f9e4eb,#fff8f4);

        border-color: #eed7df;

    }

    .lv-order .lv-status {

        font-size: 23px;

        font-family: "Playfair Display",Georgia,serif;

    }

    .lv-order .lv-dot {

        width: 46px;

        height: 46px;

        font-size: 17px;

        box-shadow: 0 3px 10px #b77b9018;

    }

    .lv-order .lv-step:before {

        top: 23px;

    }

    .lv-order .lv-track {

        margin: 28px 0 20px;

    }

    .lv-order .lv-grid {

        gap: 22px;

    }

    .lv-order .lv-item img {

        width: 84px;

        height: 106px;

        border-radius: 12px;

    }

    .lv-order .lv-btn {

        border-radius: 10px;

        transition: background .2s,transform .2s;

        display: inline-flex;

        align-items: center;

        gap: 8px;

    }

    .lv-order .lv-btn:hover {

        transform: translateY(-2px);

        background: #f7e7ed;

    }

    .lv-order .lv-primary:hover {

        background: #96566e;

        color: #fff;

    }

    .lv-order .lv-total {

        background: #fcf3f6;

        border: 0;

        border-radius: 12px;

        padding: 16px;

    }

    .lv-order .lv-copy {

        border: 1px solid #e5ccd6;

        background: #fff;

        color: #96566e;

        border-radius: 8px;

        padding: 5px 9px;

        cursor: pointer;

        font: inherit;

        font-size: 12px;

    }

    .lv-order .lv-resi {

        display: flex;

        gap: 8px;

        align-items: center;

        flex-wrap: wrap;

        justify-content: flex-end;

    }

    .lv-order .lv-kicker {

        font-size: 11px;

        letter-spacing: 2px;

        text-transform: uppercase;

        color: #a35f75;

        margin-bottom: 7px;

    }

    .lv-order .lv-step.current .lv-dot {

        outline: 4px solid #e9cbd7;

    }

    .lv-order .lv-actions a {

        flex: 1;

        justify-content: center;

    }

    .lv-order .lv-note {

        background: #faf3f5;

        padding: 12px;

        border-radius: 10px;

        margin-top: 15px !important;

    }

    @media (max-width:700px) {

        .lv-order {
            margin: 22px auto;
            padding: 0 12px;
        }
        .lv-order h1 {
            font-size: 27px;
        }
        .lv-order .lv-card {
            padding: 18px;
        }
        .lv-order .lv-status {
            font-size: 20px;
        }
        .lv-order .lv-dot {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }
        .lv-order .lv-step:before {
            top: 18px;
        }
        .lv-order .lv-item img {
            width: 64px;
            height: 80px;
        }
        .lv-order .lv-grid {
            gap: 0;
        }

    }

    @media (prefers-reduced-motion:reduce) {

        .lv-order .lv-btn {
            transition: none;
        }

    }

    .lv-order .lv-receive {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 16px;

        background: #ffffffb8;

        border: 1px solid #ead4dd;

        border-radius: 14px;

        padding: 16px;

        margin-top: 18px;

    }

    .lv-order button.lv-btn {

        cursor: pointer;

        font-family: inherit;

        font-weight: 700;

    }

    .lv-order .lv-feedback {

        padding: 14px 18px;

        border-radius: 12px;

        margin-bottom: 16px;

        background: #edf5ef;

        color: #356047;

    }

    .lv-order .lv-feedback-error {

        background: #fff0ef;

        color: #963f42;

    }

    .lv-order dialog {

        border: 1px solid #ead4dd;

        border-radius: 22px;

        padding: 28px;

        width: min(420px,calc(100% - 32px));

        color: #493b38;

        text-align: center;

        box-shadow: 0 18px 70px #493b3833;

    }

    .lv-order dialog::backdrop {

        background: #493b3866;

    }

    .lv-order .lv-dialog-icon {

        display: grid;

        place-items: center;

        width: 64px;

        height: 64px;

        border-radius: 50%;

        background: #f9e4eb;

        color: #a35f75;

        font-size: 25px;

        margin: 0 auto 16px;

    }

    .lv-order dialog h2 {

        font-family: "Playfair Display",Georgia,serif;

        font-size: 24px;

    }

    .lv-order dialog .lv-actions {

        justify-content: center;

    }

    .lv-order dialog .lv-btn {

        background: #fff;

    }

    .lv-order dialog .lv-primary {

        background: #b77b90;

    }

    .lv-order dialog .lv-primary:hover {

        background: #96566e;

    }

    @media (max-width:700px) {

        .lv-order .lv-receive {
            align-items: stretch;
            flex-direction: column;
        }
        .lv-order .lv-receive button {
            justify-content: center;
        }

    }

    /* Layout and typography refinement */

    .lv-order {

        margin: 0 auto 48px;

        padding: 44px 24px 0;

        font-family: "Lato",sans-serif;

    }

    .lv-order .lv-head {

        margin-bottom: 26px;

        align-items: flex-end;

    }

    .lv-order .lv-head a {

        display: inline-flex;

        align-items: center;

        margin-bottom: 20px;

    }

    .lv-order .lv-kicker {

        margin-bottom: 8px;

    }

    .lv-order h1,.lv-order h2,.lv-order .lv-status {

        font-family: "Playfair Display",Georgia,serif;

    }

    .lv-order h2 {

        font-size: 21px;

        font-weight: 600;

        margin-bottom: 20px;

    }

    .lv-order .lv-grid {

        align-items: stretch;

        gap: 22px;

    }

    .lv-order .lv-grid>div {

        min-width: 0;

        display: flex;

        flex-direction: column;

        gap: 16px;

    }

    .lv-order .lv-grid>div>.lv-card {

        margin-bottom: 0;

    }

    .lv-order .lv-grid>div:last-child>.lv-card {

        flex: 1;

        display: flex;

        flex-direction: column;

    }

    .lv-order .lv-grid>div:last-child .lv-actions {

        margin-top: auto;

        padding-top: 22px;

    }

    .lv-order .lv-grid>div:last-child .lv-total {

        margin-top: 20px;

    }

    .lv-order .lv-btn,.lv-order .lv-copy {

        font-family: "Lato",sans-serif;

    }

    @media (max-width:700px) {

        .lv-order {
            padding: 28px 14px 0;
            margin-bottom: 28px;
        }
        .lv-order .lv-grid {
            gap: 16px;
        }
        .lv-order h2 {
            font-size: 19px;
        }
        .lv-order .lv-head a {
            margin-bottom: 14px;
        }

    }

    /* Background halaman, menggunakan aset asli Lavéra. */

    .lv-page {

        background: url("<?= base_url('assets/img/background.png') ?>") center top / cover no-repeat;

        min-height: 100vh;

        display: flow-root;

        padding-bottom: 32px;

    }


    .lv-order .custom-designs {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:16px 0;}
    .lv-order .custom-designs img {width:100%;aspect-ratio:1;object-fit:contain;background:#faf0f3;border-radius:12px;}
    .lv-order .custom-description {white-space:pre-wrap;overflow-wrap:anywhere;}
    .lv-order .lv-line {overflow-wrap:anywhere;}
    .lv-order .custom-note {padding:14px;background:#faf0f3;border-radius:12px;margin-top:16px;}
    .lv-order .custom-docs {display:flex;flex-wrap:wrap;gap:12px;margin-top:16px;}
    /* Scoped custom receipt confirmation dialog */
    .lv-order #lv-custom-receive-dialog {position:fixed;inset:0;margin:auto;max-height:90vh;overflow:auto;}
    .lv-order #lv-custom-receive-dialog::backdrop {background:rgba(73,59,56,.45);backdrop-filter:blur(5px);}
    .lv-order #lv-custom-receive-dialog .lv-primary {color:#fff;}
    /* Dokumen transaksi: satu tombol selebar kolom per baris. */
    .lv-order .custom-docs {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr);
        gap: 9px;
        width: 100%;
        margin: 13px 0 0;
    }
    .lv-order .custom-docs > .lv-btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        min-width: 0;
        min-height: 42px;
        box-sizing: border-box;
        margin: 0 !important;
        padding: 10px 12px;
        text-align: center;
        white-space: normal;
        overflow-wrap: anywhere;
        line-height: 1.4;
        border-radius: 9px;
    }
    .lv-order .lv-total {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .lv-order .lv-total strong { margin-left: auto; }
</style>
<main class="lv-page">
<div class="lv-order">
    <div class="lv-head">
        <div>
            <a class="lv-muted" href="<?= site_url('riwayat-pesanan') ?>?filter=custom&amp;subfilter=pesanan">&larr; Kembali ke Riwayat Pesanan</a>
            <div class="lv-kicker">Lavéra &middot; My Orders</div>
            <h1>Detail Pesanan Custom</h1>
        </div>
        <div class="lv-muted"><?= $e($r->kode_pesanan) ?> &middot; <?= $date($r->tanggal_pesanan) ?></div>
    </div>
    <?php if ($success): ?><div class="lv-feedback" role="status"><?= $e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="lv-feedback lv-feedback-error" role="alert"><?= $e($error) ?></div><?php endif; ?>
    <section class="lv-card">
        <div class="lv-line"><strong class="lv-status"><?= $e($metode === 'pickup' && $s === 'dikirim' ? 'Sudah diserahkan' : ($labels[$s] ?? $s)) ?></strong><span><?= $lunas ? 'Lunas' : 'Belum lunas' ?></span></div>
        <?php if ($stage >= 0): ?>
            <div class="lv-track">
                <?php foreach ($steps as $i => $label): ?>
                    <div class="lv-step <?= $i <= $stage ? 'done' : '' ?> <?= $i === $stage ? 'current' : '' ?>">
                        <span class="lv-dot"><?= $i < $stage ? '&#10003;' : $i + 1 ?></span><?= $e($label) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($s === 'selesai'): ?>
            <p>Pesanan telah selesai.</p>
            <p class="lv-muted">Tanggal selesai: <?= $date($r->tanggal_selesai ?? NULL) ?></p>
        <?php elseif ($s === 'siap_diambil'): ?>
            <p>Pesanan siap diambil di toko Lavéra. Admin akan mengonfirmasi penyerahan.</p>
        <?php elseif ($s === 'dikirim' && $metode === 'pickup'): ?>
            <p>Pesanan sudah diserahkan di toko. Konfirmasi setelah barang diterima.</p>
        <?php elseif ($s === 'dikirim'): ?>
            <p>Pesanan telah diserahkan kepada ekspedisi.</p>
        <?php endif; ?>
        <?php if ($can_confirm): ?>
            <div class="lv-receive">
                <div><strong>Sudah menerima pesananmu?</strong><p class="lv-muted">Konfirmasi setelah barang benar-benar diterima.</p></div>
                <button type="button" class="lv-btn lv-primary" id="lv-custom-receive-open">Pesanan Diterima</button>
            </div>
            <dialog id="lv-custom-receive-dialog" aria-labelledby="lv-custom-receive-title">
                <div class="lv-dialog-icon" aria-hidden="true">&#10003;</div>
                <h2 id="lv-custom-receive-title">Konfirmasi Penerimaan</h2>
                <p>Apakah pesananmu sudah diterima dalam kondisi baik dan sesuai?</p>
                <p class="lv-muted">Setelah dikonfirmasi, status pesanan akan menjadi selesai.</p>
                <form method="post" action="<?= $e(site_url('pesanan/konfirmasi_penerimaan_custom')) ?>" id="lv-custom-receive-form">
                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden" name="<?= $e($this->security->get_csrf_token_name()) ?>" value="<?= $e($this->security->get_csrf_hash()) ?>">
                    <?php endif; ?>
                    <input type="hidden" name="id_pesanan" value="<?= (int) $r->id_pesanan ?>">
                    <div class="lv-actions">
                        <button type="button" class="lv-btn" id="lv-custom-receive-cancel" autofocus>Belum</button>
                        <button type="submit" class="lv-btn lv-primary" id="lv-custom-receive-submit">Ya, Sudah</button>
                    </div>
                </form>
            </dialog>
        <?php endif; ?>
    </section>
    <div class="lv-grid">
        <div>
            <section class="lv-card">
                <h2>Informasi Custom</h2>
                <div class="lv-line"><span>Kategori</span><strong><?= $e($r->kategori_custom ?? '-') ?></strong></div>
                <div class="lv-line"><span>Referensi request</span><strong>REQ-<?= sprintf('%06d', $r->id_request) ?></strong></div>
                <div class="custom-designs">
                    <?php foreach (['desain_1','desain_2','desain_3'] as $i => $field): ?>
                        <?php if (!empty($r->$field)): $url = base_url('assets/img/request_custom/' . rawurlencode(basename($r->$field))); ?>
                            <a href="<?= $e($url) ?>" target="_blank" rel="noopener"><img src="<?= $e($url) ?>" alt="Referensi desain <?= $i + 1 ?>"></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <p class="custom-description"><?= $e($r->detail_custom) ?></p>
                <div class="lv-line"><span>Estimasi selesai</span><strong><?= $e($estimasi_selesai) ?></strong></div>
            </section>
            <section class="lv-card">
                <h2>Informasi Customer</h2>
                <div class="lv-line"><span>Nama</span><strong><?= $e($r->nama_user) ?></strong></div>
                <div class="lv-line"><span>No. telepon</span><strong><?= $e($r->no_telepon) ?></strong></div>
                <h2 style="margin-top:20px">Pengiriman / Pengambilan</h2>
                <?php if ($metode === 'delivery'): ?>
                    <p>Delivery</p><p class="custom-description"><?= $e($r->alamat_pengiriman ?: '-') ?></p>
                    <div class="lv-line"><span>Ekspedisi</span><strong><?= $e($r->ekspedisi ?: '-') ?></strong></div>
                    <div class="lv-line"><span>No. resi</span><strong><?= $e($r->no_resi ?: '-') ?></strong></div>
                <?php elseif ($metode === 'pickup'): ?>
                    <p>Pickup di toko Lavéra.</p><p>Jl Aria Santika No 43 A, Karawaci, Kota Tangerang, Banten.</p><p class="lv-muted">081315352350</p>
                <?php else: ?>
                    <p class="lv-muted">Informasi pengambilan akan ditampilkan setelah metode pengambilan ditetapkan saat konfirmasi pelunasan.</p>
                <?php endif; ?>
            </section>
        </div>
        <div>
            <section class="lv-card">
                <h2>Rincian Pembayaran</h2>
                <?php foreach (['Harga custom'=>$r->estimasi_harga,'Diskon ('.(int)$r->diskon_custom.'%)'=>$r->potongan,'Total pesanan'=>$r->total_bayar,'DP terbayar'=>$dp === 'berhasil' ? $r->jumlah_dp : 0,'Total terbayar'=>$r->total_terbayar] as $label=>$value): ?>
                    <div class="lv-line"><span><?= $e($label) ?></span><strong><?= $money($value) ?></strong></div>
                <?php endforeach; ?>
                <div class="lv-total"><span>Sisa tagihan</span><strong><?= $money($r->sisa_tagihan) ?></strong></div>
                <h2 style="margin-top:24px">Dokumen Transaksi</h2>
                <p>Uang muka: <?= $e($payLabels[$dp] ?? 'Belum tersedia') ?></p>
                <div class="custom-docs">
                    <?php if (!empty($url_invoice_dp)): ?>
                        <a class="lv-btn" href="<?= $e($url_invoice_dp) ?>">Lihat Invoice DP</a>
                    <?php endif; ?>
                    <?php if (!empty($url_kwitansi_dp) && $dp === 'berhasil'): ?>
                        <a class="lv-btn lv-primary" href="<?= $e($url_kwitansi_dp) ?>">Lihat Kwitansi DP</a>
                    <?php endif; ?>
                    <?php if (!empty($r->id_pembayaran_pelunasan) && !empty($r->id_pesanan)): ?>
                        <a class="lv-btn" href="<?= $e(site_url('pesanan/invoice_pelunasan/' . (int) $r->id_pesanan)) ?>">Lihat Invoice Pelunasan</a>
                    <?php endif; ?>
                    <?php if (!empty($r->id_pembayaran_pelunasan) && $pl === 'berhasil' && $lunas): ?>
                        <a class="lv-btn lv-primary" href="<?= $e(site_url('pesanan/kwitansi_pelunasan/' . (int) $r->id_pembayaran_pelunasan)) ?>">Lihat Kwitansi Pelunasan</a>
                    <?php endif; ?>
                    <?php if ($can_nota): ?>
                        <a class="lv-btn" href="<?= $e(site_url('pesanan/nota_custom/' . (int) $r->id_pesanan)) ?>">Lihat Nota Penjualan</a>
                    <?php endif; ?>
                </div>
                <div class="custom-note">
                    <?php if (empty($r->id_pembayaran_pelunasan)): ?>
                        Menunggu tagihan pelunasan setelah produksi selesai.
                    <?php else: ?>
                        Status pembayaran pelunasan: <?= $e($payLabels[$pl] ?? 'Belum tersedia') ?>.
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</div>
</main>
<script>
(function () {
    var open = document.getElementById('lv-custom-receive-open');
    var dialog = document.getElementById('lv-custom-receive-dialog');
    var form = document.getElementById('lv-custom-receive-form');
    if (!open || !dialog || !form) return;
    open.addEventListener('click', function () {
        if (typeof dialog.showModal === 'function') dialog.showModal();
        else if (window.confirm('Apakah pesanan sudah diterima?')) form.requestSubmit ? form.requestSubmit() : form.submit();
    });
    document.getElementById('lv-custom-receive-cancel').addEventListener('click', function () { dialog.close(); });
    form.addEventListener('submit', function (event) {
        var submit = document.getElementById('lv-custom-receive-submit');
        if (submit.disabled) { event.preventDefault(); return; }
        submit.disabled = true;
        submit.textContent = 'Memproses...';
    });
})();
</script>
<?php $this->load->view('layouts/footer'); ?>
