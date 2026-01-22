<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portfolio->title }} - Inasoft.id</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
</head>
<body>
    <!-- Navbar -->
    @include('partials.navbar-pages')

    <!-- Portfolio Detail Hero -->
    <section class="portfolio-detail-hero">
        <div class="portfolio-detail-container" data-aos="fade-up">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">{{ __('Home') }}</a>
                <span><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('portfolio.index') }}">{{ __('Portofolio') }}</a>
                <span><i class="fas fa-chevron-right"></i></span>
                <span>{{ $portfolio->title }}</span>
            </div>
            <h1>{{ $portfolio->title }}</h1>
            <div class="portfolio-detail-meta">
                <span class="portfolio-category-badge">{{ $portfolio->category }}</span>
                <span><i class="fas fa-user"></i> {{ $portfolio->client }}</span>
                <span><i class="fas fa-calendar"></i> {{ $portfolio->year }}</span>
            </div>
        </div>
    </section>

    <!-- Portfolio Detail Content -->
    <section class="portfolio-detail-content">
        <div class="portfolio-detail-main">
            <div class="portfolio-detail-image" data-aos="fade-right">
                @if($portfolio->image)
                    <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                @else
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Crect fill='%233367E0' width='1200' height='600'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='200' y='150' width='800' height='300' rx='20'/%3E%3C/g%3E%3Ctext x='600' y='330' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3E{{ $portfolio->title }}%3C/text%3E%3C/svg%3E" alt="{{ $portfolio->title }}">
                @endif
            </div>

            <div class="portfolio-detail-description" data-aos="fade-left" data-aos-delay="100">
                <h2>{{ __('Deskripsi Proyek') }}</h2>
                <p>{{ $portfolio->description }}</p>
            </div>

            @if($portfolio->technologies)
            <div class="portfolio-detail-features" data-aos="fade-up" data-aos-delay="200">
                <h2>{{ __('Teknologi yang Digunakan') }}</h2>
                <div class="tech-stack">
                    @foreach(explode(',', $portfolio->technologies) as $tech)
                    <span class="tech-badge-large">{{ trim($tech) }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            @if($portfolio->link)
            <div class="portfolio-detail-result" data-aos="fade-up" data-aos-delay="300">
                <h2>{{ __('Link Project') }}</h2>
                <a href="{{ $portfolio->link }}" target="_blank" class="btn btn-primary">
                    <i class="fas fa-external-link-alt"></i> {{ __('Kunjungi Website') }}
                </a>
            </div>
            @endif
        </div>

        <div class="portfolio-detail-sidebar">
            <div class="portfolio-info-card" data-aos="fade-up" data-aos-delay="400">
                <h3>{{ __('Informasi Proyek') }}</h3>
                <div class="info-item">
                    <label>{{ __('Klien') }}</label>
                    <span>{{ $portfolio->client }}</span>
                </div>
                <div class="info-item">
                    <label>{{ __('Tahun') }}</label>
                    <span>{{ $portfolio->year }}</span>
                </div>
                <div class="info-item">
                    <label>{{ __('Kategori') }}</label>
                    <span>{{ $portfolio->category }}</span>
                </div>
            </div>

            <div class="portfolio-cta-card" data-aos="fade-up" data-aos-delay="500">
                <h3>{{ __('Tertarik dengan layanan kami?') }}</h3>
                <p>{{ __('Mari diskusikan proyek Anda') }}</p>
                <a href="{{ route('home') }}#kontak" class="cta-btn-sidebar">
                    <i class="fas fa-comments"></i>
                    {{ __('Hubungi Kami') }}
                </a>
            </div>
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
</body>
</html>
