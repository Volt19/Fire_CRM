<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        // Get all companies
        $companies = Company::all();

        if ($companies->isEmpty()) {
            $this->command->info('No companies found. Please run CompanySeeder first.');
            return;
        }

        $contacts = [
            // TechCorp Solutions Contacts
            [
                'company_id' => $companies->where('name', 'TechCorp Solutions')->first()->id,
                'name' => 'John Smith',
                'email' => 'john.smith@techcorp.example.com',
                'phone' => '+1-555-1001',
            ],
            [
                'company_id' => $companies->where('name', 'TechCorp Solutions')->first()->id,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@techcorp.example.com',
                'phone' => '+1-555-1002',
            ],
            [
                'company_id' => $companies->where('name', 'TechCorp Solutions')->first()->id,
                'name' => 'Mike Chen',
                'email' => 'mike.chen@techcorp.example.com',
                'phone' => '+1-555-1003',
            ],

            // Global Marketing Inc Contacts
            [
                'company_id' => $companies->where('name', 'Global Marketing Inc')->first()->id,
                'name' => 'Emily Davis',
                'email' => 'emily.davis@globalmarketing.example.com',
                'phone' => '+1-555-2001',
            ],
            [
                'company_id' => $companies->where('name', 'Global Marketing Inc')->first()->id,
                'name' => 'Robert Wilson',
                'email' => 'robert.wilson@globalmarketing.example.com',
                'phone' => '+1-555-2002',
            ],

            // HealthPlus Providers Contacts
            [
                'company_id' => $companies->where('name', 'HealthPlus Providers')->first()->id,
                'name' => 'Dr. Lisa Martinez',
                'email' => 'lisa.martinez@healthplus.example.com',
                'phone' => '+1-555-3001',
            ],
            [
                'company_id' => $companies->where('name', 'HealthPlus Providers')->first()->id,
                'name' => 'David Brown',
                'email' => 'david.brown@healthplus.example.com',
                'phone' => '+1-555-3002',
            ],

            // EcoFriendly Industries Contacts
            [
                'company_id' => $companies->where('name', 'EcoFriendly Industries')->first()->id,
                'name' => 'Jennifer Green',
                'email' => 'jennifer.green@eco.example.com',
                'phone' => '+1-555-4001',
            ],
            [
                'company_id' => $companies->where('name', 'EcoFriendly Industries')->first()->id,
                'name' => 'Thomas Wright',
                'email' => 'thomas.wright@eco.example.com',
                'phone' => '+1-555-4002',
            ],

            // FinanceSecure LLC Contacts
            [
                'company_id' => $companies->where('name', 'FinanceSecure LLC')->first()->id,
                'name' => 'Michael Thompson',
                'email' => 'michael.thompson@financesecure.example.com',
                'phone' => '+1-555-5001',
            ],
            [
                'company_id' => $companies->where('name', 'FinanceSecure LLC')->first()->id,
                'name' => 'Amanda Lee',
                'email' => 'amanda.lee@financesecure.example.com',
                'phone' => '+1-555-5002',
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }

        // Create additional random contacts
        $this->createRandomContacts($companies, 20);

        $this->command->info('Contacts seeded successfully!');
        $this->command->info('Total contacts: ' . Contact::count());
        
        // Show contacts per company
        $companies->each(function($company) {
            $count = Contact::where('company_id', $company->id)->count();
            $this->command->info(" - {$company->name}: {$count} contacts");
        });
    }

    private function createRandomContacts($companies, $count = 10)
    {
        $firstNames = ['James', 'Mary', 'Robert', 'Patricia', 'John', 'Jennifer', 'Michael', 'Linda', 'David', 'Elizabeth', 'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen', 'Christopher', 'Nancy'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin'];

        for ($i = 0; $i < $count; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $company = $companies->random();

            Contact::create([
                'company_id' => $company->id,
                'name' => $firstName . ' ' . $lastName,
                'email' => strtolower($firstName . '.' . $lastName . '@' . $this->getCompanyDomain($company->name)),
                'phone' => '+1-555-' . rand(6000, 6999),
            ]);
        }
    }

    private function getCompanyDomain($companyName)
    {
        $domains = [
            'TechCorp Solutions' => 'techcorp.example.com',
            'Global Marketing Inc' => 'globalmarketing.example.com',
            'HealthPlus Providers' => 'healthplus.example.com',
            'EcoFriendly Industries' => 'eco.example.com',
            'FinanceSecure LLC' => 'financesecure.example.com',
        ];

        return $domains[$companyName] ?? 'example.com';
    }
}