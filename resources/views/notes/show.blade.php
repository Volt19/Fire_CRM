<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            @if($note->template_name)
                {{ $note->template_name }} Note
            @else
                Note Details
            @endif
        </h1>
        <div class="btn-group">
            <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Note
            </a>
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Notes
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Note Content Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Note Content</h6>
                    @if($note->template_name)
                        <span class="badge badge-info">{{ $note->template_name }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="note-content p-3 bg-light rounded">
                        {!! nl2br(e($note->content)) !!}
                    </div>
                    
                    <!-- Note Metadata -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                @if($note->company)
                                <tr>
                                    <th width="40%">Company:</th>
                                    <td>
                                        <a href="{{ route('companies.show', $note->company->id) }}" class="text-primary">
                                            <i class="fas fa-building mr-1"></i>
                                            {{ $note->company->name }}
                                        </a>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Author:</th>
                                    <td>
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $note->author->name }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Created:</th>
                                    <td>
                                        <i class="fas fa-calendar-plus mr-1"></i>
                                        {{ $note->created_at->format('M j, Y g:i A') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>
                                        <i class="fas fa-edit mr-1"></i>
                                        {{ $note->updated_at->format('M j, Y g:i A') }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Info -->
        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Note
                        </a>
                        
                        @if($note->company)
                            <a href="{{ route('notes.create', ['company_id' => $note->company->id]) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Note to {{ $note->company->name }}
                            </a>
                        @endif
                        
                        <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this note? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Delete Note
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Related Meetings Card -->
            @if($note->meetings->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar mr-2"></i>Related Meetings
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($note->meetings as $meeting)
                        <a href="{{ route('meetings.show', $meeting->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $meeting->company->name }}</h6>
                                    <small class="text-muted">
                                        {{ $meeting->scheduled_on->format('M j, Y g:i A') }}
                                    </small>
                                </div>
                                <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }}">
                                    {{ ucfirst($meeting->status) }}
                                </span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Note Stats Card -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar mr-2"></i>Note Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-file-alt fa-2x text-primary mb-2"></i>
                            <h5 class="text-dark">{{ Str::wordCount($note->content) }} words</h5>
                            <small class="text-muted">Content Length</small>
                        </div>
                        
                        <div class="mb-3">
                            <i class="fas fa-link fa-2x text-info mb-2"></i>
                            <h5 class="text-dark">{{ $note->meetings->count() }}</h5>
                            <small class="text-muted">Linked Meetings</small>
                        </div>
                        
                        <div>
                            <i class="fas fa-history fa-2x text-warning mb-2"></i>
                            <h5 class="text-dark">{{ $note->created_at->diffForHumans() }}</h5>
                            <small class="text-muted">Created</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .note-content {
            font-size: 1.1rem;
            line-height: 1.6;
            white-space: pre-wrap;
        }
        
        .list-group-item:hover {
            background-color: #f8f9fa;
        }
        
        .btn-group-vertical .btn {
            margin-bottom: 10px;
        }
    </style>
    @endpush
</x-layout_dashboard>