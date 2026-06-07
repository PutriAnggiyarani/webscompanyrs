<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RS Dr. M. Yasin Bone')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('build/assets/image/logors.png') }}">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-color: #51B134;
            --primary-dark: #3f8e28;
            --secondary-color: #B5B6B5;
            --text-dark: #333333;
            --text-light: #666666;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 10px rgba(0,0,0,0.08);
            --shadow-lg: 0 15px 30px rgba(0,0,0,0.1);
            --radius-md: 12px;
            --radius-lg: 20px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* Navbar */
        .navbar {
            background-color: var(--white);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-brand img {
            height: 55px;
        }

        .nav-brand-text {
            display: flex;
            flex-direction: column;
        }

        .nav-brand-title {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .nav-brand-subtitle {
            font-size: 0.8rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .nav-menu {
            display: flex;
            gap: 35px;
            align-items: center;
        }

        .nav-link {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-light);
            transition: var(--transition);
            position: relative;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: var(--transition);
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(81, 177, 52, 0.3);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(81, 177, 52, 0.4);
            color: var(--white);
        }

        .btn-outline {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            background: transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(81, 177, 52, 0.3);
            transform: translateY(-2px);
        }

        .btn-accent {
            background-color: #f39c12;
            color: var(--white);
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
        }

        .btn-accent:hover {
            background-color: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(243, 156, 18, 0.4);
            color: var(--white);
        }

        .hamburger {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-dark);
        }

        /* Banner */
        .page-banner {
            background: linear-gradient(rgba(18, 48, 10, 0.8), rgba(18, 48, 10, 0.8)), url('{{ asset('build/assets/image/fotors.png') }}') center/cover;
            padding: 120px 5% 100px;
            text-align: center;
            color: var(--white);
        }

        .page-banner-badge {
            background: rgba(255,255,255,0.2);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: inline-block;
            backdrop-filter: blur(5px);
        }

        .page-banner h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.2;
        }

        .page-banner p {
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
            color: rgba(255,255,255,0.9);
        }

        /* Footer */
        .footer {
            background-color: #1a1e23;
            color: var(--white);
            padding: 80px 5% 30px;
            margin-top: 60px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 50px;
            margin-bottom: 50px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 50px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .footer-brand img {
            height: 55px;
            background: var(--white);
            padding: 6px;
            border-radius: 12px;
        }

        .footer-desc {
            color: var(--secondary-color);
            margin-bottom: 25px;
            max-width: 400px;
            line-height: 1.8;
        }

        .footer-title {
            font-size: 1.2rem;
            margin-bottom: 25px;
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .footer-links a {
            color: var(--secondary-color);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a::before {
            content: '\f105';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 0.8rem;
            color: var(--primary-color);
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--white);
            transform: translateX(5px);
        }

        .footer-contact li {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            color: var(--secondary-color);
            line-height: 1.6;
        }

        .footer-contact i {
            color: var(--primary-color);
            margin-top: 4px;
            font-size: 1.2rem;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
            color: var(--white);
        }

        .footer-bottom {
            text-align: center;
            color: var(--secondary-color);
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .hamburger {
                display: block;
            }
            .nav-menu {
                position: fixed;
                top: 76px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 76px);
                background: var(--white);
                flex-direction: column;
                padding: 40px 20px;
                transition: 0.4s ease-in-out;
                box-shadow: var(--shadow-md);
            }
            .nav-menu.active {
                left: 0;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .page-banner h1 {
                font-size: 2.2rem;
            }
            .footer-bottom {
                justify-content: center;
            }
        }
        
        /* Utility Classes */
        .section-padding {
            padding: 80px 5%;
        }
        .text-center { text-align: center; }
        .section-title {
            color: var(--primary-color);
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            margin-bottom: 12px;
            display: inline-block;
            background: rgba(81, 177, 52, 0.1);
            padding: 6px 16px;
            border-radius: 50px;
        }
        .section-heading {
            font-size: 2.2rem;
            color: var(--text-dark);
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.3;
        }
        .section-desc {
            color: var(--text-light);
            max-width: 650px;
            margin: 0 auto 50px;
            font-size: 1.05rem;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }
        
        @media (max-width: 991px) {
            .grid-4, .grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .grid-4, .grid-3 {
                grid-template-columns: 1fr;
            }
            .section-heading {
                font-size: 1.8rem;
            }
            .section-padding {
                padding: 60px 5%;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-brand">
            <img src="{{ asset('build/assets/image/logors.png') }}" alt="Logo RSY">
            <div class="nav-brand-text">
                <span class="nav-brand-title">RS Dr. M. Yasin Bone</span>
                <!-- <span class="nav-brand-subtitle">Kabupaten Bone</span> -->
            </div>
        </a>

        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>

        <ul class="nav-menu" id="nav-menu">
            <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profil RS</a></li>
            <li><a href="{{ route('penghargaan') }}" class="nav-link {{ request()->routeIs('penghargaan') ? 'active' : '' }}">Penghargaan</a></li>
            <li><a href="{{ route('informasi') }}" class="nav-link {{ request()->routeIs('informasi') ? 'active' : '' }}">Info & Tarif</a></li>
            <!-- <li><a href="https://online.fliphtml5.com/nicnn/mdsn/?1775573053994#p=1" target="_blank" class="nav-link">E-Katalog</a></li> -->
            <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a></li>
            <li><a href="{{ route('daftar') }}" class="btn-accent"><i class="fas fa-user-plus"></i> Daftar Online</a></li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <img src="{{ asset('build/assets/image/logors.png') }}" alt="Logo RSY">
                    <div>
                        <h3 class="footer-title" style="margin-bottom: 0;">RS Dr. M. Yasin Bone</h3>
                    </div>
                </div>
                <p class="footer-desc">Rumah Sakit kebanggaan masyarakat Kabupaten Bone, berkomitmen memberikan pelayanan kesehatan paripurna dengan sepenuh hati dan profesionalisme tinggi.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div>
                <h3 class="footer-title">Tautan Cepat</h3>
                <div class="footer-links">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('profile') }}">Profil & Sejarah</a>
                    <a href="{{ route('penghargaan') }}">Penghargaan</a>
                    <a href="#">Jadwal Operasional</a>
                    <a href="#">Informasi Tarif</a>
                </div>
            </div>

            <div>
                <h3 class="footer-title">Kontak Kami</h3>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Jl. Jend. Sudirman No. 1, Watampone, Kabupaten Bone, Sulawesi Selatan</span>
                    </li>
                    <li>
                        <i class="fas fa-headset"></i>
                        <span>Call Center (My Jempol):<br><strong style="color: var(--white); font-size: 1.1rem;">0823-4903-3098</strong></span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>rsmyasinbone30@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} RS Dr. M. Yasin Bone. Hak Cipta Dilindungi.</p>
            <p>Dikelola oleh Tim IT RS Dr. M. Yasin</p>
        </div>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburger.innerHTML = navMenu.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
        });

        // Sticky Navbar shadow
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 10) {
                navbar.style.padding = '10px 5%';
                navbar.style.boxShadow = '0 4px 15px rgba(0,0,0,0.05)';
            } else {
                navbar.style.padding = '15px 5%';
                navbar.style.boxShadow = 'var(--shadow-sm)';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
