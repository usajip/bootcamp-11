# bootcamp-11

## CRUD produk sesi 8

1. Siapkan database MySQL dengan tabel `products` dan `category` seperti pada
   `sesi-6/ecommerce.sql`. Berkas SQL tersebut juga berisi contoh UPDATE dan
   DELETE di bagian akhir; periksa sebelum mengimpornya.
2. Salin `sesi-8/.env.example` menjadi `sesi-8/.env` dan sesuaikan konfigurasi
   database. PHP memerlukan ekstensi PDO MySQL.
3. Jalankan `php -S localhost:8000` dari root proyek dan buka
   `http://localhost:8000/sesi-8/product-page/index.php`.

Halaman katalog tersedia di `http://localhost:8000/sesi-8/index.php`.
Keranjang dan checkout pada katalog hanya simulasi di browser; pesanan tidak
disimpan ke database.

Gambar dapat diunggah dalam format JPG, PNG, GIF, atau WebP dengan ukuran
maksimal 2 MB. Pastikan ekstensi PHP `fileinfo` aktif, PHP mengizinkan
unggahan, dan direktori
`sesi-8/uploads/products` dapat ditulis oleh server. Saat mengedit, kosongkan
input gambar untuk mempertahankan gambar lama. Produk yang sudah digunakan
dalam pesanan tidak dapat dihapus.

