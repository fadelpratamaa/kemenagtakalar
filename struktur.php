<?php include 'header.php'; ?>

<style>
    /* Styling khusus untuk halaman Struktur Organisasi */
    .org-main-container { max-width: 1000px; margin: 60px auto; padding: 0 20px; font-family: 'Montserrat', sans-serif; }
    
    .pimpinan-utama {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        border-top: 6px solid var(--primary-green);
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        margin-bottom: 60px;
    }

    .unit-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
    }

    .unit-card {
        background: var(--bg-card);
        padding: 30px;
        border-radius: 20px;
        border-left: 6px solid var(--secondary-yellow);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: 0.4s;
    }

    .unit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 104, 55, 0.1);
    }

    .unit-card h4 { 
        color: var(--primary-green); 
        margin-bottom: 20px; 
        font-size: 16px; 
        text-transform: uppercase; 
        display: flex; 
        align-items: center; 
        gap: 10px;
    }

    .unit-card li { 
        list-style: none; 
        font-size: 14px; 
        color: var(--text-muted); 
        margin-bottom: 10px; 
        padding-left: 20px;
        position: relative;
    }
    
    .unit-card li::before { content: '◆'; color: var(--secondary-yellow); position: absolute; left: 0; }
</style>

<main class="org-main-container">
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="color: var(--primary-green); font-size: 32px; text-transform: uppercase;">Struktur Organisasi</h2>
        <p style="color: var(--text-muted);">Pimpinan dan Unit Kerja Kantor Kementerian Agama Kabupaten Takalar</p>
    </div>

    <!-- Pimpinan -->
    <div class="pimpinan-utama">
        <h3 style="color: var(--primary-green); margin-bottom: 10px;">Kepala Kantor</h3>
        <p style="font-weight: 800; font-size: 20px; color: var(--text-main);">[Nama Pejabat, S.Ag., M.Ag.]</p>
    </div>

    <!-- Grid Unit Kerja -->
    <div class="unit-grid">
        <div class="unit-card">
            <h4><i class="fas fa-briefcase"></i> Subag Tata Usaha</h4>
            <ul>
                <li>Urusan Kepegawaian & Ortala</li>
                <li>Urusan Keuangan & BMN</li>
                <li>Humas, Data & Informasi</li>
            </ul>
        </div>
        <div class="unit-card">
            <h4><i class="fas fa-graduation-cap"></i> Pend. Madrasah</h4>
            <ul>
                <li>Kurikulum & Kesiswaan</li>
                <li>Sarana & Kelembagaan</li>
                <li>Pendidik & Tenaga Kependidikan</li>
            </ul>
        </div>
        <div class="unit-card">
            <h4><i class="fas fa-hands-praying"></i> Bimas Islam</h4>
            <ul>
                <li>Bimbingan Keluarga Sakinah</li>
                <li>Urusan Haji & Umrah</li>
                <li>Sertifikasi Halal & Produk Syariah</li>
            </ul>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>