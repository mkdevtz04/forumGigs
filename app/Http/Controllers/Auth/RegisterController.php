<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ProviderProfile;
use App\Services\RankingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'phone'    => 'required|string|max:15|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:client,provider',
            'region'   => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'region'   => $data['region'] ?? null,
            'district' => $data['district'] ?? null,
        ]);

        // If registering as provider, create the profile + compute initial score
        if ($user->role === 'provider') {
            $profile = ProviderProfile::create(['user_id' => $user->id]);
            app(RankingService::class)->recompute($profile);
        }

        Auth::login($user);

        return match($user->role) {
            'client'   => redirect()->route('client.dashboard')->with('success', 'Welcome to KaziHub!'),
            'provider' => redirect()->route('provider.dashboard')->with('success', 'Welcome! Start by creating your first gig.'),
        };
    }
}
