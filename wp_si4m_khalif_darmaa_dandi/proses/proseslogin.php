<?php
session_start();
include "../connect.php";

//Baca dan Ambil data dari formulir login
$username=$_POST['username'];
$password=$_POST['password'];
$pass_encrpyt = md5($password); //enkrpsi password kr md5

//logika cek login
$query = "SELECT * FROM tb_user WHERE username='$username'
                   AND password='$pass_encrpyt'";
$result = mysqli_query($getConnect,$query);

if(mysqli_num_rows($result) > 0){
    //login berhasil
    $data = mysqli_fetch_assoc($result);
    $_SESSION['status'] = true;
    $_SESSION['nama'] = $data ['nama'];
    $_SESSION['alamat'] = $data ['alamat'];
    header('location:../userpage.php');
} else {
    //login gagal
    header('location:../index.php');
}
?>