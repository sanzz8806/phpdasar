<?php
session_start();

if (isset($_sesion["login"])){
    header("location: login.php");
    exit;
}

require 'functions.php';

// Ambil id dari URL
$id = $_GET["id"];

// Ambil data mahasiswa berdasarkan id
$mahasiswa = query("SELECT * FROM mahasiswa WHERE id = $id")[0];

// Cek apakah tombol submit sudah ditekan
if (isset($_POST["submit"])) {

    if (ubah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil diubah!');
            document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah!');
            document.location.href = 'index.php';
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
    <title>Ubah Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">

        

</head>
<body>
    <div class="container">
<h1>Ubah Data Mahasiswa</h1>
<form action="" method="post">

    <!-- Mengirim id ke fungsi ubah() -->
    <input type="hidden" name="id" value="<?= $mahasiswa["id"]; ?>">
    
    

    <ul>

        <li>
            <label for="nama">Nama :</label>
            <input type="text" name="nama" id="nama"
            value="<?= $mahasiswa["nama"]; ?>" required>
        </li>

        <li>
            <label for="nrp">NRP :</label>
            <input type="text" name="nrp" id="nrp"
            value="<?= $mahasiswa["nrp"]; ?>" required>
        </li>

        <li>
            <label for="email">Email :</label>
            <input type="text" name="email" id="email"
            value="<?= $mahasiswa["email"]; ?>" required>
        </li>

        <li>
            <label for="jurusan">Jurusan :</label>
            <input type="text" name="jurusan" id="jurusan"
            value="<?= $mahasiswa["jurusan"]; ?>" required>
        </li>

        <li>
            <label for="gambar">Gambar :</label>
            <input type="text" name="gambar" id="gambar"
            value="<?= $mahasiswa["gambar"]; ?>" required>
        </li>
        <li>
            <button type="submit" name="submit">Ubah Data</button>
        </li>

    </ul>

</form>
</div>

</body>
</html>