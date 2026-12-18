<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FreelancerPublicProfileController extends Controller
{
    /**
     * Satu URL kanonis untuk pemilik dan pengunjung: /freelancer/{handle}.
     * Pemilik boleh melihat drafnya sendiri; pengunjung hanya boleh melihat
     * profil yang sudah dipublikasikan.
     */
    public function hirePlaceholder(Request $request, string $handle): View
    {
        $user = User::query()
            ->where('handle', Str::lower(trim($handle)))
            ->where('account_type', 'freelancer')
            ->firstOrFail();

        $profile = $user->freelancerProfile()->firstOrFail();
        $isOwner = (int) ($request->user()?->id ?? 0) === (int) $user->id;

        abort_unless($profile->is_published || $isOwner, 404);

        return view('pages.hiring-placeholder', [
            'freelancer' => $user,
            'profile' => $profile,
        ]);
    }

    public function show(Request $request, string $handle): View
    {
        $user = User::query()
            ->where('handle', Str::lower(trim($handle)))
            ->where('account_type', 'freelancer')
            ->firstOrFail();

        $profile = $user->freelancerProfile()->firstOrFail();

        $viewerId = $request->user()?->id;
        $isOwner = $viewerId !== null && (int) $viewerId === (int) $user->id;

        // Jangan bocorkan profil draf kepada akun lain atau guest.
        abort_unless($profile->is_published || $isOwner, 404);

        $profile->load([
            'user',
            'doTags',
            'wontDoTags',
            'pricing.mainCategory',
            'pricing.subCategory',
            'pricing.addons',
            'commissionSettings',
            'visibilitySettings',
        ]);

        $profilePairs = DB::table('profile_categories')
            ->join('main_categories', 'profile_categories.main_category_id', '=', 'main_categories.id')
            ->join('sub_categories', 'profile_categories.sub_category_id', '=', 'sub_categories.id')
            ->where('profile_categories.freelancer_id', $profile->id)
            ->select([
                'main_categories.id as main_category_id',
                'main_categories.name as main_category_name',
                'main_categories.color as main_category_color',
                'sub_categories.id as sub_category_id',
                'sub_categories.name as sub_category_name',
            ])
            ->orderBy('main_categories.sort_order')
            ->orderBy('sub_categories.sort_order')
            ->get();

        $visibilitySettings = $profile->visibilitySettings;
        $commissionSettings = $profile->commissionSettings;

        // Pemilik melihat seluruh detail profilnya. Pengunjung mengikuti privasi.
        $showPricing = $isOwner || (bool) ($visibilitySettings?->show_pricing ?? true);
        $showOpenStatus = $isOwner || (bool) ($visibilitySettings?->show_open_status ?? true);
        $showWorkStatus = $isOwner || (bool) ($visibilitySettings?->show_work_status ?? true);

        $portfolioQuery = $profile->portfolio()
            ->with(['mainCategory', 'subCategory'])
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

        if ($viewerId !== null) {
            $portfolioQuery
                ->selectSub(
                    DB::table('portfolio_interactions')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                        ->where('user_id', $viewerId)
                        ->where('type', 'like'),
                    'is_liked'
                )
                ->selectSub(
                    DB::table('portfolio_interactions')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                        ->where('user_id', $viewerId)
                        ->where('type', 'recommend'),
                    'is_recommended'
                )
                ->selectSub(
                    DB::table('portfolio_saves')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('portfolio_item_id', 'freelancer_portfolio_items.id')
                        ->where('user_id', $viewerId),
                    'is_saved'
                );
        } else {
            $portfolioQuery->addSelect(
                DB::raw('0 as is_liked'),
                DB::raw('0 as is_recommended'),
                DB::raw('0 as is_saved')
            );
        }

        $portfolioItems = $portfolioQuery->get();
        if (!$isOwner) {
            $portfolioItems = $portfolioItems
                ->filter(fn ($item) => ($item->visibility ?? 'public') === 'public')
                ->filter(fn ($item) => in_array($item->processing_status, [null, 'ready'], true))
                ->values();
        }

        $activeTab = $request->query('tab', 'portfolio');
        if (!in_array($activeTab, ['portfolio', 'pricing', 'commission', 'about'], true)) {
            $activeTab = 'portfolio';
        }
        if (!$showPricing && $activeTab === 'pricing') {
            $activeTab = 'portfolio';
        }

        $isFollowing = false;
        $isRecommended = false;
        if ($viewerId !== null && !$isOwner) {
            $isFollowing = DB::table('freelancer_follows')
                ->where('freelancer_id', $profile->id)
                ->where('user_id', $viewerId)
                ->exists();

            $isRecommended = DB::table('freelancer_recommendations')
                ->where('freelancer_id', $profile->id)
                ->where('user_id', $viewerId)
                ->exists();
        }

        // Jumlah rekomendasi selalu dibaca, termasuk saat profil dilihat pemiliknya.
        $recommendCount = DB::table('freelancer_recommendations')
            ->where('freelancer_id', $profile->id)
            ->count();

        $assetUrl = static function ($path) use ($request): ?string {
            if (!is_string($path) || trim($path) === '') {
                return null;
            }

            $path = trim($path);
            if (Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }
            
            return $request->getSchemeAndHttpHost().'/storage/'.ltrim($path, '/');
        };

        return view('pages.freelancer-profile-preview', [
            'profile' => $profile,
            'profilePairs' => $profilePairs,
            'portfolioItems' => $portfolioItems,
            'commissionSettings' => $commissionSettings,
            'visibilitySettings' => $visibilitySettings,
            'showPricing' => $showPricing,
            'showOpenStatus' => $showOpenStatus,
            'showWorkStatus' => $showWorkStatus,
            'activeTab' => $activeTab,
            'assetUrl' => $assetUrl,
            'isPublicProfile' => !$isOwner,
            'isOwner' => $isOwner,
            'isFollowing' => $isFollowing,
            'isRecommended' => $isRecommended,
            'recommendCount' => $recommendCount,
        ]);
    }
}
