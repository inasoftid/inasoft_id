<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\Service;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Display home page
     */
    public function index()
    {
        // Ambil portfolio terbaru (limit 6)
        $portfolios = Portfolio::orderBy('year', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Ambil blog terbaru (limit 3)
        $blogs = Blog::where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // Ambil services yang aktif
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        return Inertia::render('Home', [
            'portfolios' => $portfolios,
            'blogs' => $blogs,
            'services' => $services,
        ]);
    }

    /**
     * Switch language
     */
    public function switchLanguage($locale)
    {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
            App::setLocale($locale);
        }
        return redirect()->back();
    }

    /**
     * Display about page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display services page
     */
    public function services()
    {
        $services = [
            [
                'icon' => 'fa-laptop-code',
                'title' => __('Website Development'),
                'description' => __('Website profesional & responsif untuk bisnis Anda.'),
                'features' => [
                    __('Desain responsif dan modern'),
                    __('SEO friendly'),
                    __('Fast loading speed'),
                    __('Secure & reliable')
                ]
            ],
            [
                'icon' => 'fa-mobile-alt',
                'title' => __('Mobile App Development'),
                'description' => __('Aplikasi mobile iOS & Android yang powerful dan user-friendly.'),
                'features' => [
                    __('Cross-platform development'),
                    __('Native performance'),
                    __('Intuitive UI/UX'),
                    __('Regular updates & support')
                ]
            ],
            [
                'icon' => 'fa-palette',
                'title' => __('UI/UX Design'),
                'description' => __('Desain antarmuka yang menarik dan pengalaman pengguna yang optimal.'),
                'features' => [
                    __('User-centered design'),
                    __('Prototyping & wireframing'),
                    __('Usability testing'),
                    __('Brand identity design')
                ]
            ],
            [
                'icon' => 'fa-chart-line',
                'title' => __('Digital Marketing'),
                'description' => __('Strategi pemasaran digital untuk meningkatkan jangkauan bisnis Anda.'),
                'features' => [
                    __('SEO & SEM'),
                    __('Social media marketing'),
                    __('Content marketing'),
                    __('Analytics & reporting')
                ]
            ],
            [
                'icon' => 'fa-cloud',
                'title' => __('Cloud Solutions'),
                'description' => __('Solusi cloud computing yang scalable dan aman untuk bisnis Anda.'),
                'features' => [
                    __('Cloud migration'),
                    __('Infrastructure management'),
                    __('Data backup & recovery'),
                    __('24/7 monitoring')
                ]
            ],
            [
                'icon' => 'fa-headset',
                'title' => __('IT Consulting'),
                'description' => __('Konsultasi teknologi informasi untuk transformasi digital bisnis Anda.'),
                'features' => [
                    __('Technology assessment'),
                    __('Digital strategy'),
                    __('Process optimization'),
                    __('Change management')
                ]
            ]
        ];

        return view('services', compact('services'));
    }

    /**
     * Display portfolio page
     */
    public function portfolio()
    {
        $portfolios = [
            [
                'title' => 'E-Commerce Platform',
                'category' => 'Website Development',
                'image' => 'portfolio-1.jpg',
                'description' => 'Modern e-commerce platform with advanced features'
            ],
            [
                'title' => 'Mobile Banking App',
                'category' => 'Mobile Development',
                'image' => 'portfolio-2.jpg',
                'description' => 'Secure and user-friendly mobile banking application'
            ],
            [
                'title' => 'Healthcare Dashboard',
                'category' => 'UI/UX Design',
                'image' => 'portfolio-3.jpg',
                'description' => 'Intuitive dashboard for healthcare management'
            ]
        ];

        return view('portfolio', compact('portfolios'));
    }

    /**
     * Display blog page
     */
    public function blog()
    {
        // In real implementation, fetch from database
        $posts = [];
        return view('blog', compact('posts'));
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'phone' => 'required|max:20',
            'subject' => 'required|max:255',
            'message' => 'required'
        ]);

        // Send email or save to database
        // Mail::to('info@inasoft.id')->send(new ContactMail($validated));

        return redirect()->back()->with('success', __('Terima kasih! Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.'));
    }
}
