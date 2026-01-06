<?php
/**
 * API: Get Laporan Potongan per Anggota
 * Endpoint: /api/get_laporan_potongan.php
 * Method: GET
 * 
 * Digunakan oleh Sistem A (Koperasi) untuk mengambil ringkasan
 * potongan tabungan per anggota untuk periode tertentu
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';

$conn = getDBConnection();

// Parameter filter (opsional)
$id_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : null;
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m'); // Format: YYYY-MM
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query untuk ringkasan per anggota
if ($id_anggota) {
    // Laporan untuk 1 anggota spesifik
    $query = "SELECT 
                p.id_anggota,
                p.nama_anggota,
                COUNT(p.id_pembelian) as total_transaksi,
                SUM(p.total_belanja) as total_potongan,
                MIN(p.tanggal_pembelian) as transaksi_pertama,
                MAX(p.tanggal_pembelian) as transaksi_terakhir
              FROM pembelian p
              WHERE p.id_anggota = ? 
              AND DATE_FORMAT(p.tanggal_pembelian, '%Y-%m') = ?
              GROUP BY p.id_anggota, p.nama_anggota";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $id_anggota, $bulan);
} else {
    // Laporan untuk semua anggota
    $query = "SELECT 
                p.id_anggota,
                p.nama_anggota,
                COUNT(p.id_pembelian) as total_transaksi,
                SUM(p.total_belanja) as total_potongan,
                MIN(p.tanggal_pembelian) as transaksi_pertama,
                MAX(p.tanggal_pembelian) as transaksi_terakhir
              FROM pembelian p
              WHERE DATE_FORMAT(p.tanggal_pembelian, '%Y-%m') = ?
              GROUP BY p.id_anggota, p.nama_anggota
              ORDER BY total_potongan DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $bulan);
}

$stmt->execute();
$result = $stmt->get_result();

$laporan = [];
$grand_total_transaksi = 0;
$grand_total_potongan = 0;

while ($row = $result->fetch_assoc()) {
    $laporan[] = [
        'id_anggota' => $row['id_anggota'],
        'nama_anggota' => $row['nama_anggota'],
        'total_transaksi' => intval($row['total_transaksi']),
        'total_potongan' => floatval($row['total_potongan']),
        'transaksi_pertama' => $row['transaksi_pertama'],
        'transaksi_terakhir' => $row['transaksi_terakhir']
    ];
    
    $grand_total_transaksi += intval($row['total_transaksi']);
    $grand_total_potongan += floatval($row['total_potongan']);
}

echo json_encode([
    'success' => true,
    'periode' => $bulan,
    'total_anggota' => count($laporan),
    'grand_total_transaksi' => $grand_total_transaksi,
    'grand_total_potongan' => $grand_total_potongan,
    'data' => $laporan
]);

$conn->close();
?>