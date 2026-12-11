<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\RouteFare;
use App\Models\SalesRecord;
use App\Models\Staff;
use App\Models\TerminalRoute;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data that matches the mockups.
 *   php artisan db:seed --class=CompanyDemoSeeder
 * Login: company@terminaltrack.test / password
 */
class CompanyDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'company@terminaltrack.test')->first() ?? new User();
        $user->forceFill([
            'name'              => 'Caraga Bus Lines',
            'username'          => 'caragabus',
            'email'             => 'company@terminaltrack.test',
            'role'              => 'company',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
        ])->save();

        if (Vehicle::where('user_id', $user->id)->exists()) {
            $this->command?->info('Demo data already present for this account – skipped.');
            return;
        }
        $uid = $user->id;

        // Vehicles
        $v = [];
        foreach ([['Bus 101', 'Bus', 45, 'active'], ['Bus 102', 'Bus', 45, 'active'], ['Bus 103', 'Bus', 45, 'active'],
                  ['Bus 104', 'Bus', 45, 'active'], ['Van 05', 'Van', 15, 'active'], ['Van 06', 'Van', 15, 'inactive']] as $i => [$name, $type, $seats, $status]) {
            $v[$name] = Vehicle::create(['user_id' => $uid, 'name' => $name, 'plate_no' => 'TT-' . (1001 + $i), 'type' => $type, 'seats' => $seats, 'status' => $status]);
        }

        // Routes, stops and fares
        $mk = function (string $from, string $to, array $between, array $bus, array $van) use ($uid) {
            $route = TerminalRoute::create(['user_id' => $uid, 'origin' => $from, 'destination' => $to]);
            $stops = collect([$from])->merge($between)->push($to);
            foreach ($stops as $i => $name) {
                $stop = $route->stops()->create(['name' => $name, 'position' => $i]);
                if ($i > 0) {
                    RouteFare::create(['route_stop_id' => $stop->id, 'vehicle_type' => 'Bus', 'amount' => $bus[$i - 1]]);
                    RouteFare::create(['route_stop_id' => $stop->id, 'vehicle_type' => 'Van', 'amount' => $van[$i - 1]]);
                }
            }
            return $route;
        };
        $butuan = $mk('Surigao City', 'Butuan City', ['Placer', 'Cantilan'], [60, 150, 250], [80, 180, 300]);
        $tandag = $mk('Surigao City', 'Tandag City', ['Cantilan'], [150, 220], [180, 260]);
        $cdo    = $mk('Butuan City', 'Cagayan de Oro', ['Buenavista'], [120, 300], [150, 350]);

        // Drivers, conductors, assignments
        $people = [
            ['Juan Dela Cruz', 'Driver',    '09123456789', 'D-123456', 'active',   'Bus 101', $butuan],
            ['Maria Santos',   'Conductor', '09129876543', 'C-987654', 'active',   'Bus 101', $butuan],
            ['Pedro Reyes',    'Driver',    '09126543210', 'D-654321', 'active',   'Bus 102', $butuan],
            ['Ana Lim',        'Conductor', '09127778888', 'C-112233', 'inactive', 'Bus 103', $tandag],
            ['Ramon Garcia',   'Driver',    '09129998877', 'D-778899', 'active',   'Bus 104', $cdo],
        ];
        foreach ($people as [$name, $role, $contact, $license, $status, $unit, $route]) {
            $s = Staff::create(['user_id' => $uid, 'name' => $name, 'role' => $role, 'contact' => $contact,
                'license_no' => $license, 'terminal_route_id' => $route->id, 'status' => $status]);
            Assignment::create(['user_id' => $uid, 'staff_id' => $s->id, 'vehicle_id' => $v[$unit]->id,
                'terminal_route_id' => $route->id, 'status' => $status]);
        }

        // Today's trips
        $trips = [];
        foreach ([['Bus 101', $butuan, '06:00', 'departed'], ['Bus 102', $butuan, '08:00', 'about_to_depart'],
                  ['Van 05', $tandag, '09:30', 'standby'], ['Bus 103', $tandag, '11:00', 'scheduled'],
                  ['Bus 104', $butuan, '13:00', 'standby']] as [$unit, $route, $time, $status]) {
            $t = (new Trip)->forceFill([
                'user_id' => $uid, 'vehicle_id' => $v[$unit]->id, 'terminal_route_id' => $route->id, 'route' => $route->name,
                'trip_date' => today()->toDateString(), 'departure_time' => $time . ':00', 'status' => $status,
                'standby_at' => in_array($status, ['standby', 'about_to_depart']) ? now()->subMinutes(rand(5, 60)) : null,
            ]);
            $t->save();
            $trips[$unit] = $t;
        }

        // A few tickets to test scanning (codes TT-0001 … TT-0004)
        foreach (['Lea Mendoza', 'Carlo Bautista', 'Joy Aquino', 'Mark Villar'] as $i => $passenger) {
            (new Ticket)->forceFill([
                'user_id' => null, 'trip_id' => $trips['Bus 102']->id, 'seat_no' => (1 + $i) . 'A',
                'ticket_no' => 'TT-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT), 'passenger_name' => $passenger,
                'route' => $butuan->name, 'amount' => 250, 'payment_method' => 'cash', 'status' => 'paid', 'issued_at' => now(),
            ])->save();
        }

        // Sales & fees
        foreach ([[1, 1450, 126, 'ticket_sales', 'completed', 'Bus 102', $butuan], [2, 320, 0, 'fees', 'pending', 'Bus 101', $butuan],
                  [3, 1320, 98, 'ticket_sales', 'completed', 'Bus 104', $tandag], [30, 150, 0, 'fees', 'pending', 'Bus 103', $cdo]] as [$hoursAgo, $amt, $qty, $type, $status, $unit, $route]) {
            SalesRecord::create(['user_id' => $uid, 'recorded_at' => now()->subHours($hoursAgo), 'terminal_route_id' => $route->id,
                'vehicle_id' => $v[$unit]->id, 'type' => $type, 'quantity' => $qty, 'amount' => $amt, 'status' => $status]);
        }
    }
}
