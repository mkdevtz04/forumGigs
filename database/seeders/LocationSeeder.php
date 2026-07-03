<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['region' => 'Dar es Salaam', 'district' => 'Ilala',     'lat' => -6.8160, 'lng' => 39.2803],
            ['region' => 'Dar es Salaam', 'district' => 'Kinondoni', 'lat' => -6.7924, 'lng' => 39.2083],
            ['region' => 'Dar es Salaam', 'district' => 'Temeke',    'lat' => -6.8749, 'lng' => 39.2658],
            ['region' => 'Mbeya',         'district' => 'Mbeya CBD', 'lat' => -8.9000, 'lng' => 33.4500],
            ['region' => 'Mbeya',         'district' => 'Rungwe',    'lat' => -9.2000, 'lng' => 33.5700],
            ['region' => 'Arusha',        'district' => 'Arusha CBD','lat' => -3.3869, 'lng' => 36.6830],
            ['region' => 'Dodoma',        'district' => 'Dodoma CBD','lat' => -6.1722, 'lng' => 35.7395],
            ['region' => 'Mwanza',        'district' => 'Nyamagana', 'lat' => -2.5168, 'lng' => 32.9000],
            ['region' => 'Zanzibar',      'district' => 'Mjini',     'lat' => -6.1659, 'lng' => 39.2026],
            ['region' => 'Morogoro',      'district' => 'Morogoro',  'lat' => -6.8201, 'lng' => 37.6543],
            ['region' => 'Tanga',         'district' => 'Tanga CBD', 'lat' => -5.0688, 'lng' => 39.0988],
            ['region' => 'Kilimanjaro',   'district' => 'Moshi',     'lat' => -3.3546, 'lng' => 37.3431],
        ];
        DB::table('locations')->insertOrIgnore($regions);
    }
}
