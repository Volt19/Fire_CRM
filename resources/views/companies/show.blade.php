<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Company Details</h1>
        <div class="btn-group">
            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Company
            </a>
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Companies
            </a>
        </div>
    </div>

    <!-- Company Information Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Company Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Company Name:</th>
                                    <td>{{ $company->name }}</td>
                                </tr>
                                <tr>
                                    <th>Industry:</th>
                                    <td>{{ $company->industry ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>{{ $company->phone ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Website:</th>
                                    <td>
                                        @if($company->site_url)
                                            <a href="{{ $company->site_url }}" target="_blank" class="text-primary">
                                                {{ $company->site_url }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $company->created_at->format('M j, Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>{{ $company->updated_at->format('M j, Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($company->address)
                    <div class="mt-3">
                        <strong>Address:</strong>
                        <p class="text-muted mb-0">{{ $company->address }}</p>
                    </div>
                    @endif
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
                        <a href="{{ route('contacts.create', ['company_id' => $company->id]) }}" class="btn btn-success">
                            <i class="fas fa-user-plus"></i> Add Contact
                        </a>
                        <a href="{{ route('deals.create', ['company_id' => $company->id]) }}" class="btn btn-info">
                            <i class="fas fa-handshake"></i> Create Deal
                        </a>
                        <a href="{{ route('meetings.create', ['company_id' => $company->id]) }}" class="btn btn-warning">
                            <i class="fas fa-calendar-plus"></i> Schedule Meeting
                        </a>
                        <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this company? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Delete Company
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Data Tabs -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <ul class="nav nav-tabs card-header-tabs">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#contacts">Contacts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#deals">Deals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#meetings">Meetings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <!-- Contacts Tab -->
                <div class="tab-pane fade show active" id="contacts">
                    @if($company->contacts->count() > 0)
                        <x-table 
                            :data="$company->contacts"
                            :columns="['name', 'email', 'phone']"
                            :actions="['view', 'edit']"
                            routePrefix="contacts"
                            title="Company Contacts"
                            :withFooter="false"
                        />
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Contacts Found</h5>
                            <p class="text-muted">This company doesn't have any contacts yet.</p>
                            <a href="{{ route('contacts.create', ['company_id' => $company->id]) }}" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i> Add First Contact
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Deals Tab -->
                <div class="tab-pane fade" id="deals">
                    @if($company->deals->count() > 0)
                        <x-table 
                            :data="$company->deals"
                            :columns="['title', 'value', 'status']"
                            :actions="['view', 'edit']"
                            routePrefix="deals"
                            title="Company Deals"
                            :withFooter="false"
                        />
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Deals Found</h5>
                            <p class="text-muted">This company doesn't have any deals yet.</p>
                            <a href="{{ route('deals.create', ['company_id' => $company->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Deal
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Add similar tabs for meetings and notes -->
            </div>
        </div>
    </div>
</x-layout_dashboard>