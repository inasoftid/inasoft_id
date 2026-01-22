<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'id' => 1,
                'title' => 'Web Development',
                'description' => 'Build modern, responsive websites and web applications using latest technologies and best practices',
                'icon' => 'fas fa-code',
                'features' => 'Responsive Design, SEO Optimized, Fast Loading',
            ],
            [
                'id' => 2,
                'title' => 'Mobile App Development',
                'description' => 'Create native and cross-platform mobile applications for iOS and Android platforms',
                'icon' => 'fas fa-mobile-alt',
                'features' => 'Native Apps, Cross-Platform, User-Friendly',
            ],
            [
                'id' => 3,
                'title' => 'UI/UX Design',
                'description' => 'Design beautiful and intuitive user interfaces that provide excellent user experience',
                'icon' => 'fas fa-palette',
                'features' => 'Wireframing, Prototyping, User Research',
            ],
            [
                'id' => 4,
                'title' => 'API Development',
                'description' => 'Develop scalable RESTful and GraphQL APIs for seamless integration between systems',
                'icon' => 'fas fa-plug',
                'features' => 'REST APIs, GraphQL, Real-time APIs',
            ],
            [
                'id' => 5,
                'title' => 'Database Design',
                'description' => 'Design and optimize databases for better performance and data integrity',
                'icon' => 'fas fa-database',
                'features' => 'Schema Design, Query Optimization, Backup Solutions',
            ],
            [
                'id' => 6,
                'title' => 'Cloud Solutions',
                'description' => 'Deploy and manage applications on cloud platforms with high availability and scalability',
                'icon' => 'fas fa-cloud',
                'features' => 'AWS, Azure, Deployment, Monitoring',
            ],
            [
                'id' => 7,
                'title' => 'Security Consulting',
                'description' => 'Protect your applications and data with comprehensive security assessments and solutions',
                'icon' => 'fas fa-shield-alt',
                'features' => 'Penetration Testing, Code Review, Security Audit',
            ],
            [
                'id' => 8,
                'title' => 'Performance Optimization',
                'description' => 'Optimize your applications for speed and efficiency across all platforms',
                'icon' => 'fas fa-tachometer-alt',
                'features' => 'Speed Optimization, Caching, Load Testing',
            ],
        ];

        // Insert services into database
        foreach ($services as $key => $service) {
            $service['order'] = $key + 1;
            $service['is_active'] = true;
            unset($service['id']);
            Service::create($service);
        }

        $this->command->info('Service seeder completed successfully!');
    }
}
