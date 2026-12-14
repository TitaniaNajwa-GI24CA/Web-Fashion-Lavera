<?php
$this->load->view('layouts/header');
$rupiah = function ($value) {
    return $value === NULL ? '—' : 'Rp ' . number_format((float) $value, 0, ',', '.');
};
?>
<style>
.lv-requests { min-height: 100vh; padding: 42px 20px 64px; background: url('<?= base_url('assets/img/background.png') ?>') center top / cover no-repeat; font-family: 'Lato', sans-serif; color: #624b46; }
.lv-requests * { box-sizing: border-box; }
.lv-requests .lr-wrap { max-width: 1100px; margin: auto; }
.lv-requests h1, .lv-requests h2 { font-family: 'Playfair Display', serif; margin: 0 0 8px; }
.lv-requests .lr-muted { color: #947b76; font-size: 14px; }
.lv-requests .lr-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin: 24px 0; }
.lv-requests .lr-tab, .lv-requests .lr-btn { border: 1px solid #dfbdc9; background: #fff; color: #92566e; padding: 10px 18px; border-radius: 24px; font: inherit; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
.lv-requests .lr-tab.active, .lv-requests .lr-primary { background: #b77b90; color: white; border-color: #b77b90; }
.lv-requests .lr-card { background: #fffdfc; border: 1px solid #eedde1; border-radius: 18px; padding: 22px; margin-bottom: 18px; box-shadow: 0 5px 20px #805a5010; }
.lv-requests .lr-head, .lv-requests .lr-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.lv-requests .lr-head { padding-bottom: 14px; border-bottom: 1px solid #f0e4e5; }
.lv-requests .lr-body { display: flex; gap: 20px; padding: 20px 0; align-items: flex-start; }
.lv-requests .lr-photo { width: 110px; height: 132px; flex: 0 0 110px; background: #f8edf0; border-radius: 10px; object-fit: contain; object-position: center; }
.lv-requests .lr-info { flex: 1; min-width: 0; overflow-wrap: anywhere; }
.lv-requests .lr-info p { margin: 6px 0; }
.lv-requests .lr-status { border-radius: 20px; padding: 7px 12px; background: #f9eddb; color: #906a32; font-size: 13px; }
.lv-requests .lr-approved { background: #e7f1e8; color: #487354; }
.lv-requests .lr-rejected { background: #f8e4e5; color: #a34c59; }
.lv-requests .lr-money { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 12px; background: #faf0f3; padding: 15px; border-radius: 12px; margin-bottom: 16px; }
.lv-requests .lr-money strong { display: block; margin-top: 5px; overflow-wrap: anywhere; }
.lv-requests .lr-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.lv-requests .lr-alert { padding: 14px; background: #e7f1e8; border-radius: 10px; margin: 15px 0; }
.lv-requests [hidden] { display: none !important; }
@media(max-width: 600px) { .lv-requests .lr-card { padding: 14px; } .lv-requests .lr-photo { width: 80px; height: 100px; flex-basis: 80px; } .lv-requests .lr-money { grid-template-columns: 1fr; } .lv-requests .lr-actions { width: 100%; } .lv-requests .lr-actions a { flex: 1; } }
</style>
<main class="lv-requests">
    <div class="lr-wrap">
        <div class="lr-head">
            <div>
                <h1>Riwayat Request Custom</h1>
                <p class="lr-muted">Pantau pengajuan desain dan penawaran custom outfit-mu.</p>
            </div>
            <a class="lr-btn" href="<?= site_url('riwayat-pesanan') ?>">Riwayat Pesanan</a>
        </div>
        <?php if ($message = $this->session->flashdata('success')): ?>
            <div class="lr-alert" role="status"><?= html_escape($message) ?></div>
        <?php endif; ?>
        <div class="lr-tabs" aria-label="Filter request">
            <?php foreach (['all'=>'Semua','pending'=>'Pending','approved'=>'Disetujui','rejected'=>'Ditolak','ordered'=>'Menjadi Pesanan'] as $key => $label): ?>
                <button type="button" class="lr-tab <?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= $key ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><?= $label ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach ($riwayat as $r): ?>
            <?php
            $ordered = !empty($r->id_pesanan);
            $approved = in_array($r->status_request, ['Disetujui','Menunggu Uang Muka','Uang Muka Terverifikasi'], TRUE);
            $group = $ordered ? 'ordered' : ($approved ? 'approved' : ($r->status_request === 'Ditolak' ? 'rejected' : 'pending'));
            $photo = !empty($r->desain_1) ? 'assets/img/request_custom/' . rawurlencode(basename($r->desain_1)) : (!empty($r->gambar_referensi) ? 'assets/img/custom/' . rawurlencode(basename($r->gambar_referensi)) : '');
            $dp_labels = ['belum_bayar'=>'Belum dibayar','menunggu_verifikasi'=>'Menunggu verifikasi','ditolak'=>'Pembayaran ditolak','berhasil'=>'DP terverifikasi'];
            ?>
            <article class="lr-card" data-group="<?= $group ?>">
                <div class="lr-head">
                    <div><strong>REQ-<?= str_pad((string) $r->id_request, 6, '0', STR_PAD_LEFT) ?></strong><div class="lr-muted"><?= html_escape(date('d/m/Y', strtotime($r->tanggal_request))) ?></div></div>
                    <span class="lr-status <?= $ordered || $approved ? 'lr-approved' : ($group === 'rejected' ? 'lr-rejected' : '') ?>"><?= html_escape($ordered ? 'Menjadi Pesanan' : $r->status_request) ?></span>
                </div>
                <div class="lr-body">
                    <?php if ($photo): ?><img class="lr-photo" src="<?= html_escape(base_url($photo)) ?>" alt="Referensi desain" loading="lazy"><?php else: ?><div class="lr-photo"></div><?php endif; ?>
                    <div class="lr-info">
                        <h2><?= html_escape($r->kategori_custom ?? 'Custom Outfit') ?></h2>
                        <p><?= html_escape(mb_strimwidth($r->detail_custom, 0, 150, '…', 'UTF-8')) ?></p>
                        <p class="lr-muted">Estimasi pengerjaan: <?= $approved && $r->estimasi_waktu !== NULL ? (int) $r->estimasi_waktu . ' hari' : 'Belum ditentukan' ?></p>
                        <?php if ($approved): ?><p class="lr-muted">Harga awal: <?= $rupiah($r->estimasi_harga) ?> · Diskon: <?= (float) $r->diskon_custom ?>%</p><?php endif; ?>
                    </div>
                </div>
                <?php if ($approved || $ordered): ?>
                    <div class="lr-money">
                        <div><span class="lr-muted">Total harga</span><strong><?= $rupiah($r->total_setelah_diskon) ?></strong></div>
                        <div><span class="lr-muted">Uang muka</span><strong><?= $rupiah($r->uang_muka) ?></strong></div>
                        <div><span class="lr-muted">Estimasi pelunasan</span><strong><?= $rupiah($r->estimasi_pelunasan) ?></strong></div>
                    </div>
                <?php endif; ?>
                <div class="lr-foot">
                    <span class="lr-muted"><?= html_escape($dp_labels[$r->status_dp ?? ''] ?? ($approved ? 'Menunggu tagihan DP' : '')) ?></span>
                    <div class="lr-actions">
                        <a class="lr-btn" href="<?= site_url('request_custom/detail/' . (int) $r->id_request) ?>">Lihat Detail Request</a>
                        <?php if ($ordered): ?><a class="lr-btn lr-primary" href="<?= site_url('pesanan/detail/' . (int) $r->id_pesanan) ?>">Lihat Pesanan</a><?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        <div class="lr-card" id="lr-empty" <?= !empty($riwayat) ? 'hidden' : '' ?>>
            <h2>Belum ada request pada kategori ini</h2>
            <p class="lr-muted">Temukan kategori custom dan ajukan desain pilihanmu.</p>
            <a class="lr-btn lr-primary" href="<?= site_url('custom-outfit') ?>">Request Custom</a>
        </div>
    </div>
</main>
<script>
(function () {
    const root = document.querySelector('.lv-requests');
    const tabs = root.querySelectorAll('[data-filter]');
    const cards = root.querySelectorAll('[data-group]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (item) {
                item.classList.toggle('active', item === tab);
                item.setAttribute('aria-pressed', String(item === tab));
            });
            let visible = 0;
            cards.forEach(function (card) {
                card.hidden = tab.dataset.filter !== 'all' && card.dataset.group !== tab.dataset.filter;
                if (!card.hidden) visible++;
            });
            root.querySelector('#lr-empty').hidden = visible !== 0;
        });
    });
})();
</script>
<?php $this->load->view('layouts/footer'); ?>
