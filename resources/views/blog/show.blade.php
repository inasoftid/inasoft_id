<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $blog['title'] }} - Inasoft.id</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
</head>
<body>
    <!-- Navbar -->
    @include('partials.navbar-pages')

    <!-- Blog Detail Header -->
    <section class="blog-detail-header">
        <div class="blog-detail-container" data-aos="fade-up">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">{{ __('Home') }}</a>
                <span><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('blog.index') }}">{{ __('Blog') }}</a>
                <span><i class="fas fa-chevron-right"></i></span>
                <span>{{ $blog['title'] }}</span>
            </div>
            <span class="blog-category-badge">{{ $blog['category'] }}</span>
            <h1>{{ $blog['title'] }}</h1>
            <div class="blog-detail-meta">
                <div class="author-info-inline">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%233367E0' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3E{{ substr($blog['author'], 0, 1) }}%3C/text%3E%3C/svg%3E" alt="{{ $blog['author'] }}">
                    <span>{{ $blog['author'] }}</span>
                </div>
                <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($blog['date'])->format('d F Y') }}</span>
                <span><i class="fas fa-clock"></i> {{ $blog['read_time'] }}</span>
            </div>
        </div>
    </section>

    <!-- Blog Detail Content -->
    <section class="blog-detail-content">
        <div class="blog-detail-main">
            <div class="blog-detail-image" data-aos="fade-right">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Crect fill='%233367E0' width='1200' height='600'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='200' y='150' width='800' height='300' rx='20'/%3E%3C/g%3E%3Ctext x='600' y='330' font-family='Arial' font-size='30' fill='%23ffffff' text-anchor='middle'%3E{{ $blog['category'] }}%3C/text%3E%3C/svg%3E" alt="{{ $blog['title'] }}">
            </div>

            <div class="blog-detail-article" data-aos="fade-left" data-aos-delay="100">
                {!! $blog['content'] !!}
            </div>

            <div class="blog-detail-tags" data-aos="fade-up" data-aos-delay="200">
                <h4>{{ __('Tags') }}:</h4>
                <div class="tags-list">
                    @foreach($blog['tags'] as $tag)
                    <span class="tag-badge">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>

            <div class="blog-detail-author" data-aos="fade-up" data-aos-delay="300">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%233367E0' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3E{{ substr($blog['author'], 0, 1) }}%3C/text%3E%3C/svg%3E" alt="{{ $blog['author'] }}">
                <div class="author-info-detail">
                    <h4>{{ $blog['author'] }}</h4>
                    <p>{{ $blog['author_bio'] }}</p>
                </div>
            </div>

            <div class="blog-detail-share" data-aos="fade-up" data-aos-delay="400">
                <h4>{{ __('Bagikan Artikel') }}:</h4>
                <div class="share-buttons">
                    <a href="#" class="share-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="share-btn twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="share-btn linkedin"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="share-btn whatsapp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="blog-detail-sidebar">
            <div class="blog-sidebar-card" data-aos="fade-up" data-aos-delay="500">
                <h3>{{ __('Artikel Terkait') }}</h3>
                @foreach($relatedBlogs as $related)
                <div class="related-blog-item">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%233367E0' width='100' height='100'/%3E%3C/svg%3E" alt="{{ $related['title'] }}">
                    <div class="related-blog-info">
                        <h4><a href="{{ route('blog.show', $related['id']) }}">{{ $related['title'] }}</a></h4>
                        <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($related['date'])->format('d M Y') }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="blog-sidebar-card" data-aos="fade-up" data-aos-delay="600">
                <h3>{{ __('Kategori') }}</h3>
                <ul class="category-list">
                    <li><a href="#">Web Development <span>(15)</span></a></li>
                    <li><a href="#">UI/UX Design <span>(12)</span></a></li>
                    <li><a href="#">Digital Marketing <span>(8)</span></a></li>
                    <li><a href="#">Backend Development <span>(10)</span></a></li>
                    <li><a href="#">Architecture <span>(6)</span></a></li>
                </ul>
            </div>

            <div class="blog-sidebar-cta" data-aos="fade-up" data-aos-delay="700">
                <h3>{{ __('Butuh Solusi Digital?') }}</h3>
                <p>{{ __('Konsultasikan kebutuhan proyek Anda dengan tim expert kami') }}</p>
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
