<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Inventory</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
  <div class="container">
    <div class="row justify-content-center" style="margin-top:80px;">
      <div class="col-md-5">
        <div class="card">
          <div class="card-header"><strong>Login Admin</strong></div>
          <div class="card-body">

            <form method="post" action="<?= base_url('auth/login_action') ?>">
              <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button class="btn btn-primary btn-block">Login</button>
            </form>
          </div>
          <p>
            Belum punya akun? <a href="<?= base_url('auth/register') ?>">Daftar Admin</a>
        </p>
        </div>
      </div>
    </div>
  </div>

  <?php if ($this->session->flashdata('error')) : ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: '<?= $this->session->flashdata("error") ?>'
});
</script>
<?php endif; ?>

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
