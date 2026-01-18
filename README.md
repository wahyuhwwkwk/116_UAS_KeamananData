# UAS Keamanan Data dan Informasi - Praktikum
## Security Testing Web Application

**Mata Kuliah**:(Keamanan Data dan Informasi Praktikum)  
**Dosen**: Dr. Dhendra Marutho, S.Kom., M.Kom  

---

## 📋 Deskripsi Proyek

Aplikasi web ini dibuat untuk memenuhi UAS Keamanan Data dan Informasi Praktikum. Aplikasi ini memiliki **dua versi**:
- **Versi Vulnerable** (`/vulnerable`): Aplikasi dengan kerentanan keamanan yang disengaja
- **Versi Secure** (`/secure`): Aplikasi dengan mitigasi keamanan yang diterapkan

---

## 🎯 Modul Kerentanan

### 1. Login Module
**Jenis Kerentanan**: Brute Force & Weak Password

**Deskripsi Kerentanan**:
- Tidak ada rate limiting untuk mencegah brute force attack
- Menerima password lemah (kurang dari 8 karakter)
- Tidak ada mekanisme account lockout setelah beberapa kali percobaan gagal
- Password tidak di-hash dengan baik

**Parameter/Flow yang Menyebabkan Kerentanan**:
- Form login tidak membatasi jumlah request
- Validasi password hanya mengecek kecocokan string tanpa pengecekan kompleksitas
- Session tidak ter-timeout dengan baik

### 2. Comment System
**Jenis Kerentanan**: XSS (Cross-Site Scripting) & CSRF

**Deskripsi Kerentanan**:
- Input dari user langsung di-render tanpa sanitasi
- Tidak ada CSRF token untuk validasi request
- Tidak ada Content Security Policy (CSP)
- Memungkinkan eksekusi script berbahaya

**Parameter/Flow yang Menyebabkan Kerentanan**:
- Textarea comment menerima HTML/JavaScript tags
- Data comment disimpan dan ditampilkan tanpa escape HTML entities
- Tidak ada validasi origin request

### 3. File Viewer
**Jenis Kerentanan**: LFI (Local File Inclusion)

**Deskripsi Kerentanan**:
- Tidak ada validasi path input
- Memungkinkan directory traversal (../)
- Tidak ada whitelist file yang boleh diakses
- File system dapat diakses tanpa authorization

**Parameter/Flow yang Menyebabkan Kerentanan**:
- Parameter `filename` langsung digunakan untuk membaca file
- Tidak ada filtering untuk karakter seperti `../`
- Tidak ada pengecekan apakah file berada di directory yang diizinkan

---

## 🛡️ Kontrol Keamanan (Versi Secure)

### 1. Login Module - Mitigasi
- ✅ **Rate Limiting**: Maksimal 5 percobaan login dalam 15 menit
- ✅ **Password Hashing**: Menggunakan bcrypt dengan salt
- ✅ **Strong Password Policy**: Minimal 8 karakter, kombinasi huruf, angka, dan simbol
- ✅ **Account Lockout**: Lock selama 30 menit setelah 5 kali gagal
- ✅ **Session Management**: Session timeout 30 menit

### 2. Comment System - Mitigasi
- ✅ **Input Validation**: Sanitasi HTML menggunakan htmlspecialchars()
- ✅ **CSRF Token**: Token unik untuk setiap form submission
- ✅ **Content Security Policy**: Header CSP untuk mencegah inline script
- ✅ **Output Encoding**: Semua output di-encode sebelum render
- ✅ **XSS Prevention**: Strip semua HTML tags dari input

### 3. File Viewer - Mitigasi
- ✅ **Path Validation**: Whitelist file yang boleh diakses
- ✅ **Directory Restriction**: File hanya bisa diakses dari folder tertentu
- ✅ **Input Sanitization**: Remove path traversal characters (../)
- ✅ **UUID untuk Identifier**: Gunakan UUID untuk resource identification
- ✅ **Non-Public Storage**: File disimpan di luar document root

---

## 📊 Analisis Risiko

### Login Module
| Aspek | Vulnerable | Secure |
|-------|-----------|---------|
| **Dampak** | HIGH - Akses tidak terauthorisasi ke sistem | LOW - Hanya authorized users |
| **Kemungkinan** | HIGH - Mudah di-brute force | LOW - Rate limiting aktif |
| **Prioritas Perbaikan** | CRITICAL | ✅ FIXED |

### Comment System
| Aspek | Vulnerable | Secure |
|-------|-----------|---------|
| **Dampak** | HIGH - XSS bisa mencuri session/cookies | LOW - Input tersanitasi |
| **Kemungkinan** | HIGH - Setiap user bisa inject script | LOW - Multiple layer protection |
| **Prioritas Perbaikan** | CRITICAL | ✅ FIXED |

### File Viewer
| Aspek | Vulnerable | Secure |
|-------|-----------|---------|
| **Dampak** | CRITICAL - Akses ke sensitive files | LOW - File access terbatas |
| **Kemungkinan** | HIGH - Path traversal mudah dilakukan | LOW - Whitelist & validation |
| **Prioritas Perbaikan** | CRITICAL | ✅ FIXED |

---

## 🔧 Instalasi dan Cara Menjalankan

### Prasyarat
- PHP 7.4 atau lebih tinggi
- Web server (Apache/Nginx) atau PHP built-in server
- Browser modern (Chrome, Firefox, Edge)
- (Opsional) Burp Suite untuk testing

### Langkah Instalasi

#### 1. Clone/Download Project
```bash
git clone [URL_REPOSITORY]
cd uas-keamanan-wahyu_c2c023116
```

#### 2. Struktur Folder
```
uas-keamanan-wahyu_c2c023116/
├── vulnerable/
│   ├── login.php
│   ├── comments.php
│   └── fileviewer.php
├── secure/
│   ├── login.php
│   ├── comments.php
│   └── fileviewer.php
├── index.php
└── README.md
```

#### 3. Jalankan Server

**Opsi A: Menggunakan PHP Built-in Server (Recommended)**
```bash
# Jalankan dari root folder
php -S localhost:8000
```

**Opsi B: Menggunakan XAMPP**
1. Copy folder project ke `C:\xampp\htdocs\`
2. Start Apache di XAMPP Control Panel
3. Akses via `http://localhost/uas-keamanan-wahyu_c2c023116/`

**Opsi C: Menggunakan Laragon**
1. Copy folder project ke `C:\laragon\www\`
2. Start All di Laragon
3. Akses via `http://localhost/uas-keamanan-wahyu_c2c023116/`

#### 4. Akses Aplikasi
- Buka browser dan akses: `http://localhost:8000`
- Pilih versi yang ingin diuji (Vulnerable/Secure)

---

## 🧪 Cara Testing

### Testing Login Module (Brute Force)

**Versi Vulnerable:**
1. Buka halaman login vulnerable
2. Gunakan Burp Suite Intruder:
   - Intercept request login
   - Set username: `admin`
   - Set password sebagai payload position
   - Load password list (rockyou.txt)
   - Start attack
3. Observasi: Tidak ada pembatasan, brute force berhasil

**Versi Secure:**
1. Coba login dengan password salah 5x
2. Observasi: Akun ter-lock selama 30 menit
3. Rate limiting mencegah automated attack

### Testing Comment System (XSS)

**Versi Vulnerable:**
1. Buka halaman comments vulnerable
2. Input payload XSS:
   ```html
   <script>alert('XSS')</script>
   ```
   atau
   ```html
   <img src=x onerror="alert('XSS')">
   ```
3. Observasi: Script tereksekusi saat page reload

**Versi Secure:**
1. Input payload yang sama
2. Observasi: Script tidak tereksekusi, ditampilkan sebagai text
3. CSRF token mencegah request dari origin lain

### Testing File Viewer (LFI)

**Versi Vulnerable:**
1. Buka halaman file viewer vulnerable
2. Input path traversal:
   ```
   ../../../etc/passwd
   ```
   atau
   ```
   ../../config.php
   ```
3. Observasi: File sensitive bisa diakses

**Versi Secure:**
1. Coba input yang sama
2. Observasi: Hanya file dalam whitelist yang bisa diakses
3. Path traversal di-block

---

## 📸 Screenshot Testing

Screenshots disimpan dalam folder `/screenshots/`:
- `login-vulnerable-bruteforce.png`
- `login-secure-ratelimit.png`
- `comments-vulnerable-xss.png`
- `comments-secure-sanitized.png`
- `fileviewer-vulnerable-lfi.png`
- `fileviewer-secure-whitelist.png`

---

## 🔐 Credentials Testing

### Login Module
**Vulnerable Version:**
- Username: `admin`
- Password: `12345` (weak password)

**Secure Version:**
- Username: `admin`
- Password: `Admin@12345` (strong password required)

---

## 📚 Teknik Pengujian

### 1. Manual Testing
- Inspect Network tab di browser DevTools
- Cek request/response headers
- Test berbagai input edge cases

### 2. Burp Suite Testing
- Proxy semua traffic melalui Burp
- Gunakan Repeater untuk modifikasi request
- Gunakan Intruder untuk brute force
- Analisa response di HTTP History

### 3. OWASP ZAP (Alternatif)
- Automated scan untuk vulnerability
- Spider untuk crawling
- Active scan untuk testing

---

## 🎓 Kesimpulan

Aplikasi ini mendemonstrasikan:
1. **3 kerentanan umum** dalam aplikasi web
2. **Teknik exploitasi** untuk masing-masing vulnerability
3. **Best practices mitigasi** keamanan
4. **Pentingnya secure coding** dalam development

### Pembelajaran Utama:
- ✅ Never trust user input
- ✅ Always validate and sanitize data
- ✅ Implement proper authentication & authorization
- ✅ Use security headers
- ✅ Keep security updated & tested

---

## 📝 Referensi

- OWASP Top 10 Web Application Security Risks
- CWE (Common Weakness Enumeration)
- SANS Top 25 Most Dangerous Software Errors
- PHP Security Best Practices
- Web Security Testing Guide

---

## 👨‍💻 Informasi Pengembang

**Nama**: Wahyu Hadi Wibowo  
**NIM**: C2C023116 
**Kelas**: D  
**Mata Kuliah**: Keamanan Data dan Informasi (Praktikum)  
**Dosen**: Dr. Dhendra Marutho, S.Kom., M.Kom

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik - UAS Keamanan Data dan Informasi Praktikum.

**⚠️ DISCLAIMER**: Aplikasi ini sengaja dibuat vulnerable untuk tujuan pembelajaran. Jangan gunakan kode dari versi vulnerable untuk aplikasi production!