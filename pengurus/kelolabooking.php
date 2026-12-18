<?php
session_start();
if(!isset($_SESSION['pengurus'])){
  header("location: ../");
}
require_once '../config.php';
$db = new Database();
if(isset($_POST['opsi'])){
  if($_POST['opsi'] == 'hapus'){
    $db->del("booking", ['id' => $_POST['id']]);
  } else {
    $db->save("booking", ['status' => $_POST['opsi']], ['id' => $_POST['id']]);
  }
}
  
$data = $db->show("booking");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Cek Jadwal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a href="../logout.php" class="btn btn-outline-danger btn-sm mt-2">Logout</a>
            </li>
          </ul>
        </div>
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar text-bg-dark" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./index.php" class="brand-link">
            <i class="bi bi-music-note-beamed me-2"></i>
            <span class="brand-text fw-light">UKM Musik</span>
          </a>
        </div>

        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
              <li class="nav-item">
                <a href="./index.php" class="nav-link">
                  <i class="nav-icon bi bi-house"></i>
                  <p>Home</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./cekjadwal.php" class="nav-link active">
                  <i class="nav-icon bi bi-calendar"></i>
                  <p>Jadwal Booking</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Jadwal Booking</h1>
              </div>
            </div>
          </div>
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Daftar Booking</h3>
              </div>
              <div class="card-body">
                <table class="table table-striped table-bordered table-hover">
                  <tr><th>No</th><th>Tanggal Booking</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Keperluan</th><th> Status<th>Opsi<tr>
                    
                  <?php
                  $a = 0;
                  foreach ($data as $d) {
                    $a++;

                    echo "<tr><td>$a</td><td>".htmlspecialchars($d['tanggal']).
                    "</td><td>".htmlspecialchars($d['jam_mulai']).
                    "</td><td>".htmlspecialchars($d['jam_selesai']).
                    "</td><td>".htmlspecialchars($d['keperluan']).
                    "</td><td>
                    <span class='badge ".
                    ($d['status'] == 'disetujui' ? 'bg-success' :
                    ($d['status'] == 'ditolak' ? 'bg-danger' : 'bg-warning text-dark'))
                    ."'>".htmlspecialchars(ucfirst($d['status']))."</span>
                    </td><td>
                      <form method='post' action='#' style='display:inline'>
                      <input type='hidden' name='id' value='{$d['id']}'>
                      <button type='submit' name='opsi' value='disetujui' class='btn btn-success' onclick=\"return confirm('Yakin ingin menyetujui?')\">Setuju</button>
                      <button type='submit' name='opsi' value='ditolak' class='btn btn-danger' onclick=\"return confirm('Yakin ingin menolak?')\">Tolak</button>
                      <button type='submit' name='opsi' value='hapus' class='btn btn-danger' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</button>
                      </form>
                    </td></tr>";
                    
                  }
                  if ($a == 0) {
                    echo "<td colspan= 8 align=center>Belum ada daftar booking.</td>";
                  }
                  ?>
                </table>
              </div>
            </div>
          </div>
        </div>
      </main>
      <!--end::App Main-->
    </div>
    <script src="../assets/js/adminlte.js"></script>
  </body>
</html>