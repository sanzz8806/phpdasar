<?php
function salam($nama="datang",$waktu="admin"){
    return"selamat , $nama,$waktu!";
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Latihan Function</title>
    </head>
    <body>
        <h1><?= salam("pagi","isan"); ?> </h1>
    </body>
</html>