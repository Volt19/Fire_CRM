<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Meeting</h1>
        <a href="{{ route('meetings.show', $meeting->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Meeting
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Meeting Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('meetings.update', $meeting->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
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
                                                    {{ old('company_id', $meeting->company_id) == $company->id ? 'selected' : '' }}>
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
                                    <label for="contact_id" class="form-label">Contact</label>
                                    <select class="form-control @error('contact_id') is-invalid @enderror" 
                                            id="contact_id" 
                                            name="contact_id">
                                        <option value="">Select Contact (Optional)</option>
                                        @foreach($contacts as $contact)
                                            <option value="{{ $contact->id }}" 
                                                    {{ old('contact_id', $meeting->contact_id) == $contact->id ? 'selected' : '' }}>
                                                {{ $contact->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('contact_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="scheduled_on" class="form-label">Date & Time *</label>
                                    <input type="datetime-local" 
                                           class="form-control @error('scheduled_on') is-invalid @enderror" 
                                           id="scheduled_on" 
                                           name="scheduled_on" 
                                           value="{{ old('scheduled_on', $meeting->scheduled_on->format('Y-m-d\TH:i')) }}" 
                                           required>
                                    @error('scheduled_on')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reminder_at" class="form-label">Reminder</label>
                                    <input type="datetime-local" 
                                           class="form-control @error('reminder_at') is-invalid @enderror" 
                                           id="reminder_at" 
                                           name="reminder_at" 
                                           value="{{ old('reminder_at', $meeting->reminder_at ? $meeting->reminder_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('reminder_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Meeting Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="4">{{ old('notes', $meeting->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status">
                                <option value="scheduled" {{ old('status', $meeting->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="done" {{ old('status', $meeting->status) == 'done' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status', $meeting->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Meeting
                            </button>
                            
                            <button type="button" class="btn btn-danger" 
                                    onclick="if(confirm('Are you sure you want to delete this meeting?')) { document.getElementById('delete-form').submit(); }">
                                <i class="fas fa-trash"></i> Delete Meeting
                            </button>
                        </div>
                    </form>

                    <!-- Delete Form -->
                    <form id="delete-form" action="{{ route('meetings.destroy', $meeting->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar with Meeting Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Meeting Information</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Current Details</h6>
                        <p class="small mb-1">
                            <strong>Company:</strong> {{ $meeting->company->name }}
                        </p>
                        <p class="small mb-1">
                            <strong>Contact:</strong> {{ $meeting->contact->name ?? 'None' }}
                        </p>
                        <p class="small mb-1">
                            <strong>Scheduled:</strong> {{ $meeting->scheduled_on->format('M j, Y g:i A') }}
                        </p>
                        <p class="small mb-0">
                            <strong>Status:</strong> 
                            <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }}">
                                {{ ucfirst($meeting->status) }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Status Changes</h6>
                        <p class="small mb-0">Changing meeting status will update all related notifications and reports.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout_dashboard>