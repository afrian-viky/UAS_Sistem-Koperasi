<?php
session_start();
include 'koneksi.php';

// proteksi login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Filter
$filter_anggota = isset($_GET['id_anggota']) ? mysqli_real_escape_string($conn, $_GET['id_anggota']) : '';
$filter_jenis = isset($_GET['jenis']) ? mysqli_real_escape_string($conn, $_GET['jenis']) : '';
$filter_bulan = isset($_GET['bulan']) ? mysqli_real_escape_string($conn, $_GET['bulan']) : date('Y-m');

// Query dengan filter
$query = "SELECT 
            tt.id_transaksi,
            tt.id_anggota,
            a.nama as nama_anggota,
            tt.tanggal,
            tt.jenis,
            tt.jumlah,
            tt.keterangan
          FROM transaksi_tabungan tt
          JOIN anggota a ON tt.id_anggota = a.id_anggota
          WHERE 1=1";

if (!empty($filter_anggota)) {
    $query .= " AND tt.id_anggota = '$filter_anggota'";
}

if (!empty($filter_jenis)) {
    $query .= " AND tt.jenis = '$filter_jenis'";
}

if (!empty($filter_bulan)) {
    $query .= " AND DATE_FORMAT(tt.tanggal, '%Y-%m') = '$filter_bulan'";
}

$query .= " ORDER BY tt.tanggal DESC LIMIT 100";

$result = mysqli_query($conn, $query);

if ($result === false) {
    die("QUERY ERROR: " . mysqli_error($conn));
}

// Ambil daftar anggota untuk filter
$query_anggota = mysqli_query($conn, "SELECT id_anggota, nama FROM anggota ORDER BY nama");

// Statistik
$total_setor = 0;
$total_tarik = 0;
$total_potongan = 0;
$jumlah_transaksi = mysqli_num_rows($result);

mysqli_data_seek($result, 0);
while ($row_temp = mysqli_fetch_assoc($result)) {
    if ($row_temp['jenis'] == 'SETOR') {
        $total_setor += $row_temp['jumlah'];
    } elseif ($row_temp['jenis'] == 'TARIK') {
        $total_tarik += $row_temp['jumlah'];
    } elseif ($row_temp['jenis'] == 'POTONGAN') {
        $total_potongan += $row_temp['jumlah'];
    }
}
mysqli_data_seek($result, 0);

// Daftar bulan untuk filter
$bulan_options = [];
for ($i = 0; $i < 12; $i++) {
    $date = date('Y-m', strtotime("-$i months"));
    $bulan_options[] = $date;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Tabungan</title>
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
            margin: 40px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }

        h2 {
            color: #667eea;
            font-size: 2em;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.4);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            border-radius: 12px;
            color: white;
            text-align: center;
        }

        .stat-card.setor {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        }

        .stat-card.tarik {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .stat-card.potongan {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }

        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 1.8em;
            font-weight: bold;
        }

        .filter-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.9em;
        }

        .form-group select {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        table th {
            color: #fff;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
        }

        table td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        table tbody tr {
            transition: all 0.3s ease;
        }

        table tbody tr:hover {
            background: #f8f9ff;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85em;
            display: inline-block;
        }

        .badge-setor {
            background: #d4edda;
            color: #155724;
        }

        .badge-tarik {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-potongan {
            background: #fff3cd;
            color: #856404;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            h2 {
                font-size: 1.6em;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.85em;
            }

            table th,
            table td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Riwayat Transaksi Tabungan</h2>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-value"><?= $jumlah_transaksi ?></div>
        </div>
        <div class="stat-card setor">
            <div class="stat-label">Total Setor</div>
            <div class="stat-value" style="font-size: 1.4em;">Rp <?= number_format($total_setor, 0, ',', '.') ?></div>
        </div>
        <div class="stat-card tarik">
            <div class="stat-label">Total Tarik</div>
            <div class="stat-value" style="font-size: 1.4em;">Rp <?= number_format($total_tarik, 0, ',', '.') ?></div>
        </div>
        <div class="stat-card potongan">
            <div class="stat-label">Total Potongan</div>
            <div class="stat-value" style="font-size: 1.4em;">Rp <?= number_format($total_potongan, 0, ',', '.') ?></div>
        </div>
    </div>

    <div class="filter-section">
        <form method="GET" class="filter-grid">
            <div class="form-group">
                <label>Anggota</label>
                <select name="id_anggota">
                    <option value="">Semua Anggota</option>
                    <?php while ($anggota = mysqli_fetch_assoc($query_anggota)): ?>
                    <option value="<?= $anggota['id_anggota'] ?>" <?= $filter_anggota == $anggota['id_anggota'] ? 'selected' : '' ?>>
                        <?= $anggota['id_anggota'] ?> - <?= htmlspecialchars($anggota['nama']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Transaksi</label>
                <select name="jenis">
                    <option value="">Semua Jenis</option>
                    <option value="SETOR" <?= $filter_jenis == 'SETOR' ? 'selected' : '' ?>>Setor</option>
                    <option value="TARIK" <?= $filter_jenis == 'TARIK' ? 'selected' : '' ?>>Tarik</option>
                    <option value="POTONGAN" <?= $filter_jenis == 'POTONGAN' ? 'selected' : '' ?>>Potongan Sembako</option>
                </select>
            </div>

            <div class="form-group">
                <label>Bulan</label>
                <select name="bulan">
                    <?php foreach ($bulan_options as $bulan): ?>
                    <option value="<?= $bulan ?>" <?= $filter_bulan == $bulan ? 'selected' : '' ?>>
                        <?= date('F Y', strtotime($bulan)) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn">Filter</button>
            </div>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>ID Anggota</th>
                    <th>Nama Anggota</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($jumlah_transaksi > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $badge_class = 'badge-' . strtolower($row['jenis']);
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td><strong><?= $row['id_anggota'] ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                    <td>
                        <span class="badge <?= $badge_class ?>">
                            <?= $row['jenis'] ?>
                        </span>
                    </td>
                    <td>
                        <strong>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></strong>
                    </td>
                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="7" class="no-data">Tidak ada transaksi ditemukan</td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>