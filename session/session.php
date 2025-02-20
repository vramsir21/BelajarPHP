<?php 

// setcookie('nama', 'habib', time() + 3600);
// print_r($_COOKIE);

// echo '<br>';
session_save_path('C:\xampp\htdocs\KurmaMedia2024\BelajarPHP');

session_start();
$_SESSION['nama'] = 'aidil';
$_SESSION['alamat'] = 'depok';
$_SESSION['umur'] = 20;
$_SESSION['tahun'] = '2024';


session_destroy();

print_r($_SESSION);

?>