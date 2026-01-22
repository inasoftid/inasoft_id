<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'E-Commerce Platform Redesign',
                'description' => 'Complete redesign of a major e-commerce platform with modern UI/UX',
                'category' => 'Web Design',
                'client' => 'TechStore Inc',
                'year' => 2024,
                'technologies' => 'React, Tailwind CSS, Node.js',
                'image' => null,
                'link' => '#',
            ],
            [
                'title' => 'Mobile Banking App',
                'description' => 'Secure and user-friendly mobile banking application',
                'category' => 'Mobile App',
                'client' => 'FinanceHub',
                'year' => 2024,
                'technologies' => 'Flutter, Firebase',
                'image' => null,
                'link' => '#',
            ],
            [
                'title' => 'Corporate Website',
                'description' => 'Professional corporate website with CMS integration',
                'category' => 'Web Development',
                'client' => 'Global Solutions Ltd',
                'year' => 2023,
                'technologies' => 'Laravel, MySQL, Bootstrap',
                'image' => null,
                'link' => '#',
            ],
            [
                'title' => 'Dashboard Analytics',
                'description' => 'Real-time analytics dashboard for business intelligence',
                'category' => 'Web Application',
                'client' => 'DataViz Corp',
                'year' => 2023,
                'technologies' => 'Vue.js, D3.js, Express',
                'image' => null,
                'link' => '#',
            ],
            [
                'title' => 'Social Media Platform',
                'description' => 'Full-featured social networking platform with real-time messaging',
                'category' => 'Web Development',
                'client' => 'Social Connect',
                'year' => 2023,
                'technologies' => 'React, GraphQL, PostgreSQL',
                'image' => null,
                'link' => '#',
            ],
            [
                'title' => 'AI Chatbot Integration',
                'description' => 'AI-powered customer support chatbot implementation',
                'category' => 'AI/ML',
                'client' => 'Customer First',
                'year' => 2024,
                'technologies' => 'Python, NLP, Machine Learning',
                'image' => null,
                'link' => '#',
            ],
        ];

        // Insert portfolios into database
        foreach ($portfolios as $portfolio) {
            Portfolio::create($portfolio);
        }

        $this->command->info('Portfolio seeder completed successfully!');
    }
}
