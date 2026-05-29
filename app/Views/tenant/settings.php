<?= $this->extend('layoutTenant') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h4>Pengaturan Tenant</h4>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('/tenant/update-settings') ?>" method="post">
        <?= csrf_field() ?>

        <!-- USERNAME -->
        <div class="mb-3 mt-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                class="form-control"
                value="<?= esc($tenant['username']) ?>"
                readonly>

            <small class="text-muted">
                <i>Username terhubung dengan nomor WhatsApp dan tidak dapat diubah.</i>
            </small>
        </div>



        <?php
        /** @var \CodeIgniter\Validation\Validation|null $validation */
        $validation = session()->getFlashdata('validation');
        ?>


        <div class="mb-3">
            <label>Password Baru</label>
            <input
                type="password"
                name="password"
                class="form-control <?= ($validation && $validation->hasError('password')) ? 'is-invalid' : '' ?>"
                value="<?= old('password') ?>">

            <?php if ($validation && $validation->hasError('password')): ?>
                <div class="invalid-feedback">
                    <?= $validation->getError('password') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label>Ulangi Password Baru</label>
            <input
                type="password"
                name="password_confirm"
                class="form-control <?= ($validation && $validation->hasError('password_confirm')) ? 'is-invalid' : '' ?>">

            <?php if ($validation && $validation->hasError('password_confirm')): ?>
                <div class="invalid-feedback">
                    <?= $validation->getError('password_confirm') ?>
                </div>
            <?php endif; ?>
        </div>


        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>
    </form>
</div>

<?= $this->endSection() ?>