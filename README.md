# bootcamp-11

## CRUD produk sesi 8

1. Siapkan database MySQL dengan tabel `products` dan `category` seperti pada
   `sesi-6/ecommerce.sql`. Berkas SQL tersebut juga berisi contoh UPDATE dan
   DELETE di bagian akhir; periksa sebelum mengimpornya.
2. Salin `sesi-8/.env.example` menjadi `sesi-8/.env` dan sesuaikan konfigurasi
   database. PHP memerlukan ekstensi PDO MySQL.
3. Jalankan `php -S localhost:8000` dari root proyek dan buka
   `http://localhost:8000/sesi-8/product-page/index.php`.

Untuk transaksi, jalankan `sesi-8/transaction-migration.sql` sekali pada database
yang telah memiliki seluruh tabel dari `sesi-6/ecommerce.sql`. Akun lama tanpa
password tidak dapat digunakan untuk login; gunakan akun baru.
Jalankan juga `sesi-8/order-contact-migration.sql` sekali untuk menambahkan
nomor telepon dan alamat pengiriman ke pesanan. Data ini tidak diisi pada
pesanan lama.
Untuk pengelolaan pesanan, jalankan `sesi-8/order-admin-migration.sql` sekali.
Setelah pengguna tepercaya mendaftar, administrator database dapat menetapkan
akun tersebut sebagai admin dengan
`UPDATE users SET is_admin = 1 WHERE id = <ID_PENGGUNA>;`. Ganti placeholder
dengan ID pengguna yang benar; jangan memberikan hak ini kepada akun yang
belum dipercaya.

Halaman katalog tersedia di `http://localhost:8000/sesi-8/index.php`. Pilih
produk, lalu beli langsung atau tambahkan ke keranjang. Setelah login atau
registrasi, lanjutkan ke checkout untuk menyimpan pesanan dan melihat invoice.
Keranjang disimpan dalam sesi browser. Checkout mengurangi stok dan membuat
pesanan berstatus `pending`; pembayaran belum terintegrasi.
Nomor telepon dan alamat pengiriman wajib diisi saat checkout dan disimpan
untuk setiap pesanan.
Logout menghapus keranjang dari sesi.

Menu Pesanan menampilkan pesanan milik pembeli; pembeli dapat membatalkan
pesanan `pending`. Admin dapat melihat semua pesanan, membatalkan pesanan
`pending`, mengubah status secara berurutan dari `pending` ke `paid`,
`shipped`, lalu `delivered`, dan menghapus pesanan. Stok dikembalikan saat
pembatalan atau saat penghapusan pesanan yang belum dibatalkan, termasuk
pesanan yang sudah dikirim atau selesai. Penghapusan bersifat permanen.

Uji integrasi dapat dijalankan dengan `php sesi-8/tests/transaction.php`.
Pengguna database memerlukan izin membuat dan menghapus database sementara;
pengujian tidak menggunakan data toko yang ada.

Gambar dapat diunggah dalam format JPG, PNG, GIF, atau WebP dengan ukuran
maksimal 2 MB. Pastikan ekstensi PHP `fileinfo` aktif, PHP mengizinkan
unggahan, dan direktori
`sesi-8/uploads/products` dapat ditulis oleh server. Saat mengedit, kosongkan
input gambar untuk mempertahankan gambar lama. Produk yang sudah digunakan
dalam pesanan tidak dapat dihapus.

