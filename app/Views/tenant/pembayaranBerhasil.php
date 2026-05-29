<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>

<div class="container my-5">
    <!-- Card -->
    <div class="shadow-lg border-0 rounded-3 text-center p-4">
        <div class="card-body">
            <!-- Icon Success -->
            <div class="mb-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>

            <!-- Judul -->
            <h3 class="fw-bold text-success">Pembayaran Berhasil!</h3>
            <p class="text-muted mb-4">
                Tagihan sewa kamar bulan <span class="fw-bold text-dark">September 2025</span> telah berhasil dibayar.
            </p>

            <!-- Tombol WhatsApp -->
            <?php
            $no_admin = "628123456789"; // Ganti nomor WA admin
            $pesan = urlencode("Halo Admin, saya sudah melakukan pembayaran tagihan sewa kamar bulan September 2025.\n\nNama: Andi Rahman\nKamar: A-12\nJumlah: Rp 1.200.000\n\nMohon konfirmasinya ya.");
            $wa_link = "https://wa.me/$no_admin?text=$pesan";
            ?>
            <a href="<?= $wa_link ?>" target="_blank" class="btn btn-success btn-lg">
                <i class="bi bi-whatsapp"></i> Infokan ke Admin
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>