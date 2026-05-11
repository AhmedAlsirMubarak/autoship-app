<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class ConditionReport extends Model {
    protected $fillable = 
    ['vehicle_id','inspected_by','inspected_at','body_condition','front_damage','rear_damage',
    'left_damage','right_damage','top_damage','undercarriage_damage','windshield_cracked','windows_ok','engine_condition',
    'transmission_condition','battery_present','spare_tire_present','interior_condition','airbag_deployed','key_count','damage_description','inspector_notes'];
    
    protected $casts = 
    ['inspected_at'=>'datetime','front_damage'=>'boolean','rear_damage'=>'boolean','left_damage'=>'boolean','right_damage'=>'boolean','top_damage'=>'boolean','undercarriage_damage'=>'boolean','windshield_cracked'=>'boolean','windows_ok'=>'boolean','battery_present'=>'boolean','spare_tire_present'=>'boolean','airbag_deployed'=>'boolean'];
    
    public function inspector()
     { return $this->belongsTo(User::class,'inspected_by'); }
}
