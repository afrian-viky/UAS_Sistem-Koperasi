<?php
require_once 'config.php';
require_once 'auth.php';

checkAuth(); // Cek apakah user sudah login

$user = getCurrentUser();
$conn = getDBConnection();

// Ambil statistik
$total_pembelian = $conn->query("SELECT COUNT(*) as total FROM pembelian")->fetch_assoc()['total'];
$total_produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
$total_transaksi = $conn->query("SELECT SUM(total_belanja) as total FROM pembelian")->fetch_assoc()['total'] ?? 0;

// Ambil pembelian terbaru
$query_pembelian = "SELECT * FROM pembelian ORDER BY tanggal_pembelian DESC LIMIT 10";
$result_pembelian = $conn->query($query_pembelian);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir Sembako - Koperasi Dukuh</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2em;
        }

        .user-details h4 {
            color: #333;
            font-size: 1em;
        }

        .user-details p {
            color: #666;
            font-size: 0.85em;
        }

        .btn-logout {
            padding: 10px 25px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .btn-logout:hover {
            background: #c82333;
            transform: scale(1.05);
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 1.1em;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .stat-card h3 {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .stat-card .number {
            color: #667eea;
            font-size: 2.5em;
            font-weight: bold;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .menu-card .icon {
            font-size: 3em;
            margin-bottom: 15px;
        }

        .menu-card h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .menu-card p {
            color: #666;
            font-size: 0.9em;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin-top: 15px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .table-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        table tbody tr:hover {
            background: #f8f9ff;
        }

        .badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h4><?php echo $user['nama']; ?></h4>
                    <p><?php echo ucfirst($user['role']); ?> • <?php echo $user['username']; ?></p>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>

        <div class="header">
            <h1>🏪 Sistem Kasir Sembako</h1>
            <p>Koperasi Dukuh - Aplikasi Transaksi Pembelian</p>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Transaksi</h3>
                <div class="number"><?php echo $total_pembelian; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Produk</h3>
                <div class="number"><?php echo $total_produk; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Penjualan</h3>
                <div class="number" style="font-size: 1.8em;"><?php echo formatRupiah($total_transaksi); ?></div>
            </div>
        </div>

        <div class="menu-container">
            <div class="menu-card" onclick="location.href='pembelian.php'">
                <div class="icon">🛒</div>
                <h3>Buat Pembelian</h3>
                <p>Proses transaksi pembelian anggota</p>
                <a href="pembelian.php" class="btn">Mulai Transaksi</a>
            </div>

            <div class="menu-card" onclick="location.href='laporan.php'">
                <div class="icon">📊</div>
                <h3>Laporan Pembelian</h3>
                <p>Lihat riwayat dan laporan transaksi</p>
                <a href="laporan.php" class="btn">Lihat Laporan</a>
            </div>

            <div class="menu-card" onclick="location.href='produk.php'">
                <div class="icon">📦</div>
                <h3>Kelola Produk</h3>
                <p>Tambah dan kelola produk sembako</p>
                <a href="produk.php" class="btn">Kelola Produk</a>
            </div>

            <?php if ($user['role'] == 'admin'): ?>
            <div class="menu-card" onclick="location.href='register.php'">
                <div class="icon">👥</div>
                <h3>Kelola User</h3>
                <p>Daftarkan kasir/user baru</p>
                <a href="register.php" class="btn">Kelola User</a>
            </div>
            <?php endif; ?>
        </div>

        <div class="table-container">
            <h2 style="margin-bottom: 20px; color: #333;">Transaksi Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Tanggal</th>
                        <th>Total Belanja</th>
                        <th>Kasir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result_pembelian->num_rows > 0):
                        while($row = $result_pembelian->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['id_anggota']; ?></td>
                        <td><?php echo $row['nama_anggota']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pembelian'])); ?></td>
                        <td><?php echo formatRupiah($row['total_belanja']); ?></td>
                        <td><?php echo $row['nama_kasir'] ?? '-'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $row['status_pembayaran'] == 'lunas' ? 'success' : 'warning'; ?>">
                                <?php echo strtoupper($row['status_pembayaran']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                            Belum ada transaksi
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>