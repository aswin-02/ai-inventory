<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return redirect()->route('chat.index');
});

Route::resource('inventory', InventoryItemController::class);

// AI Chat routes
Route::get('/chat',          [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat/message', [ChatController::class, 'message'])->name('chat.message');

