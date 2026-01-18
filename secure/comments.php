<?php
/**
 * Sistem Komentar - VERSI AMAN
 * 
 * Kontrol Keamanan:
 * 1. Proteksi CSRF token
 * 2. Pencegahan XSS dengan sanitasi input
 * 3. Output encoding
 * 4. Validasi input
 * 5. Content Security Policy
 */

session_start();

// Aman: Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Aman: Inisialisasi komentar
if (!isset($_SESSION['comments'])) {
    $_SESSION['comments'] = [
        ['id' => 1, 'author' => 'Sistem', 'text' => 'Selamat datang di sistem komentar yang aman!', 'time' => date('Y-m-d H:i:s')]
    ];
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aman: Validasi CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_message = "Token CSRF tidak valid. Silakan refresh halaman dan coba lagi.";
    } else {
        $comment = $_POST['comment'] ?? '';
        
        // Aman: Validasi panjang input
        if (empty(trim($comment))) {
            $error_message = "Komentar tidak boleh kosong.";
        } elseif (strlen($comment) > 1000) {
            $error_message = "Komentar terlalu panjang (maks 1000 karakter).";
        } else {
            // Aman: Sanitasi input - strip semua HTML tags
            $clean_comment = strip_tags($comment);
            
            // Aman: Pencegahan XSS tambahan
            $clean_comment = htmlspecialchars($clean_comment, ENT_QUOTES, 'UTF-8');
            
            // Cek pola yang mencurigakan
            $suspicious_patterns = ['<script', 'javascript:', 'onerror=', 'onload=', '<iframe', '<object'];
            $is_suspicious = false;
            foreach ($suspicious_patterns as $pattern) {
                if (stripos($comment, $pattern) !== false) {
                    $is_suspicious = true;
                    break;
                }
            }
            
            if ($is_suspicious) {
                $error_message = "Komentar mengandung konten yang berpotensi berbahaya dan diblokir.";
            } else {
                $new_comment = [
                    'id' => count($_SESSION['comments']) + 1,
                    'author' => 'Pengguna',
                    'text' => $clean_comment, // Tersanitasi!
                    'time' => date('Y-m-d H:i:s')
                ];
                
                $_SESSION['comments'][] = $new_comment;
                $success_message = "Komentar berhasil diposting!";
                
                // Regenerasi CSRF token setelah post berhasil
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['csrf'])) {
    if ($_GET['csrf'] === $_SESSION['csrf_token']) {
        $delete_id = (int)$_GET['delete'];
        foreach ($_SESSION['comments'] as $key => $comment) {
            if ($comment['id'] === $delete_id && $delete_id !== 1) {
                unset($_SESSION['comments'][$key]);
                $_SESSION['comments'] = array_values($_SESSION['comments']);
                break;
            }
        }
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Handle reset
if (isset($_GET['reset']) && isset($_GET['csrf'])) {
    if ($_GET['csrf'] === $_SESSION['csrf_token']) {
        $_SESSION['comments'] = [
            ['id' => 1, 'author' => 'Sistem', 'text' => 'Selamat datang di sistem komentar yang aman!', 'time' => date('Y-m-d H:i:s')]
        ];
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar - Versi Aman</title>
    <!-- Aman: Content Security Policy -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; style-src 'unsafe-inline'; script-src 'none';">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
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
        
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
            transition: all 0.3s;
        }
        
        textarea:focus {
            outline: none;
            border-color: #48bb78;
            box-shadow: 0 0 0 3px rgba(72,187,120,0.1);
        }
        
        .btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(72,187,120,0.3);
        }
        
        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #2d3748;
        }
        
        .btn-secondary:hover {
            background: #cbd5e0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .comments-section {
            padding: 30px;
        }
        
        .comments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .comments-header h2 {
            font-size: 20px;
            color: #2d3748;
        }
        
        .comment {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            transition: box-shadow 0.3s;
        }
        
        .comment:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .comment-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .comment-author {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        
        .author-info {
            display: flex;
            flex-direction: column;
        }
        
        .author-name {
            font-weight: 600;
            color: #2d3748;
        }
        
        .comment-time {
            font-size: 12px;
            color: #718096;
        }
        
        .comment-text {
            color: #4a5568;
            line-height: 1.6;
            word-wrap: break-word;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background: #fee;
            color: #c53030;
            border: 1px solid #fc8181;
        }
        
        .alert-success {
            background: #f0fff4;
            color: #276749;
            border: 1px solid #9ae6b4;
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
            overflow-x: auto;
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
        
        .char-count {
            text-align: right;
            font-size: 12px;
            color: #718096;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 Sistem Komentar</h1>
            <p>Versi Aman</p>
        </div>
        
        <div class="security-info">
            <h3>✅ Fitur Keamanan:</h3>
            <ul>
                <li>Validasi CSRF token</li>
                <li>Pencegahan XSS dengan sanitasi</li>
                <li>Output encoding (htmlspecialchars)</li>
                <li>Validasi input dan batas panjang</li>
                <li>Header Content Security Policy</li>
            </ul>
        </div>
        
        <div class="form-container">
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    ❌ <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <!-- Aman: CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <div class="form-group">
                    <label for="comment">Tambah Komentar</label>
                    <textarea id="comment" name="comment" 
                              placeholder="Masukkan komentar Anda (HTML tags akan di-strip untuk keamanan)" 
                              maxlength="1000" required></textarea>
                    <div class="char-count">Maksimal 1000 karakter</div>
                </div>
                <button type="submit" class="btn">Kirim Komentar (Terlindungi)</button>
            </form>
        </div>
        
        <div class="comments-section">
            <div class="comments-header">
                <h2>Komentar (<?php echo count($_SESSION['comments']); ?>)</h2>
                <a href="?reset=1&csrf=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-small btn-secondary">Reset Komentar</a>
            </div>
            
            <?php foreach ($_SESSION['comments'] as $comment): ?>
                <div class="comment">
                    <div class="comment-header">
                        <div class="comment-author">
                            <div class="avatar"><?php echo substr($comment['author'], 0, 1); ?></div>
                            <div class="author-info">
                                <!-- Aman: Output encoding -->
                                <span class="author-name"><?php echo htmlspecialchars($comment['author']); ?></span>
                                <span class="comment-time"><?php echo htmlspecialchars($comment['time']); ?></span>
                            </div>
                        </div>
                        <?php if ($comment['id'] !== 1): ?>
                            <a href="?delete=<?php echo $comment['id']; ?>&csrf=<?php echo $_SESSION['csrf_token']; ?>" 
                               class="btn btn-small btn-secondary">Hapus</a>
                        <?php endif; ?>
                    </div>
                    <!-- Aman: Sudah tersanitasi saat input, tapi double-encode untuk keamanan -->
                    <div class="comment-text">
                        <?php echo nl2br(htmlspecialchars($comment['text'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="protection-demo">
            <h4>🛡️ Coba Payload XSS - Akan Diblokir!</h4>
            <p>Semua HTML tags di-strip dan karakter spesial di-encode.</p>
            <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
            <code>&lt;img src=x onerror="alert('XSS')"&gt;</code>
            <p style="margin-top:10px;">Payload ini akan dikonversi menjadi teks aman dan ditampilkan tanpa eksekusi.</p>
        </div>
        
        <div class="back-link">
            <a href="../index.php">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>