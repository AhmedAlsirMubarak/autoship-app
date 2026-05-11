<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VehicleDocument extends Model {
    protected $fillable = ['vehicle_id','document_type','label','path','original_filename','uploaded_by'];

    const TYPE_LABELS = [
        'invoice'      => 'Invoice',
        'title'        => 'Title',
        'bill_of_sale' => 'Bill of Sale',
        'customs'      => 'Customs Document',
        'other'        => 'Other',
    ];

    public function typeLabel(): string
    { return self::TYPE_LABELS[$this->document_type] ?? $this->document_type; }

    public function displayName(): string
    { return $this->label ?: $this->typeLabel(); }

    public function url(): string
    { return $this->path ? '/storage/' . $this->path : ''; }

    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
