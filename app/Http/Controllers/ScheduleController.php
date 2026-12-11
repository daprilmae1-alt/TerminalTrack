<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\TerminalRoute;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\Vehicle;
use App\Support\Fmt;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    private const QUEUE = ['scheduled', 'standby', 'about_to_depart', 'loading', 'on_queue', 'pending'];
    private const LOADING = ['standby', 'about_to_depart', 'loading', 'on_queue'];

    private function parseDate($value): ?Carbon
    {
        $value = trim((string) $value);
        if ($value === '') return null;
        try {
            // date picker sends m-d-Y (e.g. 12-10-2026 = Dec 10)
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $value)) {
                return Carbon::createFromFormat('m-d-Y', $value);
            }
            return Carbon::parse($value);
        } catch (\Throwable $e) { return null; }
    }

    private function clock($time): string
    {
        return $time ? Carbon::parse($time)->format('h:i A') : '—';
    }

    private function seats(?Vehicle $v): int
    {
        return $v ? (int) ($v->seats ?: $v->capacity) : 0;
    }

    private function crewFor($vehicleIds): array
    {
        $crew = [];
        Assignment::with('staff')->where('status', 'active')
            ->whereIn('vehicle_id', collect($vehicleIds)->filter()->unique()->all())
            ->get()
            ->each(function ($a) use (&$crew) {
                if (! $a->staff) return;
                $slot = strtolower($a->staff->role) === 'conductor' ? 'conductor' : 'driver';
                $crew[$a->vehicle_id][$slot] ??= $a->staff->name;
            });

        return $crew;
    }

    private function todayTrips(array $statuses = [])
    {
        return Trip::with('vehicle')
            ->whereDate('trip_date', today())
            ->when($statuses, fn ($q) => $q->whereIn('status', $statuses))
            ->orderBy('departure_time')
            ->get();
    }

    private function tripRow(Trip $t, array $crew): array
    {
        $time = $this->clock($t->departure_time);
        if ($t->trip_date && ! $t->trip_date->isToday()) {
            $time = $t->trip_date->format('M d') . ' · ' . $time;
        }

        return [
            'id'      => $t->id,
            'time'    => $time,
            'route'   => $t->route,
            'vehicle' => optional($t->vehicle)->plate_no ?: '—',
            'driver'  => $crew[$t->vehicle_id]['driver'] ?? '—',
            'type'    => optional($t->vehicle)->type ?: '—',
            'status'  => Fmt::label($t->status),
        ];
    }

    public function trips(Request $request)
    {
        $day    = $this->parseDate($request->query('date'));
        $route  = trim((string) $request->query('route', ''));
        $type   = trim((string) $request->query('type', ''));
        $status = Fmt::key($request->query('status', ''));

        $list = Trip::with('vehicle')
            ->when($day,
                fn ($q) => $q->whereDate('trip_date', $day),
                fn ($q) => $q->whereDate('trip_date', '>=', today()))
            ->when($route !== '',  fn ($q) => $q->where('route', $route))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($type !== '',   fn ($q) => $q->whereHas('vehicle', fn ($v) => $v->where('type', $type)))
            ->orderBy('trip_date')->orderBy('departure_time')
            ->limit(300)->get();

        $crew  = $this->crewFor($list->pluck('vehicle_id'));
        $trips = $list->map(fn ($t) => $this->tripRow($t, $crew))->all();

        $routes = TerminalRoute::orderBy('origin')->get()->map->name
            ->merge(Trip::query()->distinct()->pluck('route'))
            ->filter()->unique()->values()->all();

        $types    = ['Bus', 'Van', 'Mini-bus', 'Multicab'];
        $statuses = ['Scheduled', 'Standby', 'About To Depart', 'On Queue', 'Loading', 'On Trip', 'Active', 'Pending', 'Departed', 'Cancelled'];

        return view('pages.schedule.trips', compact('trips', 'routes', 'types', 'statuses'));
    }

    public function showTrip($id)
    {
        $t    = Trip::with('vehicle')->findOrFail($id);
        $trip = $this->tripRow($t, $this->crewFor([$t->vehicle_id])) + [
            'trip_date' => optional($t->trip_date)->format('Y-m-d'),
            'remarks'   => '',
        ];

        return view('pages.schedule.trips-show', compact('trip'));
    }

    public function standby()
    {
        $units = $this->todayTrips(['standby'])->map(fn ($t) => [
            'plate'    => optional($t->vehicle)->plate_no ?: '—',
            'type'     => optional($t->vehicle)->type ?: '—',
            'capacity' => $this->seats($t->vehicle),
            'location' => $t->route,
            'status'   => 'Standby',
        ])->all();

        return view('pages.schedule.standby', compact('units'));
    }

    public function queue()
    {
        $trips = Trip::with('vehicle')
            ->whereDate('trip_date', today())
            ->whereIn('status', self::QUEUE)
            ->orderByRaw('standby_at IS NULL')
            ->orderBy('standby_at')
            ->orderBy('departure_time')
            ->get();

        $filled = Ticket::whereIn('trip_id', $trips->pluck('id'))
            ->where('status', '!=', 'cancelled')
            ->selectRaw('trip_id, count(*) as c')
            ->groupBy('trip_id')
            ->pluck('c', 'trip_id');

        $queue = $trips->map(fn ($t) => [
            'plate'      => optional($t->vehicle)->plate_no ?: '—',
            'route'      => $t->route,
            'start'      => $this->clock($t->departure_time),
            'passengers' => ($filled[$t->id] ?? 0) . '/' . $this->seats($t->vehicle),
            'status'     => Fmt::label($t->status),
        ])->all();

        return view('pages.schedule.queue', compact('queue'));
    }

    public function assignments()
    {
        $trips = Trip::with('vehicle')
            ->whereDate('trip_date', '>=', today())
            ->orderBy('trip_date')->orderBy('departure_time')
            ->limit(300)->get();
        $crew = $this->crewFor($trips->pluck('vehicle_id'));

        $assignments = $trips->map(function ($t) use ($crew) {
            $driver    = $crew[$t->vehicle_id]['driver'] ?? null;
            $conductor = $crew[$t->vehicle_id]['conductor'] ?? null;

            return [
                'plate'     => optional($t->vehicle)->plate_no ?: '—',
                'route'     => $t->route,
                'driver'    => $driver ?? 'N/A',
                'conductor' => $conductor ?? 'N/A',
                'status'    => ($driver || $conductor) ? 'Assigned' : 'Unassigned',
            ];
        })->values()->all();

        return view('pages.schedule.assignments', compact('assignments'));
    }

    public function departures()
    {
        $departures = $this->todayTrips()
            ->reject(fn ($t) => $t->status === 'cancelled')
            ->map(fn ($t) => [
                'plate'     => optional($t->vehicle)->plate_no ?: '—',
                'route'     => $t->route,
                'scheduled' => $this->clock($t->departure_time),
                'actual'    => $t->status === 'departed' ? $t->updated_at->format('h:i A') : '--',
                'status'    => Fmt::label($t->status),
            ])->values()->all();

        return view('pages.schedule.departures', compact('departures'));
    }
}