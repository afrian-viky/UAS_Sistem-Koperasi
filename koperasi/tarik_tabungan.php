<?php
session_start();
include 'koneksi.php';

// proteksi login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

if (isset($_POST['tarik'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $jumlah = intval($_POST['jumlah']);

    if ($jumlah <= 0) {
        $error = "Jumlah tarik harus lebih dari 0!";
    } else {
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT saldo FROM tabungan WHERE id_anggota='$id'"));

        if (!$cek) {
            $error = "Anggota dengan ID $id tidak ditemukan!";
        } elseif ($cek['saldo'] < $jumlah) {
            $error = "Saldo tidak cukup! Saldo tersedia: Rp " . number_format($cek['saldo'], 0, ',', '.');
        } else {
            mysqli_query($conn, "UPDATE tabungan SET saldo = saldo - $jumlah WHERE id_anggota='$id'");

            mysqli_query($conn, "INSERT INTO transaksi_tabungan 
                VALUES (NULL,'$id',NOW(),'TARIK','$jumlah','Tarik tabungan')");

            $message = "Tarik tabungan berhasil! Sebesar Rp " . number_format($jumlah, 0, ',', '.');
        }
    }
}

// Ambil daftar anggota untuk dropdown
$query_anggota = mysqli_query($conn, "
    SELECT a.id_anggota, a.nama, IFNULL(t.saldo, 0) as saldo 
    FROM anggota a 
    LEFT JOIN tabungan t ON a.id_anggota = t.id_anggota 
    ORDER BY a.nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarik Tabungan</title>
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
            max-width: 550px;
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

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #856404;
            font-size: 0.9em;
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

        select,
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        select:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .saldo-info {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }

        .saldo-info.show {
            display: block;
        }

        .saldo-label {
            font-size: 0.85em;
            color: #666;
        }

        .saldo-value {
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
            margin-top: 5px;
        }

        .saldo-warning {
            color: #e74c3c;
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
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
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
    <h2>Tarik Tabungan</h2>

    <?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <div class="warning-box">
        Perhatian: Pastikan saldo mencukupi sebelum melakukan penarikan tabungan.
    </div>

    <form method="post" id="formTarik">
        <div class="form-group">
            <label>Pilih Anggota</label>
            <select name="id_anggota" id="selectAnggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php while ($anggota = mysqli_fetch_assoc($query_anggota)): ?>
                <option value="<?= $anggota['id_anggota'] ?>" 
                        data-saldo="<?= $anggota['saldo'] ?>"
                        data-nama="<?= htmlspecialchars($anggota['nama']) ?>">
                    <?= $anggota['id_anggota'] ?> - <?= htmlspecialchars($anggota['nama']) ?>
                </option>
                <?php endwhile; ?>
            </select>
            
            <div class="saldo-info" id="saldoInfo">
                <div class="saldo-label">Saldo Tersedia:</div>
                <div class="saldo-value" id="saldoValue">Rp 0</div>
            </div>
        </div>

        <div class="form-group">
            <label>Jumlah Tarik (Rp)</label>
            <input type="number" name="jumlah" id="inputJumlah" min="1" step="1" required placeholder="Contoh: 50000">
        </div>

        <div class="actions">
            <button type="submit" name="tarik" class="btn btn-primary">Tarik Tabungan</button>
            <a href="dashboard.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
let currentSaldo = 0;

document.getElementById('selectAnggota').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const saldoInfo = document.getElementById('saldoInfo');
    const saldoValue = document.getElementById('saldoValue');
    
    if (this.value) {
        currentSaldo = parseFloat(selectedOption.dataset.saldo);
        saldoValue.textContent = 'Rp ' + currentSaldo.toLocaleString('id-ID');
        saldoInfo.classList.add('show');
    } else {
        saldoInfo.classList.remove('show');
        currentSaldo = 0;
    }
});

// Validasi saldo sebelum submit
document.getElementById('formTarik').addEventListener('submit', function(e) {
    const jumlah = parseFloat(document.getElementById('inputJumlah').value) || 0;
    
    if (jumlah > currentSaldo) {
        e.preventDefault();
        alert('Saldo tidak mencukupi!\n\nSaldo Tersedia: Rp ' + currentSaldo.toLocaleString('id-ID') + '\nJumlah Tarik: Rp ' + jumlah.toLocaleString('id-ID'));
        return false;
    }
});

// Real-time validation saat input jumlah
document.getElementById('inputJumlah').addEventListener('input', function() {
    const jumlah = parseFloat(this.value) || 0;
    const saldoValue = document.getElementById('saldoValue');
    
    if (jumlah > currentSaldo && currentSaldo > 0) {
        saldoValue.classList.add('saldo-warning');
    } else {
        saldoValue.classList.remove('saldo-warning');
    }
});
</script>

</body>
</html>