<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RankingWeightSeeder extends Seeder
{
    public function run(): void
    {
        $weights = [
            ['factor' => 'jobs',     'weight' => 0.30],
            ['factor' => 'rating',   'weight' => 0.25],
            ['factor' => 'response', 'weight' => 0.20],
            ['factor' => 'location', 'weight' => 0.15],
            ['factor' => 'price',    'weight' => 0.10],
        ];
        foreach ($weights as $w) {
            DB::table('ranking_weights')->updateOrInsert(['factor' => $w['factor']], $w);
        }
    }
}
