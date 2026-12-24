<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SapErrorController;
use App\Http\Controllers\InjectionDetailController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Dashboard route
    Route::get('/dashboard', function () {
        return redirect()->route('products.index');
    })->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::post('/profile/sessions/logout-others', [ProfileController::class, 'destroyOtherSessions'])->name('profile.sessions.destroy-others');
    
    // Product routes
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/pending', [ProductController::class, 'pending'])->name('products.pending');
    Route::get('/products/submitted', [ProductController::class, 'submitted'])->name('products.submitted');
    Route::get('/products/daily', [ProductController::class, 'daily'])->name('products.daily');
    Route::get('/products/export', [ProductController::class, 'exportCsv'])->name('products.export');
    Route::get('/products/daily/pdf', [ProductController::class, 'exportDailyPdf'])->name('products.daily.pdf');
    Route::get('/products/trash', [ProductController::class, 'trash'])->name('products.trash');
    Route::post('/products/trash/clear', [ProductController::class, 'clearTrash'])->name('products.trash.clear');
    Route::post('/products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::match(['PUT', 'PATCH'], '/products/{product}/basic', [ProductController::class, 'updateBasic'])->name('products.updateBasic');
    Route::match(['PUT', 'PATCH'], '/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/products/bulk-submit', [ProductController::class, 'bulkSubmit'])->name('products.bulkSubmit');
    Route::post('/products/{product}/submit', [ProductController::class, 'submit'])->name('products.submit');
    Route::match(['PUT', 'PATCH'], '/products/{product}/submission-date', [ProductController::class, 'updateSubmissionDate'])->name('products.updateSubmissionDate');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Preferences routes
    Route::post('/preferences', [\App\Http\Controllers\UserPreferenceController::class, 'update'])->name('preferences.update');

    // SAP Error routes
    Route::resource('sap-errors', SapErrorController::class);

    // Vials Data / Injection Details routes
    Route::get('/vials-data/export', [InjectionDetailController::class, 'exportCsv'])->name('injection_details.export');
    Route::get('/vials-data/daily', [InjectionDetailController::class, 'daily'])->name('injection_details.daily');
    Route::resource('vials-data', InjectionDetailController::class)->names([
        'index' => 'injection_details.index',
        'create' => 'injection_details.create',
        'store' => 'injection_details.store',
        'edit' => 'injection_details.edit',
        'update' => 'injection_details.update',
        'destroy' => 'injection_details.destroy',
    ]);
    // User Management routes
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/permissions', [\App\Http\Controllers\UserController::class, 'updatePermissions'])->name('users.updatePermissions');

    // Work Notes routes
    Route::get('/work-notes', [ChatController::class, 'index'])->name('chat.index');
    Route::redirect('/chat', '/work-notes');
    Route::post('/work-notes/setup-pin', [ChatController::class, 'setupPin'])->middleware('throttle:5,15')->name('chat.setupPin');
    Route::post('/work-notes/verify-pin', [ChatController::class, 'verifyPin'])->middleware('throttle:10,15')->name('chat.verifyPin');
    Route::post('/work-notes/lock', [ChatController::class, 'lock'])->name('chat.lock');
    Route::post('/work-notes/messages', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/work-notes/attachment/{id}', [ChatController::class, 'downloadAttachment'])->name('chat.attachment');
    Route::post('/work-notes/react', [ChatController::class, 'reactMessage'])->name('chat.react');
    Route::post('/work-notes/edit', [ChatController::class, 'editMessage'])->name('chat.edit');
    Route::delete('/work-notes/delete/{id}', [ChatController::class, 'deleteMessage'])->name('chat.delete');
    Route::post('/work-notes/pin', [ChatController::class, 'togglePin'])->name('chat.pin');
    Route::post('/work-notes/preferences', [ChatController::class, 'updatePreferences'])->name('chat.preferences');
    Route::post('/work-notes/settings/names', [ChatController::class, 'updateNames'])->name('chat.updateNames');
    Route::delete('/work-notes/messages/clear', [ChatController::class, 'clearChat'])->name('chat.clear');
    Route::get('/work-notes/notes', [ChatController::class, 'listNotes'])->name('chat.notes.index');
    Route::post('/work-notes/notes', [ChatController::class, 'storeNote'])->name('chat.notes.store');
    Route::put('/work-notes/notes/{id}', [ChatController::class, 'updateNote'])->name('chat.notes.update');
    Route::delete('/work-notes/notes/{id}', [ChatController::class, 'deleteNote'])->name('chat.notes.delete');

});

/*
|--------------------------------------------------------------------------
| Chat Poll Route (No auth middleware)
|--------------------------------------------------------------------------
| This route is polled every 1.5 s. Removing the auth middleware eliminates
| 1 DB query per request (User::find from users table on JawsDB).
| Security is handled inside the controller via session('chat_unlocked').
*/
Route::middleware('auth')->group(function () {
    Route::get('/work-notes/messages', [ChatController::class, 'fetchMessages'])->name('chat.messages');
    Route::get('/work-notes/unread-count', [ChatController::class, 'unreadCount'])->name('chat.unreadCount');
});

/*
|--------------------------------------------------------------------------
| Chat DB Keep-Alive Heartbeat Route
|--------------------------------------------------------------------------
| Pinged periodically by GitHub Actions workflow to prevent the Aiven
| cloud database from sleeping / powering off due to inactivity.
*/
Route::get('/api/chat-db-keepalive', function () {
    try {
        $start = microtime(true);
        \Illuminate\Support\Facades\DB::connection('mysql_chat')->select('SELECT 1 as ping');
        // Opportunistic 24h auto-delete (throttled, respects the Settings toggle).
        try {
            if (\Illuminate\Support\Facades\Cache::store('file')->add('worknotes_auto_delete_prune', 1, 60)) {
                if (\App\Models\ChatSetting::autoDeleteEnabled()) \App\Models\ChatMessage::pruneOlderThan24Hours();
                if (\App\Models\ChatSetting::autoDeleteSeenEnabled()) \App\Models\ChatMessage::pruneSeenOlderThan1Hour();
            }
        } catch (\Throwable) {}
        $duration = round((microtime(true) - $start) * 1000, 2);

        return response()->json(['status' => 'success']);
    } catch (\Throwable $e) {
        return response()->json(['status' => 'error'], 500);
    }
})->middleware('throttle:30,1')->name('chat.keepalive');

require __DIR__.'/auth.php';
