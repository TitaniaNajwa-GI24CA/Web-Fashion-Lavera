<?php if($this->session->flashdata('success')): ?>
<div class="lavera-alert-modal" id="laveraAlertModal">
    <div class="success-box">
        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <h3>Berhasil!</h3>
        <p><?= html_escape($this->session->flashdata('success')); ?></p>
    </div>
</div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<div role="alert" style="padding:14px;margin-bottom:14px;border:1px solid #c88b8b;border-radius:8px;color:#9c3434;">
    <?= html_escape($this->session->flashdata('error')); ?>
</div>
<?php endif; ?>
<div class="produk-card">

    <div class="produk-topbar">
        <div class="search-product">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari pelunasan custom...">
        </div>

        <select class="filter-status">
            <option value="">Semua Status</option>
            <option value="belum_bayar">Belum Bayar</option>
            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
            <option value="berhasil">Berhasil</option>
            <option value="ditolak">Ditolak</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="produk-table lavera-datatable">
            <thead>
                <tr>
                    <th>Desain</th>
                    <th>Pembayaran</th>
                    <th>Customer</th>
                    <th>Kategori</th>
                    <th>Metode</th>
                    <th>Pelunasan</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if(!empty($pembayaran)): ?>
                    <?php foreach($pembayaran as $p): ?>
                        <tr>
                            <td>
                                <?php if(!empty($p->gambar_desain)): ?>
                                    <a href="<?= html_escape(base_url('assets/img/request_custom/' . rawurlencode(basename($p->gambar_desain)))); ?>" target="_blank" rel="noopener noreferrer">
                                        <img src="<?= html_escape(base_url('assets/img/request_custom/' . rawurlencode(basename($p->gambar_desain)))); ?>" class="produk-img">
                                    </a>
                                <?php else: ?>
                                    <div class="payment-proof-empty">
                                        <i class="fa-solid fa-scissors"></i>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->kode_pembayaran); ?></h4>
                                    <span><?= html_escape($p->kode_pesanan); ?></span>
                                    <small>
                                        <?= !empty($p->tanggal_pembayaran)
                                            ? date('d M Y H:i', strtotime($p->tanggal_pembayaran))
                                            : 'Belum dibayar'; ?>
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->nama_user); ?></h4>
                                    <small><?= html_escape($p->no_telepon); ?></small>
                                </div>
                            </td>

                            <td>
                                <div class="produk-info">
                                    <h4><?= html_escape($p->kategori_custom); ?></h4>
                                    <small><?= html_escape(strlen((string) $p->detail_custom) > 45 ? substr($p->detail_custom,0,45).'...' : $p->detail_custom); ?></small>
                                </div>
                            </td>

                            <td>
                                <?= $p->metode_pembayaran === 'cash' ? 'Tunai' : ($p->metode_pembayaran === 'transfer' ? 'Transfer' : '-'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($p->jumlah_bayar,0,',','.'); ?>
                            </td>

                            <td>
                                <?php if(!empty($p->bukti_pembayaran)): ?>
                                    <a href="<?= html_escape(base_url('assets/img/pembayaran/' . rawurlencode(basename($p->bukti_pembayaran)))); ?>" target="_blank" rel="noopener noreferrer">
                                        <img src="<?= html_escape(base_url('assets/img/pembayaran/' . rawurlencode(basename($p->bukti_pembayaran)))); ?>" class="payment-proof-img">
                                    </a>
                                <?php elseif($p->metode_pembayaran == 'cash'): ?>
                                    <div class="payment-proof-empty">
                                        <i class="fa-solid fa-money-bill-wave"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="payment-proof-empty">
                                        <i class="fa-regular fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="payment-status <?= strtolower($p->status_pembayaran); ?>">
                                    <?= $p->status_pembayaran === 'menunggu_verifikasi' && $p->metode_pembayaran === 'cash' ? 'Menunggu Pembayaran Tunai' : html_escape(ucwords(str_replace('_',' ', $p->status_pembayaran))); ?>
                                </span>
                            </td>

                            <td>
                                <div class="produk-action">

                                    <a href="<?= site_url('kasir/pelunasan_custom/lihat_invoice/'.(int) $p->id_pembayaran); ?>"
                                       target="_blank" rel="noopener noreferrer"
                                       class="print-btn" title="Lihat Invoice" aria-label="Lihat Invoice">
                                        <i class="fa-solid fa-file-invoice"></i>
                                    </a>
                                    <?php if ($p->status_pembayaran === 'berhasil' && !empty($p->id_pesanan)): ?>
                                        <a href="<?= html_escape(site_url('kasir/pelunasan_custom/lihat_kwitansi/'.(int) $p->id_pembayaran)); ?>"
                                           target="_blank" rel="noopener noreferrer"
                                           class="print-btn" title="Lihat Kwitansi Pelunasan" aria-label="Lihat Kwitansi Pelunasan">
                                            <i class="fa-solid fa-receipt"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($p->status_pembayaran === 'menunggu_verifikasi' && !empty($p->id_pesanan) && in_array($p->metode_pembayaran, array('cash','transfer'), TRUE)): ?>
                                        <button type="button" class="edit-btn lavera-pl-verify" title="Verifikasi Pelunasan" aria-label="Verifikasi Pelunasan"
                                            data-id="<?= (int) $p->id_pembayaran; ?>"
                                            data-kode="<?= html_escape($p->kode_pembayaran); ?>"
                                            data-customer="<?= html_escape($p->nama_user); ?>"
                                            data-metode="<?= html_escape($p->metode_pembayaran); ?>"
                                            data-jumlah="<?= html_escape(number_format($p->jumlah_bayar, 2, ',', '.')); ?>"
                                            data-bukti="<?= !empty($p->bukti_pembayaran) ? html_escape(base_url('assets/img/pembayaran/' . rawurlencode(basename($p->bukti_pembayaran)))) : ''; ?>"
                                            data-ready="<?= !empty($p->bukti_pembayaran) && !empty($p->tanggal_pembayaran) ? '1' : '0'; ?>">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">
                            <div class="admin-empty-data">
                                <i class="fa-solid fa-wallet"></i>
                                <p>Belum ada data pelunasan custom.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
#laveraPlVerifyDialog {
    position: fixed;
    inset: 0;
    margin: auto !important;
    box-sizing: border-box;
    border: 0;
    border-radius: 16px;
    padding: 0;
    width: min(540px, calc(100vw - 28px));
    max-width: calc(100vw - 28px);
    height: fit-content;
    max-height: calc(100vh - 28px);
    max-height: calc(100dvh - 28px);
    overflow-y: auto;
    overflow-x: hidden;
    background: #fff;
    color: #49383e;
    box-shadow: 0 16px 60px #0003;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
#laveraPlVerifyDialog::-webkit-scrollbar { display:none; width:0; height:0; }
#laveraPlVerifyDialog::backdrop { background:#25171f66; backdrop-filter:blur(5px); }
#laveraPlVerifyDialog .produk-modal-box { position:relative; inset:auto; transform:none; width:100%; max-width:none; height:auto; max-height:none; overflow:visible; margin:0; box-sizing:border-box; }
#laveraPlVerifyDialog .dp-proof { max-width:100%; max-height:200px; object-fit:contain; display:block; margin:8px auto; }
#laveraPlVerifyDialog .dp-note { background:#faf0f3; padding:12px; border-radius:8px; font-size:13px; margin:12px 0; }
#laveraPlVerifyDialog [hidden] { display:none !important; }
</style>
<dialog id="laveraPlVerifyDialog" aria-labelledby="laveraPlTitle">
<div class="produk-modal-box">
    <button type="button" class="close-produk-modal" id="laveraPlClose" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
    <div class="produk-modal-header">
        <img src="<?= base_url('assets/img/logo.png'); ?>" class="produk-modal-logo" alt="Lavéra">
        <h2 id="laveraPlTitle">Verifikasi Pelunasan</h2>
        <p id="laveraPlSubtitle"></p>
    </div>
    <form action="<?= site_url('kasir/pelunasan_custom/update_status'); ?>" method="post" id="laveraPlForm">
        <?php if($this->config->item('csrf_protection')): ?>
        <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
        <?php endif; ?>
        <input type="hidden" name="id_pembayaran" id="laveraPlId">
        <div class="produk-modal-grid">
            <div class="produk-input-group produk-full"><label for="laveraPlKode">Kode Pembayaran</label><input id="laveraPlKode" readonly></div>
            <div class="produk-input-group produk-full"><label for="laveraPlCustomer">Customer</label><input id="laveraPlCustomer" readonly></div>
            <div class="produk-input-group"><label for="laveraPlMetode">Metode</label><input id="laveraPlMetode" readonly></div>
            <div class="produk-input-group"><label for="laveraPlJumlah">Jumlah Pelunasan</label><input id="laveraPlJumlah" readonly></div>
            <div class="produk-input-group produk-full" id="laveraPlProofBox" hidden>
                <label>Bukti Transfer</label>
                <a id="laveraPlProofLink" target="_blank" rel="noopener noreferrer" hidden><img id="laveraPlProof" class="dp-proof" alt="Bukti transfer customer">Lihat ukuran penuh</a>
                <p id="laveraPlMissing" hidden>Bukti transfer atau tanggal pembayaran belum lengkap.</p>
            </div>
            <div class="produk-input-group produk-full"><label for="laveraPlStatus">Hasil Verifikasi</label>
                <select name="status_pembayaran" id="laveraPlStatus" required>
                    <option value="">Pilih hasil verifikasi</option>
                    <option value="berhasil">Berhasil</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
        </div>
        <p class="dp-note" id="laveraPlNote"></p>
        <label style="display:flex;gap:8px;align-items:flex-start;margin:12px 0;font-size:13px;"><input type="checkbox" id="laveraPlConfirm" required> <span id="laveraPlConfirmText">Saya telah memeriksa data pembayaran.</span></label>
        <button type="submit" class="produk-submit-btn" id="laveraPlSubmit"><i class="fa-solid fa-floppy-disk"></i> Simpan Verifikasi</button>
    </form>
</div>
</dialog>
<script>
(function(){
    var d=document.getElementById('laveraPlVerifyDialog'), f=document.getElementById('laveraPlForm');
    var get=function(id){return document.getElementById('laveraPl'+id);};
    var cash=false;
    document.addEventListener('click',function(e){
        var b=e.target.closest('.lavera-pl-verify'); if(!b)return;
        f.reset(); cash=b.dataset.metode==='cash';
        get('Id').value=b.dataset.id; get('Kode').value=b.dataset.kode;
        get('Customer').value=b.dataset.customer; get('Metode').value=cash?'Tunai':'Transfer';
        get('Jumlah').value='Rp '+b.dataset.jumlah;
        get('Subtitle').textContent=cash?'Konfirmasi penerimaan uang tunai.':'Periksa bukti transfer dan mutasi rekening.';
        get('ProofBox').hidden=cash; get('ProofLink').hidden=!b.dataset.bukti;
        get('Missing').hidden=cash||b.dataset.ready==='1';
        if(b.dataset.bukti){get('ProofLink').href=b.dataset.bukti;get('Proof').src=b.dataset.bukti;}
        else {get('ProofLink').removeAttribute('href');get('Proof').removeAttribute('src');}
        get('Status').options[1].disabled=!cash&&b.dataset.ready!=='1';
        get('Submit').disabled=false; update(); d.showModal();
    });
    function update(){
        var v=get('Status').value; get('Confirm').checked=false;
        get('Note').textContent=v==='berhasil'?'Pesanan menjadi lunas dan tetap diproses sampai pengiriman atau pengambilan. Customer dan Admin menerima notifikasi.':v==='ditolak'?'Customer akan menerima notifikasi untuk melakukan konfirmasi ulang.':'Pilih hasil setelah memeriksa pembayaran.';
        get('ConfirmText').textContent=v==='berhasil'?(cash?'Saya telah menerima uang tunai sesuai nominal pelunasan.':'Saya telah memastikan dana masuk sesuai nominal pelunasan.'):'Saya telah memeriksa data pembayaran.';
    }
    get('Status').addEventListener('change',update);
    get('Close').addEventListener('click',function(){d.close();});
    f.addEventListener('submit',function(){get('Submit').disabled=true;});
})();
</script>
