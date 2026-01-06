<?php
require_once 'config.php';
require_once 'auth.php';

checkAuth();

$user = getCurrentUser();
$conn = getDBConnection();

// Ambil data produk
$query_produk = "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk";
$result_produk = $conn->query($query_produk);

$message = '';
$error = '';

// Proses pembelian
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['proses_pembelian'])) {
    $id_anggota = $_POST['id_anggota'];
    $nama_anggota = $_POST['nama_anggota'];
    $produk_ids = $_POST['produk_id'] ?? [];
    $jumlah_beli = $_POST['jumlah'] ?? [];
    
    if (empty($id_anggota) || empty($nama_anggota)) {
        $error = "ID Anggota dan Nama Anggota harus diisi!";
    } elseif (empty($produk_ids)) {
        $error = "Pilih minimal 1 produk!";
    } else {
        $conn->begin_transaction();
        
        try {
            // Hitung total belanja
            $total_belanja = 0;
            $items = [];
            
            foreach ($produk_ids as $key => $produk_id) {
                if (!empty($jumlah_beli[$key]) && $jumlah_beli[$key] > 0) {
                    $query = "SELECT * FROM produk WHERE id_produk = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $produk_id);
                    $stmt->execute();
                    $produk = $stmt->get_result()->fetch_assoc();
                    
                    if ($produk && $produk['stok'] >= $jumlah_beli[$key]) {
                        $subtotal = $produk['harga'] * $jumlah_beli[$key];
                        $total_belanja += $subtotal;
                        
                        $items[] = [
                            'id_produk' => $produk_id,
                            'nama_produk' => $produk['nama_produk'],
                            'harga' => $produk['harga'],
                            'jumlah' => $jumlah_beli[$key],
                            'subtotal' => $subtotal
                        ];
                    }
                }
            }
            
            if (empty($items)) {
                throw new Exception("Tidak ada item yang valid untuk dibeli!");
            }
            
            // Cek saldo di sistem koperasi melalui API
            $api_response = callKoperasiAPI("cek_saldo.php?id_anggota=" . urlencode($id_anggota));
            
            if (!$api_response || !$api_response['success']) {
                throw new Exception("Gagal mengecek saldo anggota. Pastikan sistem koperasi aktif!");
            }
            
            $saldo_anggota = $api_response['data']['saldo'];
            
            if ($saldo_anggota < $total_belanja) {
                throw new Exception("Saldo tidak mencukupi! Saldo: " . formatRupiah($saldo_anggota) . ", Total belanja: " . formatRupiah($total_belanja));
            }
            
            // Insert pembelian dengan data kasir
            $query = "INSERT INTO pembelian (id_anggota, nama_anggota, total_belanja, status_pembayaran, id_kasir, nama_kasir) VALUES (?, ?, ?, 'lunas', ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssdis", $id_anggota, $nama_anggota, $total_belanja, $user['id'], $user['nama']);
            $stmt->execute();
            $id_pembelian = $conn->insert_id;
            
            // Insert detail pembelian dan update stok
            foreach ($items as $item) {
                $query = "INSERT INTO detail_pembelian (id_pembelian, id_produk, nama_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("iisdid", $id_pembelian, $item['id_produk'], $item['nama_produk'], $item['harga'], $item['jumlah'], $item['subtotal']);
                $stmt->execute();
                
                // Update stok
                $query = "UPDATE produk SET stok = stok - ? WHERE id_produk = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ii", $item['jumlah'], $item['id_produk']);
                $stmt->execute();
            }
            
            // Kurangi saldo di sistem koperasi via API
            $api_data = [
                'id_anggota' => $id_anggota,
                'jumlah' => $total_belanja,
                'keterangan' => "Pembelian sembako #" . $id_pembelian . " oleh " . $user['nama']
            ];
            
            $api_response = callKoperasiAPI("kurangi_saldo.php", "POST", $api_data);
            
            if (!$api_response || !$api_response['success']) {
                throw new Exception("Gagal mengurangi saldo di sistem koperasi!");
            }
            
            $conn->commit();
            $message = "✅ Pembelian berhasil! Total belanja: " . formatRupiah($total_belanja) . ". Saldo anggota telah dipotong.";
            
            // Reset form
            $_POST = [];
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembelian Sembako</title>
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
            max-width: 1000px;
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

        .form-container {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        .form-group select,
        .form-group input[type="text"],
        .form-group input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: border 0.3s ease;
        }

        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .info-anggota {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: none;
        }

        .info-anggota.show {
            display: block;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
        }

        .saldo-value {
            color: #667eea;
            font-weight: bold;
            font-size: 1.2em;
        }

        .produk-section {
            background: #f8f9ff;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .produk-section h3 {
            color: #333;
            margin-bottom: 20px;
        }

        .produk-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 15px;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .produk-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .produk-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .produk-name {
            font-weight: 600;
            color: #333;
        }

        .produk-price {
            color: #667eea;
            font-weight: 600;
        }

        .produk-stock {
            color: #666;
            font-size: 0.9em;
        }

        .jumlah-input {
            width: 80px !important;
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .total-section {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: right;
        }

        .total-section h3 {
            color: #333;
            font-size: 1.5em;
        }

        .total-section .amount {
            color: #667eea;
            font-size: 2em;
            font-weight: bold;
            margin-top: 10px;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛒 Form Pembelian Sembako</h1>
            <a href="index.php" class="btn-back">Kembali</a>
        </div>

        <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" id="formPembelian">
                <div class="form-group">
                    <label>Pilih Anggota *</label>
                    <select name="id_anggota" id="selectAnggota" required>
                        <option value="">-- Pilih Anggota --</option>
                    </select>
                </div>

                <input type="hidden" name="nama_anggota" id="namaAnggota">

                <div class="info-anggota" id="infoAnggota">
                    <h4 style="color: #667eea; margin-bottom: 15px;">📋 Informasi Anggota</h4>
                    <div class="info-row">
                        <span class="info-label">ID Anggota</span>
                        <span class="info-value" id="displayId">-</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value" id="displayNama">-</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Saldo Tabungan</span>
                        <span class="saldo-value" id="displaySaldo">Rp 0</span>
                    </div>
                </div>

                <div class="produk-section">
                    <h3>Pilih Produk</h3>
                    <?php 
                    if ($result_produk->num_rows > 0):
                        while($produk = $result_produk->fetch_assoc()): 
                    ?>
                    <div class="produk-item">
                        <div class="produk-info">
                            <input type="checkbox" name="produk_id[]" value="<?php echo $produk['id_produk']; ?>" class="produk-check">
                            <div>
                                <div class="produk-name"><?php echo $produk['nama_produk']; ?></div>
                                <div class="produk-stock">Stok: <?php echo $produk['stok']; ?> <?php echo $produk['satuan']; ?></div>
                            </div>
                        </div>
                        <div class="produk-price"><?php echo formatRupiah($produk['harga']); ?></div>
                        <input type="number" name="jumlah[]" min="1" max="<?php echo $produk['stok']; ?>" class="jumlah-input" placeholder="Jumlah">
                        <div class="subtotal">-</div>
                    </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <p style="text-align: center; color: #999;">Belum ada produk tersedia</p>
                    <?php endif; ?>
                </div>

                <div class="total-section">
                    <h3>Total Belanja</h3>
                    <div class="amount" id="totalBelanja">Rp 0</div>
                </div>

                <button type="submit" name="proses_pembelian" class="btn-submit">Proses Pembelian</button>
            </form>
        </div>
    </div>

    <script>
        let anggotaData = [];
        let currentSaldo = 0;

        // Load data anggota saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadAnggota();
            setupProdukListeners();
        });

        async function loadAnggota() {
            const select = document.getElementById('selectAnggota');
            select.innerHTML = '<option value="">⏳ Memuat data anggota...</option>';

            try {
                const response = await fetch('get_anggota.php');
                const result = await response.json();

                if (result.success && result.data) {
                    anggotaData = result.data;
                    select.innerHTML = '<option value="">-- Pilih Anggota --</option>';
                    
                    result.data.forEach(anggota => {
                        const option = document.createElement('option');
                        option.value = anggota.id_anggota;
                        option.textContent = `${anggota.id_anggota} - ${anggota.nama_anggota} (Saldo: Rp ${anggota.saldo.toLocaleString('id-ID')})`;
                        option.dataset.nama = anggota.nama_anggota;
                        option.dataset.saldo = anggota.saldo;
                        select.appendChild(option);
                    });
                } else {
                    select.innerHTML = '<option value="">❌ Gagal memuat data</option>';
                }
            } catch (error) {
                console.error('Error:', error);
                select.innerHTML = '<option value="">❌ Gagal memuat data</option>';
            }
        }

        // Event listener untuk select anggota
        document.getElementById('selectAnggota').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const infoDiv = document.getElementById('infoAnggota');
            
            if (this.value) {
                const nama = selectedOption.dataset.nama;
                const saldo = parseFloat(selectedOption.dataset.saldo);
                
                document.getElementById('namaAnggota').value = nama;
                document.getElementById('displayId').textContent = this.value;
                document.getElementById('displayNama').textContent = nama;
                document.getElementById('displaySaldo').textContent = 'Rp ' + saldo.toLocaleString('id-ID');
                
                currentSaldo = saldo;
                infoDiv.classList.add('show');
            } else {
                infoDiv.classList.remove('show');
                currentSaldo = 0;
            }
            
            updateTotal(); // Update validasi saldo
        });

        function setupProdukListeners() {
            const produkItems = document.querySelectorAll('.produk-item');
            
            produkItems.forEach(item => {
                const checkbox = item.querySelector('.produk-check');
                const jumlahInput = item.querySelector('.jumlah-input');
                const subtotalDiv = item.querySelector('.subtotal');
                const priceText = item.querySelector('.produk-price').textContent;
                const price = parseInt(priceText.replace(/[^0-9]/g, ''));
                
                function updateSubtotal() {
                    if (checkbox.checked && jumlahInput.value > 0) {
                        const jumlah = parseInt(jumlahInput.value);
                        const subtotal = price * jumlah;
                        subtotalDiv.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                    } else {
                        subtotalDiv.textContent = '-';
                    }
                    updateTotal();
                }
                
                checkbox.addEventListener('change', updateSubtotal);
                jumlahInput.addEventListener('input', updateSubtotal);
            });
        }
        
        function updateTotal() {
            let total = 0;
            const produkItems = document.querySelectorAll('.produk-item');
            
            produkItems.forEach(item => {
                const checkbox = item.querySelector('.produk-check');
                const jumlahInput = item.querySelector('.jumlah-input');
                const priceText = item.querySelector('.produk-price').textContent;
                const price = parseInt(priceText.replace(/[^0-9]/g, ''));
                
                if (checkbox.checked && jumlahInput.value > 0) {
                    total += price * parseInt(jumlahInput.value);
                }
            });
            
            const totalElement = document.getElementById('totalBelanja');
            totalElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
            
            // Validasi saldo
            if (currentSaldo > 0 && total > currentSaldo) {
                totalElement.style.color = '#dc3545';
                totalElement.title = 'Saldo tidak mencukupi!';
            } else {
                totalElement.style.color = '#667eea';
                totalElement.title = '';
            }
        }

        // Validasi sebelum submit
        document.getElementById('formPembelian').addEventListener('submit', function(e) {
            const total = parseInt(document.getElementById('totalBelanja').textContent.replace(/[^0-9]/g, ''));
            
            if (total > currentSaldo) {
                e.preventDefault();
                alert('⚠️ Saldo tidak mencukupi!\n\nSaldo: Rp ' + currentSaldo.toLocaleString('id-ID') + '\nTotal Belanja: Rp ' + total.toLocaleString('id-ID'));
                return false;
            }
            
            if (total === 0) {
                e.preventDefault();
                alert('⚠️ Pilih minimal 1 produk!');
                return false;
            }
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>