<?php
session_start();

if (isset($_sesion["login"])){
    header("location: login.php");
    exit;
}
require 'functions.php';

// 1. Cek apakah parameter 'id' ada di URL
if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

// 2. Ambil id dari URL
$id = $_GET["id"];

// 3. Eksekusi fungsi hapus
if (hapus($id) > 0) {
    echo "
    <script>
        alert('data berhasil dihapus!');
        document.location.href = 'index.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('data gagal dihapus!');
        document.location.href = 'index.php';
    </script>
    ";
}
?>