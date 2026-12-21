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
                                <?php
                                    $lvDesain = array();
                                    foreach (array($r->desain_1, $r->desain_2, $r->desain_3) as $gambar) {
                                        if (!empty($gambar)) {
                                            $namaFile = basename((string) $gambar);
                                            $lvDesain[] = array(
                                                'url' => base_url('assets/img/request_custom/' . rawurlencode($namaFile)),
                                                'name' => $namaFile
                                            );
                                        }
                                    }
                                ?>
                                <?php if (!empty($lvDesain)): ?>
                                    <button type="button" class="lv-design-thumb"
                                            data-designs="<?= html_escape(json_encode($lvDesain, JSON_INVALID_UTF8_SUBSTITUTE)); ?>"
                                            aria-label="Lihat <?= count($lvDesain); ?> gambar desain">
                                        <img src="<?= html_escape($lvDesain[0]['url']); ?>" class="produk-img" alt="Desain request" loading="lazy">
                                        <?php if (count($lvDesain) > 1): ?>
                                            <span class="lv-design-badge">+<?= count($lvDesain) - 1; ?></span>
                                        <?php endif; ?>
                                    </button>
                                <?php else: ?>
                                    <small class="lv-design-empty">Tidak ada desain</small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($r->kategori_custom); ?></h4>
                                    <span><?= date('d M Y', strtotime($r->tanggal_request)); ?></span>
                                   <small class="lv-request-excerpt">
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
                                        <?php
                                            // Tanggal invoice DP tercatat saat persetujuan request.
                                            $lvTanggalValidasi = '';
                                            $lvEstimasiSelesai = '';
                                            if (!empty($r->tanggal_validasi)) {
                                                $lvRawDate = substr((string) $r->tanggal_validasi, 0, 10);
                                                $lvDate = DateTimeImmutable::createFromFormat('!Y-m-d', $lvRawDate);
                                                if ($lvDate && $lvDate->format('Y-m-d') === $lvRawDate) {
                                                    $lvTanggalValidasi = $lvDate->format('d M Y');
                                                    if ($r->status_request !== 'Ditolak' && (int) $r->estimasi_waktu > 0) {
                                                        $lvEstimasiSelesai = $lvDate->modify('+' . (int) $r->estimasi_waktu . ' days')->format('d M Y');
                                                    }
                                                }
                                            }
                                        ?>
                                        <button type="button"
                                                class="lv-view-request"
                                                data-kode="REQ-<?= (int) $r->id_request; ?>"
                                                data-kategori="<?= html_escape($r->kategori_custom); ?>"
                                                data-customer="<?= html_escape($r->nama_user); ?>"
                                                data-telepon="<?= html_escape($r->no_telepon); ?>"
                                                data-tanggal="<?= html_escape(date('d M Y', strtotime($r->tanggal_request))); ?>"
                                                data-validasi="<?= html_escape($lvTanggalValidasi); ?>"
                                                data-selesai="<?= html_escape($lvEstimasiSelesai); ?>"
                                                data-designs="<?= html_escape(json_encode($lvDesain, JSON_INVALID_UTF8_SUBSTITUTE)); ?>"
                                                data-statusdp="<?= html_escape(isset($r->status_dp) ? (string) $r->status_dp : ''); ?>"
                                                data-estimasi="<?= html_escape((string) $r->estimasi_harga); ?>"
                                                data-diskon="<?= html_escape((string) $r->diskon_custom); ?>"
                                                data-uangmuka="<?= html_escape((string) $r->uang_muka); ?>"
                                                data-status="<?= html_escape($r->status_request); ?>"
                                                data-totalrequest="<?= (int) $r->total_request_customer; ?>"
                                                data-hari="<?= (int) $r->estimasi_waktu; ?>"
                                                data-detail="<?= html_escape($r->detail_custom); ?>">
                                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            Lihat Detail Request
                                        </button>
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
                    <label for="lvDetail">Detail Request</label>
                    <textarea id="lvDetail" rows="5" readonly aria-readonly="true"
                              style="display:block;width:100%;box-sizing:border-box;background:#fff;border:1px solid #E7D9DE;border-radius:10px;padding:10px 12px;font:inherit;color:inherit;line-height:1.5;resize:vertical;white-space:pre-wrap;overflow-wrap:anywhere;min-height:90px;max-height:220px;"></textarea>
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
                    <small>Otomatis terisi 50% dari estimasi biaya.</small>
                </div>
                <div class="produk-input-group lv-offer">
                    <label>Estimasi Waktu (hari)</label>
                    <input type="number" name="estimasi_waktu" id="lv_hari" min="1" max="3650" step="1" required>
                    <small>Terhitung sejak request disetujui admin.</small>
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
    function isiDpOtomatis() {
        const estimasi = Number(harga.value);
        if (harga.value === '' || !Number.isFinite(estimasi) || estimasi <= 0) {
            dp.value = '';
            return;
        }
        // Bulatkan ke dua desimal, sesuai presisi nominal pada form.
        dp.value = (Math.round(Math.round(estimasi * 100) / 2) / 100).toFixed(2);
    }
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
            el('lvDetail').value = d.detail || '';
            harga.value = d.estimasi || '';
            diskon.value = d.diskon || '0';
            isiDpOtomatis();
            el('lv_hari').value = Number(d.hari) > 0 ? d.hari : '';
            el('lvDiscountInfo').textContent = 'Riwayat request customer: ' + d.totalrequest + ' kali. Diskon ditentukan Admin.';
            ubahStatus();
            modal.classList.add('active');
            const detail = el('lvDetail');
            detail.style.height = 'auto';
            detail.style.height = Math.min(220, Math.max(90, detail.scrollHeight + 2)) + 'px';
        });
    });
    harga.addEventListener('input', function () {
        isiDpOtomatis();
        hitung();
    });
    [diskon, dp].forEach(input => input.addEventListener('input', hitung));
    status.addEventListener('change', ubahStatus);
    el('lvCloseRequestModal').addEventListener('click', () => modal.classList.remove('active'));
    modal.addEventListener('click', event => { if (event.target === modal) modal.classList.remove('active'); });
    form.addEventListener('submit', event => {
        hitung();
        if (!form.checkValidity()) { event.preventDefault(); form.reportValidity(); }
    });
})();
</script>

<style>
.lv-design-thumb {
    position: relative;
    display: inline-flex;
    align-items: center;
    border: 0;
    background: transparent;
    padding: 0;
    cursor: zoom-in;
    border-radius: 9px;
    vertical-align: middle;
}
.lv-design-thumb .produk-img {
    display: block;
    width: 64px;
    height: 64px;
    object-fit: cover;
    border-radius: 9px;
}
.lv-design-badge {
    position: absolute;
    right: -5px;
    bottom: -4px;
    background: #a65b78;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 12px;
    border: 2px solid #fff;
    line-height: 1.4;
}
.lv-design-empty { color: #8e8085; }
#lvDesignGallery {
    box-sizing: border-box;
    width: min(720px, calc(100% - 28px));
    max-width: none;
    max-height: calc(100% - 28px);
    margin: auto;
    border: 0;
    padding: 0;
    background: #fff;
    color: #49333e;
    border-radius: 16px;
    box-shadow: 0 24px 80px rgba(40,20,30,.28);
    overflow: auto;
}
#lvDesignGallery::backdrop { background: rgba(35,22,29,.76); }
#lvDesignGallery *, #lvDesignGallery *::before, #lvDesignGallery *::after { box-sizing: border-box; }
#lvDesignGallery [hidden] { display: none !important; }
#lvDesignGallery .lv-gallery-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 18px;
}
#lvDesignGallery .lv-gallery-header h3 { margin: 0; font-size: 18px; }
#lvDesignGallery .lv-gallery-body {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 140px;
    background: #faf5f7;
    margin: 0 16px;
    border-radius: 10px;
    overflow: hidden;
    touch-action: pan-y;
}
#lvDesignGallery .lv-gallery-image {
    display: block;
    width: 100%;
    height: min(54vh, 480px);
    object-fit: contain;
}
#lvDesignGallery .lv-gallery-control {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    background: #fff;
    color: #7a4359;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 24px;
    line-height: 1;
}
#lvDesignGallery .lv-gallery-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    box-shadow: 0 2px 10px rgba(50,20,30,.18);
}
#lvDesignGallery .lv-gallery-prev { left: 8px; }
#lvDesignGallery .lv-gallery-next { right: 8px; }
#lvDesignGallery .lv-gallery-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 16px 18px;
}
#lvDesignGallery .lv-gallery-counter { font-size: 13px; color: #76606a; }
#lvDesignGallery .lv-gallery-download {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    background: #a65b78;
    color: #fff;
    padding: 10px 16px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
}
#lvDesignGallery .lv-gallery-download:hover { background: #88445f; }
#lvDesignGallery .lv-gallery-error { padding: 24px 46px; text-align: center; }
</style>

<dialog id="lvDesignGallery" aria-labelledby="lvGalleryTitle">
    <div class="lv-gallery-header">
        <h3 id="lvGalleryTitle">Desain Customer</h3>
        <button type="button" id="lvGalleryClose" class="lv-gallery-control" aria-label="Tutup galeri" autofocus>&times;</button>
    </div>
    <div class="lv-gallery-body" id="lvGalleryBody">
        <img id="lvGalleryImage" class="lv-gallery-image" alt="Desain customer">
        <p id="lvGalleryError" class="lv-gallery-error" hidden>Gambar tidak dapat ditampilkan.</p>
        <button type="button" id="lvGalleryPrev" class="lv-gallery-control lv-gallery-arrow lv-gallery-prev" aria-label="Desain sebelumnya">&#8249;</button>
        <button type="button" id="lvGalleryNext" class="lv-gallery-control lv-gallery-arrow lv-gallery-next" aria-label="Desain berikutnya">&#8250;</button>
    </div>
    <div class="lv-gallery-footer">
        <span id="lvGalleryCounter" class="lv-gallery-counter" aria-live="polite"></span>
        <a id="lvGalleryDownload" class="lv-gallery-download" download>
            <i class="fa-solid fa-download" aria-hidden="true"></i>
            Download Desain
        </a>
    </div>
</dialog>

<script>
(function () {
    var gallery = document.getElementById('lvDesignGallery');
    var image = document.getElementById('lvGalleryImage');
    var error = document.getElementById('lvGalleryError');
    var counter = document.getElementById('lvGalleryCounter');
    var download = document.getElementById('lvGalleryDownload');
    var prev = document.getElementById('lvGalleryPrev');
    var next = document.getElementById('lvGalleryNext');
    var body = document.getElementById('lvGalleryBody');
    var images = [];
    var index = 0;
    var opener = null;
    var startX = 0;
    var startY = 0;

    function render() {
        var item = images[index];
        if (!item) return;
        image.hidden = false;
        error.hidden = true;
        image.alt = 'Desain ' + (index + 1) + ' dari ' + images.length;
        image.src = item.url;
        counter.textContent = (index + 1) + ' / ' + images.length + ' desain';
        download.href = item.url;
        download.setAttribute('download', item.name);
        download.hidden = false;
        prev.hidden = next.hidden = images.length <= 1;
    }

    function move(delta) {
        if (images.length <= 1) return;
        index = (index + delta + images.length) % images.length;
        render();
    }

    // Delegasi event tetap berfungsi saat DataTables mengganti halaman tabel.
    document.addEventListener('click', function (event) {
        var button = event.target.closest('.lv-design-thumb');
        if (!button) return;
        try {
            images = JSON.parse(button.getAttribute('data-designs'));
        } catch (e) {
            return;
        }
        if (!Array.isArray(images) || !images.length) return;
        var chosen = Number(button.getAttribute('data-index') || 0);
        index = Number.isInteger(chosen) && chosen >= 0 && chosen < images.length ? chosen : 0;
        opener = button;
        render();
        if (!gallery.open) gallery.showModal();
    });

    image.addEventListener('error', function () {
        image.hidden = true;
        error.hidden = false;
        download.hidden = true;
    });

    prev.addEventListener('click', function () { move(-1); });
    next.addEventListener('click', function () { move(1); });
    document.getElementById('lvGalleryClose').addEventListener('click', function () { gallery.close(); });
    gallery.addEventListener('click', function (event) {
        if (event.target !== gallery) return;
        var rect = gallery.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right ||
            event.clientY < rect.top || event.clientY > rect.bottom) gallery.close();
    });
    gallery.addEventListener('close', function () {
        image.removeAttribute('src');
        download.removeAttribute('href');
        images = [];
        if (opener && document.contains(opener)) opener.focus();
        opener = null;
    });
    gallery.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            move(event.key === 'ArrowLeft' ? -1 : 1);
        }
    });
    body.addEventListener('touchstart', function (event) {
        startX = event.changedTouches[0].clientX;
        startY = event.changedTouches[0].clientY;
    }, {passive: true});
    body.addEventListener('touchend', function (event) {
        var dx = event.changedTouches[0].clientX - startX;
        var dy = event.changedTouches[0].clientY - startY;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) move(dx < 0 ? 1 : -1);
    }, {passive: true});
})();
</script>

<style>
.lv-request-excerpt {
    display: -webkit-box !important;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.lv-view-request {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    white-space: nowrap;
    padding: 8px 11px;
    background: #fbeaf0;
    color: #9b4f6b;
    border: 1px solid #ecd2dc;
    border-radius: 9px;
    cursor: pointer;
    font: inherit;
    font-size: 12px;
    font-weight: 600;
}
.lv-view-request:hover { background: #f5dce6; }
#lvReadRequest {
    box-sizing: border-box;
    margin: auto;
    padding: 24px;
    width: min(1120px, calc(100% - 28px));
    max-height: calc(100% - 28px);
    color: #503d40;
    background: #fff8fa;
    border: 0;
    border-radius: 16px;
    box-shadow: 0 18px 65px #41243038;
    overflow: auto;
}
/* Sembunyikan scrollbar, tetapi pertahankan fungsi scroll. */
#lvReadRequest,
#lvReadRequest .lv-read-detail {
    scrollbar-width: none;
    -ms-overflow-style: none;
}
#lvReadRequest::-webkit-scrollbar,
#lvReadRequest .lv-read-detail::-webkit-scrollbar {
    display: none;
    width: 0;
    height: 0;
}
#lvReadRequest::backdrop { background: rgba(35,22,29,.62); }
#lvReadRequest *, #lvReadRequest *::before, #lvReadRequest *::after { box-sizing: border-box; }
#lvReadRequest .lv-read-header { position: relative; text-align: left; padding: 0 40px 16px 0; }
#lvReadRequest .lv-read-header img { width: 76px; height: auto; }
#lvReadRequest .lv-read-header h2 { margin: 7px 0; font-size: 26px; font-family: 'Playfair Display', Georgia, serif; }
#lvReadRequest .lv-read-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
    gap: 18px;
    align-items: stretch;
}
#lvReadRequest .lv-read-left { display: grid; grid-template-rows: auto 1fr; gap: 18px; min-width: 0; }
#lvReadRequest .lv-read-layout > .lv-read-card { height: 100%; }
#lvReadRequest .lv-read-pdf {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid #dfbdc9;
    border-radius: 9px;
    background: #fbeaf0;
    color: #99536e;
    padding: 11px 15px;
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 18px;
    width: 100%;
}
#lvReadRequest .lv-read-pdf:disabled { opacity: .55; cursor: not-allowed; }
#lvReadRequest .lv-read-pdf-status { color: #9b3650; font-size: 12px; margin: 6px 0 0; }
#lvReadRequest .lv-read-pdf-status:empty { display: none; }
#lvReadRequest .lv-read-card {
    background: #fff;
    border: 1px solid #eedde1;
    border-radius: 16px;
    padding: 20px;
    min-width: 0;
}
#lvReadRequest .lv-read-card h3 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 20px;
    margin: 0 0 15px;
}
#lvReadRequest .lv-read-info { display: grid; gap: 0; margin: 0; }
#lvReadRequest .lv-read-info div { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; padding: 11px 0; border-bottom: 1px solid #f0e4e5; }
#lvReadRequest .lv-read-info dt { font-size: 13px; color: #765b64; }
#lvReadRequest .lv-read-info dd { margin: 0; text-align: right; font-weight: 600; font-size: 13px; overflow-wrap: anywhere; }
#lvReadRequest .lv-read-designs { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 10px; }
#lvReadRequest .lv-read-designs figure { min-width: 0; margin: 0; }
#lvReadRequest .lv-read-designs .lv-design-thumb { padding: 0; display: block; width: 100%; aspect-ratio: 1; background: #f8edf0; overflow: hidden; border-radius: 10px; }
#lvReadRequest .lv-read-designs img { display: block; height: 100%; width: 100%; object-fit: contain; }
#lvReadRequest .lv-read-designs figcaption { font-size: 12px; color: #92727e; text-align: center; margin-top: 7px; }
#lvReadRequest .lv-read-summary div { border-bottom: 1px solid #f0e4e5; padding: 8px 0; }
#lvReadRequest .lv-read-summary .lv-read-total { border: 0; background: #faf0f3; border-radius: 10px; padding: 12px; }
#lvReadRequest .lv-read-summary .lv-read-total dd { font-size: 16px; color: #7f435c; }
@media (max-width: 760px) {
    #lvReadRequest .lv-read-layout { grid-template-columns: 1fr; }
    #lvReadRequest .lv-read-left { grid-template-rows: auto auto; }
    #lvReadRequest .lv-read-layout > .lv-read-card { height: auto; }
}
#lvReadRequest .lv-read-close {
    position: absolute;
    right: 0;
    top: 0;
    border: 0;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    color: #99536e;
    background: #f9e3eb;
    cursor: pointer;
    font-size: 20px;
}
#lvReadRequest .lv-read-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    column-gap: 24px;
    row-gap: 16px;
    margin: 0;
}
#lvReadRequest .lv-read-full { grid-column: 1 / -1; }
#lvReadRequest .lv-read-label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #92727e;
    margin-bottom: 3px;
}
#lvReadRequest .lv-read-value {
    margin: 0;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.5;
}
#lvReadRequest .lv-read-section {
    padding-top: 17px;
    margin-top: 17px;
    border-top: 1px solid #eadce1;
}
#lvReadRequest .lv-read-section h3 { margin: 0 0 12px; font-size: 15px; }
#lvReadRequest .lv-read-detail {
    margin: 0;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    line-height: 1.65;
    font-size: 14px;
    max-height: 250px;
    overflow: auto;
}
#lvReadRequest .lv-read-status {
    display: inline-block;
    border-radius: 20px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 700;
    background: #f3e3e9;
    color: #865369;
}
#lvReadRequest .lv-read-status[data-status="Disetujui"] { background: #e0f7eb; color: #197b53; }
#lvReadRequest .lv-read-status[data-status="Ditolak"] { background: #fbe3e3; color: #ac3a48; }
#lvReadRequest .lv-read-dates {
    background: #f9e9ef;
    border-radius: 12px;
    padding: 14px;
    margin-top: 18px;
}
#lvReadRequest .lv-read-dates .lv-read-finish { color: #9b4f6b; font-size: 19px; }
#lvReadRequest .lv-read-summary {
    margin: 0;
    display: grid;
    gap: 8px;
    font-size: 13px;
}
#lvReadRequest .lv-read-summary div { display: flex; justify-content: space-between; gap: 10px; }
#lvReadRequest .lv-read-summary dd { margin: 0; font-weight: 600; text-align: right; }
#lvReadRequest .lv-read-summary .lv-read-total { padding-top: 9px; border-top: 1px solid #eadce1; }
#lvReadRequest .lv-read-done {
    width: 100%;
    border: 0;
    border-radius: 10px;
    background: #a65b78;
    color: white;
    padding: 11px;
    font: inherit;
    font-weight: 600;
    margin-top: 16px;
    cursor: pointer;
}
@media (max-width: 420px) {
    #lvReadRequest { padding: 16px; }
    #lvReadRequest .lv-read-grid { grid-template-columns: 1fr; }
}
</style>
<dialog id="lvReadRequest" aria-labelledby="lvReadRequestTitle">
    <div class="lv-read-header">
        <img src="<?= html_escape(base_url('assets/img/logo.png')); ?>" alt="Lavéra">
        <h2 id="lvReadRequestTitle">Detail Request Custom</h2>
        <button type="button" class="lv-read-close" id="lvReadClose" aria-label="Tutup detail" autofocus>&times;</button>
    </div>
    <div class="lv-read-layout">
        <div class="lv-read-left">
            <section class="lv-read-card">
                <h3>Informasi Pengajuan</h3>
                <dl class="lv-read-info">
                    <div><dt>Kode Request</dt><dd id="lvReadKode"></dd></div>
                    <div><dt>Tanggal Request</dt><dd id="lvReadTanggal"></dd></div>
                    <div><dt>Nama Customer</dt><dd id="lvReadCustomer"></dd></div>
                    <div><dt>No. Telepon</dt><dd id="lvReadTelepon"></dd></div>
                    <div><dt>Kategori Custom</dt><dd id="lvReadKategori"></dd></div>
                    <div><dt>Riwayat Request</dt><dd id="lvReadRiwayat"></dd></div>
                </dl>
                <div style="margin-top:18px">
                    <h3>Detail Desain</h3>
                    <p class="lv-read-detail" id="lvReadDetail"></p>
                </div>
            </section>
            <section class="lv-read-card">
                <h3>Referensi Desain</h3>
                <div class="lv-read-designs" id="lvReadDesigns"></div>
                <p id="lvReadNoDesign" hidden>Tidak ada referensi desain tersimpan.</p>
                <button type="button" id="lvReadPdf" class="lv-read-pdf" disabled>
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    <span>Download Semua Desain (PDF)</span>
                </button>
                <p id="lvReadPdfStatus" class="lv-read-pdf-status" role="status" aria-live="polite"></p>
            </section>
        </div>
        <section class="lv-read-card">
            <h3>Status &amp; Penawaran</h3>
            <span class="lv-read-status" id="lvReadStatus"></span>
            <dl class="lv-read-info" style="margin-top:8px">
                <div><dt>Tanggal Validasi</dt><dd id="lvReadValidasi"></dd></div>
                <div><dt>Estimasi Pengerjaan</dt><dd id="lvReadHari"></dd></div>
            </dl>
            <div class="lv-read-dates">
                <span class="lv-read-label">Estimasi Tanggal Selesai</span>
                <p class="lv-read-value lv-read-finish" id="lvReadSelesai"></p>
            </div>
            <dl class="lv-read-summary" style="margin-top:16px">
                <div><dt>Estimasi biaya</dt><dd id="lvReadEstimasi"></dd></div>
                <div><dt>Diskon custom</dt><dd id="lvReadDiskon"></dd></div>
                <div><dt>Nominal diskon</dt><dd id="lvReadPotongan"></dd></div>
                <div class="lv-read-total"><dt>Total harga setelah diskon</dt><dd id="lvReadTotal"></dd></div>
                <div><dt>Tagihan uang muka</dt><dd id="lvReadDp"></dd></div>
                <div><dt>Sisa pelunasan setelah DP dibayar</dt><dd id="lvReadSisa"></dd></div>
                <div><dt>Status DP</dt><dd id="lvReadStatusDp"></dd></div>
            </dl>
        </section>
    </div>
    <button type="button" class="lv-read-done" id="lvReadDone">Tutup</button>
</dialog>
<script>
(function () {
    const dialog = document.getElementById('lvReadRequest');
    let opener = null;
    // PDF sederhana: setiap referensi menjadi satu halaman A4 tanpa library eksternal.
    function imageToJpeg(url) {
        return new Promise(function (resolve, reject) {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function () {
                try {
                    const factor = Math.min(1, 2200 / Math.max(img.naturalWidth, img.naturalHeight));
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.max(1, Math.round(img.naturalWidth * factor));
                    canvas.height = Math.max(1, Math.round(img.naturalHeight * factor));
                    const ctx = canvas.getContext('2d');
                    if (!ctx) throw new Error('Canvas tidak tersedia.');
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(function (blob) {
                        if (!blob) { reject(new Error('Gambar gagal diproses.')); return; }
                        blob.arrayBuffer().then(function (buffer) {
                            resolve({width: canvas.width, height: canvas.height, bytes: new Uint8Array(buffer)});
                        }, reject);
                    }, 'image/jpeg', 0.92);
                } catch (error) { reject(error); }
            };
            img.onerror = function () { reject(new Error('Salah satu gambar desain tidak dapat dimuat.')); };
            img.src = url;
        });
    }

    function buildDesignPdf(images, requestCode) {
        if (!images.length) throw new Error('Tidak ada desain.');
        const encoder = new TextEncoder();
        const chunks = [];
        const offsets = [0];
        let length = 0;
        function append(value) {
            const bytes = typeof value === 'string' ? encoder.encode(value) : value;
            chunks.push(bytes);
            length += bytes.byteLength;
        }
        function object(id, body) {
            offsets[id] = length;
            append(id + ' 0 obj\n');
            append(body + '\nendobj\n');
        }
        function stream(id, dict, bytes) {
            offsets[id] = length;
            append(id + ' 0 obj\n<< ' + dict + ' /Length ' + bytes.byteLength + ' >>\nstream\n');
            append(bytes);
            append('\nendstream\nendobj\n');
        }
        const count = 3 + images.length * 3;
        const refs = images.map(function (_, i) { return (4 + i * 3) + ' 0 R'; });
        const safeCode = String(requestCode).replace(/[^A-Za-z0-9_-]/g, '');
        append('%PDF-1.4\n');
        append(new Uint8Array([37, 226, 227, 207, 211, 10]));
        object(1, '<< /Type /Catalog /Pages 2 0 R >>');
        object(2, '<< /Type /Pages /Kids [' + refs.join(' ') + '] /Count ' + images.length + ' >>');
        object(3, '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>');
        images.forEach(function (img, i) {
            const page = 4 + i * 3;
            const image = page + 1;
            const content = page + 2;
            const landscape = img.width > img.height;
            const w = landscape ? 842 : 595;
            const h = landscape ? 595 : 842;
            const scale = Math.min((w - 64) / img.width, (h - 115) / img.height);
            const iw = img.width * scale;
            const ih = img.height * scale;
            const x = (w - iw) / 2;
            const y = 34 + ((h - 115) - ih) / 2;
            const n = v => v.toFixed(3);
            object(page, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + w + ' ' + h + '] /Resources << /Font << /F1 3 0 R >> /XObject << /Im0 ' + image + ' 0 R >> >> /Contents ' + content + ' 0 R >>');
            stream(image, '/Type /XObject /Subtype /Image /Width ' + img.width + ' /Height ' + img.height + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode', img.bytes);
            const commands =
                '0.35 0.21 0.28 rg\nBT /F1 17 Tf 32 ' + (h - 38) + ' Td (LAVERA - Referensi Desain) Tj ET\n' +
                'BT /F1 11 Tf 32 ' + (h - 58) + ' Td (' + safeCode + ' | Desain ' + (i + 1) + ' / ' + images.length + ') Tj ET\n' +
                'q\n' + n(iw) + ' 0 0 ' + n(ih) + ' ' + n(x) + ' ' + n(y) + ' cm\n/Im0 Do\nQ\n';
            stream(content, '', encoder.encode(commands));
        });
        const xref = length;
        append('xref\n0 ' + (count + 1) + '\n0000000000 65535 f \n');
        for (let id = 1; id <= count; id++) {
            append(String(offsets[id]).padStart(10, '0') + ' 00000 n \n');
        }
        append('trailer\n<< /Size ' + (count + 1) + ' /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF\n');
        return new Blob(chunks, {type: 'application/pdf'});
    }

    const downloadAll = document.getElementById('lvReadPdf');
    const pdfStatus = document.getElementById('lvReadPdfStatus');
    let currentDesigns = [];
    let currentCode = '';
    let downloading = false;
    function updatePdfButton() {
        downloadAll.disabled = downloading || !currentDesigns.length;
        downloadAll.querySelector('span').textContent = downloading ? 'Menyiapkan PDF...' : 'Download Semua Desain (PDF)';
    }
    downloadAll.addEventListener('click', async function () {
        if (downloading || !currentDesigns.length) return;
        const designs = currentDesigns.slice();
        const code = currentCode;
        downloading = true;
        pdfStatus.textContent = '';
        updatePdfButton();
        try {
            const images = [];
            for (const design of designs) images.push(await imageToJpeg(design.url));
            const pdf = buildDesignPdf(images, code);
            const url = URL.createObjectURL(pdf);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Desain-' + code.replace(/[^A-Za-z0-9_-]/g, '') + '.pdf';
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(function () { URL.revokeObjectURL(url); }, 30000);
        } catch (error) {
            pdfStatus.textContent = 'PDF gagal dibuat. Pastikan semua gambar dapat dibuka, lalu coba lagi.';
        } finally {
            downloading = false;
            updatePdfButton();
        }
    });

    const rupiah = n => new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR'}).format(n);
    const isi = (id, value) => { document.getElementById(id).textContent = value == null || value === '' ? '—' : value; };
    document.addEventListener('click', function (event) {
        const btn = event.target.closest('.lv-view-request');
        if (!btn) return;
        const d = btn.dataset;
        const adaHarga = d.estimasi !== '' && Number.isFinite(Number(d.estimasi));
        const adaDp = d.uangmuka !== '' && Number.isFinite(Number(d.uangmuka));
        const harga = Number(d.estimasi);
        const diskon = Number(d.diskon || 0);
        const dp = Number(d.uangmuka);
        const potongan = Math.round(harga * diskon) / 100;
        const total = Math.round((harga - potongan) * 100) / 100;
        isi('lvReadKode', d.kode);
        isi('lvReadTanggal', d.tanggal);
        isi('lvReadCustomer', d.customer);
        isi('lvReadTelepon', d.telepon);
        isi('lvReadKategori', d.kategori);
        isi('lvReadDetail', d.detail);
        isi('lvReadStatus', d.status);
        document.getElementById('lvReadStatus').dataset.status = d.status;
        isi('lvReadValidasi', d.validasi);
        isi('lvReadSelesai', d.selesai);
        isi('lvReadRiwayat', d.totalrequest + ' kali');
        isi('lvReadEstimasi', adaHarga ? rupiah(harga) : '—');
        isi('lvReadDiskon', adaHarga ? diskon + '%' : '—');
        isi('lvReadDp', adaDp ? rupiah(dp) : '—');
        const statusDp = {
            belum_bayar: 'Belum dibayar',
            menunggu_verifikasi: 'Menunggu verifikasi',
            ditolak: 'Pembayaran ditolak',
            berhasil: 'DP terverifikasi'
        };
        isi('lvReadStatusDp', statusDp[d.statusdp] || '—');

        const figureList = document.getElementById('lvReadDesigns');
        figureList.textContent = '';
        let designs = [];
        try { designs = JSON.parse(d.designs || '[]'); } catch (e) {}
        if (!Array.isArray(designs)) designs = [];
        currentDesigns = designs;
        currentCode = d.kode || 'request';
        pdfStatus.textContent = '';
        updatePdfButton();
        document.getElementById('lvReadNoDesign').hidden = designs.length > 0;
        designs.forEach(function (design, i) {
            const figure = document.createElement('figure');
            const thumb = document.createElement('button');
            thumb.type = 'button';
            thumb.className = 'lv-design-thumb';
            thumb.setAttribute('data-designs', JSON.stringify(designs));
            thumb.setAttribute('data-index', String(i));
            thumb.setAttribute('aria-label', 'Lihat desain ' + (i + 1));
            const img = document.createElement('img');
            img.src = design.url;
            img.alt = 'Desain ' + (i + 1);
            const caption = document.createElement('figcaption');
            caption.textContent = 'Desain ' + (i + 1);
            thumb.appendChild(img);
            figure.appendChild(thumb);
            figure.appendChild(caption);
            figureList.appendChild(figure);
        });
        isi('lvReadHari', Number(d.hari) > 0 ? d.hari + ' hari' : '—');
        isi('lvReadPotongan', adaHarga ? rupiah(potongan) : '—');
        isi('lvReadTotal', adaHarga ? rupiah(total) : '—');
        isi('lvReadSisa', adaHarga && adaDp ? rupiah(Math.round((total - dp) * 100) / 100) : '—');
        opener = btn;
        if (!dialog.open) dialog.showModal();
    });
    document.getElementById('lvReadClose').addEventListener('click', () => dialog.close());
    document.getElementById('lvReadDone').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        if (opener && document.contains(opener)) opener.focus();
        opener = null;
    });
})();
</script>
