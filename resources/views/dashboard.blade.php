<x-layout_dashboard>
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div class="btn-group">
            <button class="btn btn-sm btn-primary shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Print Report
            </button>
            <button class="btn btn-sm btn-success shadow-sm" id="refreshDashboard">
                <i class="fas fa-sync-alt fa-sm text-white-50"></i> Refresh
            </button>
            <a href="{{ route('deals.create') }}" class="btn btn-sm btn-warning shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Quick Add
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

    <!-- Welcome Card -->
    <div class="card border-left-primary shadow mb-4">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Welcome back, {{ Auth::user()->name }}!</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <i class="fas fa-fire text-warning mr-2"></i>Fire CRM Dashboard
                    </div>
                    <p class="mt-2 mb-0 text-muted">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Today is {{ now()->format('l, F j, Y') }}
                        • Last login: Recently
                    </p>
                </div>
                <div class="col-auto">
                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Total Companies Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Companies</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['companiesCount'] ?? 0 }}</div>
                            <div class="mt-2 mb-0">
                                <span class="text-success mr-2">
                                    <i class="fas fa-arrow-up"></i> 12.5%
                                </span>
                                <span class="text-nowrap">Since last month</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('companies.index') }}" class="small text-primary">
                        View Details <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Deals Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Deals</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['dealsCount'] ?? 0 }}</div>
                            <div class="mt-2 mb-0">
                                <span class="text-success mr-2">
                                    <i class="fas fa-arrow-up"></i> 8.2%
                                </span>
                                <span class="text-nowrap">Pipeline value</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-handshake fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('deals.index') }}" class="small text-success">
                        View Pipeline <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Open Deals Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Open Deals</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $stats['openDeals'] ?? 0 }}</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        @php
                                            $openDealsProgress = $stats['dealsCount'] > 0 ? ($stats['openDeals'] / $stats['dealsCount']) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-info" role="progressbar" 
                                             style="width: {{ $openDealsProgress }}%" 
                                             aria-valuenow="{{ $openDealsProgress }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('deals.index', ['status' => 'open']) }}" class="small text-info">
                        View Open Deals <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Upcoming Meetings Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Upcoming Meetings</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['meetingsCount'] ?? 0 }}</div>
                            <div class="mt-2 mb-0 text-muted">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ $todayMeetings ?? 0 }} today
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('meetings.index') }}" class="small text-warning">
                        View Calendar <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Sales Pipeline Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Sales Pipeline Overview</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <div class="dropdown-header">View Options:</div>
                            <a class="dropdown-item" href="#" onclick="updateChart('month')">This Month</a>
                            <a class="dropdown-item" href="#" onclick="updateChart('quarter')">This Quarter</a>
                            <a class="dropdown-item" href="#" onclick="updateChart('year')">This Year</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('deals.index') }}">View All Deals</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="pipelineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deal Status Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Status Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="dealStatusChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-primary"></i> Leads
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-info"></i> Qualified
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-warning"></i> Proposal
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Won
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-danger"></i> Lost
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Recent Activity -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
                    <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="activity-feed">
                        @if($recentActivity && $recentActivity->count() > 0)
                            @foreach($recentActivity as $activity)
                            <div class="feed-item">
                                <div class="feed-icon {{ $activity->type }}">
                                    @if($activity->type == 'deal')
                                        <i class="fas fa-handshake"></i>
                                    @elseif($activity->type == 'meeting')
                                        <i class="fas fa-calendar"></i>
                                    @elseif($activity->type == 'note')
                                        <i class="fas fa-sticky-note"></i>
                                    @else
                                        <i class="fas fa-bell"></i>
                                    @endif
                                </div>
                                <div class="feed-content">
                                    <h6 class="mb-1">{{ $activity->title }}</h6>
                                    <p class="mb-1 small text-muted">{{ $activity->description }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-clock mr-1"></i>
                                        {{ $activity->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Recent Activity</h5>
                                <p class="text-muted">Start creating deals and scheduling meetings!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100">
                        <div class="card-body">
                            <div class="text-center">
                                <i class="fas fa-trophy fa-2x text-success mb-3"></i>
                                <div class="h5 font-weight-bold text-gray-800">${{ number_format($totalValue ?? 0, 2) }}</div>
                                <div class="text-xs font-weight-bold text-success text-uppercase">
                                    Total Deal Value
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100">
                        <div class="card-body">
                            <div class="text-center">
                                <i class="fas fa-users fa-2x text-info mb-3"></i>
                                <div class="h5 font-weight-bold text-gray-800">{{ $stats['contactsCount'] ?? 0 }}</div>
                                <div class="text-xs font-weight-bold text-info text-uppercase">
                                    Total Contacts
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Meetings & Quick Actions -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Upcoming Meetings</h6>
                    <a href="{{ route('meetings.create') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus"></i> Add
                    </a>
                </div>
                <div class="card-body">
                    @if($upcomingMeetings && $upcomingMeetings->count() > 0)
                        <div class="list-group">
                            @foreach($upcomingMeetings as $meeting)
                            <a href="{{ route('meetings.show', $meeting->id) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-calendar-day text-warning mr-2"></i>
                                            {{ $meeting->company->name ?? 'No Company' }}
                                        </h6>
                                        <p class="mb-1 small">
                                            @if($meeting->contact)
                                                <i class="fas fa-user mr-1"></i>{{ $meeting->contact->name }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-primary font-weight-bold">
                                            {{ $meeting->scheduled_on->format('g:i A') }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $meeting->scheduled_on->format('M j') }}
                                        </small>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : 'secondary' }}">
                                        {{ ucfirst($meeting->status) }}
                                    </span>
                                    @if($meeting->scheduled_on->isToday())
                                        <span class="badge badge-danger ml-1">Today</span>
                                    @elseif($meeting->scheduled_on->isTomorrow())
                                        <span class="badge badge-info ml-1">Tomorrow</span>
                                    @endif
                                </div>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Upcoming Meetings</h5>
                            <p class="text-muted mb-3">Schedule your next meeting to stay productive.</p>
                            <a href="{{ route('meetings.create') }}" class="btn btn-primary">
                                <i class="fas fa-calendar-plus"></i> Schedule Meeting
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4 mb-3">
                            <a href="{{ route('deals.create') }}" class="btn btn-outline-primary btn-circle btn-lg">
                                <i class="fas fa-handshake"></i>
                            </a>
                            <div class="mt-2 small">New Deal</div>
                        </div>
                        <div class="col-4 mb-3">
                            <a href="{{ route('meetings.create') }}" class="btn btn-outline-success btn-circle btn-lg">
                                <i class="fas fa-calendar-plus"></i>
                            </a>
                            <div class="mt-2 small">Schedule</div>
                        </div>
                        <div class="col-4 mb-3">
                            <a href="{{ route('companies.create') }}" class="btn btn-outline-info btn-circle btn-lg">
                                <i class="fas fa-building"></i>
                            </a>
                            <div class="mt-2 small">Add Company</div>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('contacts.create') }}" class="btn btn-outline-warning btn-circle btn-lg">
                                <i class="fas fa-user-plus"></i>
                            </a>
                            <div class="mt-2 small">Add Contact</div>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('notes.create') }}" class="btn btn-outline-secondary btn-circle btn-lg">
                                <i class="fas fa-sticky-note"></i>
                            </a>
                            <div class="mt-2 small">Add Note</div>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('profile.index') }}" class="btn btn-outline-dark btn-circle btn-lg">
                                <i class="fas fa-user-cog"></i>
                            </a>
                            <div class="mt-2 small">Profile</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .card {
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .activity-feed {
            max-height: 300px;
            overflow-y: auto;
        }
        
        .feed-item {
            display: flex;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .feed-item:last-child {
            border-bottom: none;
        }
        
        .feed-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        
        .feed-icon.deal {
            background-color: #e3f2fd;
            color: #2196f3;
        }
        
        .feed-icon.meeting {
            background-color: #fff3e0;
            color: #ff9800;
        }
        
        .feed-icon.note {
            background-color: #e8f5e9;
            color: #4caf50;
        }
        
        .feed-content {
            flex: 1;
        }
        
        .btn-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-circle.btn-lg {
            width: 70px;
            height: 70px;
        }
        
        .chart-area {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .chart-pie {
            position: relative;
            height: 250px;
        }
        
        .card-footer.bg-transparent {
            border-top: 1px solid rgba(0,0,0,.125);
        }
        
        /* Custom scrollbar */
        .activity-feed::-webkit-scrollbar {
            width: 6px;
        }
        
        .activity-feed::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .activity-feed::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }
        
        .activity-feed::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Refresh button
            document.getElementById('refreshDashboard').addEventListener('click', function() {
                location.reload();
            });
            
            // Initialize charts
            initCharts();
        });
        
        function initCharts() {
            // Pipeline Chart
            const pipelineCtx = document.getElementById('pipelineChart').getContext('2d');
            new Chart(pipelineCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Deal Value ($)',
                        data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Deal Status Chart
            const statusCtx = document.getElementById('dealStatusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Leads', 'Qualified', 'Proposal', 'Won', 'Lost'],
                    datasets: [{
                        data: [25, 20, 15, 30, 10],
                        backgroundColor: [
                            '#4e73df', // Primary
                            '#36b9cc', // Info
                            '#f6c23e', // Warning
                            '#1cc88a', // Success
                            '#e74a3b'  // Danger
                        ],
                        hoverBackgroundColor: [
                            '#2e59d9',
                            '#2c9faf',
                            '#e0a800',
                            '#17a673',
                            '#d52a1e'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
        
        function updateChart(period) {
            // This would typically make an AJAX call to update chart data
            console.log('Updating chart for period:', period);
            // For now, just show a notification
            showNotification('Chart updated for ' + period + ' period', 'info');
        }
        
        function showNotification(message, type) {
            // Create a simple notification
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    </script>
    @endpush
</x-layout_dashboard>