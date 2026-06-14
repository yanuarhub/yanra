<?php
session_start();
// Gembok halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sayur Balap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex items-start min-h-screen">

    <aside class="w-64 bg-white shadow-xl flex flex-col border-r border-gray-200 no-print sticky top-0 h-screen">
        <div class="p-6 border-b border-gray-100">
            <h1 class="text-2xl font-black text-green-700 tracking-tighter text-center">SAYUR BALAP</h1>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="kelola_sayur.php" class="flex items-center gap-3 text-gray-600 hover:text-green-600 hover:bg-green-50 font-bold p-3 rounded-lg transition">🥦 Data Sayur</a>
            <a href="kelola_pelanggan.php" class="flex items-center gap-3 text-gray-600 hover:text-green-600 hover:bg-green-50 font-bold p-3 rounded-lg transition">👥 Data Pelanggan</a>
            <a href="transaksi.php" class="flex items-center gap-3 text-gray-600 hover:text-green-600 hover:bg-green-50 font-bold p-3 rounded-lg transition">🛒 Kasir</a>
            <a href="laporan.php" class="flex items-center gap-3 text-green-700 bg-green-100 font-bold p-3 rounded-lg transition shadow-sm">📊 Laporan</a>
        </nav>

        <div class="p-4 border-t border-gray-200 bg-gray-50">
            <span class="block text-sm font-semibold text-gray-700 text-center mb-3">🧑‍💻 Admin</span>
            <a href="logout.php" class="block w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-lg text-center transition shadow">Logout</a>
        </div>
    </aside>

    <main class="flex-1 p-8 w-full">
        <div class="max-w-5xl mx-auto space-y-8">
            
            <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 tracking-tight border-b pb-2 flex justify-between items-center">
                    <span>📦 Laporan Stok Sayur</span>
                    <button onclick="window.print()" class="bg-gray-700 hover:bg-gray-900 text-white text-sm px-4 py-2 rounded-lg transition no-print shadow">🖨️ Cetak Laporan</button>
                </h2>
                
                <input type="text" id="cariStok" onkeyup="filterTabel('cariStok', 'tabelStok')" 
                       class="w-full mb-4 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none no-print" 
                       placeholder="🔍 Cari nama sayur di laporan stok...">

                <table id="tabelStok" class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3">Kode Barang</th>
                            <th class="px-4 py-3">Nama Sayur</th>
                            <th class="px-4 py-3 text-center">Harga Jual</th>
                            <th class="px-4 py-3 text-center">Sisa Stok</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_stok = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY stok ASC");
                        while($row = mysqli_fetch_assoc($query_stok)) {
                            $status = ($row['stok'] == 0) ? "<span class='bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-bold'>Habis!</span>" : 
                                      (($row['stok'] <= 10) ? "<span class='bg-amber-100 text-amber-700 px-2 py-1 rounded-full text-xs font-bold'>Menipis</span>" : 
                                      "<span class='bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-bold'>Aman</span>");

                            echo "<tr class='border-b hover:bg-gray-50'>
                                <td class='px-4 py-3 font-semibold text-gray-700'>".$row['kd_barang']."</td>
                                <td class='px-4 py-3'>".$row['nm_barang']."</td>
                                <td class='px-4 py-3 text-center'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                <td class='px-4 py-3 text-center font-bold text-gray-900'>".$row['stok']."</td>
                                <td class='px-4 py-3 text-center'>".$status."</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 tracking-tight border-b pb-2">💰 Laporan Penjualan & Pendapatan</h2>
                
                <input type="text" id="cariJual" onkeyup="filterTabel('cariJual', 'tabelJual')" 
                       class="w-full mb-4 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none no-print" 
                       placeholder="🔍 Cari nama pelanggan/sayur di laporan penjualan...">

                <table id="tabelJual" class="w-full text-sm text-left text-gray-500 mb-4">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">No. Nota</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Sayur Terjual</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_jual = mysqli_query($koneksi, "SELECT j.tgl_nota, j.no_nota, p.nm_pelanggan, b.nm_barang, j.jumlah, j.total FROM jual j JOIN pelanggan p ON j.kd_pelanggan = p.kd_pelanggan JOIN barang b ON j.kd_barang = b.kd_barang ORDER BY j.tgl_nota DESC");
                        $total_pendapatan = 0;
                        while($row = mysqli_fetch_assoc($query_jual)) {
                            $total_pendapatan += $row['total'];
                            echo "<tr class='border-b hover:bg-gray-50'>
                                <td class='px-4 py-3'>".$row['tgl_nota']."</td>
                                <td class='px-4 py-3 font-semibold text-gray-700'>".$row['no_nota']."</td>
                                <td class='px-4 py-3'>".$row['nm_pelanggan']."</td>
                                <td class='px-4 py-3'>".$row['nm_barang']."</td>
                                <td class='px-4 py-3 text-center'>".$row['jumlah']."</td>
                                <td class='px-4 py-3 text-right text-green-600 font-bold'>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot class="bg-gray-100 border-t-2 border-gray-300">
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-right font-black text-gray-800 uppercase tracking-wider">Total Pendapatan Keseluruhan :</td>
                            <td class="px-4 py-3 text-right font-black text-indigo-600 text-lg border-l border-gray-300">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="text-center text-xs text-gray-400 mt-8 pb-4 font-mono no-print">
                Sistem Informasi Sayur Balap &copy; 2026 | Developed by Yanuar Aji Nugroho (25.230.0164)
            </p>
        </div>
    </main>

    <script>
    function filterTabel(inputId, tableId) {
        let input = document.getElementById(inputId).value.toLowerCase();
        let table = document.getElementById(tableId);
        let tr = table.getElementsByTagName("tr");
        for (let i = 1; i < tr.length; i++) {
            let rowText = tr[i].textContent.toLowerCase();
            tr[i].style.display = rowText.indexOf(input) > -1 ? "" : "none";
        }
    }
    </script>

    <style>
        /* Sembunyiin sidebar dan elemen lain kalau diprint */
        @media print { 
            .no-print, aside { display: none !important; } 
            body { background-color: white; padding: 0; display: block; }
            main { margin-left: 0 !important; width: 100%; padding: 0; }
        }
    </style>
</body>
</html>