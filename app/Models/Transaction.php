<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model {
    protected $fillable = ['order_id','msisdn','reference','channel','type','status','amount','callback_payload'];
    protected $casts    = ['callback_payload'=>'array'];
    public function order() { return $this->belongsTo(Order::class); }
}
