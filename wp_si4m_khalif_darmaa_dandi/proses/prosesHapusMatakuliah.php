<?php
include "../connect.php";
$id = $_GET['id'];

if(isset($id)){
    $sql    = "DELETE FROM `26_matakuliah` WHERE id='$id'";
    $result = $getConnect->query($sql);

    if($result){
        echo "<script>
             alert('Matakuliah berhasil dihapus!');
             window.location='../matakuliah.php';
        </script>";
    } else {
        echo "<script>
             alert('Gagal menghapus matakuliah! Silahkan coba lagi.');
             window.location='../matakuliah.php';
        </script>";
    }
} else {
    echo "<script>
         alert('Data gagal dihapus, pastikan tombol hapus ditekan!');
         window.location='../matakuliah.php';
    </script>";
}
?>
