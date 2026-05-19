<?php
namespace App\Http\Controllers;
use App\Models\{Vehicle,Container,Buyer,Selection};

class DashboardController extends Controller {
    public function index() {
        $byStatus = Vehicle::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');

        $stats = [
            'vehicles'           => $byStatus->sum(),
            'in_transit'         => $byStatus->get('in_transit', 0),
            'pending_inspection' => $byStatus->get('in_yard', 0),
            'delivered_month'    => Vehicle::where('status','delivered')->whereMonth('updated_at',now()->month)->count(),
            'active_containers'  => Container::whereIn('status',['open','loading','sealed','in_transit'])->count(),
            'buyers'             => Buyer::where('status','active')->count(),
            'pending_selections' => Selection::where('status','submitted')->count(),
        ];

        $recent             = Vehicle::with('buyer')->latest()->limit(10)->get();
        $containersByStatus = Container::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        return view('dashboard.index', compact('stats','recent','byStatus','containersByStatus'));
    }
}
