<?php

namespace Database\Seeders;

use App\Models\Deal;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DealSeeder extends Seeder
{
    public function run(): void
    {
        // Get companies and sales users
        $companies = Company::all();
        $salesUsers = User::whereIn('role', ['sales', 'manager', 'admin'])->get();

        if ($companies->isEmpty() || $salesUsers->isEmpty()) {
            $this->command->info('No companies or sales users found. Please run CompanySeeder and UserSeeder first.');
            return;
        }

        $deals = [
            // Active deals (open)
            [
                'title' => 'Enterprise CRM Implementation',
                'value' => 75000.00,
                'status' => 'proposal',
                'opened_at' => now()->subDays(15),
                'description' => 'Full CRM implementation for enterprise client with custom modules and integration.',
            ],
            [
                'title' => 'E-commerce Platform Development',
                'value' => 45000.00,
                'status' => 'qualified',
                'opened_at' => now()->subDays(30),
                'description' => 'Custom e-commerce platform with payment gateway integration and inventory management.',
            ],
            [
                'title' => 'Cloud Migration Project',
                'value' => 120000.00,
                'status' => 'lead',
                'opened_at' => now()->subDays(10),
                'description' => 'Migration of on-premise infrastructure to AWS cloud platform with data migration.',
            ],
            [
                'title' => 'Mobile App Development',
                'value' => 35000.00,
                'status' => 'proposal',
                'opened_at' => now()->subDays(25),
                'description' => 'Cross-platform mobile application for customer engagement and sales tracking.',
            ],
            [
                'title' => 'Marketing Automation Setup',
                'value' => 28000.00,
                'status' => 'qualified',
                'opened_at' => now()->subDays(20),
                'description' => 'Marketing automation solution with email campaigns, analytics, and lead scoring.',
            ],

            // Won deals (closed)
            [
                'title' => 'Website Redesign Project',
                'value' => 25000.00,
                'status' => 'won',
                'opened_at' => now()->subDays(60),
                'closed_at' => now()->subDays(5),
                'description' => 'Complete website redesign with modern UI/UX and content management system.',
            ],
            [
                'title' => 'Data Analytics Dashboard',
                'value' => 18000.00,
                'status' => 'won',
                'opened_at' => now()->subDays(45),
                'closed_at' => now()->subDays(10),
                'description' => 'Real-time analytics dashboard with predictive insights and reporting features.',
            ],
            [
                'title' => 'Cybersecurity Audit',
                'value' => 15000.00,
                'status' => 'won',
                'opened_at' => now()->subDays(50),
                'closed_at' => now()->subDays(8),
                'description' => 'Comprehensive security assessment and penetration testing services.',
            ],

            // Lost deals (closed)
            [
                'title' => 'AI Chatbot Integration',
                'value' => 32000.00,
                'status' => 'lost',
                'opened_at' => now()->subDays(40),
                'closed_at' => now()->subDays(12),
                'description' => 'AI-powered customer service chatbot with natural language processing.',
            ],
            [
                'title' => 'Legacy System Upgrade',
                'value' => 95000.00,
                'status' => 'lost',
                'opened_at' => now()->subDays(55),
                'closed_at' => now()->subDays(15),
                'description' => 'Upgrade of legacy systems to modern technology stack with data migration.',
            ],
        ];

        foreach ($deals as $dealData) {
            Deal::create([
                'company_id' => $companies->random()->id,
                'created_by' => $salesUsers->random()->id,
                'title' => $dealData['title'],
                'value' => $dealData['value'],
                'status' => $dealData['status'],
                'opened_at' => $dealData['opened_at'],
                'closed_at' => $dealData['closed_at'] ?? null,
                'description' => $dealData['description'],
            ]);
        }

        // Create additional random deals
        $this->createRandomDeals($companies, $salesUsers, 15);

        $this->command->info('Deals seeded successfully!');
        $this->command->info('Total deals: ' . Deal::count());
        $this->command->info('Open deals: ' . Deal::open()->count());
        $this->command->info('Won deals: ' . Deal::won()->count());
        $this->command->info('Lost deals: ' . Deal::where('status', 'lost')->count());
    }

    private function createRandomDeals($companies, $salesUsers, $count = 10)
    {
        $dealTitles = [
            'Software License Agreement',
            'Consulting Services Contract',
            'Platform Subscription',
            'Custom Development Project',
            'System Integration',
            'Digital Transformation',
            'IT Infrastructure Upgrade',
            'Data Migration Services',
            'API Development',
            'Mobile Application',
            'Web Application Development',
            'Cloud Services',
            'Database Optimization',
            'Network Security',
            'Business Intelligence',
            'CRM Customization',
            'ERP Implementation',
            'Payment Gateway Integration',
            'Analytics Platform',
            'Marketing Technology Stack',
        ];

        $industries = [
            'Technology', 'Healthcare', 'Finance', 'Education', 'Retail',
            'Manufacturing', 'Consulting', 'Real Estate', 'Hospitality', 'Transportation'
        ];

        for ($i = 0; $i < $count; $i++) {
            $status = $this->getRandomStatus();
            $openedDate = now()->subDays(rand(1, 90));
            
            $deal = Deal::create([
                'company_id' => $companies->random()->id,
                'created_by' => $salesUsers->random()->id,
                'title' => $dealTitles[array_rand($dealTitles)] . ' for ' . $industries[array_rand($industries)] . ' Industry',
                'value' => rand(5000, 150000) + (rand(0, 99) / 100),
                'status' => $status,
                'opened_at' => $openedDate,
                'closed_at' => in_array($status, ['won', 'lost']) ? $openedDate->copy()->addDays(rand(10, 60)) : null,
                'description' => $this->generateRandomDescription($status),
            ]);
        }
    }

    private function getRandomStatus()
    {
        $statuses = ['lead', 'qualified', 'proposal', 'won', 'lost'];
        $weights = [30, 25, 20, 15, 10]; // Probability weights
        
        $random = rand(1, 100);
        $cumulative = 0;
        
        foreach ($weights as $index => $weight) {
            $cumulative += $weight;
            if ($random <= $cumulative) {
                return $statuses[$index];
            }
        }
        
        return 'lead';
    }

    private function generateRandomDescription($status)
    {
        $descriptions = [
            'lead' => [
                'Initial contact made. Client expressed interest in our services.',
                'Cold outreach successful. Scheduling discovery call.',
                'Referral from existing client. Needs assessment pending.',
                'Trade show lead. Follow-up meeting scheduled.',
            ],
            'qualified' => [
                'Client needs confirmed. Budget allocated for project.',
                'Technical requirements documented. Moving to proposal stage.',
                'Decision makers identified. Business case approved.',
                'ROI analysis completed. Client ready for next steps.',
            ],
            'proposal' => [
                'Proposal submitted. Awaiting client feedback.',
                'Custom solution designed. Pricing presented to client.',
                'Contract terms negotiated. Final review in progress.',
                'Competitive analysis completed. Value proposition clear.',
            ],
            'won' => [
                'Contract signed. Project kickoff scheduled.',
                'Client accepted proposal. Implementation phase starting.',
                'Successful negotiation. Partnership established.',
                'All stakeholders approved. Moving to delivery phase.',
            ],
            'lost' => [
                'Client chose competitor. Pricing was a factor.',
                'Project put on hold due to budget constraints.',
                'Timing not right. Will follow up in 6 months.',
                'Internal resources allocated to other projects.',
            ]
        ];

        $options = $descriptions[$status] ?? ['Deal in ' . ucfirst($status) . ' stage.'];
        return $options[array_rand($options)];
    }
}