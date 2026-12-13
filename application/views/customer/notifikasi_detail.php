<?php $this->load->view('layouts/header'); ?>

<section class="notification-page">
    <div class="notification-page-container">

        <div class="notification-page-header">
            <div>
                <p>Lavéra Notification</p>
                <h1>Detail Notifikasi</h1>
                <span>
                    Informasi terbaru terkait transaksi kamu.
                </span>
            </div>

            <a href="<?= base_url('notifikasi'); ?>"
               class="notif-back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <div class="notification-full-list">

            <?php if(!empty($notif)): ?>

                <div class="notification-full-item">

                    <div class="notification-full-icon">
                        <i class="fa-regular fa-bell"></i>
                    </div>

                    <div class="notification-full-content">

                        <h3>
                            <?= html_escape($notif->judul_notifikasi); ?>
                        </h3>

                        <p>
                            <?= html_escape($notif->pesan_notifikasi); ?>
                        </p>

                        <small>
                            <?= date(
                                'd M Y H:i',
                                strtotime($notif->created_at)
                            ); ?>
                        </small>

                    </div>

                </div>

            <?php else: ?>

                <div class="notification-empty-page">

                    <i class="fa-regular fa-bell-slash"></i>

                    <h3>Notifikasi tidak ditemukan</h3>

                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<?php $this->load->view('layouts/footer'); ?>