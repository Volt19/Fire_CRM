<?php

namespace App\Http\Controllers\Api;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Meeting;
use App\Models\Note;
use Illuminate\Http\Request;

class SearchController extends ApiController
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
            'types' => 'nullable|array',
            'types.*' => 'in:companies,contacts,deals,meetings,notes',
        ]);

        $searchTerm = $request->q;
        $types = $request->get('types', ['companies', 'contacts', 'deals', 'meetings', 'notes']);
        $limit = $request->get('limit', 5);

        $results = [];

        if (in_array('companies', $types)) {
            $results['companies'] = Company::where('name', 'like', "%{$searchTerm}%")
                ->orWhere('industry', 'like', "%{$searchTerm}%")
                ->orWhere('phone', 'like', "%{$searchTerm}%")
                ->limit($limit)
                ->get();
        }

        if (in_array('contacts', $types)) {
            $results['contacts'] = Contact::with('company')
                ->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhere('phone', 'like', "%{$searchTerm}%")
                ->limit($limit)
                ->get();
        }

        if (in_array('deals', $types)) {
            $results['deals'] = Deal::with('company')
                ->where('title', 'like', "%{$searchTerm}%")
                ->orWhere('description', 'like', "%{$searchTerm}%")
                ->limit($limit)
                ->get();
        }

        if (in_array('meetings', $types)) {
            $results['meetings'] = Meeting::with(['company', 'contact'])
                ->where('notes', 'like', "%{$searchTerm}%")
                ->limit($limit)
                ->get();
        }

        if (in_array('notes', $types)) {
            $results['notes'] = Note::with(['company', 'author'])
                ->where('content', 'like', "%{$searchTerm}%")
                ->orWhere('template_name', 'like', "%{$searchTerm}%")
                ->limit($limit)
                ->get();
        }

        // Count totals
        $counts = [];
        foreach ($results as $type => $items) {
            $counts[$type] = $items->count();
        }

        return $this->success([
            'results' => $results,
            'counts' => $counts,
            'search_term' => $searchTerm,
        ]);
    }
}