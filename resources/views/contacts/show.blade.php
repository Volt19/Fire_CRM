<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Contact Details</h1>
        <div class="btn-group">
            <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Contact
            </a>
            <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Contacts
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contact Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Name:</th>
                                    <td>{{ $contact->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>
                                        @if($contact->email)
                                            <a href="mailto:{{ $contact->email }}" class="text-primary">
                                                {{ $contact->email }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>
                                        @if($contact->phone)
                                            <a href="tel:{{ $contact->phone }}" class="text-primary">
                                                {{ $contact->phone }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Company:</th>
                                    <td>
                                        @if($contact->company)
                                            <a href="{{ route('companies.show', $contact->company->id) }}" class="text-primary">
                                                {{ $contact->company->name }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $contact->created_at->format('M j, Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>{{ $contact->updated_at->format('M j, Y') }}</td>
                                </tr>
                            </table>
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
                        @if($contact->company)
                            <a href="{{ route('meetings.create', ['company_id' => $contact->company->id, 'contact_id' => $contact->id]) }}" 
                               class="btn btn-warning">
                                <i class="fas fa-calendar-plus"></i> Schedule Meeting
                            </a>
                        @endif
                        
                        <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-info">
                            <i class="fas fa-edit"></i> Edit Contact
                        </a>
                        
                        <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this contact? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Delete Contact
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
                    <a class="nav-link active" data-bs-toggle="tab" href="#meetings">Meetings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <!-- Meetings Tab -->
                <div class="tab-pane fade show active" id="meetings">
                    @if($meetings->count() > 0)
                        <x-table 
                            :data="$meetings"
                            :columns="[
                                ['name' => 'scheduled_on', 'label' => 'Scheduled Date', 'format' => function($value) { return $value->format('M j, Y H:i'); }],
                                'status',
                                ['name' => 'company.name', 'label' => 'Company'],
                                ['name' => 'created_by.name', 'label' => 'Created By']
                            ]"
                            :actions="['view', 'edit']"
                            routePrefix="meetings"
                            title="Contact Meetings"
                            :withFooter="false"
                        />
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Meetings Found</h5>
                            <p class="text-muted">This contact doesn't have any scheduled meetings.</p>
                            @if($contact->company)
                                <a href="{{ route('meetings.create', ['company_id' => $contact->company->id, 'contact_id' => $contact->id]) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-calendar-plus"></i> Schedule First Meeting
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Notes Tab -->
                <div class="tab-pane fade" id="notes">
                    @if($notes->count() > 0)
                        <x-table 
                            :data="$notes"
                            :columns="[
                                'content',
                                ['name' => 'author.name', 'label' => 'Author'],
                                ['name' => 'created_at', 'label' => 'Created Date']
                            ]"
                            :actions="['view', 'edit']"
                            routePrefix="notes"
                            title="Contact Notes"
                            :withFooter="false"
                        />
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-sticky-note fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Notes Found</h5>
                            <p class="text-muted">No notes have been added for this contact yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout_dashboard>