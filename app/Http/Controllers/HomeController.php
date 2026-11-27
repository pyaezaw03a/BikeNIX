<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $category = request('category');

        $reviewsQuery = BikeReview::published()->latest();

        if ($category && array_key_exists($category, BikeReview::CATEGORIES)) {
            $reviewsQuery->where('category', $category);
        }

        $reviews = $reviewsQuery->take(6)->get();

        $publishedCount = BikeReview::published()->count();
        $motorcyclesTracked = BikeReview::published()
            ->selectRaw('COUNT(DISTINCT LOWER(bike_name)) as aggregate')
            ->value('aggregate') ?? 0;

        $oldest = User::query()->orderBy('created_at')->value('created_at');
        $years = $oldest ? (int) Carbon::parse($oldest)->diffInYears(now()) : 0;

        return view('home', [
            'reviews' => $reviews,
            'activeCategory' => $category ?: 'all',
            'categories' => BikeReview::CATEGORIES,
            'stats' => [
                'years' => $years,
                'stories' => $publishedCount,
                'motorcycles' => (int) $motorcyclesTracked,
            ],
        ]);
    }
}
