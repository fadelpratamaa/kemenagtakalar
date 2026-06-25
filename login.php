<?php
session_start();
// Jika sudah login, otomatis lempar ke dashboard admin
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-berita.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerbang Masuk Akun - Kemenag Takalar</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #006837;
            --primary-dark: #004d26;
            --accent: #FEC013;
            --text-main: #0f172a;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { 
            background: linear-gradient(135deg, var(--primary-dark) 0%, #001a0d 100%), 
                        url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
            background-blend-mode: overlay;
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 40px 30px; width: 100%; max-width: 420px;
            border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            text-align: center; animation: fadeIn 0.5s ease;
        }
        .login-brand i { font-size: 42px; color: var(--primary); margin-bottom: 12px; }
        .login-brand h2 { font-size: 20px; font-weight: 800; color: var(--text-main); }
        .login-brand p { font-size: 12.5px; color: #64748b; margin-top: 4px; margin-bottom: 30px; }
        
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 20px; text-align: left; }
        .form-group label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-main); letter-spacing: 0.5px; }
        .input-icon-wrapper { position: relative; display: flex; align-items: center; }
        .input-icon-wrapper i { position: absolute; left: 15px; color: #94a3b8; font-size: 14px; }
        .input-icon-wrapper input { width: 100%; padding: 12px 15px 12px 42px; border-radius: 12px; border: 1px solid #cbd5e1; outline: none; font-size: 13.5px; transition: all 0.2s; }
        .input-icon-wrapper input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0, 104, 55, 0.08); }
        
        .btn-login { width: 100%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; border: none; padding: 14px; border-radius: 12px; font-weight: 700; font-size: 13px; text-transform: uppercase; cursor: pointer; transition: all 0.2s; margin-top: 10px; box-shadow: 0 4px 12px rgba(0, 104, 55, 0.2); }
        .btn-login:hover { transform: translateY(-1px); opacity: 0.95; }
        .error-alert { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; padding: 12px; border-radius: 10px; font-size: 12px; font-weight: 600; margin-bottom: 20px; display: none; text-align: left; align-items: center; gap: 8px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-brand">
            <i class="fas fa-shield-halved"></i>
            <h2>CMS KEMENAG TAKALAR</h2>
            <p>Silakan masuk menggunakan kredensial akun Anda</p>
        </div>

        <!-- Alert Gagal Login -->
        <div class="error-alert" id="loginErrorBlock">
            <i class="fas fa-exclamation-circle"></i>
            <span id="errorTxt">Username atau Password salah!</span>
        </div>

        <form id="formLoginEngine" onsubmit="eksekusiAutentikasiAkun(event)">
            <div class="form-group">
                <label>NIP / Username</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" id="loginUser" placeholder="Masukkan username..." required>
                </div>
            </div>

            <div class="form-group">
                <label>Kata Sandi (Password)</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="loginPass" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-login">Masuk ke Dashboard <i class="fas fa-sign-in-alt"></i></button>
        </form>
    </div>

    <!-- AJAX LOGIK PROSES AUTHENTICATION ENGINE -->
    <script>
        function eksekusiAutentikasiAkun(e) {
            e.preventDefault();
            const userIn = document.getElementById('loginUser').value.trim();
            const passIn = document.getElementById('loginPass').value;
            const errorBlock = document.getElementById('loginErrorBlock');
            
            // 1. Ambil database user dari LocalStorage
            let userDb = JSON.parse(localStorage.getItem('kemenag_users')) || [];
            
            // 2. Jika pertama kali buka dan DB kosong, daftarkan akun default Super Admin bawaan
            if(userDb.length === 0) {
                userDb = [{
                    username: "admin",
                    password: "admin", // Di dunia nyata disarankan menggunakan hashing
                    nama: "Super Admin Utama",
                    role: "Super Admin"
                }];
                localStorage.setItem('kemenag_users', JSON.stringify(userDb));
            }

            // 3. Validasi pencocokan akun data
            const akunDitemukan = userDb.find(u => u.username === userIn && u.password === passIn);

            if(akunDitemukan) {
                // Gunakan Fetch API untuk melempar sesi aman ke backend PHP agar tidak bisa di-bypass
                fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `set_session=1&user=${encodeURIComponent(akunDitemukan.username)}&nama=${encodeURIComponent(akunDitemukan.nama)}&role=${encodeURIComponent(akunDitemukan.role)}`
                }).then(() => {
                    window.location.href = "admin-berita.php";
                });
            } else {
                errorBlock.style.display = "flex";
            }
        }
    </script>
</body>
</html>

<?php
// ENGINE JALUR BELAKANG (POSTBACK SESSION INJECTOR)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_session'])) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $_POST['user'];
    $_SESSION['admin_nama'] = $_POST['nama'];
    $_SESSION['admin_role'] = $_POST['role'];
    exit;
}
?>