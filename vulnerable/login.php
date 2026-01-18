<?php
/**
 * Modul Login - VERSI RENTAN
 * 
 * Kerentanan:
 * 1. Tidak ada rate limiting - Brute force mungkin terjadi
 * 2. Password lemah diterima
 * 3. Tidak ada penguncian akun
 * 4. Perbandingan password plain text
 */

session_start();

// Rentan: Kredensial hard-coded dengan password lemah
$valid_username = "admin";
$valid_password = "12345"; // PASSWORD LEMAH!

$error_message = "";
$success_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Rentan: Tidak ada rate limiting, percobaan tidak terbatas
    // Rentan: Perbandingan string langsung, tidak ada hashing
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $success_message = "Login berhasil! Selamat datang " . htmlspecialchars($username);
    } else {
        // Rentan: Mengungkapkan field mana yang salah
        $error_message = "Nama pengguna atau password tidak valid. Coba lagi!";
        // Tidak ada penghitung percobaan, tidak ada penguncian
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Versi Rentan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: #fee;
            border-left: 4px solid #e53e3e;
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
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2d3748;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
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
        
        .hint {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background: #f7fafc;
            border-radius: 10px;
            font-size: 13px;
            color: #4a5568;
        }
        
        .hint p {
            margin: 5px 0;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #667eea;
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
            <h1>🔓 Modul Login</h1>
            <p>Versi Rentan</p>
        </div>
        
        <div class="vulnerability-warning">
            <h3>⚠️ Kerentanan Keamanan:</h3>
            <ul>
                <li>Tidak ada rate limiting (Brute force mungkin terjadi)</li>
                <li>Password lemah diterima (12345)</li>
                <li>Tidak ada mekanisme penguncian akun</li>
                <li>Perbandingan password plain text</li>
            </ul>
        </div>
        
        <div class="form-container">
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Nama Pengguna</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan nama pengguna" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>
                
                <button type="submit" class="btn">Masuk</button>
            </form>
            
            <div class="hint">
                <p>💡 <strong>Petunjuk:</strong> Nama pengguna adalah "admin"</p>
                <p>🔐 Coba password umum untuk pengujian...</p>
            </div>
            
            <div class="back-link">
                <a href="../index.php">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>