import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function PortfolioIndex({ portfolios }) {
    const handleDelete = (id) => {
        if (confirm('Apakah Anda yakin akan menghapus data ini?')) {
            router.delete(`/admin/portfolio/${id}`);
        }
    };

    return (
        <AdminLayout
            title="Portfolio Management"
            subtitle="Manage and organize your portfolio projects"
        >
            <Head title="Portfolio Management - Admin" />

            <div className="table-container">
                <div className="table-header">
                    <h2><i className="fas fa-briefcase"></i> Daftar Portfolio</h2>
                    <Link href="/admin/portfolio/create" className="btn-primary">
                        <i className="fas fa-plus-circle"></i> Tambah Portfolio
                    </Link>
                </div>

                {portfolios && portfolios.length > 0 ? (
                    <table>
                        <thead>
                            <tr>
                                <th style={{width: '50px'}}>No</th>
                                <th style={{width: '35%'}}>Judul</th>
                                <th style={{width: '20%'}}>Kategori</th>
                                <th style={{width: '20%'}}>Klien</th>
                                <th style={{width: '10%'}}>Tahun</th>
                                <th style={{width: '15%'}}>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {portfolios.map((portfolio, index) => (
                                <tr key={portfolio.id} style={{animation: `slideIn ${0.3 + index * 0.1}s ease`}}>
                                    <td style={{fontWeight: 600, color: 'var(--primary)'}}>{index + 1}</td>
                                    <td>
                                        <strong style={{display: 'block', marginBottom: '2px'}}>{portfolio.title}</strong>
                                        <span style={{fontSize: '12px', color: 'var(--gray)'}}>
                                            {portfolio.description?.substring(0, 40)}...
                                        </span>
                                    </td>
                                    <td>
                                        <span className="badge badge-primary">{portfolio.category}</span>
                                    </td>
                                    <td>{portfolio.client}</td>
                                    <td><strong>{portfolio.year}</strong></td>
                                    <td>
                                        <div className="action-buttons">
                                            <Link href={`/admin/portfolio/${portfolio.id}/edit`} className="btn-edit" title="Edit">
                                                <i className="fas fa-edit"></i>
                                            </Link>
                                            <button
                                                onClick={() => handleDelete(portfolio.id)}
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
                        <i className="fas fa-briefcase"></i>
                        <h3>Belum Ada Portfolio</h3>
                        <p>Mulai dengan membuat portfolio pertama Anda untuk menampilkan karya terbaik</p>
                        <Link href="/admin/portfolio/create" className="btn-primary" style={{marginTop: '20px'}}>
                            <i className="fas fa-plus-circle"></i> Buat Portfolio Pertama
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
