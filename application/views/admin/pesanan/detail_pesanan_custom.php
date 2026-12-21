<?php
    $dp_berhasil = $pesanan->status_pembayaran === 'berhasil';
    $ada_tagihan = !empty($pesanan->id_pembayaran_pelunasan);
    $lunas = $pesanan->status_pelunasan === 'lunas';
    $mulai = $dp_berhasil && $pesanan->status_pesanan === 'pending' && !$ada_tagihan && !$lunas;
    $selesai = $dp_berhasil && $pesanan->status_pesanan === 'diproses' && !$ada_tagihan && !$lunas;
                                $siap_pemenuhan = $dp_berhasil && $ada_tagihan && $lunas &&
                                    $pesanan->status_pembayaran_pelunasan === 'berhasil' &&
                                    round((float) $pesanan->total_terbayar, 2) === round((float) $pesanan->total_bayar, 2) && empty($pesanan->tanggal_selesai);
                                $kirim = $siap_pemenuhan && $pesanan->status_pesanan === 'diproses' && $pesanan->metode_pengambilan === 'delivery' && trim((string) $pesanan->alamat_pengiriman) !== '' && trim((string) $pesanan->ekspedisi) !== '';
                                $pickup = $siap_pemenuhan && $pesanan->status_pesanan === 'diproses' && $pesanan->metode_pengambilan === 'pickup';
                                $ambil = $siap_pemenuhan && $pesanan->status_pesanan === 'siap_diambil' && $pesanan->metode_pengambilan === 'pickup';

    $status_tampil = $pesanan->status_pesanan;
    if ($status_tampil === 'diproses' && $ada_tagihan && $lunas) {
        $status_tampil = 'Lunas - Menunggu Pengambilan/Pengiriman';
    } elseif ($status_tampil === 'diproses' && $ada_tagihan && !$lunas) {
        $status_tampil = $pesanan->status_pembayaran_pelunasan === 'menunggu_verifikasi' ? 'Menunggu Verifikasi Kasir' : 'Menunggu Pelunasan';
    }
    $rupiah = function($nilai) { return 'Rp '.number_format((float)$nilai, 0, ',', '.'); };
?>
<div class="admin-detail-wrapper">

    <div class="detail-order-header">
        <div>
            <p>Detail Pesanan Custom</p>
            <h1><?= html_escape($pesanan->kode_pesanan); ?></h1>
            <span><?= date('d F Y H:i', strtotime($pesanan->tanggal_pesanan)); ?> WIB</span>
        </div>

        <div class="detail-status-group">
            <span class="payment-status <?= strtolower($pesanan->status_pembayaran ?? 'belum_bayar'); ?>">
                <?= ucwords(str_replace('_',' ', $pesanan->status_pembayaran ?? 'belum_bayar')); ?>
            </span>

            <span class="order-status <?= strtolower($pesanan->status_pesanan); ?>">
                <?= html_escape(ucwords(str_replace('_',' ', $status_tampil))); ?>
            </span>
        </div>
    </div>

    <div class="detail-order-grid">

        <div class="detail-main-card">
            <h3>Desain Custom</h3>

            <div class="detail-product-box">
                <div style="display:flex;flex-wrap:wrap;gap:10px;max-width:100%;">
                    <?php foreach (array($pesanan->desain_1, $pesanan->desain_2, $pesanan->desain_3) as $i => $gambar): ?>
                        <?php if (!empty($gambar)): ?>
                            <a href="<?= html_escape(base_url('assets/img/request_custom/'.rawurlencode(basename($gambar)))); ?>" target="_blank" rel="noopener noreferrer">
                                <img style="width:100px;height:120px;object-fit:cover;" src="<?= html_escape(base_url('assets/img/request_custom/'.rawurlencode(basename($gambar)))); ?>" alt="Desain <?= $i+1; ?>">
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div>
                    <h2><?= html_escape($pesanan->kategori_custom); ?></h2>
                    <p>Status Request: <?= html_escape($pesanan->status_request); ?></p>
                    <p>Estimasi Harga: Rp <?= number_format($pesanan->estimasi_harga,0,',','.'); ?></p>
                    <p>Diskon Custom: <?= html_escape($pesanan->diskon_custom); ?>%</p>
                    <p>Uang Muka: Rp <?= number_format($dp_berhasil ? $pesanan->jumlah_bayar : 0,0,',','.'); ?></p>
                </div>
            </div>
        </div>

        <div class="detail-side-card">
            <h3>Ringkasan Custom</h3>

            <div class="summary-row">
                <span>Total Custom</span>
                <b>Rp <?= number_format($pesanan->total_bayar,0,',','.'); ?></b>
            </div>

            <div class="summary-row">
                <span>DP Terbayar</span>
                <b>Rp <?= number_format($dp_berhasil ? $pesanan->jumlah_bayar : 0,0,',','.'); ?></b>
            </div>

            <div class="summary-row">
                <span>Sisa Pelunasan</span>
                <b>
                    Rp <?= number_format($pesanan->sisa_tagihan,0,',','.'); ?>
                </b>
            </div>

            <div class="summary-row">
                <span>Total Terbayar</span>
                <b><?= $rupiah($pesanan->total_terbayar); ?></b>
            </div>
            <div class="summary-row">
                <span>Status Pelunasan</span>
                <b><?= $lunas ? 'Lunas' : 'Belum Lunas'; ?></b>
            </div>
        </div>

    </div>

    <div class="detail-info-grid">

        <div class="detail-info-card">
            <h3>Data Customer</h3>

            <div class="info-row">
                <span>Nama</span>
                <b><?= html_escape($pesanan->nama_user); ?></b>
            </div>

            <div class="info-row">
                <span>Email</span>
                <b><?= html_escape($pesanan->email); ?></b>
            </div>

            <div class="info-row">
                <span>No. Telepon</span>
                <b><?= html_escape($pesanan->no_telepon); ?></b>
            </div>

            <div class="info-row">
                <span>Alamat</span>
                <b><?= html_escape($pesanan->alamat); ?></b>
            </div>
        </div>

        <div class="detail-info-card">
            <h3>Detail Request</h3>

            <div class="info-row">
                <span>Kategori</span>
                <b><?= html_escape($pesanan->kategori_custom); ?></b>
            </div>

            <div class="info-row">
                <span>Tanggal Request</span>
                <b><?= date('d F Y H:i', strtotime($pesanan->tanggal_request)); ?></b>
            </div>

            <div class="info-row">
                <span>Estimasi Pengerjaan</span>
                <b><?= !empty($pesanan->estimasi_waktu) ? (int)$pesanan->estimasi_waktu.' hari sejak DP diverifikasi' : '-'; ?></b>
            </div>
            <div class="info-row">
                <span>Detail Custom</span>
                <b><?= html_escape($pesanan->detail_custom); ?></b>
            </div>
        </div>

        <div class="detail-info-card">
            <h3>Informasi Pembayaran DP</h3>

            <div class="info-row">
                <span>Kode Pembayaran</span>
                <b><?= $pesanan->kode_pembayaran ?? '-'; ?></b>
            </div>

            <div class="info-row">
                <span>Metode</span>
                <b><?= ucfirst($pesanan->metode_pembayaran ?? '-'); ?></b>
            </div>

            <div class="info-row">
                <span>Jumlah Bayar</span>
                <b>
                    <?= !empty($pesanan->jumlah_bayar)
                        ? 'Rp '.number_format($pesanan->jumlah_bayar,0,',','.')
                        : '-'; ?>
                </b>
            </div>

            <div class="info-row">
                <span>Status Bayar</span>
                <b><?= ucwords(str_replace('_',' ', $pesanan->status_pembayaran ?? 'belum_bayar')); ?></b>
            </div>

            <?php if(!empty($pesanan->bukti_pembayaran)): ?>
                <div class="detail-payment-proof">
                    <h4>Bukti Pembayaran</h4>
                    <a href="<?= html_escape(base_url('assets/img/pembayaran/'.rawurlencode(basename($pesanan->bukti_pembayaran)))); ?>" target="_blank">
                        <img src="<?= html_escape(base_url('assets/img/pembayaran/'.rawurlencode(basename($pesanan->bukti_pembayaran)))); ?>">
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <?php if ($ada_tagihan): ?>
        <div class="detail-info-card">
            <h3>Tagihan Pelunasan</h3>
            <div class="info-row"><span>Nominal Invoice</span><b><?= $rupiah($pesanan->nominal_pelunasan); ?></b></div>
            <div class="info-row"><span>Status Pembayaran</span><b><?= html_escape(ucwords(str_replace('_', ' ', $pesanan->status_pembayaran_pelunasan))); ?></b></div>
        </div>
    <?php endif; ?>
    <div class="detail-info-card">
        <h3>Informasi Pengambilan Pesanan</h3>
        <div class="info-row"><span>Metode Pengambilan</span><b><?= html_escape($pesanan->metode_pengambilan === 'pickup' ? 'Pickup' : ($pesanan->metode_pengambilan === 'delivery' ? 'Delivery' : 'Belum dipilih')); ?></b></div>
        <?php if ($pesanan->metode_pengambilan === 'delivery'): ?>
            <div class="info-row"><span>Alamat Pengiriman</span><b><?= nl2br(html_escape($pesanan->alamat_pengiriman ?? '-')); ?></b></div>
            <div class="info-row"><span>Ekspedisi</span><b><?= html_escape($pesanan->ekspedisi ?? '-'); ?></b></div>
            <div class="info-row"><span>Nomor Resi</span><b><?= html_escape($pesanan->no_resi ?: '-'); ?></b></div>
        <?php elseif ($pesanan->metode_pengambilan === 'pickup'): ?>
            <div class="info-row"><span>Lokasi Pengambilan</span><b>Toko Lavéra</b></div>
        <?php endif; ?>
        <?php if (!empty($pesanan->tanggal_selesai)): ?>
            <div class="info-row"><span>Tanggal Selesai</span><b><?= html_escape(date('d F Y H:i', strtotime($pesanan->tanggal_selesai))); ?> WIB</b></div>
        <?php endif; ?>
    </div>

    <div class="detail-action-bottom">
        <a href="<?= base_url('admin/pesanan-custom'); ?>" class="back-detail-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <?php if ($mulai || $selesai): ?>
            <?= form_open('admin/pesanan_custom/'.($mulai ? 'mulai_produksi' : 'selesaikan_produksi'), array('onsubmit' => $mulai ? "return confirm('Mulai produksi pesanan ini?');" : "return confirm('Selesaikan produksi dan terbitkan tagihan pelunasan?');")); ?>
                <input type="hidden" name="id_pesanan" value="<?= (int)$pesanan->id_pesanan; ?>">
                <button type="submit" class="print-detail-btn"><?= $mulai ? 'Mulai Produksi' : 'Selesaikan Produksi'; ?></button>
            <?= form_close(); ?>
        <?php elseif ($ada_tagihan && !$lunas): ?>
            <span><?= html_escape($status_tampil); ?></span>
        <?php endif; ?>
        <?php if ($kirim): ?>
            <button type="button" class="produk-submit-btn open-custom-resi-modal" style="white-space:normal;width:auto;padding:8px 12px;"
                data-id="<?= (int) $pesanan->id_pesanan; ?>"
                data-kode="<?= html_escape($pesanan->kode_pesanan); ?>"
                data-ekspedisi="<?= html_escape($pesanan->ekspedisi); ?>">
                Kirim Pesanan
            </button>
        <?php elseif ($pickup || $ambil): ?>
            <form method="post" action="<?= site_url('admin/pesanan_custom/'.($pickup ? 'siap_diambil' : 'konfirmasi_pengambilan')); ?>" onsubmit="return confirm(this.dataset.confirm);" data-confirm="<?= $pickup ? 'Pesanan sudah siap diambil?' : 'Pastikan customer telah mengambil pesanan. Konfirmasi pengambilan?' ?>">
                <input type="hidden" name="id_pesanan" value="<?= (int) $pesanan->id_pesanan; ?>">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                <?php endif; ?>
                <button type="submit" class="produk-submit-btn" style="white-space:normal;width:auto;padding:8px 12px;">
                    <?= $pickup ? 'Siap Diambil' : 'Konfirmasi Pengambilan'; ?>
                </button>
            </form>
        <?php endif; ?>
        <?php if ($pesanan->status_pesanan === 'dikirim'): ?>
            <span>Menunggu konfirmasi penerimaan Customer.</span>
        <?php endif; ?>
        <?php if ($lunas && $dp_berhasil && $ada_tagihan
            && $pesanan->status_pesanan === 'selesai'
            && $pesanan->status_pembayaran_pelunasan === 'berhasil'
            && !empty($pesanan->tanggal_selesai)
            && round((float) $pesanan->total_terbayar, 2) === round((float) $pesanan->total_bayar, 2)): ?>
            <a href="<?= site_url('admin/pesanan_custom/lihat_nota/'.(int)$pesanan->id_pesanan); ?>" target="_blank" rel="noopener noreferrer" class="print-detail-btn"><i class="fa-solid fa-print"></i> Lihat Nota Penjualan</a>
        <?php endif; ?>
    </div>

</div>

<?php if ($kirim): ?>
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

<?php endif; ?>
