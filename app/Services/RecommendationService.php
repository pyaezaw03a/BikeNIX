<?php

namespace App\Services;

use App\Models\BikeReview;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class RecommendationService
{
    public function __construct(
        protected AiIntentParser $intentParser
    ) {}

    /**
     * Personalized or popular recommendations for home / garage.
     *
     * @return Collection<int, BikeReview>
     */
    /**
     * @param  array{category?:?string,max_price?:?float,focus?:?string}  $filters
     */
    public function forUser(?User $user, int $limit = 6, ?string $prompt = null, array $filters = []): Collection
    {
        if (! config('ai.enabled', true)) {
            return BikeReview::published()->with('user')->orderByDesc('rating')->take($limit)->get();
        }

        $version = $user ? (int) Cache::get('ai.recs.version.'.$user->id, 1) : 1;
        $cacheKey = 'ai.recs.'.($user?->id ?: 'guest').'.v'.$version.'.'.md5((string) $prompt.'|'.json_encode($filters)).'.'.$limit;

        return Cache::remember($cacheKey, (int) config('ai.cache_ttl', 900), function () use ($user, $limit, $prompt, $filters) {
            $intent = $this->applyFilters($this->intentParser->parse((string) $prompt), $filters);
            $profile = $this->buildUserProfile($user);
            $excludeIds = $profile['exclude_ids'];

            $candidates = BikeReview::published()
                ->with('user')
                ->when(! empty($excludeIds), fn ($q) => $q->whereNotIn('id', $excludeIds))
                ->get();

            if ($candidates->isEmpty()) {
                return collect();
            }

            $collabBoosts = $this->collaborativeBoosts($profile['seed_ids']);

            $scored = $candidates->map(function (BikeReview $bike) use ($profile, $intent, $collabBoosts) {
                [$score, $reasons] = $this->scoreBike($bike, $profile, $intent, $collabBoosts[$bike->id] ?? 0.0);
                $bike->setAttribute('ai_score', round($score, 3));
                $bike->setAttribute('ai_reasons', $reasons);

                return $bike;
            })
                ->sortByDesc('ai_score')
                ->values();

            return $this->diversify($scored, $limit);
        });
    }

    /**
     * Similar bikes for a review detail page.
     *
     * @return Collection<int, BikeReview>
     */
    public function similarTo(BikeReview $review, int $limit = 3): Collection
    {
        $cacheKey = 'ai.similar.'.$review->id.'.'.$limit;

        return Cache::remember($cacheKey, (int) config('ai.cache_ttl', 900), function () use ($review, $limit) {
            $profile = [
                'categories' => [$review->category => 1.0],
                'brands' => $review->brand ? [mb_strtolower($review->brand) => 1.0] : [],
                'avg_price' => $review->price !== null ? (float) $review->price : null,
                'avg_cc' => $review->engine_cc !== null ? (float) $review->engine_cc : null,
                'avg_ratings' => is_array($review->category_ratings) ? $review->category_ratings : [],
                'avg_mileage' => $review->mileage_kmpl !== null ? (float) $review->mileage_kmpl : null,
                'keywords' => $this->extractKeywords($review),
                'exclude_ids' => [$review->id],
                'seed_ids' => [$review->id],
                'has_signals' => true,
            ];

            $intent = [
                'category' => $review->category,
                'brand' => $review->brand,
                'max_price' => null,
                'min_price' => null,
                'max_cc' => null,
                'min_cc' => null,
                'priorities' => [
                    'power' => 0.5,
                    'handling' => 0.5,
                    'comfort' => 0.5,
                    'design' => 0.4,
                    'value' => 0.4,
                    'mileage' => 0.3,
                    'budget' => 0.3,
                ],
                'keywords' => $profile['keywords'],
                'summary' => 'Bikes with similar rider feel and specs.',
                'source' => 'similar',
            ];

            $candidates = BikeReview::published()
                ->with('user')
                ->where('id', '!=', $review->id)
                ->get();

            return $candidates->map(function (BikeReview $bike) use ($profile, $intent, $review) {
                [$score, $reasons] = $this->scoreBike($bike, $profile, $intent, 0.0);
                // Soft preference for same category without hard-filtering.
                if ($bike->category === $review->category) {
                    $score += 0.15;
                    $reasons[] = 'Same category';
                }
                $bike->setAttribute('ai_score', round($score, 3));
                $bike->setAttribute('ai_reasons', array_values(array_unique($reasons)));

                return $bike;
            })
                ->sortByDesc('ai_score')
                ->take($limit)
                ->values();
        });
    }

    /**
     * Full recommend page result with meta about the intent used.
     *
     * @param  array{category?:?string,max_price?:?float,focus?:?string}  $filters
     * @return array{recommendations:Collection<int,BikeReview>,intent:array<string,mixed>,personalized:bool}
     */
    public function recommend(?User $user, ?string $prompt = null, int $limit = 9, array $filters = []): array
    {
        $effectivePrompt = $this->composePrompt($prompt, $filters);
        $intent = $this->applyFilters(
            $this->intentParser->parse($effectivePrompt),
            $filters
        );
        $recommendations = $this->forUser(
            $user,
            $limit,
            $effectivePrompt !== '' ? $effectivePrompt : null,
            $filters
        );

        return [
            'recommendations' => $recommendations,
            'intent' => $intent,
            'personalized' => $user !== null && (
                $user->favorites()->exists() || $user->bikeReviews()->where('status', 'published')->exists()
            ),
        ];
    }

    /**
     * @param  array{category?:?string,max_price?:?float,focus?:?string}  $filters
     */
    protected function composePrompt(?string $prompt, array $filters): string
    {
        $parts = [];

        $category = $filters['category'] ?? null;
        if (is_string($category) && array_key_exists($category, BikeReview::CATEGORIES)) {
            $parts[] = BikeReview::CATEGORIES[$category];
        }

        $focus = $filters['focus'] ?? null;
        $focusPhrases = [
            'beginner' => 'beginner friendly first bike',
            'commute' => 'daily city commute traffic',
            'sport' => 'sport weekend canyon rides power',
            'touring' => 'comfortable long highway touring',
            'mileage' => 'fuel efficient high mileage',
        ];
        if (is_string($focus) && isset($focusPhrases[$focus])) {
            $parts[] = $focusPhrases[$focus];
        }

        $maxPrice = $filters['max_price'] ?? null;
        if ($maxPrice !== null && is_numeric($maxPrice) && (float) $maxPrice > 0) {
            $parts[] = 'under $'.number_format((float) $maxPrice, 0, '.', '');
        }

        $prompt = trim((string) $prompt);
        if ($prompt !== '') {
            $parts[] = $prompt;
        }

        return trim(implode(' ', $parts));
    }

    /**
     * @param  array<string,mixed>  $intent
     * @param  array{category?:?string,max_price?:?float,focus?:?string}  $filters
     * @return array<string,mixed>
     */
    protected function applyFilters(array $intent, array $filters): array
    {
        $category = $filters['category'] ?? null;
        if (is_string($category) && array_key_exists($category, BikeReview::CATEGORIES)) {
            $intent['category'] = $category;
        }

        $maxPrice = $filters['max_price'] ?? null;
        if ($maxPrice !== null && is_numeric($maxPrice) && (float) $maxPrice > 0) {
            $intent['max_price'] = (float) $maxPrice;
            $intent['priorities']['budget'] = max((float) ($intent['priorities']['budget'] ?? 0), 0.9);
        }

        $focus = $filters['focus'] ?? null;
        if ($focus === 'beginner') {
            $intent['priorities']['comfort'] = 0.9;
            $intent['priorities']['handling'] = 0.75;
            $intent['priorities']['power'] = 0.2;
            $intent['priorities']['value'] = 0.85;
        } elseif ($focus === 'commute') {
            $intent['priorities']['mileage'] = 0.95;
            $intent['priorities']['comfort'] = 0.8;
            $intent['priorities']['handling'] = 0.7;
        } elseif ($focus === 'sport') {
            $intent['priorities']['power'] = 0.95;
            $intent['priorities']['handling'] = 0.85;
        } elseif ($focus === 'touring') {
            $intent['priorities']['comfort'] = 0.95;
        } elseif ($focus === 'mileage') {
            $intent['priorities']['mileage'] = 1.0;
        }

        $bits = [];
        if (! empty($intent['category'])) {
            $bits[] = BikeReview::CATEGORIES[$intent['category']] ?? $intent['category'];
        }
        if (! empty($filters['focus'])) {
            $bits[] = str_replace('_', ' ', (string) $filters['focus']);
        }
        if (! empty($intent['max_price'])) {
            $bits[] = 'under $'.number_format((float) $intent['max_price'], 0);
        }
        if ($bits !== []) {
            $intent['summary'] = 'Ranked for '.implode(' · ', $bits).'.';
        }

        return $intent;
    }

    /**
     * @return array{
     *     categories:array<string,float>,
     *     brands:array<string,float>,
     *     avg_price:?float,
     *     avg_cc:?float,
     *     avg_ratings:array<string,float>,
     *     avg_mileage:?float,
     *     keywords:array<int,string>,
     *     exclude_ids:array<int,int>,
     *     seed_ids:array<int,int>,
     *     has_signals:bool
     * }
     */
    protected function buildUserProfile(?User $user): array
    {
        $empty = [
            'categories' => [],
            'brands' => [],
            'avg_price' => null,
            'avg_cc' => null,
            'avg_ratings' => [],
            'avg_mileage' => null,
            'keywords' => [],
            'exclude_ids' => [],
            'seed_ids' => [],
            'has_signals' => false,
        ];

        if (! $user) {
            return $empty;
        }

        $favorites = $user->favoriteBikes()->published()->get();
        $owned = $user->bikeReviews()->published()->get();
        $seeds = $favorites->concat($owned)->unique('id')->values();

        if ($seeds->isEmpty()) {
            return $empty;
        }

        $categories = [];
        $brands = [];
        $prices = [];
        $ccs = [];
        $mileages = [];
        $ratingBuckets = [];
        $keywords = [];

        foreach ($seeds as $bike) {
            $categories[$bike->category] = ($categories[$bike->category] ?? 0) + 1;
            if ($bike->brand) {
                $key = mb_strtolower($bike->brand);
                $brands[$key] = ($brands[$key] ?? 0) + 1;
            }
            if ($bike->price !== null) {
                $prices[] = (float) $bike->price;
            }
            if ($bike->engine_cc !== null) {
                $ccs[] = (float) $bike->engine_cc;
            }
            if ($bike->mileage_kmpl !== null) {
                $mileages[] = (float) $bike->mileage_kmpl;
            }
            foreach ((array) $bike->category_ratings as $label => $score) {
                $ratingBuckets[$label][] = (float) $score;
            }
            $keywords = array_merge($keywords, $this->extractKeywords($bike));
        }

        $avgRatings = [];
        foreach ($ratingBuckets as $label => $scores) {
            $avgRatings[$label] = array_sum($scores) / max(count($scores), 1);
        }

        return [
            'categories' => $this->normalizeWeights($categories),
            'brands' => $this->normalizeWeights($brands),
            'avg_price' => $prices ? array_sum($prices) / count($prices) : null,
            'avg_cc' => $ccs ? array_sum($ccs) / count($ccs) : null,
            'avg_ratings' => $avgRatings,
            'avg_mileage' => $mileages ? array_sum($mileages) / count($mileages) : null,
            'keywords' => array_values(array_unique($keywords)),
            'exclude_ids' => $seeds->pluck('id')->all(),
            'seed_ids' => $seeds->pluck('id')->all(),
            'has_signals' => true,
        ];
    }

    /**
     * Users who liked the same bikes also liked these — soft collaborative boost.
     *
     * @param  array<int,int>  $seedIds
     * @return array<int,float>
     */
    protected function collaborativeBoosts(array $seedIds): array
    {
        if ($seedIds === []) {
            return [];
        }

        $peerUserIds = Favorite::query()
            ->whereIn('bike_review_id', $seedIds)
            ->pluck('user_id')
            ->unique()
            ->all();

        if ($peerUserIds === []) {
            return [];
        }

        $counts = Favorite::query()
            ->whereIn('user_id', $peerUserIds)
            ->whereNotIn('bike_review_id', $seedIds)
            ->selectRaw('bike_review_id, COUNT(*) as c')
            ->groupBy('bike_review_id')
            ->pluck('c', 'bike_review_id');

        if ($counts->isEmpty()) {
            return [];
        }

        $max = max(1, (int) $counts->max());
        $boosts = [];
        foreach ($counts as $bikeId => $count) {
            $boosts[(int) $bikeId] = ((int) $count) / $max;
        }

        return $boosts;
    }

    /**
     * @param  array<string,mixed>  $profile
     * @param  array<string,mixed>  $intent
     * @return array{0:float,1:array<int,string>}
     */
    protected function scoreBike(BikeReview $bike, array $profile, array $intent, float $collabBoost): array
    {
        $score = 0.0;
        $reasons = [];

        // Quality prior
        $score += min(1.0, ((float) $bike->rating) / 5) * 0.35;
        if ((float) $bike->rating >= 4.5) {
            $reasons[] = 'High rider rating';
        }

        // Category from profile
        if (! empty($profile['categories'][$bike->category])) {
            $w = (float) $profile['categories'][$bike->category];
            $score += $w * 0.55;
            $reasons[] = 'Matches your preferred category';
        }

        // Category from intent
        if (! empty($intent['category']) && $intent['category'] === $bike->category) {
            $score += 0.7;
            $reasons[] = 'Fits your ride brief';
        }

        // Brand
        $brandKey = $bike->brand ? mb_strtolower($bike->brand) : null;
        if ($brandKey && ! empty($profile['brands'][$brandKey])) {
            $score += ((float) $profile['brands'][$brandKey]) * 0.35;
            $reasons[] = 'Brand you already like';
        }
        if (! empty($intent['brand']) && $brandKey && mb_strtolower($intent['brand']) === $brandKey) {
            $score += 0.45;
            $reasons[] = 'Requested brand';
        }

        // Price band
        if ($bike->price !== null) {
            $price = (float) $bike->price;
            if ($intent['max_price'] !== null && $price <= (float) $intent['max_price']) {
                $score += 0.45 * ((float) ($intent['priorities']['budget'] ?? 0.5));
                $reasons[] = 'Within your budget';
            } elseif ($intent['max_price'] !== null && $price > (float) $intent['max_price']) {
                $score -= 0.55;
            }
            if ($intent['min_price'] !== null && $price < (float) $intent['min_price']) {
                $score -= 0.2;
            }
            if ($profile['avg_price'] !== null) {
                $delta = abs($price - (float) $profile['avg_price']) / max((float) $profile['avg_price'], 1);
                $proximity = max(0, 1 - min(1, $delta));
                $score += $proximity * 0.3;
                if ($proximity > 0.7) {
                    $reasons[] = 'Similar price range';
                }
            }
        }

        // Engine size
        if ($bike->engine_cc !== null) {
            $cc = (int) $bike->engine_cc;
            if ($intent['max_cc'] !== null && $cc <= (int) $intent['max_cc']) {
                $score += 0.25;
            } elseif ($intent['max_cc'] !== null && $cc > (int) $intent['max_cc']) {
                $score -= 0.35;
            }
            if ($intent['min_cc'] !== null && $cc >= (int) $intent['min_cc']) {
                $score += 0.15;
            }
            if ($profile['avg_cc'] !== null) {
                $delta = abs($cc - (float) $profile['avg_cc']) / max((float) $profile['avg_cc'], 1);
                $proximity = max(0, 1 - min(1, $delta));
                $score += $proximity * 0.28;
                if ($proximity > 0.7) {
                    $reasons[] = 'Similar engine size';
                }
            }
        }

        // Category ratings cosine-ish alignment
        $bikeRatings = is_array($bike->category_ratings) ? $bike->category_ratings : [];
        if ($bikeRatings !== []) {
            $priorities = $intent['priorities'] ?? [];
            $priorityScore = 0.0;
            $weightSum = 0.0;
            foreach (['power', 'handling', 'comfort', 'design', 'value'] as $axis) {
                if (! isset($bikeRatings[$axis])) {
                    continue;
                }
                $priority = (float) ($priorities[$axis] ?? 0.35);
                $priorityScore += ((float) $bikeRatings[$axis] / 5) * $priority;
                $weightSum += $priority;
            }
            if ($weightSum > 0) {
                $score += ($priorityScore / $weightSum) * 0.55;
            }

            if (! empty($profile['avg_ratings'])) {
                $sim = $this->ratingSimilarity($profile['avg_ratings'], $bikeRatings);
                $score += $sim * 0.4;
                if ($sim > 0.85) {
                    $reasons[] = 'Similar ride character';
                }
            }
        }

        // Mileage priority
        if ($bike->mileage_kmpl !== null && ((float) ($intent['priorities']['mileage'] ?? 0)) > 0.6) {
            $score += min(1, ((float) $bike->mileage_kmpl) / 50) * 0.4;
            if ((float) $bike->mileage_kmpl >= 35) {
                $reasons[] = 'Strong fuel economy';
            }
        }

        // Keyword overlap on title/body/pros
        $haystack = mb_strtolower(implode(' ', [
            $bike->bike_name,
            $bike->brand,
            $bike->title,
            $bike->body,
            implode(' ', (array) $bike->pros),
        ]));
        $keywordHits = 0;
        foreach (array_unique(array_merge($intent['keywords'] ?? [], $profile['keywords'] ?? [])) as $keyword) {
            if ($keyword !== '' && str_contains($haystack, $keyword)) {
                $keywordHits++;
            }
        }
        if ($keywordHits > 0) {
            $score += min(0.5, $keywordHits * 0.08);
            $reasons[] = 'Matches your keywords';
        }

        // Collaborative filtering
        if ($collabBoost > 0) {
            $score += $collabBoost * 0.5;
            if ($collabBoost > 0.4) {
                $reasons[] = 'Riders like you also saved this';
            }
        }

        // Cold-start diversity nudge for popular bikes
        if (! ($profile['has_signals'] ?? false) && empty($intent['category']) && empty($intent['keywords'])) {
            $score += 0.05;
        }

        $reasons = array_values(array_unique(array_slice($reasons, 0, 3)));

        return [$score, $reasons];
    }

    /**
     * @param  Collection<int, BikeReview>  $scored
     * @return Collection<int, BikeReview>
     */
    protected function diversify(Collection $scored, int $limit): Collection
    {
        $picked = collect();
        $categoryCounts = [];

        foreach ($scored as $bike) {
            $cat = $bike->category;
            $used = $categoryCounts[$cat] ?? 0;
            // Prefer not stacking more than 2 of the same category early.
            if ($used >= 2 && $picked->count() < max(3, (int) floor($limit * 0.7))) {
                continue;
            }
            $picked->push($bike);
            $categoryCounts[$cat] = $used + 1;
            if ($picked->count() >= $limit) {
                break;
            }
        }

        if ($picked->count() < $limit) {
            foreach ($scored as $bike) {
                if ($picked->contains('id', $bike->id)) {
                    continue;
                }
                $picked->push($bike);
                if ($picked->count() >= $limit) {
                    break;
                }
            }
        }

        return $picked->values();
    }

    /**
     * @param  array<string,float|int>  $counts
     * @return array<string,float>
     */
    protected function normalizeWeights(array $counts): array
    {
        $max = max(array_values($counts) ?: [1]);
        $out = [];
        foreach ($counts as $key => $count) {
            $out[$key] = $count / max($max, 1);
        }

        return $out;
    }

    /**
     * @param  array<string,float>  $a
     * @param  array<string,float|int>  $b
     */
    protected function ratingSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $na = 0.0;
        $nb = 0.0;
        foreach (['power', 'handling', 'comfort', 'design', 'value'] as $axis) {
            $va = (float) ($a[$axis] ?? 0);
            $vb = (float) ($b[$axis] ?? 0);
            $dot += $va * $vb;
            $na += $va * $va;
            $nb += $vb * $vb;
        }
        if ($na <= 0 || $nb <= 0) {
            return 0.0;
        }

        return $dot / (sqrt($na) * sqrt($nb));
    }

    /**
     * @return array<int,string>
     */
    protected function extractKeywords(BikeReview $bike): array
    {
        $text = mb_strtolower(implode(' ', [
            $bike->bike_name,
            $bike->brand,
            $bike->title,
            implode(' ', (array) $bike->pros),
        ]));

        return collect(preg_split('/[^a-z0-9+]+/i', $text) ?: [])
            ->map(fn ($w) => trim($w))
            ->filter(fn ($w) => strlen($w) > 3)
            ->unique()
            ->take(10)
            ->values()
            ->all();
    }
}
