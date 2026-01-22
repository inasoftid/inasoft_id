import { Head, Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { useState } from 'react';

export default function ServiceCreate() {
    const { data, setData, post, processing, errors } = useForm({
        title: '',
        description: '',
        price: '',
        image: null,
        icon: '',
        features: ''
    });

    const [imagePreview, setImagePreview] = useState(null);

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
        setImagePreview(null);
        document.getElementById('image').value = '';
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/service');
    };

    return (
        <AdminLayout
            title="Tambah Service Baru"
            subtitle="Tambahkan layanan baru ke dalam daftar"
        >
            <Head title="Tambah Service - Admin" />

            <div className="content-section">
                <div className="content-card">
                    <form onSubmit={handleSubmit} className="form-full">
                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-info-circle"></i> Informasi Layanan
                            </h3>

                            <div className="form-group">
                                <label htmlFor="title" className="form-label required">Nama Service</label>
                                <input
                                    type="text"
                                    id="title"
                                    className="form-control"
                                    placeholder="Misal: Web Development, Mobile App, UI/UX Design"
                                    value={data.title}
                                    onChange={(e) => setData('title', e.target.value)}
                                    required
                                />
                                {errors.title && <span className="form-error">{errors.title}</span>}
                            </div>

                            <div className="form-group">
                                <label htmlFor="description" className="form-label required">Deskripsi Service</label>
                                <textarea
                                    id="description"
                                    className="form-control"
                                    rows="4"
                                    placeholder="Jelaskan detail layanan ini..."
                                    value={data.description}
                                    onChange={(e) => setData('description', e.target.value)}
                                    required
                                ></textarea>
                                {errors.description && <span className="form-error">{errors.description}</span>}
                            </div>

                            <div className="form-group">
                                <label htmlFor="price" className="form-label">Harga (Rp)</label>
                                <input
                                    type="number"
                                    id="price"
                                    className="form-control"
                                    step="0.01"
                                    min="0"
                                    placeholder="0"
                                    value={data.price}
                                    onChange={(e) => setData('price', e.target.value)}
                                />
                                <small className="form-hint">Opsional. Kosongkan jika harga akan ditentukan kemudian</small>
                                {errors.price && <span className="form-error">{errors.price}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-image"></i> Visual & Icon
                            </h3>

                            <div className="form-group">
                                <label htmlFor="image" className="form-label required">Gambar Service</label>
                                <div className="upload-area" id="uploadArea">
                                    <input
                                        type="file"
                                        id="image"
                                        className="upload-input"
                                        accept="image/*"
                                        onChange={handleImageChange}
                                        required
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
                                {errors.image && <span className="form-error">{errors.image}</span>}
                            </div>

                            <div className="form-group">
                                <label htmlFor="icon" className="form-label">Icon (Font Awesome)</label>
                                <input
                                    type="text"
                                    id="icon"
                                    className="form-control"
                                    placeholder="Misal: fas fa-code, fas fa-mobile-alt"
                                    value={data.icon}
                                    onChange={(e) => setData('icon', e.target.value)}
                                />
                                <small className="form-hint">
                                    Lihat <a href="https://fontawesome.com/search" target="_blank" className="text-primary">Font Awesome Icons</a> untuk mencari icon
                                </small>
                                {errors.icon && <span className="form-error">{errors.icon}</span>}
                            </div>
                        </div>

                        <div className="form-section">
                            <h3 className="section-title">
                                <i className="fas fa-list-check"></i> Fitur & Keunggulan
                            </h3>

                            <div className="form-group">
                                <label htmlFor="features" className="form-label">Fitur Layanan</label>
                                <textarea
                                    id="features"
                                    className="form-control"
                                    rows="6"
                                    placeholder="Fitur-fitur yang ditawarkan (pisahkan dengan baris baru)"
                                    value={data.features}
                                    onChange={(e) => setData('features', e.target.value)}
                                ></textarea>
                                <small className="form-hint">Tulis setiap fitur dalam baris terpisah</small>
                                {errors.features && <span className="form-error">{errors.features}</span>}
                            </div>
                        </div>

                        <div className="form-actions-sticky">
                            <div className="form-actions-content">
                                <Link href="/admin/service" className="btn btn-secondary">
                                    <i className="fas fa-times"></i> Batal
                                </Link>
                                <button type="submit" className="btn btn-primary" disabled={processing}>
                                    <i className="fas fa-save"></i> Simpan Service
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </AdminLayout>
    );
}
