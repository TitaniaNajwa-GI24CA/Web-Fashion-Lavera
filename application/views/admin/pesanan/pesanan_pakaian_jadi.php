<?php
$lvActionLabels = array('diproses' => 'Proses Pesanan', 'dikirim' => 'Kirim Pesanan', 'siap_diambil' => 'Siap Diambil');
$lvActionIcons = array('diproses' => 'fa-play', 'dikirim' => 'fa-truck', 'siap_diambil' => 'fa-box');
?>
<?php foreach (['success', 'error'] as $flash): ?>
    <?php if ($message = $this->session->flashdata($flash)): ?>
        <div role="alert" class="alert alert-<?= $flash === 'success' ? 'success' : 'danger'; ?>">
            <?= html_escape($message); ?>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
<style>
.rtw-await-receipt { display:block; margin-top:6px; max-width:170px; font-size:11px; line-height:1.5; color:#946578; }
.rtw-await-receipt i { margin-right:3px; }
</style>
<div class="produk-card">
    <div class="produk-topbar">
        <div class="search-product">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                id="searchPesanan"
                placeholder="Cari kode pesanan, customer, produk...">
        </div>

        <select id="filterBulan" class="filter-status">
            <option value="">Semua Bulan</option>

            <?php
            for($i=1;$i<=12;$i++):
            ?>
                <option value="<?= $i ?>">
                    <?= date('F', mktime(0,0,0,$i,1)); ?>
                </option>
            <?php endfor; ?>
        </select>

        <select id="filterStatusPesanan" class="filter-status">
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="diproses">Diproses</option>
            <option value="diproduksi">Diproduksi</option>
            <option value="siap_diambil">Siap Diambil</option>
            <option value="dikirim">Dikirim / Sudah Diserahkan</option>
            <option value="selesai">Selesai</option>
            <option value="dibatalkan">Dibatalkan</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="produk-table lavera-datatable">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Pesanan</th>
                    <th>Waktu Pesanan</th>
                    <th>Customer</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Pelunasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if(!empty($pesanan)): ?>
                    <?php foreach($pesanan as $p): ?>
                        <?php
                        $next = '';
                        if ($p->status_pelunasan === 'lunas' && $p->status_pembayaran === 'berhasil') {
                            if ($p->status_pesanan === 'pending') $next = 'diproses';
                            elseif ($p->status_pesanan === 'diproses') $next = $p->metode_pengambilan === 'pickup' ? 'siap_diambil' : 'dikirim';
                            elseif ($p->status_pesanan === 'siap_diambil' && $p->metode_pengambilan === 'pickup') $next = 'dikirim';
                        }
                        ?>
                        <tr class="pesanan-row" data-status="<?= strtolower($p->status_pesanan); ?>" data-bulan="<?= date('n', strtotime($p->tanggal_pesanan)); ?>">
                            <td>
                                <img src="<?= base_url('assets/img/produk/' . $p->foto_4); ?>" class="produk-img">
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->kode_pesanan); ?></h4>
                                    <span><?= html_escape($p->nama_pakaian); ?></span>
                                    <small>Ukuran: <?= html_escape($p->ukuran); ?></small>
                                </div>
                            </td>

                            <td>
                                <div class="order-date">
                                    <strong>
                                        <?= date('d M Y', strtotime($p->tanggal_pesanan)); ?>
                                    </strong>

                                    <small>
                                        <?= date('H:i', strtotime($p->tanggal_pesanan)); ?> WIB
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->nama_user); ?></h4>
                                    <small><?= html_escape($p->no_telepon); ?></small>
                                </div>
                            </td>

                            <td><?= $p->jumlah; ?> pcs</td>

                            <td>
                                Rp <?= number_format($p->total_bayar,0,',','.'); ?>
                            </td>

                            <td>
                                <?= html_escape($p->metode_pembayaran === 'cash' ? 'Tunai' : ucfirst($p->metode_pembayaran ?? '-')); ?>
                            </td>

                            <td>
                                <?php
                                    $status_bayar = !empty($p->status_pembayaran)
                                        ? $p->status_pembayaran
                                        : 'belum_bayar';
                                ?>

                                <span class="payment-status <?= strtolower($status_bayar); ?>">
                                    <?= $status_bayar === 'menunggu_verifikasi' && $p->metode_pembayaran === 'cash' ? 'Menunggu Pembayaran Tunai' : html_escape(ucwords(str_replace('_', ' ', $status_bayar))); ?>
                                </span>
                            </td>

                            <td><span class="payment-status <?= $p->status_pelunasan === 'lunas' ? 'berhasil' : 'belum_bayar'; ?>"><?= $p->status_pelunasan === 'lunas' ? 'Lunas' : 'Belum Lunas'; ?></span></td>
                            <td>
                                <span class="order-status <?= strtolower($p->status_pesanan); ?>">
                                    <?= $p->metode_pengambilan === 'pickup' && $p->status_pesanan === 'dikirim' ? 'Sudah Diserahkan' : html_escape(ucwords(str_replace('_',' ', $p->status_pesanan))); ?>
                                </span>
                                <?php if ($p->status_pesanan === 'dikirim'): ?>
                                    <small class="rtw-await-receipt"><i class="fa-solid fa-clock" aria-hidden="true"></i> Menunggu Konfirmasi Penerimaan Customer</small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="produk-action lv-custom-actions">
                                    <a href="<?= base_url('admin/detail-pesanan/'.$p->id_pesanan); ?>" class="lv-custom-btn lv-custom-secondary">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i> Detail
                                    </a>

                                    <?php if ($p->status_pesanan === 'selesai' && $p->status_pelunasan === 'lunas' && $p->status_pembayaran === 'berhasil'): ?>
                                        <a href="<?= html_escape(site_url('pesanan/nota-pakaian-jadi/' . (int) $p->id_pesanan)); ?>" class="lv-custom-btn lv-custom-secondary" target="_blank" rel="noopener noreferrer">
                                            <i class="fa-solid fa-file-invoice" aria-hidden="true"></i> Nota
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($next !== ''): ?>
                                    <button type="button"
                                        class="lv-custom-btn lv-custom-primary open-rtw-status-modal"
                                        data-id="<?= $p->id_pesanan; ?>"
                                        data-kode="<?= html_escape($p->kode_pesanan); ?>"
                                        data-status="<?= html_escape($p->status_pesanan); ?>"
                                        data-next="<?= html_escape($next); ?>"
                                        data-metode="<?= html_escape($p->metode_pengambilan); ?>"
                                        data-ekspedisi="<?= html_escape($p->ekspedisi ?? '-'); ?>">
                                            <i class="fa-solid <?= html_escape($next === 'dikirim' && $p->metode_pengambilan === 'pickup' ? 'fa-check' : $lvActionIcons[$next]); ?>" aria-hidden="true"></i>
                                            <?= html_escape($next === 'dikirim' && $p->metode_pengambilan === 'pickup' ? 'Konfirmasi Penyerahan' : $lvActionLabels[$next]); ?>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11">
                            <div class="admin-empty-data">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <p>Belum ada pesanan pakaian jadi.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<div class="produk-modal" id="rtwStatusModal">
    <div class="produk-modal-box">
        <button class="close-produk-modal" id="closeRtwStatusModal" type="button">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo">
            <h2>Edit Status Pesanan</h2>
            <p>Perbarui status pesanan pakaian jadi customer.</p>
        </div>

        <form action="<?= base_url('admin/update-status-pesanan-pakaian-jadi'); ?>" method="post">

            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <?php endif; ?>
            <input type="hidden" name="id_pesanan" id="edit_id_pesanan">

            <div class="produk-modal-grid">

                <div class="produk-input-group produk-full">
                    <label>Kode Pesanan</label>
                    <input type="text" id="edit_kode_pesanan" readonly>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Metode Pengambilan</label>
                    <input id="rtwMetode" readonly>
                </div>
                <div class="produk-input-group produk-full" id="rtwEkspedisiGroup" style="display:none">
                    <label>Ekspedisi</label>
                    <input id="rtwEkspedisi" readonly>
                </div>
                <div class="produk-input-group produk-full">
                    <label>Status Pesanan</label>
                    <select name="status_pesanan" id="edit_status_pesanan" required></select>
                </div>
                <div class="produk-input-group produk-full" id="rtwResiGroup" style="display:none">
                    <label for="rtwResi">Nomor Resi *</label>
                    <input type="text" name="no_resi" id="rtwResi" maxlength="100" disabled>
                    <small>Masukkan nomor resi yang diberikan pihak ekspedisi secara manual.</small>
                </div>

            </div>

            <button type="submit" class="produk-submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Update Status
            </button>

        </form>

    </div>
</div>
<script>
(function () {
    const modal = document.getElementById('rtwStatusModal');
    const status = document.getElementById('edit_status_pesanan');
    const resi = document.getElementById('rtwResi');
    const group = document.getElementById('rtwResiGroup');
    let metode = '';
    const labels = {diproses:'Diproses', siap_diambil:'Siap Diambil', dikirim:'Dikirim'};
    function syncResi() {
        const show = metode === 'delivery' && status.value === 'dikirim';
        group.style.display = show ? '' : 'none';
        resi.disabled = !show;
        resi.required = show;
        if (!show) resi.value = '';
    }
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.open-rtw-status-modal');
        if (!btn) return;
        e.preventDefault();
        metode = btn.dataset.metode;
        document.getElementById('edit_id_pesanan').value = btn.dataset.id;
        document.getElementById('edit_kode_pesanan').value = btn.dataset.kode;
        document.getElementById('rtwMetode').value = metode === 'pickup' ? 'Pickup' : 'Delivery';
        document.getElementById('rtwEkspedisi').value = btn.dataset.ekspedisi;
        document.getElementById('rtwEkspedisiGroup').style.display = metode === 'delivery' ? '' : 'none';
        status.innerHTML = '';
        status.add(new Option('Pilih status berikutnya', ''));
        status.add(new Option((btn.dataset.next === 'dikirim' && metode === 'pickup') ? 'Sudah Diserahkan' : labels[btn.dataset.next], btn.dataset.next));
        resi.value = '';
        syncResi();
        modal.classList.add('active');
    });
    status.addEventListener('change', syncResi);
    document.getElementById('closeRtwStatusModal').addEventListener('click', function () { modal.classList.remove('active'); });
    modal.addEventListener('click', function (e) { if (e.target === modal) modal.classList.remove('active'); });
})();
</script>
<style>
.lv-custom-actions, .lv-custom-footer * { box-sizing: border-box; }
.lv-custom-actions.produk-action {
    display:flex !important;
    flex-direction:column;
    align-items:stretch !important;
    justify-content:center;
    gap:7px;
    min-width:155px;
    width:100%;
}
.lv-custom-actions form, .lv-custom-footer form { margin:0 !important; padding:0; }
.lv-custom-actions form { width:100%; }
.lv-custom-actions .lv-custom-btn, .lv-custom-footer .lv-custom-btn {
    display:inline-flex !important;
    align-items:center;
    justify-content:center;
    font:inherit;
    font-size:13px;
    font-weight:600;
    line-height:1.35;
    text-align:center;
    text-decoration:none;
    white-space:normal;
    gap:8px;
    min-height:38px;
    padding:8px 12px;
    border-radius:9px;
    cursor:pointer;
    box-sizing:border-box;
}
.lv-custom-actions .lv-custom-btn { width:100%; }
.lv-custom-btn i { flex:0 0 auto; }
.lv-custom-actions .lv-custom-primary, .lv-custom-footer .lv-custom-primary {
    background:#a65b78;
    color:#fff;
    border:1px solid #a65b78;
}
.lv-custom-actions .lv-custom-primary:hover, .lv-custom-footer .lv-custom-primary:hover { background:#88455f; border-color:#88455f; }
.lv-custom-actions .lv-custom-secondary, .lv-custom-footer .lv-custom-secondary {
    background:#fff;
    color:#99546e;
    border:1px solid #e6c7d2;
}
.lv-custom-actions .lv-custom-secondary:hover, .lv-custom-footer .lv-custom-secondary:hover { background:#f9edf1; }
.lv-custom-footer.detail-action-bottom {
    display:flex !important;
    flex-wrap:wrap;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-top:20px;
}
.lv-custom-footer .lv-custom-btn { min-height:42px; min-width:150px; padding:10px 20px; }
.lv-custom-footer .lv-custom-wait {
    color:#8a6573;
    font-size:13px;
    text-align:right;
}

#rtwStatusModal.active {
    position:fixed !important;
    inset:0 !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    padding:14px;
    box-sizing:border-box;
    overflow:hidden;
}
#rtwStatusModal .produk-modal-box {
    position:relative;
    inset:auto;
    transform:none;
    margin:0;
    width:min(540px,100%);
    max-width:100%;
    max-height:calc(100vh - 28px);
    max-height:calc(100dvh - 28px);
    overflow-y:auto;
    box-sizing:border-box;
    scrollbar-width:none;
}
#rtwStatusModal .produk-modal-box::-webkit-scrollbar { display:none; width:0; }
@media(max-width:600px) {
    .lv-custom-footer.detail-action-bottom { flex-direction:column; align-items:stretch; }
    .lv-custom-footer form, .lv-custom-footer .lv-custom-btn { width:100%; }
}
</style>
