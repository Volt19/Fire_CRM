<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Meeting Details</h1>
        <div class="btn-group">
            <a href="{{ route('meetings.edit', $meeting->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Meeting
            </a>
            <a href="{{ route('meetings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Meetings
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Meeting Information</h6>
                    <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }} badge-pill">
                        {{ ucfirst($meeting->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Scheduled Date:</th>
                                    <td>
                                        <i class="fas fa-calendar text-primary mr-2"></i>
                                        {{ $meeting->scheduled_on->format('l, F j, Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Time:</th>
                                    <td>
                                        <i class="fas fa-clock text-primary mr-2"></i>
                                        {{ $meeting->scheduled_on->format('g:i A') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Company:</th>
                                    <td>
                                        <i class="fas fa-building text-primary mr-2"></i>
                                        <a href="{{ route('companies.show', $meeting->company->id) }}" class="text-primary">
                                            {{ $meeting->company->name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Contact:</th>
                                    <td>
                                        @if($meeting->contact)
                                        <i class="fas fa-user text-primary mr-2"></i>
                                        <a href="{{ route('contacts.show', $meeting->contact->id) }}" class="text-primary">
                                            {{ $meeting->contact->name }}
                                        </a>
                                        @else
                                        <span class="text-muted">No contact assigned</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Status:</th>
                                    <td>
                                        <span class="badge badge-{{ $meeting->status == 'scheduled' ? 'warning' : ($meeting->status == 'done' ? 'success' : 'danger') }}">
                                            {{ ucfirst($meeting->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created By:</th>
                                    <td>
                                        <i class="fas fa-user-cog text-primary mr-2"></i>
                                        {{ $meeting->creator->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>
                                        <i class="fas fa-calendar-plus text-primary mr-2"></i>
                                        {{ $meeting->created_at->format('M j, Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>
                                        <i class="fas fa-edit text-primary mr-2"></i>
                                        {{ $meeting->updated_at->format('M j, Y') }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($meeting->notes)
                    <div class="mt-4">
                        <h6 class="font-weight-bold text-primary">
                            <i class="fas fa-sticky-note mr-2"></i>Meeting Notes
                        </h6>
                        <div class="bg-light p-3 rounded">
                            {{ $meeting->notes }}
                        </div>
                    </div>
                    @endif

                    @if($meeting->reminder_at)
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-bell mr-1"></i>
                            Reminder set for {{ $meeting->reminder_at->format('M j, Y g:i A') }}
                        </small>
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
                        @if($meeting->status == 'scheduled')
                        <form action="{{ route('meetings.update', $meeting->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="done">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Mark as Completed
                            </button>
                        </form>

                        <form action="{{ route('meetings.update', $meeting->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times"></i> Cancel Meeting
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('meetings.edit', $meeting->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Meeting
                        </a>

                        @if($meeting->company)
                        <a href="{{ route('meetings.create', ['company_id' => $meeting->company->id]) }}" class="btn btn-info">
                            <i class="fas fa-calendar-plus"></i> New Meeting with {{ $meeting->company->name }}
                        </a>
                        @endif

                        <form action="{{ route('meetings.destroy', $meeting->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this meeting? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Delete Meeting
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Meeting Countdown Card -->
            @if($meeting->status == 'scheduled')
            <div class="card shadow mb-4 border-left-warning">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-clock mr-2"></i>Upcoming Meeting
                        </hh6>
                </div>
                <div class="card-body">
                    @php
                    $now = now();
                    $meetingTime = $meeting->scheduled_on;
                    $diff = $now->diff($meetingTime);
                    @endphp
                    <div class="text-center">
                        @if($meetingTime->isFuture())
                        <h5 class="text-warning">In {{ $diff->days }} days, {{ $diff->h }} hours</h5>
                        <small class="text-muted">
                            {{ $meetingTime->diffForHumans() }}
                        </small>
                        @else
                        <h5 class="text-danger">Meeting time passed</h5>
                        <small class="text-muted">
                            {{ $meetingTime->diffForHumans() }}
                        </small>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

 <style>
    .note-timeline { position: relative; padding: 20px 0; list-style: none; }
    .note-timeline:before { content: ''; position: absolute; top: 0; bottom: 0; width: 2px; background: #e3e6f0; left: 31px; margin: 0; }
    .note-item { position: relative; margin-bottom: 25px; padding-left: 60px; }
    .note-badge { width: 40px; height: 40px; position: absolute; left: 12px; background: #fff; border: 2px solid #4e73df; border-radius: 50%; text-align: center; line-height: 38px; z-index: 1; color: #4e73df; }
    .note-content-card { border: 1px solid #e3e6f0; border-radius: 0.75rem; background: #fff; transition: all 0.2s; }
    .note-content-card:hover { border-color: #bac8f3; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
    .note-meta { font-size: 0.8rem; color: #858796; }
</style>

<div class="row">
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4 border-0 rounded-lg">
            <div class="card-header py-3 bg-success text-white rounded-top">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-pen-fancy mr-2"></i>Quick Note
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('notes.store') }}" method="POST" id="quickNoteForm">
                    @csrf
                    <input type="hidden" name="meeting_ids[]" value="{{ $meeting->id }}">

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark">CONTENT</label>
                        <textarea class="form-control bg-light @error('content') is-invalid @enderror" 
                                  name="content" rows="4" 
                                  placeholder="Write something important..." required>{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark">TEMPLATE</label>
                        <input type="text" class="form-control bg-light form-control-sm" 
                               name="template_name" value="{{ old('template_name') }}" 
                               placeholder="e.g. Follow-up">
                    </div>

                    <div class="form-group mb-4">
                        <label class="small font-weight-bold text-dark">LINKED COMPANY</label>
                        <select class="form-control bg-light form-control-sm" name="company_id">
                            <option value="">None</option>
                            @foreach(\App\Models\Company::orderBy('name')->get() as $company)
                                <option value="{{ $company->id }}" {{ old('company_id', $meeting->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success btn-block shadow-sm">
                        <i class="fas fa-save mr-1"></i> Save Note
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 font-weight-bold text-primary text-uppercase">
                    <i class="fas fa-stream mr-2"></i>Meeting Activity
                </h6>
                <span class="badge badge-primary badge-pill">{{ $notes->count() ?? 0 }} Notes</span>
            </div>
            <div class="card-body">
                @if(isset($notes) && $notes->count() > 0)
                    <div class="note-timeline">
                        @foreach($notes as $note)
                            <div class="note-item">
                                <div class="note-badge shadow-sm">
                                    <i class="fas fa-comment-alt"></i>
                                </div>
                                <div class="note-content-card p-3 shadow-sm">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="font-weight-bold text-dark">{{ $note->author->name ?? 'System' }}</span>
                                        <div class="dropdown no-arrow">
                                            <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                                                <a class="dropdown-item" href="{{ route('notes.edit', $note->id) }}"><i class="fas fa-edit mr-2"></i>Edit</a>
                                                <a class="dropdown-item text-danger" href="#"><i class="fas fa-trash mr-2"></i>Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-gray-800 mb-2">{{ $note->content }}</p>
                                    <div class="note-meta d-flex justify-content-between align-items-center border-top pt-2">
                                        <span><i class="far fa-clock mr-1"></i>{{ $note->created_at->diffForHumans() }}</span>
                                        @if($note->template_name)
                                            <span class="badge badge-light border text-uppercase">{{ $note->template_name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">
                        {{ $notes->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-sticky-note mr-2"></i>
                        <h5 class="text-gray-500">No notes yet</h5>
                        <p class="small text-gray-400">Use the form on the left to add your first meeting note.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('quickNoteForm').reset();
    }
</script>
</x-layout_dashboard>
