-- Jalankan sekali setelah menyiapkan tabel orders.
-- Pesanan lama tetap memiliki data kontak kosong.
ALTER TABLE orders
  ADD COLUMN phone VARCHAR(20) NULL,
  ADD COLUMN address TEXT NULL;
