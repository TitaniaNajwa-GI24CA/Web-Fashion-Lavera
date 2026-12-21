<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama_bulan = array(
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
);
$periode = !empty($bulan) ? $nama_bulan[(int) $bulan] : 'Semua Bulan';
$periode .= !empty($tahun) ? ' ' . $tahun : ' - Semua Tahun';
$filename = 'Laporan_Custom_' . (!empty($tahun) ? (int) $tahun : 'Semua')
    . '_' . (!empty($bulan) ? sprintf('%02d', (int) $bulan) : 'Semua') . '.xls';

// Lindungi kolom teks dari interpretasi sebagai formula spreadsheet.
$teks = function ($nilai) {
    $nilai = (string) $nilai;
    if (preg_match('/^[\s]*[=+\-@]/u', $nilai)) {
        $nilai = "'" . $nilai;
    }
    return htmlspecialchars($nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Custom</title>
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
        <tr><td colspan="11" class="judul">Lavéra Fashion</td></tr>
        <tr><td colspan="11" class="subjudul">Jl Aria Santika No 43 A, Karawaci, Kota Tangerang, Banten | 081315352350</td></tr>
        <tr><td colspan="11" class="judul">LAPORAN PENJUALAN CUSTOM</td></tr>
        <tr><td colspan="11" class="subjudul">Periode: <?= $teks($periode) ?></td></tr>
        <tr><td colspan="11">&nbsp;</td></tr>
        <?php foreach (array('Total Transaksi' => $total_transaksi, 'Total Harga Awal (Rp)' => $total_harga_awal, 'Total Diskon (Rp)' => $total_diskon, 'Total Uang Muka (Rp)' => $total_dp, 'Total Pelunasan (Rp)' => $total_pelunasan, 'Total Penjualan (Rp)' => $total_pendapatan) as $label => $nilai): ?>
        <tr><td colspan="3"><?= $teks($label) ?></td><td class="<?= $label === 'Total Transaksi' ? 'qty' : 'angka' ?>"><?= $label === 'Total Transaksi' ? (int) $nilai : number_format((float) $nilai, 2, '.', '') ?></td><td colspan="7"></td></tr>
        <?php endforeach; ?>
        <tr><td colspan="11">&nbsp;</td></tr>
        <tr class="kepala">
            <th>No.</th><th>Tanggal Selesai</th><th>Kode Pesanan / Nota</th><th>Customer</th><th>Kategori Custom</th><th>Harga Awal (Rp)</th><th>Diskon (Rp)</th><th>DP (Rp)</th><th>Pelunasan (Rp)</th><th>Metode Pembayaran</th><th>Total Penjualan (Rp)</th>
        </tr>
        <?php $metode = function ($v) { return $v === 'cash' ? 'Tunai' : ($v === 'transfer' ? 'Transfer' : '-'); }; ?>
        <?php foreach ($laporan as $index => $row): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td class="teks"><?= $teks(date('d/m/Y H:i', strtotime($row->tanggal_selesai))) ?></td>
            <td class="teks"><?= $teks($row->kode_pesanan) ?><br style="mso-data-placement:same-cell;"><?= $teks($row->no_nota) ?></td>
            <td class="teks"><?= $teks($row->nama_user ?? '-') ?></td>
            <td class="teks"><?= $teks($row->kategori_custom ?? '-') ?></td>
            <td class="angka"><?= number_format((float) $row->estimasi_harga, 2, '.', '') ?></td>
            <td class="angka"><?= number_format((float) $row->potongan, 2, '.', '') ?></td>
            <td class="angka"><?= number_format((float) $row->jumlah_dp, 2, '.', '') ?></td>
            <td class="angka"><?= number_format((float) $row->jumlah_pelunasan, 2, '.', '') ?></td>
            <td class="teks">DP: <?= $teks($metode($row->metode_dp)) ?><br style="mso-data-placement:same-cell;">Pelunasan: <?= $teks($metode($row->metode_pelunasan)) ?></td>
            <td class="angka"><?= number_format((float) $row->total_penjualan, 2, '.', '') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($laporan)): ?>
        <tr><td colspan="11" class="subjudul">Tidak ada transaksi pada periode ini.</td></tr>
        <?php endif; ?>
        <tr class="total">
            <td colspan="5">TOTAL PENJUALAN</td>
            <?php foreach (array($total_harga_awal, $total_diskon, $total_dp, $total_pelunasan) as $nilai): ?>
            <td class="angka"><?= number_format((float) $nilai, 2, '.', '') ?></td>
            <?php endforeach; ?>
            <td></td><td class="angka"><?= number_format((float) $total_pendapatan, 2, '.', '') ?></td>
        </tr>
        <tr><td colspan="11">Hanya pesanan selesai dan lunas berdasarkan tanggal penyelesaian. DP dan pelunasan merupakan bagian dari satu transaksi penjualan.</td></tr>
    </table>
</body>
</html>
