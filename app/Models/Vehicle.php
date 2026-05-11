<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model {
    use SoftDeletes;

    protected $fillable = ['vin','stock_number','buyer_id','year','make','model','trim',
    'color','fuel_type','transmission','mileage','weight_lbs','title_status','title_number',
    'auction_name','auction_lot','purchase_price','purchase_date','origin_location','destination_port',
    'status','has_keys','has_title','is_running','catalytic_converter_present','notes'];
   
    protected $casts = ['purchase_date'=>'date','has_keys'=>'boolean','has_title'=>'boolean',
    'is_running'=>'boolean','catalytic_converter_present'=>'boolean'];
    const STATUSES = ['pending','in_yard','inspected','selected','loading','loaded','in_transit',
    'at_destination','delivered','cancelled'];
    
    public function buyer()
    { return $this->belongsTo(Buyer::class); }
    
    public function images()
    { return $this->hasMany(VehicleImage::class)->orderBy('sort_order'); }
    
    public function conditionReport() 
    { return $this->hasOne(ConditionReport::class)->latestOfMany(); }
    
    public function containers()
    { return $this->belongsToMany(Container::class)->withPivot('position','loaded_at','added_by')->withTimestamps(); }
    
    public function activeContainer()
    { return $this->belongsToMany(Container::class)->whereIn('containers.status',['open','loading','sealed','in_transit']); }
    
    public function statusLogs()
    { return $this->hasMany(VehicleStatusLog::class)->latest('created_at'); }

    public function documents()
    { return $this->hasMany(VehicleDocument::class)->orderBy('document_type'); }
    
    public function getFullNameAttribute()
    { return "{$this->year} {$this->make} {$this->model}"; }
}
