<?php include 'header.php'; ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas & Fungsi - Kemenag Takalar</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary: #006837; --accent: #FEC013; --bg: #f8f9fa; }

        .tusi-wrapper { max-width: 1200px; margin: 80px auto; padding: 0 20px; }

        /* HEADER EFEK */
        .header-tusi { text-align: center; margin-bottom: 70px; }
        .header-tusi h2 { font-size: 40px; font-weight: 900; color: var(--primary); text-transform: uppercase; margin-bottom: 10px; }
        .header-tusi .subtitle { color: #666; font-size: 16px; letter-spacing: 1px; }

        /* GRID KARTU MODERN */
        .tusi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }

        .card-tusi {
            background: #fff;
            padding: 40px;
            border-radius: 30px;
            border-bottom: 8px solid var(--accent);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }
        .card-tusi:hover { transform: translateY(-15px); box-shadow: 0 30px 60px rgba(0,0,0,0.12); }
        
        .icon-box { 
            width: 70px; height: 70px; background: rgba(0,104,55,0.1); 
            color: var(--primary); display: flex; align-items: center; justify-content: center;
            border-radius: 20px; font-size: 28px; margin-bottom: 25px;
        }

        .card-tusi h3 { font-size: 20px; margin-bottom: 20px; color: var(--primary); }
        .card-tusi ul { list-style: none; }
        .card-tusi li { 
            margin-bottom: 15px; padding-left: 30px; position: relative; font-size: 14px; line-height: 1.6; color: #444; 
        }
        .card-tusi li::before { 
            content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900; 
            position: absolute; left: 0; color: var(--accent); font-size: 12px; top: 2px;
        }
    </style>
</head>
<body>

    <main class="tusi-wrapper">
        <div class="header-tusi">
            <h2>Tugas & Fungsi</h2>
            <div class="subtitle">LANDASAN OPERASIONAL KANTOR KEMENAG KABUPATEN TAKALAR</div>
        </div>

        <div class="tusi-grid">
            <!-- TUGAS POKOK -->
            <div class="card-tusi">
                <div class="icon-box"><i class="fas fa-bullseye"></i></div>
                <h3>Tugas Pokok</h3>
                <ul>
                    <li>Melaksanakan tugas dan fungsi Kementerian Agama dalam wilayah Kabupaten Takalar.</li>
                    <li>Memberikan pelayanan, bimbingan, serta pembinaan di bidang keagamaan bagi masyarakat luas.</li>
                    <li>Menyelenggarakan pendidikan agama dan keagamaan yang berkualitas.</li>
                    <li>Mengelola administrasi dan pelayanan bidang urusan agama Islam, haji, serta zakat-wakaf.</li>
                </ul>
            </div>

            <!-- FUNGSI -->
            <div class="card-tusi">
                <div class="icon-box"><i class="fas fa-cogs"></i></div>
                <h3>Fungsi Strategis</h3>
                <ul>
                    <li><strong>Policy Implementation:</strong> Merumuskan dan melaksanakan kebijakan teknis pelayanan keagamaan.</li>
                    <li><strong>Institutional Coaching:</strong> Melakukan pembinaan lembaga pendidikan keagamaan (Madrasah/Ponpes).</li>
                    <li><strong>Public Service Excellence:</strong> Menyelenggarakan pelayanan publik yang transparan (PTSP).</li>
                    <li><strong>Religious Harmony:</strong> Koordinasi antarumat beragama untuk menjaga kerukunan di wilayah Takalar.</li>
                </ul>
            </div>
        </div>
    </main>

</body>
</html>

<?php include 'footer.php'; ?>