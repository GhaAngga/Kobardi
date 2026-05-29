<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>
<?php if (session()->getFlashdata('error')): ?>
    <script>
        alert("<?= esc(session()->getFlashdata('error')) ?>");
    </script>
<?php endif; ?>

<div class="container my-4">
    <!-- Headline -->
    <div class="text-center mb-4">
        <h3 class="fw-bold">Riwayat Pembayaran</h3>
        <p class="text-muted">Detail pembayaran sewa kamar <span class="text-success"> <?= esc($tenant['nama']) ?></span></p>
    </div>



    <button class="btn text-white bg-primary mb-2" role="button" data-bs-toggle="modal" data-bs-target="#buatKwitansiModal">
        <div class="d-flex align-items-center g-2"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-plus">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                <path d="M10 14h4" />
                <path d="M12 12v4" />
            </svg>Buat Tagihan </div>
    </button>
    <!-- modal buat tagihan -->
    <div class="modal fade" id="buatKwitansiModal" tabindex="-1" aria-labelledby="buatKwitansiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('/admin/buatTagihanPembayaran') ?>" method="post">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="buatKwitansiLabel">Buat Tagihan</h5> <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ID Tenant</label>
                            <input
                                type="text"
                                name="id_tenant"
                                class="form-control"
                                value="<?= esc($tenant['id_tenant']) ?>"
                                readonly
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Tagihan</label>
                            <input type="number" name="jml_tagihan" class="form-control"
                                placeholder="<?= isset($tagihanTerakhir['jml_tagihan'])
                                                    ? 'Rp ' . number_format($tagihanTerakhir['jml_tagihan'], 0, ',', '.')
                                                    : 'Masukkan jumlah tagihan' ?>"
                                value="<?= isset($tagihanTerakhir['jml_tagihan'])
                                            ? esc($tagihanTerakhir['jml_tagihan'])
                                            : '' ?>"
                                required>
                            <small class="text-muted">*Nilai awal mengikuti tagihan terakhir atau harga kamar tenant.</small>
                        </div>

                        <div class="mb-3"> <label class="form-label">Tanggal Jatuh Tempo</label> <input type="date" name="tgl_tagihan" class="form-control" required> </div>
                        <div class="mb-3"> <label class="form-label">Keterangan</label> <textarea name="keterangan" class="form-control" rows="3"></textarea> </div>
                        <div class="mb-3">
                            <label class="form-label">Status Tagihan</label>
                            <select name="status_tagihan" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="belum bayar" selected>Belum Bayar</option>
                                <option value="lunas">Lunas</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer"> <button type="submit" class="btn btn-primary">Buat sekarang</button> </div>
                </form>
            </div>
        </div>
    </div>
    <!-- modal buat tagihan -->

    <!-- Tabel History -->
    <!-- Container biasa untuk tabel -->
    <div class="container-fluid px-0">
        <div class="table-responsive" style=" margin: auto;">
            <table class="table table-hover mb-0 align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>ID Tagihan</th>
                        <th>Tanggal Tagihan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tagihan)) : ?>
                        <?php foreach ($tagihan as $t) : ?>
                            <tr>
                                <td><?= esc($t['id_tagihan']) ?></td>
                                <td><?php
                                    $bulan = [
                                        1 => 'Januari',
                                        'Februari',
                                        'Maret',
                                        'April',
                                        'Mei',
                                        'Juni',
                                        'Juli',
                                        'Agustus',
                                        'September',
                                        'Oktober',
                                        'November',
                                        'Desember'
                                    ];
                                    $tgl = strtotime($t['tgl_tagihan']);
                                    echo date('d', $tgl) . ' ' . $bulan[(int)date('m', $tgl)] . ' ' . date('Y', $tgl);
                                    ?></td>
                                <td>Rp <?= number_format($t['jml_tagihan'], 0, ',', '.') ?></td>

                                <td>
                                    <?php if ($t['status_tagihan'] === 'lunas') : ?>
                                        <span class="badge bg-success">Lunas</span>
                                    <?php else : ?>
                                        <span class="badge bg-warning text-dark">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>


                                <td>
                                    <button class="btn text-white bg-secondary" role="button" data-bs-toggle="modal" data-bs-target="#lihatTagihan<?= $t['id_tagihan'] ?>">
                                        <div class="d-flex align-items-center g-2"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye-search">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path d="M12 18c-.328 0 -.652 -.017 -.97 -.05c-3.172 -.332 -5.85 -2.315 -8.03 -5.95c2.4 -4 5.4 -6 9 -6c3.465 0 6.374 1.853 8.727 5.558" />
                                                <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                                <path d="M20.2 20.2l1.8 1.8" />
                                            </svg> Detail </div>
                                    </button>
                                    <!-- modal kwitansi -->
                                    <!-- Modal Detail Tagihan -->
                                    <div class="modal fade" id="lihatTagihan<?= $t['id_tagihan'] ?>"
                                        tabindex="-1" aria-labelledby="buatKwitansiLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg"
                                                style="background: linear-gradient(135deg, #fefefe, #f8f9fa); border-radius: 16px;">

                                                <!-- Header -->
                                                <div class="modal-header"
                                                    style="background: linear-gradient(135deg, #b1b3b7ff, #c8e0ff); border-top-left-radius: 16px; border-top-right-radius: 16px;">
                                                    <h5 class="modal-title text-dark fw-bold fst-italic" id="buatKwitansiLabel">Detail Tagihan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <!-- Body -->
                                                <div class="modal-body">
                                                    <div class="container d-flex justify-content-center">
                                                        <div class="p-4 w-100" style="max-width: 700px; margin-top: -50px;">

                                                            <!-- Header Kwitansi -->
                                                            <div class="text-center mb-4">
                                                                <img src="<?= base_url('assets/images/logoWeb.png') ?>" alt="logo" width="120px"
                                                                    style="margin-bottom:-22px ;" />
                                                                <h3 class="fw-bold text-uppercase text-success">KWITANSI PEMBAYARAN</h3>
                                                                <small class="text-muted fst-italic">"Kontrakan nyaman, harga bersahabat"</small>
                                                                <hr class="mt-4" style="border-color: #dcdcdc;">
                                                            </div>

                                                            <!-- Body Kwitansi -->
                                                            <form action="<?= base_url('admin/pembayaran/updateStatusTagihan/' . $t['id_tagihan']) ?>" method="post">

                                                                <div class="mb-3">
                                                                    <div class="d-flex justify-content-between mb-2">
                                                                        <p class="mb-0"><strong>ID Tagihan:</strong></p>
                                                                        <p class="mb-0"><?= esc($t['id_tagihan']) ?></p>
                                                                    </div>

                                                                    <div class="d-flex justify-content-between mb-2">
                                                                        <p class="mb-0"><strong>Jatuh Tempo:</strong></p>
                                                                        <p class="mb-0"><?php
                                                                                        $bulan = [
                                                                                            1 => 'Januari',
                                                                                            'Februari',
                                                                                            'Maret',
                                                                                            'April',
                                                                                            'Mei',
                                                                                            'Juni',
                                                                                            'Juli',
                                                                                            'Agustus',
                                                                                            'September',
                                                                                            'Oktober',
                                                                                            'November',
                                                                                            'Desember'
                                                                                        ];
                                                                                        $tgl = strtotime($t['tgl_tagihan']);
                                                                                        echo date('d', $tgl) . ' ' . $bulan[(int)date('m', $tgl)] . ' ' . date('Y', $tgl);
                                                                                        ?>
                                                                        </p>
                                                                    </div>

                                                                    <div class="d-flex justify-content-between mb-2">
                                                                        <p class="mb-0"><strong>Jumlah:</strong></p>
                                                                        <p class="mb-0">Rp <?= number_format($t['jml_tagihan'], 0, ',', '.') ?></p>
                                                                    </div>

                                                                    <!-- Dropdown Status -->
                                                                    <div class="d-flex justify-content-between mb-2 align-items-center">
                                                                        <p class="mb-0"><strong>Status:</strong></p>
                                                                        <select name="status_tagihan" class="form-select w-auto text-center"
                                                                            style="border-color: #606362ff; border-radius: 4px;">
                                                                            <option value="belum bayar" <?= ($t['status_tagihan'] == 'belum bayar') ? 'selected' : '' ?>>Belum Bayar</option>
                                                                            <option value="lunas" <?= ($t['status_tagihan'] == 'lunas') ? 'selected' : '' ?>>Lunas</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="mt-3">
                                                                        <p class="mb-1"><strong>Keterangan:</strong></p>
                                                                        <div class="p-2 bg-light rounded" style="border-left: 3px solid #007bff;">
                                                                            <p class="mb-0"><?= esc($t['keterangan']) ?></p>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- Footer Kwitansi -->
                                                                <hr style="border-color: #dcdcdc;">
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <small class="text-muted">Dicetak otomatis oleh sistem <b>Kobardi</b></small>
                                                                    <div class="d-flex gap-2">


                                                                        <?php
                                                                        $noWa = preg_replace('/[^0-9]/', '', $tenant['no_whatsapp']);

                                                                        if (substr($noWa, 0, 1) === '0') {
                                                                            $noWa = '62' . substr($noWa, 1);
                                                                        }

                                                                        $pesan = urlencode(
                                                                            "Hallo kak {$tenant['nama']},\n" .
                                                                                "Jangan lupa bayar tagihannya yaa.\n" .
                                                                                "Terima kasih 🙏"
                                                                        );
                                                                        ?>

                                                                        <a href="https://wa.me/<?= $noWa ?>?text=<?= $pesan ?>"
                                                                            target="_blank"
                                                                            class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                                            Ingatkan
                                                                        </a>

                                                                        <button type="submit" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold text-dark">
                                                                            Perbarui status
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <!-- modal kwitansi -->


                                    <!-- Tombol hapus-->
                                    <button class="btn btn-danger bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $t['id_tagihan'] ?>">
                                        <div class="d-flex align-items-center g-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="currentColor"
                                                class="icon icon-tabler icons-tabler-filled icon-tabler-trash-x">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16zm-9.489 5.14a1 1 0 0 0 -1.218 1.567l1.292 1.293l-1.292 1.293l-.083 .094a1 1 0 0 0 1.497 1.32l1.293 -1.292l1.293 1.292l.094 .083a1 1 0 0 0 1.32 -1.497l-1.292 -1.293l1.292 -1.293l.083 -.094a1 1 0 0 0 -1.497 -1.32l-1.293 1.292l-1.293 -1.292l-.094 -.083z" />
                                                <path
                                                    d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                                            </svg>
                                            Hapus
                                        </div>
                                    </button>

                                    <?php if (!empty($t['ada_pembayaran'])) : ?>
                                        <!-- Tombol menuju halaman pembayaran valid -->
                                        <a href="<?= base_url('admin/buktiPembayaranTenant/' . $t['id_tagihan']) ?>" class="btn text-white bg-success">
                                            <div class="d-flex align-items-center g-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye-check">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path d="M11.102 17.957c-3.204 -.307 -5.904 -2.294 -8.102 -5.957c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6a19.5 19.5 0 0 1 -.663 1.032" />
                                                    <path d="M15 19l2 2l4 -4" />
                                                </svg>
                                                <span class="ms-1">Lihat Pembayaran</span>
                                            </div>
                                        </a>
                                    <?php else : ?>
                                        <!-- Tombol bukti bayar belum ada -->
                                        <button class="btn btn-danger bg-danger" disabled>
                                            <div class="d-flex align-items-center g-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye-x">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path d="M13.048 17.942a9.298 9.298 0 0 1 -1.048 .058c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6a17.986 17.986 0 0 1 -1.362 1.975" />
                                                    <path d="M22 22l-5 -5" />
                                                    <path d="M17 22l5 -5" />
                                                </svg>
                                                <span class="ms-1">Belum Ada Pembayaran</span>
                                            </div>
                                        </button>
                                    <?php endif; ?>


                                </td>
                            </tr>
                            <!-- Modal Hapus -->
                            <div class="modal fade" id="modalHapus<?= $t['id_tagihan'] ?>" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title text-white">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Yakin ingin menghapus data <strong><?= esc($t['id_tagihan']) ?></strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <a href="<?= base_url('admin/pembayaran/hapus/' . $t['id_tagihan']) ?>" class="btn btn-danger">
                                                Hapus
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data tagihan.</td>
                        </tr>

                    <?php endif; ?>
                </tbody>

            </table>
        </div>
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