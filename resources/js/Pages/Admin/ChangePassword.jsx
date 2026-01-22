import { Head, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { useState } from 'react';

export default function ChangePassword() {
    const { data, setData, post, processing, errors, reset } = useForm({
        current_password: '',
        new_password: '',
        confirm_password: ''
    });

    const [showCurrentPassword, setShowCurrentPassword] = useState(false);
    const [showNewPassword, setShowNewPassword] = useState(false);
    const [showConfirmPassword, setShowConfirmPassword] = useState(false);

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/change-password', {
            onSuccess: () => {
                reset();
            }
        });
    };

    return (
        <AdminLayout
            title="Change Password"
            subtitle="Update your account password"
        >
            <Head title="Change Password - Admin" />

            <div className="content-card" style={{ maxWidth: '500px' }}>
                <form onSubmit={handleSubmit} className="form-full">
                    <div className="form-section">
                        <h3 className="section-title">
                            <i className="fas fa-lock"></i>
                            Ubah Password
                        </h3>

                        <div className="form-group">
                            <label className="form-label required">Password Saat Ini</label>
                            <div style={{ position: 'relative' }}>
                                <input
                                    type={showCurrentPassword ? 'text' : 'password'}
                                    className="form-control"
                                    placeholder="Masukkan password saat ini"
                                    value={data.current_password}
                                    onChange={(e) => setData('current_password', e.target.value)}
                                    style={{ paddingRight: '45px' }}
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowCurrentPassword(!showCurrentPassword)}
                                    style={{
                                        position: 'absolute',
                                        right: '12px',
                                        top: '50%',
                                        transform: 'translateY(-50%)',
                                        background: 'none',
                                        border: 'none',
                                        cursor: 'pointer',
                                        color: '#6B7280',
                                        padding: '4px'
                                    }}
                                >
                                    <i className={`fas ${showCurrentPassword ? 'fa-eye-slash' : 'fa-eye'}`}></i>
                                </button>
                            </div>
                            {errors.current_password && (
                                <span className="form-error">{errors.current_password}</span>
                            )}
                        </div>

                        <div className="form-group">
                            <label className="form-label required">Password Baru</label>
                            <div style={{ position: 'relative' }}>
                                <input
                                    type={showNewPassword ? 'text' : 'password'}
                                    className="form-control"
                                    placeholder="Masukkan password baru"
                                    value={data.new_password}
                                    onChange={(e) => setData('new_password', e.target.value)}
                                    style={{ paddingRight: '45px' }}
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowNewPassword(!showNewPassword)}
                                    style={{
                                        position: 'absolute',
                                        right: '12px',
                                        top: '50%',
                                        transform: 'translateY(-50%)',
                                        background: 'none',
                                        border: 'none',
                                        cursor: 'pointer',
                                        color: '#6B7280',
                                        padding: '4px'
                                    }}
                                >
                                    <i className={`fas ${showNewPassword ? 'fa-eye-slash' : 'fa-eye'}`}></i>
                                </button>
                            </div>
                            <span className="form-hint">Minimal 6 karakter</span>
                            {errors.new_password && (
                                <span className="form-error">{errors.new_password}</span>
                            )}
                        </div>

                        <div className="form-group">
                            <label className="form-label required">Konfirmasi Password Baru</label>
                            <div style={{ position: 'relative' }}>
                                <input
                                    type={showConfirmPassword ? 'text' : 'password'}
                                    className="form-control"
                                    placeholder="Ulangi password baru"
                                    value={data.confirm_password}
                                    onChange={(e) => setData('confirm_password', e.target.value)}
                                    style={{ paddingRight: '45px' }}
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                                    style={{
                                        position: 'absolute',
                                        right: '12px',
                                        top: '50%',
                                        transform: 'translateY(-50%)',
                                        background: 'none',
                                        border: 'none',
                                        cursor: 'pointer',
                                        color: '#6B7280',
                                        padding: '4px'
                                    }}
                                >
                                    <i className={`fas ${showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'}`}></i>
                                </button>
                            </div>
                            {errors.confirm_password && (
                                <span className="form-error">{errors.confirm_password}</span>
                            )}
                        </div>
                    </div>

                    <div className="form-actions-sticky">
                        <div className="form-actions-content">
                            <button type="submit" className="btn btn-primary" disabled={processing}>
                                <i className="fas fa-save"></i>
                                {processing ? 'Menyimpan...' : 'Simpan Password'}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
