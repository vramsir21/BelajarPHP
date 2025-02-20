<?php
/* bagaimana cara membuat file memakai php? */

// $nama_file = 'siswa.txt';

// w, r, a
// $buat_file = fopen($nama_file, 'w');

// print_r($buat_file);

// masukkan nama userke file tersebut

// $nama = array(
//     'nama' => 'aidil',
//     'alamat' => 'depok'
// );
// $data_json = json_encode($nama);
// fwrite($buat_file, $data_json);

// $nama_file = 'data.txt';
// $akses_file = fopen($nama_file, 'r');
// $ambil_data = fget($akses_file);
// $data_array = json_decode($ambil_data, true);
// print_r($data_array);

$data_array = array();


// $nama_file = 'database.txt';
// $akses_file = fopen($nama_file, 'w');

// $data_serial = serialize($data_array);
// fwrite($akses_file, $data_serial);

// $data_baru = 'habib';
// $akses_file_tambah = fopen($nama_file, 'r');
// $ambil_data = fgets($akses_file_tambah);
// $data_to_array = unserialize($ambil_data);
// $data_to_array[] = $data_baru;

// $data_serial_baru = serialize($data_array);
// fwrite($akses_file, $data_serial_baru);

function ambil_data(){
    $akses_file_tambah = fopen($nama_file, 'r');
    $ambil_data = fgets($akses_file_tambah);
    $data_to_array = unserialize($ambil_data);
    return $data_to_array;
}

function tambah_data($nama){
    $nama_file = 'database.txt';
    $akses_file_tambah = fopen($nama_file, 'r');
    $ambil_data = fgets($akses_file_tambah);
    $data_to_array = unserialize($ambil_data);
    $data_to_array[] = $data_baru;
    
    $data_serial_baru = serialize($data_array);
    fwrite($akses_file, $data_serial_baru);
}


print_r($data_to_array);


?>