<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrashController extends ApiController
{
    protected $models = [
        'companies' => \App\Models\Company::class,
        'contacts' => \App\Models\Contact::class,
        'deals' => \App\Models\Deal::class,
        'meetings' => \App\Models\Meeting::class,
        'notes' => \App\Models\Note::class,
        'users' => \App\Models\User::class,
    ];

    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        $data = [];
        $stats = ['total' => 0];

        foreach ($this->models as $key => $modelClass) {
            $items = $modelClass::onlyTrashed()
                ->latest('deleted_at')
                ->get();

            $count = $items->count();
            $data[$key] = [
                'count' => $count,
                'items' => $items,
            ];
            $stats['total'] += $count;
            $stats[$key] = $count;
        }

        return $this->success([
            'data' => $data,
            'stats' => $stats,
        ]);
    }

    public function restore($model, $id)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        if (!array_key_exists($model, $this->models)) {
            return $this->notFound('Model type not found');
        }

        $modelClass = $this->models[$model];
        $item = $modelClass::withTrashed()->find($id);

        if (!$item) {
            return $this->notFound('Item not found');
        }

        $item->restore();

        return $this->success(null, ucfirst($model) . ' restored successfully');
    }

    public function destroy($model, $id)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        if (!array_key_exists($model, $this->models)) {
            return $this->notFound('Model type not found');
        }

        $modelClass = $this->models[$model];
        $item = $modelClass::withTrashed()->find($id);

        if (!$item) {
            return $this->notFound('Item not found');
        }

        $item->forceDelete();

        return $this->success(null, ucfirst($model) . ' permanently deleted');
    }

    public function empty(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        $deletedCount = 0;

        foreach ($this->models as $modelClass) {
            $items = $modelClass::onlyTrashed()->get();
            foreach ($items as $item) {
                $item->forceDelete();
                $deletedCount++;
            }
        }

        return $this->success([
            'deleted_count' => $deletedCount
        ], 'Trash emptied successfully');
    }
}