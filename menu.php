<ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item menu-open">
                <a href="dashboard.php" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                  </p>
                </a>           
              <li class="nav-item">
                <a href="dashboard.php?menu=barang" class="nav-link">
                  <i class="nav-icon bi bi-patch-check-fill"></i>
                  <p>Data Barang</p>
                </a>
              </li>
                <li class="nav-item">
                <a href="dashboard.php?menu=customer" class="nav-link">
                  <i class="nav-icon bi bi-patch-check-fill"></i>
                  <p>Data Customer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="dashboard.php?menu=transaksi" class="nav-link">
                  <i class="nav-icon bi bi-patch-check-fill"></i>
                  <p>Data Transaksi</p>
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
                    <a href="?menu=lap_barang" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Barang</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./widgets/info-box.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Customer</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="?menu=lap_transaksi" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Transaksi</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
            <!--end::Sidebar Menu-->