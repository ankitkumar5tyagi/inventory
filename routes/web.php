<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BulkDeleteController;
use App\Http\Controllers\BomController;
use App\Http\Controllers\BomItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GodownController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\PartyGroupController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGroupController;
use App\Http\Controllers\QuickCreateController;
use App\Http\Controllers\UomController;
use App\Http\Controllers\UserAccessController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\VoucherEntryController;
use App\Http\Controllers\VoucherItemController;
use App\Models\Category;
use App\Models\Party;
use App\Models\VoucherEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    if (Auth::check() && ! Auth::user()->canAccess('dashboard.view')) {
        return redirect()->to(Auth::user()->landingUrl());
    }

    $counts = [
        'items' => 0,
        'categories' => 0,
        'vouchers' => 0,
        'parties' => 0,
    ];

    if (Auth::check()) {
        $counts = [
            'items' => \App\Models\Item::count(),
            'categories' => Category::count(),
            'vouchers' => VoucherEntry::count(),
            'parties' => Party::count(),
        ];
    }

    $registrationOpen = ! Schema::hasTable('users') || ! \App\Models\User::query()->exists();

    return view('welcome', compact('counts', 'registrationOpen'));
})->middleware('active')->name('dashboard');

// Routes available only before sign-in.
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

});

// Authenticated inventory, directory, voucher, BOM, and project screens.
Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/quick-create/{entity}', [QuickCreateController::class, 'config'])->name('quickCreate.config');
    Route::post('/bulk-delete/{entity}', [BulkDeleteController::class, 'destroy'])
        ->whereIn('entity', [
            'category', 'group', 'godown', 'party', 'item', 'uom', 'voucherItem',
            'voucher', 'voucherEntry', 'partyGroup', 'bom', 'bomItem', 'project',
            'projectGroup', 'user',
        ])
        ->name('bulkDelete');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    Route::resource('category', CategoryController::class)->middleware('permission:categories');
    Route::resource('group', GroupController::class)->middleware('permission:groups');
    Route::resource('godown', GodownController::class)->middleware('permission:godowns');
    Route::resource('party', PartyController::class)->middleware('permission:parties');
    Route::resource('item', ItemController::class)->middleware('permission:items');
    Route::resource('uom', UomController::class)->middleware('permission:units');
    Route::resource('voucherItem', VoucherItemController::class)->middleware('permission:voucher_items');
    Route::get('/inventory-daybook', [VoucherItemController::class, 'daybook'])
        ->middleware('permission:voucher_items,view')
        ->name('inventoryDaybook.index');
    Route::get('/export-inventory-daybook', [VoucherItemController::class, 'exportDaybook'])
        ->middleware('permission:voucher_items,export')
        ->name('inventoryDaybook.export');
    Route::resource('voucher', VoucherController::class)->middleware('permission:voucher_types');
    Route::resource('voucherEntry', VoucherEntryController::class)->middleware('permission:voucher_entries');
    Route::get('addVoucherEntry', [VoucherEntryController::class, 'addVoucherEntry'])
        ->middleware('permission:voucher_entries,create')
        ->name('addVoucherEntry');
    Route::resource('partyGroup', PartyGroupController::class)->middleware('permission:party_groups');
    Route::resource('bom', BomController::class)->middleware('permission:boms');
    Route::resource('bomItem', BomItemController::class)->except(['show'])->middleware('permission:bom_items');
    Route::resource('project', ProjectController::class)->middleware('permission:projects');
    Route::resource('projectGroup', ProjectGroupController::class)->middleware('permission:project_groups');
    Route::get('addParty', [PartyController::class, 'addParty'])
        ->middleware('permission:parties,create')
        ->name('addParty');

    // CSV downloads for the supported directory and transaction tables.
    Route::get('/export-parties', [PartyController::class, 'export'])->middleware('permission:parties,export')->name('parties.export');
    Route::get('/export-items', [ItemController::class, 'export'])->middleware('permission:items,export')->name('items.export');
    Route::get('/export-voucher-items', [VoucherItemController::class, 'export'])->middleware('permission:voucher_items,export')->name('voucherItems.export');

    Route::prefix('users')->name('users.')->middleware('admin')->group(function () {
        Route::get('/', [UserAccessController::class, 'index'])->name('index');
        Route::get('/options', [UserAccessController::class, 'options'])->name('options');
        Route::get('/create', [UserAccessController::class, 'create'])->name('create');
        Route::post('/', [UserAccessController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserAccessController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserAccessController::class, 'update'])->name('update');
    });
});
