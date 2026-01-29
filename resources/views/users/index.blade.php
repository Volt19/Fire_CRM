<x-layout_dashboard>
    @section('page-title', 'User Management')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users mr-2"></i>User Management
        </h1>
        <div class="btn-group">
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add New User
            </a>
            @if(session()->has('original_user_id'))
                <a href="{{ route('users.stop-impersonate') }}" class="btn btn-warning">
                    <i class="fas fa-user-secret"></i> Stop Impersonating
                </a>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Active Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Admins</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['admins'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-crown fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Sales Team</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['sales'] + $stats['managers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-handshake fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Users List</h6>
            <div class="d-flex">
                <div class="input-group input-group-sm mr-2" style="width: 300px;">
                    <input type="text" class="form-control" placeholder="Search users..." id="userSearch">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" id="searchButton">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Bulk Actions Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                            id="bulkActionsDropdown" data-toggle="dropdown">
                        <i class="fas fa-tasks"></i> Bulk Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <h6 class="dropdown-header">Select Action</h6>
                        <button type="button" class="dropdown-item" onclick="setBulkAction('activate')">
                            <i class="fas fa-check-circle text-success mr-2"></i> Activate Selected
                        </button>
                        <button type="button" class="dropdown-item" onclick="setBulkAction('deactivate')">
                            <i class="fas fa-times-circle text-warning mr-2"></i> Deactivate Selected
                        </button>
                        <div class="dropdown-divider"></div>
                        <button type="button" class="dropdown-item text-danger" onclick="setBulkAction('delete')">
                            <i class="fas fa-trash mr-2"></i> Delete Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <!-- Bulk Action Form (Hidden) -->
            <form action="{{ route('users.bulk-actions') }}" method="POST" id="bulkActionForm" class="d-none">
                @csrf
                <input type="hidden" name="action" id="bulkAction">
                <input type="hidden" name="users" id="selectedUsers">
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="usersTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Email Status</th>
                            <th>Last Activity</th>
                            <th>Created</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="img-profile rounded-circle mr-3" 
                                         src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4e73df&color=ffffff"
                                         width="40" height="40" alt="{{ $user->name }}">
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <div class="small text-muted">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ 
                                    $user->role == 'admin' ? 'danger' : 
                                    ($user->role == 'manager' ? 'warning' : 
                                    ($user->role == 'sales' ? 'info' : 'secondary')) 
                                }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                                @if($user->id === auth()->id())
                                    <span class="badge badge-primary ml-1">You</span>
                                @endif
                            </td>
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
                            <td>
                                <small class="text-muted">
                                    {{ $user->updated_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $user->created_at->format('M j, Y') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('users.show', $user->id) }}" 
                                       class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('users.edit', $user->id) }}" 
                                       class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    @if($user->id !== auth()->id() && auth()->user()->role === 'admin')
                                        <button type="button" 
                                                class="btn btn-secondary impersonate-btn" 
                                                title="Impersonate"
                                                data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}">
                                            <i class="fas fa-user-secret"></i>
                                        </button>
                                        
                                        <form action="{{ route('users.destroy', $user->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger" 
                                                    title="Delete"
                                                    onclick="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Users Found</h5>
                                <p class="text-muted">Start by adding your first user.</p>
                                <a href="{{ route('users.create') }}" class="btn btn-primary">
                                    <i class="fas fa-user-plus"></i> Add First User
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($users->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                </div>
                {{ $users->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>
    </div>

    @push('styles')
    <style>
        .impersonate-btn:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        
        .user-checkbox:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .table td, .table th {
            vertical-align: middle;
        }
        
        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
        }
        
        #selectAll {
            margin-top: 0;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select All checkbox
            const selectAll = document.getElementById('selectAll');
            const userCheckboxes = document.querySelectorAll('.user-checkbox:not(:disabled)');
            
            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    userCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });
            }
            
            // Individual checkbox handling
            userCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (!this.checked && selectAll) {
                        selectAll.checked = false;
                    }
                    
                    // Check if all are selected
                    const allChecked = Array.from(userCheckboxes).every(cb => cb.checked);
                    if (selectAll) {
                        selectAll.checked = allChecked;
                    }
                });
            });
            
            // Bulk actions
            window.setBulkAction = function(action) {
                const selectedUsers = Array.from(document.querySelectorAll('.user-checkbox:checked'))
                    .map(cb => cb.value);
                
                if (selectedUsers.length === 0) {
                    alert('Please select at least one user.');
                    return;
                }
                
                let confirmationMessage = '';
                switch(action) {
                    case 'activate':
                        confirmationMessage = `Activate ${selectedUsers.length} selected user(s)?`;
                        break;
                    case 'deactivate':
                        confirmationMessage = `Deactivate ${selectedUsers.length} selected user(s)?`;
                        break;
                    case 'delete':
                        confirmationMessage = `Delete ${selectedUsers.length} selected user(s)? This action cannot be undone.`;
                        break;
                }
                
                if (!confirm(confirmationMessage)) {
                    return;
                }
                
                document.getElementById('bulkAction').value = action;
                document.getElementById('selectedUsers').value = JSON.stringify(selectedUsers);
                document.getElementById('bulkActionForm').submit();
            };
            
            // Impersonate button
            document.querySelectorAll('.impersonate-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    
                    if (confirm(`Impersonate ${userName}? You will be logged in as this user.`)) {
                        window.location.href = `/users/${userId}/impersonate`;
                    }
                });
            });
            
            // Search functionality
            const searchInput = document.getElementById('userSearch');
            const searchButton = document.getElementById('searchButton');
            
            if (searchInput && searchButton) {
                const performSearch = () => {
                    const searchTerm = searchInput.value.toLowerCase();
                    const rows = document.querySelectorAll('#usersTable tbody tr');
                    let visibleCount = 0;
                    
                    rows.forEach(row => {
                        if (row.querySelector('td.text-center')) {
                            // This is the "no users" row
                            return;
                        }
                        
                        const text = row.textContent.toLowerCase();
                        const isVisible = text.includes(searchTerm);
                        row.style.display = isVisible ? '' : 'none';
                        
                        if (isVisible) {
                            visibleCount++;
                        }
                    });
                    
                    // Show/hide empty state
                    const emptyRow = document.querySelector('#usersTable tbody tr td.text-center');
                    if (emptyRow) {
                        emptyRow.closest('tr').style.display = visibleCount === 0 ? '' : 'none';
                    }
                };
                
                searchInput.addEventListener('input', performSearch);
                searchButton.addEventListener('click', performSearch);
                
                // Clear search on escape
                searchInput.addEventListener('keyup', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        performSearch();
                    }
                });
            }
        });
    </script>
    @endpush
</x-layout_dashboard>