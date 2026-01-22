import { Link } from '@inertiajs/react';

export default function Footer() {
    return (
        <footer className="footer">
            <div className="footer-content">
                <div className="footer-about">
                    <h3>
                        <img src="/assets/images/logo/logo-white.png" alt="Inasoft.id Logo" className="footer-logo" />
                    </h3>
                    <p>Inasoft adalah perusahaan teknologi yang berkomitmen menghadirkan solusi digital inovatif untuk membantu bisnis Anda berkembang di era digital.</p>
                    <div className="footer-social">
                        <a href="#" className="social-icon" target="_blank"><i className="fab fa-facebook-f"></i></a>
                        <a href="#" className="social-icon" target="_blank"><i className="fab fa-twitter"></i></a>
                        <a href="#" className="social-icon" target="_blank"><i className="fab fa-instagram"></i></a>
                        <a href="#" className="social-icon" target="_blank"><i className="fab fa-linkedin-in"></i></a>
                        <a href="#" className="social-icon" target="_blank"><i className="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div className="footer-links">
                    <h4>Perusahaan</h4>
                    <ul>
                        <li><a href="#tentang">Tentang Kami</a></li>
                        <li><a href="#layanan">Layanan</a></li>
                        <li><a href="#portofolio">Portofolio</a></li>
                        <li><a href="#blog">Blog</a></li>
                        <li><a href="#karir">Karir</a></li>
                    </ul>
                </div>

                <div className="footer-links">
                    <h4>Layanan</h4>
                    <ul>
                        <li><a href="#">Website Development</a></li>
                        <li><a href="#">Mobile App Development</a></li>
                        <li><a href="#">UI/UX Design</a></li>
                        <li><a href="#">Digital Marketing</a></li>
                        <li><a href="#">Cloud Solutions</a></li>
                    </ul>
                </div>

                <div className="footer-links">
                    <h4>Kontak</h4>
                    <div className="footer-contact-item">
                        <i className="fas fa-map-marker-alt"></i>
                        <span>Jl. Teuku Umar No. 123<br />Bandar Lampung, Indonesia</span>
                    </div>
                    <div className="footer-contact-item">
                        <i className="fas fa-phone"></i>
                        <span>+62 812 3456 7890</span>
                    </div>
                    <div className="footer-contact-item">
                        <i className="fas fa-envelope"></i>
                        <span>info@inasoft.id</span>
                    </div>
                </div>
            </div>

            <div className="footer-bottom">
                <p>&copy; 2025 <a href="#">Inasoft.id</a>. All rights reserved. | Made with <i className="fas fa-heart" style={{color: '#FF9F43'}}></i> in Indonesia</p>
            </div>
        </footer>
    );
}
