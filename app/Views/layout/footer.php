<!-- footer -->
<br>
<br>
<hr style="width: 100vw;">
<section class="footer  p-4" id="footer">
   <div class="container d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4" style="width: 100%;">
      <!-- logo -->
      <div class="bagian-logo d-flex flex-column align-items-start" style="width: 30%; ">
         <div class="navbar-logo navlogo p-0" style="width: 200px;">
            <a href="<?= site_url('/') ?>" class="d-flex align-items-center">
               <img src="<?= base_url('assets/images/logoWeb.png') ?>" alt="logo" width="60px" />
               <p class="m-0 p-0 font-monospace fw-bolder lh-sm" style="color: #104602ff;">Kobardi</p>
            </a>
         </div>
         <div class="teks-info px-3">
            <p style="font-size: 16px; line-height: 22px;"><span class="border-bottom">Alamat:</span><br>
               Jl. Lingkungan 3, RT009/RW09, Tegal Alur, Kecamatan Kalideres, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11820
            </p>
         </div>
      </div>

      <div class="bagian-customer-support d-flex flex-column  align-items-start p-3">
         <div class="navigasiCs">
            <h4 class="text-center-custom" style="margin: auto;">Navigasi</h4>

            <!-- <h5 class="fw-bold mb-3">Navigasi</h5> -->
            <ul class="list-unstyled">
               <li class="mt-3 mb-1">
                  <a href="<?= base_url('/') ?>" style="font-size: 16px; line-height: 22px;" class="text-decoration-none text-dark">Beranda</a>
               </li>
               <li class="mb-1">
                  <a href="<?= base_url('/#tentangKami') ?>" style="font-size: 16px; line-height: 22px;" class="text-decoration-none text-dark">Tentang Kami</a>
               </li>
               <li class="mb-1">
                  <a href="<?= base_url('/#daftarKamar') ?>" style="font-size: 16px; line-height: 22px;" class="text-decoration-none text-dark">Daftar Kamar</a>
               </li>
               <li class="mb-1">
                  <a href="<?= base_url('login') ?>" style="font-size: 16px; line-height: 22px;" class="text-decoration-none text-dark">Login</a>
               </li>
            </ul>
         </div>
      </div>
      <div class="bagian-customer-support d-flex flex-column align-items-start p-3" style="width: 25%;">
         <ul class="list-unstyled faq">
            <h4 class="text-center-custom">Pertanyaan Umum (FAQ)</h4>
            <li class="mt-3">
               <p>Bisa bayar tahunan?</p>
            </li>
            <li>
               <p>Persyaratannya apa aja?</p>
            </li>
            <li>
               <p>Kalau sewa untuk 3 orang bisa?</p>
            </li>
            <button onclick="openChat(event)" class="buttonAdmin buttonAdmin-hover text-center-custom">
               Tanya Kobardi Bot
               <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="icon icon-tabler icon-tabler-robot">
                  <rect x="4" y="8" width="16" height="12" rx="2" />
                  <circle cx="8" cy="14" r="1" />
                  <circle cx="16" cy="14" r="1" />
                  <path d="M12 8v-3" />
                  <path d="M9 4h6" />
               </svg>
            </button>

         </ul>

      </div>
      <div class="bagian-customer-support d-flex flex-column align-items-start p-3">
         <div class="dukunganPelanggan">
            <h4 class="text-center-custom">Dukungan Pelanggan</h4>
            <p style="font-size: 16px; line-height: 22px;" class="mt-3 text-center-custom">
               Email : <strong>kobardi14@gmail.com</strong><br>
               Telepon: <strong> +6281317204156</strong>
            </p>
            <a href="https://wa.me/6281317204156" class="buttonAdmin buttonAdmin-hover text-center-custom">
               Chat Admin Langsung
               <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-whatsapp">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                  <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
               </svg>
            </a>
         </div>

      </div>



   </div>
   <!-- <hr style="width: 100vw;"> -->
</section>
<hr style="width: 100vw;">
<div class="container d-flex justify-content-center align-items-center pb-3" id="copyright" style="width: 100vw;">
   <span style="width: 100%;text-align: center;">
      ©2025 Kobardi
      All rights reserved.
   </span>
</div>

<div
   x-data="{
    show: false,
    message: '',
    init() {
      window.addEventListener('toast', e => {
        this.message = e.detail;
        this.show = true;

        setTimeout(() => {
          this.show = false;
        }, 3000);
      });
    }
  }"
   x-show="show"
   x-transition.opacity.duration.300ms
   x-text="message"
   x-cloak
   style="
    position: fixed;
    bottom: 1rem;
    right: 1rem;
    background: #f87171;
    color: white;
    padding: 1rem;
    border-radius: 0.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    z-index: 9999;
    pointer-events: none;
  ">
</div>









<!-- footer -->






<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?> "></script>
<script src="<?= base_url('assets/js/Chart.min.js') ?> "></script>
<script src="<?= base_url('assets/js/dynamic-pie-chart.js') ?> "></script>
<script src="<?= base_url('assets/js/moment.min.js') ?> "></script>
<script src="<?= base_url('assets/js/fullcalendar.js') ?> "></script>
<script src="<?= base_url('assets/js/jvectormap.min.js') ?> "></script>
<script src="<?= base_url('assets/js/world-merc.js') ?>"></script>
<script src="<?= base_url('assets/js/polyfill.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?> "></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- script -->
<script>
   function openChat(e) {
      if (e) e.preventDefault();
      if (e) e.stopPropagation();

      const chatBox = document.getElementById("chat-box");
      if (!chatBox) return; // chat belum ada di halaman ini

      chatBox.classList.add("show");
   }




   document.querySelectorAll('a[href^="#"]').forEach(link => {
      link.addEventListener('click', function(e) {
         const href = this.getAttribute('href');

         if (href && href !== '#' && document.querySelector(href)) {
            e.preventDefault();

            const target = document.querySelector(href);
            if (target) {
               target.scrollIntoView({
                  behavior: 'smooth'
               });
            }
         }
      });
   });
</script>
<!-- Tambahkan ini di bawah body, atau di mana pun di halaman -->

</body>

</html>