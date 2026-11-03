<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\FeeCollection;
use App\Models\LostItem;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

/**
 * Demo data for the admin dashboard. Dates are relative to "today",
 * so the dashboard always has something to show.
 */
class OperationsSeeder extends Seeder
{
    public function run(): void
    {
        if (Vehicle::exists()) {
            return; // already seeded
        }

        $today    = now()->startOfDay();
        $lastWeek = $today->copy()->subWeek();

        // ---- vehicles ---------------------------------------------------
        $fleet = [
            // plate, type, model, capacity, status, created
            ['BUS-204', 'Bus',      'Hino',   50, 'active',   30],
            ['VAN-017', 'Van',      'Toyota', 15, 'on_trip',  30],
            ['MB-006',  'Mini-bus', 'Isuzu',  30, 'loading',  30],
            ['MC-031',  'Multicab', 'Suzuki', 12, 'on_queue', 30],
            ['BUS-205', 'Bus',      'Yutong', 50, 'on_queue', 30],
            ['BUS-206', 'Bus',      'Yutong', 50, 'active',   30],
            ['BUS-208', 'Bus',      'Hino',   50, 'active',   30],
            ['VAN-020', 'Van',      'Toyota', 15, 'active',   30],
            ['VAN-021', 'Van',      'Toyota', 15, 'on_trip',  30],
            ['MB-007',  'Mini-bus', 'Isuzu',  30, 'active',   30],
            ['MC-032',  'Multicab', 'Suzuki', 12, 'on_queue', 30],
            ['BUS-210', 'Bus',      'Hino',   50, 'active',   30],
            ['BUS-211', 'Bus',      'Yutong', 50, 'active',   3],   // added this week
            ['BUS-212', 'Bus',      'Hino',   50, 'active',   3],   // added this week
            ['BUS-207', 'Bus',      'Hino',   50, 'available', 30],
            ['VAN-019', 'Van',      'Toyota', 15, 'available', 30],
            ['BUS-209', 'Bus',      'Yutong', 50, 'available', 30],
            ['VAN-018', 'Van',      'Toyota', 15, 'inactive',  30],
        ];
        $vehicles = [];
        foreach ($fleet as [$plate, $type, $model, $cap, $status, $daysOld]) {
            $vehicles[$plate] = Vehicle::create([
                'plate_no' => $plate, 'type' => $type, 'model' => $model,
                'capacity' => $cap, 'status' => $status,
                'created_at' => now()->subDays($daysOld), 'updated_at' => now(),
            ]);
        }
        $running = Vehicle::whereIn('status', Vehicle::ACTIVE)->pluck('id')->all();

        // ---- trips ------------------------------------------------------
        $routes = ['Surigao - Butuan', 'Surigao - Magpayang', 'Surigao - Placer', 'Surigao - Tandag', 'Surigao - Davao'];

        $trip = fn ($plate, $route, $date, $time, $status) => Trip::create([
            'vehicle_id' => $vehicles[$plate]->id, 'route' => $route,
            'trip_date' => $date, 'departure_time' => $time, 'status' => $status,
        ]);

        // The first four live trips (shown in "Queue activity today")
        $trip('BUS-204', 'Surigao - Butuan',    $today, '08:00', 'active');
        $trip('VAN-017', 'Surigao - Butuan',    $today, '08:30', 'on_trip');
        $trip('MB-006',  'Surigao - Magpayang', $today, '09:00', 'loading');
        $trip('MC-031',  'Surigao - Placer',    $today, '09:30', 'on_queue');

        // 8 more waiting in the queue => 9 on queue today
        for ($i = 0; $i < 8; $i++) {
            Trip::create([
                'vehicle_id' => $running[$i % count($running)], 'route' => $routes[$i % 5],
                'trip_date' => $today, 'departure_time' => sprintf('%02d:%02d', 10 + intdiv($i, 2), ($i % 2) * 30),
                'status' => 'on_queue',
            ]);
        }

        // 38 already departed today
        for ($i = 0; $i < 38; $i++) {
            Trip::create([
                'vehicle_id' => $running[$i % count($running)], 'route' => $routes[$i % 5],
                'trip_date' => $today, 'departure_time' => sprintf('%02d:%02d', 3 + intdiv($i, 8), ($i % 8) * 7),
                'status' => 'departed',
            ]);
        }

        // Same weekday last week: 10 on queue, 34 departed
        foreach ([['on_queue', 10], ['departed', 34]] as [$status, $count]) {
            for ($i = 0; $i < $count; $i++) {
                Trip::create([
                    'vehicle_id' => $running[$i % count($running)], 'route' => $routes[$i % 5],
                    'trip_date' => $lastWeek, 'departure_time' => sprintf('%02d:%02d', 4 + intdiv($i, 6), ($i % 6) * 10),
                    'status' => $status,
                ]);
            }
        }

        // ---- tickets (126 today = P4,200 | 114 last week = P3,750) -----
        $names = ['Juan Dela Cruz', 'Maria Santos', 'Jose Reyes', 'Ana Lopez', 'Pedro Garcia', 'Liza Mendoza'];
        $methods = ['Cash', 'GCash', 'Pay Maya'];
        $make = function ($prefix, $day, $fifties, $twentyFives) use ($names, $methods, $routes) {
            $n = 0;
            foreach ([[$fifties, 50], [$twentyFives, 25]] as [$count, $fare]) {
                for ($i = 0; $i < $count; $i++, $n++) {
                    Ticket::create([
                        'ticket_no' => sprintf('%s-%04d', $prefix, $n + 1),
                        'passenger_name' => $names[$n % 6], 'route' => $routes[$n % 5],
                        'amount' => $fare, 'payment_method' => $methods[$n % 3],
                        'status' => 'confirmed',
                        'issued_at' => $day->copy()->addMinutes(240 + $n * 4),
                    ]);
                }
            }
        };
        $make('TK', $today, 42, 84);
        $make('TW', $lastWeek, 36, 78);

        // ---- terminal fees (P31,850 today | P29,491 last week) ----------
        for ($i = 1; $i <= 7; $i++) {
            FeeCollection::create(['name' => "Terminal fee batch $i", 'amount' => 4550, 'collected_on' => $today]);
            FeeCollection::create(['name' => "Terminal fee batch $i", 'amount' => 4213, 'collected_on' => $lastWeek]);
        }

        // ---- complaints -------------------------------------------------
        $complaint = fn ($no, $name, $subject, $status, $when) => Complaint::create([
            'complaint_no' => $no, 'passenger_name' => $name, 'subject' => $subject,
            'status' => $status, 'created_at' => $when, 'updated_at' => $when,
        ]);
        $complaint('CP-001', 'Juan Dela Cruz', 'overcharging Surigao - Butuan', 'open',     now()->subHour());
        $complaint('CP-002', 'Maria Santos',   'delay VAN-017',                 'open',     now()->subHours(2));
        $complaint('CP-003', 'Jose Reyes',     'rude staff',                    'pending',  now()->subDays(10));
        $complaint('CP-004', 'Ana Lopez',      'overcrowding',                  'resolved', now()->subDays(9));
        $complaint('CP-005', 'Pedro Garcia',   'missing baggage',               'resolved', now()->subDays(12));

        // ---- lost & found -----------------------------------------------
        $lost = fn ($ref, $item, $who, $status, $when) => LostItem::create([
            'reference_no' => $ref, 'item' => $item, 'passenger_name' => $who,
            'status' => $status, 'created_at' => $when, 'updated_at' => $when,
        ]);
        $lost('LF-001', 'Black Backpack', 'Juan Dela Cruz', 'found',   now()->subHours(3));
        $lost('LF-002', 'Umbrella',       'Jose Reyes',     'pending', now()->subDays(9));
        $lost('LF-003', 'Wallet',         'Maria Santos',   'claimed', now()->subDays(12));

        // ---- announcements ----------------------------------------------
        $ann = fn ($title, $msg, $type, $when) => Announcement::create([
            'title' => $title, 'message' => $msg, 'type' => $type, 'status' => 'active', 'published_at' => $when,
        ]);
        $ann('Holiday Schedule Advisory', 'Extended trip hours will be available on October 31, 2025 for holiday travel.', 'Schedule', '2025-06-06 08:00:00');
        $ann('Safety Notice', 'Reminder: Maximum 80 km/h will be strictly enforced for all drivers.', 'Safety', '2025-06-03 08:00:00');
        $ann('General Announcement', 'Please arrive at least 15 minutes before departure.', 'Info', '2025-06-01 08:00:00');
        $ann('New', 'Holiday advisory kicks in this afternoon. Please brief staff accordingly.', 'Info', now());
    }
}
