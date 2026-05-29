(function () {
  /* ========= Preloader ======== */
  const preloader = document.getElementById("preloader"); // Ambil elemen langsung

  window.addEventListener("load", function () {
    if (preloader) {
      // Cek apakah preloader ada
      preloader.style.display = "none";
    }
  });

  /* ========= Add Box Shadow in Header on Scroll ======== */
  window.addEventListener("scroll", function () {
    const header = document.querySelector(".header");
    if (header) {
      // Cek apakah header ada
      if (window.scrollY > 0) {
        header.style.boxShadow = "0px 0px 30px 0px rgba(200, 208, 216, 0.30)";
      } else {
        header.style.boxShadow = "none";
      }
    }
  });

  /* ========= Sidebar Toggle ======== */
  document.addEventListener("DOMContentLoaded", function () {
    const sidebarNavWrapper = document.querySelector(".sidebar-nav-wrapper");
    const mainWrapper = document.querySelector(".main-wrapper");
    const menuToggleButton = document.querySelector("#menu-toggle");
    const menuToggleButtonIcon = document.querySelector("#menu-toggle i");
    const overlay = document.querySelector(".overlay");

    if (menuToggleButton && overlay) {
      // Pastikan elemen ditemukan sebelum digunakan
      menuToggleButton.addEventListener("click", () => {
        sidebarNavWrapper?.classList.toggle("active");
        overlay.classList.add("active");
        mainWrapper?.classList.toggle("active");

        if (document.body.clientWidth > 1200) {
          if (menuToggleButtonIcon?.classList.contains("lni-chevron-left")) {
            menuToggleButtonIcon.classList.replace(
              "lni-chevron-left",
              "lni-menu"
            );
          } else {
            menuToggleButtonIcon.classList.replace(
              "lni-menu",
              "lni-chevron-left"
            );
          }
        } else {
          if (menuToggleButtonIcon?.classList.contains("lni-chevron-left")) {
            menuToggleButtonIcon.classList.replace(
              "lni-chevron-left",
              "lni-menu"
            );
          }
        }
      });

      overlay.addEventListener("click", () => {
        sidebarNavWrapper?.classList.remove("active");
        overlay.classList.remove("active");
        mainWrapper?.classList.remove("active");
      });
    }
    // else {
    //   console.warn(
    //     "Elemen #menu-toggle atau .overlay tidak ditemukan di halaman ini."
    //   );
    // }
  });
})();
