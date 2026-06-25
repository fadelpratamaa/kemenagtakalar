<?php include 'header.php'; ?>

<style>
    /* Styling Khusus Halaman Maklumat Pelayanan */
    .maklumat-container { max-width: 900px; margin: 60px auto; padding: 0 20px; }
    
    .maklumat-header { text-align: center; margin-bottom: 50px; }
    .maklumat-header h2 { color: var(--primary-green); font-size: 32px; text-transform: uppercase; margin-bottom: 15px; }
    
    .maklumat-card {
        background: var(--bg-card);
        padding: 50px;
        border-radius: 30px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.08);
        border: 1px solid var(--border-color);
        position: relative;
    }
    
    .maklumat-card h3 { color: var(--primary-green); margin-bottom: 25px; border-bottom: 3px solid var(--secondary-yellow); display: inline-block; }
    
    .maklumat-list { list-style: none; margin-top: 20px; }
    .maklumat-list li { 
        padding: 15px 0; border-bottom: 1px solid var(--border-color); 
        display: flex; gap: 20px; align-items: center; 
    }
    .maklumat-list i { color: var(--secondary-yellow); font-size: 20px; }
    
    .komitmen-box {
        background: rgba(0, 104, 55, 0.05);
        padding: 30px;
        border-radius: 20px;
        margin-top: 40px;
        text-align: center;
        border: 1px dashed var(--primary-green);
    }
</style>

<main class="maklumat-container">
    <div class="maklumat-header">
        <h2>Maklumat Pelayanan</h2>
        <p>Kantor Kementerian Agama Kabupaten Takalar</p>
    </div>

    <div class="maklumat-card">
        <h3>Komitmen Kami</h3>
        <p>Dengan ini kami menyatakan sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan:</p>
        
        <ul class="maklumat-list">
            <li><i class="fas fa-check-circle"></i> Memberikan pelayanan secara cepat, tepat, dan ramah sesuai prosedur.</li>
            <li><i class="fas fa-check-circle"></i> Menjamin kerahasiaan data pengguna layanan.</li>
            <li><i class="fas fa-check-circle"></i> Tidak memungut biaya selain yang diatur dalam regulasi (Bebas Pungli).</li>
            <li><i class="fas fa-check-circle"></i> Menyediakan sarana dan prasarana yang inklusif bagi seluruh masyarakat.</li>
            <li><i class="fas fa-check-circle"></i> Memberikan kompensasi jika layanan tidak sesuai standar.</li>
        </ul>

        <div class="komitmen-box">
            <p><em>"Apabila pelayanan tidak sesuai dengan janji layanan, kami bersedia menerima sanksi sesuai ketentuan peraturan perundang-undangan yang berlaku."</em></p>
            <h4 style="margin-top: 20px; color: var(--primary-green);">Kepala Kantor Kemenag Takalar</h4>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>