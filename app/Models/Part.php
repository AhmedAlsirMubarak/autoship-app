<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Part extends Model {
    use SoftDeletes;
    protected $fillable =
     ['vehicle_id','buyer_id','part_number','name','category','condition','quantity',
     'unit_price','weight_lbs','origin_location','status','description'];

    public function vehicle() 
    { return $this->belongsTo(Vehicle::class); }
    
    public function buyer()
    { return $this->belongsTo(Buyer::class); }

    public function images()
    { return $this->hasMany(PartImage::class)->orderBy('sort_order'); }

    protected static function booted() {
        static::creating(fn($p) => $p->part_number ??= 'PRT-'.str_pad(static::withTrashed()->count()+1,5,'0',STR_PAD_LEFT));
    }
}
