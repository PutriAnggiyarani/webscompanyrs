@extends('layouts.app')

@section('title', 'Profil dan Sejarah - RS Dr. M. Yasin Bone')

@push('styles')
<style>
    /* Profile Specific Styles */
    .sejarah-content {
        line-height: 1.8;
        color: var(--text-light);
        font-size: 1.05rem;
    }
    
    .sejarah-content p {
        margin-bottom: 20px;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
        border-left: 3px solid var(--primary-color);
        margin-top: 30px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -39px;
        top: 0;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: var(--primary-color);
        border: 4px solid var(--white);
        box-shadow: 0 0 0 3px rgba(81, 177, 52, 0.2);
    }

    .timeline-year {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 1.2rem;
        margin-bottom: 5px;
    }

    /* Visi Misi */
    .visi-misi-section {
        background-color: var(--primary-dark);
        color: var(--white);
        position: relative;
        overflow: hidden;
    }

    .visi-misi-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('https://images.unsplash.com/photo-1516549655169-df83a0774514?q=80&w=2070&auto=format&fit=crop') center/cover;
        opacity: 0.1;
    }

    .vm-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(255, 255, 255, 0.2);
        height: 100%;
    }

    .vm-icon {
        width: 60px;
        height: 60px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .vm-card h3 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .vm-list {
        padding-left: 20px;
    }

    .vm-list li {
        margin-bottom: 10px;
        position: relative;
    }

    .vm-list li::before {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        left: -25px;
        top: 2px;
        color: var(--white);
    }

    .motto-banner {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 40px;
        text-align: center;
        margin-top: 40px;
        color: var(--text-dark);
        box-shadow: var(--shadow-lg);
    }

    /* Nilai Budaya Kerja */
    .budaya-card {
        background: var(--white);
        padding: 30px;
        border-radius: var(--radius-lg);
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        border: 1px solid rgba(0,0,0,0.05);
    }

    .budaya-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .budaya-letter {
        width: 50px;
        height: 50px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 auto 15px;
    }

    .budaya-title {
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    /* Filosofi Logo */
    .logo-filosofi {
        background-color: var(--bg-light);
    }

    .logo-img-wrapper {
        background: var(--white);
        padding: 40px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .filosofi-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .filosofi-color {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 5px;
    }
</style>
@endpush

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="page-banner-badge">MENGENAL LEBIH DEKAT</div>
    <h1>Profil & Sejarah</h1>
    <p>Menjadi tulang punggung pelayanan kesehatan TNI AD di Kabupaten Bone yang terus bertransformasi mengabdi untuk masyarakat melalui layanan berkualitas.</p>
</section>

<!-- Sejarah Section -->
<section class="section-padding">
    <div class="grid-2">
        <div class="sejarah-content">
            <span class="section-title">Riwayat Berdiri</span>
            <h2 class="section-heading">Sejarah Panjang Pengabdian</h2>
            <p>
                Rumah Sakit Dr. M. Yasin Bone memiliki perjalanan panjang dalam pengabdian di bidang kesehatan. Berawal dari sebuah balai pengobatan sederhana yang mendukung kebutuhan kesehatan satuan militer di wilayah Bone, rumah sakit ini terus berkembang dan berbenah untuk menjawab kebutuhan layanan medis yang semakin kompleks.
            </p>
            <p>
                Dalam perjalanannya, rumah sakit ini dinamakan <strong>Dr. M. Yasin</strong> sebagai bentuk penghormatan kepada dokter pertama di Kabupaten Bone atas jasa dan pengabdiannya di bidang kesehatan. Kini, RS Dr. M. Yasin tidak hanya melayani anggota TNI beserta keluarganya, tetapi juga masyarakat sipil dari seluruh Kabupaten Bone dan wilayah sekitarnya.
            </p>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">Awal Berdiri</div>
                    <p>Rumah Sakit Tk. IV Dr. M. Yasin Bone dibangun pada tahun 1981 hingga 1982 dan resmi digunakan pada tanggal 5 April 1983 oleh Pangdam XIV/Hasanuddin, Mayor Jenderal TNI Sugiarto. Pada awalnya, rumah sakit ini berdiri sebagai balai pengobatan untuk mendukung satuan militer di wilayah Bone.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">Pengembangan Fasilitas</div>
                    <p>Berlokasi strategis di pusat Kota Bone, dalam wilayah koordinasi Korem 141/Toddopuli, Rumah Sakit Dr. M. Yasin Bone tidak hanya menjadi kebanggaan bagi prajurit TNI Angkatan Darat, tetapi juga bagi seluruh masyarakat Kabupaten Bone khususnya, serta Sulawesi Selatan pada umumnya. Seiring waktu, fasilitas dan kapasitas pelayanan terus ditingkatkan hingga resmi menjadi Rumah Sakit Tingkat IV.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">Era Modern (Saat Ini)</div>
                    <p>Memasuki era modern, Rumah Sakit Dr. M. Yasin Bone berhasil meraih Akreditasi Paripurna serta melengkapi layanan medis spesialis dengan fasilitas yang semakin modern dan memadai, sebagai wujud komitmen dalam memberikan pelayanan kesehatan terbaik bagi seluruh lapisan masyarakat.</p>
                </div>
            </div>
        </div>
        <div>
            <img src="{{ asset('build/assets/image/fotors.png') }}" alt="Sejarah RS" style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="section-padding visi-misi-section">
    <div class="text-center" style="position: relative; z-index: 1;">
        <span class="section-title" style="background: rgba(255,255,255,0.2); color: var(--white);">Arah & Tujuan</span>
        <h2 class="section-heading" style="color: var(--white);">Arah & Tujuan Strategis</h2>
        <p class="section-desc" style="color: rgba(255,255,255,0.8);">Menjadi pedoman kami dalam memberikan pelayanan prima berstandar tinggi.</p>
        
        <div class="grid-2 text-left" style="margin-top: 40px;">
            <div class="vm-card">
                <div class="vm-icon"><i class="fas fa-eye"></i></div>
                <h3>Visi</h3>
                <p style="font-size: 1.1rem; line-height: 1.6;">
                    "Menjadi Rumah Sakit Kebanggaan bagi prajurit TNI, PNS, Keluarga dan Masyarakat"
                </p>
            </div>
            <div class="vm-card">
                <div class="vm-icon">
                    <i class="fas fa-bullseye" style="color: white;"></i>
                </div>
                <h3>Misi</h3>
                <ul class="vm-list">
                    <li>Meningkatkan kompetensi seluruh personel RS.</li>
                    <li>Pelayanan service excellence dengan menerapkan Zero Complain.</li>
                    <li>Menciptakan RS Prajurit (RS : rahmah dan Santun, PRAJURIT :Profesional, Religius, Antisipatif, Jujur, Ulet, Responsif, Inisiatif, dan Tangguh).</li>
                    <li>Menciptakan personel KASAD (Kreatif, Empati, Sehat, Adaptif, dan Dicintai)</li>
                </ul>
            </div>
        </div>

        <div class="motto-banner">
            <span class="section-title" style="margin-bottom: 5px;">Motto Pelayanan</span>
            <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--primary-color); margin-bottom: 10px;">
                "Senyummu adalah Kebahagiaanku"
            </h2>
            <p style="color: var(--text-light); font-size: 1.1rem;">Melayani dengan Sepenuh Hati (Build Trust)</p>
        </div>
    </div>
</section>

<!-- Nilai Budaya Kerja -->
<section class="section-padding">
    <div class="text-center">
        <h2 class="section-heading">Nilai Dasar Budaya Kerja</h2>
        <p class="section-desc">Kami berpegang teguh pada prinsip-prinsip luhur dalam setiap tindakan medis dan pelayanan pasien.</p>
    </div>

    <div class="grid-4">
        <div class="budaya-card">
            <div class="budaya-letter">P</div>
            <h3 class="budaya-title">Profesional</h3>
            <p class="highlight-subtitle">Bekerja tuntas, akurat, berdasarkan kompetensi dan standar profesi tertinggi.</p>
        </div>
        <div class="budaya-card">
            <div class="budaya-letter">E</div>
            <h3 class="budaya-title">Etika</h3>
            <p class="highlight-subtitle">Menjunjung tinggi moral, etika medis, kedisiplinan, dan kesopanan dalam melayani.</p>
        </div>
        <div class="budaya-card">
            <div class="budaya-letter">R</div>
            <h3 class="budaya-title">Rasa Hormat</h3>
            <p class="highlight-subtitle">Saling menghargai antar staf dan pasien tanpa diskriminasi.</p>
        </div>
        <div class="budaya-card">
            <div class="budaya-letter">A</div>
            <h3 class="budaya-title">Amanah</h3>
            <p class="highlight-subtitle">Menjaga kepercayaan masyarakat dan institusi dengan tanggung jawab penuh.</p>
        </div>
    </div>
</section>

<!-- Filosofi Logo -->
<section class="section-padding logo-filosofi">
    <div class="grid-2" style="align-items: center;">
        <div class="logo-img-wrapper">
            <!-- Tampilkan logo di sini. Gunakan dummy jika tidak ada -->
            <img src="{{ asset('build/assets/image/logors.png') }}" alt="Logo RSY" style="max-width: 250px;">
        </div>
        <div>
            <span class="section-title">Identitas Visual</span>
            <h2 class="section-heading">Filosofi Logo RS Dr. M. Yasin</h2>
            <p style="color: var(--text-light); margin-bottom: 25px;">
                Bentuk dasar logo mempresentasikan identitas rumah sakit sebagai institusi pelayanan kesehatan militer yang mengayomi masyarakat. Komponen visual logo melambangkan komitmen, kolaborasi, dan perlindungan.
            </p>
            
            <div class="filosofi-item">
                <div class="filosofi-color" style="background-color: #51B134;"></div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 5px;">Warna Hijau</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem;">Melambangkan keseimbangan, kehidupan, ketenangan, pertumbuhan, dan kesehatan masyarakat.</p>
                </div>
            </div>
            
            <div class="filosofi-item">
                <div class="filosofi-color" style="background-color: #ffffff; border: 2px solid #ccc;"></div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 5px;">Warna Putih</h4>
                    <p style="color: var(--text-light); font-size: 0.95rem;">Melambangkan kebersihan, ketulusan, transparansi pelayanan, dan niat suci dalam mengabdi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
