<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'id' => 1,
                'title' => 'Getting Started with Laravel 11',
                'excerpt' => 'Learn the fundamentals of Laravel 11 and build your first application',
                'content' => 'Laravel is a powerful PHP framework that makes web development enjoyable. In this comprehensive guide, we\'ll explore the key features of Laravel 11...',
                'category' => 'Framework',
                'author' => 'John Developer',
                'author_bio' => 'Full-stack developer with 5+ years of experience',
                'date' => '2024-01-15',
                'read_time' => 8,
                'tags' => 'laravel,php,framework',
            ],
            [
                'id' => 2,
                'title' => 'React Hooks Deep Dive',
                'excerpt' => 'Master React Hooks and write better functional components',
                'content' => 'React Hooks revolutionized how we write components. They allow you to use state and other React features without writing class components. Let\'s dive deep...',
                'category' => 'Frontend',
                'author' => 'Sarah Code',
                'author_bio' => 'React specialist and passionate about modern JavaScript',
                'date' => '2024-01-10',
                'read_time' => 12,
                'tags' => 'react,javascript,hooks',
            ],
            [
                'id' => 3,
                'title' => 'CSS Grid vs Flexbox',
                'excerpt' => 'Understanding when to use Grid and when to use Flexbox',
                'content' => 'Both CSS Grid and Flexbox are powerful layout tools. But which one should you use? This guide will help you understand the differences and when to use each...',
                'category' => 'CSS',
                'author' => 'Mike Designer',
                'author_bio' => 'UI/UX Designer and CSS expert',
                'date' => '2024-01-05',
                'read_time' => 6,
                'tags' => 'css,layout,web-design',
            ],
            [
                'id' => 4,
                'title' => 'Database Optimization Tips',
                'excerpt' => 'Improve your database performance with these proven techniques',
                'content' => 'Database optimization is crucial for application performance. Here are some practical tips to optimize your queries and improve response times...',
                'category' => 'Database',
                'author' => 'David Database',
                'author_bio' => 'Database architect with expertise in MySQL and PostgreSQL',
                'date' => '2024-01-01',
                'read_time' => 10,
                'tags' => 'database,sql,performance',
            ],
            [
                'id' => 5,
                'title' => 'REST API Design Best Practices',
                'excerpt' => 'Create scalable and maintainable REST APIs following best practices',
                'content' => 'Building a well-designed REST API is essential for modern web applications. In this article, we\'ll cover best practices for API design, versioning, and security...',
                'category' => 'Backend',
                'author' => 'Emma Backend',
                'author_bio' => 'Backend engineer specializing in API design',
                'date' => '2023-12-28',
                'read_time' => 14,
                'tags' => 'api,rest,backend',
            ],
            [
                'id' => 6,
                'title' => 'Web Performance Metrics That Matter',
                'excerpt' => 'Understand Core Web Vitals and improve your website speed',
                'content' => 'Web performance is critical for user experience and SEO. Let\'s explore the important metrics like LCP, FID, and CLS that Google uses to measure performance...',
                'category' => 'Performance',
                'author' => 'Alex Performance',
                'author_bio' => 'Performance optimization specialist',
                'date' => '2023-12-20',
                'read_time' => 9,
                'tags' => 'performance,seo,web-vitals',
            ],
        ];

        // Insert blogs into database
        foreach ($blogs as $blog) {
            $blog['slug'] = Str::slug($blog['title']);
            $blog['published_at'] = \Carbon\Carbon::parse($blog['date']);
            unset($blog['date']);
            unset($blog['id']);
            Blog::create($blog);
        }

        $this->command->info('Blog seeder completed successfully!');
    }
}
