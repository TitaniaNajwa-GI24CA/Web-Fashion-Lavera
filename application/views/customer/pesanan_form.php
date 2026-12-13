<?php $this->load->view('layouts/header'); ?>
<?php
    $single = $checkout_type === 'single';
    $items = $single ? [(object) array_merge((array)$produk, ['jumlah'=>1])] : $cart_items;
    $total = 0;
    foreach ($items as $item) {
        $total += ($item->harga * (1 - $item->diskon_produk / 100)) * $item->jumlah;
    }
    $rupiah = function ($n) {
        return 'Rp ' . number_format($n, 0, ',', '.');
    };
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Playfair+Display:wght@500;600&display=swap');
    .lv-order {
        max-width: 1200px;
        margin: 32px auto 60px;
        padding: 0 20px;
        color: #513630;
        box-sizing: border-box;
        font-family: Georgia,serif
    }
    .lv-order * {
        box-sizing: border-box
    }
    .lv-grid {
        display: grid;
        grid-template-columns: minmax(300px, 380px) minmax(0,1fr);
        gap: 24px;
        align-items: start
    }
    .lv-card {
        background: rgba(255,250,249,.96);
        border: 1px solid #f0ded8;
        border-radius: 28px;
        padding: 28px;
        box-shadow: 0 12px 36px #85564712;
        min-width: 0
    }
    .lv-kicker {
        font: 600 11px Arial,sans-serif;
        letter-spacing: 2px;
        color: #b77b80;
        text-transform: uppercase;
        margin: 0 0 10px
    }
    .lv-order h1,.lv-order h2,.lv-order h3 {
        font-family: 'Playfair Display',Georgia,serif;
        color: #513630;
        margin: 0 0 10px
    }
    .lv-order h1 {
        font-size: 32px
    }
    .lv-order h2 {
        font-size: 24px
    }
    .lv-order p {
        color: #87665d;
        line-height: 1.5;
        margin: 0 0 16px
    }
    .lv-list {
        max-height: 410px;
        overflow-y: auto;
        padding-right: 6px;
        scrollbar-width: thin;
        scrollbar-color: #d9a0a5 transparent
    }
    .lv-item {
        display: grid;
        grid-template-columns: 78px minmax(0,1fr);
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid #eededb;
        align-items: center
    }
    .lv-order .lv-item img {
        width: 78px!important;
        height: 102px!important;
        max-width: 78px!important;
        object-fit: cover;
        object-position: center;
        border-radius: 12px;
        display: block;
        margin: 0!important
    }
    .lv-item h3 {
        font-size: 17px;
        margin: 0 0 5px;
        overflow-wrap: anywhere
    }
    .lv-meta {
        font: 12px Arial,sans-serif;
        color: #87665d;
        line-height: 1.6
    }
    .lv-price {
        display: block;
        font-size: 15px;
        margin-top: 5px;
        color: #513630
    }
    .lv-old {
        color: #9c817a;
        font-size: 12px;
        text-decoration: line-through
    }
    .lv-total {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
        font-weight: bold
    }
    .lv-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px
    }
    .lv-field {
        min-width: 0
    }
    .lv-wide {
        grid-column: 1/-1
    }
    .lv-field label {
        display: block;
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 8px
    }
    .lv-field input,.lv-field select,.lv-field textarea {
        width: 100%;
        border: 1px solid #e7d6d3;
        border-radius: 12px;
        padding: 13px;
        background: #fff;
        color: #513630;
        font: 14px Arial,sans-serif;
        outline: none
    }
    .lv-field input:focus,.lv-field select:focus,.lv-field textarea:focus {
        border-color: #c78993;
        box-shadow: 0 0 0 3px #f9e4e9
    }
    .lv-field textarea {
        min-height: 90px;
        resize: vertical
    }
    .lv-field input[readonly] {
        background: #f8f2ef
    }
    .lv-note {
        background: #fceef1;
        border-radius: 14px;
        padding: 15px;
        margin-top: 20px;
        color: #87665d;
        font-size: 14px;
        line-height: 1.5
    }
    .lv-summary {
        background: #fcf0f2;
        border-radius: 18px;
        padding: 20px;
        margin-top: 22px
    }
    .lv-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 7px 0;
        font-size: 14px
    }
    .lv-summary .lv-total {
        border-top: 1px dashed #d9b8b6;
        padding-top: 15px;
        font-size: 18px
    }
    .lv-actions {
        display: flex;
        gap: 14px;
        margin-top: 24px
    }
    .lv-actions a,.lv-actions button {
        flex: 1;
        text-align: center;
        border: 0;
        border-radius: 16px;
        padding: 15px 10px;
        font: bold 15px Georgia,serif;
        text-decoration: none;
        cursor: pointer
    }
    .lv-cancel {
        background: #fce6ee;
        color: #b66e85
    }
    .lv-submit {
        background: linear-gradient(135deg,#e99bb2,#c78973);
        color: white
    }
    .lv-order [hidden] {
        display: none!important
    }
    @media(max-width:800px) {
        .lv-grid {
            grid-template-columns: 1fr
        }
        .lv-card {
            padding: 22px
        }
        .lv-list {
            max-height: 320px
        }
    }
    @media(max-width:480px) {
        .lv-fields {
            grid-template-columns: 1fr
        }
        .lv-order {
            padding: 0 12px
        }
        .lv-card {
            padding: 18px
        }
        .lv-order h1 {
            font-size: 26px
        }
    }
    .lv-order {
        font-family: 'Lato',Arial,sans-serif;
        font-size: 15px;
        line-height: 1.55;
    }
    .lv-order h1,.lv-order h2 {
        font-family: 'Playfair Display',Georgia,serif;
        font-weight: 600;
        letter-spacing: -.4px;
    }
    .lv-order h1 {
        font-size: 32px;
    }
    .lv-order h2 {
        font-size: 24px;
    }
    .lv-order h3,.lv-order .lv-item h3 {
        font-family: 'Lato',Arial,sans-serif;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0;
    }
    .lv-order .lv-kicker {
        font: 700 11px 'Lato',Arial,sans-serif;
        letter-spacing: 1.6px;
    }
    .lv-order .lv-meta {
        font: 400 13px/1.6 'Lato',Arial,sans-serif;
    }
    .lv-order .lv-field label {
        font-size: 14px;
        font-weight: 700;
    }
    .lv-order .lv-field input,.lv-order .lv-field select,.lv-order .lv-field textarea {
        font: 400 14px/1.5 'Lato',Arial,sans-serif;
    }
    .lv-order .lv-actions a,.lv-order .lv-actions button {
        font: 700 15px/1.5 'Lato',Arial,sans-serif;
    }
    .lv-order .lv-price,.lv-order .lv-total {
        font-variant-numeric: tabular-nums;
        font-weight: 700;
    }
    @media(max-width:480px) {
        .lv-order h1 {
            font-size: 26px;
        }
        .lv-order h2 {
            font-size: 22px;
        }
    }
    @media (min-width: 801px) {
        .lv-order .lv-grid {
            align-items: stretch;
        }
        .lv-order .lv-grid > aside.lv-card {
            display: flex;
            flex-direction: column;
            min-height: 0;
            contain: size;
        }
        .lv-order .lv-grid > aside.lv-card .lv-list {
            flex: 1 1 0;
            min-height: 0;
            max-height: none;
            overflow-y: auto;
        }
        .lv-order .lv-grid > aside.lv-card .lv-total {
            flex-shrink: 0;
            padding-top: 16px;
            border-top: 1px dashed #d9b8b6;
        }
    }
</style>

<section class="lv-order">
    <div class="lv-grid">
        <aside class="lv-card">
            <div class="lv-kicker">
                Your selection
            </div>
            <h2>
                <?= $single?'Detail Produk':'Checkout Keranjang'; ?>
            </h2>
            <p>
                <?= count($items); ?>
                jenis produk dipilih.
            </p>
            <div class="lv-list">
                <?php foreach ($items as $item): ?>
                    <?php
                        $price = $item->harga * (1 - $item->diskon_produk / 100);
                        $foto = $single ? $item->foto_1 : $item->foto_4;
                    ?>
                    <div class="lv-item">
                        <img src="<?= html_escape(base_url('assets/img/produk/'.$foto)); ?>" alt="<?= html_escape($item->nama_pakaian); ?>">
                        <div>
                            <h3>
                                <?= html_escape($item->nama_pakaian); ?>
                            </h3>
                            <div class="lv-meta">
                                Ukuran
                                <?= html_escape($item->ukuran); ?>
                                ·
                                <span class="lv-qty">
                                    <?= (int)$item->jumlah; ?>
                                </span>
                                pcs
                            </div>
                            <?php if($item->diskon_produk>0): ?>
                                <span class="lv-old">
                                    <?= $rupiah($item->harga); ?>
                                </span>
                            <?php endif; ?>
                            <div class="lv-meta">
                                <?= $rupiah($price); ?>
                                / pcs
                            </div>
                            <b class="lv-price lv-item-subtotal">
                                <?= $rupiah($price*$item->jumlah); ?>
                            </b>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="lv-total">
                <span>
                    Total Produk
                </span>
                <span id="lvSideTotal">
                    <?= $rupiah($total); ?>
                </span>
            </div>
        </aside>
        <main class="lv-card">
            <div class="lv-kicker">
                Checkout · Lavéra
            </div>
            <h1>
                Form Pemesanan
            </h1>
            <p>
                Lengkapi informasi pemesanan sebelum melanjutkan pembayaran.
            </p>
            <form action="<?= base_url('pesanan/simpan'); ?>" method="post">
                <?php if($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                <?php endif; ?>
                <input type="hidden" name="checkout_type" value="<?= html_escape($checkout_type); ?>">
                <input type="hidden" name="id_customer" value="<?= (int)$customer->id_customer; ?>">
                <?php if($single): ?>
                    <input type="hidden" name="id_pakaian_jadi" value="<?= (int)$produk->id_pakaian_jadi; ?>">
                <?php endif; ?>
                <div class="lv-fields">
                    <div class="lv-field">
                        <label for="lvName">
                            Nama Lengkap
                        </label>
                        <input id="lvName" value="<?= html_escape($customer->nama_user); ?>" readonly>
                    </div>
                    <div class="lv-field">
                        <label for="lvPhone">
                            No. Telepon
                        </label>
                        <input id="lvPhone" value="<?= html_escape($customer->no_telepon); ?>" readonly>
                    </div>
                    <div class="lv-field <?= $single?'':'lv-wide'; ?>">
                        <label for="metodePengambilan">
                            Metode Pengambilan
                        </label>
                        <select name="metode_pengambilan" id="metodePengambilan" required>
                            <option value="">
                                Pilih Metode
                            </option>
                            <option value="delivery">
                                Delivery
                            </option>
                            <option value="pickup">
                                Pick Up
                            </option>
                        </select>
                    </div>
                    <?php if($single): ?>
                        <div class="lv-field">
                            <label for="jumlah">
                                Jumlah
                            </label>
                            <input type="number" name="jumlah" id="jumlah" min="1" max="<?= (int)$produk->stok; ?>" value="1" required>
                        </div>
                    <?php endif; ?>
                    <div class="lv-field lv-wide" id="lvAddress" hidden>
                        <label for="lvAlamat">
                            Alamat Pengiriman
                        </label>
                        <textarea id="lvAlamat" name="alamat_pengiriman" disabled>
                            <?= html_escape($customer->alamat); ?>
                        </textarea>
                    </div>
                    <div class="lv-field lv-wide" id="lvCourier" hidden>
                        <label for="ekspedisiSelect">
                            Ekspedisi
                        </label>
                        <select name="ekspedisi" id="ekspedisiSelect" disabled>
                            <option value="">
                                Pilih Ekspedisi
                            </option>
                            <option value="J&amp;T" data-price="12000">
                                J&amp;T - Rp 12.000
                            </option>
                            <option value="SiCepat" data-price="14000">
                                SiCepat - Rp 14.000
                            </option>
                            <option value="JNE" data-price="13000">
                                JNE - Rp 13.000
                            </option>
                            <option value="Ninja" data-price="15000">
                                Ninja - Rp 15.000
                            </option>
                        </select>
                    </div>
                </div>
                <div class="lv-note" id="lvDeliveryNote" hidden>
                    Biaya ekspedisi dibayarkan langsung oleh pelanggan kepada pihak ekspedisi.
                </div>
                <div class="lv-note" id="lvPickupNote" hidden>
                    Pengambilan pesanan dilakukan langsung di store Lavéra.
                </div>
                <div class="lv-summary">
                    <h3>
                        Informasi Pemesanan
                    </h3>
                    <div class="lv-row">
                        <span>
                            Metode Pengambilan
                        </span>
                        <b id="summaryPengambilan">
                            -
                        </b>
                    </div>
                    <div class="lv-row">
                        <span>
                            Ekspedisi
                        </span>
                        <b id="summaryEkspedisi">
                            -
                        </b>
                    </div>
                    <div class="lv-row">
                        <span>
                            Estimasi Ongkir (di luar tagihan)
                        </span>
                        <b id="summaryOngkir">
                            -
                        </b>
                    </div>
                    <div class="lv-total">
                        <span>
                            Total Tagihan Produk
                        </span>
                        <b id="subtotalText">
                            <?= $rupiah($total); ?>
                        </b>
                    </div>
                </div>
                <div class="lv-note">
                    <i class="fa-solid fa-circle-info">
                    </i>
                    Metode pembayaran dapat dipilih setelah pesanan berhasil dibuat dan invoice diterbitkan.
                </div>
                <div class="lv-actions">
                    <a class="lv-cancel" href="<?= base_url($single?'collection':'cart'); ?>">
                        Batal
                    </a>
                    <button class="lv-submit" type="submit">
                        <i class="fa-solid fa-bag-shopping">
                        </i>
                        Checkout
                    </button>
                </div>
            </form>
        </main>
    </div>
</section>

<script>
    (function() {
        const method=document.getElementById('metodePengambilan'), courier=document.getElementById('ekspedisiSelect'), address=document.getElementById('lvAlamat');
        const money=n=>'Rp '+Math.round(n).toLocaleString('id-ID');
        function sync() {
            const delivery=method.value==='delivery', pickup=method.value==='pickup';
            document.getElementById('lvAddress').hidden=!delivery;
            document.getElementById('lvCourier').hidden=!delivery;
            document.getElementById('lvDeliveryNote').hidden=!delivery;
            document.getElementById('lvPickupNote').hidden=!pickup;
            address.disabled=!delivery;
            address.required=delivery;
            courier.disabled=!delivery;
            courier.required=delivery;
            if(!delivery)courier.value='';
            document.getElementById('summaryPengambilan').textContent=delivery?'Delivery':pickup?'Pick Up':'-';
            document.getElementById('summaryEkspedisi').textContent=courier.value||'-';
            document.getElementById('summaryOngkir').textContent=delivery&&courier.value?money(Number(courier.options[courier.selectedIndex].dataset.price)): '-';
        }
        method.addEventListener('change',sync);
        courier.addEventListener('change',sync);
        sync();
        const qty=document.getElementById('jumlah');
        if(qty) {
            const price=<?= json_encode((float)$total); ?>;
            qty.addEventListener('input',function() {
                const n=Number(qty.value);
                if(!qty.checkValidity()||n<1)return;
                const value=money(price*n);
                document.getElementById('subtotalText').textContent=value;
                document.getElementById('lvSideTotal').textContent=value;
                document.querySelector('.lv-item-subtotal').textContent=value;
                document.querySelector('.lv-qty').textContent=n;
            });
        }
    })();
</script>
<?php $this->load->view('layouts/footer'); ?>
