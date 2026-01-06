<?php
include 'koneksi.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$id     = $data['id_anggota'];
$jumlah = $data['jumlah'];

$cek = mysqli_fetch_assoc(mysqli_query($conn,"SELECT saldo FROM tabungan WHERE id_anggota=$id"));

if ($cek['saldo'] < $jumlah) {
    echo json_encode([
        "status" => "gagal",
        "pesan"  => "Saldo tidak cukup"
    ]);
} else {
    mysqli_query($conn,"UPDATE tabungan SET saldo = saldo - $jumlah WHERE id_anggota=$id");

    mysqli_query($conn,"INSERT INTO transaksi_tabungan 
    VALUES (NULL,'$id',NOW(),'POTONGAN','$jumlah','Pembelian sembako')");

    echo json_encode([
        "status" => "sukses",
        "saldo_terakhir" => $cek['saldo'] - $jumlah
    ]);
}
