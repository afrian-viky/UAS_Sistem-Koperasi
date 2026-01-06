<?php
/**
 * API: Get Detail Transaksi Pembelian
 * Endpoint: /api/get_detail_transaksi.php
 * Method: GET
 * 
 * Digunakan oleh Sistem A (Koperasi) untuk mengambil detail item 
 * dari suatu transaksi pembelian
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

// Ambil data pembelian
$query = "SELECT * FROM pembelian WHERE id_pembelian = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pembelian);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Transaksi tidak ditemukan'
    ]);
    exit;
}

$pembelian = $result->fetch_assoc();

// Ambil detail item
$query = "SELECT * FROM detail_pembelian WHERE id_pembelian = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pembelian);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = [
        'id_detail' => $row['id_detail'],
        'id_produk' => $row['id_produk'],
        'nama_produk' => $row['nama_produk'],
        'harga' => floatval($row['harga']),
        'jumlah' => intval($row['jumlah']),
        'subtotal' => floatval($row['subtotal'])
    ];
}

echo json_encode([
    'success' => true,
    'data' => [
        'id_pembelian' => $pembelian['id_pembelian'],
        'id_anggota' => $pembelian['id_anggota'],
        'nama_anggota' => $pembelian['nama_anggota'],
        'tanggal_pembelian' => $pembelian['tanggal_pembelian'],
        'total_belanja' => floatval($pembelian['total_belanja']),
        'status_pembayaran' => $pembelian['status_pembayaran'],
        'nama_kasir' => $pembelian['nama_kasir'],
        'items' => $items
    ]
]);

$conn->close();
?>