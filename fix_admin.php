<?php
require_once 'config.php';

// Generate password hash baru
$new_password = 'P@ssw0rd#S7G!';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

// Update langsung ke database
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $hashed);

if ($stmt->execute()) {
    echo "<h2>✅ Password Admin Berhasil Direset!</h2>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    echo "<hr>";
    echo "<p><a href='login.php'>Klik di sini untuk login</a></p>";
    echo "<hr>";
    echo "<p style='color:red;'><strong>PENTING: Hapus file fix_admin.php ini setelah selesai!</strong></p>";
} else {
    echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
