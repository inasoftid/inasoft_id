import { Head, Link } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Dashboard(props) {
    console.log('Dashboard component loaded');
    console.log('All props:', props);
    console.log('Stats:', props.stats);

    const stats = props.stats || { total_portfolio: 0, total_blog: 0, total_service: 0 };
    const totalItems = stats.total_portfolio + stats.total_blog + stats.total_service;

    return (
        <AdminLayout
            title="Dashboard"
            subtitle="Welcome back! Here's your site statistics"
        >
            <Head title="Dashboard - Admin" />

            {/* Statistics Grid */}
            <div className="dashboard-grid">
                {/* Portfolio Card */}
                <div className="stat-card portfolio">
                    <div className="stat-header">
                        <div className="stat-content">
                            <div className="stat-label">Portfolio Items</div>
                            <div className="stat-number">{stats.total_portfolio}</div>
                            <div className="stat-change">Manage your portfolio items</div>
                        </div>
                        <div className="stat-icon">
                            <i className="fas fa-briefcase"></i>
                        </div>
                    </div>
                </div>

                {/* Blog Card */}
                <div className="stat-card blog">
                    <div className="stat-header">
                        <div className="stat-content">
                            <div className="stat-label">Blog Posts</div>
                            <div className="stat-number">{stats.total_blog}</div>
                            <div className="stat-change">Manage your blog posts</div>
                        </div>
                        <div className="stat-icon">
                            <i className="fas fa-newspaper"></i>
                        </div>
                    </div>
                </div>

                {/* Service Card */}
                <div className="stat-card service">
                    <div className="stat-header">
                        <div className="stat-content">
                            <div className="stat-label">Services</div>
                            <div className="stat-number">{stats.total_service}</div>
                            <div className="stat-change">Manage your services</div>
                        </div>
                        <div className="stat-icon">
                            <i className="fas fa-cube"></i>
                        </div>
                    </div>
                </div>

                {/* Total Items Card */}
                <div className="stat-card" style={{background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', color: 'white', border: 'none'}}>
                    <div className="stat-header">
                        <div className="stat-content">
                            <div className="stat-label" style={{color: 'rgba(255,255,255,0.8)'}}>Total Items</div>
                            <div className="stat-number" style={{color: 'white'}}>{totalItems}</div>
                            <div className="stat-change" style={{color: 'rgba(255,255,255,0.8)'}}>All content combined</div>
                        </div>
                        <div className="stat-icon" style={{background: 'rgba(255,255,255,0.2)'}}>
                            <i className="fas fa-chart-pie"></i>
                        </div>
                    </div>
                </div>
            </div>

            {/* Quick Actions Section */}
            <div className="table-container" style={{marginTop: '40px'}}>
                <div className="table-header">
                    <h2><i className="fas fa-flash"></i> Quick Actions</h2>
                </div>
                <div style={{padding: '40px 30px'}}>
                    <div style={{display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(220px, 1fr))', gap: '16px'}}>
                        {/* Add Portfolio */}
                        <Link
                            href="/admin/portfolio/create"
                            className="btn-primary"
                            style={{padding: '16px', borderRadius: '12px', justifyContent: 'center', flexDirection: 'column', textAlign: 'center', height: 'auto', display: 'flex', alignItems: 'center', gap: 0}}
                        >
                            <i className="fas fa-plus-circle" style={{fontSize: '24px', marginBottom: '8px'}}></i>
                            <span>Add Portfolio</span>
                            <small style={{fontSize: '12px', marginTop: '4px', opacity: 0.8}}>Create new project</small>
                        </Link>

                        {/* Add Blog */}
                        <Link
                            href="/admin/blog/create"
                            className="btn-primary"
                            style={{padding: '16px', borderRadius: '12px', justifyContent: 'center', flexDirection: 'column', textAlign: 'center', height: 'auto', display: 'flex', alignItems: 'center', gap: 0}}
                        >
                            <i className="fas fa-pen-fancy" style={{fontSize: '24px', marginBottom: '8px'}}></i>
                            <span>Write Blog Post</span>
                            <small style={{fontSize: '12px', marginTop: '4px', opacity: 0.8}}>Create new article</small>
                        </Link>

                        {/* Add Service */}
                        <Link
                            href="/admin/service/create"
                            className="btn-primary"
                            style={{padding: '16px', borderRadius: '12px', justifyContent: 'center', flexDirection: 'column', textAlign: 'center', height: 'auto', display: 'flex', alignItems: 'center', gap: 0}}
                        >
                            <i className="fas fa-star" style={{fontSize: '24px', marginBottom: '8px'}}></i>
                            <span>Add Service</span>
                            <small style={{fontSize: '12px', marginTop: '4px', opacity: 0.8}}>Create new service</small>
                        </Link>

                        {/* View Portfolio */}
                        <Link
                            href="/admin/portfolio"
                            style={{padding: '16px', borderRadius: '12px', justifyContent: 'center', flexDirection: 'column', textAlign: 'center', height: 'auto', background: 'white', border: '2px solid var(--primary)', color: 'var(--primary)', fontWeight: 600, textDecoration: 'none', display: 'flex', alignItems: 'center', gap: 0, cursor: 'pointer', transition: 'all 0.3s ease'}}
                        >
                            <i className="fas fa-list" style={{fontSize: '24px', marginBottom: '8px'}}></i>
                            <span>All Portfolio</span>
                            <small style={{fontSize: '12px', marginTop: '4px', opacity: 0.7}}>View & manage</small>
                        </Link>

                        {/* View Blog */}
                        <Link
                            href="/admin/blog"
                            style={{padding: '16px', borderRadius: '12px', justifyContent: 'center', flexDirection: 'column', textAlign: 'center', height: 'auto', background: 'white', border: '2px solid var(--secondary)', color: 'var(--secondary)', fontWeight: 600, textDecoration: 'none', display: 'flex', alignItems: 'center', gap: 0, cursor: 'pointer', transition: 'all 0.3s ease'}}
                        >
                            <i className="fas fa-book" style={{fontSize: '24px', marginBottom: '8px'}}></i>
                            <span>All Blog Posts</span>
                            <small style={{fontSize: '12px', marginTop: '4px', opacity: 0.7}}>View & manage</small>
                        </Link>

                        {/* View Services */}
                        <Link
                            href="/admin/service"
                            style={{padding: '16px', borderRadius: '12px', justifyContent: 'center', flexDirection: 'column', textAlign: 'center', height: 'auto', background: 'white', border: '2px solid var(--success)', color: 'var(--success)', fontWeight: 600, textDecoration: 'none', display: 'flex', alignItems: 'center', gap: 0, cursor: 'pointer', transition: 'all 0.3s ease'}}
                        >
                            <i className="fas fa-cogs" style={{fontSize: '24px', marginBottom: '8px'}}></i>
                            <span>All Services</span>
                            <small style={{fontSize: '12px', marginTop: '4px', opacity: 0.7}}>View & manage</small>
                        </Link>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
