<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PartImage extends Model {
    protected $fillable = ['part_id','path','caption','sort_order'];

    public function part() { return $this->belongsTo(Part::class); }

    public function url(): string { return $this->path ? '/storage/' . $this->path : ''; }
}
