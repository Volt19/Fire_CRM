<?php

namespace App\Http\Controllers\Api;

use App\Models\Contact;
use App\Models\Company;
use App\Http\Resources\ContactResource;
use Illuminate\Http\Request;

class ContactController extends ApiController
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Contact::class);

        $query = Contact::with('company');

        // Filter by company
        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        // Sort
        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate
        $contacts = $query->paginate($request->get('per_page', 15));

        return $this->success([
            'data' => ContactResource::collection($contacts),
            'meta' => [
                'current_page' => $contacts->currentPage(),
                'last_page' => $contacts->lastPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Contact::class);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:contacts,email',
            'phone' => 'nullable|string|max:20',
        ]);

        $contact = Contact::create($validated);
        $contact->load('company');

        return $this->success(
            new ContactResource($contact),
            'Contact created successfully',
            201
        );
    }

    public function show(Contact $contact)
    {
        $this->authorize('view', $contact);

        $contact->load(['company', 'meetings', 'authoredNotes']);

        return $this->success(new ContactResource($contact));
    }

    public function update(Request $request, Contact $contact)
    {
        $this->authorize('update', $contact);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:contacts,email,' . $contact->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $contact->update($validated);
        $contact->load('company');

        return $this->success(
            new ContactResource($contact),
            'Contact updated successfully'
        );
    }

    public function destroy(Contact $contact)
    {
        $this->authorize('delete', $contact);

        $contact->delete();

        return $this->success(null, 'Contact deleted successfully');
    }
}