<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Meetings</h1>
        <a href="{{ route('meetings.create') }}" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> Schedule Meeting
        </a>
    </div>

    <!-- Quick Filter Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="btn-group" role="group">
                <a href="{{ route('meetings.index') }}" class="btn btn-{{ !request('status') ? 'primary' : 'outline-primary' }}">
                    All Meetings
                </a>
                <a href="{{ route('meetings.index', ['status' => 'scheduled']) }}" class="btn btn-{{ request('status') == 'scheduled' ? 'warning' : 'outline-warning' }}">
                    <i class="fas fa-clock"></i> Scheduled
                </a>
                <a href="{{ route('meetings.index', ['status' => 'done']) }}" class="btn btn-{{ request('status') == 'done' ? 'success' : 'outline-success' }}">
                    <i class="fas fa-check"></i> Completed
                </a>
                <a href="{{ route('meetings.index', ['status' => 'cancelled']) }}" class="btn btn-{{ request('status') == 'cancelled' ? 'danger' : 'outline-danger' }}">
                    <i class="fas fa-times"></i> Cancelled
                </a>
            </div>
        </div>
    </div>

    <!-- Meetings Cards View -->
    <div class="row">
        @if($meetings->count() > 0)
        @foreach($meetings as $meeting)
        <div class="col-lg-6 mb-4">
            <div class="card meeting-card shadow-sm border-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }}">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ $meeting->scheduled_on->format('M j, Y') }}
                    </h6>
                    <div>
                        <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }}">
                            {{ ucfirst($meeting->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <h5 class="card-title text-dark mb-2">
                                <i class="fas fa-building text-primary mr-2"></i>
                                {{ $meeting->company->name }}
                            </h5>

                            @if($meeting->contact)
                            <p class="card-text mb-1">
                                <i class="fas fa-user text-secondary mr-2"></i>
                                {{ $meeting->contact->name }}
                            </p>
                            @endif

                            <p class="card-text mb-1">
                                <i class="fas fa-clock text-info mr-2"></i>
                                <strong>Time:</strong> {{ $meeting->scheduled_on->format('g:i A') }}
                            </p>

                            <p class="card-text mb-2">
                                <i class="fas fa-user-cog text-muted mr-2"></i>
                                <small>Created by: {{ $meeting->creator->name }}</small>
                            </p>

                            @if($meeting->notes)
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="fas fa-sticky-note mr-1"></i>
                                    {{ Str::limit($meeting->notes, 100) }}
                                </small>
                            </p>
                            @endif
                        </div>
                        <div class="col-4 text-right">
                            <!-- Countdown for scheduled meetings -->
                            @if($meeting->status == 'scheduled')
                            @php
                            $now = now();
                            $meetingTime = $meeting->scheduled_on;
                            $isUpcoming = $meetingTime->isFuture();
                            $diff = $now->diff($meetingTime);
                            @endphp
                            <div class="text-center mb-3">
                                @if($isUpcoming)
                                <div class="text-warning">
                                    <i class="fas fa-hourglass-half fa-2x mb-2"></i>
                                    <div class="small">
                                        @if($diff->d > 0)
                                        <strong>{{ $diff->days }}</strong> days
                                        @elseif($diff->h > 0)
                                        <strong>{{ $diff->h }}</strong> hours
                                        @else
                                        <strong>{{ $diff->i }}</strong> min
                                        @endif
                                    </div>
                                </div>
                                @else
                                <div class="text-danger">
                                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                    <div class="small">Overdue</div>
                                </div>
                                @endif
                            </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="btn-group-vertical btn-group-sm">
                                <a href="{{ route('meetings.show', $meeting->id) }}" class="btn btn-info mb-1" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('meetings.edit', $meeting->id) }}" class="btn btn-warning mb-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('meetings.destroy', $meeting->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this meeting?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <small class="text-muted">
                        <i class="fas fa-calendar-plus mr-1"></i>
                        Created {{ $meeting->created_at->diffForHumans() }}
                    </small>
                    @if($meeting->reminder_at)
                    <small class="text-muted float-right">
                        <i class="fas fa-bell mr-1"></i>
                        Reminder: {{ $meeting->reminder_at->format('M j, g:i A') }}
                    </small>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
        @else
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
                <h3 class="text-muted">No Meetings Found</h3>
                <p class="text-muted mb-4">There are no meetings scheduled yet.</p>
                <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-plus"></i> Schedule Your First Meeting
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($meetings->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $meetings->firstItem() }} to {{ $meetings->lastItem() }} of {{ $meetings->total() }} meetings
                </div>
                {{ $meetings->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Stats -->
    @if($meetings->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body py-3">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h4 class="text-primary mb-0">{{ $meetings->where('status', 'scheduled')->count() }}</h4>
                            <small class="text-muted">Scheduled</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-success mb-0">{{ $meetings->where('status', 'done')->count() }}</h4>
                            <small class="text-muted">Completed</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-danger mb-0">{{ $meetings->where('status', 'cancelled')->count() }}</h4>
                            <small class="text-muted">Cancelled</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-info mb-0">{{ $meetings->where('scheduled_on', '>=', now())->where('status', 'scheduled')->count() }}</h4>
                            <small class="text-muted">Upcoming</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @push('styles')
    <style>
        .meeting-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border-left: 4px solid;
        }

        .meeting-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15) !important;
        }

        .meeting-card.border-warning {
            border-left-color: #f6c23e;
        }

        .meeting-card.border-success {
            border-left-color: #1cc88a;
        }

        .meeting-card.border-danger {
            border-left-color: #e74a3b;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .btn-group-vertical .btn {
            border-radius: 0.35rem !important;
            margin-bottom: 0.25rem;
        }

    </style>
    @endpush
</x-layout_dashboard>
