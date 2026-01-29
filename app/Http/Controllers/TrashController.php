<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TrashController extends Controller
{
    // Define which models are allowed to be managed here with display names
    protected $models = [
        'users' => [
            'class' => \App\Models\User::class,
            'name' => 'Users',
            'icon' => 'fas fa-users',
            'columns' => ['name', 'email', 'role']
        ],
        'companies' => [
            'class' => \App\Models\Company::class,
            'name' => 'Companies',
            'icon' => 'fas fa-building',
            'columns' => ['name', 'industry', 'phone']
        ],
        'contacts' => [
            'class' => \App\Models\Contact::class,
            'name' => 'Contacts',
            'icon' => 'fas fa-address-card',
            'columns' => ['name', 'email', 'phone']
        ],
        'deals' => [
            'class' => \App\Models\Deal::class,
            'name' => 'Deals',
            'icon' => 'fas fa-handshake',
            'columns' => ['title', 'value', 'status']
        ],
        'meetings' => [
            'class' => \App\Models\Meeting::class,
            'name' => 'Meetings',
            'icon' => 'fas fa-calendar',
            'columns' => ['scheduled_on', 'status', 'company.name']
        ],
        'notes' => [
            'class' => \App\Models\Note::class,
            'name' => 'Notes',
            'icon' => 'fas fa-sticky-note',
            'columns' => ['content', 'template_name', 'author.name']
        ],
    ];

    public function index()
    {
        $data = [];
        $stats = [
            'total' => 0,
            'by_type' => []
        ];

        foreach ($this->models as $key => $config) {
            $modelClass = $config['class'];
            $items = $modelClass::onlyTrashed()->latest('deleted_at')->get();

            $data[$key] = [
                'items' => $items,
                'config' => $config
            ];

            $count = $items->count();
            $stats['by_type'][$key] = $count;
            $stats['total'] += $count;
        }

        return view('trash.index', [
            'data' => $data,
            'stats' => $stats
        ]);
    }

    public function restore($type, $id)
    {
        if (!array_key_exists($type, $this->models)) {
            abort(404, 'Invalid model type');
        }

        $modelClass = $this->models[$type]['class'];
        $item = $modelClass::withTrashed()->findOrFail($id);

        // Check permissions
        if (!$this->canManageTrash()) {
            abort(403, 'You do not have permission to restore items');
        }

        $item->restore();

        $modelName = Str::singular($this->models[$type]['name']);

        return back()->with('success', [
            'title' => 'Item Restored',
            'message' => "{$modelName} '{$this->getItemName($item)}' has been restored successfully!"
        ]);
    }

    public function forceDelete($type, $id)
    {
        if (!array_key_exists($type, $this->models)) {
            abort(404, 'Invalid model type');
        }

        $modelClass = $this->models[$type]['class'];
        $item = $modelClass::withTrashed()->findOrFail($id);

        // Check permissions
        if (!$this->canManageTrash()) {
            abort(403, 'You do not have permission to permanently delete items');
        }

        $itemName = $this->getItemName($item);
        $modelName = Str::singular($this->models[$type]['name']);

        $item->forceDelete();

        return back()->with('success', [
            'title' => 'Item Permanently Deleted',
            'message' => "{$modelName} '{$itemName}' has been permanently deleted."
        ]);
    }

    public function emptyTrash()
    {
        if (!$this->canManageTrash()) {
            abort(403, 'You do not have permission to empty the trash');
        }

        $deletedCount = 0;

        foreach ($this->models as $config) {
            $modelClass = $config['class'];
            $count = $modelClass::onlyTrashed()->forceDelete();
            $deletedCount += $count;
        }

        return back()->with('success', [
            'title' => 'Trash Emptied',
            'message' => "All {$deletedCount} items have been permanently deleted from the trash."
        ]);
    }

    public function restoreAll($type)
    {
        if (!array_key_exists($type, $this->models)) {
            abort(404, 'Invalid model type');
        }

        if (!$this->canManageTrash()) {
            abort(403, 'You do not have permission to restore items');
        }

        $modelClass = $this->models[$type]['class'];
        $items = $modelClass::onlyTrashed()->get();
        $count = $items->count();

        foreach ($items as $item) {
            $item->restore();
        }

        return back()->with('success', [
            'title' => 'All Items Restored',
            'message' => "All {$count} {$this->models[$type]['name']} have been restored."
        ]);
    }

    /**
     * Check if user can manage trash
     */
    private function canManageTrash()
    {
        $user = Auth::user();
        return $user && in_array($user->role, ['admin', 'manager']);
    }

    /**
     * Get display name for an item
     */
    private function getItemName($item)
    {
        if (isset($item->name)) return $item->name;
        if (isset($item->title)) return Str::limit($item->title, 30);
        if (isset($item->email)) return $item->email;
        if (isset($item->content)) return Str::limit(strip_tags($item->content), 30);
        return 'Item #' . $item->id;
    }
}
