<?php
// auth.php - Middleware untuk cek authentication
// Include file ini di setiap halaman yang memerlukan login

session_start();

function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function checkRole($required_role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != $required_role) {
        header("Location: index.php");
        exit;
    }
}

function getCurrentUser() {
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'nama' => $_SESSION['nama_lengkap'] ?? null,
        'role' => $_SESSION['role'] ?? null
    ];
}
?>