<?php
namespace App\Http\Controllers;
use App\Models\{Vehicle, ConditionReport};
use App\Services\VehicleService;
use Illuminate\Http\Request;

class ConditionReportController extends Controller {
    public function store(Request $req, Vehicle $vehicle) {
        $data = $req->validate([
            'body_condition'=>['nullable','in:excellent,good,fair,poor'],
            'front_damage'=>['boolean'],'rear_damage'=>['boolean'],
            'left_damage'=>['boolean'],'right_damage'=>['boolean'],
            'top_damage'=>['boolean'],'undercarriage_damage'=>['boolean'],
            'windshield_cracked'=>['boolean'],'windows_ok'=>['boolean'],
            'engine_condition'=>['required','in:ok,leaking,not_running,missing'],
            'transmission_condition'=>['required','in:ok,slipping,not_working'],
            'battery_present'=>['boolean'],'spare_tire_present'=>['boolean'],
            'interior_condition'=>['nullable','in:excellent,good,fair,poor'],
            'airbag_deployed'=>['boolean'],
            'key_count'=>['required','integer','min:0','max:10'],
            'damage_description'=>['nullable','string'],
            'inspector_notes'=>['nullable','string'],
        ]);
        $data['inspected_by'] = auth()->id();
        $data['inspected_at'] = now();
        $data['vehicle_id']   = $vehicle->id;
        ConditionReport::updateOrCreate(['vehicle_id'=>$vehicle->id], $data);
        if ($vehicle->status === 'in_yard') {
            app(VehicleService::class)->transition($vehicle,'inspected',auth()->user(),'Condition report completed.');
        }
        return redirect()->route('vehicles.show',$vehicle)->with('success','Condition report saved.');
    }
}
