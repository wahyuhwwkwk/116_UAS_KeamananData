<?php
/**
 * Penampil File - VERSI AMAN
 * 
 * Kontrol Keamanan:
 * 1. Akses file berbasis whitelist
 * 2. Validasi path
 * 3. Tidak ada directory traversal
 * 4. UUID untuk identifikasi resource
 * 5. File disimpan di direktori non-publik
 */

session_start();

// Aman: File disimpan di luar direktori publik akan lebih baik
// Untuk demo ini, kita gunakan direktori data dengan kontrol ketat
$data_dir = __DIR__ . '/secure_data/';
if (!file_exists($data_dir)) {
    mkdir($data_dir, 0755, true);
}

// Aman: Whitelist file yang diizinkan dengan UUID
$allowed_files = [
    '550e8400-e29b-41d4-a716-446655440001' => [
        'name' => 'readme.txt',
        'display_name' => 'File README',
        'content' => "Ini adalah file readme contoh.\nSelamat datang di sistem penampil file AMAN!\n\nSemua file divalidasi sebelum diakses."
    ],
    '550e8400-e29b-41d4-a716-446655440002' => [
        'name' => 'info_publik.txt',
        'display_name' => 'Informasi Publik',
        'content' => "Informasi Publik:\n- File ini aman untuk dibaca\n- Semua akses dicatat\n- Path traversal dicegah"
    ],
    '550e8400-e29b-41d4-a716-446655440003' => [
        'name' => 'bantuan.txt',
        'display_name' => 'Dokumentasi Bantuan',
        'content' => "Dokumentasi Bantuan:\n\n1. Hanya file yang di-whitelist yang dapat diakses\n2. UUID digunakan sebagai pengganti nama file\n3. Validasi path mencegah serangan LFI\n4. Semua input disanitasi"
    ]
];

// Buat file jika belum ada
foreach ($allowed_files as $uuid => $file_info) {
    $filepath = $data_dir . $file_info['name'];
    if (!file_exists($filepath)) {
        file_put_contents($filepath, $file_info['content']);
    }
}

$file_content = '';
$error_message = '';
$success = false;
$requested_file = '';
$display_name = '';

if (isset($_GET['file'])) {
    $requested_uuid = $_GET['file'];
    
    // Aman: Validasi format UUID
    if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $requested_uuid)) {
        $error_message = "Format identifikasi file tidak valid.";
    } 
    // Aman: Cek whitelist
    elseif (!isset($allowed_files[$requested_uuid])) {
        $error_message = "Akses ditolak. File tidak ditemukan di whitelist.";
    } 
    else {
        $file_info = $allowed_files[$requested_uuid];
        $safe_filename = basename($file_info['name']); // Keamanan ekstra
        $file_path = $data_dir . $safe_filename;
        
        // Aman: Verifikasi file berada dalam direktori yang diizinkan
        $real_path = realpath($file_path);
        $real_data_dir = realpath($data_dir);
        
        if ($real_path === false || strpos($real_path, $real_data_dir) !== 0) {
            $error_message = "Akses ditolak. Validasi path gagal.";
        } 
        elseif (!file_exists($file_path)) {
            $error_message = "File tidak ditemukan di server.";
        } 
        else {
            // Aman: Baca konten file
            $file_content = file_get_contents($file_path);
            $display_name = $file_info['display_name'];
            $success = true;
            
            // Dalam produksi: Log akses untuk jejak audit
            // error_log("File diakses: {$display_name} oleh " . $_SERVER['REMOTE_ADDR']);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penampil File - Versi Aman</title>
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
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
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
        
        .security-info {
            background: #f0fff4;
            border-left: 4px solid #48bb78;
            padding: 15px;
            margin: 20px;
        }
        
        .security-info h3 {
            color: #22543d;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .security-info ul {
            margin-left: 20px;
            font-size: 13px;
            color: #276749;
        }
        
        .security-info li {
            margin: 5px 0;
        }
        
        .file-selector {
            padding: 30px;
            border-bottom: 2px solid #f7fafc;
        }
        
        .file-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .file-card {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .file-card:hover {
            border-color: #48bb78;
            box-shadow: 0 5px 15px rgba(72,187,120,0.2);
            transform: translateY(-2px);
        }
        
        .file-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .file-name {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
        }
        
        .file-uuid {
            font-size: 10px;
            color: #718096;
            font-family: monospace;
            word-break: break-all;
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
        
        .file-name-display {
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
        
        .protection-demo {
            background: #ebf8ff;
            border: 1px solid #90cdf4;
            border-radius: 10px;
            padding: 15px;
            margin: 20px;
        }
        
        .protection-demo h4 {
            color: #2c5282;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .protection-demo p {
            font-size: 13px;
            color: #2c5282;
            margin: 5px 0;
        }
        
        .protection-demo code {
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
            color: #48bb78;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📁 Penampil File</h1>
            <p>Versi Aman</p>
        </div>
        
        <div class="security-info">
            <h3>✅ Fitur Keamanan:</h3>
            <ul>
                <li>Akses file berbasis whitelist saja</li>
                <li>Identifikasi UUID mencegah tebakan path</li>
                <li>Validasi path dan pencegahan traversal</li>
                <li>Verifikasi realpath</li>
                <li>Logging akses (dalam produksi)</li>
            </ul>
        </div>
        
        <div class="file-selector">
            <div class="section-title">📂 File yang Tersedia (Klik untuk Melihat)</div>
            <div class="file-grid">
                <?php foreach ($allowed_files as $uuid => $file_info): ?>
                    <a href="?file=<?php echo htmlspecialchars($uuid); ?>" class="file-card">
                        <div class="file-icon">📄</div>
                        <div class="file-name"><?php echo htmlspecialchars($file_info['display_name']); ?></div>
                        <div class="file-uuid"><?php echo htmlspecialchars($uuid); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php if ($success && $file_content): ?>
            <div class="result-container">
                <div class="file-content">
                    <div class="file-header">
                        <span class="file-name-display">📄 <?php echo htmlspecialchars($display_name); ?></span>
                        <span class="success-badge">✓ Akses Aman</span>
                    </div>
                    <?php echo htmlspecialchars($file_content); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="result-container">
                <div class="alert alert-error">
                    ❌ <?php echo htmlspecialchars($error_message); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="protection-demo">
            <h4>🛡️ Pencegahan Serangan LFI</h4>
            <p><strong>Serangan ini sekarang DIBLOKIR:</strong></p>
            <code>../../../etc/passwd - ❌ Diblokir oleh whitelist</code>
            <code>../../config.php - ❌ Diblokir oleh whitelist</code>
            <code>uuid-tidak-valid - ❌ Diblokir oleh validasi UUID</code>
            <p style="margin-top:10px;"><strong>Mengapa aman:</strong></p>
            <ul style="margin-left:20px; margin-top:5px; font-size:13px; color:#2c5282;">
                <li>Hanya UUID yang di-whitelist yang diterima</li>
                <li>Karakter path traversal tidak efektif</li>
                <li>Verifikasi realpath memastikan file dalam direktori yang diizinkan</li>
                <li>Basename mencegah manipulasi path</li>
            </ul>
        </div>
        
        <div class="back-link">
            <a href="../index.php">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>