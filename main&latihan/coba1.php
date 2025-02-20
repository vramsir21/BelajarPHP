<?php

// markigame manipulasi data array :)
$data = array();

// tambah data
$data[] = 'salman';
$data[] = 'habib';
$data[] = 'rifai';
$data[] = 'kevin';
$data[] = 'ali';
$data[] = 'firman';
$data[] = 'rafif';
$data[] = 'abdul';
$data[] = 'aidil';
$data[] = 'dika';

/* peraturan
- Tidak boleh edit $data secara manual
*/

// 1. Tambah data nama 'budi' di akhir data
$data[] = 'budi';

// 2. Tambah data nama 'rudi' pada urutan ke 3
array_splice($data, 2, 0, 'rudi');

// 3. Ubah data 'firman' menjadi 'ronaldo'
$key = array_search('firman', $data);
if ($key !== false) {
    $data[$key] = 'ronaldo';
}

// 4. Ubah data 'rafif' menjadi 'messi'
$key = array_search('rafif', $data);
if ($key !== false) {
    $data[$key] = 'messi';
}

// 5. Hapus data 'abdul' dan tambah data 'mbappe' pada urutan ke 6
$key = array_search('abdul', $data);
if ($key !== false) {
    unset($data[$key]);
}
array_splice($data, 5, 0, 'mbappe');

// 6. Urutkan data dari A ke Z
sort($data);

// 7. Urutkan data dari Z ke A
rsort($data);

// 8. Pindahkan data 'kevin' jadi data yang pertama
$key = array_search('kevin', $data);
if ($key !== false) {
    $kevin = $data[$key];
    unset($data[$key]);
    array_unshift($data, $kevin);
}

// 9. Pindahkan data 'dika' jadi data terakhir
$key = array_search('dika', $data);
if ($key !== false) {
    $dika = $data[$key];
    unset($data[$key]);
    array_push($data, $dika);
}

// 10. Tambahkan 'FC' pada tiap-tiap nama
$data = array_map(function($item) {
    return $item . ' FC';
}, $data);

// 11. Buat array associative dengan 2 grup
$data = array(
    "group_1" => array_slice($data, 0, 5),
    "group_2" => array_slice($data, 5)
);

// 12. Urutkan group pertama ascending dan group ke dua descending
sort($data["group_1"]);
rsort($data["group_2"]);

// 13. Pindahkan messi FC ke group 2 dan habib FC ke group 1
$key_messi = array_search('messi FC', $data["group_1"]);
$key_habib = array_search('habib FC', $data["group_2"]);

if ($key_messi !== false && $key_habib !== false) {
    $messi = $data["group_1"][$key_messi];
    $habib = $data["group_2"][$key_habib];
    
    // Tukar posisi messi FC dengan habib FC
    $data["group_1"][$key_messi] = $habib;
    $data["group_2"][$key_habib] = $messi;
}

// 14. Tambah 'david FC' ke group 2 dan pindahkan 'dika FC' ke group 1 tanpa mereplace $data

array_push($data["group_2"], 'david FC');
$key_dika = array_search('dika FC', $data["group_2"]);
if ($key_dika !== false) {
    $dika = $data["group_2"][$key_dika];
    unset($data["group_2"][$key_dika]); 
    array_push($data["group_1"], $dika); 
}

// hasilnya 
echo '<pre>';
print_r($data);
echo '</pre>';

?>
