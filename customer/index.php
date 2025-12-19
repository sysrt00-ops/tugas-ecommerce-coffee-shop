<?php
require_once '../config.php';
$page_title = 'Dashboard Customer';

// Cek login dan role
if (!is_logged_in() || is_admin()) {
    redirect('index.php');
}

// Ambil semua produk
$query = "SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC";
$result = $conn->query($query);

// Hitung jumlah item di cart
$cart_count = 0;
$cart_query = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
$cart_query->bind_param("i", $_SESSION['user_id']);
$cart_query->execute();
$cart_result = $cart_query->get_result();
if ($cart_row = $cart_result->fetch_assoc()) {
    $cart_count = $cart_row['total'] ?? 0;
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! ☕</h1>
        <p>Jelajahi koleksi kopi terbaik dari nusantara</p>
    </div>
    
    <?php if ($cart_count > 0): ?>
        <div class="cart-notification">
            🛒 Anda memiliki <?php echo $cart_count; ?> item di keranjang. 
            <a href="cart.php">Lihat Keranjang</a>
        </div>
    <?php endif; ?>
    
    <section class="products-section">
        <h2>Katalog Produk</h2>
        <div class="products-grid">
            <?php while ($product = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="region">📍 <?php echo htmlspecialchars($product['region']); ?></p>
                        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="price"><?php echo format_rupiah($product['price']); ?></p>
                        <p class="stock">Stok: <?php echo $product['stock']; ?> pcs</p>
                        
                        <form method="POST" action="cart.php" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <div class="quantity-selector">
                                <label>Jumlah:</label>
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</div>

<?php include '../includes/footer.php'; ?>
