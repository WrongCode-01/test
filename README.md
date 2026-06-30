# BSTM Pencatatan Produksi
Testing Interview di BSTM

# requirement
- Postgresql
- PHP 8.5 atau menyesuaikan 
- folder `vendor` sudah ada. jadi tidak perlu composer install
- jika php versi bukan 8.5, hapus folder `vendor` dan lakukan `composer install`

# Cara Instalasi
- unzip / unrar folder berikut 
- sesuaikan credentials db di file `.env`
- buat database kosong dengan perintah `create db bstm_test`
- migrate database `php artisan migrate`
- masukan seeder untuk nama kain dan nama status `php artisan db:seed --class=ReferenceSpkSeeder`

# Summary
Terdapat 2 table utama yaitu `trx_spk` dan `mst_reference`:
- table `trx_spk` untuk menyimpan transaksi
- table `mst_reference` untuk menyimpan nilai yang sering dipakai untuk di tampilkan di client.
- reference yang dipakai untuk sekarang yaitu `SPK_NAMA_KAIN` dan `SPK_STATUS`

urutan status dalam SPK ini:
- MENUNGGU
- PRODUKSI
- SELESAI

jika klik tombol ubah status, maka status akan jalan ke step selanjutnya
