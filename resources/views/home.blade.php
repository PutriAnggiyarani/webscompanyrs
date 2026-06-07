@extends('layouts.app')

@section('title', 'Beranda - RS Dr. M. Yasin Bone')

@push('styles')
<style>
    /* Hero Section */
    .hero {
        position: relative;
        height: 90vh;
        min-height: 600px;
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)), url('{{ asset('build/assets/image/fotors.png') }}') center/cover;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: var(--white);
        padding: 0 5%;
    }

    .hero-content {
        max-width: 800px;
        z-index: 1;
        animation: fadeInUp 1s ease-out;
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
        text-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 40px;
        font-weight: 300;
        text-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }

    .motto-badge {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        padding: 10px 25px;
        border-radius: 50px;
        display: inline-block;
        font-weight: 500;
        letter-spacing: 2px;
        margin-bottom: 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Highlight Cards */
    .highlights-section {
        margin-top: -80px;
        position: relative;
        z-index: 10;
        padding: 0 5%;
    }

    .highlight-card {
        background: var(--white);
        padding: 30px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        text-align: center;
        transition: var(--transition);
        height: 100%;
        border-bottom: 4px solid var(--primary-color);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .highlight-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .highlight-icon {
        width: 70px;
        height: 70px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 20px;
        transition: var(--transition);
    }

    .highlight-card:hover .highlight-icon {
        background: var(--primary-color);
        color: var(--white);
    }

    .highlight-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .highlight-subtitle {
        color: var(--text-light);
        font-size: 0.95rem;
    }

    /* Karumkit Section */
    .karumkit-section {
        background-color: var(--white);
    }

    .karumkit-img-wrapper {
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .karumkit-img-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 50%);
        z-index: 1;
    }

    .karumkit-img {
        width: 100%;
        height: auto;
        display: block;
        transition: var(--transition);
    }
    
    .karumkit-img-wrapper:hover .karumkit-img {
        transform: scale(1.05);
    }

    .karumkit-name {
        position: absolute;
        bottom: 20px;
        left: 20px;
        color: var(--white);
        z-index: 2;
    }

    .karumkit-name h4 {
        font-size: 1.3rem;
        font-weight: 700;
    }
    .karumkit-name p {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .karumkit-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .quote-icon {
        font-size: 3rem;
        color: rgba(81, 177, 52, 0.2);
        margin-bottom: 20px;
    }

    .karumkit-quote {
        font-size: 1.2rem;
        font-style: italic;
        color: var(--text-dark);
        line-height: 1.8;
        margin-bottom: 30px;
        position: relative;
    }

    /* Tentang Kami Section */
    .about-section {
        background-color: var(--bg-light);
    }

    .about-card {
        background: var(--white);
        padding: 50px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }
    
    .about-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 150px;
        height: 150px;
        background: var(--primary-color);
        opacity: 0.05;
        border-radius: 0 0 0 100%;
    }

    /* Layanan Unggulan */
    .services-section {
        background-color: var(--white);
    }

    .service-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .service-img {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }

    .service-content {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .service-icon-wrapper {
        width: 50px;
        height: 50px;
        background: var(--primary-color);
        color: var(--white);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-top: -55px;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(81, 177, 52, 0.4);
        position: relative;
    }

    .service-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: var(--text-dark);
    }

    .service-desc {
        color: var(--text-light);
        margin-bottom: 20px;
        flex-grow: 1;
    }

    /* Quick Access */
    .cta-section {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        padding: 80px 5%;
        text-align: center;
        color: var(--white);
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
    }

    .cta-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }

    .cta-content h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .cta-content p {
        font-size: 1.1rem;
        margin-bottom: 40px;
        opacity: 0.9;
    }

    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-white {
        background-color: var(--white);
        color: var(--primary-color);
        padding: 15px 30px;
        border-radius: 50px;
        font-weight: 700;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    
    .btn-outline-white {
        background-color: transparent;
        color: var(--white);
        border: 2px solid var(--white);
        padding: 13px 30px;
        border-radius: 50px;
        font-weight: 700;
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1rem;
    }
    
    .btn-outline-white:hover {
        background-color: var(--white);
        color: var(--primary-color);
        transform: translateY(-3px);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }
        .cta-content h2 {
            font-size: 2rem;
        }
    }
</style>
@endpush

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="motto-badge">
            <i class="fas fa-heartbeat" style="margin-right: 8px;"></i> MELAYANI DENGAN SEPENUH HATI
        </div>
        <h1>Rumah Sakit Dr. M. Yasin Bone</h1>
        <p>"Senyummu adalah Kebahagiaanku"</p>
        <a href="#about" class="btn-primary" style="padding: 15px 35px; font-size: 1.1rem;">
            Pelajari Lebih Lanjut <i class="fas fa-arrow-down"></i>
        </a>
    </div>
</section>

<!-- Highlights Section -->
<section class="highlights-section">
    <div class="grid-4">
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fas fa-hospital-alt"></i>
            </div>
            <h3 class="highlight-title">Tipe Kelas RS</h3>
            <p class="highlight-subtitle">Kelas C</p>
        </div>
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fas fa-award"></i>
            </div>
            <h3 class="highlight-title">Akreditasi</h3>
            <p class="highlight-subtitle">Paripurna (Bintang 5)</p>
        </div>
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fas fa-bed"></i>
            </div>
            <h3 class="highlight-title">Kapasitas TT</h3>
            <p class="highlight-subtitle">130 Tempat Tidur</p>
        </div>
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fas fa-ambulance"></i>
            </div>
            <h3 class="highlight-title">Layanan UGD</h3>
            <p class="highlight-subtitle">Siaga 24 Jam Penuh</p>
        </div>
    </div>
</section>

<!-- Karumkit Section -->
<section class="section-padding karumkit-section">
    <div class="grid-2" style="align-items: center;">
        <div class="karumkit-content">
            <span class="section-title">Sambutan</span>
            <h2 class="section-heading">Kepala Rumah Sakit</h2>
            <i class="fas fa-quote-left quote-icon"></i>
            <p class="karumkit-quote">
                "Selamat datang di website resmi Rumah Sakit Dr. M. Yasin Bone. Kami berkomitmen untuk memberikan pelayanan kesehatan terbaik, profesional, dan paripurna kepada seluruh lapisan masyarakat, khususnya di Kabupaten Bone dan sekitarnya."
            </p>
            <p style="color: var(--text-light); margin-bottom: 20px;">
                Dengan semangat profesionalisme dan pengabdian, seluruh staf medis dan paramedis kami siap memberikan pelayanan yang mengutamakan keselamatan dan kenyamanan pasien. Fasilitas modern dan tenaga ahli yang kami miliki adalah bukti nyata komitmen kami dalam meningkatkan kualitas kesehatan masyarakat.
            </p>
        </div>
        <div class="karumkit-img-wrapper">
            <img src="{{ asset('build/assets/image/fotokarumkit.png') }}" alt="Kepala Rumah Sakit" class="karumkit-img">
            <div class="karumkit-name">
                <h4>Mayor Ckm dr. Ade Toni Feri Heryanto, Sp.PD., MMRS., CHMP.</h4>
                <p>Kepala Rumah Sakit Dr. M. Yasin Bone</p>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Kami Section -->
<section id="about" class="section-padding about-section">
    <div class="about-card">
        <div class="grid-2" style="align-items: center;">
            <div class="karumkit-img-wrapper">
                <img src="{{ asset('build/assets/image/fotosamping.jpeg') }}" alt="Kepala Rumah Sakit" class="karumkit-img">
            </div>
            <div>
                <span class="section-title">Tentang Kami</span>
                <h2 class="section-heading">Profil Singkat Rumah Sakit</h2>
                <p style="color: var(--text-light); margin-bottom: 30px; font-size: 1.05rem;">
                    Rumah Sakit Dr. M. Yasin Bone merupakan institusi pelayanan kesehatan milik TNI AD yang menyelenggarakan pelayanan kesehatan perorangan secara paripurna. Kami menyediakan pelayanan rawat inap, rawat jalan, dan gawat darurat dengan didukung oleh tenaga medis yang kompeten dan fasilitas medis terkini.
                </p>
                <a href="{{ route('profile') }}" class="btn-primary">Selengkapnya <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Unggulan Section -->
<section class="section-padding services-section">
    <div class="text-center">
        <span class="section-title">Layanan Kami</span>
        <h2 class="section-heading">Layanan Unggulan RS</h2>
        <p class="section-desc">Kami menyediakan berbagai layanan medis spesialis dengan dukungan teknologi terkini untuk memastikan penanganan yang akurat dan efektif.</p>
    </div>

    <div class="grid-3">
        <!-- Service 1 -->
        <div class="service-card">
            <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=2080&auto=format&fit=crop" alt="Hemodialisa" class="service-img">
            <div class="service-content">
                <div class="service-icon-wrapper">
                    <i class="fas fa-procedures"></i>
                </div>
                <h3 class="service-title">Hemodialisa</h3>
                <p class="service-desc">Layanan cuci darah didukung dengan mesin modern dan diawasi langsung oleh dokter spesialis dan perawat bersertifikasi, memastikan kenyamanan pasien selama terapi.</p>
                <!-- <a href="#" class="btn-outline" style="align-self: flex-start; font-size: 0.9rem; padding: 6px 16px;">Detail Layanan</a> -->
            </div>
        </div>

        <!-- Service 2 -->
        <div class="service-card">
            <img src="https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?q=80&w=2070&auto=format&fit=crop" alt="Medical Check Up" class="service-img">
            <div class="service-content">
                <div class="service-icon-wrapper">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <h3 class="service-title">Medical Check Up</h3>
                <p class="service-desc">Pemeriksaan kesehatan menyeluruh untuk mendeteksi dini berbagai potensi penyakit. Tersedia berbagai paket MCU yang dapat disesuaikan dengan kebutuhan Anda.</p>
                <!-- <a href="#" class="btn-outline" style="align-self: flex-start; font-size: 0.9rem; padding: 6px 16px;">Detail Layanan</a> -->
            </div>
        </div>

        <!-- Service 3 -->
        <div class="service-card">
            <img src="https://static.hdmall.id/750x450/webp/system/image_attachments/images/000/025/865/original/Rontgen_Panoramic_X-Ray_1x_Di_Primera_Dental_%281%29.jpg" alt="Panoramic" class="service-img">
            <div class="service-content">
                <div class="service-icon-wrapper">
                    <i class="fas fa-x-ray"></i>
                </div>
                <h3 class="service-title">Panoramic (Radiologi)</h3>
                <p class="service-desc">Fasilitas rontgen gigi canggih untuk memberikan gambaran keseluruhan rahang, gigi, dan jaringan sekitarnya guna diagnosis masalah gigi yang lebih akurat.</p>
                <!-- <a href="#" class="btn-outline" style="align-self: flex-start; font-size: 0.9rem; padding: 6px 16px;">Detail Layanan</a> -->
            </div>
        </div>
    </div>
</section>

<!-- Quick Access / Butuh Pelayanan -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Butuh Pelayanan Kesehatan?</h2>
        <p>Akses cepat informasi layanan, jadwal dokter, pendaftaran, dan pusat bantuan kami.</p>
        <div class="cta-buttons">
            <a href="https://t.me/rsdrmyasinbone" class="btn-outline-white">
                <i class="fas fa-phone-volume"></i> My Jempol (Call Center) 0823-4903-3098
            </a>
            <a href="{{ route('informasi') }}" class="btn-white">
                <i class="fas fa-info-circle"></i> Informasi Layanan
            </a>
        </div>
    </div>
</section>

@endsection
