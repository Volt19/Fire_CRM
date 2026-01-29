<x-layout_dashboard>
    @section('page-title', 'User Profile: ' . $user->name)

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user mr-2"></i>User Profile
        </h1>
        <div class="btn-group">
            @if(auth()->user()->role === 'admin' || auth()->id() === $user->id)
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            @endif
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Users
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - User Information -->
        <div class="col-lg-8">
            <!-- User Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <!-- Profile Picture -->
                            <div class="mb-4">
                                <img class="img-profile rounded-circle shadow-lg" 
                                     src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4e73df&color=ffffff&size=200"
                                     alt="Profile Picture" width="150" height="150">
                                <h5 class="mt-3">{{ $user->name }}</h5>
                                <span class="badge badge-{{ 
                                    $user->role == 'admin' ? 'danger' : 
                                    ($user->role == 'manager' ? 'warning' : 
                                    ($user->role == 'sales' ? 'info' : 'secondary')) 
                                }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <!-- Personal Information -->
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
                                @if($user->phone)
                                <tr>
                                    <th>Phone:</th>
                                    <td>
                                        <i class="fas fa-phone text-primary mr-2"></i>
                                        {{ $user->phone }}
                                    </td>
                                </tr>
                                @endif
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
                    </div>
                </div>
            </div>

            <!-- User Statistics -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar mr-2"></i>User Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-4">
                            <div class="card border-left-primary h-100 py-2">
                                <div class="card-body">
                                    <div class="h2 text-primary mb-1">{{ $userStats['deals_count'] ?? 0 }}</div>
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Deals
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="card border-left-success h-100 py-2">
                                <div class="card-body">
                                    <div class="h2 text-success mb-1">{{ $userStats['meetings_count'] ?? 0 }}</div>
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Meetings
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="card border-left-warning h-100 py-2">
                                <div class="card-body">
                                    <div class="h2 text-warning mb-1">{{ $userStats['notes_count'] ?? 0 }}</div>
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Notes
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="card border-left-info h-100 py-2">
                                <div class="card-body">
                                    <div class="h2 text-info mb-1">{{ $userStats['last_login'] }}</div>
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Last Login
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Quick Actions -->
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
                        @if(auth()->user()->role === 'admin' && auth()->id() !== $user->id)
                            <a href="{{ route('users.impersonate', $user->id) }}" 
                               class="btn btn-warning"
                               onclick="return confirm('Impersonate {{ $user->name }}?')">
                                <i class="fas fa-user-secret mr-2"></i> Impersonate User
                            </a>
                            
                            @if(!$user->email_verified_at)
                                <form action="{{ route('users.update', $user->id) }}" method="POST" class="d-grid">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="email_verified" value="1">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check-circle mr-2"></i> Verify Email
                                    </button>
                                </form>
                            @endif
                            
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-grid">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete {{ $user->name }}?')">
                                    <i class="fas fa-trash mr-2"></i> Delete User
                                </button>
                            </form>
                        @endif
                        
                        <a href="mailto:{{ $user->email }}" class="btn btn-info">
                            <i class="fas fa-envelope mr-2"></i> Send Email
                        </a>
                        
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt mr-2"></i> Go to Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Account Status -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-shield-alt mr-2"></i>Account Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert {{ $user->email_verified_at ? 'alert-success' : 'alert-warning' }}">
                        <h6>
                            <i class="fas {{ $user->email_verified_at ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                            {{ $user->email_verified_at ? 'Active Account' : 'Pending Verification' }}
                        </h6>
                        <p class="small mb-0">
                            @if($user->email_verified_at)
                                This account is fully active and verified.
                            @else
                                This account email is not verified yet.
                            @endif
                        </p>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-user-tag"></i> Permissions</h6>
                        <ul class="small mb-0">
                            @if($user->role === 'admin')
                                <li>Full system access</li>
                                <li>User management</li>
                                <li>All CRUD operations</li>
                            @elseif($user->role === 'manager')
                                <li>Team management</li>
                                <li>Create/edit all records</li>
                                <li>View all data</li>
                            @elseif($user->role === 'sales')
                                <li>Create/edit own records</li>
                                <li>View assigned data</li>
                                <li>Limited permissions</li>
                            @else
                                <li>Read-only access</li>
                                <li>View data only</li>
                                <li>No editing permissions</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout_dashboard>