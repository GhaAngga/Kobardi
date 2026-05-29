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
        <h2 class="fw-bold">Menambahkan Data Kamar</h2>
        <p class="text-muted">Lengkapi informasi untuk menambahkan data kamar baru</p>
    </div> <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" id="createTab" role="tablist">
        <li class="nav-item" role="presentation"> <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab"> Informasi Umum </button> </li>
        <li class="nav-item" role="presentation"> <button class="nav-link" id="tab2-tab" data-bs-toggle="tab" data-bs-target="#uploadGambar" type="button" role="tab"> Upload Gambar Pendukung </button> </li>

    </ul> <!-- Form -->
    <form action="<?= base_url('admin/kamar/store') ?>" method="post" enctype="multipart/form-data">
        <div class="tab-content" id="createTabContent"> <!-- Informasi Umum -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="mb-3"> <label for="no_kamar" class="form-label">Kamar (No) *</label> <input type="number" class="form-control" id="no_kamar" name="no_kamar" required placeholder="Contoh: 1"> </div>
                <!-- Upload -->
                <div class="mb-3"> <label for="kategori" class="form-label">Kategori *</label> <select class="form-select" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori Kamar --</option>
                        <option value="atas">Atas</option>
                        <option value="bawah">Bawah</option>
                    </select> </div>
                <div class="mb-3"> <label for="deskripsi" class="form-label">Deskripsi *</label> <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Masukkan deskripsi untuk data kamar..." required></textarea> </div>
                <!-- Description -->
                <!-- Price -->
                <div class="mb-3"> <label for="harga" class="form-label">Harga (IDR/bln) *</label> <input type="number" class="form-control" id="harga" name="harga_sewa" placeholder="Contoh: 300000" required> </div>

                <div class="mb-3"> <label for="status" class="form-label">Status *</label> <select class="form-select" id="status" name="status_kamar" required>
                        <option value="">-- Pilih status Kamar --</option>
                        <option value="kosong">Kosong</option>
                        <option value="terisi">Terisi</option>
                    </select> </div>

                <label class="form-label">Fasilitas Umum</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Kamar Mandi Umum" id="f1">
                    <label class="form-check-label" for="f1">Kamar Mandi Umum</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Wifi" id="f2">
                    <label class="form-check-label" for="f2">Wifi</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Parkir Motor" id="f3">
                    <label class="form-check-label" for="f3">Parkir Motor</label>
                </div>
            </div>
            <div class="tab-pane fade" id="uploadGambar" role="tabpanel">
                <div class="mb-3"> <label for="thumbnail" class="form-label">Thumbnail *</label> <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                    <div class="form-text">Drag & drop atau pilih thumbnail untuk gambar utama</div>
                </div>

                <!-- Galeri -->
                <div class="mb-3">
                    <label for="img_kamar" class="form-label">Galeri/Foto Tambahan *</label>
                    <input class="form-control" type="file" id="img_kamar" name="img_kamar[]" multiple>
                    <div class="form-text">Pilih lebih dari 1 file untuk dijadikan Galeri </div>
                </div>

            </div>

        </div>
        <div class="d-flex gap-2 mt-4"> <button type="submit" class="btn btn-primary">Submit</button>
            <a href="<?= base_url('admin/kamar') ?>" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>









<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const thumbnail = document.getElementById('thumbnail');
        const img_kamar = document.getElementById('img_kamar');

        // kalau belum isi gambar utama/thumbnail
        if (!thumbnail.value) {
            e.preventDefault();
            alert('Gambar utama wajib diisi!');
            thumbnail.focus();
            return;
        }

        // kalau belum isi galeri
        if (!img_kamar.files.length) {
            e.preventDefault();
            alert('Semua gambar wajib diunggah!');
            img_kamar.focus();
            return;
        }
    });
</script>


<?= $this->endSection() ?>