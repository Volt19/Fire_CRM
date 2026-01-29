<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Search -->
    <form action="{{ route('global.search') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" 
                   class="form-control bg-light border-0 small" 
                   name="q"
                   placeholder="Search companies, contacts, deals..." 
                   aria-label="Search" 
                   aria-describedby="basic-addon2"
                   value="{{ request('q') }}">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-sm-none">
            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                aria-labelledby="searchDropdown">
                <form action="{{ route('global.search') }}" method="GET" class="form-inline mr-auto w-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small"
                            name="q" 
                            placeholder="Search..." 
                            aria-label="Search"
                            aria-describedby="basic-addon2"
                            value="{{ request('q') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        @if(auth()->check())
        <!-- Nav Item - Quick Create -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="quickCreateDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-plus-circle fa-fw"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                aria-labelledby="quickCreateDropdown">
                <h6 class="dropdown-header">
                    Create New
                </h6>
                <a class="dropdown-item" href="{{ route('companies.create') }}">
                    <i class="fas fa-building text-primary mr-2"></i>
                    Company
                </a>
                <a class="dropdown-item" href="{{ route('contacts.create') }}">
                    <i class="fas fa-user text-success mr-2"></i>
                    Contact
                </a>
                <a class="dropdown-item" href="{{ route('deals.create') }}">
                    <i class="fas fa-handshake text-warning mr-2"></i>
                    Deal
                </a>
                <a class="dropdown-item" href="{{ route('meetings.create') }}">
                    <i class="fas fa-calendar text-info mr-2"></i>
                    Meeting
                </a>
                <a class="dropdown-item" href="{{ route('notes.create') }}">
                    <i class="fas fa-sticky-note text-secondary mr-2"></i>
                    Note
                </a>
            </div>
        </li>

        <!-- Nav Item - Today's Schedule -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link" href="{{ route('meetings.index') }}" title="Today's Meetings">
                <i class="fas fa-calendar-day fa-fw"></i>
                @php
                    $todaysMeetings = 0;
                    if(auth()->check() && auth()->user()) {
                        $todaysMeetings = auth()->user()->meetings()->whereDate('scheduled_on', today())->count();
                    }
                @endphp
                @if($todaysMeetings > 0)
                <span class="badge badge-danger badge-counter">{{ $todaysMeetings }}</span>
                @endif
            </a>
        </li>

        <!-- Nav Item - Alerts -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                @php
                    $alertsCount = 0;
                    if(auth()->check() && auth()->user()) {
                        // Count upcoming meetings in next 24 hours
                        $upcomingMeetings = auth()->user()->meetings()
                            ->where('status', 'scheduled')
                            ->whereBetween('scheduled_on', [now(), now()->addDay()])
                            ->count();
                        $alertsCount += $upcomingMeetings;
                    }
                @endphp
                @if($alertsCount > 0)
                <span class="badge badge-danger badge-counter">{{ $alertsCount }}</span>
                @endif
            </a>
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">
                    CRM Alerts
                </h6>
                
                @if(isset($upcomingMeetings) && $upcomingMeetings > 0)
                <a class="dropdown-item d-flex align-items-center" href="{{ route('meetings.index', ['status' => 'scheduled']) }}">
                    <div class="mr-3">
                        <div class="icon-circle bg-warning">
                            <i class="fas fa-calendar text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">Today</div>
                        <span class="font-weight-bold">You have {{ $upcomingMeetings }} meeting(s) today</span>
                    </div>
                </a>
                @endif
                
                <!-- Sample alert - can be replaced with real data -->
                <a class="dropdown-item d-flex align-items-center" href="{{ route('deals.index', ['status' => 'open']) }}">
                    <div class="mr-3">
                        <div class="icon-circle bg-primary">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">This Week</div>
                        <span class="font-weight-bold">5 open deals need follow-up</span>
                    </div>
                </a>
                
                @if($alertsCount == 0)
                <div class="dropdown-item text-center">
                    <span class="text-muted">No new alerts</span>
                </div>
                @endif
                
                <a class="dropdown-item text-center small text-gray-500" href="{{ route('notifications.index') }}">View All Alerts</a>
            </div>
        </li>

        <!-- Nav Item - Messages -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-envelope fa-fw"></i>
                <span class="badge badge-danger badge-counter">0</span>
            </a>
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="messagesDropdown">
                <h6 class="dropdown-header">
                    Recent Activities
                </h6>
                
                <!-- Recent activity items can be dynamically loaded -->
                <a class="dropdown-item d-flex align-items-center" href="#">
                    <div class="dropdown-list-image mr-3">
                        <div class="icon-circle bg-success">
                            <i class="fas fa-user-plus text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="text-truncate">New contact added to Acme Corp</div>
                        <div class="small text-gray-500">2 minutes ago</div>
                    </div>
                </a>
                
                <a class="dropdown-item d-flex align-items-center" href="#">
                    <div class="dropdown-list-image mr-3">
                        <div class="icon-circle bg-info">
                            <i class="fas fa-handshake text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="text-truncate">Deal "Enterprise Solution" moved to Proposal</div>
                        <div class="small text-gray-500">1 hour ago</div>
                    </div>
                </a>
                
                <div class="dropdown-item text-center">
                    <span class="text-muted">No recent messages</span>
                </div>
                
                <a class="dropdown-item text-center small text-gray-500" href="{{ route('activities.index') }}">View All Activities</a>
            </div>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name ?? 'User' }}</span>
                <img class="img-profile rounded-circle" 
                     src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=4e73df&color=ffffff&size=150"
                     alt="{{ Auth::user()->name ?? 'User' }}">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('profile.index') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>
                <a class="dropdown-item" href="{{ route('profile.settings') }}">
                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                    Settings
                </a>
                <a class="dropdown-item" href="{{ route('activities.index') }}">
                    <i class="fas fa-history fa-sm fa-fw mr-2 text-gray-400"></i>
                    Activity Log
                </a>
                <div class="dropdown-divider"></div>
                
                <!-- User Role Badge -->
                <div class="dropdown-item">
                    @if(auth()->check() && auth()->user())
                    <span class="badge badge-{{ 
                        Auth::user()->role == 'admin' ? 'danger' : 
                        (Auth::user()->role == 'manager' ? 'warning' : 
                        (Auth::user()->role == 'sales' ? 'info' : 'secondary')) 
                    }}">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                    <small class="text-muted ml-2">Role</small>
                    @endif
                </div>
                
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>
        @else
        <!-- Login button when not authenticated -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">
                <i class="fas fa-sign-in-alt fa-fw"></i>
                Login
            </a>
        </li>
        @endif
    </ul>
</nav>

<!-- Logout Modal-->
@if(auth()->check())
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>
@endif