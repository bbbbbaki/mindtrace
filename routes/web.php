<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MindMapController;
use App\Http\Controllers\MindMapEditorController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MindMapNodeController;
use App\Http\Controllers\MindMapConnectionController;



Route::inertia('/', 'Welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)
            ->name('dashboard');
        Route::patch('mind-maps/{id}', [MindMapController::class, 'update'])
            ->name('mind-maps.update');
        Route::post('mind-maps', [MindMapController::class, 'store'])
            ->name('mind-maps.store');

        Route::delete('mind-maps/{id}', [MindMapController::class, 'destroy'])
            ->name('mind-maps.destroy');

            Route::get('mind-maps/{id}', [MindMapEditorController::class, 'show'])
            ->name('mind-maps.show');
        Route::post(
            'mind-maps/{id}/nodes',
            [MindMapNodeController::class, 'store']
        )->name('mind-map-nodes.store');
        Route::delete(
            'mind-maps/{id}/nodes/{nodeId}',
            [MindMapNodeController::class, 'destroy']
        )->name('mind-map-nodes.destroy');
        Route::patch(
            'mind-maps/{id}/nodes/{nodeId}',
            [MindMapNodeController::class, 'update']
        )->name('mind-map-nodes.update');
        Route::post(
            'mind-maps/{id}/connections',
            [MindMapConnectionController::class, 'store']
        )->name('mind-map-connections.store');
        
        Route::delete(
            'mind-maps/{id}/connections/{connectionId}',
            [MindMapConnectionController::class, 'destroy']
        )->name('mind-map-connections.destroy');
        
    });

Route::middleware(['auth'])->group(function () {
    Route::post(
        'invitations/{invitation}/accept',
        [TeamInvitationController::class, 'accept']
    )->name('invitations.accept');

    Route::delete(
        'invitations/{invitation}',
        [TeamInvitationController::class, 'decline']
    )->name('invitations.decline');
});

require __DIR__.'/settings.php';