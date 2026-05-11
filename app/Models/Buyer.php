<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Buyer extends Model {
    use SoftDeletes;
    
    protected $fillable =
    ['user_id','buyer_code','type','company_name','contact_name','email','phone','country','city','address','tax_id','status','notes'];

    public function displayName(): string
    {
        return $this->type === 'individual'
            ? $this->contact_name
            : ($this->company_name ?: $this->contact_name);
    }

    public function isCompany(): bool { return $this->type === 'company'; }

    public function vehicles()  
    { return $this->hasMany(Vehicle::class); }

    public function selections() 
    { return $this->hasMany(Selection::class); }

    public function parts()
    { return $this->hasMany(Part::class); }

    public function user()
    { return $this->belongsTo(User::class); }

    protected static function booted() {
        static::creating(fn($b) => $b->buyer_code ??= 'BYR-'.str_pad(static::withTrashed()->count()+1,4,'0',STR_PAD_LEFT));
    }
}
