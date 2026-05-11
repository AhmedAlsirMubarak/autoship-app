<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Selection extends Model {
    use SoftDeletes;
    protected $fillable = 
    ['selection_code','buyer_id','created_by','status','buyer_notes','admin_notes','submitted_at','approved_at','approved_by'];

    protected $casts = ['submitted_at'=>'datetime','approved_at'=>'datetime'];

    public function buyer()  
    { return $this->belongsTo(Buyer::class); }

    public function vehicles()
    { return $this->belongsToMany(Vehicle::class)->withPivot('agreed_price','currency')->withTimestamps(); }

    public function creator()
    { return $this->belongsTo(User::class,'created_by'); }
    
    protected static function booted() {
        static::creating(fn($s) => $s->selection_code ??= 'SEL-'.str_pad(static::withTrashed()->count()+1,5,'0',STR_PAD_LEFT));
    }
}
