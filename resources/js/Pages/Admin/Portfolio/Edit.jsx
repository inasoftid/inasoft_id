import { Head, Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { useState } from 'react';

export default function PortfolioEdit({ portfolio }) {
    const { data, setData, post, processing, errors } = useForm({
        title: portfolio.title || '',
        category: portfolio.category || '',
        description: portfolio.description || '',
        image: null,
        client: portfolio.client || '',
        year: portfolio.year || new Date().getFullYear(),
        technologies: portfolio.technologies || '',
        link: portfolio.link || '',
        _method: 'PUT'
    });

    const [imagePreview, setImagePreview] = useState(
        portfolio.image ? `/storage/${portfolio.image}` : null
    );

    const handleImageChange = (e) => {
        const file = e.target.files[0];
        if (file) {
            setData('image', file);
            const reader = new FileReader();
            reader.onload = (e) => {
                setImagePreview(e.target.result);
            };
            reader.readAsDataURL(file);
        }
    };

    const removeImage = () => {
        setData('image', null);
        setImagePreview(portfolio.image ? `/storage/${portfolio.image}` : null);
        document.getElementById('image').value = '';
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post(`/admin/portfolio/${portfolio.id}`);
    };

    return (
        <AdminLayout
            title="Edit Portfolio"
            subtitle="Perbarui informasi project portfolio"
        >
            <Head title="Edit Portfolio - Admin" />

            <div className="content-section">
                <div className="content-card">
                    <form onSubmit={handleSubmit} className="form-full">
                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-info-circle"></i> Informasi Dasar
                            </h3>

                            <div className="form-grid-2">
                                <div className="form-group">
                                    <label htmlFor="title" className="form-label required">Judul Portfolio</label>
                                    <input
                                        type="text"
                                        id="title"
                                        className="form-control"
                                        placeholder="Nama project atau portfolio"
                                        value={data.title}
                                        onChange={(e) => setData('title', e.target.value)}
                                        required
                                    />
                                    {errors.title && <span className="form-error">{errors.title}</span>}
                                </div>

                                <div className="form-group">
                                    <label htmlFor="category" className="form-label required">Kategori</label>
                                    <input
                                        type="text"
                                        id="category"
                                        className="form-control"
                                        placeholder="Web Design, Mobile App, etc."
                                        value={data.category}
                                        onChange={(e) => setData('category', e.target.value)}
                                        required
                                    />
                                    {errors.category && <span className="form-error">{errors.category}</span>}
                                </div>
                            </div>

                            <div className="form-group">
                                <label htmlFor="description" className="form-label required">Deskripsi Project</label>
                                <textarea
                                    id="description"
                                    className="form-control"
                                    rows="4"
                                    placeholder="Jelaskan detail tentang project ini..."
                                    value={data.description}
                                    onChange={(e) => setData('description', e.target.value)}
                                    required
                                ></textarea>
                                {errors.description && <span className="form-error">{errors.description}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-image"></i> Media & Visual
                            </h3>

                            <div className="form-group">
                                <label htmlFor="image" className="form-label">Gambar Portfolio</label>
                                <div className="upload-area" id="uploadArea">
                                    <input
                                        type="file"
                                        id="image"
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
                                {errors.image && <span className="form-error">{errors.image}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-cog"></i> Detail Project
                            </h3>

                            <div className="form-grid-2">
                                <div className="form-group">
                                    <label htmlFor="client" className="form-label required">Klien</label>
                                    <input
                                        type="text"
                                        id="client"
                                        className="form-control"
                                        placeholder="Nama klien atau perusahaan"
                                        value={data.client}
                                        onChange={(e) => setData('client', e.target.value)}
                                        required
                                    />
                                    {errors.client && <span className="form-error">{errors.client}</span>}
                                </div>

                                <div className="form-group">
                                    <label htmlFor="year" className="form-label required">Tahun</label>
                                    <input
                                        type="number"
                                        id="year"
                                        className="form-control"
                                        min="2000"
                                        max="2100"
                                        placeholder="2024"
                                        value={data.year}
                                        onChange={(e) => setData('year', e.target.value)}
                                        required
                                    />
                                    {errors.year && <span className="form-error">{errors.year}</span>}
                                </div>
                            </div>

                            <div className="form-group">
                                <label htmlFor="technologies" className="form-label">Teknologi yang Digunakan</label>
                                <textarea
                                    id="technologies"
                                    className="form-control"
                                    rows="3"
                                    placeholder="React, Tailwind CSS, Node.js, MongoDB (pisahkan dengan koma)"
                                    value={data.technologies}
                                    onChange={(e) => setData('technologies', e.target.value)}
                                ></textarea>
                                <small className="form-hint">Pisahkan setiap teknologi dengan koma</small>
                                {errors.technologies && <span className="form-error">{errors.technologies}</span>}
                            </div>

                            <div className="form-group">
                                <label htmlFor="link" className="form-label">Link Project</label>
                                <input
                                    type="text"
                                    id="link"
                                    className="form-control"
                                    placeholder="https://example.com"
                                    value={data.link}
                                    onChange={(e) => setData('link', e.target.value)}
                                />
                                {errors.link && <span className="form-error">{errors.link}</span>}
                            </div>
                        </div>

                        <div className="form-actions-sticky">
                            <div className="form-actions-content">
                                <Link href="/admin/portfolio" className="btn btn-secondary">
                                    <i className="fas fa-times"></i> Batal
                                </Link>
                                <button type="submit" className="btn btn-primary" disabled={processing}>
                                    <i className="fas fa-save"></i> Update Portfolio
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </AdminLayout>
    );
}
