<?php
require_once 'config.php';
require_once 'auth.php';

checkAuth();

$conn = getDBConnection();

$message = '';
$error = '';

// Proses tambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];
    
    $query = "INSERT INTO produk (nama_produk, harga, stok, satuan) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sdis", $nama, $harga, $stok, $satuan);
    
    if ($stmt->execute()) {
        $message = "Produk berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan produk!";
    }
}

// Proses update stok
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_stok'])) {
    $id = $_POST['id_produk'];
    $stok = $_POST['stok_baru'];
    
    $query = "UPDATE produk SET stok = ? WHERE id_produk = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $stok, $id);
    
    if ($stmt->execute()) {
        $message = "Stok berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate stok!";
    }
}

// Proses hapus produk
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query = "DELETE FROM produk WHERE id_produk = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Produk berhasil dihapus!";
    } else {
        $error = "Gagal menghapus produk!";
    }
}

// Ambil semua produk
$result = $conn->query("SELECT * FROM produk ORDER BY nama_produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk Sembako</title>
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

        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 2em;
        }

        .btn-back {
            padding: 10px 25px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: scale(1.05);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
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

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
        }

        .btn-submit {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .table-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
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
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        table tbody tr:hover {
            background: #f8f9ff;
        }

        .btn-action {
            padding: 6px 15px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 0.85em;
            margin-right: 5px;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-action:hover {
            transform: scale(1.1);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .modal-header {
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: #333;
        }

        .btn-close {
            float: right;
            font-size: 1.5em;
            cursor: pointer;
            color: #999;
        }

        .stok-warning {
            background: #fff3cd;
            color: #856404;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 0.85em;
        }

        .stok-normal {
            background: #d4edda;
            color: #155724;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 0.85em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Kelola Produk Sembako</h1>
            <a href="index.php" class="btn-back">Kembali</a>
        </div>

        <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <h2 style="margin-bottom: 20px; color: #333;">Tambah Produk Baru</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Produk *</label>
                        <input type="text" name="nama_produk" required>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp) *</label>
                        <input type="number" name="harga" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Stok *</label>
                        <input type="number" name="stok" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan *</label>
                        <select name="satuan" required>
                            <option value="pcs">Pcs</option>
                            <option value="kg">Kg</option>
                            <option value="liter">Liter</option>
                            <option value="botol">Botol</option>
                            <option value="kotak">Kotak</option>
                            <option value="dus">Dus</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="tambah_produk" class="btn-submit">Tambah Produk</button>
            </form>
        </div>

        <div class="table-container">
            <h2 style="margin-bottom: 20px; color: #333;">Daftar Produk</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($produk = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $produk['id_produk']; ?></td>
                        <td><?php echo $produk['nama_produk']; ?></td>
                        <td><?php echo formatRupiah($produk['harga']); ?></td>
                        <td>
                            <span class="<?php echo $produk['stok'] < 10 ? 'stok-warning' : 'stok-normal'; ?>">
                                <?php echo $produk['stok']; ?>
                            </span>
                        </td>
                        <td><?php echo $produk['satuan']; ?></td>
                        <td>
                            <button class="btn-action btn-edit" onclick="openModal(<?php echo $produk['id_produk']; ?>, '<?php echo $produk['nama_produk']; ?>', <?php echo $produk['stok']; ?>)">
                                Edit Stok
                            </button>
                            <button class="btn-action btn-delete" onclick="if(confirm('Yakin hapus produk ini?')) location.href='?hapus=<?php echo $produk['id_produk']; ?>'">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Update Stok -->
    <div id="modalStok" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="btn-close" onclick="closeModal()">&times;</span>
                <h3>Update Stok</h3>
            </div>
            <form method="POST">
                <input type="hidden" name="id_produk" id="modalIdProduk">
                <div class="form-group">
                    <label id="modalNamaProduk"></label>
                    <input type="number" name="stok_baru" id="modalStokBaru" min="0" required>
                </div>
                <button type="submit" name="update_stok" class="btn-submit" style="width: 100%; margin-top: 15px;">Update Stok</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id, nama, stok) {
            document.getElementById('modalIdProduk').value = id;
            document.getElementById('modalNamaProduk').textContent = 'Stok ' + nama;
            document.getElementById('modalStokBaru').value = stok;
            document.getElementById('modalStok').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('modalStok').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalStok');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>