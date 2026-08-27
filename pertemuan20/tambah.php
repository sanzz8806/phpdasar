<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <!-- Hubungkan ke file CSS lo -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <!-- Bagian Logo -->
        <div class="logo-container">
    
            <div class="university-name">Book Tal</div>
        </div>

        <!-- Judul Utama -->
        <h1>Tambah data mahasiswa</h1>

        <!-- Form -->
        <form action="" method="post" enctype="multipart/form-data">
            <ul>
                <li>
                    <label for="nama">NAMA :</label>
                    <input type="text" name="nama" id="nama" required>
                </li>
                <li>
                    <label for="nrp">NRP :</label>
                    <input type="text" name="nrp" id="nrp" required>
                </li>
                <li>
                    <label for="email">EMAIL :</label>
                    <input type="text" name="email" id="email" required>
                </li>
                <li>
                    <label for="jurusan">JURUSAN :</label>
                    <input type="text" name="jurusan" id="jurusan" required>
                </li>
                <li>
                    <label for="gambar">GAMBAR :</label>
                    <input type="file" name="gambar" id="gambar">
                </li>
                <li>
                    <button type="submit" name="submit">Tambah Data</button>
                </li>
            </ul>
        </form>
    </div>

</body>
</html>