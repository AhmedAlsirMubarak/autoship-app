<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ContainerImage extends Model {
    protected $fillable = ['container_id','path','caption','sort_order'];

    public function url(): string
    { return $this->path ? '/storage/' . $this->path : ''; }
}
