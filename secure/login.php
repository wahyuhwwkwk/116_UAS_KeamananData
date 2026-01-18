<?php
/**
 * Modul Login - VERSI AMAN
 * 
 * Kontrol Keamanan:
 * 1. Rate limiting - Maks 5 percobaan per 15 menit
 * 2. Kebijakan password kuat
 * 3. Penguncian akun setelah percobaan gagal
 * 4. Password hashing dengan bcrypt
 * 5. Manajemen session
 */

session_start();

// Aman: Gunakan password yang di-hash dengan bcrypt
// Password: Admin@12345
$valid_username = "admin";
$valid_password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // bcrypt hash dari "Admin@12345"

// Inisialisasi rate limiting
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = time();
    $_SESSION['lockout_until'] = 0;
}

$error_message = "";
$success_message = "";
$is_locked = false;

// Cek apakah akun dikunci
if ($_SESSION['lockout_until'] > time()) {
    $is_locked = true;
    $remaining_time = ceil(($_SESSION['lockout_until'] - time()) / 60);
    $error_message = "Akun dikunci karena terlalu banyak percobaan gagal. Silakan coba lagi dalam {$remaining_time} menit.";
}

// Reset percobaan setelah 15 menit
if (time() - $_SESSION['last_attempt_time'] > 900) { // 15 menit
    $_SESSION['login_attempts'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_locked) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validasi persyaratan password kuat
    $password_errors = [];
    if (strlen($password) < 8) {
        $password_errors[] = "minimal 8 karakter";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $password_errors[] = "satu huruf besar";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $password_errors[] = "satu huruf kecil";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $password_errors[] = "satu angka";
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $password_errors[] = "satu karakter spesial";
    }
    
    // Aman: Verifikasi dengan password yang di-hash
    if ($username === $valid_username && password_verify($password, $valid_password_hash)) {
        // Reset percobaan pada login berhasil
        $_SESSION['login_attempts'] = 0;
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        
        // Aman: Regenerasi session ID untuk mencegah session fixation
        session_regenerate_id(true);
        
        $success_message = "Login berhasil! Selamat datang " . htmlspecialchars($username);
    } else {
        // Tambah percobaan gagal
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        
        // Aman: Kunci akun setelah 5 percobaan gagal
        if ($_SESSION['login_attempts'] >= 5) {
            $_SESSION['lockout_until'] = time() + 1800; // Kunci selama 30 menit
            $error_message = "Terlalu banyak percobaan gagal. Akun dikunci selama 30 menit.";
        } else {
            $remaining_attempts = 5 - $_SESSION['login_attempts'];
            
            if (!empty($password_errors)) {
                $error_message = "Password harus mengandung: " . implode(", ", $password_errors) . ". {$remaining_attempts} percobaan tersisa.";
            } else {
                $error_message = "Nama pengguna atau password tidak valid. {$remaining_attempts} percobaan tersisa.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Versi Aman</title>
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
            border-color: #48bb78;
            box-shadow: 0 0 0 3px rgba(72,187,120,0.1);
        }
        
        .password-requirements {
            background: #f7fafc;
            border-radius: 8px;
            padding: 12px;
            margin-top: 10px;
            font-size: 12px;
            color: #4a5568;
        }
        
        .password-requirements ul {
            margin-left: 20px;
            margin-top: 5px;
        }
        
        .password-requirements li {
            margin: 3px 0;
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(72,187,120,0.3);
        }
        
        .btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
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
        
        .alert-warning {
            background: #fffaf0;
            color: #c05621;
            border: 1px solid #fbd38d;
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
        
        .attempts-info {
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            background: #ebf8ff;
            border-radius: 8px;
            font-size: 13px;
            color: #2c5282;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #48bb78;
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
            <h1>🔐 Modul Login</h1>
            <p>Versi Aman</p>
        </div>
        
        <div class="security-info">
            <h3>✅ Fitur Keamanan:</h3>
            <ul>
                <li>Rate limiting (5 percobaan per 15 menit)</li>
                <li>Kebijakan password kuat diterapkan</li>
                <li>Penguncian akun setelah percobaan gagal</li>
                <li>Password hashing dengan bcrypt</li>
                <li>Langkah-langkah keamanan session</li>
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
                    <input type="text" id="username" name="username" 
                           placeholder="Masukkan nama pengguna" 
                           <?php echo $is_locked ? 'disabled' : 'required'; ?>>
                </div>
                
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Masukkan kata sandi" 
                           <?php echo $is_locked ? 'disabled' : 'required'; ?>>
                    
                    <div class="password-requirements">
                        <strong>Persyaratan Password:</strong>
                        <ul>
                            <li>Minimal 8 karakter</li>
                            <li>Minimal satu huruf besar</li>
                            <li>Minimal satu huruf kecil</li>
                            <li>Minimal satu angka</li>
                            <li>Minimal satu karakter spesial</li>
                        </ul>
                    </div>
                </div>
                
                <button type="submit" class="btn" <?php echo $is_locked ? 'disabled' : ''; ?>>
                    <?php echo $is_locked ? 'Akun Dikunci' : 'Masuk'; ?>
                </button>
            </form>
            
            <?php if (!$is_locked): ?>
                <div class="attempts-info">
                    Percobaan login: <?php echo $_SESSION['login_attempts']; ?> / 5
                </div>
            <?php endif; ?>
            
            <div class="hint">
                <p>💡 <strong>Kredensial Tes:</strong></p>
                <p>Nama Pengguna: <code>admin</code></p>
                <p>Password: <code>Admin@12345</code></p>
            </div>
            
            <div class="back-link">
                <a href="../index.php">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>