<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER KHAZANAH ==================== */
    .khazanah-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 5vw, 65px) 0;
        background: linear-gradient(135deg, rgba(0, 51, 26, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: #ffffff;
        margin-bottom: 35px;
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.3);
    }
    .khazanah-banner h2 { font-size: clamp(24px, 4vw, 36px); font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .khazanah-banner p { font-size: 14px; color: rgba(255, 255, 255, 0.75); max-width: 650px; margin: 0 auto; font-weight: 500; line-height: 1.6; }

    /* ==================== 2. CONTROL FILTER TABS ==================== */
    .khazanah-filter-container { display: flex; justify-content: center; gap: 12px; margin: 0 auto 40px auto; max-width: 800px; padding: 0 20px; flex-wrap: wrap; }
    .khazanah-btn-tab { background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-muted); padding: 10px 22px; border-radius: 30px; font-size: 12.5px; font-weight: 700; cursor: pointer; text-transform: uppercase; letter-spacing: 0.3px; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.01); }
    .khazanah-btn-tab:hover { color: var(--primary-green); background: rgba(0, 104, 55, 0.03); border-color: rgba(0, 104, 55, 0.15); }
    .khazanah-btn-tab.active { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #ffffff; border-color: var(--primary-green); box-shadow: 0 8px 20px rgba(0, 104, 55, 0.15); }

    /* ==================== 3. GRID SYSTEM KONTEN ==================== */
    .khazanah-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 25px; max-width: 1140px; margin: 0 auto 80px auto; padding: 0 20px; }
    
    /* Desain Kartu Premium Universal */
    .khazanah-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.015); display: flex; flex-direction: column; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
    .khazanah-card-body { padding: 25px; display: flex; flex-direction: column; justify-content: space-between; flex-grow: 1; }
    
    /* Bagian Atas Kartu (Meta & Tag) */
    .khazanah-meta-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .khazanah-badge-tag { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; padding: 4px 12px; border-radius: 20px; background: var(--bg-light); color: var(--text-muted); border: 1px solid var(--border-color); }
    .khazanah-date { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }

    /* Isi Teks */
    .khazanah-card-body h4 { font-size: 16px; font-weight: 800; color: var(--text-main); line-height: 1.4; margin-bottom: 10px; }
    .khazanah-card-body p { font-size: 13px; color: var(--text-muted); line-height: 1.6; text-align: justify; margin-bottom: 20px; }

    /* Tombol Aksi */
    .khazanah-action-btn { width: 100%; background: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main); padding: 12px 20px; border-radius: 12px; font-size: 12.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 8px; text-transform: uppercase; letter-spacing: 0.3px; cursor: pointer; transition: all 0.3s ease; }
    .khazanah-action-btn i { transition: transform 0.2s ease; }

    /* Hover States Animasi */
    .khazanah-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0, 104, 55, 0.05); border-color: rgba(0, 104, 55, 0.2); }
    .khazanah-card:hover .khazanah-action-btn { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #ffffff; border-color: var(--primary-green); box-shadow: 0 5px 15px rgba(0, 104, 55, 0.15); }
    .khazanah-card:hover .khazanah-action-btn i { transform: translateY(2px); }
    .khazanah-card:hover .khazanah-badge-tag { background: rgba(0, 104, 55, 0.05); color: var(--primary-green); border-color: rgba(0, 104, 55, 0.1); }

    /* Modifikasi Khusus Icon Unduhan */
    .khazanah-card:hover .btn-baca i { transform: translateX(4px); }

    [data-theme="dark"] .khazanah-badge-tag { background: #252525; }
</style>

<!-- HERO DIRECTORY BANNER -->
<section class="khazanah-banner">
    <h2>Pusat Edukasi & Khazanah Islam</h2>
    <p>Media literasi keagamaan interaktif persembahan Kantor Urusan Agama (KUA) dan Pokjaluh Kantor Kementerian Agama Kabupaten Takalar untuk umat.</p>
</section>

<!-- PANEL KONTROL FILTER KATEGORI -->
<div class="khazanah-filter-container">
    <button class="khazanah-btn-tab active" onclick="jalankanFilterKhazanah('all', this)"><i class="fas fa-layer-group"></i> Semua Khazanah</button>
    <button class="khazanah-btn-tab" onclick="jalankanFilterKhazanah('pranikah', this)"><i class="fas fa-heart"></i> Pojok Pranikah</button>
    <button class="khazanah-btn-tab" onclick="jalankanFilterKhazanah('khutbah', this)"><i class="fas fa-book-open"></i> Mimbar Khutbah</button>
    <button class="khazanah-btn-tab" onclick="jalankanFilterKhazanah('doa', this)"><i class="fas fa-hands-asl-interpreting"></i> Doa & Dzikir</button>
</div>

<!-- GRID DATA KONTEN UTAMA -->
<div class="khazanah-grid" id="khazanahGridContainer">
    
    <!-- ==================== KELOMPOK 1: POJOK PRANIKAH ==================== -->
    <div class="khazanah-card" data-type="pranikah">
        <div class="khazanah-card-body">
            <div>
                <div class="khazanah-meta-row">
                    <span class="khazanah-badge-tag">Pojok Pranikah</span>
                    <span class="khazanah-date">Edukasi</span>
                </div>
                <h4>Membangun Fondasi Kokoh Keluarga Sakinah Pemula</h4>
                <p>Panduan praktis bagi pasangan milenial seputar manajemen konflik awal pernikahan, pembagian peran rumah tangga syar'i, serta pentingnya keterbukaan finansial.</p>
            </div>
            <button type="button" class="khazanah-action-btn btn-baca" onclick="alert('Membuka artikel: Fondasi Keluarga Sakinah');">Baca Artikel <i class="fas fa-arrow-right"></i></button>
        </div>
    </div>

    <div class="khazanah-card" data-type="pranikah">
        <div class="khazanah-card-body">
            <div>
                <div class="khazanah-meta-row">
                    <span class="khazanah-badge-tag">Pojok Pranikah</span>
                    <span class="khazanah-date">Tips UX</span>
                </div>
                <h4>Pentingnya Menekan Angka Pernikahan Dini di Daerah</h4>
                <p>Ulasan komprehensif mengenai dampak psikologis, ekonomi, dan kesehatan reproduksi akibat pernikahan usia dini serta peran krusial KUA dalam penyuluhan sekolah.</p>
            </div>
            <button type="button" class="khazanah-action-btn btn-baca" onclick="alert('Membuka artikel: Cegah Pernikahan Dini');">Baca Artikel <i class="fas fa-arrow-right"></i></button>
        </div>
    </div>

    <!-- ==================== KELOMPOK 2: MIMBAR KHUTBAH ==================== -->
    <div class="khazanah-card" data-type="khutbah">
        <div class="khazanah-card-body">
            <div>
                <div class="khazanah-meta-row">
                    <span class="khazanah-badge-tag">Mimbar Khutbah</span>
                    <span class="khazanah-date">PDF • 1.1 MB</span>
                </div>
                <h4>Naskah Khutbah: Menjaga Ukhuwah di Tengah Keberagaman</h4>
                <p>Materi khutbah jumat resmi durasi 15 menit dengan fokus dalil Al-Quran seputar toleransi beragama dan penguatan persaudaraan kebangsaan (Wathaniyah).</p>
            </div>
            <button type="button" class="khazanah-action-btn" onclick="alert('Mengunduh Berkas PDF Naskah Khutbah Ukhuwah...');"><i class="fas fa-cloud-download-alt"></i> Unduh Naskah</button>
        </div>
    </div>

    <div class="khazanah-card" data-type="khutbah">
        <div class="khazanah-card-body">
            <div>
                <div class="khazanah-meta-row">
                    <span class="khazanah-badge-tag">Mimbar Khutbah</span>
                    <span class="khazanah-date">PDF • 950 KB</span>
                </div>
                <h4>Naskah Khutbah: Urgensi Mencari Rezeki Halal dan Berkah</h4>
                <p>Materi khutbah bertema ekonomi syariah, bahaya laten transaksi riba pada kehidupan keluarga, dan konsep ikhtiar profesional berlandaskan ketakwaan.</p>
            </div>
            <button type="button" class="khazanah-action-btn" onclick="alert('Mengunduh Berkas PDF Naskah Khutbah Rezeki Halal...');"><i class="fas fa-cloud-download-alt"></i> Unduh Naskah</button>
        </div>
    </div>

    <!-- ==================== KELOMPOK 3: DOA & DZIKIR ==================== -->
    <div class="khazanah-card" data-type="doa">
        <div class="khazanah-card-body">
            <div>
                <div class="khazanah-meta-row">
                    <span class="khazanah-badge-tag">Doa & Dzikir</span>
                    <span class="khazanah-date">Resmi Instansi</span>
                </div>
                <h4>Susunan Teks Doa Pembuka Acara Resmi Kedinasan</h4>
                <p>Kumpulan susunan teks doa formal bahasa arab-indonesia standar protokoler negara untuk kegiatan pembukaan raker, seminar nasional, maupun pelantikan pejabat.</p>
            </div>
            <button type="button" class="khazanah-action-btn btn-baca" onclick="alert('Menampilkan Teks Doa Kedinasan');">Lihat Teks Doa <i class="fas fa-arrow-right"></i></button>
        </div>
    </div>

    <div class="khazanah-card" data-type="doa">
        <div class="khazanah-card-body">
            <div>
                <div class="khazanah-meta-row">
                    <span class="khazanah-badge-tag">Doa & Dzikir</span>
                    <span class="khazanah-date">Tuntunan</span>
                </div>
                <h4>Bacaan Dzikir Pagi dan Petang Sesuai Sunnah Shahih</h4>
                <p>Panduan wirid harian ringkas Al-Ma'tsurat pelindung diri pagi dan sore hari lengkap dengan transliterasi latin serta faedah keutamaan membacanya.</p>
            </div>
            <button type="button" class="khazanah-action-btn btn-baca" onclick="alert('Menampilkan Teks Tuntunan Dzikir');">Lihat Teks Doa <i class="fas fa-arrow-right"></i></button>
        </div>
    </div>

</div>

<!-- LOGIKA SCRIPT ENGINE FILTER KONTEN KHAZANAH -->
<script>
    function jalankanFilterKhazanah(kategoriTarget, elemenTombolKlik) {
        // 1. Ganti status tombol tab aktif secara dinamis
        document.querySelectorAll('.khazanah-btn-tab').forEach(btn => btn.classList.remove('active'));
        elemenTombolKlik.classList.add('active');

        // 2. Ambil seluruh elemen kartu khazanah di layar
        const cards = document.querySelectorAll('.khazanah-card');
        
        cards.forEach(card => {
            const tipeKartu = card.getAttribute('data-type');
            
            // 3. Eksekusi logika pencocokan kategori adopsi filter
            if(kategoriTarget === 'all' || tipeKartu === kategoriTarget) {
                card.style.display = 'flex'; // Tampilkan kembali kartu
            } else {
                card.style.display = 'none'; // Sembunyikan kartu dari monitor
            }
        });
    }
</script>

<?php include 'footer.php'; ?>