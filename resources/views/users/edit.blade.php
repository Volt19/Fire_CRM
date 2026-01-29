<x-layout_dashboard>
    @section('page-title', 'Edit User: ' . $user->name)

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit mr-2"></i>Edit User: {{ $user->name }}
        </h1>
        <div class="btn-group">
            <a href="{{ route('users.show', $user->id) }}" class="btn btn-info">
                <i class="fas fa-eye"></i> View Profile
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit User Information</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $user->name) }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $user->email) }}" 
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            @if(auth()->user()->role === 'admin')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role" class="form-label">Role *</label>
                                    <select class="form-control @error('role') is-invalid @enderror" 
                                            id="role" 
                                            name="role" 
                                            required>
                                        <option value="">Select Role</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="sales" {{ old('role', $user->role) == 'sales' ? 'selected' : '' }}>Sales</option>
                                        <option value="viewer" {{ old('role', $user->role) == 'viewer' ? 'selected' : '' }}>Viewer</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Password Change Section -->
                        <div class="card border-left-warning mb-4">
                            <div class="card-header bg-warning text-white py-2">
                                <h6 class="m-0 font-weight-bold">
                                    <i class="fas fa-key mr-2"></i>Change Password (Optional)
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password" class="form-label">New Password</label>
                                            <input type="password" 
                                                   class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" 
                                                   name="password">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                            <input type="password" 
                                                   class="form-control" 
                                                   id="password_confirmation" 
                                                   name="password_confirmation">
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">Leave blank to keep current password</small>
                            </div>
                        </div>

                        @if(auth()->user()->role === 'admin')
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" 
                                       class="custom-control-input" 
                                       id="email_verified" 
                                       name="email_verified" 
                                       {{ old('email_verified', $user->email_verified_at) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="email_verified">
                                    Email verified
                                </label>
                            </div>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Save Changes
                            </button>
                            
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- User Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle mr-2"></i>User Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img class="img-profile rounded-circle shadow-lg mb-3" 
                             src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4e73df&color=ffffff&size=150"
                             alt="{{ $user->name }}" width="100" height="100">
                        <h5 class="font-weight-bold">{{ $user->name }}</h5>
                        <span class="badge badge-{{ 
                            $user->role == 'admin' ? 'danger' : 
                            ($user->role == 'manager' ? 'warning' : 
                            ($user->role == 'sales' ? 'info' : 'secondary')) 
                        }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th>Member Since:</th>
                            <td>{{ $user->created_at->format('M j, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated:</th>
                            <td>{{ $user->updated_at->format('M j, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Email Status:</th>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle"></i> Verified
                                    </span>
                                @else
                                    <span class="badge badge-warning">
                                        <i class="fas fa-exclamation-circle"></i> Not Verified
                                    </span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Role Permissions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-shield-alt mr-2"></i>Role Permissions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-{{ 
                        $user->role == 'admin' ? 'danger' : 
                        ($user->role == 'manager' ? 'warning' : 
                        ($user->role == 'sales' ? 'info' : 'secondary')) 
                    }}">
                        <h6><i class="fas fa-user-tag"></i> {{ ucfirst($user->role) }} Permissions</h6>
                        <ul class="small mb-0">
                            @if($user->role === 'admin')
                                <li>Full system access</li>
                                <li>User management</li>
                                <li>All CRUD operations</li>
                                <li>Impersonation</li>
                            @elseif($user->role === 'manager')
                                <li>Team management</li>
                                <li>Create/edit all records</li>
                                <li>View all data</li>
                                <li>Reporting access</li>
                            @elseif($user->role === 'sales')
                                <li>Create/edit own records</li>
                                <li>View assigned data</li>
                                <li>Limited permissions</li>
                                <li>No user management</li>
                            @else
                                <li>Read-only access</li>
                                <li>View data only</li>
                                <li>No editing permissions</li>
                                <li>No deletion rights</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .card-header.bg-warning {
            background-color: #f6c23e !important;
        }
        
        .custom-control-input:checked ~ .custom-control-label::before {
            border-color: #4e73df;
            background-color: #4e73df;
        }
    </style>
    @endpush
</x-layout_dashboard>