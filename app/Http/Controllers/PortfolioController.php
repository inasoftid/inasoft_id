<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    public function index()
    {
        // Ambil semua portfolio dari database
        $portfolios = Portfolio::orderBy('year', 'desc')->get();

        // Dummy data portfolio jika belum ada data
        $dummyPortfolios = [
            [
                'id' => 1,
                'title' => 'Platform E-Commerce Modern',
                'category' => 'Website',
                'description' => 'Website e-commerce dengan fitur lengkap, payment gateway, dan sistem manajemen produk yang canggih untuk meningkatkan penjualan online.',
                'image' => 'ecommerce.svg',
                'client' => 'Tokopedia',
                'year' => '2024',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Redis']
            ],
            [
                'id' => 2,
                'title' => 'Aplikasi Mobile Banking',
                'category' => 'Mobile App',
                'description' => 'Aplikasi mobile banking yang aman dan mudah digunakan dengan fitur transfer, pembayaran tagihan, dan investasi digital.',
                'image' => 'banking.svg',
                'client' => 'Bank Central Asia',
                'year' => '2024',
                'technologies' => ['React Native', 'Node.js', 'PostgreSQL']
            ],
            [
                'id' => 3,
                'title' => 'Dashboard Healthcare Management',
                'category' => 'Dashboard',
                'description' => 'Dashboard intuitif untuk manajemen rumah sakit dengan fitur jadwal dokter, rekam medis digital, dan monitoring pasien real-time.',
                'image' => 'healthcare.svg',
                'client' => 'RS. Siloam',
                'year' => '2023',
                'technologies' => ['Next.js', 'TypeScript', 'MongoDB']
            ],
            [
                'id' => 4,
                'title' => 'Learning Management System',
                'category' => 'Website',
                'description' => 'Platform pembelajaran online dengan video course, quiz interaktif, dan sertifikat digital untuk institusi pendidikan modern.',
                'image' => 'lms.svg',
                'client' => 'Universitas Indonesia',
                'year' => '2023',
                'technologies' => ['Laravel', 'React', 'MySQL', 'AWS']
            ],
            [
                'id' => 5,
                'title' => 'Restaurant POS System',
                'category' => 'System',
                'description' => 'Sistem point of sale untuk restaurant dengan fitur order management, inventory tracking, dan laporan penjualan detail.',
                'image' => 'pos.svg',
                'client' => 'McDonald\'s Indonesia',
                'year' => '2023',
                'technologies' => ['Flutter', 'Laravel', 'PostgreSQL']
            ],
            [
                'id' => 6,
                'title' => 'Logistics Tracking System',
                'category' => 'Mobile App',
                'description' => 'Aplikasi tracking pengiriman real-time dengan GPS integration, proof of delivery, dan notifikasi otomatis untuk customer.',
                'image' => 'logistics.svg',
                'client' => 'JNE Express',
                'year' => '2024',
                'technologies' => ['React Native', 'Node.js', 'MongoDB', 'Socket.io']
            ],
        ];

        // Gunakan dummy data jika database masih kosong
        if ($portfolios->isEmpty()) {
            $portfolios = collect($dummyPortfolios);
        }

        return Inertia::render('Portfolio/Index', [
            'portfolios' => $portfolios,
        ]);
    }

    public function show($id)
    {
        // Cari portfolio berdasarkan id
        $portfolio = Portfolio::findOrFail($id);

        return Inertia::render('Portfolio/Show', [
            'portfolio' => $portfolio,
        ]);
    }

    public function showDummy($id)
    {
        // Dummy data untuk detail portfolio (backup)
        $portfolios = [
            1 => [
                'id' => 1,
                'title' => 'Platform E-Commerce Modern',
                'category' => 'Website',
                'description' => 'Website e-commerce dengan fitur lengkap, payment gateway, dan sistem manajemen produk yang canggih untuk meningkatkan penjualan online.',
                'full_description' => 'Proyek ini merupakan pengembangan platform e-commerce modern yang dirancang khusus untuk meningkatkan pengalaman berbelanja online. Sistem ini dilengkapi dengan berbagai fitur canggih seperti payment gateway terintegrasi dengan berbagai metode pembayaran, sistem manajemen produk yang powerful dengan fitur kategorisasi otomatis, search engine optimization, dan analytics dashboard untuk monitoring performa penjualan. Platform ini juga dilengkapi dengan sistem notifikasi real-time, wishlist, product recommendation engine, dan customer review system.',
                'image' => 'ecommerce.svg',
                'client' => 'Tokopedia',
                'year' => '2024',
                'duration' => '6 Bulan',
                'team_size' => '8 Orang',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Redis', 'Elasticsearch'],
                'features' => [
                    'Multi-vendor marketplace',
                    'Advanced product filtering',
                    'Real-time inventory management',
                    'Multiple payment gateways',
                    'Order tracking system',
                    'Customer review & rating',
                    'Promotional campaign tools',
                    'Analytics dashboard'
                ],
                'challenge' => 'Tantangan utama dalam proyek ini adalah mengintegrasikan berbagai payment gateway dan memastikan performa sistem tetap optimal dengan traffic tinggi.',
                'solution' => 'Kami mengimplementasikan caching layer menggunakan Redis dan queue system untuk handle background jobs. Database dioptimasi dengan indexing yang tepat dan query optimization.',
                'result' => 'Platform berhasil diluncurkan dan menangani 10,000+ transaksi per hari dengan 99.9% uptime. Client melaporkan peningkatan penjualan sebesar 150% dalam 3 bulan pertama.'
            ],
            2 => [
                'id' => 2,
                'title' => 'Aplikasi Mobile Banking',
                'category' => 'Mobile App',
                'description' => 'Aplikasi mobile banking yang aman dan mudah digunakan dengan fitur transfer, pembayaran tagihan, dan investasi digital.',
                'full_description' => 'Aplikasi mobile banking yang dikembangkan dengan standar keamanan tinggi dan user experience yang intuitif. Aplikasi ini menyediakan berbagai layanan perbankan lengkap seperti transfer antar bank, pembayaran tagihan (listrik, air, telepon, BPJS), pembelian pulsa dan paket data, pembukaan deposito, dan investasi reksadana. Dilengkapi dengan fitur biometric authentication, QR code payment, dan e-wallet integration.',
                'image' => 'banking.svg',
                'client' => 'Bank Central Asia',
                'year' => '2024',
                'duration' => '8 Bulan',
                'team_size' => '12 Orang',
                'technologies' => ['React Native', 'Node.js', 'PostgreSQL', 'AWS', 'Microservices'],
                'features' => [
                    'Biometric authentication (Face ID & Fingerprint)',
                    'Inter-bank transfer',
                    'Bill payment integration',
                    'QR code payment',
                    'Investment products',
                    'E-wallet integration',
                    'Transaction history',
                    'Push notification'
                ],
                'challenge' => 'Memastikan keamanan data nasabah dengan enkripsi end-to-end dan compliance dengan regulasi OJK.',
                'solution' => 'Implementasi multi-layer security dengan SSL pinning, certificate pinning, dan token-based authentication. Semua data sensitif dienkripsi menggunakan AES-256.',
                'result' => 'Aplikasi berhasil pass security audit dan memiliki rating 4.8 di App Store & Play Store dengan 500,000+ active users.'
            ],
            // Add more portfolio details as needed
        ];

        $portfolio = $portfolios[$id] ?? abort(404);

        return view('portfolio.show', compact('portfolio'));
    }
}
