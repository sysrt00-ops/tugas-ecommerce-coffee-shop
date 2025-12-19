<?php
require_once '../config.php';
$page_title = 'Kelola Produk';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('index.php');
}

$message = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = 'Produk berhasil dihapus!';
    }
}

// Ambil semua produk
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Kelola Produk</h1>
        <a href="add_product.php" class="btn btn-primary">+ Tambah Produk Baru</a>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Region</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($product = $products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td>
                        <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumbnail">
                    </td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['region']); ?></td>
                    <td><?php echo format_rupiah($product['price']); ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
