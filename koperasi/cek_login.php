<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    echo json_encode(['success' => false, 'message' => 'Form tidak dikirim dengan benar']);
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$query = mysqli_query($conn, $sql);

if (!$query) {
    echo json_encode(['success' => false, 'message' => 'Query Error: ' . mysqli_error($conn)]);
    exit;
}

if (mysqli_num_rows($query) > 0) {
    $_SESSION['admin'] = $username;
    echo json_encode(['success' => true, 'message' => 'Login berhasil']);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Login gagal! Username atau password salah']);
    exit;
}
