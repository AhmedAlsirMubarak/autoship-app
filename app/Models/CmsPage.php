<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsPage extends Model {
    protected $fillable = ['slug','meta_title','meta_description','is_published'];
    protected $casts    = ['is_published' => 'boolean'];

    public function sections() {
        return $this->hasMany(CmsPageSection::class, 'page_id')->orderBy('sort_order');
    }

    public function section(string $key): ?CmsPageSection {
        return $this->sections->firstWhere('section_key', $key);
    }

    public static function findBySlug(string $slug): self {
        return static::with('sections')->firstOrCreate(
            ['slug' => $slug],
            ['meta_title' => ucfirst($slug), 'is_published' => true]
        );
    }
}
