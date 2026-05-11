<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ContainerDocument extends Model {
    protected $fillable = ['container_id','document_type','label','path','original_filename','uploaded_by'];

    const TYPE_LABELS = [
        'export_declaration' => 'Export Declaration',
        'release_of_cargo'   => 'Release of Cargo',
        'bill_of_lading'     => 'Bill of Lading',
        'other'              => 'Other',
    ];

    public function typeLabel(): string
    { return self::TYPE_LABELS[$this->document_type] ?? $this->document_type; }

    public function displayName(): string
    { return $this->label ?: $this->typeLabel(); }

    public function url(): string
    { return $this->path ? '/storage/' . $this->path : ''; }

    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
