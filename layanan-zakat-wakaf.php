<?php include 'header.php'; ?>

<style>
    /* ==================== HALAMAN LAYANAN ZAKAT & WAKAF ==================== */
    body { background-color: #f8fafc; }

    /* Header Halaman */
    .page-header-zakat {
        background: linear-gradient(135deg, #0f172a 0%, #004d26 100%);
        padding: 80px 20px 60px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .page-header-zakat::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://images.unsplash.com/photo-1608315570020-043519ec3522?auto=format&fit=crop&q=80&w=1200');
        background-size: cover;
        background-position: center;
        opacity: 0.2;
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
        border: 1px solid rgba(254, 192, 19, 0.3);
    }
    .page-header-content h1 { font-size: 32px; font-weight: 800; margin-bottom: 12px; }
    .page-header-content p { font-size: 15px; color: rgba(241, 245, 249, 0.9); line-height: 1.6; }

    /* Layout Utama Menu Vertikal */
    .zakat-main-container {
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
    .zakat-sidebar {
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
        font-size: 13.5px;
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
        content: "\f108"; /* Ikon Desktop */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        right: -15px;
        bottom: -20px;
        font-size: 100px;
        color: rgba(255, 255, 255, 0.08);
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
        box-shadow: 0 6px 15px rgba(254, 192, 19, 0.2);
    }

    /* Area Konten Persyaratan */
    .zakat-content-area {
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
        content: "\f058"; /* Check-circle */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #006837;
        font-size: 16px;
    }

    .info-note {
        margin-top: 20px;
        padding: 15px 20px;
        background: rgba(254, 192, 19, 0.1);
        border-left: 4px solid #FEC013;
        font-size: 13px;
        color: #b48600;
        border-radius: 0 8px 8px 0;
    }

    @media (max-width: 992px) {
        .zakat-main-container { grid-template-columns: 1fr; }
        .zakat-sidebar { position: static; }
        .zakat-content-area { padding: 25px; }
    }
</style>

<!-- Header Halaman -->
<section class="page-header-zakat">
    <div class="page-header-content">
        <span>Penyelenggara Zakat dan Wakaf</span>
        <h1>Layanan Zakat & Wakaf</h1>
        <p>Pusat informasi layanan pendaftaran tanah wakaf, pengesahan Nazhir, penerbitan Akta Ikrar Wakaf (AIW), serta perizinan Lembaga Amil Zakat (LAZ) di Kabupaten Takalar.</p>
    </div>
</section>

<!-- Konten Utama -->
<section class="zakat-main-container">
    
    <!-- Sidebar Menu Kiri -->
    <aside class="zakat-sidebar">
        <div class="sidebar-title">Daftar Layanan</div>
        <div class="tab-menu-list">
            <button class="tab-btn active" onclick="bukaTabZakat(event, 'akta-wakaf')"><i class="fas fa-file-signature"></i> Penerbitan Akta Ikrar Wakaf</button>
            <button class="tab-btn" onclick="bukaTabZakat(event, 'pengesahan-nazhir')"><i class="fas fa-users-cog"></i> Pengesahan Nazhir Wakaf</button>
            <button class="tab-btn" onclick="bukaTabZakat(event, 'sertifikasi-wakaf')"><i class="fas fa-scroll"></i> Pengantar Sertifikat Wakaf</button>
            <button class="tab-btn" onclick="bukaTabZakat(event, 'izin-laz')"><i class="fas fa-hand-holding-heart"></i> Rekomendasi Izin LAZ</button>
            <button class="tab-btn" onclick="bukaTabZakat(event, 'ruislag')"><i class="fas fa-exchange-alt"></i> Tukar Guling (Ruislag) Wakaf</button>
        </div>

        <!-- WIDGET AKSES PTSP ONLINE -->
        <div class="sidebar-ptsp-cta">
            <h4><i class="fas fa-laptop-house"></i> Layanan Cepat PTSP</h4>
            <p>Urus pengesahan Nazhir, AIW, dan permohonan rekomendasi LAZ secara online melalui Pelayanan Terpadu Satu Pintu.</p>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="btn-sidebar-ptsp">
                Akses PTSP Online <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </aside>

    <!-- Area Konten Kanan -->
    <main class="zakat-content-area">
        
        <!-- Tab 1: Akta Ikrar Wakaf -->
        <div id="akta-wakaf" class="tab-content active">
            <div class="content-header">
                <h2><i class="fas fa-file-signature"></i> Penerbitan Akta Ikrar Wakaf (AIW)</h2>
                <p>Layanan pencatatan dan pengesahan harta benda wakaf bergerak maupun tidak bergerak melalui Pejabat Pembuat Akta Ikrar Wakaf (PPAIW) KUA Kecamatan.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Syarat Pendaftaran AIW</div>
                <ul class="req-list-items">
                    <li>Fotokopi KTP Wakif (Orang yang berwakaf) dan Fotokopi KTP Suami/Istri Wakif.</li>
                    <li>Fotokopi KTP Nazhir (Pengelola Wakaf) minimal 3 orang.</li>
                    <li>Fotokopi KTP 2 (dua) orang Saksi.</li>
                    <li>Surat Keterangan Kepala Desa / Lurah yang menyatakan tanah tidak dalam sengketa.</li>
                    <li>Asli Sertifikat Hak Milik (SHM) / Petok D / Bukti Kepemilikan sah lainnya.</li>
                    <li>Fotokopi SPPT PBB tahun terakhir.</li>
                    <li>Surat Persetujuan dari Ahli Waris Wakif (Bermaterai 10.000).</li>
                </ul>
                <div class="info-note">
                    <strong>Penting:</strong> Setelah AIW diterbitkan oleh PPAIW (Kepala KUA), Nazhir wajib menindaklanjuti proses pensertifikatan tanah wakaf ke kantor BPN (Badan Pertanahan Nasional).
                </div>
            </div>
        </div>

        <!-- Tab 2: Pengesahan Nazhir -->
        <div id="pengesahan-nazhir" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-users-cog"></i> Pendaftaran dan Pengesahan Nazhir</h2>
                <p>Pengesahan individu, organisasi, atau badan hukum sebagai Nazhir yang bertanggung jawab memelihara, mengelola, dan mengembangkan harta benda wakaf.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Syarat Pengesahan Nazhir (Perorangan / Badan Hukum)</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Pengesahan Nazhir yang ditujukan kepada Kepala KUA Kecamatan setempat.</li>
                    <li>Fotokopi KTP dan Kartu Keluarga (KK) calon Nazhir (Untuk perorangan minimal terdiri dari 3 orang).</li>
                    <li>Surat Keterangan Domisili Nazhir dari Desa/Kelurahan.</li>
                    <li>Surat Pernyataan Kesediaan Menjadi Nazhir (Bermaterai 10.000).</li>
                    <li>Daftar Susunan Pengurus (Ketua, Sekretaris, Bendahara) bagi Nazhir Organisasi/Badan Hukum.</li>
                    <li>Fotokopi Akta Notaris dan SK Kemenkumham (Khusus untuk Nazhir Badan Hukum/Organisasi).</li>
                </ul>
            </div>
        </div>

        <!-- Tab 3: Sertifikasi Wakaf -->
        <div id="sertifikasi-wakaf" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-scroll"></i> Pengantar Pensertifikatan Tanah Wakaf</h2>
                <p>Layanan penerbitan surat pengantar dari Kementerian Agama untuk pengurusan Sertifikat Tanah Wakaf secara gratis melalui program PTSL BPN.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Berkas Persyaratan</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan dari Nazhir (Pengurus Wakaf).</li>
                    <li>Fotokopi Salinan Akta Ikrar Wakaf (AIW) atau Akta Pengganti Akta Ikrar Wakaf (APAIW) yang dilegalisir KUA.</li>
                    <li>Fotokopi Surat Pengesahan Nazhir dari KUA.</li>
                    <li>Fotokopi KTP Wakif dan KTP Nazhir (Ketua Pengurus).</li>
                    <li>Sketsa / Denah lokasi tanah wakaf yang diketahui Kepala Desa.</li>
                    <li>Fotokopi SPPT PBB tahun terakhir.</li>
                </ul>
            </div>
        </div>

        <!-- Tab 4: Izin LAZ -->
        <div id="izin-laz" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-hand-holding-heart"></i> Rekomendasi Izin Operasional LAZ</h2>
                <p>Penerbitan rekomendasi pembukaan perwakilan Lembaga Amil Zakat (LAZ) tingkat Kabupaten/Kota sesuai dengan peraturan perundang-undangan zakat.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Syarat Rekomendasi LAZ</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Rekomendasi Pembukaan Perwakilan LAZ.</li>
                    <li>Fotokopi SK Izin Operasional LAZ Tingkat Pusat/Provinsi dari Dirjen Bimas Islam.</li>
                    <li>Fotokopi Akta Notaris Pendirian Yayasan/Lembaga dan SK Kemenkumham.</li>
                    <li>Profil Lembaga Amil Zakat (Visi, Misi, Sejarah).</li>
                    <li>Susunan Pengurus Perwakilan LAZ Tingkat Kabupaten (Dilengkapi Fotokopi KTP masing-masing pengurus).</li>
                    <li>Surat Keterangan Domisili Kantor Sekretariat Perwakilan LAZ dari Kelurahan.</li>
                    <li>Rencana Program Kerja (Pendayagunaan dan Pendistribusian Zakat) 1 Tahun ke depan.</li>
                    <li>Pernyataan bersedia diaudit syariah dan keuangan (Bermaterai 10.000).</li>
                </ul>
            </div>
        </div>

        <!-- Tab 5: Ruislag Wakaf -->
        <div id="ruislag" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-exchange-alt"></i> Tukar Guling (Ruislag) Tanah Wakaf</h2>
                <p>Layanan permohonan persetujuan penukaran / perubahan status harta benda wakaf karena alasan kepentingan umum (seperti proyek jalan tol, pelebaran jalan, dsb).</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Syarat Persetujuan Ruislag</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Penukaran Tanah Wakaf dari Nazhir kepada Kepala Kantor Kemenag.</li>
                    <li>Surat Persetujuan dari Wakif atau Ahli Waris Wakif.</li>
                    <li>Salinan Asli AIW/APAIW dan Sertifikat Tanah Wakaf.</li>
                    <li>Alasan pemindahan / penukaran tanah wakaf (Misal: Terkena proyek pemerintah dibuktikan dengan surat dari instansi terkait).</li>
                    <li>Sertifikat / Bukti kepemilikan tanah pengganti (Nilai tanah pengganti harus lebih besar atau minimal sama dengan tanah wakaf asal).</li>
                    <li>Rekomendasi dari Majelis Ulama Indonesia (MUI) tingkat Kabupaten.</li>
                    <li>Rekomendasi dari Badan Wakaf Indonesia (BWI) tingkat Kabupaten dan Provinsi.</li>
                </ul>
                <div class="info-note">
                    <strong>Catatan:</strong> Proses Ruislag membutuhkan waktu yang lebih panjang karena persetujuan akhir berada pada Menteri Agama Republik Indonesia dan Badan Wakaf Indonesia (BWI) Pusat.
                </div>
            </div>
        </div>

    </main>

</section>

<script>
    // Fungsi Tab Switching Khusus untuk Layanan Zakat Wakaf
    function bukaTabZakat(event, namaTab) {
        // Sembunyikan semua konten tab
        const kontenTabs = document.querySelectorAll(".zakat-content-area .tab-content");
        kontenTabs.forEach(tab => {
            tab.classList.remove("active");
        });

        // Hapus status aktif dari semua tombol sidebar
        const tombolTabs = document.querySelectorAll(".zakat-sidebar .tab-btn");
        tombolTabs.forEach(tombol => {
            tombol.classList.remove("active");
        });

        // Tampilkan konten yang dipilih dan ubah warna tombol yang diklik
        document.getElementById(namaTab).classList.add("active");
        event.currentTarget.classList.add("active");
    }
</script>

<?php include 'footer.php'; ?>