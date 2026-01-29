<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Deal Details</h1>
        <div class="btn-group">
            <a href="{{ route('deals.edit', $deal->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Deal
            </a>
            <a href="{{ route('deals.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Deals
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Deal Information Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Information</h6>
                    <div>
                        <span class="badge badge-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'primary') }} badge-pill">
                            {{ ucfirst($deal->status) }}
                        </span>
                        <span class="badge badge-{{ $deal->stage == 'lead' ? 'secondary' : ($deal->stage == 'qualified' ? 'info' : 'primary') }} badge-pill ml-1">
                            {{ ucfirst($deal->stage) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Deal Title:</th>
                                    <td class="font-weight-bold text-dark">{{ $deal->title }}</td>
                                </tr>
                                <tr>
                                    <th>Company:</th>
                                    <td>
                                        <a href="{{ route('companies.show', $deal->company->id) }}" class="text-primary font-weight-bold">
                                            <i class="fas fa-building mr-1"></i>
                                            {{ $deal->company->name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Deal Value:</th>
                                    <td class="h5 text-primary font-weight-bold">${{ number_format($deal->value, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Created By:</th>
                                    <td>
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $deal->creator->name ?? 'Unknown User' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Current Stage:</th>
                                    <td>
                                        <span class="badge badge-{{ $deal->stage == 'lead' ? 'secondary' : ($deal->stage == 'qualified' ? 'info' : 'primary') }}">
                                            {{ ucfirst($deal->stage) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge badge-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'primary') }}">
                                            {{ ucfirst($deal->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Opened Date:</th>
                                    <td>{{ $deal->opened_at->format('M j, Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Closed Date:</th>
                                    <td>{{ $deal->closed_at ? $deal->closed_at->format('M j, Y') : 'Not Closed' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($deal->description)
                    <div class="mt-4">
                        <h6 class="font-weight-bold text-primary">
                            <i class="fas fa-align-left mr-2"></i>Description
                        </h6>
                        <div class="bg-light p-3 rounded">
                            {{ $deal->description }}
                        </div>
                    </div>
                    @endif

                    <!-- Pipeline Progress -->
                    <div class="mt-4">
                        <h6 class="font-weight-bold text-primary mb-3">
                            <i class="fas fa-project-diagram mr-2"></i>Pipeline Progress
                        </h6>
                        <div class="progress" style="height: 20px;">
                            @php
                            $stages = ['lead' => 25, 'qualified' => 50, 'proposal' => 75, 'won' => 100, 'lost' => 100];
                            $progress = $stages[$deal->stage] ?? 0;
                            $stageClass = $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'warning');
                            @endphp
                            <div class="progress-bar bg-{{ $stageClass }} progress-bar-striped" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                                <strong>{{ $progress }}% - {{ ucfirst($deal->stage) }}</strong>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            @foreach(['lead', 'qualified', 'proposal', 'won/lost'] as $stage)
                            <small class="text-muted {{ $deal->stage == $stage ? 'font-weight-bold text-' . $stageClass : '' }}">
                                {{ ucfirst($stage) }}
                            </small>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($deal->status == 'open')
                        <form action="{{ route('deals.update', $deal->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="won">
                            <input type="hidden" name="closed_at" value="{{ now() }}">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-trophy"></i> Mark as Won
                            </button>
                        </form>

                        <form action="{{ route('deals.update', $deal->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="lost">
                            <input type="hidden" name="closed_at" value="{{ now() }}">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="fas fa-times"></i> Mark as Lost
                            </button>
                        </form>

                        <!-- Stage Progression -->
                        <div class="btn-group-vertical">
                            @if($deal->stage == 'lead')
                            <form action="{{ route('deals.update', $deal->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="stage" value="qualified">
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fas fa-arrow-right"></i> Move to Qualified
                                </button>
                            </form>
                            @elseif($deal->stage == 'qualified')
                            <form action="{{ route('deals.update', $deal->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="stage" value="proposal">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-arrow-right"></i> Move to Proposal
                                </button>
                            </form>
                            @endif
                        </div>
                        @endif

                        <a href="{{ route('meetings.create', ['company_id' => $deal->company->id, 'deal_id' => $deal->id]) }}" class="btn btn-warning">
                            <i class="fas fa-calendar-plus"></i> Schedule Meeting
                        </a>

                        <form action="{{ route('deals.destroy', $deal->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this deal? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Delete Deal
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Deal Statistics -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                            <h5 class="text-dark">{{ $deal->created_at->diffForHumans() }}</h5>
                            <small class="text-muted">Created</small>
                        </div>

                        @if($deal->closed_at)
                        <div class="mb-3">
                            <i class="fas fa-flag-checkered fa-2x text-{{ $deal->status == 'won' ? 'success' : 'danger' }} mb-2"></i>
                            <h5 class="text-dark">{{ $deal->closed_at->diffForHumans() }}</h5>
                            <small class="text-muted">Closed</small>
                        </div>
                        @endif

                        <div>
                            <i class="fas fa-calendar-day fa-2x text-info mb-2"></i>
                            <h5 class="text-dark">{{ $deal->created_at->diffInDays($deal->closed_at ?? now()) }} days</h5>
                            <small class="text-muted">Duration</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stage History & Notes -->
    {{-- <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#stageHistory">Stage History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#meetings">Related Meetings</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Stage History Tab -->
                        <div class="tab-pane fade show active" id="stageHistory">
                            @if($stageHistory->count() > 0)
                            <div class="timeline">
                                @foreach($stageHistory as $history)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-{{ $history->stage == 'won' ? 'success' : ($history->stage == 'lost' ? 'danger' : 'primary') }}"></div>
                                    <div class="timeline-content">
                                        <h6 class="font-weight-bold">Stage changed to {{ ucfirst($history->stage) }}</h6>
                                        <p class="text-muted mb-1">{{ $history->note }}</p>
                                        <small class="text-muted">
                                            By {{ $history->changedBy->name }} • {{ $history->changed_at->format('M j, Y g:i A') }}
                                        </small>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Stage History</h5>
                                <p class="text-muted">Stage changes will appear here.</p>
                            </div>
                            @endif
                        </div>

                        <!-- Add similar tabs for notes and meetings -->
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    @push('styles')
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -30px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .timeline-content {
            padding: 10px;
            background: #f8f9fc;
            border-radius: 5px;
        }

        .progress-bar {
            font-size: 0.9rem;
        }

    </style>
    @endpush
</x-layout_dashboard>
