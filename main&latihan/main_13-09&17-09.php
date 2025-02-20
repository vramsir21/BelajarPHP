<?php

// hello();
// function hello(){
//     echo "hello world";
// }

// $say_hello = false;

// if($say_hello == true){
//     function run_say_hello(){
//         echo "hello world";
//     }
// }

// run_say_hello();

// function apaaja1(){
//     echo "apaaja1<br>";
// function apaaja2(){
//     echo "apaaja2<br>";
// }
// function apaaja3(){
//     echo "apaaja3";
// }
// }

// apaaja1();
// apaaja2();
// apaaja3();

// apaaja();

// $a=1;
// $b=2;

// if($a == 2){
//     echo "diterima";
// } else {
//     echo "ditolak";
// }

// function perkalian(){
//     echo "perkalian";
// }


function bil_1(){
    global $bil_1;
    $bil_1 = 3;
    // return $bil_1;
}
function bil_2(){
    global $bil_2;
    $bil_2 = 4;
    // return $bil_2;
}

// bil_1();
// bil_2();

// echo $bil_1 + $bil_2;

// $hasil = bil_1() + bil_2();

// echo $hasil;

// print_r($GLOBALS);

// bil_1();
// bil_2();    
// echo $bil_1 + $bil_2;


/* Parameter fungsi */

// function kalkulator($bil_1, $bil_2, $operator){
    // $result = $bil_1 . $operator . $bil_2;
    // return $result;
//     switch($operator){
//         case '+' : 
//             return $bil_1 + $bil_2;
//             break;
//         case '-' : 
//             return $bil_1 - $bil_2;
//             break;
//         case '*' : 
//             return $bil_1 * $bil_2;
//             break;
//         case '/' : 
//             return $bil_1 / $bil_2;
//             break;
//         case '%' : 
//             return $bil_1 % $bil_2;
//             break;
//     }
// }

// $nomor = 5;
// echo kalkulator(1, 2, '+'). "<br>";
// echo kalkulator(1, 2, '-'). "<br>";
// echo kalkulator(1, 2, '*'). "<br>";
// echo kalkulator(1, 2, '/'). "<br>";
// echo kalkulator(1, 2, '%'). "<br>";

/* unlimited parameter fungsi atau parameter variadic*/

// function kalkulator(...$nomor){
//     print_r($nomor);
// }
// kalkulator(1,2,3,);
// echo "<br>";
// kalkulator(1,2,3,4,5);

// function faktorial($number){
//     if($number == 0 || $number == 1){
//         return 1;
//     } else {
//         return $number * faktorial($number - 1);
//     }
// }
// function fucktorial(...$ns){
//     foreach($ns as $n){
//         $result = faktorial($n);
//             echo "$result";
//     }
// }

// fucktorial(1,2,3); echo "<br>";
// fucktorial(2,3,4,1); echo "<br>";
// fucktorial(2,6,7,9,10); echo "<br>";

/* anonymous function */

// function coba(){
//     echo "Hello";
// }
// coba();

// (function(){
//     echo "Hello";
// });

// panggil anonymous
// $lihat_namanama = function($nama){
//     echo "Nama : $nama";
// };

// $lihat_nama('aidil');

/* arrow function */

// $lihat_nama = fn() => "nama";

// echo $lihat_nama("aidil");

// $tambah = fn($a, $b) => $a + $b;

// echo $tambah(5, 3);

/* jika memakai arrow function */
// $data = array(1,2,3);
// $hasil = array();

// foreach($data as $d){
//     $hasil[] = $d * 2;
// }

// print_r($hasil);

/* jika memakai anonymous function */
// $data = array(1,2,3);
// $hasil=array();

// $hasil = array_map(function($value){
//     return $value * 2;
// }, $data);
// print_r($hasil);

/* Closure */

$nama = 'aidil';
$cetak_nama = function()use(&$nama){
    $nama = 'habib';
    return("nama nya adalah $nama");
};

// print_r($cetak_nama());
$cetak_nama();
echo $nama;