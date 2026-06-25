<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO SLIDER BANNER PREMIUM ==================== */
    .hero-slider {
        position: relative;
        height: 65vh; 
        min-height: 500px; 
        overflow: hidden;
        background: #0b0f19;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide-item {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.8s ease-in-out, visibility 0.8s;
        z-index: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide-item.active { opacity: 1; visibility: visible; z-index: 1; }

    .slide-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        transform: scale(1.05);
        transition: transform 6s ease-out;
    }

    .slide-item.active .slide-bg { transform: scale(1); }

    .slide-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(0, 77, 38, 0.85) 0%, rgba(15, 23, 42, 0.95) 100%);
        z-index: 2; 
    }

    .slide-content {
        position: relative;
        z-index: 3; 
        max-width: 900px;
        text-align: center;
        padding: 0 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.8s ease-out 0.3s;
    }

    .slide-item.active .slide-content { transform: translateY(-20px); opacity: 1; }

    .hero-badge {
        background: rgba(254, 192, 19, 0.12);
        border: 1px solid rgba(254, 192, 19, 0.3);
        padding: 6px 16px; 
        border-radius: 50px;
        color: #FEC013;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1px;
        display: inline-block;
        margin-bottom: 20px;
        backdrop-filter: blur(8px);
        text-transform: uppercase;
    }

    .main-title { font-size: 36px; font-weight: 800; color: #ffffff; line-height: 1.3; margin-bottom: 18px; }
    .text-gradient { background: linear-gradient(to right, #ffffff, #FEC013); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero-description { font-size: 14.5px; color: rgba(241, 245, 249, 0.8); max-width: 720px; margin: 0 auto 30px; line-height: 1.7; }

    .slider-btn {
        position: absolute; top: 50%; transform: translateY(-50%);
        background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2);
        width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        cursor: pointer; z-index: 10; transition: all 0.3s; backdrop-filter: blur(5px);
    }
    .slider-btn:hover { background: #FEC013; color: #000; border-color: #FEC013; }
    .slider-btn.prev { left: 30px; }
    .slider-btn.next { right: 30px; }

    .slider-dots {
        position: absolute; bottom: 80px; left: 50%; transform: translateX(-50%);
        display: flex; gap: 8px; z-index: 10;
    }
    .dot { width: 10px; height: 10px; background: rgba(255,255,255,0.4); border-radius: 50%; cursor: pointer; transition: 0.3s; }
    .dot.active { background: #FEC013; width: 26px; border-radius: 10px; }

    .premium-counter-wrapper {
        position: relative; 
        margin-top: -45px; /* Tarik ke atas menumpuk banner */
        margin-bottom: 45px; /* Jarak ke judul Layanan Unggulan */
        z-index: 20; 
        display: flex; justify-content: center; padding: 0 20px;
    }
    .premium-counter-panel {
        display: flex; align-items: center; justify-content: space-around;
        background: rgba(255, 255, 255, 0.85); border: 1px solid #ffffff;
        border-radius: 24px; padding: 22px 35px; width: 100%; max-width: 700px;
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }
    .counter-item { text-align: center; flex: 1; position: relative; }
    .counter-item:not(:last-child)::after { content: ""; position: absolute; right: 0; top: 15%; height: 70%; width: 1px; background: #e2e8f0; }
    .counter-number { font-size: 26px; font-weight: 800; color: #006837; margin-bottom: 4px; }
    .counter-label { font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; }

    /* ==================== MODEL: NEO-BRUTALIST POWERFUL GRID ==================== */
.power-layanan-section {
    background: #fafafa;
    padding: 100px 20px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.power-container {
    max-width: 1200px;
    margin: 0 auto;
}

/* Header Bergaya Tegas */
.power-header {
    margin-bottom: 60px;
}

.power-header h2 {
    font-size: 42px;
    font-weight: 900;
    color: #0b132b;
    text-transform: uppercase;
    letter-spacing: -1px;
    line-height: 1.1;
}

.power-header h2 span {
    color: #006837;
    background: linear-gradient(180deg, transparent 65%, #FEC013 65%);
    display: inline-block;
    padding: 0 8px;
}

/* Grid Layout */
.power-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
    gap: 32px;
}

/* Card Style dengan Efek Bayangan Tebal (Hard Shadow) */
.power-card {
    background: #ffffff;
    border: 3px solid #0b132b; /* Border tebal ikonik */
    border-radius: 0px; /* Sudut tajam memberikan kesan kokoh */
    padding: 40px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 300px;
    position: relative;
    /* Bayangan padat tanpa blur khas neo-brutalism */
    box-shadow: 8px 8px 0px #0b132b; 
    transition: all 0.3s cubic-bezier(0.19, 1, 0.22, 1);
}

/* Kotak Nomor Urut / Indikator */
.power-card .card-number {
    position: absolute;
    top: 30px;
    right: 35px;
    font-size: 32px;
    font-weight: 900;
    color: #e2e8f0;
    font-style: italic;
    transition: color 0.3s ease;
}

/* Icon Container */
.power-icon-frame {
    width: 64px;
    height: 64px;
    border: 3px solid #0b132b;
    background: #FEC013; /* Warna emas mencolok */
    color: #0b132b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 35px;
    box-shadow: 4px 4px 0px #0b132b;
    transition: all 0.3s ease;
}

.power-card h3 {
    font-size: 24px;
    font-weight: 800;
    color: #0b132b;
    text-transform: uppercase;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.power-card p {
    font-size: 15px;
    color: #475569;
    line-height: 1.6;
    margin-bottom: 35px;
    font-weight: 500;
}

/* CTA Button yang Powerful */
.power-cta {
    align-self: flex-start;
    background: #006837;
    color: #ffffff;
    padding: 12px 28px;
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 2px solid #0b132b;
    box-shadow: 3px 3px 0px #0b132b;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

/* ==================== HOVER EFFECTS (INTERAKTIF EKSTREM) ==================== */
.power-card:hover {
    /* Efek bergerak saat ditekan mouse (Shift effect) */
    transform: translate(-4px, -4px);
    box-shadow: 14px 14px 0px #006837; /* Bayangan membesar & berubah warna hijau */
    border-color: #006837;
}

.power-card:hover .power-icon-frame {
    background: #0b132b;
    color: #ffffff;
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0px #FEC013;
}

.power-card:hover .card-number {
    color: rgba(0, 104, 55, 0.15);
}

.power-card:hover .power-cta {
    background: #FEC013;
    color: #0b132b;
    transform: translate(-2px, -2px);
    box-shadow: 5px 5px 0px #0b132b;
}

    /* ==================== 3. SEKSI LAYANAN DIGITAL TERPADU ==================== */
    .layanan-utama-wrapper { background: #f8fafc; padding: 60px 0 80px 0; position: relative; }
    .section-header-center { text-align: center; margin-bottom: 40px; }
    .section-header-center span { font-size: 11px; font-weight: 800; color: #006837; letter-spacing: 1.5px; }
    .section-header-center h2 { font-size: 24px; font-weight: 800; color: #0f172a; margin-top: 4px; }
    .line-center { width: 55px; height: 4px; background: #FEC013; margin: 10px auto 0 auto; border-radius: 10px; }

    .layanan-grid-modern { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; max-width: 1240px; margin: 0 auto; padding: 0 20px; }
    .layanan-card-premium {
        background: #ffffff; border: 1px solid #edf2f7; border-radius: 20px; padding: 26px 20px; text-align: center;
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1); display: flex; flex-direction: column;
        align-items: center; justify-content: space-between; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.01);
    }
    .icon-wrapper-premium {
        width: 62px; height: 62px; background: linear-gradient(135deg, #f4fbf7 0%, #e8f5ed 100%);
        border: 1px solid rgba(0, 104, 55, 0.1); border-radius: 50%; display: flex; align-items: center;
        justify-content: center; margin-bottom: 16px; font-size: 22px; color: #006837; transition: all 0.35s;
    }
    .layanan-card-premium h4 { font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 8px; text-transform: uppercase; }
    .divider-premium { width: 32px; height: 3px; background: #FEC013; margin: 0 auto 12px; border-radius: 10px; transition: width 0.3s; }
    .layanan-card-premium p { font-size: 12px; color: #64748b; line-height: 1.5; margin-bottom: 12px; }
    .arrow-action-box { font-size: 11.5px; color: #006837; font-weight: 800; display: flex; align-items: center; gap: 5px; }
    .layanan-card-premium:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 104, 55, 0.06); border-color: rgba(0, 104, 55, 0.15); }
    .layanan-card-premium:hover .icon-wrapper-premium { transform: scale(1.1) rotate(6deg); background: linear-gradient(135deg, #006837 0%, #004d26 100%); color: #ffffff; }
    .layanan-card-premium:hover .divider-premium { width: 50px; }

    /* ==================== 4. AREA PANEL JADWAL SHOLAT ==================== */
    .sholat-section-wrapper {
        background: linear-gradient(135deg, #ffffff 0%, #f4fbf7 100%); border: 1px solid rgba(0, 104, 55, 0.15);
        border-radius: 24px; padding: 28px; box-shadow: 0 10px 30px rgba(0, 104, 55, 0.04); margin-bottom: 40px; position: relative;
    }
    .sholat-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px dashed rgba(0, 104, 55, 0.15); padding-bottom: 16px; }
    .sholat-title-box h3 { font-size: 19px; color: #006837; font-weight: 800; display: flex; align-items: center; gap: 8px; }
    .sholat-title-box p { font-size: 12px; color: #64748b; margin-top: 2px; }
    .date-masehi { font-size: 14.5px; font-weight: 800; color: #0f172a; }
    .date-hijriah { font-size: 11.5px; font-weight: 700; color: #d39e00; text-align: right; }
    .sholat-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; }
    .sholat-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px 10px; text-align: center; }
    .sholat-card .sholat-name { font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 6px; }
    .sholat-card .sholat-time { font-size: 19px; font-weight: 800; color: #006837; }
    .sholat-card.active { background: linear-gradient(135deg, #006837 0%, #004d26 100%); border-color: #004d26; box-shadow: 0 8px 20px rgba(0, 104, 55, 0.2); }
    .sholat-card.active .sholat-name, .sholat-card.active .sholat-time { color: #ffffff; }

    /* ==================== 5. BERITA & SIDEBAR ==================== */
    .news-search-box-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; gap: 20px; }
    .search-container { width: 100%; max-width: 360px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 50px; display: flex; align-items: center; position: relative; padding: 2px 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
    .search-container input { width: 100%; border: none; outline: none; padding: 10px 45px 10px 16px; font-size: 13px; color: #0f172a; background: transparent; }
    .search-container button { position: absolute; right: 4px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; background: linear-gradient(135deg, #006837 0%, #004d26 100%); color: white; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; }

    .berita-tabs-wrapper { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px; }
    .btn-tab-filter { background: #ffffff; border: 1px solid #e2e8f0; color: #64748b; padding: 8px 16px; border-radius: 30px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s; }
    .btn-tab-filter.active { background: #006837; color: white; border-color: #006837; box-shadow: 0 4px 12px rgba(0, 104, 55, 0.15); }

    .container { width: 100%; max-width: 1240px; margin: 30px auto; display: grid; grid-template-columns: 2fr 1fr; gap: 34px; padding: 0 20px; }
    .news-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 24px; }
    .news-card { background: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; display: flex; flex-direction: column; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
    .news-card:hover { transform: translateY(-4px); box-shadow: 0 12px 25px rgba(0, 104, 55, 0.08); }
    .news-card-image { width: 100%; height: 180px; overflow: hidden; }
    .news-card-image img { width: 100%; height: 100%; object-fit: cover; }
    .news-card-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
    .news-meta { display: flex; gap: 12px; font-size: 11px; font-weight: 700; margin-bottom: 12px; }
    .news-card-body h3 { font-size: 15px; font-weight: 800; color: #0f172a; line-height: 1.4; margin-bottom: 8px; }
    .news-card-body p { font-size: 12.5px; color: #64748b; margin-bottom: 15px; line-height: 1.5; }
    .btn-read-more { margin-top: auto; color: #006837; font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center; gap: 4px; text-decoration: none; }

    .sidebar-widget { background: #ffffff; padding: 22px; border-radius: 16px; margin-bottom: 25px; border: 1px solid #e2e8f0; }
    .sidebar-widget h3 { font-size: 14px; font-weight: 800; color: #006837; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; padding-bottom: 6px; margin-bottom: 12px; }
    .pengumuman-list { list-style: none; }
    .pengumuman-list li { padding: 9px 0; border-bottom: 1px dashed #e2e8f0; }
    .pengumuman-list a { font-size: 13px; color: #0f172a; text-decoration: none; font-weight: 500; display: block; }

    /* ==================== 6. MODAL WINDOW POPUP DETAIL BERITA ==================== */
    .premium-modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);
        z-index: 1000; display: flex; align-items: center; justify-content: center;
        opacity: 0; pointer-events: none; transition: all 0.3s ease; padding: 20px;
    }
    .premium-modal-overlay.open { opacity: 1; pointer-events: auto; }
    .premium-modal-box {
        background: #ffffff; width: 100%; max-width: 720px; max-height: 85vh;
        border-radius: 24px; overflow-y: auto; transform: translateY(30px); transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative; display: flex; flex-direction: column;
    }
    .premium-modal-overlay.open .premium-modal-box { transform: translateY(0); }
    .modal-close-trigger {
        position: absolute; top: 16px; right: 16px; width: 36px; height: 36px;
        background: rgba(255, 255, 255, 0.9); border-radius: 50%; border: none;
        cursor: pointer; display: flex; align-items: center; justify-content: center; color: #334155; font-size: 16px; z-index: 10;
    }
    .modal-hero-image { width: 100%; height: 320px; object-fit: cover; }
    .modal-main-body { padding: 30px; }
    .modal-headline-title { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.4; margin-top: 10px; margin-bottom: 16px; }
    .modal-paragraph-content { font-size: 14.5px; color: #334155; line-height: 1.7; text-align: justify; white-space: pre-line; }

    @media (max-width: 1100px) { .layanan-grid-modern { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 992px) { .container { grid-template-columns: 1fr; } .layanan-grid-modern { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 768px) {
        .slider-btn { display: none; }
        .premium-counter-panel { flex-direction: column; gap: 16px; padding: 20px; }
        .counter-item:not(:last-child)::after { display: none; }
        .premium-counter-wrapper { margin-top: -20px; }
        .slide-item.active .slide-content { transform: translateY(-40px); }
    }
    @media (max-width: 600px) {
        .layanan-grid-modern { grid-template-columns: 1fr; gap: 16px; }
        .sholat-grid { grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .news-search-box-row { flex-direction: column; align-items: stretch; gap: 12px; }
        .search-container { max-width: 100%; }
        .hero { height: auto; padding: 60px 0; min-height: 460px; }
        .unggulan-card { width: 280px; }
    }
</style>

<section class="hero-slider">
    <div class="slide-item active">
        <div class="slide-bg" style="background-image: url('image/carousel1.jpg');"></div>
        <div class="slide-overlay"></div>
        <div class="slide-content">
            <span class="hero-badge"><i class="fas fa-check-circle"></i> Portal Resmi Kementerian Agama Kabupaten Takalar</span>
            <h1 class="main-title">
                Selamat Datang di <span class="text-gradient">SIPAKATAU</span><br>
                <span style="font-size: 17px; font-weight: 600; letter-spacing: 0.5px; display: block; margin-top: 5px; color: rgba(255,255,255,0.95);">Sistem Informasi Pelayanan Kemenag Takalar Terpadu</span>
            </h1>
            <p class="hero-description">Pusat pelayanan informasi terpadu digital Kantor Kementerian Agama Kabupaten Takalar. Kami berkomitmen mewujudkan transformasi layanan publik yang bersih, transparan, dan akuntabel.</p>
        </div>
    </div>

    <div class="slide-item">
        <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1565552645632-d725f8bff19a?auto=format&fit=crop&q=80&w=1200');"></div>
        <div class="slide-overlay"></div>
        <div class="slide-content">
            <span class="hero-badge"><i class="fas fa-kaaba"></i> Zona Integritas</span>
            <h1 class="main-title">
                Anda Memasuki<br>
                <span class="text-gradient">ZONA INTEGRITAS Kementerian Agama Takalar</span>
            </h1>
            <p class="hero-description">Menuju Wilayah Bebas dari Korupsi dan Wilayah Birokrasi Bersih dan Melayani</p>
        </div>
    </div>

    <div class="slide-item">
        <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&q=80&w=1200');"></div>
        <div class="slide-overlay"></div>
        <div class="slide-content">
            <span class="hero-badge"><i class="fas fa-certificate"></i> Sertifikasi Halal Gratis (SEHATI)</span>
            <h1 class="main-title">
                Dukung Produk Lokal<br>
                <span class="text-gradient">Bersertifikat Halal Resmi</span>
            </h1>
            <p class="hero-description">Kemenag Takalar memfasilitasi pelaku UMKM untuk mendapatkan sertifikat halal secara gratis guna menjamin keamanan dan kenyamanan konsumen di seluruh Indonesia.</p>
        </div>
    </div>

    <button class="slider-btn prev" onclick="ubahSlide(-1)"><i class="fas fa-chevron-left"></i></button>
    <button class="slider-btn next" onclick="ubahSlide(1)"><i class="fas fa-chevron-right"></i></button>
</section>

<section class="unggulan-section-container">
<div class="slider-dots">
        <span class="dot active" onclick="keSlide(0)"></span>
        <span class="dot" onclick="keSlide(1)"></span>
        <span class="dot" onclick="keSlide(2)"></span>
    </div>
</section> 

<section class="unggulan-section-container">
    <div class="premium-counter-wrapper">
        <div class="premium-counter-panel">
            <div class="counter-item">
                <div class="counter-number">12+</div>
                <div class="counter-label">Layanan Digital</div>
            </div>
            <div class="counter-item">
                <div class="counter-number">100%</div>
                <div class="counter-label">Transparansi</div>
            </div>
            <div class="counter-item">
                <div class="counter-number">PTSP</div>
                <div class="counter-label">Satu Pintu</div>
            </div>
        </div>
    </div>

   <section class="power-layanan-section">
    <div class="power-container">
        
        <!-- Header Utama -->
        <div class="power-header">
            <h2>Pusat Kendali <span>Layanan Digital</span></h2>
        </div>

        <!-- Grid Cards -->
        <div class="power-grid">

            <!-- Card 01 -->
            <a href="https://simkah4.kemenag.go.id/" target="_blank" class="power-card">
                <div class="card-number">01</div>
                <div>
                    <div class="power-icon-frame">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Integrasi KUA</h3>
                    <p>Sistem pencatatan nikah dan rujuk real-time. Memangkas birokrasi, pendaftaran jauh lebih cepat dan transparan.</p>
                </div>
                <div class="power-cta">
                    Akses SIMKAH <i class="fas fa-bolt"></i>
                </div>
            </a>

            <!-- Card 02 -->
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="power-card">
                <div class="card-number">02</div>
                <div>
                    <div class="power-icon-frame">
                        <i class="fas fa-kaaba"></i>
                    </div>
                    <h3>Haji & Siskohat</h3>
                    <p>Satu basis data untuk validasi pendaftaran, pengecekan porsi keberangkatan, serta monitoring berkas haji Anda.</p>
                </div>
                <div class="power-cta">
                    Cek Porsi <i class="fas fa-bolt"></i>
                </div>
            </a>

            <!-- Card 03 -->
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="power-card">
                <div class="card-number">03</div>
                <div>
                    <div class="power-icon-frame">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Sertifikasi Halal</h3>
                    <p>Akselerasi sertifikasi produk pangan dan kosmetik demi kenyamanan konsumen dan perluasan pasar UMKM.</p>
                </div>
                <div class="power-cta">
                    Ajukan Sekarang <i class="fas fa-bolt"></i>
                </div>
            </a>

        </div>
    </div>

    </div>
</section>

<section class="layanan-utama-wrapper" id="layanan">
    <div class="section-header-center">
        <span>KEMENAG TAKALAR</span>
        <h2>Layanan Digital Terpadu</h2>
        <div class="line-center"></div>
    </div>

    <div class="layanan-grid-modern">
        <a href="https://ptsp.kemenag.go.id/" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-desktop"></i></div>
            <div>
                <h4>PTSP Online</h4>
                <div class="divider-premium"></div>
                <p>Pelayanan Terpadu Satu Pintu untuk pengajuan permohonan cepat & transparan.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="https://www.edompersi.kemenagtakalar.id/" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-file-signature"></i></div>
            <div>
                <h4>E-Dompersi</h4>
                <div class="divider-premium"></div>
                <p>Aplikasi layanan pengajuan dokumen untuk pencairan dana sertifikasi guru.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="https://play.google.com/store/apps/details?id=id.go.kemenag.pusaka" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-mobile-alt"></i></div>
            <div>
                <h4>Pusaka Kemenag</h4>
                <div class="divider-premium"></div>
                <p>Aplikasi super (Super Apps) Kementerian Agama untuk semua layanan keagamaan.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="https://www.lapor.go.id/" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <h4>SIPP / LAPOR!</h4>
                <div class="divider-premium"></div>
                <p>Layanan penyampaian aspirasi dan pengaduan online rakyat yang terintegrasi.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="https://emis.kemenag.go.id/" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-school"></i></div>
            <div>
                <h4>EMIS 4.0</h4>
                <div class="divider-premium"></div>
                <p>Education Management Information System terpadu data kelembagaan madrasah.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="https://simpatika.kemenag.go.id/" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-id-card-alt"></i></div>
            <div>
                <h4>Simpatika</h4>
                <div class="divider-premium"></div>
                <p>Sistem informasi manajemen pendidik dan tenaga kependidikan Kementerian Agama.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="#" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-user-plus"></i></div>
            <div>
                <h4>PPDB Online</h4>
                <div class="divider-premium"></div>
                <p>Penerimaan Peserta Didik Baru Madrasah secara online transparan & akuntabel.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <a href="https://simkah4.kemenag.go.id/" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-ring"></i></div>
            <div>
                <h4>SIMKAH Gen 4</h4>
                <div class="divider-premium"></div>
                <p>Sistem Informasi Manajemen Nikah berbasis digital terintegrasi data KUA.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <!-- TAMBAHAN LAYANAN SINUR -->
        <a href="#" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-envelope-open-text"></i></div>
            <div>
                <h4>SINUR</h4>
                <div class="divider-premium"></div>
                <p>Sistem Informasi Tata Naskah Dinas Elektronik & Surat Menyurat Terintegrasi.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>

        <!-- TAMBAHAN LAYANAN E-ARSIP -->
        <a href="#" target="_blank" class="layanan-card-premium">
            <div class="icon-wrapper-premium"><i class="fas fa-archive"></i></div>
            <div>
                <h4>E-Arsip</h4>
                <div class="divider-premium"></div>
                <p>Sistem digitalisasi penyimpanan, pengelolaan, dan pengamanan dokumen arsip negara.</p>
            </div>
            <div class="arrow-action-box">Buka Layanan <i class="fas fa-arrow-right"></i></div>
        </a>
    </div>
</section>

<div class="container">
    <main>
        <div class="sholat-section-wrapper">
            <div class="sholat-header">
                <div class="sholat-title-box">
                    <h3><i class="fas fa-mosque"></i> Jadwal Sholat Hari Ini</h3>
                    <p id="txtNamaLokasi"><i class="fas fa-location-crosshairs"></i> Wilayah Kab. Takalar & Sekitarnya</p>
                </div>
                <div class="sholat-date-box">
                    <div class="date-masehi" id="txtMasehi">-</div>
                    <div class="date-hijriah" id="txtHijriah">-</div>
                </div>
            </div>
            <div class="sholat-grid">
                <div class="sholat-card" id="card-imsak"><div class="sholat-name">Imsak</div><div class="sholat-time" id="time-imsak">--:--</div></div>
                <div class="sholat-card" id="card-subuh"><div class="sholat-name">Subuh</div><div class="sholat-time" id="time-subuh">--:--</div></div>
                <div class="sholat-card" id="card-dzuhur"><div class="sholat-name">Dzuhur</div><div class="sholat-time" id="time-dzuhur">--:--</div></div>
                <div class="sholat-card" id="card-ashar"><div class="sholat-name">Ashar</div><div class="sholat-time" id="time-ashar">--:--</div></div>
                <div class="sholat-card" id="card-maghrib"><div class="sholat-name">Maghrib</div><div class="sholat-time" id="time-maghrib">--:--</div></div>
                <div class="sholat-card" id="card-isya"><div class="sholat-name">Isya</div><div class="sholat-time" id="time-isya">--:--</div></div>
            </div>
        </div>

        <div class="news-search-box-row">
            <div>
                <h2 id="judulSeksiBerita" style="font-size:20px; font-weight:800; color:#0f172a;">Berita Keagamaan Terbaru</h2>
                <div class="line-center" style="margin: 4px 0 0 0; width: 50px; height: 4px; background: #FEC013;"></div>
            </div>
            <form class="search-container" id="formPencarianUtama" onsubmit="eksekusiPencarianCerdas(event)">
                <input type="text" id="inputKeywordUtama" placeholder="Cari judul atau isi rilis berita..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="berita-tabs-wrapper">
            <button class="btn-tab-filter active" onclick="pilihFilterKategoriDinas('ALL', this)">Semua Berita</button>
            <button class="btn-tab-filter" onclick="pilihFilterKategoriDinas('Bimas Islam', this)">Bimas Islam</button>
            <button class="btn-tab-filter" onclick="pilihFilterKategoriDinas('Pendidikan Madrasah', this)">Madrasah</button>
            <button class="btn-tab-filter" onclick="pilihFilterKategoriDinas('Zakat & Wakaf', this)">Zakat Wakaf</button>
        </div>
        
        <div class="news-grid" id="main-news-container"></div>
    </main>

    <aside>
        <div class="sidebar-widget">
            <h3><i class="fas fa-bolt" style="color: #FEC013;"></i> Layanan Cepat</h3>
            <div class="quick-links" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <a href="https://takalar.kemenag.go.id/" target="_blank" style="background: rgba(0, 104, 55, 0.03); text-align: center; padding: 16px 5px; border-radius: 12px; font-size: 11.5px; font-weight: 700; border: 1px solid #e2e8f0; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 6px; color:#0f172a;">
                    <i class="fas fa-globe" style="font-size: 22px; color: #006837;"></i><span>Web Utama</span>
                </a>
                <a href="https://simkah4.kemenag.go.id/" target="_blank" style="background: rgba(0, 104, 55, 0.03); text-align: center; padding: 16px 5px; border-radius: 12px; font-size: 11.5px; font-weight: 700; border: 1px solid #e2e8f0; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 6px; color:#0f172a;">
                    <i class="fas fa-ring" style="font-size: 22px; color: #e67e22;"></i><span>Daftar Nikah</span>
                </a>
            </div>
        </div>
        <div class="sidebar-widget">
            <h3><i class="fas fa-bullhorn"></i> Pengumuman Terbaru</h3>
            <ul class="pengumuman-list"></ul>
        </div>
    </aside>
</div>

<div class="premium-modal-overlay" id="newsArticleModal" onclick="tutupJendelaModalPremium(event)">
    <div class="premium-modal-box">
        <button type="button" class="modal-close-trigger" onclick="paksaTutupModal()"><i class="fas fa-times"></i></button>
        <img src="" id="modalImg" class="modal-hero-image" alt="Gambar">
        <div class="modal-main-body">
            <div style="display: flex; gap: 14px; font-size: 12px; font-weight: 700;">
                <span id="modalDate" style="color: #64748b;">-</span>
                <span id="modalTag" style="color: #006837;">-</span>
            </div>
            <h2 id="modalTitle" class="modal-headline-title">-</h2>
            <p id="modalContent" class="modal-paragraph-content">-</p>
        </div>
    </div>
</div>

<button type="button" id="btnScrollKeAtas" onclick="gulirKeAtasMulus()" style="position: fixed; bottom: 25px; right: 25px; width: 44px; height: 44px; background: linear-gradient(135deg, #006837 0%, #004d26 100%); color: #ffffff; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(0,67,40,0.25); opacity: 0; pointer-events: none; transition: all 0.3s; z-index: 999;">
    <i class="fas fa-chevron-up"></i>
</button>

<script>
    let filterAktifSekarang = "ALL";
    let slideIndex = 0;
    let timerSlider;

    function tampilkanSlide(indeks) {
        const slides = document.querySelectorAll('.slide-item');
        const dots = document.querySelectorAll('.slider-dots .dot');
        
        if (slides.length === 0) return;
        if (indeks >= slides.length) slideIndex = 0;
        if (indeks < 0) slideIndex = slides.length - 1;

        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));

        slides[slideIndex].classList.add('active');
        dots[slideIndex].classList.add('active');
    }

    function ubahSlide(n) {
        clearInterval(timerSlider);
        slideIndex += n;
        tampilkanSlide(slideIndex);
        jalankanOtomatis();
    }

    function keSlide(n) {
        clearInterval(timerSlider);
        slideIndex = n;
        tampilkanSlide(slideIndex);
        jalankanOtomatis();
    }

    function jalankanOtomatis() {
        timerSlider = setInterval(() => {
            slideIndex++;
            tampilkanSlide(slideIndex);
        }, 6000); 
    }

    window.addEventListener('scroll', function() {
        const tombol = document.getElementById("btnScrollKeAtas");
        if (!tombol) return;
        if (window.scrollY > 300) { tombol.style.opacity = "1"; tombol.style.pointerEvents = "auto"; } 
        else { tombol.style.opacity = "0"; tombol.style.pointerEvents = "none"; }
    });

    function gulirKeAtasMulus() { window.scrollTo({ top: 0, behavior: "smooth" }); }

    function eksekusiPencarianCerdas(event) {
        event.preventDefault(); 
        const keyword = document.getElementById('inputKeywordUtama').value.trim().toLowerCase();
        const newsContainer = document.getElementById('main-news-container');
        const seksiBerita = document.getElementById('judulSeksiBerita');
        if (!keyword) return;

        const daftarBerita = JSON.parse(localStorage.getItem('kemenag_berita')) || [];
        const hasilFilter = daftarBerita.filter(b => b.judul.toLowerCase().includes(keyword) || b.isi.toLowerCase().includes(keyword));
        newsContainer.innerHTML = "";
        seksiBerita.innerHTML = `Hasil Cari: "${document.getElementById('inputKeywordUtama').value}"`;

        if (hasilFilter.length === 0) {
            newsContainer.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:30px; color:#64748b; font-weight:600;">Arsip pencarian tidak ditemukan. <button onclick="resetPencarianUtama()" style="border:none; background:none; color:#006837; font-weight:700; cursor:pointer; text-decoration:underline;">Lihat Semua</button></div>`;
        } else {
            cetakKartuBeritaKeLayar(hasilFilter);
        }
    }

    function resetPencarianUtama() {
        document.getElementById('inputKeywordUtama').value = "";
        document.getElementById('judulSeksiBerita').innerHTML = "Berita Keagamaan Terbaru";
        renderMainNews();
    }

   function renderMainNews() {
        let daftarBerita = JSON.parse(localStorage.getItem('kemenag_berita')) || [];
        
        if (daftarBerita.length < 3) {
            daftarBerita = [
                {
                    id: "news-1",
                    judul: "Kemenag Takalar Siap Mengoptimalkan Pelayanan Publik Keagamaan",
                    kategori: "Sekretariat & Umum",
                    gambar: "https://kemenag.go.id/storage/archives/1715566904.jpeg",
                    isi: "Kantor Kementerian Agama Kabupaten Takalar berkomitmen terus memperkuat pelayanan publik yang transparan dan akuntabel melalui program digitalisasi layanan terpadu.",
                    tanggal: "23 Juni 2026"
                },
                {
                    id: "news-2",
                    judul: "Bimbingan Perkawinan Pra-Nikah Bagi Calon Pengantin di KUA",
                    kategori: "Bimas Islam",
                    gambar: "https://images.unsplash.com/photo-1529636798458-92182e662485?auto=format&fit=crop&q=80&w=600",
                    isi: "Seksi Bimas Islam Kemenag Takalar secara rutin menggelar bimbingan perkawinan pra-nikah guna membekali calon pengantin dalam membangun keluarga yang sakinah, mawaddah, dan rahmah.",
                    tanggal: "21 Juni 2026"
                },
                {
                    id: "news-3",
                    judul: "Pembinaan Guru Madrasah: Tingkatkan Kualitas Pendidikan Islam",
                    kategori: "Pendidikan Madrasah",
                    gambar: "https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=600",
                    isi: "Dalam upaya meningkatkan mutu pendidikan, seksi Pendidikan Madrasah mengadakan pembinaan dan pelatihan implementasi kurikulum terbaru bagi para guru madrasah se-Kabupaten Takalar.",
                    tanggal: "19 Juni 2026"
                },
                {
                    id: "news-4",
                    judul: "Penyaluran Dana Zakat Produktif Untuk Pemberdayaan Ekonomi Umat",
                    kategori: "Zakat & Wakaf",
                    gambar: "https://images.unsplash.com/photo-1608315570020-043519ec3522?auto=format&fit=crop&q=80&w=600",
                    isi: "Penyenanggara Zakat dan Wakaf mendistribusikan bantuan modal usaha produktif kepada para mustahik untuk membantu menggerakkan roda ekonomi masyarakat menengah ke bawah.",
                    tanggal: "15 Juni 2026"
                },
                {
                    id: "news-5",
                    judul: "Monitoring Program Pemberdayaan Penyuluh Agama Islam",
                    kategori: "Bimas Islam",
                    gambar: "https://images.unsplash.com/photo-1544396821-4dd40b938ad3?auto=format&fit=crop&q=80&w=600",
                    isi: "Evaluasi kinerja penyuluh agama Islam Non-PNS dilakukan untuk memastikan program-program penyuluhan keagamaan dapat menyentuh langsung masyarakat hingga ke tingkat pelosok desa.",
                    tanggal: "12 Juni 2026"
                },
                {
                    id: "news-6",
                    judul: "Kompetisi Sains Madrasah (KSM) Tingkat Kabupaten Sukses Digelar",
                    kategori: "Pendidikan Madrasah",
                    gambar: "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=600",
                    isi: "Ratusan siswa siswi madrasah dari tingkat MI, MTs, hingga MA sangat antusias mengikuti ajang bergengsi KSM tahun ini yang bertujuan menjaring bibit unggul berprestasi di bidang sains.",
                    tanggal: "10 Juni 2026"
                }
            ];
            localStorage.setItem('kemenag_berita', JSON.stringify(daftarBerita));
        }

        const dataTerfilter = daftarBerita.filter(b => filterAktifSekarang === "ALL" ? true : b.kategori.toLowerCase() === filterAktifSekarang.toLowerCase());
        
        cetakKartuBeritaKeLayar(dataTerfilter);
    }

    function cetakKartuBeritaKeLayar(dataArray) {
        const container = document.getElementById('main-news-container');
        if(!container) return; container.innerHTML = "";
        if(dataArray.length === 0) {
            container.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:40px; color:#64748b;">Tidak ada rilis berita untuk seksi ini.</div>`;
            return;
        }
        dataArray.forEach(b => {
            const card = document.createElement('div'); card.className = 'news-card';
            card.setAttribute('onclick', `bukaArtikelDetailModal("${b.id}")`);
            card.innerHTML = `
                <div class="news-card-image"><img src="${b.gambar}" alt="Berita"></div>
                <div class="news-card-body">
                    <div class="news-meta"><span><i class="far fa-calendar-alt"></i> ${b.tanggal}</span><span style="color:#006837; font-weight:800;">${b.kategori}</span></div>
                    <h3>${b.judul}</h3><p>${b.isi.substring(0, 110)}...</p>
                    <a href="javascript:void(0)" class="btn-read-more">baca selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>`;
            container.appendChild(card);
        });
    }

    function bukaArtikelDetailModal(beritaId) {
        const daftarBerita = JSON.parse(localStorage.getItem('kemenag_berita')) || [];
        const dataBerita = daftarBerita.find(b => b.id == beritaId);
        if (!dataBerita) return;
        document.getElementById('modalImg').src = dataBerita.gambar;
        document.getElementById('modalDate').innerText = dataBerita.tanggal;
        document.getElementById('modalTag').innerText = dataBerita.kategori;
        document.getElementById('modalTitle').innerText = dataBerita.judul;
        document.getElementById('modalContent').innerText = dataBerita.isi;
        document.getElementById('newsArticleModal').classList.add('open');
        document.body.style.overflow = "hidden";
    }

    function paksaTutupModal() { document.getElementById('newsArticleModal').classList.remove('open'); document.body.style.overflow = "auto"; }
    function tutupJendelaModalPremium(event) { if (event.target.classList.contains('premium-modal-overlay')) { paksaTutupModal(); } }
    
    function pilihFilterKategoriDinas(kategori, elemen) {
        document.querySelectorAll('.btn-tab-filter').forEach(btn => btn.classList.remove('active'));
        elemen.classList.add('active'); filterAktifSekarang = kategori; renderMainNews();
    }

    function renderPengumumanKeBeranda() {
        const container = document.querySelector('.pengumuman-list');
        if (!container) return;
        let daftar = JSON.parse(localStorage.getItem('kemenag_pengumuman')) || [];
        container.innerHTML = "";
        if(daftar.length === 0) {
            daftar = [{ judul: "Pengumuman Hasil Seleksi CPNS Formasi Tahun 2026", url: "#" }];
            localStorage.setItem('kemenag_pengumuman', JSON.stringify(daftar));
        }
        daftar.forEach(p => {
            const li = document.createElement('li');
            li.innerHTML = `<a href="${p.url}"><i class="fas fa-bullhorn" style="color:#FEC013;"></i> ${p.judul}</a>`;
            container.appendChild(li);
        });
    }

    function initJadwalSholatCerdas() {
        const d = new Date();
        document.getElementById('txtMasehi').innerText = d.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        document.getElementById('time-imsak').innerText = "04:37"; document.getElementById('time-subuh').innerText = "04:47";
        document.getElementById('time-dzuhur').innerText = "12:08"; document.getElementById('time-ashar').innerText = "15:29";
        document.getElementById('time-maghrib').innerText = "18:04"; document.getElementById('time-isya').innerText = "19:18";
        document.getElementById('txtHijriah').innerText = "8 Muharram 1448 H";
    }

    document.addEventListener("DOMContentLoaded", () => {
        tampilkanSlide(slideIndex);
        jalankanOtomatis();
        initJadwalSholatCerdas(); 
        renderMainNews(); 
        renderPengumumanKeBeranda();
    });
</script>

<?php include 'footer.php'; ?>