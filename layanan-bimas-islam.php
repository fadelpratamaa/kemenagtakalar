<?php include 'header.php'; ?>

<style>
    /* ==================== HALAMAN LAYANAN BIMAS ISLAM ==================== */
    body { background-color: #f8fafc; }

    /* Header Halaman */
    .page-header-bimas {
        background: linear-gradient(135deg, #004d26 0%, #0f172a 100%);
        padding: 80px 20px 60px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .page-header-bimas::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://images.unsplash.com/photo-1564769662533-4f00a87b4056?auto=format&fit=crop&q=80&w=1200');
        background-size: cover;
        background-position: center;
        opacity: 0.15;
        z-index: 1;
    }
    .page-header-content { position: relative; z-index: 2; max-width: 800px; margin: 0 auto; }
    .page-header-content span {
        background: rgba(254, 192, 19, 0.2);
        color: #FEC013;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        display: inline-block;
        margin-bottom: 15px;
        text-transform: uppercase;
    }
    .page-header-content h1 { font-size: 32px; font-weight: 800; margin-bottom: 12px; }
    .page-header-content p { font-size: 15px; color: rgba(241, 245, 249, 0.85); line-height: 1.6; }

    /* Layout Utama Menu Vertikal */
    .bimas-main-container {
        max-width: 1240px;
        margin: -30px auto 80px auto;
        padding: 0 20px;
        position: relative;
        z-index: 10;
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 30px;
        align-items: start;
    }

    /* Sidebar Menu Tabs */
    .bimas-sidebar {
        background: #ffffff;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        position: sticky;
        top: 100px;
    }
    .sidebar-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
        text-transform: uppercase;
    }
    .tab-menu-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .tab-btn {
        background: transparent;
        border: none;
        width: 100%;
        text-align: left;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .tab-btn i { width: 20px; text-align: center; font-size: 16px; color: #94a3b8; transition: 0.3s; }
    .tab-btn:hover { background: #f8fafc; color: #006837; }
    .tab-btn.active {
        background: rgba(0, 104, 55, 0.08);
        color: #006837;
        box-shadow: inset 4px 0 0 #006837;
    }
    .tab-btn.active i { color: #006837; }

    /* WIDGET PTSP DI SIDEBAR */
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
        content: "\f108";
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

    /* Area Konten Persyaratan */
    .bimas-content-area {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        min-height: 500px;
    }
    .tab-content { display: none; animation: fadeIn 0.4s ease-out; }
    .tab-content.active { display: block; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .content-header { margin-bottom: 25px; padding-bottom: 20px; border-bottom: 2px dashed #e2e8f0; }
    .content-header h2 { font-size: 24px; font-weight: 800; color: #006837; margin-bottom: 8px; display: flex; align-items: center; gap: 10px; }
    .content-header p { font-size: 14px; color: #64748b; line-height: 1.6; }

    /* Daftar Persyaratan */
    .req-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
    }
    .req-box-title { font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
    .req-box-title i { color: #FEC013; }
    
    .req-list-items { list-style: none; padding: 0; margin: 0; }
    .req-list-items li {
        position: relative;
        padding-left: 28px;
        margin-bottom: 12px;
        font-size: 14px;
        color: #334155;
        line-height: 1.6;
    }
    .req-list-items li::before {
        content: "\f058";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #006837;
        font-size: 16px;
    }

    @media (max-width: 992px) {
        .bimas-main-container { grid-template-columns: 1fr; }
        .bimas-sidebar { position: static; }
        .bimas-content-area { padding: 25px; }
    }
</style>

<!-- Header Halaman -->
<section class="page-header-bimas">
    <div class="page-header-content">
        <span>Seksi Bimas Islam</span>
        <h1>Layanan Bimbingan Masyarakat Islam</h1>
        <p>Pusat informasi persyaratan administrasi layanan keagamaan, kemasjidan, arah kiblat, dan pembinaan umat di wilayah Kementerian Agama Kabupaten Takalar.</p>
    </div>
</section>

<!-- Konten Utama -->
<section class="bimas-main-container">
    
    <!-- Sidebar Menu Kiri -->
    <aside class="bimas-sidebar">
        <div class="sidebar-title">Kategori Layanan</div>
        <div class="tab-menu-list">
            <button class="tab-btn active" onclick="bukaTabBimas(event, 'arah-kiblat')"><i class="fas fa-compass"></i> Pengukuran Arah Kiblat</button>
            <button class="tab-btn" onclick="bukaTabBimas(event, 'statistik-masjid')"><i class="fas fa-mosque"></i> Piagam Statistik Masjid</button>
            <button class="tab-btn" onclick="bukaTabBimas(event, 'majelis-taklim')"><i class="fas fa-users"></i> Pendaftaran Majelis Taklim</button>
            <button class="tab-btn" onclick="bukaTabBimas(event, 'bantuan-masjid')"><i class="fas fa-hands-helping"></i> Rekomendasi Bantuan</button>
            <button class="tab-btn" onclick="bukaTabBimas(event, 'konsultasi-keluarga')"><i class="fas fa-home"></i> Konsultasi Keluarga (BP4)</button>
        </div>

        <!-- WIDGET AKSES PTSP ONLINE -->
        <div class="sidebar-ptsp-cta">
            <h4><i class="fas fa-bolt"></i> Ajukan Online!</h4>
            <p>Ajukan permohonan layanan Bimas Islam Anda secara cepat dan transparan melalui PTSP Online.</p>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="btn-sidebar-ptsp">
                Buka PTSP Online <i class="fas fa-external-link-alt"></i>
            </a>
        </div>
    </aside>

    <!-- Area Konten Kanan -->
    <main class="bimas-content-area">
        
        <!-- Tab 1: Arah Kiblat -->
        <div id="arah-kiblat" class="tab-content active">
            <div class="content-header">
                <h2><i class="fas fa-compass"></i> Pengukuran & Kalibrasi Arah Kiblat</h2>
                <p>Layanan pengukuran arah kiblat untuk pembangunan masjid, musholla, pemakaman umum, atau instansi yang membutuhkan kalibrasi arah kiblat akurat.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Syarat & Ketentuan Pemohon</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan resmi dari Pengurus Masjid/Musholla atau Kepala Desa/Lurah setempat.</li>
                    <li>Fotokopi KTP Pemohon / Ketua Pengurus.</li>
                    <li>Surat Keterangan Status Tanah (Sertifikat Wakaf, Sertifikat Hak Milik, atau Surat Keterangan Hibah).</li>
                    <li>Menyiapkan saksi minimal 2 (dua) orang dari tokoh agama/masyarakat setempat saat pelaksanaan pengukuran.</li>
                    <li>Pengajuan dilakukan minimal 7 (tujuh) hari kerja sebelum jadwal pengukuran yang diinginkan.</li>
                </ul>
            </div>
        </div>

        <!-- Tab 2: Piagam Statistik Masjid (SIMAS) -->
        <div id="statistik-masjid" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-mosque"></i> Penerbitan Piagam Nomor Statistik Masjid (SIMAS)</h2>
                <p>Pendaftaran masjid/musholla ke dalam Sistem Informasi Masjid (SIMAS) Kementerian Agama guna mendapatkan Nomor Identitas Masjid Nasional.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Berkas Persyaratan Administrasi</div>
                <ul class="req-list-items">
                    <li>Surat Pengantar dari Kepala KUA Kecamatan setempat.</li>
                    <li>Surat Permohonan dari Takmir/Pengurus Masjid atau Musholla.</li>
                    <li>Profil dan Sejarah Singkat berdirinya Masjid/Musholla.</li>
                    <li>Fotokopi Surat Keputusan (SK) Susunan Pengurus/Takmir Masjid.</li>
                    <li>Fotokopi Bukti Kepemilikan Tanah (Sertifikat Wakaf/AIW/Surat Hibah).</li>
                    <li>Foto bangunan fisik (Tampak Depan, Dalam/Mihrab, Tempat Wudhu, dan Papan Nama).</li>
                    <li>Fotokopi KTP Ketua Takmir/Pengurus.</li>
                </ul>
            </div>
        </div>

        <!-- Tab 3: Pendaftaran Majelis Taklim -->
        <div id="majelis-taklim" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-users"></i> Pendaftaran & Izin Operasional Majelis Taklim</h2>
                <p>Legalisasi majelis taklim untuk mendapatkan Surat Keterangan Terdaftar (SKT) di lingkungan Kementerian Agama.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Berkas Persyaratan Pendaftaran</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Pendaftaran Majelis Taklim.</li>
                    <li>Surat Keterangan Domisili dari Kelurahan / Desa setempat.</li>
                    <li>Susunan Pengurus Majelis Taklim (Ketua, Sekretaris, Bendahara, dan Bidang).</li>
                    <li>Daftar Nama Jamaah (Minimal 15 orang) dibuktikan dengan melampirkan fotokopi KTP.</li>
                    <li>Fotokopi KTP Ketua Pengurus dan Ustadz/Penceramah pembina.</li>
                    <li>Jadwal Kegiatan dan Rencana Materi Pembelajaran/Kajian.</li>
                </ul>
            </div>
        </div>

        <!-- Tab 4: Rekomendasi Bantuan -->
        <div id="bantuan-masjid" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-hands-helping"></i> Rekomendasi Bantuan Rumah Ibadah</h2>
                <p>Penerbitan surat rekomendasi untuk proposal permohonan bantuan dana pembangunan atau renovasi rumah ibadah/lembaga keagamaan.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Proposal Pengajuan</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Bantuan yang ditujukan kepada Kepala Kantor Kemenag / instansi tujuan.</li>
                    <li>Proposal Lengkap yang dijilid rapi (Meliputi: Latar Belakang, Maksud & Tujuan, Susunan Panitia).</li>
                    <li>Rencana Anggaran Biaya (RAB) yang ditandatangani Ketua Panitia dan Kepala Desa/Lurah.</li>
                    <li>Fotokopi Piagam Nomor Statistik Masjid (SIMAS).</li>
                    <li>Fotokopi Sertifikat Tanah/AIW/Surat Keterangan tidak dalam sengketa dari Kepala Desa.</li>
                    <li>Fotokopi Buku Rekening Bank atas nama Masjid/Musholla (Bukan rekening pribadi).</li>
                    <li>Surat Rekomendasi dari KUA Kecamatan setempat.</li>
                    <li>Foto kondisi fisik bangunan saat ini (0%).</li>
                </ul>
            </div>
        </div>

        <!-- Tab 5: Konsultasi Keluarga (BP4) -->
        <div id="konsultasi-keluarga" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-home"></i> Layanan Konsultasi Keluarga Sakinah (BP4)</h2>
                <p>Layanan pendampingan, bimbingan, dan mediasi bagi pasangan suami istri yang menghadapi permasalahan rumah tangga melalui BP4 (Badan Penasihatan Pembinaan dan Pelestarian Perkawinan).</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Konsultasi / Mediasi</div>
                <ul class="req-list-items">
                    <li>Hadir langsung ke Kantor Urusan Agama (KUA) setempat atau Ruang Konsultasi Kemenag Takalar.</li>
                    <li>Membawa fotokopi KTP (Suami dan Istri).</li>
                    <li>Membawa Buku Nikah (Asli atau Fotokopi).</li>
                    <li>Mengisi Formulir Permohonan Konsultasi BP4 yang disediakan oleh petugas.</li>
                    <li>Dianjurkan membawa Surat Pengantar dari RT/RW atau Kepala Desa (Opsional/Tergantung kasus).</li>
                </ul>
            </div>
        </div>

    </main>

</section>

<script>
    // Fungsi Tab Switching untuk Layanan Bimas
    function bukaTabBimas(event, namaTab) {
        // Sembunyikan semua konten
        const kontenTabs = document.querySelectorAll(".tab-content");
        kontenTabs.forEach(tab => {
            tab.classList.remove("active");
        });

        // Hapus status aktif dari semua tombol
        const tombolTabs = document.querySelectorAll(".tab-btn");
        tombolTabs.forEach(tombol => {
            tombol.classList.remove("active");
        });

        // Tampilkan konten yang dipilih dan tandai tombol
        document.getElementById(namaTab).classList.add("active");
        event.currentTarget.classList.add("active");
    }
</script>

<?php include 'footer.php'; ?>