<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER DIR-SERVICES ==================== */
    .service-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 5vw, 65px) 0;
        background: linear-gradient(135deg, rgba(0, 77, 40, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: #ffffff;
        margin-bottom: 35px;
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.2);
    }
    .service-banner h2 { font-size: clamp(24px, 4vw, 36px); font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .service-banner p { font-size: 14px; color: rgba(255, 255, 255, 0.75); max-width: 700px; margin: 0 auto; font-weight: 500; }

    /* ==================== 2. LAYOUT UTAMA DUA KOLOM ==================== */
    .service-master-container { max-width: 1240px; margin: 0 auto 80px auto; padding: 0 20px; display: grid; grid-template-columns: 280px 1fr; gap: 30px; }
    
    /* Menu Navigasi Samping (Sidebar) */
    .service-sidebar { position: sticky; top: 90px; background: var(--bg-card); border: 1px solid var(--border-color); padding: 20px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.01); display: flex; flex-direction: column; gap: 8px; height: fit-content; }
    .side-nav-btn { background: transparent; border: none; text-align: left; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 700; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
    .side-nav-btn i { font-size: 14px; width: 20px; text-align: center; }
    .side-nav-btn:hover, .side-nav-btn.active { background: rgba(0, 104, 55, 0.05); color: var(--primary-green); }
    .side-nav-btn.active { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #ffffff; box-shadow: 0 8px 20px rgba(0, 104, 55, 0.15); }

    /* Kolom Utama Konten */
    .service-content-pane { display: none; animation: fadeInService 0.4s ease forwards; }
    .service-content-pane.active { display: block; }
    
    .pane-title { font-size: 20px; font-weight: 800; color: var(--text-main); margin-bottom: 20px; border-bottom: 3px solid var(--border-color); padding-bottom: 8px; display: flex; align-items: center; gap: 10px; }
    .pane-title i { color: var(--primary-green); }

    /* ==================== 3. SMART ACCORDION SYSTEM ==================== */
    .accordion-item { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; margin-bottom: 12px; overflow: hidden; transition: all 0.3s ease; }
    
    /* Tombol Pemicu Accordion */
    .accordion-trigger { width: 100%; background: transparent; border: none; padding: 18px 20px; text-align: left; font-size: 14.5px; font-weight: 700; color: var(--text-main); cursor: pointer; display: flex; justify-content: space-between; align-items: center; gap: 15px; }
    .accordion-trigger .title-flex { display: flex; align-items: center; gap: 12px; }
    .accordion-trigger .title-flex .srv-number { background: var(--bg-light); color: var(--text-muted); font-size: 11px; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 1px solid var(--border-color); }
    .accordion-trigger .chevron-icon { font-size: 12px; color: var(--text-muted); transition: transform 0.3s ease; }
    
    /* Panel Konten SOP */
    .accordion-content { max-height: 0; opacity: 0; pointer-events: none; transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1); background: rgba(0, 104, 55, 0.01); border-top: 1px solid transparent; }
    .accordion-inner-body { padding: 25px 20px; }

    /* Komponen Aktif */
    .accordion-item.open { border-color: rgba(0, 104, 55, 0.25); box-shadow: 0 8px 25px rgba(0, 104, 55, 0.04); }
    .accordion-item.open .accordion-trigger { color: var(--primary-green); }
    .accordion-item.open .accordion-trigger .srv-number { background: var(--primary-green); color: #ffffff; border-color: var(--primary-green); }
    .accordion-item.open .accordion-trigger .chevron-icon { transform: rotate(180deg); color: var(--primary-green); }
    .accordion-item.open .accordion-content { max-height: 1000px; opacity: 1; pointer-events: auto; border-color: var(--border-color); }

    /* ==================== 4. DESAIN TAMPILAN SOP DI DALAM ACCORDION ==================== */
    .sop-badge-row { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
    .sop-badge { font-size: 11px; font-weight: 700; padding: 5px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.3px; display: inline-flex; align-items: center; gap: 6px; }
    .sop-badge.biaya { background: rgba(37, 211, 102, 0.08); color: #128c7e; border: 1px solid rgba(37, 211, 102, 0.15); }
    .sop-badge.waktu { background: rgba(52, 152, 219, 0.08); color: #2980b9; border: 1px solid rgba(52, 152, 219, 0.15); }
    .sop-badge.output { background: rgba(241, 196, 15, 0.08); color: #b78a00; border: 1px solid rgba(241, 196, 15, 0.15); }

    /* Garis Alur Langkah */
    .sop-timeline { position: relative; padding-left: 25px; border-left: 2px dashed var(--border-color); margin-left: 10px; margin-top: 15px; }
    .sop-step { position: relative; margin-bottom: 20px; }
    .sop-step:last-child { margin-bottom: 0; }
    .sop-step::before { content: ''; position: absolute; left: -32px; top: 3px; width: 12px; height: 12px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--primary-green); }
    .sop-step h5 { font-size: 13.5px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
    .sop-step p { font-size: 12.5px; color: var(--text-muted); line-height: 1.5; }

    @keyframes fadeInService { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    /* ==================== SCREEN RESPONSIVE MOBILE ==================== */
    @media (max-width: 992px) {
        .service-master-container { grid-template-columns: 1fr; }
        .service-sidebar { position: relative; top: 0; flex-direction: row; overflow-x: auto; padding: 10px; white-space: nowrap; -webkit-overflow-scrolling: touch; }
        .service-sidebar::-webkit-scrollbar { display: none; }
        .side-nav-btn { padding: 10px 16px; font-size: 12px; }
    }
</style>

<!-- HERO DIRECTORY BANNER -->
<section class="service-banner">
    <h2>Standar Pelayanan Publik</h2>
    <p>Komitmen Kemenag Kabupaten Takalar memberikan keterbukaan informasi mengenai syarat, alur, jangka waktu, dan biaya pelayanan bagi masyarakat.</p>
</section>

<!-- MASTER BODY GRID -->
<div class="service-master-container">
    
    <!-- SIDEBAR NAVIGASI KLUSTER LAYANAN -->
    <aside class="service-sidebar">
        <button class="side-nav-btn active" onclick="switchServicePane('bimas', this)"><i class="fas fa-ring"></i> Bimas Islam</button>
        <button class="side-nav-btn" onclick="switchServicePane('zawaf', this)"><i class="fas fa-mosque"></i> Zakat & Wakaf</button>
        <button class="side-nav-btn" onclick="switchServicePane('madrasah', this)"><i class="fas fa-school"></i> Madrasah</button>
        <button class="side-nav-btn" onclick="switchServicePane('pontren', this)"><i class="fas fa-book-reader"></i> PD Pontren</button>
        <button class="side-nav-btn" onclick="switchServicePane('setjen', this)"><i class="fas fa-id-card-alt"></i> Setjen & TU</button>
        <button class="side-nav-btn" onclick="switchServicePane('kepegawaian', this)"><i class="fas fa-users-cog"></i> Kepegawaian</button>
    </aside>

    <!-- AREA KONTEN UTAMA (PANE LAYANAN) -->
    <main style="min-width: 0;">

        <!-- ==================== 1. BIMAS ISLAM PANE ==================== -->
        <div class="service-content-pane active" id="pane-bimas">
            <h3 class="pane-title"><i class="fas fa-ring"></i> Bidang Bimbingan Masyarakat Islam</h3>
            
            <!-- Loop Item Layanan Bimas -->
            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">01</span> Layanan Pendaftaran Nikah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content">
                    <div class="accordion-inner-body">
                        <div class="sop-badge-row">
                            <span class="sop-badge biaya"><i class="fas fa-tags"></i> Rp 0,- (Di KUA) / Rp 600.000,- (Luar Kantor/Hari Libur)</span>
                            <span class="sop-badge waktu"><i class="fas fa-clock"></i> 10 Hari Kerja Sebelum Akad</span>
                            <span class="sop-badge output"><i class="fas fa-id-card"></i> Buku Nikah & Kartu Nikah Digital</span>
                        </div>
                        <div class="sop-timeline">
                            <div class="sop-step"><h5>Langkah 1: Pengajuan Online</h5><p>Calon pengantin mendaftar melalui aplikasi SIMKAH Kemenag secara mandiri.</p></div>
                            <div class="sop-step"><h5>Langkah 2: Pemeriksaan Berkas</h5><p>Petugas KUA memverifikasi berkas fisik (Formulir N1-N4, KTP, KK, Surat Kesehatan Puskesmas).</p></div>
                            <div class="sop-step"><h5>Langkah 3: Pengumuman Kehendak Nikah</h5><p>KUA menempelkan pengumuman kehendak nikah selama 10 hari kerja.</p></div>
                            <div class="sop-step"><h5>Langkah 4: Akad & Pencatatan</h5><p>Pelaksanaan akad nikah dan penyerahan Buku Nikah sah seketika setelah ijab kabul.</p></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">02</span> Layanan Bimbingan Perkawinan</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><div class="sop-badge-row"><span class="sop-badge biaya"><i class="fas fa-tags"></i> Gratis (Rp 0,-)</span><span class="sop-badge waktu"><i class="fas fa-clock"></i> 2 Hari Pelaksanaan</span></div><p style="font-size: 13px; color: var(--text-muted);">Masyarakat mengikuti kursus pra-nikah di KUA Kecamatan untuk mendapatkan sertifikat kelayakan keluarga sakinah.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">03</span> Layanan Permohonan Surat Rekomendasi Perkawinan</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><div class="sop-badge-row"><span class="sop-badge biaya"><i class="fas fa-tags"></i> Gratis</span><span class="sop-badge waktu"><i class="fas fa-clock"></i> 1 Hari Kerja</span></div><p style="font-size: 13px; color: var(--text-muted);">Penerbitan surat keterangan rekomendasi bagi masyarakat Takalar yang ingin melangsungkan pernikahan di luar wilayah domisili asal.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">04</span> Layanan Permohonan Ikrar Masuk Islam</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><div class="sop-badge-row"><span class="sop-badge biaya"><i class="fas fa-tags"></i> Gratis</span><span class="sop-badge output"><i class="fas fa-certificate"></i> Sertifikat Mualaf Resmi</span></div><p style="font-size: 13px; color: var(--text-muted);">Prosedur penuntunan syahadat bagi warga negara yang memeluk agama islam secara sadar disertai penerbitan dokumen sertifikat mualaf.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">05</span> Layanan Permohonan Surat Keterangan Status Belum Menikah/Janda/Duda</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><div class="sop-badge-row"><span class="sop-badge biaya"><i class="fas fa-tags"></i> Gratis</span><span class="sop-badge waktu"><i class="fas fa-clock"></i> 1 Hari Kerja</span></div><p style="font-size: 13px; color: var(--text-muted);">Penerbitan surat validasi keabsahan status perkantoran individu untuk urusan administratif perbankan atau kedinasan sipil.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">06</span> Layanan Permohonan Duplikat Akta Nikah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Penerbitan pengganti buku nikah asli yang rusak akibat bencana alam atau hilang, dibuktikan dengan surat kehilangan kepolisian.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">07</span> Layanan Pencatatan Isbat Nikah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pencatatan legalitas pernikahan sirri yang telah mendapatkan amar putusan ketetapan sidang isbat Pengadilan Agama.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">08</span> Layanan Penerbitan Surat Keterangan Berwakil Wali</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberian kuasa wali nasab kepada wali hakim atau wali perwakilan apabila wali utama berhalangan hadir secara syar'i.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">09</span> Layanan Pembinaan Keluarga Sakinah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Layanan edukasi, konseling, dan pembekalan manajemen konflik rumah tangga bagi pasangan suami istri.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">10</span> Layanan Bimbingan Remaja Usia Sekolah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Program penyuluhan pencegahan pernikahan dini bagi siswa madrasah/sekolah umum di Kabupaten Takalar.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">11</span> Layanan Perbaikan dan Perubahan Data Nikah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Ralat penulisan nama, tanggal lahir, atau identitas salah pada buku nikah lama agar sinkron dengan KTP/Akte Kelahiran terbaru.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">12</span> Layanan Legalisasi Buku Nikah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengesahan fotokopi kutipan akta nikah untuk syarat kelengkapan pendaftaran kerja, sekolah, tunjangan anak, atau pengajuan visa.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">13</span> Layanan Pencatatan Laporan Nikah Luar Negeri</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Registrasi dan pelaporan surat nikah bagi WNI asal Takalar yang melangsungkan akad pernikahan di luar Indonesia.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">14</span> Layanan Penerbitan Surat Rekomendasi Layanan KUA</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Surat pengantar dinas resmi dari Kantor Kemenag Kabupaten guna kelancaran administrasi penugasan di tingkat KUA.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">15</span> Layanan Pelayanan Bimbingan dan Penerangan Agama Islam</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Akses konsultasi penyuluhan materi keagamaan bersama jajaran Pokjaluh (Kelompok Kerja Penyuluh Agama Islam).</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">16</span> Layanan Konsultasi Syariah/Konsultasi Keagamaan</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Penyelesaian problematika hukum fiqih kontemporer, penentuan hukum waris islam, serta konsultasi keagamaan umum.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">17</span> Layanan Konsultasi Perkawinan dan Keluarga Sakinah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Mediasi pra-perceraian dan bimbingan psikologi keluarga demi menekan angka perceraian di daerah.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">18</span> Layanan Izin Operasional Majelis Taklim</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Penerbitan Surat Keterangan Terdaftar (SKT) resmi bagi majelis taklim ibu-ibu/bapak-bapak di lingkungan pemukiman.</p></div></div>
            </div>
        </div>

        <!-- ==================== 2. ZAKAT & WAKAF PANE ==================== -->
        <div class="service-content-pane" id="pane-zawaf">
            <h3 class="pane-title"><i class="fas fa-mosque"></i> Bidang Pemberdayaan Zakat dan Wakaf</h3>
            
            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">19</span> Layanan Kalibrasi dan Pengukuran Arah Kiblat</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content">
                    <div class="accordion-inner-body">
                        <div class="sop-badge-row">
                            <span class="sop-badge biaya"><i class="fas fa-tags"></i> Gratis (Rp 0,-)</span>
                            <span class="sop-badge waktu"><i class="fas fa-clock"></i> 3 Hari Kerja</span>
                        </div>
                        <p style="font-size: 13px; color: var(--text-muted);">Penentuan arah kiblat akurat menggunakan teodolit satelit bagi masjid baru, mushollah perkantoran, atau pekarangan tanah pemakaman muslim.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">20</span> Layanan Surat Keterangan Terdaftar (SKT) Mesjid/Mushollah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberian nomor ID masjid nasional (SIMAS) sebagai identitas legalitas rumah ibadah umat islam.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">21</span> Layanan Rekomendasi Pendirian Rumah Ibadah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemeriksaan administrasi kerukunan antarumat beragama sebagai syarat pengurusan IMB rumah ibadah di FKUB.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">22</span> Layanan Rekomendasi Bantuan Mesjid / Mushollah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Verifikasi proposal permohonan dana stimulan pembangunan/renovasi masjid ke Kemenag Pusat atau Pemda.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">23</span> Layanan Pendaftaran Akta Ikrar Wakaf</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pencatatan legalitas penyerahan tanah milik pribadi kepada nazhir untuk fungsi sosial/keagamaan permanen di hadapan PPAIW.</p></div></div>
            </div>
        </div>

        <!-- ==================== 3. PENDIDIKAN MADRASAH PANE ==================== -->
        <div class="service-content-pane" id="pane-madrasah">
            <h3 class="pane-title"><i class="fas fa-school"></i> Bidang Pendidikan Madrasah</h3>
            
            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">24</span> Layanan Kelembagaan Madrasah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Tata kelola status akreditasi sekolah, struktur komite, serta sinkronisasi data pokok kelembagaan aplikasi EMIS.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">25</span> Layanan Izin Operasional Madrasah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Penerbitan surat izin pendirian bagi Yayasan Swasta yang ingin menyelenggarakan satuan pendidikan RA, MI, MTs, atau MA.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">26</span> Layanan Kurikulum Madrasah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Supervisi perangkat pembelajaran, kalender akademik lokal madrasah, serta administrasi ujian penilaian kelulusan.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">27</span> Layanan Sarpras Madrasah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengelolaan usulan bantuan rehabilitasi ruang kelas, laboratorium komputer, serta gedung SBSN madrasah negeri/swasta.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">28</span> Layanan BOS dan BOP Madrasah, RA, dan Pontren</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Verifikasi dokumen pencairan, pemantauan laporan SPJ, dan penyaluran dana Bantuan Operasional Sekolah.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">29</span> Layanan Sosialisasi Penyaluran PIP</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberian panduan pencairan dana Program Indonesia Pintar bagi siswa kurang mampu agar tepat sasaran.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">30</span> Layanan Pengesahan Ijazah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Legalisir salinan ijazah alumni madrasah yang telah tutup atau pengesahan ijazah luar daerah untuk kebutuhan pendaftaran.</p></div></div>
            </div>
        </div>

        <!-- ==================== 4. PONDOK PESANTREN (PD PONTREN) PANE ==================== -->
        <div class="service-content-pane" id="pane-pontren">
            <h3 class="pane-title"><i class="fas fa-book-reader"></i> Pendidikan Diniyah dan Pondok Pesantren</h3>
            
            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">31</span> Layanan Izin Operasional Lembaga MDT, TPQ, dan Pondok Pesantren</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Proses visitasi lapangan dan penerbitan Piagam Statistik Pesantren (PSP) serta izin operasional TPQ/MDT baru.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">32</span> Layanan Pencabutan Izin Operasional Lembaga MDT, TPQ, dan Pondok Pesantren</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberhentian hak operasional lembaga keagamaan apabila terbukti melanggar undang-undang atau non-aktif berturut-turut.</p></div></div>
            </div>
        </div>

        <!-- ==================== 5. SETJEN & UMUM PANE ==================== -->
        <div class="service-content-pane" id="pane-setjen">
            <h3 class="pane-title"><i class="fas fa-id-card-alt"></i> Sekretariat Jenderal, Humas & Umum</h3>
            
            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">33</span> Layanan Bantuan ORMAS</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Verifikasi berkas administrasi dan penerbitan surat rekomendasi bantuan dana hibah bagi Organisasi Kemasyarakatan Islam.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">34</span> Layanan Penerbitan Rekomendasi Magang dan Penelitian</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberian izin resmi riset skripsi/tesis mahasiswa di lingkungan kantor Kemenag, KUA, atau madrasah wilayah Takalar.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">35</span> Layanan Penerbitan Rekomendasi Study Luar Negeri</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Rekomendasi pemenuhan berkas beasiswa atau kuliah mandiri ke universitas internasional (seperti Al-Azhar Kairo).</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">36</span> Layanan Persuratan</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Penerimaan surat masuk umum dari instansi eksternal dan pengelolaan tata naskah dinas keluar lewat PTSP.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">37</span> Layanan Data dan Informasi</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pelayanan PPID (Pejabat Pengelola Informasi dan Dokumentasi) guna permohonan data publik berkala secara transparan.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">38</span> Layanan Permohonan Layanan DOA</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Disposisi petugas rohaniwan/pembaca doa resmi instansi untuk agenda upacara kenegaraan atau pembukaan seminar sektoral.</p></div></div>
            </div>
        </div>

        <!-- ==================== 6. KEPEGAWAIAN ASN PANE ==================== -->
        <div class="service-content-pane" id="pane-kepegawaian">
            <h3 class="pane-title"><i class="fas fa-users-cog"></i> Layanan Kepegawaian & Manajemen ASN</h3>
            
            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">39</span> Layanan Konsultasi Kepegawaian</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberian solusi administratif internal berkait pemetaan penugasan staf, angka kredit, dan info Simpeg.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">40</span> Layanan Cuti ASN</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemrosesan dokumen surat izin Cuti Tahunan, Cuti Melahirkan, Cuti Sakit, atau Cuti Alasan Penting bagi pegawai.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">41</span> Layanan Izin Belajar</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberian persetujuan menempuh pendidikan lanjutan tinggi di luar jam kerja dinas kantor tanpa meninggalkan tugas pokok.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">42</span> Layanan Kenaikan Pangkat</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengusulan kenaikan pangkat reguler maupun pilihan berkala (dua kali dalam setahun) ke BKN pusat.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">43</span> Layanan Mutasi Pegawai</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Prosedur pengurusan pindah tugas mengajar guru atau staf tata usaha antar-satker lingkungan internal Kemenag.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">44</span> Layanan Pencantuman Gelar</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Legalitas pencatatan ijazah kelulusan akademis baru (S2/S3) ke dalam profil database dokumen database kepegawaian negara.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">45</span> Layanan Pendidikan dan Pelatihan ASN</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengiriman perwakilan penugasan pegawai untuk mengikuti diklat teknis fungsional ke Balai Diklat Keagamaan.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">46</span> Layanan Pengangkatan CPNS menjadi PNS</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengurusan SK 100% setelah memenuhi syarat kelulusan pelatihan dasar (Latsar) dan tes kesehatan jasmani-rohani.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">47</span> Layanan Usul Satya Lencana ASN</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengajuan tanda kehormatan presiden bagi ASN dengan masa bakti loyalitas tanpa putus selama 10, 20, atau 30 tahun.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">48</span> Layanan Penyesuaian Ijazah</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pelaksanaan ujian penyesuaian pangkat bagi pegawai yang telah menuntaskan jenjang studi kuliah sarjana linier.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">49</span> Layanan Perpanjangan Tugas Belajar</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Disposisi permohonan tambahan durasi masa perkuliahan bagi penerima beasiswa penuh yang mengalami kendala teknis riset.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">50</span> Layanan Tugas Belajar</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pelepasan kedinasan sementara waktu bagi pegawai penerima program beasiswa studi formal penuh dari Kementerian.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">51</span> Layanan Usul Jabatan Fungsional</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pengusulan jenjang fungsional guru madrasah, penghulu KUA, penyuluh agama, maupun analis kebijakan kepegawaian.</p></div></div>
            </div>

            <div class="accordion-item">
                <button type="button" class="accordion-trigger" onclick="toggleAccordionEngine(this)">
                    <span class="title-flex"><span class="srv-number">52</span> Layanan Usul Pensiun dan BUP</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </button>
                <div class="accordion-content"><div class="accordion-inner-body"><p style="font-size: 13px; color: var(--text-muted);">Pemberkasan hak pensiun bagi ASN yang telah menyentuh Batas Usia Pensiun (BUP) agar pencairan Taspen lancar.</p></div></div>
            </div>
        </div>

    </main>
</div>

<!-- LOGIKA ENGINE INTERAKTIF JAVASCRIPT -->
<script>
    // 1. Fungsi Switch Menu Samping (Sidebar Tabs)
    function switchServicePane(targetPaneId, elemenTombol) {
        // Hapus status aktif tombol sidebar lama
        document.querySelectorAll('.side-nav-btn').forEach(btn => btn.classList.remove('active'));
        elemenTombol.classList.add('active');

        // Sembunyikan panel konten lama
        document.querySelectorAll('.service-content-pane').forEach(pane => pane.classList.remove('active'));
        
        // Tampilkan panel konten terpilih
        document.getElementById('pane-' + targetPaneId).classList.add('active');

        // Tutup semua accordion yang terbuka di seksi sebelumnya agar rapi
        document.querySelectorAll('.accordion-item').forEach(item => item.classList.remove('open'));
    }

    // 2. Fungsi Akordion Cerdas (Buka Tutup Alur Standar Pelayanan)
    function toggleAccordionEngine(elemenMekanik) {
        const komponenItem = elemenMekanik.parentElement;
        const statusSudahTerbuka = komponenItem.classList.contains('open');

        // Opsional: Tutup accordion lain dalam satu pane yang sedang terbuka (Efek Accordion Tunggal)
        const paneAktif = komponenItem.parentElement;
        paneAktif.querySelectorAll('.accordion-item').forEach(item => item.classList.remove('open'));

        // Jika sebelumnya belum terbuka, berikan kelas 'open' untuk memicu transisi CSS CSS3
        if (!statusSudahTerbuka) {
            komponenItem.classList.add('open');
        }
    }
</script>

<?php include 'footer.php'; ?>