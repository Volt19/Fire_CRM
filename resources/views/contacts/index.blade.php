<x-layout_dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Contacts</h1>
        <a href="{{ route('contacts.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Add Contact
        </a>
    </div>

    <x-table 
        :data="$contacts"
        :columns="[
            'name',
            'email', 
            'phone',
            ['name' => 'company.name', 'label' => 'Company'],
            ['name' => 'created_at', 'label' => 'Created Date']
        ]"
        :actions="['view', 'edit', 'delete']"
        routePrefix="contacts"
        title="Contacts"
        emptyMessage="No contacts found."
    />
</x-layout_dashboard>