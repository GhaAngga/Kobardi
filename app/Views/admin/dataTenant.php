<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<?php

use CodeIgniter\I18n\Time;

$today = Time::now('Asia/Jakarta', 'id_ID');
?>
<!-- Card Tanggal Real Time -->
<div class="card shadow-lg text-white"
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





<div class="container mt-5" style="padding: 0; margin: 0;">
    <h2 class="mb-4">Data tenant</h2>




    <!-- <div class="search-box" style="max-width: 40%;
         margin:-20px 0 30px ;">
      <input type="text" class="form-control" id="searchInput" placeholder="Cari nama produk...">
   </div> -->

    <!-- Button Tambah Produk
    <a href="<?= base_url('admin/kamar/create') ?>" class="btn btn-brown btnHover mb-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-library-plus">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M7 3m0 2.667a2.667 2.667 0 0 1 2.667 -2.667h8.666a2.667 2.667 0 0 1 2.667 2.667v8.666a2.667 2.667 0 0 1 -2.667 2.667h-8.666a2.667 2.667 0 0 1 -2.667 -2.667z" />
            <path d="M4.012 7.26a2.005 2.005 0 0 0 -1.012 1.737v10c0 1.1 .9 2 2 2h10c.75 0 1.158 -.385 1.5 -1" />
            <path d="M11 10h6" />
            <path d="M14 7v6" />
        </svg>
        Tambah Data tenant Manual
    </a> -->


    <!-- Tabel Produk dalam wrapper untuk responsivitas -->


    <div class="table-responsive">
        <table class="table" id="produkTable">
            <thead class="table-light">
                <tr>
                    <th>ID tenant</th>
                    <th>Nama tenant</th>
                    <!-- <th>Tanggal Masuk</th> -->
                    <th>Tanggal Pengisian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tenants)) : ?>
                    <?php foreach ($tenants as $t) : ?>
                        <tr>
                            <td><?= esc($t['id_tenant']) ?></td>
                            <td><?= esc($t['nama']) ?></td>
                            <td><?= esc($t['tgl_pengisian'] ?? '-') ?></td>
                            <td>
                                <?php
                                // Contoh logika status
                                $statusBadge = 'success';
                                $statusText  = 'Aktif';
                                if (!empty($t['status_akun']) && $t['status_akun'] != 'aktif') {
                                    $statusBadge = 'secondary';
                                    $statusText = ucfirst($t['status_akun']);
                                }
                                ?>
                                <span class="badge bg-<?= $statusBadge ?>"><?= $statusText ?></span>
                            </td>
                            <td>
                                <!-- detail -->
                                <button class="btn btn-success bg-success btn-detail-tenant"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTambahKamar"
                                    data-id="<?= esc($t['id_tenant']) ?>"
                                    data-nama="<?= esc($t['nama']) ?>"
                                    data-status="<?= esc($t['status_akun'] ?? '-') ?>"
                                    data-jatuh="<?= isset($t['tgl_pengisian']) ? date('d', strtotime($t['tgl_pengisian'])) : '-' ?>"
                                    data-kontakdarurat="<?= esc($t['nama_kontak_darurat'] . ' [' . $t['kontak_darurat'] . ']') ?>"


                                    data-nohp="<?= esc($t['no_whatsapp'] ?? '-') ?>"
                                    data-pekerjaan="<?= esc($t['pekerjaan'] ?? '-') ?>"
                                    data-harga="<?= esc($t['harga_sewa'] ?? '-') ?>"
                                    data-ktp="<?= base_url('uploads/dokumen/' . ($t['doc_ktp'] ?? 'gambarContoh.jpg')) ?>"
                                    data-kk="<?= base_url('uploads/dokumen/' . ($t['doc_kk'] ?? 'gambarContoh.jpg')) ?>"
                                    data-suratnikah="<?= base_url('uploads/dokumen/' . ($t['doc_suratnikah'] ?? 'gambarContoh.jpg')) ?>">
                                    <div class="d-flex align-items-center g-2">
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
                                        Detail Data
                                    </div>
                                </button>


                                <!-- Riwayat Pembyaran -->
                                <a href="/admin/riwayatBayar/<?= $t['id_tenant'] ?>" class="btn text-white bg-primary " role="button">
                                    <div class="d-flex align-items-center g-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-history-toggle">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 20.777a8.942 8.942 0 0 1 -2.48 -.969" />
                                            <path d="M14 3.223a9.003 9.003 0 0 1 0 17.554" />
                                            <path d="M4.579 17.093a8.961 8.961 0 0 1 -1.227 -2.592" />
                                            <path d="M3.124 10.5c.16 -.95 .468 -1.85 .9 -2.675l.169 -.305" />
                                            <path d="M6.907 4.579a8.954 8.954 0 0 1 3.093 -1.356" />
                                            <path d="M12 8v4l3 3" />
                                        </svg>
                                        Riwayat Bayar
                                    </div>
                                </a>

                                <!-- delete -->
                                <form action="<?= base_url('/admin/tenant/hapusData/' . $t['id_tenant']) ?>" method="post" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="button" class="btn btn-danger bg-danger" data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal<?= $t['id_tenant'] ?>">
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
                                    <!-- Modal konfirmasi -->
                                    <div class="modal fade" id="confirmDeleteModal<?= $t['id_tenant'] ?>" tabindex="-1"
                                        aria-labelledby="confirmDeleteModalLabel<?= $t['id_tenant'] ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title" id="confirmDeleteModalLabel<?= $t['id_tenant'] ?>">
                                                        Konfirmasi Hapus
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Yakin ingin menghapus tenant <strong><?= esc($t['nama']) ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada tenant.</td>
                    </tr>
                <?php endif ?>
            </tbody>

        </table>
    </div>
</div>





<!-- modal detail -->
<div class="modal fade" id="modalTambahKamar" tabindex="-1" aria-labelledby="modalTambahKamarLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahKamarLabel">Data tenant <span id="modalKamar"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid py-4">
                    <div class="mb-4">
                        <h2 class="fw-bold">Menampilkan Data <span class="text-success" id="modalNama"></span></h2>
                    </div>

                    <!-- Galeri Dokumen -->
                    <div class="row mb-4">
                        <!-- Gambar utama -->
                        <div class="col-md-8">
                            <img id="modalMainImage"
                                class="img-fluid rounded shadow-sm w-100 h-100 main-image"
                                src="" alt="Dokumen" style="object-fit: cover;">
                        </div>

                        <!-- Thumbnail -->
                        <div id="modalThumbs" class="col-md-4 d-flex flex-column gap-4"
                            style="max-height:100%; overflow-y:auto;">
                            <!-- Thumbnail akan diisi JS -->
                        </div>
                    </div>
                    <!-- image dari pengajuan -->
                    <!-- Galeri Dokumen -->
                    <!-- image dari pengajuan -->

                    <div class="mt-4 position-relative">
                        <h5 class="fw-bold mb-3">
                            <span>ID tenant: <span id="modalID"></span></span>
                        </h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Nama</small>
                                    <div class="fw-semibold fs-6" id="modalNama2"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Kontak Darurat</small>
                                    <div class="fw-semibold fs-6" id="modalKontakdarurat"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Pekerjaan</small>
                                    <div class="fw-semibold fs-6" id="modalPekerjaan"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Status Akun</small>
                                    <div class="fw-semibold fs-6" id="modalStatus"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Tanggal Jatuh Tempo</small>
                                    <div class="fw-semibold fs-6" id="modalJatuhTempo"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">No WhatsApp</small>
                                    <div class="fw-semibold fs-6" id="modalNoHP"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light shadow-sm">
                                    <small class="text-muted">Harga Sewa</small>
                                    <div class="fw-semibold fs-6" id="modalHarga"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>







</div>

<script>
    function updateClock() {
        const now = new Date();

        // Format tanggal Indonesia
        const optionsTanggal = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const tanggal = now.toLocaleDateString('id-ID', optionsTanggal);

        // Format jam Indonesia
        const optionsJam = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        const jam = now.toLocaleTimeString('id-ID', optionsJam);

        document.getElementById("tanggalNow").innerText = tanggal;
        document.getElementById("jamNow").innerText = "Pukul: " + jam;
    }

    // update setiap 1 detik
    setInterval(updateClock, 1000);
    updateClock();



    // script mengisi modal detail
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-detail-tenant')) {
            const btn = e.target.closest('.btn-detail-tenant');

            // Ambil data
            const id = btn.dataset.id;
            const nama = btn.dataset.nama;
            const status = btn.dataset.status;
            const kontakdarurat = btn.dataset.kontakdarurat;
            const jatuh = btn.dataset.jatuh;
            const nohp = btn.dataset.nohp;
            const pekerjaan = btn.dataset.pekerjaan;
            const harga = btn.dataset.harga;
            const ktp = btn.dataset.ktp;
            const kk = btn.dataset.kk;
            const suratnikah = btn.dataset.suratnikah;

            // Isi text info
            document.getElementById('modalID').innerText = id;
            document.getElementById('modalNama').innerText = nama;
            document.getElementById('modalNama2').innerText = nama;
            document.getElementById('modalKontakdarurat').innerText = kontakdarurat;
            document.getElementById('modalStatus').innerText = status;
            document.getElementById('modalJatuhTempo').innerText = jatuh;
            document.getElementById('modalNoHP').innerText = nohp;
            document.getElementById('modalPekerjaan').innerText = pekerjaan;
            document.getElementById('modalHarga').innerText = harga;

            // Isi gambar utama & thumbnail
            const mainImage = document.getElementById('modalMainImage');
            mainImage.src = ktp; // default

            const thumbContainer = document.getElementById('modalThumbs');
            thumbContainer.innerHTML = ''; // kosongkan dulu

            // Helper function untuk bikin thumbnail
            function addThumb(src, alt) {
                if (src && !src.includes('gambarContoh.jpg')) { // hanya jika ada dokumen
                    const img = document.createElement('img');
                    img.src = src;
                    img.alt = alt;
                    img.className = 'img-fluid rounded shadow-sm thumb';
                    img.addEventListener('click', function() {
                        mainImage.src = this.src;
                    });
                    thumbContainer.appendChild(img);
                }
            }

            // Tambahkan dokumen jika ada
            addThumb(ktp, 'KTP');
            addThumb(kk, 'KK');
            addThumb(suratnikah, 'Surat Nikah');

            // Set main image ke dokumen pertama yang ada
            const firstThumb = thumbContainer.querySelector('.thumb');
            mainImage.src = firstThumb ? firstThumb.src : '';


            // Klik thumbnail ganti main image
            thumbContainer.querySelectorAll('.thumb').forEach(img => {
                img.addEventListener('click', function() {
                    mainImage.src = this.src;
                });
            });
        }
    });
</script>


<?= $this->endSection() ?>