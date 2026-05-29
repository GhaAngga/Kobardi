<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container" style="margin:-36px 0 32px 0 ;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class=" shadow-sm border rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex flex-column align-items-center text-center">
                        <!-- Foto profil -->
                        <img
                            id="profilePreview"
                            src="<?= $user['profile_img'] ? base_url('uploads/profile/' . $user['profile_img']) : base_url('assets/images/profileAdmin.jpg') ?>"
                            alt="Profile"
                            class="rounded-circle mb-3"
                            width="120"
                            height="120" />


                        <h5 class="fw-bold mb-1">Admin</h5>
                        <p class="text-muted fst-italic text-small">"Admin hanya dapat mengganti foto di profile ini"</p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="mb-2" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-hand-finger-down">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M8 12v8.5a1.5 1.5 0 0 0 3 0v-7.5" />
                            <path d="M11 13.5v2a1.5 1.5 0 0 0 3 0v-2.5" />
                            <path d="M14 14.5a1.5 1.5 0 0 0 3 0v-1.5" />
                            <path d="M17 13.5a1.5 1.5 0 0 0 3 0v-4.5a6 6 0 0 0 -6 -6h-2h.208a6 6 0 0 0 -5.012 2.7l-.196 .3q -.468 .718 -3.286 5.728a1.5 1.5 0 0 0 .536 2.022c.734 .44 1.674 .325 2.28 -.28l1.47 -1.47" />
                        </svg>

                        <!-- Tombol ganti foto -->
                        <form action="<?= base_url('admin/uploadFoto') ?>" id="formUploadFoto" method="post" enctype="multipart/form-data">
                            <input type="file" name="profile_img" id="profileInput" accept="image/*" class="d-none" />
                            <button type="button" id="btnChangePhoto" class="btn btn-outline-primary btn-sm">Ganti Foto</button>
                            <button type="submit" class="btn btn-primary btn-sm d-none" id="btnSavePhoto">Simpan</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<!-- Toast Container -->
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnChangePhoto = document.getElementById('btnChangePhoto');
        const inputFile = document.getElementById('profileInput');
        const preview = document.getElementById('profilePreview');
        const btnSave = document.getElementById('btnSavePhoto');
        const form = document.getElementById('formUploadFoto');

        // ✅ Fungsi buat munculin toast modern (stylenya sama persis kayak session toast)
        function showToast(message, type = 'success') {
            try {
                // Hapus toast lama biar gak numpuk
                const old = document.getElementById('toastMessage');
                if (old) old.remove();

                // Tentuin warna & ikon
                const toastClass = type === 'success' ? 'outline-success-toast text-success' : 'outline-error-toast text-danger';
                const icon = type === 'success' ?
                    `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97
                11.03a.75.75 0 0 0 1.08 0l3.992-3.992a.75.75
                0 1 0-1.06-1.06L7.5 9.439 5.97
                7.91a.75.75 0 1 0-1.06 1.06l2.06 2.06z"/>
            </svg>` :
                    `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8
                8 0 0 1 16 0zM4.646
                4.646a.5.5 0 1 0
                .708.708L8 7.707l2.646-2.646a.5.5
                0 0 0-.708-.708L8 6.293
                4.646 4.646zM4.646
                11.354a.5.5 0 0 0
                .708-.708L8 9.293l2.646
                2.646a.5.5 0 0 0
                .708-.708L8 8.293
                4.646 11.354z"/>
            </svg>`;

                // Bikin elemen toast baru
                const wrapper = document.createElement('div');
                wrapper.className = 'position-fixed top-0 end-0 p-3';
                wrapper.style.zIndex = '1080';
                wrapper.innerHTML = `
            <div class="toast align-items-center ${toastClass} border-0 shadow-lg show"
                role="alert" aria-live="assertive" aria-atomic="true" id="toastMessage"
                style="opacity: 0; transition: opacity 0.5s ease;">
                <div class="d-flex flex-column">
                    <div class="toast-body d-flex align-items-center gap-2">
                        ${icon}
                        <span>${message}</span>
                    </div>
                    <div class="toast-progress"></div>
                </div>
            </div>
        `;

                document.body.appendChild(wrapper);

                const toastEl = document.getElementById('toastMessage');
                const progress = toastEl.querySelector('.toast-progress');
                progress.style.height = '4px';
                progress.style.background = type === 'success' ? '#198754' : '#dc3545';
                progress.style.transition = 'width 3s linear';
                progress.style.width = '100%';

                // Jalankan animasi halus
                setTimeout(() => {
                    toastEl.style.opacity = '1';
                    progress.style.width = '0%';
                }, 100);

                // Hilang otomatis
                setTimeout(() => {
                    toastEl.style.opacity = '0';
                    setTimeout(() => wrapper.remove(), 500);
                }, 3000);
            } catch (err) {
                alert(message);
            }
        }

        // klik "Ganti Foto"
        btnChangePhoto.addEventListener('click', () => inputFile.click());

        // preview foto
        inputFile.addEventListener('change', e => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = ev => {
                    preview.src = ev.target.result;
                    btnSave.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });

        // submit foto via AJAX
        form.addEventListener('submit', e => {
            e.preventDefault();
            const formData = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || 'Foto berhasil diperbarui!', 'success');

                        // update foto navbar dan preview
                        const newSrc = '<?= base_url('uploads/profile/') ?>' + data.new_img + '?v=' + new Date().getTime();
                        const headerImg = document.querySelector('.header .profile-info img');
                        if (headerImg) headerImg.src = newSrc;
                        preview.src = newSrc;

                        btnSave.classList.add('d-none');
                    } else {
                        showToast(data.message || 'Gagal mengunggah foto.', 'error');
                    }
                })
                .catch(() => showToast('Terjadi kesalahan saat upload.', 'error'));
        });
    });
</script>





<?= $this->endSection() ?>