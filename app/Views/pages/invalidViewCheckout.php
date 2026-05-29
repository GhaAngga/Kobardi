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
   <style>
      .ct-hlSuccess {
         height: 100vh;
      }
   </style>
</head>

<body>


   <!-- content -->
   <div class="container-fluid ct-hlSuccess border d-flex justify-content-center align-items-center text-center">
      <div class="headlineSuccess">
         <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-message-check">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M8 9h8" />
            <path d="M8 13h6" />
            <path d="M10.99 19.206l-2.99 1.794v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v6" />
            <path d="M15 19l2 2l4 -4" />
         </svg>
         <h3 class="text-danger">Pemesanan Gagal!</h3>
         <p class="text-dark poppins mt-3">Kode Pesanan Anda: <strong> <?= esc($kode) ?: 'Kode tidak ditemukan.' ?></strong><br><i>Lakukan pemesanan dengan pengisian form yang valid!</i></p>

         <!-- Tambahkan tombol WA -->
         <!-- <a href="https://wa.me/628976313880?text=Halo admin,%0ASaya memesan dengan kode:%20<?= esc($kode) ?>.%0AMohon konfirmasinya."
            target="_blank"
            class="btn btn-success mt-2">
            Konfirmasi via WhatsApp
         </a> -->


      </div>
   </div>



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