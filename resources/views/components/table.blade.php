@props([
    'data' => [],
    'columns' => [],
    'actions' => ['view', 'edit', 'delete'],
    'routePrefix' => null,
    'title' => 'Data Table',
    'emptyMessage' => 'No records found.',
    'withFooter' => true,
    'searchable' => true,
])

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">{{ $title }}</h6>

        @if($searchable && $data->count() > 0)
        <div class="d-flex">
            <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Search...">
        </div>
        @endif
    </div>

    <div class="card-body">
        @if($data->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        @foreach($columns as $column)
                        <th>{{ is_array($column) ? ($column['label'] ?? $column['name']) : ucfirst(str_replace('_', ' ', $column)) }}</th>
                        @endforeach

                        @if(!empty($actions))
                        <th>Actions</th>
                        @endif
                    </tr>
                </thead>

                @if($withFooter)
                <tfoot>
                    <tr>
                        @foreach($columns as $column)
                        <th>{{ is_array($column) ? ($column['label'] ?? $column['name']) : ucfirst(str_replace('_', ' ', $column)) }}</th>
                        @endforeach

                        @if(!empty($actions))
                        <th>Actions</th>
                        @endif
                    </tr>
                </tfoot>
                @endif

                <tbody>
                    @foreach($data as $item)
                    <tr>
                        @foreach($columns as $column)
                        @php
                        $columnName = is_array($column) ? $column['name'] : $column;
                        $value = data_get($item, $columnName);

                        // Format value based on column type
                        if (is_array($column) && isset($column['format'])) {
                            $value = $column['format']($value, $item);
                        } elseif ($value instanceof \Illuminate\Support\Carbon) {
                            $value = $value->format('M j, Y');
                        } elseif (is_bool($value)) {
                            $value = $value ? 'Yes' : 'No';
                        } elseif (is_numeric($value) && str_contains($columnName, 'count')) {
                            $value = number_format($value);
                        } elseif (is_numeric($value) && str_contains($columnName, 'value')) {
                            $value = '$' . number_format($value, 2);
                        }
                        @endphp
                        <td>{!! $value ?? '-' !!}</td>
                        @endforeach

                        @if(!empty($actions))
                        <td>
                            <div class="btn-group btn-group-sm">
                                @if(in_array('view', $actions))
                                <a href="{{ route($routePrefix . '.show', $item->id) }}"
                                   class="btn btn-info btn-sm"
                                   title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @endif

                                @if(in_array('edit', $actions))
                                <a href="{{ route($routePrefix . '.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif

                                @if(in_array('delete', $actions))
                                <form method="POST" 
                                      action="{{ route($routePrefix . '.destroy', $item->id) }}" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- FIX: Check if data is paginated before calling hasPages() --}}
        @if(method_exists($data, 'hasPages') && $data->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries
            </div>
            {{ $data->links('pagination::bootstrap-4') }}
        </div>
        @endif
        @else
        <div class="text-center py-4">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Data Found</h5>
            <p class="text-muted">{!! $emptyMessage !!}</p>
            @if(route($routePrefix . '.create'))
            <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary mt-2">
                <i class="fas fa-plus"></i> Create First Record
            </a>
            @endif
        </div>
        @endif
    </div>
</div>

@if($searchable && $data->count() > 0)
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('tableSearch');
        if (searchInput) {
            const table = document.querySelector('table');
            const rows = table.querySelectorAll('tbody tr');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
    });
</script>
@endpush
@endif