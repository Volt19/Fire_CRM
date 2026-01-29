
<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Meeting;
use App\Models\Note;
use App\Policies\CompanyPolicy;
use App\Policies\ContactPolicy;
use App\Policies\DealPolicy;
use App\Policies\MeetingPolicy;
use App\Policies\NotePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Company::class => CompanyPolicy::class,
        Contact::class => ContactPolicy::class,
        Deal::class => DealPolicy::class,
        Meeting::class => MeetingPolicy::class,
        Note::class => NotePolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}