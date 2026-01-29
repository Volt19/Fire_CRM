<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-trash-restore text-warning mr-2"></i>Recycle Bin
        </h1>
        
        <div class="btn-group">
            @if($stats['total'] > 0)
                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#emptyTrashModal">
                    <i class="fas fa-broom mr-2"></i> Empty Trash
                </button>
            @endif
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total in Trash
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trash fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @foreach($stats['by_type'] as $type => $count)
            @if($count > 0)
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    {{ $data[$type]['config']['name'] }}
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $count }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="{{ $data[$type]['config']['icon'] }} fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>

    <!-- Main Content -->
    @if($stats['total'] > 0)
        @foreach($data as $type => $typeData)
            @if($typeData['items']->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="{{ $typeData['config']['icon'] }} mr-2"></i>
                        {{ $typeData['config']['name'] }} ({{ $typeData['items']->count() }})
                    </h6>
                    <div class="btn-group">
                        <form action="{{ route('trash.restore-all', $type) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" 
                                    onclick="return confirm('Restore all {{ strtolower($typeData['config']['name']) }}?')">
                                <i class="fas fa-undo-alt mr-1"></i> Restore All
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    @foreach($typeData['config']['columns'] as $column)
                                    <th>{{ ucfirst(str_replace('.', ' ', $column)) }}</th>
                                    @endforeach
                                    <th>Deleted At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($typeData['items'] as $item)
                                <tr class="@if($item->deleted_at->diffInDays(now()) > 30) table-danger @endif">
                                    @foreach($typeData['config']['columns'] as $column)
                                    <td>
                                        @php
                                            $value = data_get($item, $column);
                                            if ($value instanceof \Illuminate\Support\Carbon) {
                                                $value = $value->format('M j, Y');
                                            } elseif (is_numeric($value) && str_contains($column, 'value')) {
                                                $value = '$' . number_format($value, 2);
                                            } elseif (is_bool($value)) {
                                                $value = $value ? 'Yes' : 'No';
                                            }
                                        @endphp
                                        {{ $value ?? '-' }}
                                    </td>
                                    @endforeach
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ $item->deleted_at->format('M j, Y') }}
                                        </span>
                                        <small class="text-muted d-block">
                                            {{ $item->deleted_at->diffForHumans() }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <form action="{{ route('trash.restore', [$type, $item->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Restore">
                                                    <i class="fas fa-undo-alt"></i>
                                                </button>
                                            </form>
                                            
                                            <button type="button" class="btn btn-danger" 
                                                    data-toggle="modal" 
                                                    data-target="#deleteModal"
                                                    data-type="{{ $type }}"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name ?? $item->title ?? $item->email ?? 'Item #' . $item->id }}"
                                                    title="Delete Forever">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    @else
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-trash fa-5x text-muted mb-4"></i>
            </div>
            <h3 class="text-muted">Recycle Bin is Empty</h3>
            <p class="text-muted mb-4">Deleted items will appear here</p>
            <a href="{{ url()->previous() ?: route('dashboard.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left mr-2"></i> Go Back
            </a>
        </div>
    @endif

    <!-- Empty Trash Modal -->
    <div class="modal fade" id="emptyTrashModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Empty Trash
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Warning: This action cannot be undone!</h6>
                        <p class="mb-0">You are about to permanently delete <strong>{{ $stats['total'] }} items</strong> from the trash.</p>
                    </div>
                    <p>All deleted items will be permanently removed and cannot be recovered.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('trash.empty') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-broom mr-2"></i> Empty Trash Permanently
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Item Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Delete Forever
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Warning: This action cannot be undone!</h6>
                        <p>You are about to permanently delete:</p>
                        <h5 id="itemName" class="mb-0"></h5>
                    </div>
                    <p>This item will be completely removed from the database and cannot be recovered.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash-alt mr-2"></i> Delete Forever
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete modal handler
            $('#deleteModal').on('show.bs.modal', function (event) {
                const button = $(event.relatedTarget);
                const type = button.data('type');
                const id = button.data('id');
                const name = button.data('name');
                
                const modal = $(this);
                modal.find('#itemName').text(name);
                modal.find('#deleteForm').attr('action', `/trash/force-delete/${type}/${id}`);
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                $('.alert').fadeOut('slow');
            }, 5000);
            
            // Highlight old items (deleted more than 30 days ago)
            $('tr.table-danger').each(function() {
                $(this).find('td:last').prepend(
                    '<span class="badge badge-danger mr-2">Old</span>'
                );
            });
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .table-danger {
            background-color: rgba(220, 53, 69, 0.05);
        }
        
        .table-danger:hover {
            background-color: rgba(220, 53, 69, 0.1);
        }
        
        .btn-group .btn {
            border-radius: 0.25rem;
        }
        
        .btn-group .btn:not(:last-child) {
            margin-right: 0.25rem;
        }
        
        .card-header {
            background: linear-gradient(45deg, #f8f9fc, #e3e6f0);
        }
        
        .border-left-danger {
            border-left-color: #e74a3b !important;
        }
        
        .border-left-warning {
            border-left-color: #f6c23e !important;
        }
    </style>
    @endpush
</x-layout_dashboard>