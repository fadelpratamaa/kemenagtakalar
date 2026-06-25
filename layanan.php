<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER & BREADCRUMB ==================== */
    .page-banner {
        position: relative;
        padding: clamp(70px, 9vw, 120px) 0 clamp(45px, 6vw, 75px) 0;
        background: linear-gradient(135deg, rgba(0, 77, 40, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: var(--white);
        margin-bottom: clamp(35px, 6vw, 55px);
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.25);
    }

    .page-banner h2 { 
        font-size: clamp(26px, 4.5vw, 40px); 
        color: #ffffff; 
        margin-bottom: 12px; 
        font-weight: 900; 
        text-transform: uppercase; 
        letter-spacing: 0.5px;
    }
    
    .breadcrumb-box { 
        display: flex; 
        justify-content: center; 
        align-items: center;
        flex-wrap: wrap;
        gap: 8px; 
        font-size: 11.5px; 
        font-weight: 700; 
        text-transform: uppercase; 
        letter-spacing: 1.5px; 
        color: rgba(255,255,255,0.6); 
    }
    
    .breadcrumb-box a:hover { color: var(--secondary-yellow); }
    .breadcrumb-box .active-page { color: var(--secondary-yellow); background: rgba(254, 192, 19, 0.1); padding: 2px 10px; border-radius: 20px; }

    /* ==================== 2. CONTROL PANEL (SEARCH & FILTER TAB) ==================== */
    .layanan-control-panel {
        max-width: 1140px;
        margin: 0 auto 40px auto;
        padding: 0 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .search-filter-box {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        padding: 6px 8px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .search-filter-box input {
        flex: 1;
        border: none;
        outline: none;
        padding: 10px 15px;
        font-size: 14px;
        color: var(--text-main);
        background: transparent;
    }

    .search-filter-box .search-icon-btn {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: white;
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .filter-tabs-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .filter-btn {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .filter-btn:hover, .filter-btn.active {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: #ffffff;
        border-color: var(--primary-green);
        box-shadow: 0 8px 20px rgba(0, 104, 55, 0.15);
    }

    /* ==================== 3. GRID SYSTEM & CARDS LAYOUT ==================== */
    .layanan-main-container {
        max-width: 1140px;
        margin: 0 auto 80px auto;
        padding: 0 20px;
    }

    .layanan-master-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 25px;
    }

    .layanan-card-premium {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 30px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.015);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .layanan-card-premium::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(0, 104, 55, 0.02) 0%, rgba(254, 192, 19, 0.02) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 1;
    }

    .layanan-top-flex {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }

    .layanan-icon-box {
        width: 58px;
        height: 58px;
        background: rgba(0, 104, 55, 0.05);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-green);
        font-size: 22px;
        flex-shrink: 0;
        border: 1px solid rgba(0, 104, 55, 0.08);
        transition: all 0.4s ease;
    }

    .layanan-badge-cat {
        font-size: 10px;
        font-weight: 800;
        background: var(--bg-light);
        border: 1px solid var(--border-color);
        padding: 4px 12px;
        border-radius: 20px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .layanan-info-box {
        position: relative;
        z-index: 2;
        flex-grow: 1;
    }

    .layanan-info-box h4 {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .layanan-info-box p {
        font-size: 13.5px;
        color: var(--text-muted);
        line-height: 1.6;
        text-align: justify;
        margin-bottom: 25px;
    }

    .layanan-action-btn {
        position: relative;
        z-index: 2;
        width: 100%;
        background: var(--bg-light);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 12px 20px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
    }

    /* Hover Animation State */
    .layanan-card-premium:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 104, 55, 0.06);
        border-color: rgba(0, 104, 55, 0.2);
    }

    .layanan-card-premium:hover::before { opacity: 1; }
    
    .layanan-card-premium:hover .layanan-icon-box {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: #ffffff;
        box-shadow: 0 8px 20px rgba(0, 104, 55, 0.2);
        border-color: var(--primary-green);
    }

    .layanan-card-premium:hover .layanan-action-btn {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: #ffffff;
        border-color: var(--primary-green);
        box-shadow: 0 5px 15px rgba(0, 104, 55, 0.15);
    }
    
    .layanan-card-premium:hover .layanan-action-btn i { transform: translateX(4px); }
    .layanan-action-btn i { transition: transform 0.2s ease; }

    [data-theme="dark"] .layanan-icon-box { background: rgba(255,255,255,0.04); }
    [data-theme="dark"] .layanan-badge-cat { background: #252525; }

    .empty-search-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        border: 2px dashed var(--border-color);
        border-radius: 24px;
        background: var(--bg-card);
    }

    /* ==================== 4. MEDIA QUERIES RESPONSIVE ==================== */
    @media (max-width: 992px) {
        .filter-tabs-container {
            justify-content: flex-start;
            overflow-x: auto;
            white-space: nowrap;
            padding: 5px 20px 15px 20px;
            margin-left: -20px;
            margin-right: -20px;
            -webkit-overflow-scrolling: touch;
        }
        .filter-tabs-container::-webkit-scrollbar { display: none; }
        .filter-btn { padding: 8px 18px; font-size: 11.5px; }
    }
</style>

<section class="page-banner">
    <h2>Layanan Publik Terpadu</h2>
    <div class="breadcrumb-box">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span class="active-page">Layanan Publik</span>
    </div>
</section>

<div class="layanan-control-panel">
    <!-- PANEL PENCARIAN YANG SUDAH DIAKTIFKAN TOMBOL CARINYA -->
<div class="search-filter-box">
    <!-- Menambahkan event onkeypress agar ketika menekan 'Enter' di dalam input, pencarian langsung dieksekusi secara elegan -->
    <input type="text" id="searchLayananInput" onkeyup="filterLayananBySearch()" onkeypress="if(event.key === 'Enter') jalankanEngineFilterKombinasi()" placeholder="Ketik nama atau kata kunci layanan publik...">
    
    <!-- Menambahkan onclick="jalankanEngineFilterKombinasi()" pada tombol agar aktif saat diklik kursor -->
    <button type="button" class="search-icon-btn" onclick="jalankanEngineFilterKombinasi()" title="Cari Layanan" style="cursor: pointer; transition: transform 0.2s ease;">
        <i class="fas fa-search"></i>
    </button>
</div>

    <div class="filter-tabs-container">
        <button class="filter-btn active" onclick="filterLayananTab('all', this)">Semua Bidang</button>
        <button class="filter-btn" onclick="filterLayananTab('setjen', this)">Setjen / TU</button>
        <button class="filter-btn" onclick="filterLayananTab('bimas', this)">Bimas Islam</button>
        <button class="filter-btn" onclick="filterLayananTab('zawaf', this)">Zakat & Wakaf</button>
        <button class="filter-btn" onclick="filterLayananTab('madrasah', this)">Madrasah</button>
        <button class="filter-btn" onclick="filterLayananTab('pontren', this)">PD Pontren</button>
        <button class="filter-btn" onclick="filterLayananTab('pai', this)">PAI / Pakis</button>
        <button class="filter-btn" onclick="filterLayananTab('ptsp', this)">PTSP</button>
    </div>
</div>

<div class="layanan-main-container">
    <div class="layanan-master-grid" id="layananGridContainer">
        
        <div class="layanan-card-premium" data-category="setjen">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-id-card-alt"></i></div>
                <span class="layanan-badge-cat">Setjen / TU</span>
            </div>
            <div class="layanan-info-box">
                <h4>Simpeg Kemenag (Kepegawaian)</h4>
                <p>Akses pemutakhiran data mandiri ASN Kemenag Takalar, monitoring kenaikan pangkat, pengajuan mutasi berkas digital, dan penilaian SKP elektronik.</p>
            </div>
            <a href="https://simpeg.kemenag.go.id/" target="_blank" class="layanan-action-btn">Buka Simpeg <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="setjen">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-mail-bulk"></i></div>
                <span class="layanan-badge-cat">Setjen / TU</span>
            </div>
            <div class="layanan-info-box">
                <h4>Srikandi Persuratan</h4>
                <p>Sistem Informasi Kearsipan Dinamis Terintegrasi pusat untuk disposisi pimpinan, pencatatan surat masuk dan keluar digital internal Kementerian.</p>
            </div>
            <a href="https://srikandi.arsip.go.id/" target="_blank" class="layanan-action-btn">Masuk Srikandi <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="bimas">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-ring"></i></div>
                <span class="layanan-badge-cat">Bimas Islam</span>
            </div>
            <div class="layanan-info-box">
                <h4>Pendaftaran Nikah Online (SIMKAH)</h4>
                <p>Pendaftaran, pemeriksaan berkas nikah, dan pemilihan jadwal akad nikah secara online terintegrasi langsung dengan KUA se-Kabupaten Takalar.</p>
            </div>
            <a href="https://simkah4.kemenag.go.id/" target="_blank" class="layanan-action-btn">Daftar Nikah <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="bimas">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-certificate"></i></div>
                <span class="layanan-badge-cat">Bimas Islam</span>
            </div>
            <div class="layanan-info-box">
                <h4>Sertifikasi Halal UMK (Sihalal)</h4>
                <p>Pengajuan sertifikasi halal gratis (Sehati) bagi pelaku Usaha Mikro dan Kecil melalui skema self-declare pendamping produk halal (PPH).</p>
            </div>
            <a href="https://ptsp.halal.go.id/" target="_blank" class="layanan-action-btn">Sertifikasi Halal <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="zawaf">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-mosque"></i></div>
                <span class="layanan-badge-cat">Zakat & Wakaf</span>
            </div>
            <div class="layanan-info-box">
                <h4>SIBIH (Sistem Informasi Wakaf)</h4>
                <p>Layanan pengelolaan data tanah wakaf, pendaftaran aset wakaf baru, legalitas sertifikat, dan kalibrasi arah kiblat rumah ibadah/masjid.</p>
            </div>
            <a href="https://simbi.kemenag.go.id/" target="_blank" class="layanan-action-btn">Akses SIBIH <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="zawaf">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-hand-holding-usd"></i></div>
                <span class="layanan-badge-cat">Zakat & Wakaf</span>
            </div>
            <div class="layanan-info-box">
                <h4>Pendaftaran & Audit Lembaga Amil Zakat</h4>
                <p>Rekomendasi pendirian Lembaga Amil Zakat (LAZ) skala kabupaten serta pengawasan pelaporan aset kepatuhan syariah berkala.</p>
            </div>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="layanan-action-btn">Ajukan Rekomendasi <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="madrasah">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-school"></i></div>
                <span class="layanan-badge-cat">Pendidikan Madrasah</span>
            </div>
            <div class="layanan-info-box">
                <h4>EMIS Madrasah (Dapodik Kemenag)</h4>
                <p>Pusat database data kelembagaan madrasah (RA, MI, MTs, MA) mulai dari verifikasi data siswa, profil guru, hingga sarana prasarana.</p>
            </div>
            <a href="https://emis.kemenag.go.id/" target="_blank" class="layanan-action-btn">Buka EMIS <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="madrasah">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-money-check-alt"></i></div>
                <span class="layanan-badge-cat">Pendidikan Madrasah</span>
            </div>
            <div class="layanan-info-box">
                <h4>Simpatika (Tunjangan & NPK Guru)</h4>
                <p>Sistem digital khusus guru madrasah untuk validasi beban kerja (SKBK), pencairan tunjangan fungsional/profesi, dan pencetakan kartu NPK.</p>
            </div>
            <a href="https://simpatika.kemenag.go.id/" target="_blank" class="layanan-action-btn">Cek Simpatika <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="pontren">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-book-reader"></i></div>
                <span class="layanan-badge-cat">PD Pontren</span>
            </div>
            <div class="layanan-info-box">
                <h4>IJOP & NSPP Pondok Pesantren (SITREN)</h4>
                <p>Pengajuan online Izin Operasional (IJOP) pendirian baru serta verifikasi Nomor Statistik Pondok Pesantren (NSPP) di wilayah Takalar.</p>
            </div>
            <a href="https://ditpdpontren.kemenag.go.id/" target="_blank" class="layanan-action-btn">Akses SITREN <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="pontren">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-award"></i></div>
                <span class="layanan-badge-cat">PD Pontren</span>
            </div>
            <div class="layanan-info-box">
                <h4>EMIS PD Pontren (MDT & TPQ)</h4>
                <p>Penyusunan basis data kelembagaan untuk Madrasah Diniyah Takmiliyah (MDT), Taman Pendidikan Al-Quran (TPQ), serta data santri penerima PIP.</p>
            </div>
            <a href="https://emis.kemenag.go.id/" target="_blank" class="layanan-action-btn">Update Data <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="pai">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-graduation-cap"></i></div>
                <span class="layanan-badge-cat">PAI / Pakis</span>
            </div>
            <div class="layanan-info-box">
                <h4>SIAGA Pendis (Guru PAI Sekolah Umum)</h4>
                <p>Sistem manajemen administrasi sertifikasi, riwayat mengajar, absensi online, dan portofolio bagi Guru Agama Islam (GPAI) di Sekolah Umum.</p>
            </div>
            <a href="https://www.siagapendis.com/" target="_blank" class="layanan-action-btn">Masuk SIAGA <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="layanan-card-premium" data-category="ptsp">
            <div class="layanan-top-flex">
                <div class="layanan-icon-box"><i class="fas fa-desktop"></i></div>
                <span class="layanan-badge-cat">PTSP</span>
            </div>
            <div class="layanan-info-box">
                <h4>Rekomendasi Paspor Haji & Umrah</h4>
                <p>Penerbitan surat rekomendasi resmi Kantor Kementerian Agama Kabupaten Takalar sebagai lampiran wajib pembuatan paspor ibadah ke luar negeri.</p>
            </div>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="layanan-action-btn">Ajukan Rekomendasi <i class="fas fa-arrow-right"></i></a>
        </div>

    </div>
</div>

<script>
    let currentCategoryFilter = 'all';

    function filterLayananTab(category, element) {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
        
        currentCategoryFilter = category;
        jalankanEngineFilterKombinasi();
    }

    function filterLayananBySearch() {
        jalankanEngineFilterKombinasi();
    }

    function jalankanEngineFilterKombinasi() {
        const keyword = document.getElementById('searchLayananInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.layanan-card-premium');
        const gridContainer = document.getElementById('layananGridContainer');
        
        const existingEmptyMsg = document.getElementById('emptySearchMessage');
        if (existingEmptyMsg) existingEmptyMsg.remove();

        let visibleCardsCount = 0;

        cards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            const cardTitle = card.querySelector('.layanan-info-box h4').innerText.toLowerCase();
            const cardDesc = card.querySelector('.layanan-info-box p').innerText.toLowerCase();
            const cardBadge = card.querySelector('.layanan-badge-cat').innerText.toLowerCase();

            const matchesCategory = (currentCategoryFilter === 'all' || cardCategory === currentCategoryFilter);
            const matchesKeyword = (cardTitle.includes(keyword) || cardDesc.includes(keyword) || cardBadge.includes(keyword));

            if (matchesCategory && matchesKeyword) {
                card.style.display = 'flex';
                visibleCardsCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCardsCount === 0) {
            const emptyState = document.createElement('div');
            emptyState.id = 'emptySearchMessage';
            emptyState.className = 'empty-search-state';
            emptyState.innerHTML = `
                <i class="fas fa-toolbox fa-3x" style="color: var(--text-muted); margin-bottom: 15px; display:block;"></i>
                <h4 style="color: var(--text-main); font-weight:800; margin-bottom:8px;">Layanan Tidak Ditemukan</h4>
                <p style="color: var(--text-muted); font-size:14px; max-width:400px; margin:0 auto;">
                    Sistem tidak dapat menemukan layanan publik dengan kata kunci tersebut di kategori ini. Silakan bersihkan pencarian atau ganti kata kunci Anda.
                </p>
            `;
            gridContainer.appendChild(emptyState);
        }
    }
</script>

<?php include 'footer.php'; ?>