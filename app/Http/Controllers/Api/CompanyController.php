<?php
namespace App\Http\Controllers\Api;
use App\Models\Company;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;

class CompanyController extends ApiController
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Company::class);

        $query = Company::withCount(['contacts', 'deals', 'meetings', 'notes']);

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('industry', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        // Filter by industry
        if ($request->has('industry')) {
            $query->where('industry', $request->industry);
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate
        $companies = $query->paginate($request->get('per_page', 15));

        return $this->success([
            'data' => CompanyResource::collection($companies),
            'meta' => [
                'current_page' => $companies->currentPage(),
                'last_page' => $companies->lastPage(),
                'per_page' => $companies->perPage(),
                'total' => $companies->total(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Company::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:companies',
            'industry' => 'nullable|string|max:255',
            'site_url' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
        ]);

        $company = Company::create($validated);

        return $this->success(
            new CompanyResource($company),
            'Company created successfully',
            201
        );
    }

    public function show(Company $company)
    {
        $this->authorize('view', $company);

        $company->load(['contacts', 'deals', 'meetings', 'notes']);

        return $this->success(new CompanyResource($company));
    }

    public function update(Request $request, Company $company)
    {
        $this->authorize('update', $company);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:companies,name,' . $company->id,
            'industry' => 'nullable|string|max:255',
            'site_url' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
        ]);

        $company->update($validated);

        return $this->success(
            new CompanyResource($company),
            'Company updated successfully'
        );
    }

    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);

        if ($company->contacts()->exists() || $company->deals()->exists() || $company->meetings()->exists()) {
            return $this->error('Cannot delete company with existing contacts, deals, or meetings', 422);
        }

        $company->delete();

        return $this->success(null, 'Company deleted successfully');
    }

    public function relationships(Company $company, Request $request)
    {
        $this->authorize('view', $company);

        $type = $request->get('type', 'all');
        $perPage = $request->get('per_page', 10);

        $data = [];

        if (in_array($type, ['all', 'contacts'])) {
            $data['contacts'] = $company->contacts()->paginate($perPage);
        }

        if (in_array($type, ['all', 'deals'])) {
            $data['deals'] = $company->deals()->paginate($perPage);
        }

        if (in_array($type, ['all', 'meetings'])) {
            $data['meetings'] = $company->meetings()->paginate($perPage);
        }

        if (in_array($type, ['all', 'notes'])) {
            $data['notes'] = $company->notes()->paginate($perPage);
        }

        return $this->success($data);
    }
}