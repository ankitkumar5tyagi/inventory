<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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
use App\Http\Controllers\VoucherItemController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\VoucherEntryController;
use App\Models\Category;
use App\Models\Party;
use App\Models\VoucherEntry;
use App\Models\VoucherItem;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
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

    return view('welcome', compact('counts'));
});

Route::middleware('guest')->group(function(){

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

});

Route::middleware('auth')->group(function(){

Route::get('/quick-create/{entity}', [QuickCreateController::class, 'config'])->name('quickCreate.config');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

Route::resource('category' , CategoryController::class);
Route::resource('group', GroupController::class);
Route::resource('godown', GodownController::class);
Route::resource('party', PartyController::class);
Route::resource('item', ItemController::class);
Route::resource('uom', UomController::class);
Route::resource('voucherItem', VoucherItemController::class);
Route::resource('voucher', VoucherController::class);
Route::resource('voucherEntry', VoucherEntryController::class);
Route::get('addVoucherEntry', [VoucherEntryController::class, 'addVoucherEntry'])->name('addVoucherEntry');
Route::resource('partyGroup', PartyGroupController::class);
Route::resource('bom', BomController::class);
Route::resource('bomItem', BomItemController::class)->except(['show']);
Route::resource('project', ProjectController::class);
Route::resource('projectGroup', ProjectGroupController::class);
Route::get("addParty",[PartyController::class, 'addParty']);

Route::get('/export-parties', [PartyController::class, 'export'])->name('parties.export');
Route::get('/export-items', [ItemController::class, 'export'])->name('items.export');
Route::get('/export-voucher-items', [VoucherItemController::class, 'export'])->name('voucherItems.export');
});


