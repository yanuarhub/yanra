<?php
session_start();
// Gembok halaman: Kalau belum login, tendang balik ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// ==========================================
// 1. PROSES TAMBAH SAYUR (CREATE)
// ==========================================
if (isset($_POST['tambah_sayur'])) {
    $kd_barang = $_POST['kd_barang'];
    $nm_barang = $_POST['nm_barang'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];

    $query_tambah = "INSERT INTO barang (kd_barang, nm_barang, harga, stok) VALUES ('$kd_barang', '$nm_barang', '$harga', '$stok')";
    if (mysqli_query($koneksi, $query_tambah)) {
        echo "<script>alert('Sayur Berhasil Ditambahkan, Bre!'); window.location='kelola_sayur.php';</script>";
    } else {
        echo "<script>alert('Gagal nambahin sayur!');</script>";
    }
}

// ==========================================
// 2. PROSES HAPUS SAYUR (DELETE)
// ==========================================
if (isset($_GET['hapus'])) {
    $kd_hapus = $_GET['hapus'];
    $query_hapus = "DELETE FROM barang WHERE kd_barang = '$kd_hapus'";
    
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data sayur berhasil dihapus, Bre!'); window.location='kelola_sayur.php';</script>";
    }
}

// ==========================================
// 3. PROSES UBAH DATA SAYUR (UPDATE/EDIT)
// ==========================================
if (isset($_POST['edit_sayur'])) {
    $kd_barang = $_POST['kd_barang'];
    $nm_barang = $_POST['nm_barang'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];

    $query_edit = "UPDATE barang SET nm_barang='$nm_barang', harga='$harga', stok='$stok' WHERE kd_barang='$kd_barang'";
    if (mysqli_query($koneksi, $query_edit)) {
        echo "<script>alert('Data sayur berhasil diupdate, Bre!'); window.location='kelola_sayur.php';</script>";
    }
}

// Menyiapkan data kalau tombol Edit diklik (Biar datanya muncul di form kiri)
$data_edit = null;
if (isset($_GET['edit'])) {
    $kd_edit = $_GET['edit'];
    $query_get_edit = mysqli_query($koneksi, "SELECT * FROM barang WHERE kd_barang = '$kd_edit'");
    $data_edit = mysqli_fetch_assoc($query_get_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sayur Balap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen">

    <nav class="bg-green-600 text-white p-4 shadow-md no-print">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-tighter">SAYUR BALAP </h1>
            <div class="flex flex-wrap items-center gap-4 md:gap-6">
                <a href="kelola_sayur.php" class="font-bold border-b-2 border-white pb-1 transition">🥦 Data Sayur</a>
                <a href="kelola_pelanggan.php" class="font-semibold text-green-100 hover:text-white transition">👥 Data Pelanggan</a>
                <a href="transaksi.php" class="font-semibold text-green-100 hover:text-white transition">🛒 Kasir</a>
                <a href="laporan.php" class="font-semibold text-green-100 hover:text-white transition">📊 Laporan</a>
                
                <span class="text-sm font-semibold bg-green-700 px-3 py-1 rounded-full ml-4">🧑‍💻 Admin</span>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg text-sm font-bold transition shadow">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-white p-5 rounded-xl shadow border border-gray-200 h-fit">
            <h2 class="text-xl font-bold text-gray-700 mb-4 tracking-tight border-b pb-2">
                <?= isset($data_edit) ? '✏️ Edit Stok Sayur' : '➕ Tambah Stok Sayur' ?>
            </h2>
            
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Kode Barang / SKU</label>
                    <input type="text" name="kd_barang" 
                           value="<?= isset($data_edit) ? $data_edit['kd_barang'] : '' ?>" 
                           <?= isset($data_edit) ? 'readonly class="w-full px-3 py-2 border bg-gray-100 text-gray-500 rounded-lg outline-none text-sm"' : 'class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm"' ?> 
                           placeholder="Contoh: BRG01" required>
                    <?php if(isset($data_edit)): ?>
                        <small class="text-red-500 text-xs">*Kode barang tidak bisa diubah</small>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Nama Sayur</label>
                    <input type="text" name="nm_barang" 
                           value="<?= isset($data_edit) ? $data_edit['nm_barang'] : '' ?>" 
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" placeholder="Contoh: Sawi Sendok" required>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" 
                           value="<?= isset($data_edit) ? $data_edit['harga'] : '' ?>" 
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" placeholder="Contoh: 5000" required>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Jumlah Stok</label>
                    <input type="number" name="stok" 
                           value="<?= isset($data_edit) ? $data_edit['stok'] : '' ?>" 
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" placeholder="Contoh: 20" required>
                </div>
                
                <?php if(isset($data_edit)): ?>
                    <button type="submit" name="edit_sayur" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 rounded-lg transition text-sm shadow">
                        Update Data Sayur
                    </button>
                    <a href="kelola_sayur.php" class="block text-center mt-2 text-sm text-gray-500 hover:text-gray-800 font-semibold underline">Batal Edit</a>
                <?php else: ?>
                    <button type="submit" name="tambah_sayur" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg transition text-sm shadow">
                        Simpan ke Database
                    </button>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl shadow border border-gray-200 md:col-span-2">
            <h2 class="text-xl font-bold text-gray-700 mb-4 tracking-tight border-b pb-2">🥦 Etalase & Stok Sayur Saat Ini</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Sayur</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ambil_data = mysqli_query($koneksi, "SELECT * FROM barang");
                        
                        if (mysqli_num_rows($ambil_data) == 0) {
                            echo "<tr><td colspan='5' class='text-center py-8 text-gray-400 font-medium'>Belum ada sayur di database, bre. Silakan input di panel kiri!</td></tr>";
                        } else {
                            while($row = mysqli_fetch_assoc($ambil_data)) {
                                echo "<tr class='border-b hover:bg-gray-50'>";
                                echo "<td class='px-4 py-3 font-semibold text-gray-700'>".$row['kd_barang']."</td>";
                                echo "<td class='px-4 py-3 font-medium text-gray-900'>".$row['nm_barang']."</td>";
                                echo "<td class='px-4 py-3 text-green-600 font-bold'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                                echo "<td class='px-4 py-3'>".$row['stok']."</td>";
                                echo "<td class='px-4 py-3 text-center flex justify-center gap-2'>";
                                
                                // Tombol Edit (Kirim parameter ke URL)
                                echo "<a href='?edit=".$row['kd_barang']."' class='bg-amber-400 hover:bg-amber-500 text-white px-2 py-1 rounded text-xs font-bold transition'>Edit</a>";
                                
                                // Tombol Hapus (Kirim parameter ke URL + Konfirmasi Pop-up)
                                echo "<a href='?hapus=".$row['kd_barang']."' onclick=\"return confirm('Yakin mau hapus sayur ini bre?');\" class='bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs font-bold transition'>Hapus</a>";
                                
                                echo "</td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>