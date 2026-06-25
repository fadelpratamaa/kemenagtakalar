<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER TRANSPARANSI ==================== */
    .data-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 5vw, 65px) 0;
        background: linear-gradient(135deg, rgba(0, 51, 26, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: #ffffff;
        margin-bottom: 35px;
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.3);
    }
    .data-banner h2 { font-size: clamp(24px, 4vw, 36px); font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .data-banner p { font-size: 14px; color: rgba(255, 255, 255, 0.75); max-width: 650px; margin: 0 auto; font-weight: 500; line-height: 1.6; }

    /* ==================== 2. GRID METRIK UTAMA (ANGKA CEPAT) ==================== */
    .data-main-container { max-width: 1140px; margin: 0 auto 80px auto; padding: 0 20px; }
    
    .metric-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 35px; }
    .metric-card { background: var(--bg-card); border: 1px solid var(--border-color); padding: 25px 20px; border-radius: 18px; box-shadow: 0 10px 25px rgba(0,0,0,0.01); display: flex; align-items: center; gap: 20px; transition: transform 0.3s ease; }
    .metric-card:hover { transform: translateY(-4px); }
    
    .metric-icon-box { width: 54px; height: 54px; border-radius: 14px; background: rgba(0, 104, 55, 0.05); color: var(--primary-green); display: flex; align-items: center; justify-content: center; font-size: 22px; border: 1px solid rgba(0, 104, 55, 0.08); }
    .metric-info h3 { font-size: 24px; font-weight: 800; color: var(--text-main); line-height: 1.2; margin-bottom: 2px; }
    .metric-info p { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }

    /* ==================== 3. PANEL DUA KOLOM DATA GRAPH & BUDGET ==================== */
    .dashboard-split-row { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 25px; margin-bottom: 35px; }
    .dashboard-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.01); }
    .dashboard-card h4 { font-size: 16px; font-weight: 800; color: var(--text-main); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; text-transform: uppercase; letter-spacing: 0.3px; }
    .dashboard-card h4 i { color: var(--primary-green); }

    /* Data Progress Bar Visualizer */
    .progress-data-item { margin-bottom: 18px; }
    .progress-data-item:last-child { margin-bottom: 0; }
    .progress-label-flex { display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 6px; }
    .progress-bar-bg { width: 100%; height: 8px; background: var(--bg-light); border-radius: 10px; overflow: hidden; border: 1px solid var(--border-color); }
    .progress-bar-fill { height: 100%; background: linear-gradient(90deg, var(--primary-green), #00a859); border-radius: 10px; width: 0%; transition: width 1.5s cubic-bezier(0.1, 1, 0.1, 1); }

    /* Budget / DIPA Transparansi Row */
    .budget-row-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 15px; border-radius: 12px; background: var(--bg-light); border: 1px solid var(--border-color); margin-bottom: 10px; }
    .budget-row-item:last-child { margin-bottom: 0; }
    .budget-info h5 { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
    .budget-info span { font-size: 11px; color: var(--text-muted); font-weight: 600; }
    .budget-amount { font-size: 14px; font-weight: 800; color: #128c7e; background: rgba(37, 211, 102, 0.08); padding: 4px 12px; border-radius: 20px; border: 1px solid rgba(37, 211, 102, 0.12); }

    /* ==================== 4. DIREKTORI SEBARAN MASJID (SIMAS INTERAKTIF) ==================== */
    .simas-wrapper { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.01); }
    .simas-filter-flex { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
    .simas-select { flex: 1; min-width: 200px; padding: 12px 15px; border-radius: 10px; border: 1px solid var(--border-color); background: var(--bg-light); color: var(--text-main); font-size: 13.5px; font-weight: 600; outline: none; }
    .simas-select:focus { border-color: var(--primary-green); }
    
    .simas-table-responsive { overflow-x: auto; width: 100%; border-radius: 12px; border: 1px solid var(--border-color); }
    .simas-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; }
    .simas-table th { background: var(--bg-light); color: var(--text-main); padding: 15px; font-weight: 800; text-transform: uppercase; border-bottom: 2px solid var(--border-color); }
    .simas-table td { padding: 15px; color: var(--text-main); border-bottom: 1px solid var(--border-color); font-weight: 500; }
    .simas-table tr:last-child td { border-bottom: none; }
    .simas-table tr:hover td { background: rgba(0, 104, 55, 0.01); }
    
    .badge-simas-id { font-family: monospace; font-size: 11px; font-weight: 700; color: var(--primary-green); background: rgba(0, 104, 55, 0.06); padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(0, 104, 55, 0.1); }

    @media (max-width: 992px) {
        .dashboard-split-row { grid-template-columns: 1fr; }
    }
</style>

<!-- HERO DATA BANNER -->
<section class="data-banner">
    <h2>Dashboard Transparansi & Data Keagamaan</h2>
    <p>Penyajian keterbukaan data keagamaan makro serta informasi transparansi penyerapan alokasi DIPA anggaran secara berkala di wilayah Kabupaten Takalar.</p>
</section>

<!-- CONTAINER DATA UTAMA -->
<div class="data-main-container">

    <!-- 1. ROW METRIK ANGKA CEPAT -->
    <div class="metric-grid">
        <div class="metric-card">
            <div class="metric-icon-box"><i class="fas fa-mosque"></i></div>
            <div class="metric-info">
                <h3 id="m-masjid">0</h3>
                <p>Masjid Terdaftar</p>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon-box"><i class="fas fa-school"></i></div>
            <div class="metric-info">
                <h3 id="m-madrasah">0</h3>
                <p>Satker Madrasah</p>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon-box"><i class="fas fa-users"></i></div>
            <div class="metric-info">
                <h3 id="m-asn">0</h3>
                <p>Total Pegawai ASN</p>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon-box"><i class="fas fa-scroll"></i></div>
            <div class="metric-info">
                <h3 id="m-wakaf">0</h3>
                <p>Lokasi AIW Wakaf</p>
            </div>
        </div>
    </div>

    <!-- 2. PANEL DUA KOLOM: STATISTIK & KETERBUKAAN ANGGARAN -->
    <div class="dashboard-split-row">
        
        <!-- Kolom Kiri: Visualisasi Statistik Keagamaan -->
        <div class="dashboard-card">
            <h4><i class="fas fa-chart-bar"></i> Sebaran Data Pokok Urusan Keagamaan</h4>
            
            <div class="progress-data-item">
                <div class="progress-label-flex"><span>Tanah Wakaf Bersertifikat (Materi Sukses)</span><span>82%</span></div>
                <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="82%"></div></div>
            </div>

            <div class="progress-data-item">
                <div class="progress-label-flex"><span>Penyuluh Agama Islam PNS & Non-PNS</span><span>95%</span></div>
                <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="95%"></div></div>
            </div>

            <div class="progress-data-item">
                <div class="progress-label-flex"><span>KUA Kecamatan Terakreditasi Standar A</span><span>75%</span></div>
                <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="75%"></div></div>
            </div>

            <div class="progress-data-item">
                <div class="progress-label-flex"><span>Madrasah Terakreditasi Unggul (A)</span><span>68%</span></div>
                <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="68%"></div></div>
            </div>
        </div>

        <!-- Kolom Kanan: Transparansi Penggunaan DIPA Anggaran -->
        <div class="dashboard-card">
            <h4><i class="fas fa-wallet"></i> Keterbukaan Realisasi Anggaran DIPA</h4>
            
            <div class="budget-row-item">
                <div class="budget-info"><h5>Pemberdayaan Bimas Islam</h5><span>Realisasi Triwulan II</span></div>
                <div class="budget-amount">91.4%</div>
            </div>

            <div class="budget-row-item">
                <div class="budget-info"><h5>Dukungan Operasional Penmad</h5><span>Realisasi Triwulan II</span></div>
                <div class="budget-amount">88.2%</div>
            </div>

            <div class="budget-row-item">
                <div class="budget-info"><h5>Penyelenggaraan Haji (PHU)</h5><span>Realisasi Triwulan II</span></div>
                <div class="budget-amount">94.7%</div>
            </div>

            <div class="budget-row-item">
                <div class="budget-info"><h5>Sekretariat Jenderal & TU</h5><span>Realisasi Triwulan II</span></div>
                <div class="budget-amount">85.9%</div>
            </div>
        </div>

    </div>

    <!-- 3. DIREKTORI DATA SEBARAN MASJID KABUPATEN -->
    <div class="simas-wrapper">
        <h4 class="dashboard-card" style="padding:0; border:none; box-shadow:none; margin-bottom:20px;">
            <i class="fas fa-map-marked-alt"></i> Direktori Data Keagamaan Terbuka (Sistem Informasi Masjid)
        </h4>
        
        <!-- Filter Lokasi Kecamatan Interaktif -->
        <div class="simas-filter-flex">
            <select class="simas-select" id="filterKecamatanSimas" onchange="eksekusiFilterSimasManual()">
                <option value="all">-- Semua Kecamatan (Tampilkan Seluruh Data) --</option>
                <option value="Pattallassang">Kecamatan Pattallassang</option>
                <option value="Galesong">Kecamatan Galesong</option>
                <option value="Polongbangkeng">Kecamatan Polongbangkeng</option>
            </select>
        </div>

        <!-- Tabel Output Data SIMAS -->
        <div class="simas-table-responsive">
            <table class="simas-table">
                <thead>
                    <tr>
                        <th>No ID SIMAS</th>
                        <th>Nama Masjid / Rumah Ibadah</th>
                        <th>Tipologi Masjid</th>
                        <th>Kecamatan Wilayah</th>
                    </tr>
                </thead>
                <tbody id="bodyTabelSimas">
                    <tr data-kecamatan="Pattallassang">
                        <td><span class="badge-simas-id">01.2.23.13.01.00001</span></td>
                        <td style="font-weight: 700;">Masjid Agung Takalar</td>
                        <td>Masjid Agung Kabupaten</td>
                        <td>Pattallassang</td>
                    </tr>
                    <tr data-kecamatan="Galesong">
                        <td><span class="badge-simas-id">01.3.23.13.02.00045</span></td>
                        <td style="font-weight: 700;">Masjid Besar Karaeng Galesong</td>
                        <td>Masjid Besar Kecamatan</td>
                        <td>Galesong</td>
                    </tr>
                    <tr data-kecamatan="Polongbangkeng">
                        <td><span class="badge-simas-id">01.4.23.13.03.00122</span></td>
                        <td style="font-weight: 700;">Masjid Nurul Huda Palleko</td>
                        <td>Masjid Jami Pemukiman</td>
                        <td>Polongbangkeng</td>
                    </tr>
                    <tr data-kecamatan="Pattallassang">
                        <td><span class="badge-simas-id">01.4.23.13.01.00089</span></td>
                        <td style="font-weight: 700;">Masjid Babussalam Kalabbirang</td>
                        <td>Masjid Jami Pemukiman</td>
                        <td>Pattallassang</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- LOGIKA SCRIPT DASBOR UTAMA JAVASCRIPT ENGINE -->
<script>
    // 1. Fungsi Animasi Angka Cepat (Metrik Counter)
    function pemicuCounterDasbor(idElemen, targetNilai, durasiWaktu) {
        const obj = document.getElementById(idElemen);
        if(!obj) return;
        let waktuMulai = null;
        
        const langkahHitung = (waktuSatelit) => {
            if (!waktuMulai) waktuMulai = waktuSatelit;
            const progress = Math.min((waktuSatelit - waktuMulai) / durasiWaktu, 1);
            const nilaiSekarang = Math.floor(progress * targetNilai);
            obj.innerText = nilaiSekarang.toLocaleString('id-ID');
            if (progress < 1) {
                window.requestAnimationFrame(langkahHitung);
            }
        };
        window.requestAnimationFrame(langkahHitung);
    }

    // 2. Fungsi Animasi Grafik Bar Kemajuan (Progress Bar Fill)
    function renderGrafikDasborMulus() {
        const progressBars = document.querySelectorAll('.progress-bar-fill');
        progressBars.forEach(bar => {
            const targetLebar = bar.getAttribute('data-width');
            bar.style.width = targetLebar;
        });
    }

    // 3. Fungsi Filter Interaktif Tabel SIMAS Kecamatan
    function eksekusiFilterSimasManual() {
        const pilihanKecamatan = document.getElementById('filterKecamatanSimas').value;
        const rows = document.querySelectorAll('#bodyTabelSimas tr');

        rows.forEach(row => {
            const kecamatanAtribut = row.getAttribute('data-kecamatan');
            if (pilihanKecamatan === 'all' || kecamatanAtribut === pilihanKecamatan) {
                row.style.display = ''; // Munculkan baris tabel
            } else {
                row.style.display = 'none'; // Sembunyikan baris tabel
            }
        });
    }

    // Inisialisasi Seluruh Animasi Saat Dokumen Selesai Dimuat Browser
    document.addEventListener("DOMContentLoaded", () => {
        // Jalankan animasi angka numerik untuk data statistik makro Takalar
        pemicuCounterDasbor("m-masjid", 412, 1500);
        pemicuCounterDasbor("m-madrasah", 86, 1700);
        pemicuCounterDasbor("m-asn", 523, 1900);
        pemicuCounterDasbor("m-wakaf", 1104, 2100);

        // Berikan delay waktu tipis agar transisi pengisian grafik batang kelihatan dramatis & premium
        setTimeout(renderGrafikDasborMulus, 300);
    });
</script>

<?php include 'footer.php'; ?>