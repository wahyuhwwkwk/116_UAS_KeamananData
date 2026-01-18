<?php
/**
 * Halaman Index Utama - UAS Keamanan Data dan Informasi
 * 
 * Halaman navigasi untuk mengakses versi rentan dan aman
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAS Keamanan Data dan Informasi - Lab Pengujian Keamanan</title>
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
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        
        .header-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 42px;
            margin-bottom: 15px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .header p {
            font-size: 18px;
            opacity: 0.95;
            margin-bottom: 10px;
        }
        
        .badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            margin-top: 10px;
        }
        
        .warning-banner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .warning-banner h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .warning-banner ul {
            margin-left: 25px;
            line-height: 1.8;
        }
        
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .module-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        
        .module-card:hover {
            transform: translateY(-10px);
        }
        
        .module-header {
            padding: 30px;
            text-align: center;
        }
        
        .module-header.vulnerable {
            background: linear-gradient(135deg, #fc5c7d 0%, #6a82fb 100%);
        }
        
        .module-header.secure {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .module-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        .module-header h2 {
            color: white;
            font-size: 26px;
            margin-bottom: 10px;
        }
        
        .module-header p {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }
        
        .module-body {
            padding: 30px;
        }
        
        .module-description {
            color: #4a5568;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .vulnerabilities-list, .security-list {
            margin-bottom: 25px;
        }
        
        .vulnerabilities-list h4, .security-list h4 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .vulnerabilities-list ul, .security-list ul {
            margin-left: 20px;
            color: #718096;
            font-size: 14px;
        }
        
        .vulnerabilities-list li {
            margin: 8px 0;
            color: #e53e3e;
        }
        
        .security-list li {
            margin: 8px 0;
            color: #38a169;
        }
        
        .module-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .module-link {
            display: block;
            padding: 12px;
            text-align: center;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .module-link.vulnerable {
            background: #fee;
            color: #c53030;
            border: 2px solid #fc8181;
        }
        
        .module-link.vulnerable:hover {
            background: #fc8181;
            color: white;
            transform: scale(1.05);
        }
        
        .module-link.secure {
            background: #f0fff4;
            color: #276749;
            border: 2px solid #9ae6b4;
        }
        
        .module-link.secure:hover {
            background: #48bb78;
            color: white;
            transform: scale(1.05);
        }
        
        .info-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        
        .info-section h2 {
            color: #2d3748;
            margin-bottom: 20px;
            font-size: 28px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .info-item {
            background: #f7fafc;
            padding: 25px;
            border-radius: 15px;
            border-left: 4px solid #667eea;
        }
        
        .info-item h3 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .info-item p {
            color: #4a5568;
            line-height: 1.6;
            font-size: 14px;
        }
        
        .info-item ul {
            margin-left: 20px;
            margin-top: 10px;
            color: #4a5568;
            font-size: 14px;
        }
        
        .info-item li {
            margin: 5px 0;
        }
        
        .footer {
            text-align: center;
            color: white;
            margin-top: 50px;
            padding: 30px;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
        }
        
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">🛡️</div>
            <h1>Laboratorium Pengujian Keamanan</h1>
            <p>UAS Keamanan Data dan Informasi - Praktikum</p>
            <div class="badge">Wahyu C2C023116</div>
        </div>
        
        
        <div class="modules-grid">
            <div class="module-card">
                <div class="module-header vulnerable">
                    <div class="module-icon">🔓</div>
                    <h2>Modul Login</h2>
                    <p>Sistem Autentikasi</p>
                </div>
                <div class="module-body">
                    <p class="module-description">
                        Sistem login yang mendemonstrasikan kerentanan autentikasi dan implementasi amannya.
                    </p>
                    
                    <div class="vulnerabilities-list">
                        <h4>❌ Versi Rentan:</h4>
                        <ul>
                            <li>Tidak ada rate limiting</li>
                            <li>Password lemah diterima</li>
                            <li>Tidak ada penguncian akun</li>
                            <li>Perbandingan plain text</li>
                        </ul>
                    </div>
                    
                    <div class="security-list">
                        <h4>✅ Versi Aman:</h4>
                        <ul>
                            <li>Rate limiting (5/15menit)</li>
                            <li>Kebijakan password kuat</li>
                            <li>Penguncian akun</li>
                            <li>Hashing Bcrypt</li>
                        </ul>
                    </div>
                    
                    <div class="module-links">
                        <a href="vulnerable/login.php" class="module-link vulnerable">Rentan</a>
                        <a href="secure/login.php" class="module-link secure">Aman</a>
                    </div>
                </div>
            </div>
            
            <div class="module-card">
                <div class="module-header vulnerable">
                    <div class="module-icon">💬</div>
                    <h2>Sistem Komentar</h2>
                    <p>Penanganan Input Pengguna</p>
                </div>
                <div class="module-body">
                    <p class="module-description">
                        Sistem komentar yang menunjukkan kerentanan XSS dan CSRF dengan teknik mitigasi yang tepat.
                    </p>
                    
                    <div class="vulnerabilities-list">
                        <h4>❌ Versi Rentan:</h4>
                        <ul>
                            <li>Kerentanan XSS</li>
                            <li>Tidak ada proteksi CSRF</li>
                            <li>Render HTML langsung</li>
                            <li>Tidak ada sanitasi input</li>
                        </ul>
                    </div>
                    
                    <div class="security-list">
                        <h4>✅ Versi Aman:</h4>
                        <ul>
                            <li>Pencegahan XSS</li>
                            <li>Token CSRF</li>
                            <li>Output encoding</li>
                            <li>Validasi input</li>
                        </ul>
                    </div>
                    
                    <div class="module-links">
                        <a href="vulnerable/comments.php" class="module-link vulnerable">Rentan</a>
                        <a href="secure/comments.php" class="module-link secure">Aman</a>
                    </div>
                </div>
            </div>
            
            <div class="module-card">
                <div class="module-header vulnerable">
                    <div class="module-icon">📁</div>
                    <h2>Penampil File</h2>
                    <p>Kontrol Akses File</p>
                </div>
                <div class="module-body">
                    <p class="module-description">
                        Penampil file yang mendemonstrasikan kerentanan Local File Inclusion dan penanganan file yang aman.
                    </p>
                    
                    <div class="vulnerabilities-list">
                        <h4>❌ Versi Rentan:</h4>
                        <ul>
                            <li>Kerentanan LFI</li>
                            <li>Path traversal diizinkan</li>
                            <li>Tidak ada whitelist</li>
                            <li>Akses file langsung</li>
                        </ul>
                    </div>
                    
                    <div class="security-list">
                        <h4>✅ Versi Aman:</h4>
                        <ul>
                            <li>Akses berbasis whitelist</li>
                            <li>Identifikasi UUID</li>
                            <li>Validasi path</li>
                            <li>Verifikasi realpath</li>
                        </ul>
                    </div>
                    
                    <div class="module-links">
                        <a href="vulnerable/fileviewer.php" class="module-link vulnerable">Rentan</a>
                        <a href="secure/fileviewer.php" class="module-link secure">Aman</a>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="footer">
            <p><strong>UAS Keamanan Data dan Informasi (Praktikum)</strong></p>
            <p>Program Studi S1 Informatika</p>
            <p>© 2026</p>
        </div>
    </div>
</body>
</html>