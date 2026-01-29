@props([
    'data' => [],
    'columns' => [],
    'title' => 'Data Information',
    'emptyMessage' => 'No records found.',
    'striped' => true,
    'hover' => true,
    'bordered' => false,
])

<div class="card shadow mb-4">
    @if($title)
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ $title }}</h6>
        </div>
    @endif
    
    <div class="card-body">
        @if($data->count() > 0)
            <div class="table-responsive">
                <table class="table {{ $striped ? 'table-striped' : '' }} {{ $hover ? 'table-hover' : '' }} {{ $bordered ? 'table-bordered' : '' }}" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            @foreach($columns as $column)
                                <th>{{ is_array($column) ? ($column['label'] ?? $column['name']) : ucfirst(str_replace('_', ' ', $column)) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    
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
                                        } elseif (is_array($value)) {
                                            $value = implode(', ', $value);
                                        }
                                    @endphp
                                    <td>{!! $value ?? '-' !!}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($data->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $data->firstItem() }} - {{ $data->lastItem() }} of {{ $data->total() }} entries
                    </div>
                    {{ $data->links('pagination::bootstrap-4') }}
                </div>
            @endif
        @else
            <div class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Data Found</h5>
                <p class="text-muted">{{ $emptyMessage }}</p>
            </div>
        @endif
    </div>
</div>