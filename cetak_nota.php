<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Nangkep nomor nota dari URL
$no_nota = $_GET['nota'];

// Ngambil detail transaksi spesifik dari database
$query = mysqli_query($koneksi, "
    SELECT j.*, p.nm_pelanggan, p.alamat, b.nm_barang 
    FROM jual j 
    JOIN pelanggan p ON j.kd_pelanggan = p.kd_pelanggan 
    JOIN barang b ON j.kd_barang = b.kd_barang 
    WHERE j.no_nota = '$no_nota'
");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nota - <?= $data['no_nota'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS khusus biar waktu diprint ukurannya pas kayak struk */
        @media print {
            body { width: 80mm; margin: 0 auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white text-gray-800 font-mono p-4 text-sm" onload="window.print()">

    <div class="max-w-xs mx-auto border border-gray-200 p-4 rounded-lg shadow-sm">
        <div class="text-center mb-4">
            <h1 class="text-2xl font-black">SAYUR BALAP</h1>
            <p class="text-xs text-gray-500">Pasar Sayur Digital Termurah</p>
        </div>
        
        <hr class="border-dashed border-gray-400 mb-3">
        
        <div class="text-xs mb-3 space-y-1">
            <p><strong>Nota :</strong> <?= $data['no_nota'] ?></p>
            <p><strong>Tgl  :</strong> <?= $data['tgl_nota'] ?></p>
            <p><strong>Kasir:</strong> <?= $data['id_user'] ?></p>
            <p><strong>Plg  :</strong> <?= $data['nm_pelanggan'] ?></p>
        </div>
        
        <table class="w-full text-xs mb-3">
            <thead class="border-b border-t border-dashed border-gray-400">
                <tr>
                    <th class="text-left py-1">Sayur</th>
                    <th class="text-center py-1">Qty</th>
                    <th class="text-right py-1">Harga</th>
                    <th class="text-right py-1">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="py-2"><?= $data['nm_barang'] ?></td>
                    <td class="text-center py-2"><?= $data['jumlah'] ?></td>
                    <td class="text-right py-2"><?= number_format($data['harga'],0,',','.') ?></td>
                    <td class="text-right py-2"><?= number_format($data['total'],0,',','.') ?></td>
                </tr>
            </tbody>
        </table>
        
        <hr class="border-dashed border-gray-400 mb-3">
        
        <div class="text-right font-bold text-base">
            Total Bayar: Rp <?= number_format($data['total'],0,',','.') ?>
        </div>
        
        <div class="text-center mt-6 text-xs text-gray-500">
            <p>Terima kasih bre,</p>
            <p>Sayurnya jangan lupa dimasak!</p>
        </div>
    </div>

</body>
</html>