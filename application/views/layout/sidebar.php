<aside class="main-sidebar">
        <!-- sidebar-->
        <section class="sidebar position-relative">
          <div class="multinav">
            <div class="multinav-scroll" style="height: 100%">
              <!-- sidebar menu-->
              <ul class="sidebar-menu" data-widget="tree">
                <li class="header">Dashboard & Apps</li>
                <li class="treeview">
                  <a href="#">
                    <i class="icon-Layout-4-blocks"
                      ><span class="path1"></span><span class="path2"></span
                    ></i>
                    <span>Dashboard</span>
                  </a>
                </li>
                <li class="treeview">
                    <a href="#">
                    <i class="icon-Cart"
                      ><span class="path1"></span><span class="path2"></span
                    ></i>
                    <span>Transaksi</span>
                  </a>
                </li>
                <li class="treeview">
                  <a href="#">
                    <i class="icon-File"
                      ><span class="path1"></span><span class="path2"></span
                      ><span class="path3"></span
                    ></i>
                    <span>Laporan</span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </section>
        <div class="sidebar-footer">
          <a
          id="btnLogout"
            href="<?= base_url('auth/logout') ?>" 
            class="link"
            data-bs-toggle="tooltip"
            title="Logout"
            ><span class="icon-Lock-overturning"
              ><span class="path1"></span><span class="path2"></span></span
          ></a>
        </div>
      </aside>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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