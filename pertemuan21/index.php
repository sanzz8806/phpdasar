<?php
session_start();

if( !isset($_SESSION["login"]) ){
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
    
    <!-- Title Halaman Bergerak di Tab Browser -->
    <title> *** Laporan Data Mahasiswa *** </title>
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- File CSS Utama -->
    <link rel="stylesheet" href="style.css">

    <!-- Script Running Title di Tab Browser -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setInterval(function() {
                var titleText = document.title;
                document.title = titleText.substring(1) + titleText.charAt(0);
            }, 300);
        });
    </script>
</head>
<body>

<div class="main-wrapper">

    <!-- Header Atas -->
    <div class="header">
        <div class="header-title">
            <i class="fa-solid fa-graduation-cap"></i> 
            <div class="running-text-container">
                <h1 class="running-text">Laporan Data Mahasiswa</h1>
            </div>
        </div>

        <div class="action-buttons">
            <a href="logout.php" class="btn btn-logout-style tombol-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
            <a href="cetak.php" target="_blank" class="btn btn-cetak-style">
                <i class="fa-solid fa-print"></i> Cetak
            </a>
       </div>
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
        <a href="tambah.php" class="btn-tambah">+ Tambah Data Mahasiswa</a>

        <form action="" method="POST" class="search-form">
            <div class="search-input-wrapper">
                <input type="text" name="keyword" autofocus placeholder="Cari data..." autocomplete="off" id="keyword">
            </div>
            <button type="submit" name="cari" id="tombol-cari">Cari</button>
        </form>
    </div>

    <!-- Tabel Modern -->
    <div id="container" class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th class="action-cell" style="width: 150px;">Aksi</th>
                    <th style="width: 80px;">Gambar</th>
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
                    <td><strong><?= $i++; ?>.</strong></td>
                    <td class="action-cell">
                        <a href="ubah.php?id=<?= $row["id"]; ?>" class="btn-action btn-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Ubah
                        </a>
                        <a href="hapus.php?id=<?= $row["id"]; ?>" class="btn-action btn-delete btn-hapus-sweet">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </a>
                    </td>
                    <td>
                        <img src="img/<?= $row["gambar"]; ?>" class="img-mhs" alt="Foto">
                    </td>
                    <td><code><?= htmlspecialchars($row["nrp"]); ?></code></td>
                    <td><strong><?= htmlspecialchars($row["nama"]); ?></strong></td>
                    <td><?= htmlspecialchars($row["email"]); ?></td>
                    <td>
                        <span class="badge-jurusan"><?= htmlspecialchars($row["jurusan"]); ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Memanggil jQuery & Script JS Utama -->
<script src="js/jquery-4.0.0.min.js"></script>
<script src="js/script.js"></script>

<!-- Script SweetAlert2 untuk Logout & Hapus -->
<script>
    $(document).ready(function() {
        
        // 1. Modal Konfirmasi Logout
        $(document).on('click', '.tombol-logout', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');

            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: 'Sesi Anda saat ini akan diakhiri.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#334155',
                confirmButtonText: '<i class="fa-solid fa-right-from-bracket"></i> Ya, Keluar!',
                cancelButtonText: 'Batal',
                background: '#0f172a',
                color: '#f8fafc',
                customClass: {
                    popup: 'swal-dark-border'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });

        // 2. Modal Konfirmasi Hapus Data (Menggunakan Event Delegation agar mendukung Live Search AJAX)
        $(document).on('click', '.btn-hapus-sweet', function(e) {
            e.preventDefault(); 
            const href = $(this).attr('href');

            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data mahasiswa ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#334155',  
                confirmButtonText: '<i class="fa-solid fa-trash-can"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#0f172a',         
                color: '#f8fafc',              
                customClass: {
                    popup: 'swal-dark-border'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });

    });
</script>

</body>
</html>