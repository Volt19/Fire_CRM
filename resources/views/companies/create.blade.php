<x-layout_dashboard>
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Add New Company</h1>
            <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Companies
            </a>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Company Information</h6>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('companies.store') }}" id="companyForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Company Name *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" 
                                               value="{{ old('name') }}" 
                                               placeholder="Enter company name" 
                                               required autofocus>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="industry" class="form-label">Industry</label>
                                        <select class="form-control @error('industry') is-invalid @enderror" 
                                                id="industry" name="industry">
                                            <option value="">Select Industry</option>
                                            <option value="Technology" {{ old('industry') == 'Technology' ? 'selected' : '' }}>Technology</option>
                                            <option value="Healthcare" {{ old('industry') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                                            <option value="Finance" {{ old('industry') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                            <option value="Education" {{ old('industry') == 'Education' ? 'selected' : '' }}>Education</option>
                                            <option value="Retail" {{ old('industry') == 'Retail' ? 'selected' : '' }}>Retail</option>
                                            <option value="Manufacturing" {{ old('industry') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                                            <option value="Consulting" {{ old('industry') == 'Consulting' ? 'selected' : '' }}>Consulting</option>
                                            <option value="Real Estate" {{ old('industry') == 'Real Estate' ? 'selected' : '' }}>Real Estate</option>
                                            <option value="Hospitality" {{ old('industry') == 'Hospitality' ? 'selected' : '' }}>Hospitality</option>
                                            <option value="Transportation" {{ old('industry') == 'Transportation' ? 'selected' : '' }}>Transportation</option>
                                            <option value="Other" {{ old('industry') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('industry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" name="phone" 
                                               value="{{ old('phone') }}" 
                                               placeholder="e.g., +1-555-0123">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="site_url" class="form-label">Website</label>
                                <input type="url" class="form-control @error('site_url') is-invalid @enderror" 
                                       id="site_url" name="site_url" 
                                       value="{{ old('site_url') }}" 
                                       placeholder="https://example.com">
                                @error('site_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" 
                                          rows="3" 
                                          placeholder="Enter company address">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="add_contact" name="add_contact">
                                    <label class="form-check-label" for="add_contact">
                                        Add primary contact for this company
                                    </label>
                                </div>
                            </div>

                            <!-- Contact Fields (Hidden by default) -->
                            <div id="contactFields" style="display: none; background: #f8f9fc; padding: 20px; border-radius: 5px; margin-top: 20px;">
                                <h6 class="text-primary mb-3">Primary Contact Information</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="contact_name" class="form-label">Contact Name</label>
                                            <input type="text" class="form-control" 
                                                   id="contact_name" name="contact_name" 
                                                   value="{{ old('contact_name') }}" 
                                                   placeholder="Contact person name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="contact_email" class="form-label">Contact Email</label>
                                            <input type="email" class="form-control" 
                                                   id="contact_email" name="contact_email" 
                                                   value="{{ old('contact_email') }}" 
                                                   placeholder="contact@company.com">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact_phone" class="form-label">Contact Phone</label>
                                    <input type="text" class="form-control" 
                                           id="contact_phone" name="contact_phone" 
                                           value="{{ old('contact_phone') }}" 
                                           placeholder="Contact phone number">
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Create Company
                                </button>
                                <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Help Card -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tips</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <i class="fas fa-building fa-2x text-gray-300 mb-3"></i>
                        </div>
                        <p><strong>Required Fields:</strong></p>
                        <ul>
                            <li>Company Name</li>
                        </ul>
                        <p><strong>Optional Fields:</strong></p>
                        <ul>
                            <li>Industry</li>
                            <li>Phone</li>
                            <li>Website</li>
                            <li>Address</li>
                        </ul>
                        <p class="text-muted small">
                            You can add contacts later from the company details page.
                        </p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('companies.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-list"></i> View All Companies
                            </a>
                            <a href="{{ route('contacts.create') }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-user-plus"></i> Add Contact
                            </a>
                            <a href="{{ route('deals.create') }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-handshake"></i> Create Deal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .card {
            border: none;
            border-radius: 0.35rem;
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle contact fields
            const addContactCheckbox = document.getElementById('add_contact');
            const contactFields = document.getElementById('contactFields');

            if (addContactCheckbox && contactFields) {
                addContactCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        contactFields.style.display = 'block';
                    } else {
                        contactFields.style.display = 'none';
                    }
                });

                // Show contact fields if there are old values
                if ('{{ old('contact_name') }}' || '{{ old('contact_email') }}' || '{{ old('contact_phone') }}') {
                    addContactCheckbox.checked = true;
                    contactFields.style.display = 'block';
                }
            }

            // Form validation
            const form = document.getElementById('companyForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const nameField = document.getElementById('name');
                    if (!nameField.value.trim()) {
                        e.preventDefault();
                        nameField.focus();
                        alert('Please enter a company name.');
                        return false;
                    }
                });
            }

            // Auto-format phone number
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 0) {
                        if (value.length <= 3) {
                            value = value;
                        } else if (value.length <= 6) {
                            value = value.slice(0, 3) + '-' + value.slice(3);
                        } else {
                            value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                        }
                    }
                    e.target.value = value;
                });
            }
        });
    </script>
</x-layout_dashboard>