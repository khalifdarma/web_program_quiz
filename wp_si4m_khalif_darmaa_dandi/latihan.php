<?php
$nama = 'Universitas Royal';
$nilai = 90;

echo "Selamat Datang ".$nama;
echo "<br>Nama Kampus : ".$nama;
echo "<br>Nilai Kampus : ".$nilai;

$uas = 95;
$uts = 70;
$nilaiAkhir = ($uas+$uts)/2;
echo "<br>Nilai Anda : ".$nilaiAkhir;

if($nilaiAkhir >= 80){
    echo " Nilai A";
} else if ($nilaiAkhir >= 65){
    echo " Nilai B";
} else {
    echo " Nilai C";
}

for($i=1; $i<=10; $i++){
    echo "<br>".$nama;
}
?>
