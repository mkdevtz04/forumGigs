<?php
namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gig;
use App\Services\RankingService;
use Illuminate\Http\Request;

class GigController extends Controller
{
    public function index()
    {
        $gigs = auth()->user()->providerProfile
            ->gigs()->with('category')
            ->where('status', '!=', 'deleted')
            ->latest()
            ->get();

        return view('provider.gigs.index', compact('gigs'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('provider.gigs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        auth()->user()->providerProfile->gigs()->create($data);

        // Price fit factor may change
        app(RankingService::class)->recompute(auth()->user()->providerProfile->fresh());

        return redirect()->route('provider.gigs')->with('success', 'Gig published! It now appears in search results.');
    }

    public function edit(Gig $gig)
    {
        $this->authorizeGig($gig);
        $categories = Category::where('is_active', true)->get();
        return view('provider.gigs.edit', compact('gig', 'categories'));
    }

    public function update(Request $request, Gig $gig)
    {
        $this->authorizeGig($gig);
        $gig->update($this->validated($request));

        app(RankingService::class)->recompute(auth()->user()->providerProfile->fresh());

        return redirect()->route('provider.gigs')->with('success', 'Gig updated.');
    }

    /** Pause / reactivate */
    public function toggle(Gig $gig)
    {
        $this->authorizeGig($gig);
        $gig->update(['status' => $gig->status === 'active' ? 'paused' : 'active']);
        return back()->with('success', 'Gig ' . ($gig->status === 'active' ? 'reactivated' : 'paused') . '.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:5000',
            'price'       => 'required|numeric|min:1000|max:99999999',
        ]);
    }

    private function authorizeGig(Gig $gig): void
    {
        abort_unless($gig->provider_id === auth()->user()->providerProfile->id, 403);
    }
}
