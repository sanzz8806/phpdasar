<?php
session_start();

if( !isset($_SESSION["login"])){
    header("location: login.php");
    exit;
}
require 'functions.php';

$mahasiswa = query("SELECT * FROM mahasiswa");

if( isset($_POST["cari"]) ) {
    $mahasiswa = cari($_POST["keyword"]);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin - Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome CDN untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Pembungkus Utama -->
<div class="main-wrapper">

    <!-- Header Atas (Logo + Judul Utama + Logout) -->
    <div class="header">
        <div class="header-title">
            <!-- Jika punya file gambar logo, gunakan line di bawah ini: -->
            <!-- <img src="img/logo.png" alt="Logo" class="brand-logo"> -->
            
            <!-- Jika tidak ada file gambar, gunakan ikon Font Awesome sebagai logo: -->
            <i class="fa-solid fa-graduation-cap brand-icon"></i> 
            
            <h1>Daftar Mahasiswa</h1>
        </div>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <!-- Tombol Tambah & Form Pencarian -->
    <div class="action-bar">
        <a href="tambah.php" class="btn-tambah">+ Tambah Data Mahasiswa</a>

        <form action="" method="POST" class="search-form">
            <input type="text" name="keyword" autofocus placeholder="Masukkan keyword pencarian..." autocomplete="off" id="keyword">
            <button type="submit" name="cari" id="tombol-Cari">Cari!</button>
            <img src="img/loading.gif" class="loading" id="loading-gif" alt="Loading...">
        </form>
    </div>

    <!-- Container Tabel Data -->
    <div id="container" class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Aksi</th>
                    <th>Gambar</th>
                    <th>NRP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jurusan</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php foreach ($mahasiswa as $row) : ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td class="action-cell">
                        <a href="ubah.php?id=<?= $row["id"]; ?>" class="btn-action btn-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Ubah
                        </a>
                        <a href="hapus.php?id=<?= $row["id"]; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </a>
                    </td>
                    <td>
                        <img src="img/<?= $row["gambar"]; ?>" class="img-mhs" alt="Foto">
                    </td>
                    <td><?= $row["nrp"]; ?></td>
                    <td><?= $row["nama"]; ?></td>
                    <td><?= $row["email"]; ?></td>
                    <td><?= $row["jurusan"]; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="js/jquery-4.0.0.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>