<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Gig extends Model {
    protected $fillable = ['provider_id','category_id','title','description','price','status'];
    public function provider() { return $this->belongsTo(ProviderProfile::class, 'provider_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function orders()   { return $this->hasMany(Order::class); }
}
