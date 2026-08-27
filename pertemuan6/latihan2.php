<?php
// $mahasiswa= [
// ["ihsan Bahari","0022767","san@gmail.com","pplg"],
// ["ihsan Bahari","0022767","san@gmail.com","pplg"]




// ];

// array associative
// devisi sama sepearrti array numerik,kecuali
// key-nya adalah string yang kita buat sendiri 
$mahasiswa = [
[
    

"nama"=>"Ihsanbahari",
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
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <?php foreach( $mahasiswa as $mhs ): ?>
    <ul>
         <li>
        <img src="img/<?= $mhs["gambar"]; ?>" width="100" alt="">
    </li>


    <li>Nama:<?= $mhs["nama"] ?></li>
    <li> NRP:<?= $mhs["NRP"] ?></li>
    <li>Email:<?= $mhs["Email"] ?></li>
    <li>Jurusan:<?= $mhs["jurusan"] ?></li>

   
    
</ul>
<?php endforeach;?>
    
</body>
</html>