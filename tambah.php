<?php
session_start();
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Proses tambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_produk = bersihkan_input($koneksi, $_POST['nama_produk']);
    $harga = bersihkan_input($koneksi, $_POST['harga']);
    $deskripsi = bersihkan_input($koneksi, $_POST['deskripsi']);

    // Validasi input
    if (empty($nama_produk)) {
        $error = "Nama produk harus diisi!";
    } elseif (empty($harga) || !is_numeric($harga) || $harga <= 0) {
        $error = "Harga harus berupa angka positif!";
    } else {
        // Handle upload gambar
        $gambar_path = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';

            // Buat folder uploads jika belum ada
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_name = time() . '_' . basename($_FILES['gambar']['name']);
            $target_file = $upload_dir . $file_name;

            // Validasi file
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $max_size = 5 * 1024 * 1024; // 5MB

            if (!in_array($file_type, $allowed_types)) {
                $error = "Format file tidak diizinkan! Gunakan JPG, PNG, GIF, atau WebP.";
            } elseif ($_FILES['gambar']['size'] > $max_size) {
                $error = "Ukuran file terlalu besar! Maksimal 5MB.";
            } else {
                // Upload file
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                    $gambar_path = $target_file;
                } else {
                    $error = "Gagal mengupload gambar!";
                }
            }
        }

        // Jika tidak ada error, simpan ke database
        if (empty($error)) {
            $query = "INSERT INTO products (user_id, nama_produk, harga, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, "issss", $user_id, $nama_produk, $harga, $deskripsi, $gambar_path);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success'] = "Produk berhasil ditambahkan!";
                header("Location: admin.php");
                exit();
            } else {
                $error = "Gagal menambahkan produk: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - UMKM Admin</title>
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
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .form-header p {
            opacity: 0.9;
        }

        .form-body {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: block;
            padding: 15px;
            border: 2px dashed #e1e1e1;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .file-upload-label:hover {
            border-color: #667eea;
            background: #f0f2ff;
        }

        .file-upload-label .icon {
            font-size: 2em;
            margin-bottom: 10px;
            color: #667eea;
        }

        .file-upload-label .text {
            color: #666;
            margin-bottom: 5px;
        }

        .file-upload-label .hint {
            font-size: 0.85em;
            color: #999;
        }

        .file-preview {
            margin-top: 15px;
            display: none;
        }

        .file-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .form-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 0.95em;
        }

        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .form-hint {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
        }

        .price-input-group {
            position: relative;
        }

        .price-input-group .currency {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-weight: 600;
        }

        .price-input-group .form-control {
            padding-left: 35px;
        }

        .navigation {
            text-align: center;
            margin-bottom: 20px;
        }

        .navigation a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            opacity: 0.9;
            transition: opacity 0.3s ease;
        }

        .navigation a:hover {
            opacity: 1;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .form-body {
                padding: 25px;
            }

            .form-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navigation">
            <a href="admin.php">← Kembali ke Dashboard</a>
        </div>

        <div class="form-container">
            <div class="form-header">
                <h1>➕ Tambah Produk Baru</h1>
                <p>Isi formulir berikut untuk menambahkan produk ke toko Anda</p>
            </div>

            <div class="form-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nama_produk">
                            Nama Produk <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama_produk"
                            name="nama_produk"
                            class="form-control"
                            placeholder="Contoh: Kaos Premium, Sepatu Sport, dll"
                            value="<?php echo isset($_POST['nama_produk']) ? htmlspecialchars($_POST['nama_produk']) : ''; ?>"
                            required
                            maxlength="255"
                        >
                        <div class="form-hint">Maksimal 255 karakter</div>
                    </div>

                    <div class="form-group">
                        <label for="harga">
                            Harga <span class="required">*</span>
                        </label>
                        <div class="price-input-group">
                            <span class="currency">Rp</span>
                            <input
                                type="number"
                                id="harga"
                                name="harga"
                                class="form-control"
                                placeholder="100000"
                                value="<?php echo isset($_POST['harga']) ? htmlspecialchars($_POST['harga']) : ''; ?>"
                                required
                                min="0"
                                step="1"
                            >
                        </div>
                        <div class="form-hint">Harga dalam Rupiah (tanpa titik/koma)</div>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Produk</label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            class="form-control"
                            placeholder="Jelaskan detail produk, kondisi, ukuran, warna, dll..."
                        ><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                        <div class="form-hint">Deskripsi detail akan membantu pembeli memahami produk Anda</div>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Gambar Produk</label>
                        <div class="file-upload">
                            <input
                                type="file"
                                id="gambar"
                                name="gambar"
                                accept="image/*"
                                onchange="previewImage(event)"
                            >
                            <label for="gambar" class="file-upload-label">
                                <div class="icon">📷</div>
                                <div class="text">Klik untuk upload gambar</div>
                                <div class="hint">Format: JPG, PNG, GIF, WebP (Maks. 5MB)</div>
                            </label>
                        </div>
                        <div id="imagePreview" class="file-preview">
                            <img id="previewImg" src="" alt="Preview">
                        </div>
                        <div class="form-hint">Gambar produk yang menarik akan meningkatkan penjualan</div>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            💾 Simpan Produk
                        </button>
                        <a href="admin.php" class="btn btn-secondary">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }

        // Format harga saat mengetik
        document.getElementById('harga').addEventListener('input', function(e) {
            // Hapus semua karakter non-digit
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });

        // Auto-focus ke field pertama
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('nama_produk').focus();
        });
    </script>
</body>
</html>