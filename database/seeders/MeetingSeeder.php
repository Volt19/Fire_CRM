<?php

namespace Database\Seeders;

use App\Models\Meeting;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MeetingSeeder extends Seeder
{
    public function run(): void
    {
        // Get companies, contacts, and users
        $companies = Company::all();
        $contacts = Contact::all();
        $users = User::whereIn('role', ['sales', 'manager', 'admin'])->get();

        if ($companies->isEmpty() || $users->isEmpty()) {
            $this->command->info('No companies or users found. Please run CompanySeeder and UserSeeder first.');
            return;
        }

        $meetings = [
            // Upcoming meetings (scheduled)
            [
                'company_id' => $companies->where('name', 'TechCorp Solutions')->first()->id,
                'contact_id' => $contacts->where('name', 'John Smith')->first()->id,
                'created_by' => $users->where('email', 'sales@crm.test')->first()->id,
                'scheduled_on' => Carbon::now()->addDays(2)->setHour(10)->setMinute(0),
                'reminder_at' => Carbon::now()->addDays(1)->setHour(9)->setMinute(0),
                'notes' => 'Discuss new software requirements and implementation timeline.',
                'status' => 'scheduled',
            ],
            [
                'company_id' => $companies->where('name', 'Global Marketing Inc')->first()->id,
                'contact_id' => $contacts->where('name', 'Emily Davis')->first()->id,
                'created_by' => $users->where('email', 'manager@crm.test')->first()->id,
                'scheduled_on' => Carbon::now()->addDays(3)->setHour(14)->setMinute(30),
                'reminder_at' => Carbon::now()->addDays(2)->setHour(14)->setMinute(0),
                'notes' => 'Review Q2 marketing campaign results and plan Q3 strategy.',
                'status' => 'scheduled',
            ],
            [
                'company_id' => $companies->where('name', 'HealthPlus Providers')->first()->id,
                'contact_id' => $contacts->where('name', 'Dr. Lisa Martinez')->first()->id,
                'created_by' => $users->where('email', 'admin@crm.test')->first()->id,
                'scheduled_on' => Carbon::now()->addDays(5)->setHour(11)->setMinute(0),
                'reminder_at' => Carbon::now()->addDays(4)->setHour(10)->setMinute(0),
                'notes' => 'Discuss EHR system integration and training schedule.',
                'status' => 'scheduled',
            ],

            // Recent completed meetings (done)
            [
                'company_id' => $companies->where('name', 'EcoFriendly Industries')->first()->id,
                'contact_id' => $contacts->where('name', 'Jennifer Green')->first()->id,
                'created_by' => $users->where('email', 'sales@crm.test')->first()->id,
                'scheduled_on' => Carbon::now()->subDays(2)->setHour(9)->setMinute(30),
                'reminder_at' => Carbon::now()->subDays(3)->setHour(9)->setMinute(0),
                'notes' => 'Successfully discussed sustainability reporting platform. Client very interested.',
                'status' => 'done',
            ],
            [
                'company_id' => $companies->where('name', 'FinanceSecure LLC')->first()->id,
                'contact_id' => $contacts->where('name', 'Michael Thompson')->first()->id,
                'created_by' => $users->where('email', 'manager@crm.test')->first()->id,
                'scheduled_on' => Carbon::now()->subDays(5)->setHour(15)->setMinute(0),
                'reminder_at' => Carbon::now()->subDays(6)->setHour(14)->setMinute(0),
                'notes' => 'Completed security audit discussion. Follow-up meeting scheduled.',
                'status' => 'done',
            ],

            // Cancelled meetings
            [
                'company_id' => $companies->where('name', 'TechCorp Solutions')->first()->id,
                'contact_id' => $contacts->where('name', 'Sarah Johnson')->first()->id,
                'created_by' => $users->where('email', 'sales@crm.test')->first()->id,
                'scheduled_on' => Carbon::now()->subDays(1)->setHour(13)->setMinute(0),
                'reminder_at' => Carbon::now()->subDays(2)->setHour(12)->setMinute(0),
                'notes' => 'Meeting cancelled due to client emergency. Will reschedule next week.',
                'status' => 'cancelled',
            ],
        ];

        foreach ($meetings as $meeting) {
            Meeting::create($meeting);
        }

        // Create additional random meetings
        $this->createRandomMeetings($companies, $contacts, $users, 15);

        $this->command->info('Meetings seeded successfully!');
        $this->command->info('Total meetings: ' . Meeting::count());
        $this->command->info('Scheduled meetings: ' . Meeting::where('status', 'scheduled')->count());
        $this->command->info('Completed meetings: ' . Meeting::where('status', 'done')->count());
        $this->command->info('Cancelled meetings: ' . Meeting::where('status', 'cancelled')->count());
    }

    private function createRandomMeetings($companies, $contacts, $users, $count = 10)
    {
        $statuses = ['scheduled', 'done', 'cancelled'];
        $meetingTypes = [
            'Product demonstration',
            'Contract negotiation',
            'Requirements gathering',
            'Project kickoff',
            'Progress review',
            'Strategy planning',
            'Training session',
            'Q&A session',
            'Proposal presentation',
            'Follow-up meeting'
        ];

        for ($i = 0; $i < $count; $i++) {
            $company = $companies->random();
            $companyContacts = $contacts->where('company_id', $company->id);
            $contact = $companyContacts->isNotEmpty() ? $companyContacts->random() : null;
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            
            // Generate appropriate date based on status
            if ($status === 'scheduled') {
                $scheduledOn = Carbon::now()->addDays(rand(1, 30))->setHour(rand(9, 17))->setMinute([0, 30][rand(0, 1)]);
                $reminderAt = $scheduledOn->copy()->subDays(rand(1, 2))->setHour(9)->setMinute(0);
            } else {
                $scheduledOn = Carbon::now()->subDays(rand(1, 60))->setHour(rand(9, 17))->setMinute([0, 30][rand(0, 1)]);
                $reminderAt = $scheduledOn->copy()->subDays(rand(1, 2))->setHour(9)->setMinute(0);
            }

            Meeting::create([
                'company_id' => $company->id,
                'contact_id' => $contact ? $contact->id : null,
                'created_by' => $user->id,
                'scheduled_on' => $scheduledOn,
                'reminder_at' => rand(0, 1) ? $reminderAt : null, // 50% chance of reminder
                'notes' => $meetingTypes[array_rand($meetingTypes)] . ' for ' . $company->name . '. ' . $this->generateRandomNotes(),
                'status' => $status,
            ]);
        }
    }

    private function generateRandomNotes()
    {
        $notes = [
            'Client showed strong interest in our solutions.',
            'Need to follow up with pricing details.',
            'Discussion focused on integration capabilities.',
            'Team collaboration went very well.',
            'Technical requirements were clearly defined.',
            'Next steps agreed upon by both parties.',
            'Budget constraints discussed.',
            'Timeline expectations were set.',
            'Key decision makers were present.',
            'Action items were assigned to both teams.'
        ];

        return $notes[array_rand($notes)];
    }
}