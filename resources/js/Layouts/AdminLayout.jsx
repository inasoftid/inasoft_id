import { Head, Link, usePage, router } from '@inertiajs/react';
import { useState } from 'react';

export default function AdminLayout({ children, title, subtitle }) {
    const page = usePage();
    const auth = page.props?.auth || { admin_username: 'Admin' };
    const flash = page.props?.flash || {};
    const [userMenuOpen, setUserMenuOpen] = useState(false);

    const isActive = (path) => {
        return page.url?.includes(path) || false;
    };

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/logout');
    };

    return (
        <>
            <Head title={`${title || 'Admin'} - Admin Dashboard`}>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
                <link rel="stylesheet" href="/assets/css/admin-modern.css" />
            </Head>

            <div className="admin-wrapper">
                <aside className="admin-sidebar">
                    <div className="sidebar-logo">
                        <i className="fas fa-shield-alt"></i>
                        <div className="logo-text">
                            <h2>Admin</h2>
                        </div>
                    </div>

                    <nav className="sidebar-nav">
                        <ul>
                            <li>
                                <Link href="/admin" className={page.url === '/admin' ? 'active' : ''}>
                                    <i className="fas fa-home"></i>
                                    <span>Dashboard</span>
                                </Link>
                            </li>
                            <li>
                                <Link href="/admin/portfolio" className={isActive('/admin/portfolio') ? 'active' : ''}>
                                    <i className="fas fa-briefcase"></i>
                                    <span>Portfolio</span>
                                </Link>
                            </li>
                            <li>
                                <Link href="/admin/blog" className={isActive('/admin/blog') ? 'active' : ''}>
                                    <i className="fas fa-newspaper"></i>
                                    <span>Blog</span>
                                </Link>
                            </li>
                            <li>
                                <Link href="/admin/service" className={isActive('/admin/service') ? 'active' : ''}>
                                    <i className="fas fa-cube"></i>
                                    <span>Services</span>
                                </Link>
                            </li>
                            <li>
                                <a href="/" target="_blank">
                                    <i className="fas fa-globe"></i>
                                    <span>Website</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </aside>

                <div className="admin-main-wrapper">
                    <header className="admin-topbar">
                        <div className="topbar-left">
                            <button className="sidebar-toggle">
                                <i className="fas fa-bars"></i>
                            </button>
                        </div>

                        <div className="topbar-right">
                            <div className="user-dropdown">
                                <button className="user-toggle" onClick={() => setUserMenuOpen(!userMenuOpen)}>
                                    <div className="user-avatar">
                                        <i className="fas fa-user"></i>
                                    </div>
                                    <span className="user-name">{auth.admin_username}</span>
                                    <i className={`fas fa-chevron-down dropdown-arrow ${userMenuOpen ? 'rotate' : ''}`}></i>
                                </button>
                                {userMenuOpen && (
                                    <div className="user-menu">
                                        <Link href="/admin/change-password" className="user-menu-item">
                                            <i className="fas fa-key"></i> Change Password
                                        </Link>
                                        <div className="user-menu-divider"></div>
                                        <form onSubmit={handleLogout}>
                                            <button type="submit" className="user-menu-item logout">
                                                <i className="fas fa-sign-out-alt"></i> Logout
                                            </button>
                                        </form>
                                    </div>
                                )}
                            </div>
                        </div>
                    </header>

                    <div className="page-header">
                        <div className="page-header-left">
                            <h1>{title}</h1>
                            <p className="page-subtitle">{subtitle}</p>
                        </div>
                    </div>

                    <main className="page-content">
                        {flash.success && (
                            <div className="alert alert-success">
                                <i className="fas fa-check-circle"></i>
                                <span>{flash.success}</span>
                            </div>
                        )}

                        {flash.error && (
                            <div className="alert alert-error">
                                <i className="fas fa-exclamation-circle"></i>
                                <span>{flash.error}</span>
                            </div>
                        )}

                        {children}
                    </main>
                </div>
            </div>
        </>
    );
}
