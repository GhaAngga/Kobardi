<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .komplain-card {
        border: 1px solid black;
        background: #fff;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .komplain-row {
        display: flex;
        justify-content: space-around;
        gap: 20px;
        flex-wrap: wrap;
    }

    .komplain-left {
        flex: 1 1 50%;
    }

    .komplain-right {
        flex: 1 1 45%;
        display: flex;
        flex-wrap: wrap;
        align-items: center !important;
        gap: 10px;
    }

    .komplain-status {
        font-weight: 600;
        padding: 1.2px 8px;
        border-radius: 8px;
        font-size: 14px;
        display: inline-block;
    }

    .pending {
        background: #FFF4CC;
        color: #A67C00;
    }

    .process {
        background: #D6F1FF;
        color: #0077A8;
    }

    .done {
        background: #D8F3DC;
        color: #1B6B31;
    }

    .komplain-right {
        flex: 1 1 35%;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 6px;

    }


    .komplain-right img {
        width: 100%;
        max-width: 200px;
        /* batas lebar */
        max-height: 150px;
        /* batas tinggi */
        object-fit: cover;
        /* biar rapi */
        border-radius: 10px;
        border: 2px solid #eee;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);

    }

    .img-box {
        display: flex;
        justify-content: center;
        align-items: center;
    }



    h2 {
        margin-bottom: 30px;
        font-weight: 600;
        color: #333;
    }

    @media(max-width: 768px) {
        .komplain-right {
            grid-template-columns: 1fr !important;
        }

        .komplain-right img {
            width: 100%;
            max-width: 100% !important;
            /* biar nggak ke-150px lagi */
            max-height: none;
            aspect-ratio: 1/1;
            /* biar kotak tetap rapi */
            object-fit: cover;
        }

        .komplain-left {
            flex: 1 1 60%;
        }

        .komplain-right {
            flex: 1 1 35%;
            display: flex;
            flex-wrap: wrap;
            align-items: center !important;
            gap: 10px;
        }
    }
</style>

<div class="container" style="margin-top: -36px;">
    <h2 class="text-center">Riwayat Komplain</h2>

    <?php if (empty($komplain)) : ?>
        <div class="text-center fst-italic" style="margin-bottom: 20px; margin-top: 100px;">"Kamu belum pernah mengajukan komplain"</div>
    <?php endif; ?>

    <?php foreach ($komplain as $k): ?>
        <div class="komplain-card">

            <div class="komplain-row">

                <!-- ========================= KIRI (DATA) ========================= -->
                <div class="komplain-left">

                    <p><b>ID Komplain:</b> <?= $k['id_komplain'] ?></p>

                    <p><b>Deskripsi:</b> <?= esc($k['deskripsi']) ?></p>

                    <p><b>Tgl & Waktu Komplain:</b>
                        <?= date('d-m-Y, \P\u\k\u\l H:i', strtotime($k['tgl_komplain'])) ?> WIB
                    </p>

                    <p><b>Tgl & Waktu Perbaikan:</b>
                        <?= $k['waktu_perbaikan']
                            ? date('d-m-Y, \P\u\k\u\l H:i', strtotime($k['waktu_perbaikan'])) . ' WIB'
                            : 'Belum ditentukan' ?>
                    </p>


                    <p><b>Status:</b>
                        <?php
                        $status = strtolower($k['status_komplain']);

                        if ($status == 'pending' || $status == 'menunggu') {
                            $label = 'pending';
                        } elseif ($status == 'diproses' || $status == 'sedang diperbaiki') {
                            $label = 'process';
                        } else {
                            $label = 'done';
                        }


                        ?>
                        <span class="komplain-status <?= $label ?>">
                            <?= $k['status_komplain'] ?>
                        </span>
                    </p>

                </div>

                <!-- ========================= KANAN (FOTO) ========================= -->
                <div class="komplain-right">
                    <?php if (!empty($k['files'])): ?>
                        <?php foreach ($k['files'] as $img): ?>
                            <div class="img-box">
                                <img src="<?= base_url('uploads/komplain/' . $img['nama_file']) ?>">
                            </div>
                        <?php endforeach ?>
                    <?php else: ?>
                        <p class="text-muted">Tidak ada foto.</p>
                    <?php endif ?>
                </div>


            </div>

        </div>
    <?php endforeach ?>

    <div class="text-center mt-2 mb-4">
        <a href="<?= base_url('tenant/ajukanKomplain') ?>" class="btn btn-success" style="width: 240px; font-size: 16px; border-radius: 10px;">
            Kembali
        </a>
    </div>

</div>

<?= $this->endSection() ?>