<?php
/**
 * API: Get Transaksi Pembelian
 * Endpoint: /api/get_transaksi.php
 * Method: GET
 * 
 * Digunakan oleh Sistem A (Koperasi) untuk mengambil data transaksi pembelian
 * agar bisa ditampilkan di laporan potongan tabungan
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';

$conn = getDBConnection();

// Ambil parameter filter (opsional)
$id_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : null;
$tanggal_mulai = isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : null;
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : null;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;

// Build query dengan filter
$query = "SELECT 
            p.id_pembelian,
            p.id_anggota,
            p.nama_anggota,
            p.tanggal_pembelian,
            p.total_belanja,
            p.status_pembayaran,
            p.nama_kasir,
            (SELECT COUNT(*) FROM detail_pembelian WHERE id_pembelian = p.id_pembelian) as jumlah_item
          FROM pembelian p 
          WHERE 1=1";

// Filter berdasarkan anggota
if ($id_anggota) {
    $query .= " AND p.id_anggota = '" . $conn->real_escape_string($id_anggota) . "'";
}

// Filter berdasarkan tanggal
if ($tanggal_mulai) {
    $query .= " AND DATE(p.tanggal_pembelian) >= '" . $conn->real_escape_string($tanggal_mulai) . "'";
}

if ($tanggal_akhir) {
    $query .= " AND DATE(p.tanggal_pembelian) <= '" . $conn->real_escape_string($tanggal_akhir) . "'";
}

$query .= " ORDER BY p.tanggal_pembelian DESC LIMIT ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $limit);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    $transaksi = [];
    
    while ($row = $result->fetch_assoc()) {
        $transaksi[] = [
            'id_pembelian' => $row['id_pembelian'],
            'id_anggota' => $row['id_anggota'],
            'nama_anggota' => $row['nama_anggota'],
            'tanggal_pembelian' => $row['tanggal_pembelian'],
            'total_belanja' => floatval($row['total_belanja']),
            'status_pembayaran' => $row['status_pembayaran'],
            'nama_kasir' => $row['nama_kasir'],
            'jumlah_item' => intval($row['jumlah_item'])
        ];
    }
    
    echo json_encode([
        'success' => true,
        'total' => count($transaksi),
        'data' => $transaksi
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal mengambil data transaksi'
    ]);
}

$conn->close();
?>