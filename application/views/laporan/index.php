<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan - Inventory</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <div class="container">
    <h3>Laporan Transaksi Harian</h3>
    <a href="<?= base_url('transaksi') ?>" class="btn btn-secondary mb-3">Kembali</a>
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
