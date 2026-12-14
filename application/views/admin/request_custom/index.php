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
    <p role="alert" style="padding:12px;color:#9b3650;background:#fff0f3;border-radius:8px;">
        <?= html_escape($this->session->flashdata('error')); ?>
    </p>
<?php endif; ?>

<div class="produk-card">

    <div class="produk-topbar">
        <div class="search-product">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchCustomRequest" placeholder="Cari customer, kategori, detail...">
        </div>

        <select id="filterStatusRequest" class="filter-status">
            <option value="">Semua Status</option>
            <option value="Pending">Pending</option>
            <option value="Disetujui">Disetujui</option>
            <option value="Ditolak">Ditolak</option>
            <option value="Menunggu">Menunggu</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="produk-table lavera-datatable">
            <thead>
                <tr>
                    <th>Desain</th>
                    <th>Request</th>
                    <th>Customer</th>
                    <th>Riwayat</th>
                    <th>Estimasi</th>
                    <th>DP</th>
                    <th>Diskon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if(!empty($request_custom)): ?>
                    <?php foreach($request_custom as $r): ?>
                        <tr class="request-row" data-status="<?= $r->status_request; ?>">

                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <?php foreach (array($r->desain_1, $r->desain_2, $r->desain_3) as $i => $gambar): ?>
                                        <?php if (!empty($gambar)): ?>
                                            <a href="<?= html_escape(base_url('assets/img/request_custom/' . rawurlencode($gambar))); ?>" target="_blank" rel="noopener">
                                                <img src="<?= html_escape(base_url('assets/img/request_custom/' . rawurlencode($gambar))); ?>" class="produk-img" alt="Desain <?= $i + 1; ?>">
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($r->kategori_custom); ?></h4>
                                    <span><?= date('d M Y', strtotime($r->tanggal_request)); ?></span>
                                   <small>
                                        <?= html_escape(strlen($r->detail_custom) > 70
                                            ? substr($r->detail_custom, 0, 70).'...'
                                            : $r->detail_custom); ?>
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($r->nama_user); ?></h4>
                                    <small><?= html_escape($r->no_telepon); ?></small>
                                </div>
                            </td>

                            <td>
                                <span class="request-history-badge">
                                    <?= $r->total_request_customer; ?>x request
                                </span>
                            </td>

                            <td>
                                <?= $r->estimasi_harga === NULL ? '—' : 'Rp ' . number_format($r->estimasi_harga, 2, ',', '.'); ?>
                                <?php if (!empty($r->estimasi_waktu)): ?><small><?= (int) $r->estimasi_waktu; ?> hari</small><?php endif; ?>
                            </td>

                            <td>
                                <?= $r->uang_muka === NULL ? '—' : 'Rp ' . number_format($r->uang_muka, 2, ',', '.'); ?>
                            </td>

                            <td>
                                <?= $r->diskon_custom; ?>%
                            </td>

                            <td>
                                <span class="order-status <?= strtolower($r->status_request); ?>">
                                    <?= $r->status_request; ?>
                                </span>
                            </td>

                            <td>
                                <div class="produk-action">
                                    <?php if ($r->status_request === 'Pending'): ?>
                                    <a href="#"
                                       class="edit-btn lv-validate-request"
                                       data-id="<?= $r->id_request; ?>"
                                       data-kode="REQ-<?= $r->id_request; ?>"
                                       data-kategori="<?= htmlspecialchars($r->kategori_custom, ENT_QUOTES); ?>"
                                       data-customer="<?= htmlspecialchars($r->nama_user, ENT_QUOTES); ?>"
                                       data-estimasi="<?= $r->estimasi_harga; ?>"
                                       data-diskon="<?= $r->diskon_custom; ?>"
                                       data-uangmuka="<?= $r->uang_muka; ?>"
                                       data-status="<?= $r->status_request; ?>"
                                       data-totalrequest="<?= (int) $r->total_request_customer; ?>"
                                       data-hari="<?= (int) $r->estimasi_waktu; ?>"
                                       data-detail="<?= html_escape($r->detail_custom); ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <?php else: ?>
                                        <small>Tidak dapat divalidasi ulang</small>
                                    <?php endif; ?>
                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">
                            <div class="admin-empty-data">
                                <i class="fa-solid fa-scissors"></i>
                                <p>Belum ada request custom.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<div class="produk-modal" id="lvRequestModal">
    <div class="produk-modal-box">

        <button class="close-produk-modal" id="lvCloseRequestModal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo">
            <h2>Konfirmasi Request Custom</h2>
            <p>Isi estimasi biaya, DP, diskon, dan status request customer.</p>
        </div>

        <form id="lvRequestForm" action="<?= base_url('admin/update-request-custom'); ?>" method="post">
            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <?php endif; ?>

            <input type="hidden" name="id_request" id="lv_id_request">

            <div class="produk-modal-grid">

                <div class="produk-input-group">
                    <label>Kode Request</label>
                    <input type="text" id="lv_kode_request" readonly>
                </div>

                <div class="produk-input-group">
                    <label>Customer</label>
                    <input type="text" id="lv_customer_request" readonly>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Kategori Custom</label>
                    <input type="text" id="lv_kategori_request" readonly>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Detail Request</label>
                    <p id="lvDetail" style="white-space:pre-wrap;overflow-wrap:anywhere;"></p>
                </div>
                <div class="produk-input-group produk-full">
                    <label>Status Konfirmasi</label>
                    <select name="status_request" id="lv_status_request" required>
                        <option value="Disetujui">Disetujui</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="produk-input-group lv-offer">
                    <label>Estimasi Biaya (Rp)</label>
                    <input type="number" name="estimasi_harga" id="lv_estimasi_harga" min="0.01" max="9999999999.99" step="0.01" required>
                </div>
                <div class="produk-input-group lv-offer">
                    <label>Diskon Custom (%)</label>
                    <input type="number" name="diskon_custom" id="lv_diskon_custom" min="0" max="99" step="1" required>
                    <small id="lvDiscountInfo" class="request-discount-info"></small>
                </div>
                <div class="produk-input-group lv-offer">
                    <label>Uang Muka (Rp)</label>
                    <input type="number" name="uang_muka" id="lv_uang_muka" min="0.01" step="0.01" required>
                </div>
                <div class="produk-input-group lv-offer">
                    <label>Estimasi Waktu (hari)</label>
                    <input type="number" name="estimasi_waktu" id="lv_hari" min="1" max="3650" step="1" required>
                    <small>Terhitung sejak DP diverifikasi.</small>
                </div>
                <div class="produk-input-group produk-full lv-offer" style="background:#fff3f5;padding:14px;border-radius:10px;">
                    <label>Ringkasan Penawaran</label>
                    <p>Potongan: <strong id="lvPotongan">—</strong></p>
                    <p>Total penawaran: <strong id="lvTotal">—</strong></p>
                    <p>Sisa pelunasan setelah DP dibayar: <strong id="lvSisa">—</strong></p>
                </div>

            </div>

            <button type="submit" class="produk-submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Konfirmasi
            </button>

        </form>

    </div>
</div>
<script>
(function () {
    const modal = document.getElementById('lvRequestModal');
    const form = document.getElementById('lvRequestForm');
    const el = id => document.getElementById(id);
    const harga = el('lv_estimasi_harga');
    const diskon = el('lv_diskon_custom');
    const dp = el('lv_uang_muka');
    const status = el('lv_status_request');
    const rupiah = n => new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR'}).format(n);
    function hitung() {
        const h = Number(harga.value);
        const potongan = Math.round(h * Number(diskon.value)) / 100;
        const total = Math.round((h - potongan) * 100) / 100;
        const uang = Number(dp.value);
        el('lvPotongan').textContent = rupiah(potongan);
        el('lvTotal').textContent = rupiah(total);
        el('lvSisa').textContent = uang < total ? rupiah(total - uang) : '—';
        dp.setCustomValidity(status.value === 'Disetujui' && (uang <= 0 || uang >= total) ? 'DP harus lebih dari nol dan kurang dari total penawaran.' : '');
    }
    function ubahStatus() {
        const setuju = status.value === 'Disetujui';
        modal.querySelectorAll('.lv-offer').forEach(group => {
            group.style.display = setuju ? '' : 'none';
            group.querySelectorAll('input').forEach(input => { input.disabled = !setuju; });
        });
        hitung();
    }
    document.querySelectorAll('.lv-validate-request').forEach(btn => {
        btn.addEventListener('click', function (event) {
            event.preventDefault();
            form.reset();
            const d = this.dataset;
            el('lv_id_request').value = d.id;
            el('lv_kode_request').value = d.kode;
            el('lv_customer_request').value = d.customer;
            el('lv_kategori_request').value = d.kategori;
            el('lvDetail').textContent = d.detail;
            harga.value = d.estimasi || '';
            diskon.value = d.diskon || '0';
            dp.value = d.uangmuka || '';
            el('lv_hari').value = Number(d.hari) > 0 ? d.hari : '';
            el('lvDiscountInfo').textContent = 'Riwayat request customer: ' + d.totalrequest + ' kali. Diskon ditentukan Admin.';
            ubahStatus();
            modal.classList.add('active');
        });
    });
    [harga, diskon, dp].forEach(input => input.addEventListener('input', hitung));
    status.addEventListener('change', ubahStatus);
    el('lvCloseRequestModal').addEventListener('click', () => modal.classList.remove('active'));
    modal.addEventListener('click', event => { if (event.target === modal) modal.classList.remove('active'); });
    form.addEventListener('submit', event => {
        hitung();
        if (!form.checkValidity()) { event.preventDefault(); form.reportValidity(); }
    });
})();
</script>
