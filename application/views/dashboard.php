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

          <h2>Welcome back, <strong><?= $this->session->userdata('username') ?>!</strong></h2>


          <div class="row">
            <div class="col-lg-6 col-12">
              <a href="<?= base_url('barang') ?>" class="box pull-up">
                <div class="box-body">
                  <div class="d-flex align-items-center">
                    <div class="icon bg-primary-light rounded-circle w-60 h-60 text-center l-h-80">
                      <span class="fs-30 icon-Library"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="ms-15">
                      <h5 class="mb-0">Total Barang</h5>
                      <p class="text-fade fs-12 mb-0">Stok Tersedia</p>
                    </div>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mt-20">
                    <div>
                      <h2 class="mb-0 text-primary"><?= $total_barang ?></h2>
                    </div>
                    <div>
                      <p class="text-fade fs-12 mb-0">Data Realtime</p>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-lg-6 col-12">
              <a href="<?= base_url('transaksi') ?>" class="box pull-up">
                <div class="box-body">
                  <div class="d-flex align-items-center">
                    <div class="icon bg-warning-light rounded-circle w-60 h-60 text-center l-h-80">
                      <span class="fs-30 icon-Cart"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="ms-15">
                      <h5 class="mb-0">Total Transaksi</h5>
                      <p class="text-fade fs-12 mb-0">Riwayat Penjualan</p>
                    </div>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mt-20">
                    <div>
                      <h2 class="mb-0 text-warning"><?= $total_transaksi ?></h2>
                    </div>
                    <div>
                      <p class="text-fade fs-12 mb-0">Data Realtime</p>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>



        </section>
        <!-- /.content -->
      </div>
    </div>
    <!-- /.content-wrapper -->
    <?php $this->load->view('layout/footer'); ?>

    <?php $this->load->view('layout/scripts'); ?>
</body>

</html>