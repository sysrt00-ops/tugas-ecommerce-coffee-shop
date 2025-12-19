<?php
require_once '../config.php';
$page_title = 'Checkout';

// Cek login dan role
if (!is_logged_in() || is_admin()) {
    redirect('index.php');
}

$error = '';
$success = '';

// Ambil cart items
$query = "SELECT c.id as cart_id, c.quantity, p.* 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$cart_items = $stmt->get_result();

if ($cart_items->num_rows === 0) {
    redirect('cart.php');
}

// Hitung total
$total = 0;
$items = [];
while ($item = $cart_items->fetch_assoc()) {
    $total += $item['price'] * $item['quantity'];
    $items[] = $item;
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mulai transaction
    $conn->begin_transaction();
    
    try {
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("id", $_SESSION['user_id'], $total);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // Insert order items dan update stock
        foreach ($items as $item) {
            // Insert order item
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
            
            // Update stock
            $new_stock = $item['stock'] - $item['quantity'];
            $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $stmt->bind_param("ii", $new_stock, $item['id']);
            $stmt->execute();
        }
        
        // Hapus cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        $success = true;
        $order_number = $order_id;
        
    } catch (Exception $e) {
        $conn->rollback();
        $error = 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.';
    }
}

include '../includes/header.php';
?>

<div class="container">
    <?php if ($success): ?>
        <div class="checkout-success">
            <div class="success-icon">✅</div>
            <h1>Pesanan Berhasil!</h1>
            <p>Nomor Pesanan: <strong>#<?php echo str_pad($order_number, 6, '0', STR_PAD_LEFT); ?></strong></p>
            <p>Total Pembayaran: <strong><?php echo format_rupiah($total); ?></strong></p>
            
            <div class="qris-payment">
                <h2>Pembayaran QRIS</h2>
                <div class="qris-box">
                    <p>📱 Scan QR Code di bawah untuk pembayaran</p>
                    <div class="qris-placeholder">
                        <svg width="200" height="200" viewBox="0 0 200 200">
                            <rect width="200" height="200" fill="#f0f0f0"/>
                            <text x="100" y="100" text-anchor="middle" fill="#666" font-size="14">QRIS Code</text>
                            <text x="100" y="120" text-anchor="middle" fill="#666" font-size="10"><?php echo format_rupiah($total); ?></text>
                        </svg>
                    </div>
                    <p class="qris-info">
                        💡 <strong>Catatan:</strong> Ini adalah demo. Dalam implementasi nyata, 
                        gunakan Payment Gateway seperti Midtrans, Xendit, atau Doku untuk QRIS real.
                    </p>
                </div>
            </div>
            
            <div class="success-actions">
                <a href="index.php" class="btn btn-primary">Kembali Belanja</a>
            </div>
        </div>
    <?php else: ?>
        <h1>Checkout</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="order-summary">
                <h2>Ringkasan Pesanan</h2>
                <table class="summary-table">
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                <br><small>x<?php echo $item['quantity']; ?></small>
                            </td>
                            <td><?php echo format_rupiah($item['price'] * $item['quantity']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td><strong>Total:</strong></td>
                        <td><strong><?php echo format_rupiah($total); ?></strong></td>
                    </tr>
                </table>
            </div>
            
            <div class="payment-section">
                <h2>Metode Pembayaran</h2>
                <div class="payment-method">
                    <label>
                        <input type="radio" name="payment" value="qris" checked>
                        <span>💳 QRIS (Quick Response Code Indonesian Standard)</span>
                    </label>
                </div>
                
                <form method="POST" action="">
                    <button type="submit" class="btn btn-primary btn-block" onclick="return confirm('Lanjutkan ke pembayaran?')">
                        Bayar Sekarang
                    </button>
                </form>
                
                <a href="cart.php" class="btn btn-secondary btn-block">Kembali ke Keranjang</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
