<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="shortcut icon" href="<?= base_url('assets/images/logo/logo1-removebg.png') ?>" type="image/x-icon" />
   <title><?= $title ?? 'Kelapa El-Kite' ?></title>

   <!-- ========== All CSS files linkup ========= -->
   <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url(' assets/css/lineicons.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/materialdesignicons.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/fullcalendar.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>" />

   <!-- tabler-icon -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.28.1/tabler-icons.min.css" integrity="sha512-UuL1Le1IzormILxFr3ki91VGuPYjsKQkRFUvSrEuwdVCvYt6a1X73cJ8sWb/1E726+rfDRexUn528XRdqrSAOw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <!-- alpineJs -->
   <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
   <script src="<?= base_url('assets/js/app.js') ?> "></script>
   <!-- alpineJs -->


   <style>
      body {
         height: 1000px;
      }

      [x-cloak] {
         display: none !important;
      }

      .hidden {
         display: none;
      }

      .qris-container {
         border: 1px solid #ccc;
         padding: 10px;
         margin-top: 10px;
         background-color: #f9f9f9;
      }

      .qris-container img {
         max-width: 200px;
         display: block;
         margin-bottom: 10px;
      }

      small {
         color: #555;
         font-style: italic;
      }
   </style>
</head>

<body x-data="products">

   <!-- navbar/header -->
   <nav id="navbar" class="navbar sticky-top navbar-expand-lg" style="width: 100vw;">
      <div class="container ">
         <div class="navbar-logo px-3">
            <a href="<?= site_url('/') ?>" class="d-flex align-items-center">
               <img src="<?= base_url('assets/images/logo/logo1-removebg.png') ?>" alt="logo" width="60px" />
               <p class="m-0 p-0 font-monospace fw-bolder lh-sm" style="color: black ;">elapa <br><span style="margin-top: -100px;">El-Kite</span> </p>
            </a>
         </div>
         <button class="collapsed navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="toggler-icon top-bar"></span>
            <span class="middle-bar toggler-icon"></span>
            <span class="bottom-bar toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="d-flex navbar-nav justify-content-around text-center ms-auto " id="link-ul" style="width: 43%;">
               <a class="nav-link textLink" href="<?= site_url('/') ?>">Beranda</a>
               <a class="nav-link textLink" href="<?= site_url('/#tentangKami') ?>">Tentang Kami</a>
               <a class="nav-link textLink" href="<?= site_url('/#produk') ?>">Produk </a>
               <!-- LOGIN -->
               <!-- <a class="nav-link textLink" href="" style="color: black;" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-user icons-tabler-outline">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                     <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                     <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                  </svg>
               </a> -->

               <!-- Shop-cart -->
               <a class="nav-link textLink position-relative" href="#" style="color: black;" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                  <!-- Badge jumlah item di keranjang -->
                  <span
                     class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                     style="position: absolute; z-index: 1;"
                     x-show="cartItemCount > 0"
                     x-text="cartItemCount"></span>

                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-cart">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                     <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                     <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                     <path d="M17 17h-11v-14h-2" />
                     <path d="M6 5l14 1l-1 7h-13" />
                  </svg>
               </a>


            </div>
         </div>
      </div>
   </nav>
   <!-- end-navbar/header -->
   <!-- loginModal-->
   <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
         <div class="modal-content">
            <div class="login-box">
               <div class="d-flex justify-content-between mb-3 top" style="margin-top: -20px;">
                  <h2 class="d-flex align-items-center mx-auto">
                     <img src="<?= base_url('assets/images/logo/logo1-removebg.png') ?>" alt="logo" width="50px" />Login
                  </h2>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form>
                  <div class="form-group">
                     <input type="text" class="form-control" id="username" placeholder=" " required autocomplete="off">
                     <label for="username">Username Admin<span class="text-danger"> *</span></label>
                  </div>
                  <div class="form-group">
                     <input type="password" class="form-control" id="password" placeholder=" " required autocomplete="off">
                     <label for="password">Password <span class="text-danger"> *</span></label>
                  </div>
                  <button type="submit" class="btn btn-brown btnHover w-100">Login</button>
               </form>
            </div>



         </div>
      </div>
   </div>
   <!-- end-loginModal-->
   <!-- OFFCANVAS Keranjang -->



   <!-- tag html dan pembuka body pada umumnya karena ini adalah template header -->
   <div x-data="cartView" class="noselect">

      <!-- offcanvas keranjang -->
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="min-width: 65%;">
         <div class="offcanvas-header border-bottom d-flex align-items-center">
            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">• Keranjang belanja</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
         </div>

         <!-- Mengatur Konten sesuai currentView -->
         <div class="offcanvas-body d-flex flex-column justify-content-between">
            <!-- Tampilkan Keranjang Belanja -->

            <!-- ✅ Gambar keranjang kosong -->
            <template x-if="currentView === 'cart' && cart.length === 0">
               <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-height: 65vh;">
                  <img src="<?= base_url('assets/images/cart0.jpg') ?>"
                     alt="Keranjang Kosong"
                     width="350" height="350">
                  <h1 class=" p-3 rounded text-success text-capitalize" style="z-index: 999; margin-top: -53px;  ">Oops! Keranjangmu <br>masih kosong sobat...</h1>
               </div>

            </template>
            <!-- ✅ KERANJANG ADA ISINYA -->
            <div
               x-show="currentView === 'cart' && cart.length > 0"
               class="cart-items"
               style="max-height: 65vh; overflow-y: auto;">

               <!-- ✅ Daftar produk di keranjang -->
               <template x-if="currentView === 'cart' && cart.length > 0">
                  <div class="cart-items" style="max-height: 65vh; overflow-y: auto;">
                     <template x-for="(item, index) in cart" :key="index">
                        <div class="d-flex align-items-center border-bottom py-2">
                           <img :src="'<?= base_url('uploads/products/') ?>' + item.foto_produk" class="me-3" alt="Produk" height="80">
                           <div class="flex-grow-1">
                              <div class="fw-semibold" x-text="item.nama_produk"></div>
                              <small class="text-muted">
                                 <span @click="decreaseQuantity(index)" class=" btncstm btncstmHover me-2 rounded">-</span>
                                 <span x-text="item.quantity"></span>
                                 <span @click="increaseQuantity(index)" class=" btncstm btncstmHover ms-2 rounded">+</span>
                                 &bull; <span x-text="formatRupiah(item.harga)"></span>
                              </small>
                           </div>

                           <div class="fw-semibold" x-text="formatRupiah(item.harga * item.quantity)"></div>

                           <button class="btn-custom-rmv-cart ms-4 me-2" @click="removeFromCart(index)">
                              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                 <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                 <path d="M4 7l16 0" />
                                 <path d="M10 11l0 6" />
                                 <path d="M14 11l0 6" />
                                 <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                 <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                              </svg>
                           </button>
                        </div>
                     </template>
                  </div>
               </template>
            </div>


            <!-- Tampilkan Form Pembayaran -->
            <div x-show="currentView === 'form'" class="form-payment">
               <form @submit.prevent="checkout" class=" bg-white">
                  <div x-show="errorMessage" class="alert alert-warning" x-text="errorMessage"></div>
                  <!-- Nama -->


                  <div class="mb-3">
                     <label for="nama" class="form-label">Nama</label>
                     <input type="text" id="nama" class="form-control" x-model="dataDiri.nama" required placeholder="Masukkan Nama Anda" autocomplete="off">
                     <small id="error_nama" class="text-danger"></small>

                  </div>

                  <!-- No WhatsApp -->
                  <div class="mb-3">
                     <label for="no_hp" class="form-label">No WhatsApp</label>
                     <input type="tel"
                        id="no_hp"
                        class="form-control"
                        x-model="dataDiri.no_hp"
                        required
                        placeholder="Masukkan No WhatsApp Aktif"
                        autocomplete="off"
                        pattern="^08[0-9]{8,13}$"
                        title="Gunakan Whatsapp valid dengan format 08xxxxxxxx ">
                     <small id="error_no_hp" class="text-danger"></small>
                  </div>


                  <!-- Alamat Pengiriman -->
                  <div class="mb-3">
                     <label for="alamat" class="form-label">Alamat Pengiriman</label>
                     <a href="https://www.google.com/maps" target="_blank" class="btn btn-outline-primary">
                        Temukan Alamat
                     </a>
                     <textarea id="alamat" class="form-control" x-model="dataDiri.alamat" required placeholder="Masukkan Alamat Lengkap atau Alamat yang tersedia di gmaps" autocomplete="off"></textarea>
                  </div>
                  <button type="button" onclick="cekOngkir()">Cek Ongkir</button>

                  <p>Jarak: <span id="output_jarak">-</span></p>
                  <p>Ongkir: <span id="output_ongkir">-</span></p>


                  <!-- Metode Pengambilan Ambil di tempat/Antar ke Tujuan -->
                  <div class="mb-3">
                     <label for="metode_pengambilan" class="form-label">Metode Pengambilan</label>
                     <select id="metode_pengambilan" class="form-select" x-model="dataDiri.metode_pengambilan" required>
                        <option value="" disabled selected>Pilih Metode Pengambilan</option>
                        <option value="Ambil di Tempat">Ambil di Tempat</option>
                        <option value="Antar ke Tujuan">Antar ke Tujuan</option>
                     </select>
                  </div>

                  <!-- Metode Pembayaran Tunai/Transfer
                  <div class="mb-3">
                     <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                     <select id="metode_pembayaran" class="form-select" x-model="dataDiri.metode_pembayaran" required>
                        <option value="" disabled selected>Pilih Metode Pembayaran</option>
                        <option value="Tunai">Tunai - Cash on Delivery</option>
                        <option value="Non Tunai">Non Tunai - Transfer</option>
                     </select>
                  </div> -->

                  <div class="mb-3">
                     <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                     <select id="metode_pembayaran" class="form-select" x-model="dataDiri.metode_pembayaran" required>
                        <option value="" disabled selected>Pilih Metode Pembayaran</option>
                        <option value="Tunai">Tunai - Cash on Delivery</option>
                        <option value="Non Tunai">Non Tunai - Transfer</option>
                     </select>
                  </div>
                  <!-- MUNCUL ketika non tunai dipilih -->
                  <div id="pembayaran_nontunai" class="qris-container hidden text-center">
                     <h3 class="font-monospace mb-2">- Pembayaran Non Tunai -</h3>
                     <div class="right-nontunai border p-2">
                        <p><strong>Transfer bank: Andi Rahman Alamsyah</strong></p>
                        <p class="d-flex align-items-center justify-content-center">
                           1. Seabank - <span id="norek">901825465296</span><svg id="rekening" style="cursor: pointer;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-copy">
                              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                              <path d="M7 7m0 2.667a2.667 2.667 0 0 1 2.667 -2.667h8.666a2.667 2.667 0 0 1 2.667 2.667v8.666a2.667 2.667 0 0 1 -2.667 2.667h-8.666a2.667 2.667 0 0 1 -2.667 -2.667z" />
                              <path d="M4.012 16.737a2.005 2.005 0 0 1 -1.012 -1.737v-10c0 -1.1 .9 -2 2 -2h10c.75 0 1.158 .385 1.5 1" />
                           </svg>
                        </p>
                     </div>
                     <div class="left-nontunai border p-2 d-flex flex-column justify-content-center align-items-center">
                        <p class="mb-2"><strong>2. Qris: Usaha Bersama</strong></p>
                        <img src="<?= base_url('assets/images/QrisDana.jpeg') ?>" class="text-center d-" alt="QRIS Dana">
                     </div>
                     <small class="">Screenshot bukti pembayaran non tunai dan kirimkan ketika admin menghubungi mu.</small>
                  </div>


                  <!-- Zona Pengiriman
                  <div class="mb-2">
                     <label for="zona_pengiriman" class="form-label">Zona Pengiriman</label>
                     <select id="zona_pengiriman" class="form-select" x-model="dataDiri.zona_pengiriman" required>
                        <option value="" disabled selected>Zona Pengiriman Anda Masuk Syarat & Ketentuan?</option>
                        <option value="ya">Ya</option>
                        <option value="tidak">Tidak</option>
                     </select>
                  </div> -->

                  <!-- Tombol Kembali ke Keranjang -->
                  <button type="button" @click="currentView = 'cart'" class="btn btn-brown btnHover w-100 mt-3">Kembali ke Keranjang</button>


                  <!-- Tombol Checkout -->
                  <button type="submit" class="btn btn-brown btnHover w-100 mt-3">Buat Pesanan</button>
               </form>


            </div>

            <div class="border-top pt-3">
               <div class="d-flex justify-content-between mb-3">
                  <span class="fw-bold">Total</span>
                  <span class="fw-bold" x-text="formatRupiah(cart.reduce((total, item) => total + (item.harga * item.quantity), 0))"></span>
               </div>
               <!-- Tombol Lanjutkan Pembayaran, hanya muncul di tampilan keranjang -->
               <button
                  x-show="currentView === 'cart'"
                  @click="goToForm()"
                  class="btn btn-brown btnHover w-100">
                  Lanjutkan
               </button>
               <div x-show="showWarning"
                  x-transition
                  class="fixed inset-0 flex items-center justify-center ">
                  <div class="pb-3 rounded shadow-lg text-center max-w-sm w-full backdrop-blur-md"
                     style="background-color: rgba(255, 255, 255, 0.6);">


                     <p class="text-danger font-bold font-monospace text-lg pt-2 pb-2" x-text="warningMessage"></p>
                     <button @click="showWarning = false" class="btn btn-brown px-4 py-2 bg-red-500 text-white rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-down">
                           <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                           <path d="M12 5l0 14" />
                           <path d="M18 13l-6 6" />
                           <path d="M6 13l6 6" />
                        </svg>
                     </button>
                  </div>
               </div>
            </div>

         </div>
      </div>


   </div>