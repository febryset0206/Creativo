<?php

namespace App\Http\Controllers;

use App\Models\CommissionPayment;
use App\Models\FreelancerProfile;
use App\Models\PayoutAccount;
use App\Models\Withdrawal;
use App\Notifications\CreativoNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// Wallet dummy: saldo berasal dari pendapatan "released", penarikan hanya mencatat pengurangan saldo.
class WalletController extends Controller
{
    private const MIN_WITHDRAWAL_IDR = 10000;
    private const MAX_PAYOUT_ACCOUNTS = 5;

    public function index(Request $request): View
    {
        $profile = $this->profile($request);

        $payments = CommissionPayment::query()->where('freelancer_id', $profile->id);

        return view('pages.earnings', [
            'availableBalance' => $profile->walletBalance(),
            'heldBalance' => (int) (clone $payments)->where('status', 'paid_held')->sum('freelancer_net_idr'),
            'platformFees' => (int) (clone $payments)->whereIn('status', ['paid_held', 'released'])->sum('platform_fee_idr'),
            'withdrawnTotal' => (int) $profile->withdrawals()->reorder()->sum('amount_idr'),
            'withdrawals' => $profile->withdrawals()->limit(10)->get(),
            'accounts' => $profile->payoutAccounts,
            'providers' => config('creativo.payout_providers', []),
            'minWithdrawal' => self::MIN_WITHDRAWAL_IDR,
            'maxAccounts' => self::MAX_PAYOUT_ACCOUNTS,
            'transactions' => (clone $payments)
                ->with('commissionRequest')
                ->whereIn('status', ['pending', 'paid_held', 'released', 'refunded', 'voided'])
                ->latest('updated_at')
                ->paginate(15),
        ]);
    }

    public function withdraw(Request $request): RedirectResponse
    {
        $profile = $this->profile($request);
        $providers = config('creativo.payout_providers', []);

        // "50.000" atau "Rp 50.000" tetap dibaca 50000.
        $request->merge(['amount' => preg_replace('/\D/', '', (string) $request->input('amount'))]);

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:' . self::MIN_WITHDRAWAL_IDR],
            'payout_account_id' => ['required', 'regex:/^(new|\d+)$/'],
            'provider_code' => ['required_if:payout_account_id,new', 'nullable', Rule::in(array_keys($providers))],
            'holder_name' => ['required_if:payout_account_id,new', 'nullable', 'string', 'min:2', 'max:120'],
            'account_number' => ['required_if:payout_account_id,new', 'nullable', 'string', 'max:50', 'regex:/^[0-9\s-]+$/'],
        ], [
            'amount.required' => 'Masukkan jumlah penarikan.',
            'amount.integer' => 'Jumlah penarikan harus berupa angka.',
            'amount.min' => 'Penarikan minimal Rp' . number_format(self::MIN_WITHDRAWAL_IDR, 0, ',', '.') . '.',
            'payout_account_id.*' => 'Pilih jalur penarikan.',
            'provider_code.*' => 'Pilih bank atau e-wallet yang valid.',
            'holder_name.*' => 'Nama pemilik harus diisi (2-120 karakter).',
            'account_number.required_if' => 'Nomor rekening / HP wajib diisi.',
            'account_number.*' => 'Nomor rekening / HP hanya boleh berisi angka (maksimal 50 karakter).',
        ]);

        $amount = (int) $data['amount'];

        DB::transaction(function () use ($request, $profile, $providers, $data, $amount) {
            // Kunci profil agar dua penarikan bersamaan tidak memakai saldo yang sama.
            FreelancerProfile::query()->whereKey($profile->id)->lockForUpdate()->firstOrFail();

            if ($amount > $profile->walletBalance()) {
                throw ValidationException::withMessages(['amount' => 'Saldo wallet tidak cukup.']);
            }

            $account = $data['payout_account_id'] === 'new'
                ? $this->resolveNewAccount($profile, $data, $providers)
                : $profile->payoutAccounts()->findOrFail($data['payout_account_id']);

            Withdrawal::create([
                'freelancer_id' => $profile->id,
                'payout_account_id' => $account->id,
                'reference' => 'WD-' . Str::upper(Str::random(16)),
                'amount_idr' => $amount,
                'provider_label' => $account->provider_label,
                'holder_name' => $account->holder_name,
                'account_last4' => $account->account_last4,
            ]);

            CreativoNotification::send(
                $request->user(),
                'Penarikan berhasil (simulasi)',
                'Rp' . number_format($amount, 0, ',', '.') . ' ke ' . $account->provider_label . ' ••••' . $account->account_last4 . '. Tidak ada uang sungguhan yang ditransfer.',
                route('freelancer.earnings', [], false)
            );
        }, 3);

        return back()->with('success', 'Penarikan Rp' . number_format($amount, 0, ',', '.') . ' berhasil disimulasikan. Tidak ada uang sungguhan yang ditransfer.');
    }

    public function destroyAccount(Request $request, int $account): RedirectResponse
    {
        $profile = $this->profile($request);

        DB::transaction(function () use ($profile, $account) {
            FreelancerProfile::query()->whereKey($profile->id)->lockForUpdate()->firstOrFail();

            $row = $profile->payoutAccounts()->findOrFail($account);

            // Freelancer wajib selalu punya minimal satu jalur penarikan.
            if ($profile->payoutAccounts()->count() <= 1) {
                throw ValidationException::withMessages([
                    'payout_account_id' => 'Minimal harus ada satu jalur penarikan.',
                ]);
            }

            $row->delete();
        }, 3);

        return back()->with('success', 'Jalur penarikan dihapus.');
    }

    // Jalur yang sama persis (bank + nomor) dipakai ulang, bukan disimpan dua kali.
    private function resolveNewAccount(FreelancerProfile $profile, array $data, array $providers): PayoutAccount
    {
        $number = preg_replace('/\D/', '', $data['account_number']);

        if (strlen($number) < 6 || strlen($number) > 34) {
            throw ValidationException::withMessages([
                'account_number' => 'Nomor rekening harus memiliki 6 sampai 34 digit.',
            ]);
        }

        $accounts = $profile->payoutAccounts;

        $existing = $accounts->first(fn (PayoutAccount $a) => $a->provider_code === $data['provider_code']
            && $a->account_last4 === substr($number, -4)
            && $a->account_number_encrypted === $number);

        if ($existing) {
            return $existing;
        }

        if ($accounts->count() >= self::MAX_PAYOUT_ACCOUNTS) {
            throw ValidationException::withMessages([
                'payout_account_id' => 'Maksimal ' . self::MAX_PAYOUT_ACCOUNTS . ' jalur penarikan. Hapus salah satu dulu.',
            ]);
        }

        $provider = $providers[$data['provider_code']];

        return $profile->payoutAccounts()->create([
            'provider_code' => $data['provider_code'],
            'provider_label' => $provider['label'],
            'account_type' => $provider['account_type'],
            'holder_name' => trim($data['holder_name']),
            'account_number_encrypted' => $number,
            'account_last4' => substr($number, -4),
        ]);
    }

    private function profile(Request $request): FreelancerProfile
    {
        abort_unless(
            $request->user()->account_type === 'freelancer',
            403,
            'Halaman ini hanya tersedia untuk akun Freelancer.'
        );

        return $request->user()->freelancerProfile()->firstOrFail();
    }
}
