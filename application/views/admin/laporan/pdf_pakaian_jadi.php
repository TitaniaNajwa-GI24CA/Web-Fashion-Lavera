<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama_bulan = array(
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
);
$periode = !empty($bulan) ? $nama_bulan[(int) $bulan] : 'Semua Bulan';
$periode .= !empty($tahun) ? ' ' . $tahun : ' - Semua Tahun';
$rupiah = function ($nilai) {
    return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Pakaian Jadi - Lavéra</title>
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
        .ringkasan { display: flex; gap: 12px; margin-bottom: 18px; }
        .ringkasan div { flex: 1; border: 1px solid #dcc8cf; padding: 10px; }
        .ringkasan strong { display: block; font-size: 16px; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d5c6c9; padding: 7px; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f5e6eb; text-align: left; }
        thead { display: table-header-group; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        .angka { text-align: right; white-space: nowrap; }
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
    <h2>LAPORAN PENJUALAN PAKAIAN JADI</h2>
    <p class="periode">Periode: <?= html_escape($periode) ?></p>
    <section class="ringkasan">
        <div>Total Transaksi<strong><?= (int) $total_transaksi ?></strong></div>
        <div>Produk Terjual<strong><?= (int) $total_produk ?> pcs</strong></div>
        <div>Total Penjualan<strong><?= $rupiah($total_pendapatan) ?></strong></div>
    </section>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal Selesai</th>
                <th>Kode Pesanan</th>
                <th>Customer</th>
                <th>Rincian Produk</th>
                <th>Qty</th>
                <th>Metode</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr><td colspan="8" class="tengah">Tidak ada transaksi pada periode ini.</td></tr>
            <?php else: ?>
                <?php foreach ($laporan as $i => $row): ?>
                    <tr>
                        <td class="tengah"><?= $i + 1 ?></td>
                        <td><?= !empty($row->tanggal_selesai) ? date('d/m/Y', strtotime($row->tanggal_selesai)) : '-' ?></td>
                        <td><?= html_escape($row->kode_pesanan) ?></td>
                        <td><?= html_escape($row->nama_user ?: '-') ?></td>
                        <td>
                            <?php foreach ($row->items as $item): ?>
                                <div class="item">
                                    <?= html_escape($item->nama_pakaian ?: 'Produk tidak tersedia') ?><br>
                                    Ukuran <?= html_escape($item->ukuran ?: '-') ?> · <?= (int) $item->jumlah ?> pcs × <?= $rupiah($item->harga) ?><br>
                                    Subtotal: <?= $rupiah($item->subtotal) ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if (empty($row->items)): ?>- <?php endif; ?>
                        </td>
                        <td class="angka"><?= (int) $row->jumlah ?></td>
                        <td><?= $row->metode_pembayaran === 'cash' ? 'Tunai' : ($row->metode_pembayaran === 'transfer' ? 'Transfer' : '-') ?></td>
                        <td class="angka"><?= $rupiah($row->jumlah_bayar) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <tr class="total">
                <td colspan="5">TOTAL PENJUALAN</td>
                <td class="angka"><?= (int) $total_produk ?></td>
                <td></td>
                <td class="angka"><?= $rupiah($total_pendapatan) ?></td>
            </tr>
        </tbody>
    </table>
    <p class="catatan">Laporan mencakup pesanan pakaian jadi yang selesai dan lunas. Tanda (-) pada tanggal selesai menunjukkan tanggal transaksi lama belum tercatat.</p>
</body>
</html>
