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

  <?php $this->load->view('templates/navbar'); ?>

  <div class="container">
    <h3>Laporan Transaksi Harian</h3>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div id="chartContainer" style="height: 400px;"></div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Laporan Harian</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Total Transaksi (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($daily)): ?>
                        <?php foreach($daily as $d): ?>
                        <tr>
                            <td><?= date('d F Y', strtotime($d->tanggal)) ?></td>
                            <td>Rp <?= number_format($d->total, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="text-center">Belum ada data transaksi bulan ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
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
