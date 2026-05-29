<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>
<style>
    @media (max-width: 767px) {}

    /* Tablet */
    @media (min-width: 768px) and (max-width: 991px) {}

    /* Laptop */
    @media (min-width: 992px) and (max-width: 1199px) {}

    /* Desktop */
    @media (min-width: 1200px) {}
</style>


<?php

use CodeIgniter\I18n\Time;

$today = Time::now('Asia/Jakarta', 'id_ID');
?>
<!-- Card Tanggal Real Time -->
<div class="card shadow-lg text-white mx-auto"
    style="background: linear-gradient(135deg, #1cc88a, #eaeaea); min-height: 200px;">
    <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
        <h5 class="card-title">Tanggal & Waktu Sekarang</h5>
        <p class="card-text fs-4 fw-bold mb-1" id="tanggalNow">
            <?= $today->toLocalizedString('EEEE, d MMMM yyyy'); ?>
        </p>
        <small id="jamNow">
            Jam: <?= $today->toLocalizedString('HH:mm:ss'); ?>
        </small>
    </div>
</div>


<div class="container my-4">
    <!-- Headline -->
    <div class="text-center mb-4">
        <h3 class="fw-bold">Riwayat Pembayaran</h3>
        <p class="text-muted">Detail pembayaran sewa kamar <span class="text-success"> <?= esc($tenant['nama'] ?? 'Tenant') ?></span></p>
    </div>



    <!-- Tabel History -->
    <!-- Container biasa untuk tabel -->
    <div class="container-fluid px-0">
        <div class="table-responsive" style=" margin: auto;">
            <table class="table table-hover mb-0 align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th style="white-space: nowrap; min-width: 120px;">Tanggal Tagihan</th>
                        <th style="white-space: nowrap; min-width: 100px;">Status</th>
                        <th style="white-space: nowrap; min-width: 200px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($tagihan)) : ?>
                        <?php foreach ($tagihan as $t) : ?>
                            <tr>
                                <td style="white-space: nowrap;">
                                    <?= date('d-m-Y', strtotime($t['tgl_tagihan'])) ?>
                                </td>

                                <td>
                                    <?php if (!empty($t['ada_pembayaran'])): ?>

                                        <?php if ($t['status_tagihan'] === 'menunggu konfirmasi'): ?>
                                            <span class="badge bg-info text-dark">Menunggu Konfirmasi</span>

                                        <?php elseif ($t['status_tagihan'] === 'lunas'): ?>
                                            <span class="badge bg-success">Lunas</span>

                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Belum Bayar</span>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>



                                <td>
                                    <div class="d-flex flex-row w-100" style="gap: 8px;">
                                        <!-- Tombol Detail -->
                                        <button class="btn btn-outline-warning" role="button" data-bs-toggle="modal"
                                            data-bs-target="#detailBayar<?= $t['id_tagihan'] ?>">
                                            <div class="d-flex align-items-center justify-content-center text-center mx-auto"
                                                style="gap: 4px; width: 150px;">
                                                Detail Tagihan
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="currentColor"
                                                    class="icon icon-tabler icons-tabler-filled icon-tabler-clipboard-text">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M17.997 4.17a3 3 0 0 1 2.003 2.83v12a3 3 0 0 1 -3 3h-10a3 3 0 0 1 -3 -3v-12a3 3 0 0 1 2.003 -2.83a4 4 0 0 0 3.997 3.83h4a4 4 0 0 0 3.98 -3.597zm-2.997 10.83h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0 -2m0 -4h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0 -2m-1 -9a2 2 0 1 1 0 4h-4a2 2 0 1 1 0 -4z" />
                                                </svg>
                                            </div>
                                        </button>


                                        <?php
                                        $akses = service('uri')->getSegment(1);
                                        $prefix = ($akses === 'admin') ? 'admin' : 'tenant';
                                        ?>
                                        <?php if (!empty($t['ada_pembayaran'])) : ?>
                                            <!-- Tombol menuju halaman pembayaran valid -->
                                            <a href="<?= base_url($prefix . '/buktiPembayaranTenant/' . $t['id_tagihan']) ?>" class="btn text-white bg-success">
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
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Detail Bayar -->
                            <div class="modal fade" id="detailBayar<?= $t['id_tagihan'] ?>" tabindex="-1"
                                aria-labelledby="detailBayarLabel<?= $t['id_tagihan'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="detailBayarLabel<?= $t['id_tagihan'] ?>">Bukti Tagihan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="container-fluid">
                                                <div class="shadow-lg p-4" style="border: 2px solid #333;">
                                                    <div class="text-center mb-4">
                                                        <img src="<?= base_url('assets/images/logoWeb.png') ?>" alt="logo" width="60px" />
                                                        <h3 class="fw-bold text-uppercase">KWITANSI PEMBAYARAN</h3>
                                                        <small class="text-muted fst-italic">"Kontrakan nyaman, harga bersahabat"</small>
                                                        <hr>
                                                    </div>

                                                    <div class="mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <p><strong>ID Tagihan:</strong></p>
                                                            <p class="fst-italic"><?= esc($t['id_tagihan']) ?></p>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <p><strong>Jumlah:</strong></p>
                                                            <p class="fst-italic">Rp <?= number_format($t['jml_tagihan'], 0, ',', '.') ?></p>
                                                        </div>
                                                        <?php
                                                        $tgl = Time::parse($t['tgl_tagihan'], 'Asia/Jakarta', 'id_ID');
                                                        ?>
                                                        <div class="d-flex justify-content-between">
                                                            <p><strong>Jatuh Tempo:</strong></p>
                                                            <p class="fst-italic"><?= $tgl->toLocalizedString('d MMMM yyyy') ?></p>
                                                        </div>

                                                        <div class="d-flex justify-content-between">
                                                            <p><strong>Status:</strong></p>
                                                            <p class="fst-italic"><?= esc($t['status_tagihan']) ?></p>
                                                        </div>
                                                        <div class="mt-3">
                                                            <p><strong>Catatan:</strong></p>
                                                            <p class="fst-italic"><?= esc($t['keterangan']) ?></p>
                                                        </div>
                                                    </div>

                                                    <hr>
                                                    <div class="text-center">
                                                        <?php if (empty($t['ada_pembayaran'])): ?>
                                                            <!-- Belum bayar → BOLEH klik Bayar Sekarang -->
                                                            <a href="<?= base_url('/tenant/bayarSekarang?id=' . $t['id_tagihan']) ?>"
                                                                class="btn btn-primary btn-sm">
                                                                Bayar Sekarang
                                                            </a>
                                                        <?php else: ?>
                                                            <!-- Sudah ada pembayaran → Disable -->
                                                            <button class="btn btn-secondary btn-sm" disabled>
                                                                Pembayaran Sudah Dikirim
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer text-center d-block">
                                            <small class="text-muted">Dibuat otomatis oleh sistem <b>Kobardi</b></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada data tagihan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();

        const optionsTanggal = {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        };

        const tanggal = now.toLocaleDateString('id-ID', optionsTanggal);
        const jam = now.toLocaleTimeString('id-ID');

        document.getElementById('tanggalNow').innerText = tanggal;
        document.getElementById('jamNow').innerText = 'Pukul: ' + jam;
    }

    updateClock(); // panggil pertama kali
    setInterval(updateClock, 1000); // update tiap 1 detik
</script>
<?= $this->endSection() ?>