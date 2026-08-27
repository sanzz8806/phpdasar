<?php
session_start();
require 'functions.php';

// check cookie
if ( isset($_COOKIE['id']) && isset($_COOKIE['key']) ) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    $result = mysqli_query($conn, "SELECT username FROM user WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // check cookie dan username
    if( $key === hash('sha256', $row['username']) ) {
        $_SESSION['login'] = true;
    }
}

if( isset($_COOKIE['login']) ) {
    if( $_COOKIE['login'] == 'true'){
        $_SESSION['login'] = true;
    }
}

if( isset($_SESSION["login"]) ) {
    header("location: index.php");
    exit;
}

if(isset($_POST["login"])){
    global $conn;
    $username = $_POST["username"];
    $password = $_POST["password"];
    $result = mysqli_query($conn, "SELECT * FROM pengguna WHERE username = '$username'");

    // cek username
    if(mysqli_num_rows($result) === 1){
        // cek password
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row["password"])){
            
            // set session
            $_SESSION["login"] = true;

            if( isset($_POST['remember'])){
                setcookie('id', $row['id'], time() + 60);
                setcookie('key', hash('sha256', $row['username']), time() + 60);
            }

            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Halaman Login</h1>
        
        <?php if(isset($error)): ?>
            <p style="color: red; font-style: italic;">Username / password salah!!</p>
        <?php endif; ?>

        <form action="" method="post">
            <ul>
                <li>
                    <label for="username">Username :</label>
                    <input type="text" name="username" id="username">
                </li>
                <li>
                    <label for="password">Password :</label>
                    <input type="password" name="password" id="password">
                </li>
                <li>
                    <div class="remember-control">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                </li>
                <li>
                    <button type="submit" name="login">Login</button>
                </li>
            </ul>
        </form>

        <!-- Tambahan Link Registrasi -->
        <p class="register-link" style="text-align: center; margin-top: 15px;">
            Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
        </p>
    </div>
</body>
</html>