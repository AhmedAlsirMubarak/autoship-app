<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model {
    use SoftDeletes;
    protected $fillable =
     ['from_user_id','to_user_id','vehicle_id','subject','body','is_read','read_at'];

    protected $casts = ['is_read'=>'boolean','read_at'=>'datetime'];

    public function sender()
    { return $this->belongsTo(User::class,'from_user_id'); }

    public function recipient()
     { return $this->belongsTo(User::class,'to_user_id'); }

    public function vehicle()
    { return $this->belongsTo(Vehicle::class); }
}
