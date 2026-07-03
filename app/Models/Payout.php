<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payout extends Model {
    protected $fillable = ['order_id','provider_id','amount','status','reference'];
}
