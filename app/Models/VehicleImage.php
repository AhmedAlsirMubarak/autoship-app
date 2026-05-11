<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VehicleImage extends Model {
    protected $fillable = ['vehicle_id','path','category','caption','sort_order'];

    public function url(): string
    { return $this->path ? '/storage/' . $this->path : ''; }
}
