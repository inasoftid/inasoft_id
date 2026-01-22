import { Head, Link } from '@inertiajs/react';
import Layout from '@/Components/Layout';
import Navbar from '@/Components/Navbar';
import Footer from '@/Components/Footer';

export default function Index({ blogs }) {
    console.log('Blogs data:', blogs);
    console.log('Blogs type:', typeof blogs);
    console.log('Is array?', Array.isArray(blogs));

    // Convert to array if needed
    const blogArray = Array.isArray(blogs) ? blogs : (blogs?.data || []);
    console.log('Blog array:', blogArray);

    // Format date helper
    const formatDate = (date) => {
        if (!date) return '';
        const d = new Date(date);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return d.toLocaleDateString('id-ID', options);
    };

    return (
        <Layout>
            <Head title="Blog & Artikel - Inasoft.id" />

            <link rel="stylesheet" href="/assets/css/style.css" />
            <link rel="stylesheet" href="/assets/css/pages.css" />

            <Navbar mode="pages" />

            {/* Page Header */}
            <section className="page-header">
                <div className="page-header-content" data-aos="fade-up">
                    <h1>Blog & Artikel</h1>
                    <p>Tips, trik, dan insight terbaru seputar teknologi, development, dan transformasi digital</p>
                    <div className="breadcrumb">
                        <Link href="/">Home</Link>
                        <span><i className="fas fa-chevron-right"></i></span>
                        <span>Blog</span>
                    </div>
                </div>
            </section>

            {/* Blog Grid */}
            <section className="blog-page">
                <div className="blog-grid-page">
                    {blogArray && blogArray.length > 0 ? (
                        blogArray.map((blog, index) => (
                            <article key={blog.id} className="blog-card-page" data-aos="zoom-in" data-aos-delay={index * 100}>
                                <div className="blog-image-page">
                                    {blog.featured_image ? (
                                        <img src={`/storage/${blog.featured_image}`} alt={blog.title} />
                                    ) : (
                                        <img
                                            src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 400'%3E%3Crect fill='%233367E0' width='600' height='400'/%3E%3Cg fill='%23ffffff' opacity='0.3'%3E%3Crect x='100' y='120' width='400' height='200' rx='10'/%3E%3C/g%3E%3Ctext x='300' y='210' font-family='Arial' font-size='20' fill='%23ffffff' text-anchor='middle'%3E${blog.category}%3C/text%3E%3C/svg%3E`}
                                            alt={blog.title}
                                        />
                                    )}
                                    <div className="blog-category-page">{blog.category}</div>
                                </div>
                                <div className="blog-content-page">
                                    <div className="blog-meta-page">
                                        <span><i className="fas fa-user"></i> {blog.author}</span>
                                        <span><i className="fas fa-calendar"></i> {formatDate(blog.date || blog.published_at || blog.created_at)}</span>
                                        {blog.read_time && <span><i className="fas fa-clock"></i> {blog.read_time}</span>}
                                    </div>
                                    <h3>{blog.title}</h3>
                                    <p>{blog.excerpt}</p>
                                    <Link href={`/blog/${blog.slug || blog.id}`} className="blog-read-more-page">
                                        Baca Selengkapnya <i className="fas fa-arrow-right"></i>
                                    </Link>
                                </div>
                            </article>
                        ))
                    ) : (
                        <div className="empty-state" data-aos="fade-up">
                            <i className="fas fa-file-alt"></i>
                            <h3>Belum Ada Artikel</h3>
                            <p>Artikel akan ditambahkan segera.</p>
                        </div>
                    )}
                </div>
            </section>

            {/* Newsletter Section */}
            <section className="newsletter-section">
                <div className="newsletter-content" data-aos="fade-up">
                    <div className="newsletter-text">
                        <h2>Dapatkan Update Terbaru</h2>
                        <p>Subscribe newsletter kami untuk mendapatkan artikel dan tips terbaru langsung ke email Anda</p>
                    </div>
                    <form className="newsletter-form">
                        <input type="email" placeholder="Masukkan email Anda" required />
                        <button type="submit">
                            <i className="fas fa-paper-plane"></i>
                            Subscribe
                        </button>
                    </form>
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
