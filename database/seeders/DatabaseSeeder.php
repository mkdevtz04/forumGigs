<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RankingWeightSeeder::class,
            CategorySeeder::class,
            LocationSeeder::class,
            AdminSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
