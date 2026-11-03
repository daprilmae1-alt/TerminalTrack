<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

/*
|--------------------------------------------------------------------------
| Guests
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [PasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');

    Route::get('/auth/google', [SocialController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [SocialController::class, 'callback'])->name('google.callback');
});

/*
|--------------------------------------------------------------------------
| Authenticated
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Redirect
    Route::get('/dashboard', function () {
        return redirect()->route('dashboard.' . auth()->user()->role);
    })->name('dashboard');

    Route::view('/user/dashboard', 'dashboards.user')
        ->middleware('role:user')
        ->name('dashboard.user');

    Route::view('/conductor/dashboard', 'dashboards.conductor')
        ->middleware('role:conductor')
        ->name('dashboard.conductor');

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.admin');

        // Schedule
        Route::prefix('schedule')->name('schedule.')
            ->controller(ScheduleController::class)->group(function () {

                Route::get('trips', 'trips')->name('trips');
                Route::get('trips/create', 'createTrip')->name('trips.create');
                Route::get('trips/edit/{id}', 'editTrip')->name('trips.edit');
                Route::put('trips/{id}', 'updateTrip')->name('trips.update');
                Route::get('standby-units', 'standby')->name('standby');
                Route::get('loading-queue', 'queue')->name('queue');
                Route::get('assignments', 'assignments')->name('assignments');
                Route::get('departure-status', 'departures')->name('departures');
            });

        // Routes
        Route::prefix('routes')->name('routes.')
            ->controller(RouteController::class)->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('stops-terminals', 'stops')->name('stops');
                Route::get('stops-terminals/create', 'createStop')->name('stops.create');
                Route::post('stops-terminals', 'storeStop')->name('stops.store');

                Route::get('fares', 'fares')->name('fares');

                Route::get('edit/{id}', 'editRoute')->name('edit');
                Route::put('{id}', 'updateRoute')->name('update');

                Route::get('stops-terminals/edit/{id}', 'editTerminal')->name('stops.edit');
                Route::put('stops-terminals/{id}', 'updateTerminal')->name('stops.update');

                Route::get('fares/edit/{id}', 'editFare')->name('fares.edit');
                Route::put('fares/{id}', 'updateFare')->name('fares.update');
            });

        // Vehicles
        Route::prefix('vehicles')->name('vehicles.')
            ->controller(VehicleController::class)->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('register', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('edit/{id}', 'editVehicle')->name('edit');
                Route::put('{id}', 'updateVehicle')->name('update');
            });

        // Tickets
        Route::prefix('tickets')->name('tickets.')
            ->controller(TicketController::class)->group(function () {

                // Bookings
                Route::get('bookings', 'bookings')->name('bookings');

                // NEW: Display New Booking Form
                Route::get('bookings/create', 'createBooking')
                    ->name('bookings.create');

                // NEW: Save New Booking
                Route::post('bookings', 'storeBooking')
                    ->name('bookings.store');

                // Other Ticket Pages
                Route::get('cancellations-refunds', 'refunds')->name('refunds');
                Route::get('payments', 'payments')->name('payments');
                Route::get('boarding-manifest', 'manifest')->name('manifest');

                Route::get('cancellations-refunds/create', 'createRefund')->name('refunds.create');
                Route::post('cancellations-refunds', 'storeRefund')->name('refunds.store');
                Route::get('payments/create', 'createPayment')->name('payments.create');
                Route::post('payments', 'storePayment')->name('payments.store');
                Route::get('boarding-manifest/print', 'printManifest')->name('manifest.print');

            });

        // Passengers
        Route::prefix('passengers')->name('passengers.')
            ->controller(PassengerController::class)->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('booking-history', 'history')->name('history');
                Route::get('complaints', 'complaints')->name('complaints');
                Route::get('lost-and-found', 'lostFound')->name('lost-found');

                Route::get('complaints/create', 'createComplaint')->name('complaints.create');
                Route::post('complaints', 'storeComplaint')->name('complaints.store');

                Route::get('lost-and-found/create', 'createLostFound')->name('lost-found.create');
                Route::post('lost-and-found', 'storeLostFound')->name('lost-found.store');
            });

        // Finance
        Route::get('finance', [FinanceController::class, 'index'])
            ->name('finance.index');

        Route::get('finance/create', [FinanceController::class, 'createFee'])
            ->name('finance.create');
        Route::post('finance', [FinanceController::class, 'storeFee'])
            ->name('finance.store');

        Route::get('finance/edit/{id}', [FinanceController::class, 'editFee'])
            ->name('finance.edit');
        Route::put('finance/{id}', [FinanceController::class, 'updateFee'])
            ->name('finance.update');

        // Announcements
        Route::get('announcements', [AnnouncementController::class, 'index'])
            ->name('announcements.index');

        Route::get('announcements/create', [AnnouncementController::class, 'create'])
            ->name('announcements.create');
        Route::post('announcements', [AnnouncementController::class, 'store'])
            ->name('announcements.store');

        // Reports
        Route::prefix('reports')->name('reports.')
            ->controller(ReportController::class)->group(function () {

                Route::get('trip-logs', 'tripLogs')->name('trip-logs');
                Route::get('ticket-sales', 'ticketSales')->name('ticket-sales');
                Route::get('revenue', 'revenue')->name('revenue');
                Route::get('queue-activity', 'queueActivity')->name('queue-activity');

                Route::get('trip-logs/export', 'exportTripLogs')->name('trip-logs.export');
                Route::post('trip-logs/export', 'downloadTripLogs')->name('trip-logs.download');

                Route::get('revenue/export', 'exportRevenue')->name('revenue.export');
                Route::post('revenue/export', 'downloadRevenue')->name('revenue.download');

                Route::get('queue-activity/new', 'createQueueActivity')->name('queue-activity.create');
                Route::post('queue-activity', 'storeQueueActivity')->name('queue-activity.store');
            });

        // Users
        Route::prefix('users')->name('users.')
            ->controller(UserController::class)->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('roles', 'roles')->name('roles');

                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('view/{id}', 'show')->name('show');
                Route::get('edit/{id}', 'edit')->name('edit');
                Route::put('{id}', 'update')->name('update');
            });

        // Settings
        Route::view('settings', 'pages.settings')->name('settings.index');
    });
});