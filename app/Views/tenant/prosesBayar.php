<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>

<div class="container my-5">
    <!-- Judul -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">Pembayaran Berhasil</h2>
        <p class="text-muted">Simpan Bukti Ini agar tidak terjadi kekeliruan</p>
    </div>

</div>




<script>
    document.addEventListener("DOMContentLoaded", function() {
        const metode = document.getElementById("metode");
        const bankSection = document.getElementById("bankSection");
        const ewalletSection = document.getElementById("ewalletSection");
        const cashSection = document.getElementById("cashSection");
        const uploadSection = document.getElementById("uploadSection");

        const bankSelect = document.getElementById("bankSelect");
        const bankInfo = document.getElementById("bankInfo");

        const ewalletSelect = document.getElementById("ewalletSelect");
        const ewalletInfo = document.getElementById("ewalletInfo");

        const tanggal = document.getElementById("tanggal_kedatangan");
        const jam = document.getElementById("jam_kedatangan");
        const bukti = document.getElementById("bukti");

        // Data akun
        const bankAccounts = {
            bca: "BCA - 1234567890 a.n Andi Rahman",
            mandiri: "Mandiri - 0987654321 a.n Andi Rahman",
            seabank: "SeaBank - 5678901234 a.n Andi Rahman"
        };

        const ewalletAccounts = {
            ovo: "OVO - 081234567890 a.n Andi Rahman",
            dana: "Dana - 081234567891 a.n Andi Rahman",
            gopay: "GoPay - 081234567892 a.n Andi Rahman"
        };

        // Event untuk metode pembayaran
        metode.addEventListener("change", function() {
            // reset semua section
            bankSection.classList.add("d-none");
            ewalletSection.classList.add("d-none");
            cashSection.classList.add("d-none");
            uploadSection.classList.add("d-none");
            bankInfo.innerHTML = "";
            ewalletInfo.innerHTML = "";

            // reset required
            bankSelect.required = false;
            ewalletSelect.required = false;
            tanggal.required = false;
            jam.required = false;
            bukti.required = false;

            if (this.value === "transfer") {
                bankSection.classList.remove("d-none");
                uploadSection.classList.remove("d-none");

                bankSelect.required = true;
                bukti.required = true;

            } else if (this.value === "ewallet") {
                ewalletSection.classList.remove("d-none");
                uploadSection.classList.remove("d-none");

                ewalletSelect.required = true;
                bukti.required = true;

            } else if (this.value === "cash") {
                cashSection.classList.remove("d-none");

                tanggal.required = true;
                jam.required = true;
            }
        });

        // Event untuk pilihan bank
        bankSelect.addEventListener("change", function() {
            bankInfo.innerHTML = bankAccounts[this.value] || "";
        });

        // Event untuk pilihan ewallet
        ewalletSelect.addEventListener("change", function() {
            ewalletInfo.innerHTML = ewalletAccounts[this.value] || "";
        });

        // Validasi input jam supaya format tetap 24 jam
        jam.addEventListener("change", function() {
            let val = this.value;
            if (val && (val.includes("AM") || val.includes("PM"))) {
                alert("Gunakan format 24 jam (contoh: 08:00, 14:30)");
                this.value = "";
            }
        });
    });
</script>

<?= $this->endSection() ?>