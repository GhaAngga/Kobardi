<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>



<div class="container mt-5" style="padding: 0; margin: 0;">
    <h2 class="mb-4">Data Pengajuan Sewa</h2>
    <!-- <div class="search-box" style="max-width: 40%;
         margin:-20px 0 30px ;">
      <input type="text" class="form-control" id="searchInput" placeholder="Cari nama produk...">
   </div> -->
    <!-- Tabel Produk dalam wrapper untuk responsivitas -->

    <div class="table-responsive">
        <table class="table" id="produkTable">
            <thead class="table-light">
                <tr>
                    <th>ID Pengajuan</th>
                    <th>Nama</th>
                    <th>Pekerjaan</th>
                    <th>No WhatsApp</th>
                    <th>Tanggal Pengisian Kamar</th>
                    <th>Detail | Hapus</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pengajuan)): ?>
                    <?php foreach ($pengajuan as $p): ?>
                        <tr>
                            <td><?= esc($p['id_pengajuan']) ?></td>
                            <td><?= esc($p['nama']) ?></td>
                            <td><?= esc($p['pekerjaan']) ?></td>
                            <td><?= esc($p['no_whatsapp']) ?></td>
                            <td><?= date('d F Y', strtotime($p['tgl_pengisian'])) ?></td>
                            <td>
                                <!-- Tombol detail -->
                                <button class="btn btn-success bg-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetail<?= $p['id_pengajuan'] ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-list-details">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M13 5h8" />
                                        <path d="M13 9h5" />
                                        <path d="M13 15h8" />
                                        <path d="M13 19h5" />
                                        <path d="M3 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                        <path d="M3 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    </svg>
                                </button>

                                <!-- delete -->
                                <button class="btn btn-danger bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $p['id_pengajuan'] ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-trash-x">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16zm-9.489 5.14a1 1 0 0 0 -1.218 1.567l1.292 1.293l-1.292 1.293l-.083 .094a1 1 0 0 0 1.497 1.32l1.293 -1.292l1.293 1.292l.094 .083a1 1 0 0 0 1.32 -1.497l-1.292 -1.293l1.292 -1.293l.083 -.094a1 1 0 0 0 -1.497 -1.32l-1.293 1.292l-1.293 -1.292l-.094 -.083z" />
                                        <path d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="modalDetail<?= $p['id_pengajuan'] ?>" tabindex="-1"
                            aria-labelledby="modalDetailLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Data Pengajuan Sewa</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="container-fluid py-4">
                                            <!-- Header Nama -->
                                            <div class="mb-4">
                                                <h2 class="fw-bold">Menampilkan Data
                                                    <span class="text-success underlined"><?= esc($p['nama']) ?></span>
                                                </h2>
                                            </div>

                                            <!-- Galeri Dokumen -->
                                            <div class="row mb-4">
                                                <!-- Gambar utama -->
                                                <div class="col-md-8">
                                                    <img id="mainImage<?= $p['id_pengajuan'] ?>"
                                                        src="<?= base_url('uploads/dokumen/' . $p['doc_ktp']) ?>"
                                                        class="img-fluid rounded shadow-sm w-100 h-100 main-image"
                                                        alt="Foto KTP"
                                                        style="object-fit: cover;">

                                                </div>

                                                <!-- Thumbnail -->
                                                <div class="col-md-4 d-flex flex-column gap-4" style="max-height:100%; overflow-y:auto;">
                                                    <img src="<?= base_url('uploads/dokumen/' . $p['doc_kk']) ?>"
                                                        class="img-fluid rounded shadow-sm thumb"
                                                        alt="Foto KK"
                                                        style="height: 150px; object-fit: cover; cursor: pointer;">
                                                    <img src="<?= base_url('uploads/dokumen/' . $p['doc_suratnikah']) ?>"
                                                        class="img-fluid rounded shadow-sm thumb"
                                                        alt="Foto Surat Nikah tidak tersedia"
                                                        style="height: 150px; object-fit: cover; cursor: pointer;">
                                                    <img src="<?= base_url('uploads/dokumen/' . $p['doc_ktp']) ?>"
                                                        class="img-fluid rounded shadow-sm thumb"
                                                        alt="Foto KTP"
                                                        style="height: 150px; object-fit: cover; cursor: pointer;">
                                                </div>
                                            </div>


                                            <!-- Informasi Pengajuan -->
                                            <div class="mt-4 position-relative">
                                                <h5 class="fw-bold mb-3 d-flex justify-content-between align-items-center">
                                                    <span>ID Pengajuan:
                                                        <span class="text-success"><?= esc($p['id_pengajuan']) ?></span></span>
                                                    <div class="d-flex justify-content-around" style="width: 35%;">
                                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTerima<?= $p['id_pengajuan'] ?>">
                                                            <i class="bi bi-check-circle"></i> Terima & Buat Akun
                                                        </button>
                                                        <?php
                                                        $noWa = preg_replace('/[^0-9]/', '', $p['no_whatsapp']);
                                                        if (substr($noWa, 0, 1) === '0') {
                                                            $noWa = '62' . substr($noWa, 1);
                                                        }

                                                        $pesan = urlencode(
                                                            "Hallo kak {$p['nama']},\n" .
                                                                "Kami menginformasikan bahwa pengajuan sewa belum dapat diproses.\n" .
                                                                "Silakan hubungi admin untuk informasi lebih lanjut.\n" .
                                                                "Terima kasih 🙏"
                                                        );
                                                        ?>

                                                        <div class="dropup d-inline">
                                                            <button
                                                                class="btn btn-sm btn-outline-danger dropdown-toggle"
                                                                type="button"
                                                                data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="bi bi-x-circle"></i> Tolak Pengajuan
                                                            </button>

                                                            <ul class="dropdown-menu shadow">

                                                                <!-- INGATKAN -->
                                                                <li>
                                                                    <a class="dropdown-item text-primary text-center"
                                                                        href="https://wa.me/<?= $noWa ?>?text=<?= $pesan ?>"
                                                                        target="_blank">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-hexagon-number-1">
                                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                            <path d="M10.425 1.414a3.33 3.33 0 0 1 3.216 0l6.775 3.995c.067 .04 .127 .084 .18 .133l.008 .007l.107 .076a3.223 3.223 0 0 1 1.284 2.39l.005 .203v7.284c0 1.175 -.643 2.256 -1.623 2.793l-6.804 4.302c-.98 .538 -2.166 .538 -3.2 -.032l-6.695 -4.237a3.226 3.226 0 0 1 -1.678 -2.826v-7.285a3.21 3.21 0 0 1 1.65 -2.808zm.952 5.803l-.084 .076l-2 2l-.083 .094a1 1 0 0 0 0 1.226l.083 .094l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l.293 -.293v5.586l.007 .117a1 1 0 0 0 1.986 0l.007 -.117v-8l-.006 -.114c-.083 -.777 -1.008 -1.16 -1.617 -.67z" />
                                                                        </svg> <br class="mb-2"> Kasih alasan ditolaknya pengajuan?
                                                                    </a>
                                                                </li>

                                                                <li>
                                                                    <hr class="dropdown-divider">
                                                                </li>

                                                                <!-- HAPUS (TRIGGER MODAL) -->
                                                                <li>
                                                                    <button
                                                                        class="dropdown-item text-danger text-center"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalHapus<?= $p['id_pengajuan'] ?>">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-hexagon-number-2">
                                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                            <path d="M10.425 1.414a3.33 3.33 0 0 1 3.216 0l6.775 3.995c.067 .04 .127 .084 .18 .133l.008 .007l.107 .076a3.223 3.223 0 0 1 1.284 2.39l.005 .203v7.284c0 1.175 -.643 2.256 -1.623 2.793l-6.804 4.302c-.98 .538 -2.166 .538 -3.2 -.032l-6.695 -4.237a3.226 3.226 0 0 1 -1.678 -2.826v-7.285a3.21 3.21 0 0 1 1.65 -2.808zm2.575 5.586h-3l-.117 .007a1 1 0 0 0 0 1.986l.117 .007h3v2h-2l-.15 .005a2 2 0 0 0 -1.844 1.838l-.006 .157v2l.005 .15a2 2 0 0 0 1.838 1.844l.157 .006h3l.117 -.007a1 1 0 0 0 0 -1.986l-.117 -.007h-3v-2h2l.15 -.005a2 2 0 0 0 1.844 -1.838l.006 -.157v-2l-.005 -.15a2 2 0 0 0 -1.838 -1.844l-.157 -.006z" />
                                                                        </svg> <br class="mb-2"> Hapus Pengajuan
                                                                    </button>
                                                                </li>

                                                            </ul>
                                                        </div>


                                                    </div>
                                                </h5>

                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <div class="p-3 border rounded bg-light shadow-sm">
                                                            <small class="text-muted">Nama</small>
                                                            <div class="fw-semibold fs-6"><?= esc($p['nama']) ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 border rounded bg-light shadow-sm">
                                                            <small class="text-muted">Kontak Darurat</small>
                                                            <div class="fw-semibold fs-6">
                                                                <?= esc($p['nama_kontak_darurat']) ?> -
                                                                (<?= esc($p['kontak_darurat']) ?>)
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 border rounded bg-light shadow-sm">
                                                            <small class="text-muted">Pekerjaan</small>
                                                            <div class="fw-semibold fs-6"><?= esc($p['pekerjaan']) ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 border rounded bg-light shadow-sm">
                                                            <small class="text-muted">Status Tenant</small>
                                                            <div class="fw-semibold fs-6"><?= esc($p['status_tenant']) ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 border rounded bg-light shadow-sm">
                                                            <small class="text-muted">No WhatsApp</small>
                                                            <div class="fw-semibold fs-6"><?= esc($p['no_whatsapp']) ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 border rounded bg-light shadow-sm">
                                                            <small class="text-muted">Tanggal Pengisian</small>
                                                            <div class="fw-semibold fs-6">
                                                                <?= date('d F Y', strtotime($p['tgl_pengisian'])) ?></div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Terima untuk pembuatan akun -->
                        <div class="modal fade" id="modalTerima<?= $p['id_pengajuan'] ?>" tabindex="-1" aria-labelledby="modalTerimaLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title text-white">Konfirmasi Penerimaan</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?= base_url('admin/data-pengajuan/terima/' . $p['id_pengajuan']) ?>" method="post">
                                        <div class="modal-body">
                                            <p>Masukkan <strong>tanggal lahir</strong> calon tenant untuk membuat akun otomatis:</p>
                                            <div class="mb-3">
                                                <label for="tgl_lahir<?= $p['id_pengajuan'] ?>" class="form-label">Tanggal Lahir</label>
                                                <input type="date" class="form-control" id="tgl_lahir<?= $p['id_pengajuan'] ?>" name="tgl_lahir" required>
                                            </div>
                                            <p class="text-muted small mb-0">
                                                Password akun tenant akan dibuat otomatis berdasarkan tanggal lahir (format: <code>dd-mm-yyyy</code>).
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Buat Akun & Terima</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <!-- Modal Hapus -->
                        <div class="modal fade" id="modalHapus<?= $p['id_pengajuan'] ?>" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title text-white">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Yakin ingin menghapus data <strong><?= esc($p['nama']) ?></strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <a href="<?= base_url('admin/data-pengajuan/hapus/' . $p['id_pengajuan']) ?>" class="btn btn-danger">Hapus</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada pengajuan sewa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>
</div>
<!-- alert modern -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error')): ?>
        <?php
        $type = session()->getFlashdata('success') ? 'success' : 'error';
        $message = session()->getFlashdata($type);
        $toastClass = $type === 'success' ? 'outline-success-toast text-success' : 'outline-error-toast text-danger';
        $icon = $type === 'success'
            ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.08 0l3.992-3.992a.75.75 0 1 0-1.06-1.06L7.5 9.439 5.97 7.91a.75.75 0 1 0-1.06 1.06l2.06 2.06z"/>
         </svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM4.646 4.646a.5.5 0 1 0 .708.708L8 7.707l2.646-2.646a.5.5 0 0 0-.708-.708L8 6.293 4.646 4.646zM4.646 11.354a.5.5 0 0 0 .708-.708L8 9.293l2.646 2.646a.5.5 0 0 0 .708-.708L8 8.293 4.646 11.354z"/>
         </svg>';
        ?>
        <div class="toast align-items-center <?= $toastClass ?> border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" id="toastMessage">
            <div class="d-flex flex-column">
                <div class="toast-body d-flex align-items-center gap-2">
                    <?= $icon ?>
                    <span><?= $message ?></span>
                </div>
                <!-- Progress Bar -->
                <div class="toast-progress"></div>
            </div>
        </div>
    <?php endif; ?>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Ambil semua modal
        const modals = document.querySelectorAll('.modal');

        modals.forEach(modal => {
            // Setiap kali modal dibuka, pasang logika baru buat thumbnail di dalamnya
            modal.addEventListener('shown.bs.modal', () => {
                const mainImage = modal.querySelector('.main-image');
                const thumbs = modal.querySelectorAll('.thumb');

                thumbs.forEach(thumb => {
                    thumb.addEventListener('click', () => {
                        mainImage.src = thumb.getAttribute('src') + '?t=' + new Date().getTime();
                        mainImage.alt = thumb.alt;

                        thumbs.forEach(t => t.classList.remove('active'));
                        thumb.classList.add('active');
                    });
                });
            });
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        const toastEl = document.getElementById('toastMessage');
        if (toastEl) {
            // Tambah animasi progress bar
            const progress = toastEl.querySelector('.toast-progress');
            progress.style.height = '4px';
            progress.style.background = toastEl.classList.contains('outline-success-toast') ?
                '#198754' : '#dc3545';
            progress.style.transition = 'width 3s linear';
            progress.style.width = '100%';

            // Jalankan animasi sedikit delay biar smooth
            setTimeout(() => {
                progress.style.width = '0%';
            }, 100);

            // Munculin toast
            toastEl.classList.add('show');
            toastEl.style.opacity = '1';
            toastEl.style.transition = 'opacity 0.5s ease';

            // Hilangin toast setelah 3 detik
            setTimeout(() => {
                toastEl.style.opacity = '0';
                setTimeout(() => toastEl.remove(), 500);
            }, 3000);
        }
    });
</script>


<?= $this->endSection() ?>