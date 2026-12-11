<?php

/*
 | TerminalTrack – COMPANY + USER (passenger) portals.
 | Add ONE line at the bottom of your routes/web.php:
 |
 |     require __DIR__ . '/terminaltrack.php';
 |
 | Your own login / logout / admin routes stay untouched.
 | URLs:  /user/...  (passenger)   /company/...  (bus company)
 | Names: user.*  and  company.*   (so nothing clashes with your existing route names)
 */

use App\Http\Controllers\User\{AnnouncementController, BookingController, BusRouteController, ComplaintController, DashboardController,
    LostItemController, ProfileController, SettingsController, TripController};
use App\Http\Controllers\Company as C;
use App\Http\Middleware\{EnsureCompanyActive, EnsureRole};
use Illuminate\Support\Facades\Route;

/* ───────────── USER (passenger) portal ───────────── */
Route::middleware(['auth', EnsureRole::class . ':user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
    Route::get('/routes', [BusRouteController::class, 'index'])->name('bus-routes.index');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::patch('/complaints/{complaint}/resolve', [ComplaintController::class, 'resolve'])->name('complaints.resolve');

    Route::get('/lost-found', [LostItemController::class, 'index'])->name('lost.index');
    Route::post('/lost-found', [LostItemController::class, 'store'])->name('lost.store');
    Route::patch('/lost-found/{lostItem}/claim', [LostItemController::class, 'claim'])->name('lost.claim');

    Route::get('/settings', [SettingsController::class, 'show'])->name('settings.show');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

/* ───────────── COMPANY portal ───────────── */
Route::middleware(['auth', EnsureRole::class . ':company', EnsureCompanyActive::class])
    ->prefix('company')->name('company.')->group(function () {
        Route::get('/dashboard', [C\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/vehicles', [C\VehicleController::class, 'index'])->name('vehicles.index');
        Route::post('/vehicles', [C\VehicleController::class, 'store'])->name('vehicles.store');
        Route::put('/vehicles/{vehicle}', [C\VehicleController::class, 'update'])->name('vehicles.update');

        Route::get('/routes', [C\RouteFareController::class, 'index'])->name('routes.index');
        Route::post('/routes', [C\RouteFareController::class, 'storeRoute'])->name('routes.store');
        Route::put('/fares', [C\RouteFareController::class, 'saveFares'])->name('fares.save');

        Route::get('/standby', [C\StandbyController::class, 'index'])->name('standby.index');
        Route::post('/standby/trips', [C\StandbyController::class, 'storeTrip'])->name('standby.trips.store');
        Route::patch('/standby/trips/{trip}/advance', [C\StandbyController::class, 'advance'])->name('standby.advance');
        Route::post('/standby/scan', [C\StandbyController::class, 'scan'])->name('standby.scan');

        Route::get('/personnel', [C\PersonnelController::class, 'index'])->name('personnel.index');
        Route::post('/personnel', [C\PersonnelController::class, 'store'])->name('personnel.store');
        Route::put('/personnel/{personnel}', [C\PersonnelController::class, 'update'])->name('personnel.update');
        Route::delete('/personnel/{personnel}', [C\PersonnelController::class, 'destroy'])->name('personnel.destroy');
        Route::post('/assignments', [C\PersonnelController::class, 'storeAssignment'])->name('assignments.store');
        Route::put('/assignments/{assignment}', [C\PersonnelController::class, 'updateAssignment'])->name('assignments.update');
        Route::delete('/assignments/{assignment}', [C\PersonnelController::class, 'destroyAssignment'])->name('assignments.destroy');

        Route::get('/sales', [C\SalesController::class, 'index'])->name('sales.index');
        Route::post('/sales', [C\SalesController::class, 'store'])->name('sales.store');
    });
