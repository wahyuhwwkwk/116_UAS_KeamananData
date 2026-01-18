<?php
/**
 * Sistem Komentar - VERSI RENTAN
 * 
 * Kerentanan:
 * 1. XSS - Tidak ada sanitasi input
 * 2. Tidak ada CSRF token
 * 3. Render HTML langsung
 * 4. Tidak ada output encoding
 */

session_start();

// Rentan: Simpan komentar di session (atau bisa di database)
if (!isset($_SESSION['comments'])) {
    $_SESSION['comments'] = [
        ['id' => 1, 'author' => 'Sistem', 'text' => 'Selamat datang di sistem komentar!', 'time' => date('Y-m-d H:i:s')]
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $_POST['comment'] ?? '';
    
    // Rentan: Tidak ada validasi CSRF token
    // Rentan: Tidak ada proteksi XSS, penyimpanan langsung
    if (!empty(trim($comment))) {
        $new_comment = [
            'id' => count($_SESSION['comments']) + 1,
            'author' => 'Pengguna',
            'text' => $comment, // RENTAN: Tidak ada sanitasi!
            'time' => date('Y-m-d H:i:s')
        ];
        
        $_SESSION['comments'][] = $new_comment;
        
        // Redirect untuk mencegah resubmission form
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Handle delete (untuk keperluan demo)
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    foreach ($_SESSION['comments'] as $key => $comment) {
        if ($comment['id'] === $delete_id) {
            unset($_SESSION['comments'][$key]);
            $_SESSION['comments'] = array_values($_SESSION['comments']);
            break;
        }
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Handle reset
if (isset($_GET['reset'])) {
    $_SESSION['comments'] = [
        ['id' => 1, 'author' => 'Sistem', 'text' => 'Selamat datang di sistem komentar!', 'time' => date('Y-m-d H:i:s')]
    ];
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar - Versi Rentan</title>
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: #fff5f5;
            border-left: 4px solid #fc8181;
            padding: 15px;
            margin: 20px;
        }
        
        .vulnerability-warning h3 {
            color: #e53e3e;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .vulnerability-warning ul {
            margin-left: 20px;
            font-size: 13px;
            color: #c53030;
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
            border-color: #f5576c;
            box-shadow: 0 0 0 3px rgba(245,87,108,0.1);
        }
        
        .btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            box-shadow: 0 10px 20px rgba(245,87,108,0.3);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
        
        .xss-hint {
            background: #ebf8ff;
            border: 1px solid #90cdf4;
            border-radius: 10px;
            padding: 15px;
            margin: 20px;
        }
        
        .xss-hint h4 {
            color: #2c5282;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .xss-hint code {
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
            color: #f5576c;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 Sistem Komentar</h1>
            <p>Versi Rentan</p>
        </div>
        
        <div class="vulnerability-warning">
            <h3>⚠️ Kerentanan Keamanan:</h3>
            <ul>
                <li>Tidak ada proteksi XSS (Render HTML langsung)</li>
                <li>Tidak ada validasi CSRF token</li>
                <li>Tidak ada sanitasi input</li>
                <li>Tidak ada content security policy</li>
            </ul>
        </div>
        
        <div class="form-container">
            <!-- Rentan: Tidak ada CSRF token -->
            <form method="POST" action="">
                <div class="form-group">
                    <label for="comment">Tambah Komentar</label>
                    <textarea id="comment" name="comment" placeholder="Masukkan komentar Anda (coba payload XSS...)" required></textarea>
                </div>
                <button type="submit" class="btn">Kirim Komentar</button>
            </form>
        </div>
        
        <div class="comments-section">
            <div class="comments-header">
                <h2>Komentar (<?php echo count($_SESSION['comments']); ?>)</h2>
                <a href="?reset=1" class="btn btn-small btn-secondary">Reset Komentar</a>
            </div>
            
            <?php if (empty($_SESSION['comments'])): ?>
                <div class="empty-state">
                    <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                </div>
            <?php else: ?>
                <?php foreach ($_SESSION['comments'] as $comment): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <div class="comment-author">
                                <div class="avatar"><?php echo substr($comment['author'], 0, 1); ?></div>
                                <div class="author-info">
                                    <span class="author-name"><?php echo htmlspecialchars($comment['author']); ?></span>
                                    <span class="comment-time"><?php echo $comment['time']; ?></span>
                                </div>
                            </div>
                            <?php if ($comment['id'] !== 1): ?>
                                <a href="?delete=<?php echo $comment['id']; ?>" class="btn btn-small btn-secondary">Hapus</a>
                            <?php endif; ?>
                        </div>
                        <!-- RENTAN: Output langsung tanpa escaping! -->
                        <div class="comment-text">
                            <?php echo $comment['text']; // KERENTANAN XSS! ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="xss-hint">
            <h4>💡 Payload Tes XSS:</h4>
            <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
            <code>&lt;img src=x onerror="alert('XSS')"&gt;</code>
            <code>&lt;svg onload="alert('XSS')"&gt;</code>
        </div>
        
        <div class="back-link">
            <a href="../index.php">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>