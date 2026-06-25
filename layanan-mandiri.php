<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER LAYANAN MANDIRI ==================== */
    .mandiri-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 5vw, 65px) 0;
        background: linear-gradient(135deg, rgba(0, 51, 26, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: #ffffff;
        margin-bottom: 35px;
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.3);
    }
    .mandiri-banner h2 { font-size: clamp(24px, 4vw, 36px); font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .mandiri-banner p { font-size: 14px; color: rgba(255, 255, 255, 0.75); max-width: 650px; margin: 0 auto; font-weight: 500; line-height: 1.6; }

    /* ==================== 2. TABS NAVIGATION CONTROL ==================== */
    .mandiri-tabs-container { display: flex; justify-content: center; gap: 12px; margin: 0 auto 40px auto; max-width: 800px; padding: 0 20px; flex-wrap: wrap; }
    .mandiri-btn-tab { background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-muted); padding: 12px 24px; border-radius: 30px; font-size: 13px; font-weight: 700; cursor: pointer; text-transform: uppercase; letter-spacing: 0.3px; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.01); }
    .mandiri-btn-tab:hover { color: var(--primary-green); background: rgba(0, 104, 55, 0.03); border-color: rgba(0, 104, 55, 0.15); }
    .mandiri-btn-tab.active { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #ffffff; border-color: var(--primary-green); box-shadow: 0 8px 20px rgba(0, 104, 55, 0.15); }

    /* ==================== 3. PANEL DISPLAY PANES ==================== */
    .mandiri-panel-pane { display: none; max-width: 1140px; margin: 0 auto 80px auto; padding: 0 20px; animation: fadeInMandiri 0.4s ease forwards; }
    .mandiri-panel-pane.active { display: block; }
    
    .mandiri-card-box { background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.01); margin-bottom: 25px; }
    .mandiri-title-row { font-size: 18px; font-weight: 800; color: var(--text-main); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid var(--border-color); padding-bottom: 10px; text-transform: uppercase; }
    .mandiri-title-row span i { color: var(--primary-green); margin-right: 8px; }

    /* ==================== TAB A: KALENDER & PUASA SUNNAH ==================== */
    .puasa-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 15px; }
    .puasa-card { background: var(--bg-light); border: 1px solid var(--border-color); border-radius: 14px; padding: 20px; display: flex; align-items: center; gap: 15px; }
    .puasa-icon { width: 44px; height: 44px; border-radius: 50%; background: rgba(254, 192, 19, 0.1); color: #cfa002; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .puasa-info h5 { font-size: 14px; font-weight: 800; color: var(--text-main); margin-bottom: 4px; }
    .puasa-info p { font-size: 12px; color: var(--text-muted); font-weight: 600; }
    .btn-download-pdf { background: rgba(0, 104, 55, 0.06); color: var(--primary-green); border: 1px solid rgba(0, 104, 55, 0.1); padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.3s; text-transform: uppercase; }
    .btn-download-pdf:hover { background: var(--primary-green); color: white; }

    /* ==================== TAB B: ESTIMASI PORSI HAJI ==================== */
    .haji-search-box { max-width: 550px; margin: 25px auto; background: var(--bg-light); border: 1px solid var(--border-color); padding: 6px 8px; border-radius: 50px; display: flex; align-items: center; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); }
    .haji-search-box input { flex: 1; border: none; outline: none; padding: 10px 15px; font-size: 14px; color: var(--text-main); background: transparent; }
    .haji-search-box button { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: white; border: none; padding: 10px 24px; border-radius: 50px; font-weight: 700; font-size: 12.5px; cursor: pointer; text-transform: uppercase; }
    .haji-result-wrapper { max-width: 550px; margin: 20px auto 0 auto; border: 1px solid var(--border-color); border-radius: 14px; background: rgba(0, 104, 55, 0.01); padding: 20px; display: none; animation: fadeInMandiri 0.3s ease; }
    .haji-result-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed var(--border-color); font-size: 13.5px; font-weight: 600; }
    .haji-result-item:last-child { border-bottom: none; }
    .haji-result-item span:first-child { color: var(--text-muted); }
    .haji-result-item span:last-child { color: var(--text-main); font-weight: 800; }

    /* ==================== TAB C: KONTAK KUA KECAMATAN ==================== */
    .kua-list-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
    .kua-contact-card { background: var(--bg-light); border: 1px solid var(--border-color); border-radius: 16px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; gap: 15px; transition: border 0.3s; }
    .kua-contact-card:hover { border-color: rgba(0, 104, 55, 0.2); }
    .kua-meta-title h4 { font-size: 15px; font-weight: 800; color: var(--text-main); margin-bottom: 4px; }
    .kua-meta-title p { font-size: 12px; color: var(--text-muted); font-weight: 500; display: flex; align-items: center; gap: 5px; }
    .kua-call-btn { background: #25d366; color: white; border: none; padding: 10px 15px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; transition: opacity 0.3s; }
    .kua-call-btn:hover { opacity: 0.9; }

    @keyframes fadeInMandiri { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<!-- HERO MANDIRI BANNER -->
<section class="mandiri-banner">
    <h2>Layanan Mandiri Umat</h2>
    <p>Akses fitur pelayanan umat mandiri untuk pengecekan porsi haji, kalender penanggalan hijriah, serta pusat panggilan darurat KUA Kecamatan se-Kabupaten Takalar.</p>
</section>

<!-- NAVIGATION TABS CONTROL PANEL -->
<div class="mandiri-tabs-container">
    <button class="mandiri-btn-tab active" onclick="switchMandiriPane('kalender', this)"><i class="far fa-calendar-alt"></i> Penanggalan & Puasa</button>
    <button class="mandiri-btn-tab" onclick="switchMandiriPane('haji', this)"><i class="fas fa-kaaba"></i> Estimasi Keberangkatan Haji</button>
    <button class="mandiri-btn-tab" onclick="switchMandiriPane('kua', this)"><i class="fas fa-phone-alt"></i> Kontak Darurat KUA</button>
</div>

<!-- ==================== PANE 1: KALENDER & PUASA ==================== -->
<div class="mandiri-panel-pane active" id="pane-kalender">
    <div class="mandiri-card-box">
        <div class="mandiri-title-row">
            <span><i class="fas fa-moon"></i> Kalender Hijriah & Jadwal Puasa Sunnah Terpadu</span>
            <button class="btn-download-pdf" onclick="alert('Mengunduh Kalender Keagamaan Resmi format PDF...');"><i class="fas fa-download"></i> Cetak Jadwal</button>
        </div>
        <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">
            Berikut adalah kalender panduan ibadah penanggalan bulan Hijriah serta pengingat puasa sunnah terdekat untuk wilayah Kabupaten Takalar dan sekitarnya:
        </p>
        
        <div class="puasa-grid">
            <div class="puasa-card">
                <div class="puasa-icon"><i class="fas fa-circle"></i></div>
                <div class="puasa-info"><h5>Puasa Sunnah Ayyamul Bidh</h5><p>Setiap Tanggal 13, 14, 15 Bulan Hijriah</p></div>
            </div>
            <div class="puasa-card">
                <div class="puasa-icon"><i class="fas fa-sync"></i></div>
                <div class="puasa-info"><h5>Puasa Sunnah Senin - Kamis</h5><p>Rutinitas Mingguan Umat Muslim</p></div>
            </div>
            <div class="puasa-card">
                <div class="puasa-icon"><i class="fas fa-star-and-crescent"></i></div>
                <div class="puasa-info"><h5>Puasa Sunnah Arafah & Tarwiyah</h5><p>9 Dzulhijjah (Menjelang Hari Raya Idul Adha)</p></div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== PANE 2: ESTIMASI HAJI ==================== -->
<div class="mandiri-panel-pane" id="pane-haji">
    <div class="mandiri-card-box">
        <div class="mandiri-title-row">
            <span><i class="fas fa-search-dollar"></i> Cek Perkiraan Keberangkatan Haji Reguler</span>
        </div>
        <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; text-align: center;">
            Silakan masukkan **10 Digit Nomor Porsi Haji** Anda yang tercantum pada berkas setoran awal BPIH dari Bank Komersial Syariah untuk melihat kalkulasi jadwal antrean siskohat.
        </p>
        
        <form id="formCekHaji" onsubmit="eksekusiLookupHajiMandiri(event)">
            <div class="haji-search-box">
                <input type="text" id="inputPorsiHaji" placeholder="Contoh: 2300123456" maxlength="10" minlength="10" required pattern="\d*">
                <button type="submit"><i class="fas fa-search"></i> Cek Porsi</button>
            </div>
        </form>

        <!-- Hasil Pencarian Konten (Hidden Awal) -->
        <div class="haji-result-wrapper" id="boxHasilHaji">
            <div class="haji-result-item"><span>Nomor Porsi</span><span id="res-porsi">-</span></div>
            <div class="haji-result-item"><span>Nama Jemaah</span><span id="res-nama">-</span></div>
            <div class="haji-result-item"><span>Kabupaten Asal</span><span>KAB. TAKALAR</span></div>
            <div class="haji-result-item"><span>Estimasi Keberangkatan</span><span style="color: #cfa002;" id="res-tahun">-</span></div>
            <div class="haji-result-item"><span>Status Kuota</span><span style="color: #128c7e;"><i class="fas fa-check-circle"></i> Kuota Aman</span></div>
        </div>
    </div>
</div>

<!-- ==================== PANE 3: KONTAK KUA KECAMATAN ==================== -->
<div class="mandiri-panel-pane" id="pane-kua">
    <div class="mandiri-card-box" style="box-shadow:none; padding:0; background:transparent; border:none;">
        <div class="kua-list-grid">
            
            <!-- KUA 1 -->
            <div class="kua-contact-card">
                <div class="kua-meta-title">
                    <h4>KUA Kecamatan Pattallassang</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Pusat Kota, Pattallassang, Takalar</p>
                </div>
                <a href="https://wa.me/6281234567890" target="_blank" class="kua-call-btn"><i class="fab fa-whatsapp"></i> Hubungi KUA Pattallassang</a>
            </div>

            <!-- KUA 2 -->
            <div class="kua-contact-card">
                <div class="kua-meta-title">
                    <h4>KUA Kecamatan Galesong</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Poros Galesong, Takalar</p>
                </div>
                <a href="https://wa.me/6281234567891" target="_blank" class="kua-call-btn"><i class="fab fa-whatsapp"></i> Hubungi KUA Galesong</a>
            </div>

            <!-- KUA 3 -->
            <div class="kua-contact-card">
                <div class="kua-meta-title">
                    <h4>KUA Kecamatan Polongbangkeng Utara</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Kel. Palleko, Polut, Takalar</p>
                </div>
                <a href="https://wa.me/6281234567892" target="_blank" class="kua-call-btn"><i class="fab fa-whatsapp"></i> Hubungi KUA Polut</a>
            </div>

            <!-- KUA 4 -->
            <div class="kua-contact-card">
                <div class="kua-meta-title">
                    <h4>KUA Kecamatan Mappakasunggu</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Wilayah Pesisir, Mappakasunggu, Takalar</p>
                </div>
                <a href="https://wa.me/6281234567893" target="_blank" class="kua-call-btn"><i class="fab fa-whatsapp"></i> Hubungi KUA Mappakasunggu</a>
            </div>

        </div>
    </div>
</div>

<!-- LOGIKA SCRIPT INTEGRATED ENGINE -->
<script>
    // 1. Fungsi Switch Konten Tab Menu Mandiri
    function switchMandiriPane(paneId, elemenTombol) {
        document.querySelectorAll('.mandiri-btn-tab').forEach(btn => btn.classList.remove('active'));
        elemenTombol.classList.add('active');

        document.querySelectorAll('.mandiri-panel-pane').forEach(pane => pane.classList.remove('active'));
        document.getElementById('pane-' + paneId).classList.add('active');
    }

    // 2. Fungsi Engine Lookup Porsi Siskohat Haji (Simulasi Sisi Klien)
    function eksekusiLookupHajiMandiri(event) {
        event.preventDefault();
        
        const porsiInput = document.getElementById('inputPorsiHaji').value.trim();
        const boxHasil = document.getElementById('boxHasilHaji');

        // Proteksi validasi jumlah angka
        if(porsiInput.length !== 10) {
            alert("Nomor porsi haji wajib berjumlah tepat 10 digit.");
            return;
        }

        // Simulasi hitung algoritma antrean haji Sulsel (Siskohat Simulator)
        document.getElementById('res-porsi').innerText = porsiInput;
        document.getElementById('res-nama').innerText = "JEMAAH CALON HAJI TAKALAR";
        
        // Simulasi tahun keberangkatan dinamis berbasis angka buntut nomor porsi
        const hitungTahunDinamis = 2030 + parseInt(porsiInput.charAt(9));
        document.getElementById('res-tahun').innerText = hitungTahunDinamis + " Masehi / " + (hitungTahunDinamis - 579) + " Hijriah";

        // Tampilkan kotak output hasil kalkulasi ke layar jemaah
        boxHasil.style.display = 'block';
    }
</script>

<?php include 'footer.php'; ?>