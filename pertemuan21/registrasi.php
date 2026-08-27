<?php
require 'functions.php';

// Disamakan mengecek tombol submit bernama 'registrasi'
if (isset($_POST["registrasi"])) {

    if (registrasi($_POST) > 0) {
        echo "
            <script>
                alert('User baru berhasil ditambahkan!');
                document.location.href = 'login.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('User gagal ditambahkan!');
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
    <!-- Menghubungkan ke file CSS yang sama dengan login -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Halaman Registrasi</h1>

    <form action="" method="post">
        <ul>
            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username" required autocomplete="off">
            </li>
            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password" required>
            </li>
            <li>
                <label for="password2">Konfirmasi Password :</label>
                <input type="password" name="password2" id="password2" required>
            </li>
            <li>
                <button type="submit" name="registrasi">Registrasi</button>
            </li>
        </ul>
    </form>

    <p class="register-link" style="text-align: center; margin-top: 15px;">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>
</div>

</body>
</html>