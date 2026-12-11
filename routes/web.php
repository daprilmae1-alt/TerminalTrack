<?php

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Company\RouteManagementController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\SettingsController;
use App\Http\Middleware\EnsureCompanyIsActive;
use App\Http\Middleware\RoleMiddleware;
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

    // Dashboard Redirect (works for every role, including company)
    Route::get('/dashboard', function () {
        return redirect(RoleMiddleware::homeFor(auth()->user()));
    })->name('dashboard');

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
                Route::get('trips/view/{id}', 'showTrip')->name('trips.show');
                Route::get('standby-units', 'standby')->name('standby');
                Route::get('loading-queue', 'queue')->name('queue');
                Route::get('assignments', 'assignments')->name('assignments');
                Route::get('departure-status', 'departures')->name('departures');
            });

        // Routes
        Route::prefix('routes')->name('routes.')
            ->controller(RouteController::class)->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('view/{id}', 'showRoute')->name('show');

                Route::get('stops-terminals', 'stops')->name('stops');
                Route::get('stops-terminals/create', 'createStop')->name('stops.create');
                Route::post('stops-terminals', 'storeStop')->name('stops.store');

                Route::get('fares', 'fares')->name('fares');

                // View Terminal (read-only)
                Route::get('stops-terminals/view/{id}', 'showTerminal')->name('stops.show');

                Route::get('stops-terminals/edit/{id}', 'editTerminal')->name('stops.edit');
                Route::put('stops-terminals/{id}', 'updateTerminal')->name('stops.update');

                // View Fare (read-only)
                Route::get('fares/view/{id}', 'showFare')->name('fares.show');

                Route::get('fares/edit/{id}', 'editFare')->name('fares.edit');
                Route::put('fares/{id}', 'updateFare')->name('fares.update');
            });

        // Vehicles
        Route::prefix('vehicles')->name('vehicles.')
            ->controller(VehicleController::class)->group(function () {

                Route::get('/', 'index')->name('index');

                // View Vehicle (read-only)
                Route::get('view/{id}', 'showVehicle')->name('show');

                Route::get('edit/{id}', 'editVehicle')->name('edit');
                Route::put('{id}', 'updateVehicle')->name('update');
            });

        // Companies
        Route::prefix('companies')->name('admin.companies.')
            ->controller(CompanyController::class)->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('{company}/edit', 'edit')->name('edit');
                Route::put('{company}', 'update')->name('update');
                Route::delete('{id}', 'destroy')->name('.destroy');   // company.routes.manage.destroy

                Route::patch('{company}/status', 'updateStatus')->name('status');
                Route::post('{company}/reset-password', 'resetPassword')->name('reset-password');
            });

        // Tickets
        Route::prefix('tickets')->name('tickets.')
            ->controller(TicketController::class)->group(function () {

                // Bookings
                Route::get('bookings', 'bookings')->name('bookings');

                // Display New Booking Form
                Route::get('bookings/create', 'createBooking')
                    ->name('bookings.create');

                // Save New Booking
                Route::post('bookings', 'storeBooking')
                    ->name('bookings.store');

                // View Booking (read-only)
                Route::get('bookings/view/{id}', 'showBooking')->name('bookings.show');

                // Other Ticket Pages
                Route::get('cancellations-refunds', 'refunds')->name('refunds');
                Route::get('payments', 'payments')->name('payments');
                Route::get('boarding-manifest', 'manifest')->name('manifest');

                Route::get('cancellations-refunds/create', 'createRefund')->name('refunds.create');
                Route::post('cancellations-refunds', 'storeRefund')->name('refunds.store');

                // View Refund (read-only)
                Route::get('cancellations-refunds/view/{id}', 'showRefund')->name('refunds.show');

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
                Route::get('{ticket}/receipt', 'receipt')->name('receipt');   
                Route::post('{ticket}/cancel', 'cancel')->name('cancel');

                // View Passenger (read-only)
                Route::get('view/{id}', 'showPassenger')->name('show');

                Route::get('booking-history', 'history')->name('history');
                Route::get('complaints', 'complaints')->name('complaints');
                Route::get('lost-and-found', 'lostFound')->name('lost-found');

                Route::get('complaints/create', 'createComplaint')->name('complaints.create');
                Route::post('complaints', 'storeComplaint')->name('complaints.store');

                // View and Resolve Complaint
                Route::get('complaints/view/{no}', 'showComplaint')->name('complaints.show');
                Route::patch('complaints/{no}/resolve', 'resolveComplaint')->name('complaints.resolve');

                Route::get('lost-and-found/create', 'createLostFound')->name('lost-found.create');
                Route::post('lost-and-found', 'storeLostFound')->name('lost-found.store');

                // View Lost & Found item (read-only)
                Route::get('lost-and-found/view/{ref}', 'showLostFound')->name('lost-found.show');
            });

        // Announcements
        Route::get('announcements', [AnnouncementController::class, 'index'])
            ->name('announcements.index');

        Route::get('announcements/create', [AnnouncementController::class, 'create'])
            ->name('announcements.create');
        Route::post('announcements', [AnnouncementController::class, 'store'])
            ->name('announcements.store');

        Route::get('announcements/edit/{id}', [AnnouncementController::class, 'edit'])
            ->name('announcements.edit');
        Route::put('announcements/{id}', [AnnouncementController::class, 'update'])
            ->name('announcements.update');
        Route::delete('announcements/{id}', [AnnouncementController::class, 'destroy'])
            ->name('announcements.destroy');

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
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Passenger (role: user)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:user')->group(function () {

        Route::get('/user/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])
            ->name('dashboard.user');

        Route::prefix('user')->name('user.')->group(function () {
            Route::get('trips',   [\App\Http\Controllers\User\TripController::class,  'index'])->name('trips');
            Route::get('routes',  [\App\Http\Controllers\User\RouteController::class, 'index'])->name('routes');
            Route::get('announcements', [\App\Http\Controllers\User\AnnouncementController::class, 'index'])->name('announcements');

            Route::controller(\App\Http\Controllers\User\BookingController::class)->prefix('bookings')->name('bookings.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{ticket}/receipt', 'receipt')->name('receipt');
            Route::post('{ticket}/cancel', 'cancel')->name('cancel');
            Route::post('{ticket}/complete', 'complete')->name('complete');
        });

            Route::controller(\App\Http\Controllers\User\ProfileController::class)->group(function () {
                Route::get('profile', 'show')->name('profile');
                Route::put('profile', 'update')->name('profile.update');
            });

            Route::controller(\App\Http\Controllers\User\ComplaintController::class)->prefix('complaints')->name('complaints.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
            });

            Route::controller(\App\Http\Controllers\User\LostFoundController::class)->prefix('lost-found')->name('lost-found.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('{item}/claim', 'claim')->name('claim');
                Route::get('{item}/claim', 'claimForm')->name('claim.form');
                Route::post('{item}/claim', 'claim')->name('claim');
            });

            Route::controller(\App\Http\Controllers\User\SettingsController::class)->group(function () {
                Route::get('settings', 'index')->name('settings');
                Route::put('settings/password', 'password')->name('settings.password');
            });
        });
    });
});

/*
|--------------------------------------------------------------------------
| Company portal (role: company)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:company', EnsureCompanyIsActive::class])->prefix('company')->as('company.')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\Company\DashboardController::class, 'index'])->name('dashboard');

    // My Vehicles
    Route::controller(\App\Http\Controllers\Company\VehicleController::class)->prefix('vehicles')->name('vehicles.')->group(function () {
        Route::get('/', 'index')->name('index');            // list only
        Route::get('register', 'create')->name('create');   // register form
        Route::post('/', 'store')->name('store');
        Route::get('{id}/edit', 'edit')->name('edit');      // edit form
        Route::put('{id}', 'update')->name('update');
        Route::delete('{id}', 'destroy')->name('destroy');
    });

    // Routes Management (list / add / edit / delete)
        Route::controller(RouteManagementController::class)->prefix('routes/manage')->name('routes.manage')->group(function () {
            Route::get('/', 'index');                                   // company.routes.manage
            Route::get('create', 'create')->name('.create');            // company.routes.manage.create
            Route::post('/', 'store')->name('.store');                  // company.routes.manage.store
            Route::get('{id}/edit', 'edit')->name('.edit');             // company.routes.manage.edit
            Route::put('{id}', 'update')->name('.update');              // company.routes.manage.update
            Route::delete('{id}', 'destroy')->name('.destroy');         // company.routes.manage.destroy
        });

    // Routes & Fares
    Route::controller(\App\Http\Controllers\Company\RouteFareController::class)->prefix('routes')->name('routes.')->group(function () {
        Route::get('/', 'index')->name('index');                          // Add Fare page
        Route::get('create', 'create')->name('create');                   // Add Route page
        Route::get('fare-list', 'fareList')->name('fare-list');           // Fare List page
        Route::get('fare-list/{id}', 'fareShow')->name('fare-show');      // View full fares of one route
        Route::post('/', 'store')->name('store');
        Route::put('{id}/fares', 'fares')->name('fares');
    });

    // Standby & Boarding
    Route::controller(\App\Http\Controllers\Company\StandbyController::class)->prefix('standby')->name('standby.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('trips/create', 'create')->name('create');   // Schedule a trip page
        Route::post('trips', 'schedule')->name('schedule');
        Route::post('trips/{id}/status', 'transition')->name('transition');
        Route::get('trips/{id}/manifest', 'manifest')->name('manifest');
        // removed: Route::post('scan', 'scan')->name('scan');
    });

    // Staff & Assignments
    Route::controller(\App\Http\Controllers\Company\StaffController::class)->prefix('staff')->name('staff.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');

        Route::get('assignments', 'assignments')->name('assignments');
        Route::get('assignments/create', 'createAssignment')->name('assignments.create');
        Route::get('assignments/{id}', 'showAssignment')->name('assignments.show');
        Route::post('assignments', 'assign')->name('assign');
        Route::patch('assignments/{id}', 'toggleAssignment')->name('assignment.toggle');
        Route::delete('assignments/{id}', 'destroyAssignment')->name('assignment.destroy');

        Route::get('{id}/edit', 'edit')->name('edit');
        Route::put('{id}', 'update')->name('update');
        Route::delete('{id}', 'destroy')->name('destroy');
    });

    // Sales
    Route::controller(\App\Http\Controllers\Company\SalesController::class)->prefix('sales')->name('sales.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('cash', 'cash')->name('cash');                                   
        Route::patch('bookings/{id}/payment', 'payment')->name('payment'); 
    });

    // Cancellations / Refunds
    Route::controller(\App\Http\Controllers\Company\RefundController::class)->prefix('refunds')->name('refunds.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{id}', 'show')->name('show');  
        Route::patch('{id}/confirm', 'confirm')->name('confirm');
    });

    // Announcements
    Route::controller(\App\Http\Controllers\Company\AnnouncementController::class)->prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{id}/edit', 'edit')->name('edit');
        Route::put('{id}', 'update')->name('update');
        Route::delete('{id}', 'destroy')->name('destroy');
    });

    // Complaints
    Route::controller(\App\Http\Controllers\Company\ComplaintController::class)->prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('{id}/resolve', 'resolve')->name('resolve');
    });

    // Lost & Found
    Route::controller(\App\Http\Controllers\Company\LostFoundController::class)->prefix('lost-found')->name('lost-found.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('{id}/status', 'status')->name('status');
    });

    // Reports
    Route::controller(\App\Http\Controllers\Company\ReportController::class)->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', 'index')->name('index');                     // company.reports.index
        Route::get('sales', 'sales')->name('sales');                 // company.reports.sales
        Route::get('sales/print', 'print')->name('sales.print');     // company.reports.sales.print
        Route::get('sales/export', 'export')->name('sales.export');  // company.reports.sales.export
    });

    // Company Profile
    Route::controller(\App\Http\Controllers\Company\ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::put('password', 'password')->name('password');
    });

    // Company Settings
    Route::controller(\App\Http\Controllers\Company\SettingsController::class)->prefix('settings')->name('settings.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/', 'update')->name('update');
        Route::delete('/', 'reset')->name('reset');
    });

    // Log out
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});