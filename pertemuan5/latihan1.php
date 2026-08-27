<?php
// array
// variabel yang dapat memiliki banyak nilai
// elemen pada array boleh memiliki type data yang berbeda
// pasangan antara key dan value
// key adalah index,yanng dimulai dari nol

// membuat array 
// cara lama
$hari = array("senin","selsa","rabu",);
// cara baru
$bulan= ["january","februari","maret"];
$arr1 = [123,"tulisan",false];

// menampilkan array
// var_dump() / print_r()
echo"<pre>";
var_dump($hari);
echo "</pre>";
echo"<pre>";
print_r($bulan);
echo "</pre>";

// menampilkan 1 elemen pada array
echo $arr1[0];
echo "<br>";
echo $bulan[0];
echo"<br>";
echo $bulan[1];
echo"<br>";
echo $bulan[2];


// menambahkan elemen baru pada array
echo"<pre>";
var_dump($hari);
echo"</pre>";
echo"<pre>";
$hari[]="kamis";
echo"</pre>";
echo"<pre>";
$hari[]="jum'at";
echo"<pre>";
echo "<br>";
var_dump($hari);
?>