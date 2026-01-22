<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-modern.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <i class="fas fa-shield-alt"></i>
                <div class="logo-text">
                    <h2>Admin</h2>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="@if(Route::currentRouteName() == 'admin.dashboard') active @endif">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </div>

                <div class="nav-group">
                    <p class="nav-group-title">CONTENT</p>
                    <li>
                        <a href="{{ route('admin.portfolio.index') }}" class="@if(str_contains(Route::currentRouteName(), 'admin.portfolio')) active @endif">
                            <i class="fas fa-briefcase"></i>
                            <span>Portfolio</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.blog.index') }}" class="@if(str_contains(Route::currentRouteName(), 'admin.blog')) active @endif">
                            <i class="fas fa-newspaper"></i>
                            <span>Blog</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.service.index') }}" class="@if(str_contains(Route::currentRouteName(), 'admin.service')) active @endif">
                            <i class="fas fa-cube"></i>
                            <span>Services</span>
                        </a>
                    </li>
                </div>

                <div class="nav-group">
                    <p class="nav-group-title">SYSTEM</p>
                    <li>
                        <a href="{{ route('home') }}" target="_blank">
                            <i class="fas fa-globe"></i>
                            <span>Website</span>
                        </a>
                    </li>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="admin-main-wrapper">
            <!-- Top Navigation -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="input-group-input" placeholder="Search...">
                    </div>
                </div>

                <div class="topbar-right">
                    <a href="{{ route('home') }}" class="topbar-link" target="_blank" title="View Website">
                        <i class="fas fa-external-link-alt"></i>
                    </a>

                    <!-- User Dropdown -->
                    <div class="user-dropdown">
                        <button class="user-toggle">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="user-name">{{ session('admin_username', 'Admin') }}</span>
                        </button>
                        <div class="user-menu">
                            <a href="#" class="user-menu-item">
                                <i class="fas fa-user-circle"></i> Profile
                            </a>
                            <a href="#" class="user-menu-item">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                            <div class="user-menu-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" class="user-menu-form">
                                @csrf
                                <button type="submit" class="user-menu-item logout">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left">
                    <h1>@yield('header')</h1>
                    <p class="page-subtitle">@yield('header-subtitle')</p>
                </div>
            </div>


            <!-- Main Content -->
            <main class="page-content">
                <!-- Alerts -->
                @if($message = Session::get('success'))
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    </div>
                </div>
                @endif

                @if($message = Session::get('error'))
                <div class="row"></div>
                    <div class="col-md-12">
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    </div>
                </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // User Dropdown Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const userDropdown = document.querySelector('.user-dropdown');
            const userToggle = document.querySelector('.user-toggle');
            const userMenu = document.querySelector('.user-menu');

            if (userToggle) {
                userToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('active');
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (userDropdown && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('active');
                }
            });

            // Close dropdown when clicking a menu item
            if (userMenu) {
                userMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function() {
                        userDropdown.classList.remove('active');
                    });
                });
            }

            // Sidebar Toggle
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            const adminWrapper = document.querySelector('.admin-wrapper');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Check if mobile view (max-width 768px)
                    if (window.innerWidth <= 768) {
                        adminWrapper.classList.toggle('sidebar-open');
                    } else {
                        adminWrapper.classList.toggle('sidebar-collapsed');
                    }
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && adminWrapper.classList.contains('sidebar-open')) {
                    const sidebar = document.querySelector('.admin-sidebar');
                    if (sidebar && !sidebar.contains(e.target) && !e.target.closest('.sidebar-toggle')) {
                        adminWrapper.classList.remove('sidebar-open');
                    }
                }
            });
        });
    </script>
</body>
</html>
