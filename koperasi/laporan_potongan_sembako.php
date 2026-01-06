<?php
session_start();
include 'koneksi.php';

// Proteksi login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// URL API Sistem Sembako
$API_SEMBAKO_URL = "http://localhost/UAS/Sistem_Pembelian_Sembako/api/";

// Filter bulan
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// Panggil API Sistem Sembako untuk ambil laporan potongan
$api_url = $API_SEMBAKO_URL . "get_laporan_potongan.php?bulan=" . urlencode($bulan);

// Gunakan cURL untuk request API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = null;
$error = null;

if ($http_code == 200 && $response) {
    $data = json_decode($response, true);
    if (!$data || !isset($data['success'])) {
        $error = "Format response API tidak valid";
    } elseif (!$data['success']) {
        $error = $data['message'] ?? "Gagal mengambil data";
    }
} else {
    $error = "Tidak dapat terhubung ke API Sistem Sembako. Pastikan sistem sembako sudah running!";
}

// Ambil daftar bulan untuk filter
$bulan_options = [];
for ($i = 0; $i < 12; $i++) {
    $date = date('Y-m', strtotime("-$i months"));
    $bulan_options[$date] = date('F Y', strtotime($date));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Potongan Tabungan - Pembelian Sembako</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #333;
            border-bottom: 3px solid #2ecc71;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .filter-box {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .filter-box label {
            font-weight: bold;
            color: #555;
        }

        .filter-box select {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .btn {
            padding: 8px 20px;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #27ae60;
        }

        .btn-back {
            background: #555;
        }

        .btn-back:hover {
            background: #333;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .stat-card h4 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background: #2ecc71;
            color: white;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #667eea;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <div>
            <a href="dashboard.php" class="btn btn-back">Kembali ke Dashboard</a>
            <!-- <a href="<?= $API_SEMBAKO_URL ?>" target="_blank" class="btn" style="margin-left: 10px;">Test API Sembako</a> -->
        </div>
        
        <form method="GET" class="filter-box">
            <label>Pilih Bulan:</label>
            <select name="bulan" onchange="this.form.submit()">
                <?php foreach ($bulan_options as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value == $bulan ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <h2>Laporan Potongan Tabungan - Pembelian Sembako</h2>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <strong>Error:</strong> <?= htmlspecialchars($error) ?>
        </div>
    <?php else: ?>
        
        <div class="alert alert-info">
            <strong>Info:</strong> Data diambil dari Sistem Sembako melalui REST API
        </div>

        <?php if ($data && $data['success']): ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Periode</h4>
                    <div class="number"><?= date('F Y', strtotime($data['periode'])) ?></div>
                </div>
                <div class="stat-card">
                    <h4>Total Anggota Berbelanja</h4>
                    <div class="number"><?= $data['total_anggota'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <h4>Total Transaksi</h4>
                    <div class="number"><?= $data['grand_total_transaksi'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <h4>Total Potongan</h4>
                    <div class="number">Rp <?= number_format($data['grand_total_potongan'] ?? 0, 0, ',', '.') ?></div>
                </div>
            </div>

            <?php if (!empty($data['data'])): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Total Transaksi</th>
                            <th>Total Potongan</th>
                            <th>Transaksi Pertama</th>
                            <th>Transaksi Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($data['data'] as $row): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['id_anggota']) ?></td>
                            <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                            <td><?= $row['total_transaksi'] ?> kali</td>
                            <td><strong>Rp <?= number_format($row['total_potongan'], 0, ',', '.') ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['transaksi_pertama'])) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['transaksi_terakhir'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    Tidak ada transaksi pembelian sembako untuk periode ini
                </div>
            <?php endif; ?>

        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>