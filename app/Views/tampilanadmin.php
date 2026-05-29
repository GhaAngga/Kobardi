<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="<?= base_url('assets/images/logo/logo1-removebg.png') ?>" type="image/x-icon" />
  <title>EL-Kite Website</title>

  <!-- ========== All CSS files linkup ========= -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?> " />
  <link rel="stylesheet" href="<?= base_url(' assets/css/lineicons.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/materialdesignicons.min.css') ?> " />
  <link rel="stylesheet" href="<?= base_url('assets/css/fullcalendar.css') ?> " />
  <link rel="stylesheet" href="<?= base_url(' assets/css/main.css') ?>" />
  <link rel="stylesheet" href="<?= base_url(' assets/css/style.css') ?>" />
  <!-- tabler-icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.28.1/tabler-icons.min.css" integrity="sha512-UuL1Le1IzormILxFr3ki91VGuPYjsKQkRFUvSrEuwdVCvYt6a1X73cJ8sWb/1E726+rfDRexUn528XRdqrSAOw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
  <!-- ======== Preloader =========== -->
  <div id="preloader">
    <div class="spinner"></div>
  </div>
  <!-- ======== Preloader =========== -->

  <!-- ======== sidebar-nav start =========== -->
  <aside class="sidebar-nav-wrapper sidenav">
    <div class="navbar-logo px-3">
      <a href="index.html" class=" d-flex align-items-center">
        <img src="<?= base_url('assets/images/logo/logo1-removebg.png') ?>" alt="logo" width="60px" />
        <p class="font-monospace m-0 p-0 fw-bolder lh-sm" style="color: black ;">elapa <br><span style="margin-top: -100px;">El-Kite</span> </p>
      </a>
    </div>
    <nav class="sidebar-nav ">
      <ul>
        <li class="nav-item">
          <a
            href="#0">
            <span class="icon m-0">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-home">
                <path stroke="none" d="M0 0h24v24H0z" fill="none " />
                <path d="M12.707 2.293l9 9c.63 .63 .184 1.707 -.707 1.707h-1v6a3 3 0 0 1 -3 3h-1v-7a3 3 0 0 0 -2.824 -2.995l-.176 -.005h-2a3 3 0 0 0 -3 3v7h-1a3 3 0 0 1 -3 -3v-6h-1c-.89 0 -1.337 -1.077 -.707 -1.707l9 -9a1 1 0 0 1 1.414 0m.293 11.707a1 1 0 0 1 1 1v7h-4v-7a1 1 0 0 1 .883 -.993l.117 -.007z" />
              </svg>
            </span>
            <span class="textLink ">Ringkasan</span>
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
              <a href="settings.html" class="textLink ms-4 ">Kelola Produk</a>
            </li>
            <hr style="color: brown;">

            <li>
              <a href="blank-page.html" class="textLink ms-4 ">Catatan Pelanggan</a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="invoice.html">
            <span class="icon m-0  ">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-clipboard-text">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M17.997 4.17a3 3 0 0 1 2.003 2.83v12a3 3 0 0 1 -3 3h-10a3 3 0 0 1 -3 -3v-12a3 3 0 0 1 2.003 -2.83a4 4 0 0 0 3.997 3.83h4a4 4 0 0 0 3.98 -3.597zm-2.997 10.83h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0 -2m0 -4h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0 -2m-1 -9a2 2 0 1 1 0 4h-4a2 2 0 1 1 0 -4z" />
              </svg>
            </span>
            <span class="textLink ">Pesanan</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="invoice.html">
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
        <img class="mx-auto" src="./assets/images/logo/logo1-removebg.png" width="60px" alt="Logo">
      </div>
      <h3>Kelapa El Kite</h3>
      <p>Ketahui tentang web ini untuk informasi lebih lanjut </p>
      <a href="" id="kunjungi-halaman" target="_blank" rel="nofollow" class="main-btn btn-brown btnHover">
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
              <!-- notification start -->
              <div class="notification-box ml-15 d-none d-md-flex">
                <button class="dropdown-toggle" type="button" id="notification" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M11 20.1667C9.88317 20.1667 8.88718 19.63 8.23901 18.7917H13.761C13.113 19.63 12.1169 20.1667 11 20.1667Z"
                      fill="" />
                    <path
                      d="M10.1157 2.74999C10.1157 2.24374 10.5117 1.83333 11 1.83333C11.4883 1.83333 11.8842 2.24374 11.8842 2.74999V2.82604C14.3932 3.26245 16.3051 5.52474 16.3051 8.24999V14.287C16.3051 14.5301 16.3982 14.7633 16.564 14.9352L18.2029 16.6342C18.4814 16.9229 18.2842 17.4167 17.8903 17.4167H4.10961C3.71574 17.4167 3.5185 16.9229 3.797 16.6342L5.43589 14.9352C5.6017 14.7633 5.69485 14.5301 5.69485 14.287V8.24999C5.69485 5.52474 7.60672 3.26245 10.1157 2.82604V2.74999Z"
                      fill="" />
                  </svg>
                  <span></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notification">
                  <li>
                    <a href="#0">
                      <div class="image">
                        <img src="assets/images/lead/lead-6.png" alt="" />
                      </div>
                      <div class="content">
                        <h6>
                          John Doe
                          <span class="text-regular">
                            comment on a product.
                          </span>
                        </h6>
                        <p>
                          Lorem ipsum dolor sit amet, consect etur adipiscing
                          elit Vivamus tortor.
                        </p>
                        <span>10 mins ago</span>
                      </div>
                    </a>
                  </li>
                  <li>
                    <a href="#0">
                      <div class="image">
                        <img src="assets/images/lead/lead-1.png" alt="" />
                      </div>
                      <div class="content">
                        <h6>
                          Jonathon
                          <span class="text-regular">
                            like on a product.
                          </span>
                        </h6>
                        <p>
                          Lorem ipsum dolor sit amet, consect etur adipiscing
                          elit Vivamus tortor.
                        </p>
                        <span>10 mins ago</span>
                      </div>
                    </a>
                  </li>
                </ul>
              </div>
              <!-- notification end -->

              <!-- profile start -->
              <div class="profile-box ml-15">
                <button class="dropdown-toggle bg-transparent border-0" type="button" id="profile"
                  data-bs-toggle="dropdown" aria-expanded="false">
                  <div class="profile-info">
                    <div class="info">
                      <div class="image">
                        <img src="assets/images/profile/profile-image.png" alt="" />
                      </div>
                      <div>
                        <h6 class="fw-500">Adam Joe</h6>
                        <p>Admin</p>
                      </div>
                    </div>
                  </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile">
                  <li>
                    <div class="author-info flex items-center !p-1">
                      <div class="image">
                        <img src="assets/images/profile/profile-image.png" alt="image">
                      </div>
                      <div class="content">
                        <h4 class="text-sm">Adam Joe</h4>
                        <a class="text-black/40 dark:text-white/40 hover:text-black dark:hover:text-white text-xs"
                          href="#">Email@gmail.com</a>
                      </div>
                    </div>
                  </li>
                  <li class="divider"></li>
                  <li>
                    <a href="#0">
                      <i class="lni lni-user"></i> View Profile
                    </a>
                  </li>
                  <li>
                    <a href="#0">
                      <i class="lni lni-alarm"></i> Notifications
                    </a>
                  </li>
                  <li>
                    <a href="#0"> <i class="lni lni-inbox"></i> Messages </a>
                  </li>
                  <li>
                    <a href="#0"> <i class="lni lni-cog"></i> Settings </a>
                  </li>
                  <li class="divider"></li>
                  <li>
                    <a href="#0"> <i class="lni lni-exit"></i> Sign Out </a>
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

                <h2 class="mb-3">Title</h2>

                <!-- tampilan -->

              </div>
            </div>
            <!-- end row -->
          </div>
          <!-- ========== title-wrapper end ========== -->
          <div class="container position-relative" style="width: 100vw; margin-bottom: 0; margin-left: -15px; position: relative !important;">
            <div class="row d-flex gap-0 justify-content-start align-items-center p-0" style="  width: 100%;  ">

              <!-- End Col -->
              <div class=" col-xl-3 col-lg-4 col-sm-12 col-md-6">
                <div class=" icon-card mb-30">
                  <div class="icon success">
                    <i class="lni lni-dollar"></i>
                  </div>
                  <div class="content">
                    <h6 class="mb-10">Total Produk</h6>
                    <h3 class="text-bold mb-10">$74,567</h3>
                    <p class="text-sm text-success">
                      <i class="lni lni-arrow-up"></i> +5.45%
                      <span class="text-gray">Increased</span>
                    </p>
                  </div>
                </div>
                <!-- End Icon Cart -->
              </div>
              <!-- End Col -->
              <div class=" col-xl-3 col-lg-4 col-sm-12 col-md-6">
                <div class=" icon-card mb-30">
                  <div class="icon primary">
                    <i class="lni lni-credit-cards"></i>
                  </div>
                  <div class="content">
                    <h6 class="mb-10">Total Transaksi</h6>
                    <h3 class="text-bold mb-10">$24,567</h3>
                    <p class="text-sm text-danger">
                      <i class="lni lni-arrow-down"></i> -2.00%
                      <span class="text-gray">Expense</span>
                    </p>
                  </div>
                </div>
                <!-- End Icon Cart -->
              </div>
              <!-- End Col -->
              <div class=" col-xl-3 col-lg-4 col-sm-12 col-md-6">
                <div class=" icon-card mb-30">
                  <div class="icon orange">
                    <i class="lni lni-user"></i>
                  </div>
                  <div class="content">
                    <h6 class="mb-10">Total Pelanggan</h6>
                    <h3 class="text-bold mb-10">34567</h3>
                    <p class="text-sm text-danger">
                      <i class="lni lni-arrow-down"></i> -25.00%
                      <span class="text-gray"> Earning</span>
                    </p>
                  </div>
                </div>
                <!-- End Icon Cart -->
              </div>
              <!-- End Col -->
            </div>

          </div>
          <div class="container box position-relative" id="ringkasan">
            <span class="box-ringkasan d-flex justify-content-center align-items-center" id="box-ringkasan">
              <h2 class="text-white font-monospace text-center">Setiap angka yang kamu pantau adalah langkah <br> menuju kesuksesan</h2>
            </span>
          </div>
        </div>
        <!-- end container -->

    </section>
    <!-- ========== section end ========== -->

    <!-- ========== footer start =========== -->
    <footer class="footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6 order-last order-md-first">
            <div class="copyright text-center text-md-start">
              <p class="text-sm">
                Designed and Developed by
                <a href="https://plainadmin.com" rel="nofollow" target="_blank">
                  El-Kite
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
  <script src="<?= base_url(' assets/js/world-merc.js') ?>"></script>
  <script src="<?= base_url(' assets/js/polyfill.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?> "></script>
</body>

</html>