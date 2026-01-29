<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            @if(isset($company))
                Notes for {{ $company->name }}
            @else
                Notes
            @endif
        </h1>
        <div class="btn-group">
            <a href="{{ route('notes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Note
            </a>
            <a href="{{ route('notes.templates') }}" class="btn btn-info">
                <i class="fas fa-file-alt"></i> Templates
            </a>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('notes.index') }}" class="row">
                <div class="col-md-4 mb-3">
                    <label for="company_id" class="form-label">Company</label>
                    <select class="form-control" id="company_id" name="company_id">
                        <option value="">All Companies</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="template" class="form-label">Template</label>
                    <select class="form-control" id="template" name="template">
                        <option value="">All Notes</option>
                        @foreach($templates as $template)
                            <option value="{{ $template }}" {{ request('template') == $template ? 'selected' : '' }}>
                                {{ $template }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="search" class="form-label">Search Content</label>
                    <input type="text" 
                           class="form-control" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search notes...">
                </div>
                
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Notes Grid -->
    <div class="row">
        @if($notes->count() > 0)
            @foreach($notes as $note)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card note-card shadow-sm h-100">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-sticky-note mr-1"></i>
                            @if($note->template_name)
                                <span class="badge badge-info">{{ $note->template_name }}</span>
                            @endif
                        </h6>
                        <small class="text-muted">
                            {{ $note->created_at->format('M j') }}
                        </small>
                    </div>
                    <div class="card-body">
                        <!-- Note Content Preview -->
                        <div class="note-content-preview mb-3">
                            <p class="card-text">{{ Str::limit($note->content, 150) }}</p>
                        </div>
                        
                        <!-- Note Info -->
                        <div class="note-info">
                            @if($note->company)
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-building text-primary mr-2"></i>
                                <small>
                                    <a href="{{ route('companies.show', $note->company->id) }}" class="text-primary">
                                        {{ $note->company->name }}
                                    </a>
                                </small>
                            </div>
                            @endif
                            
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user text-secondary mr-2"></i>
                                <small>{{ $note->author->name }}</small>
                            </div>
                            
                            @if($note->meetings->count() > 0)
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar text-warning mr-2"></i>
                                <small>
                                    {{ $note->meetings->count() }} 
                                    meeting{{ $note->meetings->count() > 1 ? 's' : '' }}
                                </small>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent py-2">
                        <div class="row">
                            <div class="col-4 text-center">
                                <a href="{{ route('notes.show', $note->id) }}" 
                                   class="btn btn-info btn-sm btn-block" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            <div class="col-4 text-center">
                                <a href="{{ route('notes.edit', $note->id) }}" 
                                   class="btn btn-warning btn-sm btn-block" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                            <div class="col-4 text-center">
                                <form action="{{ route('notes.destroy', $note->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger btn-sm btn-block" 
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this note?')">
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
                    <i class="fas fa-sticky-note fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">No Notes Found</h3>
                    <p class="text-muted mb-4">
                        @if(request()->anyFilled(['company_id', 'template', 'search']))
                            Try adjusting your filters
                        @else
                            Start by creating your first note
                        @endif
                    </p>
                    <a href="{{ route('notes.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Create First Note
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($notes->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $notes->firstItem() }} to {{ $notes->lastItem() }} of {{ $notes->total() }} notes
                </div>
                {{ $notes->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
    @endif

    @push('styles')
    <style>
        .note-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border-left: 4px solid #4e73df;
        }
        
        .note-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
        }
        
        .note-content-preview {
            min-height: 80px;
        }
        
        .note-info {
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        
        .card-footer .btn {
            border-radius: 0.25rem;
        }
    </style>
    @endpush
</x-layout_dashboard>