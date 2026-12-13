<?php
$bulan_nama = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$query = http_build_query(array('bulan' => $bulan, 'tahun' => $tahun));
?>
<style>
    .lv-report .lv-report-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 20px 0;
    }
    .lv-report .lv-report-summary .dashboard-card { min-width: 0; }
    .lv-report .lv-report-summary h2 { overflow-wrap: anywhere; }
    .lv-report .lv-report-note { color: #806d68; font-size: 13px; margin: 12px 0; }
    .lv-report .lv-report-item + .lv-report-item { border-top: 1px solid #f0e5e5; margin-top: 8px; padding-top: 8px; }
    .lv-report .lv-report-total { white-space: nowrap; font-weight: 600; }
    .lv-report .lv-report-filter { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; width: 100%; }
    @media (max-width: 900px) {
        .lv-report .lv-report-summary { grid-template-columns: 1fr; }
    }
</style>
<div class="produk-card lv-report">
    <div class="produk-topbar">
        <form method="get" class="lv-report-filter">
            <select name="bulan" class="filter-status" aria-label="Bulan penyelesaian">
                <option value="">Semua Bulan</option>
                <?php foreach ($bulan_nama as $index => $nama): ?>
                    <option value="<?= $index + 1; ?>" <?= (int) $bulan === $index + 1 ? 'selected' : ''; ?>>
                        <?= html_escape($nama); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="tahun" class="filter-status" aria-label="Tahun penyelesaian">
                <option value="">Semua Tahun</option>
                <?php for ($y = max((int) date('Y'), (int) $tahun); $y >= min(2024, $tahun ? (int) $tahun : 2024); $y--): ?>
                    <option value="<?= $y; ?>" <?= (int) $tahun === $y ? 'selected' : ''; ?>><?= $y; ?></option>
                <?php endfor; ?>
            </select>
            <div class="laporan-action">
                <button type="submit" class="btn-pdf-report"><i class="fa-solid fa-filter"></i> Filter</button>
                <a class="btn-pdf-report" href="<?= html_escape(base_url('admin/laporan-pakaian-jadi-pdf') . '?' . $query); ?>"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                <a class="btn-excel-report" href="<?= html_escape(base_url('admin/laporan-pakaian-jadi-excel') . '?' . $query); ?>"><i class="fa-solid fa-file-excel"></i> Excel</a>
            </div>
        </form>
    </div>
    <p class="lv-report-note">Laporan mencakup pesanan pakaian jadi yang selesai dan lunas. Filter mengikuti tanggal penyelesaian pesanan.</p>
    <div class="dashboard-cards kasir-mini-cards lv-report-summary">
        <div class="dashboard-card">
            <div class="card-icon pink"><i class="fa-solid fa-bag-shopping"></i></div>
            <div><h5>Total Transaksi</h5><h2><?= number_format($total_transaksi, 0, ',', '.'); ?></h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon cream"><i class="fa-solid fa-shirt"></i></div>
            <div><h5>Produk Terjual</h5><h2><?= number_format($total_produk, 0, ',', '.'); ?> pcs</h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon pink"><i class="fa-solid fa-wallet"></i></div>
            <div><h5>Total Penjualan</h5><h2>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h2></div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="produk-table lavera-datatable">
            <thead>
                <tr>
                    <th>Tanggal Selesai</th><th>Kode</th><th>Customer</th><th>Produk</th><th>Jumlah</th><th>Metode</th><th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($laporan as $l): ?>
                    <tr>
                        <td data-order="<?= html_escape($l->tanggal_selesai ?? ''); ?>">
                            <?= !empty($l->tanggal_selesai) ? date('d/m/Y H:i', strtotime($l->tanggal_selesai)) : '-'; ?>
                        </td>
                        <td><div class="produk-info"><h4><?= html_escape($l->kode_pesanan); ?></h4><small><?= html_escape($l->kode_pembayaran); ?></small></div></td>
                        <td><?= html_escape($l->nama_user ?? '-'); ?></td>
                        <td>
                            <?php foreach ($l->items as $item): ?>
                                <div class="produk-info lv-report-item">
                                    <h4><?= html_escape($item->nama_pakaian ?: 'Produk tidak tersedia'); ?></h4>
                                    <small>Ukuran <?= html_escape($item->ukuran ?: '-'); ?> · <?= (int) $item->jumlah; ?> pcs</small>
                                </div>
                            <?php endforeach; ?>
                            <?php if (empty($l->items)): ?>—<?php endif; ?>
                        </td>
                        <td data-order="<?= (int) $l->jumlah; ?>"><?= (int) $l->jumlah; ?> pcs</td>
                        <td><?= html_escape($l->metode_pembayaran === 'cash' ? 'Tunai' : ($l->metode_pembayaran === 'transfer' ? 'Transfer' : '-')); ?></td>
                        <td class="lv-report-total" data-order="<?= (float) $l->jumlah_bayar; ?>">Rp <?= number_format($l->jumlah_bayar, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($laporan)): ?>
            <div class="admin-empty-data">
                <i class="fa-solid fa-file-lines"></i>
                <p>Belum ada pesanan selesai dan lunas pada periode ini.</p>
            </div>
        <?php endif; ?>
    </div>
    <p class="lv-report-note">Tanda strip pada tanggal selesai menunjukkan transaksi lama yang belum memiliki catatan tanggal penyelesaian.</p>
</div>
