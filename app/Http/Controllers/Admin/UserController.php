<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('role'), fn($q) => $q->where('role', $request->string('role')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = $request->string('q');
                $q->where(fn($w) => $w->where('name', 'like', "%{$s}%")
                                      ->orWhere('email', 'like', "%{$s}%")
                                      ->orWhere('phone', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['providerProfile.gigs', 'ordersAsClient.gig']);
        return view('admin.users.show', compact('user'));
    }

    public function verify(User $user)
    {
        $user->update(['is_verified' => !$user->is_verified]);
        return back()->with('success', $user->name . ($user->is_verified ? ' verified.' : ' verification removed.'));
    }

    public function toggleActive(User $user)
    {
        abort_if($user->isAdmin(), 403, 'Cannot deactivate an admin.');
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', $user->name . ($user->is_active ? ' reactivated.' : ' suspended.'));
    }
}
