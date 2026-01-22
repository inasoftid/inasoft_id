import { Link, usePage } from '@inertiajs/react';
import { useState, useEffect } from 'react';

export default function Navbar({ mode = 'home' }) {
    const [scrolled, setScrolled] = useState(mode === 'pages');
    const [menuOpen, setMenuOpen] = useState(false);
    const { url } = usePage();

    useEffect(() => {
        if (mode === 'home') {
            const handleScroll = () => {
                setScrolled(window.scrollY > 50);
            };

            window.addEventListener('scroll', handleScroll);
            return () => window.removeEventListener('scroll', handleScroll);
        }
    }, [mode]);

    const isActive = (path) => {
        return url.startsWith(path);
    };

    // Navbar untuk halaman Portfolio & Blog
    if (mode === 'pages') {
        return (
            <nav className="navbar scrolled navbar-pages">
                <div className="logo">
                    <Link href="/">
                        <img src="/assets/images/logo/logo.png" alt="Inasoft.id Logo" />
                    </Link>
                </div>
                <div className={`hamburger ${menuOpen ? 'active' : ''}`} onClick={() => setMenuOpen(!menuOpen)}>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <ul className={`nav-menu ${menuOpen ? 'active' : ''}`}>
                    <li><Link href="/portfolio" className={isActive('/portfolio') ? 'active' : ''}>Portofolio</Link></li>
                    <li><Link href="/blog" className={isActive('/blog') ? 'active' : ''}>Blog</Link></li>
                    <li><Link href="/">Kembali ke Beranda</Link></li>
                    <li className="lang-selector">
                        <div className="lang-current">
                            <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID" />
                            <span>ID</span>
                            <i className="fas fa-chevron-down lang-chevron"></i>
                        </div>
                        <ul className="lang-dropdown">
                            <li>
                                <a href="?lang=id" className="lang-option">
                                    <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID" />
                                    <span>Indonesia</span>
                                </a>
                            </li>
                            <li>
                                <a href="?lang=en" className="lang-option">
                                    <img src="https://flagcdn.com/w20/us.png" width="20" alt="EN" />
                                    <span>English</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li><Link href="/#kontak" className="cta-button">Hubungi Kami</Link></li>
                </ul>
            </nav>
        );
    }

    // Navbar untuk halaman Home (default)
    return (
        <nav className={`navbar ${scrolled ? 'scrolled' : ''}`}>
            <div className="logo">
                <img src="/assets/images/logo/logo-white.png" alt="Inasoft.id Logo" className="logo-white" />
                <img src="/assets/images/logo/logo.png" alt="Inasoft.id Logo" className="logo-colored" />
            </div>
            <div className={`hamburger ${menuOpen ? 'active' : ''}`} onClick={() => setMenuOpen(!menuOpen)}>
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul className={`nav-menu ${menuOpen ? 'active' : ''}`}>
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#tentang">Tentang Kami</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><Link href="/portfolio">Portofolio</Link></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><Link href="/blog">Blog</Link></li>
                <li className="lang-selector">
                    <div className="lang-current">
                        <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID" />
                        <span>ID</span>
                        <i className="fas fa-chevron-down"></i>
                    </div>
                    <ul className="lang-dropdown">
                        <li>
                            <a href="?lang=id" className="lang-option">
                                <img src="https://flagcdn.com/w20/id.png" width="20" alt="ID" />
                                <span>Indonesia</span>
                            </a>
                        </li>
                        <li>
                            <a href="?lang=en" className="lang-option">
                                <img src="https://flagcdn.com/w20/us.png" width="20" alt="EN" />
                                <span>English</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li><a href="#kontak" className="cta-button">Hubungi Kami</a></li>
            </ul>
        </nav>
    );
}
