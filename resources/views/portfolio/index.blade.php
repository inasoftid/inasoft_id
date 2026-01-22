<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Portofolio') }} - Inasoft.id</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
</head>
<body>
    <!-- Navbar -->
    @include('partials.navbar-pages')

    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-content" data-aos="fade-up">
            <h1>{{ __('Portofolio Kami') }}</h1>
            <p>{{ __('Lihat koleksi lengkap proyek yang telah kami kerjakan dengan berbagai klien dari berbagai industri') }}</p>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">{{ __('Home') }}</a>
                <span><i class="fas fa-chevron-right"></i></span>
                <span>{{ __('Portofolio') }}</span>
            </div>
        </div>
    </section>

    <!-- Portfolio Filter -->
    <section class="portfolio-page">
        <div class="portfolio-filters" data-aos="fade-up" data-aos-delay="100">
            <button class="filter-btn active" data-filter="all">{{ __('Semua') }}</button>
            <button class="filter-btn" data-filter="website">{{ __('Website') }}</button>
            <button class="filter-btn" data-filter="mobile-app">{{ __('Mobile App') }}</button>
            <button class="filter-btn" data-filter="dashboard">{{ __('Dashboard') }}</button>
            <button class="filter-btn" data-filter="system">{{ __('System') }}</button>
        </div>

        <div class="portfolio-grid-page">
            @forelse($portfolios as $index => $portfolio)
            <div class="portfolio-card-page" data-category="{{ strtolower(str_replace(' ', '-', $portfolio->category)) }}" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="portfolio-image-page">
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                    @else
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3E{{ $portfolio->category }}%3C/text%3E%3C/svg%3E" alt="{{ $portfolio->title }}">
                    @endif
                    <div class="portfolio-overlay">
                        <a href="{{ route('portfolio.show', $portfolio->id) }}" class="portfolio-view-btn">
                            <i class="fas fa-eye"></i>
                            {{ __('Lihat Detail') }}
                        </a>
                    </div>
                    <span class="portfolio-label-page">{{ $portfolio->category }}</span>
                </div>
                <div class="portfolio-content-page">
                    <div class="portfolio-meta-page">
                        <span><i class="fas fa-user"></i> {{ $portfolio->client }}</span>
                        <span><i class="fas fa-calendar"></i> {{ $portfolio->year }}</span>
                    </div>
                    <h3>{{ $portfolio->title }}</h3>
                    <p>{{ Str::limit($portfolio->description, 150) }}</p>
                    @if($portfolio->technologies)
                    <div class="portfolio-tech">
                        @foreach(explode(',', $portfolio->technologies) as $tech)
                        <span class="tech-badge">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                    @endif
                    <a href="{{ route('portfolio.show', $portfolio->id) }}" class="portfolio-link-page">
                        {{ __('Lihat Detail') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="empty-state" data-aos="fade-up">
                <i class="fas fa-folder-open"></i>
                <h3>{{ __('Belum Ada Portfolio') }}</h3>
                <p>{{ __('Portfolio akan ditambahkan segera.') }}</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content" data-aos="fade-up">
            <h2>{{ __('Siap Memulai Proyek Anda?') }}</h2>
            <p>{{ __('Mari diskusikan kebutuhan proyek Anda dan wujudkan ide digital yang inovatif bersama tim kami') }}</p>
            <a href="{{ route('home') }}#kontak" class="cta-btn-large">
                <i class="fas fa-comments"></i>
                {{ __('Konsultasi Gratis') }}
            </a>
        </div>
    </section>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Sticky CTA -->
    <a href="https://wa.me/62XXXXXXXXXX" class="sticky-cta" target="_blank">
        <i class="fab fa-whatsapp"></i>
        {{ __('Hubungi Kami') }}
    </a>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/portfolio.js') }}"></script>
</body>
</html>
