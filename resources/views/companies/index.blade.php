<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Companies</h1>
        <a href="{{ route('companies.create') }}" class="btn btn-primary"> {{-- Fixed route --}}
            <i class="fas fa-plus"></i> Add Company
        </a>
    </div>

    <div class="alert alert-info">
        <strong>Debug Info:</strong><br>
        Total Companies: {{ $companies->total() }}<br>
        Current Page: {{ $companies->currentPage() }}<br>
        Showing: {{ $companies->count() }} records
    </div>

    <x-table :data="$companies" :columns="[
            'name',
            'industry', 
            'phone',
            ['name' => 'created_at', 'label' => 'Created Date']
        ]" :actions="['view', 'edit', 'delete']" routePrefix="companies" title="Companies" emptyMessage="No companies found." />
</x-layout_dashboard>
