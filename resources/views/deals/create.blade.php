<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Create New Deal</h1>
        <a href="{{ route('deals.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Deals
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Information</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('deals.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title" class="form-label">Deal Title *</label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title') }}" 
                                           placeholder="e.g., Enterprise Software Implementation"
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
                                           value="{{ old('value') }}" 
                                           step="0.01"
                                           min="0"
                                           placeholder="0.00"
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
                                                    {{ old('company_id', request('company_id')) == $company->id ? 'selected' : '' }}>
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
                                    <label for="status" class="form-label">Initial Stage *</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="lead" {{ old('status', 'lead') == 'lead' ? 'selected' : '' }}>Lead</option>
                                        <option value="qualified" {{ old('status') == 'qualified' ? 'selected' : '' }}>Qualified</option>
                                        <option value="proposal" {{ old('status') == 'proposal' ? 'selected' : '' }}>Proposal</option>
                                    </select>
                                    @error('status')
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
                                      rows="4" 
                                      placeholder="Describe the deal, requirements, opportunities...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="opened_at" class="form-label">Opened Date *</label>
                                    <input type="date" 
                                           class="form-control @error('opened_at') is-invalid @enderror" 
                                           id="opened_at" 
                                           name="opened_at" 
                                           value="{{ old('opened_at', now()->format('Y-m-d')) }}" 
                                           required>
                                    @error('opened_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus-circle"></i> Create Deal
                            </button>
                            
                            <a href="{{ route('deals.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar with Help -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deal Stages</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-secondary">
                        <h6><i class="fas fa-circle text-secondary"></i> Lead</h6>
                        <p class="small mb-2">Initial contact made, potential opportunity identified</p>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-circle text-info"></i> Qualified</h6>
                        <p class="small mb-2">Opportunity validated, budget and need confirmed</p>
                    </div>
                    
                    <div class="alert alert-primary">
                        <h6><i class="fas fa-circle text-primary"></i> Proposal</h6>
                        <p class="small mb-2">Formal proposal submitted, under review</p>
                    </div>
                    
                    <div class="alert alert-success">
                        <h6><i class="fas fa-circle text-success"></i> Won</h6>
                        <p class="small mb-2">Deal closed successfully</p>
                    </div>
                    
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-circle text-danger"></i> Lost</h6>
                        <p class="small mb-0">Deal lost to competition or cancelled</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout_dashboard>