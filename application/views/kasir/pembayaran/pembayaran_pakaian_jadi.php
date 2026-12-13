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

<?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('error')); ?></div>
<?php endif; ?>

<div class="admin-page-header">
    <a href="#" class="btn-tambah-produk" id="openCashPaymentModal">
        <i class="fa-solid fa-plus"></i>
        Catat Pembayaran Tunai
    </a>
</div>

<div class="produk-card">

    <div class="produk-topbar">
        <div class="search-product">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari pembayaran...">
        </div>

        <select class="filter-status">
            <option value="">Semua Status</option>
            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
            <option value="berhasil">Berhasil</option>
            <option value="ditolak">Ditolak</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="produk-table lavera-datatable" id="rtwPaymentTable">
            <thead>
                <tr>
                    <th>Bukti</th>
                    <th>Pembayaran</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>Metode</th>
                    <th>Jumlah Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($pembayaran as $p): ?>
                    <tr id="payment-<?= (int) $p->id_pembayaran; ?>" data-payment-id="<?= (int) $p->id_pembayaran; ?>">
                        <td>
                            <?php if(!empty($p->bukti_pembayaran)): ?>
                                <a href="<?= html_escape(base_url('assets/img/pembayaran/'.rawurlencode(basename($p->bukti_pembayaran)))); ?>" target="_blank" rel="noopener noreferrer">
                                    <img src="<?= html_escape(base_url('assets/img/pembayaran/'.rawurlencode(basename($p->bukti_pembayaran)))); ?>" class="payment-proof-img">
                                </a>
                            <?php else: ?>
                                <div class="payment-proof-empty">
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td>
                            <div class="produk-info">
                                <h4><?= html_escape($p->kode_pembayaran); ?></h4>
                                <span><?= html_escape($p->kode_pesanan); ?></span>
                                <small><?= !empty($p->tanggal_pembayaran) ? date('d M Y H:i', strtotime($p->tanggal_pembayaran)) : 'Belum diterima'; ?></small>
                            </div>
                        </td>

                        <td>
                            <div class="produk-info">
                                <h4><?= html_escape($p->nama_user); ?></h4>
                                <small><?= html_escape($p->no_telepon); ?></small>
                            </div>
                        </td>

                        <td>
                            <div class="produk-info">
                                <?php foreach($p->items as $item): ?>
                                    <h4><?= html_escape($item->nama_pakaian ?? 'Produk'); ?></h4>
                                    <span>Ukuran: <?= html_escape($item->ukuran ?? '-'); ?></span>
                                    <small>Jumlah: <?= (int) $item->jumlah; ?> pcs</small>
                                <?php endforeach; ?>
                            </div>
                        </td>

                        <td><?= $p->metode_pembayaran === 'cash' ? 'Tunai' : 'Transfer'; ?></td>

                        <td>
                            Rp <?= number_format($p->jumlah_bayar,0,',','.'); ?>
                        </td>

                        <td>
                            <span class="payment-status <?= strtolower($p->status_pembayaran); ?>">
                                <?= $p->status_pembayaran === 'menunggu_verifikasi' && $p->metode_pembayaran === 'cash' ? 'Menunggu Pembayaran Tunai' : html_escape(ucwords(str_replace('_',' ', $p->status_pembayaran))); ?>
                            </span>
                        </td>

                        <td>
                            <div class="produk-action">
                                <a href="<?= site_url('kasir/pembayaran_pakaian_jadi/lihat_invoice/'.(int) $p->id_pembayaran); ?>"
                                   class="print-btn" title="Lihat Invoice" aria-label="Lihat Invoice"
                                   target="_blank" rel="noopener noreferrer">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </a>


                                <?php if($p->status_pembayaran === 'menunggu_verifikasi' && $p->metode_pembayaran === 'cash'): ?>
                                    <a href="#" class="edit-btn rtw-cash-action" data-order="<?= (int) $p->id_pesanan; ?>" title="Catat penerimaan tunai"><i class="fa-solid fa-money-bill-wave"></i></a>
                                <?php elseif($p->status_pembayaran === 'menunggu_verifikasi' && $p->metode_pembayaran === 'transfer'): ?>
                                <a href="#"
                                   class="edit-btn open-payment-status-modal"
                                   data-id="<?= (int) $p->id_pembayaran; ?>"
                                   data-kode="<?= html_escape($p->kode_pembayaran); ?>"
                                   data-status="<?= html_escape($p->status_pembayaran); ?>">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <?php endif; ?>

                                <?php if($p->status_pembayaran == 'berhasil'): ?>
                                    <a href="<?= base_url('kasir/cetak-kwitansi-pakaian-jadi/'.$p->id_pembayaran); ?>"
                                    target="_blank" rel="noopener noreferrer"
                                    class="print-btn">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>

</div>

<!-- MODAL TAMBAH CASH -->
<div class="produk-modal" id="cashPaymentModal">
    <div class="produk-modal-box">

        <button class="close-produk-modal" id="closeCashPaymentModal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo">
            <h2>Catat Pembayaran Tunai</h2>
            <p>Catat penerimaan uang untuk tagihan tunai yang sudah diajukan customer.</p>
        </div>

        <form action="<?= base_url('kasir/simpan-pembayaran-cash'); ?>" method="post">
            <?php if($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <?php endif; ?>

            <div class="produk-modal-grid">

                <div class="produk-input-group produk-full">
                    <label>Pesanan Cash</label>
                    <select name="id_pesanan" required>
                        <option value="">Pilih Pesanan</option>
                        <?php foreach($pesanan_cash as $pc): ?>
                            <option value="<?= (int) $pc->id_pesanan; ?>" data-total="<?= html_escape($pc->jumlah_bayar); ?>">
                                <?= html_escape($pc->kode_pesanan); ?> - <?= html_escape($pc->nama_user); ?> - Rp <?= number_format($pc->total_bayar,0,',','.'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Jumlah Bayar</label>
                    <input type="number" name="jumlah_bayar" min="0" step="0.01" readonly required>
                </div>

            </div>

            <button type="submit" class="produk-submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Konfirmasi Uang Diterima
            </button>

        </form>

    </div>
</div>

<!-- MODAL EDIT STATUS -->
<div class="produk-modal" id="paymentStatusModal">
    <div class="produk-modal-box">

        <button class="close-produk-modal" id="closePaymentStatusModal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="produk-modal-header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo">
            <h2>Verifikasi Pembayaran</h2>
            <p>Verifikasi atau tolak pembayaran customer.</p>
        </div>

        <form action="<?= base_url('kasir/update-status-pembayaran'); ?>" method="post">
            <?php if($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <?php endif; ?>

            <input type="hidden" name="id_pembayaran" id="edit_id_pembayaran">

            <div class="produk-modal-grid">

                <div class="produk-input-group produk-full">
                    <label>Kode Pembayaran</label>
                    <input type="text" id="edit_kode_pembayaran" readonly>
                </div>

                <div class="produk-input-group produk-full">
                    <label>Status Pembayaran</label>
                    <select name="status_pembayaran" id="edit_status_pembayaran" required>
                        <option value="menunggu_verifikasi" disabled>Pilih hasil verifikasi</option>
                        <option value="berhasil">Berhasil</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="produk-submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Hasil Verifikasi
            </button>

        </form>

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('cashPaymentModal');
    const order = modal.querySelector('[name="id_pesanan"]');
    const amount = modal.querySelector('[name="jumlah_bayar"]');
    function fillAmount() {
        amount.value = order.options[order.selectedIndex].dataset.total || '';
    }
    order.addEventListener('change', fillAmount);
    const table = document.getElementById('rtwPaymentTable');
    table.addEventListener('click', function(e) {
        const button = e.target.closest('.rtw-cash-action');
        if (!button) return;
        e.preventDefault();
        order.value = button.dataset.order;
        fillAmount();
        if (order.value) modal.classList.add('active');
    });
    modal.querySelector('form').addEventListener('submit', function(e) {
        if (!order.value || !amount.value || !window.confirm('Pastikan uang tunai sudah diterima sesuai tagihan. Lanjutkan?')) e.preventDefault();
    });
    // Gunakan DataTables asli, dengan pencarian dan filter pada seluruh halaman.
    if (!window.jQuery) return;
    jQuery(function($) {
        if (!$.fn.DataTable) return;
        const $table = $(table);
        if ($.fn.DataTable.isDataTable(table)) $table.DataTable().destroy();
        const dt = $table.DataTable({pageLength:5,lengthChange:false,ordering:false,searching:true,dom:'tip',language:{info:'Menampilkan _START_–_END_ dari _TOTAL_ data',infoEmpty:'Tidak ada data',zeroRecords:'Data tidak ditemukan',paginate:{previous:'‹',next:'›'}}});
        const search = document.querySelector('.produk-card .search-product input');
        const filter = document.querySelector('.produk-card .filter-status');
        search.addEventListener('input', function(){dt.search(this.value).draw();});
        filter.addEventListener('change', function(){
            const labels = {menunggu_verifikasi:'Menunggu',berhasil:'Berhasil',ditolak:'Ditolak'};
            dt.column(6).search(labels[this.value] || '').draw();
        });
        const target = new URLSearchParams(window.location.search).get('id_pembayaran');
        if (target && /^\d+$/.test(target)) {
            const nodes = dt.rows().nodes().toArray();
            const index = nodes.findIndex(row => row.dataset.paymentId === target);
            if (index >= 0) {
                dt.page(Math.floor(index / dt.page.len())).draw('page');
                nodes[index].style.outline = '2px solid #d96f94';
                nodes[index].scrollIntoView({block:'center'});
            }
        }
    });
});
</script>
