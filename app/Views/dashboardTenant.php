<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>

<style>
    .hero-section {
        /* border: 1px solid; */
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-evenly;
        gap: 20px;
        padding: 30px 20px;
    }

    .hero-text h2 {
        font-size: 36px;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .hero-image img {
        display: block;
        width: 100%;
        max-width: 400px;
        height: auto;
        border-radius: 10px;
        margin: -10px auto 0;
    }

    /* Untuk layar kecil / handphone */
    @media (max-width: 767px) {
        .hero-section {
            flex-direction: column;
            padding: 20px 10px;
        }

        .hero-text {
            width: 100%;
        }


        .hero-text h2 {
            font-size: 18px;
            text-align: center;
        }

        .hero-image img {
            width: 90%;
            margin: 0 auto;
        }

        .hero-text .btn {
            display: block !important;
            text-align: center !important;
            margin: 10px auto !important
        }
    }

    /* Tablet */
    @media (min-width: 768px) and (max-width: 991px) {
        .hero-text .btn {
            margin: -15px auto 10px !important
        }
    }

    /* Laptop */
    @media (min-width: 992px) and (max-width: 1199px) {}

    /* Desktop */
    @media (min-width: 1200px) {}
</style>

<div class="hero-section">

    <!-- Teks sambutan -->
    <div class="hero-text">
        <h2 class="fst-italic">
            Hallo <span class="text-success"><?= esc($tenant['nama']) ?></span><br> selamat datang di Kobardi.
        </h2>
        <a href="<?= base_url('tenant/informasi') ?>" class="btn btn-outline-success px-4 py-3" role="button">
            <div class=" d-flex align-items-center text-center mx-auto font-monospace">
                <div class="text-center" style="width: 100%;">
                    Lihat Informasi Kobardi Yuk
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-speakerphone">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M18 8a3 3 0 0 1 0 6" />
                    <path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5" />
                    <path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v12.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1h8" />
                </svg>
            </div>
        </a>
    </div>

    <!-- Gambar -->
    <div class="hero-image ">
        <img src="<?= base_url('assets/images/hiroTenant.jpg') ?>" alt="Hero Image">
    </div>

    <!-- Teks tambahan
    <div class="hero-text">
        <h2 class="font-monospace">
            "Jika ada kendala atau kerusakan mengenai kamar yang kamu tempati, jangan sungkan ajukan komplain untuk perbaikan yaa.
            Terakhir jangan lupa juga untuk bayar tagihan tepat waktu selalu"
        </h2>
    </div> -->

</div>

<?= $this->endSection() ?>