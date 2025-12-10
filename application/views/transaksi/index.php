<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Transaksi - Inventory</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>
<body class="bg-light">

  <?php $this->load->view('templates/navbar'); ?>

  <div class="container">


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Transaksi Barang</h3>
        <button class="btn btn-primary" onclick="tambahTransaksi()">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </button>
    </div>

    <?php if($this->session->flashdata('success')): ?>
      <script>Swal.fire('Sukses','<?= $this->session->flashdata('success') ?>','success');</script>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
      <script>Swal.fire('Gagal','<?= $this->session->flashdata('error') ?>','error');</script>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <table id="tblTransaksi" class="display table table-bordered table-striped">
              <thead class="thead-dark">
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
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="<?= base_url('transaksi/delete/'.$tr->id) ?>" class="btn btn-danger btn-sm btn-delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
        </div>
    </div>
  </div>

  <!-- Modal Transaksi -->
  <div class="modal fade" id="modalTransaksi" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah Transaksi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="formTransaksi" method="post" action="<?= base_url('transaksi/store') ?>">
          <div class="modal-body">
            <input type="hidden" name="id" id="id">
            
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <select name="kode_barang" id="kode_barang" class="form-control" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach($barang as $b): ?>
                        <option value="<?= $b->kode_barang ?>">
                            <?= $b->nama_barang ?> (Rp <?= number_format($b->harga) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah (Qty)</label>
                <input type="number" name="qty" id="qty" class="form-control" min="1" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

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
});

function tambahTransaksi() {
    $('#modalTitle').text('Tambah Transaksi');
    $('#formTransaksi').attr('action', '<?= base_url('transaksi/store') ?>');
    $('#id').val('');
    $('#tanggal').val('<?= date('Y-m-d') ?>');
    $('#kode_barang').val('');
    $('#qty').val('');
    $('#modalTransaksi').modal('show');
}

function editTransaksi(id, tanggal, kode, qty) {
    $('#modalTitle').text('Edit Transaksi');
    $('#formTransaksi').attr('action', '<?= base_url('transaksi/update') ?>');
    $('#id').val(id);
    $('#tanggal').val(tanggal);
    $('#kode_barang').val(kode);
    $('#qty').val(qty);
    $('#modalTransaksi').modal('show');
}
</script>
</body>
</html>
