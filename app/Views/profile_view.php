<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="pagetitle">
  <h1>Profile</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('home') ?>">Home</a></li>
      <li class="breadcrumb-item active">Profile</li>
    </ol>
  </nav>
</div><section class="section profile">
  <div class="row">
    <div class="col-xl-8">
      <div class="card">
        <div class="card-body pt-3">
          <h5 class="card-title">Profile Information</h5>
          
          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Username</div>
            <div class="col-lg-9 col-md-8">
                <?= esc($username) ?> 
                <span class="badge bg-danger"><?= esc($role) ?></span> </div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Email</div>
            <div class="col-lg-9 col-md-8 text-primary"><?= esc($email) ?></div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Login Time</div>
            <div class="col-lg-9 col-md-8"><?= esc($login_time) ?></div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Status</div>
            <div class="col-lg-9 col-md-8">
                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> <?= esc($status) ?></span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>