<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Inventory</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url('dashboard') ?>">Inventory System</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link" href="<?= base_url('dashboard') ?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('transaksi') ?>">Transaksi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('laporan') ?>">Laporan</a>
          </li>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/logout') ?>">Logout <i class="fas fa-sign-out-alt"></i></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="jumbotron">
      <h1 class="display-4">Selamat Datang, <?= $this->session->userdata('username') ?>!</h1>
      <p class="lead">Selamat datang di Sistem Inventory. Anda login sebagai <strong><?= $this->session->userdata('access') ?></strong>.</p>
      <hr class="my-4">
      <p>Silakan pilih menu di bawah ini untuk memulai.</p>
      <a class="btn btn-primary btn-lg" href="<?= base_url('transaksi') ?>" role="button"><i class="fas fa-shopping-cart"></i> Transaksi</a>
      <a class="btn btn-info btn-lg" href="<?= base_url('laporan') ?>" role="button"><i class="fas fa-chart-bar"></i> Laporan</a>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <?php if ($this->session->flashdata('success')) : ?>
  <script>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: '<?= $this->session->flashdata("success") ?>',
      timer: 3000,
      showConfirmButton: false
    });
  </script>
  <?php endif; ?>
</body>
</html>
