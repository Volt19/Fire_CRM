<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
        <div class="btn-group">
            <a href="{{ route('profile.settings') }}" class="btn btn-warning">
                <i class="fas fa-cog"></i> Settings
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <!-- Left Column - Profile Information -->
        <div class="col-lg-8">
            <!-- Profile Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <!-- Profile Picture -->
                            <div class="mb-4">
                                <div class="profile-picture-container">
                                    <img class="img-profile rounded-circle shadow-lg" 
                                         src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4e73df&color=ffffff&size=200"
                                         alt="Profile Picture">
                                </div>
                                <small class="text-muted mt-2 d-block">{{ $user->name }}</small>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="stats-card p-3 bg-light rounded">
                                <h5 class="text-primary mb-3">Quick Stats</h5>
                                <div class="row text-center">
                                    <div class="col-6 mb-3">
                                        <div class="h4 text-info mb-1">{{ $stats['dealsCount'] }}</div>
                                        <small class="text-muted">Deals</small>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="h4 text-success mb-1">{{ $stats['meetingsCount'] }}</div>
                                        <small class="text-muted">Meetings</small>
                                    </div>
                                    <div class="col-6">
                                        <div class="h4 text-warning mb-1">{{ $stats['companiesCount'] }}</div>
                                        <small class="text-muted">Companies</small>
                                    </div>
                                    <div class="col-6">
                                        <div class="h4 text-danger mb-1">{{ $stats['contactsCount'] }}</div>
                                        <small class="text-muted">Contacts</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <!-- Personal Information -->
                            <div class="mb-4">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user-circle mr-2"></i>Personal Information
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="35%">Full Name:</th>
                                        <td class="font-weight-bold text-dark">{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email Address:</th>
                                        <td>
                                            <i class="fas fa-envelope text-primary mr-2"></i>
                                            {{ $user->email }}
                                            @if($user->email_verified_at)
                                                <span class="badge badge-success ml-2">
                                                    <i class="fas fa-check-circle"></i> Verified
                                                </span>
                                            @else
                                                <span class="badge badge-warning ml-2">
                                                    <i class="fas fa-exclamation-circle"></i> Not Verified
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Role:</th>
                                        <td>
                                            <span class="badge badge-{{ 
                                                $user->role == 'admin' ? 'danger' : 
                                                ($user->role == 'manager' ? 'warning' : 
                                                ($user->role == 'sales' ? 'info' : 'secondary')) 
                                            }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Member Since:</th>
                                        <td>
                                            <i class="fas fa-calendar-plus text-primary mr-2"></i>
                                            {{ $user->created_at->format('F j, Y') }}
                                            <small class="text-muted ml-2">
                                                ({{ $user->created_at->diffForHumans() }})
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Last Updated:</th>
                                        <td>
                                            <i class="fas fa-edit text-primary mr-2"></i>
                                            {{ $user->updated_at->format('F j, Y') }}
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Account Status -->
                            <div class="mb-4">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-shield-alt mr-2"></i>Account Status
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="alert alert-success">
                                            <h6><i class="fas fa-check-circle"></i> Active</h6>
                                            <p class="small mb-0">Your account is currently active and accessible.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-clock"></i> Last Login</h6>
                                            <p class="small mb-0">Recently</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history mr-2"></i>Recent Activity
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="activityTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="deals-tab" data-toggle="tab" href="#deals" role="tab">
                                <i class="fas fa-handshake"></i> Deals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="meetings-tab" data-toggle="tab" href="#meetings" role="tab">
                                <i class="fas fa-calendar"></i> Meetings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab">
                                <i class="fas fa-sticky-note"></i> Notes
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="activityTabContent">
                        <!-- Deals Tab -->
                        <div class="tab-pane fade show active" id="deals" role="tabpanel">
                            @if($recentDeals->count() > 0)
                                <div class="list-group">
                                    @foreach($recentDeals as $deal)
                                    <div class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">
                                                <i class="fas fa-handshake text-primary mr-2"></i>
                                                {{ $deal->title }}
                                            </h6>
                                            <small>{{ $deal->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1">
                                            <span class="badge badge-{{ 
                                                $deal->status == 'won' ? 'success' : 
                                                ($deal->status == 'lost' ? 'danger' : 'primary') 
                                            }}">
                                                {{ ucfirst($deal->status) }}
                                            </span>
                                            <span class="text-muted ml-2">
                                                ${{ number_format($deal->value, 2) }}
                                            </span>
                                        </p>
                                        <small>
                                            <i class="fas fa-building text-muted mr-1"></i>
                                            {{ $deal->company->name ?? 'No Company' }}
                                        </small>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Recent Deals</h5>
                                    <p class="text-muted">You haven't created any deals yet.</p>
                                    <a href="{{ route('deals.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Create Your First Deal
                                    </a>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Meetings Tab -->
                        <div class="tab-pane fade" id="meetings" role="tabpanel">
                            @if($recentMeetings->count() > 0)
                                <div class="list-group">
                                    @foreach($recentMeetings as $meeting)
                                    <div class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">
                                                <i class="fas fa-calendar text-warning mr-2"></i>
                                                Meeting
                                            </h6>
                                            <small>{{ $meeting->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1">
                                            <span class="badge badge-{{ 
                                                $meeting->status == 'scheduled' ? 'warning' : 
                                                ($meeting->status == 'done' ? 'success' : 'danger') 
                                            }}">
                                                {{ ucfirst($meeting->status) }}
                                            </span>
                                            <span class="text-muted ml-2">
                                                {{ $meeting->scheduled_on->format('M j, Y g:i A') }}
                                            </span>
                                        </p>
                                        <small>
                                            <i class="fas fa-building text-muted mr-1"></i>
                                            {{ $meeting->company->name ?? 'No Company' }}
                                            @if($meeting->contact)
                                            <span class="ml-2">
                                                <i class="fas fa-user text-muted mr-1"></i>
                                                {{ $meeting->contact->name }}
                                            </span>
                                            @endif
                                        </small>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Recent Meetings</h5>
                                    <p class="text-muted">You haven't scheduled any meetings yet.</p>
                                    <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Schedule First Meeting
                                    </a>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel">
                            @if($recentNotes && $recentNotes->count() > 0)
                                <div class="list-group">
                                    @foreach($recentNotes as $note)
                                    <div class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">
                                                <i class="fas fa-sticky-note text-success mr-2"></i>
                                                Note
                                            </h6>
                                            <small>{{ $note->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1">{{ Str::limit($note->content, 100) }}</p>
                                        @if($note->company)
                                        <small>
                                            <i class="fas fa-building text-muted mr-1"></i>
                                            {{ $note->company->name }}
                                        </small>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-sticky-note fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Recent Notes</h5>
                                    <p class="text-muted">You haven't created any notes yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Actions & Info -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.settings') }}" class="btn btn-warning">
                            <i class="fas fa-cog mr-2"></i> Edit Profile
                        </a>
                        <a href="{{ route('deals.create') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle mr-2"></i> Create New Deal
                        </a>
                        <a href="{{ route('meetings.create') }}" class="btn btn-primary">
                            <i class="fas fa-calendar-plus mr-2"></i> Schedule Meeting
                        </a>
                        <a href="{{ route('companies.create') }}" class="btn btn-info">
                            <i class="fas fa-building mr-2"></i> Add Company
                        </a>
                        <a href="{{ route('contacts.create') }}" class="btn btn-secondary">
                            <i class="fas fa-user-plus mr-2"></i> Add Contact
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle mr-2"></i>System Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-light">
                        <h6><i class="fas fa-fire text-warning"></i> Fire CRM</h6>
                        <p class="small mb-2">Version: 1.0.0</p>
                        <p class="small mb-0">Status: <span class="badge badge-success">Operational</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .profile-picture-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto;
        }
        
        .profile-picture-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .stats-card {
            transition: transform 0.2s;
        }
        
        .stats-card:hover {
            transform: translateY(-2px);
        }
        
        .nav-tabs .nav-link.active {
            background-color: #f8f9fc;
            border-bottom-color: #f8f9fc;
        }
        
        .list-group-item {
            border-left: none;
            border-right: none;
        }
        
        .list-group-item:first-child {
            border-top: none;
        }
    </style>
    @endpush
</x-layout_dashboard>