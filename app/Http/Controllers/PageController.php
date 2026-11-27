<?php

namespace App\Http\Controllers;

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
            'title' => 'Dashboard Profil',
            'description' => 'Kelola profil, layanan, portofolio, dan informasi freelancer.',
        ]);
    }

    public function earnings(): View
    {
        $this->requireFreelancer();

        return view('pages.placeholder', [
            'title' => 'Pendapatan',
            'description' => 'Pantau saldo, transaksi, dan riwayat pendapatan.',
        ]);
    }

    public function chat(): View
    {
        return view('pages.placeholder', [
            'title' => 'Chat',
            'description' => 'Percakapan antara klien dan kreator akan ditampilkan di sini.',
        ]);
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