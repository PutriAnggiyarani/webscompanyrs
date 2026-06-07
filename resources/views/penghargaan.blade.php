@extends('layouts.app')

@section('title', 'Penghargaan - RS Dr. M. Yasin Bone')

@push('styles')
<style>
    /* Akreditasi Section */
    .akreditasi-box {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .akreditasi-img {
        width: 100%;
        height: auto;
        border-right: 1px solid rgba(0,0,0,0.05);
    }

    .akreditasi-content {
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Galeri Penghargaan */
    .galeri-section {
        background-color: var(--bg-light);
    }

    .cert-card {
        background: var(--white);
        border-radius: var(--radius-md);
        padding: 15px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        text-align: center;
        height: 100%;
    }

    .cert-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-md);
    }

    .cert-img-wrapper {
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 15px;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .cert-img {
        width: 100%;
        height: auto;
        display: block;
        transition: var(--transition);
    }

    .cert-card:hover .cert-img {
        transform: scale(1.05);
    }

    .cert-source {
        color: var(--primary-color);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 5px;
        letter-spacing: 1px;
    }

    .cert-title {
        font-weight: 700;
        color: var(--text-dark);
        font-size: 1.05rem;
        line-height: 1.4;
    }

    /* Fokus Pencapaian */
    .pencapaian-list {
        margin-top: 30px;
    }

    .pencapaian-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        align-items: flex-start;
    }

    .pencapaian-icon {
        width: 35px;
        height: 35px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }
</style>
@endpush

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="page-banner-badge">CAPAIAN & PRESTASI</div>
    <h1>Bukti Komitmen Mutu Layanan</h1>
    <p>Setiap penghargaan yang kami terima adalah cerminan dari dedikasi dan kerja keras seluruh civitas hospitalia RS Dr. M. Yasin Bone dalam mewujudkan layanan kesehatan terbaik.</p>
    <div style="margin-top: 30px;">
        <a href="#galeri" class="btn-primary">Lihat Galeri Penghargaan <i class="fas fa-arrow-down"></i></a>
    </div>
</section>

<!-- Akreditasi Section -->
<section class="section-padding">
    <div class="akreditasi-box">
        <div class="grid-2" style="gap: 0;">
            <div style="padding: 20px; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                <img src="{{ asset('build/assets/image/Sertifakreditasi.png') }}" alt="Sertifikat Akreditasi" class="akreditasi-img" style="border-radius: 8px; box-shadow: var(--shadow-sm);">
            </div>
            <div class="akreditasi-content">
                <h2 class="section-heading" style="color: var(--primary-color);">Akreditasi Tingkat Paripurna (Bintang 5)</h2>
                <h4 style="font-weight: 600; color: var(--text-dark); margin-bottom: 20px; font-size: 1.1rem;">Lembaga Akreditasi Mutu dan Keselamatan Pasien Rumah Sakit</h4>
                
                <p style="color: var(--text-light); margin-bottom: 15px; line-height: 1.7;">
                    <strong>RS Dr. M. Yasin Bone</strong> telah berhasil meraih predikat kelulusan akreditasi tingkat tertinggi, yaitu <strong>PARIPURNA</strong>. Sertifikasi ini diberikan sebagai bukti komitmen kami terhadap mutu layanan dan keselamatan pasien.
                </p>
                <p style="color: var(--text-light); line-height: 1.7;">
                    Keberhasilan ini membuktikan bahwa sistem manajemen mutu, pencegahan infeksi, sistem rekam medis, manajemen fasilitas, dan keselamatan pasien di RS Dr. M. Yasin telah sepenuhnya memenuhi dan melampaui Standar Nasional Akreditasi Rumah Sakit.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Penghargaan -->
<section id="galeri" class="section-padding galeri-section">
    <div class="text-center">
        <h2 class="section-heading">Galeri Penghargaan</h2>
        <p class="section-desc">Deretan apresiasi dari berbagai lembaga pemerintahan maupun independen atas dedikasi dan inovasi pelayanan publik kami.</p>
    </div>

    <div class="grid-4">
        <!-- Sertifikat 1 -->
        <div class="cert-card" style="margin-bottom: 20px;">
            <div class="cert-img-wrapper">
                <img src="{{ asset('build/assets/image/Sertif1.jpeg') }}" alt="Penghargaan" class="cert-img">
            </div>
            <div class="cert-source">BPJS KESEHATAN</div>
            <div class="cert-title">Penghargaan BPJS Kesehatan</div>
            <p>Atas Komitmen FKRTL dalam Implementasi Integrasi Sistem Antrean Online, Integrasi Sistem Klaim, dan Implementasi E-SEP (Finger Print dan Frista)</p>
        </div>

        <!-- Sertifikat 2 -->
        <div class="cert-card">
            <div class="cert-img-wrapper" style="margin-bottom: 20px;">
                <img src="{{ asset('build/assets/image/Sertif2.jpeg') }}" alt="Penghargaan" class="cert-img">
            </div>
            <div class="cert-source">KESDAM XIV/HASANUDDIN</div>
            <div class="cert-title">Piagam Penghargaan Kesdam XIV/Hasanuddin</div>
            <p>Sebagai Terbaik Pertama Subsakter dengan Realisasi Anggaran PNBP Jajaran Kesdam XIV/Hasanuddin Tahun 2025 Berpredikat Sangat Baik dengan Capaian 99,98%</p>
        </div>

        <!-- Sertifikat 3 -->
        <div class="cert-card">
            <div class="cert-img-wrapper">
                <img src="{{ asset('build/assets/image/Sertif3.jpeg') }}" alt="Penghargaan" class="cert-img">
            </div>
            <div class="cert-source">PEMERINTAH DAERAH</div>
            <div class="cert-title">Piagam Penghargaan DPRD Bone</div>
            <p>Atas Komitmen dan Kontribusi dalam Inovasi Pelaksanaan Program Strategi Nasional dalam ASTA CITA untuk Layanan Kesehatan Masyarakat yang Memberikan Manfaat Langsung, khususnya di Wilayah Kabupaten Bone</p>
        </div>

        <!-- Sertifikat 4 -->
        <div class="cert-card">
            <div class="cert-img-wrapper">
                <img src="{{ asset('build/assets/image/Sertif4.jpeg') }}" alt="Penghargaan" class="cert-img">
            </div>
            <div class="cert-source">DINAS KESEHATAN KAB. BONE</div>
            <div class="cert-title">Piagam Penghargaan Dinas Kesehatan Kab. Bone</div>
            <p>Atas Partisipasi sebagai Rumah Sakit Pertama yang Memiliki Layanan Inovasi My Jempol (M. Yasin Jemputan Online) Gratis di Kabupaten Bone</p>
        </div>
    </div>
</section>

<!-- Fokus Pencapaian -->
<section class="section-padding">
    <div style="max-width: 800px; margin: 0 auto;">
        <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 25px; border-bottom: 2px solid rgba(81, 177, 52, 0.2); padding-bottom: 10px;">Fokus Pencapaian Mutu & Inovasi</h3>
        
        <div class="pencapaian-list">
            <div class="pencapaian-item">
                <div class="pencapaian-icon"><i class="fas fa-check"></i></div>
                <div>
                    <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 5px;">Implementasi Layanan Antar Jemput Pasien (MyJempol)</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Sebagai bentuk peningkatan aksesibilitas layanan kesehatan, rumah sakit menghadirkan inovasi layanan antar jemput pasien berbasis sistem online dalam radius tertentu yang bernama My Jempol (M Yasin Jemputan Online). Layanan ini mempermudah pasien, khususnya lansia dan pasien dengan keterbatasan mobilitas, untuk mendapatkan pelayanan kesehatan secara tepat waktu dan nyaman tanpa kendala transportasi.</p>
                </div>
            </div>
            
            <div class="pencapaian-item">
                <div class="pencapaian-icon"><i class="fas fa-check"></i></div>
                <div>
                    <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 5px;">Digitalisasi Informasi Layanan melalui MyKatalog</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Rumah sakit menghadirkan katalog informasi layanan dalam bentuk digital yang dapat diakses melalui barcode maupun tautan online. Katalog ini berisi profil rumah sakit, jenis layanan, serta tarif pemeriksaan penunjang, sehingga memudahkan masyarakat dalam memperoleh informasi secara praktis tanpa harus menggunakan media cetak.</p>
                </div>
            </div>

             <div class="pencapaian-item">
                <div class="pencapaian-icon"><i class="fas fa-check"></i></div>
                <div>
                    <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 5px;">Layanan Pengantaran Obat Tanpa Antre (KARATE)</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Dalam rangka meningkatkan efisiensi pelayanan farmasi, rumah sakit menghadirkan layanan pengantaran obat langsung kepada pasien yang bernama KARATE (Kirim Antar Obat Tanpa Antre) tanpa harus menunggu antrean di apotek. Inovasi ini tidak hanya menghemat waktu pasien, tetapi juga meningkatkan kenyamanan dan kepuasan layanan.</p>
                </div>
            </div>

            <div class="pencapaian-item">
                <div class="pencapaian-icon"><i class="fas fa-check"></i></div>
                <div>
                    <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 5px;">Sistem Jemput Ambil Sampel Laboratorium Langsung (SIJAMPLANG)</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Sebagai upaya mempercepat proses diagnostik, rumah sakit menyediakan layanan penjemputan sampel laboratorium secara langsung ke lokasi pasien. Inovasi ini memberikan kemudahan bagi pasien dalam melakukan pemeriksaan tanpa harus datang ke rumah sakit, serta mempercepat proses pelayanan medis.</p>
                </div>
            </div>

            <div class="pencapaian-item">
                <div class="pencapaian-icon"><i class="fas fa-check"></i></div>
                <div>
                    <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 5px;">Integrasi Layanan Administrasi Kependudukan (INNINAWAKU)</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Rumah sakit berinovasi dengan menghadirkan layanan pengurusan akta kelahiran bagi bayi yang lahir di rumah sakit secara terintegrasi. Program ini mempermudah keluarga pasien dalam pengurusan administrasi kependudukan secara cepat, efisien, dan tanpa proses yang berbelit.</p>
                </div>
            </div>

            <div class="pencapaian-item">
                <div class="pencapaian-icon"><i class="fas fa-check"></i></div>
                <div>
                    <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 5px;">Pengembangan Layanan Home Care dan Home Visit</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Sebagai bentuk pelayanan berkelanjutan, rumah sakit menyediakan layanan perawatan dan kunjungan medis ke rumah pasien. Inovasi ini ditujukan untuk meningkatkan kualitas hidup pasien, terutama bagi mereka yang membutuhkan perawatan jangka panjang atau memiliki keterbatasan untuk datang langsung ke rumah sakit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
