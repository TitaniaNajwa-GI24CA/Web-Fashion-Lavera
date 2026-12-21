<?php if($this->session->flashdata('success')): ?>
<div class="lavera-alert-modal" id="laveraAlertModal">
    <div class="success-box">
        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <h3>Berhasil!</h3>
        <p><?= html_escape($this->session->flashdata('success')); ?></p>
    </div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div role="alert" style="padding:14px;margin-bottom:16px;border:1px solid #b77b90;border-radius:8px;">
    <?= html_escape($this->session->flashdata('error')); ?>
</div>
<?php endif; ?>
<div class="produk-card">
    <div class="produk-topbar">
        <div class="search-product">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchPesanan" placeholder="Cari kode pesanan, customer, kategori custom...">
        </div>

        <select id="filterBulan" class="filter-status">
            <option value="">Semua Bulan</option>
            <?php for($i=1;$i<=12;$i++): ?>
                <option value="<?= $i ?>"><?= date('F', mktime(0,0,0,$i,1)); ?></option>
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
                    <th>Desain</th>
                    <th>Pesanan</th>
                    <th>Waktu Pesanan</th>
                    <th>Customer</th>
                    <th>Kategori</th>
                    <th>Total</th>
                    <th>DP</th>
                    <th>Status Bayar</th>
                    <th>Status Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if(!empty($pesanan)): ?>
                    <?php foreach($pesanan as $p): ?>
                        <?php
                            $dp_ok = $p->status_pembayaran === 'berhasil';
                            $ada_tagihan = !empty($p->id_pembayaran_pelunasan);
                            $lunas = $p->status_pelunasan === 'lunas';
                            $mulai = $p->status_pesanan === 'pending' && $dp_ok && !$ada_tagihan;
                            $selesaikan = $p->status_pesanan === 'diproses' && $dp_ok && !$ada_tagihan && !$lunas;
                            $siap_pemenuhan = $dp_ok && $ada_tagihan && $lunas &&
                                $p->status_pembayaran_pelunasan === 'berhasil' &&
                                round((float) $p->total_terbayar, 2) === round((float) $p->total_bayar, 2) && empty($p->tanggal_selesai);
                            $kirim = $siap_pemenuhan && $p->status_pesanan === 'diproses' && $p->metode_pengambilan === 'delivery' && trim((string) $p->alamat_pengiriman) !== '' && trim((string) $p->ekspedisi) !== '';
                            $pickup = $siap_pemenuhan && $p->status_pesanan === 'diproses' && $p->metode_pengambilan === 'pickup';
                            $ambil = $siap_pemenuhan && $p->status_pesanan === 'siap_diambil' && $p->metode_pengambilan === 'pickup';
                            $can_nota = $p->status_pesanan === 'selesai' && $lunas && $dp_ok && $ada_tagihan &&
                                $p->status_pembayaran_pelunasan === 'berhasil' && !empty($p->tanggal_selesai) &&
                                round((float) $p->total_terbayar, 2) === round((float) $p->total_bayar, 2);
                            $label = $p->metode_pengambilan === 'pickup' && $p->status_pesanan === 'dikirim' ? 'Sudah Diserahkan' : ucwords(str_replace('_', ' ', $p->status_pesanan));
                            if ($p->status_pesanan === 'diproses' && $ada_tagihan) {
                                $label = $lunas ? 'Lunas - Menunggu Pengambilan/Pengiriman' :
                                    ($p->status_pembayaran_pelunasan === 'menunggu_verifikasi' ? 'Menunggu Verifikasi Kasir' : 'Menunggu Pelunasan');
                            }
                        ?>
                        <tr class="pesanan-row"
                            data-status="<?= strtolower($p->status_pesanan); ?>"
                            data-bulan="<?= date('n', strtotime($p->tanggal_pesanan)); ?>">

                            <td>
                                <?php if(!empty($p->gambar_desain)): ?>
                                    <a href="<?= html_escape(base_url('assets/img/request_custom/'.rawurlencode(basename($p->gambar_desain)))); ?>" target="_blank">
                                        <img src="<?= html_escape(base_url('assets/img/request_custom/'.rawurlencode(basename($p->gambar_desain)))); ?>" class="produk-img">
                                    </a>
                                <?php else: ?>
                                    <div class="payment-proof-empty">
                                        <i class="fa-solid fa-scissors"></i>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->kode_pesanan); ?></h4>
                                    <span><?= html_escape($p->kategori_custom); ?></span>
                                    <small><?= $p->jenis_pembayaran ? ucwords(str_replace('_',' ', $p->jenis_pembayaran)) : 'Belum ada pembayaran'; ?></small>
                                </div>
                            </td>

                            <td>
                                <div class="order-date">
                                    <strong><?= date('d M Y', strtotime($p->tanggal_pesanan)); ?></strong>
                                    <small><?= date('H:i', strtotime($p->tanggal_pesanan)); ?> WIB</small>
                                </div>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->nama_user); ?></h4>
                                    <small><?= html_escape($p->no_telepon); ?></small>
                                </div>
                            </td>

                            <td><?= html_escape($p->kategori_custom); ?></td>

                            <td>
                                Rp <?= number_format($p->total_bayar,0,',','.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($dp_ok ? $p->jumlah_bayar : 0,0,',','.'); ?>
                            </td>

                            <td>
                                <?php
                                    $status_bayar = $ada_tagihan ? $p->status_pembayaran_pelunasan : ($dp_ok ? 'berhasil' : 'belum_bayar');
                                    $label_bayar = $lunas ? 'Lunas' : ($ada_tagihan ? ucwords(str_replace('_',' ', $status_bayar)) : ($dp_ok ? 'DP Terbayar' : 'Belum Bayar'));
                                ?>

                                <span class="payment-status <?= strtolower($status_bayar); ?>">
                                    <?= html_escape($label_bayar); ?>
                                </span>
                            </td>

                            <td>
                                <span class="order-status <?= strtolower($p->status_pesanan); ?>">
                                    <?= html_escape($label); ?>
                                </span>
                            </td>

                            <td>
                                <div class="produk-action lv-custom-actions">
                                    <a href="<?= base_url('admin/detail-pesanan-custom/'.$p->id_pesanan); ?>" class="lv-custom-btn lv-custom-secondary">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i> Detail
                                    </a>

                                    <?php if ($can_nota): ?>
                                        <a href="<?= html_escape(site_url('admin/pesanan_custom/lihat_nota/'.(int) $p->id_pesanan)); ?>" class="lv-custom-btn lv-custom-secondary" target="_blank" rel="noopener" title="Lihat Nota Penjualan" aria-label="Lihat Nota Penjualan">
                                            <i class="fa-solid fa-file-invoice" aria-hidden="true"></i> Nota
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($p->status_pesanan === 'dikirim' && $p->metode_pengambilan === 'pickup'): ?>
                                        <small>Menunggu konfirmasi penerimaan Customer.</small>
                                    <?php endif; ?>
                                    <?php if ($mulai || $selesaikan): ?>
                                        <form method="post" action="<?= site_url('admin/pesanan_custom/'.($mulai ? 'mulai_produksi' : 'selesaikan_produksi')); ?>" onsubmit="return confirm(this.dataset.confirm);" data-confirm="<?= $mulai ? 'Mulai produksi pesanan ini?' : 'Selesaikan produksi dan terbitkan tagihan pelunasan?' ?>">
                                            <input type="hidden" name="id_pesanan" value="<?= (int) $p->id_pesanan; ?>">
                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="lv-custom-btn lv-custom-primary">
                                                <i class="fa-solid <?= $mulai ? 'fa-play' : 'fa-check'; ?>" aria-hidden="true"></i> <?= $mulai ? 'Mulai Produksi' : 'Selesai Produksi'; ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($kirim): ?>
                                        <button type="button" class="lv-custom-btn lv-custom-primary open-custom-resi-modal"
                                            data-id="<?= (int) $p->id_pesanan; ?>"
                                            data-kode="<?= html_escape($p->kode_pesanan); ?>"
                                            data-ekspedisi="<?= html_escape($p->ekspedisi); ?>">
                                            <i class="fa-solid fa-truck" aria-hidden="true"></i> Kirim Pesanan
                                        </button>
                                    <?php elseif ($pickup || $ambil): ?>
                                        <form method="post" action="<?= site_url('admin/pesanan_custom/'.($pickup ? 'siap_diambil' : 'konfirmasi_pengambilan')); ?>" onsubmit="return confirm(this.dataset.confirm);" data-confirm="<?= $pickup ? 'Pesanan sudah siap diambil?' : 'Pastikan customer telah mengambil pesanan. Konfirmasi penyerahan?' ?>">
                                            <input type="hidden" name="id_pesanan" value="<?= (int) $p->id_pesanan; ?>">
                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="lv-custom-btn lv-custom-primary">
                                                <i class="fa-solid <?= $pickup ? 'fa-box' : 'fa-check'; ?>" aria-hidden="true"></i> <?= $pickup ? 'Siap Diambil' : 'Konfirmasi Penyerahan'; ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">
                            <div class="admin-empty-data">
                                <i class="fa-solid fa-scissors"></i>
                                <p>Belum ada pesanan custom.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>


<div class="produk-modal" id="customResiModal">
    <div class="produk-modal-box" role="dialog" aria-modal="true" aria-labelledby="customResiTitle">
        <button class="close-produk-modal" id="closeCustomResiModal" type="button" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo" alt="Lavera">
            <h2 id="customResiTitle">Kirim Pesanan Custom</h2>
            <p>Masukkan nomor resi pengiriman pesanan customer.</p>
        </div>
        <form action="<?= site_url('admin/pesanan_custom/kirim_pesanan'); ?>" method="post" id="customResiForm">
            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <?php endif; ?>
            <input type="hidden" name="id_pesanan" id="customResiId">
            <div class="produk-modal-grid">
                <div class="produk-input-group produk-full"><label for="customResiKode">Kode Pesanan</label><input id="customResiKode" readonly></div>
                <div class="produk-input-group produk-full"><label for="customResiMetode">Metode Pengambilan</label><input id="customResiMetode" value="Delivery" readonly></div>
                <div class="produk-input-group produk-full"><label for="customResiEkspedisi">Ekspedisi</label><input id="customResiEkspedisi" readonly></div>
                <div class="produk-input-group produk-full"><label for="customResiNomor">Nomor Resi *</label><input type="text" name="no_resi" id="customResiNomor" maxlength="100" required><small>Masukkan nomor resi yang diberikan pihak ekspedisi secara manual.</small></div>
            </div>
            <button type="submit" class="produk-submit-btn"><i class="fa-solid fa-truck"></i> Kirim Pesanan</button>
        </form>
    </div>
</div>
<script>
(function () {
    const modal = document.getElementById('customResiModal');
    const form = document.getElementById('customResiForm');
    const resi = document.getElementById('customResiNomor');
    let opener = null;
    function closeModal() { modal.classList.remove('active'); if (opener) opener.focus(); }
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.open-custom-resi-modal');
        if (!btn) return;
        opener = btn;
        document.getElementById('customResiId').value = btn.dataset.id;
        document.getElementById('customResiKode').value = btn.dataset.kode;
        document.getElementById('customResiEkspedisi').value = btn.dataset.ekspedisi;
        resi.value = '';
        resi.setCustomValidity('');
        modal.classList.add('active');
        resi.focus();
    });
    document.getElementById('closeCustomResiModal').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('active')) closeModal(); });
    resi.addEventListener('input', function () { resi.setCustomValidity(''); });
    form.addEventListener('submit', function (e) {
        resi.value = resi.value.trim();
        if (!resi.value) { e.preventDefault(); resi.setCustomValidity('Nomor resi wajib diisi.'); resi.reportValidity(); return; }
        if (!confirm('Pastikan pesanan sudah diserahkan kepada ekspedisi. Kirim pesanan ini?')) { e.preventDefault(); return; }
        form.querySelector('button[type="submit"]').disabled = true;
    });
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
#customResiModal.active {
    position:fixed !important;
    inset:0 !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    padding:14px;
    box-sizing:border-box;
    overflow:hidden;
}
#customResiModal .produk-modal-box {
    position:relative;
    inset:auto;
    transform:none;
    margin:0;
    width:min(540px, 100%);
    max-width:100%;
    max-height:calc(100vh - 28px);
    max-height:calc(100dvh - 28px);
    overflow-y:auto;
    box-sizing:border-box;
    scrollbar-width:none;
}
#customResiModal .produk-modal-box::-webkit-scrollbar { display:none; width:0; }
@media (max-width:600px) {
    .lv-custom-footer.detail-action-bottom { flex-direction:column; align-items:stretch; }
    .lv-custom-footer form, .lv-custom-footer .lv-custom-btn { width:100%; }
    .lv-custom-footer .lv-custom-wait { text-align:center; }
}
</style>
