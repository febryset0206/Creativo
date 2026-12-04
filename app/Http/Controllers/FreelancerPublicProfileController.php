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
     * Menampilkan profil Freelancer yang sudah dipublikasikan.
     * Route ini dapat diakses pengunjung tanpa login.
     */
    public function show(Request $request, string $handle): View
    {
        $user = User::query()
            ->where('handle', strtolower(trim($handle)))
            ->where('account_type', 'freelancer')
            ->firstOrFail();

        $profile = $user->freelancerProfile()->firstOrFail();

        // Profil yang belum dipublikasikan hanya dapat dilihat pemiliknya
        // melalui halaman Preview Profil yang memerlukan autentikasi.
        abort_unless($profile->is_published, 404);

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

        $visibilitySettings = $profile->visibilitySettings;
        $commissionSettings = $profile->commissionSettings;

        // Ikuti pengaturan privasi pemilik profil.
        // Jika record pengaturan belum tersedia, gunakan nilai default tabel.
        $showPricing = (bool) ($visibilitySettings?->show_pricing ?? true);
        $showOpenStatus = (bool) ($visibilitySettings?->show_open_status ?? true);
        $showWorkStatus = (bool) ($visibilitySettings?->show_work_status ?? true);

        // Jangan tampilkan media yang masih diproses atau gagal diproses
        // pada halaman publik. Media lama dengan status null tetap ditampilkan.
        $portfolioItems = $profile->portfolio
            ->filter(fn ($item) => in_array($item->processing_status, [null, 'ready'], true))
            ->values();

        $activeTab = $request->query('tab', 'portfolio');

        if (!in_array($activeTab, ['portfolio', 'pricing', 'commission', 'about'], true)) {
            $activeTab = 'portfolio';
        }

        // Jika Pricing disembunyikan, jangan izinkan tab tersebut dibuka langsung lewat URL.
        if (!$showPricing && $activeTab === 'pricing') {
            $activeTab = 'portfolio';
        }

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
            'isPublicProfile' => true,
        ]);
    }
}
