<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<style>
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

    .modal .carousel-control-prev,
    .modal .carousel-control-next {
        z-index: 2000;
    }

    .modal .carousel-control-prev-icon,
    .modal .carousel-control-next-icon {
        filter: invert(1);
    }
</style>

<div class="container " style="padding: 0; margin: 0;">
    <div class="d-flex flex-column align-items-center mb-4" style="gap: 10px;">
        <h2>Data Komplain</h2>

        <form action="<?= base_url('admin/data-komplain') ?>" method="get" class="d-flex align-items-center gap-2">
            <label for="status_filter" class="mb-0">Filter Status:</label>
            <select name="status" id="status_filter" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="Menunggu" <?= isset($_GET['status']) && $_GET['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                <option value="Sedang diperbaiki" <?= isset($_GET['status']) && $_GET['status'] == 'Sedang diperbaiki' ? 'selected' : '' ?>>Sedang diperbaiki</option>
                <option value="Perbaikan Selesai" <?= isset($_GET['status']) && $_GET['status'] == 'Perbaikan Selesai' ? 'selected' : '' ?>>Perbaikan Selesai</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        </form>
    </div>


    <!-- Tabel Produk dalam wrapper untuk responsivitas -->
    <div class="table-responsive">
        <table class="table" id="produkTable">
            <thead class="table-light">
                <tr>
                    <th>ID Komplain</th>
                    <th>Nama Tenant</th>
                    <th>Deskripsi Kerusakan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($komplain)): ?>
                    <?php foreach ($komplain as $k): ?>
                        <tr>
                            <td><?= $k['id_komplain'] ?></td>
                            <td><?= $k['nama'] ?></td>
                            <td><?= $k['deskripsi'] ?></td>
                            <td>
                                <?php
                                $status = $k['status_komplain'];
                                $badgeClass = '';
                                if ($status === 'Menunggu') {
                                    $badgeClass = 'pending';
                                } elseif ($status === 'Sedang diperbaiki') {
                                    $badgeClass = 'process';
                                } elseif ($status === 'Perbaikan Selesai') {
                                    $badgeClass = 'done';
                                } else {
                                    $badgeClass = 'bg-secondary text-white';
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $status ?></span>
                            </td>

                            <td>
                                <button class="btn btn-success btn-detail"
                                    data-id="<?= $k['id_komplain'] ?>"
                                    data-deskripsi="<?= htmlspecialchars($k['deskripsi'], ENT_QUOTES) ?>"
                                    data-tgl="<?= $k['tgl_komplain'] ?>"
                                    data-waktu="<?= $k['waktu_perbaikan'] ?>"
                                    data-status="<?= $k['status_komplain'] ?>"
                                    data-file='<?= htmlspecialchars(json_encode(array_map(fn($f) => base_url("uploads/komplain/" . $f["nama_file"]), $k["files"])), ENT_QUOTES, 'UTF-8') ?>'
                                    data-bs-toggle="modal" data-bs-target="#modalDetail">
                                    Detail
                                </button>

                                <button class="btn btn-danger btn-hapus"
                                    data-id="<?= $k['id_komplain'] ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal">
                                    Hapus
                                </button>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Data komplain kosong</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Modal Detail Komplain -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalTambahKamarLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalDetailTitle">Data Komplain <span id="idKomplain" class="text-success"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid py-4">
                    <div class="mb-0">
                        <h2 class="fw-bold">Menampilkan Data Komplain</h2>
                    </div>

                    <!-- Carousel Gambar -->
                    <div class="text-center" id="img-tentangKami" style="padding: 20px; z-index: 1;">
                        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                            <!-- INDICATORS -->
                            <div class="carousel-indicators" id="carousel-indicators"></div>

                            <!-- SLIDES -->
                            <div class="carousel-inner rounded" id="carousel-slides"></div>

                            <!-- CONTROL -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Informasi Komplain -->
                    <div class="mt-4 position-relative">
                        <h5 class="fw-bold mb-3">Informasi</h5>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Deskripsi Kerusakan</small>
                                    <div class="fw-semibold fs-6" id="detail-deskripsi"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Tanggal & Waktu Komplain</small>
                                    <div class="fw-semibold fs-6" id="detail-tgl"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Tanggal dimungkinkan Perbaikan</small>
                                    <div class="fw-semibold fs-6" id="detail-waktu"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Status</small>
                                    <div class="fw-semibold fs-6 d-flex justify-content-between align-items-center">
                                        <span id="status-text"></span>
                                        <button id="btn-edit" class="btn btn-danger btn-sm px-2 py-1 d-flex align-items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-edit">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                <path d="M16 5l3 3" />
                                            </svg>
                                            Perbarui
                                        </button>
                                    </div>

                                    <!-- Inline Select untuk update status -->
                                    <div id="status-edit" class="mt-2 d-none">
                                        <form action="<?= base_url('admin/komplain/updateStatusKomplain') ?>" method="post" class="d-flex gap-2">
                                            <input type="hidden" name="id_komplain" id="modal-id-komplain" value="">
                                            <select class="form-select form-select-sm" name="status_komplain" required>
                                                <option value="Menunggu">Menunggu</option>
                                                <option value="Sedang Diperbaiki">Sedang Diperbaiki</option>
                                                <option value="Perbaikan Selesai">Perbaikan Selesai</option>
                                            </select>
                                            <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                                            <button type="button" id="btn-cancel" class="btn btn-secondary btn-sm">Batal</button>
                                        </form>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END Informasi -->
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Apakah kamu yakin ingin menghapus data <strong><span id="deleteId"></span></strong> ini?

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
            </div>
        </div>
    </div>
</div>
<script>
    function formatTanggalWIB(datetime) {
        if (!datetime) return 'Belum ditentukan';

        const date = new Date(datetime);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');

        return `${day}-${month}-${year}, Pukul ${hours}:${minutes} WIB`;
    }

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {
            let files = [];
            try {
                files = JSON.parse(this.dataset.file);
            } catch (e) {
                files = [];
            }

            const indicators = document.getElementById('carousel-indicators');
            const slides = document.getElementById('carousel-slides');

            indicators.innerHTML = '';
            slides.innerHTML = '';

            if (files.length === 0) {
                slides.innerHTML = `
                <div class="carousel-item active">
                    <div class="d-flex justify-content-center align-items-center" style="height:450px; background:#f0f0f0;">
                        <span class="text-muted">Tidak ada gambar</span>
                    </div>
                </div>
            `;
            } else {
                files.forEach((f, index) => {
                    indicators.innerHTML += `
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="${index}" class="${index === 0 ? 'active' : ''}"></button>
                `;
                    slides.innerHTML += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="${f}" class="d-block w-100" style="height:550px; object-fit:contain;">
                    </div>
                `;
                });
            }

            document.getElementById('detail-deskripsi').innerText = this.dataset.deskripsi;
            document.getElementById('detail-tgl').innerText = formatTanggalWIB(this.dataset.tgl);
            document.getElementById('detail-waktu').innerText = formatTanggalWIB(this.dataset.waktu);
            document.getElementById('status-text').innerText = this.dataset.status;
            document.getElementById('idKomplain').innerText = this.dataset.id;

            // set value hidden input untuk form update
            document.getElementById('modal-id-komplain').value = this.dataset.id;

            // set value select sesuai status
            const select = document.querySelector('select[name="status_komplain"]');
            select.value = this.dataset.status;
        });
    });

    // button Konfirmasi delete
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            // Set ID di modal
            document.getElementById('deleteId').innerText = id;

            // Update tombol konfirmasi hapus
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.onclick = function() {
                window.location.href = "<?= base_url('admin/komplain/delete') ?>/" + id;
            };
        });
    });


    document.getElementById("btn-edit").addEventListener("click", function() {
        document.getElementById("status-text").classList.add("d-none");
        document.getElementById("btn-edit").classList.add("d-none");
        document.getElementById("status-edit").classList.remove("d-none");
    });

    document.getElementById("btn-cancel").addEventListener("click", function() {
        document.getElementById("status-text").classList.remove("d-none");
        document.getElementById("btn-edit").classList.remove("d-none");
        document.getElementById("status-edit").classList.add("d-none");
    });
</script>

<?= $this->endSection() ?>