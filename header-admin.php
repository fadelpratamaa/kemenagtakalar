<?php
// 1. Jalankan fungsi Sesi di baris paling atas dokumen
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. PROTEKSI INSTAN: Jika user mencoba bypass URL tanpa login, tendang ke login.php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 3. Logika Aksi Logout Sistem
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Portal Kemenag Takalar</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ==================== VARIABEL GLOBAL DESAIN PREMIUM ==================== */
        :root {
            --primary: #006837;
            --primary-dark: #004d26;
            --accent: #FEC013;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --bg-light: #f1f5f9;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --sidebar-w: 260px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        [data-theme="dark"] {
            --bg-body: #0b0f19;
            --bg-card: #151f32;
            --bg-light: #1d293e;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border: #223147;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; overflow-x: hidden; transition: background 0.3s; }

        /* SIDEBAR STYLING */
        .sidebar { width: var(--sidebar-w); background: linear-gradient(180deg, var(--primary-dark) 0%, #002613 100%); color: #ffffff; padding: 30px 20px; display: flex; flex-direction: column; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100; box-shadow: 4px 0 24px rgba(0,0,0,0.1); }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 35px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; }
        .sidebar-brand i { font-size: 26px; color: var(--accent); }
        .sidebar-brand h3 { font-size: 15px; font-weight: 800; letter-spacing: 0.5px; line-height: 1.3; color: #fff; }
        .sidebar-brand span { display: block; font-size: 10px; color: rgba(255,255,255,0.5); font-weight: 500; }
        
        .sidebar-container-menus { display: flex; flex-direction: column; justify-content: space-between; height: calc(100% - 80px); }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 6px; }
        .sidebar-item a { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: rgba(255,255,255,0.7); font-size: 13.5px; font-weight: 600; text-decoration: none; border-radius: var(--radius-md); transition: all 0.2s ease; }
        .sidebar-item a:hover { background: rgba(255,255,255,0.08); color: #ffffff; }
        .sidebar-item.active a { background: var(--accent); color: #002613; font-weight: 700; }

        /* WORKSPACE MAIN */
        .main-content { margin-left: var(--sidebar-w); width: calc(100% - var(--sidebar-w)); padding: 40px; min-height: 100vh; transition: all 0.3s ease; }
        .top-navbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; gap: 20px; }
        .page-title h2 { font-size: 22px; font-weight: 800; color: var(--text-main); }
        .page-title p { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        .top-navbar-actions { display: flex; align-items: center; gap: 15px; }
        .theme-toggle-btn { background: var(--bg-card); border: 1px solid var(--border); color: var(--text-main); width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); }
        
        .profile-badge { display: flex; align-items: center; gap: 12px; background: var(--bg-card); padding: 6px 16px 6px 6px; border-radius: 30px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
        .profile-badge img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .profile-badge span { font-size: 12.5px; font-weight: 700; }
        .role-indicator { font-size: 10px; background: var(--primary); color: white; padding: 2px 8px; border-radius: 20px; font-weight: 800; margin-left: 5px; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; padding: 20px 10px; }
            .sidebar-brand h3, .sidebar-item span { display: none; }
            .main-content { margin-left: 70px; width: calc(100% - 70px); padding: 20px; }
            .top-navbar { flex-direction: column; align-items: flex-start; gap: 15px; }
            .top-navbar-actions { width: 100%; justify-content: space-between; }
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-shield-halved"></i>
            <h3>KEMENAG<span>Takalar Panel v2.5</span></h3>
        </div>
        <div class="sidebar-container-menus">
            <ul class="sidebar-menu">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                <li class="sidebar-item <?php echo ($current_page == 'admin-berita.php') ? 'active' : ''; ?>">
                    <a href="admin-berita.php"><i class="fas fa-newspaper"></i> <span>Kelola Berita</span></a>
                </li>
                <li class="sidebar-item <?php echo ($current_page == 'admin-pengumuman.php') ? 'active' : ''; ?>">
                    <a href="admin-pengumuman.php"><i class="fas fa-bullhorn"></i> <span>Kelola Pengumuman</span></a>
                </li>
                <li class="sidebar-item">
                    <a href="index.php" target="_blank"><i class="fas fa-globe"></i> <span>Lihat Website</span></a>
                </li>
            </ul>
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="?action=logout" style="color:#ef4444; background: rgba(239,68,68,0.05);"><i class="fas fa-power-off"></i> <span>Keluar (Logout)</span></a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-content">
        
        <header class="top-navbar">
            <div class="page-title">
                <h2>Ruang Kontrol Internal</h2>
                <p>Hak Akses Pengelolaan Data Publikasi Humas Kantor</p>
            </div>
            <div class="top-navbar-actions">
                <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" title="Ubah Tema Visual"><i class="fas fa-moon"></i></button>
                <div class="profile-badge">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=100" alt="Avatar Admin">
                    <span><?php echo isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Humas'; ?> <span class="role-indicator"><?php echo isset($_SESSION['admin_role']) ? $_SESSION['admin_role'] : 'Operator'; ?></span></span>
                </div>
            </div>
        </header>