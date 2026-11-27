<?php

namespace App\Http\Controllers;

use App\Models\CommissionSetting;
use App\Models\FreelancerProfile;
use App\Models\FreelancerUpgradeDraft;
use App\Models\MainCategory;
use App\Models\PayoutAccount;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\User;
use App\Models\VisibilitySetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class FreelancerUpgradeController extends Controller
{
    private const PAYOUT_SESSION_KEY =
        'creativo.freelancer_upgrade.payout_number';

    // =========================================
    // DEFAULT DRAFT
    // =========================================

    private function defaultDraft(User $user): array
    {
        return [
            'step' => 1,
            'categories' => [],
            'name' => $user->name,
            'handle' => $user->handle ?? '',
            'bio' => '',
            'avatarUrl' => $user->avatar_url ?? '',
            'doTagIds' => [],
            'wontDoTagIds' => [],
            'payoutProviderCode' => 'bca',
            'payoutHolderName' => $user->name,
        ];
    }

    // =========================================
    // SHOW WIZARD
    // =========================================

    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Freelancer tidak boleh melakukan upgrade ulang.
        if ($user->account_type === 'freelancer') {
            return redirect()->route('freelancer.dashboard');
        }

        $record = FreelancerUpgradeDraft::find($user->id);

        $draft = $record?->draft_json
            ?? $this->defaultDraft($user);

        $step = min(5, max(1, (int) ($draft['step'] ?? 1)));

        $payoutAccountNumber = '';
        $payoutLast4 = '';

        // Nomor rekening hanya disimpan sementara
        // dalam session, bukan dalam database draft.
        $encryptedNumber = $request->session()->get(
            self::PAYOUT_SESSION_KEY
        );

        if ($encryptedNumber) {
            try {
                $payoutAccountNumber = Crypt::decryptString(
                    $encryptedNumber
                );

                $cleanNumber = preg_replace(
                    '/[^0-9]/',
                    '',
                    $payoutAccountNumber
                );

                $payoutLast4 = substr($cleanNumber, -4);
            } catch (\Throwable $e) {
                $request->session()->forget(
                    self::PAYOUT_SESSION_KEY
                );
            }
        }

        // Draft langkah 5 tanpa nomor rekening di sesi
        // harus kembali ke langkah 4.
        if ($step === 5 && !$payoutAccountNumber) {
            $step = 4;
        }

        $mainCategories = MainCategory::with('subCategories')
            ->orderBy('sort_order')
            ->get();

        $subCategories = SubCategory::orderBy('sort_order')
            ->get();

        $tags = Tag::orderBy('type')
            ->orderBy('name')
            ->get();

        $payoutProviders = config('creativo.payout_providers', []);

        $avatarPath = $draft['avatarUrl'] ?? '';

        $avatarImageUrl = null;

        if ($avatarPath !== '') {
            $avatarImageUrl = Str::startsWith(
                $avatarPath,
                ['http://', 'https://']
            )
                ? $avatarPath
                : Storage::disk('public')->url($avatarPath);
        }

        return view('pages.freelancer-upgrade', [
            'step' => $step,
            'draft' => $draft,
            'mainCategories' => $mainCategories,
            'subCategories' => $subCategories,
            'tags' => $tags,
            'payoutProviders' => $payoutProviders,
            'feeRate' => (float) config(
                'creativo.platform_fee_rate',
                0.10
            ),
            'payoutAccountNumber' => $payoutAccountNumber,
            'payoutLast4' => $payoutLast4,
            'avatarImageUrl' => $avatarImageUrl,
        ]);
    }

    // =========================================
    // SAVE WIZARD STEP / DRAFT
    // =========================================

    public function saveStep(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->account_type === 'freelancer') {
            return redirect()->route('freelancer.dashboard');
        }

        $request->validate([
            'current_step' => [
                'required',
                'integer',
                'between:1,5',
            ],
            'direction' => [
                'required',
                Rule::in(['next', 'back', 'exit']),
            ],
        ]);

        $currentStep = (int) $request->input('current_step');
        $direction = $request->input('direction');

        $record = FreelancerUpgradeDraft::find($user->id);

        $draft = array_merge(
            $this->defaultDraft($user),
            $record?->draft_json ?? []
        );

        // =====================================
        // STEP 2: CATEGORIES
        // =====================================

        if ($currentStep === 2) {
            $pairs = [];

            foreach ($request->input('categories', []) as $pair) {
                if (!is_array($pair)) {
                    continue;
                }

                $mainId = (int) ($pair['mainCategoryId'] ?? 0);
                $subId = (int) ($pair['subCategoryId'] ?? 0);

                if ($mainId < 1 || $subId < 1) {
                    continue;
                }

                $key = $mainId . ':' . $subId;

                $pairs[$key] = [
                    'mainCategoryId' => $mainId,
                    'subCategoryId' => $subId,
                ];
            }

            $pairs = array_values($pairs);

            if ($direction === 'next') {
                $this->validateCategoryPairs($pairs);
            }

            $draft['categories'] = $pairs;
        }

        // =====================================
        // STEP 3: PROFILE + TAGS
        // =====================================

        if ($currentStep === 3) {
            $name = trim((string) $request->input('name', $draft['name']));
            $handle = Str::lower(trim(
                (string) $request->input('handle', $draft['handle'])
            ));

            $bio = trim((string) $request->input('bio', $draft['bio']));

            if ($direction === 'next') {
                $request->validate([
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
                        'regex:/^[a-z0-9_]+$/',
                        Rule::unique('users', 'handle')
                            ->ignore($user->id),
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
                        'max:2048',
                    ],

                    'doTagIds' => [
                        'nullable',
                        'array',
                    ],

                    'doTagIds.*' => [
                        'integer',
                        'exists:tags,id',
                    ],

                    'wontDoTagIds' => [
                        'nullable',
                        'array',
                    ],

                    'wontDoTagIds.*' => [
                        'integer',
                        'exists:tags,id',
                    ],
                ]);
            } elseif ($request->hasFile('avatar')) {
                $request->validate([
                    'avatar' => [
                        'image',
                        'mimes:jpg,jpeg,png,webp',
                        'max:2048',
                    ],
                ]);
            }

            $doIds = array_values(array_unique(array_map(
                'intval',
                $request->input('doTagIds', [])
            )));

            $wontDoIds = array_values(array_unique(array_map(
                'intval',
                $request->input('wontDoTagIds', [])
            )));

            if ($direction === 'next') {
                $this->validateTagSelections($doIds, $wontDoIds);
            }

            $draft['name'] = $name;
            $draft['handle'] = $handle;
            $draft['bio'] = $bio;
            $draft['doTagIds'] = $doIds;
            $draft['wontDoTagIds'] = $wontDoIds;

            // Upload avatar ke storage publik.
            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store(
                    'draft-avatars/' . $user->id,
                    'public'
                );

                if (!$path) {
                    throw ValidationException::withMessages([
                        'avatar' => 'Gagal menyimpan avatar.',
                    ]);
                }

                $draft['avatarUrl'] = $path;
            }
        }

        // =====================================
        // STEP 4: PAYOUT ACCOUNT
        // =====================================

        if ($currentStep === 4) {
            $providerCode = (string) $request->input(
                'payoutProviderCode',
                $draft['payoutProviderCode']
            );

            $holderName = trim((string) $request->input(
                'payoutHolderName',
                $draft['payoutHolderName']
            ));

            $providers = config('creativo.payout_providers', []);

            if ($direction === 'next') {
                $request->validate([
                    'payoutProviderCode' => [
                        'required',
                        Rule::in(array_keys($providers)),
                    ],

                    'payoutHolderName' => [
                        'required',
                        'string',
                        'min:2',
                        'max:120',
                    ],

                    'payoutAccountNumber' => [
                        'required',
                        'string',
                        'max:50',
                        'regex:/^[0-9\s-]+$/',
                    ],
                ]);
            }

            $draft['payoutProviderCode'] = $providerCode;
            $draft['payoutHolderName'] = $holderName;

            $rawNumber = (string) $request->input(
                'payoutAccountNumber',
                ''
            );

            $cleanNumber = preg_replace('/[^0-9]/', '', $rawNumber);

            if ($direction === 'next') {
                if (strlen($cleanNumber) < 6 || strlen($cleanNumber) > 34) {
                    throw ValidationException::withMessages([
                        'payoutAccountNumber' =>
                            'Nomor rekening harus memiliki 6 sampai 34 digit.',
                    ]);
                }

                // Disimpan terenkripsi di sesi saja.
                $request->session()->put(
                    self::PAYOUT_SESSION_KEY,
                    Crypt::encryptString($cleanNumber)
                );
            }

            if (
                $direction === 'back' &&
                strlen($cleanNumber) >= 6 &&
                strlen($cleanNumber) <= 34
            ) {
                $request->session()->put(
                    self::PAYOUT_SESSION_KEY,
                    Crypt::encryptString($cleanNumber)
                );
            }
        }

        // =====================================
        // DETERMINE NEXT STEP
        // =====================================

        if ($direction === 'exit') {
            $nextStep = $currentStep === 5 ? 4 : $currentStep;
        } elseif ($direction === 'back') {
            $nextStep = max(1, $currentStep - 1);
        } else {
            $nextStep = min(5, $currentStep + 1);
        }

        $draft['step'] = $nextStep;

        FreelancerUpgradeDraft::updateOrCreate(
            ['user_id' => $user->id],
            ['draft_json' => $draft]
        );

        if ($direction === 'exit') {
            // Nomor rekening tidak ikut tersimpan saat keluar.
            $request->session()->forget(self::PAYOUT_SESSION_KEY);

            return redirect()
                ->route('account')
                ->with('status', 'Draf Freelancer berhasil disimpan.');
        }

        return redirect()->route('freelancer.upgrade');
    }

    // =========================================
    // VALIDATE CATEGORY PAIRS
    // =========================================

    private function validateCategoryPairs(array $pairs): void
    {
        if (count($pairs) < 1) {
            throw ValidationException::withMessages([
                'categories' =>
                    'Pilih minimal satu pasangan kategori Main–Sub.',
            ]);
        }

        foreach ($pairs as $pair) {
            $main = MainCategory::find($pair['mainCategoryId']);

            $sub = SubCategory::find($pair['subCategoryId']);

            if (
                !$main ||
                !$sub ||
                (int) $sub->main_category_id !== (int) $main->id
            ) {
                throw ValidationException::withMessages([
                    'categories' =>
                        'Pasangan Main–Sub tidak valid.',
                ]);
            }
        }
    }

    // =========================================
    // VALIDATE DO / WON'T DO TAGS
    // =========================================

    private function validateTagSelections(
        array $doIds,
        array $wontDoIds
    ): void {
        $doTags = Tag::whereIn('id', $doIds)
            ->where('type', 'do')
            ->get();

        $wontTags = Tag::whereIn('id', $wontDoIds)
            ->where('type', 'wont_do')
            ->get();

        if ($doTags->count() !== count($doIds)) {
            throw ValidationException::withMessages([
                'doTagIds' => 'Pilihan tag Do tidak valid.',
            ]);
        }

        if ($wontTags->count() !== count($wontDoIds)) {
            throw ValidationException::withMessages([
                'wontDoTagIds' => "Pilihan tag Won't Do tidak valid.",
            ]);
        }

        $doNames = $doTags->map(
            fn ($tag) => mb_strtolower(trim($tag->name))
        )->all();

        $wontNames = $wontTags->map(
            fn ($tag) => mb_strtolower(trim($tag->name))
        )->all();

        $collision = array_intersect($doNames, $wontNames);

        if (!empty($collision)) {
            throw ValidationException::withMessages([
                'wontDoTagIds' =>
                    "Tag Do dan Won't Do tidak boleh bertabrakan.",
            ]);
        }
    }

    // =========================================
    // CREATE CUSTOM TAG
    // =========================================

    public function storeCustomTag(Request $request): JsonResponse
    {
        if ($request->user()->account_type !== 'normal') {
            return response()->json([
                'message' => 'Aksi ini tidak tersedia untuk akun ini.',
            ], 403);
        }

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

        $normalizedName = mb_strtolower($name);

        $existing = Tag::all()->first(
            fn ($tag) => mb_strtolower(trim($tag->name)) === $normalizedName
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
    // CONFIRM PERMANENT UPGRADE
    // =========================================

    public function confirm(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->account_type === 'freelancer') {
            return redirect()->route('freelancer.dashboard');
        }

        $request->validate([
            'confirmedPermanent' => [
                'required',
                'accepted',
            ],
        ]);

        $record = FreelancerUpgradeDraft::find($user->id);

        if (!$record || (int) $record->draft_json['step'] < 5) {
            return redirect()
                ->route('freelancer.upgrade')
                ->withErrors([
                    'upgrade' => 'Lengkapi seluruh langkah pendaftaran terlebih dahulu.',
                ]);
        }

        $draft = $record->draft_json;

        $encryptedNumber = $request->session()->get(
            self::PAYOUT_SESSION_KEY
        );

        if (!$encryptedNumber) {
            return redirect()
                ->route('freelancer.upgrade')
                ->withErrors([
                    'payoutAccountNumber' =>
                        'Silakan masukkan kembali nomor rekening pencairan.',
                ]);
        }

        try {
            $accountNumber = Crypt::decryptString($encryptedNumber);
        } catch (\Throwable $e) {
            $request->session()->forget(self::PAYOUT_SESSION_KEY);

            return redirect()->route('freelancer.upgrade');
        }

        $cleanNumber = preg_replace('/[^0-9]/', '', $accountNumber);

        if (strlen($cleanNumber) < 6 || strlen($cleanNumber) > 34) {
            throw ValidationException::withMessages([
                'payoutAccountNumber' => 'Nomor rekening tidak valid.',
            ]);
        }

        $validated = Validator::make($draft, [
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
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('users', 'handle')
                    ->ignore($user->id),
            ],

            'bio' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'categories' => [
                'required',
                'array',
                'min:1',
            ],
        ])->validate();

        $categories = $validated['categories'];

        $this->validateCategoryPairs($categories);

        $doIds = array_values(array_unique(array_map(
            'intval',
            $draft['doTagIds'] ?? []
        )));

        $wontDoIds = array_values(array_unique(array_map(
            'intval',
            $draft['wontDoTagIds'] ?? []
        )));

        $this->validateTagSelections($doIds, $wontDoIds);

        $providerCode = $draft['payoutProviderCode'] ?? 'bca';

        $providers = config('creativo.payout_providers', []);

        if (!isset($providers[$providerCode])) {
            throw ValidationException::withMessages([
                'payoutProviderCode' => 'Bank atau e-wallet tidak valid.',
            ]);
        }

        $provider = $providers[$providerCode];

        $profile = DB::transaction(function () use (
            $user,
            $draft,
            $categories,
            $doIds,
            $wontDoIds,
            $providerCode,
            $provider,
            $cleanNumber
        ) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencegah dua proses upgrade bersamaan.
            if ($lockedUser->account_type !== 'normal') {
                throw ValidationException::withMessages([
                    'upgrade' => 'Akun ini sudah menjadi Freelancer.',
                ]);
            }

            $lockedUser->name = trim($draft['name']);
            $lockedUser->handle = Str::lower(trim($draft['handle']));

            $lockedUser->forceFill([
                'account_type' => 'freelancer',
                'active_mode' => 'freelancer',
                'onboarded' => false,
                'avatar_url' => $draft['avatarUrl'] ?? $lockedUser->avatar_url,
            ]);

            $lockedUser->save();

            $freelancer = FreelancerProfile::create([
                'user_id' => $lockedUser->id,
                'bio' => $draft['bio'] ?? null,
                'role_color' => '#5DADE2',
                'is_verified' => false,
                'is_published' => false,
            ]);

            // Simpan pasangan Main–Sub.
            $pivotRows = [];

            foreach ($categories as $pair) {
                $pivotRows[] = [
                    'freelancer_id' => $freelancer->id,
                    'main_category_id' => $pair['mainCategoryId'],
                    'sub_category_id' => $pair['subCategoryId'],
                ];
            }

            DB::table('profile_categories')->insert($pivotRows);

            // Simpan tag Do dan Won't Do.
            $freelancer->tags()->sync(
                array_values(array_unique(array_merge(
                    $doIds,
                    $wontDoIds
                )))
            );

            // Pengaturan awal komisi.
            CommissionSetting::create([
                'freelancer_id' => $freelancer->id,
                'is_open' => true,
                'closed_reason' => null,
                'work_status' => 'free',
                'status_note' => null,
                'auto_sync_work_status' => true,
                'tos_text' => null,
                'brief_template' => null,
                'max_slots' => 5,
                'chat_policy' => 'all',
            ]);

            // Pengaturan privasi awal.
            VisibilitySetting::create([
                'freelancer_id' => $freelancer->id,
                'show_open_status' => true,
                'show_work_status' => true,
                'show_commission_list' => false,
                'show_tab_belum_diacc' => false,
                'show_tab_pending' => true,
                'show_tab_sedang_dikerjakan' => true,
                'show_tab_selesai' => true,
                'show_completed_count' => true,
                'show_pricing' => true,
                'mask_client_names' => true,
            ]);

            // Nomor rekening diproses oleh encrypted cast.
            PayoutAccount::create([
                'freelancer_id' => $freelancer->id,
                'provider_code' => $providerCode,
                'provider_label' => $provider['label'],
                'account_type' => $provider['account_type'],
                'holder_name' => trim($draft['payoutHolderName']),
                'account_number_encrypted' => $cleanNumber,
                'account_last4' => substr($cleanNumber, -4),
            ]);

            // Hapus draf setelah upgrade permanen berhasil.
            FreelancerUpgradeDraft::where(
                'user_id',
                $lockedUser->id
            )->delete();

            return $freelancer;
        });

        $request->session()->forget(self::PAYOUT_SESSION_KEY);

        return redirect()
            ->route('freelancer.upgrade.success')
            ->with('freelancer_upgrade_profile_id', $profile->id);
    }

    // =========================================
    // SUCCESS PAGE
    // =========================================

    public function success(Request $request): View|RedirectResponse
    {
        $profileId = $request->session()->get(
            'freelancer_upgrade_profile_id'
        );

        if (!$profileId) {
            return redirect()->route('freelancer.dashboard');
        }

        $profile = FreelancerProfile::with('user')
            ->find($profileId);

        if (!$profile || $profile->user_id !== $request->user()->id) {
            return redirect()->route('freelancer.dashboard');
        }

        return view('pages.freelancer-upgrade-success', [
            'profile' => $profile,
        ]);
    }
}
