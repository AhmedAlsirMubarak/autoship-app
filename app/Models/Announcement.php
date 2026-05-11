<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Announcement extends Model {
    use SoftDeletes;
    protected $fillable = 
    ['created_by','title','body','audience','priority','is_published','published_at','expires_at'];


    protected $casts = 
    ['is_published'=>'boolean','published_at'=>'datetime','expires_at'=>'datetime'];

    public function creator() 
    { return $this->belongsTo(User::class,'created_by'); }
}
