<?php
/**
 * API: Kurangi Saldo Anggota
 * Digunakan oleh Sistem Sembako untuk potong saldo setelah pembelian
 * 
 * Endpoint: POST /api/kurangi_saldo.php
 * Body: {
 *   "id_anggota": "1",
 *   "jumlah": 50000,
 *   "keterangan": "Pembelian sembako #123"
 * }
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../koneksi.php';

try {
    // Ambil data JSON dari request body
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validasi input
    if (!isset($input['id_anggota']) || !isset($input['jumlah'])) {
        throw new Exception('Parameter id_anggota dan jumlah diperlukan');
    }
    
    $id_anggota = mysqli_real_escape_string($conn, $input['id_anggota']);
    $jumlah = (float) $input['jumlah'];
    $keterangan = isset($input['keterangan']) ? mysqli_real_escape_string($conn, $input['keterangan']) : 'Pembelian sembako';
    
    // Validasi jumlah
    if ($jumlah <= 0) {
        throw new Exception('Jumlah harus lebih dari 0');
    }
    
    // Cek saldo anggota
    $query_cek = "SELECT t.saldo, a.nama 
                  FROM tabungan t
                  JOIN anggota a ON t.id_anggota = a.id_anggota
                  WHERE t.id_anggota = '$id_anggota'";
    
    $result_cek = mysqli_query($conn, $query_cek);
    
    if (!$result_cek) {
        throw new Exception('Query error: ' . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($result_cek) === 0) {
        throw new Exception('Anggota tidak ditemukan');
    }
    
    $data = mysqli_fetch_assoc($result_cek);
    $saldo_sebelum = (float) $data['saldo'];
    $nama_anggota = $data['nama'];
    
    // Validasi saldo cukup
    if ($saldo_sebelum < $jumlah) {
        echo json_encode([
            'success' => false,
            'message' => 'Saldo tidak mencukupi',
            'data' => [
                'saldo_tersedia' => $saldo_sebelum,
                'jumlah_diminta' => $jumlah,
                'kekurangan' => $jumlah - $saldo_sebelum
            ]
        ]);
        exit;
    }
    
    // Mulai transaksi
    mysqli_begin_transaction($conn);
    
    // Update saldo
    $query_update = "UPDATE tabungan 
                     SET saldo = saldo - $jumlah 
                     WHERE id_anggota = '$id_anggota'";
    
    if (!mysqli_query($conn, $query_update)) {
        throw new Exception('Gagal update saldo: ' . mysqli_error($conn));
    }
    
    // Insert transaksi tabungan
    $query_insert = "INSERT INTO transaksi_tabungan 
                     (id_anggota, tanggal, jenis, jumlah, keterangan) 
                     VALUES ('$id_anggota', NOW(), 'POTONGAN', $jumlah, '$keterangan')";
    
    if (!mysqli_query($conn, $query_insert)) {
        throw new Exception('Gagal insert transaksi: ' . mysqli_error($conn));
    }
    
    // Commit transaksi
    mysqli_commit($conn);
    
    $saldo_setelah = $saldo_sebelum - $jumlah;
    
    echo json_encode([
        'success' => true,
        'message' => 'Saldo berhasil dikurangi',
        'data' => [
            'id_anggota' => $id_anggota,
            'nama_anggota' => $nama_anggota,
            'saldo_sebelum' => $saldo_sebelum,
            'jumlah_dikurangi' => $jumlah,
            'saldo_setelah' => $saldo_setelah
        ]
    ]);
    
} catch (Exception $e) {
    // Rollback jika ada error
    mysqli_rollback($conn);
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>