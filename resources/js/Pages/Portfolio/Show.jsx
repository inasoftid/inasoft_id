import { Head, Link } from '@inertiajs/react';
import Layout from '@/Components/Layout';
import Navbar from '@/Components/Navbar';
import Footer from '@/Components/Footer';

export default function Show({ portfolio }) {
    return (
        <Layout>
            <Head title={`${portfolio.title} - Inasoft.id`} />

            <link rel="stylesheet" href="/assets/css/style.css" />
            <link rel="stylesheet" href="/assets/css/pages.css" />

            <Navbar />

            {/* Portfolio Detail Hero */}
            <section className="portfolio-detail-hero">
                <div className="portfolio-detail-container" data-aos="fade-up">
                    <div className="breadcrumb">
                        <Link href="/">Home</Link>
                        <span><i className="fas fa-chevron-right"></i></span>
                        <Link href="/portfolio">Portofolio</Link>
                        <span><i className="fas fa-chevron-right"></i></span>
                        <span>{portfolio.title}</span>
                    </div>
                    <h1>{portfolio.title}</h1>
                    <div className="portfolio-detail-meta">
                        <span className="portfolio-category-badge">{portfolio.category}</span>
                        <span><i className="fas fa-user"></i> {portfolio.client}</span>
                        <span><i className="fas fa-calendar"></i> {portfolio.year}</span>
                    </div>
                </div>
            </section>

            {/* Portfolio Detail Content */}
            <section className="portfolio-detail-content">
                <div className="portfolio-detail-main">
                    <div className="portfolio-detail-image" data-aos="fade-right">
                        {portfolio.image ? (
                            <img src={`/storage/${portfolio.image}`} alt={portfolio.title} />
                        ) : (
                            <img
                                src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Crect fill='%233367E0' width='1200' height='600'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='200' y='150' width='800' height='300' rx='20'/%3E%3C/g%3E%3Ctext x='600' y='330' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3E${portfolio.title}%3C/text%3E%3C/svg%3E`}
                                alt={portfolio.title}
                            />
                        )}
                    </div>

                    <div className="portfolio-detail-description" data-aos="fade-left" data-aos-delay="100">
                        <h2>Deskripsi Proyek</h2>
                        <p>{portfolio.description}</p>
                    </div>

                    {portfolio.technologies && (
                        <div className="portfolio-detail-features" data-aos="fade-up" data-aos-delay="200">
                            <h2>Teknologi yang Digunakan</h2>
                            <div className="tech-stack">
                                {portfolio.technologies.split(',').map((tech, index) => (
                                    <span key={index} className="tech-badge-large">{tech.trim()}</span>
                                ))}
                            </div>
                        </div>
                    )}

                    {portfolio.link && (
                        <div className="portfolio-detail-result" data-aos="fade-up" data-aos-delay="300">
                            <h2>Link Project</h2>
                            <a href={portfolio.link} target="_blank" className="btn btn-primary">
                                <i className="fas fa-external-link-alt"></i> Kunjungi Website
                            </a>
                        </div>
                    )}
                </div>

                <div className="portfolio-detail-sidebar">
                    <div className="portfolio-info-card" data-aos="fade-up" data-aos-delay="400">
                        <h3>Informasi Proyek</h3>
                        <div className="info-item">
                            <label>Klien</label>
                            <span>{portfolio.client}</span>
                        </div>
                        <div className="info-item">
                            <label>Tahun</label>
                            <span>{portfolio.year}</span>
                        </div>
                        <div className="info-item">
                            <label>Kategori</label>
                            <span>{portfolio.category}</span>
                        </div>
                    </div>

                    <div className="portfolio-cta-card" data-aos="fade-up" data-aos-delay="500">
                        <h3>Tertarik dengan layanan kami?</h3>
                        <p>Mari diskusikan proyek Anda</p>
                        <Link href="/#kontak" className="cta-btn-sidebar">
                            <i className="fas fa-comments"></i>
                            Hubungi Kami
                        </Link>
                    </div>
                </div>
            </section>

            <Footer />

            {/* Sticky CTA */}
            <a href="https://wa.me/62XXXXXXXXXX" className="sticky-cta" target="_blank">
                <i className="fab fa-whatsapp"></i>
                Hubungi Kami
            </a>
        </Layout>
    );
}
