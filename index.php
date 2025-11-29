<?php
require_once 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM - Daftar Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(45deg, #f0f0f0 25%, #e0e0e0 25%, #e0e0e0 50%, #f0f0f0 50%, #f0f0f0 75%, #e0e0e0 75%, #e0e0e0);
            background-size: 20px 20px;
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
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1.2em;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.4;
            min-height: 50px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 1.3em;
            color: #e74c3c;
            font-weight: 700;
            margin-top: auto;
        }

        .product-shop {
            font-size: 0.9em;
            color: #666;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }

        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-products h2 {
            font-size: 1.8em;
            margin-bottom: 15px;
            color: #999;
        }

        .error-message {
            background: #ff4757;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            padding: 10px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.9em;
            color: #666;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .header h1 {
                font-size: 2em;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛍️ UMKM Marketplace</h1>
            <p>Temukan produk-produk berkualitas dari UMKM lokal</p>
        </div>

        <?php
        // Query untuk mendapatkan semua produk dengan informasi toko
        $query = "SELECT p.*, u.nama_toko
                 FROM products p
                 JOIN users u ON p.user_id = u.id
                 ORDER BY p.created_at DESC";

        $result = mysqli_query($koneksi, $query);

        // Query untuk statistik
        $total_products = mysqli_num_rows($result);
        $shops_query = "SELECT COUNT(DISTINCT user_id) as total_shops FROM products";
        $shops_result = mysqli_query($koneksi, $shops_query);
        $shops_data = mysqli_fetch_assoc($shops_result);
        $total_shops = $shops_data['total_shops'];
        ?>

        <div class="stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo $total_products; ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $total_shops; ?></div>
                <div class="stat-label">Toko Aktif</div>
            </div>
        </div>

        <?php
        if ($result && mysqli_num_rows($result) > 0) {
        ?>
        <div class="products-grid">
            <?php
            while ($product = mysqli_fetch_assoc($result)) {
                $harga_format = 'Rp ' . number_format($product['harga'], 0, ',', '.');
                $gambar_path = !empty($product['gambar']) ? $product['gambar'] : null;
            ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($gambar_path && file_exists($gambar_path)) { ?>
                        <img src="<?php echo $gambar_path; ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                    <?php } else { ?>
                        📷 <br> Tidak Ada Gambar
                    <?php } ?>
                </div>
                <div class="product-info">
                    <div class="product-name">
                        <?php echo htmlspecialchars($product['nama_produk']); ?>
                    </div>
                    <div class="product-price">
                        <?php echo $harga_format; ?>
                    </div>
                    <div class="product-shop">
                        🏪 <?php echo htmlspecialchars($product['nama_toko']); ?>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <?php
        } else {
        ?>
        <div class="no-products">
            <h2>😔 Belum Ada Produk</h2>
            <p>Produk dari UMKM lokal akan segera tersedia di sini</p>
        </div>
        <?php
        }
        ?>

        <?php
        // Jika ada error
        if (!$result) {
            echo '<div class="error-message">';
            echo 'Error: ' . mysqli_error($koneksi);
            echo '</div>';
        }
        ?>
    </div>

    <?php
    // Tutup koneksi
    mysqli_close($koneksi);
    ?>
</body>
</html>