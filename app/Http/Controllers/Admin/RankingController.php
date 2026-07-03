<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RankingWeight;
use App\Services\RankingService;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    public function index()
    {
        $weights = RankingWeight::orderByDesc('weight')->get();
        return view('admin.ranking', compact('weights'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'weights'          => 'required|array',
            'weights.jobs'     => 'required|numeric|min:0|max:1',
            'weights.rating'   => 'required|numeric|min:0|max:1',
            'weights.response' => 'required|numeric|min:0|max:1',
            'weights.location' => 'required|numeric|min:0|max:1',
            'weights.price'    => 'required|numeric|min:0|max:1',
        ]);

        $sum = round(array_sum($data['weights']), 2);
        if ($sum !== 1.00) {
            return back()->with('error', "Weights must sum to exactly 100% — currently " . ($sum * 100) . "%.");
        }

        foreach ($data['weights'] as $factor => $weight) {
            RankingWeight::updateOrCreate(['factor' => $factor], ['weight' => $weight]);
        }

        // Recompute every provider's score with the new weights
        app(RankingService::class)->recomputeAll();

        return back()->with('success', 'Weights saved — all provider scores recomputed.');
    }
}
