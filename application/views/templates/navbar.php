  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url('dashboard') ?>">Inventory System</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('dashboard') ?>">Home</a>
          </li>
          <li class="nav-item <?= ($this->uri->segment(1) == 'transaksi') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('transaksi') ?>">Transaksi</a>
          </li>
          <li class="nav-item <?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('laporan') ?>">Laporan</a>
          </li>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/logout') ?>" id="btnLogout">Logout <i class="fas fa-sign-out-alt"></i></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <script>
    // Logout confirmation script
    // This assumes jQuery is loaded in the parent file
    $(document).ready(function(){
        $('#btnLogout').on('click', function(e) {
          e.preventDefault();
          const href = $(this).attr('href');

          Swal.fire({
            title: 'Konfirmasi Logout',
            text: "Apakah Anda yakin ingin keluar?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = href;
            }
          });
        });
    });
  </script>
