<?php
require_once 'config.php';
require_once 'auth.php';

checkAuth();

$conn = getDBConnection();

// Filter
$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// Query pembelian dengan filter
$query = "SELECT p.*, 
          (SELECT COUNT(*) FROM detail_pembelian WHERE id_pembelian = p.id_pembelian) as jumlah_item 
          FROM pembelian p WHERE 1=1";

if (!empty($filter_anggota)) {
    $query .= " AND p.id_anggota LIKE '%" . $conn->real_escape_string($filter_anggota) . "%'";
}

if (!empty($filter_bulan)) {
    $query .= " AND DATE_FORMAT(p.tanggal_pembelian, '%Y-%m') = '" . $conn->real_escape_string($filter_bulan) . "'";
}

$query .= " ORDER BY p.tanggal_pembelian DESC";
$result = $conn->query($query);

// Statistik
$total_transaksi = 0;
$total_nilai = 0;

if ($result->num_rows > 0) {
    $result->data_seek(0);
    while($row = $result->fetch_assoc()) {
        $total_transaksi++;
        $total_nilai += $row['total_belanja'];
    }
    $result->data_seek(0);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembelian Sembako</title>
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
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 2em;
        }

        .btn-back {
            padding: 10px 25px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: scale(1.05);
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

        .filter-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
        }

        .btn-filter {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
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

        .btn-detail {
            padding: 8px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.9em;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-detail:hover {
            background: #218838;
            transform: scale(1.05);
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Laporan Pembelian Sembako</h1>
            <a href="index.php" class="btn-back">Kembali</a>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Transaksi</h3>
                <div class="number"><?php echo $total_transaksi; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Nilai Pembelian</h3>
                <div class="number" style="font-size: 1.8em;"><?php echo formatRupiah($total_nilai); ?></div>
            </div>
            <div class="stat-card">
                <h3>Rata-rata Transaksi</h3>
                <div class="number" style="font-size: 1.5em;">
                    <?php echo $total_transaksi > 0 ? formatRupiah($total_nilai / $total_transaksi) : 'Rp 0'; ?>
                </div>
            </div>
        </div>

        <div class="filter-container">
            <h3 style="margin-bottom: 20px; color: #333;">Filter Laporan</h3>
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label>ID Anggota</label>
                    <input type="text" name="id_anggota" placeholder="Cari berdasarkan ID Anggota" value="<?php echo htmlspecialchars($filter_anggota); ?>">
                </div>
                <div class="form-group">
                    <label>Bulan</label>
                    <input type="month" name="bulan" value="<?php echo $filter_bulan; ?>">
                </div>
                <button type="submit" class="btn-filter">Filter</button>
            </form>
        </div>

        <div class="table-container">
            <h2 style="margin-bottom: 20px; color: #333;">Data Pembelian</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pembelian</th>
                        <th>Tanggal</th>
                        <th>ID Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Jumlah Item</th>
                        <th>Total Belanja</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['id_pembelian']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pembelian'])); ?></td>
                        <td><?php echo $row['id_anggota']; ?></td>
                        <td><?php echo $row['nama_anggota']; ?></td>
                        <td><?php echo $row['jumlah_item']; ?> item</td>
                        <td><?php echo formatRupiah($row['total_belanja']); ?></td>
                        <td>
                            <span class="badge badge-success">
                                <?php echo strtoupper($row['status_pembayaran']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="detail_pembelian.php?id=<?php echo $row['id_pembelian']; ?>" class="btn-detail">Detail</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 30px; color: #999;">
                            Tidak ada data pembelian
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