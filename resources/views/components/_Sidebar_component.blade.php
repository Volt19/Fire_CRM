<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-fire"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Fire CRM</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Core CRM
    </div>

    <!-- Nav Item - Companies -->
    <li class="nav-item {{ request()->routeIs('companies.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('companies.index') }}">
            <i class="fas fa-fw fa-building"></i>
            <span>Companies</span>
        </a>
    </li>

    <!-- Nav Item - Contacts -->
    <li class="nav-item {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('contacts.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Contacts</span>
        </a>
    </li>

    <!-- Nav Item - Deals -->
    <li class="nav-item {{ request()->routeIs('deals.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('deals.index') }}">
            <i class="fas fa-fw fa-handshake"></i>
            <span>Deals</span>
        </a>
    </li>

    <!-- Nav Item - Meetings -->
    <li class="nav-item {{ request()->routeIs('meetings.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('meetings.index') }}">
            <i class="fas fa-fw fa-calendar"></i>
            <span>Meetings</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Management
    </div>

    <!-- Nav Item - Profile -->
    <li class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('profile.index') }}">
            <i class="fas fa-fw fa-user-cog"></i>
            <span>Profile</span>
        </a>
    </li>

    <!-- Nav Item - Users (Admin Only) -->
    @if(auth()->check() && auth()->user()->role === 'admin')
    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Users</span>
        </a>
    </li>
    @endif

    <!-- Nav Item - Notes -->
    <li class="nav-item {{ request()->routeIs('notes.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('notes.index') }}">
            <i class="fas fa-fw fa-sticky-note"></i>
            <span>Notes</span>
        </a>
    </li>

    <!-- Nav Item - Reports Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReports" aria-expanded="true" aria-controls="collapseReports">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Reports & Analytics</span>
        </a>
        <div id="collapseReports" class="collapse" aria-labelledby="headingReports" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Sales Reports:</h6>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-chart-line"></i> Sales Pipeline
                </a>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-trophy"></i> Performance
                </a>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-clock"></i> Activity Timeline
                </a>
                <div class="collapse-divider"></div>
                <h6 class="collapse-header">Analytics:</h6>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-chart-pie"></i> Deal Analytics
                </a>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-chart-area"></i> Revenue Charts
                </a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Tools & Settings
    </div>

    <!-- Nav Item - Settings Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSettings" aria-expanded="true" aria-controls="collapseSettings">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Settings</span>
        </a>
        <div id="collapseSettings" class="collapse" aria-labelledby="headingSettings" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">System Settings:</h6>
                <a class="collapse-item" href="{{ route('profile.index') }}">
                    <i class="fas fa-fw fa-user"></i> Profile
                </a>
                <a class="collapse-item" href="{{ route('profile.settings') }}">
                    <i class="fas fa-fw fa-cog"></i> System Settings
                </a>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-bell"></i> Notifications
                </a>
                <div class="collapse-divider"></div>
                <h6 class="collapse-header">Customization:</h6>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-palette"></i> Themes
                </a>
                <a class="collapse-item" href="#">
                    <i class="fas fa-fw fa-columns"></i> Layout Options
                </a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Quick Actions -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseQuick" aria-expanded="true" aria-controls="collapseQuick">
            <i class="fas fa-fw fa-bolt"></i>
            <span>Quick Actions</span>
        </a>
        <div id="collapseQuick" class="collapse" aria-labelledby="headingQuick" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Create New:</h6>
                <a class="collapse-item" href="{{ route('companies.create') }}">
                    <i class="fas fa-fw fa-building"></i> New Company
                </a>
                <a class="collapse-item" href="{{ route('contacts.create') }}">
                    <i class="fas fa-fw fa-user-plus"></i> New Contact
                </a>
                <a class="collapse-item" href="{{ route('deals.create') }}">
                    <i class="fas fa-fw fa-handshake"></i> New Deal
                </a>
                <a class="collapse-item" href="{{ route('meetings.create') }}">
                    <i class="fas fa-fw fa-calendar-plus"></i> New Meeting
                </a>
                <div class="collapse-divider"></div>
                <h6 class="collapse-header">Quick Views:</h6>
                <a class="collapse-item" href="{{ route('deals.index') }}?status=open">
                    <i class="fas fa-fw fa-filter"></i> Open Deals
                </a>
                <a class="collapse-item" href="{{ route('meetings.index') }}?status=scheduled">
                    <i class="fas fa-fw fa-calendar-check"></i> Upcoming Meetings
                </a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Recycle Bin -->
    <li class="nav-item {{ request()->is('trash*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('trash.index') }}">
            <i class="fas fa-fw fa-trash-restore text-warning"></i>
            <span>Recycle Bin</span>
            @php
            $trashCount = \App\Models\Company::onlyTrashed()->count() +
            \App\Models\Contact::onlyTrashed()->count() +
            \App\Models\Deal::onlyTrashed()->count() +
            \App\Models\Meeting::onlyTrashed()->count() +
            \App\Models\Note::onlyTrashed()->count();
            @endphp
            @if($trashCount > 0)
            <span class="badge badge-danger badge-pill ml-2">{{ $trashCount }}</span>
            @endif
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="{{ asset('img/undraw_rocket.svg') }}" alt="Rocket Illustration">
        <p class="text-center mb-2"><strong>Fire CRM</strong> is running smoothly!</p>
        <div class="text-center">
            <span class="badge badge-success">
                <i class="fas fa-check-circle"></i> All Systems Go
            </span>
        </div>
    </div>

</ul>