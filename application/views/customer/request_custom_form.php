<?php $this->load->view('layouts/header'); ?>

<style>
    .custom-request .order-container { align-items: stretch !important; }
    .custom-request .order-product-card,
    .custom-request .order-form-card { align-self: stretch; height: auto; box-sizing: border-box; }
    .custom-request .order-buttons > * {
        flex: 1 1 0; min-width: 0; min-height: 48px;
        box-sizing: border-box; display: flex; align-items: center;
        justify-content: center; gap: 8px; font-family: 'Lato', sans-serif;
        font-size: 15px; font-weight: 600; line-height: 1.3;
    }
    .custom-request .order-form-card h1 { font-family: 'Playfair Display', serif; }
    .custom-request .design-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }
    .custom-request .design-slot {
        position: relative;
        min-width: 0;
        padding: 10px;
        border: 1px dashed #d5a8b7;
        border-radius: 12px;
        background: #fff8fa;
        text-align: center;
    }
    .custom-request .design-preview {
        position: relative;
        display: block !important;
        width: 100%;
        box-sizing: border-box;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        border-radius: 8px;
        background: #f6e8ed;
        color: #a66c82;
        cursor: pointer;
    }
    .custom-request .design-preview img {
        position: absolute; inset: 0; width: 100%; height: 100%;
        padding: 8px; box-sizing: border-box; object-fit: contain;
        object-position: center center; margin: 0 !important;
    }
    .custom-request .design-preview i {
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%); font-size: 24px;
    }
    .custom-request .design-slot [hidden] { display: none !important; }
    .custom-request .design-slot input { width: 100%; font-size: 11px; margin-top: 8px; }
    .custom-request .design-slot button {
        border: 0;
        background: transparent;
        color: #92566e;
        cursor: pointer;
        font-size: 12px;
        margin-top: 8px;
    }
    .custom-request .design-title { display: block; font-weight: 600; margin-bottom: 8px; }
    .custom-request .request-file-note { display: block; margin-top: 10px; }
    .custom-request .design-error { color: #a33c50; font-size: 12px; }
    @media (max-width: 560px) {
        .custom-request .design-grid { grid-template-columns: 1fr; }
        .custom-request .order-product-card { align-self: start; }
        .custom-request .design-preview { aspect-ratio: 2 / 1; }
    }
</style>

<section class="order-page custom-request">
    <div class="order-container">
        <div class="order-product-card">
            <img src="<?= html_escape(base_url('assets/img/custom/' . $custom->gambar_referensi)); ?>"
                 alt="<?= html_escape($custom->kategori_custom); ?>">
            <h2><?= html_escape($custom->kategori_custom); ?></h2>
            <p><?= html_escape($custom->deskripsi_referensi); ?></p>
            <div class="order-detail-list">
                <span>Kategori <b><?= html_escape($custom->kategori_custom); ?></b></span>
                <span>Status <b><?= html_escape($custom->status_custom); ?></b></span>
                <span>Estimasi <b>Menunggu Admin</b></span>
            </div>
        </div>

        <div class="order-form-card">
            <h1>Form Request Custom</h1>
            <p>Lengkapi detail outfit custom yang kamu inginkan.</p>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="request-alert-error" role="alert">
                    <?= html_escape($this->session->flashdata('error')); ?>
                </div>
            <?php endif; ?>

            <?= form_open_multipart('request-custom/simpan', ['id' => 'custom-request-form']); ?>
                <input type="hidden" name="id_custom" value="<?= (int) $custom->id_custom; ?>">

                <div class="order-form-grid">
                    <div class="order-input-group">
                        <label for="customer-name">Nama Lengkap</label>
                        <input id="customer-name" type="text" value="<?= html_escape($customer->nama_user); ?>" readonly>
                    </div>
                    <div class="order-input-group">
                        <label for="customer-phone">No. Telepon</label>
                        <input id="customer-phone" type="text" value="<?= html_escape($customer->no_telepon); ?>" readonly>
                    </div>
                    <div class="order-input-group order-full">
                        <label for="detail-custom">Detail Custom</label>
                        <textarea id="detail-custom" name="detail_custom" required
                                  placeholder="Jelaskan model, warna, bahan, ukuran, jumlah, dan detail pakaian yang kamu inginkan."></textarea>
                    </div>
                    <div class="order-input-group order-full">
                        <label>Upload Gambar Desain / Referensi</label>
                        <div class="design-grid">
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                                <div class="design-slot">
                                    <label class="design-title" for="desain_<?= $i; ?>">
                                        Desain <?= $i; ?> <?= $i === 1 ? '*' : '(Opsional)'; ?>
                                    </label>
                                    <label class="design-preview" for="desain_<?= $i; ?>">
                                        <i class="fa-solid fa-image" aria-hidden="true"></i>
                                        <img alt="Preview desain <?= $i; ?>" hidden>
                                    </label>
                                    <input type="file" id="desain_<?= $i; ?>" name="desain_<?= $i; ?>"
                                           accept=".jpg,.jpeg,.png,.webp" <?= $i === 1 ? 'required' : ''; ?>>
                                    <button type="button" class="design-remove" hidden>Hapus gambar</button>
                                    <div class="design-error" role="alert"></div>
                                </div>
                            <?php endfor; ?>
                        </div>
                        <small class="request-file-note">
                            Minimal 1 dan maksimal 3 gambar. Format JPG, JPEG, PNG atau WEBP. Maksimal 2 MB per gambar.
                        </small>
                    </div>
                </div>

                <div class="request-info-box">
                    <h4><i class="fa-solid fa-circle-info"></i> Informasi Request</h4>
                    <p>Admin akan memeriksa request dan menentukan estimasi harga, diskon, waktu pengerjaan serta uang muka. Jika disetujui, invoice uang muka akan tersedia. Pesanan terbentuk setelah pembayaran uang muka berhasil diverifikasi. Metode pengambilan dipilih saat konfirmasi pelunasan.</p>
                </div>
                <div class="order-buttons">
                    <a href="<?= site_url('custom-outfit'); ?>" class="order-cancel-btn">Batal</a>
                    <button type="submit" class="order-submit-btn">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Request
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.custom-request .design-slot').forEach(function (slot) {
        const input = slot.querySelector('input[type="file"]');
        const preview = slot.querySelector('img');
        const icon = slot.querySelector('.design-preview i');
        const remove = slot.querySelector('.design-remove');
        const error = slot.querySelector('.design-error');
        let objectUrl = null;

        function resetPreview() {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
            preview.removeAttribute('src');
            preview.hidden = true;
            icon.hidden = false;
            remove.hidden = true;
        }

        input.addEventListener('change', function () {
            resetPreview();
            error.textContent = '';
            const file = input.files[0];
            if (!file) return;

            if (!/\.(jpe?g|png|webp)$/i.test(file.name) || file.size > 2 * 1024 * 1024) {
                input.value = '';
                error.textContent = 'Gunakan JPG, JPEG, PNG atau WEBP maksimal 2 MB.';
                return;
            }

            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            preview.hidden = false;
            icon.hidden = true;
            remove.hidden = false;
        });

        remove.addEventListener('click', function () {
            input.value = '';
            error.textContent = '';
            resetPreview();
        });
    });
</script>

<?php $this->load->view('layouts/footer'); ?>
