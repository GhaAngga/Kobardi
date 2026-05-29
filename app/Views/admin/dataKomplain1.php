<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-5" style="padding: 0; margin: 0;">
    <h2 class="mb-4">Data Komplain</h2> <!-- <div class="search-box" style="max-width: 40%; margin:-20px 0 30px ;"> <input type="text" class="form-control" id="searchInput" placeholder="Cari nama produk..."> </div> --> <!-- Tabel Produk dalam wrapper untuk responsivitas -->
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
                <?php foreach ($komplain as $k): ?>
                    <tr>
                        <td><?= $k['id_komplain'] ?></td>
                        <td><?= $k['nama'] ?></td>
                        <td><?= $k['deskripsi'] ?></td>
                        <td><?= $k['status_komplain'] ?></td>
                        <td>
                            <button class="btn btn-success btn-detail"
                                data-id="<?= $k['id_komplain'] ?>"
                                data-deskripsi="<?= esc($k['deskripsi']) ?>"
                                data-tgl="<?= esc($k['tgl_komplain']) ?>"
                                data-waktu="<?= esc($k['waktu_perbaikan']) ?>"
                                data-status="<?= esc($k['status_komplain']) ?>"
                                data-file='<?= htmlspecialchars(json_encode($files_by_komplain[(string)$k["id_komplain"]] ?? []), ENT_QUOTES, "UTF-8") ?>'
                                data-bs-toggle="modal" data-bs-target="#modalDetail">
                                Detail
                            </button>

                            <button class="btn btn-danger btn-hapus" data-id="<?= $k['id_komplain'] ?>" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"> Hapus </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white" id="confirmDeleteModalLabel">Konfirmasi Hapus!</h5> <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body"> Apakah kamu yakin ingin menghapus data ini? </div>
            <div class="modal-footer"> <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button> </div>
        </div>
    </div>
</div>



<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalTambahKamarLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalDetailTitle">Data Komplain</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="container-fluid py-4">

                    <!-- Breadcrumb / Title -->
                    <div class="mb-4">
                        <h2 class="fw-bold">Menampilkan Data Komplain</h2>
                    </div>

                    <!-- Gambar / Carousel -->
                    <div class="text-center" id="img-tentangKami" style="padding: 20px; z-index: 1;">
                        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">

                            <!-- Indicators -->
                            <div class="carousel-indicators" id="carousel-indicators"></div>

                            <!-- Slides -->
                            <div class="carousel-inner rounded" id="carousel-slides"></div>

                            <!-- Controls -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Informasi -->
                    <div class="mt-4 position-relative">
                        <h5 class="fw-bold mb-3 d-flex justify-content-between align-items-center">
                            <span>Informasi</span>
                        </h5>

                        <!-- Grid Info -->
                        <div class="row g-3">
                            <!-- Deskripsi Kerusakan -->
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Deskripsi Kerusakan</small>
                                    <div class="fw-semibold fs-6" id="detail-deskripsi"></div>
                                </div>
                            </div>

                            <!-- Tanggal Pengajuan Komplain -->
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Tanggal Pengajuan Komplain</small>
                                    <div class="fw-semibold fs-6" id="detail-tgl"></div>
                                </div>
                            </div>

                            <!-- Tanggal Dimungkinkan Perbaikan -->
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Tanggal Dimungkinkan Perbaikan</small>
                                    <div class="fw-semibold fs-6" id="detail-waktu"></div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-12">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Status</small>
                                    <div class="fw-semibold fs-6 d-flex justify-content-between align-items-center">
                                        <span id="status-text"></span>
                                        <button id="btn-edit" class="btn btn-danger btn-sm px-2 py-1 d-flex align-items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                <path d="M16 5l3 3" />
                                            </svg>
                                            Perbarui
                                        </button>
                                    </div>

                                    <!-- Inline Select -->
                                    <div id="status-edit" class="mt-2 d-none">
                                        <form action="<?= base_url('tenant/update_status') ?>" method="post" class="d-flex gap-2">
                                            <select class="form-select form-select-sm" name="status" required>
                                                <option value="Menunggu">Menunggu</option>
                                                <option value="Sedang Diperbaiki">Sedang Diperbaiki</option>
                                                <option value="Perbaikan Selesai" selected>Perbaikan Selesai</option>
                                            </select>
                                            <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                                            <button type="button" id="btn-cancel" class="btn btn-secondary btn-sm">Batal</button>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- End Status -->

                        </div> <!-- End Grid Info -->
                    </div> <!-- End Informasi -->

                </div> <!-- End Container -->
            </div> <!-- End Modal Body -->

        </div> <!-- End Modal Content -->
    </div> <!-- End Modal Dialog -->
</div> <!-- End Modal -->



<script>
    // script untuk mengisi data di modal detail
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {

            const files = JSON.parse(this.dataset.file);

            const indicators = document.getElementById('carousel-indicators');
            const slides = document.getElementById('carousel-slides');

            indicators.innerHTML = '';
            slides.innerHTML = '';

            files.forEach((f, index) => {
                indicators.innerHTML += `
                <button type="button" data-bs-target="#carouselExampleIndicators"
                    data-bs-slide-to="${index}" class="${index == 0 ? 'active' : ''}">
                </button>
            `;

                slides.innerHTML += `
                <div class="carousel-item ${index == 0 ? 'active' : ''}"
                     style="background-image: url('/uploads/komplain/${f.nama_file}');
                            background-size: cover;
                            background-position: center;
                            height: 450px;">
                </div>
            `;
            });

            // data tulisan
            document.getElementById('detail-deskripsi').innerText = this.dataset.deskripsi;
            document.getElementById('detail-tgl').innerText = this.dataset.tgl;
            document.getElementById('detail-waktu').innerText = this.dataset.waktu;
            document.getElementById('status-text').innerText = this.dataset.status;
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