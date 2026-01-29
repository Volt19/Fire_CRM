<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Note Templates</h1>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Notes
        </a>
    </div>

    <!-- Template Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body py-3">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h4 class="text-primary mb-0">{{ $templates->count() }}</h4>
                            <small class="text-muted">Templates</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-success mb-0">{{ $templateNotes->sum(function($notes) { return $notes->count(); }) }}</h4>
                            <small class="text-muted">Total Notes</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-info mb-0">{{ $templateNotes->max(function($notes) { return $notes->count(); }) }}</h4>
                            <small class="text-muted">Most Used Template</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-warning mb-0">{{ $templateNotes->min(function($notes) { return $notes->count(); }) }}</h4>
                            <small class="text-muted">Least Used Template</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Templates Grid -->
    <div class="row">
        @if($templates->count() > 0)
            @foreach($templates as $template)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card template-card shadow-sm">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-file-alt mr-2"></i>
                            {{ $template }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="h2 text-info">{{ $templateNotes[$template]->count() }}</div>
                            <small class="text-muted">Notes</small>
                        </div>
                        
                        @if($templateNotes[$template]->count() > 0)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">Recent Notes:</small>
                            <div class="list-group list-group-flush">
                                @foreach($templateNotes[$template]->take(3) as $note)
                                <a href="{{ route('notes.show', $note->id) }}" 
                                   class="list-group-item list-group-item-action border-0 px-0 py-2">
                                    <div class="d-flex justify-content-between">
                                        <small class="text-truncate">{{ Str::limit($note->content, 50) }}</small>
                                        <small class="text-muted">{{ $note->created_at->format('M j') }}</small>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-grid">
                            <a href="{{ route('notes.index', ['template' => $template]) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-search"></i> View All {{ $template }} Notes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">No Templates Found</h3>
                    <p class="text-muted mb-4">Create notes with template names to organize them.</p>
                    <a href="{{ route('notes.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Create First Note with Template
                    </a>
                </div>
            </div>
        @endif
    </div>

    @push('styles')
    <style>
        .template-card {
            transition: transform 0.2s;
        }
        
        .template-card:hover {
            transform: translateY(-2px);
        }
        
        .list-group-item:hover {
            background-color: #f8f9fa;
        }
    </style>
    @endpush
</x-layout_dashboard>