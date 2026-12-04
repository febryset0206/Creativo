<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FreelancerProfilePreviewController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user && $user->account_type === 'freelancer',
            403,
            'Halaman ini hanya tersedia untuk Freelancer.'
        );

        $profile = $user->freelancerProfile()->firstOrFail();

        $profile->load([
            'user',
            'doTags',
            'wontDoTags',
            'portfolio.mainCategory',
            'portfolio.subCategory',
            'pricing.mainCategory',
            'pricing.subCategory',
            'pricing.addons',
            'commissionSettings',
            'visibilitySettings',
        ]);

        $profilePairs = DB::table('profile_categories')
            ->join(
                'main_categories',
                'profile_categories.main_category_id',
                '=',
                'main_categories.id'
            )
            ->join(
                'sub_categories',
                'profile_categories.sub_category_id',
                '=',
                'sub_categories.id'
            )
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

        // Preview ini khusus pemilik akun, sehingga selalu menampilkan
        // seluruh informasi profil tanpa mode simulasi pengunjung.
        $visibilitySettings = $profile->visibilitySettings;
        $commissionSettings = $profile->commissionSettings;
        $showPricing = true;
        $showOpenStatus = true;
        $showWorkStatus = true;
        $portfolioItems = $profile->portfolio;

        $activeTab = $request->query('tab', 'portfolio');

        if (!in_array($activeTab, [
            'portfolio',
            'pricing',
            'commission',
            'about',
        ], true)) {
            $activeTab = 'portfolio';
        }

        // URL media dibuat dari disk public yang sama dengan sistem upload.
        // Ini juga mengikuti APP_URL agar hostname halaman dan media konsisten.
        $assetUrl = static function ($path): ?string {
            if (!is_string($path) || trim($path) === '') {
                return null;
            }

            $path = trim($path);

            if (Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }

            return Storage::disk('public')->url($path);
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
        ]);
    }
}
