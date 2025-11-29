<?php
session_start();
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success_message = '';
$error_message = '';

// Ambil data user
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($user_result);

// Ambil produk user
$products_query = "SELECT * FROM products WHERE user_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($koneksi, $products_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$products_result = mysqli_stmt_get_result($stmt);

// Hitung statistik
$total_products = mysqli_num_rows($products_result);
$total_value_query = "SELECT SUM(harga) as total FROM products WHERE user_id = ?";
$stmt = mysqli_prepare($koneksi, $total_value_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$total_value_result = mysqli_stmt_get_result($stmt);
$total_value_data = mysqli_fetch_assoc($total_value_result);
$total_value = $total_value_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo htmlspecialchars($user['nama_toko']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header h1 {
            font-size: 2em;
        }

        .header-info {
            text-align: right;
        }

        .header-info .welcome {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .header-info .store-name {
            font-size: 1.3em;
            font-weight: 600;
            margin-top: 5px;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .btn-warning:hover {
            background: #e67e22;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2.5em;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2em;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.95em;
        }

        .products-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-title {
            font-size: 1.5em;
            color: #333;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .product-card {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }

        .product-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }

        .product-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-name {
            font-size: 1.1em;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 1.3em;
            color: #e74c3c;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .product-actions .btn {
            flex: 1;
            padding: 10px;
            font-size: 0.9em;
            justify-content: center;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state-icon {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5em;
            margin-bottom: 15px;
        }

        .empty-state p {
            margin-bottom: 25px;
            font-size: 1.1em;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .header-info {
                text-align: center;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <div>
                    <h1>🏪 Admin Panel</h1>
                    <div class="header-info">
                        <div class="welcome">Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</div>
                        <div class="store-name"><?php echo htmlspecialchars($user['nama_toko']); ?></div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <a href="index.php" class="btn btn-primary">🏠 Beranda</a>
                    <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
                </div>
            </div>
        </div>

        <?php
        // Tampilkan pesan jika ada
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-number"><?php echo $total_products; ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-number">Rp <?php echo number_format($total_value, 0, ',', '.'); ?></div>
                <div class="stat-label">Total Nilai</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📱</div>
                <div class="stat-number"><?php echo htmlspecialchars($user['no_wa'] ?: '-'); ?></div>
                <div class="stat-label">WhatsApp</div>
            </div>
        </div>

        <div class="nav-buttons">
            <a href="tambah.php" class="btn btn-success">➕ Tambah Produk</a>
        </div>

        <div class="products-section">
            <div class="section-header">
                <h2 class="section-title">Daftar Produk Saya</h2>
                <div class="nav-buttons">
                    <a href="index.php" class="btn btn-primary">👁️ Lihat Toko</a>
                </div>
            </div>

            <?php if ($total_products > 0): ?>
                <div class="products-grid">
                    <?php
                    // Reset result pointer
                    mysqli_data_seek($products_result, 0);
                    while ($product = mysqli_fetch_assoc($products_result)):
                        $harga_format = 'Rp ' . number_format($product['harga'], 0, ',', '.');
                    ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($product['gambar']) && file_exists($product['gambar'])): ?>
                                <img src="<?php echo $product['gambar']; ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                            <?php else: ?>
                                📷 <br> Tidak Ada Gambar
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-name">
                                <?php echo htmlspecialchars($product['nama_produk']); ?>
                            </div>
                            <div class="product-price">
                                <?php echo $harga_format; ?>
                            </div>
                            <div class="product-actions">
                                <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-warning">✏️ Edit</a>
                                <a href="hapus.php?id=<?php echo $product['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">🗑️ Hapus</a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📦</div>
                    <h3>Belum Ada Produk</h3>
                    <p>Anda belum menambahkan produk apapun. Mulai tambahkan produk pertama Anda sekarang!</p>
                    <a href="tambah.php" class="btn btn-success">➕ Tambah Produk Pertama</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>