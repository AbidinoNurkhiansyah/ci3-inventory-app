<aside class="main-sidebar">
        <!-- sidebar-->
        <section class="sidebar position-relative">
          <div class="multinav">
            <div class="multinav-scroll" style="height: 100%">
              <!-- sidebar menu-->
              <ul class="sidebar-menu" data-widget="tree">
                <li class="header">Dashboard & Apps</li>
                <li class="<?= ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
                  <a href="<?= base_url('dashboard') ?>">
                    <i class="icon-Layout-4-blocks"
                      ><span class="path1"></span><span class="path2"></span
                    ></i>
                    <span>Dashboard</span>
                  </a>
                </li>
                <li class="<?= ($this->uri->segment(1) == 'transaksi') ? 'active' : '' ?>">
                    <a href="<?= base_url('transaksi') ?>">
                    <i class="icon-Cart"
                      ><span class="path1"></span><span class="path2"></span
                    ></i>
                    <span>Transaksi</span>
                  </a>
                </li>
                <li class="<?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>">
                  <a href="<?= base_url('laporan') ?>">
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

