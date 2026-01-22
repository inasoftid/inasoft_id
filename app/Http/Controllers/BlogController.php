<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        // Dummy data blog
        $dummyBlogs = [
            [
                'id' => 1,
                'title' => '10 Tips Memilih Framework JavaScript untuk Proyek Anda',
                'category' => 'Web Development',
                'excerpt' => 'Memilih framework yang tepat adalah kunci sukses pengembangan aplikasi web modern. Pelajari kriteria penting yang perlu dipertimbangkan.',
                'author' => 'John Doe',
                'date' => '2025-01-15',
                'read_time' => '5 min read',
                'image' => 'javascript.svg'
            ],
            [
                'id' => 2,
                'title' => 'Prinsip Desain UI/UX yang Meningkatkan Konversi',
                'category' => 'UI/UX Design',
                'excerpt' => 'Desain yang baik tidak hanya cantik, tapi juga efektif. Temukan prinsip-prinsip desain yang terbukti meningkatkan user engagement dan konversi.',
                'author' => 'Jane Smith',
                'date' => '2025-01-12',
                'read_time' => '7 min read',
                'image' => 'uiux.svg'
            ],
            [
                'id' => 3,
                'title' => 'Strategi SEO Terkini untuk Website Bisnis di 2025',
                'category' => 'Digital Marketing',
                'excerpt' => 'Algoritma search engine terus berkembang. Pelajari strategi SEO terbaru yang efektif untuk meningkatkan ranking website Anda di Google.',
                'author' => 'Mike Johnson',
                'date' => '2025-01-10',
                'read_time' => '6 min read',
                'image' => 'seo.svg'
            ],
            [
                'id' => 4,
                'title' => 'Membangun API RESTful dengan Laravel 11',
                'category' => 'Backend Development',
                'excerpt' => 'Panduan lengkap membangun RESTful API yang scalable dan secure menggunakan Laravel 11. Dari basic hingga advanced concepts.',
                'author' => 'Sarah Williams',
                'date' => '2025-01-08',
                'read_time' => '10 min read',
                'image' => 'laravel.svg'
            ],
            [
                'id' => 5,
                'title' => 'React vs Vue.js: Mana yang Lebih Baik untuk Project Anda?',
                'category' => 'Web Development',
                'excerpt' => 'Perbandingan mendalam antara React dan Vue.js. Pelajari kelebihan dan kekurangan masing-masing untuk memilih yang paling cocok.',
                'author' => 'David Brown',
                'date' => '2025-01-05',
                'read_time' => '8 min read',
                'image' => 'react-vue.svg'
            ],
            [
                'id' => 6,
                'title' => 'Microservices Architecture: Best Practices',
                'category' => 'Architecture',
                'excerpt' => 'Pelajari best practices dalam implementasi microservices architecture untuk aplikasi yang scalable dan maintainable.',
                'author' => 'Emily Davis',
                'date' => '2025-01-03',
                'read_time' => '12 min read',
                'image' => 'microservices.svg'
            ],
        ];

        // Coba ambil dari database
        $blogs = Blog::where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->get();

        // Jika tidak ada data, gunakan dummy data
        if ($blogs->isEmpty()) {
            $blogs = collect($dummyBlogs);
        }

        return Inertia::render('Blog/Index', [
            'blogs' => $blogs,
        ]);
    }

    public function show($id)
    {
        // Dummy blog data
        $dummyBlog = [
            'id' => $id,
            'title' => '10 Tips Memilih Framework JavaScript untuk Proyek Anda',
            'slug' => '10-tips-memilih-framework-javascript',
            'category' => 'Web Development',
            'excerpt' => 'Memilih framework yang tepat adalah kunci sukses pengembangan aplikasi web modern.',
            'content' => '<p>Memilih framework JavaScript yang tepat untuk proyek Anda adalah keputusan penting yang dapat mempengaruhi produktivitas, performa, dan maintainability aplikasi web Anda di masa depan.</p><h2>1. Pertimbangkan Kebutuhan Proyek</h2><p>Setiap proyek memiliki kebutuhan yang berbeda. Untuk aplikasi kecil hingga menengah, framework seperti Vue.js mungkin lebih cocok karena learning curve yang rendah.</p><h2>2. Ekosistem dan Komunitas</h2><p>Framework dengan ekosistem yang matang dan komunitas yang aktif akan memberikan Anda akses ke berbagai library, tools, dan dukungan saat menghadapi masalah.</p><h2>3. Learning Curve</h2><p>Pertimbangkan waktu yang Anda dan tim miliki untuk mempelajari framework baru. Vue.js dikenal memiliki learning curve yang lebih landai.</p>',
            'author' => 'John Doe',
            'author_bio' => 'Senior Full-Stack Developer dengan pengalaman 8+ tahun dalam pengembangan aplikasi web modern.',
            'date' => '2025-01-15',
            'published_at' => '2025-01-15',
            'read_time' => '8 min read',
            'tags' => ['JavaScript', 'Web Development', 'Framework', 'React', 'Vue.js', 'Angular'],
            'featured_image' => null
        ];

        $dummyRelated = [
            [
                'id' => 2,
                'title' => 'React vs Vue.js: Mana yang Lebih Baik?',
                'slug' => 'react-vs-vuejs',
                'category' => 'Web Development',
                'date' => '2025-01-12',
                'published_at' => '2025-01-12'
            ],
            [
                'id' => 3,
                'title' => 'Membangun SPA dengan Modern Framework',
                'slug' => 'membangun-spa',
                'category' => 'Web Development',
                'date' => '2025-01-10',
                'published_at' => '2025-01-10'
            ],
            [
                'id' => 4,
                'title' => 'Best Practices JavaScript Development',
                'slug' => 'best-practices-javascript',
                'category' => 'Web Development',
                'date' => '2025-01-08',
                'published_at' => '2025-01-08'
            ]
        ];

        // Try to get from database
        $blog = Blog::find($id);

        if (!$blog) {
            $blog = (object) $dummyBlog;
            $relatedBlogs = collect($dummyRelated);
        } else {
            // Get related blogs (same category, exclude current)
            $relatedBlogs = Blog::where('category', $blog->category)
                ->where('id', '!=', $blog->id)
                ->where('published_at', '<=', now())
                ->orderBy('published_at', 'desc')
                ->limit(3)
                ->get();
        }

        return Inertia::render('Blog/Show', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
        ]);
    }
}
