<?php
namespace App\Services;
use App\Models\{Vehicle, VehicleStatusLog, User};
use Illuminate\Validation\ValidationException;

class VehicleService {
    const TRANSITIONS = [
        'pending'        => ['in_yard','cancelled'],
        'in_yard'        => ['inspected','cancelled'],
        'inspected'      => ['selected','loading','cancelled'],
        'selected'       => ['loading','cancelled'],
        'loading'        => ['loaded','inspected'],
        'loaded'         => ['in_transit'],
        'in_transit'     => ['at_destination','cancelled'],
        'at_destination' => ['delivered'],
        'delivered'      => [],
        'cancelled'      => ['pending'],
    ];

    public function create(array $data): Vehicle {
        $data['stock_number'] ??= 'STK-'.date('Y').'-'.str_pad(Vehicle::withTrashed()->count()+1,5,'0',STR_PAD_LEFT);
        return Vehicle::create($data);
    }

    public function update(Vehicle $v, array $data): Vehicle {
        $v->update($data);
        return $v->fresh();
    }

    public function transition(Vehicle $vehicle, string $to, User $by, string $note = ''): void {
        $from = $vehicle->status;
        $allowed = self::TRANSITIONS[$from] ?? [];
        if (!in_array($to, $allowed)) {
            throw ValidationException::withMessages(['status' => "Cannot move from {$from} to {$to}."]);
        }
        $vehicle->update(['status' => $to]);
        VehicleStatusLog::create(['vehicle_id'=>$vehicle->id,'changed_by'=>$by->id,'from_status'=>$from,'to_status'=>$to,'note'=>$note]);
    }
}
