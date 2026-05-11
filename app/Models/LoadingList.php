<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class LoadingList extends Model {

    protected $fillable =

     ['list_number','container_id','created_by','status','scheduled_date','instructions'];

    protected $casts =
     ['scheduled_date'=>'date'];

    public function container()
     { return $this->belongsTo(Container::class); }

    protected static function booted() {
        static::creating(fn($l) => $l->list_number ??= 'LL-'.str_pad(static::count()+1,5,'0',STR_PAD_LEFT));
    }
}
