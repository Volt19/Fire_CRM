<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Note</h1>
        <a href="{{ route('notes.show', $note->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Note
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Note Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('notes.update', $note->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_id" class="form-label">Company (Optional)</label>
                                    <select class="form-control @error('company_id') is-invalid @enderror" 
                                            id="company_id" 
                                            name="company_id">
                                        <option value="">Select Company</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" 
                                                    {{ old('company_id', $note->company_id) == $company->id ? 'selected' : '' }}>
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
                                    <label for="template_name" class="form-label">Template Name (Optional)</label>
                                    <input type="text" 
                                           class="form-control @error('template_name') is-invalid @enderror" 
                                           id="template_name" 
                                           name="template_name" 
                                           value="{{ old('template_name', $note->template_name) }}"
                                           placeholder="e.g., Meeting Minutes, Follow-up, Call Summary">
                                    @error('template_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="content" class="form-label">Note Content *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="10" 
                                      required>{{ old('content', $note->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="meeting_ids" class="form-label">Link to Meetings</label>
                            <select class="form-control @error('meeting_ids') is-invalid @enderror" 
                                    id="meeting_ids" 
                                    name="meeting_ids[]" 
                                    multiple>
                                <option value="">Select Meetings</option>
                                @foreach($meetings as $meeting)
                                    <option value="{{ $meeting->id }}" 
                                            {{ in_array($meeting->id, old('meeting_ids', $note->meetings->pluck('id')->toArray())) ? 'selected' : '' }}>
                                        {{ $meeting->company->name }} - {{ $meeting->scheduled_on->format('M j, Y') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('meeting_ids')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple meetings</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Note
                            </button>
                            
                            <button type="button" class="btn btn-danger" 
                                    onclick="if(confirm('Are you sure you want to delete this note?')) { document.getElementById('delete-form').submit(); }">
                                <i class="fas fa-trash"></i> Delete Note
                            </button>
                        </div>
                    </form>

                    <!-- Delete Form -->
                    <form id="delete-form" action="{{ route('notes.destroy', $note->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar with Note Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Note Information</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Current Details</h6>
                        <p class="small mb-1">
                            <strong>Created:</strong> {{ $note->created_at->format('M j, Y g:i A') }}
                        </p>
                        <p class="small mb-1">
                            <strong>Author:</strong> {{ $note->author->name }}
                        </p>
                        <p class="small mb-1">
                            <strong>Company:</strong> {{ $note->company->name ?? 'None' }}
                        </p>
                        <p class="small mb-0">
                            <strong>Last Updated:</strong> {{ $note->updated_at->format('M j, Y g:i A') }}
                        </p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Editing Notes</h6>
                        <p class="small mb-0">
                            Changes to notes are tracked. Make sure to save your changes.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Linked Meetings -->
            @if($note->meetings->count() > 0)
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar mr-2"></i>Currently Linked Meetings
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($note->meetings as $meeting)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">{{ $meeting->scheduled_on->format('M j') }}</small>
                                <div>{{ $meeting->company->name }}</div>
                            </div>
                            <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }}">
                                {{ ucfirst($meeting->status) }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-layout_dashboard>