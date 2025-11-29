-- Insert user admin untuk login ke sistem UMKM
-- Username: admin
-- Password: admin (akan di-hash secara otomatis)

USE umkm_db;

-- Hapus admin yang sudah ada (untuk refresh data)
DELETE FROM users WHERE username = 'admin';

-- Insert user admin baru dengan password hash
INSERT INTO users (
    username,
    password,
    nama_toko,
    no_wa,
    created_at,
    updated_at
) VALUES (
    'admin',
    '$2y$10$YF/z3pDQY3YgXJ7PQKZzHuYJQdKwKvWqLQlHzjQeNzXzMlZmM2Z6O',
    'Toko Admin',
    '08123456789',
    NOW(),
    NOW()
);

-- Verifikasi insert berhasil
SELECT id, username, nama_toko, no_wa, created_at FROM users WHERE username = 'admin';

COMMIT;