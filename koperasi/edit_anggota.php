<?php
session_start();
include 'koneksi.php';

// proteksi login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: list_anggota.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp'] ?? '');
    $saldo = intval($_POST['saldo'] ?? 0);

    $update = mysqli_query($conn, "UPDATE anggota SET nama='$nama', alamat='$alamat', no_hp='$no_hp' WHERE id_anggota='$id'");
    if ($update === false) {
        die("QUERY ERROR: " . mysqli_error($conn));
    }

    $qtab = mysqli_query($conn, "SELECT * FROM tabungan WHERE id_anggota='$id'");
    if ($qtab === false) {
        die("QUERY ERROR: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($qtab) > 0) {
        $uptab = mysqli_query($conn, "UPDATE tabungan SET saldo='$saldo' WHERE id_anggota='$id'");
        if ($uptab === false) {
            die("QUERY ERROR: " . mysqli_error($conn));
        }
    } else {
        $ins = mysqli_query($conn, "INSERT INTO tabungan (id_anggota, saldo) VALUES ('$id', '$saldo')");
        if ($ins === false) {
            die("QUERY ERROR: " . mysqli_error($conn));
        }
    }

    header("Location: list_anggota.php");
    exit;
}

$q = mysqli_query($conn, "SELECT a.*, IFNULL(t.saldo,0) AS saldo FROM anggota a LEFT JOIN tabungan t ON a.id_anggota = t.id_anggota WHERE a.id_anggota='$id' LIMIT 1");
if ($q === false) {
    die("QUERY ERROR: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($q);
if (!$row) {
    header("Location: list_anggota.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            max-width: 650px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        h2 {
            color: #667eea;
            margin-bottom: 30px;
            font-size: 2em;
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95em;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        input[readonly] {
            background: #f5f5f5;
            cursor: not-allowed;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.4);
        }

        .info-box {
            background: #e8f4f8;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #333;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }

            h2 {
                font-size: 1.6em;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Anggota</h2>

    <div class="info-box">
        Ubah data anggota dan saldo tabungan. Pastikan data yang dimasukkan sudah benar.
    </div>

    <form method="post">
        <div class="form-group">
            <label>ID Anggota</label>
            <input type="text" name="id_anggota" value="<?= htmlspecialchars($row['id_anggota']) ?>" readonly>
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" required><?= htmlspecialchars($row['alamat']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']) ?>" placeholder="Contoh: 08123456789">
        </div>

        <div class="form-group">
            <label>Saldo Tabungan (Rp)</label>
            <input type="text" name="saldo" value="<?= htmlspecialchars($row['saldo']) ?>" placeholder="Contoh: 500000">
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="list_anggota.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

</body>
</html>