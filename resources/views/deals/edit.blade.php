<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Deal</h1>
        <a href="{{ route('deals.show', $deal->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Deal
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('deals.update', $deal->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title" class="form-label">Deal Title *</label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $deal->title) }}" 
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="value" class="form-label">Deal Value ($) *</label>
                                    <input type="number" 
                                           class="form-control @error('value') is-invalid @enderror" 
                                           id="value" 
                                           name="value" 
                                           value="{{ old('value', $deal->value) }}" 
                                           step="0.01"
                                           min="0"
                                           required>
                                    @error('value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_id" class="form-label">Company *</label>
                                    <select class="form-control @error('company_id') is-invalid @enderror" 
                                            id="company_id" 
                                            name="company_id" 
                                            required>
                                        <option value="">Select Company</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" 
                                                    {{ old('company_id', $deal->company_id) == $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('company_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stage" class="form-label">Current Stage *</label>
                                    <select class="form-control @error('stage') is-invalid @enderror" 
                                            id="stage" 
                                            name="stage" 
                                            required>
                                        <option value="lead" {{ old('stage', $deal->stage) == 'lead' ? 'selected' : '' }}>Lead</option>
                                        <option value="qualified" {{ old('stage', $deal->stage) == 'qualified' ? 'selected' : '' }}>Qualified</option>
                                        <option value="proposal" {{ old('stage', $deal->stage) == 'proposal' ? 'selected' : '' }}>Proposal</option>
                                        <option value="won" {{ old('stage', $deal->stage) == 'won' ? 'selected' : '' }}>Won</option>
                                        <option value="lost" {{ old('stage', $deal->stage) == 'lost' ? 'selected' : '' }}>Lost</option>
                                    </select>
                                    @error('stage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Status *</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="open" {{ old('status', $deal->status) == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="won" {{ old('status', $deal->status) == 'won' ? 'selected' : '' }}>Won</option>
                                        <option value="lost" {{ old('status', $deal->status) == 'lost' ? 'selected' : '' }}>Lost</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="opened_at" class="form-label">Opened Date *</label>
                                    <input type="date" 
                                           class="form-control @error('opened_at') is-invalid @enderror" 
                                           id="opened_at" 
                                           name="opened_at" 
                                           value="{{ old('opened_at', $deal->opened_at->format('Y-m-d')) }}" 
                                           required>
                                    @error('opened_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4">{{ old('description', $deal->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stage Change Notes -->
                        <div class="form-group">
                            <label for="stage_change_notes" class="form-label">Stage Change Notes</label>
                            <textarea class="form-control @error('stage_change_notes') is-invalid @enderror" 
                                      id="stage_change_notes" 
                                      name="stage_change_notes" 
                                      rows="3"
                                      placeholder="Add notes about why the stage is changing...">{{ old('stage_change_notes') }}</textarea>
                            @error('stage_change_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">This will be recorded in the deal history when the stage changes.</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Deal
                            </button>
                            
                            <button type="button" class="btn btn-danger" 
                                    onclick="if(confirm('Are you sure you want to delete this deal?')) { document.getElementById('delete-form').submit(); }">
                                <i class="fas fa-trash"></i> Delete Deal
                            </button>
                        </div>
                    </form>

                    <!-- Delete Form -->
                    <form id="delete-form" action="{{ route('deals.destroy', $deal->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar with Deal Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Information</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Current Details</h6>
                        <p class="small mb-1">
                            <strong>Company:</strong> {{ $deal->company->name }}
                        </p>
                        <p class="small mb-1">
                            <strong>Current Stage:</strong> 
                            <span class="badge badge-{{ $deal->stage == 'lead' ? 'secondary' : ($deal->stage == 'qualified' ? 'info' : 'primary') }}">
                                {{ ucfirst($deal->stage) }}
                            </span>
                        </p>
                        <p class="small mb-1">
                            <strong>Status:</strong> 
                            <span class="badge badge-{{ $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'primary') }}">
                                {{ ucfirst($deal->status) }}
                            </span>
                        </p>
                        <p class="small mb-1">
                            <strong>Value:</strong> ${{ number_format($deal->value, 2) }}
                        </p>
                        <p class="small mb-0">
                            <strong>Created:</strong> {{ $deal->created_at->format('M j, Y') }}
                        </p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Stage Changes</h6>
                        <p class="small mb-0">Changing the deal stage will record a new entry in the deal history with your notes.</p>
                    </div>

                    <!-- Quick Stage Actions -->
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="font-weight-bold text-dark mb-3">Quick Stage Actions</h6>
                            
                            @if($deal->stage == 'lead')
                                <form action="{{ route('deals.update', $deal->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="stage" value="qualified">
                                    <input type="hidden" name="stage_change_notes" value="Advanced from Lead to Qualified">
                                    <button type="submit" class="btn btn-info btn-sm btn-block">
                                        <i class="fas fa-arrow-right"></i> Mark as Qualified
                                    </button>
                                </form>
                            @endif

                            @if($deal->stage == 'qualified')
                                <form action="{{ route('deals.update', $deal->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="stage" value="proposal">
                                    <input type="hidden" name="stage_change_notes" value="Advanced from Qualified to Proposal">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block">
                                        <i class="fas fa-arrow-right"></i> Mark as Proposal
                                    </button>
                                </form>
                            @endif

                            @if($deal->stage == 'proposal' && $deal->status == 'open')
                                <form action="{{ route('deals.update', $deal->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="stage" value="won">
                                    <input type="hidden" name="status" value="won">
                                    <input type="hidden" name="closed_at" value="{{ now()->format('Y-m-d') }}">
                                    <input type="hidden" name="stage_change_notes" value="Deal won!">
                                    <button type="submit" class="btn btn-success btn-sm btn-block">
                                        <i class="fas fa-trophy"></i> Mark as Won
                                    </button>
                                </form>

                                <form action="{{ route('deals.update', $deal->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="stage" value="lost">
                                    <input type="hidden" name="status" value="lost">
                                    <input type="hidden" name="closed_at" value="{{ now()->format('Y-m-d') }}">
                                    <input type="hidden" name="stage_change_notes" value="Deal lost.">
                                    <button type="submit" class="btn btn-danger btn-sm btn-block">
                                        <i class="fas fa-times"></i> Mark as Lost
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deal Progress -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pipeline Progress</h6>
                </div>
                <div class="card-body">
                    @php
                        $stages = ['lead' => 25, 'qualified' => 50, 'proposal' => 75, 'won' => 100, 'lost' => 100];
                        $progress = $stages[$deal->stage] ?? 0;
                        $stageClass = $deal->status == 'won' ? 'success' : ($deal->status == 'lost' ? 'danger' : 'warning');
                    @endphp
                    
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-{{ $stageClass }} progress-bar-striped" 
                             role="progressbar" 
                             style="width: {{ $progress }}%"
                             aria-valuenow="{{ $progress }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            <strong>{{ $progress }}%</strong>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between text-center">
                        <div>
                            <small class="d-block {{ $deal->stage == 'lead' ? 'font-weight-bold text-' . $stageClass : 'text-muted' }}">Lead</small>
                            <small>25%</small>
                        </div>
                        <div>
                            <small class="d-block {{ $deal->stage == 'qualified' ? 'font-weight-bold text-' . $stageClass : 'text-muted' }}">Qualified</small>
                            <small>50%</small>
                        </div>
                        <div>
                            <small class="d-block {{ $deal->stage == 'proposal' ? 'font-weight-bold text-' . $stageClass : 'text-muted' }}">Proposal</small>
                            <small>75%</small>
                        </div>
                        <div>
                            <small class="d-block {{ in_array($deal->stage, ['won', 'lost']) ? 'font-weight-bold text-' . $stageClass : 'text-muted' }}">Closed</small>
                            <small>100%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stageSelect = document.getElementById('stage');
            const statusSelect = document.getElementById('status');
            const stageNotes = document.getElementById('stage_change_notes');

            // Auto-update status based on stage for won/lost
            stageSelect.addEventListener('change', function() {
                if (this.value === 'won') {
                    statusSelect.value = 'won';
                } else if (this.value === 'lost') {
                    statusSelect.value = 'lost';
                } else {
                    statusSelect.value = 'open';
                }

                // Auto-generate stage change notes if empty
                if (!stageNotes.value) {
                    const currentStage = '{{ $deal->stage }}';
                    const newStage = this.value;
                    if (currentStage !== newStage) {
                        stageNotes.value = `Stage changed from ${currentStage} to ${newStage}`;
                    }
                }
            });

            // Auto-update stage based on status
            statusSelect.addEventListener('change', function() {
                if (this.value === 'won' && stageSelect.value !== 'won') {
                    stageSelect.value = 'won';
                    if (!stageNotes.value) {
                        stageNotes.value = 'Deal won!';
                    }
                } else if (this.value === 'lost' && stageSelect.value !== 'lost') {
                    stageSelect.value = 'lost';
                    if (!stageNotes.value) {
                        stageNotes.value = 'Deal lost.';
                    }
                }
            });
        });
    </script>
    @endpush
</x-layout_dashboard>