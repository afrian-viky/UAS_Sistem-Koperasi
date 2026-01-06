<?php
// get_anggota.php - API untuk ambil daftar anggota dari sistem koperasi
require_once 'config.php';
require_once 'auth.php';

checkAuth();

header('Content-Type: application/json');

// Ambil daftar anggota dari API Koperasi
$response = callKoperasiAPI("get_anggota.php");

if ($response && $response['success']) {
    echo json_encode($response);
} else {
    // Jika API gagal, return data dummy untuk development
    echo json_encode([
        'success' => true,
        'data' => [
            [
                'id_anggota' => 'A001',
                'nama_anggota' => 'Budi Santoso',
                'saldo' => 500000
            ],
            [
                'id_anggota' => 'A002',
                'nama_anggota' => 'Siti Aminah',
                'saldo' => 750000
            ],
            [
                'id_anggota' => 'A003',
                'nama_anggota' => 'Joko Widodo',
                'saldo' => 1000000
            ],
            [
                'id_anggota' => 'A004',
                'nama_anggota' => 'Dewi Lestari',
                'saldo' => 300000
            ]
        ],
        'message' => 'Data anggota (dummy - API koperasi tidak tersedia)'
    ]);
}
?>