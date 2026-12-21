<?php $this->load->view('layouts/header');
$success = $this->session->flashdata('penerimaan_success');
$error = $this->session->flashdata('error');
$labels = ['pending'=>'Menunggu Diproses','diproses'=>'Diproses','dikirim'=>'Dikirim','siap_diambil'=>'Siap Diambil','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'];
$money = function ($value) {
    return $value === NULL ? 'Belum ditentukan' : 'Rp ' . number_format((float) $value, 0, ',', '.');
};
$customPhoto = function ($r) {
    foreach (['desain_1', 'desain_2', 'desain_3'] as $field) {
        if (!empty($r->$field)) {
            $path = 'assets/img/request_custom/' . basename($r->$field);
            if (is_file(FCPATH . $path)) return base_url($path);
        }
    }
    $path = 'assets/img/custom/' . basename($r->gambar_referensi ?? '');
    return !empty($r->gambar_referensi) && is_file(FCPATH . $path) ? base_url($path) : '';
};
?>
<style>
.lv-history{max-width:1000px;margin:42px auto;padding:0 18px;font-family:Lato,Arial,sans-serif;color:#493b38}.lv-history *{box-sizing:border-box}.lv-history [hidden]{display:none!important}.lv-history a{text-decoration:none}.lv-history button{font:inherit;cursor:pointer}.lv-history .lh-hero{text-align:center;padding:35px 16px;background:linear-gradient(120deg,#f9e4eb,#fff8f4);border:1px solid #eed7df;border-radius:22px}.lv-history .lh-kicker{font-size:11px;letter-spacing:3px;color:#96566e;text-transform:uppercase}.lv-history h1,.lv-history h2{font-family:'Playfair Display',Georgia,serif}.lv-history h1{font-size:36px;margin:8px 0}.lv-history p{margin:6px 0;line-height:1.5}.lv-history .lh-muted{color:#81716d;font-size:13px}.lv-history .lh-tabs{display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin:24px 0}.lv-history .lh-tab,.lv-history .lh-btn{border:1px solid #dcbcc9;background:white;color:#96566e;border-radius:10px;padding:10px 16px;font-size:14px;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:background .2s,transform .2s}.lv-history .lh-tab{border-radius:30px}.lv-history .lh-tab[aria-pressed=true],.lv-history .lh-primary{background:#96566e;color:white;border-color:#96566e}.lv-history .lh-btn:hover{transform:translateY(-2px);background:#f9e4eb}.lv-history .lh-primary:hover{background:#784257}.lv-history .lh-card{background:white;border:1px solid #eee2e5;border-radius:18px;padding:22px;margin:0 0 18px;box-shadow:0 8px 30px #5f37410e}.lv-history .lh-head,.lv-history .lh-foot,.lv-history .lh-item{display:flex;align-items:center;gap:14px;justify-content:space-between}.lv-history .lh-head{border-bottom:1px solid #f0e5e8;padding-bottom:15px;flex-wrap:wrap}.lv-history .lh-info{flex:1;min-width:0;overflow-wrap:anywhere}.lv-history .lh-status{font-size:12px;font-weight:700;padding:7px 12px;border-radius:20px;background:#f9e4eb;color:#96566e}.lv-history .lh-status.selesai{background:#edf5ef;color:#356047}.lv-history .lh-status.dibatalkan{background:#fff0ef;color:#963f42}.lv-history .lh-item{padding:14px 0;border-bottom:1px solid #f3ebed}.lv-history .lh-item img{width:78px;height:98px;object-fit:cover;border-radius:10px;background:#faf3f5}.lv-history .lh-price{font-weight:700;white-space:nowrap}.lv-history .lh-foot{padding-top:17px;flex-wrap:wrap}.lv-history .lh-total{font-size:21px;color:#805a50;font-weight:700}.lv-history .lh-actions{display:flex;gap:8px;flex-wrap:wrap}.lv-history .lh-shipping{background:#faf3f5;border-radius:10px;padding:12px;margin-top:14px;font-size:13px;color:#805a50;overflow-wrap:anywhere}.lv-history .lh-empty{text-align:center;padding:40px 20px}.lv-history .lh-empty i{font-size:30px;color:#b77b90}.lv-history .lh-feedback{padding:14px;border-radius:10px;background:#edf5ef;color:#356047;margin:16px 0}.lv-history .lh-error{background:#fff0ef;color:#963f42}.lv-history dialog{border:1px solid #ead4dd;border-radius:22px;padding:28px;width:min(420px,calc(100% - 32px));text-align:center;color:#493b38;box-shadow:0 18px 70px #493b3833}.lv-history dialog::backdrop{background:#493b3866}.lv-history .lh-dialog-icon{display:grid;place-items:center;width:64px;height:64px;border-radius:50%;background:#f9e4eb;color:#96566e;font-size:25px;margin:0 auto 16px}.lv-history dialog .lh-actions{justify-content:center;margin-top:20px}@media(max-width:600px){.lv-history{margin:22px auto;padding:0 12px}.lv-history h1{font-size:28px}.lv-history .lh-card{padding:15px}.lv-history .lh-item img{width:60px;height:76px}.lv-history .lh-item{gap:9px}.lv-history .lh-actions{width:100%}.lv-history .lh-actions .lh-btn{flex:1}.lv-history .lh-price{font-size:13px}}@media(prefers-reduced-motion:reduce){.lv-history .lh-btn{transition:none}}


.lv-history #lh-dialog {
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
.lv-history #lh-dialog::backdrop {
    background: rgba(65, 42, 39, .30);
    -webkit-backdrop-filter: blur(7px);
    backdrop-filter: blur(7px);
}
.lv-history #lh-dialog form {
    display: block;
    width: 100%;
    margin: 22px 0 0;
    padding: 0;
}
.lv-history #lh-dialog .lh-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    width: 100%;
    margin: 0;
    padding: 0;
}
.lv-history #lh-dialog .lh-btn {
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
.lv-history #lh-dialog .lh-primary {
    background: linear-gradient(135deg, #df95af, #bc806c);
    border-color: transparent;
    color: #fff;
}
.lv-history #lh-dialog .lh-btn:hover { filter: brightness(.96); }


/* Override khusus modal: tidak bergantung pada wrapper halaman. */
html body dialog#lh-dialog[open] {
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
html body dialog#lh-dialog::backdrop {
    background: rgba(65, 42, 39, .30) !important;
    -webkit-backdrop-filter: blur(7px) !important;
    backdrop-filter: blur(7px) !important;
}
html body:has(dialog#lh-dialog[open]) {
    overflow: hidden !important;
}


.lv-history .lh-subtabs { margin-top: -10px; }
.lv-history .lh-custom-photo { width: 78px; height: 98px; flex-shrink: 0; display: grid; place-items: center; background: #faf3f5; border-radius: 10px; overflow: hidden; color: #b77b90; }
.lv-history .lh-custom-photo img { width: 100%; height: 100%; object-fit: contain; object-position: center; }
.lv-history .lh-money { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; padding: 14px; background: #faf3f5; border-radius: 10px; margin-top: 12px; }
.lv-history .lh-money strong { display: block; overflow-wrap: anywhere; }
.lv-history .lh-status.ditolak { background: #fff0ef; color: #963f42; }
.lv-history .lh-status.disetujui { background: #edf5ef; color: #356047; }
@media(max-width: 600px) { .lv-history .lh-money { grid-template-columns: 1fr; } }
</style>
<section class="lv-history">
<div class="lh-hero"><div class="lh-kicker">Your Fashion Journey</div><h1>Riwayat Pesanan</h1><p class="lh-muted">Pantau setiap pesanan dan perjalanan outfit pilihanmu.</p></div>
<?php if($success): ?><div class="lh-feedback" role="status"><?= html_escape($success) ?></div><?php endif; ?>
<?php if($error): ?><div class="lh-feedback lh-error" role="alert"><?= html_escape($error) ?></div><?php endif; ?>
<div class="lh-tabs" aria-label="Filter pesanan">
<?php foreach(['all'=>'Semua','pakaian_jadi'=>'Pakaian Jadi','custom'=>'Custom'] as $type=>$label): ?><button type="button" class="lh-tab" data-lh-filter="<?= $type ?>" aria-pressed="<?= $type==='all'?'true':'false' ?>"><?= $label ?></button><?php endforeach; ?>
</div>
<div class="lh-tabs lh-subtabs" id="lh-subtabs" hidden aria-label="Filter custom">
    <button type="button" class="lh-tab" data-lh-sub="request" aria-pressed="true">Request Custom</button>
    <button type="button" class="lh-tab" data-lh-sub="pesanan" aria-pressed="false">Pesanan Custom</button>
</div>
<?php foreach ((array) ($riwayat_request ?? []) as $request):
    $approved = in_array($request->status_request, ['Disetujui', 'Menunggu Uang Muka', 'Uang Muka Terverifikasi'], TRUE);
    $photo = $customPhoto($request);
    $dpLabels = ['belum_bayar'=>'Belum dibayar', 'menunggu_verifikasi'=>'Menunggu verifikasi', 'ditolak'=>'Pembayaran ditolak', 'berhasil'=>'DP terverifikasi'];
?>
<article class="lh-card" data-lh-type="request" hidden>
    <div class="lh-head">
        <i class="fa-solid fa-clipboard-list" style="color:#b77b90" aria-hidden="true"></i>
        <div class="lh-info">
            <strong>REQ-<?= str_pad((string) $request->id_request, 6, '0', STR_PAD_LEFT) ?></strong>
            <p class="lh-muted">Request Custom · <?= html_escape(date('d M Y', strtotime($request->tanggal_request))) ?></p>
        </div>
        <span class="lh-status <?= html_escape(strtolower($request->status_request)) ?>"><?= html_escape($request->status_request) ?></span>
    </div>
    <div class="lh-item">
        <div class="lh-custom-photo">
            <?php if ($photo): ?><img src="<?= html_escape($photo) ?>" alt="Desain custom" loading="lazy"><?php else: ?><i class="fa-solid fa-image" aria-hidden="true"></i><?php endif; ?>
        </div>
        <div class="lh-info">
            <strong><?= html_escape($request->kategori_custom ?? 'Custom Outfit') ?></strong>
            <p class="lh-muted">Estimasi pengerjaan: <?= $approved && $request->estimasi_waktu !== NULL ? (int) $request->estimasi_waktu . ' hari' : 'Belum ditentukan' ?></p>
            <?php if ($approved): ?><p class="lh-muted">Harga awal: <?= $money($request->estimasi_harga) ?> · Diskon: <?= (float) $request->diskon_custom ?>%</p><?php endif; ?>
        </div>
    </div>
    <?php if ($approved): ?>
        <div class="lh-money">
            <div><span class="lh-muted">Total penawaran</span><strong><?= $money($request->total_setelah_diskon) ?></strong></div>
            <div><span class="lh-muted">Uang muka</span><strong><?= $money($request->uang_muka) ?></strong></div>
            <div><span class="lh-muted">Estimasi pelunasan</span><strong><?= $money($request->estimasi_pelunasan) ?></strong></div>
        </div>
    <?php endif; ?>
    <div class="lh-foot">
        <span class="lh-muted"><?= $approved ? html_escape($dpLabels[$request->status_dp ?? ''] ?? 'Menunggu tagihan DP') : '' ?></span>
        <a class="lh-btn" href="<?= site_url('request_custom/detail/' . (int) $request->id_request) ?>">Lihat Detail <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
    </div>
</article>
<?php endforeach; ?>
<?php foreach((array)$riwayat as $r):
$type = strtolower(trim($r->tipe_pesanan)); $status = strtolower(trim($r->status_pesanan));
$ready = $type==='pakaian_jadi'; $paid = ($r->status_pelunasan ?? '')==='lunas';
$canReceive = $ready && $paid && $status==='dikirim' && in_array(($r->metode_pengambilan ?? ''), ['pickup','delivery'], true) && empty($r->tanggal_selesai);
$items = $r->items ?? []; $id = (int)$r->id_pesanan;
?>
<article class="lh-card" data-lh-type="<?= html_escape($type) ?>">
<div class="lh-head"><i class="fa-solid fa-bag-shopping" aria-hidden="true" style="color:#b77b90"></i><div class="lh-info"><strong><?= html_escape($r->kode_pesanan) ?></strong><p class="lh-muted"><?= $ready?'Pakaian Jadi':'Custom Outfit' ?> · <?= html_escape(date('d M Y',strtotime($r->tanggal_pesanan))) ?></p></div><span class="lh-status <?= html_escape($status) ?>"><?= html_escape($status==='dikirim' && ($r->metode_pengambilan ?? '')==='pickup' ? 'Sudah Diserahkan' : ($labels[$status] ?? ucfirst(str_replace('_',' ',$status)))) ?></span></div>
<?php if($ready && !empty($items)): foreach($items as $item): ?>
<div class="lh-item"><img loading="lazy" src="<?= html_escape(base_url(!empty($item->foto_4)?'assets/img/produk/'.$item->foto_4:'assets/img/default-product.png')) ?>" alt="<?= html_escape($item->nama_pakaian ?? 'Pakaian') ?>"><div class="lh-info"><strong><?= html_escape($item->nama_pakaian ?? 'Pakaian') ?></strong><p class="lh-muted">Ukuran <?= html_escape($item->ukuran ?? '-') ?> · <?= (int)$item->jumlah ?> pcs</p><p class="lh-muted">Rp <?= number_format((float)$item->harga,0,',','.') ?> / pcs</p></div><span class="lh-price">Rp <?= number_format((float)$item->subtotal,0,',','.') ?></span></div>
<?php endforeach; else: ?>
<?php if (!$ready): $photo = $customPhoto($r); ?>
<div class="lh-item">
    <div class="lh-custom-photo">
        <?php if ($photo): ?><img loading="lazy" src="<?= html_escape($photo) ?>" alt="Desain custom"><?php else: ?><i class="fa-solid fa-image" aria-hidden="true"></i><?php endif; ?>
    </div>
    <div class="lh-info">
        <strong><?= html_escape($r->kategori_custom ?? 'Custom Outfit') ?></strong>
        <p class="lh-muted">Estimasi pengerjaan: <?= isset($r->estimasi_waktu) ? (int) $r->estimasi_waktu . ' hari' : 'Belum ditentukan' ?></p>
    </div>
</div>
<div class="lh-money">
    <div><span class="lh-muted">DP terbayar</span><strong><?= $money($r->dp_terbayar ?? 0) ?></strong></div>
    <div><span class="lh-muted">Pelunasan terbayar</span><strong><?= $money($r->pelunasan_terbayar ?? 0) ?></strong></div>
    <div><span class="lh-muted">Sisa pelunasan</span><strong><?= !empty($r->perlu_rekonsiliasi) ? 'Perlu pemeriksaan' : $money($r->sisa_pelunasan ?? NULL) ?></strong></div>
</div>
<?php else: ?>
<div class="lh-item"><img loading="lazy" src="<?= html_escape(base_url(!empty($r->foto_4) ? 'assets/img/produk/'.$r->foto_4 : 'assets/img/default-product.png')) ?>" alt="Pakaian"><div class="lh-info"><strong><?= html_escape($r->nama_pakaian ?? 'Pakaian Jadi') ?></strong></div></div>
<?php endif; ?>
<?php endif; ?>
<?php if($status==='dikirim' && ($r->metode_pengambilan ?? '')==='pickup'): ?><div class="lh-shipping">Pesanan sudah diserahkan di toko. Silakan konfirmasi penerimaan melalui tombol tersedia atau Lihat Detail.</div><?php endif; ?>
<?php if($ready && $status==='dikirim' && ($r->metode_pengambilan ?? '')==='delivery'): ?><div class="lh-shipping"><i class="fa-solid fa-truck" aria-hidden="true"></i> <?= html_escape($r->ekspedisi ?? 'Pengiriman') ?><?php if(!empty($r->no_resi)): ?> · Resi: <?= html_escape($r->no_resi) ?><?php endif; ?><?php if($canReceive): ?><p>Konfirmasi setelah paket benar-benar diterima.</p><?php endif; ?></div><?php endif; ?>
<div class="lh-foot"><div><div class="lh-muted">Total Pesanan<?= $ready?' · '.(int)($r->total_qty ?? 0).' pcs':'' ?></div><div class="lh-total"><?= !$ready && !empty($r->perlu_rekonsiliasi) ? "Perlu pemeriksaan" : $money($r->total_bayar) ?></div><?php if($ready): ?><div class="lh-muted"><?= $paid?'Lunas':'Belum Lunas' ?></div><?php endif; ?></div><div class="lh-actions"><a class="lh-btn" href="<?= html_escape(site_url('pesanan/detail/'.$id)) ?>">Lihat Detail <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a><?php if($canReceive): ?><button type="button" class="lh-btn lh-primary" data-lh-receive="<?= $id ?>" data-lh-code="<?= html_escape($r->kode_pesanan) ?>">Pesanan Diterima</button><?php endif; ?></div></div>
</article>
<?php endforeach; ?>
<div class="lh-card lh-empty" id="lh-empty" <?= !empty($riwayat)?'hidden':'' ?>><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><h2 id="lh-empty-title">Belum ada riwayat pesanan</h2><p class="lh-muted">Temukan outfit favoritmu bersama Lavéra.</p><div class="lh-actions" style="justify-content:center;margin-top:16px"><a id="lh-shop" class="lh-btn" href="<?= base_url('collection') ?>">Mulai Belanja</a><a id="lh-custom" class="lh-btn" href="<?= base_url('custom-outfit') ?>">Request Custom</a></div></div>
<dialog id="lh-dialog" aria-labelledby="lh-dialog-title"><div class="lh-dialog-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div><h2 id="lh-dialog-title">Konfirmasi Penerimaan</h2><p id="lh-code"></p><p>Apakah pesananmu sudah diterima dalam kondisi baik dan sesuai?</p><p class="lh-muted">Pesanan akan diselesaikan dan nota penjualan tersedia melalui notifikasi.</p><form method="post" action="<?= site_url('pesanan/konfirmasi_penerimaan') ?>" id="lh-form"><input type="hidden" name="id_pesanan" id="lh-id"><input type="hidden" name="asal" value="riwayat"><?php if($this->config->item('csrf_protection')): ?><input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>"><?php endif; ?><div class="lh-actions"><button type="button" class="lh-btn" id="lh-cancel" autofocus>Belum</button><button type="submit" class="lh-btn lh-primary" id="lh-submit">Ya, Sudah</button></div></form></dialog>
</section>
<script>
(function () {
    var root = document.querySelector('.lv-history');
    if (!root) return;
    var tabs = root.querySelectorAll('[data-lh-filter]');
    var subtabs = root.querySelectorAll('[data-lh-sub]');
    var cards = root.querySelectorAll('[data-lh-type]');
    var empty = root.querySelector('#lh-empty');
    var type = <?= json_encode(($filter_awal ?? 'semua') === 'semua' ? 'all' : $filter_awal) ?>;
    var sub = <?= json_encode($subfilter_awal ?? 'request') ?>;
    function render() {
        var count = 0;
        root.querySelector('#lh-subtabs').hidden = type !== 'custom';
        tabs.forEach(function (t) { t.setAttribute('aria-pressed', String(t.dataset.lhFilter === type)); });
        subtabs.forEach(function (t) { t.setAttribute('aria-pressed', String(t.dataset.lhSub === sub)); });
        cards.forEach(function (c) {
            var kind = c.dataset.lhType;
            var visible = type === 'all' ? kind !== 'request' : type === 'custom' ? kind === (sub === 'request' ? 'request' : 'custom') : kind === type;
            c.hidden = !visible;
            if (visible) count++;
        });
        empty.hidden = count > 0;
        root.querySelector('#lh-empty-title').textContent = type === 'custom' ? (sub === 'request' ? 'Belum ada request custom' : 'Belum ada pesanan custom') : type === 'pakaian_jadi' ? 'Belum ada pesanan pakaian jadi' : 'Belum ada riwayat pesanan';
        root.querySelector('#lh-shop').hidden = type === 'custom';
        root.querySelector('#lh-custom').hidden = type === 'pakaian_jadi';
    }
    tabs.forEach(function (t) { t.addEventListener('click', function () { type = t.dataset.lhFilter; render(); }); });
    subtabs.forEach(function (t) { t.addEventListener('click', function () { sub = t.dataset.lhSub; render(); }); });
    render();
    var dialog=root.querySelector('#lh-dialog'),form=root.querySelector('#lh-form'),submit=root.querySelector('#lh-submit');root.querySelectorAll('[data-lh-receive]').forEach(function(b){b.addEventListener('click',function(){root.querySelector('#lh-id').value=b.dataset.lhReceive;root.querySelector('#lh-code').textContent=b.dataset.lhCode;if(typeof dialog.showModal==='function')dialog.showModal();else if(window.confirm('Apakah pesanan sudah diterima?')){b.disabled=true;form.submit();}});});root.querySelector('#lh-cancel').addEventListener('click',function(){dialog.close();});form.addEventListener('submit',function(){submit.disabled=true;submit.textContent='Memproses...';});})();
</script>
<?php $this->load->view('layouts/footer'); ?>
