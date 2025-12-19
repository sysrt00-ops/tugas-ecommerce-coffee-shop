<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>" class="logo">☕ <?php echo SITE_NAME; ?></a>
            <ul class="nav-menu">
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li><a href="<?php echo BASE_URL; ?>admin/index.php">Dashboard Admin</a></li>
                        <li><a href="<?php echo BASE_URL; ?>admin/products.php">Kelola Produk</a></li>
                        <li><a href="<?php echo BASE_URL; ?>admin/orders.php">Kelola Pesanan</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>customer/index.php">Beranda</a></li>
                        <li><a href="<?php echo BASE_URL; ?>customer/cart.php">Keranjang</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo BASE_URL; ?>logout.php">Keluar</a></li>
                    <li class="user-info">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></li>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>index.php">Beranda</a></li>
                    <li><a href="<?php echo BASE_URL; ?>login.php">Masuk</a></li>
                    <li><a href="<?php echo BASE_URL; ?>register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="main-content">
