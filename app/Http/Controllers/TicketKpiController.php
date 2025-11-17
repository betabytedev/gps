<?php namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TicketKpiController extends Controller
{
    public function index()
    {
        $totalTickets = Ticket::count();
        $resolvedTickets = Ticket::whereNotNull('resolved_at')->count();
        $tickets = Ticket::all();

        $avgResolutionTime = Ticket::whereNotNull('resolved_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, resolved_at)) as avg_resolution_time'))
            ->value('avg_resolution_time');

        $avgClosureTime = Ticket::whereNotNull('closed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, closed_at)) as avg_closure_time'))
            ->value('avg_closure_time');

        $statusCounts = Ticket::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $priorityCounts = Ticket::select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->pluck('count', 'priority');

        return view('admin.kpis', compact(
            'totalTickets', 'resolvedTickets','tickets',
            'avgResolutionTime', 'avgClosureTime',
            'statusCounts', 'priorityCounts'
        ));
    }
}
