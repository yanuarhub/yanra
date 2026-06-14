<?php
session_start();
session_destroy(); // Hapus session login
header("Location: login.php"); // Balikin ke halaman login
exit;
?>