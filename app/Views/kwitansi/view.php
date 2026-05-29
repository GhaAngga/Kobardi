<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-5 mb-5 d-flex justify-content-center">
    <div class=" shadow-lg p-4" style="max-width: 700px; width:100%; border: 2px solid #333;">

        <!-- Header -->
        <div class="text-center mb-4">
            <img src="<?= base_url('assets/images/logoWeb.png') ?>" alt="logo" width="60px" />
            <h3 class="fw-bold text-uppercase">KWITANSI PEMBAYARAN</h3>
            <small class="text-muted fst-italic">"Kontrakan nyaman, harga bersahabat"</small>
            <hr>
        </div>

        <!-- Body -->
        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <p><strong>ID Tagihan:</strong></p>
                <p><?= esc($kwitansi['id_tagihan']) ?></p>
            </div>
            <div class="d-flex justify-content-between">
                <p><strong>Jumlah:</strong></p>
                <p>Rp <?= number_format($kwitansi['jumlah'], 0, ',', '.') ?></p>
            </div>
            <div class="d-flex justify-content-between">
                <p><strong>Jatuh Tempo:</strong></p>
                <p><?= date('d-m-Y', strtotime($kwitansi['jatuh_tempo'])) ?></p>
            </div>
            <div class="mt-3">
                <p><strong>Catatan:</strong></p>
                <p><?= esc($kwitansi['catatan']) ?></p>
            </div>
        </div>

        <!-- Footer -->
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Dicetak otomatis oleh sistem <b>Kobardi</b></small>
            <a href="<?= base_url() ?>" class="btn btn-primary btn-sm">Kirim Sekarang</a>
        </div>

    </div>
</div>

<?= $this->endSection() ?>