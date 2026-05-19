<?php
include "../connect.php";

if(isset($_POST['update'])){
    $id              = $_POST['id'];
    $kode_matakuliah = $_POST['kode_matakuliah'];
    $nama_matakuliah = $_POST['nama_matakuliah'];
    $sks             = $_POST['sks'];
    $semester        = $_POST['semester'];

    $sql  = "UPDATE `26_matakuliah` SET kode_matakuliah=?, nama_matakuliah=?, sks=?, semester=? WHERE id=?";
    $stmt = mysqli_prepare($getConnect, $sql);
    mysqli_stmt_bind_param($stmt, "ssiii", $kode_matakuliah, $nama_matakuliah, $sks, $semester, $id);

    if(mysqli_stmt_execute($stmt)){
        echo "<script>
             alert('Data Matakuliah Berhasil Diupdate!');
             window.location='../matakuliah.php';
        </script>";
    } else {
        echo "Error: " . $getConnect->error;
    }

    mysqli_stmt_close($stmt);
} else {
    echo "<script>
         alert('Gagal Update, tombol update belum ditekan');
         window.location='../matakuliah.php';
    </script>";
}
?>
