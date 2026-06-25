<?php include 'header.php'; ?>

<style>
    /* ==================== HALAMAN LAYANAN KEPEGAWAIAN ==================== */
    body { background-color: #f8fafc; }

    /* Header Halaman */
    .page-header-pegawai {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 80px 20px 60px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .page-header-pegawai::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&q=80&w=1200');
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
    .pegawai-main-container {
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
    .pegawai-sidebar {
        background: #ffffff;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        position: sticky;
        top: 100px; /* Menempel saat di-scroll */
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

    /* Area Konten Persyaratan */
    .pegawai-content-area {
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
        content: "\f058"; /* Check-circle icon */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #006837;
        font-size: 16px;
    }

    .download-form-btn {
        background: #0f172a;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        transition: 0.3s;
    }
    .download-form-btn:hover { background: #006837; transform: translateY(-2px); }

    @media (max-width: 992px) {
        .pegawai-main-container { grid-template-columns: 1fr; }
        .pegawai-sidebar { position: static; }
        .pegawai-content-area { padding: 25px; }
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

<section class="page-header-pegawai">
    <div class="page-header-content">
        <span>Informasi Aparatur Sipil Negara</span>
        <h1>Layanan Administrasi Kepegawaian</h1>
        <p>Pusat informasi persyaratan layanan mutasi, kenaikan pangkat, cuti, dan administrasi lainnya bagi PNS & PPPK di lingkungan Kementerian Agama Kabupaten Takalar.</p>
    </div>
</section>

<section class="pegawai-main-container">
    
    <!-- Sidebar Menu Kiri -->
    <aside class="pegawai-sidebar">
        <div class="sidebar-title">Kategori Layanan</div>
        <div class="tab-menu-list">
            <!-- (Tombol-tombol Tab Anda sebelumnya ada di sini) -->
            <button class="tab-btn active" onclick="bukaTab(event, 'kenaikan-pangkat')"><i class="fas fa-level-up-alt"></i> Kenaikan Pangkat</button>
            <button class="tab-btn" onclick="bukaTab(event, 'berkala')"><i class="fas fa-file-invoice-dollar"></i> Kenaikan Gaji Berkala</button>
            <button class="tab-btn" onclick="bukaTab(event, 'cuti')"><i class="fas fa-calendar-minus"></i> Izin Cuti Pegawai</button>
            <button class="tab-btn" onclick="bukaTab(event, 'mutasi')"><i class="fas fa-exchange-alt"></i> Mutasi / Pindah Tugas</button>
            <button class="tab-btn" onclick="bukaTab(event, 'izin-belajar')"><i class="fas fa-user-graduate"></i> Izin Belajar & Tugas Belajar</button>
            <button class="tab-btn" onclick="bukaTab(event, 'pensiun')"><i class="fas fa-user-clock"></i> Layanan Pensiun</button>
            <button class="tab-btn" onclick="bukaTab(event, 'karpeg')"><i class="fas fa-id-card"></i> Karpeg / Karis / Karsu</button>
        </div>

        <!-- WIDGET TAMBAHAN: AKSES PTSP ONLINE -->
        <div class="sidebar-ptsp-cta">
            <h4><i class="fas fa-bolt"></i> Urus Lebih Cepat!</h4>
            <p>Ajukan permohonan layanan kepegawaian Anda secara digital melalui sistem PTSP Online kami.</p>
            <a href="https://ptsp.kemenag.go.id/" target="_blank" class="btn-sidebar-ptsp">
                Buka PTSP Online <i class="fas fa-external-link-alt"></i>
            </a>
        </div>
        <!-- AKHIR WIDGET PTSP -->

    </aside>

    <main class="pegawai-content-area">
        
        <div id="kenaikan-pangkat" class="tab-content active">
            <div class="content-header">
                <h2><i class="fas fa-level-up-alt"></i> Kenaikan Pangkat Reguler/Struktural</h2>
                <p>Persyaratan administrasi pengusulan kenaikan pangkat bagi Pegawai Negeri Sipil (PNS) Jabatan Pelaksana maupun Jabatan Struktural.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Berkas Persyaratan (Rangkap 2)</div>
                <ul class="req-list-items">
                    <li>Surat Pengantar dari Kepala Satker/KUA/Madrasah.</li>
                    <li>Fotokopi SK CPNS dan SK PNS (Legalisir).</li>
                    <li>Fotokopi SK Pangkat Terakhir (Legalisir).</li>
                    <li>Fotokopi SK Peninjauan Masa Kerja (PMK) jika ada.</li>
                    <li>Penilaian Kinerja Pegawai (SKP) 2 Tahun Terakhir bernilai minimal "Baik".</li>
                    <li>Fotokopi Ijazah dan Transkrip Nilai Terakhir (Legalisir).</li>
                    <li>Sertifikat Lulus Ujian Dinas (Bagi yang pindah golongan dari II ke III atau III ke IV).</li>
                    <li>SK Mutasi (Bagi yang pindah tempat tugas terakhir).</li>
                </ul>
                <a href="#" class="download-form-btn"><i class="fas fa-download"></i> Unduh Format Pengantar</a>
            </div>
        </div>

        <div id="berkala" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-file-invoice-dollar"></i> Kenaikan Gaji Berkala (KGB)</h2>
                <p>Usulan KGB diajukan paling lambat 2 (dua) bulan sebelum TMT (Terhitung Mulai Tanggal) berlakunya gaji berkala yang baru.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Berkas Persyaratan</div>
                <ul class="req-list-items">
                    <li>Surat Pengantar usulan KGB dari Pimpinan Unit Kerja.</li>
                    <li>Fotokopi SK Pangkat Terakhir.</li>
                    <li>Fotokopi SK Kenaikan Gaji Berkala (KGB) Terakhir.</li>
                    <li>Fotokopi SKP 1 (satu) tahun terakhir (Nilai minimal "Baik").</li>
                    <li>Fotokopi SK Mutasi (Apabila telah pindah tempat tugas).</li>
                </ul>
            </div>
        </div>

        <div id="cuti" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-calendar-minus"></i> Izin Cuti ASN</h2>
                <p>Meliputi Cuti Tahunan, Cuti Sakit, Cuti Alasan Penting, Cuti Melahirkan, dan Cuti Besar. Diusulkan sebelum pelaksanaan cuti.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Umum Cuti</div>
                <ul class="req-list-items">
                    <li>Formulir Permintaan dan Pemberian Cuti yang telah diisi dan ditandatangani atasan langsung.</li>
                    <li>Surat Keterangan Dokter Pemerintah (Khusus Cuti Sakit lebih dari 1 hari atau Cuti Melahirkan).</li>
                    <li>Fotokopi Akta Kematian / Keterangan Sakit keluarga (Khusus Cuti Alasan Penting).</li>
                    <li>Surat persetujuan pelimpahan tugas kepada pejabat/pegawai pengganti (Bagi pemangku jabatan).</li>
                </ul>
                <a href="#" class="download-form-btn"><i class="fas fa-download"></i> Unduh Formulir Cuti BKN</a>
            </div>
        </div>

        <div id="mutasi" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-exchange-alt"></i> Mutasi / Pindah Tugas</h2>
                <p>Layanan pindah tugas antar Satker dalam satu Kabupaten, antar Kabupaten dalam satu Provinsi, atau pindah tugas antar Provinsi.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Mutasi Masuk/Keluar</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan Pindah Tugas dari YBS bermaterai 10.000 (Sertakan alasan yang jelas).</li>
                    <li>Rekomendasi / Surat Persetujuan Melepas dari atasan langsung (Kepala Satker).</li>
                    <li>Rekomendasi / Surat Kesediaan Menerima dari Instansi/Satker yang dituju.</li>
                    <li>Fotokopi SK CPNS, SK PNS, dan SK Pangkat Terakhir.</li>
                    <li>Fotokopi SKP 2 Tahun terakhir.</li>
                    <li>Surat Bebas Temuan / Bebas Hukuman Disiplin dari Inspektorat.</li>
                    <li>Surat Bebas Hutang/Kewajiban dari Bendahara Pengeluaran.</li>
                </ul>
            </div>
        </div>

        <div id="izin-belajar" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-user-graduate"></i> Izin Belajar & Tugas Belajar</h2>
                <p>Pengajuan izin untuk melanjutkan pendidikan ke jenjang yang lebih tinggi (S1/S2/S3) tanpa meninggalkan tugas pokok sebagai ASN.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Izin Belajar</div>
                <ul class="req-list-items">
                    <li>Surat Permohonan dari YBS yang disetujui atasan langsung.</li>
                    <li>Fotokopi SK Pangkat / Jabatan terakhir.</li>
                    <li>Fotokopi SKP 1 (satu) tahun terakhir (Minimal Baik).</li>
                    <li>Surat Keterangan Lulus Seleksi / Diterima dari Universitas.</li>
                    <li>Jadwal Perkuliahan yang dilegalisir Kampus (Membuktikan perkuliahan tidak mengganggu jam kerja).</li>
                    <li>Profil Program Studi dari BAN-PT (Minimal Akreditasi B).</li>
                    <li>Surat Pernyataan menanggung biaya pendidikan sendiri bermaterai 10.000.</li>
                </ul>
            </div>
        </div>

        <div id="pensiun" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-user-clock"></i> Layanan Pemberhentian / Pensiun (BUP)</h2>
                <p>Pengusulan Pensiun Batas Usia Pensiun (BUP) harus diserahkan selambat-lambatnya 1 (satu) tahun sebelum mencapai Batas Usia Pensiun.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Pensiun BUP</div>
                <ul class="req-list-items">
                    <li>Surat Pengantar dari Pimpinan Unit Kerja.</li>
                    <li>Data Perorangan Calon Penerima Pensiun (DPCP) ditandatangani YBS.</li>
                    <li>Fotokopi SK CPNS, PNS, dan Pangkat Terakhir (Legalisir).</li>
                    <li>Fotokopi KTP, KK, dan Buku Nikah (Legalisir KUA).</li>
                    <li>Fotokopi Akta Kelahiran Anak tertanggung yang berusia di bawah 25 tahun, belum bekerja/menikah (Legalisir Dukcapil).</li>
                    <li>Pas Foto ukuran 3x4 dan 4x6 masing-masing 5 lembar (Latar belakang merah).</li>
                    <li>Surat Pernyataan Tidak Pernah Dijatuhi Hukuman Disiplin Tingkat Sedang/Berat.</li>
                </ul>
            </div>
        </div>

        <div id="karpeg" class="tab-content">
            <div class="content-header">
                <h2><i class="fas fa-id-card"></i> Kartu Pegawai (KARPEG) & KARIS/KARSU</h2>
                <p>Pengusulan pembuatan Kartu Identitas Pegawai atau Kartu Istri/Kartu Suami bagi ASN yang baru diangkat atau yang baru menikah.</p>
            </div>
            <div class="req-box">
                <div class="req-box-title"><i class="fas fa-clipboard-list"></i> Persyaratan Karis/Karsu</div>
                <ul class="req-list-items">
                    <li>Surat Pengantar dari Kepala Satker.</li>
                    <li>Mengisi Blangko Laporan Perkawinan Pertama / Janda Duda (LPP/LPJD).</li>
                    <li>Fotokopi SK CPNS dan SK PNS.</li>
                    <li>Fotokopi Buku Nikah (Legalisir KUA).</li>
                    <li>Pas Foto Suami/Istri ukuran 2x3 (3 lembar, latar bebas).</li>
                </ul>
            </div>
        </div>

    </main>

</section>

<script>
    // Fungsi Tab Switching Sederhana
    function bukaTab(event, namaTab) {
        // Hapus kelas active dari semua konten tab
        const kontenTabs = document.querySelectorAll(".tab-content");
        kontenTabs.forEach(tab => {
            tab.classList.remove("active");
        });

        // Hapus kelas active dari semua tombol
        const tombolTabs = document.querySelectorAll(".tab-btn");
        tombolTabs.forEach(tombol => {
            tombol.classList.remove("active");
        });

        // Tambahkan kelas active ke konten dan tombol yang diklik
        document.getElementById(namaTab).classList.add("active");
        event.currentTarget.classList.add("active");
    }
</script>

<?php include 'footer.php'; ?>