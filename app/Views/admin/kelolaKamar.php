<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>




<div class="container mt-5" style="padding: 0; margin: 0;">
   <h2 class="mb-4">Data Kamar</h2>
   <!-- <div class="search-box" style="max-width: 40%;
         margin:-20px 0 30px ;">
      <input type="text" class="form-control" id="searchInput" placeholder="Cari nama produk...">
   </div> -->

   <!-- Button Tambah Produk -->
   <a href="<?= base_url('admin/kamar/create') ?>" class="btn btn-brown btnHover mb-3">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-library-plus">
         <path stroke="none" d="M0 0h24v24H0z" fill="none" />
         <path d="M7 3m0 2.667a2.667 2.667 0 0 1 2.667 -2.667h8.666a2.667 2.667 0 0 1 2.667 2.667v8.666a2.667 2.667 0 0 1 -2.667 2.667h-8.666a2.667 2.667 0 0 1 -2.667 -2.667z" />
         <path d="M4.012 7.26a2.005 2.005 0 0 0 -1.012 1.737v10c0 1.1 .9 2 2 2h10c.75 0 1.158 -.385 1.5 -1" />
         <path d="M11 10h6" />
         <path d="M14 7v6" />
      </svg>
      Tambah Data Kamar
   </a>


   <!-- Tabel Produk dalam wrapper untuk responsivitas -->


   <div class="table-responsive">
      <table class="table" id="produkTable">
         <thead class="table-light">
            <tr>
               <th>ID Kamar</th>
               <th>Kamar</th>
               <th>Kategori</th>
               <th>Thumbnail</th>
               <th>Status</th>
               <th>Aksi</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach ($kamarList as $kamar): ?>
               <tr>
                  <td><?= esc($kamar['id_kamar']) ?></td>
                  <td><?= esc($kamar['no_kamar']) ?></td>
                  <td><?= esc($kamar['kategori']) ?></td>
                  <td>
                     <img src="<?= base_url('uploads/kamar/thumbnail/' . $kamar['thumbnail']) ?>" width="120" class="rounded">
                  </td>
                  <td>
                     <?php if ($kamar['status_kamar'] === 'terisi'): ?>
                        <span class="badge bg-success" style="width: 100px;">Terisi</span>
                     <?php elseif ($kamar['status_kamar'] === 'kosong'): ?>
                        <span class="badge bg-secondary" style="width: 100px;">Kosong</span>
                     <?php else: ?>
                        <span class="badge bg-warning text-dark"><?= ucfirst($kamar['status_kamar']) ?></span>
                     <?php endif; ?>
                  </td>

                  <td>
                     <!-- detail -->
                     <button class="btn btn-success bg-success"
                        data-bs-toggle="modal"
                        data-bs-target="#modalDetailKamar<?= $kamar['id_kamar'] ?>">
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


                     <!-- delete -->
                     <!-- <button class="btn btn-danger bg-danger">
                        <div class="d-flex align-items-center g-2">
                           <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-trash-x">
                              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                              <path d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16zm-9.489 5.14a1 1 0 0 0 -1.218 1.567l1.292 1.293l-1.292 1.293l-.083 .094a1 1 0 0 0 1.497 1.32l1.293 -1.292l1.293 1.292l.094 .083a1 1 0 0 0 1.32 -1.497l-1.292 -1.293l1.292 -1.293l.083 -.094a1 1 0 0 0 -1.497 -1.32l-1.293 1.292l-1.293 -1.292l-.094 -.083z" />
                              <path d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                           </svg>
                           Hapus
                        </div>
                     </button> -->
                     <!-- tombol delete -->
                     <button class="btn btn-danger btnDelete"
                        data-id="<?= $kamar['id_kamar'] ?>"
                        data-bs-toggle="modal"
                        data-bs-target="#confirmDeleteModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-trash-x">
                           <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                           <path d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16zm-9.489 5.14a1 1 0 0 0 -1.218 1.567l1.292 1.293l-1.292 1.293l-.083 .094a1 1 0 0 0 1.497 1.32l1.293 -1.292l1.293 1.292l.094 .083a1 1 0 0 0 1.32 -1.497l-1.292 -1.293l1.292 -1.293l.083 -.094a1 1 0 0 0 -1.497 -1.32l-1.293 1.292l-1.293 -1.292l-.094 -.083z" />
                           <path d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                        </svg> Hapus
                     </button>

                  </td>
               </tr>
               <!-- modal detail -->
               <div class="modal fade" id="modalDetailKamar<?= $kamar['id_kamar'] ?>" tabindex="-1" aria-labelledby="modalDetailLabel<?= $kamar['id_kamar'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-xl modal-dialog-scrollable">
                     <div class="modal-content">
                        <div class="modal-header">
                           <h5 class="modal-title fw-bold" id="modalDetailLabel<?= $kamar['id_kamar'] ?>">
                              <?= esc($kamar['id_kamar']) ?> | <span class="<?= (isset($kamar['status_kamar']) && $kamar['status_kamar'] === 'terisi') ? 'text-success' : 'text-danger' ?>">
                                 <?= (isset($kamar['status_kamar']) && $kamar['status_kamar'] === 'terisi') ? 'Terisi' : 'Kosong' ?>
                              </span>

                           </h5>
                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                           <div class="container-fluid py-4">

                              <div class="mb-4">
                                 <h2 class="fw-bold">Menampilkan Data Kamar <?= esc($kamar['no_kamar']) ?> <?= esc($kamar['kategori']) ?></h2>
                              </div>

                              <div class="row mb-4">
                                 <div class="col-md-8">
                                    <img src="<?= base_url('uploads/kamar/thumbnail/' . $kamar['thumbnail']) ?>"
                                       class="img-fluid rounded shadow-sm w-100 h-100"
                                       alt="Gambar Kamar" style="object-fit: cover;">
                                 </div>

                                 <div class="col-md-4 d-flex flex-column gap-4">
                                    <?php
                                    $thumbs = json_decode($kamar['img_kamar'], true); // <- ubah ini
                                    if (!empty($thumbs)):
                                       foreach ($thumbs as $thumb):
                                    ?>
                                          <img src="<?= base_url('uploads/kamar/galeri/' . trim($thumb)) ?>"
                                             class="img-fluid rounded shadow-sm"
                                             alt="galeri_kamar"
                                             style="height: 150px; object-fit: cover;">
                                    <?php
                                       endforeach;
                                    else:
                                       echo '<p class="text-muted">Tidak ada thumbnail</p>';
                                    endif;
                                    ?>
                                 </div>

                              </div>

                              <!-- Informasi -->
                              <div class="mt-4 position-relative">
                                 <h5 class="fw-bold mb-3 d-flex justify-content-between align-items-center">
                                    <span>Informasi Kamar</span>
                                    <a href="<?= base_url('admin/kamar/edit/' . $kamar['id_kamar']) ?>" class="btn btn-sm btn-outline-primary">
                                       <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                 </h5>

                                 <div class="row g-3">
                                    <div class="col-md-6">
                                       <div class="p-3 border rounded bg-light shadow-sm">
                                          <small class="text-muted">Kamar</small>
                                          <div class="fw-semibold fs-6">No. <?= esc($kamar['no_kamar']) ?></div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="p-3 border rounded bg-light shadow-sm">
                                          <small class="text-muted">Kode Kamar</small>
                                          <div class="fw-semibold fs-6"><?= esc($kamar['id_kamar']) ?></div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="p-3 border rounded bg-light shadow-sm">
                                          <small class="text-muted">Kategori</small>
                                          <div class="fw-semibold fs-6"><?= esc($kamar['kategori']) ?></div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="p-3 border rounded bg-light shadow-sm">
                                          <small class="text-muted">Harga</small>
                                          <div class="fw-semibold fs-6">Rp <?= number_format($kamar['harga_sewa'], 0, ',', '.') ?> / bulan</div>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="mt-4">
                                    <h6 class="fw-bold">Deskripsi</h6>
                                    <p class="text-muted"><?= esc($kamar['deskripsi']) ?></p>
                                 </div>

                                 <div class="mt-3">
                                    <h6 class="fw-bold mb-3">Fasilitas</h6>
                                    <div class="row g-3">
                                       <?php
                                       $fasilitasList = explode(',', $kamar['fasilitas']);

                                       // Mapping fasilitas ke SVG (pastikan key lowercase)
                                       $icons = [
                                          'wifi' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
    <path d="M5 12.55a11 11 0 0 1 14 0" />
    <path d="M8.35 15.1a6 6 0 0 1 7.3 0" />
    <path d="M12 18l.01 0" />
</svg>',

                                          'kamar mandi umum' => '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-bath"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1 -4 4h-10a4 4 0 0 1 -4 -4v-3a1 1 0 0 1 1 -1z" /><path d="M6 12v-7a2 2 0 0 1 2 -2h3v2.25" /><path d="M4 21l1 -1.5" /><path d="M20 21l-1 -1.5" /></svg>',

                                          'parkir motor' => '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-parking-circle"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 16v-8h3.334c.92 0 1.666 .895 1.666 2s-.746 2 -1.666 2h-3.334" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /></svg>',

                                          // Tambah fasilitas lain sesuai kebutuhan, key harus lowercase
                                       ];

                                       foreach ($fasilitasList as $f):
                                          $fTrim = strtolower(trim($f)); // lowercase & trim
                                          $iconSvg = isset($icons[$fTrim]) ? $icons[$fTrim] : '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                         <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                         <path d="M5 12l5 5l10 -10" />
                                                                     </svg>'; // default check
                                       ?>
                                          <div class="col-6 col-md-4">
                                             <div class="p-3 border rounded bg-white shadow-sm text-center">
                                                <?= $iconSvg ?>
                                                <div class="mt-2 fw-semibold"><?= ucfirst($fTrim) ?></div>
                                             </div>
                                          </div>
                                       <?php endforeach; ?>
                                    </div>
                                 </div>



                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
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
            <h5 class="modal-title text-white" id="confirmDeleteModalLabel">Konfirmasi Hapus!</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
         </div>
         <div class="modal-body">
            Apakah kamu yakin ingin menghapus data ini?
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
         </div>
      </div>
   </div>
</div>


<!-- Toast Notifikasi Modern -->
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



</div>

<script>
   document.addEventListener('DOMContentLoaded', function() {
      const toastEl = document.getElementById('toastMessage');
      if (toastEl) {
         const toast = new bootstrap.Toast(toastEl, {
            delay: 1000
         });
         toast.show();
      }
   });

   document.addEventListener('DOMContentLoaded', function() {
      const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
      let idToDelete = null;

      // Ambil id dari tombol delete yang diklik
      document.querySelectorAll('.btnDelete').forEach(btn => {
         btn.addEventListener('click', function() {
            idToDelete = this.getAttribute('data-id');
         });
      });

      // Tombol Hapus di modal
      confirmDeleteBtn.addEventListener('click', function() {
         if (idToDelete) {
            window.location.href = '<?= base_url('admin/kamar/delete') ?>/' + idToDelete;
         }
      });
   });
</script>


<?= $this->endSection() ?>