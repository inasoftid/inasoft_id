<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inasoft.id - Transformasi Digital Dimulai dari Sini</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <img src="{{ asset('assets/images/logo/logo-white.png') }}" alt="Inasoft.id Logo" class="logo-white">
            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Inasoft.id Logo" class="logo-colored">
        </div>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-menu">
            <li><a href="#beranda">{{ __('Beranda') }}</a></li>
            <li><a href="#tentang">{{ __('Tentang Kami') }}</a></li>
            <li><a href="#layanan">{{ __('Layanan') }}</a></li>
            <li><a href="{{ route('portfolio.index') }}">{{ __('Portofolio') }}</a></li>
            <li><a href="#kontak">{{ __('Kontak') }}</a></li>
            <li><a href="{{ route('blog.index') }}">{{ __('Blog') }}</a></li>
            <li class="lang-selector">
                <div class="lang-current">
                    <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID">
                    <span>{{ __('ID') }}</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <ul class="lang-dropdown">
                    <li>
                        <a href="?lang=id" class="lang-option">
                            <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID">
                            <span>Indonesia</span>
                        </a>
                    </li>
                    <li>
                        <a href="?lang=en" class="lang-option">
                            <img src="https://flagcdn.com/w20/us.png" width="20" alt="EN">
                            <span>English</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li><a href="#contact" class="cta-button">{{ __('Hubungi Kami') }}</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-content" data-aos="fade-up">
            <h1>{{ __('Transformasi Digital Dimulai dari Sini') }}</h1>
            <p>{{ __('Dari ide hingga implementasi, kami mendampingi Anda dalam menciptakan solusi digital yang efisien, inovatif, dan siap membawa bisnis ke level berikutnya. Dengan tim berpengalaman dan teknologi terkini, kami menghadirkan website dan aplikasi yang dirancang khusus untuk kebutuhan Anda, agar bisnis dapat tumbuh lebih cepat, terukur, dan kompetitif di era digital.') }}</p>
            <a href="#contact" class="hero-cta">
                <i class="fas fa-comments"></i>
                {{ __('Konsultasi Gratis') }}
            </a>
        </div>
        <div class="hero-image" data-aos="fade-left" data-aos-delay="200">
            <img src="{{ asset('assets/images/hero-section.png') }}" alt="Hero Illustration">
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="tentang">
        <div class="about-container">
            <div class="about-image" data-aos="fade-right">
                <img src="{{ asset('assets/images/about-section.png') }}" alt="About Us">
            </div>
            <div class="about-content" data-aos="fade-left" data-aos-delay="200">
                <div class="section-label">{{ __('Kenapa Harus Inasoft.id ?') }}</div>
                <h2 class="section-title">{{ __('Jasa Pembuatan Website & Aplikasi Profesional Serta Terpercaya') }}</h2>
                <p class="about-text">{{ __('Inasoft adalah perusahaan teknologi yang bergerak di bidang pengembangan website, aplikasi, dan solusi digital terintegrasi. Sejak awal berdiri, kami memiliki tujuan untuk membantu bisnis dari berbagai industri agar dapat beradaptasi dan berkembang di era digital. Dengan tim berpengalaman di bidang pemrograman, desain, pengalaman, serta pemahaman teknologi terkini, kami berkomitmen menghadirkan solusi yang tidak hanya fungsional, namun juga memberikan nilai tambah bagi bisnis Anda.') }}</p>
                <p class="about-text">{{ __('Kami percaya bahwa setiap bisnis memiliki kebutuhan yang unik. Oleh karena itu, kami tidak sekedar menyediakan produk jadi, tetapi solusi yang disesuaikan sesuai dengan tantangan dan tujuan Anda. Tim kami terdiri dari profesional berpengalaman di bidang pengembangan perangkat lunak, desain UI/UX, digital marketing, serta strategi bisnis digital, yang siap mendampingi Anda dalam setiap tahap transformasi digital.') }}</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="layanan">
        <div class="services-header" data-aos="fade-up">
            <h2>{{ __('Layanan Kami') }}</h2>
            <p>{{ __('Kami menawarkan solusi digital sesuai kebutuhan bisnis Anda.') }}</p>
        </div>
        <div class="services-grid">
            <div class="service-card" data-aos="zoom-in" data-aos-delay="0">
                <div class="service-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3>{{ __('Website Development') }}</h3>
                <p>{{ __('Website profesional & responsif untuk bisnis Anda.') }}</p>
            </div>
            <div class="service-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="service-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>{{ __('Mobile App Development') }}</h3>
                <p>{{ __('Aplikasi mobile Android yang powerful dan user-friendly.') }}</p>
            </div>
            <div class="service-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="service-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>{{ __('UI/UX Design') }}</h3>
                <p>{{ __('Desain antarmuka yang menarik dan pengalaman pengguna yang optimal.') }}</p>
            </div>

        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="harga">
        <div class="pricing-header" data-aos="fade-up">
            <h2>{{ __('Paket Harga') }}</h2>
            <p>{{ __('Pilih paket yang sesuai dengan kebutuhan dan budget bisnis Anda') }}</p>
        </div>
        <div class="pricing-grid">
            <!-- Basic Package -->
                <div class="pricing-card" data-aos="zoom-in" data-aos-delay="0">
                    <div class="pricing-header-card">
                        <div class="pricing-name">{{ __('BASIC') }}</div>
                        <div class="pricing-price">Rp 500.000 – 1.000.000</div>
                        <div class="pricing-subtitle">{{ __('Cocok untuk UMKM, portofolio, atau usaha kecil') }}</div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> {{ __('3 halaman utama (Home, Tentang, Kontak)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Template profesional') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Responsif (HP & laptop)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Tombol WhatsApp & Google Maps') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('1x revisi desain') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Upload ke hosting') }}</li>
                    </ul>
                    <div class="pricing-bonus">
                        <div class="pricing-bonus-title">
                            <i class="fas fa-gift"></i> {{ __('BONUS') }}
                        </div>
                        <div class="pricing-bonus-text">{{ __('Panduan update konten sederhana') }}</div>
                    </div>
                    <a href="#contact" class="pricing-button">
                        {{ __('Pilih Paket') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Standard Package -->
                <div class="pricing-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="pricing-header-card">
                        <div class="pricing-name">{{ __('STANDARD') }}</div>
                        <div class="pricing-price">Rp 1.000.000 – 2.500.000</div>
                        <div class="pricing-subtitle">{{ __('Cocok untuk perusahaan kecil dan lembaga') }}</div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> {{ __('5–7 halaman (Home, Tentang, Layanan, Produk, Galeri, Kontak)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Desain semi-kustom sesuai brand') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('CMS (WordPress/Laravel)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('SEO dasar, SSL gratis') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Form kontak otomatis ke WhatsApp') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('3x revisi desain') }}</li>
                    </ul>
                    <div class="pricing-bonus">
                        <div class="pricing-bonus-title">
                            <i class="fas fa-gift"></i> {{ __('BONUS') }}
                        </div>
                        <div class="pricing-bonus-text">{{ __('Training CMS + Maintenance 1 minggu') }}</div>
                    </div>
                    <a href="#contact" class="pricing-button">
                        {{ __('Pilih Paket') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Premium Package - Featured -->
                <div class="pricing-card featured" data-aos="zoom-in" data-aos-delay="200">
                    <div class="pricing-badge">{{ __('POPULER') }}</div>
                    <div class="pricing-header-card">
                        <div class="pricing-name">{{ __('PREMIUM') }}</div>
                        <div class="pricing-price">Rp 2.500.000 – 5.000.000</div>
                        <div class="pricing-subtitle">{{ __('Cocok untuk instansi, startup, atau brand besar') }}</div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> {{ __('8–12 halaman dinamis (Home, Layanan, Produk, Berita, Galeri, Kontak, dll)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Desain full custom (UI/UX)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('CMS Laravel/Next.js kustom') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('SEO Pro, Analytics, & keamanan tinggi') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Integrasi WhatsApp API / Chatbot') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('5x revisi desain') }}</li>
                    </ul>
                    <div class="pricing-bonus">
                        <div class="pricing-bonus-title">
                            <i class="fas fa-gift"></i> {{ __('BONUS') }}
                        </div>
                        <div class="pricing-bonus-text">{{ __('Maintenance 1 bulan + Dokumentasi lengkap') }}</div>
                    </div>
                    <a href="#contact" class="pricing-button">
                        {{ __('Pilih Paket') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Custom Package -->
                <div class="pricing-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="pricing-header-card">
                        <div class="pricing-name">{{ __('CUSTOM') }}</div>
                        <div class="pricing-price">Rp 5.000.000 – 25.000.000+</div>
                        <div class="pricing-subtitle">{{ __('Cocok untuk korporasi, dinas, dan proyek sistem besar') }}</div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> {{ __('Desain eksklusif full custom') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Multi-role login (admin, user, editor)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Dashboard laporan real-time') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Integrasi API (Payment, Maps, ERP, dll)') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Multi bahasa & keamanan enterprise') }}</li>
                        <li><i class="fas fa-check-circle"></i> {{ __('Revisi unlimited') }}</li>
                    </ul>
                    <div class="pricing-bonus">
                        <div class="pricing-bonus-title">
                            <i class="fas fa-gift"></i> {{ __('BONUS') }}
                        </div>
                        <div class="pricing-bonus-text">{{ __('Maintenance 1 bulan + Training + Dokumentasi teknis') }}</div>
                    </div>
                    <a href="#contact" class="pricing-button">
                        {{ __('Pilih Paket') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="portfolio" id="portofolio">
        <div class="portfolio-header" data-aos="fade-up">
            <h2>{{ __('Portofolio Kami') }}</h2>
            <p>{{ __('Lihat beberapa proyek yang telah kami kerjakan dengan hasil yang memuaskan') }}</p>
        </div>
        <div class="portfolio-grid">
            @forelse($portfolios as $index => $portfolio)
            <div class="portfolio-card" data-aos="flip-left" data-aos-delay="{{ $index * 100 }}">
                <div class="portfolio-image">
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                    @else
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='50' y='100' width='500' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='24' fill='%23ffffff' text-anchor='middle'%3EProject%3C/text%3E%3C/svg%3E" alt="{{ $portfolio->title }}">
                    @endif
                    <span class="portfolio-label">{{ $portfolio->category }}</span>
                </div>
                <div class="portfolio-content">
                    <h3>{{ $portfolio->title }}</h3>
                    <p>{{ Str::limit($portfolio->description, 150) }}</p>
                    <a href="{{ route('portfolio.show', $portfolio->id) }}" class="portfolio-link">
                        {{ __('Lihat Detail') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="portfolio-card" data-aos="flip-left" data-aos-delay="0">
                <div class="portfolio-image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='50' y='100' width='500' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='24' fill='%23ffffff' text-anchor='middle'%3EProject%3C/text%3E%3C/svg%3E" alt="Portfolio">
                    <span class="portfolio-label">{{ __('Website') }}</span>
                </div>
                <div class="portfolio-content">
                    <h3>{{ __('Belum ada portfolio') }}</h3>
                    <p>{{ __('Portfolio akan ditambahkan segera.') }}</p>
                </div>
            </div>
            @endforelse
        </div>
        <div class="portfolio-cta">
            <a href="{{ route('portfolio.index') }}" class="portfolio-all-button">
                {{ __('Lihat Semua Portofolio') }} <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog" id="blog">
        <div class="blog-header" data-aos="fade-up">
            <h2>{{ __('Blog & Artikel') }}</h2>
            <p>{{ __('Tips, trik, dan insight terbaru seputar teknologi dan transformasi digital') }}</p>
        </div>
        <div class="blog-grid">
            @forelse($blogs as $index => $blog)
            <article class="blog-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="blog-image">
                    @if($blog->featured_image)
                        <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}">
                    @else
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.3'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3EBlog%3C/text%3E%3C/svg%3E" alt="{{ $blog->title }}">
                    @endif
                    <div class="blog-category">{{ $blog->category }}</div>
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="fas fa-calendar"></i> {{ $blog->published_at ? $blog->published_at->format('d M Y') : $blog->created_at->format('d M Y') }}</span>
                        @if($blog->read_time)
                            <span><i class="fas fa-clock"></i> {{ $blog->read_time }} min read</span>
                        @endif
                    </div>
                    <h3>{{ $blog->title }}</h3>
                    <p>{{ Str::limit($blog->excerpt, 120) }}</p>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="blog-read-more">
                        {{ __('Baca Selengkapnya') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            @empty
            <article class="blog-card" data-aos="fade-up" data-aos-delay="0">
                <div class="blog-image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.3'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3EBlog%3C/text%3E%3C/svg%3E" alt="Blog">
                    <div class="blog-category">{{ __('Artikel') }}</div>
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="fas fa-calendar"></i> {{ now()->format('d M Y') }}</span>
                        <span><i class="fas fa-clock"></i> 5 min read</span>
                    </div>
                    <h3>{{ __('Belum ada artikel') }}</h3>
                    <p>{{ __('Artikel blog akan ditambahkan segera.') }}</p>
                </div>
            </article>
            @endforelse
        </div>
        <div class="blog-cta">
            <a href="{{ route('blog.index') }}" class="blog-all-button">
                {{ __('Lihat Semua Artikel') }} <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial" id="testimoni">
        <div class="testimonial-header" data-aos="fade-up">
            <h2>{{ __('Apa Kata Mereka?') }}</h2>
            <p>{{ __('Testimoni dari klien yang telah mempercayakan proyeknya kepada kami') }}</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card" data-aos="flip-up" data-aos-delay="0">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">{{ __('Tim Inasoft sangat profesional dan responsif. Mereka berhasil mengubah ide kami menjadi aplikasi mobile yang luar biasa. Hasilnya melebihi ekspektasi!') }}</p>
                <div class="testimonial-author">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%233367E0' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3EA%3C/text%3E%3C/svg%3E" alt="Client">
                    <div class="author-info">
                        <h4>{{ __('Ahmad Rizki') }}</h4>
                        <p>{{ __('CEO, TechStart Indonesia') }}</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card" data-aos="flip-up" data-aos-delay="100">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">{{ __('Website e-commerce yang dibuat sangat user-friendly dan performa loading-nya cepat. Penjualan online kami meningkat 150% sejak menggunakan sistem baru ini.') }}</p>
                <div class="testimonial-author">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%23FF9F43' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3ES%3C/text%3E%3C/svg%3E" alt="Client">
                    <div class="author-info">
                        <h4>{{ __('Siti Nurhaliza') }}</h4>
                        <p>{{ __('Owner, Batik Nusantara') }}</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card" data-aos="flip-up" data-aos-delay="200">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">{{ __('Sangat puas dengan layanan konsultasi IT mereka. Mereka membantu kami merancang infrastruktur digital yang scalable dan efisien untuk perusahaan kami.') }}</p>
                <div class="testimonial-author">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%2324398D' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3EB%3C/text%3E%3C/svg%3E" alt="Client">
                    <div class="author-info">
                        <h4>{{ __('Budi Santoso') }}</h4>
                        <p>{{ __('IT Manager, PT Maju Bersama') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq" id="faq">
        <div class="faq-header" data-aos="fade-up">
            <h2>{{ __('Pertanyaan yang Sering Diajukan') }}</h2>
            <p>{{ __('Temukan jawaban atas pertanyaan umum tentang layanan kami') }}</p>
        </div>
        <div class="faq-container">
            <div class="faq-item" data-aos="fade-right" data-aos-delay="0">
                <div class="faq-question">
                    <h3>{{ __('Berapa lama waktu yang dibutuhkan untuk membuat website?') }}</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ __('Waktu pengerjaan bervariasi tergantung kompleksitas proyek. Website sederhana biasanya selesai dalam 2-4 minggu, sementara proyek yang lebih kompleks bisa memakan waktu 2-3 bulan. Kami akan memberikan timeline yang jelas setelah konsultasi awal.') }}</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>{{ __('Apakah ada biaya maintenance setelah website selesai?') }}</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ __('Kami menyediakan free maintenance untuk periode tertentu sesuai paket yang dipilih. Setelah itu, Anda bisa memilih paket maintenance bulanan atau per-insiden sesuai kebutuhan. Maintenance mencakup update konten, bug fixes, dan backup rutin.') }}</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>{{ __('Apakah saya bisa request revisi desain?') }}</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ __('Tentu saja! Setiap paket sudah termasuk sejumlah revisi desain. Paket Basic mendapat 1x revisi, Standard 3x revisi, Premium 5x revisi, dan Custom unlimited revisi. Kami berkomitmen untuk memastikan hasil akhir sesuai dengan harapan Anda.') }}</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>{{ __('Teknologi apa saja yang digunakan?') }}</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ __('Kami menggunakan teknologi modern dan terpercaya seperti Laravel, React, Next.js, Vue.js untuk web development, serta React Native dan Flutter untuk mobile app. Pilihan teknologi disesuaikan dengan kebutuhan dan spesifikasi proyek Anda.') }}</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>{{ __('Apakah website yang dibuat sudah SEO-friendly?') }}</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ __('Ya, semua website yang kami buat sudah dioptimasi untuk SEO. Mulai dari paket Standard ke atas, kami implementasikan SEO dasar. Untuk hasil optimal, paket Premium dan Custom dilengkapi dengan SEO Pro dan Google Analytics integration.') }}</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>{{ __('Bagaimana sistem pembayarannya?') }}</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ __('Sistem pembayaran kami fleksibel. Umumnya dibagi menjadi 3 tahap: 30% DP di awal, 40% saat desain disetujui, dan 30% sisanya setelah project selesai. Untuk proyek besar, kami bisa menyesuaikan skema pembayaran sesuai kesepakatan.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="kontak">
        <div class="contact-container">
            <div class="contact-info" data-aos="fade-right">
                <h2>{{ __('Mari Wujudkan Ide Digital Anda') }}</h2>
                <p>{{ __('Hubungi kami untuk konsultasi gratis dan diskusikan kebutuhan proyek Anda. Tim kami siap membantu mewujudkan solusi digital terbaik untuk bisnis Anda.') }}</p>

                <div class="contact-details">
                    <div class="contact-item" data-aos="fade-up" data-aos-delay="0">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>{{ __('Alamat') }}</h4>
                            <p>Jl. Teuku Umar No. 123<br>Bandar Lampung, Indonesia 35214</p>
                        </div>
                    </div>

                    <div class="contact-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h4>{{ __('Telepon') }}</h4>
                            <p>+62 812 3456 7890<br>+62 821 9876 5432</p>
                        </div>
                    </div>

                    <div class="contact-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>{{ __('Email') }}</h4>
                            <p>info@inasoft.id<br>hello@inasoft.id</p>
                        </div>
                    </div>

                    <div class="contact-item" data-aos="fade-up" data-aos-delay="300">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h4>{{ __('Jam Kerja') }}</h4>
                            <p>{{ __('Senin - Jumat: 09:00 - 18:00') }}<br>{{ __('Sabtu: 09:00 - 15:00') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper" data-aos="fade-left" data-aos-delay="200">
                <form class="contact-form" id="contactForm">
                    <h3>{{ __('Kirim Pesan') }}</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">{{ __('Nama Lengkap') }}</label>
                            <input type="text" id="name" name="name" required placeholder="{{ __('Masukkan nama Anda') }}">
                        </div>
                        <div class="form-group">
                            <label for="email">{{ __('Email') }}</label>
                            <input type="email" id="email" name="email" required placeholder="{{ __('Masukkan email Anda') }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">{{ __('Nomor Telepon') }}</label>
                            <input type="tel" id="phone" name="phone" required placeholder="{{ __('Masukkan nomor telepon') }}">
                        </div>
                        <div class="form-group">
                            <label for="subject">{{ __('Subjek') }}</label>
                            <select id="subject" name="subject" required>
                                <option value="">{{ __('Pilih layanan') }}</option>
                                <option value="website">{{ __('Website Development') }}</option>
                                <option value="mobile">{{ __('Mobile App Development') }}</option>
                                <option value="uiux">{{ __('UI/UX Design') }}</option>
                                <option value="marketing">{{ __('Digital Marketing') }}</option>
                                <option value="cloud">{{ __('Cloud Solutions') }}</option>
                                <option value="consulting">{{ __('IT Consulting') }}</option>
                                <option value="other">{{ __('Lainnya') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">{{ __('Pesan') }}</label>
                        <textarea id="message" name="message" rows="5" required placeholder="{{ __('Ceritakan kebutuhan proyek Anda...') }}"></textarea>
                    </div>
                    <button type="submit" class="submit-button">
                        <i class="fas fa-paper-plane"></i>
                        {{ __('Kirim Pesan') }}
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-about">
                <h3>
                    <img src="{{ asset('assets/images/logo/logo-white.png') }}" alt="Inasoft.id Logo" class="footer-logo">
                </h3>
                <p>{{ __('Inasoft adalah perusahaan teknologi yang berkomitmen menghadirkan solusi digital inovatif untuk membantu bisnis Anda berkembang di era digital.') }}</p>
                <div class="footer-social">
                    <a href="#" class="social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>{{ __('Perusahaan') }}</h4>
                <ul>
                    <li><a href="#tentang">{{ __('Tentang Kami') }}</a></li>
                    <li><a href="#layanan">{{ __('Layanan') }}</a></li>
                    <li><a href="#portofolio">{{ __('Portofolio') }}</a></li>
                    <li><a href="#blog">{{ __('Blog') }}</a></li>
                    <li><a href="#karir">{{ __('Karir') }}</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>{{ __('Layanan') }}</h4>
                <ul>
                    <li><a href="#">{{ __('Website Development') }}</a></li>
                    <li><a href="#">{{ __('Mobile App Development') }}</a></li>
                    <li><a href="#">{{ __('UI/UX Design') }}</a></li>
                    <li><a href="#">{{ __('Digital Marketing') }}</a></li>
                    <li><a href="#">{{ __('Cloud Solutions') }}</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>{{ __('Kontak') }}</h4>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Jl. Teuku Umar No. 123<br>Bandar Lampung, Indonesia</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+62 812 3456 7890</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@inasoft.id</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 <a href="#">Inasoft.id</a>. {{ __('All rights reserved.') }} | {{ __('Made with') }} <i class="fas fa-heart" style="color: #FF9F43;"></i> {{ __('in Indonesia') }}</p>
        </div>
    </footer>

    <!-- Sticky CTA -->
    <a href="https://wa.me/62XXXXXXXXXX" class="sticky-cta" target="_blank">
        <i class="fab fa-whatsapp"></i>
        {{ __('Hubungi Kami') }}
    </a>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
