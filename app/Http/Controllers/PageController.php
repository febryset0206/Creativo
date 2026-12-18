<?php

namespace App\Http\Controllers;

use App\Models\CommissionPayment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.dashboard');
    }

    public function explore(Request $request): View
    {
        return view('pages.placeholder', [
            'title' => 'Jelajah',
            'description' => 'Temukan kreator dan karya kreatif dari berbagai kategori.',
            'category' => $request->query('category'),
            'subcategory' => $request->query('sub'),
        ]);
    }

    // Pesanan Saya dapat diakses semua akun yang sudah login.
    public function orders(): View
    {
        return view('pages.orders');
    }

    public function incomingCommissions(): View
    {
        $this->requireFreelancer();

        return view('pages.placeholder', [
            'title' => 'Komisi Masuk',
            'description' => 'Kelola permintaan pesanan komisi yang masuk dari klien.',
        ]);
    }

    public function freelancerDashboard(): View
    {
        $this->requireFreelancer();

        return view('pages.placeholder', [
            'title' => 'Dashboard Freelancer',
            'description' => 'Kelola profil, layanan, portofolio, dan informasi freelancer.',
        ]);
    }

    public function earnings(): View
    {
        $this->requireFreelancer();
        $profile = auth()->user()->freelancerProfile()->firstOrFail();

        $base = CommissionPayment::query()
            ->with('commissionRequest')
            ->where('freelancer_id', $profile->id);

        $heldBalance = (int) (clone $base)->where('status', 'paid_held')->sum('freelancer_net_idr');
        $availableBalance = (int) (clone $base)->where('status', 'released')->sum('freelancer_net_idr');
        $platformFees = (int) (clone $base)->whereIn('status', ['paid_held', 'released'])->sum('platform_fee_idr');

        $transactions = (clone $base)
            ->whereIn('status', ['pending', 'paid_held', 'released', 'refunded', 'voided'])
            ->latest('updated_at')
            ->paginate(15);

        return view('pages.earnings', compact(
            'heldBalance',
            'availableBalance',
            'platformFees',
            'transactions'
        ));
    }

    public function chat(): View
    {
        return view('pages.chat');
    }

    public function notifications(): View
    {
        return view('pages.placeholder', [
            'title' => 'Notifikasi',
            'description' => 'Informasi aktivitas dan pemberitahuan akun akan muncul di sini.',
        ]);
    }

    public function account(): View
    {
        return view('pages.account');
    }

    private function requireFreelancer(): void
    {
        abort_unless(
            auth()->user()?->account_type === 'freelancer',
            403,
            'Halaman ini hanya tersedia untuk akun Freelancer.'
        );
    }
}
