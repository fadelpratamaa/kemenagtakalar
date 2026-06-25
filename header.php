<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantor Kementerian Agama Kabupaten Takalar</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-green: #006837;
            --secondary-yellow: #FEC013;
            --dark-green: #004d28;
            --text-dark: #333333;
            --text-muted: #666666;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --gold: #FEC013;
            --deep-dark: #0a0a0a;
            
            /* Theme Variables */
            --bg-body: #ffffff;
            --bg-card: #ffffff;
            --text-main: #333333;
            --header-bg: rgba(255, 255, 255, 0.95);
            --border-color: #eeeeee;
        }

        [data-theme="dark"] {
            --bg-body: #121212;
            --bg-card: #1e1e1e;
            --text-main: #e0e0e0;
            --text-muted: #b0b0b0;
            --header-bg: rgba(18, 18, 18, 0.95);
            --border-color: #333333;
            --bg-light: #1a1a1a;
        }

        /* Aturan Global */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            transition: background 0.3s, color 0.3s;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        h1, h2, h3 {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        p {
            font-weight: 400;
            font-size: 14px;
            line-height: 1.6;
        }

        /* 1. TOP BAR */
        .top-bar {
            background-color: var(--dark-green);
            color: var(--white);
            padding: 8px 5%;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .top-bar .social-icons i {
            margin-left: 15px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .top-bar .social-icons i:hover {
            color: var(--secondary-yellow);
        }

        

        /* 2. HEADER NAV BAR (DIOPTIMALKAN SEJAJAR SATU BARIS LURUS) */
        header {
            background-color: var(--header-bg);
            padding: 10px 3%; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0; 
        }

        .logo-container img {
            height: 45px; 
            width: auto;
        }

        .logo-text h1 {
            font-size: 16px;
            color: var(--primary-green);
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .logo-text p {
            font-size: 11px;
            color: var(--text-muted);
            line-height: 1.2;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;            
            margin-left: auto;   
            margin-right: 15px;  
            flex-wrap: nowrap;   /* Mengunci menu agar tidak patah baris ke bawah */
        }

        .nav-link-item, .dropbtn {
            font-size: 12px;     
            font-weight: 700; 
            color: var(--text-main);
            padding: 8px 12px;   
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 5px;
            border-radius: 30px;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            white-space: nowrap; /* Mencegah dua kata seperti 'Layanan Publik' terbelah */
        }

        .dropdown .dropbtn i {
            font-size: 9px; 
            margin-left: 1px;
            transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .nav-link-item:hover, .dropdown:hover .dropbtn {
            color: var(--primary-green);
            background: rgba(0, 104, 55, 0.06);
        }

        @media (min-width: 993px) {
            .dropdown:hover .dropbtn i {
                transform: rotate(180deg);
                color: var(--primary-green);
            }
        }

        .nav-link-item::after, .dropbtn::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-green), var(--secondary-yellow));
            border-radius: 10px;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link-item:hover::after, .dropdown:hover .dropbtn::after {
            width: 40%;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: block;
            position: absolute;
            background-color: var(--bg-card);
            min-width: 240px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.1);
            z-index: 1001;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            top: 130%;
            right: 0; 
            opacity: 0;
            pointer-events: none;
            transform: scale(0.95);
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .dropdown-content a {
            color: var(--text-main);
            padding: 12px 18px; 
            display: block;
            font-size: 13px; 
            font-weight: 600;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.25s ease;
        }

        .dropdown-content a:last-child { border-bottom: none; }

        .dropdown-content a:hover {
            background-color: rgba(0, 104, 55, 0.04);
            color: var(--primary-green) !important;
            padding-left: 24px;
        }

        @media (min-width: 993px) {
            .dropdown:hover .dropdown-content {
                opacity: 1;
                pointer-events: auto;
                top: 100%;
                transform: scale(1);
            }
        }

        .header-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: 5px; 
            flex-shrink: 0;
        }

        .theme-toggle {
            background: transparent;
            border: none;
            color: var(--primary-green);
            font-size: 18px;
            cursor: pointer;
            transition: transform 0.2s ease;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background-color: var(--bg-light);
        }
        
        .theme-toggle:hover { transform: scale(1.1); }

        .hamburger-menu {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 26px;
            height: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .hamburger-menu .bar {
            height: 3px;
            width: 100%;
            background-color: var(--primary-green);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        /* 3. HERO SLIDER CAROUSEL */
        .hero {
            position: relative;
            height: 100vh;
            min-height: 750px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .carousel-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 300%; 
            height: 100%;
            display: flex;
            z-index: 0;
            animation: slideAnimation 18s infinite ease-in-out; 
        }

        .carousel-slide {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        @keyframes slideAnimation {
            0%, 28% { transform: translateX(0); }             
            33%, 61% { transform: translateX(-33.333%); }     
            66%, 94% { transform: translateX(-66.666%); }     
            100% { transform: translateX(0); }                 
        }

        .hero-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(0, 104, 55, 0.88) 0%, rgba(10, 10, 10, 0.92) 100%);
            z-index: 1; 
        }

        .hero-shape {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(254, 192, 19, 0.15) 0%, rgba(254, 192, 19, 0) 70%);
            top: -100px;
            right: -100px;
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3; 
            max-width: 1000px;
            text-align: center;
            padding: 0 20px;
            animation: slideDown 1s ease-out;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            color: var(--gold);
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 25px;
            backdrop-filter: blur(5px);
        }

        .main-title {
            font-size: 52px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            margin-bottom: 25px;
        }

        .text-gradient {
            background: linear-gradient(to right, #ffffff, var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-underline { border-bottom: 5px solid var(--gold); }

        .hero-description {
            font-size: 17px;
            color: rgba(255, 255, 255, 0.8);
            max-width: 750px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        .search-container {
            max-width: 550px;
            margin: 0 auto 35px;
            background: #ffffff;
            padding: 6px 8px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .search-container input {
            flex: 1;
            border: none;
            outline: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 50px;
            color: #333;
        }

        .search-container button {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 13px;
        }

        .search-container button:hover { background: var(--dark-green); }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 50px;
        }

        .btn-main {
            background: var(--gold);
            color: var(--deep-dark);
            padding: 15px 32px;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(254, 192, 19, 0.3);
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(254, 192, 19, 0.4);
            background: white;
        }

        .btn-outline {
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 15px 32px;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
            backdrop-filter: blur(5px);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
        }

        .hero-stats {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-item strong {
            display: block;
            font-size: 24px;
            color: var(--gold);
        }

        .stat-item span {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
        }

        .stat-divider {
            width: 1px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            margin: 0 30px;
        }

        /* 4. SECTION LAYANAN UTAMA MODERN PREMIUM */
        .layanan-utama-wrapper {
            background: linear-gradient(180deg, var(--bg-body) 0%, var(--bg-light) 100%);
            padding: 80px 0;
            position: relative;
            z-index: 10;
            overflow: hidden;
        }

        .layanan-grid-modern {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 24px;
            max-width: 1240px;
            margin: 0 auto;
            padding: 10px 20px 30px 20px;
        }

        .layanan-card-premium {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 35px 20px;
            text-align: center;
            position: relative;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            cursor: pointer;
        }

        .layanan-card-premium::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(0, 104, 55, 0.04) 0%, rgba(254, 192, 19, 0.04) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
        }

        .icon-wrapper-premium {
            width: 70px;
            height: 70px;
            background: var(--bg-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            font-size: 26px;
            color: var(--primary-green);
            position: relative;
            z-index: 2;
            transition: all 0.4s ease;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.03);
        }

        .layanan-card-premium h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: 0.3px;
            margin-bottom: 12px;
            text-transform: uppercase;
            position: relative;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .divider-premium {
            width: 30px;
            height: 3px;
            background: var(--border-color);
            margin: 0 auto 15px;
            border-radius: 10px;
            position: relative;
            z-index: 2;
            transition: all 0.4s ease;
        }

        .layanan-card-premium p {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.5;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }

        .arrow-action-box {
            margin-top: 15px;
            font-size: 12px;
            color: var(--primary-green);
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 2;
        }

        .layanan-card-premium:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 104, 55, 0.08);
            border-color: rgba(0, 104, 55, 0.2);
        }

        .layanan-card-premium:hover::before { opacity: 1; }
        .layanan-card-premium:hover .icon-wrapper-premium { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #ffffff; box-shadow: 0 8px 20px rgba(0, 104, 55, 0.3); }
        .layanan-card-premium:hover .divider-premium { width: 60px; background: var(--secondary-yellow); }
        .layanan-card-premium:hover h4 { color: var(--primary-green); }
        .layanan-card-premium:hover .arrow-action-box { opacity: 1; transform: translateY(0); }

        [data-theme="dark"] .icon-wrapper-premium { background: #252525; }

        /* 5. JADWAL SHOLAT PREMIUM */
        .sholat-section-wrapper {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .sholat-section-wrapper::before {
            content: '\f64a';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            font-size: 150px;
            color: rgba(0, 104, 55, 0.03);
            bottom: -30px;
            right: -20px;
            pointer-events: none;
        }

        .sholat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .sholat-title-box h3 {
            font-size: 20px;
            color: var(--primary-green);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sholat-title-box p { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .sholat-date-box { text-align: right; }
        .date-masehi { font-size: 15px; font-weight: 700; color: var(--text-main); }
        .date-hijriah { font-size: 12px; font-weight: 600; color: var(--secondary-yellow); text-transform: uppercase; letter-spacing: 0.5px; }

        .sholat-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
        }

        .sholat-card {
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px 10px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
        }

        .sholat-card .sholat-name { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .sholat-card .sholat-time { font-size: 22px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }

        .sholat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0, 104, 55, 0.05); border-color: rgba(0, 104, 55, 0.2); }
        .sholat-card.active { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); border-color: var(--primary-green); box-shadow: 0 15px 30px rgba(0, 104, 55, 0.25); }
        .sholat-card.active .sholat-name { color: rgba(255, 255, 255, 0.75); }
        .sholat-card.active .sholat-time { color: #ffffff; }

        .sholat-card.active::after {
            content: 'SEKARANG';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--secondary-yellow);
            color: var(--deep-dark);
            font-size: 9px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        [data-theme="dark"] .sholat-section-wrapper::before { color: rgba(255, 255, 255, 0.01); }

        /* 6. KONTEN DUA KOLOM HALAMAN UTAMA */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .section-header {
            border-bottom: 3px solid var(--primary-green);
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .section-header h3 { font-size: 20px; color: var(--primary-green); }
        .section-header-center { text-align: center; margin-bottom: 40px; padding: 0 20px; }
        .section-header-center span { display: block; font-size: 13px; font-weight: 700; color: #006837; letter-spacing: 3px; margin-bottom: 5px; }
        .section-header-center h2 { font-size: 28px; color: var(--text-main); font-weight: 800; margin-bottom: 15px; }
        .line-center { width: 60px; height: 4px; background: #FEC013; margin: 0 auto; border-radius: 2px; }

        /* GRID BERITA */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .news-card {
            background: var(--bg-card);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .news-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0, 104, 55, 0.1); }
        .news-card-image { width: 100%; height: 200px; overflow: hidden; background-color: #f0f0f0; }
        .news-card-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .news-card:hover .news-card-image img { transform: scale(1.08); }
        .news-card-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
        .news-meta { display: flex; gap: 15px; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
        .news-meta .meta-date { color: var(--text-muted); }
        .news-meta .meta-category { color: var(--primary-green); }
        .news-card-body h3 { font-size: 17px; font-weight: 800; color: var(--text-main); line-height: 1.4; margin-bottom: 12px; }
        .news-card-body p { font-size: 13px; color: var(--text-muted); margin-bottom: 15px; }
        .btn-read-more { margin-top: auto; color: var(--primary-green); font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s; }
        .btn-read-more:hover { gap: 10px; color: var(--gold); }

        /* SIDEBAR COMPONENT */
        .sidebar-widget { background: var(--bg-card); padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); border: 1px solid var(--border-color); }
        .pengumuman-list { list-style: none; }
        .pengumuman-list li { padding: 10px 0; border-bottom: 1px dashed var(--border-color); }
        .pengumuman-list li:last-child { border-bottom: none; }
        .pengumuman-list a { font-size: 14px; color: var(--text-main); transition: color 0.3s; }
        .pengumuman-list a:hover { color: var(--primary-green); }

        .quick-links { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .quick-link-item { background: var(--primary-green); color: var(--white); text-align: center; padding: 15px 10px; border-radius: 6px; font-size: 13px; font-weight: 500; transition: background 0.3s; }
        .quick-link-item:hover { background: var(--dark-green); }
        .quick-link-item i { font-size: 24px; margin-bottom: 8px; display: block; color: var(--secondary-yellow); }

        /* 7. FOOTER INSTANSI */
        footer { background-color: var(--dark-green); color: var(--white); padding: 50px 5% 20px; }
        .footer-content { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 40px; margin-bottom: 30px; }
        .footer-col h4 { color: var(--secondary-yellow); margin-bottom: 20px; font-size: 16px; font-weight: 700; text-transform: uppercase; }
        .footer-col p, .footer-col ul { font-size: 14px; color: #d1d1d1; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a:hover { color: var(--white); }

        .stats-wrapper { display: flex; flex-direction: column; gap: 12px; }
        .stat-box-row { display: flex; align-items: center; gap: 15px; background: rgba(255, 255, 255, 0.05); padding: 10px 15px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease; }
        .stat-box-row:hover { background: rgba(255, 255, 255, 0.1); border-color: #FEC013; transform: translateX(5px); }
        .stat-icon-circle { width: 36px; height: 36px; background: rgba(0, 104, 55, 0.4); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #FEC013; font-size: 14px; }
        .stat-info-text { display: flex; flex-direction: column; }
        .stat-label { font-size: 11px; color: rgba(255, 255, 255, 0.6); text-transform: uppercase; font-weight: 600; }
        .stat-number { font-size: 18px; font-weight: 700; color: #ffffff; }
        .copyright { text-align: center; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 13px; color: #aaa; margin-top: 25px; }

        /* CUSTOMER SERVICE CHAT LIVE WIDGET */
        .cs-widget-container { position: fixed; bottom: 30px; left: 30px; z-index: 9999; }
        .cs-trigger { background: #25d366; color: white; border: none; padding: 12px 20px; border-radius: 50px; display: flex; align-items: center; gap: 10px; cursor: pointer; box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3); transition: 0.3s; font-weight: 600; }
        .cs-trigger:hover { transform: scale(1.05); background: #128c7e; }
        .cs-window { position: absolute; bottom: 70px; left: 0; width: 320px; background: var(--bg-card); border-radius: 15px; box-shadow: 0 15px 50px rgba(0,0,0,0.2); display: none; overflow: hidden; animation: slideUp 0.4s ease; border: 1px solid var(--border-color); }
        .cs-header { background: var(--primary-green); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .cs-header-info { display: flex; align-items: center; gap: 12px; }
        .cs-header-info h4 { margin: 0; font-size: 15px; }
        .cs-header-info span { font-size: 11px; opacity: 0.8; }
        .close-cs { background: transparent; border: none; color: white; font-size: 24px; cursor: pointer; }
        .cs-body { padding: 20px; }
        .cs-body p { font-size: 13px; color: var(--text-muted); margin-bottom: 15px; }
        .cs-link { display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-body); border-radius: 10px; margin-bottom: 10px; border: 1px solid var(--border-color); transition: 0.3s; }
        .cs-link:hover { border-color: var(--primary-green); background: rgba(0, 104, 55, 0.05); }
        .cs-icon.wa-green { color: #25d366; font-size: 20px; }
        .cs-text strong { display: block; font-size: 13px; color: var(--text-main); }
        .cs-text span { font-size: 10px; color: #888; }
        .cs-footer { padding: 10px; text-align: center; font-size: 10px; background: var(--bg-body); color: #888; border-top: 1px solid var(--border-color); }

        /* MODAL POPUP BERITA */
        .news-modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 10000; display: none; align-items: center; justify-content: center; padding: 20px; }
        .news-modal-content { background-color: var(--bg-card); width: 100%; max-width: 800px; max-height: 85vh; border-radius: 16px; overflow-y: auto; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.3); border: 1px solid var(--border-color); animation: slideUpModal 0.4s cubic-bezier(0.1, 1, 0.1, 1); }
        .news-modal-close { position: absolute; top: 15px; right: 20px; background: rgba(0,0,0,0.5); color: white; border: none; width: 35px; height: 35px; border-radius: 50%; font-size: 24px; cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        .news-modal-close:hover { background: var(--gold); color: black; }
        .news-modal-image-wrapper { width: 100%; height: 350px; }
        .news-modal-image-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .news-modal-body { padding: 30px; }
        .news-modal-meta { display: flex; gap: 20px; font-size: 12px; font-weight: 700; margin-bottom: 15px; }
        #modal-news-category { color: var(--primary-green); }
        #modal-news-date { color: var(--text-muted); }
        .news-modal-body h2 { font-size: 24px; font-weight: 800; line-height: 1.4; color: var(--text-main); margin-bottom: 15px; }
        .news-modal-divider { height: 4px; width: 60px; background-color: var(--gold); margin-bottom: 25px; border-radius: 2px; }
        .news-modal-text-content { font-size: 15px; line-height: 1.8; text-align: justify; white-space: pre-line; color: var(--text-main); }

        @keyframes slideDown { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUpModal { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* ==================== SCREEN RESPONSIVE MOBILE BARU ==================== */
        @media (max-width: 992px) {
            .container { grid-template-columns: 1fr; }
            .hamburger-menu { display: flex; z-index: 1002; }
            
            /* CAROUSEL MENU LAYANAN DI HP */
            .layanan-grid-modern {
                display: flex !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory;
                gap: 20px;
                padding-left: 20px !important;
                padding-right: 20px !important;
                justify-content: flex-start !important;
                -webkit-overflow-scrolling: touch;
            }
            .layanan-grid-modern::-webkit-scrollbar { display: none; }
            .layanan-card-premium { flex: 0 0 250px !important; min-width: 250px !important; scroll-snap-align: start; padding: 30px 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.06) !important; }
            .arrow-action-box { opacity: 1; transform: translateY(0); }

            /* JADWAL SHOLAT MOBILE */
            .sholat-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
            .sholat-header { text-align: center; justify-content: center; }
            .sholat-date-box { text-align: center; width: 100%; }

            /* Responsif Drawer Samping Sempurna (Cubic-Bezier) */
            .nav-links {
                position: fixed;
                right: -100%;
                top: 0;
                height: 100vh;
                width: 280px;
                background-color: var(--bg-card);
                box-shadow: -10px 0 30px rgba(0,0,0,0.1);
                flex-direction: column;
                align-items: flex-start !important;
                padding: 100px 24px 30px 24px;
                gap: 8px !important;
                transition: right 0.4s cubic-bezier(0.1, 0.9, 0.2, 1);
                z-index: 1001;
                border-left: 1px solid var(--border-color);
                overflow-y: auto;
                margin-right: 0; 
            }

            .nav-links.active { right: 0; }
            .nav-link-item, .dropbtn { width: 100%; font-size: 14px; padding: 12px 16px; text-transform: uppercase; border-radius: 10px; justify-content: space-between; }
            .nav-link-item::after, .dropbtn::after { display: none; }
            
            /* Accordion Mode Dropdown Mobile */
            .dropdown-content { 
                position: relative; 
                width: 100%; 
                box-shadow: none; 
                background-color: var(--bg-light); 
                right: auto; top: auto; border: none; border-radius: 10px;
                max-height: 0; opacity: 0; pointer-events: none; transform: translateY(0) scale(1);
                transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1); margin-top: 0;
            }
            
            .dropdown.open-active .dropdown-content { 
                display: block; 
                max-height: 400px; 
                opacity: 1; 
                pointer-events: auto;
                margin-top: 5px;
                border: 1px solid var(--border-color);
            }

            .dropdown.open-active .dropbtn { background: rgba(0, 104, 55, 0.08); color: var(--primary-green); }

            /* Indikator Panah Berputar di HP */
            .dropdown .dropbtn i { transition: transform 0.3s ease; }
            .dropdown.open-active .dropbtn i { transform: rotate(180deg); }

            /* Animasi Hamburger To (X) */
            .hamburger-menu.active .bar:nth-child(1) { transform: translateY(7.5px) rotate(45deg); background-color: #ff4d4d; }
            .hamburger-menu.active .bar:nth-child(2) { opacity: 0; }
            .hamburger-menu.active .bar:nth-child(3) { transform: translateY(-7.5px) rotate(-45deg); background-color: #ff4d4d; }
            
            .footer-content { grid-template-columns: 1fr; gap: 30px; }
            .hero-stats { display: none; }
            .main-title { font-size: 34px; }
            .hero-actions { flex-direction: column; gap: 10px; }
            .search-container { max-width: 100%; }
        }

        @media (max-width: 576px) {
            .sholat-grid { grid-template-columns: repeat(2, 1fr); }
            .sholat-section-wrapper { padding: 20px; }
            .sholat-card .sholat-time { font-size: 18px; }
        }

/* ==================== WIDGET PTSP DI SIDEBAR ==================== */
    .sidebar-ptsp-cta {
        margin-top: 30px;
        background: linear-gradient(135deg, #006837 0%, #004d26 100%);
        border-radius: 16px;
        padding: 24px 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 104, 55, 0.2);
    }
    .sidebar-ptsp-cta::after {
        content: "\f108"; /* Ikon Desktop/Monitor */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        right: -15px;
        bottom: -20px;
        font-size: 100px;
        color: rgba(255, 255, 255, 0.05);
        pointer-events: none;
    }
    .sidebar-ptsp-cta h4 {
        position: relative;
        z-index: 2;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sidebar-ptsp-cta h4 i { color: #FEC013; font-size: 18px; }
    .sidebar-ptsp-cta p {
        position: relative;
        z-index: 2;
        font-size: 12.5px;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 16px;
    }
    .btn-sidebar-ptsp {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        width: 100%;
        background: #FEC013;
        color: #0f172a;
        padding: 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .btn-sidebar-ptsp:hover {
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }


    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <span><i class="fas fa-map-marker-alt"></i> Kab. Takalar, Sulawesi Selatan</span>
        </div>
        <div class="social-icons">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-twitter"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-youtube"></i>
        </div>
    </div>

    <header>
        <div class="logo-container">
            <img src="image/kemenag.png" alt="Logo Kemenag">
            <div class="logo-text">
                <h1>Kemenag Takalar</h1>
                <p>Provinsi Sulawesi Selatan</p>
            </div>
        </div>

        <nav class="nav-links" id="navLinks">
            <a href="index.php" class="nav-link-item">Beranda</a>
            
            <div class="dropdown">
                <button class="dropbtn">Profil <i class="fas fa-chevron-down"></i></button>
                <div class="dropdown-content">
                    <a href="sejarah.php">Sejarah</a>
                    <a href="visi_misi.php">Visi & Misi</a>
                    <a href="struktur.php">Struktur Organisasi</a>
                    <a href="tugas_fungsi.php">Tugas & Fungsi</a>
                    <a href="pejabat-kua.php">Daftar Pejabat</a>

                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn">Layanan <i class="fas fa-chevron-down"></i></button>
                <div class="dropdown-content">
                    <a href="direktori-kua.php">Kantor Urusan Agama (KUA)</a>
                    <a href="layanan-kepegawaian.php">Kepegawaian</a>
                    <a href="layanan-bimas-islam.php">Bimas Islam</a>
                    <a href="layanan-madrasah.php">Pendidikan Madrasah</a>
                    <a href="layanan-zakat-wakaf.php">Zakat dan Wakaf</a>
                    <a href="hotline.php">Hotline Pengaduan</a>
                </div>
            </div>


            <div class="dropdown">
                <button class="dropbtn">Informasi <i class="fas fa-chevron-down"></i></button>
                <div class="dropdown-content">
                    <a href="#">Pengumuman</a>
                    <a href="#">Berita</a>
                    <a href="#">Standar Pelayanan</a>
                    <a href="#">Hasil Survey</a>
 
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn">Laporan <i class="fas fa-chevron-down"></i></button>
                <div class="dropdown-content">
                    <a href="#">Data Laporan Kinerja</a>
                    <a href="#">Data Perjanjian kinerja </a>
                    <a href="#">Data Renstra </a>
                    <a href="#">Laporan Keuangan</a>
                    <a href="#">Data Survey Kepuasan Masyarakat</a>
 
                </div>
            </div>


            <div class="dropdown">
                <button class="dropbtn">Reformasi Birokrasi <i class="fas fa-chevron-down"></i></button>
                <div class="dropdown-content">
                    <a href="zona-integritas.php">Zona Integritas dan Transparansi</a>
                    <a href="maklumat_pelayanan.php">Maklumat Pelayanan</a>
                    <a href="kompensasi_pelayanan.php">Kompensasi Pelayanan</a>
                    <a href="#">Standar Pelayanan Publik</a>
                    <a href="https://www.kemenagtakalar.id/informasi-publik-e-office-kemenag-takalar">Informasi Publik</a>
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn">FAQ</button>
              
            </div>

        </nav>

        <div class="header-buttons">
            <button class="theme-toggle" id="themeToggleBtn" title="Ubah Tema Tampilan">
                <i class="fas fa-moon"></i>
            </button>
            <div class="hamburger-menu" id="hamburgerBtn">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </header>

    
    

    

            
            
        

    

    

    <script>
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navLinks = document.getElementById('navLinks');

        hamburgerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            hamburgerBtn.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (navLinks.classList.contains('active') && !navLinks.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                hamburgerBtn.classList.remove('active');
                navLinks.classList.remove('active');
                
                const dropdowns = document.querySelectorAll('.dropdown');
                dropdowns.forEach(d => d.classList.remove('open-active'));
            }
        });

        const mobileDropdowns = document.querySelectorAll('.dropdown');
        mobileDropdowns.forEach(drop => {
            const btn = drop.querySelector('.dropbtn');
            btn.addEventListener('click', (e) => {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    mobileDropdowns.forEach(other => {
                        if (other !== drop) other.classList.remove('open-active');
                    });
                    
                    drop.classList.toggle('open-active');
                }
            });
        });

        function toggleCS() {
            const csWindow = document.getElementById('csWindow');
            csWindow.style.display = (csWindow.style.display === 'block') ? 'none' : 'block';
        }

        const themeToggleBtn = document.getElementById('themeToggleBtn');
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                themeToggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                themeToggleBtn.innerHTML = '<i class="fas fa-sun"></i>';
            }
        });

        function animateCounter(elementId, targetValue, duration) {
            const obj = document.getElementById(elementId);
            if(!obj) return;
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const currentValue = Math.floor(progress * targetValue);
                obj.innerText = currentValue.toLocaleString('id-ID');
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // ==================== ENGINE DETEKSI JADWAL SHOLAT OTOMATIS (ANTI-BLOKIR & AKURAT) ====================
        function initJadwalSholatCerdas() {
            const dateObj = new Date();
            const opsiMasehi = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('txtMasehi').innerText = dateObj.toLocaleDateString('id-ID', opsiMasehi);

            if (navigator.geolocation) {
                // Memberikan batas respon satelit/GPS selama 4 detik, jika lambat langsung lempar ke fallback
                navigator.geolocation.getCurrentPosition(getJadwalByKoordinat, useFallbackTakalar, { timeout: 4000 });
            } else {
                useFallbackTakalar();
            }
        }

        async function getJadwalByKoordinat(position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            
            const dateObj = new Date();
            const tahun = dateObj.getFullYear();
            const bulan = String(dateObj.getMonth() + 1).padStart(2, '0');
            const tanggal = String(dateObj.getDate()).padStart(2, '0');

            try {
                // Tahap 1: Cari ID Kota terdekat dari koordinat satelit user
                const searchRes = await fetch(`https://api.myquran.com/v2/sholat/kota/lokasi/${lat}/${lon}`);
                const searchData = await searchRes.json();

                if(searchData.status && searchData.data) {
                    const idKota = searchData.data.id;
                    const namaKota = searchData.data.lokasi;

                    // Tahap 2: Ambil jadwal berdasarkan ID kota penemuan
                    const jadwalRes = await fetch(`https://api.myquran.com/v2/sholat/jadwal/${idKota}/${tahun}/${bulan}/${tanggal}`);
                    const result = await jadwalRes.json();

                    if(result.status && result.data) {
                        const jadwal = result.data.jadwal;
                        renderJadwalKeLayar(jadwal, namaKota);
                        return;
                    }
                }
                useFallbackTakalar();
            } catch (error) {
                useFallbackTakalar();
            }
        }

        async function useFallbackTakalar() {
            const dateObj = new Date();
            const tahun = dateObj.getFullYear();
            const bulan = String(dateObj.getMonth() + 1).padStart(2, '0');
            const tanggal = String(dateObj.getDate()).padStart(2, '0');

            try {
                // ID Kabupaten Takalar default: 2313
                const response = await fetch(`https://api.myquran.com/v2/sholat/jadwal/2313/${tahun}/${bulan}/${tanggal}`);
                const result = await response.json();

                if(result.status && result.data) {
                    const jadwal = result.data.jadwal;
                    renderJadwalKeLayar(jadwal, "KAB. TAKALAR");
                } else {
                    setJadwalOfflineFallback();
                }
            } catch (error) {
                setJadwalOfflineFallback();
            }
        }

        function renderJadwalKeLayar(jadwal, namaTempat) {
            document.getElementById('time-subuh').innerText = jadwal.subuh || "--:--";
            document.getElementById('time-dzuhur').innerText = jadwal.dzuhur || "--:--";
            document.getElementById('time-ashar').innerText = jadwal.ashar || "--:--";
            document.getElementById('time-maghrib').innerText = jadwal.maghrib || "--:--";
            document.getElementById('time-isya').innerText = jadwal.isya || "--:--";
            document.getElementById('time-imsak').innerText = jadwal.imsak || "--:--";
            document.getElementById('txtHijriah').innerText = jadwal.tanggal || "-";
            document.getElementById('txtNamaLokasi').innerHTML = `<i class="fas fa-map-marker-alt"></i> Wilayah ${namaTempat} & Sekitarnya`;
            
            highlightCurrentSholat(jadwal);
        }

        function highlightCurrentSholat(jadwal) {
            const sekarang = new Date();
            const jamMenitSekarang = `${String(sekarang.getHours()).padStart(2, '0')}:${String(sekarang.getMinutes()).padStart(2, '0')}`;
            
            document.querySelectorAll('.sholat-card').forEach(c => c.classList.remove('active'));

            if (jamMenitSekarang >= jadwal.imsak && jamMenitSekarang < jadwal.subuh) {
                document.getElementById('card-imsak').classList.add('active');
            } else if (jamMenitSekarang >= jadwal.subuh && jamMenitSekarang < jadwal.dzuhur) {
                document.getElementById('card-subuh').classList.add('active');
            } else if (jamMenitSekarang >= jadwal.dzuhur && jamMenitSekarang < jadwal.ashar) {
                document.getElementById('card-dzuhur').classList.add('active');
            } else if (jamMenitSekarang >= jadwal.ashar && jamMenitSekarang < jadwal.maghrib) {
                document.getElementById('card-ashar').classList.add('active');
            } else if (jamMenitSekarang >= jadwal.maghrib && jamMenitSekarang < jadwal.isya) {
                document.getElementById('card-maghrib').classList.add('active');
            } else {
                document.getElementById('card-isya').classList.add('active');
            }
        }

        function setJadwalOfflineFallback() {
            document.getElementById('time-subuh').innerText = "04:45";
            document.getElementById('time-dzuhur').innerText = "12:05";
            document.getElementById('time-ashar').innerText = "15:25";
            document.getElementById('time-maghrib').innerText = "18:02";
            document.getElementById('time-isya').innerText = "19:15";
            document.getElementById('time-imsak').innerText = "04:35";
            document.getElementById('txtHijriah').innerText = "Mode Offline";
            document.getElementById('txtNamaLokasi').innerHTML = `<i class="fas fa-map-marker-alt"></i> Wilayah Kab. Takalar`;
        }

        // MANAGEMENT BERITA UTAMA
        let globalDaftarBerita = [];
        function renderMainNews() {
            const newsContainer = document.getElementById('main-news-container');
            if(!newsContainer) return;

            if(!localStorage.getItem('kemenag_berita')) {
                const dummy = [
                    {id: 1, judul: "Kemenag Takalar Gelar Bimbingan Manasik Haji Tingkat Kabupaten", isi: "Kantor Kementerian Agama Kabupaten Takalar menyelenggarakan kegiatan bimbingan manasik haji secara intensif bagi seluruh jemaah calon haji reguler tahun 2026 tingkat kabupaten bertempat di Masjid Agung Takalar. Kegiatan ini diharapkan mampu membekali para jemaah terkait rukun, wajib, hingga tata cara pelaksanaan haji yang sesuai dengan syariat islam agar menjadi haji yang mabrur.", tanggal: new Date(), kategori: "Haji & Umrah"},
                    {id: 2, judul: "Penyuluhan Produk Halal Bagi Pelaku UMKM Mandiri di Butta Panrannuanku", isi: "Guna mempercepat capaian sertifikasi produk aman konsumsi, Satgas Halal Kemenag Takalar adakan penyuluhan intensif menyasar ratusan pelaku usaha mikro di area Alun-alun Kota. Kegiatan dipimpin langsung oleh penyelenggara syariah dalam rangka memberikan kemudahan bagi para pelaku usaha kecil untuk mendaftarkan sertifikasi halal secara gratis.", tanggal: new Date(), kategori: "Bimas Islam"}
                ];
                localStorage.setItem('kemenag_berita', JSON.stringify(dummy));
            }

            globalDaftarBerita = JSON.parse(localStorage.getItem('kemenag_berita')) || [];
            newsContainer.innerHTML = "";

            globalDaftarBerita.forEach(berita => {
                const card = document.createElement('div');
                card.className = 'news-card';
                const fotoBerita = berita.gambar || 'https://kemenag.go.id/storage/archives/1684310574.jpg';
                
                card.innerHTML = `
                    <div class="news-card-image">
                        <img src="${fotoBerita}" alt="Foto Berita">
                    </div>
                    <div class="news-card-body">
                        <div class="news-meta">
                            <span class="meta-date"><i class="far fa-calendar-alt"></i> ${formatTanggalIndo(berita.tanggal)}</span>
                            <span class="meta-category"><i class="fas fa-tags"></i> ${berita.kategori}</span>
                        </div>
                        <h3>${berita.judul}</h3>
                        <p>${berita.isi.substring(0, 120)}...</p>
                        <a href="#" class="btn-read-more" onclick="openNewsModal(${berita.id}); event.preventDefault();">baca selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                `;
                newsContainer.appendChild(card);
            });
        }

        function openNewsModal(id) {
            const berita = globalDaftarBerita.find(item => item.id === id);
            if (berita) {
                const fotoBerita = berita.gambar || 'https://kemenag.go.id/storage/archives/1684310574.jpg';
                document.getElementById('modal-news-img').src = fotoBerita;
                document.getElementById('modal-news-title').innerText = berita.judul;
                document.getElementById('modal-news-date').innerHTML = `<i class="far fa-calendar-alt"></i> ${formatTanggalIndo(berita.tanggal)}`;
                document.getElementById('modal-news-category').innerHTML = `<i class="fas fa-tags"></i> ${berita.kategori}`;
                document.getElementById('modal-news-content').innerText = berita.isi;
                document.getElementById('newsDetailModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeNewsModal() {
            document.getElementById('newsDetailModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('newsDetailModal');
            if (event.target == modal) { closeNewsModal(); }
        }

        function formatTanggalIndo(stringTanggal) {
            const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(stringTanggal).toLocaleDateString('id-ID', opsi);
        }

        document.addEventListener("DOMContentLoaded", () => {
            animateCounter("count-today", 1245, 1500);
            animateCounter("count-month", 45670, 2000);
            animateCounter("count-total", 2341890, 2500);
            initJadwalSholatCerdas(); // Menjalankan engine pencari lokasi jadwal otomatis
            renderMainNews();
        });
    </script>
</body>
</html>