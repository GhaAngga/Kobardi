<?= $this->extend('layout.php') ?>

<?= $this->section('content') ?>
<!-- ======== Preloader =========== -->
<!-- ======== Preloader =========== -->
<div id="preloader" style="display: flex; align-items: center; justify-content: center; position: fixed; z-index: 9999; background: #fff; top: 0; left: 0; width: 100%; height: 100%;">
  <div class="text-center">
    <img src="<?= base_url('assets/images/logoWeb.png') ?>" class="spinner-grow spinner-bg" role="status" alt="Logo" style="width: 80px; height: auto; ">
    <div class="mt-2 fw-bold">Mohon tunggu…</div>
  </div>
</div>

<div class="container position-relative" style="width: 100vw; margin-bottom: 0; margin-left: -15px; position: relative !important;">
  <div class="row d-flex gap-0 justify-content-start align-items-center p-0" style="  width: 100%;  ">

    <!-- End Col -->
    <div class=" col-xl-3 col-lg-4 col-sm-12 col-md-6">
      <div class=" icon-card mb-30">
        <div class="icon success">
          <i class="lni lni-dollar"></i>
        </div>
        <div class="content">
          <h3 class="text-bold mb-10"><?= $totalKamar ?></h3>
          <h6 class="text-md text-success">
            Data Kamar
          </h6>
        </div>
      </div>
      <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
    <div class=" col-xl-3 col-lg-4 col-sm-12 col-md-6">
      <div class=" icon-card mb-30">
        <div class="icon primary">
          <i class="lni lni-credit-cards"></i>
        </div>
        <div class="content">
          <h3 class="text-bold mb-10"><?= $totalPengajuan ?></h3>
          <h6 class="text-md text-danger">
            Data Pengajuan
          </h6>
        </div>
      </div>
      <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
    <div class=" col-xl-3 col-lg-4 col-sm-12 col-md-6">
      <div class=" icon-card mb-30">
        <div class="icon orange">
          <i class="lni lni-user"></i>
        </div>
        <div class="content">
          <h3 class="text-bold mb-10"><?= $totalTenant ?></h3>
          <h6 class="text-md text-danger">
            <span class="text-warning">Data Tenant</span>
          </h6>
        </div>
      </div>
      <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
  </div>

</div>
<div class="container box position-relative" id="ringkasan">
  <span class="box-ringkasan d-flex justify-content-center align-items-center" id="box-ringkasan">
    <!-- <h1 class="text-white font-monospace text-center">- Kobardi (Kontrakan Baba Wardi)-</h1> -->
  </span>
</div>



<?= $this->endSection() ?>