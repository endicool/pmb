<?php 
include 'session.php';
include 'config/config.php';
if($_SESSION['role'] != 'admin'){ header("Location: index.php"); exit(); } // Hanya admin
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid"><h1>Manajemen Pengguna</h1></div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Daftar Akun Sistem</h3></div>
        <div class="card-body">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $q = mysqli_query($conn, "SELECT * FROM users");
              while($u = mysqli_fetch_array($q)){
                echo "<tr>
                        <td>{$u['nama_lengkap']}</td>
                        <td>{$u['username']}</td>
                        <td>".strtoupper($u['role'])."</td>
                        <td><span class='badge badge-success'>{$u['status_akun']}</span></td>
                      </tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?>