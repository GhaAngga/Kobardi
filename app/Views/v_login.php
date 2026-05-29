<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>loginUser</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
   <link rel="shortcut icon" href="<?= base_url('assets/images/logoWeb.png') ?>" type="image/x-icon" />
   <!-- ========== All CSS files linkup ========= -->
   <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url(' assets/css/lineicons.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/materialdesignicons.min.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/fullcalendar.css') ?> " />
   <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
   <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>" />

   <style>
      html,
      body {
         height: 100%;
         margin: 0;
         padding: 0;
      }

      body {
         position: relative;
         background: url('<?= base_url('assets/images/kost.jpg') ?>') center/cover no-repeat;
         display: flex;
         justify-content: center;
         align-items: center;
         overflow: hidden;
      }

      body::before {
         content: "";
         position: absolute;
         top: 0;
         left: 0;
         right: 0;
         bottom: 0;
         background-color: rgba(0, 0, 0, 0.5);
         z-index: 0;
      }

      @keyframes fadeIn {
         from {
            opacity: 0;
            transform: translateY(-10px);
         }

         to {
            opacity: 1;
            transform: translateY(0);
         }
      }

      .input-animate:focus {
         animation: fadeIn 0.4s ease-in-out;
      }

      .login-card {
         position: relative;
         z-index: 1;
         width: 100%;
         max-width: 400px;
         padding: 2rem;
         border-radius: 1rem;
         background: #fff;
         box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
         animation: fadeIn 0.6s ease-in-out forwards;
      }

      .input-container {
         position: relative;
         margin-bottom: 1.5rem;
      }

      .input-container .icon {
         position: absolute;
         top: 50%;
         left: 10px;
         transform: translateY(-50%);
         pointer-events: none;
      }

      .input-container input {
         width: 100%;
         padding: 10px 10px 10px 40px;
         /* padding kiri untuk ruang icon */
         font-size: 1rem;
         border: 1.5px solid #ccc;
         border-radius: 4px;
         outline: none;
         transition: border-color 0.3s;
      }

      .input-container input:focus {
         border-color: #8b4513;
         /* sesuaikan warna */
      }

      .input-container label {
         position: absolute;
         top: 50%;
         left: 40px;
         /* geser label ke kanan icon */
         color: #888;
         font-size: 1rem;
         pointer-events: none;
         background: white;
         padding: 0 6px;
         transform: translateY(-50%);
         transition: 0.3s ease all;
      }

      /* Floating effect */
      .input-container input:focus+label,
      .input-container input:not(:placeholder-shown)+label {
         top: -8px;
         left: 35px;
         font-size: 0.8rem;
         color: #8b4513;
         background: white;
         padding: 0 6px;
      }

      /* Override tombol bootstrap primary jadi coklat */
      .btn-primary {
         background-color: #8b4513;
         border-color: #8b4513;
         color: white;
         transition: background-color 0.3s, border-color 0.3s;
      }

      .btn-primary:hover,
      .btn-primary:focus {
         background-color: #5a2e0d;
         border-color: #5a2e0d;
         color: white;
         outline: none;
         /* box-shadow: 0 0 0 0.25rem rgba(139, 69, 19, 0.5); */
      }

      .input-container input.form-control:focus {
         border-color: #8b4513 !important;
         box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25) !important;
      }
   </style>
</head>

<body>

   <div class="login-card">
      <span class="text-center mx-auto d-flex justify-content-center" style="width: 100%;">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            viewBox="0 0 24 24" fill="currentColor">
            <path fill="none" d="M0 0h24v24H0z" />
            <path d="M12 2l7 4v6c0 5.55-3.84 10.74-9 12c-5.16-1.26-9-6.45-9-12V6l7-4z" />
         </svg>
      </span>

      <?php if (session()->has('error')) : ?>
         <div class="container mt-1">
            <p class="text-danger text-center fade-message">
               <?= session()->getFlashdata('error') ?>
            </p>
         </div>
      <?php endif; ?>

      <form method="POST" action="<?= base_url('login') ?>">
         <h4 class="text-center">Login</h4>
         <small class="text-muted text-center d-flex justify-content-center mb-4">
            Access Your Account
         </small>

         <div class="input-container">
            <!-- User Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
               viewBox="0 0 24 24" stroke-width="1.5" stroke="#8b4513" fill="none"
               stroke-linecap="round" stroke-linejoin="round">
               <circle cx="12" cy="7" r="4" />
               <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
            </svg>
            <input type="text" id="username" name="username" placeholder=" " autocomplete="off" required />
            <label for="username">Username</label>
         </div>

         <div class="input-container position-relative">
            <!-- Lock Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
               viewBox="0 0 24 24" stroke-width="1.5" stroke="#8b4513" fill="none"
               stroke-linecap="round" stroke-linejoin="round">
               <rect x="5" y="11" width="14" height="10" rx="2" />
               <circle cx="12" cy="16" r="1" />
               <path d="M8 11v-4a4 4 0 0 1 8 0v4" />
            </svg>

            <input type="password" id="password" name="password" placeholder=" " required />
            <label for="password">Password</label>

            <!-- Tombol toggle -->
            <button type="button" id="togglePassword"
               class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2 border-0 bg-transparent"
               style="color:#8b4513;">
               <svg xmlns="http://www.w3.org/2000/svg" id="iconEye" width="22" height="22" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                  <circle cx="12" cy="12" r="3" />
               </svg>
            </button>
         </div>

         <!-- Link lupa password -->
         <div class="text-end mb-3">
            <!-- <a href="/forgot-password" class="text-decoration-none text-primary small">
               Lupa Password?
            </a> -->
         </div>

         <div class="d-grid">
            <button type="submit" class="btn btn-primary">Login</button>
         </div>
      </form>

      <div class="mt-3 text-center text-muted">&copy; 2025 Kontrakan Baba Wardi</div>
      <!-- <?php
            // Cuma untuk TESTING, jangan dipakai di produksi!
            echo password_hash('tenant1', PASSWORD_DEFAULT);
            ?> -->

   </div>




   <script>
      const passwordField = document.getElementById('password');
      const toggleButton = document.getElementById('togglePassword');
      const iconEye = document.getElementById('iconEye');

      const eyeOpen = `
   <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
   <circle cx="12" cy="12" r="3" />
`;

      const eyeClosed = `
   <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8
            a21.77 21.77 0 0 1 4.06-5.94m4.38-2.46
            A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8
            a21.77 21.77 0 0 1-4.06 5.94M1 1l22 22" />
`;

      passwordField.type = 'text';
      iconEye.innerHTML = eyeOpen;

      toggleButton.addEventListener('click', () => {
         const isHidden = passwordField.type === 'password';
         passwordField.type = isHidden ? 'text' : 'password';
         iconEye.innerHTML = isHidden ? eyeOpen : eyeClosed;
      });

      passwordField.addEventListener('input', () => {
         if (passwordField.value.length > 0 && passwordField.type === 'text') {
            passwordField.type = 'password';
            iconEye.innerHTML = eyeClosed;
         }
      });




      // Sembunyikan tulisan setelah 3 detik
      setTimeout(function() {
         const msg = document.querySelector('.fade-message');
         if (msg) {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500); // Hapus dari DOM setelah efek selesai
         }
      }, 5000);
   </script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>