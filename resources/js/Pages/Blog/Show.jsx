import { Head, Link } from '@inertiajs/react';
import Layout from '@/Components/Layout';
import Navbar from '@/Components/Navbar';
import Footer from '@/Components/Footer';

export default function Show({ blog, relatedBlogs }) {
    const formatDate = (date) => {
        if (!date) return '';
        const d = new Date(date);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return d.toLocaleDateString('id-ID', options);
    };

    const getInitial = (name) => {
        return name ? name.charAt(0).toUpperCase() : 'A';
    };

    return (
        <Layout>
            <Head title={`${blog.title} - Inasoft.id`} />

            <link rel="stylesheet" href="/assets/css/style.css" />
            <link rel="stylesheet" href="/assets/css/pages.css" />

            <Navbar mode="pages" />

            {/* Blog Detail Header */}
            <section className="blog-detail-header">
                <div className="blog-detail-container" data-aos="fade-up">
                    <div className="breadcrumb">
                        <Link href="/">Home</Link>
                        <span><i className="fas fa-chevron-right"></i></span>
                        <Link href="/blog">Blog</Link>
                        <span><i className="fas fa-chevron-right"></i></span>
                        <span>{blog.title}</span>
                    </div>
                    <span className="blog-category-badge">{blog.category}</span>
                    <h1>{blog.title}</h1>
                    <div className="blog-detail-meta">
                        <div className="author-info-inline">
                            <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%233367E0' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3E${getInitial(blog.author)}%3C/text%3E%3C/svg%3E`} alt={blog.author} />
                            <span>{blog.author}</span>
                        </div>
                        <span><i className="fas fa-calendar"></i> {formatDate(blog.date || blog.published_at)}</span>
                        <span><i className="fas fa-clock"></i> {blog.read_time || '5 min read'}</span>
                    </div>
                </div>
            </section>

            {/* Blog Detail Content */}
            <section className="blog-detail-content">
                <div className="blog-detail-main">
                    <div className="blog-detail-image" data-aos="fade-right">
                        {blog.featured_image ? (
                            <img src={`/storage/${blog.featured_image}`} alt={blog.title} />
                        ) : (
                            <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Crect fill='%233367E0' width='1200' height='600'/%3E%3Cg fill='%23ffffff' opacity='0.2'%3E%3Crect x='200' y='150' width='800' height='300' rx='20'/%3E%3C/g%3E%3Ctext x='600' y='330' font-family='Arial' font-size='30' fill='%23ffffff' text-anchor='middle'%3E${blog.category}%3C/text%3E%3C/svg%3E`} alt={blog.title} />
                        )}
                    </div>

                    <div className="blog-detail-article" data-aos="fade-left" data-aos-delay="100">
                        <div dangerouslySetInnerHTML={{ __html: blog.content }} />
                    </div>

                    <div className="blog-detail-tags" data-aos="fade-up" data-aos-delay="200">
                        <h4>Tags:</h4>
                        <div className="tags-list">
                            {blog.tags && blog.tags.map((tag, index) => (
                                <span key={index} className="tag-badge">{tag}</span>
                            ))}
                        </div>
                    </div>

                    <div className="blog-detail-author" data-aos="fade-up" data-aos-delay="300">
                        <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle fill='%233367E0' cx='50' cy='50' r='50'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='40' fill='%23ffffff' text-anchor='middle'%3E${getInitial(blog.author)}%3C/text%3E%3C/svg%3E`} alt={blog.author} />
                        <div className="author-info-detail">
                            <h4>{blog.author}</h4>
                            <p>{blog.author_bio || 'Content Writer at Inasoft.id'}</p>
                        </div>
                    </div>

                    <div className="blog-detail-share" data-aos="fade-up" data-aos-delay="400">
                        <h4>Bagikan Artikel:</h4>
                        <div className="share-buttons">
                            <a href="#" className="share-btn facebook"><i className="fab fa-facebook-f"></i></a>
                            <a href="#" className="share-btn twitter"><i className="fab fa-twitter"></i></a>
                            <a href="#" className="share-btn linkedin"><i className="fab fa-linkedin-in"></i></a>
                            <a href="#" className="share-btn whatsapp"><i className="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>

                <div className="blog-detail-sidebar">
                    <div className="blog-sidebar-card" data-aos="fade-up" data-aos-delay="500">
                        <h3>Artikel Terkait</h3>
                        {relatedBlogs && relatedBlogs.length > 0 ? (
                            relatedBlogs.map((related) => (
                                <div key={related.id} className="related-blog-item">
                                    <img src={`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%233367E0' width='100' height='100'/%3E%3C/svg%3E`} alt={related.title} />
                                    <div className="related-blog-info">
                                        <h4><Link href={`/blog/${related.slug || related.id}`}>{related.title}</Link></h4>
                                        <span><i className="fas fa-calendar"></i> {formatDate(related.date || related.published_at)}</span>
                                    </div>
                                </div>
                            ))
                        ) : (
                            <p>Belum ada artikel terkait</p>
                        )}
                    </div>

                    <div className="blog-sidebar-card" data-aos="fade-up" data-aos-delay="600">
                        <h3>Kategori</h3>
                        <ul className="category-list">
                            <li><Link href="#">Web Development <span>(15)</span></Link></li>
                            <li><Link href="#">UI/UX Design <span>(12)</span></Link></li>
                            <li><Link href="#">Digital Marketing <span>(8)</span></Link></li>
                            <li><Link href="#">Backend Development <span>(10)</span></Link></li>
                            <li><Link href="#">Architecture <span>(6)</span></Link></li>
                        </ul>
                    </div>

                    <div className="blog-sidebar-cta" data-aos="fade-up" data-aos-delay="700">
                        <h3>Butuh Solusi Digital?</h3>
                        <p>Konsultasikan kebutuhan proyek Anda dengan tim expert kami</p>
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
