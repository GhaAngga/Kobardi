<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>
<style>
    .hero-image-info {
        flex-wrap: wrap;
        justify-content: center;
        background:
            linear-gradient(135deg, rgba(135, 214, 177, 0.9), rgba(164, 189, 228, 0.9)),
            url("<?= base_url('assets/images/gambarContoh.jpg') ?>") center/cover no-repeat;
        border-radius: 14px;
        box-sizing: border-box;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .hero-image-info img {
        display: block;
        width: 100%;
        max-width: 410px;
        height: auto;
        border-radius: 8px;
        margin: 10px auto;
    }

    .headlineInfo {
        font-size: 28px;
        font-weight: 700;
        padding: 25px;
        border-radius: 14px;
        color: white;
        background:
            linear-gradient(135deg, rgba(25, 135, 84, 0.9), rgba(13, 110, 253, 0.9)),
            url("<?= base_url('assets/images/gambarContoh.jpg') ?>") center/cover no-repeat;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        margin-bottom: 25px;
        letter-spacing: 1px;
    }



    @media (max-width: 767px) {
        .hero-image-info {
            flex-direction: column;
            /* padding: 20px 10px; */
        }

        .hero-image-info img {
            max-width: 100%;
        }




    }

    /* Tablet */
    @media (min-width: 768px) and (max-width: 991px) {
        .hero-image-info img {
            max-width: 100%;
        }
    }

    /* Laptop */
    @media (min-width: 992px) and (max-width: 1199px) {}

    /* Desktop */
    @media (min-width: 1200px) {}
</style>


<h1 class="headlineInfo font-monospace text-center">INFORMASI KOBARDI</h1>
<div class="hero-image-info d-flex border" style=" padding: 15px 10px;">
    <img src="<?= base_url('assets/images/posterAturan.png') ?>" alt="Hero Image">
    <img src="<?= base_url('assets/images/posterAturan.png') ?>" alt="Hero Image">
    <img src="<?= base_url('assets/images/posterAturan.png') ?>" alt="Hero Image">
</div>
<?= $this->endSection() ?>