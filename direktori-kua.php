<?php include 'header.php'; ?>

<style>
    /* ==================== HALAMAN DIREKTORI KUA ==================== */
    body { background-color: #f8fafc; }

    .page-header-kua {
        background: linear-gradient(135deg, #006837 0%, #004d26 100%);
        padding: 80px 20px 60px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .page-header-kua::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://images.unsplash.com/photo-1565552645632-d725f8bff19a?auto=format&fit=crop&q=80&w=1200');
        background-size: cover;
        background-position: center;
        opacity: 0.1;
        z-index: 1;
    }
    .page-header-content { position: relative; z-index: 2; max-width: 800px; margin: 0 auto; }
    .page-header-content h1 { font-size: 32px; font-weight: 800; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px; }
    .page-header-content p { font-size: 15px; color: rgba(255, 255, 255, 0.85); line-height: 1.6; }

    .kua-main-container {
        max-width: 1240px;
        margin: -30px auto 60px auto;
        padding: 0 20px;
        position: relative;
        z-index: 10;
    }

    /* Papan Pencarian */
    .kua-search-board {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
        display: flex;
        gap: 20px;
        align-items: center;
    }
    .kua-search-input-group {
        flex-grow: 1;
        position: relative;
    }
    .kua-search-input-group i {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 18px;
    }
    .kua-search-input {
        width: 100%;
        padding: 16px 20px 16px 50px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: all 0.3s;
    }
    .kua-search-input:focus { border-color: #006837; box-shadow: 0 0 0 4px rgba(0, 104, 55, 0.1); }

    /* Grid KUA */
    .kua-full-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 24px;
    }

    /* Kartu KUA Premium */
    .kua-premium-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .kua-premium-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 104, 55, 0.08);
        border-color: rgba(0, 104, 55, 0.2);
    }
    .kua-card-head {
        background: rgba(0, 104, 55, 0.03);
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .kua-icon-big {
        width: 50px;
        height: 50px;
        background: #006837;
        color: #ffffff;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0 4px 10px rgba(0, 104, 55, 0.2);
    }
    .kua-card-head h3 { font-size: 16px; font-weight: 800; color: #0f172a; line-height: 1.3; }
    .kua-card-head span { font-size: 12px; color: #64748b; font-weight: 600; }

    .kua-card-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; gap: 12px; }
    .kua-detail-row { display: flex; align-items: flex-start; gap: 12px; font-size: 13.5px; color: #475569; line-height: 1.5; }
    .kua-detail-row i { margin-top: 3px; color: #FEC013; font-size: 14px; width: 16px; text-align: center; }
    .kua-detail-row strong { color: #0f172a; display: block; font-size: 12px; margin-bottom: 2px; }

    .kua-card-footer {
        padding: 15px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 10px;
    }
    .kua-btn {
        flex: 1;
        padding: 10px 0;
        text-align: center;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: 0.2s;
    }
    .kua-btn-route { background: #006837; color: #ffffff; }
    .kua-btn-route:hover { background: #004d26; }
    .kua-btn-wa { background: #25D366; color: #ffffff; }
    .kua-btn-wa:hover { background: #1da851; }

    /* Empty State */
    .kua-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: #ffffff;
        border-radius: 20px;
        border: 1px dashed #cbd5e1;
    }
    .kua-empty-state i { font-size: 40px; color: #cbd5e1; margin-bottom: 15px; }
    .kua-empty-state h3 { font-size: 18px; color: #0f172a; margin-bottom: 5px; }

    @media (max-width: 768px) {
        .kua-search-board { flex-direction: column; padding: 15px; }
        .kua-full-grid { grid-template-columns: 1fr; }
    }

/* ==================== LAYANAN & PERSYARATAN KUA (ACCORDION) ==================== */
    .kua-services-wrapper {
        margin-top: 80px;
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 104, 55, 0.05);
        border: 1px solid #e2e8f0;
    }
    .kua-services-header {
        text-align: center;
        margin-bottom: 35px;
    }
    .kua-services-header h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .kua-services-header p {
        color: #64748b;
        font-size: 14.5px;
    }

    .accordion-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .accordion-item {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
    }
    .accordion-item.active {
        border-color: #006837;
        box-shadow: 0 4px 15px rgba(0, 104, 55, 0.1);
    }
    .accordion-header {
        width: 100%;
        padding: 18px 24px;
        background: #f8fafc;
        border: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        text-align: left;
        transition: background 0.3s;
    }
    .accordion-item.active .accordion-header {
        background: rgba(0, 104, 55, 0.05);
        color: #006837;
    }
    .accordion-header i {
        color: #94a3b8;
        transition: transform 0.3s;
    }
    .accordion-item.active .accordion-header i {
        transform: rotate(180deg);
        color: #006837;
    }
    .accordion-body {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-out;
        background: #ffffff;
    }
    .accordion-content {
        padding: 20px 24px;
        border-top: 1px solid #e2e8f0;
    }
    .req-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .req-list li {
        position: relative;
        padding-left: 24px;
        margin-bottom: 10px;
        font-size: 14px;
        color: #475569;
        line-height: 1.6;
    }
    .req-list li::before {
        content: "\f00c";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #FEC013;
        font-size: 12px;
    }
    .req-note {
        margin-top: 15px;
        padding: 12px 15px;
        background: rgba(254, 192, 19, 0.1);
        border-left: 4px solid #FEC013;
        font-size: 12.5px;
        color: #b48600;
        border-radius: 0 8px 8px 0;
    }

    @media (max-width: 768px) {
        .kua-services-wrapper { padding: 20px; }
    }

/* ==================== CTA BANNER PTSP (HALAMAN KUA) ==================== */
    .ptsp-cta-wrapper {
        margin: 60px 0;
        width: 100%;
    }
    .ptsp-cta-box {
        background: linear-gradient(135deg, #006837 0%, #004d26 100%);
        border-radius: 24px;
        padding: 40px 50px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        box-shadow: 0 15px 40px rgba(0, 104, 55, 0.2);
        position: relative;
        overflow: hidden;
    }
    .ptsp-cta-box::after {
        content: "\f108";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        right: -20px;
        bottom: -40px;
        font-size: 200px;
        color: rgba(255, 255, 255, 0.05);
        pointer-events: none;
    }
    .ptsp-cta-text h2 {
        color: #ffffff;
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 12px;
    }
    .ptsp-cta-text p {
        color: rgba(255, 255, 255, 0.85);
        font-size: 14.5px;
        line-height: 1.6;
        max-width: 650px;
    }
    .btn-cta-ptsp {
        background: #FEC013;
        color: #0f172a;
        padding: 14px 28px;
        border-radius: 50px;
        font-size: 14.5px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        z-index: 2;
        white-space: nowrap;
    }
    .btn-cta-ptsp:hover {
        background: #ffffff;
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
    }

    @media (max-width: 768px) {
        .ptsp-cta-box { flex-direction: column; text-align: center; padding: 30px 20px; }
    }

</style>

<section class="page-header-kua">
    <div class="page-header-content">
        <h1>Informasi dan Layanan KUA</h1>
        <p>Pusat informasi alamat, jam operasional serta layanan seluruh Kantor Urusan Agama (KUA) yang tersebar di wilayah Kabupaten Takalar.</p>
    </div>
</section>

<section class="kua-main-container">
    
    <div class="kua-search-board">
        <div class="kua-search-input-group">
            <i class="fas fa-search"></i>
            <input type="text" id="inputCariKUA" class="kua-search-input" placeholder="Cari berdasarkan nama Kecamatan atau Desa..." oninput="filterKUA()">
        </div>
        <div style="background: rgba(254, 192, 19, 0.15); color: #b48600; padding: 12px 20px; border-radius: 12px; font-weight: 700; font-size: 13.5px; white-space: nowrap;">
            <i class="fas fa-map-marked-alt"></i> Total: <span id="totalKUA">10</span> KUA
        </div>
    </div>

   

    <div class="kua-full-grid" id="wadahDataKUA">
        </div>


        <!-- SELESAI WADAH GRID KARTU KUA -->
    </div>

    <!-- SEKSI CTA BANNER PTSP ONLINE -->
    <div class="ptsp-cta-wrapper">
        <div class="ptsp-cta-box">
            <div class="ptsp-cta-text">
                <h2>Lebih Mudah dan Cepat dari Rumah!</h2>
                <p>Tidak memiliki waktu luang untuk datang langsung ke KUA? Gunakan layanan <strong>Pelayanan Terpadu Satu Pintu (PTSP) Online</strong> Kementerian Agama Kabupaten Takalar. Urus permohonan dokumen dan layanan administrasi secara digital, transparan, dan terintegrasi.</p>
            </div>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="btn-cta-ptsp">
                <i class="fas fa-laptop-house"></i> Akses PTSP Online
            </a>
        </div>
    </div>

    <!-- SEKSI LAYANAN & PERSYARATAN (ACCORDION) YANG SUDAH ANDA BUAT SEBELUMNYA -->
    <div class="kua-services-wrapper">

        <!-- SEKSI LAYANAN & PERSYARATAN -->
    <div class="kua-services-wrapper">
        <div class="kua-services-header">
            <h2>Jenis Layanan & Persyaratan Administrasi</h2>
            <p>Siapkan kelengkapan berkas Anda sebelum mengunjungi Kantor Urusan Agama terdekat.</p>
        </div>

        <div class="accordion-container">
            
            <!-- Accordion 1: Pendaftaran Nikah -->
            <div class="accordion-item">
                <button class="accordion-header" onclick="toggleAccordion(this)">
                    <span><i class="fas fa-ring" style="margin-right: 10px;"></i> Pendaftaran Kehendak Nikah</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="accordion-body">
                    <div class="accordion-content">
                        <ul class="req-list">
                            <li>Surat Pengantar Nikah dari Desa/Kelurahan (Model N1, N3, N4).</li>
                            <li>Fotokopi KTP, Kartu Keluarga (KK), dan Akta Kelahiran/Surat Kenal Lahir.</li>
                            <li>Fotokopi KTP Orang Tua/Wali.</li>
                            <li>Pas Foto ukuran 2x3 (5 lembar) dan 4x6 (2 lembar) dengan latar belakang biru.</li>
                            <li>Surat Izin Orang Tua (Model N5) bagi calon pengantin yang berusia di bawah 21 tahun.</li>
                            <li>Dispensasi dari Pengadilan Agama bagi calon pengantin berusia di bawah 19 tahun.</li>
                            <li>Akta Cerai / Surat Keterangan Kematian (jika berstatus Janda/Duda).</li>
                        </ul>
                        <div class="req-note"><strong>Catatan:</strong> Pendaftaran nikah harus dilakukan selambat-lambatnya 10 hari kerja sebelum tanggal pelaksanaan akad nikah. Jika kurang dari 10 hari, harus melampirkan Surat Dispensasi dari Camat.</div>
                    </div>
                </div>
            </div>

            <!-- Accordion 2: Rekomendasi Pindah Nikah -->
            <div class="accordion-item">
                <button class="accordion-header" onclick="toggleAccordion(this)">
                    <span><i class="fas fa-exchange-alt" style="margin-right: 10px;"></i> Rekomendasi Pindah Nikah (Numpang Nikah)</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="accordion-body">
                    <div class="accordion-content">
                        <ul class="req-list">
                            <li>Surat Pengantar dari Desa/Kelurahan setempat.</li>
                            <li>Fotokopi KTP dan Kartu Keluarga (KK) pemohon.</li>
                            <li>Mengetahui alamat lengkap KUA Kecamatan tujuan tempat akad nikah akan dilaksanakan.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Accordion 3: Duplikat Buku Nikah -->
            <div class="accordion-item">
                <button class="accordion-header" onclick="toggleAccordion(this)">
                    <span><i class="fas fa-book-open" style="margin-right: 10px;"></i> Penerbitan Duplikat Buku Nikah (Hilang/Rusak)</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="accordion-body">
                    <div class="accordion-content">
                        <ul class="req-list">
                            <li><strong>Jika Hilang:</strong> Surat Keterangan Kehilangan dari Kepolisian setempat.</li>
                            <li><strong>Jika Rusak:</strong> Bawa Buku Nikah asli yang rusak/hancur.</li>
                            <li>Fotokopi KTP dan Kartu Keluarga (KK) suami dan istri.</li>
                            <li>Pas foto suami dan istri ukuran 2x3 latar biru (masing-masing 2 lembar).</li>
                        </ul>
                        <div class="req-note"><strong>Catatan:</strong> Layanan ini tidak dipungut biaya (Gratis). Duplikat hanya bisa diterbitkan oleh KUA tempat di mana akad nikah dahulu tercatat.</div>
                    </div>
                </div>
            </div>

            <!-- Accordion 4: Bimbingan Muallaf -->
            <div class="accordion-item">
                <button class="accordion-header" onclick="toggleAccordion(this)">
                    <span><i class="fas fa-star-and-crescent" style="margin-right: 10px;"></i> Bimbingan Muallaf (Ikrar Syahadat)</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="accordion-body">
                    <div class="accordion-content">
                        <ul class="req-list">
                            <li>Fotokopi KTP atau Identitas diri lainnya.</li>
                            <li>Surat Pengantar dari RT/RW atau Desa/Kelurahan (Jika ada).</li>
                            <li>Pas foto ukuran 3x4 (2 lembar).</li>
                            <li>Surat Pernyataan masuk Islam atas kemauan sendiri tanpa paksaan (bermaterai 10.000).</li>
                            <li>Menghadirkan minimal 2 (dua) orang saksi beragama Islam.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Accordion 5: Ikrar Wakaf -->
            <div class="accordion-item">
                <button class="accordion-header" onclick="toggleAccordion(this)">
                    <span><i class="fas fa-hand-holding-heart" style="margin-right: 10px;"></i> Pendaftaran Akta Ikrar Wakaf (AIW)</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="accordion-body">
                    <div class="accordion-content">
                        <ul class="req-list">
                            <li>Sertifikat Hak Milik (Asli) atas tanah yang akan diwakafkan atau bukti kepemilikan sah lainnya.</li>
                            <li>Fotokopi KTP Wakif (Orang yang berwakaf).</li>
                            <li>Fotokopi KTP Nazhir (Pengelola wakaf, minimal 3 orang jika badan hukum/kelompok).</li>
                            <li>Fotokopi KTP 2 (dua) orang Saksi.</li>
                            <li>Surat Keterangan Kepala Desa/Lurah bahwa tanah tidak dalam sengketa.</li>
                            <li>Surat Pengesahan Nazhir dari KUA setempat.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

</section>

<script>
    // Database Simulasi KUA (Mudah untuk Anda edit/tambah nantinya)
    const dataKUA = [
        {
            kecamatan: "Pattallassang",
            alamat: "Jl. Syech Yusuf, Kalabbirang, Kec. Pattallassang, Kabupaten Takalar, Sulawesi Selatan 90615",
            kepala: "H. Muhammad Tahir, S.Ag",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/9AB2QUXLvwSyXdN46"
        },
        {
            kecamatan: "Polongbangkeng Selatan",
            alamat: "Pa'bundukang, Kec. Polombangkeng Sel., Kabupaten Takalar, Sulawesi Selatan 92211",
            kepala: "H. M. Ansar Bakri, S.Ag.,MH",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/RHzd1yA4wNDdTFWv7"
        },
        {
            kecamatan: "Galesong",
            alamat: "Jl. Poros Galesong Utara, Boddia, Kec. Galesong, Kabupaten Takalar, Sulawesi Selatan 92255",
            kepala: "Wardiansyah, S.Ag",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/TF3xMoFXynX5tbjZA"
        },
        {
            kecamatan: "Mangarabombang",
            alamat: "Mangadu, Kec. Mangarabombang, Kabupaten Takalar, Sulawesi Selatan 92252",
            kepala: "H. Ahmad Najamuddin, S.Ag.",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/739v4Gc6QdKuh7M16"
        },
        {
            kecamatan: "Sanrobone",
            alamat: "Sanrobone, Kec. Sanrobone, Kabupaten Takalar, Sulawesi Selatan 92231",
            kepala: "Kahruddin, S.Sos.I",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/hw9oWaQmyE1CFKE38"
        },
        {
            kecamatan: "Polongbangkeng Utara",
            alamat: "Jl. H. Syamsuddin Dg. Ngerang, Malewang, Kec. Polombangkeng Utara, Kabupaten Takalar, Sulawesi Selatan 92221",
            kepala: "Murdani, S.Ag.",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/9QHcR665JMXZiwqP8"
        },
        {
            kecamatan: "Galesong Selatan",
            alamat: "Bontokassi, Kec. Galesong Sel., Kabupaten Takalar, Sulawesi Selatan 92254",
            kepala: "Dr. H. Husen, SH.,MM.,M.Si.,MH",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/iL2eGF55M4J2ofHd6"
        },
        {
            kecamatan: "Galesong Utara",
            alamat: " Bontolebang, Kec. Galesong Utara, Kabupaten Takalar, Sulawesi Selatan 92255",
            kepala: "Azhari Rahim, S.Ag",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/STYwBfkmLZPTCB157"
        },
        {
            kecamatan: "Mappakasunggu",
            alamat: "Takalar, Kec. Mappakasunggu, Kabupaten Takalar, Sulawesi Selatan 92232",
            kepala: "Irfan Karim, S.Ag.,M.HI",
            jam: "Senin - Jumat (07:30 - 16:00 WITA)",
            mapLink: "https://maps.app.goo.gl/akBuwcN7MJg52sgAA"
        },
        
    ];

    const wadahKUA = document.getElementById('wadahDataKUA');
    const teksTotal = document.getElementById('totalKUA');

    // Fungsi untuk merender kartu HTML
    function renderKartuKUA(data) {
        wadahKUA.innerHTML = "";
        teksTotal.innerText = data.length;

        if (data.length === 0) {
            wadahKUA.innerHTML = `
                <div class="kua-empty-state">
                    <i class="fas fa-search-location"></i>
                    <h3>Lokasi Tidak Ditemukan</h3>
                    <p style="color: #64748b; font-size: 14px;">Maaf, pencarian KUA dengan kata kunci tersebut tidak ada di database kami.</p>
                </div>
            `;
            return;
        }

        data.forEach(item => {
            const kartu = `
                <div class="kua-premium-card">
                    <div class="kua-card-head">
                        <div class="kua-icon-big"><i class="fas fa-mosque"></i></div>
                        <div>
                            <span>Layanan KUA</span>
                            <h3>Kecamatan ${item.kecamatan}</h3>
                        </div>
                    </div>
                    <div class="kua-card-body">
                        <div class="kua-detail-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <div><strong>Alamat Lengkap</strong> ${item.alamat}</div>
                        </div>
                        <div class="kua-detail-row">
                            <i class="fas fa-user-tie"></i>
                            <div><strong>Kepala KUA</strong> ${item.kepala}</div>
                        </div>
                        <div class="kua-detail-row">
                            <i class="fas fa-clock"></i>
                            <div><strong>Jam Pelayanan</strong> ${item.jam}</div>
                        </div>
                    </div>
                    <div class="kua-card-footer">
                        <a href="${item.mapLink}" target="_blank" class="kua-btn kua-btn-route">
                            <i class="fas fa-location-arrow"></i> Buka Peta
                        </a>
                    </div>
                </div>
            `;
            wadahKUA.innerHTML += kartu;
        });
    }

    // Fungsi Filter/Pencarian
    function filterKUA() {
        const kataKunci = document.getElementById('inputCariKUA').value.toLowerCase();
        const hasilFilter = dataKUA.filter(kua => 
            kua.kecamatan.toLowerCase().includes(kataKunci) || 
            kua.alamat.toLowerCase().includes(kataKunci) ||
            kua.kepala.toLowerCase().includes(kataKunci)
        );
        renderKartuKUA(hasilFilter);
    }

    // Jalankan render pertama kali saat halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        renderKartuKUA(dataKUA);
    });

    // Fungsi untuk interaksi klik Accordion (Buka/Tutup Persyaratan)
    function toggleAccordion(button) {
        const item = button.parentElement;
        const body = item.querySelector('.accordion-body');
        
        // Tutup semua accordion yang sedang terbuka (Opsional, hapus bagian ini jika ingin bisa buka banyak sekaligus)
        document.querySelectorAll('.accordion-item').forEach(otherItem => {
            if (otherItem !== item) {
                otherItem.classList.remove('active');
                otherItem.querySelector('.accordion-body').style.maxHeight = null;
            }
        });

        // Buka/Tutup accordion yang diklik
        if (item.classList.contains('active')) {
            item.classList.remove('active');
            body.style.maxHeight = null;
        } else {
            item.classList.add('active');
            body.style.maxHeight = body.scrollHeight + "px";
        }
    }
</script>

<?php include 'footer.php'; ?>