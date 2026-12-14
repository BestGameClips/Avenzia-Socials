<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\InstanceController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:120,1')->group(function () {
    Route::get('/status', [InstanceController::class, 'status']);
    Route::get('/version', [InstanceController::class, 'version']);
    Route::get('/config/public', [InstanceController::class, 'publicConfig']);
    Route::get('/apps/versions', [InstanceController::class, 'releases']);
});
Route::post('/auth/register', [AccountController::class, 'register'])->middleware('throttle:8,1');
Route::post('/auth/login', [AccountController::class, 'login'])->middleware('throttle:8,1');

Route::middleware(['auth:sanctum', 'throttle:120,1'])->group(function () {
    Route::post('/auth/logout', [AccountController::class, 'logout']);
    Route::get('/users/me', [AccountController::class, 'me']);
    Route::patch('/users/me', [AccountController::class, 'update']);
    Route::get('/panel', [InstanceController::class, 'panel']);
    Route::get('/friends', [FriendController::class, 'index']);
    Route::post('/friends', [FriendController::class, 'requestFriend'])->middleware('throttle:20,1');
    Route::patch('/friends/{user}', [FriendController::class, 'accept'])->whereNumber('user');
    Route::delete('/friends/{user}', [FriendController::class, 'remove'])->whereNumber('user');
    Route::get('/blocks', [FriendController::class, 'blocks']);
    Route::put('/blocks/{user}', [FriendController::class, 'block'])->whereNumber('user');
    Route::delete('/blocks/{user}', [FriendController::class, 'unblock'])->whereNumber('user');
    Route::get('/conversations', [ConversationController::class, 'index']);
    Route::post('/conversations', [ConversationController::class, 'direct']);
    Route::get('/conversations/{conversation}/messages', [MessageController::class, 'history'])->whereNumber('conversation');
    Route::get('/conversations/{conversation}/sync', [MessageController::class, 'sync'])->whereNumber('conversation');
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->whereNumber('conversation');
    Route::patch('/conversations/{conversation}/messages/{message}', [MessageController::class, 'update'])->whereNumber('conversation')->whereNumber('message');
    Route::delete('/conversations/{conversation}/messages/{message}', [MessageController::class, 'destroy'])->whereNumber('conversation')->whereNumber('message');
    Route::get('/communities', [CommunityController::class, 'index']);
    Route::post('/communities', [CommunityController::class, 'store']);
    Route::post('/communities/{community}/channels', [CommunityController::class, 'channel'])->whereNumber('community');
    Route::post('/communities/{community}/invites', [CommunityController::class, 'invite'])->whereNumber('community');
    Route::post('/invites/join', [CommunityController::class, 'join'])->middleware('throttle:20,1');
});
