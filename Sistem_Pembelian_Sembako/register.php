<?php
require_once 'config.php';
require_once 'auth.php';

checkAuth();

// Hanya admin yang bisa register user baru
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$user = getCurrentUser();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $role = $_POST['role'];
    
    // Validasi
    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error = "Semua field harus diisi!";
    } elseif (strlen($username) < 4) {
        $error = "Username minimal 4 karakter!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } else {
        $conn = getDBConnection();
        
        // Cek username sudah ada atau belum
        $query = "SELECT id_user FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Hash password dengan benar
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $query = "INSERT INTO users (username, password, nama_lengkap, role, status) VALUES (?, ?, ?, ?, 'aktif')";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssss", $username, $hashed_password, $nama_lengkap, $role);
            
            if ($stmt->execute()) {
                $message = "✅ User <strong>" . htmlspecialchars($username) . "</strong> berhasil didaftarkan!";
                // Reset form
                $_POST = [];
            } else {
                $error = "Gagal mendaftarkan user: " . $conn->error;
            }
        }
        
        $conn->close();
    }
}

// Ambil daftar user
$conn = getDBConnection();
$result_users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi User Baru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2em;
        }

        .user-details h4 {
            color: #333;
            font-size: 1em;
        }

        .user-details p {
            color: #666;
            font-size: 0.85em;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        .btn-back {
            padding: 10px 25px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: scale(1.05);
        }

        .btn-logout {
            padding: 10px 25px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .btn-logout:hover {
            background: #c82333;
            transform: scale(1.05);
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 2em;
        }

        .header p {
            color: #666;
            margin-top: 10px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .user-list {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .user-list h2 {
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9em;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 0.9em;
        }

        table tbody tr:hover {
            background: #f8f9ff;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .badge-admin {
            background: #fff3cd;
            color: #856404;
        }

        .badge-kasir {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-aktif {
            background: #d4edda;
            color: #155724;
        }

        .badge-nonaktif {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-action {
            padding: 5px 12px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 0.8em;
            transition: all 0.3s ease;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
            transform: scale(1.1);
        }

        .password-hint {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h4><?php echo $user['nama']; ?></h4>
                    <p><?php echo ucfirst($user['role']); ?> • <?php echo $user['username']; ?></p>
                </div>
            </div>
            <div class="btn-group">
                <a href="index.php" class="btn-back">← Dashboard</a>
                <a href="logout.php" class="btn-logout">🚪 Logout</a>
            </div>
        </div>

        <div class="header">
            <h1>👥 Registrasi User Baru</h1>
            <p>Halaman khusus admin untuk mendaftarkan kasir baru</p>
        </div>

        <div class="content-grid">
            <div class="form-container">
                <h2 style="color: #333; margin-bottom: 20px;">📝 Form Pendaftaran</h2>
                
                <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" required minlength="4" 
                               placeholder="Minimal 4 karakter" 
                               value="<?php echo $_POST['username'] ?? ''; ?>">
                        <div class="password-hint">Username untuk login (minimal 4 karakter)</div>
                    </div>

                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required minlength="6" 
                               placeholder="Minimal 6 karakter">
                        <div class="password-hint">Password akan di-enkripsi otomatis</div>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password *</label>
                        <input type="password" name="confirm_password" required minlength="6" 
                               placeholder="Ulangi password">
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" required 
                               placeholder="Nama lengkap kasir"
                               value="<?php echo $_POST['nama_lengkap'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Role *</label>
                        <select name="role" required>
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                        </select>
                        <div class="password-hint">Kasir: akses transaksi | Admin: akses penuh</div>
                    </div>

                    <button type="submit" class="btn-submit">✅ Daftarkan User</button>
                </form>
            </div>

            <div class="user-list">
                <h2>👤 Daftar User Terdaftar</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($usr = $result_users->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo $usr['username']; ?></strong></td>
                            <td><?php echo $usr['nama_lengkap']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $usr['role']; ?>">
                                    <?php echo strtoupper($usr['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $usr['status']; ?>">
                                    <?php echo strtoupper($usr['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($usr['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>