import { Head, Link } from '@inertiajs/react';
import Layout from '@/Components/Layout';
import Navbar from '@/Components/Navbar';
import Footer from '@/Components/Footer';

export default function Index({ portfolios }) {
    return (
        <Layout>
            <Head title="Portfolio - Inasoft.id" />

            <link rel="stylesheet" href="/assets/css/style.css" />
            <link rel="stylesheet" href="/assets/css/pages.css" />

            <Navbar mode="pages" />

            {/* Page Header */}
            <section className="page-header">
                <div className="page-header-content" data-aos="fade-up">
                    <h1>Portofolio Kami</h1>
                    <p>Lihat koleksi lengkap proyek yang telah kami kerjakan dengan berbagai klien dari berbagai industri</p>
                    <div className="breadcrumb">
                        <Link href="/">Home</Link>
                        <span><i className="fas fa-chevron-right"></i></span>
                        <span>Portofolio</span>
                    </div>
                </div>
            </section>

            {/* Portfolio Filter */}
            <section className="portfolio-page">
                <div className="portfolio-filters" data-aos="fade-up" data-aos-delay="100">
                    <button className="filter-btn active" data-filter="all">Semua</button>
                    <button className="filter-btn" data-filter="website">Website</button>
                    <button className="filter-btn" data-filter="mobile-app">Mobile App</button>
                    <button className="filter-btn" data-filter="dashboard">Dashboard</button>
                    <button className="filter-btn" data-filter="system">System</button>
                </div>

                <div className="portfolio-grid-page">
                    {portfolios && portfolios.length > 0 ? (
                        portfolios.map((portfolio, index) => (
                            <div
                                key={portfolio.id}
                                className="portfolio-card-page"
                                data-category={portfolio.category.toLowerCase().replace(' ', '-')}
                                data-aos="zoom-in"
                                data-aos-delay={index * 100}
                            >
                                <div className="portfolio-image-page">
                                    {portfolio.image ? (
                                        <img src={`/storage/${portfolio.image}`} alt={portfolio.title} />
                                    ) : (
                                        <img
                                            src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3E${portfolio.category}%3C/text%3E%3C/svg%3E`}
                                            alt={portfolio.title}
                                        />
                                    )}
                                    <div className="portfolio-overlay">
                                        <Link href={`/portfolio/${portfolio.id}`} className="portfolio-view-btn">
                                            <i className="fas fa-eye"></i>
                                            Lihat Detail
                                        </Link>
                                    </div>
                                    <span className="portfolio-label-page">{portfolio.category}</span>
                                </div>
                                <div className="portfolio-content-page">
                                    <div className="portfolio-meta-page">
                                        <span><i className="fas fa-user"></i> {portfolio.client}</span>
                                        <span><i className="fas fa-calendar"></i> {portfolio.year}</span>
                                    </div>
                                    <h3>{portfolio.title}</h3>
                                    <p>{portfolio.description?.substring(0, 150)}...</p>
                                    {portfolio.technologies && (
                                        <div className="portfolio-tech">
                                            {portfolio.technologies.split(',').map((tech, i) => (
                                                <span key={i} className="tech-badge">{tech.trim()}</span>
                                            ))}
                                        </div>
                                    )}
                                    <Link href={`/portfolio/${portfolio.id}`} className="portfolio-link-page">
                                        Lihat Detail <i className="fas fa-arrow-right"></i>
                                    </Link>
                                </div>
                            </div>
                        ))
                    ) : (
                        <div className="empty-state" data-aos="fade-up">
                            <i className="fas fa-folder-open"></i>
                            <h3>Belum Ada Portfolio</h3>
                            <p>Portfolio akan ditambahkan segera.</p>
                        </div>
                    )}
                </div>
            </section>

            {/* CTA Section */}
            <section className="cta-section">
                <div className="cta-content" data-aos="fade-up">
                    <h2>Siap Memulai Proyek Anda?</h2>
                    <p>Mari diskusikan kebutuhan proyek Anda dan wujudkan ide digital yang inovatif bersama tim kami</p>
                    <Link href="/#kontak" className="cta-btn-large">
                        <i className="fas fa-comments"></i>
                        Konsultasi Gratis
                    </Link>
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
