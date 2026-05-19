<?php
$kampus = "Universitas Royal";
$prodi = "Sistem Informasi";
$tanggal = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Latihan Parkpami </title>
</head>
<body>
    <h2>Belajar Web Programming</h2>
    <h3>Di <?= $kampus ?></h3>
    <hr>
    <p>
    Saya belajar sebagai mahasiswa program studi <strong><?= $prodi ?></strong>
    di kampus <?= $kampus ?> pada tanggal <?= $tanggal ?>.
    </p>
    <p>
        <strong> Latihan Saya Hari Ini : <br></strong>
        <hr>
    <?php include "index.php"; ?>
    </p>
</body>
</html>