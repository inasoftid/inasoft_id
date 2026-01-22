import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function BlogIndex({ blogs }) {
    const handleDelete = (id) => {
        if (confirm('Apakah Anda yakin akan menghapus data ini?')) {
            router.delete(`/admin/blog/${id}`);
        }
    };

    const formatDate = (dateString) => {
        const date = new Date(dateString);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    };

    return (
        <AdminLayout
            title="Blog Management"
            subtitle="Create, edit and manage your blog posts"
        >
            <Head title="Blog Management - Admin" />

            <div className="table-container">
                <div className="table-header">
                    <h2><i className="fas fa-newspaper"></i> Daftar Blog</h2>
                    <Link href="/admin/blog/create" className="btn-primary">
                        <i className="fas fa-plus-circle"></i> Tambah Blog
                    </Link>
                </div>

                {blogs && blogs.length > 0 ? (
                    <table>
                        <thead>
                            <tr>
                                <th style={{width: '50px'}}>No</th>
                                <th style={{width: '35%'}}>Judul</th>
                                <th style={{width: '20%'}}>Kategori</th>
                                <th style={{width: '20%'}}>Penulis</th>
                                <th style={{width: '15%'}}>Tanggal</th>
                                <th style={{width: '15%'}}>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {blogs.map((blog, index) => (
                                <tr key={blog.id} style={{animation: `slideIn ${0.3 + index * 0.1}s ease`}}>
                                    <td style={{fontWeight: 600, color: 'var(--primary)'}}>{index + 1}</td>
                                    <td>
                                        <strong style={{display: 'block', marginBottom: '2px'}}>{blog.title}</strong>
                                        <span style={{fontSize: '12px', color: 'var(--gray)'}}>
                                            {blog.excerpt?.substring(0, 40)}...
                                        </span>
                                    </td>
                                    <td>
                                        <span className="badge badge-secondary">{blog.category}</span>
                                    </td>
                                    <td>{blog.author}</td>
                                    <td>
                                        <span style={{fontSize: '12px'}}>{formatDate(blog.date || blog.created_at)}</span>
                                    </td>
                                    <td>
                                        <div className="action-buttons">
                                            <Link href={`/admin/blog/${blog.id}/edit`} className="btn-edit" title="Edit">
                                                <i className="fas fa-edit"></i>
                                            </Link>
                                            <button
                                                onClick={() => handleDelete(blog.id)}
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
                        <i className="fas fa-newspaper"></i>
                        <h3>Belum Ada Blog</h3>
                        <p>Mulai dengan membuat artikel blog pertama Anda untuk berbagi insights dan tips</p>
                        <Link href="/admin/blog/create" className="btn-primary" style={{marginTop: '20px'}}>
                            <i className="fas fa-plus-circle"></i> Buat Blog Pertama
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
