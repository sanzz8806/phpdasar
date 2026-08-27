<?php

if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1') {
    // Koneksi untuk Localhost / XAMPP
    $conn = mysqli_connect("localhost", "root", "", "phpdasar");
} else {
    // Koneksi untuk Server InfinityFree
    $conn = mysqli_connect("sql203.infinityfree.com", "if0_42736588", "N3mlhLXa7m", "if0_42736588_phpdasar");
}
function query($query)
{
    global $conn;

    $result = mysqli_query($conn, $query);

    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function tambah($data)
{
    global $conn;

    $nama = htmlspecialchars($data["nama"]);
    $nrp = htmlspecialchars($data["nrp"]);
    $email = htmlspecialchars($data["email"]);
    $jurusan = htmlspecialchars($data["jurusan"]);

    // Upload gambar
    $gambar = upload();
    if (!$gambar) {
        return false;
    }

    $query = "INSERT INTO mahasiswa
              VALUES
              (NULL, '$nama', '$nrp', '$email', '$jurusan', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function upload()
{
    $namafile = $_FILES['gambar']['name'];
    $ukuranfile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpname = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        echo "<script>
            alert('Pilih gambar terlebih dahulu!');
        </script>";
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namafile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
            alert('Yang anda upload bukan gambar!');
        </script>";
        return false;
    }

    if ($ukuranfile > 1000000) {
        echo "<script>
            alert('Ukuran gambar terlalu besar!');
        </script>";
        return false;
    }

    // Pindahkan file ke folder img/
    move_uploaded_file($tmpname, 'img/' . $namafile);

    return $namafile;
}

function hapus($id)
{
    global $conn;

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id = $id");

    return mysqli_affected_rows($conn);
}

function ubah($data)
{
    global $conn;

    if (!isset($data["id"])) {
        return false;
    }

    $id = (int)$data["id"];
    $nama = htmlspecialchars($data["nama"]);
    $nrp = htmlspecialchars($data["nrp"]);
    $email = htmlspecialchars($data["email"]);
    $jurusan = htmlspecialchars($data["jurusan"]);
    $gambar = htmlspecialchars($data["gambar"]);

    $query = "UPDATE mahasiswa SET
                nama = '$nama',
                nrp = '$nrp',
                email = '$email',
                jurusan = '$jurusan',
                gambar = '$gambar'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function cari($keyword)
{
    $query = "SELECT * FROM mahasiswa
              WHERE
              nama LIKE '%$keyword%' OR
              nrp LIKE '%$keyword%' OR
              email LIKE '%$keyword%' OR
              jurusan LIKE '%$keyword%'";

    return query($query);
}

function registrasi($data)
{
    global $conn;

    // Ambil input dan bersihkan
    $username = strtolower(stripcslashes($data["username"]));
    $email = mysqli_real_escape_string($conn, $data["email"]);
    $no_hp = mysqli_real_escape_string($conn, $data["no_hp"]);
    $jenis_kelamin = mysqli_real_escape_string($conn, $data["jenis_kelamin"]);
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $password2 = mysqli_real_escape_string($conn, $data["password2"]);

    // 1. Cek apakah username sudah ada / terdaftar
    $result = mysqli_query($conn, "SELECT username FROM pengguna WHERE username = '$username'");

    if (mysqli_fetch_assoc($result)) {
        echo "<script>
                alert('Username sudah terdaftar!');
              </script>";
        return false;
    }

    // 2. Cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>
                alert('Konfirmasi password tidak sesuai!');
              </script>";
        return false;
    }

    // 3. Enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // 4. Tambahkan user baru ke database
    $query = "INSERT INTO pengguna (username, email, no_hp, jenis_kelamin, password) 
              VALUES ('$username', '$email', '$no_hp', '$jenis_kelamin', '$password')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
?>