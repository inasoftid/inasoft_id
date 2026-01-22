@extends('admin.layout')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('header-subtitle', 'Welcome back! Here\'s your site statistics')

@section('content')
<!-- Statistics Grid -->
<div class="dashboard-grid">
    <!-- Portfolio Card -->
    <div class="stat-card portfolio">
        <div class="stat-header">
            <div class="stat-content">
                <div class="stat-label">Portfolio Items</div>
                <div class="stat-number">{{ $stats['total_portfolio'] }}</div>
                <div class="stat-change">Manage your portfolio items</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-briefcase"></i>
            </div>
        </div>
    </div>

    <!-- Blog Card -->
    <div class="stat-card blog">
        <div class="stat-header">
            <div class="stat-content">
                <div class="stat-label">Blog Posts</div>
                <div class="stat-number">{{ $stats['total_blog'] }}</div>
                <div class="stat-change">Manage your blog posts</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-newspaper"></i>
            </div>
        </div>
    </div>

    <!-- Service Card -->
    <div class="stat-card service">
        <div class="stat-header">
            <div class="stat-content">
                <div class="stat-label">Services</div>
                <div class="stat-number">{{ $stats['total_service'] }}</div>
                <div class="stat-change">Manage your services</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-cube"></i>
            </div>
        </div>
    </div>

    <!-- Total Items Card -->
    <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
        <div class="stat-header">
            <div class="stat-content">
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Total Items</div>
                <div class="stat-number" style="color: white;">{{ $stats['total_portfolio'] + $stats['total_blog'] + $stats['total_service'] }}</div>
                <div class="stat-change" style="color: rgba(255,255,255,0.8);">All content combined</div>
            </div>
            <div class="stat-icon" style="background: rgba(255,255,255,0.2);">
                <i class="fas fa-chart-pie"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Section -->
<div class="table-container" style="margin-top: 40px;">
    <div class="table-header">
        <h2><i class="fas fa-flash"></i> Quick Actions</h2>
    </div>
    <div style="padding: 40px 30px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
            <!-- Add Portfolio -->
            <a href="{{ route('admin.portfolio.create') }}" class="btn-primary" style="padding: 16px; border-radius: 12px; justify-content: center; flex-direction: column; text-align: center; height: auto;">
                <i class="fas fa-plus-circle" style="font-size: 24px; margin-bottom: 8px;"></i>
                <span>Add Portfolio</span>
                <small style="font-size: 12px; margin-top: 4px; opacity: 0.8;">Create new project</small>
            </a>

            <!-- Add Blog -->
            <a href="{{ route('admin.blog.create') }}" class="btn-primary" style="padding: 16px; border-radius: 12px; justify-content: center; flex-direction: column; text-align: center; height: auto;">
                <i class="fas fa-pen-fancy" style="font-size: 24px; margin-bottom: 8px;"></i>
                <span>Write Blog Post</span>
                <small style="font-size: 12px; margin-top: 4px; opacity: 0.8;">Create new article</small>
            </a>

            <!-- Add Service -->
            <a href="{{ route('admin.service.create') }}" class="btn-primary" style="padding: 16px; border-radius: 12px; justify-content: center; flex-direction: column; text-align: center; height: auto;">
                <i class="fas fa-star" style="font-size: 24px; margin-bottom: 8px;"></i>
                <span>Add Service</span>
                <small style="font-size: 12px; margin-top: 4px; opacity: 0.8;">Create new service</small>
            </a>

            <!-- View Portfolio -->
            <a href="{{ route('admin.portfolio.index') }}" style="padding: 16px; border-radius: 12px; justify-content: center; flex-direction: column; text-align: center; height: auto; background: white; border: 2px solid var(--primary); color: var(--primary); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0; cursor: pointer; transition: all 0.3s ease;">
                <i class="fas fa-list" style="font-size: 24px; margin-bottom: 8px;"></i>
                <span>All Portfolio</span>
                <small style="font-size: 12px; margin-top: 4px; opacity: 0.7;">View & manage</small>
            </a>

            <!-- View Blog -->
            <a href="{{ route('admin.blog.index') }}" style="padding: 16px; border-radius: 12px; justify-content: center; flex-direction: column; text-align: center; height: auto; background: white; border: 2px solid var(--secondary); color: var(--secondary); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0; cursor: pointer; transition: all 0.3s ease;">
                <i class="fas fa-book" style="font-size: 24px; margin-bottom: 8px;"></i>
                <span>All Blog Posts</span>
                <small style="font-size: 12px; margin-top: 4px; opacity: 0.7;">View & manage</small>
            </a>

            <!-- View Services -->
            <a href="{{ route('admin.service.index') }}" style="padding: 16px; border-radius: 12px; justify-content: center; flex-direction: column; text-align: center; height: auto; background: white; border: 2px solid var(--success); color: var(--success); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0; cursor: pointer; transition: all 0.3s ease;">
                <i class="fas fa-cogs" style="font-size: 24px; margin-bottom: 8px;"></i>
                <span>All Services</span>
                <small style="font-size: 12px; margin-top: 4px; opacity: 0.7;">View & manage</small>
            </a>
        </div>
    </div>
</div>
@endsection
