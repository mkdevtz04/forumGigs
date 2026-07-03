<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;

    protected $fillable = ['name','email','phone','password','role','region','district','is_active','is_verified'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['is_active'=>'boolean','is_verified'=>'boolean'];
    public function providerProfile() { return $this->hasOne(ProviderProfile::class); }
    public function ordersAsClient()  { return $this->hasMany(Order::class, 'client_id'); }
    public function messages()        { return $this->hasMany(Message::class, 'sender_id'); }
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isProvider(): bool { return $this->role === 'provider'; }
    public function isClient(): bool   { return $this->role === 'client'; }
}
