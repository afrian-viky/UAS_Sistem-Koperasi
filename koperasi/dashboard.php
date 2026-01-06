<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Koperasi</title>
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
            margin: 40px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }

        .header h1 {
            color: #667eea;
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .header p {
            color: #999;
            font-size: 1em;
        }

        .section-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 600;
            font-size: 1.1em;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .menu-item {
            display: block;
            padding: 18px 20px;
            background: #f8f9fa;
            text-decoration: none;
            color: #333;
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            font-weight: 500;
        }

        .menu-item:hover {
            background: #667eea;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            border-color: #667eea;
        }

        /* .menu-item.highlight {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }

        .menu-item.highlight:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }*/

        .menu-item.logout {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: #fff;
            font-weight: 600;
        }

        .menu-item.logout:hover {
            background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        .logout-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }

            .header h1 {
                font-size: 1.8em;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Dashboard Admin Koperasi</h1>
        <p>Sistem Manajemen Koperasi Dukuh</p>
    </div>

    <div class="section-title">Manajemen Anggota</div>
    <div class="menu-grid">
        <a href="tambah_anggota.php" class="menu-item">Tambah Anggota</a>
        <a href="list_anggota.php" class="menu-item">List Anggota</a>
    </div>

    <div class="section-title">Manajemen Tabungan</div>
    <div class="menu-grid">
        <a href="setor_tabungan.php" class="menu-item">Setor Tabungan</a>
        <a href="tarik_tabungan.php" class="menu-item">Tarik Tabungan</a>
        <a href="laporan_saldo.php" class="menu-item">Laporan Saldo</a>
        <a href="riwayat_transaksi.php" class="menu-item">Riwayat Transaksi</a>
    </div>

    <div class="section-title">Integrasi dengan Sistem Sembako</div>
    <div class="menu-grid">
        <a href="laporan_potongan_sembako.php" class="menu-item">Laporan Potongan Pembelian Sembako</a>
        <!-- <a href="api/" class="menu-item">API Testing Dashboard</a> -->
    </div>

    <div class="logout-section">
        <a href="logout.php" class="menu-item logout">Logout</a>
    </div>
</div>

</body>
</html>