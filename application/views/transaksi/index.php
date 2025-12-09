<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Transaksi - Inventory</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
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
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('dashboard') ?>">Home</a>
          </li>
          <li class="nav-item active">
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Transaksi Barang</h3>
    </div>

    <?php if($this->session->flashdata('success')): ?>
      <script>Swal.fire('Sukses','<?= $this->session->flashdata('success') ?>','success');</script>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-body">
        <form method="post" action="<?= base_url('transaksi/store') ?>">
          <div class="form-row">
            <div class="col-md-5">
              <select name="kode_barang" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach($barang as $b): ?>
                  <option value="<?= $b->kode_barang ?>"><?= $b->kode_barang ?> - <?= $b->nama_barang ?> (Rp <?= number_format($b->harga) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <input type="number" name="qty" class="form-control" value="1" min="1" required>
            </div>
            <div class="col-md-2">
              <button class="btn btn-primary">Simpan</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <table id="tblTransaksi" class="display table table-bordered">
      <thead><tr><th>Tanggal</th><th>Pembeli</th><th>Nama Barang</th><th>Qty</th><th>Total</th></tr></thead>
      <tbody>
        <?php foreach($transaksi as $tr): ?>
          <tr>
            <td><?= $tr->tanggal ?></td>
            <td><?= $tr->pembeli ?></td>
            <td><?= $tr->nama_barang ?></td>
            <td><?= $tr->qty ?></td>
            <td><?= number_format($tr->harga * $tr->qty) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

<script>
$(document).ready(function(){
  $('#tblTransaksi').DataTable();
});
</script>
</body>
</html>
