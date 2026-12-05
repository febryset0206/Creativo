<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FreelancerProfilePreviewController extends Controller
{
    /**
     * Rute lama /freelancer/preview-profil hanya menjadi alias.
     * Halaman profil pemilik sekarang memakai URL kanonis /freelancer/{handle}.
     */
    public function show(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && $user->account_type === 'freelancer' && filled($user->handle),
            403,
            'Halaman ini hanya tersedia untuk Freelancer.'
        );

        return redirect()->route('freelancer.public-profile', [
            'handle' => $user->handle,
        ]);
    }
}
