<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kazihub.co.tz'],
            [
                'name'        => 'KaziHub Admin',
                'phone'       => '+255700000000',
                'password'    => Hash::make('admin1234'),
                'role'        => 'admin',
                'is_active'   => true,
                'is_verified' => true,
            ]
        );
    }
}
