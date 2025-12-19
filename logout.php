<?php
require_once 'config.php';

// Destroy session
session_unset();
session_destroy();

// Redirect ke halaman utama
redirect('index.php');
?>
