<?php
include "../connect.php";

if(isset($_POST['simpan'])){
    $kode_matakuliah = $_POST['kode_matakuliah'];
    $nama_matakuliah = $_POST['nama_matakuliah'];
    $sks             = $_POST['sks'];
    $semester        = $_POST['semester'];

    $stmt = $getConnect->prepare("INSERT INTO `26_matakuliah` (kode_matakuliah, nama_matakuliah, sks, semester) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $kode_matakuliah, $nama_matakuliah, $sks, $semester);

    if($stmt->execute()){
        echo "<script>
             alert('Matakuliah Berhasil Disimpan!');
             window.location='../matakuliah.php';
        </script>";
    } else {
        echo "Error: " . $getConnect->error;
    }

    $stmt->close();
} else {
    echo "<script>
         alert('Gagal! Tombol simpan belum ditekan.');
         window.location='../matakuliah.php';
    </script>";
}
?>
