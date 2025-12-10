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

      <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('success') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('error') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

		  <div class="box">
			<div class="box-header with-border">
			  <h3 class="box-title">Transaksi Barang</h3>
              <div class="box-controls pull-right">
                <button class="btn btn-primary" onclick="tambahTransaksi()">
                    <i class="fa fa-plus"></i> Tambah Transaksi
                </button>
              </div>
			</div>
			<div class="box-body">
				<div class="table-responsive">
				  <table id="tblTransaksi" class="table table-striped display" style="width:100%">
					<thead>
						<tr>
							<th>Tanggal</th>
							<th>Nama Barang</th>
							<th>Qty</th>
							<th>Total</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
            <?php foreach($transaksi as $tr): ?>
              <tr>
                <td><?= $tr->tanggal ?></td>
                <td><?= $tr->nama_barang ?></td>
                <td><?= $tr->qty ?></td>
                <td>Rp <?= number_format($tr->harga * $tr->qty) ?></td>
                <td>
                    <button class="btn btn-warning btn-sm" 
                            onclick="editTransaksi('<?= $tr->id ?>', '<?= $tr->tanggal ?>', '<?= $tr->kode_barang ?>', '<?= $tr->qty ?>')">
                        <i class="fa fa-edit"></i>
                    </button>
                    <a href="<?= base_url('transaksi/delete/'.$tr->id) ?>" class="btn btn-danger btn-sm btn-delete">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
              </tr>
            <?php endforeach; ?>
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

<!-- Modal Transaksi -->
<div class="modal fade" id="modalTransaksi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Tambah Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formTransaksi" method="post" action="<?= base_url('transaksi/store') ?>">
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          
          <div class="form-group">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>

          <div class="form-group">
              <label class="form-label">Nama Barang</label>
              <select name="kode_barang" id="kode_barang" class="form-select" required>
                  <option value="">-- Pilih Barang --</option>
                  <?php foreach($barang as $b): ?>
                      <option value="<?= $b->kode_barang ?>" data-harga="<?= $b->harga ?>">
                          <?= $b->nama_barang ?> (Rp <?= number_format($b->harga) ?>)
                      </option>
                  <?php endforeach; ?>
              </select>
          </div>

          <div class="form-group">
              <label class="form-label">Jumlah (Qty)</label>
              <input type="number" name="qty" id="qty" class="form-control" min="1" required>
          </div>

          <div class="form-group">
              <label class="form-label">Total Harga</label>
              <input type="text" id="total_harga" class="form-control" readonly>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('layout/scripts'); ?>

<!-- Page Specific JS -->
<script src="<?= base_url('assets/vendor_components/datatable/datatables.min.js') ?>"></script>
<script>
$(document).ready(function(){
  $('#tblTransaksi').DataTable();

  // Konfirmasi Hapus
  $('.btn-delete').on('click', function(e){
      e.preventDefault();
      const href = $(this).attr('href');
      Swal.fire({
        title: 'Yakin hapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = href;
        }
      })
  });

  // Calculate Total Price
  function hitungTotal() {
      var harga = $('#kode_barang option:selected').data('harga');
      var qty = $('#qty').val();
      if(harga && qty) {
          var total = harga * qty;
          $('#total_harga').val('Rp ' + new Intl.NumberFormat('id-ID').format(total));
      } else {
          $('#total_harga').val('');
      }
  }

  $('#kode_barang, #qty').on('change keyup', function() {
      hitungTotal();
  });
});

function tambahTransaksi() {
    $('#modalTitle').text('Tambah Transaksi');
    $('#formTransaksi').attr('action', '<?= base_url('transaksi/store') ?>');
    $('#id').val('');
    $('#tanggal').val('<?= date('Y-m-d') ?>');
    $('#kode_barang').val('');
    $('#qty').val('');
    $('#total_harga').val('');
    var myModal = new bootstrap.Modal(document.getElementById('modalTransaksi'));
    myModal.show();
}

function editTransaksi(id, tanggal, kode, qty) {
    $('#modalTitle').text('Edit Transaksi');
    $('#formTransaksi').attr('action', '<?= base_url('transaksi/update') ?>');
    $('#id').val(id);
    $('#tanggal').val(tanggal);
    $('#kode_barang').val(kode);
    $('#qty').val(qty);
    
    // Trigger calculation for edit mode
    var harga = $('#kode_barang option:selected').data('harga'); // note: this might need a slight delay or manual fetch if the select isn't ready, but typically ok here since options are loaded static
    // Actually, we must manually trigger change or call function after ensuring value is set.
    // Since we set value immediately before, we can call logic.
    // However, options are rendered server side so they are available immediately.
    
    // We need to make sure the select value is actually applied before calculating.
    // .val(kode) is synchronous, so it should be fine.
    
    // Re-trigger calculation logic
    var selectedOption = $('#kode_barang option[value="'+kode+'"]');
    var harga = selectedOption.data('harga');
    if(harga && qty) {
         var total = harga * qty;
         $('#total_harga').val('Rp ' + new Intl.NumberFormat('id-ID').format(total));
    }

    var myModal = new bootstrap.Modal(document.getElementById('modalTransaksi'));
    myModal.show();
}
</script>
</body>
</html>
