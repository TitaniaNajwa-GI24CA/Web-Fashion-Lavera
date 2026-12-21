<?php $this->load->view('layouts/header');
    $s = $pesanan->status_pesanan;
    $p = $pesanan->status_pembayaran ?? 'belum_bayar';
    $m = $pesanan->metode_pembayaran ?? '';
    $delivery = $pesanan->metode_pengambilan === 'delivery';
    $lunas = ($pesanan->status_pelunasan ?? '') === 'lunas' && $p === 'berhasil';
    $id = (int)$pesanan->id_pesanan;
    $can_confirm = (($delivery && $s === 'dikirim') || ($pesanan->metode_pengambilan === 'pickup' && $s === 'dikirim')) && $lunas && empty($pesanan->tanggal_selesai);
    $success = $this->session->flashdata('penerimaan_success');
    $error = $this->session->flashdata('error');
    $steps = ['pending'=>'Pesanan dibuat','diproses'=>'Diproses',($delivery?'dikirim':'siap_diambil')=>($delivery?'Dikirim':(in_array($s,array('dikirim','selesai'),true)?'Sudah diserahkan':'Siap diambil')),'selesai'=>'Selesai'];
    $stage = array_search((!$delivery && $s === 'dikirim') ? 'siap_diambil' : $s,array_keys($steps),true);
    $labels = ['belum_bayar'=>'Belum bayar','menunggu_verifikasi'=>($m==='cash'?'Menunggu pembayaran tunai':'Menunggu verifikasi'),'ditolak'=>'Pembayaran ditolak','berhasil'=>'Pembayaran berhasil'];
    $money = function($n){return 'Rp '.number_format($n,0,',','.');};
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

/* Modal konfirmasi penerimaan: posisi dan tampilan terisolasi. */
.lv-order #lv-receive-dialog {
    position: fixed;
    inset: 0;
    margin: auto;
    box-sizing: border-box;
    width: min(440px, calc(100% - 32px));
    height: fit-content;
    max-height: calc(100vh - 32px);
    max-height: calc(100dvh - 32px);
    overflow-y: auto;
    padding: 28px 24px;
    background: #fffaf9;
    text-align: center;
    transform: none;
}
.lv-order #lv-receive-dialog::backdrop {
    background: rgba(65, 42, 39, .30);
    -webkit-backdrop-filter: blur(7px);
    backdrop-filter: blur(7px);
}
.lv-order #lv-receive-dialog form {
    display: block;
    width: 100%;
    margin: 22px 0 0;
    padding: 0;
}
.lv-order #lv-receive-dialog .lv-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    width: 100%;
    margin: 0;
    padding: 0;
}
.lv-order #lv-receive-dialog .lv-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    width: 100%;
    min-width: 0;
    min-height: 46px;
    margin: 0;
    padding: 12px 8px;
    border: 1px solid #dcb3c1;
    border-radius: 12px;
    background: #fff;
    color: #a05e77;
    font-family: Lato, Arial, sans-serif;
    font-weight: 700;
}
.lv-order #lv-receive-dialog .lv-primary {
    background: linear-gradient(135deg, #df95af, #bc806c);
    border-color: transparent;
    color: #fff;
}
.lv-order #lv-receive-dialog .lv-btn:hover { filter: brightness(.96); }


/* Override khusus modal: tidak bergantung pada wrapper halaman. */
html body dialog#lv-receive-dialog[open] {
    position: fixed !important;
    inset: 50% auto auto 50% !important;
    transform: translate(-50%, -50%) !important;
    margin: 0 !important;
    width: min(440px, calc(100vw - 32px)) !important;
    height: auto !important;
    max-height: calc(100vh - 32px) !important;
    box-sizing: border-box !important;
    overflow-y: auto !important;
}
html body dialog#lv-receive-dialog::backdrop {
    background: rgba(65, 42, 39, .30) !important;
    -webkit-backdrop-filter: blur(7px) !important;
    backdrop-filter: blur(7px) !important;
}
html body:has(dialog#lv-receive-dialog[open]) {
    overflow: hidden !important;
}


.lv-order .lv-nota-btn {
    display: flex;
    width: 100%;
    box-sizing: border-box;
    justify-content: center;
    align-items: center;
    margin-top: 12px;
    min-height: 46px;
    padding: 12px 16px;
    background: #f8e7ed;
    border: 1px solid #dfb9c7;
    color: #92566e;
    text-align: center;
    text-decoration: none;
}
.lv-order .lv-nota-btn:hover {
    background: #f1d9e3;
    color: #784459;
}

</style>
<div class="lv-page">
    <main class="lv-order">
        <?php if($success): ?>
            <div class="lv-feedback" role="status">
                <?= html_escape($success) ?>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="lv-feedback lv-feedback-error" role="alert">
                <?= html_escape($error) ?>
            </div>
        <?php endif; ?>
        <div class="lv-head">
            <div>
                <a class="lv-muted" href="<?= base_url('riwayat-pesanan') ?>">
                    &larr; Kembali ke Riwayat Pesanan
                </a>
                <div class="lv-kicker">
                    Lavéra &middot; My Orders
                </div>
                <h1>
                    Detail Pesanan
                </h1>
            </div>
            <div class="lv-muted">
                <?= html_escape($pesanan->kode_pesanan) ?>
                &middot;
                <?= date('d M Y',strtotime($pesanan->tanggal_pesanan)) ?>
            </div>
        </div>
        <section class="lv-card">
            <div class="lv-line">
                <strong class="lv-status">
                    <?= html_escape($s==='pending'?($lunas?'Menunggu diproses':($labels[$p]??$p)):(!$delivery && $s === 'dikirim' ? 'Sudah diserahkan' : ucfirst(str_replace('_',' ',$s)))) ?>
                </strong>
                <span class="lv-muted">
                    <?= $delivery?'Delivery':'Pickup' ?>
                </span>
            </div>
            <?php if($stage!==false): ?>
                <div class="lv-track">
                    <?php $i=0; foreach($steps as $key=>$label): ?>
                    <div class="lv-step <?= ($i<=$stage?'done':'').($i===$stage?' current':'') ?>">
                        <span class="lv-dot">
                            <?= $i<$stage?'&#10003;':('<i aria-hidden="true" class="fa-solid '.(['fa-bag-shopping','fa-box-open',$delivery?'fa-truck':'fa-store','fa-circle-check'][$i]).'"></i>') ?>
                        </span>
                        <?= html_escape($label) ?>
                    </div>
                    <?php $i++; endforeach; ?>
                </div>
            <?php endif; ?>
            <p class="lv-muted">
                <?= (!$delivery && $s==='dikirim')?'Pesanan sudah diserahkan di toko. Silakan konfirmasi penerimaan.':($s==='selesai'?'Pesanan telah selesai.':($s==='dikirim'?'Paket telah diserahkan kepada ekspedisi.':($s==='siap_diambil'?'Pesanan siap diambil di toko.':($s==='diproses'?'Pesanan sedang disiapkan.':($s==='pending'?($lunas?'Pembayaran berhasil, menunggu admin memproses pesanan.':'Pantau status pembayaran melalui invoice.'):'Status pesanan diperbarui oleh admin.'))))) ?>
            </p>
            <?php if($can_confirm): ?>
                <div class="lv-receive">
                    <div>
                        <strong>
                            Sudah menerima pesananmu?
                        </strong>
                        <p class="lv-muted">
                            Konfirmasi setelah barang benar-benar diterima.
                        </p>
                    </div>
                    <button type="button" class="lv-btn lv-primary" id="lv-receive-open">
                        <i class="fa-solid fa-circle-check" aria-hidden="true">
                    </i>
                    Pesanan Diterima
                </button>
            </div>
            <dialog id="lv-receive-dialog" aria-labelledby="lv-receive-title">
                <div class="lv-dialog-icon">
                    <i class="fa-solid fa-box-open" aria-hidden="true">
                </i>
            </div>
            <h2 id="lv-receive-title">
                Konfirmasi Penerimaan
            </h2>
            <p>
                Apakah pesananmu sudah diterima dalam kondisi baik dan sesuai?
            </p>
            <p class="lv-muted">
                Setelah dikonfirmasi, pesanan akan selesai dan nota penjualan tersedia melalui detail pesanan dan notifikasi.
            </p>
            <form method="post" action="<?= site_url('pesanan/konfirmasi_penerimaan') ?>" id="lv-receive-form">
                <?php if($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>">
                <?php endif; ?>
                <input type="hidden" name="id_pesanan" value="<?= $id ?>">
                <input type="hidden" name="asal" value="detail">
                <div class="lv-actions">
                    <button type="button" class="lv-btn" id="lv-receive-cancel" autofocus>
                        Belum
                    </button>
                    <button type="submit" class="lv-btn lv-primary" id="lv-receive-submit">
                        Ya, Sudah
                    </button>
                </div>
            </form>
        </dialog>
    <?php endif; ?>
</section>
<div class="lv-grid">
    <div>
        <section class="lv-card">
            <h2>
                <?= $delivery?'Informasi Pengiriman':'Informasi Pengambilan' ?>
            </h2>
            <strong>
                <?= $delivery ? html_escape($pesanan->nama_user) : 'Lavéra Fashion' ?>
            </strong>
            <p class="lv-muted">
                <?= $delivery ? html_escape($pesanan->no_telepon) : '081315352350' ?>
            </p>
            <?php if($delivery): ?>
                <p class="lv-wrap">
                    <?= html_escape($pesanan->alamat_pengiriman ?? '-') ?>
                </p>
                <div class="lv-line">
                    <span class="lv-muted">
                        Ekspedisi
                    </span>
                    <strong>
                        <?= html_escape($pesanan->ekspedisi ?? '-') ?>
                    </strong>
                </div>
                <div class="lv-line">
                    <span class="lv-muted">
                        Nomor resi
                    </span>
                    <div class="lv-resi">
                        <strong class="lv-wrap" id="lv-resi-value">
                            <?= html_escape($pesanan->no_resi ?: 'Belum tersedia') ?>
                        </strong>
                        <?php if(!empty($pesanan->no_resi)): ?>
                            <button type="button" class="lv-copy" id="lv-copy-resi">
                                Salin
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="lv-muted">
                    Status perjalanan paket dapat diperiksa melalui layanan resmi ekspedisi.
                </p>
            <?php else: ?>
                <p>
                    Jl Aria Santika No 43 A, Karawaci, Kota Tangerang, Banten.
                </p>
            <?php endif; ?>
        </section>
        <section class="lv-card">
            <h2>
                <i class="fa-solid fa-bag-shopping" aria-hidden="true">
            </i>
            &nbsp; Produk Dipesan
        </h2>
        <?php foreach($detail_produk as $d): ?>
            <div class="lv-item">
                <?php if(!empty($d->foto_4)): ?>
                    <img src="<?= html_escape(base_url('assets/img/produk/'.$d->foto_4)) ?>" alt="<?= html_escape($d->nama_pakaian) ?>">
                <?php endif; ?>
                <div class="lv-product">
                    <strong>
                        <?= html_escape($d->nama_pakaian) ?>
                    </strong>
                    <p class="lv-muted">
                        Ukuran:
                        <?= html_escape($d->ukuran) ?>
                        &middot; x
                        <?= (int)$d->jumlah ?>
                    </p>
                </div>
                <strong>
                    <?= $money($d->subtotal) ?>
                </strong>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<div>
    <section class="lv-card">
        <h2>
            Ringkasan Pembayaran
        </h2>
        <div class="lv-line">
            <span class="lv-muted">
                Metode pembayaran
            </span>
            <strong>
                <?= html_escape($m==='cash'?'Tunai':($m==='transfer'?'Transfer':'Belum dipilih')) ?>
            </strong>
        </div>
        <div class="lv-line">
            <span class="lv-muted">
                Status pembayaran
            </span>
            <strong>
                <?= html_escape($labels[$p]??$p) ?>
            </strong>
        </div>
        <div class="lv-line">
            <span class="lv-muted">
                Pelunasan
            </span>
            <strong>
                <?= $lunas?'Lunas':'Belum lunas' ?>
            </strong>
        </div>
        <div class="lv-line lv-total">
            <strong>
                Total tagihan
            </strong>
            <strong>
                <?= $money($pesanan->total_bayar) ?>
            </strong>
        </div>
        <?php if($delivery): ?>
            <p class="lv-muted">
                Biaya ekspedisi dibayarkan terpisah kepada ekspedisi.
            </p>
        <?php endif; ?>
        <div class="lv-actions">
            <a class="lv-btn lv-primary" href="<?= site_url('pesanan/invoice_pakaian_jadi/'.$id) ?>">
                Lihat Invoice
            </a>
            <?php if($p==='berhasil'): ?>
                <a class="lv-btn" href="<?= site_url('pesanan/kwitansi_pakaian_jadi/'.$id) ?>">
                    Lihat Kwitansi
                </a>
            <?php endif; ?>
        </div>
        <?php if($s==='selesai'&&$lunas): ?>
            <a class="lv-btn lv-nota-btn" href="<?= site_url('pesanan/nota_pakaian_jadi/'.$id) ?>">
                Lihat Nota Penjualan
            </a>
        <?php endif; ?>
    </section>
</div>
</div>
</main>
</div>
<script>
(function(){
    var open=document.getElementById('lv-receive-open'),dialog=document.getElementById('lv-receive-dialog'),form=document.getElementById('lv-receive-form');
    if(!open||!dialog||!form)return;
    open.addEventListener('click',function(){
        if(typeof dialog.showModal==='function'){
            dialog.showModal();
        }else if(window.confirm('Apakah pesanan sudah diterima? Pesanan akan diselesaikan.')){
            form.submit();
        }
    });
    document.getElementById('lv-receive-cancel').addEventListener('click',function(){
        dialog.close();
    });
    form.addEventListener('submit',function(){
        var b=document.getElementById('lv-receive-submit');
        b.disabled=true;
        b.textContent='Memproses...';
    });
})();
(function(){
    var b=document.getElementById('lv-copy-resi');
    if(!b)return;
    b.addEventListener('click',function(){
        var value=document.getElementById('lv-resi-value').textContent.trim();
        function done(){
            b.textContent='Tersalin';
            setTimeout(function(){
                b.textContent='Salin';
            },1800);
        }function fallback(){
            var t=document.createElement('textarea');
            t.value=value;
            t.style.position='fixed';
            t.style.opacity='0';
            document.body.appendChild(t);
            t.select();
            try{
                if(document.execCommand('copy'))done();
                else b.textContent='Salin manual';
            }catch(e){
                b.textContent='Salin manual';
            }t.remove();
        }if(navigator.clipboard&&window.isSecureContext){
            navigator.clipboard.writeText(value).then(done,fallback);
        }else{
            fallback();
        }
    });
})();
</script>
<?php $this->load->view('layouts/footer'); ?>
