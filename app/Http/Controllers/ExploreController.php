<?php

namespace App\Http\Controllers;

use App\Models\FreelancerProfile;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $mainCategories = MainCategory::query()
            ->with('subCategories')
            ->orderBy('sort_order')
            ->get();

        $subCategories = SubCategory::query()
            ->with('mainCategory:id,slug')
            ->orderBy('sort_order')
            ->get();

        $doTags = Tag::query()
            ->where('type', 'do')
            ->orderBy('name')
            ->get(['id', 'name']);

        $wontDoTags = Tag::query()
            ->where('type', 'wont_do')
            ->orderBy('name')
            ->get(['id', 'name']);

        $categorySlug = trim((string) $request->query('category', ''));
        $subSlug = trim((string) $request->query('sub', ''));
        $selectedMainCategory = $mainCategories->firstWhere('slug', $categorySlug);
        $selectedSubCategory = null;

        if ($selectedMainCategory && $subSlug !== '') {
            $selectedSubCategory = $subCategories->first(
                fn ($subCategory) => $subCategory->slug === $subSlug
                    && (int) $subCategory->main_category_id === (int) $selectedMainCategory->id
            );
        }

        $rawSearchQuery = $request->query('q', '');
        $searchQuery = is_scalar($rawSearchQuery)
            ? trim(substr((string) $rawSearchQuery, 0, 120))
            : '';
        $searchTerm = ltrim($searchQuery, '@');
        $searchTerm = trim($searchTerm);

        $normalizeIds = static function ($values): array {
            return collect((array) $values)
                ->filter(fn ($value) => is_scalar($value) && filter_var($value, FILTER_VALIDATE_INT) !== false)
                ->map(fn ($value) => (int) $value)
                ->filter(fn ($value) => $value > 0)
                ->unique()
                ->values()
                ->all();
        };

        $doTagIds = $doTags->whereIn('id', $normalizeIds($request->query('do_tags', [])))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $excludeWontDoIds = $wontDoTags->whereIn('id', $normalizeIds($request->query('exclude_wont_do', [])))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $onlyOpen = $request->boolean('only_open');
        $rawMinPrice = $request->query('min_price');
        $rawMaxPrice = $request->query('max_price');
        $minPrice = is_scalar($rawMinPrice) ? filter_var($rawMinPrice, FILTER_VALIDATE_INT) : false;
        $maxPrice = is_scalar($rawMaxPrice) ? filter_var($rawMaxPrice, FILTER_VALIDATE_INT) : false;
        $minPrice = $minPrice === false || $minPrice < 0 ? null : $minPrice;
        $maxPrice = $maxPrice === false || $maxPrice < 0 ? null : $maxPrice;

        $profilesQuery = FreelancerProfile::query()
            ->where('is_published', true)
            ->whereHas('user', function ($query) {
                $query->where('account_type', 'freelancer')
                    ->whereNotNull('handle');
            })
            ->with([
                'user:id,name,handle,avatar_url,account_type',
                'commissionSettings:freelancer_id,is_open,closed_reason,work_status,status_note',
                'visibilitySettings:freelancer_id,show_open_status,show_work_status,show_pricing',
                'doTags:id,name,type',
                'wontDoTags:id,name,type',
                'portfolio' => function ($query) {
                    $query->select([
                        'id',
                        'freelancer_id',
                        'title',
                        'media_path',
                        'media_type',
                        'is_sensitive',
                        'processing_status',
                        'created_at',
                    ])
                        ->where('media_type', 'image')
                        ->where('is_sensitive', false)
                        ->where(function ($query) {
                            $query->whereNull('processing_status')
                                ->orWhere('processing_status', 'ready');
                        })
                        ->orderByDesc('created_at')
                        ->limit(1);
                },
            ])
            ->withMin('pricing as starting_price_idr', 'base_price_idr')
            ->orderByDesc('freelancer_profiles.updated_at');

        if ($searchTerm !== '') {
            $like = '%'.$searchTerm.'%';

            $profilesQuery->where(function ($query) use ($like) {
                $query->whereHas('user', function ($userQuery) use ($like) {
                    $userQuery->where('name', 'like', $like)
                        ->orWhere('handle', 'like', $like);
                })
                    ->orWhere('bio', 'like', $like)
                    ->orWhereHas('tags', fn ($tagQuery) => $tagQuery->where('tags.name', 'like', $like))
                    ->orWhereHas('mainCategories', fn ($categoryQuery) => $categoryQuery->where('main_categories.name', 'like', $like))
                    ->orWhereHas('subCategories', fn ($subQuery) => $subQuery->where('sub_categories.name', 'like', $like));
            });
        }

        if ($selectedMainCategory) {
            $profilesQuery->whereHas('mainCategories', function ($query) use ($selectedMainCategory) {
                $query->where('main_categories.id', $selectedMainCategory->id);
            });
        }

        if ($selectedSubCategory) {
            $profilesQuery->whereHas('subCategories', function ($query) use ($selectedSubCategory) {
                $query->where('sub_categories.id', $selectedSubCategory->id);
            });
        }

        foreach ($doTagIds as $tagId) {
            $profilesQuery->whereHas('doTags', fn ($query) => $query->where('tags.id', $tagId));
        }

        if ($excludeWontDoIds !== []) {
            $profilesQuery->whereDoesntHave('wontDoTags', function ($query) use ($excludeWontDoIds) {
                $query->whereIn('tags.id', $excludeWontDoIds);
            });
        }

        if ($onlyOpen) {
            $profilesQuery->whereHas('commissionSettings', fn ($query) => $query->where('is_open', true))
                ->where(function ($query) {
                    $query->whereDoesntHave('visibilitySettings')
                        ->orWhereHas('visibilitySettings', fn ($settings) => $settings->where('show_open_status', true));
                });
        }

        if ($minPrice !== null || $maxPrice !== null) {
            $profilesQuery->where(function ($query) {
                $query->whereDoesntHave('visibilitySettings')
                    ->orWhereHas('visibilitySettings', fn ($settings) => $settings->where('show_pricing', true));
            });
        }

        $startingPriceSql = '(SELECT MIN(prices.base_price_idr) FROM pricing_packages AS prices WHERE prices.freelancer_id = freelancer_profiles.id)';

        if ($minPrice !== null) {
            $profilesQuery->whereRaw($startingPriceSql.' >= ?', [$minPrice]);
        }

        if ($maxPrice !== null) {
            $profilesQuery->whereRaw($startingPriceSql.' <= ?', [$maxPrice]);
        }

        $freelancers = $profilesQuery->paginate(12)->withQueryString();
        $profileIds = $freelancers->getCollection()->pluck('id')->all();
        $viewerId = $request->user()?->id;

        $categoryPairs = collect();
        $recommendCounts = collect();
        $followedIds = collect();
        $recommendedIds = collect();

        if ($profileIds !== []) {
            $categoryPairs = DB::table('profile_categories')
                ->join('main_categories', 'profile_categories.main_category_id', '=', 'main_categories.id')
                ->join('sub_categories', 'profile_categories.sub_category_id', '=', 'sub_categories.id')
                ->whereIn('profile_categories.freelancer_id', $profileIds)
                ->select([
                    'profile_categories.freelancer_id',
                    'main_categories.name as main_category_name',
                    'main_categories.slug as main_category_slug',
                    'sub_categories.name as sub_category_name',
                    'sub_categories.slug as sub_category_slug',
                ])
                ->orderBy('main_categories.sort_order')
                ->orderBy('sub_categories.sort_order')
                ->get()
                ->groupBy('freelancer_id');

            $recommendCounts = DB::table('freelancer_recommendations')
                ->whereIn('freelancer_id', $profileIds)
                ->selectRaw('freelancer_id, COUNT(*) as total')
                ->groupBy('freelancer_id')
                ->pluck('total', 'freelancer_id');

            if ($viewerId !== null) {
                $followedIds = DB::table('freelancer_follows')
                    ->where('user_id', $viewerId)
                    ->whereIn('freelancer_id', $profileIds)
                    ->pluck('freelancer_id');

                $recommendedIds = DB::table('freelancer_recommendations')
                    ->where('user_id', $viewerId)
                    ->whereIn('freelancer_id', $profileIds)
                    ->pluck('freelancer_id');
            }
        }

        $assetUrl = static function ($path) use ($request): ?string {
            if (!is_string($path) || trim($path) === '') {
                return null;
            }

            $path = trim($path);
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            return $request->getSchemeAndHttpHost().'/storage/'.ltrim($path, '/');
        };

        foreach ($freelancers as $freelancer) {
            $id = (int) $freelancer->id;
            $preview = $freelancer->portfolio->first();
            $visibility = $freelancer->visibilitySettings;

            $freelancer->setAttribute('explore_categories', $categoryPairs->get($id, collect()));
            $freelancer->setAttribute('explore_recommend_count', (int) ($recommendCounts->get($id) ?? 0));
            $freelancer->setAttribute('explore_is_following', $followedIds->contains($id));
            $freelancer->setAttribute('explore_is_recommended', $recommendedIds->contains($id));
            $freelancer->setAttribute('explore_avatar_url', $assetUrl($freelancer->user?->avatar_url));
            $freelancer->setAttribute('explore_banner_url', $assetUrl($freelancer->banner_url));
            $freelancer->setAttribute('explore_preview_url', $assetUrl($preview?->media_path));
        }

        $selectedDoTags = $doTags->whereIn('id', $doTagIds)->values();
        $selectedWontDoTags = $wontDoTags->whereIn('id', $excludeWontDoIds)->values();
        $hasActiveFilters = $searchQuery !== ''
            || $selectedMainCategory !== null
            || $selectedSubCategory !== null
            || $doTagIds !== []
            || $excludeWontDoIds !== []
            || $onlyOpen
            || $minPrice !== null
            || $maxPrice !== null;

        return view('pages.explore', [
            'mainCategories' => $mainCategories,
            'subCategories' => $subCategories,
            'doTags' => $doTags,
            'wontDoTags' => $wontDoTags,
            'selectedMainCategory' => $selectedMainCategory,
            'selectedSubCategory' => $selectedSubCategory,
            'selectedDoTags' => $selectedDoTags,
            'selectedWontDoTags' => $selectedWontDoTags,
            'searchQuery' => $searchQuery,
            'onlyOpen' => $onlyOpen,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'hasActiveFilters' => $hasActiveFilters,
            'freelancers' => $freelancers,
        ]);
    }

}
