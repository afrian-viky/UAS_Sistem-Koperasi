<?php
/**
 * API: Get Daftar Anggota
 * Digunakan oleh Sistem Sembako untuk dropdown pilih anggota
 * 
 * Endpoint: GET /api/get_anggota.php
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include '../koneksi.php';

try {
    // Query ambil semua anggota dengan saldo
    $query = "SELECT 
                a.id_anggota, 
                a.nama as nama_anggota, 
                IFNULL(t.saldo, 0) as saldo
              FROM anggota a
              LEFT JOIN tabungan t ON a.id_anggota = t.id_anggota
              ORDER BY a.nama ASC";
    
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        throw new Exception('Query error: ' . mysqli_error($conn));
    }
    
    $anggota = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $anggota[] = [
            'id_anggota' => $row['id_anggota'],
            'nama_anggota' => $row['nama_anggota'],
            'saldo' => (float) $row['saldo']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'total' => count($anggota),
        'data' => $anggota
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>