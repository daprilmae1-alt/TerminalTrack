<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\FeeCollection;
use App\Models\LostItem;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $today        = now()->startOfDay();
        $sameDayLastW = $today->copy()->subWeek();
        $weekAgo      = now()->subDays(7);
        $twoWeeksAgo  = now()->subDays(14);

        // ---- stat cards -------------------------------------------------
        // Trips / tickets compare today with the same weekday last week.
        // Active units compare with units that already existed a week ago.
        // Complaints and lost items compare "filed in the last 7 days"
        // with "filed in the 7 days before that".
        $activeUnits = Vehicle::whereIn('status', Vehicle::ACTIVE)->count();
        $activePrev  = Vehicle::whereIn('status', Vehicle::ACTIVE)->where('created_at', '<=', $weekAgo)->count();

        $onQueue     = Trip::whereDate('trip_date', $today)->where('status', 'on_queue')->count();
        $onQueuePrev = Trip::whereDate('trip_date', $sameDayLastW)->where('status', 'on_queue')->count();

        $departed     = Trip::whereDate('trip_date', $today)->where('status', 'departed')->count();
        $departedPrev = Trip::whereDate('trip_date', $sameDayLastW)->where('status', 'departed')->count();

        $openComplaints = Complaint::whereIn('status', ['open', 'pending'])->count();
        $complaintsNow  = Complaint::where('created_at', '>', $weekAgo)->count();
        $complaintsPrev = Complaint::whereBetween('created_at', [$twoWeeksAgo, $weekAgo])->count();

        $openLost  = LostItem::where('status', '!=', 'claimed')->count();
        $lostNow   = LostItem::where('created_at', '>', $weekAgo)->count();
        $lostPrev  = LostItem::whereBetween('created_at', [$twoWeeksAgo, $weekAgo])->count();

        $passengers     = Ticket::whereDate('issued_at', $today)->where('status', '!=', 'cancelled')->count();
        $passengersPrev = Ticket::whereDate('issued_at', $sameDayLastW)->where('status', '!=', 'cancelled')->count();

        $stats = [
            ['label' => 'Active units',       'value' => $activeUnits,    'delta' => $activeUnits - $activePrev,        'color' => 'blue',   'icon' => 'bus'],
            ['label' => 'On queue',           'value' => $onQueue,        'delta' => $onQueue - $onQueuePrev,           'color' => 'amber',  'icon' => 'queue'],
            ['label' => 'Departed today',     'value' => $departed,       'delta' => $departed - $departedPrev,         'color' => 'green',  'icon' => 'calendar'],
            ['label' => 'Pending complaints', 'value' => $openComplaints, 'delta' => $complaintsNow - $complaintsPrev,  'color' => 'purple', 'icon' => 'megaphone'],
            ['label' => 'Open lost & found',  'value' => $openLost,       'delta' => $lostNow - $lostPrev,              'color' => 'red',    'icon' => 'clipboard'],
            ['label' => 'Total passengers',   'value' => $passengers,     'delta' => $passengers - $passengersPrev,     'color' => 'cyan',   'icon' => 'people'],
        ];

        // ---- queue activity today ---------------------------------------
        $queue = Trip::with('vehicle')
            ->whereDate('trip_date', $today)
            ->whereIn('status', ['active', 'on_trip', 'loading', 'on_queue', 'pending'])
            ->orderBy('departure_time')
            ->limit(4)
            ->get();

        // ---- revenue today ----------------------------------------------
        $sales     = (float) Ticket::whereDate('issued_at', $today)->where('status', '!=', 'cancelled')->sum('amount');
        $salesPrev = (float) Ticket::whereDate('issued_at', $sameDayLastW)->where('status', '!=', 'cancelled')->sum('amount');
        $fees      = (float) FeeCollection::whereDate('collected_on', $today)->sum('amount');
        $feesPrev  = (float) FeeCollection::whereDate('collected_on', $sameDayLastW)->sum('amount');

        $revenue = [
            'sales'      => $sales,
            'sales_pct'  => $this->pct($sales, $salesPrev),
            'fees'       => $fees,
            'fees_pct'   => $this->pct($fees, $feesPrev),
            'total'      => $sales + $fees,
            'total_pct'  => $this->pct($sales + $fees, $salesPrev + $feesPrev),
        ];

        // ---- announcements ----------------------------------------------
        $published = Announcement::where('status', 'active')->orderByDesc('published_at');
        $latest        = (clone $published)->first();
        $announcements = (clone $published)->skip(1)->take(3)->get();

        // ---- need attention (newest open complaints + lost items) -------
        $attention = Complaint::whereIn('status', ['open', 'pending'])->latest()->take(3)->get()
            ->map(fn ($c) => ['text' => 'Complaint: ' . $c->subject, 'at' => $c->created_at])
            ->concat(
                LostItem::where('status', '!=', 'claimed')->latest()->take(3)->get()
                    ->map(fn ($l) => ['text' => 'Lost item: ' . strtolower($l->item), 'at' => $l->created_at])
            )
            ->sortByDesc('at')
            ->take(3)
            ->values();

        $hour     = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');

        return view('dashboard.admin', compact(
            'stats', 'queue', 'revenue', 'announcements', 'latest', 'attention', 'greeting', 'openComplaints'
        ));
    }

    /** Percent change, or null when there is nothing to compare with. */
    private function pct(float $now, float $before): ?int
    {
        return $before > 0 ? (int) round(($now - $before) / $before * 100) : null;
    }
}
