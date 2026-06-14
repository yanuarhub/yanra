<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $id_user = $_POST['id_user'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user = '$id_user' AND password = '$password'");
    
    if (mysqli_num_rows($query) === 1) {
        $_SESSION['login'] = true;
        $_SESSION['nama_user'] = $id_user;
        header("Location: kelola_sayur.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sayur Balap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center bg-fixed min-h-screen flex items-center justify-center p-4" 
      style="background-image: url('foto1.jpg');">

    <div class="absolute inset-0 bg-green-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 bg-white/95 p-8 rounded-xl shadow-2xl w-full max-w-md border border-white/20">
        <h2 class="text-3xl font-extrabold text-center text-green-700 tracking-tighter mb-2">SAYUR BALAP</h2>
        <p class="text-sm text-gray-600 text-center mb-6">Silakan login untuk mengelola sistem</p>

        <?php if (isset($error)) : ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm text-center font-semibold">
                Username atau Password salah, bre!
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">ID User / Username</label>
                <input type="text" name="id_user" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required placeholder="Masukkan ID User">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required placeholder="••••••••">
            </div>
            <button type="submit" name="login" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg transition duration-300 shadow">
                Masuk 
            </button>
        </form>
    </div>

</body>
</html>