<?= $this->include('layout/header') ?>

<!-- halaman dinamis -->

<!-- main -->
<!-- HERO SECTION -->
<div class="container-fluid bagian-satu py-4 py-lg-5" id="bagian-satu">
   <div class="container">
      <div class="row align-items-center g-3 g-lg-5 ">

         <!-- Kiri: Teks -->
         <div class="col-lg-6 text-start text-lg-start text-center " id="img-hiro-text" style="color: grey; padding: 0 40px; margin-top: -22px; ">
            <h1 class="text-success mb-3 fw-bold font-monospace" style="font-size: 2.8rem;">
               "Cari Kontrakan yang Murah di daerah Kalideres?"
            </h1>
            <p class="mb-3">
               <i>Tenang, Kontrakan Baba Wardi siap jadi solusi dengan lokasi strategis, harga terjangkau, dan fasilitas nyaman</i>
            </p>
            <a href="#daftarKamar" class="btn-produk d-inline-flex align-items-center fw-semibold">
               <span class="poppins">Lihat Daftar Kamar</span>
               <span class="icon ms-2">
                  <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 448 512"
                     width="16" height="16"
                     class="svg-icon">
                     <path d="M438.6 278.6c12.5-12.5 
                       12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 
                       0s-12.5 32.8 0 45.3L338.8 224H32c-17.7 0-32 
                       14.3-32 32s14.3 32 32 32h306.7L233.4 
                       393.4c-12.5 12.5-12.5 32.8 0 
                       45.3s32.8 12.5 45.3 0l160-160z" />
                  </svg>
               </span>
            </a>
         </div>

         <!-- Kanan: Gambar -->
         <div class="col-lg-6 text-center order-first order-lg-last" id="img-hiro-left" style="margin-top: -22px; z-index: 1;">
            <img src="<?= base_url('assets/images/heroIlustration.png') ?>"
               alt="Hero Illustration"
               class="img-fluid w-100"
               style="max-width: 600px;">

         </div>
      </div>
      <!-- <svg style="margin-top: -350px; z-index: -1;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
         <path fill="#28a745" fill-opacity="0.8" d="M0,288L480,192L960,64L1440,128L1440,320L960,320L480,320L0,320Z"></path>
      </svg> -->
      <svg class="waves" style="margin-top: -400px; z-index: -1;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
         <path fill="#28a745" fill-opacity="0.8" d="M0,192L480,256L960,224L1440,64L1440,320L960,320L480,320L0,320Z"></path>
      </svg>
   </div>
</div>

<!-- bagian-dua -->
<div class="container-fluid bagian-dua" id="tentangKami">
   <h1 class="text-center text-success">Tentang Kami</h1>
   <span style="width: 8%; background-color: #666; height: 3px; display:block; margin: 12px auto ; text-align: center;"></span>
   <div class="container">
      <div class="row align-items-center g-3 g-lg-5 mb-3">
         <!-- Profile -->

         <!-- Gambar -->
         <div class="col-lg-6 order-1 order-lg-1 text-center"
            id="img-tentangKami"
            style="margin-top: -22px; z-index: 1;">
            <img src="<?= base_url('assets/images/logoWeb.png') ?>"
               class="img-fluid w-100" alt="logo" style="max-width: 600px;" />
         </div>

         <!-- Teks -->
         <div class="col-lg-6 order-2 order-lg-2 text-start text-lg-start text-center"
            id="text-tentangKami"
            style="color: grey; padding: 0 40px; margin-top: -22px;">
            <h1 class="text-success mb-2 fw-bold font-monospace">
               "Kontrakan Baba Wardi"
            </h1>
            <p class="mb-3">
               Dikelola langsung oleh Bapak Suwardi, yang berdomisili di Kalideres, Tegal Alur, Jakarta Barat.
               Beliau membangun kontrakan ini dengan tujuan memberikan hunian yang nyaman, aman, murah serta terjangkau
               bagi siapa saja yang membutuhkan tempat tinggal di lokasi strategis dekat fasilitas umum.
            </p>
         </div>

      </div>
      <div class="row align-items-center g-3 g-lg-5" id="fasilitas" style="margin-top: -100px; margin-bottom: 70px;">
         <!-- fasilitas-->

         <!-- Gambar -->
         <div class="col-lg-6 order-2 order-lg-2 text-center"
            id="img-tentangKami"
            style="margin-top: -22px; z-index: 1;">
            <div id="carouselExampleIndicators"
               class="carousel slide"
               data-bs-ride="carousel"
               data-bs-interval="3000"
               data-bs-pause="hover">

               <div class="carousel-indicators">
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
               </div>

               <div class="carousel-inner">
                  <!-- Slide 1 -->
                  <div class="carousel-item active" style="background-image: url('/assets/images/kost.jpg'); background-size: cover; background-position: center; height: 450px;">
                     <div class="d-flex h-100 align-items-center justify-content-center">
                        <h2 class="text-white fst-italic">Area parkir khusus motor</h2>
                     </div>
                  </div>

                  <!-- Slide 2 -->
                  <div class="carousel-item" style="background-image: url('/assets/images/cctv 1.jpg'); background-size: cover; background-position: center; height: 450px;">
                     <div class="d-flex h-100 align-items-center justify-content-center">
                        <h2 class="text-white fst-italic">Lingkungan yang selalu <br> diawasi CCTV keamanan</h2>
                     </div>
                  </div>

                  <!-- Slide 3 -->
                  <div class="carousel-item" style="background-image: url('/assets/images/airbersih.jpg'); background-size: cover; background-position: center; height: 450px;">
                     <div class="d-flex h-100 align-items-center justify-content-center">
                        <h2 class="text-white fst-italic">Air Bersih</h2>
                     </div>
                  </div>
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

         <!-- Teks -->
         <div class="col-lg-6 order-1 order-lg-1 text-start text-lg-start text-center"
            id="text-tentangKami"
            style="color: grey; padding: 0 40px; margin-top: -22px;">
            <h1 class="text-success mb-2 fw-bold font-monospace">
               "Fasilitas"
            </h1>
            <p class="mb-5" id="text-fasilitas">
               Kontrakan Baba Wardi menyediakan beberapa fasilitas untuk menunjang kenyamanan para penyewa, seperti: tersedia area parkir khusus motor, dilengkapi cctv untuk keamanan, serta listrik dan air bersih yang dapat digunakan sesuai kebutuhan penyewa
            </p>
         </div>

      </div>
      <div class="row align-items-center g-3 g-lg-5 mb-3">
         <!-- s&k -->

         <!-- Gambar -->
         <div class="col-lg-6 order-1 order-lg-1 text-center"
            id="img-tentangKami"
            style="margin-top: -22px; z-index: 1;">
            <img src="<?= base_url('assets/images/termCondition.png') ?>"
               id="img-termCondition" class="img-fluid w-100 mb-5" alt="logo" style="max-width: 380px;" />
         </div>

         <!-- Teks -->
         <div class="col-lg-6 order-2 order-lg-2 text-start text-lg-start text-center"
            id="text-tentangKami"
            style="color: grey; padding: 0 40px; margin-top: -22px;">
            <h1 class="text-success mb-2 fw-bold font-monospace">
               "Syarat & Ketentuan"
            </h1>
            <p class="mb-2">
               Untuk menjaga kenyamanan bersama, Kontrakan Baba Wardi memiliki beberapa aturan yang perlu dipatuhi oleh seluruh penyewa:
               <hr>
            </p>



            <i class="bi bi-pencil-fill text-success me-2"></i>
            Tidak diperkenankan membawa orang menginap tanpa seizin pengelola.
            <br>


            <i class="bi bi-pencil-fill text-success me-2"></i>
            Dilarang melakukan kegiatan yang mengganggu ketertiban atau melanggar norma kesopanan.
            <br>


            <i class="bi bi-pencil-fill text-success me-2"></i>
            Setiap penyewa wajib menjaga kebersihan dan keamanan lingkungan kontrakan.
            <br>


            <i class="bi bi-pencil-fill text-success me-2"></i>
            Biaya listrik ditanggung masing-masing penyewa sesuai penggunaan.
            <br>


            <i class="bi bi-pencil-fill text-success me-2"></i>
            Pembayaran kontrakan dilakukan tepat waktu.
            <br>


            <i class="bi bi-pencil-fill text-success me-2"></i>
            Dilarang dijadikan tempat usaha dan disewakan kembali kepada pihak lain.
            <br>


            <i class="bi bi-pencil-fill text-success me-2"></i>
            Penyewa tidak diperkenankan mengubah bangunan tanpa izin tertulis pemilik.    
         </div>

      </div>
   </div>

</div>
<!-- bagian-dua -->

<!-- bagian-tiga -->
<div class="container-fluid bagian-tiga" id="daftarKamar">
   <h1 class="text-center text-success">Daftar Kamar</h1>
   <span style="width: 8%; background-color: #666; height: 3px; display:block; margin: 12px auto ; text-align: center;"></span>
   <div class="container">
      <div class="row justify-content-center align-items-center mb-3">
         <?php if (!empty($kamar) && is_array($kamar)): ?>
            <?php foreach ($kamar as $k): ?>
               <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
                  <a href="<?= base_url('kamar/' . $k['id_kamar']) ?>"
                     class="overlay-container position-relative d-block text-decoration-none">

                     <!-- Gambar kamar -->
                     <img src="<?= base_url('uploads/kamar/thumbnail/' . ($k['thumbnail'] ?? 'default.jpg')) ?>"
                        class="img-fluid rounded shadow-sm"
                        alt="<?= esc($k['no_kamar']) ?>">


                     <!-- Overlay -->
                     <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
                        <h5 class="mb-1"><?= esc(strtoupper($k['id_kamar'])) ?></h5>
                        <small>"Kamar <?= ucfirst(esc($k['no_kamar'])) . ' ' . esc($k['kategori']) ?>"</small>

                        <!-- Status -->
                        <small class="status <?= ($k['status_kamar'] == 'kosong') ? 'text-danger' : 'text-success' ?>">
                           <?= ucfirst(esc($k['status_kamar'])) ?>
                        </small>
                     </div>
                  </a>
               </div>
            <?php endforeach; ?>
         <?php else: ?>
            <div class="col-12 text-center">
               <p class="text-muted">Belum ada data kamar.</p>
            </div>
         <?php endif; ?>
      </div>

      <!-- <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 text-center mb-3">
         <a href="<?= base_url('kamar/detail/6') ?>" class="overlay-container position-relative d-block text-decoration-none">
            <img src="<?= base_url('assets/images/gambarContoh.jpg') ?>" class="img-fluid rounded shadow-sm" alt="Kamar 6">

            <div class="overlay-text d-flex flex-column justify-content-center align-items-center">
               <h5 class="mb-1">KA6</h5>
               <small>Kamar atas 6</small>
               <small class="status">Kosong</small>
            </div>
         </a>
      </div> -->




   </div>


</div>


</div>
<!-- bagian-tiga -->



<!-- end-main -->
<!-- halaman dinamis -->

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
</script>




<?= $this->include('layout/footer') ?>