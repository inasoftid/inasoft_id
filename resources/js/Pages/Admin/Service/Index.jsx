import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function ServiceIndex({ services }) {
    const handleDelete = (id) => {
        if (confirm('Apakah Anda yakin akan menghapus data ini?')) {
            router.delete(`/admin/service/${id}`);
        }
    };

    return (
        <AdminLayout
            title="Service Management"
            subtitle="Manage and showcase your services"
        >
            <Head title="Service Management - Admin" />

            <div className="table-container">
                <div className="table-header">
                    <h2><i className="fas fa-cogs"></i> Daftar Service</h2>
                    <Link href="/admin/service/create" className="btn-primary">
                        <i className="fas fa-plus-circle"></i> Tambah Service
                    </Link>
                </div>

                {services && services.length > 0 ? (
                    <table>
                        <thead>
                            <tr>
                                <th style={{width: '50px'}}>No</th>
                                <th style={{width: '40%'}}>Judul Service</th>
                                <th style={{width: '30%'}}>Deskripsi</th>
                                <th style={{width: '15%'}}>Icon</th>
                                <th style={{width: '15%'}}>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {services.map((service, index) => (
                                <tr key={service.id} style={{animation: `slideIn ${0.3 + index * 0.1}s ease`}}>
                                    <td style={{fontWeight: 600, color: 'var(--primary)'}}>{index + 1}</td>
                                    <td>
                                        <strong style={{display: 'block'}}>{service.title}</strong>
                                    </td>
                                    <td>
                                        <span style={{fontSize: '12px', color: 'var(--gray)'}}>
                                            {service.description?.substring(0, 40)}...
                                        </span>
                                    </td>
                                    <td>
                                        <div style={{width: '40px', height: '40px', borderRadius: '8px', background: 'linear-gradient(135deg, var(--primary), #0052A3)', display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'white', fontSize: '18px'}}>
                                            <i className={service.icon}></i>
                                        </div>
                                    </td>
                                    <td>
                                        <div className="action-buttons">
                                            <Link href={`/admin/service/${service.id}/edit`} className="btn-edit" title="Edit">
                                                <i className="fas fa-edit"></i>
                                            </Link>
                                            <button
                                                onClick={() => handleDelete(service.id)}
                                                className="btn-delete"
                                                title="Hapus"
                                            >
                                                <i className="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                ) : (
                    <div className="empty-state">
                        <i className="fas fa-cogs"></i>
                        <h3>Belum Ada Service</h3>
                        <p>Mulai dengan membuat service pertama Anda untuk menampilkan layanan terbaik</p>
                        <Link href="/admin/service/create" className="btn-primary" style={{marginTop: '20px'}}>
                            <i className="fas fa-plus-circle"></i> Buat Service Pertama
                        </Link>
                    </div>
                )}
            </div>

            <style>{`
                @keyframes slideIn {
                    from {
                        opacity: 0;
                        transform: translateY(10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `}</style>
        </AdminLayout>
    );
}
