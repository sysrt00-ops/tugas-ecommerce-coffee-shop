<?php
require_once '../config.php';
$page_title = 'Dashboard Admin';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('index.php');
}

// Statistik
$stats = [];

// Total produk
$result = $conn->query("SELECT COUNT(*) as total FROM products");
$stats['products'] = $result->fetch_assoc()['total'];

// Total customer
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
$stats['customers'] = $result->fetch_assoc()['total'];

// Total pesanan
$result = $conn->query("SELECT COUNT(*) as total FROM orders");
$stats['orders'] = $result->fetch_assoc()['total'];

// Total pendapatan
$result = $conn->query("SELECT SUM(total) as revenue FROM orders WHERE status != 'cancelled'");
$stats['revenue'] = $result->fetch_assoc()['revenue'] ?? 0;

// Pesanan terbaru
$recent_orders = $conn->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

include '../includes/header.php';
?>

<div class="container">
    <div class="admin-header">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! ☕</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <h3><?php echo $stats['products']; ?></h3>
                <p>Total Produk</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <h3><?php echo $stats['customers']; ?></h3>
                <p>Total Customer</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">🛒</div>
            <div class="stat-info">
                <h3><?php echo $stats['orders']; ?></h3>
                <p>Total Pesanan</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <h3><?php echo format_rupiah($stats['revenue']); ?></h3>
                <p>Total Pendapatan</p>
            </div>
        </div>
    </div>
    
    <div class="admin-section">
        <h2>Pesanan Terbaru</h2>
        <?php if ($recent_orders->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo format_rupiah($order['total']); ?></td>
                            <td><span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <a href="orders.php" class="btn btn-primary">Lihat Semua Pesanan</a>
        <?php else: ?>
            <p>Belum ada pesanan.</p>
        <?php endif; ?>
    </div>
    
    <div class="admin-actions">
        <a href="products.php" class="btn btn-secondary">Kelola Produk</a>
        <a href="add_product.php" class="btn btn-primary">Tambah Produk Baru</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
