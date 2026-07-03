<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProviderProfile extends Model {
    protected $fillable = ['user_id','bio','completed_jobs','avg_rating','response_rate','score_jobs','score_rating','score_response','score_location','score_price','composite_score'];
    public function user()    { return $this->belongsTo(User::class); }
    public function gigs()    { return $this->hasMany(Gig::class, 'provider_id'); }
    public function payouts() { return $this->hasMany(Payout::class, 'provider_id'); }
}
