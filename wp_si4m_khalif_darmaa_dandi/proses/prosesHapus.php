<?php
include "../connect.php";
$id = $_GET['id'];

if(isset($id)){
    $sql = "DELETE FROM tb_user WHERE id='$id'";
    $result = $getConnect->query($sql);

    if($result){
        echo "<script>
             alert('Data berhasil dihapus!');
             window.location='../userpage.php';
        </script>";
     } else{
 echo "<script>
             alert('Data gagal dihapus!. Silahkan dicoba lagi');
             window.location='../userpage.php';
        </script>";
}

} else{
 echo "<script>
             alert('Data gagal dihapus, pastikan tombol hapus ditekan!');
             window.location='../userpage.php';
        </script>";
}

?>