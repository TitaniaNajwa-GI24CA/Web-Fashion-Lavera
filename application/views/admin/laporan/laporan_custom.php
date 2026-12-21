<?php
$bulan_nama = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$rupiah = static function ($nilai) { return 'Rp ' . number_format((float) $nilai, fmod((float) $nilai, 1.0) == 0.0 ? 0 : 2, ',', '.'); };
$metode = static function ($nilai) { return $nilai === 'cash' ? 'Tunai' : ($nilai === 'transfer' ? 'Transfer' : '-'); };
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
                <?php if ($tahun && ((int) $tahun < 2024 || (int) $tahun > (int) date('Y'))): ?>
                    <option value="<?= (int) $tahun; ?>" selected><?= (int) $tahun; ?></option>
                <?php endif; ?>
                <?php for ($y = (int) date('Y'); $y >= 2024; $y--): ?>
                    <option value="<?= $y; ?>" <?= (int) $tahun === $y ? 'selected' : ''; ?>><?= $y; ?></option>
                <?php endfor; ?>
            </select>
            <div class="laporan-action">
                <button type="submit" class="btn-pdf-report"><i class="fa-solid fa-filter"></i> Filter</button>
                <a class="btn-pdf-report" href="<?= html_escape(base_url('admin/laporan-custom-pdf') . '?' . $query); ?>"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                <a class="btn-excel-report" href="<?= html_escape(base_url('admin/laporan-custom-excel') . '?' . $query); ?>"><i class="fa-solid fa-file-excel"></i> Excel</a>
            </div>
        </form>
    </div>
    <p class="lv-report-note">Laporan mencakup pesanan custom yang selesai dan lunas. Filter mengikuti tanggal penyelesaian pesanan.</p>
    <div class="dashboard-cards kasir-mini-cards lv-report-summary">
        <div class="dashboard-card">
            <div class="card-icon pink"><i class="fa-solid fa-bag-shopping"></i></div>
            <div><h5>Total Transaksi</h5><h2><?= number_format($total_transaksi, 0, ',', '.'); ?></h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon cream"><i class="fa-solid fa-shirt"></i></div>
            <div><h5>Total Harga Awal</h5><h2><?= $rupiah($total_harga_awal); ?></h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon pink"><i class="fa-solid fa-tags"></i></div>
            <div><h5>Total Diskon</h5><h2><?= $rupiah($total_diskon); ?></h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon cream"><i class="fa-solid fa-wallet"></i></div>
            <div><h5>Total Uang Muka</h5><h2><?= $rupiah($total_dp); ?></h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon pink"><i class="fa-solid fa-money-bill-wave"></i></div>
            <div><h5>Total Pelunasan</h5><h2><?= $rupiah($total_pelunasan); ?></h2></div>
        </div>
        <div class="dashboard-card">
            <div class="card-icon cream"><i class="fa-solid fa-wallet"></i></div>
            <div><h5>Total Penjualan</h5><h2><?= $rupiah($total_pendapatan); ?></h2></div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="produk-table lavera-datatable">
            <thead>
                <tr>
                    <th>Tanggal Selesai</th><th>Kode Pesanan / Nota</th><th>Customer</th><th>Kategori Custom</th><th>Harga Awal</th><th>Diskon</th><th>DP</th><th>Pelunasan</th><th>Metode</th><th>Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($laporan as $l): ?>
                    <tr>
                        <td data-order="<?= html_escape($l->tanggal_selesai ?? ''); ?>">
                            <?= !empty($l->tanggal_selesai) ? date('d/m/Y H:i', strtotime($l->tanggal_selesai)) : '-'; ?>
                        </td>
                        <td><div class="produk-info"><h4><?= html_escape($l->kode_pesanan); ?></h4><small><?= html_escape($l->no_nota); ?></small></div></td>
                        <td><?= html_escape($l->nama_user ?? '-'); ?></td>
                        <td><?= html_escape($l->kategori_custom ?? '-'); ?></td>
                        <td data-order="<?= (float) $l->estimasi_harga; ?>"><?= $rupiah($l->estimasi_harga); ?></td>
                        <td data-order="<?= (float) $l->potongan; ?>"><?= $rupiah($l->potongan); ?> (<?= (int) $l->diskon_custom; ?>%)</td>
                        <td data-order="<?= (float) $l->jumlah_dp; ?>"><?= $rupiah($l->jumlah_dp); ?></td>
                        <td data-order="<?= (float) $l->jumlah_pelunasan; ?>"><?= $rupiah($l->jumlah_pelunasan); ?></td>
                        <td>DP: <?= html_escape($metode($l->metode_dp)); ?><br>Pelunasan: <?= html_escape($metode($l->metode_pelunasan)); ?></td>
                        <td class="lv-report-total" data-order="<?= (float) $l->total_penjualan; ?>"><?= $rupiah($l->total_penjualan); ?></td>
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
    <p class="lv-report-note">Satu pesanan dihitung sebagai satu penjualan. Total penjualan adalah harga setelah diskon, bukan penjumlahan harga pesanan dengan pembayaran.</p>
</div>
