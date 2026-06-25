<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER & BREADCRUMB (PREMIUM) ==================== */
    .page-banner {
        position: relative;
        padding: clamp(80px, 10vw, 130px) 0 clamp(50px, 7vw, 80px) 0;
        background: linear-gradient(135deg, rgba(0, 77, 40, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1684310574.jpg') center/cover no-repeat;
        text-align: center;
        color: var(--white);
        margin-bottom: clamp(40px, 6vw, 60px);
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.3);
    }

    .page-banner h2 { 
        font-size: clamp(26px, 4.5vw, 42px); 
        color: #ffffff; 
        margin-bottom: 15px; 
        font-weight: 900; 
        text-transform: uppercase; 
        letter-spacing: 1px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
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
    
    .breadcrumb-box a { transition: color 0.3s ease; }
    .breadcrumb-box a:hover { color: var(--secondary-yellow); }
    .breadcrumb-box .active-page { color: var(--secondary-yellow); background: rgba(254, 192, 19, 0.1); padding: 2px 10px; border-radius: 20px; }

    /* ==================== 2. KONTEN UTAMA SEJARAH (GLASSMORPHISM) ==================== */
    .main-history-container {
        max-width: 1140px;
        margin: 0 auto clamp(50px, 8vw, 100px) auto;
        padding: 0 24px;
        display: flex;
        flex-direction: column;
        gap: clamp(40px, 6vw, 70px);
    }

    .intro-history-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 28px;
        padding: clamp(25px, 5vw, 50px);
        box-shadow: 0 15px 50px rgba(0, 104, 55, 0.03);
        position: relative;
        overflow: hidden;
    }

    /* Dekorasi Watermark Tanda Kutip Elegan */
    .intro-history-card::before {
        content: '\f10d';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        font-size: clamp(100px, 12vw, 160px);
        color: rgba(0, 104, 55, 0.03);
        top: -20px; 
        left: 25px;
        line-height: 1;
    }

    .intro-title { 
        font-size: clamp(22px, 3.5vw, 26px); 
        color: var(--primary-green); 
        margin-bottom: 25px; 
        font-weight: 800; 
        position: relative; 
        padding-bottom: 12px;
        letter-spacing: -0.5px;
    }
    
    .intro-title::after { 
        content: ''; 
        position: absolute; 
        bottom: 0; 
        left: 0; 
        width: 60px; 
        height: 4px; 
        background: linear-gradient(90deg, var(--primary-green), var(--secondary-yellow)); 
        border-radius: 5px; 
    }
    
    .intro-text { 
        font-size: 15.5px; 
        color: var(--text-muted); 
        text-align: justify; 
        margin-bottom: 20px; 
        line-height: 1.85;
        position: relative;
        z-index: 2;
    }
    .intro-text:last-child { margin-bottom: 0; }
    .intro-text em { color: var(--primary-green); font-style: normal; font-weight: 600; }

    /* ==================== 3. AREA TIMELINE LUXURY (MOBILE-FIRST) ==================== */
    .timeline-section-title { 
        font-size: clamp(24px, 4vw, 32px); 
        text-align: center; 
        margin-bottom: 45px; 
        font-weight: 900; 
        text-transform: uppercase;
        letter-spacing: -0.5px;
    }
    
    .timeline-section-title span { 
        background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .timeline-wrapper {
        position: relative;
        max-width: 950px;
        margin: 0 auto;
        padding: 20px 0;
    }

    /* Garis Jalur Tengah Premium */
    .timeline-wrapper::before {
        content: '';
        position: absolute;
        width: 4px;
        background: linear-gradient(180deg, var(--primary-green) 0%, var(--secondary-yellow) 50%, var(--primary-green) 100%);
        top: 0; 
        bottom: 0; 
        left: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 104, 55, 0.1);
    }

    .timeline-node {
        position: relative;
        width: 100%;
        padding: 0 0 40px 55px;
        box-sizing: border-box;
    }

    /* Lingkaran Titik Indikator dengan Efek Ring */
    .timeline-node::after {
        content: '';
        position: absolute;
        width: 20px; 
        height: 20px;
        background-color: var(--bg-card);
        border: 4px solid var(--primary-green);
        border-radius: 50%;
        top: 6px; 
        left: 12px;
        z-index: 5;
        box-shadow: 0 0 0 4px rgba(0, 104, 55, 0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* Panel Box Konten Bergaya Modis */
    .timeline-panel {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        padding: clamp(20px, 4vw, 30px);
        border-radius: 24px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.015);
        position: relative;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    /* Efek Hover Glow Cantik */
    .timeline-panel:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 104, 55, 0.07);
        border-color: rgba(0, 104, 55, 0.25);
    }

    .timeline-node:hover::after {
        background-color: var(--secondary-yellow);
        border-color: var(--dark-green);
        transform: scale(1.3);
        box-shadow: 0 0 0 6px rgba(254, 192, 19, 0.2);
    }

    /* Penanda Tahun Gradasi Elegan */
    .timeline-year {
        font-size: 16px;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        padding: 4px 16px;
        border-radius: 30px;
        box-shadow: 0 4px 10px rgba(0, 104, 55, 0.15);
    }

    .timeline-year i { font-size: 12px; color: var(--secondary-yellow); }

    [data-theme="dark"] .timeline-year { 
        background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%); 
        color: var(--secondary-yellow); 
        border: 1px solid rgba(254, 192, 19, 0.2);
    }
    
    .timeline-panel h4 { font-size: 16px; font-weight: 800; margin-bottom: 12px; text-transform: uppercase; color: var(--text-main); letter-spacing: 0.3px; }
    .timeline-panel p { font-size: 14px; color: var(--text-muted); text-align: justify; line-height: 1.8; }

    /* ==================== 4. MEDIA QUERY UNTUK TAMPILAN DESKTOP (LARGE SCREEN) ==================== */
    @media (min-width: 993px) {
        .timeline-wrapper::before {
            left: 50%;
            transform: translateX(-50%);
        }

        .timeline-node {
            width: 50%;
            padding: 20px 50px;
        }

        .timeline-node.left { left: 0; text-align: right; }
        .timeline-node.right { left: 50%; text-align: left; }

        /* Posisi bulatan indikator tengah pas di garis jalur */
        .timeline-node.left::after { right: -12px; left: auto; top: 34px; }
        .timeline-node.right::after { left: -12px; top: 34px; }
        
        /* Modifikasi padding panel box khusus desktop */
        .timeline-node.left .timeline-panel { padding-right: 35px; }
        .timeline-node.right .timeline-panel { padding-left: 35px; }
    }
</style>

<!-- HERO BREADCRUMB BANNER -->
<section class="page-banner">
    <h2>Sejarah Instansi</h2>
    <div class="breadcrumb-box">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Profil</span>
        <span>/</span>
        <span class="active-page">Sejarah</span>
    </div>
</section>

<!-- KONTEN SEJARAH UTAMA -->
<div class="main-history-container">
    <div class="intro-history-card">
        <h3 class="intro-title">Selayang Pandang</h3>
        <p class="intro-text">
            Kantor Kementerian Agama Kabupaten Takalar merupakan instansi vertikal Kementerian Agama Republik Indonesia yang berkedudukan di Kabupaten Takalar, Sulawesi Selatan[cite: 9]. Sebagai pilar pelayanan keagamaan di daerah yang dikenal dengan julukan <em>Butta Panrannuanku</em>, instansi ini memegang peran strategis dalam membangun mental, spiritual, serta keharmonisan intern dan antarumat beragama[cite: 9].
        </p>
        <p class="intro-text">
            Sejak awal berdirinya seiring dengan perkembangan administratif wilayah pembentukan Kabupaten Takalar, Kantor Kementerian Agama terus melakukan transformasi struktural dan kultural demi menghadirkan pelayanan publik yang adaptif, transparan, dan akuntabel di bidang pendidikan islam, urusan bimas, serta penyelenggaraan haji dan umrah[cite: 9].
        </p>
    </div>

    <!-- AREA TIMELINE KRONOLOGI PREMUM -->
    <div>
        <h3 class="timeline-section-title">Kronologi <span>Perkembangan</span></h3>
        
        <div class="timeline-wrapper">
            
            <!-- Titik 1 -->
            <div class="timeline-node left">
                <div class="timeline-panel">
                    <div class="timeline-year"><i class="fas fa-landmark"></i> 1960</div>
                    <h4>Awal Pembentukan Wilayah</h4>
                    <p>Seiring disahkannya Undang-Undang Nomor 2 Tahun 1960 tentang Pembentukan Daerah Tingkat II di Sulawesi, Kabupaten Takalar resmi berdiri[cite: 9]. Layanan keagamaan pada masa ini mulanya masih beralih dan menginduk administratif pada wilayah induk distrik sekitarnya sebelum struktur vertikal departemen dibentuk mandiri[cite: 9].</p>
                </div>
            </div>

            <!-- Titik 2 -->
            <div class="timeline-node right">
                <div class="timeline-panel">
                    <div class="timeline-year"><i class="fas fa-gavel"></i> 1970 - 1980</div>
                    <h4>Pelepasan Institusi Mandiri</h4>
                    <p>Struktur Departemen Agama Kabupaten Takalar secara resmi mulai beroperasi mandiri secara penuh guna memfasilitasi kebutuhan administrasi pernikahan, bimbingan masyarakat, serta pengelolaan madrasah-madrasah awal yang mulai berkembang pesat di pesisir dan dataran Takalar[cite: 9].</p>
                </div>
            </div>

            <!-- Titik 3 -->
            <div class="timeline-node left">
                <div class="timeline-panel">
                    <div class="timeline-year"><i class="fas fa-sliders-h"></i> 2010</div>
                    <h4>Perubahan Nomenklatur & Modernisasi</h4>
                    <p>Mengikuti perubahan regulasi pusat, nomenklatur instansi resmi bertransformasi dari Departemen Agama menjadi Kementerian Agama Kabupaten Takalar[cite: 9]. Langkah ini diikuti dengan perbaikan sarana fisik kantor dan standarisasi kualitas pelayanan KUA di seluruh wilayah kecamatan[cite: 9].</p>
                </div>
            </div>

            <!-- Titik 4 -->
            <div class="timeline-node right">
                <div class="timeline-panel">
                    <div class="timeline-year"><i class="fas fa-laptop-code"></i> 2020 - Sekarang</div>
                    <h4>Era Transformasi Digital & Zona Integritas</h4>
                    <p>Kemenag Takalar meluncurkan Pelayanan Terpadu Satu Pintu (PTSP) berbasis digital dan menerapkan pembangunan Zona Integritas (ZI) menuju Wilayah Bebas dari Korupsi (WBK)[cite: 9]. Sistem administrasi diintegrasikan untuk memangkas birokrasi demi kenyamanan masyarakat keagamaan[cite: 9].</p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>