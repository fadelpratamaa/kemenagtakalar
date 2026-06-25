<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO BANNER ZI ==================== */
    .zi-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 5vw, 65px) 0;
        background: linear-gradient(135deg, rgba(0, 51, 26, 0.95) 0%, rgba(15, 35, 20, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: var(--white);
        margin-bottom: 40px;
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.3);
    }
    .zi-banner h2 { font-size: clamp(24px, 4vw, 36px); color: #ffffff; margin-bottom: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; }
    .zi-badge-wbk { background: var(--secondary-yellow); color: var(--deep-dark); padding: 6px 16px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 15px; }

    /* ==================== 2. GRID KONTEN ZI ==================== */
    .zi-main-container { max-width: 1140px; margin: 0 auto 80px auto; padding: 0 20px; display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
    .zi-card-box { background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.01); margin-bottom: 25px; position: relative; overflow: hidden; }
    
    /* Maklumat Pelayanan Styling */
    .maklumat-wrapper { border: 4px double var(--primary-green); padding: 25px; border-radius: 12px; background: rgba(0, 104, 55, 0.01); text-align: center; position: relative; }
    .maklumat-wrapper i.fa-quote-left { font-size: 30px; color: rgba(0, 104, 55, 0.1); position: absolute; top: 15px; left: 20px; }
    .maklumat-title { font-family: 'Poppins', sans-serif; font-size: 18px; font-weight: 800; color: var(--primary-green); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; }
    .maklumat-text { font-size: 14.5px; font-weight: 600; line-height: 1.8; color: var(--text-main); font-style: italic; text-align: center; }

    /* ==================== 3. WIDGET SKM (SURVEI KEPUASAN) ==================== */
    .skm-emoticon-row { display: flex; justify-content: space-between; gap: 10px; margin: 20px 0; }
    .skm-btn { flex: 1; background: var(--bg-light); border: 1px solid var(--border-color); padding: 15px 10px; border-radius: 14px; cursor: pointer; text-align: center; transition: all 0.3s ease; }
    .skm-btn i { font-size: 26px; display: block; margin-bottom: 8px; transition: transform 0.2s; }
    .skm-btn span { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
    
    /* Emoticon Hover Colors */
    .skm-btn.emo-1:hover, .skm-btn.emo-1.active { background: rgba(37, 211, 102, 0.1); border-color: #25d366; color: #25d366; }
    .skm-btn.emo-2:hover, .skm-btn.emo-2.active { background: rgba(52, 152, 219, 0.1); border-color: #3498db; color: #3498db; }
    .skm-btn.emo-3:hover, .skm-btn.emo-3.active { background: rgba(241, 196, 15, 0.1); border-color: #f1c40f; color: #f1c40f; }
    .skm-btn.emo-4:hover, .skm-btn.emo-4.active { background: rgba(231, 76, 60, 0.1); border-color: #e74c3c; color: #e74c3c; }
    .skm-btn:hover i { transform: scale(1.2); }

    /* ==================== 4. FORMULIR WBS ANONIM ==================== */
    .wbs-form { display: flex; flex-direction: column; gap: 15px; margin-top: 15px; }
    .wbs-group { display: flex; flex-direction: column; gap: 5px; }
    .wbs-group label { font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-main); }
    .wbs-group input, .wbs-group textarea, .wbs-group select { padding: 12px 15px; border-radius: 10px; border: 1px solid var(--border-color); background: var(--bg-light); color: var(--text-main); font-size: 13.5px; outline: none; transition: border 0.3s; }
    .wbs-group input:focus, .wbs-group textarea:focus, .wbs-group select:focus { border-color: var(--primary-green); }
    .wbs-btn-submit { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; cursor: pointer; transition: opacity 0.3s; margin-top: 10px; }
    .wbs-btn-submit:hover { opacity: 0.9; }

    /* ==================== 5. DOWNLOAD HUB (SOP DOKUMEN) ==================== */
    .sop-list { display: flex; flex-direction: column; gap: 12px; }
    .sop-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; background: var(--bg-light); border: 1px solid var(--border-color); border-radius: 12px; transition: all 0.3s; }
    .sop-info { display: flex; align-items: center; gap: 12px; }
    .sop-info .icon-pdf { width: 38px; height: 38px; background: rgba(231, 76, 60, 0.1); color: #e74c3c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .sop-info h5 { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
    .sop-info span { font-size: 11px; color: var(--text-muted); }
    .btn-download-sop { width: 32px; height: 32px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-green); font-size: 12px; transition: all 0.3s; }
    .sop-item:hover { border-color: rgba(0, 104, 55, 0.2); transform: translateX(3px); }
    .sop-item:hover .btn-download-sop { background: var(--primary-green); color: white; border-color: var(--primary-green); }

    .section-title-zi { font-size: 18px; font-weight: 800; color: var(--text-main); margin-bottom: 15px; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px; }
    .section-title-zi i { color: var(--primary-green); }

    /* Alert Box Success */
    .alert-success-zi { background: rgba(37, 211, 102, 0.08); border: 1px solid #25d366; color: #128c7e; padding: 15px; border-radius: 12px; font-size: 13px; font-weight: 600; text-align: center; display: none; margin-top: 15px; }

    @media (max-width: 992px) {
        .zi-main-container { grid-template-columns: 1fr; }
    }
</style>

<section class="zi-banner">
    <div class="zi-badge-wbk"><i class="fas fa-shield-alt"></i> Menuju WBK / WBBM</div>
    <h2>Zona Integritas & Transparansi</h2>
    <div style="display: flex; justify-content: center; gap: 8px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.6);">
        <a href="index.php" style="color:inherit;">Beranda</a>
        <span>/</span>
        <span style="color: var(--secondary-yellow);">Zona Integritas</span>
    </div>
</section>

<div class="zi-main-container">
    
    <thoroughfare>
        <div class="zi-card-box">
            <h3 class="section-title-zi"><i class="fas fa-scroll"></i> Maklumat Pelayanan</h3>
            <div class="maklumat-wrapper">
                <i class="fas fa-quote-left"></i>
                <h4 class="maklumat-title">Janji Pelayanan Kami</h4>
                <p class="maklumat-text">
                    "Dengan ini, kami menyatakan sanggup menyelenggarakan pelayanan di Kantor Kementerian Agama Kabupaten Takalar sesuai dengan standar pelayanan yang telah ditetapkan, dan apabila tidak menepati janji, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku."
                </p>
            </div>
        </div>

        <div class="zi-card-box">
            <h3 class="section-title-zi"><i class="fas fa-user-secret"></i> WBS (Whistleblowing System Anonim)</h3>
            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">
                Menemukan indikasi pungli, gratifikasi, atau pelanggaran disiplin pada lingkungan kerja Kemenag Takalar? Laporkan secara aman melalui form di bawah ini. **Identitas IP dan Nama Anda dijamin 100% rahasia (Anonim)**.
            </p>
            
            <form class="wbs-form" id="formWbsAnonim" onsubmit="submitWbsCerdas(event)">
                <div class="wbs-grid-two" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 15px;">
                    <div class="wbs-group">
                        <label>Subjek / Jenis Pelanggaran</label>
                        <select id="wbsKategori" required>
                            <option value="">-- Pilih Jenis Pelanggaran --</option>
                            <option value="pungli">Indikasi Pungutan Liar (Pungli)</option>
                            <option value="gratifikasi">Permintaan Gratifikasi / Hadiah</option>
                            <option value="disiplin">Pelanggaran Disiplin ASN / KUA</option>
                            <option value="fasilitas">Penyalahgunaan Fasilitas Kantor</option>
                        </select>
                    </div>
                    <div class="wbs-group">
                        <label>Lokasi / Seksi Kejadian</label>
                        <input type="text" id="wbsLokasi" placeholder="Misal: KUA Kec. Galesong, Seksi Penmad" required>
                    </div>
                </div>

                <div class="wbs-group">
                    <label>Deskripsi Kronologi Kejadian</label>
                    <textarea id="wbsKronologi" rows="5" placeholder="Mohon ceritakan kronologi kejadian secara detail, mencakup waktu, tempat, dan oknum terkait..." required></textarea>
                </div>

                <button type="submit" class="wbs-btn-submit"><i class="fas fa-paper-plane"></i> Kirim Laporan Anonim</button>
            </form>
            <div class="alert-success-zi" id="alertWbsSuccess"><i class="fas fa-check-circle"></i> Laporan Anda berhasil dikirim dengan Nomor Tiket Rahasia: <strong id="wbsTicket">--</strong>. Terima kasih telah membantu menjaga integritas kami.</div>
        </div>
    </thoroughfare>

    <aside>
        <div class="zi-card-box" id="skmBoxContainer">
            <h3 class="section-title-zi"><i class="fas fa-poll"></i> Survei Kepuasan (SKM)</h3>
            <p style="font-size: 12.5px; color: var(--text-muted); line-height: 1.4;">
                Bagaimana penilaian Anda terhadap kualitas pelayanan publik digital Kemenag Takalar hari ini?
            </p>
            
            <div class="skm-emoticon-row">
                <button type="button" class="skm-btn emo-1" onclick="kirimSuaraSkm('Sangat Puas', this)"><i class="fas fa-laugh-beam"></i><span>S. Puas</span></button>
                <button type="button" class="skm-btn emo-2" onclick="kirimSuaraSkm('Puas', this)"><i class="fas fa-smile"></i><span>Puas</span></button>
                <button type="button" class="skm-btn emo-3" onclick="kirimSuaraSkm('Cukup', this)"><i class="fas fa-meh"></i><span>Cukup</span></button>
                <button type="button" class="skm-btn emo-4" onclick="kirimSuaraSkm('Kurang', this)"><i class="fas fa-frown"></i><span>Kurang</span></button>
            </div>
            <div class="alert-success-zi" id="alertSkmSuccess" style="margin-top: 0;"><i class="fas fa-heart"></i> Terima kasih atas partisipasi Anda!</div>
        </div>

        <div class="zi-card-box">
            <h3 class="section-title-zi"><i class="fas fa-cloud-download-alt"></i> Pusat Unduhan SOP</h3>
            <div class="sop-list">
                
                <a href="#" class="sop-item" onclick="event.preventDefault(); alert('Mengunduh SOP SIMKAH...');">
                    <div class="sop-info">
                        <div class="icon-pdf"><i class="far fa-file-pdf"></i></div>
                        <div>
                            <h5>SOP Pendaftaran Nikah</h5>
                            <span>Seksi Bimas Islam • 1.2 MB</span>
                        </div>
                    </div>
                    <div class="btn-download-sop"><i class="fas fa-download"></i></div>
                </a>

                <a href="#" class="sop-item" onclick="event.preventDefault(); alert('Mengunduh SOP Paspor...');">
                    <div class="sop-info">
                        <div class="icon-pdf"><i class="far fa-file-pdf"></i></div>
                        <div>
                            <h5>SOP Rekomendasi Paspor</h5>
                            <span>Subbagian PTSP • 850 KB</span>
                        </div>
                    </div>
                    <div class="btn-download-sop"><i class="fas fa-download"></i></div>
                </a>

                <a href="#" class="sop-item" onclick="event.preventDefault(); alert('Mengunduh SOP IJOP...');">
                    <div class="sop-info">
                        <div class="icon-pdf"><i class="far fa-file-pdf"></i></div>
                        <div>
                            <h5>SOP Izin Pondok Pesantren</h5>
                            <span>Seksi PD Pontren • 2.1 MB</span>
                        </div>
                    </div>
                    <div class="btn-download-sop"><i class="fas fa-download"></i></div>
                </a>

            </div>
        </div>
    </aside>

</div>

<script>
    // 1. Logika Engine Survei SKM Mandiri (Menyimpan Sementara di LocalStorage)
    function kirimSuaraSkm(pilihan, elemenTombol) {
        // Hapus kelas aktif dari semua tombol survei
        document.querySelectorAll('.skm-btn').forEach(btn => btn.classList.remove('active'));
        
        // Aktifkan visual tombol terpilih
        elemenTombol.classList.add('active');

        // Tarik data survei lama dari storage atau buat array baru
        let databaseSkm = JSON.parse(localStorage.getItem('kemenag_skm_votes')) || { 'Sangat Puas': 0, 'Puas': 0, 'Cukup': 0, 'Kurang': 0 };
        
        // Tambahkan satu poin pada pilihan user
        databaseSkm[pilihan] = (databaseSkm[pilihan] || 0) + 1;
        
        // Simpan kembali database hasil suara
        localStorage.setItem('kemenag_skm_votes', JSON.stringify(databaseSkm));

        // Munculkan alert box sukses dengan efek transisi halus
        const alertBox = document.getElementById('alertSkmSuccess');
        alertBox.style.display = 'block';

        // Kunci tombol agar user tidak melakukan voting berulang kali secara spam
        document.querySelectorAll('.skm-btn').forEach(btn => btn.disabled = true);
    }

    // 2. Logika Engine Pengiriman Laporan WBS Anonim
    function submitWbsCerdas(event) {
        event.preventDefault();

        // Ambil data nilai form inputan
        const kategori = document.getElementById('wbsKategori').value;
        const lokasi = document.getElementById('wbsLokasi').value;
        const kronologi = document.getElementById('wbsKronologi').value;

        // Bikin nomor generator tiket aduan secara acak (Simulasi Database Penomoran)
        const kodeAcakTiket = "WBS-" + Math.floor(100000 + Math.random() * 900000);

        const paketAduanBaru = {
            tiket: kodeAcakTiket,
            kategori: kategori,
            lokasi: lokasi,
            kronologi: kronologi,
            tanggalLapor: new Date()
        };

        // Simpan ke LocalStorage sebagai repository aduan lokal
        let listAduan = JSON.parse(localStorage.getItem('kemenag_wbs_reports')) || [];
        listAduan.push(paketAduanBaru);
        localStorage.setItem('kemenag_wbs_reports', JSON.stringify(listAduan));

        // Tampilkan notifikasi sukses di layar beserta nomor tiket aduannya
        document.getElementById('wbsTicket').innerText = kodeAcakTiket;
        document.getElementById('alertWbsSuccess').style.display = 'block';

        // Reset/Bersihkan form isian agar kosong kembali
        document.getElementById('formWbsAnonim').reset();
    }
</script>

<?php include 'footer.php'; ?>