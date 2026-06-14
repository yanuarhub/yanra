<?php
session_start();
// Gembok halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil ID User (Kasir) dari session login tadi
$id_user = $_SESSION['nama_user'];

// ==========================================
// LOGIKA PROSES TRANSAKSI (KASIR)
// ==========================================
if (isset($_POST['simpan_transaksi'])) {
    $no_nota      = $_POST['no_nota'];
    $tgl_nota     = $_POST['tgl_nota'];
    $kd_pelanggan = $_POST['kd_pelanggan'];
    $kd_barang    = $_POST['kd_barang'];
    $jumlah       = $_POST['jumlah'];

    // 1. Ambil data harga dan stok sayur dari database berdasarkan pilihan
    $cek_barang = mysqli_query($koneksi, "SELECT harga, stok FROM barang WHERE kd_barang = '$kd_barang'");
    $data_barang = mysqli_fetch_assoc($cek_barang);
    
    $harga_sayur = $data_barang['harga'];
    $stok_sekarang = $data_barang['stok'];

    // 2. Validasi: Apakah stoknya cukup?
    if ($jumlah > $stok_sekarang) {
        echo "<script>alert('Gagal, bre! Stok sayur gak cukup. Sisa stok cuma: $stok_sekarang');</script>";
    } else {
        // 3. Kalau stok aman, hitung total harga
        $total_harga = $harga_sayur * $jumlah;

        // 4. Simpan ke tabel Jual (Transaksi)
        $query_jual = "INSERT INTO jual (no_nota, tgl_nota, kd_pelanggan, id_user, kd_barang, harga, jumlah, total) 
                       VALUES ('$no_nota', '$tgl_nota', '$kd_pelanggan', '$id_user', '$kd_barang', '$harga_sayur', '$jumlah', '$total_harga')";
        
        if (mysqli_query($koneksi, $query_jual)) {
            // 5. Update (Kurangi) stok sayur di tabel Barang
            $sisa_stok = $stok_sekarang - $jumlah;
            mysqli_query($koneksi, "UPDATE barang SET stok = '$sisa_stok' WHERE kd_barang = '$kd_barang'");
            
            echo "<script>alert('Mantap! Transaksi berhasil dan stok otomatis berkurang.'); window.location='transaksi.php';</script>";
        } else {
            echo "<script>alert('Waduh, transaksi gagal disimpan!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Sayur Balap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen">

    <nav class="bg-green-600 text-white p-4 shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-tighter">SAYUR BALAP </h1>
            <div class="flex items-center gap-6">
                <a href="kelola_sayur.php" class="font-semibold text-green-100 hover:text-white transition">🥦 Data Sayur</a>
                <a href="kelola_pelanggan.php" class="font-semibold text-green-100 hover:text-white transition">👥 Data Pelanggan</a>
                <a href="transaksi.php" class="font-bold border-b-2 border-white pb-1 transition">🛒 Kasir (Transaksi)</a>
                <a href="laporan.php" class="font-semibold text-green-100 hover:text-white transition">📊 Laporan</a>
                
                <span class="text-sm font-semibold bg-green-700 px-3 py-1 rounded-full ml-4">🧑‍💻 Kasir: <?= $id_user ?></span>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg text-sm font-bold transition">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-xl shadow border border-gray-200 h-fit">
            <h2 class="text-xl font-bold text-gray-700 mb-4 tracking-tight border-b pb-2">🛒 Form Pembelian</h2>
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Nomor Nota</label>
                    <input type="text" name="no_nota" value="TRX-<?= time() ?>" readonly class="w-full px-3 py-2 border bg-gray-100 text-gray-500 rounded-lg outline-none text-sm font-mono">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Tanggal Beli</label>
                    <input type="date" name="tgl_nota" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" required>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Pilih Pelanggan</label>
                    <select name="kd_pelanggan" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" required>
                        <option value="" disabled selected>-- Siapa yang beli? --</option>
                        <?php
                        $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                        while($p = mysqli_fetch_assoc($pelanggan)){
                            echo "<option value='".$p['kd_pelanggan']."'>".$p['nm_pelanggan']." (".$p['kd_pelanggan'].")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Pilih Sayur</label>
                    <select name="kd_barang" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" required>
                        <option value="" disabled selected>-- Beli sayur apa? --</option>
                        <?php
                        $sayur = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
                        while($s = mysqli_fetch_assoc($sayur)){
                            echo "<option value='".$s['kd_barang']."'>".$s['nm_barang']." - Rp ".number_format($s['harga'],0,',','.')." (Sisa: ".$s['stok'].")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-1">Jumlah Beli</label>
                    <input type="number" name="jumlah" min="1" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm" placeholder="Contoh: 2" required>
                </div>
                <button type="submit" name="simpan_transaksi" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 rounded-lg transition text-sm shadow">
                    Proses Pembayaran
                </button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl shadow border border-gray-200 md:col-span-2">
            <h2 class="text-xl font-bold text-gray-700 mb-4 tracking-tight border-b pb-2">📋 Riwayat Penjualan</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3">No. Nota</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Sayur</th>
                            <th class="px-4 py-3 text-center">Jml</th>
                            <th class="px-4 py-3">Total (Rp)</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_riwayat = "SELECT j.no_nota, j.tgl_nota, p.nm_pelanggan, b.nm_barang, j.jumlah, j.total 
                                          FROM jual j 
                                          INNER JOIN pelanggan p ON j.kd_pelanggan = p.kd_pelanggan 
                                          INNER JOIN barang b ON j.kd_barang = b.kd_barang 
                                          ORDER BY j.tgl_nota DESC, j.no_nota DESC";
                        $riwayat = mysqli_query($koneksi, $query_riwayat);
                        if (mysqli_num_rows($riwayat) == 0) {
                            echo "<tr><td colspan='7' class='text-center py-8 text-gray-400 font-medium'>Belum ada transaksi, bre. Ayo jualan!</td></tr>";
                        } else {
                            while($row = mysqli_fetch_assoc($riwayat)) {
                                echo "<tr class='border-b hover:bg-gray-50'>
                                        <td class='px-4 py-3 font-semibold text-gray-700'>".$row['no_nota']."</td>
                                        <td class='px-4 py-3'>".$row['tgl_nota']."</td>
                                        <td class='px-4 py-3'>".$row['nm_pelanggan']."</td>
                                        <td class='px-4 py-3 font-medium text-gray-900'>".$row['nm_barang']."</td>
                                        <td class='px-4 py-3 text-center'>".$row['jumlah']."</td>
                                        <td class='px-4 py-3 text-indigo-600 font-bold'>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                                        <td class='px-4 py-3 text-center'>
                                            <a href='cetak_nota.php?nota=".$row['no_nota']."' target='_blank' class='bg-gray-700 hover:bg-gray-900 text-white px-3 py-1 rounded text-xs font-bold transition'>🖨️ Cetak</a>
                                        </td>
                                      </tr>";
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