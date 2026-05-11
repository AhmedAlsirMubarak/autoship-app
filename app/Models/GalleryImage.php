<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class GalleryImage extends Model {
    use SoftDeletes;

    protected $fillable = 
    
    ['title','caption','path','category','is_published','sort_order','uploaded_by'];
    protected $casts =
    
    ['is_published'=>'boolean'];
    public function url(): string { return $this->path ? '/storage/' . $this->path : ''; }
}
