<?php
session_start();
if (!isset($_SESSION['pengurus'])) {
    header("location: ../");
}
require_once '../config.php';
$db = new Database();
if (isset($_POST['ajukan'])) {
    $tanggal = $_POST['tanggal'];
    if ($tanggal < date('Y-m-d')) {
        echo "<script>
        alert('Tidak bisa booking untuk tanggal yang sudah lewat!');
        window.history.back();
        </script>";
        exit;
        }

    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    if ($selesai <= $mulai) {
        echo "<script>
        alert('Jam selesai harus lebih besar dari jam mulai!');
        window.history.back();
        </script>";
        exit;
        }
        
        $db->insert("booking", [
        'id_pemesan' => $_SESSION['id_user'],
        'tanggal' => $_POST['tanggal'],
        'jam_mulai' => $_POST['jam_mulai'],
        'jam_selesai' => $_POST['jam_selesai'],
        'keperluan' => $_POST['keperluan']
    ]);
    echo "<script>
        alert('Booking berhasil diajukan!');
        window.location.href = 'booking.php';
    </script>";
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Studio</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Header -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="../logout.php" class="btn btn-outline-danger btn-sm mt-2">
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar text-bg-dark" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="./index.php" class="brand-link">
                <i class="bi bi-music-note-beamed me-2"></i>
                <span class="brand-text fw-light">UKM Musik</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    data-accordion="false">

                    <li class="nav-item">
                        <a href="./index.php" class="nav-link">
                            <i class="nav-icon bi bi-house"></i>
                            <p>Home</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./booking.php" class="nav-link active">
                            <i class="nav-icon bi bi-calendar-plus"></i>
                            <p>Booking Studio</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h1 class="mb-0 fs-3">Booking Studio</h1>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Form Booking Studio</h3>

                        <button type="button" class="btn btn-primary w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-booking">
                            <i class="bi bi-plus-lg"></i>
                            Ajukan Booking
                        </button>
                    </div>

                    <div class="card-body">
                        <p class="mb-0">
                            Silakan ajukan penggunaan studio melalui tombol
                            <span class="badge text-bg-primary">Ajukan Booking</span>
                        </p>
                    </div>

                </div>

            </div>
        </div>

    </main>

    <!-- Modal Booking -->
    <div class="modal fade" id="modal-booking" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form method="post">

                    <div class="modal-header">
                        <h5 class="modal-title">Form Booking Studio</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Tanggal Booking</label>
                            <input type="date" name="tanggal"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu Mulai</label>
                            <select name="jam_mulai" class="form-select" required>
                                <option value="">Pilih waktu</option>
                                <option value="07:00">07.00</option>
                                <option value="09:00">09.00</option>
                                <option value="11:00">11.00</option>
                                <option value="13:00">13.00</option>
                                <option value="15:00">15.00</option>
                                <option value="17:00">17.00</option>
                                <option value="19:00">19.00</option>
                                <option value="21:00">21.00</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu Selesai</label>
                            <select name="jam_selesai" class="form-select" required>
                                <option value="">Pilih waktu</option>
                                <option value="09:00">09.00</option>
                                <option value="11:00">11.00</option>
                                <option value="13:00">13.00</option>
                                <option value="15:00">15.00</option>
                                <option value="17:00">17.00</option>
                                <option value="19:00">19.00</option>
                                <option value="21:00">21.00</option>
                                <option value="23:00">23.00</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keperluan</label>
                            <input type="text" name="keperluan"
                                class="form-control"
                                placeholder="Contoh: Latihan Band Anggota"
                                required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" name="ajukan" value="1"
                            class="btn btn-primary">
                            Ajukan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
