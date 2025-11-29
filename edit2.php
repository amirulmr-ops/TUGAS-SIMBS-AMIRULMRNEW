<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

require("function.php");


// pastikan id dikirim
if (!isset($_GET['id'])) {
    header("Location: kategori.php");
    exit;
}

$id = $_GET['id'];

// Ambil data kategori berdasarkan ID
$kategori = query("SELECT * FROM kategori WHERE id_kategori = $id");

if (!$kategori) {
    echo "<script>
            alert('Kategori tidak ditemukan!');
            document.location.href = 'kategori.php';
          </script>";
    exit;
}

$data = $kategori[0]; // hasil query adalah array

// Jika tombol submit ditekan
if (isset($_POST['submit_kategori'])) {
    if (edit_kategori($_POST) > 0) {
        echo "<script>
                alert('Kategori berhasil diperbarui!');
                document.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Kategori gagal diperbarui!');
              </script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Edit Kategori</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="stylesheet" href="dist/css/adminlte.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        <!-- HEADER (sama seperti tambah_kategori.php) -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="#" class="nav-link">Home</a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- SIDEBAR (sama seperti tambah_kategori.php) -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="index.php" class="brand-link">
                    <img src="dist/assets/img/AdminLTELogo.png" class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">SIMBS</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-accordion="false">
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Data Master <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="buku.php" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Buku</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="kategori.php" class="nav-link active">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Kategori</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-header">AUTENTIKASI</li>
                        <li class="nav-item">
                            <a href="./logout.php" class="nav-link">
                                <i class="nav-icon bi bi-palette"></i>
                                <p>Sign Out</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Edit Data Kategori</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="kategori.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="kategori.php">Data Kategori</a></li>
                                <li class="breadcrumb-item active">Edit Kategori</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM -->
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-md-6">

                            <form action="" method="post">
                                <!-- hidden id kategori -->
                                <input type="hidden" name="id_kategori" value="<?= $data['id_kategori']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="nama_kategori"
                                        value="<?= $data['nama_kategori']; ?>"
                                        required>
                                </div>

                                <button class="btn btn-primary btn-sm" name="submit_kategori">
                                    Update
                                </button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Bismillah Tugas Promnet</div>
            <strong>&copy; 2025</strong>
        </footer>
    </div>

    <script src="dist/js/adminlte.js"></script>
</body>
</html>
