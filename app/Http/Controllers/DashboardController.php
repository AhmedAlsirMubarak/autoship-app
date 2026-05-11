<?php
namespace App\Http\Controllers;
use App\Models\{Vehicle,Container,Buyer,Selection,Message};

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'vehicles'          => Vehicle::count(),
            'in_transit'        => Vehicle::where('status','in_transit')->count(),
            'pending_inspection'=> Vehicle::where('status','in_yard')->count(),
            'delivered_month'   => Vehicle::where('status','delivered')->whereMonth('updated_at',now()->month)->count(),
            'active_containers' => Container::whereIn('status',['open','loading','sealed','in_transit'])->count(),
            'buyers'            => Buyer::where('status','active')->count(),
            'pending_selections'=> Selection::where('status','submitted')->count(),
        ];
        $recent             = Vehicle::with('buyer')->latest()->limit(10)->get();
        $byStatus           = Vehicle::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $containersByStatus = Container::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        return view('dashboard.index', compact('stats','recent','byStatus','containersByStatus'));
    }
}
