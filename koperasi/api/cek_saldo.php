<?php
/**
 * API: Cek Saldo Anggota
 * Digunakan oleh Sistem Sembako untuk validasi saldo sebelum transaksi
 * 
 * Endpoint: GET /api/cek_saldo.php?id_anggota={id}
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include '../koneksi.php';

try {
    // Validasi parameter
    if (!isset($_GET['id_anggota'])) {
        throw new Exception('Parameter id_anggota diperlukan');
    }
    
    $id_anggota = mysqli_real_escape_string($conn, $_GET['id_anggota']);
    
    // Query cek saldo
    $query = "SELECT 
                a.id_anggota, 
                a.nama as nama_anggota, 
                IFNULL(t.saldo, 0) as saldo
              FROM anggota a
              LEFT JOIN tabungan t ON a.id_anggota = t.id_anggota
              WHERE a.id_anggota = '$id_anggota'";
    
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        throw new Exception('Query error: ' . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'id_anggota' => $data['id_anggota'],
                'nama_anggota' => $data['nama_anggota'],
                'saldo' => (float) $data['saldo']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Anggota tidak ditemukan'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>