<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<!-- ======== Preloader =========== -->
<div id="preloader" style="display: flex; align-items: center; justify-content: center; position: fixed; z-index: 9999; background: #fff; top: 0; left: 0; width: 100%; height: 100%;">
    <div class="text-center">
        <img src="<?= base_url('assets/images/logo/logo1-removebg.png') ?>" class="spinner-grow spinner-bg" role="status" alt="Logo" style="width: 80px; height: auto; ">
        <div class="mt-2 fw-bold">Mohon tunggu…</div>
    </div>
</div>

<div class="container-fluid py-4"> <!-- Breadcrumb -->

    <div class="mb-4">
        <h2 class="fw-bold">Mengedit Data Kamar</h2>
        <p class="text-muted">Pastikan untuk menyimpan data kamar terbaru</p>
    </div> <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" id="createTab" role="tablist">
        <li class="nav-item" role="presentation"> <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab"> Informasi Umum </button> </li>
        <li class="nav-item" role="presentation"> <button class="nav-link" id="tab2-tab" data-bs-toggle="tab" data-bs-target="#uploadGambar" type="button" role="tab"> Upload Gambar Pendukung </button> </li>

    </ul> <!-- Form -->
    <form action="<?= base_url('admin/kamar/update/' . $kamar['id_kamar']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="tab-content" id="editTabContent">
            <!-- TAB 1: Informasi Umum -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">

                <div class="mb-3">
                    <label for="no_kamar" class="form-label">Kamar (No) *</label>
                    <input type="number" class="form-control" id="no_kamar" name="no_kamar"
                        value="<?= $kamar['no_kamar'] ?>" required placeholder="Contoh: 1">
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori *</label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori Kamar --</option>
                        <option value="atas" <?= $kamar['kategori'] == 'atas' ? 'selected' : '' ?>>Atas</option>
                        <option value="bawah" <?= $kamar['kategori'] == 'bawah' ? 'selected' : '' ?>>Bawah</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi *</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= $kamar['deskripsi'] ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="harga_sewa" class="form-label">Harga (IDR/bln) *</label>
                    <input type="number" class="form-control" id="harga_sewa" name="harga_sewa"
                        value="<?= $kamar['harga_sewa'] ?>" placeholder="Contoh: 300000" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">status *</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="">-- Pilih status Kamar --</option>
                        <option value="kosong" <?= $kamar['status_kamar'] == 'kosong' ? 'selected' : '' ?>>Kosong</option>
                        <option value="terisi" <?= $kamar['status_kamar'] == 'terisi' ? 'selected' : '' ?>>Terisi</option>
                    </select>
                </div>

                <label class="form-label">Fasilitas Umum</label>
                <?php
                // $fasilitas_tersimpan = explode(',', $kamar['fasilitas']);
                $fasilitas_tersimpan = array_map('trim', explode(',', $kamar['fasilitas']));

                ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Kamar Mandi Umum" id="f1"
                        <?= in_array('Kamar Mandi Umum', $fasilitas_tersimpan) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="f1">Kamar Mandi Umum</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Wifi" id="f2"
                        <?= in_array('Wifi', $fasilitas_tersimpan) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="f2">Wifi</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Parkir Motor" id="f3"
                        <?= in_array('Parkir Motor', $fasilitas_tersimpan) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="f3">Parkir Motor</label>
                </div>

            </div>

            <!-- TAB 2: Upload Gambar -->
            <div class="tab-pane fade" id="uploadGambar" role="tabpanel">

                <div class="mb-3">
                    <label for="thumbnail" class="form-label">Thumbnail *</label>
                    <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                    <?php if (!empty($kamar['thumbnail'])): ?>
                        <div class="mt-2">
                            <img src="<?= base_url('uploads/kamar/thumbnail/' . $kamar['thumbnail']) ?>" alt="Thumbnail" width="120" class="rounded">
                            <p class="form-text text-muted">Thumbnail saat ini</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="img_kamar" class="form-label">Galeri/Foto Tambahan *</label>
                    <input class="form-control" type="file" id="img_kamar" name="img_kamar[]" multiple>
                    <?php if (!empty($gambar_kamar)): ?>
                        <div class="mt-3 d-flex flex-wrap gap-2">
                            <?php foreach ($gambar_kamar as $img): ?>
                                <img src="<?= base_url('uploads/kamar/galeri/' . trim($img)) ?>" width="100" class="rounded border">
                            <?php endforeach; ?>

                        </div>
                        <p class="form-text text-muted">Galeri saat ini</p>
                    <?php else: ?>
                        <p class="text-muted mt-2">Belum ada galeri yang diunggah.</p>
                    <?php endif; ?>
                </div>


            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('admin/kamar') ?>" class="btn btn-light">Cancel</a>
        </div>
    </form>

</div>









<script>

</script>


<?= $this->endSection() ?>