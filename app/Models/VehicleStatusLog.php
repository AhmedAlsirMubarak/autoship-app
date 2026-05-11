<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VehicleStatusLog extends Model {
    public $timestamps = false;

    const UPDATED_AT = null;

    protected $fillable = ['vehicle_id','changed_by','from_status','to_status','note'];

    protected $casts = ['created_at' => 'datetime'];
    
    public function changedBy() { return $this->belongsTo(User::class,'changed_by'); }
}
