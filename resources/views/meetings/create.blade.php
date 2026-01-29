<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Schedule New Meeting</h1>
        <a href="{{ route('meetings.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Meetings
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Meeting Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('meetings.store') }}" method="POST">
                        @csrf
                        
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
                                    <label for="contact_id" class="form-label">Contact</label>
                                    <select class="form-control @error('contact_id') is-invalid @enderror" 
                                            id="contact_id" 
                                            name="contact_id">
                                        <option value="">Select Contact (Optional)</option>
                                        <!-- Contacts will be loaded via JavaScript based on company selection -->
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
                                           value="{{ old('scheduled_on') }}" 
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
                                           value="{{ old('reminder_at') }}">
                                    @error('reminder_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Set a reminder notification before the meeting</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Meeting Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="4" 
                                      placeholder="Add agenda, talking points, or any relevant information...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status">
                                <option value="scheduled" {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calendar-plus"></i> Schedule Meeting
                            </button>
                            
                            <a href="{{ route('meetings.index') }}" class="btn btn-secondary">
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
                    <h6 class="m-0 font-weight-bold text-primary">Scheduling Tips</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Required Fields</h6>
                        <p class="small mb-0">Company and date/time are required. Contact is optional but recommended.</p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-bell"></i> Reminders</h6>
                        <p class="small mb-0">Set reminders to get notified before important meetings.</p>
                    </div>

                    <div class="alert alert-success">
                        <h6><i class="fas fa-lightbulb"></i> Best Practices</h6>
                        <p class="small mb-0">Add clear agenda points in the notes for productive meetings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const companySelect = document.getElementById('company_id');
            const contactSelect = document.getElementById('contact_id');

            function loadContacts(companyId) {
                if (!companyId) {
                    contactSelect.innerHTML = '<option value="">Select Contact (Optional)</option>';
                    return;
                }

                fetch(`/api/companies/${companyId}/contacts`)
                    .then(response => response.json())
                    .then(contacts => {
                        contactSelect.innerHTML = '<option value="">Select Contact (Optional)</option>';
                        contacts.forEach(contact => {
                            const option = document.createElement('option');
                            option.value = contact.id;
                            option.textContent = contact.name;
                            contactSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error loading contacts:', error);
                    });
            }

            companySelect.addEventListener('change', function() {
                loadContacts(this.value);
            });

            // Load contacts if company is pre-selected
            @if(request('company_id') || old('company_id'))
                loadContacts({{ request('company_id') ?? old('company_id') }});
            @endif
        });
    </script>
    @endpush
</x-layout_dashboard>