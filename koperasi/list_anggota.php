<?php
session_start();
include 'koneksi.php';

// proteksi login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// ambil data anggota + saldo
$query = mysqli_query($conn, "
    SELECT a.id_anggota, a.nama, a.alamat, a.no_hp, IFNULL(t.saldo,0) AS saldo
    FROM anggota a
    LEFT JOIN tabungan t ON a.id_anggota = t.id_anggota
    ORDER BY CAST(a.id_anggota AS UNSIGNED) ASC
");

if ($query === false) {
    die("QUERY ERROR: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Anggota Koperasi</title>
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

        .btn-action {
            padding: 8px 18px;
            font-size: 0.9em;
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
            transform: scale(1.01);
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-saldo {
            background: #e8f4f8;
            color: #667eea;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 2em;
            font-weight: bold;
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

            table {
                font-size: 0.9em;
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
        <h2>List Anggota Koperasi</h2>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>

    <?php
    $total_anggota = mysqli_num_rows($query);
    $total_saldo = 0;
    
    // Hitung total saldo
    mysqli_data_seek($query, 0);
    while ($row_temp = mysqli_fetch_assoc($query)) {
        $total_saldo += $row_temp['saldo'];
    }
    mysqli_data_seek($query, 0);
    ?>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Anggota</div>
            <div class="stat-value"><?= $total_anggota ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Saldo Tabungan</div>
            <div class="stat-value" style="font-size: 1.5em;">Rp <?= number_format($total_saldo, 0, ',', '.') ?></div>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID Anggota</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Saldo Tabungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($total_anggota > 0) {
                    while ($row = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><strong><?= $row['id_anggota'] ?></strong></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['no_hp'] ?: '-') ?></td>
                    <td>
                        <span class="badge-saldo">Rp <?= number_format($row['saldo'], 0, ',', '.') ?></span>
                    </td>
                    <td>
                        <a class="btn btn-action" href="edit_anggota.php?id=<?= urlencode($row['id_anggota']) ?>">Edit</a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="6" class="no-data">Belum ada data anggota</td>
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