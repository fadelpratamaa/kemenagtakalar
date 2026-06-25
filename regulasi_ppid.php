<?php include 'header.php'; ?>

<style>
    /* Styling Halaman Regulasi PPID */
    .regulasi-container { max-width: 1000px; margin: 60px auto; padding: 0 20px; }
    
    .reg-header { text-align: center; margin-bottom: 50px; }
    .reg-header h2 { color: var(--primary-green); font-size: 32px; text-transform: uppercase; margin-bottom: 10px; }
    .reg-header p { color: var(--text-muted); }

    .reg-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }

    .reg-card {
        background: var(--bg-card);
        padding: 30px;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        transition: 0.4s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .reg-card:hover { transform: translateY(-5px); border-color: var(--primary-green); }

    .reg-icon { font-size: 30px; color: var(--secondary-yellow); margin-bottom: 20px; }
    .reg-card h4 { font-size: 16px; margin-bottom: 15px; color: var(--text-main); }
    .reg-card p { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }
    
    .btn-download {
        display: inline-block;
        padding: 10px 20px;
        background: var(--primary-green);
        color: white;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        transition: 0.3s;
    }
    .btn-download:hover { background: var(--dark-green); }
</style>

<main class="regulasi-container">
    <div class="reg-header">
        <h2>Regulasi PPID</h2>
        <p>Dasar hukum dan aturan keterbukaan informasi publik</p>
    </div>

    <div class="reg-grid">
        <div class="reg-card">
            <div class="reg-icon"><i class="fas fa-file-pdf"></i></div>
            <h4>UU No. 14 Tahun 2008</h4>
            <p>Undang-Undang tentang Keterbukaan Informasi Publik sebagai landasan utama pelayanan informasi.</p>
            <a href="#" class="btn-download"><i class="fas fa-download"></i> Unduh Dokumen</a>
        </div>

        <div class="reg-card">
            <div class="reg-icon"><i class="fas fa-file-pdf"></i></div>
            <h4>PP No. 61 Tahun 2010</h4>
            <p>Peraturan Pemerintah tentang Pelaksanaan UU Keterbukaan Informasi Publik.</p>
            <a href="#" class="btn-download"><i class="fas fa-download"></i> Unduh Dokumen</a>
        </div>

        <div class="reg-card">
            <div class="reg-icon"><i class="fas fa-file-pdf"></i></div>
            <h4>Peraturan Menteri Agama</h4>
            <p>Regulasi teknis mengenai pengelolaan informasi publik di lingkungan Kementerian Agama.</p>
            <a href="#" class="btn-download"><i class="fas fa-download"></i> Unduh Dokumen</a>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>