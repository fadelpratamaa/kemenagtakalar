<?php
// 1. TIMING & SESSION GUARD: Keamanan sistem dasar panel admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PROSES LOGOUT: Menghapus session saat tombol logout diklik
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
    <title>Dashboard Admin - Portal Berita Kemenag Takalar</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ==================== 1. VARIABEL DESAIN MODERN ==================== */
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
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.05);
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

        /* ==================== 2. SIDEBAR NAVIGATION ==================== */
        .sidebar { width: var(--sidebar-w); background: linear-gradient(180deg, var(--primary-dark) 0%, #002613 100%); color: #ffffff; padding: 30px 20px; display: flex; flex-direction: column; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100; box-shadow: 4px 0 24px rgba(0,0,0,0.1); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 35px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; }
        .sidebar-brand i { font-size: 26px; color: var(--accent); }
        .sidebar-brand h3 { font-size: 15px; font-weight: 800; letter-spacing: 0.5px; line-height: 1.3; }
        .sidebar-brand span { block; font-size: 10px; color: rgba(255,255,255,0.5); font-weight: 500; }
        
        .sidebar-container-menus { display: flex; flex-direction: column; justify-content: space-between; height: calc(100% - 80px); }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 6px; }
        .sidebar-item a { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: rgba(255,255,255,0.7); font-size: 13.5px; font-weight: 600; text-decoration: none; border-radius: var(--radius-md); transition: all 0.2s ease; }
        .sidebar-item a:hover { background: rgba(255,255,255,0.08); color: #ffffff; }
        .sidebar-item.active a { background: var(--accent); color: #002613; font-weight: 700; box-shadow: var(--shadow-md); }
        
        .sidebar-btn-logout a { background: rgba(239, 68, 68, 0.1); color: #ef4444 !important; font-weight: 700; }
        .sidebar-btn-logout a:hover { background: #ef4444 !important; color: white !important; }

        /* ==================== 3. MAIN WORKSPACE AREA ==================== */
        .main-content { margin-left: var(--sidebar-w); width: calc(100% - var(--sidebar-w)); padding: 40px; min-height: 100vh; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        
        .top-navbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; gap: 20px; }
        .page-title h2 { font-size: 22px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        .top-navbar-actions { display: flex; align-items: center; gap: 15px; }
        .theme-toggle-btn { background: var(--bg-card); border: 1px solid var(--border); color: var(--text-main); width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); transition: all 0.2s; }
        .theme-toggle-btn:hover { background: var(--bg-light); transform: scale(1.05); }
        
        .profile-badge { display: flex; align-items: center; gap: 12px; background: var(--bg-card); padding: 6px 16px; border-radius: 30px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
        .profile-badge img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .profile-badge span { font-size: 12.5px; font-weight: 700; color: var(--text-main); }

        /* Counter Metric Row (Menjadi 3 Kolom) */
        .metrics-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px; }
        .metric-card { background: var(--bg-card); border: 1px solid var(--border); padding: 22px; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: space-between; box-shadow: var(--shadow-sm); transition: transform 0.2s; }
        .metric-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .metric-value { font-size: 26px; font-weight: 800; color: var(--text-main); line-height: 1.2; }
        .metric-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 3px; }
        .metric-icon { width: 46px; height: 46px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 18px; }

        /* Workspace Core Split Grid */
        .workspace-layout { display: grid; grid-template-columns: 1.1fr 1.9fr; gap: 30px; }
        .card-panel { background: var(--bg-card); border: 1px solid var(--border); padding: 26px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); height: fit-content; }
        .card-panel h4 { font-size: 14.5px; font-weight: 800; text-transform: uppercase; border-bottom: 2px solid var(--bg-light); padding-bottom: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; color: var(--text-main); letter-spacing: 0.3px; }
        .card-panel h4 i { color: var(--primary); }

        /* Form Controls */
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .form-group label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-main); letter-spacing: 0.3px; }
        .form-group input, .form-group textarea, .form-group select { padding: 11px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--bg-light); color: var(--text-main); font-size: 13px; outline: none; transition: all 0.2s; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--primary); background: var(--bg-card); box-shadow: 0 0 0 3px rgba(0, 104, 55, 0.08); }
        
        .upload-zone { position: relative; display: flex; flex-direction: column; gap: 8px; background: var(--bg-light); border: 2px dashed var(--border); padding: 18px; border-radius: var(--radius-md); text-align: center; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s; }
        .upload-zone:hover { background: rgba(0, 104, 55, 0.02); border-color: var(--primary); }
        .upload-zone input[type="file"] { position: absolute; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .upload-zone i { font-size: 24px; color: var(--text-muted); margin-bottom: 4px; }
        .upload-zone p { font-size: 11.5px; color: var(--text-muted); font-weight: 600; }
        .img-preview { max-height: 120px; object-fit: contain; border-radius: 6px; display: none; margin-top: 8px; border: 1px solid var(--border); }
        .status-badge-text { font-size: 11px; font-weight: 700; color: #128c7e; display: none; margin-top: 4px; }

        .btn-primary-action { width: 100%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 700; font-size: 12.5px; text-transform: uppercase; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(0, 104, 55, 0.15); }
        .btn-primary-action.update-mode { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15); }
        .btn-primary-action:hover { opacity: 0.95; transform: translateY(-1px); }
        .btn-cancel-action { width: 100%; background: #ef4444; color: white; border: none; padding: 10px; border-radius: 10px; font-weight: 700; font-size: 12px; text-transform: uppercase; cursor: pointer; margin-top: 8px; display: none; text-align: center; transition: background 0.2s; }
        .btn-cancel-action:hover { background: #dc2626; }

        /* Filter Tabs & Datatable Repository */
        .filter-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px; flex-wrap: wrap; }
        .tabs-wrapper { display: flex; gap: 5px; flex-wrap: wrap; }
        .tab-filter-btn { background: var(--bg-light); border: 1px solid var(--border); color: var(--text-muted); padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; cursor: pointer; transition: all 0.2s; }
        .tab-filter-btn.active { background: var(--primary); color: white; border-color: var(--primary); }

        .table-responsive { overflow-x: auto; border: 1px solid var(--border); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); }
        .data-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; background: var(--bg-card); }
        .data-table th { background: var(--bg-light); color: var(--text-main); padding: 14px 16px; font-weight: 800; text-transform: uppercase; border-bottom: 2px solid var(--border); font-size: 11px; letter-spacing: 0.5px; }
        .data-table td { padding: 14px 16px; color: var(--text-main); border-bottom: 1px solid var(--border); font-weight: 500; vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        
        .cat-pill { font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; color: #ffffff !important; display: inline-block; }

        .actions-cell-flex { display: flex; gap: 6px; justify-content: center; }
        .action-round-btn { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border); background: var(--bg-card); cursor: pointer; font-size: 12px; transition: all 0.2s; }
        .action-round-btn.edit-btn { color: #2563eb; }
        .action-round-btn.edit-btn:hover { background: #2563eb; color: white; border-color: #2563eb; box-shadow: 0 4px 8px rgba(37,99,235,0.15); }
        .action-round-btn.delete-btn { color: #ef4444; }
        .action-round-btn.delete-btn:hover { background: #ef4444; color: white; border-color: #ef4444; box-shadow: 0 4px 8px rgba(239,68,68,0.15); }

        @media (max-width: 1200px) {
            .metrics-grid { grid-template-columns: repeat(2, 1fr); }
            .workspace-layout { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { width: 70px; padding: 20px 10px; }
            .sidebar-brand h3, .sidebar-item span { display: none; }
            .sidebar-brand { justify-content: center; padding-bottom: 15px; }
            .sidebar-item a { justify-content: center; padding: 12px; }
            .main-content { margin-left: 70px; width: calc(100% - 70px); padding: 20px; }
            .metrics-grid { grid-template-columns: 1fr; }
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
                <li class="sidebar-item active">
                    <a href="admin-berita.php"><i class="fas fa-newspaper"></i> <span>Kelola Berita</span></a>
                </li>
                <li class="sidebar-item">
                    <a href="index.php"><i class="fas fa-globe"></i> <span>Lihat Website</span></a>
                </li>
            </ul>
            <ul class="sidebar-menu">
                <li class="sidebar-item sidebar-btn-logout">
                    <a href="?action=logout"><i class="fas fa-power-off"></i> <span>Keluar (Logout)</span></a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-content">
        
        <header class="top-navbar">
            <div class="page-title">
                <h2>Manajemen Berita Publikasi</h2>
                <p>Kelola rilis informasi publikasi digital kantor secara transparan.</p>
            </div>
            <div class="top-navbar-actions">
                <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" title="Ubah Tema Visual"><i class="fas fa-moon"></i></button>
                <div class="profile-badge">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=100" alt="Avatar Admin">
                    <span>Humas Kemenag</span>
                </div>
            </div>
        </header>

        <section class="metrics-grid">
            <div class="metric-card">
                <div><div class="metric-value" id="stat-total">0</div><div class="metric-label">Total Rilis</div></div>
                <div class="metric-icon" style="background:rgba(0,104,55,0.06); color:var(--primary);"><i class="fas fa-copy"></i></div>
            </div>
            <div class="metric-card">
                <div><div class="metric-value" id="stat-bimas">0</div><div class="metric-label">Bimas Islam</div></div>
                <div class="metric-icon" style="background:rgba(37,99,235,0.06); color:#2563eb;"><i class="fas fa-mosque"></i></div>
            </div>
            <div class="metric-card">
                <div><div class="metric-value" id="stat-madrasah">0</div><div class="metric-label">Madrasah</div></div>
                <div class="metric-icon" style="background:rgba(243,156,18,0.06); color:#f39c12;"><i class="fas fa-graduation-cap"></i></div>
            </div>
        </section>

        <div class="workspace-layout">
            
            <aside class="card-panel">
                <h4 id="formTitle"><i class="fas fa-pen-nib"></i> Entri Berita Baru</h4>
                <form id="formBeritaAdmin" onsubmit="simpanBeritaEngine(event)">
                    <input type="hidden" id="editBeritaId" value="">

                    <div class="form-group">
                        <label>Judul Berita</label>
                        <input type="text" id="newsJudul" placeholder="Ketik judul utama rilis..." required>
                    </div>

                    <div class="form-group">
                        <label>Rumpun Satuan Kerja (Kategori)</label>
                        <select id="newsKategori" required>
                            <option value="Bimas Islam">Bimas Islam</option>
                            <option value="Pendidikan Madrasah">Pendidikan Madrasah</option>
                            <option value="Zakat & Wakaf">Zakat & Wakaf</option>
                            <option value="Pondok Pesantren">Pondok Pesantren</option>
                            <option value="Sekretariat & Umum">Sekretariat & Umum</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Lampiran Foto Dokumentasi</label>
                        <div class="upload-zone">
                            <i class="fas fa-cloud-arrow-up"></i>
                            <p>Klik atau Tarik File Foto ke Sini</p>
                            <input type="file" id="newsFileGambar" accept="image/*" onchange="prosesResizeKompresGambar(this)">
                            <input type="hidden" id="newsGambarUrlString" value="">
                            <span id="txtStatusKompres" class="status-badge-text"></span>
                            <img id="previewFotoBerita" class="img-preview" src="#" alt="Pratinjau Berita">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Narasi Konten Berita</label>
                        <textarea id="newsIsi" rows="8" placeholder="Tuliskan isi berita secara lengkap dan faktual..." required></textarea>
                    </div>

                    <button type="submit" class="btn-primary-action" id="btnSubmitForm">
                        <i class="fas fa-cloud-upload-alt"></i> Terbitkan Berita
                    </button>
                    <button type="button" class="btn-cancel-action" id="btnBatalEditForm" onclick="resetFormKeModeTambah()">
                        <i class="fas fa-times"></i> Batalkan Perubahan
                    </button>
                </form>
            </aside>

            <main class="card-panel">
                <div class="filter-container">
                    <h4><i class="fas fa-folder-tree"></i> Arsip Berita Digital</h4>
                    <div class="tabs-wrapper">
                        <button type="button" class="tab-filter-btn active" onclick="filterKategoriTabel('ALL', this)">Semua</button>
                        <button type="button" class="tab-filter-btn" onclick="filterKategoriTabel('BIMAS ISLAM', this)">Bimas Islam</button>
                        <button type="button" class="tab-filter-btn" onclick="filterKategoriTabel('PENDIDIKAN MADRASAH', this)">Madrasah</button>
                        <button type="button" class="tab-filter-btn" onclick="filterKategoriTabel('ZAKAT & WAKAF', this)">Zawa</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 45px; text-align: center;">No</th>
                                <th>Judul Berita</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th style="width: 95px; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelBeritaMaster"></tbody>
                    </table>
                </div>
            </main>

        </div>
    </div>

    <script>
        let filterAktifSekarang = "ALL";

        function dapatkanWarnaBadgeKategori(kat) {
            switch(kat) {
                case 'Bimas Islam': return '#006837';
                case 'Pendidikan Madrasah': return '#2563eb';
                case 'Zakat & Wakaf': return '#8e44ad';
                case 'Pondok Pesantren': return '#f39c12';
                default: return '#64748b';
            }
        }

        function toggleTheme() {
            const node = document.documentElement;
            const current = node.getAttribute('data-theme');
            node.setAttribute('data-theme', current === 'dark' ? 'light' : 'dark');
        }

        function dapatkanDatabaseBerita() {
            let list = JSON.parse(localStorage.getItem('kemenag_berita'));
            if (!list || list.length === 0) {
                list = [
                    {
                        id: "news-1101",
                        judul: "Kemenag Takalar Mengoptimalkan Pelayanan Publik KUA Terpadu",
                        kategori: "Bimas Islam",
                        gambar: "https://kemenag.go.id/storage/archives/1715566904.jpeg",
                        isi: "Kantor Kementerian Agama Kabupaten Takalar berkomitmen terus memperkuat tata kelola keagamaan yang inklusif dan transparan.",
                        tanggal: "22 Juni 2026"
                    }
                ];
                localStorage.setItem('kemenag_berita', JSON.stringify(list));
            }
            return list;
        }

        function hitungMetrikDasbor(db) {
            document.getElementById('stat-total').innerText = db.length;
            document.getElementById('stat-bimas').innerText = db.filter(i => i.kategori === 'Bimas Islam').length;
            document.getElementById('stat-madrasah').innerText = db.filter(i => i.kategori === 'Pendidikan Madrasah').length;
        }

        function prosesResizeKompresGambar(inputElement) {
            const file = inputElement.files[0];
            const preview = document.getElementById('previewFotoBerita');
            const holder = document.getElementById('newsGambarUrlString');
            const statusTxt = document.getElementById('txtStatusKompres');

            if (!file) return;

            statusTxt.style.display = "block";
            statusTxt.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Memproses foto...`;

            const reader = new FileReader();
            reader.onload = function(event) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const MAX_WIDTH = 800;
                    let width = img.width;
                    let height = img.height;

                    if (width > MAX_WIDTH) {
                        height *= MAX_WIDTH / width;
                        width = MAX_WIDTH;
                    }

                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);

                    const base64Terkompres = canvas.toDataURL('image/jpeg', 0.7);
                    preview.src = base64Terkompres;
                    preview.style.display = 'block';
                    holder.value = base64Terkompres;
                    statusTxt.innerHTML = `<i class="fas fa-check-circle"></i> Berhasil dioptimalkan!`;
                }
                img.src = event.target.result;
            }
            reader.readAsDataURL(file);
        }

        function renderUlangTabelBeritaAdmin() {
            const db = dapatkanDatabaseBerita();
            hitungMetrikDasbor(db);
            const tbody = document.getElementById('tabelBeritaMaster');
            if(!tbody) return;
            tbody.innerHTML = "";

            const dataTerfilter = db.filter(item => {
                if (filterAktifSekarang === "ALL") return true;
                return item.kategori.toUpperCase() === filterAktifSekarang;
            });

            if (dataTerfilter.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:24px;">Belum ada arsip rilis berita.</td></tr>`;
                return;
            }

            dataTerfilter.forEach((berita, index) => {
                const warnaBg = dapatkanWarnaBadgeKategori(berita.kategori);
                const tr = document.createElement('tr');
                const safeId = String(berita.id);

                tr.innerHTML = `
                    <td style="text-align:center; color:var(--text-muted); font-size:12px;">${index + 1}</td>
                    <td style="font-weight:700; max-width:240px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${berita.judul}</td>
                    <td><span class="cat-pill" style="background:${warnaBg};">${berita.kategori}</span></td>
                    <td><span style="font-size:11.5px; color:var(--text-muted); font-weight:600;">${berita.tanggal}</span></td>
                    <td>
                        <div class="actions-cell-flex">
                            <button type="button" class="action-round-btn edit-btn" onclick="pemicuModeUbahBerita('${safeId}')" title="Edit Berita"><i class="fas fa-edit"></i></button>
                            <button type="button" class="action-round-btn delete-btn" onclick="eksekusiHapusBerita('${safeId}')" title="Hapus Berita"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function simpanBeritaEngine(event) {
            event.preventDefault();

            const editId = document.getElementById('editBeritaId').value.trim();
            const judul = document.getElementById('newsJudul').value.trim();
            const kategori = document.getElementById('newsKategori').value;
            const gambar = document.getElementById('newsGambarUrlString').value;
            const isi = document.getElementById('newsIsi').value.trim();

            if (!gambar) {
                alert("Silakan unggah dokumen foto berita terlebih dahulu.");
                return;
            }

            let db = dapatkanDatabaseBerita();

            try {
                if (editId) {
                    db = db.map(item => {
                        if (String(item.id) === String(editId)) {
                            return { ...item, judul, kategori, gambar, isi };
                        }
                        return item;
                    });
                    alert("Data rilis berita berhasil di-update!");
                } else {
                    const opsiTanggal = { day: 'numeric', month: 'long', year: 'numeric' };
                    const tanggalSekarang = new Date().toLocaleDateString('id-ID', opsiTanggal);
                    
                    const beritaBaru = {
                        id: "news-" + Date.now(),
                        judul, kategori, gambar, isi,
                        tanggal: tanggalSekarang
                    };
                    db.unshift(beritaBaru);
                    alert("Berita baru berhasil diterbitkan!");
                }

                localStorage.setItem('kemenag_berita', JSON.stringify(db));
                resetFormKeModeTambah();
                renderUlangTabelBeritaAdmin();
            } catch (error) {
                alert("Memori browser penuh, gunakan file lampiran resolusi lebih kecil.");
            }
        }

        function pemicuModeUbahBerita(id) {
            const db = dapatkanDatabaseBerita();
            const berita = db.find(item => String(item.id) === String(id));
            if (!berita) return;

            document.getElementById('editBeritaId').value = berita.id;
            document.getElementById('newsJudul').value = berita.judul;
            document.getElementById('newsKategori').value = berita.kategori;
            document.getElementById('newsGambarUrlString').value = berita.gambar;
            
            const preview = document.getElementById('previewFotoBerita');
            preview.src = berita.gambar;
            preview.style.display = 'block';

            document.getElementById('newsIsi').value = berita.isi;
            document.getElementById('formTitle').innerHTML = `<i class="fas fa-edit" style="color:#2563eb;"></i> Perbarui Berita`;
            
            const btnSubmit = document.getElementById('btnSubmitForm');
            btnSubmit.innerHTML = `<i class="fas fa-check-circle"></i> Simpan Perubahan`;
            btnSubmit.classList.add('update-mode');
            
            document.getElementById('btnBatalEditForm').style.display = 'block';
            document.getElementById('formBeritaAdmin').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function resetFormKeModeTambah() {
            document.getElementById('formBeritaAdmin').reset();
            document.getElementById('editBeritaId').value = "";
            document.getElementById('newsGambarUrlString').value = "";
            document.getElementById('previewFotoBerita').style.display = 'none';
            document.getElementById('txtStatusKompres').style.display = 'none';
            document.getElementById('formTitle').innerHTML = `<i class="fas fa-pen-nib"></i> Entri Berita Baru`;
            
            const btnSubmit = document.getElementById('btnSubmitForm');
            btnSubmit.innerHTML = `<i class="fas fa-cloud-upload-alt"></i> Terbitkan Berita`;
            btnSubmit.classList.remove('update-mode');
            document.getElementById('btnBatalEditForm').style.display = 'none';
        }

        function eksekusiHapusBerita(id) {
            if (!confirm("Hapus berita ini secara permanen dari basis data lokal?")) return;

            let db = dapatkanDatabaseBerita();
            db = db.filter(item => String(item.id) !== String(id));
            localStorage.setItem('kemenag_berita', JSON.stringify(db));
            
            if(String(document.getElementById('editBeritaId').value) === String(id)) {
                resetFormKeModeTambah();
            }
            renderUlangTabelBeritaAdmin();
        }

        function filterKategoriTabel(kategori, elemenTombol) {
            document.querySelectorAll('.tab-filter-btn').forEach(btn => btn.classList.remove('active'));
            elemenTombol.classList.add('active');
            filterAktifSekarang = kategori;
            renderUlangTabelBeritaAdmin();
        }

        document.addEventListener("DOMContentLoaded", renderUlangTabelBeritaAdmin);
    </script>
</body>
</html>