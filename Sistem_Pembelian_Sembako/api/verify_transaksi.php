<?php
/**
 * API: Verify Transaksi
 * Endpoint: /api/verify_transaksi.php
 * Method: GET
 * 
 * Digunakan oleh Sistem A (Koperasi) untuk memverifikasi apakah
 * suatu transaksi pembelian benar-benar ada di sistem sembako
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';

$conn = getDBConnection();

// Parameter ID Pembelian (required)
if (!isset($_GET['id_pembelian'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Parameter id_pembelian diperlukan'
    ]);
    exit;
}

$id_pembelian = intval($_GET['id_pembelian']);

// Cek apakah transaksi ada
$query = "SELECT 
            id_pembelian,
            id_anggota,
            nama_anggota,
            tanggal_pembelian,
            total_belanja,
            status_pembayaran,
            nama_kasir
          FROM pembelian 
          WHERE id_pembelian = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pembelian);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $transaksi = $result->fetch_assoc();
    
    echo json_encode([
        'success' => true,
        'exists' => true,
        'data' => [
            'id_pembelian' => $transaksi['id_pembelian'],
            'id_anggota' => $transaksi['id_anggota'],
            'nama_anggota' => $transaksi['nama_anggota'],
            'tanggal_pembelian' => $transaksi['tanggal_pembelian'],
            'total_belanja' => floatval($transaksi['total_belanja']),
            'status_pembayaran' => $transaksi['status_pembayaran'],
            'nama_kasir' => $transaksi['nama_kasir']
        ]
    ]);
} else {
    echo json_encode([
        'success' => true,
        'exists' => false,
        'message' => 'Transaksi tidak ditemukan'
    ]);
}

$conn->close();
?>