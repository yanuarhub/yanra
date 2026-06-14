<?php
session_start();
// Gembok halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// ==========================================
// 1. PROSES TAMBAH PELANGGAN
// ==========================================
if (isset($_POST['tambah_pelanggan'])) {
    $kd_pelanggan = $_POST['kd_pelanggan'];
    $nm_pelanggan = $_POST['nm_pelanggan'];
    $alamat       = $_POST['alamat'];

    $query_tambah = "INSERT INTO pelanggan (kd_pelanggan, nm_pelanggan, alamat) VALUES ('$kd_pelanggan', '$nm_pelanggan', '$alamat')";
    if (mysqli_query($koneksi, $query_tambah)) {
        echo "<script>alert('Data Pelanggan Berhasil Ditambahkan, Bre!'); window.location='kelola_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal nambahin pelanggan!');</script>";
    }
}

// ==========================================
// 2. PROSES HAPUS PELANGGAN
// ==========================================
if (isset($_GET['hapus'])) {
    $kd_hapus = $_GET['hapus'];
    $query_hapus = "DELETE FROM pelanggan WHERE kd_pelanggan = '$kd_hapus'";
    
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data pelanggan berhasil dihapus, Bre!'); window.location='kelola_pelanggan.php';</script>";
    }
}

// ==========================================
// 3. PROSES UBAH DATA PELANGGAN
// ==========================================
if (isset($_POST['edit_pelanggan'])) {
    $kd_pelanggan = $_POST['kd_pelanggan'];
    $nm_pelanggan = $_POST['nm_pelanggan'];
    $alamat       = $_POST['alamat'];

    $query_edit = "UPDATE pelanggan SET nm_pelanggan='$nm_pelanggan', alamat='$alamat' WHERE kd_pelanggan='$kd_pelanggan'";
    if (mysqli_query($koneksi, $query_edit)) {
        echo "<script>alert('Data pelanggan berhasil diupdate, Bre!'); window.location='kelola_pelanggan.php';</script>";
    }
}

// Menyiapkan data kalau tombol Edit diklik
$data_edit = null;
if (isset($_GET['edit'])) {
    $kd_edit = $_GET['edit'];
    $query_get_edit = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE kd_pelanggan = '$kd_edit'");
    $data_edit = mysqli_fetch_assoc($query_get_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan - Sayur Balap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen">

    <nav class="bg-green-600 text-white p-4 shadow-md no-print">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-tighter">SAYUR BALAP </h1>
            <div class="flex flex-wrap items-center gap-4 md:gap-6">
                <a href="kelola_sayur.php" class="font-semibold text-green-100 hover:text-white transition">🥦 Data Sayur</a>
                <a href="kelola_pelanggan.php" class="font-bold border-b-2 border-white pb-1 transition">👥 Data Pelanggan</a>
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
                <?= isset($data_edit) ? '✏️ Edit Data Pelanggan' : '➕ Tambah Pelanggan' ?>
            </h2>
            
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">ID Pelanggan</label>
                    <input type="text" name="kd_pelanggan" 
                           value="<?= isset($data_edit) ? $data_edit['kd_pelanggan'] : '' ?>" 
                           <?= isset($data_edit) ? 'readonly class="w-full px-3 py-2 border bg-gray-100 text-gray-500 rounded-lg outline-none text-sm"' : 'class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"' ?> 
                           placeholder="Contoh: PLG01" required>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Nama Pelanggan</label>
                    <input type="text" name="nm_pelanggan" 
                           value="<?= isset($data_edit) ? $data_edit['nm_pelanggan'] : '' ?>" 
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm" placeholder="Contoh: Budi Santoso" required>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm" placeholder="Contoh: Jl. Merdeka No. 10" required><?= isset($data_edit) ? $data_edit['alamat'] : '' ?></textarea>
                </div>
                
                <?php if(isset($data_edit)): ?>
                    <button type="submit" name="edit_pelanggan" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 rounded-lg transition text-sm shadow">
                        Update Data Pelanggan
                    </button>
                    <a href="kelola_pelanggan.php" class="block text-center mt-2 text-sm text-gray-500 hover:text-gray-800 font-semibold underline">Batal Edit</a>
                <?php else: ?>
                    <button type="submit" name="tambah_pelanggan" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition text-sm shadow">
                        Simpan Pelanggan
                    </button>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl shadow border border-gray-200 md:col-span-2">
            <h2 class="text-xl font-bold text-gray-700 mb-4 tracking-tight border-b pb-2">👥 Daftar Pelanggan Terdaftar</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3">ID Pelanggan</th>
                            <th class="px-4 py-3">Nama Lengkap</th>
                            <th class="px-4 py-3">Alamat</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ambil_data = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                        
                        if (mysqli_num_rows($ambil_data) == 0) {
                            echo "<tr><td colspan='4' class='text-center py-8 text-gray-400 font-medium'>Belum ada data pelanggan, bre. Yuk tambah di panel kiri!</td></tr>";
                        } else {
                            while($row = mysqli_fetch_assoc($ambil_data)) {
                                echo "<tr class='border-b hover:bg-gray-50'>";
                                echo "<td class='px-4 py-3 font-semibold text-gray-700'>".$row['kd_pelanggan']."</td>";
                                echo "<td class='px-4 py-3 font-medium text-gray-900'>".$row['nm_pelanggan']."</td>";
                                echo "<td class='px-4 py-3'>".$row['alamat']."</td>";
                                echo "<td class='px-4 py-3 text-center flex justify-center gap-2'>";
                                
                                echo "<a href='?edit=".$row['kd_pelanggan']."' class='bg-amber-400 hover:bg-amber-500 text-white px-2 py-1 rounded text-xs font-bold transition'>Edit</a>";
                                echo "<a href='?hapus=".$row['kd_pelanggan']."' onclick=\"return confirm('Yakin mau hapus pelanggan ini bre?');\" class='bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs font-bold transition'>Hapus</a>";
                                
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