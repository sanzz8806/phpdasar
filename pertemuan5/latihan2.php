<?php
// pengulangan pada array
// for / foreach
$angka=[3,2,15,20,11,77,89,8];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan2</title>
    <style>
        .kotak{
            
        width: 50px;
        height:50px;
        background-color: salmon;
        text-align: center;
      
         margin: 20px;
        float:left;
        display:flex;
        justify-content:center;
        align-items:center;
}
    </style>
</head>
<body>
    <?php for($i = 0; $i < count($angka); $i++ ) { ?>
        <div class="kotak"> <?php echo $angka [$i]; ?></div>
        <?php } ?>

        <div class="clear"></div>

        <?php foreach($angka as $a) { ?>
        <div class="kotak"> <?php echo $a; ?> </div>    
    
   <?php } ?>

   <div class="clear"></div>

<?php foreach($angka as $a) : ?>
    <div class="kotak"> <?= $a; ?> </div>
    <?php endforeach; ?>










