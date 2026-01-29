<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount(['contacts', 'deals', 'meetings'])
            ->with('contacts') // Preload first few contacts for display
            ->latest()
            ->paginate(10);

        return view('companies.index', compact('companies'));
    }

    public function info()
    {
        $companies = Company::withCount(['contacts', 'deals', 'meetings'])
            ->latest()
            ->paginate(10);

        return view('companies.info', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:companies',
            'industry' => 'nullable|string|max:255',
            'site_url' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',

            // Contact fields
            'contact_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'add_contact' => 'nullable|boolean',
        ]);

        // Create the company
        $company = Company::create([
            'name' => $validated['name'],
            'industry' => $validated['industry'] ?? null,
            'site_url' => $validated['site_url'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        // Create contact if requested and contact name is provided
        if ($request->boolean('add_contact') && !empty($validated['contact_name'])) {
            Contact::create([
                'company_id' => $company->id,
                'name' => $validated['contact_name'],
                'email' => $validated['contact_email'] ?? null,
                'phone' => $validated['contact_phone'] ?? null,
            ]);
        }

        return redirect()->route('companies.index')
            ->with('success', 'Company created successfully!');
    }

    public function show(Company $company)
    {
        // Load relationships with PAGINATION, not regular collections
        $company->load(['contacts', 'deals', 'meetings', 'notes']);

        // If you need pagination for related models, load them separately
        $contacts = $company->contacts()->paginate(10);
        $deals = $company->deals()->paginate(10);
        $meetings = $company->meetings()->paginate(10);
        $notes = $company->notes()->paginate(10);

        return view('companies.show', compact('company', 'contacts', 'deals', 'meetings', 'notes'));
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies')->ignore($company->id)
            ],
            'industry' => 'nullable|string|max:255',
            'site_url' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
        ]);

        $company->update($validated);

        return redirect()->route('companies.show', $company->id)
            ->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        // Optional: Add authorization check
        // $this->authorize('delete', $company);

        // Optional: Check if company has related records before deletion
        if ($company->contacts()->exists() || $company->deals()->exists() || $company->meetings()->exists()) {
            return redirect()->back()
                ->with('warning', 'Cannot delete company with existing contacts, deals, or meetings. Please remove all related records first.');
        }

        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully.');
    }

    /**
     * Force delete for soft-deleted companies (if using soft deletes)
     */
    public function forceDestroy($id)
    {
        $company = Company::withTrashed()->findOrFail($id);

        // Add authorization if needed
        // $this->authorize('forceDelete', $company);

        $company->forceDelete();

        return redirect()->route('companies.index')
            ->with('success', 'Company permanently deleted.');
    }

    /**
     * Restore soft-deleted company
     */
    public function restore($id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();

        return redirect()->route('companies.show', $company->id)
            ->with('success', 'Company restored successfully.');
    }
}
