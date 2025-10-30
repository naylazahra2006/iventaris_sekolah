<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Cek koneksi berhasil
    if (!$koneksi) {
        die("Koneksi ke database gagal: " . mysqli_connect_error());
    }

    // Jalankan query dan tangani error jika gagal
    $query = "SELECT * FROM tb_user WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        // Jika query gagal, tampilkan pesan error dan hentikan program
        die("Query SQL gagal: " . mysqli_error($koneksi));
    }

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Inventaris</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="width: 300px;">
        <div class="card-body">
            <h4 class="text-center mb-3">Login</h4>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                <button name="login" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
