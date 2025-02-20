<?php
/* Variabel*/

$nama_saya = "Abdul"; // string
$tinggi_badan = 1.5; // float
$sarapan = TRUE; // boolean
$umur = 255; //interger

// echo $nama_saya;
// echo $tinggi_badan;
// echo $sarapan;
// echo $umur;

// echo 'Nama Saya adalah '$nama_saya',umur saya '$umur',serta tinggi badan saya adalah '$tinggi_badan' ';
// echo 'Nama saya adalah ' . $nama_saya . ', ' . 'Umur saya ' . $umur . ', ' . ' Dan tinggi badan saya ' . $tinggi_badan . ' ';
// $result='Nama saya %s, Tinggi badan %s, umur %u';
// echo sprintf($result, $nama_saya, $tinggi_badan, $umur);

/* Operator */

$bilangan_1 = 10;
$bilangan_2 = 5;
// $bilangan_2 = 2;

// echo $bilangan_1 + $bilangan_2; // pertambahan
// echo $bilangan_1 - $bilangan_2; // pengurangan
// echo $bilangan_1 * $bilangan_2; // perkalian
// echo $bilangan_1 / $bilangan_2; // pembagian
// echo $bilangan_1 % $bilangan_2; //modulus atau sisa hasil bagi

$bilangan_1 += 7;

// echo $bilangan_1;

if($bilangan_1 = $bilangan_2){
    echo 'Bilangan nya sama';
} else{
    echo 'Bilangan nya berbeda';
}
if($bilangan_1 == $bilangan_2){
    echo 'Bilangan nya sama';
} else{
    echo 'Bilangan nya berbeda';
}
if($bilangan_1 > $bilangan_2){
    echo 'Benar';
} else{
    echo 'Salah';
}
if($bilangan_1 >= $bilangan_2){
    echo 'Benar';
} else{
    echo 'Salah';
}
if($bilangan_1 < $bilangan_2){
    echo 'Benar';
} else{
    echo 'Salah';
}
if($bilangan_1 <= $bilangan_2){
    echo 'Benar';
} else{
    echo 'Salah';
}
if($bilangan_1 != $bilangan_2){
    echo 'Benar';
} else{
    echo 'Salah';
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    </head>