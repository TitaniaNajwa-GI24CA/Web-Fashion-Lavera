<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama_bulan = array(
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
);
$periode = !empty($bulan) ? $nama_bulan[(int) $bulan] : 'Semua Bulan';
$periode .= !empty($tahun) ? ' ' . $tahun : ' - Semua Tahun';
$rupiah = function ($nilai) {
    return 'Rp ' . number_format((float) $nilai, abs((float) $nilai - round((float) $nilai)) > 0.00001 ? 2 : 0, ',', '.');
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Custom - Lavéra</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #493b38;
            margin: 0;
            padding: 20px;
        }
        .kop { display: flex; align-items: center; gap: 18px; border-bottom: 2px solid #b77b90; padding-bottom: 14px; }
        .kop img { width: 65px; height: 65px; object-fit: contain; }
        .kop h1 { font-family: Georgia, serif; font-size: 25px; margin: 0 0 5px; }
        .kop p { margin: 3px 0; }
        h2 { text-align: center; font-family: Georgia, serif; font-size: 19px; margin: 22px 0 6px; }
        .periode { text-align: center; margin-bottom: 18px; }
        .ringkasan { display: flex; gap: 6px; margin-bottom: 18px; }
        .ringkasan div { flex: 1; border: 1px solid #dcc8cf; padding: 7px; min-width: 0; }
        .ringkasan strong { display: block; font-size: 13px; margin-top: 5px; overflow-wrap: anywhere; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d5c6c9; padding: 4px; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f5e6eb; text-align: left; }
        thead { display: table-header-group; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        .angka { text-align: right; white-space: normal; }
        .tengah { text-align: center; }
        .item + .item { border-top: 1px solid #e8dfe1; margin-top: 5px; padding-top: 5px; }
        .total { font-weight: bold; background: #f5e6eb; }
        .catatan { font-size: 10px; margin-top: 12px; }
        .toolbar { text-align: right; margin-bottom: 15px; }
        button { background: #96566e; color: white; border: 0; padding: 9px 16px; border-radius: 5px; cursor: pointer; }
        @media print {
            body { padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .toolbar { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="toolbar">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
    <header class="kop">
        <img src="<?= html_escape(base_url('assets/img/logo-lavera.png')) ?>" alt="Logo Lavéra">
        <div>
            <h1>Lavéra Fashion</h1>
            <p>Jl Aria Santika No 43 A, Karawaci, Kota Tangerang, Banten</p>
            <p>Telp. 081315352350</p>
        </div>
    </header>
    <h2>LAPORAN PENJUALAN CUSTOM</h2>
    <p class="periode">Periode: <?= html_escape($periode) ?></p>
    <section class="ringkasan">
        <div>Total Transaksi<strong><?= (int) $total_transaksi ?></strong></div>
        <div>Total Harga Awal<strong><?= $rupiah($total_harga_awal) ?></strong></div>
        <div>Total Diskon<strong><?= $rupiah($total_diskon) ?></strong></div>
        <div>Total Uang Muka<strong><?= $rupiah($total_dp) ?></strong></div>
        <div>Total Pelunasan<strong><?= $rupiah($total_pelunasan) ?></strong></div>
        <div>Total Penjualan<strong><?= $rupiah($total_pendapatan) ?></strong></div>
    </section>
    <?php $metode = function ($v) { return $v === 'cash' ? 'Tunai' : ($v === 'transfer' ? 'Transfer' : '-'); }; ?>
    <table>
        <thead>
            <tr>
                <th>No.</th><th>Tanggal Selesai</th><th>Kode Pesanan / Nota</th>
                <th>Customer</th><th>Kategori Custom</th><th>Harga Awal</th>
                <th>Diskon</th><th>DP</th><th>Pelunasan</th><th>Metode</th><th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr><td colspan="11" class="tengah">Tidak ada transaksi pada periode ini.</td></tr>
            <?php else: ?>
                <?php foreach ($laporan as $i => $row): ?>
                    <tr>
                        <td class="tengah"><?= $i + 1 ?></td>
                        <td><?= date('d/m/Y', strtotime($row->tanggal_selesai)) ?></td>
                        <td><?= html_escape($row->kode_pesanan) ?><br><?= html_escape($row->no_nota) ?></td>
                        <td><?= html_escape($row->nama_user ?: '-') ?></td>
                        <td><?= html_escape($row->kategori_custom ?: '-') ?></td>
                        <td class="angka"><?= $rupiah($row->estimasi_harga) ?></td>
                        <td class="angka"><?= $rupiah($row->potongan) ?><br><?= (int) $row->diskon_custom ?>%</td>
                        <td class="angka"><?= $rupiah($row->jumlah_dp) ?></td>
                        <td class="angka"><?= $rupiah($row->jumlah_pelunasan) ?></td>
                        <td>DP: <?= $metode($row->metode_dp) ?><br>PL: <?= $metode($row->metode_pelunasan) ?></td>
                        <td class="angka"><?= $rupiah($row->total_penjualan) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <tr class="total">
                <td colspan="5">TOTAL PENJUALAN</td>
                <td class="angka"><?= $rupiah($total_harga_awal) ?></td>
                <td class="angka"><?= $rupiah($total_diskon) ?></td>
                <td class="angka"><?= $rupiah($total_dp) ?></td>
                <td class="angka"><?= $rupiah($total_pelunasan) ?></td>
                <td></td>
                <td class="angka"><?= $rupiah($total_pendapatan) ?></td>
            </tr>
        </tbody>
    </table>
    <p class="catatan">Laporan mencakup pesanan custom selesai dan lunas berdasarkan tanggal penyelesaian. DP dan pelunasan merupakan bagian dari satu transaksi penjualan. PL = Pelunasan.</p>
</body>
</html>
