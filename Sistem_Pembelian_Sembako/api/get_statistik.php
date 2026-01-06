<?php
/**
 * API: Get Statistik Penjualan
 * Endpoint: /api/get_statistik.php
 * Method: GET
 * 
 * Digunakan oleh Sistem A (Koperasi) untuk mengambil statistik
 * penjualan sembako (opsional untuk dashboard koperasi)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';

$conn = getDBConnection();

// Parameter periode (opsional)
$periode = isset($_GET['periode']) ? $_GET['periode'] : 'bulan_ini'; // bulan_ini, tahun_ini, semua

$filter_tanggal = "";
switch ($periode) {
    case 'hari_ini':
        $filter_tanggal = "AND DATE(tanggal_pembelian) = CURDATE()";
        break;
    case 'bulan_ini':
        $filter_tanggal = "AND DATE_FORMAT(tanggal_pembelian, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')";
        break;
    case 'tahun_ini':
        $filter_tanggal = "AND YEAR(tanggal_pembelian) = YEAR(NOW())";
        break;
    default:
        $filter_tanggal = "";
}

// Total transaksi dan penjualan
$query = "SELECT 
            COUNT(*) as total_transaksi,
            SUM(total_belanja) as total_penjualan,
            AVG(total_belanja) as rata_rata_transaksi
          FROM pembelian 
          WHERE 1=1 $filter_tanggal";

$result = $conn->query($query);
$stats = $result->fetch_assoc();

// Total anggota yang berbelanja
$query = "SELECT COUNT(DISTINCT id_anggota) as total_anggota 
          FROM pembelian 
          WHERE 1=1 $filter_tanggal";

$result = $conn->query($query);
$anggota = $result->fetch_assoc();

// Produk terlaris
$query = "SELECT 
            dp.nama_produk,
            SUM(dp.jumlah) as total_terjual,
            SUM(dp.subtotal) as total_nilai
          FROM detail_pembelian dp
          JOIN pembelian p ON dp.id_pembelian = p.id_pembelian
          WHERE 1=1 $filter_tanggal
          GROUP BY dp.nama_produk
          ORDER BY total_terjual DESC
          LIMIT 5";

$result = $conn->query($query);
$produk_terlaris = [];

while ($row = $result->fetch_assoc()) {
    $produk_terlaris[] = [
        'nama_produk' => $row['nama_produk'],
        'total_terjual' => intval($row['total_terjual']),
        'total_nilai' => floatval($row['total_nilai'])
    ];
}

echo json_encode([
    'success' => true,
    'periode' => $periode,
    'statistik' => [
        'total_transaksi' => intval($stats['total_transaksi']),
        'total_penjualan' => floatval($stats['total_penjualan'] ?? 0),
        'rata_rata_transaksi' => floatval($stats['rata_rata_transaksi'] ?? 0),
        'total_anggota_berbelanja' => intval($anggota['total_anggota'])
    ],
    'produk_terlaris' => $produk_terlaris
]);

$conn->close();
?>