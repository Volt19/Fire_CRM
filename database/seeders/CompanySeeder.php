<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name' => 'TechCorp Solutions',
                'industry' => 'Technology',
                'site_url' => 'https://techcorp.example.com',
                'address' => '123 Tech Street, San Francisco, CA',
                'phone' => '+1-555-0101',
            ],
            [
                'name' => 'Global Marketing Inc',
                'industry' => 'Marketing',
                'site_url' => 'https://globalmarketing.example.com',
                'address' => '456 Business Ave, New York, NY',
                'phone' => '+1-555-0102',
            ],
            [
                'name' => 'HealthPlus Providers',
                'industry' => 'Healthcare',
                'site_url' => 'https://healthplus.example.com',
                'address' => '789 Medical Drive, Boston, MA',
                'phone' => '+1-555-0103',
            ],
            [
                'name' => 'EcoFriendly Industries',
                'industry' => 'Environmental',
                'site_url' => 'https://eco.example.com',
                'address' => '321 Green Road, Portland, OR',
                'phone' => '+1-555-0104',
            ],
            [
                'name' => 'FinanceSecure LLC',
                'industry' => 'Financial Services',
                'site_url' => 'https://financesecure.example.com',
                'address' => '654 Wall Street, Chicago, IL',
                'phone' => '+1-555-0105',
            ]
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }

        // Create additional random companies
        Company::factory(10)->create();
    }
}