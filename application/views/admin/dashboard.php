<?php if($this->session->flashdata('success')): ?>
<div class="lavera-alert-modal" id="laveraAlertModal">
    <div class="success-box">
        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <h3>Berhasil!</h3>
        <p><?= $this->session->flashdata('success'); ?></p>
    </div>
</div>
<?php endif; ?>

<style>
    .lv-dashboard {
        --lv-ink: #51383a;
        --lv-muted: #95777b;
        --lv-rose: #b96d89;
        --lv-line: #f1dfe5;
        color: var(--lv-ink);
    }
    .lv-dashboard .dashboard-cards {
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 22px;
        margin-bottom: 24px;
    }
    .lv-dashboard .dashboard-card {
        position: relative;
        min-width: 0;
        min-height: 122px;
        padding: 22px;
        gap: 18px;
        border: 1px solid var(--lv-line);
        border-radius: 24px;
        background: linear-gradient(135deg,#fff 0%,#fff7fa 100%);
        box-shadow: 0 8px 24px rgba(171,105,125,.07);
    }
    .lv-dashboard .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(171,105,125,.12);
    }
    .lv-dashboard .dashboard-card > div:last-child { min-width: 0; }
    .lv-dashboard .card-icon {
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        border-radius: 20px;
        font-size: 24px;
    }
    .lv-dashboard .dashboard-card h5 {
        color: var(--lv-muted);
        font-weight: 500;
        font-size: 14px;
        margin-bottom: 7px;
    }
    .lv-dashboard .dashboard-card h2 {
        color: var(--lv-ink);
        font-size: clamp(22px,2vw,30px);
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }
    .lv-dashboard .dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0,1.95fr) minmax(270px,1fr);
        align-items: stretch;
        gap: 22px;
        height: clamp(490px,63vh,780px);
    }
    .lv-dashboard .dashboard-chart-card,
    .lv-dashboard .dashboard-notification {
        min-width: 0;
        min-height: 0;
        display: flex;
        flex-direction: column;
        padding: 26px;
        border: 1px solid var(--lv-line);
        border-radius: 26px;
        background: linear-gradient(150deg,#fff 0%,#fff9fa 100%);
        box-shadow: 0 10px 32px rgba(171,105,125,.10);
    }
    .lv-dashboard .table-header {
        flex: 0 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
    }
    .lv-dashboard .table-header h3 {
        font-size: 23px;
        font-weight: 600;
        color: var(--lv-ink);
        letter-spacing: -.35px;
        line-height: 1.35;
        margin: 0 0 3px;
    }
    .lv-dashboard .table-header p {
        font-size: 13px;
        line-height: 1.5;
        color: var(--lv-muted);
    }
    .lv-dashboard .lv-chart-area {
        position: relative;
        flex: 1 1 0;
        min-width: 0;
        min-height: 0;
    }
    .lv-dashboard .lv-chart-area canvas { display: block; }
    .lv-dashboard .lv-chart-empty {
        display: grid;
        place-content: center;
        height: 100%;
        padding: 20px;
        text-align: center;
        color: var(--lv-muted);
        gap: 10px;
    }
    .lv-dashboard .lv-chart-empty i { font-size: 30px; color: var(--lv-rose); }
    .lv-dashboard .lv-notif-count {
        flex-shrink: 0;
        padding: 6px 11px;
        border-radius: 99px;
        background: #fbe7ee;
        color: #a65773;
        font-size: 12px;
        font-weight: 600;
    }
    .lv-dashboard .lv-notif-list {
        flex: 1 1 0;
        min-height: 0;
        max-height: none;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 2px;
    }
    .lv-dashboard .lv-notif-list::-webkit-scrollbar { display: none; }
    .lv-dashboard .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 9px;
        padding: 14px 11px;
        border-radius: 15px;
        border: 1px solid transparent;
        color: inherit;
        text-decoration: none;
        transition: background .2s, border-color .2s;
    }
    .lv-dashboard .notif-item:hover {
        transform: none;
        background: #fff0f5;
        border-color: #f2dce5;
    }
    .lv-dashboard .lv-notif-unread {
        background: #fcebf1;
        border-color: #f3dce5;
    }
    .lv-dashboard .lv-notif-unread h4 { font-weight: 600; }
    .lv-dashboard .lv-notif-read h4 { font-weight: 500; }
    .lv-dashboard .notif-icon {
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        color: #b96d89;
        background: #f9e8ef;
    }
    .lv-dashboard .lv-notif-read .notif-icon { opacity: .68; }
    .lv-dashboard .lv-notif-content { min-width: 0; flex: 1; overflow-wrap: anywhere; }
    .lv-dashboard .notif-item h4 {
        font-size: 14px;
        line-height: 1.4;
        color: var(--lv-ink);
        margin-bottom: 5px;
    }
    .lv-dashboard .notif-item p { color: #8d7176; font-size: 13px; line-height: 1.6; }
    .lv-dashboard .lv-notif-status { display: inline-block; font-size: 11px; color: #a28289; margin-top: 5px; }
    .lv-dashboard .lv-notif-dot { display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: #bd6b88; margin-left: 5px; vertical-align: middle; }
    .lv-dashboard .lv-notif-link:focus-visible, .lv-dashboard .lv-notif-list:focus-visible { outline: 2px solid #b66e85; outline-offset: 1px; }
    @media (max-width: 1100px) {
        .lv-dashboard .dashboard-grid { grid-template-columns: minmax(0,1fr); height: auto !important; }
        .lv-dashboard .dashboard-chart-card { min-height: 470px; }
        .lv-dashboard .lv-chart-area { min-height: 345px; }
        .lv-dashboard .dashboard-notification { height: 430px; }
    }
    @media (max-width: 768px) {
        .lv-dashboard .dashboard-cards { grid-template-columns: minmax(0,1fr); gap: 13px; }
        .lv-dashboard .dashboard-card { min-height: 96px; padding: 17px; }
        .lv-dashboard .dashboard-chart-card, .lv-dashboard .dashboard-notification { padding: 18px; border-radius: 20px; }
        .lv-dashboard .dashboard-chart-card { min-height: 390px; }
        .lv-dashboard .lv-chart-area { min-height: 290px; }
        .lv-dashboard .table-header h3 { font-size: 20px; }
    }
</style>

<section class="lv-dashboard">
<div class="dashboard-cards">
        <div class="dashboard-card">
            <div class="card-icon pink">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>

            <div>
                <h5>Total Pesanan</h5>
                <h2><?= $total_pesanan; ?></h2>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon peach">
                <i class="fa-solid fa-scissors"></i>
            </div>

            <div>
                <h5>Request Custom</h5>
                <h2><?= $request_custom; ?></h2>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon cream">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div>
                <h5>Pendapatan</h5>
                <h2>
                    Rp <?= number_format($pendapatan,0,',','.'); ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <?php
            $labels = [];
            $values = [];

            foreach($grafik_penjualan as $g){
                $labels[] = date('d M', strtotime($g->tanggal));
                $values[] = (int) $g->total;
            }
        ?>
        <div class="dashboard-chart-card">
            <div class="table-header">
                <div>
                    <h3>Grafik Penjualan</h3>
                    <p>Ringkasan transaksi penjualan Lavéra</p>
                </div>
            </div>
            <div class="lv-chart-area">
                <?php if (!empty($labels)): ?>
                    <canvas id="lvSalesChart" role="img" aria-label="Grafik penjualan berdasarkan tanggal transaksi"></canvas>
                    <p class="lv-chart-error" hidden>Grafik belum dapat dimuat. Silakan muat ulang halaman.</p>
                <?php else: ?>
                    <div class="lv-chart-empty">
                        <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                        <span>Belum ada data penjualan.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <div class="dashboard-notification">

        <div class="table-header">
            <h3>Notifikasi</h3>

            <?php if (!empty($jumlah_notifikasi_baru)): ?>
                <span class="lv-notif-count">
                    <?= (int) $jumlah_notifikasi_baru; ?> baru
                </span>
            <?php endif; ?>
        </div>

        <div class="lv-notif-list" role="region" aria-label="Daftar notifikasi Admin" tabindex="0">
            <?php if(!empty($notifikasi)): ?>
                <?php foreach($notifikasi as $n): ?>

                    <?php $belum_dibaca = $n->status_baca === 'belum_dibaca'; ?>

                    <a
                        class="notif-item lv-notif-link <?= $belum_dibaca ? 'lv-notif-unread' : 'lv-notif-read'; ?>"
                        href="<?= html_escape(site_url('admin/dashboard/baca_notifikasi/' . (int) $n->id_notifikasi)); ?>"
                    >
                        <div class="notif-icon">
                            <i class="fa-regular fa-bell"></i>
                        </div>

                        <div class="lv-notif-content">
                            <h4>
                                <?= html_escape($n->judul_notifikasi); ?>

                                <?php if ($belum_dibaca): ?>
                                    <span class="lv-notif-dot" aria-hidden="true"></span>
                                <?php endif; ?>
                            </h4>

                            <p><?= html_escape($n->pesan_notifikasi); ?></p>

                            <span class="lv-notif-status">
                                <?= $belum_dibaca ? 'Baru' : 'Sudah dibaca'; ?>
                            </span>
                        </div>
                    </a>

                <?php endforeach; ?>
            <?php else: ?>

                <div class="notif-item">
                    <div class="notif-icon">
                        <i class="fa-regular fa-bell-slash"></i>
                    </div>

                    <div>
                        <h4>Tidak ada notifikasi</h4>
                        <p>Belum ada notifikasi baru untuk admin.</p>
                    </div>
                </div>

            <?php endif; ?>
        </div>

    </div>

</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var dashboard = document.querySelector('.lv-dashboard');
    if (!dashboard) return;
    var grid = dashboard.querySelector('.dashboard-grid');
    function fitDashboard() {
        if (window.innerWidth > 1100) {
            var top = grid.getBoundingClientRect().top + window.pageYOffset;
            grid.style.height = Math.max(490, Math.floor(window.innerHeight - top - 28)) + 'px';
        } else {
            grid.style.height = '';
        }
    }
    fitDashboard();
    window.addEventListener('resize', fitDashboard);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitDashboard);

    var canvas = document.getElementById('lvSalesChart');
    if (!canvas) return;
    if (typeof Chart === 'undefined') {
        canvas.hidden = true;
        dashboard.querySelector('.lv-chart-error').hidden = false;
        return;
    }

    var dates = <?= json_encode($labels); ?>;
    var amounts = <?= json_encode($values); ?>;
    var singleDate = dates.length === 1;
    function rupiah(value) { return 'Rp ' + Number(value).toLocaleString('id-ID'); }
    new Chart(canvas, {
        type: singleDate ? 'bar' : 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'Penjualan',
                data: amounts,
                borderColor: '#b96d89',
                backgroundColor: function (context) {
                    var chart = context.chart;
                    var area = chart.chartArea;
                    if (!area) return 'rgba(190,111,140,.32)';
                    var gradient = chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
                    gradient.addColorStop(0, singleDate ? '#b96d89' : 'rgba(208,134,160,.48)');
                    gradient.addColorStop(1, singleDate ? '#f3c3d2' : 'rgba(248,222,231,.08)');
                    return gradient;
                },
                borderWidth: singleDate ? 0 : 3,
                borderRadius: singleDate ? 12 : 0,
                maxBarThickness: 88,
                tension: .38,
                fill: !singleDate,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#b96d89',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            layout: { padding: { top: 12, right: 10, bottom: 4 } },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#6f4552',
                    titleFont: { family: 'Poppins', size: 12 },
                    bodyFont: { family: 'Poppins', size: 12 },
                    displayColors: false,
                    padding: 12,
                    callbacks: { label: function (context) { return rupiah(context.parsed.y); } }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(190,140,155,.12)' },
                    border: { display: false },
                    ticks: { color: '#967c80', padding: 10, maxTicksLimit: 7, font: { family: 'Poppins', size: 11 }, callback: rupiah }
                },
                x: {
                    offset: singleDate,
                    grid: { display: false },
                    border: { color: '#ebdce2' },
                    ticks: { color: '#967c80', padding: 10, font: { family: 'Poppins', size: 11 } }
                }
            }
        }
    });
});
</script>
