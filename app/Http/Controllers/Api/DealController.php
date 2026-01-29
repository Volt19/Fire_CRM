<?php

namespace App\Http\Controllers\Api;

use App\Models\Deal;
use App\Models\Company;
use App\Http\Resources\DealResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealController extends ApiController
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Deal::class);

        $query = Deal::with(['company', 'creator']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by company
        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('created_by', $request->user_id);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate
        $deals = $query->paginate($request->get('per_page', 12));

        // Stats
        $stats = [
            'total' => Deal::count(),
            'lead' => Deal::where('status', 'lead')->count(),
            'qualified' => Deal::where('status', 'qualified')->count(),
            'proposal' => Deal::where('status', 'proposal')->count(),
            'won' => Deal::where('status', 'won')->count(),
            'lost' => Deal::where('status', 'lost')->count(),
            'total_value' => Deal::sum('value'),
            'won_value' => Deal::where('status', 'won')->sum('value'),
        ];

        return $this->success([
            'data' => DealResource::collection($deals),
            'meta' => [
                'current_page' => $deals->currentPage(),
                'last_page' => $deals->lastPage(),
                'per_page' => $deals->perPage(),
                'total' => $deals->total(),
            ],
            'stats' => $stats
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Deal::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'company_id' => 'required|exists:companies,id',
            'status' => 'required|in:lead,qualified,proposal',
            'description' => 'nullable|string',
            'opened_at' => 'required|date',
        ]);

        $deal = Deal::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        $deal->load(['company', 'creator']);

        return $this->success(
            new DealResource($deal),
            'Deal created successfully',
            201
        );
    }

    public function show(Deal $deal)
    {
        $this->authorize('view', $deal);

        $deal->load(['company', 'creator', 'stages']);

        return $this->success(new DealResource($deal));
    }

    public function update(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'company_id' => 'required|exists:companies,id',
            'status' => 'required|in:lead,qualified,proposal,won,lost',
            'description' => 'nullable|string',
            'opened_at' => 'required|date',
            'closed_at' => 'nullable|date',
        ]);

        $deal->update($validated);
        $deal->load(['company', 'creator']);

        return $this->success(
            new DealResource($deal),
            'Deal updated successfully'
        );
    }

    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);

        $deal->delete();

        return $this->success(null, 'Deal deleted successfully');
    }

    public function close(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);

        $request->validate([
            'status' => 'required|in:won,lost',
            'closed_at' => 'nullable|date',
        ]);

        $deal->update([
            'status' => $request->status,
            'closed_at' => $request->closed_at ?? now(),
        ]);

        return $this->success(
            new DealResource($deal),
            'Deal closed successfully'
        );
    }
}