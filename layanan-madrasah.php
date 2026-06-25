<?php include 'header.php'; ?>

<style>
    /* ==================== HALAMAN LAYANAN PENDIDIKAN MADRASAH ==================== */
    body { background-color: #f8fafc; }

    /* Header Halaman */
    .page-header-madrasah {
        background: linear-gradient(135deg, #004d26 0%, #006837 100%);
        padding: 80px 20px 60px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .page-header-madrasah::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=1200');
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
    .madrasah-main-container {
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
    .madrasah-sidebar {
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
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
    }
    .sidebar-ptsp-cta::after {
        content: "\f549"; /* Ikon Sekolah/Madrasah */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        right: -15px;
        bottom: -20px;
        font-size: 100px;
        color: rgba(255, 255, 255, 0.04);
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
        color: rgba(255, 255, 255, 0.7);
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
        background: #006837;
        color: #ffffff;
        padding: 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid #006837;
    }
    .btn-sidebar-ptsp:hover {
        background: #FEC013;
        color: #0f172a;
        border-color: #FEC013;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(254, 192, 19, 0.2);
    }

    /* Area Konten Persyaratan */
    .madrasah-content-area {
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
        background: rgba(0, 104, 55, 0.05);
        border-left: 4px solid #006837;
        font-size: 13px;
        color: #0f172a;
        border-radius: 0 8px 8px 0;
    }

    @media (max-width: 992px) {
        .madrasah-main-container { grid-template-columns: 1fr; }
        .madrasah-sidebar { position: static; }
        .madrasah-content-area { padding: 25px; }
    }
</style>

<!-- Header Halaman -->
<section class="page-header-madrasah">
    <div class="page-header-content">
        <span>Seksi Pendidikan Madrasah</span>
        <h1>Layanan Pendidikan Madrasah</h1>
        <p>Pusat informasi persyaratan perizinan kelembagaan madrasah (RA, MI, MTs, MA), mutasi siswa, rekomendasi PIP, hingga legalisir ijazah di Kabupaten Takalar.</p>
    </div>
</section>

<!-- Konten Utama -->
<section class="madrasah-main-container">
    
    <!-- Sidebar Menu Kiri -->
    <aside class="madrasah-sidebar">
        <div class="sidebar-title">Daftar Layanan</div>
        <div class="tab-menu-list">
            <button class="tab-btn active" onclick="bukaTabMadrasah(event, 'izin-operasional')"><i class="fas fa-school"></i> Izin Operasional Madrasah</button>
            <button class="tab-btn" onclick="bukaTabMadrasah(event, 'mutasi-siswa')"><i class="fas fa-exchange-alt"></i> Rekomendasi Mutasi Siswa</button>
            <button class="tab-btn" onclick="bukaTabMadrasah(event, 'legalisir-ijazah')"><i class="fas fa-file-signature"></i> Legalisir Ijazah & SKHUN</button>
            <button class="tab-btn" onclick="bukaTabMadrasah(event, 'pencairan-pip')"><i class="fas fa-hand-holding-usd"></i> Rekomendasi Pencairan PIP</button>
            <button class="tab-btn" onclick="bukaTabMadrasah(event, 'mutasi-guru')"><i class="fas fa-chalkboard-teacher"></i> Rekomendasi Mutasi Guru</button>
        </div>

        <!-- WIDGET AKSES PTSP ONLINE -->
        <div class="sidebar-ptsp-cta">
            <h4><i class="fas fa-laptop"></i> Layanan Tanpa Antre</h4>
            <p>Hemat waktu Anda. Ajukan seluruh permohonan layanan madrasah melalui platform digital PTSP secara online.</p>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="btn-sidebar-ptsp">
                Akses PTSP Online <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </aside>

    <!-- Area Konten Kanan -->
    <main class="madrasah-content-area">
        
        <!-- Tab 1: Izin Operasional -->
        <div id="izin-operasional" class="tab-content active">
            <div class="content-header">
                <h2><i class="fas fa-school"></i> Penerbitan Izin Operasional Madrasah</h2>
                <p>Layanan permohonan penerbitan, perpanjangan, atau penutupan Izin Operasional lembaga pendidikan (RA, MI, MTs, MA).</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Syarat Pendirian Madrasah Baru</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan dari Yayasan Penyelenggara Pendidikan.</li>
                    <li>Fotokopi Akta Notaris Yayasan dan SK Kemenkumham (Legalisir).</li>
                    <li>Profil Madrasah dan Proposal Pendirian Madrasah.</li>
                    <li>Surat Rekomendasi dari Kepala KUA Kecamatan dan Kepala Desa/Lurah setempat.</li>
                    <li>Sertifikat Hak Milik / Akta Ikrar Wakaf (AIW) atas nama Yayasan.</li>
                    <li>Daftar Susunan Pengurus Yayasan, Kepala Madrasah, dan Tenaga Pendidik.</li>
                    <li>Daftar Calon Siswa/Peserta Didik (Minimal 1 Rombongan Belajar).</li>
                    <li>Foto Dokumentasi Fisik Bangunan (Ruang Kelas, Kantor, Toilet, dll).</li>
                </ul>
                <div class="info-note">
                    <strong>Catatan:</strong> Setelah berkas dinyatakan lengkap, tim Seksi Pendidikan Madrasah akan melakukan verifikasi faktual (visitasi lapangan) ke lokasi madrasah.
                </div>
            </div>
        </div>

        <!-- Tab 2: Mutasi Siswa -->
        <div id="mutasi-siswa" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-exchange-alt"></i> Rekomendasi Mutasi / Pindah Siswa</h2>
                <p>Layanan penerbitan surat rekomendasi bagi siswa madrasah yang ingin pindah sekolah/madrasah antar Kabupaten/Kota atau Provinsi.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Berkas Persyaratan Mutasi</div>
                <ul class="req-list-items">
                    <li>Surat Keterangan Pindah Asli dari Madrasah asal (dikeluarkan oleh Kepala Madrasah).</li>
                    <li>Surat Keterangan Bersedia Menerima dari Sekolah/Madrasah tujuan.</li>
                    <li>Fotokopi Rapor terakhir yang dilegalisir.</li>
                    <li>Surat Permohonan Pindah dari Orang Tua/Wali Murid yang bermaterai.</li>
                    <li>Bukti Cetak (Print Out) pengeluaran siswa dari sistem EMIS / Dapodik madrasah asal.</li>
                </ul>
            </div>
        </div>

        <!-- Tab 3: Legalisir Ijazah -->
        <div id="legalisir-ijazah" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-file-signature"></i> Legalisir Ijazah & SKHUN Madrasah</h2>
                <p>Layanan pengesahan (legalisir) Ijazah, SKHUN, atau Surat Keterangan Pengganti Ijazah yang hilang/rusak bagi alumni RA, MI, MTs, dan MA.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Pengesahan</div>
                <ul class="req-list-items">
                    <li>Memperlihatkan Ijazah / SKHUN / Piagam Asli.</li>
                    <li>Fotokopi Ijazah / SKHUN yang akan dilegalisir (Maksimal 5 Lembar).</li>
                    <li>Jika Ijazah Hilang/Rusak: Wajib melampirkan Surat Keterangan Kehilangan dari Kepolisian dan Surat Keterangan Pengganti Ijazah dari Madrasah asal.</li>
                    <li>Jika Madrasah asal sudah tutup/merger: Membawa surat keterangan dari seksi Pendidikan Madrasah Kemenag.</li>
                </ul>
                <div class="info-note">
                    <strong>Penting:</strong> Layanan legalisir ini 100% Gratis dan dapat ditunggu, pastikan fotokopi jelas dan tidak terpotong.
                </div>
            </div>
        </div>

        <!-- Tab 4: Pencairan PIP -->
        <div id="pencairan-pip" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-hand-holding-usd"></i> Rekomendasi Pencairan Dana PIP</h2>
                <p>Penerbitan surat rekomendasi kolektif atau perorangan untuk keperluan pencairan dana Program Indonesia Pintar (PIP) di Bank Penyalur.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Pencairan Kolektif (Oleh Madrasah)</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Rekomendasi Pencairan dari Kepala Madrasah.</li>
                    <li>SK Kepala Madrasah tentang Penetapan Siswa Penerima PIP.</li>
                    <li>Daftar Nominatif Siswa Penerima PIP (Print Out dari Portal SIPINTAR).</li>
                    <li>Surat Kuasa Pencairan dari Orang Tua/Wali Siswa kepada Kepala Madrasah (Bermaterai 10.000).</li>
                    <li>Fotokopi KTP Kepala Madrasah dan SK Pengangkatan Kepala Madrasah.</li>
                </ul>
            </div>
        </div>

        <!-- Tab 5: Mutasi Guru -->
        <div id="mutasi-guru" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-chalkboard-teacher"></i> Rekomendasi Mutasi Tenaga Pendidik</h2>
                <p>Penerbitan surat persetujuan / rekomendasi lolos butuh bagi Guru madrasah yang mengajukan perpindahan tugas mengajar.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Mutasi Guru</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Mutasi dari yang bersangkutan (Bermaterai 10.000).</li>
                    <li>Surat Persetujuan Melepas / Lolos Butuh dari Kepala Madrasah Asal.</li>
                    <li>Surat Kesediaan Menerima dari Kepala Madrasah Tujuan.</li>
                    <li>Rekomendasi dari Pengawas Bina Madrasah.</li>
                    <li>Analisis Kebutuhan Guru (Beban Kerja Guru) dari Madrasah Asal dan Tujuan yang dicetak dari sistem SIMPATIKA.</li>
                    <li>Fotokopi SK Pengangkatan Terakhir dan SK Pembagian Tugas Mengajar.</li>
                </ul>
            </div>
        </div>

    </main>

</section>

<script>
    // Fungsi Tab Switching Khusus untuk Layanan Madrasah
    function bukaTabMadrasah(event, namaTab) {
        // Sembunyikan semua konten tab
        const kontenTabs = document.querySelectorAll(".madrasah-content-area .tab-content");
        kontenTabs.forEach(tab => {
            tab.classList.remove("active");
        });

        // Hapus status aktif dari semua tombol sidebar
        const tombolTabs = document.querySelectorAll(".madrasah-sidebar .tab-btn");
        tombolTabs.forEach(tombol => {
            tombol.classList.remove("active");
        });

        // Tampilkan konten yang dipilih dan ubah warna tombol yang diklik
        document.getElementById(namaTab).classList.add("active");
        event.currentTarget.classList.add("active");
    }
</script>

<?php include 'footer.php'; ?>