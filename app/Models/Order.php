<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $fillable = ['gig_id','client_id','status','amount','requirements','delivered_at','completed_at'];
    protected $casts    = ['delivered_at'=>'datetime','completed_at'=>'datetime'];
    public function gig()          { return $this->belongsTo(Gig::class); }
    public function client()       { return $this->belongsTo(User::class, 'client_id'); }
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function rating()       { return $this->hasOne(Rating::class); }
    public function payout()       { return $this->hasOne(Payout::class); }
    public function messages()     { return $this->hasMany(Message::class); }
}
