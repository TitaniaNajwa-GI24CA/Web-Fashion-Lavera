<div class="admin-page-header">
    <a href="#" class="btn-tambah-produk" id="openProdukModal">
        <i class="fa-solid fa-plus"></i>
        Tambah Produk
    </a>
</div>

<?php
$stok_ringkas = $ringkasan_stok;
$stok_varian = (int) $stok_ringkas['total_varian'];
$stok_cards = array(
    array('Total Produk', 'total_produk', 'fa-shirt', 'neutral', 'Jenis produk aktif'),
    array('Total Varian', 'total_varian', 'fa-layer-group', 'neutral', 'Varian ukuran aktif'),
    array('Total Stok', 'total_stok', 'fa-boxes-stacked', 'neutral', 'Unit tersedia'),
    array('Stok Aman', 'stok_aman', 'fa-circle-check', 'aman', 'Varian aktif'),
    array('Stok Menipis', 'stok_menipis', 'fa-triangle-exclamation', 'menipis', 'Varian perlu restock'),
    array('Stok Habis', 'stok_habis', 'fa-box-open', 'habis', 'Varian aktif')
);
?>
<style>
.lavera-stock-summary{margin:0 0 22px;color:#674650}.lavera-stock-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px}.lavera-stock-card,.lavera-stock-chart{background:#fff;border:1px solid #eedfe5;border-radius:14px;padding:16px;box-shadow:0 3px 12px rgba(100,60,80,.04)}.lavera-stock-card i{margin-right:7px}.lavera-stock-card strong{display:block;font-size:26px;margin:8px 0 3px}.lavera-stock-card small,.lavera-stock-chart small{color:#806b73}.lavera-stock-chart{margin-top:14px}.lavera-stock-bar{display:flex;overflow:hidden;border-radius:12px;height:12px;background:#f2e9ed;margin:12px 0}.lavera-stock-bar .aman{background:#78ad8b}.lavera-stock-bar .menipis{background:#e5bc68}.lavera-stock-bar .habis{background:#d78088}.lavera-stock-legend{display:flex;flex-wrap:wrap;gap:16px;font-size:13px}.lavera-stock-summary .aman,.lavera-stock-badge.aman{color:#326b49}.lavera-stock-summary .menipis,.lavera-stock-badge.menipis{color:#8a641c}.lavera-stock-summary .habis,.lavera-stock-badge.habis{color:#a4404b}.lavera-stock-badge{display:inline-block;border-radius:8px;padding:3px 8px;font-size:11px;font-weight:600;white-space:nowrap}.lavera-stock-badge.aman{background:#e8f3e9}.lavera-stock-badge.menipis{background:#fff3d9}.lavera-stock-badge.habis{background:#fbe6e7}.lavera-stock-badge.nonaktif{background:#eee;color:#666}.lavera-stock-count{display:block;margin-bottom:4px}
</style>
<section class="lavera-stock-summary" aria-label="Ringkasan stok produk aktif">
    <div class="lavera-stock-grid">
        <?php foreach ($stok_cards as $card): ?>
        <div class="lavera-stock-card <?= $card[3]; ?>">
            <span><i class="fa-solid <?= $card[2]; ?>" aria-hidden="true"></i><?= $card[0]; ?></span>
            <strong><?= number_format((int) $stok_ringkas[$card[1]], 0, ',', '.'); ?></strong>
            <small><?= $card[4]; ?></small>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="lavera-stock-chart">
        <strong>Kondisi Persediaan per Varian Ukuran</strong>
        <div class="lavera-stock-bar" aria-hidden="true">
            <?php foreach (array('aman','menipis','habis') as $k): ?>
                <div class="<?= $k; ?>" style="width:<?= $stok_varian > 0 ? (100 * (int) $stok_ringkas['stok_'.$k] / $stok_varian) : 0; ?>%"></div>
            <?php endforeach; ?>
        </div>
        <div class="lavera-stock-legend">
            <?php foreach (array('aman'=>'Aman','menipis'=>'Menipis','habis'=>'Habis') as $k=>$label): ?>
                <span class="<?= $k; ?>"><?= $label; ?>: <?= (int) $stok_ringkas['stok_'.$k]; ?> varian (<?= $stok_varian ? number_format(100 * $stok_ringkas['stok_'.$k] / $stok_varian, 1, ',', '.') : '0'; ?>%)</span>
            <?php endforeach; ?>
        </div>
        <small>Stok menipis: 1–<?= (int) $stok_ringkas['batas_stok']; ?> unit. Stok habis: 0 unit. Varian nonaktif: <?= (int) $stok_ringkas['total_nonaktif']; ?> (tidak termasuk ringkasan).</small>
    </div>
</section>

<div class="produk-card">
    <div class="produk-topbar">
        <div class="search-product">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchProdukStok" placeholder="Cari nama produk, model, bahan...">
        </div>

        <select class="filter-status" id="filterStatusProdukStok">
            <option value="">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>
        <select class="filter-status" id="filterKondisiStok" aria-label="Kondisi stok">
            <option value="">Semua Kondisi Stok</option>
            <option value="aman">Stok Aman</option>
            <option value="menipis">Stok Menipis</option>
            <option value="habis">Stok Habis</option>
        </select>
    </div>

    <div class="table-responsive">
        <table id="tabelMonitoringStok" class="produk-table lavera-datatable">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th>Stok</th>
                     <th>Diskon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($produk as $p): ?>
                <tr class="produk-row" data-stok-kondisi="<?= html_escape($p->status_produk === 'Aktif' ? $p->status_stok : 'nonaktif'); ?>" data-status="<?= $p->status_produk; ?>" data-nama="<?= strtolower($p->nama_pakaian); ?>">
                    <td>
                        <img
                            src="<?= base_url('assets/img/produk/' . $p->foto_1); ?>"
                            class="produk-img">
                    </td>

                    <td>
                        <div class="produk-info">
                            <h4><?= $p->nama_pakaian; ?></h4>
                            <span>
                                Model:
                                <?= $p->detail_model; ?>
                            </span>
                            <small>
                                Bahan:
                                <?= $p->detail_bahan; ?>
                            </small>
                        </div>
                    </td>

                    <td>
                        <?= $p->ukuran; ?>
                    </td>

                    <td>
                        Rp <?= number_format($p->harga,0,',','.'); ?>
                    </td>

                    <td>
                        <span class="lavera-stock-count"><?= (int) $p->stok; ?> unit</span>
                        <?php $kondisi = $p->status_produk === 'Aktif' ? $p->status_stok : 'nonaktif'; ?>
                        <span class="lavera-stock-badge <?= html_escape($kondisi); ?>"><?= html_escape(ucfirst($kondisi)); ?></span>
                    </td>

                    <td>
                        <?= $p->diskon_produk; ?>%
                    </td>

                    <td>
                        <span class="status-badge <?= strtolower($p->status_produk); ?>">
                            <?= $p->status_produk; ?>
                        </span>
                    </td>

                    <td>
                            <a href="#"
                                class="edit-btn open-edit-produk-modal"
                                data-id="<?= $p->id_pakaian_jadi; ?>"
                                data-nama="<?= htmlspecialchars($p->nama_pakaian, ENT_QUOTES); ?>"
                                data-ukuran="<?= $p->ukuran; ?>"
                                data-harga="<?= $p->harga; ?>"
                                data-stok="<?= $p->stok; ?>"
                                data-diskon="<?= $p->diskon_produk; ?>"
                                data-status="<?= $p->status_produk; ?>"
                                data-model="<?= htmlspecialchars($p->detail_model, ENT_QUOTES); ?>"
                                data-bahan="<?= htmlspecialchars($p->detail_bahan, ENT_QUOTES); ?>"
                                data-foto1="<?= $p->foto_1; ?>"
                                data-foto2="<?= $p->foto_2; ?>"
                                data-foto3="<?= $p->foto_3; ?>"
                                data-foto4="<?= $p->foto_4; ?>">
                                    <i class="fa-solid fa-pen"></i>
                            </a>
                            <a href="#"
                                class="delete-btn open-delete-modal"
                                data-url="<?= base_url('admin/hapus-produk-pakaian-jadi/' . $p->id_pakaian_jadi); ?>">
                                    <i class="fa-solid fa-trash"></i>
                            </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="produk-modal" id="produkModal">
    <div class="produk-modal-box">
        <button class="close-produk-modal" id="closeProdukModal">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" 
                alt="Lavera Logo"
                class="produk-modal-logo">
            <h2>Tambah Produk</h2>
            <p>Tambahkan koleksi pakaian jadi terbaru Lavéra.</p>
        </div>

        <form action="<?= base_url('admin/simpan-produk-pakaian-jadi'); ?>" 
              method="post"
              enctype="multipart/form-data">
            <div class="produk-modal-grid">
                <div class="produk-input-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_pakaian" required>
                </div>

                <div class="produk-input-group">
                    <label>Ukuran</label>
                    <select name="ukuran" required>
                        <option value="">Pilih Ukuran</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                    </select>
                </div>

                <div class="produk-input-group">
                    <label>Harga</label>
                    <input type="number" name="harga" required>
                </div>

                <div class="produk-input-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>

                <div class="produk-input-group">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon_produk" value="0">
                </div>

                <div class="produk-input-group">
                    <label>Status Produk</label>
                    <select name="status_produk">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Detail Model</label>
                    <textarea name="detail_model" required></textarea>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Detail Bahan</label>
                    <textarea name="detail_bahan" required></textarea>
                </div>

                <div class="produk-input-group">
                    <label>Foto 1</label>
                    <input type="file" name="foto_1" required>
                </div>

                <div class="produk-input-group">
                    <label>Foto 2</label>
                    <input type="file" name="foto_2">
                </div>

                <div class="produk-input-group">
                    <label>Foto 3</label>
                    <input type="file" name="foto_3">
                </div>

                <div class="produk-input-group">
                    <label>Foto 4</label>
                    <input type="file" name="foto_4">
                </div>

            </div>

            <button type="submit" class="produk-submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Produk
            </button>
        </form>
    </div>
    </div>

    <div class="produk-modal" id="editProdukModal">
    <div class="produk-modal-box">
        <button class="close-produk-modal" id="closeEditProdukModal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" 
                 alt="Lavera Logo"
                 class="produk-modal-logo">

            <h2>Edit Produk</h2>
            <p>Perbarui data produk pakaian jadi Lavéra.</p>
        </div>

        <form action="<?= base_url('admin/update-produk-pakaian-jadi'); ?>" 
              method="post"
              enctype="multipart/form-data">

            <input type="hidden" name="id_pakaian_jadi" id="edit_id_pakaian_jadi">

            <div class="produk-modal-grid">

                <div class="produk-input-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_pakaian" id="edit_nama_pakaian" required>
                </div>

                <div class="produk-input-group">
                    <label>Ukuran</label>
                    <select name="ukuran" id="edit_ukuran" required>
                        <option value="">Pilih Ukuran</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                    </select>
                </div>

                <div class="produk-input-group">
                    <label>Harga</label>
                    <input type="number" name="harga" id="edit_harga" required>
                </div>

                <div class="produk-input-group">
                    <label>Stok</label>
                    <input type="number" name="stok" id="edit_stok" required>
                </div>

                <div class="produk-input-group">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon_produk" id="edit_diskon_produk" value="0">
                </div>

                <div class="produk-input-group">
                    <label>Status Produk</label>
                    <select name="status_produk" id="edit_status_produk">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Detail Model</label>
                    <textarea name="detail_model" id="edit_detail_model" required></textarea>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Detail Bahan</label>
                    <textarea name="detail_bahan" id="edit_detail_bahan" required></textarea>
                </div>

                <div class="produk-input-group">
                    <label>Foto 1 Baru</label>
                    <input type="file" name="foto_1" accept="image/*">
                    <small class="old-file-text" id="old_foto_1"></small>
                </div>

                <div class="produk-input-group">
                    <label>Foto 2 Baru</label>
                    <input type="file" name="foto_2" accept="image/*">
                    <small class="old-file-text" id="old_foto_2"></small>
                </div>

                <div class="produk-input-group">
                    <label>Foto 3 Baru</label>
                    <input type="file" name="foto_3" accept="image/*">
                    <small class="old-file-text" id="old_foto_3"></small>
                </div>

                <div class="produk-input-group">
                    <label>Foto 4 Baru</label>
                    <input type="file" name="foto_4" accept="image/*">
                    <small class="old-file-text" id="old_foto_4"></small>
                </div>

            </div>

            <button type="submit" class="produk-submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Update Produk
            </button>
        </form>
    </div>
</div>

<div class="delete-modal" id="deleteModal">
    <div class="delete-box">

        <div class="delete-icon">
            <i class="fa-solid fa-trash"></i>
        </div>
        <h3>Hapus Data?</h3>
        <p>
            Data yang sudah dihapus tidak dapat dikembalikan.
            Apakah kamu yakin ingin menghapus data ini?
        </p>
        <div class="delete-buttons">
            <button type="button" class="cancel-delete" id="closeDeleteModal">
                Batal
            </button>
            <a href="#" class="confirm-delete" id="confirmDeleteBtn">
                Ya, Hapus
            </a>
        </div>
    </div>
</div>
</div>


<script>
window.addEventListener('load', function () {
    const table = document.getElementById('tabelMonitoringStok');
    const search = document.getElementById('searchProdukStok');
    const status = document.getElementById('filterStatusProdukStok');
    const kondisi = document.getElementById('filterKondisiStok');
    if (!table || !search || !status || !kondisi) return;
    const matches = function (row) {
        return row && row.textContent.toLowerCase().includes(search.value.trim().toLowerCase()) &&
            (!status.value || row.dataset.status === status.value) &&
            (!kondisi.value || row.dataset.stokKondisi === kondisi.value);
    };
    const $ = window.jQuery;
    let dt = null;
    if ($ && $.fn.dataTable) {
        // Gunakan instance khusus halaman ini agar filter berlaku pada semua halaman.
        if ($.fn.dataTable.isDataTable(table)) $(table).DataTable().destroy();
        $.fn.dataTable.ext.search.push(function (settings, data, index) {
            if (settings.nTable !== table) return true;
            return matches(settings.aoData[index].nTr);
        });
        dt = $(table).DataTable({
            pageLength: 5, lengthChange: false, ordering: false, searching: true,
            dom: 'tip',
            language: {info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoFiltered: '(difilter dari _MAX_ data)', infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada produk',
                paginate: {previous: '‹', next: '›'}}
        });
    }
    function applyFilters() {
        if (dt) dt.draw();
        else table.querySelectorAll('tbody tr.produk-row').forEach(function (row) {
            row.style.display = matches(row) ? '' : 'none';
        });
    }
    search.addEventListener('input', applyFilters);
    status.addEventListener('change', applyFilters);
    kondisi.addEventListener('change', applyFilters);
    applyFilters();
});
</script>
