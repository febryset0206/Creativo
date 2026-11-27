<?php

namespace App\Http\Controllers;

use App\Models\CommissionSetting;
use App\Models\FreelancerPortfolioItem;
use App\Models\FreelancerProfile;
use App\Models\MainCategory;
use App\Models\PricingPackage;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\User;
use App\Models\VisibilitySetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FreelancerDashboardController extends Controller
{
    // =========================================
    // HELPER: GET CURRENT FREELANCER PROFILE
    // =========================================

    private function getProfile(Request $request): FreelancerProfile
    {
        abort_unless(
            $request->user()->account_type === 'freelancer',
            403,
            'Halaman ini hanya tersedia untuk Freelancer.'
        );

        $profile = $request->user()
            ->freelancerProfile()
            ->first();

        abort_unless(
            $profile,
            409,
            'Profil Freelancer belum tersedia. Hubungi administrator.'
        );

        return $profile;
    }

    // =========================================
    // DASHBOARD INDEX
    // =========================================

    public function index(Request $request): View
    {
        $profile = $this->getProfile($request);

        $profile->load([
            'user',
            'mainCategories',
            'subCategories',
            'tags',
            'doTags',
            'wontDoTags',
            'portfolio.mainCategory',
            'portfolio.subCategory',
            'pricing.mainCategory',
            'pricing.subCategory',
            'pricing.addons',
            'commissionSettings',
            'visibilitySettings',
            'payoutAccount',
        ]);

        $mainCategories = MainCategory::with('subCategories')
            ->orderBy('sort_order')
            ->get();

        $tags = Tag::orderBy('type')
            ->orderBy('name')
            ->get();

        $profileCategories = DB::table('profile_categories')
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
            ->where(
                'profile_categories.freelancer_id',
                $profile->id
            )
            ->select([
                'main_categories.id as main_category_id',
                'main_categories.name as main_category_name',
                'sub_categories.id as sub_category_id',
                'sub_categories.name as sub_category_name',
            ])
            ->orderBy('main_categories.sort_order')
            ->orderBy('sub_categories.sort_order')
            ->get();

        $settings = $profile->commissionSettings;
        $visibility = $profile->visibilitySettings;

        // Checklist kelengkapan profil
        $checklist = [
            [
                'label' => 'Lengkapi profil dasar (nama, bio, avatar)',
                'done' =>
                    mb_strlen(trim($profile->user->name)) >= 2 &&
                    mb_strlen(trim($profile->bio ?? '')) >= 10 &&
                    !empty($profile->user->avatar_url),
                'tab' => 'profile',
            ],
            [
                'label' => 'Pilih minimal 1 kategori Main-Sub aktif',
                'done' => $profileCategories->isNotEmpty(),
                'tab' => 'categories',
            ],
            [
                'label' => "Atur tag Do atau Won't Do",
                'done' => $profile->tags->isNotEmpty(),
                'tab' => 'categories',
            ],
            [
                'label' => 'Unggah minimal 1 karya portofolio',
                'done' => $profile->portfolio->isNotEmpty(),
                'tab' => 'portfolio',
            ],
            [
                'label' => 'Tambahkan minimal 1 paket Pricing',
                'done' => $profile->pricing->isNotEmpty(),
                'tab' => 'pricing',
            ],
            [
                'label' => 'Atur ToS, slot komisi, dan publikasikan profil',
                'done' =>
                    !empty($settings?->tos_text) &&
                    $profile->is_published,
                'tab' => 'commission',
            ],
        ];

        $completedCount = collect($checklist)
            ->where('done', true)
            ->count();

        $checklistPercent = (int) round(
            $completedCount / count($checklist) * 100
        );

        $activeTab = $request->query('tab', 'profile');

        if (!in_array($activeTab, [
            'profile',
            'categories',
            'portfolio',
            'pricing',
            'commission',
            'visibility',
        ], true)) {
            $activeTab = 'profile';
        }

        return view('pages.freelancer-dashboard', [
            'profile' => $profile,
            'mainCategories' => $mainCategories,
            'tags' => $tags,
            'profileCategories' => $profileCategories,
            'checklist' => $checklist,
            'completedCount' => $completedCount,
            'checklistPercent' => $checklistPercent,
            'activeTab' => $activeTab,
            'commissionSettings' => $settings,
            'visibilitySettings' => $visibility,
        ]);
    }

    // =========================================
    // TAB 1: UPDATE BASIC PROFILE
    // =========================================

    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = $this->getProfile($request);
        $user = $request->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:80',
            ],

            'handle' => [
                'required',
                'string',
                'min:3',
                'max:40',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique('users', 'handle')->ignore($user->id),
            ],

            'bio' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'banner' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:8192',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $user,
            $profile,
            $validated
        ) {
            $user->name = trim($validated['name']);
            $user->handle = strtolower(trim($validated['handle']));

            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store(
                    'freelancers/' . $profile->id . '/avatar',
                    'public'
                );

                if (!$avatarPath) {
                    throw ValidationException::withMessages([
                        'avatar' => 'Gagal menyimpan avatar.',
                    ]);
                }

                $user->avatar_url = $avatarPath;
            }

            $user->save();

            $profile->bio = $validated['bio'] ?? '';

            if ($request->hasFile('banner')) {
                $bannerPath = $request->file('banner')->store(
                    'freelancers/' . $profile->id . '/banner',
                    'public'
                );

                if (!$bannerPath) {
                    throw ValidationException::withMessages([
                        'banner' => 'Gagal menyimpan banner.',
                    ]);
                }

                $profile->banner_url = $bannerPath;
            }

            $profile->save();
        });

        if ($request->boolean('is_published')) {
            $profile->is_published = true;
        } else {
            $profile->is_published = false;
        }

        $profile->save();

        return $this->backToTab('profile', 'Profil dasar berhasil disimpan.', $request);
    }

    // =========================================
    // TAB 2: UPDATE MAIN-SUB + TAGS
    // =========================================

    public function updateCategories(Request $request): RedirectResponse
    {
        $profile = $this->getProfile($request);

        $request->merge([
            'categories' => $request->input('categories', []),
            'doTagIds' => $request->input('doTagIds', []),
            'wontDoTagIds' => $request->input('wontDoTagIds', []),
        ]);

        $validated = $request->validate([
            'categories' => [
                'present',
                'array',
                'max:100',
            ],

            'categories.*.mainCategoryId' => [
                'required',
                'integer',
                'exists:main_categories,id',
            ],

            'categories.*.subCategoryId' => [
                'required',
                'integer',
                'exists:sub_categories,id',
            ],

            'doTagIds' => [
                'present',
                'array',
                'max:100',
            ],

            'doTagIds.*' => [
                'integer',
                'distinct',
                'exists:tags,id',
            ],

            'wontDoTagIds' => [
                'present',
                'array',
                'max:100',
            ],

            'wontDoTagIds.*' => [
                'integer',
                'distinct',
                'exists:tags,id',
            ],
        ]);

        $pairs = [];

        foreach ($validated['categories'] as $pair) {
            $mainId = (int) $pair['mainCategoryId'];
            $subId = (int) $pair['subCategoryId'];

            $isValidPair = SubCategory::query()
                ->whereKey($subId)
                ->where('main_category_id', $mainId)
                ->exists();

            if (!$isValidPair) {
                throw ValidationException::withMessages([
                    'categories' =>
                        'Ada pasangan Main–Sub yang tidak sesuai.',
                ]);
            }

            $pairs[$mainId . ':' . $subId] = [
                'freelancer_id' => $profile->id,
                'main_category_id' => $mainId,
                'sub_category_id' => $subId,
            ];
        }

        $doIds = array_map('intval', $validated['doTagIds']);
        $wontIds = array_map('intval', $validated['wontDoTagIds']);

        $doNames = Tag::query()
            ->whereIn('id', $doIds)
            ->where('type', 'do')
            ->pluck('name')
            ->map(fn ($name) => mb_strtolower(trim($name)))
            ->all();

        $wontNames = Tag::query()
            ->whereIn('id', $wontIds)
            ->where('type', 'wont_do')
            ->pluck('name')
            ->map(fn ($name) => mb_strtolower(trim($name)))
            ->all();

        if (count($doNames) !== count($doIds)) {
            throw ValidationException::withMessages([
                'doTagIds' => 'Ada tag Do yang tidak valid.',
            ]);
        }

        if (count($wontNames) !== count($wontIds)) {
            throw ValidationException::withMessages([
                'wontDoTagIds' => "Ada tag Won't Do yang tidak valid.",
            ]);
        }

        if (array_intersect($doNames, $wontNames)) {
            throw ValidationException::withMessages([
                'wontDoTagIds' =>
                    "Tag Do dan Won't Do tidak boleh bertabrakan.",
            ]);
        }

        DB::transaction(function () use (
            $profile,
            $pairs,
            $doIds,
            $wontIds
        ) {
            DB::table('profile_categories')
                ->where('freelancer_id', $profile->id)
                ->delete();

            if (!empty($pairs)) {
                DB::table('profile_categories')->insert(
                    array_values($pairs)
                );
            }

            $profile->tags()->sync(
                array_values(array_unique(array_merge(
                    $doIds,
                    $wontIds
                )))
            );
        });

        return $this->backToTab(
            'categories',
            'Kategori Main–Sub dan tag berhasil disimpan.',
            $request
        );
    }

    // =========================================
    // TAB 2: CREATE CUSTOM TAG
    // =========================================

    public function storeCustomTag(Request $request): \Illuminate\Http\JsonResponse
    {
        $this->getProfile($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:40',
            ],

            'type' => [
                'required',
                Rule::in(['do', 'wont_do']),
            ],
        ]);

        $name = trim($validated['name']);
        $type = $validated['type'];

        $normalized = mb_strtolower($name);

        $existing = Tag::all()->first(
            fn ($tag) =>
                mb_strtolower(trim($tag->name)) === $normalized
        );

        if ($existing && $existing->type !== $type) {
            return response()->json([
                'message' =>
                    'Nama tag tersebut sudah digunakan pada kategori yang berlawanan.',
            ], 422);
        }

        $tag = $existing ?? Tag::create([
            'name' => $name,
            'type' => $type,
            'is_system' => false,
        ]);

        return response()->json([
            'tag' => [
                'id' => $tag->id,
                'name' => $tag->name,
                'type' => $tag->type,
                'is_system' => $tag->is_system,
            ],
        ]);
    }

    // =========================================
    // HELPER: CHECK ACTIVE CATEGORY PAIR
    // =========================================

    private function ensureActivePair(
        FreelancerProfile $profile,
        int $mainId,
        int $subId
    ): void {
        $exists = DB::table('profile_categories')
            ->where('freelancer_id', $profile->id)
            ->where('main_category_id', $mainId)
            ->where('sub_category_id', $subId)
            ->exists();

        if (!$exists) {
            throw ValidationException::withMessages([
                'category' =>
                    'Aktifkan pasangan kategori Main–Sub terlebih dahulu di tab Kategori & Tag.',
            ]);
        }
    }

    // =========================================
    // TAB 3: ADD PORTFOLIO
    // =========================================

    public function storePortfolio(Request $request): RedirectResponse
    {
        $profile = $this->getProfile($request);

        $validated = $request->validate([
            'main_category_id' => [
                'required',
                'integer',
                'exists:main_categories,id',
            ],

            'sub_category_id' => [
                'required',
                'integer',
                'exists:sub_categories,id',
            ],

            'title' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'description' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'is_sensitive' => [
                'nullable',
                'boolean',
            ],
        ]);

        $mainId = (int) $validated['main_category_id'];
        $subId = (int) $validated['sub_category_id'];

        $this->ensureActivePair($profile, $mainId, $subId);

        $imagePath = $request->file('image')->store(
            'freelancers/' . $profile->id . '/portfolio',
            'public'
        );

        if (!$imagePath) {
            throw ValidationException::withMessages([
                'image' => 'Gagal mengunggah gambar portofolio.',
            ]);
        }

        FreelancerPortfolioItem::create([
            'freelancer_id' => $profile->id,
            'main_category_id' => $mainId,
            'sub_category_id' => $subId,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'is_sensitive' => $request->boolean('is_sensitive'),
        ]);

        return $this->backToTab(
            'portfolio',
            'Karya berhasil ditambahkan ke portofolio.',
            $request
        );
    }

    // =========================================
    // TAB 3: DELETE PORTFOLIO
    // =========================================

    public function destroyPortfolio(
        Request $request,
        int $item
    ): RedirectResponse {
        $profile = $this->getProfile($request);

        $portfolio = $profile->portfolio()
            ->findOrFail($item);

        if (
            $portfolio->image_path &&
            Storage::disk('public')->exists($portfolio->image_path)
        ) {
            Storage::disk('public')->delete($portfolio->image_path);
        }

        $portfolio->delete();

        return $this->backToTab(
            'portfolio',
            'Karya portofolio berhasil dihapus.',
            $request
        );
    }

    // =========================================
    // TAB 4: ADD PRICING PACKAGE
    // =========================================

    public function storePricing(Request $request): RedirectResponse
    {
        $profile = $this->getProfile($request);

        $validated = $request->validate([
            'main_category_id' => [
                'required',
                'integer',
                'exists:main_categories,id',
            ],

            'sub_category_id' => [
                'required',
                'integer',
                'exists:sub_categories,id',
            ],

            'title' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'description' => [
                'required',
                'string',
                'min:5',
                'max:3000',
            ],

            'base_price_idr' => [
                'required',
                'integer',
                'min:1000',
                'max:1000000000',
            ],

            'estimated_days' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],

            'max_revisions' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'addons' => [
                'nullable',
                'array',
                'max:20',
            ],

            'addons.*.name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'addons.*.price_idr' => [
                'required',
                'integer',
                'min:1',
                'max:1000000000',
            ],
        ]);

        $mainId = (int) $validated['main_category_id'];
        $subId = (int) $validated['sub_category_id'];

        $this->ensureActivePair($profile, $mainId, $subId);

        DB::transaction(function () use (
            $profile,
            $validated,
            $mainId,
            $subId
        ) {
            $package = PricingPackage::create([
                'freelancer_id' => $profile->id,
                'main_category_id' => $mainId,
                'sub_category_id' => $subId,
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'base_price_idr' => $validated['base_price_idr'],
                'estimated_days' => $validated['estimated_days'],
                'max_revisions' => $validated['max_revisions'],
            ]);

            $addons = [];

            foreach ($validated['addons'] ?? [] as $addon) {
                $addons[] = [
                    'name' => trim($addon['name']),
                    'price_idr' => $addon['price_idr'],
                ];
            }

            if (!empty($addons)) {
                $package->addons()->createMany($addons);
            }
        });

        return $this->backToTab(
            'pricing',
            'Paket Pricing berhasil ditambahkan.',
            $request
        );
    }

    // =========================================
    // TAB 4: DELETE PRICING
    // =========================================

    public function destroyPricing(
        Request $request,
        int $package
    ): RedirectResponse {
        $profile = $this->getProfile($request);

        $pricing = $profile->pricing()
            ->findOrFail($package);

        $pricing->delete();

        return $this->backToTab(
            'pricing',
            'Paket Pricing berhasil dihapus.',
            $request
        );
    }

    // =========================================
    // TAB 5: UPDATE COMMISSION SETTINGS
    // =========================================

    public function updateCommissionSettings(
        Request $request
    ): RedirectResponse {
        $profile = $this->getProfile($request);

        $validated = $request->validate([
            'is_open' => ['nullable', 'boolean'],

            'closed_reason' => [
                'nullable',
                'string',
                'max:500',
            ],

            'work_status' => [
                'required',
                Rule::in([
                    'free',
                    'sedang_mengerjakan',
                    'antrian_penuh',
                    'hiatus',
                ]),
            ],

            'status_note' => [
                'nullable',
                'string',
                'max:500',
            ],

            'auto_sync_work_status' => [
                'nullable',
                'boolean',
            ],

            'max_slots' => [
                'required',
                'integer',
                'min:1',
                'max:50',
            ],

            'tos_text' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'brief_template' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'chat_policy' => [
                'required',
                Rule::in([
                    'all',
                    'commission_only',
                ]),
            ],
        ]);

        CommissionSetting::updateOrCreate(
            [
                'freelancer_id' => $profile->id,
            ],
            [
                'is_open' => $request->boolean('is_open'),
                'closed_reason' => $validated['closed_reason'] ?? null,
                'work_status' => $validated['work_status'],
                'status_note' => $validated['status_note'] ?? null,
                'auto_sync_work_status' => $request->boolean(
                    'auto_sync_work_status'
                ),
                'max_slots' => $validated['max_slots'],
                'tos_text' => $validated['tos_text'] ?? null,
                'brief_template' => $validated['brief_template'] ?? null,
                'chat_policy' => $validated['chat_policy'],
            ]
        );

        return $this->backToTab(
            'commission',
            'Pengaturan komisi dan status berhasil disimpan.',
            $request
        );
    }

    // =========================================
    // TAB 6: UPDATE VISIBILITY SETTINGS
    // =========================================

    public function updateVisibilitySettings(
        Request $request
    ): RedirectResponse {
        $profile = $this->getProfile($request);

        $fields = [
            'show_open_status',
            'show_work_status',
            'show_commission_list',
            'show_tab_belum_diacc',
            'show_tab_pending',
            'show_tab_sedang_dikerjakan',
            'show_tab_selesai',
            'show_completed_count',
            'show_pricing',
            'mask_client_names',
        ];

        $request->validate(
            collect($fields)
                ->mapWithKeys(fn ($field) => [
                    $field => ['nullable', 'boolean'],
                ])
                ->all()
        );

        $values = [];

        foreach ($fields as $field) {
            $values[$field] = $request->boolean($field);
        }

        VisibilitySetting::updateOrCreate(
            [
                'freelancer_id' => $profile->id,
            ],
            $values
        );

        return $this->backToTab(
            'visibility',
            'Pengaturan privasi dan tampilan berhasil disimpan.',
            $request
        );
    }

    // =========================================
    // HELPER: REDIRECT TO ACTIVE TAB
    // =========================================

    private function backToTab(
        string $tab,
        string $message,
        Request $request
    ): RedirectResponse {
        return redirect()
            ->route('freelancer.dashboard', ['tab' => $tab])
            ->with('status', $message);
    }
}
