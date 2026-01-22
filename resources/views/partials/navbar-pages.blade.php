<!-- Navbar for Pages (Portfolio, Blog) -->
<nav class="navbar scrolled navbar-pages">
    <div class="logo">
        <a href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Inasoft.id Logo">
        </a>
    </div>
    <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <ul class="nav-menu">
        <li><a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'active' : '' }}">{{ __('Portofolio') }}</a></li>
        <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">{{ __('Blog') }}</a></li>
        <li><a href="{{ route('home') }}">{{ __('Kembali ke Beranda') }}</a></li>
        <li class="lang-selector">
            <div class="lang-current">
                <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID">
                <span>{{ __('ID') }}</span>
                <i class="fas fa-chevron-down lang-chevron"></i>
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
        <li><a href="{{ route('home') }}#contact" class="cta-button">{{ __('Hubungi Kami') }}</a></li>
    </ul>
</nav>
