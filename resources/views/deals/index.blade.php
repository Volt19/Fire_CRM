<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Deals Pipeline</h1>
        <a href="{{ route('deals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create New Deal
        </a>
    </div>

    <!-- Pipeline Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="row text-center">
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-primary mb-0">{{ $totalDeals }}</h3>
                                <small class="text-muted">Total Deals</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-warning mb-0">{{ $dealsByStatus['lead'] ?? 0 }}</h3>
                                <small class="text-muted">Leads</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-info mb-0">{{ $dealsByStatus['qualified'] ?? 0 }}</h3>
                                <small class="text-muted">Qualified</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-primary mb-0">{{ $dealsByStatus['proposal'] ?? 0 }}</h3>
                                <small class="text-muted">Proposal</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-success mb-0">{{ $dealsByStatus['won'] ?? 0 }}</h3>
                                <small class="text-muted">Won</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <h3 class="text-danger mb-0">{{ $dealsByStatus['lost'] ?? 0 }}</h3>
                            <small class="text-muted">Lost</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Filter Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="btn-group" role="group">
                <a href="{{ route('deals.index') }}" 
                   class="btn btn-{{ !request('status') ? 'primary' : 'outline-primary' }}">
                    All Deals
                </a>
                <a href="{{ route('deals.index', ['status' => 'lead']) }}" 
                   class="btn btn-{{ request('status') == 'lead' ? 'warning' : 'outline-warning' }}">
                    <i class="fas fa-circle"></i> Leads
                </a>
                <a href="{{ route('deals.index', ['status' => 'qualified']) }}" 
                   class="btn btn-{{ request('status') == 'qualified' ? 'info' : 'outline-info' }}">
                    <i class="fas fa-check-circle"></i> Qualified
                </a>
                <a href="{{ route('deals.index', ['status' => 'proposal']) }}" 
                   class="btn btn-{{ request('status') == 'proposal' ? 'primary' : 'outline-primary' }}">
                    <i class="fas fa-file-alt"></i> Proposal
                </a>
                <a href="{{ route('deals.index', ['status' => 'won']) }}" 
                   class="btn btn-{{ request('status') == 'won' ? 'success' : 'outline-success' }}">
                    <i class="fas fa-trophy"></i> Won
                </a>
                <a href="{{ route('deals.index', ['status' => 'lost']) }}" 
                   class="btn btn-{{ request('status') == 'lost' ? 'danger' : 'outline-danger' }}">
                    <i class="fas fa-times-circle"></i> Lost
                </a>
            </div>
        </div>
    </div>

    <!-- Deals Pipeline Cards -->
    <div class="row">
        @if($deals->count() > 0)
            @foreach($deals as $deal)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card deal-card shadow-sm border-left-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'info') }}">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-handshake mr-1"></i>
                            {{ Str::limit($deal->title, 30) }}
                        </h6>
                        <div>
                            <span class="badge badge-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : ($deal->status == 'lead' ? 'warning' : ($deal->status == 'qualified' ? 'info' : 'primary'))) }}">
                                {{ ucfirst($deal->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Deal Value -->
                        <div class="text-center mb-3">
                            <h4 class="text-primary font-weight-bold">${{ number_format($deal->value, 2) }}</h4>
                            <small class="text-muted">Deal Value</small>
                        </div>

                        <!-- Deal Info -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Status:</span>
                                <span class="badge badge-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : ($deal->status == 'lead' ? 'warning' : ($deal->status == 'qualified' ? 'info' : 'primary'))) }}">
                                    {{ ucfirst($deal->status) }}
                                </span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Company:</span>
                                <strong>
                                    <a href="{{ route('companies.show', $deal->company->id) }}" class="text-primary">
                                        {{ Str::limit($deal->company->name, 20) }}
                                    </a>
                                </strong>
                            </div>
                            
                            @if($deal->creator)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Created By:</span>
                                <small>{{ $deal->creator->name }}</small>
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Created:</span>
                                <small>{{ $deal->created_at->diffForHumans() }}</small>
                            </div>
                            
                            @if($deal->closed_at)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Closed:</span>
                                <small>{{ $deal->closed_at->format('M j, Y') }}</small>
                            </div>
                            @endif
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">Pipeline Progress</small>
                                <small class="text-muted">
                                    @php
                                        $statuses = ['lead' => 25, 'qualified' => 50, 'proposal' => 75, 'won' => 100, 'lost' => 100];
                                        $progress = $statuses[$deal->status] ?? 0;
                                    @endphp
                                    {{ $progress }}%
                                </small>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'warning') }}" 
                                     role="progressbar" 
                                     style="width: {{ $progress }}%"
                                     aria-valuenow="{{ $progress }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                        </div>

                        @if($deal->description)
                        <div class="mb-3">
                            <small class="text-muted">Description:</small>
                            <p class="mb-0 small text-dark">{{ Str::limit($deal->description, 80) }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent py-2">
                        <div class="row">
                            <div class="col-4 text-center">
                                <a href="{{ route('deals.show', $deal->id) }}" 
                                   class="btn btn-info btn-sm btn-block" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            <div class="col-4 text-center">
                                <a href="{{ route('deals.edit', $deal->id) }}" 
                                   class="btn btn-warning btn-sm btn-block" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                            <div class="col-4 text-center">
                                <form action="{{ route('deals.destroy', $deal->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger btn-sm btn-block" 
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this deal?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-handshake fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">No Deals Found</h3>
                    <p class="text-muted mb-4">Start building your sales pipeline by creating your first deal.</p>
                    <a href="{{ route('deals.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle"></i> Create First Deal
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($deals->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $deals->firstItem() }} to {{ $deals->lastItem() }} of {{ $deals->total() }} deals
                </div>
                {{ $deals->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
    @endif

    @push('styles')
    <style>
        .deal-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            height: 100%;
        }
        
        .deal-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15) !important;
        }
        
        .border-left-success {
            border-left: 4px solid #1cc88a !important;
        }
        
        .border-left-danger {
            border-left: 4px solid #e74a3b !important;
        }
        
        .border-left-info {
            border-left: 4px solid #36b9cc !important;
        }
        
        .card-header {
            background: rgba(0,0,0,0.02);
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .progress {
            background-color: #eaecf4;
        }
    </style>
    @endpush
</x-layout_dashboard>