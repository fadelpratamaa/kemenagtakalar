<?php include 'header.php'; ?>



<style>
    .kompensasi-container { max-width: 1000px; margin: 60px auto; padding: 0 20px; }
    
    .kompensasi-header { text-align: center; margin-bottom: 50px; }
    .kompensasi-header h2 { color: var(--primary-green); font-size: 32px; text-transform: uppercase; margin-bottom: 15px; }
    
    /* Tabel Responsif */
    .table-responsive {
        background: var(--bg-card);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid var(--border-color);
        overflow-x: auto; /* Kunci responsivitas tabel */
        -webkit-overflow-scrolling: touch;
    }

    table { width: 100%; border-collapse: collapse; margin-top: 20px; min-width: 600px; }
    th { background: rgba(0, 104, 55, 0.05); color: var(--primary-green); padding: 15px; text-align: left; border-bottom: 2px solid var(--primary-green); font-size: 14px; }
    td { padding: 15px; border-bottom: 1px solid var(--border-color); color: var(--text-main); font-size: 14px; }
    
    .badge-info { 
        background: var(--secondary-yellow); color: var(--deep-dark); 
        padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block;
    }

    /* Penyesuaian Mobile */
    @media (max-width: 768px) {
        .kompensasi-container { margin: 30px auto; }
        .kompensasi-header h2 { font-size: 24px; }
        .table-responsive { padding: 15px; }
    }
</style>

<main class="kompensasi-container">
    <div class="kompensasi-header">
        <h2>Kompensasi Pelayanan</h2>
        <p>Bentuk tanggung jawab Kemenag Takalar atas standar layanan</p>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Layanan</th>
                    <th>Ketidaksesuaian</th>
                    <th>Bentuk Kompensasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Pelayanan PTSP</td>
                    <td>Keterlambatan dokumen</td>
                    <td><span class="badge-info">Prioritas Layanan</span></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>SIMKAH</td>
                    <td>Kesalahan Input Data</td>
                    <td><span class="badge-info">Perbaikan 1x24 Jam</span></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Informasi</td>
                    <td>Respons Lambat</td>
                    <td><span class="badge-info">Tindak Lanjut Cepat</span></td>
                </tr>
            </tbody>
        </table>
        
        <div style="margin-top: 30px; padding: 20px; border-left: 4px solid var(--primary-green); background: var(--bg-light);">
            <p style="font-size: 13px; font-style: italic;">
                * Pemberian kompensasi adalah upaya kami meningkatkan kualitas pelayanan prima sesuai prinsip Zona Integritas[cite: 16].
            </p>
        </div>
    </div>
</main>



<?php include 'footer.php'; ?>