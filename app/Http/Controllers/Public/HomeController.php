<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProviderProfile;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();

        $topProviders = ProviderProfile::with(['user', 'gigs' => fn($q) => $q->where('status', 'active')])
            ->whereHas('gigs', fn($q) => $q->where('status', 'active'))
            ->orderByDesc('composite_score')
            ->take(6)
            ->get();

        return view('public.home', compact('categories', 'topProviders'));
    }
}
