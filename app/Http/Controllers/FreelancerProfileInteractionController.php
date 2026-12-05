<?php

namespace App\Http\Controllers;

use App\Models\FreelancerProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FreelancerProfileInteractionController extends Controller
{
    /** Follow is private: only the signed-in account sees its own follow state. */
    public function toggleFollow(Request $request, string $handle): JsonResponse|RedirectResponse
    {
        $profile = $this->publishedProfile($handle);
        $userId = (int) $request->user()->id;

        if ($userId === (int) $profile->user_id) {
            return $this->respond($request, $profile, false, false,
                'Kamu tidak bisa mengikuti profil sendiri.', 'error', 422);
        }

        $query = DB::table('freelancer_follows')
            ->where('freelancer_id', $profile->id)
            ->where('user_id', $userId);

        if ($query->exists()) {
            $query->delete();
            $isFollowing = false;
            $message = 'Kamu berhenti mengikuti @'.$profile->user->handle.'.';
        } else {
            DB::table('freelancer_follows')->insertOrIgnore([
                'freelancer_id' => $profile->id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $isFollowing = true;
            $message = 'Kamu sekarang mengikuti @'.$profile->user->handle.'.';
        }

        return $this->respond($request, $profile, $isFollowing, null, $message);
    }

    /** Recommendation is public and each account can have one active recommendation per profile. */
    public function toggleRecommend(Request $request, string $handle): JsonResponse|RedirectResponse
    {
        $profile = $this->publishedProfile($handle);
        $userId = (int) $request->user()->id;

        if ($userId === (int) $profile->user_id) {
            return $this->respond($request, $profile, null, false,
                'Kamu tidak bisa merekomendasikan profil sendiri.', 'error', 422);
        }

        $query = DB::table('freelancer_recommendations')
            ->where('freelancer_id', $profile->id)
            ->where('user_id', $userId);

        if ($query->exists()) {
            $query->delete();
            $isRecommended = false;
            $message = 'Rekomendasi kamu telah dicabut.';
        } else {
            DB::table('freelancer_recommendations')->insertOrIgnore([
                'freelancer_id' => $profile->id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $isRecommended = true;
            $message = 'Rekomendasi publik berhasil ditambahkan.';
        }

        return $this->respond($request, $profile, null, $isRecommended, $message);
    }

    private function publishedProfile(string $handle): FreelancerProfile
    {
        return FreelancerProfile::query()
            ->with('user')
            ->where('is_published', true)
            ->whereHas('user', function ($query) use ($handle) {
                $query->where('account_type', 'freelancer')
                    ->where('handle', Str::lower(trim($handle)));
            })
            ->firstOrFail();
    }

    private function respond(
        Request $request,
        FreelancerProfile $profile,
        ?bool $isFollowing,
        ?bool $isRecommended,
        string $message,
        string $flashType = 'success',
        int $status = 200
    ): JsonResponse|RedirectResponse {
        $recommendCount = DB::table('freelancer_recommendations')
            ->where('freelancer_id', $profile->id)
            ->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $status === 200,
                'message' => $message,
                'type' => $flashType,
                'is_following' => $isFollowing,
                'is_recommended' => $isRecommended,
                'recommend_count' => $recommendCount,
            ], $status);
        }

        $parameters = ['handle' => $profile->user->handle];
        $tab = $request->input('tab');
        if (in_array($tab, ['portfolio', 'pricing', 'commission', 'about'], true)) {
            $parameters['tab'] = $tab;
        }

        return redirect()
            ->route('freelancer.public-profile', $parameters)
            ->with($flashType, $message);
    }
}
