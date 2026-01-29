<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Create New Note</h1>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Notes
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Note Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('notes.store') }}" method="POST">
                        @csrf
                        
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
                                                    {{ old('company_id', $prefilled['company_id'] ?? '') == $company->id ? 'selected' : '' }}>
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
                                           value="{{ old('template_name') }}"
                                           placeholder="e.g., Meeting Minutes, Follow-up, Call Summary">
                                    @error('template_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Use template names to categorize similar notes</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="content" class="form-label">Note Content *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="10" 
                                      placeholder="Enter your note content here..."
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Minimum 10 characters</small>
                        </div>

                        <div class="form-group">
                            <label for="meeting_ids" class="form-label">Link to Meetings (Optional)</label>
                            <select class="form-control @error('meeting_ids') is-invalid @enderror" 
                                    id="meeting_ids" 
                                    name="meeting_ids[]" 
                                    multiple>
                                <option value="">Select Meetings</option>
                                @foreach($meetings as $meeting)
                                    <option value="{{ $meeting->id }}" 
                                            {{ in_array($meeting->id, old('meeting_ids', $prefilled['meeting_id'] ? [$prefilled['meeting_id']] : [])) ? 'selected' : '' }}>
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
                                <i class="fas fa-save"></i> Save Note
                            </button>
                            
                            <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar with Tips -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Note Writing Tips</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-lightbulb"></i> Best Practices</h6>
                        <ul class="mb-0 small">
                            <li>Be specific and concise</li>
                            <li>Include action items when relevant</li>
                            <li>Add dates and deadlines</li>
                            <li>Use templates for recurring note types</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Templates</h6>
                        <p class="small mb-0">
                            Using template names helps organize similar notes and makes them easier to find later.
                        </p>
                    </div>

                    <div class="alert alert-success">
                        <h6><i class="fas fa-link"></i> Linking</h6>
                        <p class="small mb-0">
                            Link notes to companies and meetings to keep all related information in one place.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Templates -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Templates</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="loadTemplate('meeting')">
                            <i class="fas fa-calendar"></i> Meeting Notes
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadTemplate('call')">
                            <i class="fas fa-phone"></i> Call Summary
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="loadTemplate('followup')">
                            <i class="fas fa-arrow-right"></i> Follow-up
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="loadTemplate('todo')">
                            <i class="fas fa-tasks"></i> To-Do List
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function loadTemplate(type) {
            const templates = {
                'meeting': {
                    template_name: 'Meeting Notes',
                    content: `Meeting Date: [Date]
Attendees: [Names]
Agenda:
1. 
2. 
3. 

Discussion Points:
• 
• 
• 

Action Items:
1. [Task] - [Assignee] - [Deadline]
2. [Task] - [Assignee] - [Deadline]

Next Steps:`
                },
                'call': {
                    template_name: 'Call Summary',
                    content: `Call Date: [Date]
Call With: [Name/Company]
Purpose: [Purpose of Call]

Key Points Discussed:
1. 
2. 
3. 

Decisions Made:
• 
• 

Follow-up Actions:
1. 
2. 

Next Contact: [Date]`
                },
                'followup': {
                    template_name: 'Follow-up',
                    content: `Follow-up Date: [Date]
Regarding: [Subject]

Summary of Previous Interaction:
• 

Current Status:
• 

Next Steps:
1. 
2. 

Deadlines: [Date]

Notes:`
                },
                'todo': {
                    template_name: 'To-Do List',
                    content: `Date: [Date]
Priority: [High/Medium/Low]

Tasks:
☐ [Task 1] - [Deadline]
☐ [Task 2] - [Deadline]
☐ [Task 3] - [Deadline]

Completed:
✓ [Completed Task]

Notes:`
                }
            };
            
            if (templates[type]) {
                document.getElementById('template_name').value = templates[type].template_name;
                document.getElementById('content').value = templates[type].content;
            }
        }
    </script>
    @endpush
</x-layout_dashboard>