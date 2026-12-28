-- Jalankan sekali setelah mengimpor sesi-6/ecommerce.sql.
-- Akun lama tanpa password tidak dapat masuk sampai memiliki password yang dibuat secara aman.
ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;
