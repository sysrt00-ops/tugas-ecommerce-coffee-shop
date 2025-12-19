<?php
require_once 'config.php';
$page_title = 'Beranda';

// Jika sudah login, redirect sesuai role
if (is_logged_in()) {
    if (is_admin()) {
        redirect('admin/index.php');
    } else {
        redirect('customer/index.php');
    }
}

// Ambil produk untuk ditampilkan
$query = "SELECT * FROM products ORDER BY created_at DESC LIMIT 6";
$result = $conn->query($query);

include 'includes/header.php';
?>

<div class="hero">
    <div class="container">
        <h1>Selamat Datang di Coffee Shop Indonesia</h1>
        <p>Nikmati kopi nusantara terbaik dari berbagai daerah</p>
        <div class="cta-buttons">
            <a href="register.php" class="btn btn-primary">Daftar Sekarang</a>
            <a href="login.php" class="btn btn-secondary">Masuk</a>
        </div>
    </div>
</div>

<div class="container">
    <section class="products-section">
        <h2>Produk Unggulan Kami</h2>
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
                        <p class="login-message">Silakan <a href="login.php">masuk</a> untuk membeli</p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
