<?php
namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\{Buyer, Message, LoadingList, User};
use Illuminate\Http\Request;

class BuyerPortalController extends Controller {

    private function buyer(): Buyer {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        return $user->buyer;
    }

    public function dashboard() {
        /** @var \App\Models\User $user */
        $user      = auth()->user();
        $buyer     = $this->buyer();
        $vehicles  = $buyer->vehicles()->with(['images','activeContainer'])->latest()->get();
        $messages  = Message::where('to_user_id', $user->id)->where('is_read', false)->count();
        $containers = $buyer->vehicles()
            ->with('activeContainer')
            ->get()
            ->pluck('activeContainer')
            ->flatten()
            ->unique('id');

        return view('portal.dashboard', compact('buyer','vehicles','messages','containers'));
    }

    public function vehicles() {
        $buyer    = $this->buyer();
        $vehicles = $buyer->vehicles()->with(['images','activeContainer','conditionReport'])->latest()->get();
        return view('portal.vehicles', compact('buyer','vehicles'));
    }

    public function vehicleShow(\App\Models\Vehicle $vehicle) {
        abort_unless($vehicle->buyer_id === $this->buyer()->id, 403);
        $vehicle->load(['images','conditionReport','activeContainer.images','statusLogs']);
        return view('portal.vehicle', compact('vehicle'));
    }

    public function containerShow(\App\Models\Container $container) {
        $buyer = $this->buyer();
        abort_unless(
            $container->vehicles()->where('buyer_id', $buyer->id)->exists(),
            403
        );
        $myVehicles = $container->vehicles()->where('buyer_id', $buyer->id)->with('images')->get();
        $loadingList = $container->loadingLists()->latest()->first();
        return view('portal.container', compact('container','myVehicles','loadingList'));
    }

    public function documents() {
        $buyer = $this->buyer();
        $containerIds = $buyer->vehicles()
            ->join('container_vehicle', 'vehicles.id', '=', 'container_vehicle.vehicle_id')
            ->pluck('container_vehicle.container_id')
            ->unique();

        $loadingLists = LoadingList::whereIn('container_id', $containerIds)
            ->with('container')
            ->latest()
            ->get();

        $vehicles = $buyer->vehicles()->with('conditionReport')->whereHas('conditionReport')->get();

        return view('portal.documents', compact('loadingLists','vehicles'));
    }

    public function messages() {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $uid  = $user->id;

        $messages = Message::where(function($q) use ($uid) {
                $q->where('to_user_id', $uid)
                  ->orWhere('from_user_id', $uid);
            })
            ->with(['sender','recipient','vehicle'])
            ->latest()
            ->get();

        Message::where('to_user_id', $uid)->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $vehicles = $this->buyer()->vehicles()->get(['id','stock_number','year','make','model']);
        return view('portal.messages', compact('messages','vehicles'));
    }

    public function sendMessage(Request $req) {
        $req->validate([
            'subject'    => ['required','string','max:255'],
            'body'       => ['required','string','max:3000'],
            'vehicle_id' => ['nullable','exists:vehicles,id'],
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $ops  = User::role(['operations', 'admin'])->first();
        Message::create([
            'from_user_id' => $user->id,
            'to_user_id'   => $ops?->id,
            'vehicle_id'   => $req->vehicle_id,
            'subject'      => $req->subject,
            'body'         => $req->body,
        ]);

        return back()->with('success', 'Message sent.');
    }
}
