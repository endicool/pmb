<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="index.php" class="brand-link">
    <span class="brand-text font-weight-light pl-3">STMIK METHODIST</span>
  </a>

  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        
        <li class="nav-item">
          <a href="index.php" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-header">PENDAFTARAN</li>
        <li class="nav-item">
          <a href="pendaftaran.php" class="nav-link">
            <i class="nav-icon fas fa-user-plus"></i>
            <p>Pendaftaran Baru</p>
          </a>
        </li><?php
        // Ambil parameter filter dari URL untuk menentukan menu mana yang aktif
        $current_filter = isset($_GET['filter']) ? $_GET['filter'] : '';
        // Cek apakah halaman saat ini adalah mahasiswa_list.php
        $current_page = basename($_SERVER['PHP_SELF']);
        ?>

        <li class="nav-item <?php echo ($current_page == 'mahasiswa_list.php') ? 'menu-open' : ''; ?>">
          <a href="#" class="nav-link <?php echo ($current_page == 'mahasiswa_list.php') ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-users"></i>
            <p>
              Daftar Status Mahasiswa
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="mahasiswa_list.php?filter=pending" class="nav-link <?php echo ($current_filter == 'pending') ? 'active' : ''; ?>">
                <i class="far fa-circle nav-icon text-warning"></i>
                <p>Mahasiswa Pending</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="mahasiswa_list.php?filter=terdaftar" class="nav-link <?php echo ($current_filter == 'terdaftar') ? 'active' : ''; ?>">
                <i class="far fa-circle nav-icon text-success"></i>
                <p>Mahasiswa Terdaftar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="mahasiswa_list.php?filter=ditolak" class="nav-link <?php echo ($current_filter == 'ditolak') ? 'active' : ''; ?>">
                <i class="far fa-circle nav-icon text-danger"></i>
                <p>Mahasiswa Ditolak</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="mahasiswa_list.php?filter=mengundurkan diri" class="nav-link <?php echo ($current_filter == 'mengundurkan diri') ? 'active' : ''; ?>">
                <i class="far fa-circle nav-icon text-secondary"></i>
                <p>Mengundurkan Diri</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="mahasiswa_list.php" class="nav-link <?php echo ($current_page == 'mahasiswa_list.php' && $current_filter == '') ? 'active' : ''; ?>">
                <i class="far fa-dot-circle nav-icon"></i>
                <p>Semua Pendaftar</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="mahasiswa_pribadi.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'mahasiswa_pribadi.php') ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-user-tie"></i>
            <p>Daftar Mahasiswa</p>
          </a>
        </li>
        

<li class="nav-item">
    <a href="alasan_list.php" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'alasan_list.php') ? 'active' : ''; ?>">
        <i class="nav-icon fas fa-comment-slash text-warning"></i>
        <p>
            Daftar Alasan
            <span class="badge badge-info right">
                <?php 
                // Opsional: Menampilkan jumlah alasan yang masuk
                $count_alasan = mysqli_num_rows(mysqli_query($conn, "SELECT id_alasan FROM alasan_keluar"));
                echo $count_alasan;
                ?>
            </span>
        </p>
    </a>
</li>

        <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'pimpinan'): ?>
        <li class="nav-header">LAPORAN</li>
        <li class="nav-item">
          <a href="laporan.php" class="nav-link">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>Statistik & Zonasi</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-print"></i>
            <p>
              Cetak Laporan
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="cetak_a4.php" target="_blank" class="nav-link">
                <i class="far fa-file-pdf nav-icon text-danger"></i>
                <p>Format Kertas A4 (PDF)</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="cetak_mobile.php" target="_blank" class="nav-link">
                <i class="fas fa-mobile-alt nav-icon text-info"></i>
                <p>Format Smartphone</p>
              </a>
            </li>
          </ul>
        </li>
        <?php endif; ?>
        <?php if ($_SESSION['role'] == 'admin') : ?>
        <li class="nav-header" style="color: #adb5bd; font-size: 0.8rem; padding: 10px 15px 5px;">SISTEM</li>
        
        <li class="nav-item">
            <a href="user_setting.php" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'user_setting.php') ? 'active' : ''; ?>" style="<?= (basename($_SERVER['PHP_SELF']) == 'user_setting.php') ? 'background-color: #6c757d; color: white;' : ''; ?>">
                <i class="nav-icon fas fa-cogs" style="color: #f39c12;"></i> <p>
                    Setting User
                    <span class="badge badge-danger right">Admin</span>
                </p>
            </a>
        </li>
    <?php endif; ?>

        <li class="nav-header">SISTEM</li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link text-danger">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Keluar</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>