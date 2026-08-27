<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1</title>

    <style>
        .warna-baris {
            background-color: lightblue;
        }

        td {
            border: 1px solid black;
            padding: 10px;
        }

        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body>

<table>
<?php for($i = 1; $i <= 5; $i++) : ?>

    <?php if($i % 2 == 1) : ?>
        <tr class="warna-baris">
    <?php else : ?>
        <tr>
    <?php endif; ?>

    <?php for($j = 1; $j <= 5; $j++) : ?>
        <td><?= "$i, $j"; ?></td>
    <?php endfor; ?>

        </tr>

<?php endfor; ?>
</table>

</body>
</html>