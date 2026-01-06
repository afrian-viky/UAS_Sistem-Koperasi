<?php
require_once 'config.php';
require_once 'auth.php';

checkAuth();

$conn = getDBConnection();

$id_pembelian = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data pembelian
$query = "SELECT * FROM pembelian WHERE id_pembelian = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pembelian);
$stmt->execute();
$pembelian = $stmt->get_result()->fetch_assoc();

if (!$pembelian) {
    header("Location: laporan.php");
    exit;
}

// Ambil detail pembelian
$query = "SELECT * FROM detail_pembelian WHERE id_pembelian = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pembelian);
$stmt->execute();
$result_detail = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian #<?php echo $id_pembelian; ?></title>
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
            max-width: 900px;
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

        .info-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
        }

        .table-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
            margin-bottom: 30px;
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

        .total-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: right;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 1.1em;
        }

        .total-row.grand-total {
            border-top: 2px solid #667eea;
            margin-top: 10px;
            padding-top: 15px;
            font-weight: bold;
            font-size: 1.5em;
            color: #667eea;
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

        .btn-print {
            padding: 12px 30px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-print:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        @media print {
            body {
                background: white;
            }
            .header, .btn-back, .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📄 Detail Pembelian #<?php echo $id_pembelian; ?></h1>
            <a href="laporan.php" class="btn-back">Kembali</a>
        </div>

        <div class="info-card">
            <h2 style="margin-bottom: 20px; color: #333;">Informasi Pembelian</h2>
            <div class="info-row">
                <div class="info-label">ID Pembelian</div>
                <div class="info-value"><?php echo $pembelian['id_pembelian']; ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Pembelian</div>
                <div class="info-value"><?php echo formatTanggal($pembelian['tanggal_pembelian']); ?> - <?php echo date('H:i', strtotime($pembelian['tanggal_pembelian'])); ?> WIB</div>
            </div>
            <div class="info-row">
                <div class="info-label">ID Anggota</div>
                <div class="info-value"><?php echo $pembelian['id_anggota']; ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Nama Anggota</div>
                <div class="info-value"><?php echo $pembelian['nama_anggota']; ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Pembayaran</div>
                <div class="info-value">
                    <span class="badge badge-success"><?php echo strtoupper($pembelian['status_pembayaran']); ?></span>
                </div>
            </div>
        </div>

        <div class="table-container">
            <h2 style="margin-bottom: 20px; color: #333;">Detail Produk</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($detail = $result_detail->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $detail['nama_produk']; ?></td>
                        <td><?php echo formatRupiah($detail['harga']); ?></td>
                        <td><?php echo $detail['jumlah']; ?></td>
                        <td><?php echo formatRupiah($detail['subtotal']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="total-section">
            <div class="total-row grand-total">
                <span>TOTAL BELANJA</span>
                <span><?php echo formatRupiah($pembelian['total_belanja']); ?></span>
            </div>
            <button onclick="window.print()" class="btn-print">Cetak Struk</button>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>