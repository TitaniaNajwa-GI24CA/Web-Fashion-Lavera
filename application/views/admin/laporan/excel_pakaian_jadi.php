<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama_bulan = array(
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
);
$periode = !empty($bulan) ? $nama_bulan[(int) $bulan] : 'Semua Bulan';
$periode .= !empty($tahun) ? ' ' . $tahun : ' - Semua Tahun';
$filename = 'Laporan_Pakaian_Jadi_' . (!empty($tahun) ? (int) $tahun : 'Semua')
    . '_' . (!empty($bulan) ? sprintf('%02d', (int) $bulan) : 'Semua') . '.xls';

// Lindungi kolom teks dari interpretasi sebagai formula spreadsheet.
$teks = function ($nilai) {
    $nilai = (string) $nilai;
    if (preg_match('/^[\s]*[=+\-@]/u', $nilai)) {
        $nilai = "'" . $nilai;
    }
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
};

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Pakaian Jadi</title>
    <style>
        table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt; }
        th, td { border: 1px solid #d5c6c9; padding: 8px; vertical-align: top; }
        .judul { font-size: 16pt; font-weight: bold; color: #805a50; text-align: center; }
        .subjudul { text-align: center; }
        .kepala { background-color: #ead3dc; font-weight: bold; }
        .total { background-color: #f5e6eb; font-weight: bold; }
        .teks { mso-number-format: '\@'; }
        .angka { text-align: right; mso-number-format: '0.00'; }
        .qty { text-align: right; mso-number-format: '0'; }
    </style>
</head>
<body>
    <table>
        <tr><td colspan="8" class="judul">Lavéra Fashion</td></tr>
        <tr><td colspan="8" class="subjudul">Jl Aria Santika No 43 A, Karawaci, Kota Tangerang, Banten | 081315352350</td></tr>
        <tr><td colspan="8" class="judul">LAPORAN PENJUALAN PAKAIAN JADI</td></tr>
        <tr><td colspan="8" class="subjudul">Periode: <?= $teks($periode) ?></td></tr>
        <tr><td colspan="8">&nbsp;</td></tr>
        <tr><td colspan="3">Total Transaksi</td><td class="qty"><?= (int) $total_transaksi ?></td><td colspan="4"></td></tr>
        <tr><td colspan="3">Produk Terjual (pcs)</td><td class="qty"><?= (int) $total_produk ?></td><td colspan="4"></td></tr>
        <tr><td colspan="3">Total Penjualan (Rp)</td><td class="angka"><?= number_format((float) $total_pendapatan, 2, '.', '') ?></td><td colspan="4"></td></tr>
        <tr><td colspan="8">&nbsp;</td></tr>
        <tr class="kepala">
            <th>No.</th>
            <th>Tanggal Selesai</th>
            <th>Kode Pesanan</th>
            <th>Customer</th>
            <th>Rincian Produk</th>
            <th>Qty (pcs)</th>
            <th>Metode Pembayaran</th>
            <th>Total (Rp)</th>
        </tr>
        <?php foreach ($laporan as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td class="teks"><?= !empty($row->tanggal_selesai) ? $teks(date('d/m/Y H:i', strtotime($row->tanggal_selesai))) : '-' ?></td>
                <td class="teks"><?= $teks($row->kode_pesanan) ?></td>
                <td class="teks"><?= $teks($row->nama_user ?? '-') ?></td>
                <td class="teks">
                    <?php foreach ($row->items as $i => $item): ?>
                        <?php if ($i > 0): ?><br style="mso-data-placement:same-cell;"><?php endif; ?>
                        <?= $teks($item->nama_pakaian ?? 'Produk tidak tersedia') ?>
                        (<?= $teks($item->ukuran ?? '-') ?>) × <?= (int) $item->jumlah ?>
                        @ Rp<?= number_format((float) $item->harga, 0, ',', '.') ?>
                        = Rp<?= number_format((float) $item->subtotal, 0, ',', '.') ?>
                    <?php endforeach; ?>
                    <?php if (empty($row->items)): ?>-<?php endif; ?>
                </td>
                <td class="qty"><?= (int) $row->jumlah ?></td>
                <td class="teks"><?= $row->metode_pembayaran === 'cash' ? 'Tunai' : ($row->metode_pembayaran === 'transfer' ? 'Transfer' : '-') ?></td>
                <td class="angka"><?= number_format((float) $row->jumlah_bayar, 2, '.', '') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($laporan)): ?>
            <tr><td colspan="8" class="subjudul">Tidak ada transaksi pada periode ini.</td></tr>
        <?php endif; ?>
        <tr class="total">
            <td colspan="5">TOTAL PENJUALAN</td>
            <td class="qty"><?= (int) $total_produk ?></td>
            <td></td>
            <td class="angka"><?= number_format((float) $total_pendapatan, 2, '.', '') ?></td>
        </tr>
        <tr><td colspan="8">Hanya pesanan selesai dan lunas. Tanggal selesai yang belum tercatat ditampilkan sebagai tanda strip.</td></tr>
    </table>
</body>
</html>
