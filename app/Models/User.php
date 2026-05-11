<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable {
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name','email','password','is_active'];

    protected $hidden   = ['password','remember_token'];
    
    protected $casts    = ['email_verified_at'=>'datetime','password'=>'hashed'];
    
    public function buyer()          { return $this->hasOne(Buyer::class); }

    public function messages()      { return $this->hasMany(Message::class,'to_user_id'); }
    
    public function sentMessages()  { return $this->hasMany(Message::class,'from_user_id'); }
    
    public function unreadCount()   { return $this->messages()->where('is_read',false)->count(); }
}
