<?php
include "../connect.php";

if(isset($_POST['update'])){
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $kontak = $_POST['kontak'];
        $username = $_POST['username'];

        if(!empty($_POST['password'])){
            //jika password diisi
            $password = $_POST['password'];
            $passEncrypt = md5($password);
 
            $sql = "UPDATE tb_user SET nama=?, alamat=?, kontak=?, username=?, password=? WHERE id=?";
            $stmt = mysqli_prepare($getConnect, $sql);
            mysqli_stmt_bind_param($stmt, "ssssss", $nama, $alamat, $kontak, $username, $passEncrypt, $id);

        } else {
            //jika password tidak diisi
             $sql = "UPDATE tb_user SET nama=?, alamat=?, kontak=?, username=? WHERE id=?";
            $stmt = mysqli_prepare($getConnect, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $kontak, $username, $id);
        }

        $eksekusi = mysqli_stmt_execute($stmt);
        if($eksekusi){
            //jika berhasil
            echo "<script>
             alert('Data Berhasil Disimpan!');
             window.location='../userpage.php';
        </script>";
        } else {
        //jika gagal
        echo "Error: ".$getConnect->error;
    }
    
    mysqli_stmt_close($stmt);
} else {
       echo "<script>
             alert('Gagal Update, tombol update belum ditekan');
             window.location='../userpage.php';
             </script>";
}
?>