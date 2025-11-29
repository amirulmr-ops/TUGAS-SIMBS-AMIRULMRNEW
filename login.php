<?php

// session_start();
//     if( isset($_SESSION["login"]) ) {
//         header("Location: login.php");
//         exit;
//     }

require 'function.php';


// Jika sudah login, langsung ke dashboard
if (isset($_SESSION["login"])) {
    header("Location: buku.php");
    exit;
}

$error = "";

// Saat tombol login ditekan
if (isset($_POST['tombol_login'])) {

    $hasil = login($_POST);

    if ($hasil === true) {
        header("Location: buku.php");
        exit;
    } else {
        $error = $hasil; // isi error dari function login
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f6f7fb;
        }

        .login-card {
            margin-top: 25%;
            padding: 30px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>


    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <div class="login-card">

                    <h3 class="text-center mb-4">Login</h3>

                    <?php if ($error) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                        </div>

                        <button type="submit" name="tombol_login" class="btn btn-primary w-100">Login</button>

                        <p class="mt-2">Belum punya akun? <a href="register.php">Register</a></p>

                    </form>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>