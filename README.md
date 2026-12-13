# Belajar PHP

Kumpulan latihan **PHP** dasar, dikelompokkan per topik. Setiap folder berisi contoh mandiri yang bisa dijalankan dengan PHP built-in server.

## Isi Repo

| Folder | Topik |
|---|---|
| `cookie/` | Membuat, membaca, dan menghapus cookie |
| `session/` | Login sederhana berbasis session dan proteksi halaman |
| `database-file/` | Operasi database dengan file (SQLite / file datar) |
| `main&latihan/` | Latihan umum: variabel, loop, form, dan validasi |
| `aplikasi_cek_khodam/` | Aplikasi iseng "Cek Khodam" sebagai latihan menggabungkan form, logika acak, dan tampilan |

## Cara Menjalankan

Prasyarat: **PHP 7.4+** terpasang.

```bash
git clone https://github.com/vramsir21/BelajarPHP.git
cd BelajarPHP

# jalankan server lokal dari root repo
php -S localhost:8000
```

Lalu buka `http://localhost:8000/` dan pilih folder latihan.

Untuk folder `database-file/`, pastikan folder tersebut dapat ditulisi (write permission) agar file database bisa dibuat.

## Yang Dipelajari

- Sintaks dasar PHP: variabel, tipe data, operator
- Kontrol alur: `if`, `switch`, `for`, `foreach`
- Fungsi dan include file
- Menangani form (`$_POST`, `$_GET`) serta validasi input
- Cookie dan session untuk menyimpan state
- Interaksi dengan database

## Catatan

Arsip pembelajaran — kode ditulis untuk latihan, bukan untuk produksi. Tidak ada framework; semuanya PHP murni agar konsep dasar terlihat jelas.
