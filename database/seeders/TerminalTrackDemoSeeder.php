<?php

namespace Database\Seeders;

use App\Models\{Announcement, Assignment, Booking, BusRoute, Company, Complaint, Fare, LostItem, Personnel, Transaction, Trip, User, Vehicle};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** OPTIONAL demo data: php artisan db:seed --class=TerminalTrackDemoSeeder  (creates its own sample users/routes/trips) */
class TerminalTrackDemoSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();   // works even if your User model's $fillable lacks role / phone / etc.

        /* ───────────── accounts: company / user (password for all: "password") ───────────── */
        $owner = User::create(['name' => 'Surigao Express Owner', 'email' => 'company@example.com', 'password' => Hash::make('password'), 'role' => 'company']);
        $company = Company::create(['user_id' => $owner->id, 'name' => 'Surigao Express Lines', 'status' => 'Active']);

        $owner2 = User::create(['name' => 'Coast Lines Owner', 'email' => 'company2@example.com', 'password' => Hash::make('password'), 'role' => 'company']);
        Company::create(['user_id' => $owner2->id, 'name' => 'Mindanao Coast Lines', 'status' => 'Pending']);   // still Pending: approve it from your admin

        $juan = User::create(['name' => 'Juan Dela Cruz', 'email' => 'juan@example.com', 'password' => Hash::make('password'), 'role' => 'user',
            'phone' => '+63 912 345 6789', 'gender' => 'Male', 'date_of_birth' => '1995-05-15']);
        $maria = User::create(['name' => 'Maria Santos', 'email' => 'maria@example.com', 'password' => Hash::make('password'), 'role' => 'user']);
        $carlos = User::create(['name' => 'Carlos Reyes', 'email' => 'carlos@example.com', 'password' => Hash::make('password'), 'role' => 'user']);

        /* ───────────── routes + their stops ───────────── */
        // destination => [km, status, stops (origin first, destination last)]
        $routeData = [
            'Davao' => [320, 'Active', ['Surigao City', 'Butuan City', 'Bayugan', 'San Francisco', 'Tagum City', 'Davao City']],
            'Butuan' => [145, 'Active', ['Surigao City', 'Placer', 'Cantilan', 'Butuan City']],
            'Cebu' => [520, 'Active', ['Surigao City', 'Lipata Port', 'Liloan', 'Hilongos', 'Baybay', 'Ormoc', 'Naga', 'Cebu City']],
            'Nasipit' => [60, 'Active', ['Surigao City', 'Butuan City', 'Nasipit']],
            'Cagayan de Oro' => [280, 'Active', ['Surigao City', 'Butuan City', 'Gingoog', 'Balingoan', 'Cagayan de Oro']],
            'Tandag' => [110, 'Active', ['Surigao City', 'Cantilan', 'Tandag']],
            'Bislig' => [190, 'Inactive', ['Surigao City', 'Tandag', 'Lianga', 'Bislig']],
            'Manila' => [1100, 'Inactive', ['Surigao City', 'Butuan City', 'Cagayan de Oro', 'Iligan City', 'Ozamiz City', 'Dipolog City', 'Dumaguete', 'Batangas Port', 'Manila']],
        ];
        $routes = collect($routeData)->map(function ($r, $dest) {
            $route = BusRoute::create(['name' => "Surigao → {$dest}", 'origin' => 'Surigao', 'destination' => $dest,
                'distance_km' => $r[0], 'stops' => count($r[2]), 'status' => $r[1]]);
            foreach ($r[2] as $i => $stop) {
                $route->stopList()->create(['name' => $stop, 'sort' => $i]);
            }
            return $route;
        })->values();
        $active = $routes->where('status', 'Active')->values();
        $byDest = $routes->keyBy('destination');

        /* ───────────── company: vehicles, fares, staff, assignments ───────────── */
        $vehicles = collect([
            ['Bus 101', 'KAA 1011', 'Bus', 45, 'Active'], ['Bus 102', 'KAA 1022', 'Bus', 45, 'Active'],
            ['Bus 103', 'KAA 1033', 'Bus', 45, 'Active'], ['Bus 104', 'KAA 1044', 'Bus', 45, 'Active'],
            ['Van 05', 'NBC 5055', 'Van', 15, 'Active'], ['Van 06', 'NBC 6066', 'Van', 15, 'Inactive'],
        ])->mapWithKeys(fn ($v) => [$v[0] => Vehicle::create(['company_id' => $company->id, 'name' => $v[0], 'plate_no' => $v[1],
            'type' => $v[2], 'seats' => $v[3], 'status' => $v[4]])]);
        $fleet = $vehicles->where('status', 'Active')->values();

        foreach ($routes as $r) {                                            // fare grows with distance to each stop
            $stops = $r->stopList()->get();
            foreach ($stops as $i => $stop) {
                if ($i === 0) {
                    continue;
                }
                $km = $r->distance_km * $i / ($stops->count() - 1);
                foreach (['Bus' => 2.0, 'Van' => 2.6] as $type => $perKm) {
                    Fare::create(['company_id' => $company->id, 'route_stop_id' => $stop->id, 'vehicle_type' => $type, 'amount' => max(20, round($km * $perKm / 5) * 5)]);
                }
            }
        }

        $staff = collect([
            ['Juan Dela Cruz', 'Driver', '09123456789', 'D-123456', 'Active', 'Butuan'], ['Maria Santos', 'Conductor', '09129876543', 'C-987654', 'Active', 'Butuan'],
            ['Pedro Reyes', 'Driver', '09126543210', 'D-654321', 'Active', 'Butuan'], ['Ana Lim', 'Conductor', '09127778888', 'C-112233', 'Inactive', 'Tandag'],
            ['Ramon Garcia', 'Driver', '09129998877', 'D-778899', 'Active', 'Tandag'], ['Liza Bautista', 'Conductor', '09171234567', 'C-445566', 'Active', 'Butuan'],
            ['Jose Mercado', 'Driver', '09182345678', 'D-223344', 'Active', 'Davao'], ['Carla Ramos', 'Conductor', '09193456789', 'C-334455', 'Active', 'Davao'],
            ['Mark Villanueva', 'Driver', '09204567890', 'D-556677', 'Active', 'Cebu'], ['Rosa Aquino', 'Conductor', '09215678901', 'C-667788', 'Active', 'Cebu'],
            ['Dante Flores', 'Driver', '09226789012', 'D-889900', 'Active', 'Nasipit'], ['Grace Tan', 'Conductor', '09237890123', 'C-990011', 'Inactive', 'Nasipit'],
        ])->map(fn ($p) => Personnel::create(['company_id' => $company->id, 'name' => $p[0], 'role' => $p[1], 'contact' => $p[2],
            'license_no' => $p[3], 'status' => $p[4], 'bus_route_id' => $byDest[$p[5]]->id]));

        foreach ([[0, 'Bus 101', 'Butuan', 'Active'], [1, 'Bus 101', 'Butuan', 'Active'], [2, 'Bus 102', 'Butuan', 'Active'],
                  [5, 'Bus 102', 'Butuan', 'Active'], [3, 'Bus 103', 'Tandag', 'Inactive'], [4, 'Bus 104', 'Tandag', 'Active']] as [$p, $v, $dest, $st]) {
            Assignment::create(['company_id' => $company->id, 'personnel_id' => $staff[$p]->id, 'vehicle_id' => $vehicles[$v]->id,
                'bus_route_id' => $byDest[$dest]->id, 'status' => $st]);
        }

        /* ───────────── 12 trips today (all run by the company) ───────────── */
        $status = ['Completed', 'Completed', 'Completed', 'Completed', 'Ongoing', 'Ongoing', 'Ongoing', 'On Time', 'On Time', 'Delayed', 'On Time', 'On Time'];
        $boarding = ['Departed', 'Departed', 'Departed', 'Departed', 'Departed', 'Departed', 'Departed', 'About to depart', 'Standby', 'Standby', 'Scheduled', 'Scheduled'];
        $standbyAgo = [7 => 40, 8 => 25, 9 => 10];
        $n = 0;
        $trips = collect();
        foreach ($status as $i => $st) {
            // trips 7-10 all load on Surigao → Butuan so the Standby & Boarding queue has several units
            $r = in_array($i, [7, 8, 9, 10]) ? $byDest['Butuan'] : $active[$i % $active->count()];
            $dep = today()->addMinutes(360 + $i * 85);
            $trips->push(Trip::create(['trip_no' => 'TRP-' . str_pad(++$n, 3, '0', STR_PAD_LEFT), 'bus_route_id' => $r->id,
                'bus_no' => 'BUS-' . str_pad($n, 3, '0', STR_PAD_LEFT), 'departure_at' => $dep,
                'arrival_at' => $dep->copy()->addMinutes((int) ($r->distance_km / 50 * 60)), 'status' => $st,
                'company_id' => $company->id, 'vehicle_id' => $fleet[$i % $fleet->count()]->id,
                'boarding_status' => $boarding[$i], 'standby_at' => isset($standbyAgo[$i]) ? now()->subMinutes($standbyAgo[$i]) : null]));
        }
        // Future trips (next 3 days)
        $future = collect();
        foreach ([1, 2, 3] as $d) {
            foreach ($active as $k => $r) {
                $dep = today()->addDays($d)->addMinutes(420 + $k * 120);
                $future->push(Trip::create(['trip_no' => 'TRP-' . str_pad(++$n, 3, '0', STR_PAD_LEFT), 'bus_route_id' => $r->id,
                    'bus_no' => 'BUS-' . str_pad($n, 3, '0', STR_PAD_LEFT), 'departure_at' => $dep,
                    'arrival_at' => $dep->copy()->addMinutes((int) ($r->distance_km / 50 * 60)), 'status' => 'On Time',
                    'company_id' => $company->id, 'vehicle_id' => $fleet[$k % $fleet->count()]->id]));
            }
        }

        /* ───────────── passenger bookings ───────────── */
        $mk = fn ($u, $trip, $seat, $st, $created = null) => tap(Booking::create(['user_id' => $u->id, 'trip_id' => $trip->id,
            'seat_no' => $seat, 'status' => $st, 'created_at' => $created ?? now(), 'updated_at' => $created ?? now()]),
            fn ($b) => $b->update(['code' => 'TBK-' . str_pad($b->id, 4, '0', STR_PAD_LEFT)]));
        $mk($juan, $future[0], '12A', 'Confirmed');
        $mk($juan, $future[1], '7C', 'Confirmed');
        $mk($juan, $future[2], '14B', 'Pending');
        $mk($juan, $future[3], '3D', 'Confirmed');
        $mk($juan, $trips[0], '11C', 'Completed')->update(['boarded_at' => today()->addMinutes(355)]);
        $mk($juan, $trips[1], '2A', 'Completed')->update(['boarded_at' => today()->addMinutes(440)]);
        $mk($maria, $future[4], '5A', 'Confirmed');
        $mk($carlos, $future[5], '6B', 'Confirmed');
        $mk($maria, $trips[8], '4B', 'Confirmed');                      // passengers waiting for today's standby unit
        $mk($carlos, $trips[8], '4C', 'Confirmed');
        $mk($juan, $trips[7], '1A', 'Confirmed');
        // Filler bookings spread over the last 6 days (feeds the dashboard chart)
        foreach (range(0, 23) as $i) {
            $mk($maria, $future[6 + $i % 10], (20 + $i) . 'A', 'Confirmed', now()->subDays(5 - intdiv($i, 4))->subMinutes($i));
        }

        /* ───────────── company sales & fees (today / yesterday / 2 days ago) ───────────── */
        // [days ago, hour, route, vehicle, type, amount]
        foreach ([
            [0, 8, 'Butuan', 'Bus 102', 'Ticket Sales', 1450], [0, 7, 'Tandag', 'Bus 104', 'Ticket Sales', 1320], [0, 6, 'Butuan', 'Bus 101', 'Ticket Sales', 980],
            [0, 9, 'Davao', 'Bus 103', 'Ticket Sales', 2240], [0, 7, 'Butuan', 'Bus 101', 'Fees', 150], [0, 8, 'Tandag', 'Bus 104', 'Fees', 170],
            [1, 18, 'Butuan', 'Bus 101', 'Ticket Sales', 1500], [1, 16, 'Tandag', 'Bus 104', 'Ticket Sales', 2100], [1, 13, 'Butuan', 'Bus 103', 'Ticket Sales', 1120],
            [1, 12, 'Butuan', 'Bus 102', 'Fees', 150], [1, 9, 'Davao', 'Bus 103', 'Fees', 200],
            [2, 17, 'Butuan', 'Bus 102', 'Ticket Sales', 1800], [2, 11, 'Tandag', 'Bus 104', 'Ticket Sales', 1250], [2, 10, 'Butuan', 'Bus 101', 'Fees', 150],
        ] as [$ago, $hour, $dest, $veh, $type, $amount]) {
            Transaction::create(['company_id' => $company->id, 'bus_route_id' => $byDest[$dest]->id, 'vehicle_id' => $vehicles[$veh]->id,
                'type' => $type, 'amount' => $amount, 'occurred_at' => today()->subDays($ago)->setHour($hour)->setMinute(15),
                // older fees were already paid to the terminal; today's are still owed
                'status' => $type === 'Fees' && $ago === 0 ? 'Pending' : 'Completed']);
        }

        /* ───────────── announcements / complaints / lost & found ───────────── */
        foreach ([
            ['🚌', 'Schedule Update', 'We would like to inform all passengers that the 7:00 PM trip to Davao has been rescheduled to 8:00 PM due to traffic conditions.', 'General', 0],
            ['⚠️', 'Terminal Advisory', 'The terminal will be closed from 12:00 AM to 4:00 AM for routine maintenance. We apologize for the inconvenience.', 'Important', 2],
            ['🎫', 'New Route Available', 'We are now offering a new route from Surigao to Butuan. Tickets are now available at the ticketing office and online.', 'General', 5],
            ['🚨', 'Lost & Found', 'A black backpack was found at the terminal waiting area. Please claim it at the administration office.', 'Notice', 8],
            ['🚌', 'Holiday Schedule', 'Please be advised that there will be limited trips on Independence Day. We encourage passengers to plan ahead.', 'General', 10],
        ] as [$icon, $t, $b, $c, $ago]) {
            Announcement::create(['icon' => $icon, 'title' => $t, 'body' => $b, 'category' => $c, 'published_at' => today()->subDays($ago)]);
        }

        foreach ([['Bus was late', 'Schedule', 'In Progress'], ['Rude staff', 'Service', 'In Progress'],
                  ['No seat available', 'Booking', 'Resolved'], ['Cleanliness issue', 'Facility', 'Resolved']] as $i => [$s, $c, $st]) {
            $x = Complaint::create(['user_id' => $juan->id, 'subject' => $s, 'category' => $c, 'status' => $st, 'created_at' => now()->subDays($i + 1)]);
            $x->update(['code' => 'CMP-' . str_pad($x->id, 4, '0', STR_PAD_LEFT)]);
        }

        foreach ([['Black Backpack', 'Bags', 'Waiting Area', 'Found'], ['Smartphone', 'Electronics', 'Platform 3', 'Pending'],
                  ['Wallet', 'Personal Items', 'Terminal Entrance', 'Claimed'], ['Umbrella', 'Others', 'Platform 1', 'Found'],
                  ['ID Card', 'Documents', 'Waiting Area', 'Unclaimed']] as $i => [$n2, $c, $l, $s]) {
            LostItem::create(['user_id' => $juan->id, 'item_name' => $n2, 'category' => $c, 'location' => $l, 'status' => $s, 'created_at' => now()->subDays($i)]);
        }
    }
}
