<?php include 'header.php'; ?>

<style>
    /* ==================== 1. HERO DIRECTORY BANNER ==================== */
    .directory-banner {
        position: relative;
        padding: clamp(60px, 8vw, 110px) 0 clamp(40px, 5vw, 65px) 0;
        background: linear-gradient(135deg, rgba(0, 77, 40, 0.95) 0%, rgba(10, 25, 15, 0.98) 100%), 
                    url('https://kemenag.go.id/storage/archives/1715566904.jpeg') center/cover no-repeat;
        text-align: center;
        color: #ffffff;
        margin-bottom: 20px;
        box-shadow: inset 0 -10px 30px rgba(0,0,0,0.2);
    }
    .directory-banner h2 { font-size: clamp(26px, 4vw, 36px); font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .directory-banner p { font-size: 14px; color: rgba(255, 255, 255, 0.75); max-width: 700px; margin: 0 auto; font-weight: 500; line-height: 1.6; }

    /* ==================== 2. TABS NAVIGASI 3 KOLOM ==================== */
    .tab-control-wrapper { display: flex; justify-content: center; gap: 12px; margin: 35px auto; max-width: 750px; padding: 0 20px; flex-wrap: wrap; }
    .tab-btn { flex: 1; min-width: 180px; padding: 12px 22px; border-radius: 30px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-muted); font-size: 12.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; cursor: pointer; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    .tab-btn:hover { color: var(--primary-green); background: rgba(0, 104, 55, 0.03); border-color: rgba(0, 104, 55, 0.2); }
    .tab-btn.active { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #ffffff; border-color: var(--primary-green); box-shadow: 0 10px 20px rgba(0, 104, 55, 0.15); }

    /* ==================== 3. GRID & STRUKTUR KARTU PREMIUM ==================== */
    .directory-container { max-width: 1200px; margin: 0 auto 80px auto; padding: 0 20px; display: none; animation: fadeInPane 0.45s ease forwards; }
    .directory-container.active { display: block; }
    
    /* Layout Khusus Kepala Kantor */
    .leader-row { display: flex; justify-content: center; margin-bottom: 50px; }
    .leader-card { max-width: 400px; width: 100%; }

    /* Grid Standar Responsif */
    .directory-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
    
    /* Desain Kartu Glassmorphism Tipis */
    .profile-card-premium { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); display: flex; flex-direction: column; position: relative; }
    .profile-card-premium::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 85px; background: linear-gradient(135deg, rgba(0, 104, 55, 0.06) 0%, rgba(254, 192, 19, 0.04) 100%); z-index: 1; transition: all 0.4s ease; }
    
    /* Frame Foto Bulat */
    .avatar-wrapper { width: 120px; height: 120px; margin: 25px auto 15px auto; border-radius: 50%; padding: 5px; background: var(--bg-card); box-shadow: 0 8px 20px rgba(0,0,0,0.06); position: relative; z-index: 2; transition: all 0.4s ease; }
    .avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; background: #f5f5f5; }
    
    /* Detail Teks Konten */
    .profile-info { padding: 0 20px 25px 20px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
    .profile-info h4 { font-size: 15px; font-weight: 800; color: var(--text-main); line-height: 1.4; margin-bottom: 4px; }
    .profile-info .sub-text { font-size: 11px; color: var(--text-muted); font-weight: 600; letter-spacing: 0.5px; margin-bottom: 12px; }
    .profile-info .jabatan-badge { background: rgba(0, 104, 55, 0.06); color: var(--primary-green); padding: 6px 14px; border-radius: 30px; font-size: 11px; font-weight: 700; display: inline-block; margin-bottom: 18px; border: 1px solid rgba(0, 104, 55, 0.05); text-transform: uppercase; }
    
    /* Ruang Kontak/Tautan */
    .profile-contact-hub { border-top: 1px dashed var(--border-color); padding-top: 15px; display: flex; justify-content: center; gap: 15px; }
    .contact-icon-btn { width: 34px; height: 34px; border-radius: 50%; background: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-muted); display: flex; align-items: center; justify-content: center; font-size: 12px; transition: all 0.3s ease; }
    .contact-icon-btn:hover { color: white; transform: translateY(-2px); box-shadow: 0 5px 10px rgba(0,0,0,0.1); }
    .contact-icon-btn.btn-wa:hover { background: #25d366; border-color: #25d366; }
    .contact-icon-btn.btn-web:hover { background: var(--primary-green); border-color: var(--primary-green); }
    .contact-icon-btn.btn-maps:hover { background: #ea4335; border-color: #ea4335; }

    /* Hover Animasi Kartu */
    .profile-card-premium:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0, 104, 55, 0.06); border-color: rgba(0, 104, 55, 0.15); }
    .profile-card-premium:hover::before { height: 100%; background: linear-gradient(135deg, rgba(0, 51, 26, 0.01) 0%, rgba(0, 104, 55, 0.05) 100%); }
    .profile-card-premium:hover .avatar-wrapper { transform: scale(1.05); box-shadow: 0 10px 25px rgba(0, 104, 55, 0.15); }

    @keyframes fadeInPane { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
</style>

<section class="directory-banner">
    <h2>Direktori Pejabat, KUA & Madrasah</h2>
    <p>Informasi profil resmi jajaran pimpinan struktural Kantor Kemenag, Kepala Kantor Urusan Agama (KUA), serta Kepala Madrasah Negeri se-Kabupaten Takalar.</p>
</section>

<div class="tab-control-wrapper">
    <button class="tab-btn active" onclick="switchDirektoriTab('pejabat', this)"><i class="fas fa-user-tie"></i> Pejabat Kantor</button>
    <button class="tab-btn" onclick="switchDirektoriTab('kua', this)"><i class="fas fa-mosque"></i> Kepala KUA</button>
    <button class="tab-btn" onclick="switchDirektoriTab('madrasah', this)"><i class="fas fa-school"></i> Kepala Madrasah</button>
</div>

<div class="directory-container active" id="pane-pejabat">
    <div class="leader-row">
        <div class="profile-card-premium leader-card">
            <div class="avatar-wrapper">
                <img src="image/solihin.jpg" alt="Foto Kepala Kantor">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Solihin, S.Kom., S.Pd.I., M.A.</h4>
                    <div class="sub-text">NIP. 197509242000031002</div>
                    <span class="jabatan-badge" style="background: rgba(254, 192, 19, 0.1); color: #cfa002; border-color: rgba(254, 192, 19, 0.2);">Kepala Kantor Kemenag</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="https://wa.me/6281100000000" target="_blank" class="contact-icon-btn btn-wa" title="Hubungi via WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="directory-grid">
        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/afrizal.png" alt="Foto Kasubag TU">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Muhammad Afrizal, SHI.</h4>
                    <div class="sub-text">NIP. 197904072009011009</div>
                    <span class="jabatan-badge">Kasubag Tata Usaha</span>
                </div>
                <div class="profile-contact-hub"><a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a></div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/yahya.jpg">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Dr. H. Mohammad Yahya, S.Ag.,M.Ag</h4>
                    <div class="sub-text">NIP. 197407251999031002</div>
                    <span class="jabatan-badge">Kasi Pendidikan Madrasah</span>
                </div>
                <div class="profile-contact-hub"><a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a></div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/misbahuddin.png" alt="Foto Kasi Penmad">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Misbahuddin, S.Ag.,MM</h4>
                    <div class="sub-text">NIP. 197312042000031001</div>
                    <span class="jabatan-badge">Kasi Bimas Islam</span>
                </div>
                <div class="profile-contact-hub"><a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a></div>
            </div>
        </div>
    </div>
</div>

<div class="directory-container active" id="pane-pejabat">
    
    <div class="directory-grid">
        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/kartini.jpg" alt="Foto Kasubag TU">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Dra. Hj. Kartini</h4>
                    <div class="sub-text">NIP. 196812311993032003</div>
                    <span class="jabatan-badge">Kasi PAIS</span>
                </div>
                <div class="profile-contact-hub"><a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a></div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/saharuddin.jpg">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Saharuddin, S.Pd.I.,M.Pd</h4>
                    <div class="sub-text">NIP. 197004262005011001</div>
                    <span class="jabatan-badge">Kasi Pendidikan Diniyah dan Pondok Pesantren</span>
                </div>
                <div class="profile-contact-hub"><a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a></div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/" alt="Foto Kasi Penmad">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Drs. Abdul Basir</h4>
                    <div class="sub-text">NIP. 196810031998031001</div>
                    <span class="jabatan-badge">Penyelenggara Zakat dan Wakaf</span>
                </div>
                <div class="profile-contact-hub"><a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a></div>
            </div>
        </div>
    </div>
</div>



<div class="directory-container" id="pane-kua">
    <div class="directory-grid">
        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/tahir.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Muhammad Tahir, S.Ag</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Pattallassang</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps" title="Peta Lokasi Kantor"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/azhari.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Azhari Rahim, S.Ag.</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Galesong Utara</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/irfan.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Irfan Karim, S.Ag.,MH</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Mappakasunggu</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/najamuddin.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Ahmad Najamuddin, S.Ag</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Mangarabombang</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>
        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/kahruddin.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Kahruddin, S.Sos.I</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Sanrobone</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>
        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/murdani.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Murdani, S.Ag</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Polongbangkeng Utara</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/husen.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Dr. H. Husen, SH.,MSi.,MH.</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Galesong</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/ansar.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>H. Ansar Bakri, S.Ag.,MH</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Polongbangkeng Selatan</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/wardiansyah.jpg" alt="Kepala KUA">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Wardiansyah, S.Ag</h4>
                    <div class="sub-text">Wilayah Kerja: Kec. Galesong</div>
                    <span class="jabatan-badge">Kepala KUA Kecamatan</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="contact-icon-btn btn-maps"><i class="fas fa-map-marked-alt"></i></a>
                </div>
            </div>
        </div>
        
    </div>
</div>



<div class="directory-container" id="pane-madrasah">
    <div class="directory-grid">
        
        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="#" alt="Kepala MAN">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Ismail, S.Ag</h4>
                    <div class="sub-text">Satker: MTsN Takalar</div>
                    <span class="jabatan-badge" style="background: rgba(0, 104, 55, 0.1); color: var(--primary-green);">Kepala Madrasah</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="contact-icon-btn btn-web" title="Kunjungi Website Madrasah"><i class="fas fa-globe"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/yusuf.png" alt="Kepala MTsN">
            </div>
            <div class="profile-info">
                <div>
                    <h4>M. Yusuf, S.Ag</h4>
                    <div class="sub-text">MIN 2 Takalar</div>
                    <span class="jabatan-badge" style="background: rgba(52, 152, 219, 0.08); color: #2980b9; border-color: rgba(52, 152, 219, 0.1);">Kepala Madrasah</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="contact-icon-btn btn-web"><i class="fas fa-globe"></i></a>
                </div>
            </div>
        </div>

        <div class="profile-card-premium">
            <div class="avatar-wrapper">
                <img src="image/salma.jpg" alt="Kepala MIN">
            </div>
            <div class="profile-info">
                <div>
                    <h4>Hj. Salmiah, S.Pd.,M.Pd.</h4>
                    <div class="sub-text">Satker: MIN 1 Takalar</div>
                    <span class="jabatan-badge" style="background: rgba(155, 89, 182, 0.08); color: #8e44ad; border-color: rgba(155, 89, 182, 0.1);">Kepala Madrasah</span>
                </div>
                <div class="profile-contact-hub">
                    <a href="#" class="contact-icon-btn btn-wa"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="contact-icon-btn btn-web"><i class="fas fa-globe"></i></a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function switchDirektoriTab(targetPane, elemenTombol) {
        // 1. Reset tombol navigasi aktif
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        elemenTombol.classList.add('active');

        // 2. Sembunyikan panel direktori lama
        document.querySelectorAll('.directory-container').forEach(pane => pane.classList.remove('active'));

        // 3. Tampilkan panel direktori terpilih
        document.getElementById('pane-' + targetPane).classList.add('active');
    }
</script>

<?php include 'footer.php'; ?>