<?php
require_once '../config.php';
$page_title = 'Keranjang Belanja';

// Cek login dan role
if (!is_logged_in() || is_admin()) {
    redirect('index.php');
}

$message = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        // Cek stok produk
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        
        if ($product && $product['stock'] >= $quantity) {
            // Cek apakah produk sudah ada di cart
            $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
            $stmt->execute();
            $cart_result = $stmt->get_result();
            
            if ($cart_result->num_rows > 0) {
                // Update quantity
                $cart_item = $cart_result->fetch_assoc();
                $new_quantity = $cart_item['quantity'] + $quantity;
                
                if ($new_quantity <= $product['stock']) {
                    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                    $stmt->bind_param("ii", $new_quantity, $cart_item['id']);
                    $stmt->execute();
                    $message = 'Produk berhasil ditambahkan ke keranjang!';
                } else {
                    $error = 'Jumlah melebihi stok yang tersedia!';
                }
            } else {
                // Insert baru
                $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $_SESSION['user_id'], $product_id, $quantity);
                $stmt->execute();
                $message = 'Produk berhasil ditambahkan ke keranjang!';
            }
        } else {
            $error = 'Stok tidak mencukupi!';
        }
    } elseif ($action === 'update') {
        $cart_id = (int)$_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity > 0) {
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("iii", $quantity, $cart_id, $_SESSION['user_id']);
            $stmt->execute();
            $message = 'Keranjang diperbarui!';
        }
    } elseif ($action === 'remove') {
        $cart_id = (int)$_POST['cart_id'];
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
        $stmt->execute();
        $message = 'Produk dihapus dari keranjang!';
    }
}

// Ambil cart items
$query = "SELECT c.id as cart_id, c.quantity, p.* 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$cart_items = $stmt->get_result();

// Hitung total
$total = 0;

include '../includes/header.php';
?>

<div class="container">
    <h1>🛒 Keranjang Belanja</h1>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($cart_items->num_rows > 0): ?>
        <div class="cart-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $cart_items->fetch_assoc()): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td>
                                <div class="cart-product">
                                    <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <div>
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                        <p><?php echo htmlspecialchars($item['region']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo format_rupiah($item['price']); ?></td>
                            <td>
                                <form method="POST" action="" class="quantity-form">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                    <input type="hidden" name="action" value="update">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock']; ?>" onchange="this.form.submit()">
                                </form>
                            </td>
                            <td><strong><?php echo format_rupiah($subtotal); ?></strong></td>
                            <td>
                                <form method="POST" action="" style="display:inline;">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3"><strong>Total:</strong></td>
                        <td><strong><?php echo format_rupiah($total); ?></strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="cart-actions">
                <a href="index.php" class="btn btn-secondary">Lanjut Belanja</a>
                <a href="checkout.php" class="btn btn-primary">Checkout</a>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-cart">
            <p>🛒 Keranjang Anda kosong</p>
            <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
