<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Api;

use App\Http\Controllers\{
    Auth\LoginController,
    CompanyController,
    UserController,
    ContactController,
    DealController,
    MeetingController,
    DashboardController,
    NoteController,
    ProfileController,
    TrashController
};

// ==================== 1. PUBLIC ROUTES ====================
Route::name('public.')->group(function () {
    Route::get('/', fn() => view('welcome'))->name('home');
    Route::get('/welcome', fn() => view('welcome'))->name('welcome');
    Route::get('/404', fn() => view('404'))->name('404');
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
});

// Default Laravel Auth Routes (Login, Logout, Register, etc.)
Auth::routes();

// ==================== 2. PROTECTED ROUTES (Require Login) ====================
Route::middleware(['auth'])->group(function () {

    // --- COMMON ACCESS (Any Logged In User) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/notifications', fn() => view('notifications.index'))->name('notifications.index');
    Route::get('/activities', fn() => view('activities.index'))->name('activities.index');

    // Global search logic (Moved inside auth for security)
    Route::get('/search', function (Request $request) {
        $query = $request->get('q');
        if (!$query) return redirect()->back()->with('info', 'Please enter a search term.');

        $companies = \App\Models\Company::where('name', 'like', "%{$query}%")->orWhere('industry', 'like', "%{$query}%")->limit(10)->get();
        $contacts = \App\Models\Contact::where('name', 'like', "%{$query}%")->orWhere('email', 'like', "%{$query}%")->limit(10)->get();
        $deals = \App\Models\Deal::where('title', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%")->limit(10)->get();

        return view('search.results', compact('query', 'companies', 'contacts', 'deals'));
    })->name('global.search');

    // Profile & Settings
    Route::name('profile.')->group(function () {
        Route::get('/profile', [ProfileController::class, 'index'])->name('index');
        Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('settings');
        Route::put('/profile', [ProfileController::class, 'update'])->name('update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    });

    // --- CRM OPERATIONS (Admin, Manager, Sales) ---
    Route::middleware(['role:admin,manager,sales'])->group(function () {

        // Company Routes
        Route::name('companies.')->group(function () {
            Route::get('/companies', [CompanyController::class, 'index'])->name('index');
            Route::get('/companies/create', [CompanyController::class, 'create'])->name('create');
            Route::post('/companies', [CompanyController::class, 'store'])->name('store');
            Route::get('/companies/{company}/show', [CompanyController::class, 'show'])->name('show');
            Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('edit');
            Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('update');
            Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('destroy');
        });

        // Contact Routes
        Route::name('contacts.')->group(function () {
            Route::get('/contacts', [ContactController::class, 'index'])->name('index');
            Route::get('/contacts/create', [ContactController::class, 'create'])->name('create');
            Route::post('/contacts', [ContactController::class, 'store'])->name('store');
            Route::get('/contacts/{contact}/show', [ContactController::class, 'show'])->name('show');
            Route::get('/contacts/{contact}/edit', [ContactController::class, 'edit'])->name('edit');
            Route::put('/contacts/{contact}', [ContactController::class, 'update'])->name('update');
            Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('destroy');
        });

        // Deal Routes
        Route::name('deals.')->group(function () {
            Route::get('/deals', [DealController::class, 'index'])->name('index');
            Route::get('/deals/create', [DealController::class, 'create'])->name('create');
            Route::post('/deals', [DealController::class, 'store'])->name('store');
            Route::get('/deals/{deal}', [DealController::class, 'show'])->name('show');
            Route::get('/deals/{deal}/edit', [DealController::class, 'edit'])->name('edit');
            Route::put('/deals/{deal}', [DealController::class, 'update'])->name('update');
            Route::delete('/deals/{deal}', [DealController::class, 'destroy'])->name('destroy');
        });

        // Meeting Routes
        Route::name('meetings.')->group(function () {
            Route::get('/meetings', [MeetingController::class, 'index'])->name('index');
            Route::get('/meetings/create', [MeetingController::class, 'create'])->name('create');
            Route::post('/meetings', [MeetingController::class, 'store'])->name('store');
            Route::get('/meetings/{meeting}', [MeetingController::class, 'show'])->name('show');
            Route::get('/meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('edit');
            Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->name('update');
            Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('destroy');
        });

        // Note Routes
        Route::resource('notes', NoteController::class);
        Route::get('/notes/templates', [NoteController::class, 'templates'])->name('notes.templates');
        Route::get('/companies/{company}/notes', [NoteController::class, 'forCompany'])->name('notes.company');
    });

    // --- ADMINISTRATIVE ONLY (Admin Only) ---
    Route::middleware(['role:admin'])->group(function () {
        Route::name('users.')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('index');
            Route::get('/users/create', [UserController::class, 'create'])->name('create');
            Route::post('/users', [UserController::class, 'store'])->name('store');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/users/bulk-actions', [UserController::class, 'bulkActions'])->name('bulk-actions');
            Route::get('/users/{user}/impersonate', [UserController::class, 'impersonate'])->name('impersonate');
            Route::get('/users/stop-impersonate', [UserController::class, 'stopImpersonate'])->name('stop-impersonate');
        });
    });

    // View specific user profile (Everyone can view profiles, but only admin manages them above)
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::prefix('trash')->name('trash.')->group(function () {
        Route::get('/', [TrashController::class, 'index'])->name('index');
        Route::post('/restore/{type}/{id}', [TrashController::class, 'restore'])->name('restore');
        Route::delete('/force-delete/{type}/{id}', [TrashController::class, 'forceDelete'])->name('force-delete');
        Route::post('/empty', [TrashController::class, 'emptyTrash'])->name('empty');
        Route::post('/restore-all/{type}', [TrashController::class, 'restoreAll'])->name('restore-all');
    });
});

// ==================== 3. FALLBACK ROUTE ====================
Route::fallback(fn() => redirect('/'));


//?? ==================== END OF WEB APP ROUTES====================//


//?? ==================== END OF ROUTES FILE ====================//
