import { Head, Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { useState } from 'react';

export default function BlogEdit({ blog }) {
    const { data, setData, post, processing, errors } = useForm({
        title: blog.title || '',
        category: blog.category || '',
        excerpt: blog.excerpt || '',
        content: blog.content || '',
        featured_image: null,
        read_time: blog.read_time || '',
        tags: blog.tags || '',
        author: blog.author || '',
        author_bio: blog.author_bio || '',
        _method: 'PUT'
    });

    const [imagePreview, setImagePreview] = useState(
        blog.featured_image ? `/storage/${blog.featured_image}` : null
    );

    const handleImageChange = (e) => {
        const file = e.target.files[0];
        if (file) {
            setData('featured_image', file);
            const reader = new FileReader();
            reader.onload = (e) => {
                setImagePreview(e.target.result);
            };
            reader.readAsDataURL(file);
        }
    };

    const removeImage = () => {
        setData('featured_image', null);
        setImagePreview(blog.featured_image ? `/storage/${blog.featured_image}` : null);
        document.getElementById('featured_image').value = '';
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post(`/admin/blog/${blog.id}`);
    };

    return (
        <AdminLayout
            title="Edit Blog"
            subtitle="Perbarui konten dan informasi artikel blog"
        >
            <Head title="Edit Blog - Admin" />

            <div className="content-section">
                <div className="content-card">
                    <form onSubmit={handleSubmit} className="form-full">
                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-heading"></i> Informasi Artikel
                            </h3>

                            <div className="form-group">
                                <label htmlFor="title" className="form-label required">Judul Blog</label>
                                <input
                                    type="text"
                                    id="title"
                                    className="form-control"
                                    placeholder="Masukkan judul artikel yang menarik"
                                    value={data.title}
                                    onChange={(e) => setData('title', e.target.value)}
                                    required
                                />
                                {errors.title && <span className="form-error">{errors.title}</span>}
                            </div>

                            <div className="form-grid-2">
                                <div className="form-group">
                                    <label htmlFor="category" className="form-label required">Kategori</label>
                                    <input
                                        type="text"
                                        id="category"
                                        className="form-control"
                                        placeholder="Web Development, Tips & Trik, etc."
                                        value={data.category}
                                        onChange={(e) => setData('category', e.target.value)}
                                        required
                                    />
                                    {errors.category && <span className="form-error">{errors.category}</span>}
                                </div>

                                <div className="form-group">
                                    <label htmlFor="read_time" className="form-label">Waktu Baca (menit)</label>
                                    <input
                                        type="number"
                                        id="read_time"
                                        className="form-control"
                                        min="1"
                                        placeholder="5"
                                        value={data.read_time}
                                        onChange={(e) => setData('read_time', e.target.value)}
                                    />
                                    {errors.read_time && <span className="form-error">{errors.read_time}</span>}
                                </div>
                            </div>

                            <div className="form-group">
                                <label htmlFor="excerpt" className="form-label required">Ringkasan (Excerpt)</label>
                                <textarea
                                    id="excerpt"
                                    className="form-control"
                                    rows="3"
                                    placeholder="Tulis ringkasan singkat dari artikel (max 500 karakter)"
                                    value={data.excerpt}
                                    onChange={(e) => setData('excerpt', e.target.value)}
                                    required
                                ></textarea>
                                <small className="form-hint">Maksimal 500 karakter</small>
                                {errors.excerpt && <span className="form-error">{errors.excerpt}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-image"></i> Gambar Featured
                            </h3>

                            <div className="form-group">
                                <label htmlFor="featured_image" className="form-label">Upload Gambar</label>
                                <div className="upload-area" id="uploadArea">
                                    <input
                                        type="file"
                                        id="featured_image"
                                        className="upload-input"
                                        accept="image/*"
                                        onChange={handleImageChange}
                                    />
                                    {!imagePreview ? (
                                        <div className="upload-placeholder">
                                            <i className="fas fa-cloud-upload-alt"></i>
                                            <p className="upload-text">Klik atau drag & drop gambar di sini</p>
                                            <span className="upload-hint">JPG, PNG, GIF - Maksimal 2MB</span>
                                        </div>
                                    ) : (
                                        <div className="upload-preview">
                                            <img id="imagePreview" src={imagePreview} alt="Preview" />
                                            <button type="button" className="remove-preview" onClick={removeImage}>
                                                <i className="fas fa-times"></i>
                                            </button>
                                        </div>
                                    )}
                                </div>
                                <small className="form-hint">Biarkan kosong jika tidak ingin mengubah gambar</small>
                                {errors.featured_image && <span className="form-error">{errors.featured_image}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-file-alt"></i> Konten Artikel
                            </h3>

                            <div className="form-group">
                                <label htmlFor="content" className="form-label required">Konten Blog</label>
                                <textarea
                                    id="content"
                                    className="form-control"
                                    rows="15"
                                    placeholder="Tulis konten lengkap artikel di sini..."
                                    value={data.content}
                                    onChange={(e) => setData('content', e.target.value)}
                                    required
                                ></textarea>
                                {errors.content && <span className="form-error">{errors.content}</span>}
                            </div>

                            <div className="form-group">
                                <label htmlFor="tags" className="form-label">Tags</label>
                                <input
                                    type="text"
                                    id="tags"
                                    className="form-control"
                                    placeholder="laravel, php, web development"
                                    value={data.tags}
                                    onChange={(e) => setData('tags', e.target.value)}
                                />
                                <small className="form-hint">Pisahkan setiap tag dengan koma</small>
                                {errors.tags && <span className="form-error">{errors.tags}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-user-edit"></i> Informasi Penulis
                            </h3>

                            <div className="form-grid-2">
                                <div className="form-group">
                                    <label htmlFor="author" className="form-label required">Nama Penulis</label>
                                    <input
                                        type="text"
                                        id="author"
                                        className="form-control"
                                        placeholder="Nama penulis"
                                        value={data.author}
                                        onChange={(e) => setData('author', e.target.value)}
                                        required
                                    />
                                    {errors.author && <span className="form-error">{errors.author}</span>}
                                </div>

                                <div className="form-group">
                                    <label htmlFor="author_bio" className="form-label">Bio Penulis</label>
                                    <input
                                        type="text"
                                        id="author_bio"
                                        className="form-control"
                                        placeholder="Informasi singkat tentang penulis"
                                        value={data.author_bio}
                                        onChange={(e) => setData('author_bio', e.target.value)}
                                    />
                                    {errors.author_bio && <span className="form-error">{errors.author_bio}</span>}
                                </div>
                            </div>
                        </div>

                        <div className="form-actions-sticky">
                            <div className="form-actions-content">
                                <Link href="/admin/blog" className="btn btn-secondary">
                                    <i className="fas fa-times"></i> Batal
                                </Link>
                                <button type="submit" className="btn btn-primary" disabled={processing}>
                                    <i className="fas fa-save"></i> Update Blog
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </AdminLayout>
    );
}
