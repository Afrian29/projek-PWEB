<?php
require_once 'koneksi.php';

// Inisialisasi variabel pencarian
$search_query = '';
$search_condition = '';

// Proses pencarian
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_query = trim($_GET['search']);
    $search_condition = "AND p.nama_produk LIKE ?";
}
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

        .search-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .search-btn {
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
            white-space: nowrap;
        }

        .search-btn:hover {
            transform: translateY(-2px);
        }

        .search-results {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 0.95em;
        }

        .search-results strong {
            color: #667eea;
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

        .whatsapp-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #25D366;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .whatsapp-btn:hover {
            background: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
        }

        .whatsapp-btn:active {
            transform: translateY(0);
        }

        .product-actions {
            margin-top: 15px;
            padding-top: 15px;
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
            .search-form {
                flex-direction: column;
            }

            .search-btn {
                width: 100%;
            }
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

        <!-- Search Section -->
        <div class="search-section">
            <div class="search-container">
                <form method="GET" class="search-form">
                    <input
                        type="text"
                        name="search"
                        class="search-input"
                        placeholder="Cari nama produk..."
                        value="<?php echo htmlspecialchars($search_query); ?>"
                        autocomplete="off"
                    >
                    <button type="submit" class="search-btn">
                        🔍 Cari
                    </button>
                </form>
                <?php if (!empty($search_query)): ?>
                    <div class="search-results">
                        Menampilkan hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong>
                        <br>
                        <a href="index.php" style="color: #667eea; text-decoration: none;">🔄 Lihat semua produk</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        // Query untuk mendapatkan produk dengan informasi toko dan pencarian
        $query = "SELECT p.*, u.nama_toko, u.no_wa
                 FROM products p
                 JOIN users u ON p.user_id = u.id
                 WHERE 1=1 $search_condition
                 ORDER BY p.created_at DESC";

        if (!empty($search_query)) {
            $stmt = mysqli_prepare($koneksi, $query);
            $search_param = "%$search_query%";
            mysqli_stmt_bind_param($stmt, "s", $search_param);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        } else {
            $result = mysqli_query($koneksi, $query);
        }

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

                // Generate WhatsApp link
                $whatsapp_message = "Halo, saya tertarik dengan produk " . urlencode($product['nama_produk']);
                $whatsapp_link = !empty($product['no_wa']) ? "https://wa.me/" . preg_replace('/[^0-9]/', '', $product['no_wa']) . "?text=" . $whatsapp_message : "#";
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
                    <?php if (!empty($product['no_wa'])): ?>
                    <div class="product-actions">
                        <a href="<?php echo $whatsapp_link; ?>" class="whatsapp-btn" target="_blank">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.149-.67.149-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414-.074-.123-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            Beli via WhatsApp
                        </a>
                    </div>
                    <?php endif; ?>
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