<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class CmsPageSection extends Model {
    protected $fillable = [
        'page_id','section_key','label','title','subtitle','body',
        'button_label','button_url','image','extra','is_visible','sort_order',
    ];

    protected $casts = [
        'extra'      => 'array',
        'is_visible' => 'boolean',
    ];

    public function page() {
        return $this->belongsTo(CmsPage::class, 'page_id');
    }

    public function imageUrl(): ?string {
        return $this->image ? '/storage/' . $this->image : null;
    }
}
