<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Blog') }} - Inasoft.id</title>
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
            <h1>{{ __('Blog & Artikel') }}</h1>
            <p>{{ __('Tips, trik, dan insight terbaru seputar teknologi, development, dan transformasi digital') }}</p>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">{{ __('Home') }}</a>
                <span><i class="fas fa-chevron-right"></i></span>
                <span>{{ __('Blog') }}</span>
            </div>
        </div>
    </section>

    <!-- Blog Grid -->
    <section class="blog-page">
        <div class="blog-grid-page">
            @foreach($blogs as $index => $blog)
            <article class="blog-card-page" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="blog-image-page">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.3'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3E{{ $blog['category'] }}%3C/text%3E%3C/svg%3E" alt="{{ $blog['title'] }}">
                    <div class="blog-category-page">{{ $blog['category'] }}</div>
                </div>
                <div class="blog-content-page">
                    <div class="blog-meta-page">
                        <span><i class="fas fa-user"></i> {{ $blog['author'] }}</span>
                        <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($blog['date'])->format('d M Y') }}</span>
                        <span><i class="fas fa-clock"></i> {{ $blog['read_time'] }}</span>
                    </div>
                    <h3>{{ $blog['title'] }}</h3>
                    <p>{{ $blog['excerpt'] }}</p>
                    <a href="{{ route('blog.show', $blog['id']) }}" class="blog-read-more-page">
                        {{ __('Baca Selengkapnya') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination (if needed later) -->
        <!--
        <div class="pagination">
            <button class="pagination-btn"><i class="fas fa-chevron-left"></i></button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button class="pagination-btn"><i class="fas fa-chevron-right"></i></button>
        </div>
        -->
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="newsletter-content" data-aos="fade-up">
            <div class="newsletter-text">
                <h2>{{ __('Dapatkan Update Terbaru') }}</h2>
                <p>{{ __('Subscribe newsletter kami untuk mendapatkan artikel dan tips terbaru langsung ke email Anda') }}</p>
            </div>
            <form class="newsletter-form">
                <input type="email" placeholder="{{ __('Masukkan email Anda') }}" required>
                <button type="submit">
                    <i class="fas fa-paper-plane"></i>
                    {{ __('Subscribe') }}
                </button>
            </form>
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
