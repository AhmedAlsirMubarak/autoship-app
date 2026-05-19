<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Container extends Model {
    use SoftDeletes;
    protected $fillable =
    ['container_number','booking_number','vessel_name','voyage_number','shipping_line','container_type','origin_port',
    'destination_port','destination_country','etd','eta','actual_departure','actual_arrival',
    'gate_cutoff','status','bl_number','tracking_url','max_capacity','notes'];
    
    protected $casts = 
    ['etd'=>'date','eta'=>'date','actual_departure'=>'date','actual_arrival'=>'date','gate_cutoff'=>'date'];

    public function vehicles()
    { return $this->belongsToMany(Vehicle::class)
    ->withPivot('position','loaded_at','added_by')->withTimestamps(); }

    public function images()
    { return $this->hasMany(ContainerImage::class)->orderBy('sort_order'); }

    public function loadingLists() { return $this->hasMany(LoadingList::class); }

    public function documents() { return $this->hasMany(ContainerDocument::class)->orderBy('document_type'); }

    public function getAvailableSlotsAttribute()
    { return $this->max_capacity - ($this->vehicles_count ?? $this->vehicles()->count()); }

    public function getIsFullAttribute()
    { return $this->getAvailableSlotsAttribute() <= 0; }
}
