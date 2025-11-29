<?php
session_start();
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah ada ID produk
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID produk tidak valid!";
    header("Location: admin.php");
    exit();
}

$produk_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Proses hapus produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pertama, ambil data produk untuk mendapatkan path gambar
    $query = "SELECT gambar FROM products WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ii", $produk_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) == 1) {
        $produk = mysqli_fetch_assoc($result);
        $gambar_path = $produk['gambar'];

        // Hapus produk dari database
        $delete_query = "DELETE FROM products WHERE id = ? AND user_id = ?";
        $delete_stmt = mysqli_prepare($koneksi, $delete_query);
        mysqli_stmt_bind_param($delete_stmt, "ii", $produk_id, $user_id);

        if (mysqli_stmt_execute($delete_stmt)) {
            // Hapus file gambar jika ada
            if (!empty($gambar_path) && file_exists($gambar_path)) {
                unlink($gambar_path);
            }

            $_SESSION['success'] = "Produk berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus produk: " . mysqli_error($koneksi);
        }
    } else {
        $_SESSION['error'] = "Produk tidak ditemukan atau Anda tidak memiliki hak untuk menghapusnya!";
    }

    header("Location: admin.php");
    exit();
} else {
    // Ambil data produk untuk konfirmasi
    $query = "SELECT * FROM products WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ii", $produk_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) == 1) {
        $produk = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['error'] = "Produk tidak ditemukan atau Anda tidak memiliki hak untuk menghapusnya!";
        header("Location: admin.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Produk - Konfirmasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .confirmation-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
        }

        .confirmation-header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .confirmation-header .icon {
            font-size: 4em;
            margin-bottom: 15px;
        }

        .confirmation-header h1 {
            font-size: 1.8em;
            margin-bottom: 10px;
        }

        .confirmation-header p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .confirmation-body {
            padding: 40px;
        }

        .product-preview {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e1e1e1;
        }

        .product-preview h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3em;
        }

        .product-details {
            display: grid;
            gap: 15px;
        }

        .product-detail {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .product-detail .label {
            font-weight: 600;
            color: #555;
            min-width: 80px;
        }

        .product-detail .value {
            color: #333;
            flex: 1;
        }

        .product-image-preview {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 15px;
        }

        .warning-message {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warning-message .icon {
            font-size: 1.5em;
            color: #f39c12;
        }

        .warning-message .text {
            color: #856404;
            font-size: 0.95em;
        }

        .form-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 15px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .price {
            color: #e74c3c;
            font-weight: 700;
            font-size: 1.2em;
        }

        .empty-image {
            background: #f0f0f0;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            color: #999;
            font-size: 0.9em;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .confirmation-body {
                padding: 25px;
            }

            .form-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .product-detail {
                flex-direction: column;
                gap: 5px;
            }

            .product-detail .label {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="confirmation-header">
            <div class="icon">⚠️</div>
            <h1>Konfirmasi Hapus</h1>
            <p>Apakah Anda yakin ingin menghapus produk ini?</p>
        </div>

        <div class="confirmation-body">
            <div class="warning-message">
                <div class="icon">⚠️</div>
                <div class="text">
                    <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan. Produk yang telah dihapus akan hilang secara permanen.
                </div>
            </div>

            <div class="product-preview">
                <h3>📦 Detail Produk yang Akan Dihapus</h3>
                <div class="product-details">
                    <div class="product-detail">
                        <span class="label">Nama:</span>
                        <span class="value"><?php echo htmlspecialchars($produk['nama_produk']); ?></span>
                    </div>
                    <div class="product-detail">
                        <span class="label">Harga:</span>
                        <span class="value price">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></span>
                    </div>
                    <?php if (!empty($produk['deskripsi'])): ?>
                    <div class="product-detail">
                        <span class="label">Deskripsi:</span>
                        <span class="value"><?php echo nl2br(htmlspecialchars($produk['deskripsi'])); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="product-detail">
                        <span class="label">Ditambahkan:</span>
                        <span class="value"><?php echo date('d M Y, H:i', strtotime($produk['created_at'])); ?></span>
                    </div>
                </div>

                <?php if (!empty($produk['gambar']) && file_exists($produk['gambar'])): ?>
                    <img src="<?php echo $produk['gambar']; ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" class="product-image-preview">
                <?php else: ?>
                    <div class="empty-image">
                        📷 Tidak Ada Gambar
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST" action="">
                <div class="form-buttons">
                    <button type="submit" class="btn btn-danger">
                        🗑️ Ya, Hapus Permanen
                    </button>
                    <a href="admin.php" class="btn btn-secondary">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tambahkan konfirmasi tambahan saat tombol hapus diklik
        document.querySelector('form').addEventListener('submit', function(e) {
            const confirmed = confirm('Yakin ingin menghapus produk ini? Tindakan tidak dapat dibatalkan!');
            if (!confirmed) {
                e.preventDefault();
            }
        });

        // Tambahkan animasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.confirmation-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';

            setTimeout(function() {
                container.style.transition = 'all 0.3s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>