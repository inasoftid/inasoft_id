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
                <li><a href="{{ route('home') }}#tentang">{{ __('Tentang Kami') }}</a></li>
                <li><a href="{{ route('home') }}#layanan">{{ __('Layanan') }}</a></li>
                <li><a href="{{ route('portfolio.index') }}">{{ __('Portofolio') }}</a></li>
                <li><a href="{{ route('blog.index') }}">{{ __('Blog') }}</a></li>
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
        <p>&copy; 2025 <a href="{{ route('home') }}">Inasoft.id</a>. {{ __('All rights reserved.') }} | {{ __('Made with') }} <i class="fas fa-heart" style="color: #FF9F43;"></i> {{ __('in Indonesia') }}</p>
    </div>
</footer>
