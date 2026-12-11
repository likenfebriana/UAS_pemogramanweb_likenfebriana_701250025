# Fresh & Clean Laundry

UAS Pemrograman Web 2 - UIN Sulthan Thaha Saifuddin Jambi

Nama : Liken Febriana
NIM  : 701250025
Tema : Sistem Manajemen Laundry

## Deskripsi
Aplikasi web berbasis PHP (OOP) untuk mengelola pesanan laundry: input pesanan,
perhitungan harga otomatis, dan rekap total pendapatan.

## Fitur
- Input pesanan (nama, no. HP, layanan, berat, express)
- Validasi input (nama, no. HP, layanan, berat)
- Perhitungan harga otomatis (harga per layanan, express +50%, diskon 10% untuk 10 kg atau lebih)
- Daftar pesanan dan total pendapatan
- Reset data

## Daftar Harga
| Layanan | Harga per kg |
|---|---|
| Cuci Kering | Rp6.000 |
| Cuci Setrika | Rp8.000 |
| Setrika Saja | Rp5.000 |
| Dry Clean | Rp15.000 |

## Struktur Project
- `classes/Pesanan.php` : class untuk satu pesanan
- `classes/Laundry.php` : class pengelola kumpulan pesanan
- `index.php` : form input, proses, dan tampilan output

## Konsep yang Digunakan
- OOP: class, object, property, method, encapsulation
- Percabangan: `if`, `switch-case`
- Perulangan: `foreach`
- Exception handling: `try-catch`

## Cara Menjalankan
1. Pasang XAMPP dan nyalakan Apache
2. Clone repository ini ke folder `htdocs`
3. Buka `http://localhost/UAS_pemograman_web_liken_febriana_701250025/index.php` di browser

## Teknologi
PHP, Bootstrap 5, Git & GitHub