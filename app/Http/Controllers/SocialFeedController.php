<?php

namespace App\Http\Controllers;

use App\Models\FreelancerPortfolioItem;
use App\Models\FreelancerProfile;
use App\Models\MainCategory;
use App\Models\Story;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;
use Throwable;

class SocialFeedController extends Controller
{
    public function home(Request $request): View
    {
        $tab = $request->query('tab', 'recommended');
        abort_unless(in_array($tab, ['recommended', 'following'], true), 404);

        $viewerId = $request->user()?->id;
        $postsQuery = $this->portfolioPosts($viewerId);

        if ($tab === 'following') {
            if (!$viewerId) {
                $postsQuery->whereRaw('1 = 0');
            } else {
                $postsQuery->whereIn('freelancer_id', function ($query) use ($viewerId) {
                    $query->select('freelancer_id')
                        ->from('freelancer_follows')
                        ->where('user_id', $viewerId);
                });
            }
        } elseif ($viewerId) {
            $preferredProfileIds = DB::table('freelancer_follows')
                ->where('user_id', $viewerId)
                ->pluck('freelancer_id')
                ->merge(
                    DB::table('freelancer_recommendations')
                        ->where('user_id', $viewerId)
                        ->pluck('freelancer_id')
                )
                ->merge(
                    DB::table('portfolio_interactions')
                        ->join('freelancer_portfolio_items', 'portfolio_interactions.portfolio_item_id', '=', 'freelancer_portfolio_items.id')
                        ->where('portfolio_interactions.user_id', $viewerId)
                        ->whereIn('portfolio_interactions.type', ['like', 'recommend'])
                        ->pluck('freelancer_portfolio_items.freelancer_id')
                )
                ->unique()
                ->values()
                ->all();

            if ($preferredProfileIds !== []) {
                $placeholders = implode(',', array_fill(0, count($preferredProfileIds), '?'));
                $postsQuery->orderByRaw(
                    "CASE WHEN freelancer_id IN ({$placeholders}) THEN 0 ELSE 1 END",
                    $preferredProfileIds
                );
            }
        }

        $posts = $postsQuery
            ->orderByDesc('created_at')
            ->paginate(8)
            ->withQueryString();

        $stories = $viewerId ? $this->storyGroups($viewerId) : collect();
        $ownStory = $viewerId
            ? $stories->first(fn ($group) => (int) $group['user']->id === (int) $viewerId)
            : null;
        $stories = $stories
            ->reject(fn ($group) => (int) $group['user']->id === (int) $viewerId)
            ->values();

        return view('pages.home-feed', [
            'posts' => $posts,
            'tab' => $tab,
            'ownStory' => $ownStory,
            'stories' => $stories,
        ]);
    }

    public function explore(Request $request): View
    {
        $tab = $request->query('tab', 'content');
        abort_unless(in_array($tab, ['content', 'creators'], true), 404);

        $queryText = trim((string) $request->query('q', ''));
        $mainCategoryId = $request->integer('main_category_id') ?: null;
        $subCategoryId = $request->integer('sub_category_id') ?: null;
        $minPriceRaw = $request->query('min_price');
        $maxPriceRaw = $request->query('max_price');
        $minPrice = is_scalar($minPriceRaw) && ctype_digit((string) $minPriceRaw)
            ? (int) $minPriceRaw
            : null;
        $maxPrice = is_scalar($maxPriceRaw) && ctype_digit((string) $maxPriceRaw)
            ? (int) $maxPriceRaw
            : null;
        $onlyOpen = $request->boolean('only_open');
        $doTagIds = collect((array) $request->query('do_tag_ids', $request->query('tag_ids', [])))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
        $wontDoTagIds = collect((array) $request->query('wont_do_tag_ids', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        // Both result sets are loaded because Explore uses client-side persistent tabs.
        $query = $this->portfolioPosts($request->user()?->id);

        if ($queryText !== '') {
            $query->where(function ($builder) use ($queryText) {
                $builder->where('title', 'like', '%'.$queryText.'%')
                    ->orWhere('description', 'like', '%'.$queryText.'%')
                    ->orWhereHas('freelancerProfile.user', function ($userQuery) use ($queryText) {
                        $userQuery->where('name', 'like', '%'.$queryText.'%')
                            ->orWhere('handle', 'like', '%'.$queryText.'%');
                    });
            });
        }

        if ($mainCategoryId) {
            $query->where('main_category_id', $mainCategoryId);
        }

        if ($subCategoryId) {
            $query->where('sub_category_id', $subCategoryId);
        }

        if ($minPrice !== null || $maxPrice !== null) {
            $pricedProfiles = DB::table('pricing_packages')
                ->leftJoin('visibility_settings', 'visibility_settings.freelancer_id', '=', 'pricing_packages.freelancer_id')
                ->where(function ($visibility) {
                    $visibility->whereNull('visibility_settings.show_pricing')
                        ->orWhere('visibility_settings.show_pricing', true);
                })
                ->select('pricing_packages.freelancer_id')
                ->groupBy('pricing_packages.freelancer_id');

            if ($minPrice !== null) {
                $pricedProfiles->havingRaw('MIN(pricing_packages.base_price_idr) >= ?', [$minPrice]);
            }

            if ($maxPrice !== null) {
                $pricedProfiles->havingRaw('MIN(pricing_packages.base_price_idr) <= ?', [$maxPrice]);
            }

            $query->whereIn('freelancer_id', $pricedProfiles);
        }

        if ($onlyOpen) {
            $query->whereHas('freelancerProfile', function ($profile) {
                $profile->whereHas('commissionSettings', fn ($settings) => $settings->where('is_open', true))
                    ->where(function ($visibility) {
                        $visibility->whereDoesntHave('visibilitySettings')
                            ->orWhereHas('visibilitySettings', fn ($settings) => $settings->where('show_open_status', true));
                    });
            });
        }

        foreach ($doTagIds as $tagId) {
            $query->whereHas('freelancerProfile.doTags', fn ($tags) => $tags->where('tags.id', $tagId));
        }

        foreach ($wontDoTagIds as $tagId) {
            $query->whereHas('freelancerProfile.wontDoTags', fn ($tags) => $tags->where('tags.id', $tagId));
        }

        $posts = $query->orderByDesc('created_at')
            ->paginate(18, ['*'], 'content_page')
            ->withQueryString()
            ->appends(['tab' => 'content']);

        $query = FreelancerProfile::query()
            ->with(['user', 'mainCategories', 'doTags', 'wontDoTags', 'commissionSettings', 'visibilitySettings'])
            ->withCount('portfolio')
            ->where('is_published', true)
            ->whereHas('user', fn ($user) => $user->where('account_type', 'freelancer'));

        if ($queryText !== '') {
            $query->where(function ($builder) use ($queryText) {
                $builder->where('bio', 'like', '%'.$queryText.'%')
                    ->orWhereHas('user', function ($userQuery) use ($queryText) {
                        $userQuery->where('name', 'like', '%'.$queryText.'%')
                            ->orWhere('handle', 'like', '%'.$queryText.'%');
                    });
            });
        }

        if ($mainCategoryId) {
            $query->whereHas('mainCategories', fn ($categories) => $categories->where('main_categories.id', $mainCategoryId));
        }

        if ($subCategoryId) {
            $query->whereHas('subCategories', fn ($categories) => $categories->where('sub_categories.id', $subCategoryId));
        }

        if ($minPrice !== null || $maxPrice !== null) {
            $pricedProfiles = DB::table('pricing_packages')
                ->leftJoin('visibility_settings', 'visibility_settings.freelancer_id', '=', 'pricing_packages.freelancer_id')
                ->where(function ($visibility) {
                    $visibility->whereNull('visibility_settings.show_pricing')
                        ->orWhere('visibility_settings.show_pricing', true);
                })
                ->select('pricing_packages.freelancer_id')
                ->groupBy('pricing_packages.freelancer_id');

            if ($minPrice !== null) {
                $pricedProfiles->havingRaw('MIN(pricing_packages.base_price_idr) >= ?', [$minPrice]);
            }

            if ($maxPrice !== null) {
                $pricedProfiles->havingRaw('MIN(pricing_packages.base_price_idr) <= ?', [$maxPrice]);
            }

            $query->whereIn('id', $pricedProfiles);
        }

        if ($onlyOpen) {
            $query->whereHas('commissionSettings', fn ($settings) => $settings->where('is_open', true))
                ->where(function ($visibility) {
                    $visibility->whereDoesntHave('visibilitySettings')
                        ->orWhereHas('visibilitySettings', fn ($settings) => $settings->where('show_open_status', true));
                });
        }

        foreach ($doTagIds as $tagId) {
            $query->whereHas('doTags', fn ($tags) => $tags->where('tags.id', $tagId));
        }

        foreach ($wontDoTagIds as $tagId) {
            $query->whereHas('wontDoTags', fn ($tags) => $tags->where('tags.id', $tagId));
        }

        $creators = $query->latest()
            ->paginate(12, ['*'], 'creators_page')
            ->withQueryString()
            ->appends(['tab' => 'creators']);

        $mainCategories = MainCategory::with('subCategories')->orderBy('sort_order')->get();
        $doTags = Tag::where('type', 'do')->orderBy('name')->get();
        $wontDoTags = Tag::where('type', 'wont_do')->orderBy('name')->get();

        return view('pages.explore-feed', compact(
            'tab',
            'queryText',
            'mainCategoryId',
            'subCategoryId',
            'minPrice',
            'maxPrice',
            'onlyOpen',
            'doTagIds',
            'wontDoTagIds',
            'posts',
            'creators',
            'mainCategories',
            'doTags',
            'wontDoTags'
        ));
    }

    public function showPost(Request $request, FreelancerPortfolioItem $item): View
    {
        $post = $this->portfolioPosts($request->user()?->id)
            ->with('freelancerProfile.visibilitySettings')
            ->whereKey($item->getKey())
            ->firstOrFail();

        $profile = $post->freelancerProfile;
        $viewerId = $request->user()?->id;
        $isOwner = $viewerId !== null && (int) $viewerId === (int) $profile->user_id;
        $isFollowing = false;

        if ($viewerId !== null && !$isOwner) {
            $isFollowing = DB::table('freelancer_follows')
                ->where('freelancer_id', $profile->id)
                ->where('user_id', $viewerId)
                ->exists();
        }

        $fromHome = $request->query('from') === 'home';
        $backUrl = $fromHome ? route('dashboard') : route('explore', ['tab' => 'content']);
        $backLabel = $fromHome ? 'Kembali ke Beranda' : 'Kembali ke Jelajah';

        if ($request->boolean('modal')) {
            return view('partials.post-viewer-content', compact('post', 'isOwner', 'isFollowing'));
        }

        return view('pages.post-detail', compact(
            'post',
            'isOwner',
            'isFollowing',
            'backUrl',
            'backLabel'
        ));
    }

    public function savedPosts(Request $request): View
    {
        $viewerId = (int) $request->user()->id;

        $posts = $this->portfolioPosts($viewerId)
            ->selectSub(
                DB::table('portfolio_saves')
                    ->select('created_at')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('user_id', $viewerId)
                    ->limit(1),
                'saved_at'
            )
            ->whereExists(function ($query) use ($viewerId) {
                $query->selectRaw('1')
                    ->from('portfolio_saves')
                    ->whereColumn('portfolio_saves.portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('portfolio_saves.user_id', $viewerId);
            })
            ->orderByDesc('saved_at')
            ->paginate(12);

        return view('pages.saved-posts', compact('posts'));
    }

    public function recordPostShare(Request $request, FreelancerPortfolioItem $item): JsonResponse
    {
        abort_unless($this->isPublicPortfolio($item), 404);

        DB::table('portfolio_shares')->insert([
            'portfolio_item_id' => $item->id,
            'user_id' => $request->user()?->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $count = DB::table('portfolio_shares')
            ->where('portfolio_item_id', $item->id)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
            'type' => 'share',
        ]);
    }

    public function togglePostInteraction(Request $request, FreelancerPortfolioItem $item, string $type): JsonResponse
    {
        abort_unless(in_array($type, ['like', 'recommend'], true), 404);
        abort_unless($this->isPublicPortfolio($item), 404);

        $userId = (int) $request->user()->id;
        $interaction = DB::table('portfolio_interactions')
            ->where('portfolio_item_id', $item->id)
            ->where('user_id', $userId)
            ->where('type', $type);

        if ($interaction->exists()) {
            $interaction->delete();
            $active = false;
        } else {
            DB::table('portfolio_interactions')->insertOrIgnore([
                'portfolio_item_id' => $item->id,
                'user_id' => $userId,
                'type' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $active = true;
        }

        $count = DB::table('portfolio_interactions')
            ->where('portfolio_item_id', $item->id)
            ->where('type', $type)
            ->count();

        return response()->json([
            'success' => true,
            'active' => $active,
            'count' => $count,
            'type' => $type,
        ]);
    }

    public function togglePostSave(Request $request, FreelancerPortfolioItem $item): JsonResponse
    {
        abort_unless($this->isPublicPortfolio($item), 404);

        $userId = (int) $request->user()->id;
        $saveQuery = DB::table('portfolio_saves')
            ->where('portfolio_item_id', $item->id)
            ->where('user_id', $userId);

        if ($saveQuery->exists()) {
            $saveQuery->delete();
            $active = false;
        } else {
            DB::table('portfolio_saves')->insertOrIgnore([
                'portfolio_item_id' => $item->id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $active = true;
        }

        $count = DB::table('portfolio_saves')
            ->where('portfolio_item_id', $item->id)
            ->count();

        return response()->json([
            'success' => true,
            'active' => $active,
            'count' => $count,
        ]);
    }

    public function createStory(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && $user->account_type === 'freelancer' && $user->freelancerProfile, 403);

        $portfolioItems = collect();
        $selectedPortfolioId = $request->integer('portfolio') ?: null;
        $profile = $request->user()->freelancerProfile;

        if ($profile) {
            $portfolioItems = $profile->portfolio()
                ->where('processing_status', 'ready')
                ->whereIn('media_type', ['image', 'video', 'mixed'])
                ->get();
        }

        return view('pages.story-create', compact('portfolioItems', 'selectedPortfolioId'));
    }

    public function storeStory(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $user->account_type === 'freelancer' && $user->freelancerProfile, 403);

        $validated = $request->validate([
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,webm,m4v', 'max:153600'],
            'portfolio_item_id' => ['nullable', 'integer', 'exists:freelancer_portfolio_items,id'],
            'caption' => ['nullable', 'string', 'max:500'],
            'background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'trim_start' => ['nullable', 'numeric', 'min:0', 'max:86400'],
            'duration_seconds' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        $file = $request->file('media');
        $portfolioItem = null;

        if (!empty($validated['portfolio_item_id'])) {
            $portfolioItem = FreelancerPortfolioItem::query()
                ->where('id', $validated['portfolio_item_id'])
                ->where('freelancer_id', $user->freelancerProfile?->id)
                ->where('processing_status', 'ready')
                ->firstOrFail();

            if (!in_array($portfolioItem->media_type, ['image', 'video', 'mixed'], true)) {
                throw ValidationException::withMessages([
                    'portfolio_item_id' => 'Hanya portofolio foto atau video yang bisa dijadikan Story.',
                ]);
            }
        }

        if ($file && $portfolioItem) {
            throw ValidationException::withMessages([
                'media' => 'Pilih unggahan baru atau portofolio yang sudah ada, bukan keduanya.',
            ]);
        }

        if (!$file && !$portfolioItem && trim((string) ($validated['caption'] ?? '')) === '') {
            throw ValidationException::withMessages([
                'caption' => 'Tambahkan teks, foto, atau video untuk membuat Story.',
            ]);
        }

        $mediaType = 'text';
        $mediaPath = null;
        $mimeType = null;
        $fileName = null;
        $fileSize = null;
        $duration = null;
        $sourcePortfolioId = $portfolioItem?->id;

        if ($file) {
            $mimeType = (string) $file->getMimeType();
            $mediaType = str_starts_with($mimeType, 'video/') ? 'video' : 'image';
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $mediaPath = $file->store('stories/'.$user->id, 'public');
        } elseif ($portfolioItem) {
            $mimeType = $portfolioItem->mime_type;
            $mediaType = $portfolioItem->media_type === 'video'
                || str_starts_with((string) $portfolioItem->mime_type, 'video/')
                    ? 'video'
                    : 'image';
            $fileName = $portfolioItem->original_filename;
            $fileSize = $portfolioItem->file_size;
            $mediaPath = $portfolioItem->media_path;

            if ($mediaType === 'image') {
                $extension = pathinfo($portfolioItem->media_path, PATHINFO_EXTENSION) ?: 'jpg';
                $storyCopyPath = 'stories/'.$user->id.'/'.Str::uuid().'.'.$extension;
                Storage::disk('public')->makeDirectory('stories/'.$user->id);

                if (!Storage::disk('public')->copy($portfolioItem->media_path, $storyCopyPath)) {
                    throw ValidationException::withMessages([
                        'portfolio_item_id' => 'Karya gagal disiapkan sebagai Story.',
                    ]);
                }

                $mediaPath = $storyCopyPath;
            }
        }

        if ($mediaType === 'video') {
            $trimmedPath = $this->trimStoryVideo(
                $mediaPath,
                (float) ($validated['trim_start'] ?? 0),
                (int) ($validated['duration_seconds'] ?? 30),
                (int) $user->id,
                (bool) $file
            );

            $mediaPath = $trimmedPath;
            $mimeType = 'video/mp4';
            $fileName = pathinfo((string) $fileName, PATHINFO_FILENAME).'.mp4';
            $fileSize = Storage::disk('public')->size($mediaPath);
            $duration = (int) ($validated['duration_seconds'] ?? 30);
        }

        Story::create([
            'user_id' => $user->id,
            'portfolio_item_id' => $sourcePortfolioId,
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
            'mime_type' => $mimeType,
            'original_filename' => $fileName,
            'file_size' => $fileSize,
            'caption' => trim((string) ($validated['caption'] ?? '')) ?: null,
            'background_color' => $validated['background_color'] ?? '#5865F2',
            'duration_seconds' => $duration,
            'expires_at' => now()->addHours(24),
        ]);

        return redirect()->route('dashboard')->with('success', 'Story berhasil dibagikan. Story akan berakhir dalam 24 jam.');
    }

    public function showStory(Story $story): View
    {
        abort_if($story->expires_at->isPast(), 404);
        $story->load(['user', 'portfolioItem']);

        $nextStory = Story::active()
            ->where('user_id', $story->user_id)
            ->where('id', '>', $story->id)
            ->orderBy('id')
            ->first();

        return view('pages.story-view', compact('story', 'nextStory'));
    }

    public function destroyStory(Request $request, Story $story): RedirectResponse
    {
        abort_unless((int) $story->user_id === (int) $request->user()->id, 403);

        if ($story->media_path && !$story->portfolio_item_id) {
            Storage::disk('public')->delete($story->media_path);
        } elseif ($story->media_path && $story->portfolio_item_id) {
            $portfolioPath = $story->portfolioItem?->media_path;
            if ($portfolioPath !== $story->media_path) {
                Storage::disk('public')->delete($story->media_path);
            }
        }

        $story->delete();

        return redirect()->route('dashboard')->with('success', 'Story berhasil dihapus.');
    }

    private function portfolioPosts(?int $viewerId = null)
    {
        $query = FreelancerPortfolioItem::query()
            ->with([
                'freelancerProfile.user',
                'mainCategory',
                'subCategory',
            ])
            ->where('processing_status', 'ready')
            ->where('is_sensitive', false)
            ->where(function ($visibility) {
                $visibility->where('visibility', 'public')
                    ->orWhereNull('visibility');
            })
            ->whereHas('freelancerProfile', function ($profile) {
                $profile->where('is_published', true)
                    ->whereHas('user', fn ($user) => $user->where('account_type', 'freelancer'));
            })
            ->select('freelancer_portfolio_items.*')
            ->selectSub(
                DB::table('portfolio_interactions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('type', 'like'),
                'likes_count'
            )
            ->selectSub(
                DB::table('portfolio_interactions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('type', 'recommend'),
                'recommend_count'
            )
            ->selectSub(
                DB::table('portfolio_shares')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id'),
                'shares_count'
            )
            ->selectSub(
                DB::table('portfolio_saves')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id'),
                'saves_count'
            );

        if ($viewerId) {
            $query->selectSub(
                DB::table('portfolio_interactions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('user_id', $viewerId)
                    ->where('type', 'like'),
                'is_liked'
            )->selectSub(
                DB::table('portfolio_interactions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('user_id', $viewerId)
                    ->where('type', 'recommend'),
                'is_recommended'
            )->selectSub(
                DB::table('portfolio_saves')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                    ->where('user_id', $viewerId),
                'is_saved'
            );
        } else {
            $query->addSelect(
                DB::raw('0 as is_liked'),
                DB::raw('0 as is_recommended'),
                DB::raw('0 as is_saved')
            );
        }

        return $query;
    }

    private function storyGroups(?int $viewerId = null): Collection
    {
        if (!$viewerId) {
            return collect();
        }

        $followedUserIds = DB::table('freelancer_follows')
            ->join('freelancer_profiles', 'freelancer_profiles.id', '=', 'freelancer_follows.freelancer_id')
            ->where('freelancer_follows.user_id', $viewerId)
            ->where('freelancer_profiles.user_id', '<>', $viewerId)
            ->pluck('freelancer_profiles.user_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $stories = collect();

        if ($followedUserIds->isNotEmpty()) {
            $stories = Story::query()
                ->with('user')
                ->active()
                ->whereIn('user_id', $followedUserIds)
                ->whereHas('user', fn ($user) => $user->where('account_type', 'freelancer'))
                ->whereHas('user.freelancerProfile', fn ($profile) => $profile->where('is_published', true))
                ->orderBy('created_at')
                ->get()
                ->groupBy('user_id')
                ->map(function ($items) {
                    return [
                        'user' => $items->first()->user,
                        'entry' => $items->first(),
                        'count' => $items->count(),
                    ];
                })
                ->values();
        }

        $ownStories = Story::query()
            ->with('user')
            ->active()
            ->where('user_id', $viewerId)
            ->whereHas('user', fn ($user) => $user->where('account_type', 'freelancer'))
            ->orderBy('created_at')
            ->get();

        if ($ownStories->isNotEmpty()) {
            $stories->prepend([
                'user' => $ownStories->first()->user,
                'entry' => $ownStories->first(),
                'count' => $ownStories->count(),
            ]);
        }

        return $stories->values();
    }

    private function isPublicPortfolio(FreelancerPortfolioItem $item): bool
    {
        return FreelancerPortfolioItem::query()
            ->whereKey($item->id)
            ->where('processing_status', 'ready')
            ->where('is_sensitive', false)
            ->whereHas('freelancerProfile', function ($profile) {
                $profile->where('is_published', true)
                    ->whereHas('user', fn ($user) => $user->where('account_type', 'freelancer'));
            })
            ->exists();
    }

    private function trimStoryVideo(?string $sourceRelativePath, float $start, int $duration, int $userId, bool $uploadedNow): string
    {
        if (!$sourceRelativePath || !Storage::disk('public')->exists($sourceRelativePath)) {
            throw ValidationException::withMessages([
                'media' => 'File video tidak ditemukan untuk diproses.',
            ]);
        }

        $ffmpeg = (string) config('media.ffmpeg', 'ffmpeg');
        $outputRelativePath = 'stories/'.$userId.'/'.Str::uuid().'.mp4';
        $sourceAbsolutePath = Storage::disk('public')->path($sourceRelativePath);
        $outputAbsolutePath = Storage::disk('public')->path($outputRelativePath);
        Storage::disk('public')->makeDirectory(dirname($outputRelativePath));

        $process = new Process([
            $ffmpeg,
            '-y',
            '-ss', (string) max(0, $start),
            '-i', $sourceAbsolutePath,
            '-t', (string) min(30, max(1, $duration)),
            '-c:v', 'libx264',
            '-preset', 'veryfast',
            '-crf', '24',
            '-c:a', 'aac',
            '-movflags', '+faststart',
            $outputAbsolutePath,
        ]);
        $process->setTimeout(300);

        try {
            $process->mustRun();
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($outputRelativePath);
            if ($uploadedNow) {
                Storage::disk('public')->delete($sourceRelativePath);
            }
            throw ValidationException::withMessages([
                'media' => 'Video Story gagal dipotong. Pastikan FFmpeg tersedia dan file video dapat dibaca.',
            ]);
        }

        if ($uploadedNow) {
            Storage::disk('public')->delete($sourceRelativePath);
        }

        return $outputRelativePath;
    }
}
