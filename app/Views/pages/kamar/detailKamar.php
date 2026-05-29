<?= $this->include('layout/header') ?>

<div class="container my-5">
   <div class="container-fluid">
      <div class="row g-4">
         <!-- BAGIAN GAMBAR -->
         <div class="col-12 col-lg-6 m-0" style="background-color: #eaeaea;">
            <div class="text-center" id="img-tentangKami" style="padding: 20px; z-index: 1;">
               <div id="carouselExampleIndicators"
                  class="carousel slide"
                  data-bs-ride="carousel"
                  data-bs-interval="3000"
                  data-bs-pause="hover">

                  <div class="carousel-indicators">
                     <?php foreach ($galeri as $i => $img): ?>
                        <button type="button" data-bs-target="#carouselExampleIndicators"
                           data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"
                           aria-label="Slide <?= $i + 1 ?>"></button>
                     <?php endforeach; ?>
                  </div>

                  <div class="carousel-inner rounded">
                     <?php foreach ($galeri as $i => $img): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>"
                           style="background-image: url('<?= base_url('uploads/kamar/galeri/' . $img) ?>');
                              background-size: cover; background-position: center; height: 450px;">
                        </div>
                     <?php endforeach; ?>
                  </div>

                  <!-- Control -->
                  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                     <span class="carousel-control-next-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Next</span>
                  </button>
               </div>
            </div>
         </div>

         <!-- BAGIAN DETAIL -->
         <div class="col-12 col-lg-6 m-0" style="padding: 30px; background-color: #eaeaea;">
            <div class="head-detail d-flex justify-content-between align-items-center">
               <div class="left">
                  <h2 class="fw-bold mb-2" style="border-bottom: 3px solid #000; width: 25%;"><?= esc($kamar['id_kamar']) ?></h2>
                  <p class="text-muted mb-1">Kamar <?= esc($kamar['no_kamar']) ?> <?= ucfirst($kamar['kategori']) ?>: <span class="<?= $kamar['status_kamar'] == 'kosong' ? 'text-danger' : 'text-success' ?>"><?= ucfirst($kamar['status_kamar']) ?></span></p>
                  <p class="fw-bold fs-4">
                     Rp <?= number_format($kamar['harga_sewa'], 0, ',', '.') ?> / bulan
                  </p>
               </div>

               <div class=" right">
                  <i class="bi bi-exclamation-triangle-fill text-warning fs-3"
                     role="button"
                     data-bs-toggle="modal"
                     data-bs-target="#aturanModal"
                     title="Lihat Aturan">
                  </i>
               </div>
            </div>
            <hr>

            <h5 class="fw-bold">Deskripsi</h5>
            <p><?= esc($kamar['deskripsi']) ?></p>

            <h5 class="fw-bold mt-4">Fasilitas Umum</h5>
            <ul class="list-unstyled">
               <?php foreach ($fasilitas as $item): ?>
                  <li>✔ <?= trim($item) ?></li>
               <?php endforeach; ?>
            </ul>

            <div class="mt-4 d-flex gap-3 flex-wrap">
               <a href="https://wa.me/6281317204156" class="btn btn-outline-success d-flex align-items-center gap-2">
                  <i class="bi bi-whatsapp"></i> Chat Admin
               </a>
               <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ajukanSewaModal">
                  Ajukan Sewa
               </a>
            </div>
         </div>
      </div>

      <!-- modal form -->

      <!-- Modal Aturan -->
      <div class="modal fade" id="aturanModal" tabindex="-1" aria-labelledby="aturanModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title fw-bold" id="aturanModalLabel">Aturan dan Ketentuan Kos</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <ul class="list-group list-group-flush">
                     <li class="list-group-item"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Dilarang membawa tamu menginap tanpa izin pengelola.</li>
                     <li class="list-group-item"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Jam malam pukul 23.00, pintu akan dikunci.</li>
                     <li class="list-group-item"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Dilarang merusak fasilitas kos.</li>
                     <li class="list-group-item"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Kebersihan kamar dan lingkungan wajib dijaga.</li>
                     <li class="list-group-item"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Pembayaran sewa maksimal tanggal 5 setiap bulan.</li>
                  </ul>
               </div>


               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
               </div>
            </div>
         </div>
      </div>

      <!-- Modal Ajukan Sewa -->
      <div class="modal fade ajukanSewa" id="ajukanSewaModal" tabindex="-1" aria-labelledby="ajukanSewaModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h4 class="modal-title fw-bold text-success" id="ajukanSewaModalLabel">Form Pengajuan Sewa Kamar</h4>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form action="<?= base_url('ajukanSewa/simpan') ?>" method="POST" enctype="multipart/form-data">
                  <div class="modal-body">
                     <p class="text-muted small">
                        <strong>ID Kamar:</strong> <?= esc($kamar['id_kamar']) ?>
                     </p>

                     <!-- Biodata -->
                     <h5 class="font-monospace fst-italic fw-bold mb-3 text-danger">*Data Calon Penyewa</h5>
                     <input type="hidden" name="id_kamar" value="<?= esc($kamar['id_kamar']) ?>">

                     <!-- Nama Lengkap -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" placeholder="Contoh: Sjahrudin Namrud" required>
                     </div>

                     <!-- Pekerjaan -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Pekerjaan</label>
                        <input type="text" class="form-control" name="pekerjaan" placeholder="Contoh: Karyawan / Mahasiswa" required>
                     </div>

                     <!-- Status -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Status</label>
                        <select class="form-select" name="status_tenant" required>
                           <option value="">-- Pilih Status --</option>
                           <option value="Lajang">Lajang</option>
                           <option value="Menikah">Menikah</option>
                        </select>
                     </div>

                     <!-- Nomor HP -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Nomor HP (WhatsApp)</label>
                        <input type="tel" class="form-control" name="no_whatsapp" placeholder="Contoh: 08976765881" required>
                     </div>

                     <!-- Kontak Darurat -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Nomor Kontak Darurat</label>
                        <input type="tel" class="form-control" name="kontak_darurat" placeholder="Contoh: 08976765881" required>
                     </div>

                     <!-- Nama & Hubungan Kontak Darurat -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Nama - Status Hubungan</label>
                        <input type="text" class="form-control" name="nama_kontak_darurat" placeholder="Contoh: Udin - Teman" required>
                     </div>

                     <!-- Tanggal Pengisian Kamar -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Tanggal Pengisian Kamar</label>
                        <input type="date" class="form-control" name="tgl_pengisian" required>
                     </div>

                     <!-- Dokumen Pendukung -->
                     <h6 class="font-monospace fst-italic fw-bold mt-4 mb-3 text-danger">*Dokumen Pendukung - Max 1MB</h6>

                     <!-- Upload KTP -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Upload KTP <span class="text-danger">*</span></label>
                        <input type="file" class="form-control file-check" name="doc_ktp" accept="image/*,.pdf" required>
                     </div>

                     <!-- Upload KK -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Upload KK <span class="text-danger">*</span></label>
                        <input type="file" class="form-control file-check" name="doc_kk" accept="image/*,.pdf" required>
                     </div>

                     <!-- Upload Surat Nikah -->
                     <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Upload Surat Nikah <span class="text-muted">(opsional jika sudah menikah)</span></label>
                        <input type="file" class="form-control file-check" name="doc_suratnikah" accept="image/*,.pdf">
                     </div>


                     <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                     </div>
               </form>

            </div>
         </div>
      </div>
   </div>
</div>
<div class="lineButton" style="width: 100%; ">
   <a href="<?= site_url('#daftarKamar') ?>" class="btn btn-success" style=" margin: 22px auto; display: block; width: 20%; padding: 10px 0;">
      Kembali
   </a>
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


<button id="chat-button"><strong>?</strong></button>

<!-- Chat Box -->
<div id="chat-box">
   <div id="chat-header" style="display: flex; justify-content: space-between; align-items: center;">
      <span>Kobardi Bot</span>

      <button onclick="toggleChat()" class="bg-transparent text-white border-0 p-0 m-0 shadow-none focus-outline-none">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-minus">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
            <path d="M9 12l6 0" />
         </svg>
      </button>
   </div>

   <div id="chat-body"></div>

   <div id="chat-quick">
      <!-- <button onclick="sendQuickQuestion('Berapa harga kelapa muda?')">💰 Harga</button> -->
      <button onclick="sendQuickQuestion('Bisa bayar tahunan?')">Bisa bayar tahunan?</button>
      <button onclick="sendQuickQuestion('Persyaratannya apa aja kak?')">Persyaratannya apa aja kak?</button>
      <button onclick="sendQuickQuestion('Kalo sewa kamar untuk 3 orang bisa?')">Kalo sewa kamar untuk 3 orang ?</button>
      <button onclick="sendQuickQuestion('Ada aturan bebas ga?')">Bebas aturan?</button>
      <button onclick="sendQuickQuestion('Perbulannya berapa?')">Perbulannya berapa?</button>
   </div>

   <div id="chat-input">
      <!-- <input type="textarea" id="chat-message" placeholder="Tulis pertanyaan..."> -->
      <textarea id="chat-message" placeholder="Tulis pertanyaan..." rows="2" style="resize:none; width: 100%;"></textarea>

      <button onclick="sendMessage()">➤</button>
   </div>
</div>
<script>
   const chatBox = document.getElementById("chat-box");
   const chatButton = document.getElementById("chat-button");
   let lastUserMessage = "";

   // Toggle dari tombol bulat & tombol tutup (X)
   function toggleChat() {
      chatBox.classList.toggle("show");
   }

   chatButton.addEventListener("click", toggleChat);

   function appendMessage(type, text) {
      const msg = document.createElement("div");
      msg.className = type;
      msg.innerHTML = `<div>${text}</div>`;

      document.getElementById("chat-body").appendChild(msg);
      document.getElementById("chat-body").scrollTop = document.getElementById("chat-body").scrollHeight;
   }

   function sendMessage() {
      const input = document.getElementById("chat-message");
      const message = input.value.trim();
      if (!message) return;
      appendMessage("user", message);
      lastUserMessage = message;
      input.value = "";

      fetch("/chatbot/send", {
            method: "POST",
            headers: {
               "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "message=" + encodeURIComponent(message)
         })
         .then(res => res.json())
         .then(data => {
            appendMessage("bot", data.reply);

            if (data.unknown) {
               const waLink = "https://wa.me/628976313880?text=" + encodeURIComponent(
                  "Halo Admin, saya sebelumnya menanyakan: '" + lastUserMessage + "' tapi bot tidak bisa menjawab. Mohon bantuannya ya."
               );
               appendMessage("bot", `<a href="${waLink}" target="_blank" style="color:green;">👉 Kirim ke Admin via WhatsApp</a>`);
            }
         });
   }

   function sendQuickQuestion(text) {
      document.getElementById("chat-message").value = text;
      sendMessage();
   }
   // Tutup chat box kalau klik di luar chat-box dan chat-button
   document.addEventListener("click", function(event) {
      const isClickInsideBox = chatBox.contains(event.target);
      const isClickOnButton = chatButton.contains(event.target);

      if (!isClickInsideBox && !isClickOnButton) {
         chatBox.classList.remove("show");
      }
   });
   document.getElementById("chat-message").addEventListener("keydown", function(event) {
      if (event.key === "Enter") {
         event.preventDefault(); // cegah newline jika ada
         sendMessage();
      }


   });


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
      const fileInputs = document.querySelectorAll('.file-check');

      fileInputs.forEach(input => {
         input.addEventListener('change', function() {
            const file = this.files[0];
            if (file && file.size > 1024 * 1024) { // 1 MB
               alert(`File "${file.name}" terlalu besar! Maksimal 1MB.`);
               this.value = ''; // reset input
            }
         });
      });
   });


   // logic status nikah=> required image (surat nikah)
   document.addEventListener('DOMContentLoaded', function() {
      const statusSelect = document.querySelector('select[name="status_tenant"]');
      const suratNikahInput = document.querySelector('input[name="doc_suratnikah"]');
      const labelSuratNikah = suratNikahInput.closest('.mb-4').querySelector('label');

      statusSelect.addEventListener('change', function() {
         if (this.value === 'Menikah') {
            suratNikahInput.setAttribute('required', 'required');
            labelSuratNikah.innerHTML = 'Upload Surat Nikah <span class="text-danger">*</span>';
         } else {
            suratNikahInput.removeAttribute('required');
            labelSuratNikah.innerHTML = 'Upload Surat Nikah <span class="text-muted">(opsional jika sudah menikah)</span>';
         }
      });
   });
</script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->include('layout/footer') ?>