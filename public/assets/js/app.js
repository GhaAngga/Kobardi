// PRODUCT => Menangani logika saat menambah/mengubah keranjang [Mengelola cart (keranjang) secara umum, termasuk tambah/hapus barang]
// init() → ambil cart dari localStorage
// addToCart(product) → nambah barang ke cart
// increaseQuantity(index) dan decreaseQuantity(index)
// removeFromCart(index)
// getAvailableStock(product)
// totalPrice()
// cartItemCount

// CARTVIEW => 	Menangani tampilan dan proses checkout
// init() → validasi cart dan polling notifikasi admin
// validateCart() → bersihkan item yang stok-nya habis
// removeFromCart(index) → hapus item di checkout
// checkout() → kirim cart + data diri ke server
// totalKeseluruhan() → subtotal + ongkir
// =====================================================================================================================
// ALPINE JS
document.addEventListener("alpine:init", () => {
  Alpine.data("products", () => ({
    produk: window.produkData || [], // Ambil dari variabel global yang dikirim PHP
    selectedItem: null,
    cart: [],
    increaseQuantity(index) {
      const item = this.cart[index];
      const maxStock = item.stok;

      if (item.quantity < maxStock) {
        item.quantity++;
      } else {
        window.dispatchEvent(
          new CustomEvent("toast", {
            detail: "Jumlah sudah maksimal sesuai stok.",
          })
        );
      }

      this.$dispatch("cart-updated", [...this.cart]);
    },

    decreaseQuantity(index) {
      const item = this.cart[index];
      if (item.quantity > 1) {
        item.quantity--;
      } else {
        this.removeFromCart(index);
      }

      this.$dispatch("cart-updated", [...this.cart]);
    },

    init() {
      const storedCart = localStorage.getItem("cart");
      this.cart = storedCart ? JSON.parse(storedCart) : [];

      window.cartGlobal = this.cart;

      window.addEventListener("cart-updated", (e) => {
        this.cart = e.detail;
        window.cartGlobal = this.cart;
        localStorage.setItem("cart", JSON.stringify(this.cart));
      });

      this.$watch("cart", (value) => {
        window.cartGlobal = value;
        localStorage.setItem("cart", JSON.stringify(value));
        // ⬇⬇⬇ Tambahkan baris ini di sini bro!
        if (this.selectedItem) {
          this.selectedItem = { ...this.selectedItem }; // trik paksa Alpine re-render
        }
      });
    },

    selectItem(product) {
      this.selectedItem = product;
    },

    // getAvailableStock(product) {
    //   if (!product || !product.id_produk) return 0; // ← CEK NULL & id_produk
    //   const safeCart = Array.isArray(this.cart) ? this.cart : [];
    //   const itemInCart = safeCart.find(
    //     (item) => item.id_produk === product.id_produk
    //   );
    //   return parseInt(product.stok) - (itemInCart ? itemInCart.quantity : 0);
    // },
    getAvailableStock(product) {
      if (!product || !product.id_produk) return 0; // ← CEK NULL & id_produk
      const safeCart = Array.isArray(this.cart) ? this.cart : [];
      const itemInCart = safeCart.find(
        (item) => item.id_produk === product.id_produk
      );

      const stok = parseInt(product.stok) || 0;
      const qty = itemInCart ? parseInt(itemInCart.quantity) || 0 : 0;

      // 🔒 Return stok minimal 0
      return Math.max(0, stok - qty);
    },
    addToCart(product) {
      console.log("Produk masuk ke cart:", product);

      const stok = parseInt(product.stok);
      const harga = parseInt(product.harga);
      const availableStock = this.getAvailableStock(product);

      // 1. Jika dari awal stok-nya memang kosong (dari database)
      if (stok === 0) {
        window.dispatchEvent(
          new CustomEvent("toast", {
            detail: "Maaf, stok belum tersedia untuk saat ini.",
          })
        );
        return;
      }

      // 2. Jika semua stok sudah masuk ke keranjang
      if (availableStock <= 0) {
        window.dispatchEvent(
          new CustomEvent("toast", {
            detail:
              "Produk yang ada di keranjang sudah sesuai stok yang tersedia dan tidak dapat ditambahkan lagi.",
          })
        );
        return;
      }

      if (!Array.isArray(this.cart)) this.cart = [];

      let existingProduct = this.cart.find(
        (p) => p.id_produk === product.id_produk
      );

      if (existingProduct) {
        existingProduct.quantity++;
      } else {
        this.cart.push({
          ...product,
          quantity: 1,
          harga: harga,
          stok: stok,
        });
      }

      this.cart = [...this.cart];

      window.dispatchEvent(
        new CustomEvent("cart-updated", {
          detail: this.cart,
        })
      );
    },
    removeFromCart(index) {
      this.cart.splice(index, 1);
    },

    totalPrice() {
      return this.cart.reduce(
        (total, item) => total + item.harga * item.quantity,
        0
      );
    },

    formatRupiah(value) {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
      }).format(value);
    },

    get cartItemCount() {
      return (Array.isArray(this.cart) ? this.cart : []).reduce(
        (total, item) => total + item.quantity,
        0
      );
    },

    // cartItemCount() {
    //   return this.cart.reduce((total, item) => total + item.quantity, 0);
    // },
  }));

  // Komponen cartView juga dimasukkin ke sini
  Alpine.data("cartView", () => ({
    // Data dan variabel yang ada sebelumnya
    cart: window.cartGlobal || [],
    currentView: "cart", // Menambahkan state untuk kontrol tampilan ('cart' atau 'form')
    showWarning: false,
    warningMessage: "",
    ongkir: 0,
    ongkirWarning: "",
    ongkirWarningText: "",
    ongkirWarningVisible: false,

    forceCartUpdate() {
      this.cart = [...this.cart]; // Paksa Alpine anggap cart berubah
    },

    validateCart() {
      fetch("/cart/validateCart", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ cart: this.cart }),
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            this.cart = data.validCart;
            localStorage.setItem("cart", JSON.stringify(this.cart));
            this.forceCartUpdate();
            // ❌ HAPUS INI:
            // window.dispatchEvent(new CustomEvent("cart-updated", { detail: this.cart }));
          }
        })
        .catch((err) => {
          console.error("Gagal validasi keranjang", err);
        });
    },

    goToForm() {
      // ✅ Validasi dulu biar item stok 0 hilang
      this.validateCart();

      if (this.cart.length === 0) {
        this.warningMessage =
          '"Silakan pilih produk terlebih dahulu untuk melanjutkan."';
        this.showWarning = true;
        return;
      }

      this.currentView = "form";
    },

    dataDiri: {
      nama: "",
      no_hp: "",
      alamat: "",
      zona_pengiriman: "",
      metode_pembayaran: "",
      metode_pengambilan: "",
      jam_ambil: "", // 'BUTUH_SEGERA' atau 'JAM_TERTENTU'
      jam_ambil_manual: "", // contoh: '13:30' kalau pilih jam tertentu
    },

    errorMessage: "",

    removeFromCart(index) {
      this.cart.splice(index, 1);
      this.forceCartUpdate();
      localStorage.setItem("cart", JSON.stringify(this.cart));

      // Tambahan: Trigger event custom
      window.dispatchEvent(
        new CustomEvent("cart-updated", {
          detail: this.cart,
        })
      );
    },
    // validateCart() {
    //   // Bersihin cart dari produk yang stok-nya 0
    //   this.cart = this.cart.filter((item) => {
    //     return parseInt(item.stok) > 0;
    //   });

    //   // Simpan ulang ke localStorage
    //   localStorage.setItem("cart", JSON.stringify(this.cart));

    //   // Paksa Alpine re-render
    //   this.forceCartUpdate();
    // },
    subtotal() {
      return this.cart.reduce(
        (total, item) => total + item.harga * item.quantity,
        0
      );
    },
    totalKeseluruhan() {
      return (
        this.cart.reduce(
          (total, item) => total + item.harga * item.quantity,
          0
        ) + this.ongkir
      );
    },
    // Fungsi untuk format harga
    formatRupiah(value) {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
      }).format(value);
    },

    // Fungsi untuk menghandle checkout, kirim data ke server

    checkout() {
      this.errorMessage = "";

      const cart = this.cart;
      const ongkir = this.ongkir;
      const total_keseluruhan = this.totalKeseluruhan(); // ✅ Ambil total keseluruhan

      document
        .querySelectorAll("small[id^='error_']")
        .forEach((el) => (el.textContent = ""));

      console.log("ONGKIR:", this.ongkir);
      console.log("TOTAL:", this.totalKeseluruhan());
      // Validasi: Alamat wajib jika antar
      if (
        this.dataDiri.metode_pengambilan === "Antar ke Tujuan" &&
        !this.dataDiri.alamat
      ) {
        this.errorMessage = "Alamat wajib diisi jika memilih antar ke tujuan.";
        return;
      }

      // Validasi: Jika pilih jam tertentu, jam manual wajib diisi
      if (
        this.dataDiri.jam_ambil === "JAM_TERTENTU" &&
        !this.dataDiri.jam_ambil_manual
      ) {
        this.errorMessage = "Pilih jam tertentu yang valid.";
        return;
      }

      fetch("/checkout", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          dataDiri: {
            ...this.dataDiri,
            jam_ambil: this.dataDiri.jam_ambil,
            jam_ambil_manual:
              this.dataDiri.jam_ambil === "JAM_TERTENTU"
                ? this.dataDiri.jam_ambil_manual
                : null,
          },
          cart: cart,
          ongkir: ongkir,
          total: total_keseluruhan,
        }),
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            // Bersihkan keranjang
            this.cart = [];
            localStorage.removeItem("cart");

            // Redirect ke URL yang dikirim backend
            if (data.redirect_url) {
              window.location.href = data.redirect_url;
            } else {
              alert("Checkout berhasil, tapi tidak ada URL redirect.");
            }
          } else {
            // Tampilkan pesan error pada input terkait
            if (data.message && data.field) {
              const errorElement = document.querySelector(
                `#error_${data.field}`
              );
              if (errorElement) {
                errorElement.textContent = data.message;
              }
            } else {
              alert(
                "Gagal checkout: " + (data.message || "Terjadi kesalahan.")
              );
            }
          }
        })
        .catch((error) => {
          alert("Terjadi kesalahan: " + error);
        });
    },

    newConfirmationsCount: 0,

    checkNewConfirmations() {
      if (window.isAdmin !== true) return; //

      fetch("/api/countNewConfirmations")
        .then((res) => {
          if (!res.ok) throw new Error("HTTP status " + res.status);
          return res.json();
        })
        .then((data) => {
          this.newConfirmationsCount = data.count || 0;
        })
        .catch((err) => {
          console.error("Error fetch notif count:", err);
        });
    },

    // checkNewConfirmations() {
    //   fetch("/api/countNewConfirmations")
    //     .then((res) => res.json())
    //     .then((data) => {
    //       this.newConfirmationsCount = data.count || 0;
    //     })
    //     .catch((err) => {
    //       console.error("Error fetch notif count:", err);
    //     });
    // },

    init() {
      // register ke global
      window.cartView = this;
      // Hapus item yang stok-nya 0 di awal
      this.validateCart();
      // Panggil checkNewConfirmations pertama kali saat load
      this.checkNewConfirmations();

      // Polling setiap 10 detik
      setInterval(() => {
        this.checkNewConfirmations();
      }, 10000);
      // Tambahan: update cart jika event 'cart-updated' dikirim
      window.addEventListener("cart-updated", (e) => {
        this.cart = e.detail;
        // this.forceCartUpdate();
        // ✅ Setiap cart di-update, validasi juga
        this.validateCart();
      });
    },
  }));
});
