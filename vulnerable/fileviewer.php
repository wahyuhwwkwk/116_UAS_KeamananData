<?php
/**
 * Penampil File - VERSI RENTAN
 * 
 * Kerentanan:
 * 1. LFI - Local File Inclusion
 * 2. Tidak ada validasi path
 * 3. Directory traversal diizinkan
 * 4. Tidak ada filter whitelist
 */

// Buat file contoh untuk pengujian
$data_dir = __DIR__ . '/data/';
if (!file_exists($data_dir)) {
    mkdir($data_dir, 0777, true);
}

// Buat file contoh
$sample_files = [
    'readme.txt' => "Ini adalah file readme contoh.\nSelamat datang di sistem penampil file!\n\nFile ini aman untuk dibaca.",
    'config.txt' => "# File Konfigurasi\nDatabase: localhost\nUser: admin\nPassword: rahasia123\n\nPERINGATAN: File ini seharusnya tidak dapat diakses!",
    'catatan.txt' => "Catatan pribadi:\n- Beli bahan makanan\n- Telepon ibu\n- Selesaikan proyek\n"
];

foreach ($sample_files as $filename => $content) {
    $filepath = $data_dir . $filename;
    if (!file_exists($filepath)) {
        file_put_contents($filepath, $content);
    }
}

$file_content = '';
$error_message = '';
$success = false;
$requested_file = '';

if (isset($_GET['file'])) {
    $requested_file = $_GET['file'];
    
    // Rentan: Tidak ada validasi path!
    // Rentan: Mengizinkan directory traversal
    $file_path = $data_dir . $requested_file;
    
    // Coba baca file
    if (file_exists($file_path)) {
        // Rentan: Tidak ada pengecekan otorisasi
        $file_content = file_get_contents($file_path);
        $success = true;
    } else {
        // Juga coba tanpa direktori data (SANGAT RENTAN!)
        if (file_exists($requested_file)) {
            $file_content = file_get_contents($requested_file);
            $success = true;
        } else {
            $error_message = "File '" . htmlspecialchars($requested_file) . "' tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penampil File - Versi Rentan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .vulnerability-warning {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px;
        }
        
        .vulnerability-warning h3 {
            color: #d97706;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .vulnerability-warning ul {
            margin-left: 20px;
            font-size: 13px;
            color: #b45309;
        }
        
        .vulnerability-warning li {
            margin: 5px 0;
        }
        
        .form-container {
            padding: 30px;
            border-bottom: 2px solid #f7fafc;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2d3748;
            font-size: 14px;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #43e97b;
            box-shadow: 0 0 0 3px rgba(67,233,123,0.1);
        }
        
        .btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67,233,123,0.3);
        }
        
        .result-container {
            padding: 30px;
        }
        
        .file-content {
            background: #1a202c;
            color: #48bb78;
            padding: 20px;
            border-radius: 10px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            white-space: pre-wrap;
            word-wrap: break-word;
            line-height: 1.6;
        }
        
        .file-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #2d3748;
        }
        
        .file-name {
            color: white;
            font-weight: 600;
        }
        
        .success-badge {
            background: #48bb78;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            color: #c53030;
            border: 1px solid #fc8181;
        }
        
        .available-files {
            background: #ebf8ff;
            border: 1px solid #90cdf4;
            border-radius: 10px;
            padding: 15px;
            margin: 20px;
        }
        
        .available-files h4 {
            color: #2c5282;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .available-files ul {
            margin-left: 20px;
            font-size: 13px;
            color: #2c5282;
        }
        
        .available-files li {
            margin: 5px 0;
        }
        
        .lfi-hint {
            background: #fef5e7;
            border: 1px solid #f39c12;
            border-radius: 10px;
            padding: 15px;
            margin: 20px;
        }
        
        .lfi-hint h4 {
            color: #b7791f;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .lfi-hint code {
            display: block;
            background: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 12px;
            margin-top: 10px;
        }
        
        .back-link {
            text-align: center;
            padding: 20px;
            border-top: 2px solid #f7fafc;
        }
        
        .back-link a {
            color: #43e97b;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📁 Penampil File</h1>
            <p>Versi Rentan</p>
        </div>
        
        <div class="vulnerability-warning">
            <h3>⚠️ Kerentanan Keamanan:</h3>
            <ul>
                <li>Tidak ada validasi path (kerentanan LFI)</li>
                <li>Directory traversal diizinkan (../)</li>
                <li>Tidak ada filter whitelist</li>
                <li>Akses file langsung tanpa otorisasi</li>
            </ul>
        </div>
        
        <div class="form-container">
            <form method="GET" action="">
                <div class="form-group">
                    <label for="file">Path File</label>
                    <input type="text" id="file" name="file" 
                           placeholder="misal: readme.txt atau ../../../etc/passwd" 
                           value="<?php echo htmlspecialchars($requested_file); ?>">
                </div>
                <button type="submit" class="btn">Lihat File</button>
            </form>
        </div>
        
        <?php if ($success && $file_content): ?>
            <div class="result-container">
                <div class="file-content">
                    <div class="file-header">
                        <span class="file-name">📄 <?php echo htmlspecialchars($requested_file); ?></span>
                        <span class="success-badge">✓ File Dimuat</span>
                    </div>
                    <?php echo htmlspecialchars($file_content); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="result-container">
                <div class="alert alert-error">
                    ❌ <?php echo $error_message; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="available-files">
            <h4>💡 File Tes yang Tersedia:</h4>
            <ul>
                <li><strong>readme.txt</strong> - File readme contoh</li>
                <li><strong>config.txt</strong> - File konfigurasi (seharusnya dilindungi!)</li>
                <li><strong>catatan.txt</strong> - Catatan pribadi</li>
            </ul>
        </div>
        
        <div class="lfi-hint">
            <h4>🔓 Payload Tes LFI (Coba ini!):</h4>
            <code>../../../etc/passwd</code>
            <code>../../fileviewer.php</code>
            <code>../../../windows/system32/drivers/etc/hosts</code>
            <p style="margin-top:10px; font-size:12px; color:#b7791f;">
                <strong>Catatan:</strong> Beberapa path mungkin tidak bekerja tergantung OS dan konfigurasi PHP Anda.
            </p>
        </div>
        
        <div class="back-link">
            <a href="../index.php">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>