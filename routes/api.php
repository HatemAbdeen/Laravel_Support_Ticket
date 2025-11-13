<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    TicketsController as AdminTicketsController,
    UsersController as AdminUsersController,
    CategoriesController as AdminCategoriesController,
    LabelsController as AdminLabelsController,
    StatusesController as AdminStatusesController,
    PrioritiesController as AdminPrioritiesController
};
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/tickets',[TicketController::class,'index']);
    Route::post('/tickets',[TicketController::class,'store']);
    Route::get('/tickets/{ticket}',[TicketController::class,'show']);
    Route::put('/tickets/{ticket}', [TicketController::class,'update']);
    Route::delete('/tickets/{ticket}', [TicketController::class,'destroy']);
    Route::post('/tickets/{ticket}/comments',[CommentController::class,'store']);

    
});

Route::middleware('auth:sanctum','can:isAgent')->prefix('agent')->group(function(){
    Route::get('/tickets',[AgentController::class,'index']);
    Route::get('/tickets/{ticket}',[AgentController::class,'show']);
    Route::post('/tickets/{ticket}/comments',[AgentController::class,'store']);
});


Route::middleware(['auth:sanctum', 'can:isAdmin'])->prefix('admin')->group(function () { 

    // 🎫 إدارة التذاكر
    Route::get('/tickets', [AdminTicketsController::class, 'index']);
    Route::get('/tickets/{ticket}', [AdminTicketsController::class, 'show']);
    Route::put('/tickets/{ticket}/assign', [AdminTicketsController::class, 'assignAgent']);
    Route::put('/tickets/{ticket}/status', [AdminTicketsController::class, 'updateStatus']);
    Route::delete('/tickets/{ticket}', [AdminTicketsController::class, 'destroy']);

    // 👥 إدارة المستخدمين
    Route::get('/users', [AdminUsersController::class, 'index']);
    Route::get('/users/{user}', [AdminUsersController::class, 'show']);
    Route::put('/users/{user}', [AdminUsersController::class, 'update']);
    Route::delete('/users/{user}', [AdminUsersController::class, 'destroy']);

    // 🗂️ إدارة التصنيفات
    Route::apiResource('categories', AdminCategoriesController::class)->except(['show']);

    // 🏷️ إدارة العلامات
    Route::apiResource('labels', AdminLabelsController::class)->except(['show']);

    // 🔄 إدارة الحالات (Statuses)
    Route::apiResource('statuses', AdminStatusesController::class)->except(['show']);

    // ⚡ إدارة الأولويات (Priorities)
    Route::apiResource('priorities', AdminPrioritiesController::class)->except(['show']);
});