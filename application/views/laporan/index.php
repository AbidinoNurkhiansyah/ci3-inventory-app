<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('layout/head'); ?>

<body class="hold-transition light-skin sidebar-mini theme-primary fixed">
<div class="wrapper">
	<div id="loader"></div>

  <?php $this->load->view('layout/header'); ?>
  <?php $this->load->view('layout/sidebar'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Main content -->
		<section class="content">

		  <div class="box">
			<div class="box-header with-border">
			  <h3 class="box-title">Laporan Transaksi Harian</h3>
			</div>
			<div class="box-body">
                <div id="chartContainer" style="height: 400px;"></div>
			</div>
		  </div>

          <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Detail Laporan Harian</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-primary">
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

		</section>
		<!-- /.content -->
	  </div>
  </div>
  <!-- /.content-wrapper -->

  <?php $this->load->view('layout/footer'); ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('layout/scripts'); ?>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  Highcharts.chart('chartContainer', {
    chart: { type: 'column' },
    title: { text: null },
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
