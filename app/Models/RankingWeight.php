<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RankingWeight extends Model {
    protected $fillable = ['factor','weight'];
    public static function asArray(): array {
        return static::all()->pluck('weight','factor')->toArray();
    }
}
