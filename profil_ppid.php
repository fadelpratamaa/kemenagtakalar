<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER & BREADCRUMB ==================== */
    .page-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 6vw, 70px) 0;
        background: linear-gradient(135deg, rgba(0, 77, 40, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: var(--white);
        margin-bottom: clamp(30px, 5vw, 60px);
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.2);
    }

    .page-banner h2 { 
        font-size: clamp(24px, 4vw, 38px); 
        color: var(--white); 
        margin-bottom: 10px; 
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
        font-size: 12px; 
        font-weight: 600; 
        text-transform: uppercase; 
        letter-spacing: 1px; 
        color: rgba(255,255,255,0.7); 
    }
    
    .breadcrumb-box a:hover { color: var(--secondary-yellow); }
    .breadcrumb-box .active-page { color: var(--secondary-yellow); background: rgba(254, 192, 19, 0.1); padding: 2px 10px; border-radius: 20px; }

    /* ==================== 2. KONTEN UTAMA & STRUKTUR LAYOUT ==================== */
    .ppid-profile-wrapper {
        max-width: 1140px;
        margin: 0 auto clamp(40px, 6vw, 80px) auto;
        padding: 0 20px;
        display: flex;
        flex-direction: column;
        gap: clamp(30px, 5vw, 50px);
    }

    /* Kartu Pengantar Pengenalan */
    .ppid-intro-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: clamp(25px, 5vw, 45px);
        box-shadow: 0 10px 40px rgba(0, 104, 55, 0.02);
        position: relative;
        overflow: hidden;
    }

    .ppid-tag {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--secondary-yellow);
        margin-bottom: 15px;
        display: block;
    }

    .ppid-title { 
        font-size: clamp(22px, 3.5vw, 28px); 
        color: var(--primary-green); 
        margin-bottom: 20px; 
        font-weight: 800; 
        position: relative; 
        padding-bottom: 12px; 
    }
    
    .ppid-title::after { 
        content: ''; 
        position: absolute; 
        bottom: 0; 
        left: 0; 
        width: 60px; 
        height: 4px; 
        background: linear-gradient(90deg, var(--primary-green), var(--secondary-yellow)); 
        border-radius: 5px; 
    }
    
    .ppid-text { 
        font-size: 15px; 
        color: var(--text-muted); 
        text-align: justify; 
        margin-bottom: 15px; 
        line-height: 1.85;
    }
    .ppid-text:last-child { margin-bottom: 0; }

    /* ==================== 3. GRID ASAS & MAKLUMAT TUJUAN (MOBILE-FIRST) ==================== */
    .ppid-grid-pillars {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .pillar-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 30px;
        display: flex;
        gap: 20px;
        align-items: flex-start;
        box-shadow: 0 10px 30px rgba(0,0,0,0.01);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .pillar-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 104, 55, 0.06);
        border-color: rgba(0, 104, 55, 0.2);
    }

    .pillar-icon-box {
        width: 54px;
        height: 54px;
        background: rgba(0, 104, 55, 0.05);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-green);
        font-size: 22px;
        flex-shrink: 0;
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 104, 55, 0.1);
    }

    .pillar-card:hover .pillar-icon-box {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: #ffffff;
        box-shadow: 0 5px 15px rgba(0, 104, 55, 0.15);
    }

    .pillar-info h4 {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .pillar-info p {
        font-size: 13.5px;
        color: var(--text-muted);
        line-height: 1.7;
        text-align: justify;
    }

    /* ==================== 4. CALL TO ACTION (CTA) REGULASI ==================== */
    .ppid-cta-box {
        background: linear-gradient(135deg, rgba(0, 104, 55, 0.04) 0%, rgba(254, 192, 19, 0.04) 100%);
        border: 1px dashed var(--primary-green);
        padding: 35px;
        border-radius: 24px;
        text-align: center;
        margin-top: 10px;
    }

    .ppid-cta-box h4 {
        font-size: 18px;
        font-weight: 800;
        color: var(--primary-green);
        margin-bottom: 10px;
    }

    .ppid-cta-box p {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .ppid-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: #ffffff;
        padding: 12px 28px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 5px 20px rgba(0, 104, 55, 0.2);
        transition: all 0.3s ease;
    }

    .ppid-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 104, 55, 0.3);
        color: var(--secondary-yellow);
    }

    /* ==================== 5. MEDIA QUERIES BREAKPOINTS ==================== */
    @media (min-width: 768px) {
        .ppid-grid-pillars {
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
    }
</style>

<section class="page-banner">
    <h2>Profil PPID</h2>
    <div class="breadcrumb-box">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>PPID</span>
        <span>/</span>
        <span class="active-page">Profil PPID</span>
    </div>
</section>

<div class="ppid-profile-wrapper">
    
    <div class="ppid-intro-card">
        <span class="ppid-tag">Keterbukaan Informasi Publik</span>
        <h3 class="ppid-title">Selayang Pandang PPID</h3>
        <p class="ppid-text">
            Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik (KIP) secara tegas mengamanatkan bahwa setiap badan publik wajib menyediakan dan melayani permohonan informasi publik secara cepat, tepat waktu, biaya ringan, dan dengan cara yang sederhana. 
        </p>
        <p class="ppid-text">
            Sebagai implementasi dari regulasi tersebut, Kantor Kementerian Agama Kabupaten Takalar menghadirkan <strong>Pejabat Pengelola Informasi dan Dokumentasi (PPID)</strong>. PPID Kemenag Takalar berfungsi sebagai pengelola, penyedia, dan penyalur data keagamaan serta informasi kelembagaan secara transparan, akuntabel, dan terintegrasi dalam kerangka pelayanan publik prima.
        </p>
    </div>

    <div>
        <div class="mission-title-box" style="text-align: center; margin-bottom: 35px;">
            <span class="ppid-tag">Komitmen Layanan</span>
            <h3 style="font-size: clamp(22px, 3.5vw, 28px); font-weight: 800; text-transform: uppercase;">Pilar Utama PPID</h3>
            <div style="width: 60px; height: 4px; background: var(--secondary-yellow); margin: 12px auto 0 auto; border-radius: 2px;"></div>
        </div>

        <div class="ppid-grid-pillars">
            
            <div class="pillar-card">
                <div class="pillar-icon-box"><i class="fas fa-folder-open"></i></div>
                <div class="pillar-info">
                    <h4>Penyediaan Informasi</h4>
                    <p>Menyediakan informasi publik yang akurat, berkala, serta wajib diumumkan, baik mengenai profil instansi, program kerja, anggaran, maupun produk hukum keagamaan.</p>
                </div>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon-box"><i class="fas fa-user-shield"></i></div>
                <div class="pillar-info">
                    <h4>Pelayanan & Perlindungan</h4>
                    <p>Melayani permohonan informasi masyarakat dengan standar operasional yang profesional dan menjamin klasifikasi informasi yang dikecualikan sesuai undang-undang.</p>
                </div>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon-box"><i class="fas fa-server"></i></div>
                <div class="pillar-info">
                    <h4>Pengarsipan Digital</h4>
                    <p>Melakukan pemutakhiran, penataan, dan dokumentasi berkas data secara digital guna mempercepat proses pencarian serta transparansi layanan publik keagamaan.</p>
                </div>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon-box"><i class="fas fa-balance-scale"></i></div>
                <div class="pillar-info">
                    <h4>Keadilan & Kebijakan</h4>
                    <p>Mewujudkan kepastian hukum dan keadilan akses informasi bagi seluruh elemen masyarakat sipil, tanpa diskriminasi, demi terwujudnya tata kelola pemerintahan yang bersih.</p>
                </div>
            </div>

        </div>
    </div>

    <div class="ppid-cta-box">
        <h4>Butuh Informasi Dokumen Hukum Terkait?</h4>
        <p>Lihat dan unduh berkas landasan hukum serta aturan keterbukaan informasi pada menu regulasi.</p>
        <a href="regulasi_ppid.php" class="ppid-btn">
            <i class="fas fa-gavel"></i> Buka Regulasi PPID
        </a>
    </div>

</div>

<?php include 'footer.php'; ?>