<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="shortcut icon" href="<?= base_url('assets/images/logoWeb.png') ?>" type="image/x-icon" />
   <title><?= $title ?? 'Kobardi' ?></title>

   <!-- ========== All CSS files linkup ========= -->
   <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url(' assets/css/lineicons.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/materialdesignicons.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/fullcalendar.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>" />
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


   <!-- tabler-icon -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.28.1/tabler-icons.min.css" integrity="sha512-UuL1Le1IzormILxFr3ki91VGuPYjsKQkRFUvSrEuwdVCvYt6a1X73cJ8sWb/1E726+rfDRexUn528XRdqrSAOw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">


   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>
   <script src="<?= base_url('assets/js/app.js') ?> "></script>
   <!-- alpineJs -->
   <script>
      window.isAdmin = <?= session('isAdmin') ? 'true' : 'false' ?>;
   </script>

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

      #autocomplete-list div {
         padding: 5px;
         cursor: pointer;
      }

      #autocomplete-list div:hover {
         background-color: #f0f0f0;
      }
   </style>
</head>

<body x-data="products">
   <!-- ======== Preloader =========== -->
   <div id="preloader" style="display: flex; align-items: center; justify-content: center; position: fixed; z-index: 9999; background: #fff; top: 0; left: 0; width: 100%; height: 100%;">
      <div class="text-center">
         <img src="<?= base_url('assets/images/logoWeb.png') ?>" class="spinner-grow spinner-bg" role="status" alt="Logo" style="width: 80px; height: auto; ">
         <div class="mt-2 fw-bold">Mohon tunggu…</div>
      </div>
   </div>
   <!-- navbar/header -->
   <nav id="navbar" class="navbar sticky-top navbar-expand-lg" style="width: 100vw;">
      <div class="container">
         <div class="navbar-logo px-3">
            <a href="<?= site_url('/') ?>" class="d-flex align-items-center" style="margin-left: -15px;">
               <img src="<?= base_url('assets/images/logoWeb.png') ?>" alt="logo" width="60px" />
               <p class="m-0 p-0 font-monospace fw-bolder lh-sm" style="color: #104602ff;">Kobardi</p>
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
            <!-- <a href="<?= base_url('#produkFix') ?>">Produk</a> -->
            <div class="d-flex navbar-nav justify-content-around text-center ms-auto " id="link-ul" style="width: 43%;">
               <a class="nav-link textLink" href="/#top">Beranda</a>
               <a class="nav-link textLink" href="/#tentangKami">Tentang Kami</a>
               <a class="nav-link textLink" href="/#daftarKamar">Daftar Kamar</a>

               <!-- LOGIN -->
               <a class="nav-link textLink" href="<?= base_url('login') ?>" style="color: black;" type="button">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-user icons-tabler-outline">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                     <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                     <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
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
                     <img src="<?= base_url('assets/images/logoKobardi.jpeg') ?>" alt="logo" width="50px" />Login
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


   </div>