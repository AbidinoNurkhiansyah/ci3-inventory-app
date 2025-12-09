<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan - Inventory</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://code.highcharts.com/highcharts.js"></script>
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
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('dashboard') ?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('transaksi') ?>">Transaksi</a>
          </li>
          <li class="nav-item active">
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
    <h3>Laporan Transaksi Harian</h3>
    <div id="chartContainer" style="height: 400px;"></div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  Highcharts.chart('chartContainer', {
    chart: { type: 'column' },
    title: { text: 'Laporan Transaksi Harian' },
    xAxis: { categories: <?= json_encode($dates) ?> },
    yAxis: {
      title: { text: 'Total Transaksi (Rp)' },
      plotLines: [{ value: 500000, color: 'red', width: 2, label: { text: 'Target 500.000' } }]
    },
    series: [{
      name: 'Total Harian',
      type: 'column',
      data: <?= json_encode($totals) ?>
    }, {
      name: 'Target',
      type: 'line',
      data: Array(<?= max(1, count($dates)) ?>).fill(500000),
      color: 'red',
      marker: { enabled: false }
    }]
  });
});
</script>
</body>
</html>
