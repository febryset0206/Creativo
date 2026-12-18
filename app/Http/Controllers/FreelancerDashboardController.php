<?php

namespace App\Http\Controllers;

use App\Models\CommissionSetting;
use App\Services\CommissionQueueManager;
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
use App\Jobs\OptimizePortfolioMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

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
                'main_categories.slug as main_category_slug',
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
    
    public function storePortfolio(Request $request): RedirectResponse|JsonResponse
    {
        $profile = $this->getProfile($request);

        $validated = $request->validate([
            'main_category_id' => ['required', 'integer', 'exists:main_categories,id'],
            'sub_category_id' => ['required', 'integer', 'exists:sub_categories,id'],
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_sensitive' => ['nullable', 'boolean'],
            'visibility' => ['required', Rule::in(['private', 'unlisted', 'public'])],
            'aspect_ratio' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'media' => ['required', 'file', 'max:153600'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $mainId = (int) $validated['main_category_id'];
        $subId = (int) $validated['sub_category_id'];
        $this->ensureActivePair($profile, $mainId, $subId);

        $main = MainCategory::findOrFail($mainId);
        $mainSlug = Str::slug($main->slug ?: $main->name);

        $rules = [
            'foto' => 'jpg,jpeg,png,webp,gif',
            'gambar' => 'jpg,jpeg,png,webp,gif',
            'video' => 'mp4,mov,webm,m4v',
            'animasi' => 'gif,webp,mp4,mov,webm,m4v',
            'audio' => 'mp3,wav,ogg,m4a,aac,flac',
            'musik' => 'mp3,wav,ogg,m4a,aac,flac',
        ];

        if (!isset($rules[$mainSlug])) {
            throw ValidationException::withMessages([
                'media' => 'Kategori Main ini belum memiliki aturan upload.',
            ]);
        }

        $file = $request->file('media');
        if (!$file || !$file->isValid()) {
            throw ValidationException::withMessages([
                'media' => 'File media tidak valid atau upload terputus.',
            ]);
        }

        $size = (int) $file->getSize();
        $maxUploadBytes = (int) (config('media.max_upload_size') ?: 150 * 1024 * 1024);
        if ($size <= 0 || $size > $maxUploadBytes) {
            throw ValidationException::withMessages([
                'media' => 'Ukuran file harus lebih dari 0 dan maksimal 150 MB.',
            ]);
        }

        $fileExtension = strtolower($file->getClientOriginalExtension());
        if (!in_array($fileExtension, explode(',', $rules[$mainSlug]), true)) {
            throw ValidationException::withMessages([
                'media' => 'Format file tidak cocok dengan kategori Main.',
            ]);
        }

        $mime = (string) ($file->getMimeType() ?: '');
        $detectedKind = str_starts_with($mime, 'video/')
            ? 'video'
            : (str_starts_with($mime, 'audio/')
                ? 'audio'
                : (str_starts_with($mime, 'image/') ? 'image' : null));

        $allowedKinds = match ($mainSlug) {
            'foto', 'gambar' => ['image'],
            'video' => ['video'],
            'animasi' => ['image', 'video'],
            'audio', 'musik' => ['audio'],
            default => [],
        };

        if (!$detectedKind || !in_array($detectedKind, $allowedKinds, true)) {
            throw ValidationException::withMessages([
                'media' => 'Jenis file tidak sesuai dengan kategori Main.',
            ]);
        }

        if (in_array($mainSlug, ['foto', 'gambar'], true) && $request->hasFile('thumbnail')) {
            throw ValidationException::withMessages([
                'thumbnail' => 'Foto dan gambar menggunakan file utama sebagai thumbnail.',
            ]);
        }
        if (!in_array($mainSlug, ['foto', 'gambar'], true) && !$request->hasFile('thumbnail')) {
            throw ValidationException::withMessages([
                'thumbnail' => 'Selesaikan crop thumbnail sebelum mengunggah karya ini.',
            ]);
        }

        $path = $file->store('freelancers/'.$profile->id.'/portfolio', 'public');
        if (!$path) {
            throw ValidationException::withMessages([
                'media' => 'Gagal menyimpan file portofolio.',
            ]);
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store(
                'freelancers/'.$profile->id.'/portfolio/thumbnails',
                'public'
            );
            if (!$thumbnailPath) {
                Storage::disk('public')->delete($path);
                throw ValidationException::withMessages([
                    'thumbnail' => 'Gagal menyimpan thumbnail.',
                ]);
            }
        } elseif ($detectedKind === 'image') {
            $thumbnailPath = $path;
        }

        $aspectRatio = $detectedKind === 'audio' || $mainSlug === 'musik'
            ? 1
            : (float) $validated['aspect_ratio'];

        $shouldCompress = $size > (int) config('media.compression_threshold', 50 * 1024 * 1024);

        $item = FreelancerPortfolioItem::create([
            'freelancer_id' => $profile->id,
            'main_category_id' => $mainId,
            'sub_category_id' => $subId,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'media_path' => $path,
            'thumbnail_path' => $thumbnailPath,
            'media_aspect_ratio' => $aspectRatio,
            'visibility' => $validated['visibility'],
            'media_type' => $detectedKind,
            'original_filename' => mb_substr(basename($file->getClientOriginalName()), 0, 255),
            'mime_type' => $mime,
            'file_size' => $size,
            'processing_status' => $shouldCompress ? 'pending' : 'ready',
            'processing_error' => null,
            'is_sensitive' => $request->boolean('is_sensitive'),
        ]);

        if ($shouldCompress) {
            OptimizePortfolioMedia::dispatch($item->id);
        }

        $item->load(['mainCategory', 'subCategory']);

        $payload = [
            'id' => $item->id,
            'title' => $item->title,
            'description' => $item->description,
            'main_category_id' => $item->main_category_id,
            'sub_category_id' => $item->sub_category_id,
            'media_type' => $item->media_type,
            'processing_status' => $item->processing_status,
            'main_category' => $item->mainCategory->name,
            'sub_category' => $item->subCategory->name,
            'file_size' => $item->file_size,
            'is_sensitive' => $item->is_sensitive,
            'visibility' => $item->visibility,
            'aspect_ratio' => $item->media_aspect_ratio,
            'main_slug' => $mainSlug,
            'status_url' => route('freelancer.dashboard.portfolio.status', $item->id),
            'media_url' => $shouldCompress ? null : $request->getSchemeAndHttpHost().'/storage/'.ltrim($item->media_path, '/'),
            'thumbnail_url' => $item->thumbnail_path ? $request->getSchemeAndHttpHost().'/storage/'.ltrim($item->thumbnail_path, '/') : null,
            'mime_type' => $item->mime_type,
            'delete_url' => route('freelancer.dashboard.portfolio.destroy', $item->id),
            'update_url' => route('freelancer.dashboard.portfolio.update', $item->id),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $shouldCompress
                    ? 'Upload selesai. File sedang dioptimalkan.'
                    : 'Portofolio berhasil diunggah.',
                'item' => $payload,
            ], $shouldCompress ? 202 : 201);
        }

        return $this->backToTab(
            'portfolio',
            $shouldCompress ? 'Upload berhasil. File sedang dioptimalkan.' : 'Portofolio berhasil diunggah.',
            $request
        );
    }


    public function editPortfolioModal(Request $request, int $item): View
    {
        $profile = $this->getProfile($request);
        $profile->loadMissing('user');

        $portfolioItem = $profile->portfolio()
            ->with(['mainCategory', 'subCategory'])
            ->findOrFail($item);

        $activePairs = DB::table('profile_categories')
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
                'main_categories.slug as main_category_slug',
                'sub_categories.id as sub_category_id',
                'sub_categories.name as sub_category_name',
            ])
            ->orderBy('main_categories.sort_order')
            ->orderBy('sub_categories.sort_order')
            ->get();

        $mediaKind = $portfolioItem->media_type;
        if ($mediaKind === 'mixed') {
            $mime = (string) $portfolioItem->mime_type;
            $mediaKind = str_starts_with($mime, 'video/')
                ? 'video'
                : (str_starts_with($mime, 'audio/')
                    ? 'audio'
                    : (str_starts_with($mime, 'image/') ? 'image' : 'mixed'));
        }

        return view('partials.portfolio-edit-modal-form', [
            'portfolioItem' => $portfolioItem,
            'activePairs' => $activePairs,
            'mediaKind' => $mediaKind,
            'avatarUrl' => $profile->user?->avatar_url,
            'avatarInitial' => mb_strtoupper(mb_substr($profile->user?->name ?? 'C', 0, 1)),
        ]);
    }

    public function updatePortfolio(Request $request, int $item): RedirectResponse|JsonResponse
    {
        $profile = $this->getProfile($request);
        $portfolio = $profile->portfolio()->findOrFail($item);

        $validated = $request->validate([
            'main_category_id' => ['required', 'integer', 'exists:main_categories,id'],
            'sub_category_id' => ['required', 'integer', 'exists:sub_categories,id'],
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:3000'],
            'visibility' => ['required', Rule::in(['private', 'unlisted', 'public'])],
            'is_sensitive' => ['nullable', 'boolean'],
            'aspect_ratio' => ['nullable', 'numeric', 'min:0.1', 'max:10'],
            'media' => ['prohibited'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $mainId = (int) $validated['main_category_id'];
        $subId = (int) $validated['sub_category_id'];
        $this->ensureActivePair($profile, $mainId, $subId);

        $main = MainCategory::findOrFail($mainId);
        $mainSlug = Str::slug($main->slug ?: $main->name);

        $allowedCurrentKinds = match ($mainSlug) {
            'foto', 'gambar' => ['image'],
            'video' => ['video'],
            'animasi' => ['image', 'video'],
            'audio', 'musik' => ['audio'],
            default => [],
        };

        $currentMediaKind = $portfolio->media_type;
        if ($currentMediaKind === 'mixed') {
            $mime = (string) $portfolio->mime_type;
            $currentMediaKind = str_starts_with($mime, 'video/')
                ? 'video'
                : (str_starts_with($mime, 'audio/')
                    ? 'audio'
                    : (str_starts_with($mime, 'image/') ? 'image' : 'mixed'));
        }

        if (!in_array($currentMediaKind, $allowedCurrentKinds, true)) {
            throw ValidationException::withMessages([
                'main_category_id' => 'Kategori tidak sesuai dengan media yang sudah ada. Media utama tidak dapat diganti saat edit. Turunkan karya lalu unggah ulang untuk mengganti media.',
            ]);
        }

        if ($request->hasFile('thumbnail') && in_array($mainSlug, ['foto', 'gambar'], true)) {
            throw ValidationException::withMessages([
                'thumbnail' => 'Foto dan gambar menggunakan media utama sebagai thumbnail.',
            ]);
        }

        $disk = Storage::disk('public');
        $oldMediaPath = $portfolio->media_path;
        $oldThumbnailPath = $portfolio->thumbnail_path;

        $updates = [
            'main_category_id' => $mainId,
            'sub_category_id' => $subId,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'visibility' => $validated['visibility'],
            'is_sensitive' => $request->boolean('is_sensitive'),
        ];

        if (array_key_exists('aspect_ratio', $validated) && $validated['aspect_ratio'] !== null) {
            $updates['media_aspect_ratio'] = in_array($mainSlug, ['audio', 'musik'], true)
                ? 1
                : (float) $validated['aspect_ratio'];
        }

        if (in_array($mainSlug, ['foto', 'gambar'], true)) {
            $updates['thumbnail_path'] = $portfolio->media_path;
        }

        $portfolio->update($updates);

        if (
            in_array($mainSlug, ['foto', 'gambar'], true)
            && $oldThumbnailPath
            && $oldThumbnailPath !== $oldMediaPath
            && $disk->exists($oldThumbnailPath)
        ) {
            $disk->delete($oldThumbnailPath);
        }

        if ($request->hasFile('thumbnail')) {
            $newThumbnailPath = $request->file('thumbnail')->store(
                'freelancers/'.$profile->id.'/portfolio/thumbnails',
                'public'
            );

            if (!$newThumbnailPath) {
                throw ValidationException::withMessages([
                    'thumbnail' => 'Gagal menyimpan thumbnail.',
                ]);
            }

            $portfolio->update(['thumbnail_path' => $newThumbnailPath]);

            if (
                $oldThumbnailPath
                && $oldThumbnailPath !== $oldMediaPath
                && $oldThumbnailPath !== $newThumbnailPath
                && $disk->exists($oldThumbnailPath)
            ) {
                $disk->delete($oldThumbnailPath);
            }
        }

        if ($request->expectsJson()) {
            $portfolio->refresh()->load(['mainCategory', 'subCategory']);

            $thumbnailUrl = $portfolio->thumbnail_path
                ? $request->getSchemeAndHttpHost().'/storage/'.ltrim($portfolio->thumbnail_path, '/')
                : null;

            return response()->json([
                'success' => true,
                'message' => 'Karya portofolio berhasil diperbarui.',
                'post' => [
                    'id' => $portfolio->id,
                    'title' => $portfolio->title,
                    'description' => $portfolio->description,
                    'visibility' => $portfolio->visibility,
                    'is_sensitive' => (bool) $portfolio->is_sensitive,
                    'main_category_name' => $portfolio->mainCategory?->name,
                    'sub_category_name' => $portfolio->subCategory?->name,
                    'thumbnail_url' => $thumbnailUrl,
                ],
            ]);
        }

        return $this->backToTab('portfolio', 'Karya portofolio berhasil diperbarui.', $request);
    }

    // =========================================
    // TAB 3: PORTFOLIO STATUS
    // =========================================

    public function portfolioStatus(
        Request $request,
        int $item
    ): JsonResponse {
        $profile = $this->getProfile($request);

        $portfolio = $profile->portfolio()
            ->with([
                'mainCategory',
                'subCategory',
            ])
            ->findOrFail($item);

        $disk = Storage::disk('public');

        $mediaPath = $portfolio->media_path;

        $mediaUrl = null;

        $validPath = is_string($mediaPath)
            && trim($mediaPath) !== '';

        $fileExists = $validPath
            && $disk->exists($mediaPath);

        $canPlay = in_array(
            $portfolio->processing_status,
            ['ready', 'failed'],
            true
        );

        if ($fileExists && $canPlay) {
            $mediaUrl = $request->getSchemeAndHttpHost().'/storage/'.ltrim($mediaPath, '/');
        }

        $mimeType = $portfolio->mime_type;

        if (!$mimeType) {
            $extension = strtolower(
                pathinfo($mediaPath ?? '', PATHINFO_EXTENSION)
            );

            $mimeType = match ($extension) {
                'mp3' => 'audio/mpeg',
                'wav' => 'audio/wav',
                'ogg' => 'audio/ogg',
                'm4a' => 'audio/mp4',
                'aac' => 'audio/aac',
                'flac' => 'audio/flac',
                'mp4', 'm4v' => 'video/mp4',
                'webm' => 'video/webm',
                'mov' => 'video/quicktime',
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'gif' => 'image/gif',
                default => 'application/octet-stream',
            };
        }

        return response()->json([
            'id' => $portfolio->id,
            'title' => $portfolio->title,

            'media_type' => $portfolio->media_type,
            'mime_type' => $mimeType,

            'processing_status' => $portfolio->processing_status,
            'processing_error' => $portfolio->processing_error,

            'media_url' => $mediaUrl,
            'thumbnail_url' => $portfolio->thumbnail_path ? $request->getSchemeAndHttpHost().'/storage/'.ltrim($portfolio->thumbnail_path, '/') : null,
            'visibility' => $portfolio->visibility ?? 'public',
            'aspect_ratio' => $portfolio->media_aspect_ratio ?? 1,

            'media_exists' => (bool) $fileExists,

            'main_category' => $portfolio->mainCategory->name,
            'sub_category' => $portfolio->subCategory->name,

            'is_sensitive' => $portfolio->is_sensitive,

            'delete_url' => route('freelancer.dashboard.portfolio.destroy', $portfolio->id),
            'update_url' => route('freelancer.dashboard.portfolio.update', $portfolio->id),
            'main_slug' => $portfolio->mainCategory?->slug,
        ]);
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

        $disk = Storage::disk('public');
        $mediaPath = $portfolio->media_path;
        $thumbnailPath = $portfolio->thumbnail_path;

        if (
            is_string($thumbnailPath) &&
            trim($thumbnailPath) !== '' &&
            $thumbnailPath !== $mediaPath &&
            $disk->exists($thumbnailPath)
        ) {
            $disk->delete($thumbnailPath);
        }

        if (
            is_string($mediaPath) &&
            trim($mediaPath) !== '' &&
            $disk->exists($mediaPath)
        ) {
            $disk->delete($mediaPath);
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
            'closed_reason' => ['nullable', 'string', 'max:500'],
            'work_status' => [
                'required',
                Rule::in(['free', 'sedang_mengerjakan', 'antrian_penuh', 'hiatus']),
            ],
            'status_note' => ['nullable', 'string', 'max:500'],
            'auto_sync_work_status' => ['nullable', 'boolean'],
            'max_slots' => ['required', 'integer', 'min:1', 'max:50'],
            'cancellation_policy' => [
                'required',
                Rule::in(['before_accepted', 'after_accepted', 'work_in_progress']),
            ],
            'portfolio_license_price_idr' => ['nullable', 'integer', 'min:0', 'max:1000000000000'],
            'tos_text' => ['nullable', 'string', 'max:10000'],
            'brief_template' => ['nullable', 'string', 'max:10000'],
            'chat_policy' => ['required', Rule::in(['all', 'commission_only'])],
        ]);

        DB::transaction(function () use ($request, $profile, $validated) {
            FreelancerProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            CommissionSetting::updateOrCreate(
                ['freelancer_id' => $profile->id],
                [
                    'is_open' => $request->boolean('is_open'),
                    'closed_reason' => $validated['closed_reason'] ?? null,
                    'work_status' => $validated['work_status'],
                    'status_note' => $validated['status_note'] ?? null,
                    'auto_sync_work_status' => $request->boolean('auto_sync_work_status'),
                    'max_slots' => $validated['max_slots'],
                    'cancellation_policy' => $validated['cancellation_policy'],
                    'portfolio_license_price_idr' => $validated['portfolio_license_price_idr'] ?? 0,
                    'tos_text' => $validated['tos_text'] ?? null,
                    'brief_template' => $validated['brief_template'] ?? null,
                    'chat_policy' => $validated['chat_policy'],
                ]
            );

            app(CommissionQueueManager::class)->promoteAvailableSlots((int) $profile->id);
        }, 3);

        return $this->backToTab(
            'commission',
            'Pengaturan komisi, batas slot, pembatalan, dan lisensi berhasil disimpan.',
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
