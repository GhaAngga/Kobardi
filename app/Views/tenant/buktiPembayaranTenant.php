<?= $this->extend('layoutTenant.php') ?>
<?= $this->section('content') ?>

<style>
    .pembayaran-container {
        max-width: 85vw;
        margin: -50px auto 40px;
        background: #fff;
        border-radius: 16px;
        padding: 2rem 2.5rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transition: 0.3s ease;
    }

    .pembayaran-container:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }

    .pembayaran-title {
        font-weight: 700;
        font-size: 1.6rem;
        color: #198754;
        text-align: center;
        margin-bottom: .12rem;
    }

    .pembayaran-content {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .pembayaran-info {
        flex: 1 1 360px;
        overflow-x: auto;
    }

    .pembayaran-info table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
        min-width: 300px;
    }

    .table th {
        color: #555;
        font-weight: 600;
        padding: 10px 8px;
        white-space: nowrap;
        width: 40%;
    }

    .table td {
        color: #333;
        padding: 10px 8px;
        word-break: break-word;
    }

    .table-borderless tr+tr {
        border-top: 1px solid #f0f0f0;
    }

    .bukti-wrapper {
        flex: 1 1 350px;
        text-align: center;
    }

    .bukti-wrapper img {
        /* width: 100%; */
        max-width: 400px;
        border-radius: 12px;
        border: 2px solid #eee;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-kembali {
        display: inline-block;
        margin: 2rem auto 0;
        padding: 0.6rem 1.6rem;
        font-weight: 500;
        background: #198754;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
    }

    /* Modal background */
    #zoomModal {
        display: none;
        position: fixed;
        z-index: 9999;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
    }

    /* Gambar zoom */
    #zoomModal img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
        transition: transform 0.3s ease;
        cursor: zoom-in;
    }

    /* Zoom scale */
    #zoomModal img.zoomed {
        cursor: zoom-out;
        transform: scale(1.6);
    }
</style>

<div class="pembayaran-container">
    <h4 class="pembayaran-title">Data Pembayaran</h4>
    <pre class="text-center"><?= esc($pembayaran['id_tagihan'] ?? '-') ?></pre>

    <hr style="width: 25%; text-align: center; margin: -12px auto 20px;">

    <?php if (!empty($pembayaran)) : ?>
        <div class="pembayaran-content">

            <!-- Kiri -->
            <div class="pembayaran-info">
                <table class="table table-borderless table-sm align-middle">
                    <tbody>

                        <tr>
                            <th>Nama Tenant</th>
                            <td><?= esc($pembayaran['nama'] ?? '-') ?></td>
                        </tr>

                        <tr>
                            <th>ID Pembayaran</th>
                            <td><?= esc($pembayaran['id_pembayaran'] ?? '-') ?></td>
                        </tr>

                        <tr>
                            <th>Periode</th>
                            <td><?= esc($pembayaran['periode'] ?? '-') ?></td>
                        </tr>

                        <tr>
                            <th>Metode</th>
                            <td><?= esc($pembayaran['metode'] ?? '-') ?></td>
                        </tr>

                        <?php if (!empty($pembayaran['bank_ewallet'])) : ?>
                            <tr>
                                <th>Bank / E-Wallet</th>
                                <td><?= esc($pembayaran['bank_ewallet']) ?></td>
                            </tr>
                        <?php endif; ?>

                        <?php if (!empty($pembayaran['tgl_kedatangan'])) : ?>
                            <tr>
                                <th>Tgl Kedatangan</th>
                                <td><?= date('d F Y', strtotime($pembayaran['tgl_kedatangan'])) ?></td>
                            </tr>
                        <?php endif; ?>

                        <?php if (!empty($pembayaran['jam_kedatangan'])) : ?>
                            <tr>
                                <th>Jam Kedatangan</th>
                                <td><?= date('H:i', strtotime($pembayaran['jam_kedatangan'])) ?> WIB</td>
                            </tr>
                        <?php endif; ?>

                        <?php if (!empty($pembayaran['tgl_pembayaran'])) : ?>
                            <tr>
                                <th>Tgl Pembayaran</th>
                                <td><?= date('d F Y', strtotime($pembayaran['tgl_pembayaran'])) ?></td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <!-- Kanan -->
            <div class="bukti-wrapper">
                <?php if (!empty($pembayaran['bukti'])) : ?>
                    <p>Bukti Pembayaran:</p>
                    <img src="<?= base_url('uploads/bukti/' . $pembayaran['bukti']) ?>"
                        alt="Bukti Pembayaran"
                        onclick="openZoom(this.src)"
                        style="cursor: zoom-in;"
                        onerror="this.src='https://via.placeholder.com/400x250?text=Gambar+Tidak+Ada'">

                    <p class="mt-2 text-muted small">(Klik untuk memperbesar/memperkecil ukuran gambar)</p>
                <?php else : ?>
                    <form action="<?= base_url('tenant/prosesBayar') ?>" method="post" enctype="multipart/form-data">

                        <div class="alert  mt-3 d-flex justify-content-center align-items-center text-center"
                            style="height: 300px;">

                            <div>
                                Untuk Pembayaran Langsung/Cash <br>
                                Upload bukti/kwitansi yang kami berikan ketika kami datang yaa! <br>

                                <!-- Input Upload Foto -->
                                <div class="mt-3">
                                    <label for="bukti" class="form-label">
                                        <pre class="m-0">Upload bukti kwitansi di sini:</pre>
                                    </label>
                                    <input type="file" name="bukti" id="bukti" class="form-control mt-1" accept="image/*" required>
                                </div>

                                <!-- hidden field biar tau pembayaran mana yg mau diupdate -->
                                <input type="hidden" name="id_pembayaran" value="<?= $pembayaran['id_pembayaran'] ?>">

                                <hr>
                                <pre class="m-0">Jangan Lupaa! Terima Kasih</pre>
                            </div>
                        </div>

                        <div class="text-center mt-2">
                            <button type="submit" class="btn btn-primary">Upload Bukti</button>
                        </div>

                    </form>



                <?php endif; ?>
            </div>

        </div>

        <div class="text-center">
            <a href="<?= base_url('tenant/pembayaran/') ?>" class="btn-kembali">← Kembali</a>
        </div>

    <?php else : ?>
        <div class="alert alert-danger text-center mt-3">
            Data pembayaran tidak ditemukan.
        </div>
    <?php endif; ?>
</div>
<div id="zoomModal">
    <img id="zoomImage" src="">
</div>
<script>
    function openZoom(src) {
        const modal = document.getElementById('zoomModal');
        const img = document.getElementById('zoomImage');

        modal.style.display = "flex";
        img.src = src;

        img.onclick = function(e) {
            e.stopPropagation();
            img.classList.toggle("zoomed");
        }

        modal.onclick = function(e) {
            if (e.target === modal) {
                modal.style.display = "none";
                img.classList.remove("zoomed");
            }
        }
    }
</script>

<?= $this->endSection() ?>