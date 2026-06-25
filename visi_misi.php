<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER & BREADCRUMB ==================== */
    .page-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 6vw, 70px) 0;
        background: linear-gradient(135deg, rgba(0, 104, 55, 0.92) 0%, rgba(10, 10, 10, 0.95) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: var(--white);
        margin-bottom: clamp(30px, 5vw, 60px);
    }

    .page-banner h2 { 
        font-size: clamp(24px, 4vw, 38px); 
        color: var(--white); 
        margin-bottom: 10px; 
        font-weight: 900; 
        text-transform: uppercase; 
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
    .breadcrumb-box .active-page { color: var(--secondary-yellow); }

    /* ==================== 2. KONTEN VISI UTAMA ==================== */
    .vision-mission-wrapper {
        max-width: 1140px;
        margin: 0 auto clamp(40px, 6vw, 80px) auto;
        padding: 0 20px;
    }

    .vision-container {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        border-radius: 24px;
        padding: clamp(30px, 5vw, 60px) clamp(20px, 4vw, 45px);
        text-align: center;
        color: var(--white);
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 104, 55, 0.15);
        margin-bottom: clamp(40px, 6vw, 60px);
    }

    .vision-container::before {
        content: '\f51a'; /* Ikon Kubah Geometris FontAwesome */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        font-size: clamp(160px, 20vw, 260px);
        color: rgba(255, 255, 255, 0.03);
        bottom: -60px;
        right: -30px;
        pointer-events: none;
        line-height: 1;
    }

    .section-tag {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--secondary-yellow);
        margin-bottom: 15px;
        display: block;
    }

    .vision-title { 
        font-size: clamp(24px, 3.5vw, 32px); 
        font-weight: 900; 
        color: #ffffff; 
        text-transform: uppercase; 
        margin-bottom: 20px; 
    }
    
    .vision-text {
        font-size: clamp(16px, 2.5vw, 22px);
        font-weight: 600;
        line-height: 1.6;
        max-width: 850px;
        margin: 0 auto;
        font-style: italic;
        color: rgba(255, 255, 255, 0.95);
        font-family: 'Poppins', sans-serif;
    }
    .vision-text span { color: var(--secondary-yellow); font-style: normal; font-weight: 800; }

    /* ==================== 3. KONTEN MISI (MOBILE-FIRST GRID) ==================== */
    .mission-title-box { text-align: center; margin-bottom: clamp(30px, 5vw, 45px); }
    .mission-title-box h3 { font-size: clamp(22px, 3.5vw, 28px); font-weight: 800; text-transform: uppercase; color: var(--text-main); }
    .mission-title-box .line-bar { width: 60px; height: 4px; background: var(--secondary-yellow); margin: 15px auto 0 auto; border-radius: 2px; }

    /* Secara default menyusun 1 kolom ke bawah (Mobile-First) */
    .mission-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .mission-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: clamp(20px, 4vw, 35px);
        display: flex;
        flex-direction: column; /* Vertikal di HP */
        gap: 15px;
        align-items: flex-start;
        box-shadow: 0 10px 30px rgba(0,0,0,0.01);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .mission-number {
        width: 46px;
        height: 46px;
        background: rgba(0, 104, 55, 0.06);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-green);
        font-size: 16px;
        font-weight: 800;
        flex-shrink: 0;
        border: 1px solid rgba(0, 104, 55, 0.1);
        transition: all 0.3s ease;
    }

    .mission-content h4 {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .mission-content p {
        font-size: 13.5px;
        color: var(--text-muted);
        line-height: 1.7;
        text-align: justify;
    }

    /* Hover State */
    .mission-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(0, 104, 55, 0.05);
        border-color: rgba(0, 104, 55, 0.2);
    }

    .mission-card:hover .mission-number {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: #ffffff;
        box-shadow: 0 5px 15px rgba(0, 104, 55, 0.2);
        border-color: var(--primary-green);
    }

    [data-theme="dark"] .mission-number { background: rgba(255, 255, 255, 0.05); color: var(--secondary-yellow); border-color: rgba(255,255,255,0.1); }

    /* ==================== 4. MEDIA QUERIES BREAKPOINTS (DESKTOP) ==================== */
    @media (min-width: 768px) {
        .mission-card {
            flex-direction: row; /* Horizontal jika layar cukup lebar */
            gap: 22px;
        }
    }

    @media (min-width: 993px) {
        /* Berubah menjadi grid 2 kolom seimbang di PC */
        .mission-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
    }
</style>

<section class="page-banner">
    <h2>Visi & Misi</h2>
    <div class="breadcrumb-box">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Profil</span>
        <span>/</span>
        <span class="active-page">Visi & Misi</span>
    </div>
</section>

<div class="vision-mission-wrapper">
    
    <div class="vision-container">
        <span class="section-tag">Arah Kebijakan</span>
        <h3 class="vision-title">Visi</h3>
        <p class="vision-text">
            "Kementerian Agama yang <span>Profesional</span> dan <span>Andal</span> dalam Membangun Masyarakat yang Saleh, Moderat, Cerdas, dan Unggul demi Mewujudkan Indonesia Maju yang Berdaulat, Mandiri, dan Berkepribadian Berdasarkan Gotong Royong."
        </p>
    </div>

    <div>
        <div class="mission-title-box">
            <span class="section-tag">Langkah Strategis</span>
            <h3>Misi Instansi</h3>
            <div class="line-bar"></div>
        </div>

        <div class="mission-grid">
            
            <div class="mission-card">
                <div class="mission-number">01</div>
                <div class="mission-content">
                    <h4>Kualitas Kesalehan Umat</h4>
                    <p>Meningkatkan kualitas kesalehan umat beragama melalui penguatan bimbingan masyarakat, pemberdayaan lembaga keagamaan, serta pengelolaan potensi ekonomi keagamaan yang akuntabel.</p>
                </div>
            </div>

            <div class="mission-card">
                <div class="mission-number">02</div>
                <div class="mission-content">
                    <h4>Kerukunan & Moderasi Beragama</h4>
                    <p>Memperkuat kerukunan intern dan antarumat beragama dengan mengarusutamakan nilai-nilai moderasi beragama, toleransi, serta wawasan kebangsaan yang harmonis.</p>
                </div>
            </div>

            <div class="mission-card">
                <div class="mission-number">03</div>
                <div class="mission-content">
                    <h4>Pendidikan Agama Berkualitas</h4>
                    <p>Meningkatkan akses dan mutu pendidikan agama serta keagamaan (Madrasah, Pondok Pesantren, dan RA) guna melahirkan generasi yang cerdas, berkarakter mulia, dan unggul.</p>
                </div>
            </div>

            <div class="mission-card">
                <div class="mission-number">04</div>
                <div class="mission-content">
                    <h4>Tata Kelola Pemerintahan Bersih</h4>
                    <p>Mewujudkan tata kelola pemerintahan yang bersih, transparan, akuntabel, dan inovatif melalui pemanfaatan transformasi digital dan pembangunan Zona Integritas (ZI).</p>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>