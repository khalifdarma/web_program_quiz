<?php
include "../connect.php";

if(isset($_POST['simpan'])){
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $kontak = $_POST['kontak'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        $passEncrypt = md5($password);

    //Simpan ke DB
    $stmt = $getConnect->prepare("INSERT INTO tb_user (nama, alamat, kontak, username, password)                            VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss", $nama, $alamat, $kontak, $username, $passEncrypt);

    if($stmt->execute()){
        //jika berhasil
        echo "<script>
             alert('Data Berhasil Disimpan!');
             window.location='../userpage.php';
        </script>";
    } else {
        //jika gagal
        echo "Error: ".$getConnect->error;
    }

    $stmt->close();
}
?>