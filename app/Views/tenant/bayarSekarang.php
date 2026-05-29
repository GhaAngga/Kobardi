<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>

<div class="container my-5">
    <!-- Judul -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">Pembayaran Sewa Kontrakan</h2>
        <p class="text-muted">Silakan periksa detail tagihan Anda sebelum melakukan pembayaran</p>
    </div>

    <div class="row g-4">
        <!-- Ringkasan Tagihan -->
        <div class="col-md-6">
            <div class="shadow-sm rounded-4">
                <div class="-header bg-light fw-bold">Detail Tagihan</div>
                <div class="-body">
                    <table class="table">
                        <tr>
                            <td>Nama</td>
                            <td class="text-end"><?= esc($tagihan['nama'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td>ID Tagihan</td>
                            <td class="text-end"><?= esc($tagihan['id_tagihan']) ?></td>
                        </tr>
                        <tr>
                            <td>Periode</td>
                            <td class="text-end">
                                <?= esc($tanggal_tagihan) ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Jumlah Tagihan</td>
                            <td class="text-end fw-bold text-success">
                                Rp <?= number_format($tagihan['jml_tagihan'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="col-md-6">
            <div class="shadow-sm rounded-4">
                <div class="header bg-light fw-bold">Metode Pembayaran</div>
                <div class="body">
                    <form action="<?= base_url('/tenant/prosesBayar') ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id_tagihan" value="<?= esc($tagihan['id_tagihan']) ?>">
                        <!-- Metode Pembayaran -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Metode Pembayaran</label>
                            <select class="form-select" name="metode" id="metode" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="ewallet">E-Wallet</option>
                                <option value="cash">Bayar Langsung ke Pemilik</option>
                                <!-- 01 - TF-->
                                <!-- 02 - EWallet -->
                                <!-- 03 - CASH-->
                            </select>
                        </div>

                        <!-- Jadwal untuk Bayar ke Pemilik -->
                        <div class="mb-3 d-none" id="cashSection">
                            <label class="form-label">Pilih Jadwal Kedatangan Pemilik</label>
                            <input type="date" class="form-control mb-2" name="tanggal_kedatangan" id="tanggal_kedatangan">
                            <input type="time" class="form-control" name="jam_kedatangan" id="jam_kedatangan">
                            <div class="form-text text-muted">Pemilik akan datang sesuai jadwal ini</div>
                        </div>

                        <!-- Pilihan Bank -->
                        <div class="mb-3 d-none" id="bankSection">
                            <label class="form-label">Pilih Bank</label>
                            <select class="form-select" id="bankSelect" name="bank">
                                <option value="">-- Pilih Bank --</option>
                                <option value="bca">BCA</option>
                                <option value="mandiri">Mandiri</option>
                                <option value="seabank">SeaBank</option>
                            </select>
                            <div class="mt-2 text-muted" id="bankInfo"></div>
                        </div>

                        <!-- Pilihan E-Wallet -->
                        <div class="mb-3 d-none" id="ewalletSection">
                            <label class="form-label">Pilih E-Wallet</label>
                            <select class="form-select" id="ewalletSelect" name="ewallet">
                                <option value="">-- Pilih E-Wallet --</option>
                                <option value="ovo">OVO</option>
                                <option value="dana">Dana</option>
                                <option value="gopay">GoPay</option>
                            </select>
                            <div class="mt-2 text-muted" id="ewalletInfo"></div>
                        </div>

                        <!-- Upload Bukti -->
                        <div class="mb-3" id="uploadSection">
                            <label class="form-label">Upload Bukti Pembayaran</label>
                            <input type="file" name="bukti" id="bukti" class="form-control">
                        </div>

                        <!-- Tombol -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                Konfirmasi Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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