@extends('layouts.app')

@section('title', 'Informasi Layanan & Tarif - RS Dr. M. Yasin Bone')

@push('styles')
<style>
    /* Panduan Pendaftaran */
    .panduan-card {
        background: var(--white);
        padding: 40px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        height: 100%;
        border: 1px solid rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
    }

    .panduan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-color);
    }

    .panduan-card.umum::before {
        background: #f39c12;
    }

    .panduan-icon {
        width: 60px;
        height: 60px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .panduan-card.umum .panduan-icon {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }

    .panduan-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--text-dark);
    }

    .panduan-list {
        padding-left: 0;
    }

    .panduan-list li {
        margin-bottom: 15px;
        position: relative;
        padding-left: 30px;
        color: var(--text-light);
    }

    .panduan-list li::before {
        content: '\f058';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: var(--primary-color);
    }

    .panduan-card.umum .panduan-list li::before {
        color: #f39c12;
    }

    /* Table Styles */
    .table-container {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table th, .modern-table td {
        padding: 15px 20px;
        text-align: left;
    }

    .modern-table th {
        background-color: var(--primary-dark);
        color: var(--white);
        font-weight: 600;
    }

    .modern-table tr {
        border-bottom: 1px solid #eee;
    }

    .modern-table tr:last-child {
        border-bottom: none;
    }

    .modern-table tbody tr:hover {
        background-color: rgba(81, 177, 52, 0.03);
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .bg-green { background: rgba(81, 177, 52, 0.1); color: var(--primary-color); }
    .bg-red { background: rgba(220, 53, 69, 0.1); color: #dc3545; }

    /* Tarif Card */
    .tarif-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .tarif-header {
        background: rgba(81, 177, 52, 0.1);
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .tarif-header.vip {
        background: rgba(243, 156, 18, 0.1);
    }

    .tarif-header h4 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.1rem;
    }

    .tarif-header.vip h4 {
        color: #f39c12;
    }

    .tarif-body {
        padding: 25px;
    }

    .tarif-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        border-bottom: 1px dashed #eee;
        padding-bottom: 10px;
    }

    .tarif-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .tarif-price {
        font-weight: 700;
        color: var(--text-dark);
    }

    /* FAQ */
    .faq-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-item {
        background: var(--white);
        border-radius: var(--radius-md);
        margin-bottom: 15px;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .faq-question {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-weight: 600;
        color: var(--text-dark);
    }

    .faq-answer {
        padding: 0 20px 20px;
        color: var(--text-light);
        display: none;
        line-height: 1.6;
    }

    .faq-question i {
        color: var(--primary-color);
        transition: var(--transition);
    }
</style>
@endpush

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="page-banner-badge">PANDUAN & TRANSPARANSI</div>
    <h1>Informasi Layanan & Tarif</h1>
    <p>Kami berkomitmen memberikan kemudahan akses informasi terkait panduan pendaftaran, jadwal operasional, dan transparansi biaya pelayanan.</p>
    <div style="margin-top: 30px;">
        <a href="https://online.fliphtml5.com/nicnn/mdsn/?1775573053994#p=1" target="_blank" class="btn-primary">
            <i class="fas fa-file-pdf"></i> Informasi Lengkap (E-Katalog)
        </a>
    </div>
</section>

<!-- Panduan Pendaftaran -->
<section class="section-padding" style="background-color: var(--bg-light);">
    <div class="text-center">
        <span class="section-title">Panduan</span>
        <h2 class="section-heading">Alur Pendaftaran Pasien</h2>
    </div>

    <div class="grid-2">
        <div class="panduan-card bpjs">
            <div class="panduan-icon"><i class="fas fa-shield-alt"></i></div>
            <h3 class="panduan-title">Pasien JKN / BPJS Kesehatan</h3>
            <ul class="panduan-list">
                <li>Pastikan status kepesertaan BPJS Anda Aktif.</li>
                <li>Wajib membawa Surat Rujukan berjenjang dari Faskes Tingkat 1 (Puskesmas/Klinik), kecuali untuk kasus Gawat Darurat.</li>
                <li>Membawa KTP asli dan Kartu BPJS/KIS.</li>
                <li>Sangat disarankan mendaftar secara online via aplikasi <strong>Mobile JKN</strong> atau portal pendaftaran RS untuk mendapatkan nomor antrean pasti.</li>
            </ul>
        </div>

        <div class="panduan-card umum">
            <div class="panduan-icon"><i class="fas fa-user-injured"></i></div>
            <h3 class="panduan-title">Pasien Umum / Mandiri</h3>
            <ul class="panduan-list">
                <li>Berlaku bagi pasien tanpa BPJS atau atas permintaan sendiri.</li>
                <li>Membawa kartu identitas resmi (KTP / Paspor / KIA untuk anak).</li>
                <li>Dapat langsung menuju loket pendaftaran rawat jalan reguler di jam operasional.</li>
                <li>Biaya pelayanan ditanggung secara pribadi sesuai dengan tarif yang berlaku (Perda Tarif).</li>
            </ul>
        </div>
    </div>
</section>

<!-- Jadwal Operasional -->
<section class="section-padding">
    <div class="text-center">
        <h2 class="section-heading">Jadwal Operasional</h2>
        <p class="section-desc">Waktu pelayanan standar di RS Dr. M. Yasin Bone.</p>
    </div>

    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Instalasi / Layanan</th>
                    <th>Hari Operasional</th>
                    <th>Jam Layanan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Instalasi Gawat Darurat (IGD)</td>
                    <td>Senin - Minggu (Setiap Hari)</td>
                    <td><span class="status-badge bg-green">24 Jam Penuh</span></td>
                </tr>
                <tr>
                    <td>Rawat Jalan (Poliklinik)</td>
                    <td>Senin - Jumat</td>
                    <td>08:00 - 16:00 WITA</td>
                </tr>
                <tr>
                    <td>Rawat Inap</td>
                    <td>Senin - Minggu (Setiap Hari)</td>
                    <td><span class="status-badge bg-green">24 Jam Penuh</span></td>
                </tr>
                <tr>
                    <td>Jam Besuk</td>
                    <td>Senin - Minggu (Setiap Hari)</td>
                    <td><span class="status-badge bg-green">24 Jam Penuh</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- Estimasi Tarif -->
<section class="section-padding" style="background-color: var(--bg-light);">
    <div class="text-center">
        <h2 class="section-heading">Estimasi Tarif Pelayanan</h2>
        <p class="section-desc">Tarif di bawah ini adalah estimasi untuk pasien umum berdasarkan regulasi rumah sakit. Biaya dapat berubah sesuai tindakan medis yang diberikan.</p>
    </div>

    <div class="grid-3">
        <!-- Rawat Jalan -->
        <div class="tarif-card">
            <div class="tarif-header">
                <h4><i class="fas fa-stethoscope" style="margin-right: 5px;"></i> Rawat Jalan</h4>
            </div>
            <div class="tarif-body">
                <div class="tarif-item">
                    <span>Pendaftaran Pasien (Umum)</span>
                    <span class="tarif-price">Gratis</span>
                </div>
                <div class="tarif-item">
                    <span>Pendaftaran Pasien (BPJS)</span>
                    <span class="tarif-price">Gratis</span>
                </div>
                <div class="tarif-item">
                    <span>Konsultasi Dokter Spesialis</span>
                    <span class="tarif-price">Bervariasi sesuai poli & tindakan</span>
                </div>
                <div style="font-size: 0.8rem; color: var(--text-light); margin-top: 15px;">
                    *Belum termasuk biaya obat, lab, dan tindakan.
                </div>
            </div>
        </div>

        <!-- Tarif Kamar -->
        <div class="tarif-card">
            <div class="tarif-header">
                <h4><i class="fas fa-bed" style="margin-right: 5px;"></i> Tarif Kamar (Per Malam)</h4>
            </div>
            <div class="tarif-body">
                <div class="tarif-item">
                    <span>Kelas III</span>
                    <span class="tarif-price">Rp 175.000</span>
                </div>
                <div class="tarif-item">
                    <span>Kelas II</span>
                    <span class="tarif-price">Rp 225.000</span>
                </div>
                <div class="tarif-item">
                    <span>Kelas I</span>
                    <span class="tarif-price">Rp 300.000</span>
                </div>
                <div class="tarif-item">
                    <span>ICU / NICU / PICU</span>
                    <span class="tarif-price">Rp 400.000</span>
                </div>
                <div style="font-size: 0.8rem; color: var(--text-light); margin-top: 15px;">
                    *Tarif dasar akomodasi, belum termasuk jasa medis.
                </div>
            </div>
        </div>

        <!-- VIP -->
        <div class="tarif-card">
            <div class="tarif-header vip">
                <h4><i class="fas fa-crown" style="margin-right: 5px;"></i> Kelas Utama, VIP & VVIP</h4>
            </div>
            <div class="tarif-body">
                <div class="tarif-item">
                    <span>Kamar Kelas Utama</span>
                    <span class="tarif-price">Rp 500.000</span>
                </div>
                <div class="tarif-item">
                    <span>Kamar Kelas VIP</span>
                    <span class="tarif-price">Rp 650.000</span>
                </div>
                <div class="tarif-item">
                    <span>Kamar Kelas VVIP</span>
                    <span class="tarif-price">Rp 850.000</span>
                </div>
                <div class="tarif-item">
                    <span>Fasilitas</span>
                    <span class="tarif-price">AC, TV, Kulkas</span>
                </div>
                <div style="font-size: 0.8rem; color: var(--text-light); margin-top: 15px;">
                    *Fasilitas premium dengan kenyamanan ekstra, belum termasuk jasa medis
                </div>
            </div>
        </div>
    </div>
    <div class="text-center" style="margin-top: 50px; display: flex; justify-content: center; width: 100%;">
        <a href="https://online.fliphtml5.com/nicnn/mdsn/?1775573053994#p=1" target="_blank" class="btn-primary">
            <i class="fas fa-book-open"></i> Informasi Lengkap (MY-Katalog)
        </a>
    </div>
</section>



<!-- FAQ -->
<section class="section-padding">
    <div class="text-center">
        <h2 class="section-heading">Tanya Jawab (FAQ)</h2>
        <p class="section-desc">Pertanyaan yang sering diajukan seputar pelayanan di RS Dr. M. Yasin Bone.</p>
    </div>

    <div class="faq-container">
        <div class="faq-item">
            <div class="faq-question">
                Apakah saya bisa berobat menggunakan BPJS tanpa rujukan?
                <i class="fas fa-plus"></i>
            </div>
            <div class="faq-answer">
                Tidak bisa. Sesuai aturan, RS Dr. M. Yasin adalah faskes rujukan tingkat lanjutan. Pasien BPJS wajib membawa surat rujukan dari Faskes Tingkat Pertama (Puskesmas/Klinik). Pengecualian hanya berlaku bagi pasien dalam kondisi gawat darurat (mengancam nyawa), yang bisa langsung menuju IGD tanpa rujukan.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                Bagaimana cara mendaftar secara online?
                <i class="fas fa-plus"></i>
            </div>
            <div class="faq-answer">
                Pendaftaran online dapat dilakukan melalui aplikasi Mobile JKN (untuk pasien BPJS) atau melalui portal pendaftaran website kami dengan mengklik tombol "Daftar Online" di menu navigasi. Pendaftaran online disarankan dilakukan H-1 sebelum kunjungan.
            </div>
        </div>

        <!-- <div class="faq-item">
            <div class="faq-question">
                Apakah layanan dokter spesialis gigi tersedia setiap hari?
                <i class="fas fa-plus"></i>
            </div>
            <div class="faq-answer">
                Layanan Poliklinik Gigi dan Mulut tersedia setiap hari kerja (Senin - Sabtu) pada jam operasional poliklinik. Silakan cek jadwal dokter spesifik di bagian informasi jadwal dokter atau hubungi Call Center My Jempol.
            </div>
        </div> -->
        
        <div class="faq-item">
            <div class="faq-question">
                Apa saja dokumen yang harus disiapkan untuk rawat inap?
                <i class="fas fa-plus"></i>
            </div>
            <div class="faq-answer">
                Dokumen yang wajib disiapkan antara lain KTP asli dan fotokopi, Kartu BPJS (jika menggunakan BPJS), Surat Pengantar Rawat Inap dari dokter poliklinik atau IGD, serta Kartu Keluarga.
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Simple FAQ Accordion Script
    document.addEventListener('DOMContentLoaded', function() {
        const questions = document.querySelectorAll('.faq-question');
        
        questions.forEach(question => {
            question.addEventListener('click', function() {
                const answer = this.nextElementSibling;
                const icon = this.querySelector('i');
                
                // Toggle current
                if(answer.style.display === 'block') {
                    answer.style.display = 'none';
                    icon.className = 'fas fa-plus';
                } else {
                    answer.style.display = 'block';
                    icon.className = 'fas fa-minus';
                }
            });
        });
    });
</script>
@endpush
