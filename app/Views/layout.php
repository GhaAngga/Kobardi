<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="shortcut icon" href="<?= base_url('assets/images/logoWeb.png') ?>" type="image/x-icon" />
   <title>Kobardi</title>

   <!-- ========== All CSS files linkup ========= -->
   <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/lineicons.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/materialdesignicons.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/fullcalendar.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
   <!-- tabler-icon -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.28.1/tabler-icons.min.css" integrity="sha512-UuL1Le1IzormILxFr3ki91VGuPYjsKQkRFUvSrEuwdVCvYt6a1X73cJ8sWb/1E726+rfDRexUn528XRdqrSAOw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>



<body>
   <!-- ======== Preloader =========== -->
   <div id="preloader" style="display: flex; align-items: center; justify-content: center; position: fixed; z-index: 9999; background: #fff; top: 0; left: 0; width: 100%; height: 100%;">
      <div class="text-center">
         <img src="<?= base_url('assets/images/logoWeb.png') ?>" class="spinner-grow spinner-bg" role="status" alt="Logo" style="width: 80px; height: auto; ">
         <div class="mt-2 fw-bold">Mohon tunggu…</div>
      </div>
   </div>


   <!-- ======== Preloader =========== -->

   <!-- ======== sidebar-nav start =========== -->
   <aside class="sidebar-nav-wrapper sidenav">
      <div class="navbar-logo px-3">
         <a href="<?= site_url('/') ?>" class="d-flex align-items-center">
            <img src="<?= base_url('assets/images/logoWeb.png') ?>" alt="logo" width="60px" />
            <p class="m-0 p-0 font-monospace fw-bolder lh-sm" style="color: #104602ff;">Kobardi</p>
         </a>
      </div>
      <nav class="sidebar-nav ">
         <ul>
            <li class="nav-item">
               <a
                  href="<?= base_url('/admin/dashboard') ?>" class="">
                  <span class="icon m-0">
                     <svg xmlns="http://www.w3.org/2000/svg" width="30" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-home">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none " />
                        <path d="M12.707 2.293l9 9c.63 .63 .184 1.707 -.707 1.707h-1v6a3 3 0 0 1 -3 3h-1v-7a3 3 0 0 0 -2.824 -2.995l-.176 -.005h-2a3 3 0 0 0 -3 3v7h-1a3 3 0 0 1 -3 -3v-6h-1c-.89 0 -1.337 -1.077 -.707 -1.707l9 -9a1 1 0 0 1 1.414 0m.293 11.707a1 1 0 0 1 1 1v7h-4v-7a1 1 0 0 1 .883 -.993l.117 -.007z" />
                     </svg>
                  </span>
                  <span class="textLink">Dashboard</span>
               </a>
            </li>

            <li class="nav-item">
               <a href="<?= site_url('/admin/kamar') ?> " class="">
                  <span class="icon m-0">
                     <svg xmlns="http://www.w3.org/2000/svg" width="30" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-clipboard-text">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M17.997 4.17a3 3 0 0 1 2.003 2.83v12a3 3 0 0 1 -3 3h-10a3 3 0 0 1 -3 -3v-12a3 3 0 0 1 2.003 -2.83a4 4 0 0 0 3.997 3.83h4a4 4 0 0 0 3.98 -3.597zm-2.997 10.83h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0 -2m0 -4h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0 -2m-1 -9a2 2 0 1 1 0 4h-4a2 2 0 1 1 0 -4z" />
                     </svg>
                  </span>
                  <span class="textLink">Kelola Kamar</span>
               </a>
            </li>


            <li class="nav-item nav-item-has-children ">
               <a
                  href="#0"
                  data-bs-toggle="collapse"
                  data-bs-target="#ddmenu_2"
                  aria-controls="ddmenu_2"
                  aria-expanded="false"
                  aria-label="Toggle navigation">
                  <span class="icon m-0 ">
                     <svg xmlns="http://www.w3.org/2000/svg" width="30" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-category">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M10 3h-6a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1 -1v-6a1 1 0 0 0 -1 -1z" />
                        <path d="M20 3h-6a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1 -1v-6a1 1 0 0 0 -1 -1z" />
                        <path d="M10 13h-6a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1 -1v-6a1 1 0 0 0 -1 -1z" />
                        <path d="M17 13a4 4 0 1 1 -3.995 4.2l-.005 -.2l.005 -.2a4 4 0 0 1 3.995 -3.8z" />
                     </svg>
                  </span>
                  <span class="textLink ">Menu</span>
               </a>
               <ul id="ddmenu_2" class="collapse show  dropdown-nav  pe-2 px-0 " style="margin-left: 56px;">
                  <li>
                     <a href="<?= site_url('/admin/data-tenant') ?>" class="textLink ms-4 <?= ($activeMenu ?? '') == 'data-tenant' ? 'active' : '' ?> ">Data tenant</a>
                  </li>
                  <li>
                     <a href="<?= site_url('/admin/data-pengajuan') ?>" class="textLink ms-4 <?= ($activeMenu ?? '') == 'data-pengajuan' ? 'active' : '' ?> ">Data Pengajuan</a>
                  </li>
                  <li>
                     <a href="<?= site_url('/admin/data-komplain') ?>" class="textLink ms-4 <?= ($activeMenu ?? '') == 'data-komplain' ? 'active' : '' ?> ">Data Komplain</a>
                  </li>
                  <hr style="color: #1e7733;">

               </ul>
            </li>


            <li class="nav-item">
               <a href="<?= base_url('logout') ?>">
                  <span class="icon m-0  ">
                     <svg xmlns="http://www.w3.org/2000/svg" width="30" height="24" viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-logout-2">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2" />
                        <path d="M15 12h-12l3 -3" />
                        <path d="M6 15l-3 -3" />
                     </svg>
                  </span>
                  <span class="textLink ">Logout</span>
               </a>
            </li>


         </ul>
      </nav>
      <div class="promo-box mb-4 text-center" style="position: absolute; bottom: 0; right: 0;">
         <div class="promo-icon ">
            <img class="mx-auto" src="<?= base_url('assets/images/logoWeb.png') ?>" width="60px" alt="Logo">
         </div>
         <h3>Kontrakan Baba Wardi</h3>
         <p>Ketahui tentang web ini untuk informasi lebih lanjut </p>
         <a href="/#tentangKami" id="kunjungi-halaman" target="_blank" rel="nofollow" class="main-btn btn-brown btnHover">
            Kunjungi Halaman
         </a>
      </div>
   </aside>
   <div class="overlay"></div>
   <!-- ======== sidebar-nav end =========== -->

   <!-- ======== main-wrapper start =========== -->
   <main class="main-wrapper">
      <!-- ========== header start ========== -->
      <header class="header">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-5 col-md-5 col-6">
                  <div class="header-left d-flex align-items-center">
                     <div class="menu-toggle-btn mr-15">
                        <button id="menu-toggle" class="main-btn btn-brown btnHover ">
                           <i class="lni lni-chevron-left me-2"></i> Menu
                        </button>
                     </div>

                  </div>
               </div>
               <div class="col-lg-7 col-md-7 col-6">
                  <div class="header-right">
                     <!-- profile start -->
                     <div class="profile-box ml-15">
                        <button class="dropdown-toggle bg-transparent border-0" type="button" id="profile"
                           data-bs-toggle="dropdown" aria-expanded="false">
                           <div class="profile-info">
                              <div class="info">
                                 <div class="image">
                                    <?php
                                    $profileImg = session()->get('profile_img');
                                    $profileUrl = $profileImg
                                       ? base_url('uploads/profile/' . $profileImg) . '?v=' . time()
                                       : base_url('assets/images/profileAdmin.jpg');
                                    ?>
                                    <img src="<?= base_url('uploads/profile/' . session()->get('profile_img')) . '?v=' . time() ?>"
                                       alt="Profile"
                                       class="rounded-circle"
                                       width="40"
                                       height="40" />




                                 </div>
                                 <div>
                                    <h6 class="fw-500"><?= session()->get('username'); ?>
                                    </h6>
                                    <p>Admin</p>
                                 </div>
                              </div>
                           </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile">
                           <li>
                              <div class="author-info flex items-center !p-1">
                                 <div class="content">
                                    <p class="text-sm font-monospace">
                                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-lock-minus">
                                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                          <path d="M12.5 21h-5.5a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v2" />
                                          <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                          <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                          <path d="M16 19h6" />
                                       </svg>
                                       <?= esc(session()->get('role') ?? session()->get('username')) ?>
                                       <?= esc(session()->get('id_tenant') ?? session()->get('username')) ?>

                                    </p>
                                 </div>

                              </div>
                           </li>
                           <li class="divider"></li>
                           <li>
                              <a href="<?= base_url('admin/profile') ?>">
                                 <i class="lni lni-user"></i> Profile
                              </a>
                           </li>
                           <li>
                              <a href="<?= base_url('admin/settings') ?>"> <i class="lni lni-cog"></i> Settings </a>
                           </li>
                           <li class="divider"></li>
                           <li>
                              <a href=<?= base_url('logout') ?>> <i class="lni lni-exit"></i> Sign Out </a>
                           </li>
                        </ul>
                     </div>
                     <!-- profile end -->
                  </div>
               </div>
            </div>
         </div>
      </header>
      <!-- ========== header end ========== -->

      <!-- ========== section start ========== -->
      <section class="section ">
         <div class="container ">
            <!-- ========== title-wrapper start ========== -->
            <div class="title-wrapper pt-30">
               <div class="row align-items-center">
                  <div class="col-md-6">
                     <div class="title">



                        <!-- tampilan -->

                     </div>
                  </div>
                  <!-- end row -->
               </div>
               <!-- ========== title-wrapper end ========== -->
               <?= $this->renderSection('content') ?>
            </div>
            <!-- end container -->
      </section>
      <!-- ========== section end ========== -->

      <!-- ========== footer start =========== -->
      <footer class="footer border">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-6 order-last order-md-first">
                  <div class="copyright text-center text-md-start">
                     <p class="text-sm">
                        Designed and Developed by
                        <a href="https://plainadmin.com" rel="nofollow" target="_blank">
                           Kobardi
                        </a>
                     </p>
                  </div>
               </div>
               <!-- end col-->
               <div class="col-md-6">
                  <div class="terms d-flex justify-content-center justify-content-md-end">
                     <a href="#0" class="text-sm">Term & Conditions</a>
                     <a href="#0" class="text-sm ml-15">Privacy & Policy</a>
                  </div>
               </div>
            </div>
            <!-- end row -->
         </div>
         <!-- end container -->
      </footer>
      <!-- ========== footer end =========== -->
   </main>
   <!-- ======== main-wrapper end =========== -->


   <!-- ========= All Javascript files linkup ======== -->
   <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?> "></script>
   <script src="<?= base_url('assets/js/Chart.min.js') ?> "></script>
   <script src="<?= base_url('assets/js/dynamic-pie-chart.js') ?> "></script>
   <script src="<?= base_url('assets/js/moment.min.js') ?> "></script>
   <script src="<?= base_url('assets/js/fullcalendar.js') ?> "></script>
   <script src="<?= base_url('assets/js/jvectormap.min.js') ?> "></script>
   <script src="<?= base_url('assets/js/world-merc.js') ?>"></script>
   <script src="<?= base_url('assets/js/polyfill.js') ?>"></script>
   <script src="<?= base_url('assets/js/main.js') ?> "></script>

   <script>
      // Tampilkan spinner saat form disubmit (atau halaman load)
      window.addEventListener('load', function() {
         const preloader = document.getElementById('preloader');
         if (!preloader) return;

         // Tambahkan delay sebelum mulai transisi (misal 500ms)
         setTimeout(() => {
            preloader.style.opacity = '0';
            setTimeout(() => {
               preloader.style.display = 'none';
            }, 300); // waktu transisi
         }, 500); // waktu tunda sebelum animasi mulai
      });
   </script>
</body>

</html>