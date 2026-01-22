import { Head, Link } from '@inertiajs/react';
import Layout from '@/Components/Layout';
import Navbar from '@/Components/Navbar';
import Footer from '@/Components/Footer';

export default function Home({ portfolios, blogs, services }) {
    return (
        <Layout>
            <Head title="Transformasi Digital Dimulai dari Sini" />

            <link rel="stylesheet" href="/assets/css/style.css" />

            <Navbar transparent={true} />

            {/* Hero Section */}
            <section className="hero" id="beranda">
                <div className="hero-content" data-aos="fade-up">
                    <h1>Transformasi Digital Dimulai dari Sini</h1>
                    <p>Dari ide hingga implementasi, kami mendampingi Anda dalam menciptakan solusi digital yang efisien, inovatif, dan siap membawa bisnis ke level berikutnya. Dengan tim berpengalaman dan teknologi terkini, kami menghadirkan website dan aplikasi yang dirancang khusus untuk kebutuhan Anda, agar bisnis dapat tumbuh lebih cepat, terukur, dan kompetitif di era digital.</p>
                    <a href="#contact" className="hero-cta">
                        <i className="fas fa-comments"></i>
                        Konsultasi Gratis
                    </a>
                </div>
                <div className="hero-image" data-aos="fade-left" data-aos-delay="200">
                    <img src="/assets/images/hero-section.png" alt="Hero Illustration" />
                </div>
            </section>

            {/* About Section */}
            <section className="about" id="tentang">
                <div className="about-container">
                    <div className="about-image" data-aos="fade-right">
                        <img src="/assets/images/about-section.png" alt="About Us" />
                    </div>
                    <div className="about-content" data-aos="fade-left" data-aos-delay="200">
                        <div className="section-label">Kenapa Harus Inasoft.id ?</div>
                        <h2 className="section-title">Jasa Pembuatan Website & Aplikasi Profesional Serta Terpercaya</h2>
                        <p className="about-text">Inasoft adalah perusahaan teknologi yang bergerak di bidang pengembangan website, aplikasi, dan solusi digital terintegrasi. Sejak awal berdiri, kami memiliki tujuan untuk membantu bisnis dari berbagai industri agar dapat beradaptasi dan berkembang di era digital. Dengan tim berpengalaman di bidang pemrograman, desain, pengalaman, serta pemahaman teknologi terkini, kami berkomitmen menghadirkan solusi yang tidak hanya fungsional, namun juga memberikan nilai tambah bagi bisnis Anda.</p>
                        <p className="about-text">Kami percaya bahwa setiap bisnis memiliki kebutuhan yang unik. Oleh karena itu, kami tidak sekedar menyediakan produk jadi, tetapi solusi yang disesuaikan sesuai dengan tantangan dan tujuan Anda. Tim kami terdiri dari profesional berpengalaman di bidang pengembangan perangkat lunak, desain UI/UX, digital marketing, serta strategi bisnis digital, yang siap mendampingi Anda dalam setiap tahap transformasi digital.</p>
                    </div>
                </div>
            </section>

            {/* Services Section */}
            <section className="services" id="layanan">
                <div className="services-header" data-aos="fade-up">
                    <h2>Layanan Kami</h2>
                    <p>Kami menawarkan solusi digital sesuai kebutuhan bisnis Anda.</p>
                </div>
                <div className="services-grid">
                    {services && services.length > 0 ? (
                        services.map((service, index) => (
                            <div key={service.id} className="service-card" data-aos="zoom-in" data-aos-delay={index * 100}>
                                <div className="service-icon">
                                    <i className={service.icon || 'fas fa-laptop-code'}></i>
                                </div>
                                <h3>{service.title}</h3>
                                <p>{service.description}</p>
                            </div>
                        ))
                    ) : (
                        <>
                            <div className="service-card" data-aos="zoom-in" data-aos-delay="0">
                                <div className="service-icon"><i className="fas fa-laptop-code"></i></div>
                                <h3>Website Development</h3>
                                <p>Website profesional & responsif untuk bisnis Anda.</p>
                            </div>
                            <div className="service-card" data-aos="zoom-in" data-aos-delay="100">
                                <div className="service-icon"><i className="fas fa-mobile-alt"></i></div>
                                <h3>Mobile App Development</h3>
                                <p>Aplikasi mobile Android yang powerful dan user-friendly.</p>
                            </div>
                            <div className="service-card" data-aos="zoom-in" data-aos-delay="200">
                                <div className="service-icon"><i className="fas fa-palette"></i></div>
                                <h3>UI/UX Design</h3>
                                <p>Desain antarmuka yang menarik dan pengalaman pengguna yang optimal.</p>
                            </div>
                        </>
                    )}
                </div>
            </section>

            {/* Pricing Section */}
            <section className="pricing" id="harga">
                <div className="pricing-header" data-aos="fade-up">
                    <h2>Paket Harga</h2>
                    <p>Pilih paket yang sesuai dengan kebutuhan dan budget bisnis Anda</p>
                </div>
                <div className="pricing-grid">
                    <div className="pricing-card" data-aos="zoom-in" data-aos-delay="0">
                        <div className="pricing-header-card">
                            <div className="pricing-name">BASIC</div>
                            <div className="pricing-price">Rp 500.000 – 1.000.000</div>
                            <div className="pricing-subtitle">Cocok untuk UMKM, portofolio, atau usaha kecil</div>
                        </div>
                        <ul className="pricing-features">
                            <li><i className="fas fa-check-circle"></i> 3 halaman utama (Home, Tentang, Kontak)</li>
                            <li><i className="fas fa-check-circle"></i> Template profesional</li>
                            <li><i className="fas fa-check-circle"></i> Responsif (HP & laptop)</li>
                            <li><i className="fas fa-check-circle"></i> Tombol WhatsApp & Google Maps</li>
                            <li><i className="fas fa-check-circle"></i> 1x revisi desain</li>
                            <li><i className="fas fa-check-circle"></i> Upload ke hosting</li>
                        </ul>
                        <div className="pricing-bonus">
                            <div className="pricing-bonus-title">
                                <i className="fas fa-gift"></i> BONUS
                            </div>
                            <div className="pricing-bonus-text">Panduan update konten sederhana</div>
                        </div>
                        <a href="#contact" className="pricing-button">
                            Pilih Paket <i className="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div className="pricing-card" data-aos="zoom-in" data-aos-delay="100">
                        <div className="pricing-header-card">
                            <div className="pricing-name">STANDARD</div>
                            <div className="pricing-price">Rp 1.000.000 – 2.500.000</div>
                            <div className="pricing-subtitle">Cocok untuk perusahaan kecil dan lembaga</div>
                        </div>
                        <ul className="pricing-features">
                            <li><i className="fas fa-check-circle"></i> 5–7 halaman (Home, Tentang, Layanan, Produk, Galeri, Kontak)</li>
                            <li><i className="fas fa-check-circle"></i> Desain semi-kustom sesuai brand</li>
                            <li><i className="fas fa-check-circle"></i> CMS (WordPress/Laravel)</li>
                            <li><i className="fas fa-check-circle"></i> SEO dasar, SSL gratis</li>
                            <li><i className="fas fa-check-circle"></i> Form kontak otomatis ke WhatsApp</li>
                            <li><i className="fas fa-check-circle"></i> 3x revisi desain</li>
                        </ul>
                        <div className="pricing-bonus">
                            <div className="pricing-bonus-title">
                                <i className="fas fa-gift"></i> BONUS
                            </div>
                            <div className="pricing-bonus-text">Training CMS + Maintenance 1 minggu</div>
                        </div>
                        <a href="#contact" className="pricing-button">
                            Pilih Paket <i className="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div className="pricing-card featured" data-aos="zoom-in" data-aos-delay="200">
                        <div className="pricing-badge">POPULER</div>
                        <div className="pricing-header-card">
                            <div className="pricing-name">PREMIUM</div>
                            <div className="pricing-price">Rp 2.500.000 – 5.000.000</div>
                            <div className="pricing-subtitle">Cocok untuk instansi, startup, atau brand besar</div>
                        </div>
                        <ul className="pricing-features">
                            <li><i className="fas fa-check-circle"></i> 8–12 halaman dinamis (Home, Layanan, Produk, Berita, Galeri, Kontak, dll)</li>
                            <li><i className="fas fa-check-circle"></i> Desain full custom (UI/UX)</li>
                            <li><i className="fas fa-check-circle"></i> CMS Laravel/Next.js kustom</li>
                            <li><i className="fas fa-check-circle"></i> SEO Pro, Analytics, & keamanan tinggi</li>
                            <li><i className="fas fa-check-circle"></i> Integrasi WhatsApp API / Chatbot</li>
                            <li><i className="fas fa-check-circle"></i> 5x revisi desain</li>
                        </ul>
                        <div className="pricing-bonus">
                            <div className="pricing-bonus-title">
                                <i className="fas fa-gift"></i> BONUS
                            </div>
                            <div className="pricing-bonus-text">Maintenance 1 bulan + Dokumentasi lengkap</div>
                        </div>
                        <a href="#contact" className="pricing-button">
                            Pilih Paket <i className="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div className="pricing-card" data-aos="zoom-in" data-aos-delay="300">
                        <div className="pricing-header-card">
                            <div className="pricing-name">CUSTOM</div>
                            <div className="pricing-price">Rp 5.000.000 – 25.000.000+</div>
                            <div className="pricing-subtitle">Cocok untuk korporasi, dinas, dan proyek sistem besar</div>
                        </div>
                        <ul className="pricing-features">
                            <li><i className="fas fa-check-circle"></i> Desain eksklusif full custom</li>
                            <li><i className="fas fa-check-circle"></i> Multi-role login (admin, user, editor)</li>
                            <li><i className="fas fa-check-circle"></i> Dashboard laporan real-time</li>
                            <li><i className="fas fa-check-circle"></i> Integrasi API (Payment, Maps, ERP, dll)</li>
                            <li><i className="fas fa-check-circle"></i> Multi bahasa & keamanan enterprise</li>
                            <li><i className="fas fa-check-circle"></i> Revisi unlimited</li>
                        </ul>
                        <div className="pricing-bonus">
                            <div className="pricing-bonus-title">
                                <i className="fas fa-gift"></i> BONUS
                            </div>
                            <div className="pricing-bonus-text">Maintenance 1 bulan + Training + Dokumentasi teknis</div>
                        </div>
                        <a href="#contact" className="pricing-button">
                            Pilih Paket <i className="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </section>

            {/* Portfolio Section */}
            <section className="portfolio" id="portofolio">
                <div className="portfolio-header" data-aos="fade-up">
                    <h2>Portofolio Kami</h2>
                    <p>Lihat beberapa proyek yang telah kami kerjakan dengan hasil yang memuaskan</p>
                </div>
                <div className="portfolio-grid">
                    {portfolios && portfolios.length > 0 ? (
                        portfolios.map((portfolio, index) => (
                            <div key={portfolio.id} className="portfolio-card" data-aos="flip-left" data-aos-delay={index * 100}>
                                <div className="portfolio-image">
                                    {portfolio.image ? (
                                        <img src={`/storage/${portfolio.image}`} alt={portfolio.title} />
                                    ) : (
                                        <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='50' y='100' width='500' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='24' fill='%23ffffff' text-anchor='middle'%3EProject%3C/text%3E%3C/svg%3E`} alt={portfolio.title} />
                                    )}
                                    <span className="portfolio-label">{portfolio.category}</span>
                                </div>
                                <div className="portfolio-content">
                                    <h3>{portfolio.title}</h3>
                                    <p>{portfolio.description?.substring(0, 150)}...</p>
                                    <Link href={`/portfolio/${portfolio.id}`} className="portfolio-link">
                                        Lihat Detail <i className="fas fa-arrow-right"></i>
                                    </Link>
                                </div>
                            </div>
                        ))
                    ) : (
                        <div className="portfolio-card" data-aos="flip-left">
                            <div className="portfolio-image">
                                <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='50' y='100' width='500' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='24' fill='%23ffffff' text-anchor='middle'%3EProject%3C/text%3E%3C/svg%3E`} alt="Portfolio" />
                                <span className="portfolio-label">Website</span>
                            </div>
                            <div className="portfolio-content">
                                <h3>Belum ada portfolio</h3>
                                <p>Portfolio akan ditambahkan segera.</p>
                            </div>
                        </div>
                    )}
                </div>
                <div className="portfolio-cta">
                    <Link href="/portfolio" className="portfolio-all-button">
                        Lihat Semua Portofolio <i className="fas fa-arrow-right"></i>
                    </Link>
                </div>
            </section>

            {/* Blog Section */}
            <section className="blog" id="blog">
                <div className="blog-header" data-aos="fade-up">
                    <h2>Blog & Artikel</h2>
                    <p>Tips, trik, dan insight terbaru seputar teknologi dan transformasi digital</p>
                </div>
                <div className="blog-grid">
                    {blogs && blogs.length > 0 ? (
                        blogs.map((blog, index) => (
                            <article key={blog.id} className="blog-card" data-aos="fade-up" data-aos-delay={index * 100}>
                                <div className="blog-image">
                                    {blog.featured_image ? (
                                        <img src={`/storage/${blog.featured_image}`} alt={blog.title} />
                                    ) : (
                                        <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.3'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3EBlog%3C/text%3E%3C/svg%3E`} alt={blog.title} />
                                    )}
                                    <div className="blog-category">{blog.category}</div>
                                </div>
                                <div className="blog-content">
                                    <div className="blog-meta">
                                        <span><i className="fas fa-calendar"></i> {blog.published_at ? new Date(blog.published_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'}) : new Date(blog.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'})}</span>
                                        {blog.read_time && <span><i className="fas fa-clock"></i> {blog.read_time} min read</span>}
                                    </div>
                                    <h3>{blog.title}</h3>
                                    <p>{blog.excerpt?.substring(0, 120)}</p>
                                    <Link href={`/blog/${blog.slug}`} className="blog-read-more">
                                        Baca Selengkapnya <i className="fas fa-arrow-right"></i>
                                    </Link>
                                </div>
                            </article>
                        ))
                    ) : (
                        <article className="blog-card" data-aos="fade-up" data-aos-delay="0">
                            <div className="blog-image">
                                <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.3'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3EBlog%3C/text%3E%3C/svg%3E`} alt="Blog" />
                                <div className="blog-category">Artikel</div>
                            </div>
                            <div className="blog-content">
                                <div className="blog-meta">
                                    <span><i className="fas fa-calendar"></i> {new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'})}</span>
                                    <span><i className="fas fa-clock"></i> 5 min read</span>
                                </div>
                                <h3>Belum ada artikel</h3>
                                <p>Artikel blog akan ditambahkan segera.</p>
                            </div>
                        </article>
                    )}
                </div>
                <div className="blog-cta">
                    <Link href="/blog" className="blog-all-button">
                        Lihat Semua Artikel <i className="fas fa-arrow-right"></i>
                    </Link>
                </div>
            </section>

            {/* Testimonial Section */}
            <section className="testimonial" id="testimoni">
                <div className="testimonial-header" data-aos="fade-up">
                    <h2>Apa Kata Mereka?</h2>
                    <p>Testimoni dari klien yang telah mempercayakan proyeknya kepada kami</p>
                </div>
                <div className="testimonial-grid">
                    <div className="testimonial-card" data-aos="flip-up" data-aos-delay="0">
                        <div className="testimonial-rating">
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                        </div>
                        <p className="testimonial-text">Tim Inasoft sangat profesional dan responsif. Mereka berhasil mengubah ide kami menjadi aplikasi mobile yang luar biasa. Hasilnya melebihi ekspektasi!</p>
                        <div className="testimonial-author">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%233367E0' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3EA%3C/text%3E%3C/svg%3E" alt="Client" />
                            <div className="author-info">
                                <h4>Ahmad Rizki</h4>
                                <p>CEO, TechStart Indonesia</p>
                            </div>
                        </div>
                    </div>

                    <div className="testimonial-card" data-aos="flip-up" data-aos-delay="100">
                        <div className="testimonial-rating">
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                        </div>
                        <p className="testimonial-text">Website e-commerce yang dibuat sangat user-friendly dan performa loading-nya cepat. Penjualan online kami meningkat 150% sejak menggunakan sistem baru ini.</p>
                        <div className="testimonial-author">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%23FF9F43' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3ES%3C/text%3E%3C/svg%3E" alt="Client" />
                            <div className="author-info">
                                <h4>Siti Nurhaliza</h4>
                                <p>Owner, Batik Nusantara</p>
                            </div>
                        </div>
                    </div>

                    <div className="testimonial-card" data-aos="flip-up" data-aos-delay="200">
                        <div className="testimonial-rating">
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                            <i className="fas fa-star"></i>
                        </div>
                        <p className="testimonial-text">Sangat puas dengan layanan konsultasi IT mereka. Mereka membantu kami merancang infrastruktur digital yang scalable dan efisien untuk perusahaan kami.</p>
                        <div className="testimonial-author">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%2324398D' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3EB%3C/text%3E%3C/svg%3E" alt="Client" />
                            <div className="author-info">
                                <h4>Budi Santoso</h4>
                                <p>IT Manager, PT Maju Bersama</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* FAQ Section */}
            <section className="faq" id="faq">
                <div className="faq-header" data-aos="fade-up">
                    <h2>Pertanyaan yang Sering Diajukan</h2>
                    <p>Temukan jawaban atas pertanyaan umum tentang layanan kami</p>
                </div>
                <div className="faq-container">
                    <div className="faq-item" data-aos="fade-right">
                        <div className="faq-question">
                            <h3>Berapa lama waktu yang dibutuhkan untuk membuat website?</h3>
                            <i className="fas fa-chevron-down"></i>
                        </div>
                        <div className="faq-answer">
                            <p>Waktu pengerjaan bervariasi tergantung kompleksitas proyek. Website sederhana biasanya selesai dalam 2-4 minggu, sementara proyek yang lebih kompleks bisa memakan waktu 2-3 bulan. Kami akan memberikan timeline yang jelas setelah konsultasi awal.</p>
                        </div>
                    </div>
                    <div className="faq-item">
                        <div className="faq-question">
                            <h3>Apakah ada biaya maintenance setelah website selesai?</h3>
                            <i className="fas fa-chevron-down"></i>
                        </div>
                        <div className="faq-answer">
                            <p>Kami menyediakan free maintenance untuk periode tertentu sesuai paket yang dipilih. Setelah itu, Anda bisa memilih paket maintenance bulanan atau per-insiden sesuai kebutuhan. Maintenance mencakup update konten, bug fixes, dan backup rutin.</p>
                        </div>
                    </div>
                    <div className="faq-item">
                        <div className="faq-question">
                            <h3>Apakah saya bisa request revisi desain?</h3>
                            <i className="fas fa-chevron-down"></i>
                        </div>
                        <div className="faq-answer">
                            <p>Tentu saja! Setiap paket sudah termasuk sejumlah revisi desain. Paket Basic mendapat 1x revisi, Standard 3x revisi, Premium 5x revisi, dan Custom unlimited revisi. Kami berkomitmen untuk memastikan hasil akhir sesuai dengan harapan Anda.</p>
                        </div>
                    </div>
                    <div className="faq-item">
                        <div className="faq-question">
                            <h3>Teknologi apa saja yang digunakan?</h3>
                            <i className="fas fa-chevron-down"></i>
                        </div>
                        <div className="faq-answer">
                            <p>Kami menggunakan teknologi modern dan terpercaya seperti Laravel, React, Next.js, Vue.js untuk web development, serta React Native dan Flutter untuk mobile app. Pilihan teknologi disesuaikan dengan kebutuhan dan spesifikasi proyek Anda.</p>
                        </div>
                    </div>
                    <div className="faq-item">
                        <div className="faq-question">
                            <h3>Apakah website yang dibuat sudah SEO-friendly?</h3>
                            <i className="fas fa-chevron-down"></i>
                        </div>
                        <div className="faq-answer">
                            <p>Ya, semua website yang kami buat sudah dioptimasi untuk SEO. Mulai dari paket Standard ke atas, kami implementasikan SEO dasar. Untuk hasil optimal, paket Premium dan Custom dilengkapi dengan SEO Pro dan Google Analytics integration.</p>
                        </div>
                    </div>
                    <div className="faq-item">
                        <div className="faq-question">
                            <h3>Bagaimana sistem pembayarannya?</h3>
                            <i className="fas fa-chevron-down"></i>
                        </div>
                        <div className="faq-answer">
                            <p>Sistem pembayaran kami fleksibel. Umumnya dibagi menjadi 3 tahap: 30% DP di awal, 40% saat desain disetujui, dan 30% sisanya setelah project selesai. Untuk proyek besar, kami bisa menyesuaikan skema pembayaran sesuai kesepakatan.</p>
                        </div>
                    </div>
                </div>
            </section>

            {/* Contact Section */}
            <section className="contact" id="kontak">
                <div className="contact-container">
                    <div className="contact-info" data-aos="fade-right">
                        <h2>Mari Wujudkan Ide Digital Anda</h2>
                        <p>Hubungi kami untuk konsultasi gratis dan diskusikan kebutuhan proyek Anda. Tim kami siap membantu mewujudkan solusi digital terbaik untuk bisnis Anda.</p>

                        <div className="contact-details">
                            <div className="contact-item" data-aos="fade-up" data-aos-delay="0">
                                <div className="contact-icon">
                                    <i className="fas fa-map-marker-alt"></i>
                                </div>
                                <div className="contact-text">
                                    <h4>Alamat</h4>
                                    <p>Jl. Teuku Umar No. 123<br />Bandar Lampung, Indonesia 35214</p>
                                </div>
                            </div>

                            <div className="contact-item" data-aos="fade-up" data-aos-delay="100">
                                <div className="contact-icon">
                                    <i className="fas fa-phone"></i>
                                </div>
                                <div className="contact-text">
                                    <h4>Telepon</h4>
                                    <p>+62 812 3456 7890<br />+62 821 9876 5432</p>
                                </div>
                            </div>

                            <div className="contact-item" data-aos="fade-up" data-aos-delay="200">
                                <div className="contact-icon">
                                    <i className="fas fa-envelope"></i>
                                </div>
                                <div className="contact-text">
                                    <h4>Email</h4>
                                    <p>info@inasoft.id<br />hello@inasoft.id</p>
                                </div>
                            </div>

                            <div className="contact-item" data-aos="fade-up" data-aos-delay="300">
                                <div className="contact-icon">
                                    <i className="fas fa-clock"></i>
                                </div>
                                <div className="contact-text">
                                    <h4>Jam Kerja</h4>
                                    <p>Senin - Jumat: 09:00 - 18:00<br />Sabtu: 09:00 - 15:00</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="contact-form-wrapper" data-aos="fade-left" data-aos-delay="200">
                        <form className="contact-form" id="contactForm">
                            <h3>Kirim Pesan</h3>
                            <div className="form-row">
                                <div className="form-group">
                                    <label htmlFor="name">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" required placeholder="Masukkan nama Anda" />
                                </div>
                                <div className="form-group">
                                    <label htmlFor="email">Email</label>
                                    <input type="email" id="email" name="email" required placeholder="Masukkan email Anda" />
                                </div>
                            </div>
                            <div className="form-row">
                                <div className="form-group">
                                    <label htmlFor="phone">Nomor Telepon</label>
                                    <input type="tel" id="phone" name="phone" required placeholder="Masukkan nomor telepon" />
                                </div>
                                <div className="form-group">
                                    <label htmlFor="subject">Subjek</label>
                                    <select id="subject" name="subject" required>
                                        <option value="">Pilih layanan</option>
                                        <option value="website">Website Development</option>
                                        <option value="mobile">Mobile App Development</option>
                                        <option value="uiux">UI/UX Design</option>
                                        <option value="marketing">Digital Marketing</option>
                                        <option value="cloud">Cloud Solutions</option>
                                        <option value="consulting">IT Consulting</option>
                                        <option value="other">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div className="form-group">
                                <label htmlFor="message">Pesan</label>
                                <textarea id="message" name="message" rows="5" required placeholder="Ceritakan kebutuhan proyek Anda..."></textarea>
                            </div>
                            <button type="submit" className="submit-button">
                                <i className="fas fa-paper-plane"></i>
                                Kirim Pesan
                            </button>
                        </form>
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
