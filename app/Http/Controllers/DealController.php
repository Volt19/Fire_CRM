<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $query = Deal::with(['company', 'creator']);
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // No stage filtering since we don't have stage column

        $deals = $query->latest()->paginate(12);

        // Get all statistics - use status instead of stage
        $totalDeals = Deal::count();
        $dealsByStatus = [
            'lead' => Deal::where('status', 'lead')->count(),
            'qualified' => Deal::where('status', 'qualified')->count(),
            'proposal' => Deal::where('status', 'proposal')->count(),
            'won' => Deal::where('status', 'won')->count(),
            'lost' => Deal::where('status', 'lost')->count(),
        ];

        return view('deals.index', compact('deals', 'totalDeals', 'dealsByStatus'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('deals.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'company_id' => 'required|exists:companies,id',
            'status' => 'required|in:lead,qualified,proposal', // Use status instead of stage
            'description' => 'nullable|string',
            'opened_at' => 'required|date',
        ]);

        $deal = Deal::create([
            'title' => $request->title,
            'value' => $request->value,
            'company_id' => $request->company_id,
            'created_by' => Auth::id(),
            'status' => $request->status, // Use status instead of stage
            'description' => $request->description,
            'opened_at' => $request->opened_at,
        ]);

        return redirect()->route('deals.index')
            ->with('success', 'Deal created successfully!');
    }

    public function show(Deal $deal)
    {
        $deal->load(['company', 'creator']);
        return view('deals.show', compact('deal'));
    }

    public function edit(Deal $deal)
    {
        $this->authorize('update', $deal);
        $companies = Company::orderBy('name')->get();
        return view('deals.edit', compact('deal', 'companies'));
    }

    public function update(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);
        $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'company_id' => 'required|exists:companies,id',
            'status' => 'required|in:lead,qualified,proposal,won,lost',
            'description' => 'nullable|string',
            'opened_at' => 'required|date',
        ]);

        $deal->update($request->all());

        return redirect()->route('deals.show', $deal->id)
            ->with('success', 'Deal updated successfully.');
    }

    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);
        $deal->delete();
        return redirect()->route('deals.index')
            ->with('success', 'Deal deleted successfully.');
    }
}