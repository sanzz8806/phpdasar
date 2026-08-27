<?php
session_start();

if( !isset($_SESSION["login"]) ){
    header("location: login.php");
    exit;
}

require 'functions.php';

// Pagination Configuration
$jumlahdataperhalaman = 3;

// Hitung total seluruh data
$totalData = count(query("SELECT * FROM mahasiswa"));

// Hitung total halaman yang dibutuhkan
$jumlahhalaman = ceil($totalData / $jumlahdataperhalaman);

// Menentukan halaman aktif
$halamanAktif = ( isset($_GET["halaman"]) ) ? (int)$_GET["halaman"] : 1;

// Menentukan awal data untuk SQL LIMIT
$awaldata = ( $jumlahdataperhalaman * $halamanAktif ) - $jumlahdataperhalaman;

// Query data mahasiswa sesuai limit pagination
$mahasiswa = query("SELECT * FROM mahasiswa LIMIT $awaldata, $jumlahdataperhalaman");

// Jika tombol cari ditekan
if( isset($_POST["cari"]) ) {
    $mahasiswa = cari($_POST["keyword"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>
<body>

<a href="logout.php">Logout</a>

<h1>Daftar Mahasiswa</h1>

<a href="tambah.php">Tambah data mahasiswa</a>
<br><br>

<form action="" method="POST">
  <input type="text" name="keyword" size="30" autofocus placeholder="Masukkan keyword pencarian.." autocomplete="off">
  <button type="submit" name="cari">Cari</button>
</form>
<br><br>

<!-- Navigasi Pagination -->

<!-- Tombol PREVIOUS (< / &laquo;) -->
<?php if( $halamanAktif > 1  ) : ?>
    <a href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
<?php endif; ?>

<!-- Angka Halaman (1 2 3 ...) -->
<?php for( $i = 1; $i <= $jumlahhalaman; $i++ ) : ?>
    <?php if( $i == $halamanAktif ) : ?>
        <a href="?halaman=<?= $i; ?>" style="font-weight: bold; color: red;"><?= $i; ?></a>
    <?php else : ?>
        <a href="?halaman=<?= $i; ?>"><?= $i; ?></a>
    <?php endif; ?>
<?php endfor; ?>

<!-- Tombol NEXT (> / &raquo;) -->
<?php if( $halamanAktif < $jumlahhalaman ) : ?>
    <a href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
<?php endif; ?>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>No.</th>
    <th>Aksi</th>
    <th>Gambar</th>
    <th>NRP</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Jurusan</th>
</tr>

<?php $i = $awaldata + 1; ?>
<?php foreach ($mahasiswa as $row) : ?>
<tr>
    <td><?= $i++; ?></td>
    <td>
        <a href="ubah.php?id=<?= $row["id"];?>">Ubah</a> |
        <a href="hapus.php?id=<?= $row["id"]; ?>" onclick="return confirm('Yakin?');">Hapus</a>
    </td>
    <td>
        <img src="img/<?= $row["gambar"]; ?>" width="50">
    </td>
    <td><?= $row["nrp"]; ?></td>
    <td><?= $row["nama"]; ?></td>
    <td><?= $row["email"]; ?></td>
    <td><?= $row["jurusan"]; ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>