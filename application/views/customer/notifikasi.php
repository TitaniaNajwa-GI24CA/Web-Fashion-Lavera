<?php $this->load->view('layouts/header'); ?>

<style>
    .notification-full-item.unread .notification-full-content h3 {
        font-weight: 700;
    }
    .notification-full-item.unread {
        background-color: #fff0f5;
    }
    .notification-full-item.is-read .notification-full-content h3 {
        font-weight: 400;
    }
    .notification-full-item.is-read .notification-full-icon {
        opacity: .55;
    }
    .notification-full-item .notif-read-badge {
        color: #8b7777;
        font-size: 12px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .notification-full-item.unread .notif-new-badge::before {
        content: '';
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        margin-right: 5px;
        vertical-align: middle;
    }
</style>

<section class="notification-page">
    <div class="notification-page-container">

        <div class="notification-page-header">
            <div>
                <p>Lavéra Notification</p>
                <h1>Notifikasi Saya</h1>
                <span>Informasi terbaru terkait pesanan dan pembayaran kamu.</span>
            </div>

            <a href="<?= base_url(); ?>" class="notif-back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <div class="notification-full-list">

            <?php if(!empty($notifikasi)): ?>

                <?php foreach ($notifikasi as $n): ?>
                    <?php $is_unread = $n->status_baca === 'belum_dibaca'; ?>
                    <a href="<?= site_url('notifikasi/detail/'.(int) $n->id_notifikasi); ?>"
                       class="notification-full-item <?= $is_unread ? 'unread' : 'is-read'; ?>">

                        <div class="notification-full-icon">
                            <i class="fa-regular fa-bell"></i>
                        </div>

                        <div class="notification-full-content">
                            <h3><?= html_escape($n->judul_notifikasi); ?></h3>
                            <p><?= html_escape($n->pesan_notifikasi); ?></p>
                            <small>
                                <?= date('d M Y H:i', strtotime($n->created_at)); ?>
                            </small>
                        </div>

                        <?php if ($is_unread): ?>
                            <span class="notif-new-badge">Baru</span>
                        <?php else: ?>
                            <span class="notif-read-badge">Sudah dibaca</span>
                        <?php endif; ?>

                    </a>
                <?php endforeach; ?>

            <?php else: ?>

                <div class="notification-empty-page">
                    <i class="fa-regular fa-bell-slash"></i>
                    <h3>Belum ada notifikasi</h3>
                    <p>Notifikasi pesanan dan pembayaran kamu akan muncul di sini.</p>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<?php $this->load->view('layouts/footer'); ?>
