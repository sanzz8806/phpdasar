<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
</head>
<body>
<ul>
    <li><img src="img/<?= $_GET["gambar"]; ?>" width="100"></li>
    <li><?= $_GET["nama"]; ?></li>
    <li><?= $_GET["NRP"]; ?></li>
    <li><?= $_GET["Email"]; ?></li>
    <li><?= $_GET["jurusan"]; ?></li>
</ul>
    <a href="latihan1.php">Kembali ke Daftar mahasiswa</a>
</body>
</html>
