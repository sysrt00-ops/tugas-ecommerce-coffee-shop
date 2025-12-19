<?php
require_once '../config.php';
$page_title = 'Tambah Produk';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $description = clean_input($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $region = clean_input($_POST['region']);
    
    // Handle upload gambar
    $image = '';
    
    if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        $file_tmp = $_FILES['image_upload']['tmp_name'];
        $file_type = $_FILES['image_upload']['type'];
        $file_size = $_FILES['image_upload']['size'];
        $file_name = $_FILES['image_upload']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validasi
        if (!in_array($file_type, $allowed_types)) {
            $error = 'Format file tidak didukung! Gunakan JPG, PNG, atau GIF.';
        } elseif ($file_size > $max_size) {
            $error = 'Ukuran file terlalu besar! Maksimal 2MB.';
        } else {
            // PERBAIKAN: Buat folder jika belum ada
            $upload_dir = '../assets/images/products/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
                chmod($upload_dir, 0777); // Set permission
            }
            
            // Generate nama file unik
            $new_file_name = 'product_' . time() . '_' . uniqid() . '.' . $file_ext;
            $upload_path = $upload_dir . $new_file_name;
            
            // Upload file
            if (move_uploaded_file($file_tmp, $upload_path)) {
                // Set permission file
                chmod($upload_path, 0644);
                $image = $new_file_name;
            } else {
                $error = 'Gagal mengupload gambar! Periksa permission folder.';
            }
        }
    } else {
        $error = 'Gambar produk harus diupload!';
    }
    
    if (empty($error)) {
        if (empty($name) || empty($price) || empty($image)) {
            $error = 'Nama, harga, dan gambar harus diisi!';
        } else {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, stock, region) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsis", $name, $description, $price, $image, $stock, $region);
            
            if ($stmt->execute()) {
                $success = 'Produk berhasil ditambahkan!';
            } else {
                $error = 'Gagal menambahkan produk!';
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <h1>Tambah Produk Baru</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?> <a href="products.php">Lihat Produk</a>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
        <div class="form-group">
            <label for="name">Nama Produk:</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="description">Deskripsi:</label>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="price">Harga (Rp):</label>
                <input type="number" id="price" name="price" step="1000" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stok:</label>
                <input type="number" id="stock" name="stock" value="0" required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="region">Region/Asal:</label>
            <input type="text" id="region" name="region" placeholder="contoh: Aceh, Sulawesi">
        </div>
        
        <div class="form-group">
            <label for="image_upload">Upload Gambar Produk: <span style="color:red;">*</span></label>
            <input type="file" id="image_upload" name="image_upload" accept="image/jpeg,image/jpg,image/png,image/gif" required>
            <small>Format: JPG, PNG, GIF. Maksimal 2MB.</small>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="products.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
