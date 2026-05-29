<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .complain-container {
        max-width: 100vw;
        margin: -32px 0 0 20px;
        padding: 30px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .complain-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #343a40;
    }

    .form-label {
        font-weight: 500;
    }

    .form-control,
    .form-control-file {
        border-radius: 8px;
        padding: 10px;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    .note {
        font-size: 14px;
        color: #6c757d;
        margin-top: 5px;
    }

    /* Responsif */
    @media (max-width: 767px) {
        .complain-container {
            padding: 20px;
            margin: 20px;
        }
    }
</style>

<div class="complain-container">
    <a href="<?= base_url('tenant/komplain') ?>" class="btn text-dark mb-3">
        <div class="d-flex align-items-center g-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-history">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 8l0 4l2 2" />
                <path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5" />
            </svg>
            <span class="ms-1 font-monospace">Riwayat Komplain</span>
        </div>
    </a>

    <h2>Ajukan Komplain</h2>
    <form action="<?= base_url('tenant/submit_komplain') ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <p><b>ID Tenant:</b> <?= session()->get('id_tenant') ?></p>
            <input type="hidden" name="id_tenant" value="<?= session()->get('id_tenant') ?>">

        </div>
        <div class="mb-3">
            <label for="kerusakan" class="form-label">Deskripsi Kerusakan</label>
            <textarea class="form-control" id="kerusakan" name="kerusakan" rows="4" placeholder="Pintu gerbang - copot dan tidak dapat dipasang" required></textarea>
        </div>
        <div class="mb-3">
            <label for="foto" class="form-label">Upload Bukti Foto (Max 3)</label>
            <input class="form-control" type="file" id="foto" name="foto[]"
                accept="image/*" multiple required>
            <div class="form-text text-muted">Maksimal 3 foto</div>
        </div>
        <div class="mb-3">
            <label for="waktu_perbaikan" class="form-label">Waktu/Tanggal yang Dimungkinkan untuk Perbaikan</label>
            <input type="datetime-local" class="form-control" id="waktu_perbaikan" name="waktu_perbaikan">
            <div class="note">Opsional: Pilih waktu yang paling sesuai untuk perbaikan.</div>
        </div>
        <button type="submit" class="btn btn-success btn-submit">Kirim Komplain</button>
    </form>
</div>



<script>
    document.getElementById("foto").addEventListener("change", function() {
        let files = this.files;

        if (files.length > 3) {
            alert("Maksimal hanya boleh upload 3 foto!");
            this.value = ""; // reset input
            return;
        }
    });
</script>

<?= $this->endSection() ?>