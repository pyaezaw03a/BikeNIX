<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use App\Models\BikeStory;
use App\Models\User;
use App\Services\RecommendationService;
use Carbon\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(RecommendationService $recommendations): View
    {
        $category = request('category');

        $base = BikeReview::published()->with('user');

        $featured = (clone $base)->orderByDesc('rating')->orderByDesc('created_at')->take(3)->get();
        $latest = (clone $base)->latest()->take(6)->get();
        $trending = (clone $base)->orderByDesc('rating')->orderByDesc('created_at')->skip(3)->take(3)->get();

        if ($trending->isEmpty()) {
            $trending = $featured;
        }

        $reviewsQuery = BikeReview::published()->with('user')->latest();
        if ($category && array_key_exists($category, BikeReview::CATEGORIES)) {
            $reviewsQuery->where('category', $category);
        }
        $reviews = $reviewsQuery->take(6)->get();

        $recommended = $recommendations->forUser(
            auth()->user(),
            (int) config('ai.limits.home', 3)
        );

        $publishedCount = BikeReview::published()->count();
        $storyCount = BikeStory::live()->count();
        $motorcyclesTracked = BikeReview::published()
            ->selectRaw('COUNT(DISTINCT LOWER(bike_name)) as aggregate')
            ->value('aggregate') ?? 0;

        $oldest = User::query()->orderBy('created_at')->value('created_at');
        $years = $oldest ? (int) Carbon::parse($oldest)->diffInYears(now()) : 0;

        $comparePicks = BikeReview::published()->orderByDesc('rating')->take(3)->pluck('id');

        return view('home', [
            'reviews' => $reviews,
            'featured' => $featured,
            'latest' => $latest,
            'trending' => $trending,
            'recommended' => $recommended,
            'compareUrl' => $comparePicks->isNotEmpty()
                ? route('compare.index', ['bikes' => $comparePicks->implode(',')])
                : route('compare.index'),
            'activeCategory' => $category ?: 'all',
            'categories' => BikeReview::CATEGORIES,
            'stats' => [
                'years' => $years,
                'stories' => max($storyCount, $publishedCount),
                'motorcycles' => (int) $motorcyclesTracked,
            ],
        ]);
    }
}
