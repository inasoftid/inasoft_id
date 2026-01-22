<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Service;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_portfolio' => 0,
            'total_blog' => 0,
            'total_service' => 0,
        ];

        try {
            $stats['total_portfolio'] = Portfolio::count();
            $stats['total_blog'] = Blog::count();
            $stats['total_service'] = Service::count();
        } catch (\Exception $e) {
            // Jika table belum ada, gunakan default 0
        }

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats
        ]);
    }
}
