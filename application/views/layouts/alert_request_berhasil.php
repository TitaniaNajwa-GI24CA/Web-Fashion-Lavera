<?php if ((int) $this->session->flashdata('request_success_id') > 0): ?>
<style>
    #laveraRequestSuccess {
        position: fixed;
        inset: 50% auto auto 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        box-sizing: border-box;
        width: min(420px, calc(100vw - 32px));
        max-height: calc(100vh - 32px);
        overflow: auto;
        padding: 32px 26px;
        border: 1px solid #ead5dd;
        border-radius: 22px;
        background: #fffaf8;
        color: #805a50;
        text-align: center;
        font-family: 'Lato', sans-serif;
        box-shadow: 0 20px 70px rgba(67, 40, 48, .18);
    }
    #laveraRequestSuccess::backdrop {
        background: rgba(55, 37, 42, .30);
        -webkit-backdrop-filter: blur(7px);
        backdrop-filter: blur(7px);
    }
    #laveraRequestSuccess .request-success-icon {
        display: grid;
        place-items: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #f5e2e9;
        color: #b77b90;
        font-size: 34px;
    }
    #laveraRequestSuccess h2 {
        margin: 0 0 12px;
        font: 600 28px/1.3 'Playfair Display', Georgia, serif;
    }
    #laveraRequestSuccess p {
        margin: 0 0 24px;
        font-size: 14px;
        line-height: 1.7;
        color: #806e68;
    }
    #laveraRequestSuccess .request-success-action {
        display: flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        width: 100%;
        min-height: 46px;
        padding: 12px 16px;
        border: 1px solid #dcb5c3;
        border-radius: 12px;
        font: 600 14px/1.4 'Lato', sans-serif;
        text-decoration: none;
        cursor: pointer;
    }
    #laveraRequestSuccess .request-success-primary {
        background: linear-gradient(135deg, #b77b90, #a56a80);
        color: #fff;
        margin-bottom: 10px;
    }
    #laveraRequestSuccess .request-success-secondary {
        background: transparent;
        color: #92566e;
    }
</style>
<dialog id="laveraRequestSuccess" aria-labelledby="laveraRequestTitle" aria-describedby="laveraRequestMessage">
    <div class="request-success-icon" aria-hidden="true">&#10003;</div>
    <h2 id="laveraRequestTitle">Request Berhasil!</h2>
    <p id="laveraRequestMessage">Request custom kamu berhasil diajukan. Silakan menunggu hasil validasi dari admin Lavéra.</p>
    <a class="request-success-action request-success-primary"
       href="<?= html_escape(site_url('riwayat-pesanan?filter=custom&subfilter=request')); ?>">
        Lihat Riwayat Request
    </a>
    <form method="dialog">
        <button type="submit" class="request-success-action request-success-secondary">Kembali Berbelanja</button>
    </form>
</dialog>
<script>
    (function () {
        const popup = document.getElementById('laveraRequestSuccess');
        if (!popup) return;
        if (typeof popup.showModal === 'function') {
            popup.showModal();
        } else {
            popup.setAttribute('open', '');
            popup.querySelector('form').addEventListener('submit', function (event) {
                event.preventDefault();
                popup.removeAttribute('open');
            });
        }
    })();
</script>
<?php endif; ?>
