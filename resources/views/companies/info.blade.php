<x-layout_dashboard>
<x-table_info 
    :data="$companies"
    :columns="['name', 'industry', 'phone', 'created_at']"
    title="Companies Information"
    routePrefix="companies"
/>
</x-layout_dashboard>
