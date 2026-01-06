<style>
  body,
  .app-wrapper,
  .content-wrapper {
    background-color: #ff7b91ff !important;
  }
</style>

<ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
            <style>
  body,
  .app-wrapper,
  .content-wrapper {
    background-color: #ff7b91ff !important;
  }
</style>
              <li class="nav-item menu-open">
                <a href="dashboard.php" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                  </p>
                </a>           
              <li class="nav-item">
                <a href="dashboard.php?menu=kamar" class="nav-link">
                  <i class="nav-icon bi bi-patch-check-fill"></i>
                  <p>Kamar Kos</p>
                </a>
              </li>
                <li class="nav-item">
                <a href="dashboard.php?menu=penyewa" class="nav-link">
                  <i class="nav-icon bi bi-patch-check-fill"></i>
                  <p>Penyewa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="dashboard.php?menu=pembayaran" class="nav-link">
                  <i class="nav-icon bi bi-patch-check-fill"></i>
                  <p>Pembayaran</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    Laporan
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="?menu=tunggakan_otomatis" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tunggakan Otomatis</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="?menu=laporan_bulanan" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Laporan Bulanan</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
            <!--end::Sidebar Menu-->