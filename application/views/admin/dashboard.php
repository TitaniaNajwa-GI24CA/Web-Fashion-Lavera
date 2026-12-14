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
            <canvas id="salesChart"></canvas>
        </div>
        <script>
            const salesLabels = <?= json_encode($labels); ?>;
            const salesValues = <?= json_encode($values); ?>;
        </script>

    <!-- Styling khusus notifikasi, tanpa mengubah layout dashboard. -->
    <style>
        .dashboard-notification .lv-notif-link {
            color: inherit;
            text-decoration: none;
            cursor: pointer;
            border-radius: 16px;
            transition: background-color .2s ease;
        }

        .dashboard-notification .lv-notif-unread {
            background-color: #fce7ef;
        }

        .dashboard-notification .lv-notif-unread h4 {
            font-weight: 700;
        }

        .dashboard-notification .lv-notif-read h4 {
            font-weight: 400;
        }

        .dashboard-notification .lv-notif-read .notif-icon {
            opacity: .55;
        }

        .dashboard-notification .lv-notif-link:hover {
            background-color: #f9e3e9;
        }

        .dashboard-notification .lv-notif-link:focus-visible {
            outline: 2px solid #b66e85;
            outline-offset: 2px;
        }

        .dashboard-notification .lv-notif-content {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .dashboard-notification .lv-notif-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #d16d91;
            margin-left: 6px;
            vertical-align: middle;
        }

        .dashboard-notification .lv-notif-status {
            font-size: 11px;
            color: #87665d;
        }

        .dashboard-notification .lv-notif-count {
            font-size: 12px;
            color: #a65d74;
            font-weight: 600;
        }
        /* Batasi tinggi daftar; judul dan jumlah notifikasi tetap terlihat. */
        .dashboard-notification .lv-notif-list {
            max-height: 350px;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 3px 8px 3px 3px;
            scrollbar-width: thin;
            scrollbar-color: #b77b90 #f8f0f3;
        }

        .dashboard-notification .lv-notif-list::-webkit-scrollbar {
            width: 5px;
        }

        .dashboard-notification .lv-notif-list::-webkit-scrollbar-track {
            background: #f8f0f3;
            border-radius: 10px;
        }

        .dashboard-notification .lv-notif-list::-webkit-scrollbar-thumb {
            background: #b77b90;
            border-radius: 10px;
        }
    </style>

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

