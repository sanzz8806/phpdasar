<?php


$mahasiswa = [
["nama"=>"Ihsanbahari",
"NRP"=>"077827",
"Email"=>"san@gmail.com",
"jurusan"=>"pplg",
"gambar"=>"ihsan.png",
],

["nama"=>"jidong",
"NRP"=>"077826",
"Email"=>"jid@gmail.com",
"jurusan"=>"otomotif",
"gambar"=>"ihsan.png",
],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET</title>
</head>
<body> 
     <h1> Daftar Mahasiswa</h1>
     <ul>
    <?php foreach( $mahasiswa as $mhs ) : ?>
    <li>

<a href="latihan2.php?nama=<?= $mhs["nama"]; ?>&NRP=<?= $mhs["NRP"]; ?>&Email=<?= $mhs["Email"]; ?>&jurusan=<?= $mhs["jurusan"]; ?>&gambar=<?= $mhs["gambar"]; ?>">
    <?= $mhs["nama"]; ?>
</a>
    </li>
    <?php endforeach; ?>
</ul>
    </body>
    </html>



    
    

