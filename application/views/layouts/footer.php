<script>
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if(menuToggle && navMenu){
        menuToggle.addEventListener('click', function () {
            navMenu.classList.toggle('active');
        });
    }

    window.addEventListener('scroll', function(){

        const navbar = document.querySelector('.navbar');

        if(navbar){
            if(window.scrollY > 40){
                navbar.classList.add('navbar-scrolled');
            } else{
                navbar.classList.remove('navbar-scrolled');
            }
        }

    });
</script>

<script src="<?= base_url('assets/aos/aos.js'); ?>"></script>

<script>
    AOS.init({
        duration: 900,
        once: true,
        offset: 120
    });

    const notifBtn =
        document.getElementById("notificationToggle");

    const notifDropdown =
        document.getElementById("notificationDropdown");

    if(notifBtn){

        notifBtn.addEventListener("click", function(e){

            e.stopPropagation();

            notifDropdown.classList.toggle("active");

        });

        document.addEventListener("click", function(){

            notifDropdown.classList.remove("active");

        });

    }
</script>
<script src="<?= base_url('assets/js/pop-up.js'); ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .swal2-popup.lavera-cart-popup {
        width: 485px !important;
        max-width: calc(100vw - 32px) !important;
        box-sizing: border-box !important;

        background: #fff5f6 !important;
        border-radius: 35px !important;
        padding: 40px 35px !important;

        box-shadow: 0 15px 50px
            rgba(145, 91, 76, 0.15) !important;
    }

    .lavera-cart-icon {
        width: 100px;
        height: 100px;

        margin: 5px auto 25px;
        border-radius: 50%;

        background: linear-gradient(
            135deg,
            #e99bb2,
            #c78973
        );

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lavera-cart-icon i {
        font-size: 38px !important;
        color: #ffffff !important;
    }

    .lavera-cart-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 34px;
        font-weight: 700;

        color: #513630;

        margin: 0 0 18px;
        line-height: 1.3;
    }

    .lavera-cart-message {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 21px;
        font-weight: 500;

        color: #87665d;

        line-height: 1.5;
        margin: 0;
    }

    .swal2-html-container.lavera-cart-content {
        padding: 0 !important;
        margin: 0 !important;
        overflow: visible !important;
        text-align: center !important;
    }


    .swal2-actions.lavera-cart-actions {
        display: flex !important;
        flex-wrap: nowrap !important;

        width: 100% !important;
        gap: 18px !important;

        margin: 30px auto 0 !important;
        padding: 0 !important;
    }


    button.lavera-cart-confirm,
    button.lavera-cart-cancel {
        flex: 1 !important;
        min-width: 0 !important;

        border: none !important;
        border-radius: 18px !important;

        padding: 18px 10px !important;
        margin: 0 !important;

        cursor: pointer !important;
        transition: all 0.3s ease !important;

        box-shadow: none !important;
    }

    button.lavera-cart-confirm {
        background: linear-gradient(
            135deg,
            #e99bb2,
            #c78973
        ) !important;

        color: #ffffff !important;

        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 18px !important;
        font-weight: 700 !important;
    }

    button.lavera-cart-confirm:hover {
        transform: translateY(-2px);

        box-shadow: 0 6px 18px
            rgba(199, 137, 115, 0.1) !important;
    }

    button.lavera-cart-cancel {
        background: #fce6ee !important;
        color: #b66e85 !important;

        font-family: Arial, sans-serif !important;
        font-size: 16px !important;
        font-weight: 600 !important;
    }

    button.lavera-cart-cancel:hover {
        background: #f8d9e5 !important;
        transform: translateY(-2px);
    }

    .swal2-container.lavera-cart-backdrop {
        backdrop-filter: blur(6px) !important;
        -webkit-backdrop-filter: blur(6px) !important;
    }

    @media (max-width: 480px) {

        .swal2-popup.lavera-cart-popup {
            padding: 30px 22px !important;
            border-radius: 28px !important;
        }

        .lavera-cart-icon {
            width: 85px;
            height: 85px;
            margin-bottom: 20px;
        }

        .lavera-cart-icon i {
            font-size: 32px !important;
        }

        .lavera-cart-heading {
            font-size: 28px;
        }

        .lavera-cart-message {
            font-size: 18px;
        }

        .swal2-actions.lavera-cart-actions {
            gap: 10px !important;
            margin-top: 25px !important;
        }

        button.lavera-cart-confirm,
        button.lavera-cart-cancel {
            font-size: 14px !important;
            padding: 16px 8px !important;
        }
    }

</style>
<?php if($this->session->flashdata('cart_success')): ?>
<script>
    document.addEventListener('DOMContentLoaded', function(){

        Swal.fire({

            html: `
                <div class="lavera-cart-icon">

                    <i class="fa-solid fa-bag-shopping"></i>

                </div>

                <h2 class="lavera-cart-heading">
                    Added to Cart!
                </h2>

                <p class="lavera-cart-message">
                    Produk berhasil ditambahkan ke
                    keranjang belanja kamu.
                </p>
            `,

            showConfirmButton: true,
            showCancelButton: true,

            confirmButtonText: 'Lihat Keranjang',
            cancelButtonText: 'Lanjut Belanja',

            reverseButtons: true,

            buttonsStyling: false,

            allowOutsideClick: false,
            allowEscapeKey: true,

            focusConfirm: false,
            focusCancel: false,

            backdrop: 'rgba(186, 137, 120, 0.25)',

            customClass: {

                container: 'lavera-cart-backdrop',

                popup: 'lavera-cart-popup',

                htmlContainer: 'lavera-cart-content',

                actions: 'lavera-cart-actions',

                confirmButton: 'lavera-cart-confirm',

                cancelButton: 'lavera-cart-cancel'

            }

        }).then(function(result){

            if(result.isConfirmed){

                window.location.href =
                    <?= json_encode(base_url('cart')); ?>;

            }

        });

    });

</script>
<?php endif; ?>

<?php if ($this->session->flashdata('order_success_id')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            Swal.fire({

                html: `
                    <div class="lavera-cart-icon">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div class="lavera-cart-heading">
                        Order Successful!
                    </div>

                    <div class="lavera-cart-message">
                        Pesanan kamu berhasil dibuat.
                        Silakan lakukan pembayaran untuk
                        melanjutkan proses pesanan.
                    </div>
                `,

                showConfirmButton: true,
                showCancelButton: false,

                confirmButtonText: 'Lihat Invoice',

                buttonsStyling: false,
                allowOutsideClick: false,
                allowEscapeKey: false,

                backdrop: 'rgba(186, 137, 120, 0.25)',

                customClass: {
                    container: 'lavera-cart-backdrop',
                    popup: 'lavera-cart-popup',
                    htmlContainer: 'lavera-cart-content',
                    actions: 'lavera-cart-actions',
                    confirmButton: 'lavera-cart-confirm'
                }

            }).then(function (result) {

                if (result.isConfirmed) {

                    window.location.href = <?= json_encode(
                        site_url(
                            'pesanan/invoice_pakaian_jadi/' .
                            (int) $this->session->flashdata('order_success_id')
                        )
                    ); ?>;

                }

            });

        });
    </script>
<?php endif; ?>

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


</body>
</html>