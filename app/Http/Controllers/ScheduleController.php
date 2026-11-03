<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // NOTE: every array below is sample data copied from the design.
    // Replace with Eloquent queries (and apply request('route'), request('status') ... filters).

    // Shared sample trips (used by the list and the edit page)
    private function tripsData(): array
    {
        return [
            ['id' => 1, 'time' => '08:00 AM', 'route' => 'Surigao - Butuan',    'vehicle' => 'BUS-204', 'driver' => 'Juan Dela Cruz', 'type' => 'Bus',      'status' => 'On Queue'],
            ['id' => 2, 'time' => '08:30 AM', 'route' => 'Surigao - Butuan',    'vehicle' => 'VAN-017', 'driver' => 'Pedro Santos',   'type' => 'Van',      'status' => 'On Trip'],
            ['id' => 3, 'time' => '09:00 AM', 'route' => 'Surigao - Magpayang', 'vehicle' => 'MB-006',  'driver' => 'Jose Reyes',     'type' => 'Mini-bus', 'status' => 'Loading'],
            ['id' => 4, 'time' => '09:30 AM', 'route' => 'Surigao - Placer',    'vehicle' => 'MC-031',  'driver' => 'Ana Mendoza',    'type' => 'Multicab', 'status' => 'Pending'],
            ['id' => 5, 'time' => '10:00 AM', 'route' => 'Surigao - Tandag',    'vehicle' => 'BUS-205', 'driver' => 'Maria Santos',   'type' => 'Bus',      'status' => 'On Queue'],
            ['id' => 6, 'time' => '10:30 AM', 'route' => 'Surigao - Davao',     'vehicle' => 'BUS-206', 'driver' => 'Mark Torres',    'type' => 'Bus',      'status' => 'Active'],
        ];
    }

    public function trips()
    {
        $trips = $this->tripsData();

        $routes   = ['Surigao - Butuan', 'Surigao - Magpayang', 'Surigao - Placer', 'Surigao - Tandag', 'Surigao - Davao'];
        $types    = ['Bus', 'Van', 'Mini-bus', 'Multicab'];
        $statuses = ['Active', 'On Queue', 'On Trip', 'Loading', 'Pending'];

        return view('pages.schedule.trips', compact('trips', 'routes', 'types', 'statuses'));
    }

    public function createTrip()
    {
        return view('pages.schedule.trip create');
    }

    // Options for the Edit Trip dropdowns (sample data)
    private function editTripOptions(): array
    {
        $trips = $this->tripsData();

        return [
            'routes'       => ['Surigao - Butuan', 'Surigao - Magpayang', 'Surigao - Placer', 'Surigao - Tandag', 'Surigao - Davao'],
            'vehicles'     => array_values(array_unique(array_column($trips, 'vehicle'))),
            'drivers'      => array_values(array_unique(array_column($trips, 'driver'))),
            'vehicleTypes' => ['Bus', 'Van', 'Mini-bus', 'Multicab'],
            'statuses'     => ['Active', 'On Queue', 'On Trip', 'Loading', 'Pending'],
        ];
    }

    // Find one trip and shape it for the edit form
    private function editTripFind($id): ?array
    {
        foreach ($this->tripsData() as $t) {
            if ((int) $t['id'] === (int) $id) {
                return [
                    'id'             => $t['id'],
                    'departure_time' => date('H:i', strtotime($t['time'])),
                    'route'          => $t['route'],
                    'vehicle'        => $t['vehicle'],
                    'driver'         => $t['driver'],
                    'vehicle_type'   => $t['type'],
                    'trip_date'      => '2025-06-01',
                    'status'         => $t['status'],
                    'remarks'        => '',
                ];
            }
        }

        return null;
    }

    // Display Edit Trip page
    public function editTrip($id)
    {
        $trip = $this->editTripFind($id);
        abort_if(! $trip, 404);

        return view('pages.schedule.trips-edit', ['trip' => $trip] + $this->editTripOptions());
    }

    // Save the changes
    public function updateTrip(Request $request, $id)
    {
        abort_if(! $this->editTripFind($id), 404);

        $o = $this->editTripOptions();

        $data = $request->validate([
            'departure_time' => 'required',
            'route'          => 'required|in:' . implode(',', $o['routes']),
            'vehicle'        => 'required|in:' . implode(',', $o['vehicles']),
            'driver'         => 'required|in:' . implode(',', $o['drivers']),
            'vehicle_type'   => 'required|in:' . implode(',', $o['vehicleTypes']),
            'trip_date'      => 'required|date',
            'status'         => 'required|in:' . implode(',', $o['statuses']),
            'remarks'        => 'nullable|string|max:500',
        ]);

        // TODO: save to your database, e.g. Trip::findOrFail($id)->update($data);

        return redirect()->route('schedule.trips')->with('success', 'Trip updated successfully.');
    }

    public function standby()
    {
        $units = [
            ['plate' => 'BUS-207', 'type' => 'Bus',      'capacity' => 50, 'location' => 'Terminal',     'status' => 'Available'],
            ['plate' => 'VAN-018', 'type' => 'Van',      'capacity' => 15, 'location' => 'Terminal',     'status' => 'Available'],
            ['plate' => 'MB-007',  'type' => 'Mini-bus', 'capacity' => 30, 'location' => 'Parking Area', 'status' => 'Available'],
            ['plate' => 'MC-032',  'type' => 'Multicab', 'capacity' => 12, 'location' => 'Terminal',     'status' => 'Available'],
            ['plate' => 'BUS-208', 'type' => 'Bus',      'capacity' => 50, 'location' => 'Parking Area', 'status' => 'Available'],
            ['plate' => 'VAN-019', 'type' => 'Van',      'capacity' => 15, 'location' => 'Terminal',     'status' => 'Available'],
            ['plate' => 'BUS-209', 'type' => 'Bus',      'capacity' => 50, 'location' => 'Terminal',     'status' => 'Available'],
        ];

        return view('pages.schedule.standby', compact('units'));
    }

    public function queue()
    {
        $queue = [
            ['plate' => 'MB-006',  'route' => 'Surigao - Magpayang', 'start' => '09:00 AM', 'passengers' => '24/30', 'status' => 'Loading'],
            ['plate' => 'MC-031',  'route' => 'Surigao - Placer',    'start' => '09:30 AM', 'passengers' => '8/12',  'status' => 'Pending'],
            ['plate' => 'BUS-205', 'route' => 'Surigao - Tandag',    'start' => '10:00 AM', 'passengers' => '36/50', 'status' => 'On Queue'],
            ['plate' => 'BUS-206', 'route' => 'Surigao - Davao',     'start' => '10:30 AM', 'passengers' => '42/50', 'status' => 'Active'],
            ['plate' => 'VAN-018', 'route' => 'Surigao - Butuan',    'start' => '11:00 AM', 'passengers' => '10/15', 'status' => 'Loading'],
            ['plate' => 'BUS-208', 'route' => 'Surigao - Magpayang', 'start' => '11:30 AM', 'passengers' => '28/50', 'status' => 'On Queue'],
        ];

        return view('pages.schedule.queue', compact('queue'));
    }

    public function assignments()
    {
        $assignments = [
            ['plate' => 'BUS-204', 'route' => 'Surigao - Butuan',    'driver' => 'Juan Dela Cruz', 'conductor' => 'Maria Santos',  'status' => 'Assigned'],
            ['plate' => 'VAN-017', 'route' => 'Surigao - Butuan',    'driver' => 'Pedro Santos',   'conductor' => 'N/A',           'status' => 'Assigned'],
            ['plate' => 'MB-006',  'route' => 'Surigao - Magpayang', 'driver' => 'Jose Reyes',     'conductor' => 'Ana Mendoza',   'status' => 'Assigned'],
            ['plate' => 'MC-031',  'route' => 'Surigao - Placer',    'driver' => 'Ana Mendoza',    'conductor' => 'N/A',           'status' => 'Assigned'],
            ['plate' => 'BUS-205', 'route' => 'Surigao - Tandag',    'driver' => 'Maria Santos',   'conductor' => 'Pedro Garcia',  'status' => 'Assigned'],
            ['plate' => 'BUS-206', 'route' => 'Surigao - Davao',     'driver' => 'Mark Torres',    'conductor' => 'Liza Mendoza',  'status' => 'Assigned'],
        ];

        return view('pages.schedule.assignments', compact('assignments'));
    }

    public function departures()
    {
        $departures = [
            ['plate' => 'BUS-204', 'route' => 'Surigao - Butuan',    'scheduled' => '08:00 AM', 'actual' => '08:05 AM', 'status' => 'Departed'],
            ['plate' => 'VAN-017', 'route' => 'Surigao - Butuan',    'scheduled' => '08:30 AM', 'actual' => '08:30 AM', 'status' => 'Departed'],
            ['plate' => 'MB-006',  'route' => 'Surigao - Magpayang', 'scheduled' => '09:00 AM', 'actual' => '--',       'status' => 'Loading'],
            ['plate' => 'MC-031',  'route' => 'Surigao - Placer',    'scheduled' => '09:30 AM', 'actual' => '--',       'status' => 'Pending'],
            ['plate' => 'BUS-205', 'route' => 'Surigao - Tandag',    'scheduled' => '10:00 AM', 'actual' => '--',       'status' => 'On Queue'],
            ['plate' => 'BUS-206', 'route' => 'Surigao - Davao',     'scheduled' => '10:30 AM', 'actual' => '--',       'status' => 'Active'],
        ];

        return view('pages.schedule.departures', compact('departures'));
    }
}