<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Testing - Sistem Koperasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            color: #2ecc71;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 1.1em;
        }

        .api-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .api-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .api-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.3em;
        }

        .api-card p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .endpoint {
            background: #f0f9f4;
            padding: 10px 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 0.9em;
            margin: 10px 0;
            color: #27ae60;
            border-left: 4px solid #2ecc71;
        }

        .btn-test {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.9em;
            transition: all 0.3s ease;
            margin-right: 10px;
            margin-top: 10px;
        }

        .btn-test:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.4);
        }

        .method {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: bold;
            margin-right: 10px;
        }

        .method-get {
            background: #d4edda;
            color: #155724;
        }

        .method-post {
            background: #cce5ff;
            color: #004085;
        }

        .info-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .info-box h4 {
            color: #2ecc71;
            margin-bottom: 15px;
            font-size: 1.2em;
        }

        .info-box p {
            color: #666;
            line-height: 1.6;
        }

        .code-box {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 0.85em;
            overflow-x: auto;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏦 API Testing Dashboard</h1>
            <p>Sistem Koperasi - REST API untuk Sistem Sembako</p>
        </div>

        <div class="api-grid">
            <div class="api-card">
                <h3>1. Get Anggota</h3>
                <span class="method method-get">GET</span>
                <p>Ambil daftar semua anggota dengan saldo untuk dropdown di sistem sembako</p>
                
                <div class="endpoint">
                    GET /api/get_anggota.php
                </div>
                
                <a href="get_anggota.php" target="_blank" class="btn-test">🧪 Test API</a>
            </div>

            <div class="api-card">
                <h3>2. Cek Saldo</h3>
                <span class="method method-get">GET</span>
                <p>Cek saldo anggota sebelum transaksi pembelian</p>
                
                <div class="endpoint">
                    GET /api/cek_saldo.php?id_anggota={id}
                </div>
                
                <a href="cek_saldo.php?id_anggota=1" target="_blank" class="btn-test">🧪 Test ID=1</a>
                <a href="cek_saldo.php?id_anggota=3" target="_blank" class="btn-test">Test ID=3</a>
            </div>

            <div class="api-card">
                <h3>3. Kurangi Saldo</h3>
                <span class="method method-post">POST</span>
                <p>Potong saldo anggota setelah pembelian sembako</p>
                
                <div class="endpoint">
                    POST /api/kurangi_saldo.php
                </div>
                
                <p style="font-size: 0.85em; margin-top: 10px;">
                    <strong>Body JSON:</strong><br>
                    {"id_anggota": "1", "jumlah": 10000, "keterangan": "Test pembelian"}
                </p>
                
                <button onclick="testKurangiSaldo()" class="btn-test">🧪 Test POST</button>
            </div>
        </div>

        <div class="info-box">
            <h4>📝 Base URL untuk Sistem Sembako:</h4>
            <div class="endpoint">
                http://localhost/koperasi/api/
            </div>
            <p style="margin-top: 15px;">
                Masukkan URL ini ke file <code>config.php</code> di Sistem Sembako pada bagian:
            </p>
            <div class="code-box">
define('API_KOPERASI_URL', 'http://localhost/koperasi/api/');</div>
        </div>

        <div class="info-box">
            <h4>💡 Contoh Penggunaan dari Sistem Sembako:</h4>
            
            <div class="code-box">
// Ambil daftar anggota
$url = "http://localhost/koperasi/api/get_anggota.php";
$response = file_get_contents($url);
$data = json_decode($response, true);

if ($data['success']) {
    foreach ($data['data'] as $anggota) {
        echo $anggota['nama_anggota'] . " - Saldo: Rp " . $anggota['saldo'];
    }
}</div>
        </div>

        <div class="info-box">
            <h4>✅ Checklist Integrasi:</h4>
            <p>
                ☐ Sistem Sembako sudah update config.php dengan URL API ini<br>
                ☐ Test API get_anggota.php berjalan<br>
                ☐ Test API cek_saldo.php berjalan<br>
                ☐ Test API kurangi_saldo.php berjalan<br>
                ☐ Dropdown anggota di sistem sembako muncul<br>
                ☐ Transaksi pembelian berhasil memotong saldo<br>
                ☐ Laporan potongan di koperasi menampilkan data
            </p>
        </div>
    </div>

    <script>
        async function testKurangiSaldo() {
            const testData = {
                id_anggota: "1",
                jumlah: 10000,
                keterangan: "Test pembelian dari API Testing"
            };

            try {
                const response = await fetch('kurangi_saldo.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(testData)
                });

                const result = await response.json();
                
                if (result.success) {
                    alert('✅ Success!\n\n' + 
                          'Saldo Sebelum: Rp ' + result.data.saldo_sebelum.toLocaleString('id-ID') + '\n' +
                          'Jumlah Dikurangi: Rp ' + result.data.jumlah_dikurangi.toLocaleString('id-ID') + '\n' +
                          'Saldo Setelah: Rp ' + result.data.saldo_setelah.toLocaleString('id-ID'));
                } else {
                    alert('❌ Error: ' + result.message);
                }
                
                console.log('Response:', result);
            } catch (error) {
                alert('❌ Error: ' + error.message);
                console.error('Error:', error);
            }
        }
    </script>
</body>
</html>