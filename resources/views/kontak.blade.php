@extends('layouts.app')

@section('title', 'Hubungi Kami - RS Dr. M. Yasin Bone')

@push('styles')
<style>
    /* Contact Hero */
    .contact-hero {
        position: relative;
        padding-bottom: 120px;
    }

    .contact-cards-container {
        position: relative;
        margin-top: -60px;
        z-index: 10;
        padding: 0 5%;
    }

    .contact-card {
        background: var(--white);
        padding: 40px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        text-align: center;
        height: 100%;
        border-bottom: 4px solid var(--primary-color);
        transition: var(--transition);
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .contact-icon {
        width: 70px;
        height: 70px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 20px;
    }

    .card-danger .contact-icon {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    
    .card-danger {
        border-bottom-color: #dc3545;
    }

    .contact-card h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .contact-card p {
        color: var(--text-light);
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .contact-number {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--primary-color);
    }

    .card-danger .contact-number {
        color: #dc3545;
    }

    /* Address & Maps */
    .location-section {
        background-color: var(--bg-light);
    }

    .address-card {
        background: var(--white);
        padding: 40px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        height: 100%;
    }

    .address-item {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }

    .address-icon {
        width: 50px;
        height: 50px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .address-content h4 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--text-dark);
    }

    .address-content p {
        color: var(--text-light);
        line-height: 1.6;
    }

    .map-container {
        height: 100%;
        min-height: 400px;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .map-container iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }
</style>
@endpush

@section('content')

<!-- Page Banner -->
<section class="page-banner contact-hero">
    <h1>Hubungi Kami</h1>
    <p>Kami senantiasa terbuka untuk melayani pertanyaan, pengaduan, maupun saran demi peningkatan kualitas layanan kesehatan di RS Dr. M. Yasin Bone.</p>
</section>

<!-- Contact Cards -->
<section class="contact-cards-container">
    <div class="grid-2">
        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h3>Call Center / My Jempol</h3>
            <p>Layanan informasi umum, pendaftaran, penjadwalan, dan jadwal poliklinik.</p>
            <div class="contact-number">0823-4903-3098</div>
        </div>
        
        <div class="contact-card card-danger">
            <div class="contact-icon">
                <i class="fas fa-ambulance"></i>
            </div>
            <h3>Gawat Darurat (IGD)</h3>
            <p>Siaga 24 Jam untuk penanganan kasus gawat darurat medis & ambulans.</p>
            <!-- <div class="contact-number"></div> -->
        </div>
    </div>
</section>

<!-- Address & Maps -->
<section class="section-padding location-section">
    <div class="grid-2">
        <div>
            <h2 class="section-heading" style="margin-bottom: 30px;">Alamat Rumah Sakit</h2>
            
            <div class="address-card">
                <div class="address-item">
                    <div class="address-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="address-content">
                        <h4>Lokasi Utama</h4>
                        <p>Jl. Jend. Sudirman No. 1, Macanang,<br>Kec. Tanete Riattang Barat,<br>Kabupaten Bone, Sulawesi Selatan 92711</p>
                    </div>
                </div>
                
                <div class="address-item">
                    <div class="address-icon"><i class="fas fa-envelope-open-text"></i></div>
                    <div class="address-content">
                        <h4>Email Resmi</h4>
                        <p>rsmyasinbone@gmail.com<br>info@rsmyasinbone.com</p>
                    </div>
                </div>
                
                <div class="address-item" style="margin-bottom: 0;">
                    <div class="address-icon"><i class="fas fa-clock"></i></div>
                    <div class="address-content">
                        <h4>Jam Operasional</h4>
                        <p><strong>IGD & Rawat Inap:</strong> 24 Jam<br><strong>Poliklinik:</strong> Senin - Sabtu (08:00 - 14:00 WITA)</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div>
            <div class="map-container">
                <!-- Gunakan embed map RS Dr M Yasin Bone. Jika tidak ada spesifik, kita gunakan titik Bone secara umum -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.223847376037!2d120.32049091476239!3d-4.545129996696773!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbe76e3d234a9b5%3A0x6b0965d1d6a36fbd!2sRSUD%20Tenriawaru%20Kabupaten%20Bone!5e0!3m2!1sid!2sid!4v1683446903328!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

@endsection
