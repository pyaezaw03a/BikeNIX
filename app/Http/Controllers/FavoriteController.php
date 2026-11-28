<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use App\Models\Favorite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = Favorite::with(['bikeReview.user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->pluck('bikeReview')
            ->filter();

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, BikeReview $review): RedirectResponse
    {
        if ($review->status !== 'published') {
            return back()->withErrors(['favorite' => 'Only published bikes can be saved.']);
        }

        $existing = Favorite::where('user_id', $request->user()->id)
            ->where('bike_review_id', $review->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->forgetRecommendationCache($request->user()->id);

            return back()->with('success', 'Removed from favorites.');
        }

        Favorite::create([
            'user_id' => $request->user()->id,
            'bike_review_id' => $review->id,
        ]);

        $this->forgetRecommendationCache($request->user()->id);

        return back()->with('success', 'Saved to favorites.');
    }

    protected function forgetRecommendationCache(int $userId): void
    {
        $key = 'ai.recs.version.'.$userId;
        Cache::forever($key, ((int) Cache::get($key, 1)) + 1);
    }
}
