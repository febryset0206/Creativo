<?php

namespace App\Http\Controllers;

use App\Models\FreelancerPortfolioItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PortfolioPostActionController extends Controller
{
    public function report(Request $request, FreelancerPortfolioItem $item): JsonResponse
    {
        $this->assertPublicPost($item);
        abort_if((int) $item->freelancerProfile->user_id === (int) $request->user()->id, 403);

        $validated = $request->validate([
            'reason' => ['required', Rule::in(['spam', 'inappropriate', 'harassment', 'copyright', 'other'])],
            'details' => ['nullable', 'string', 'max:1500'],
        ]);

        $now = now();
        DB::table('portfolio_post_feedback')->updateOrInsert(
            ['user_id' => $request->user()->id, 'portfolio_item_id' => $item->id, 'type' => 'report'],
            ['reason' => $validated['reason'], 'details' => $validated['details'] ?? null, 'created_at' => $now, 'updated_at' => $now]
        );

        return response()->json(['success' => true, 'message' => 'Laporan berhasil dikirim dan akan ditinjau oleh tim Creativo.']);
    }

    public function notInterested(Request $request, FreelancerPortfolioItem $item): JsonResponse
    {
        $this->assertPublicPost($item);

        $now = now();
        DB::table('portfolio_post_feedback')->updateOrInsert(
            ['user_id' => $request->user()->id, 'portfolio_item_id' => $item->id, 'type' => 'not_interested'],
            ['reason' => null, 'details' => null, 'created_at' => $now, 'updated_at' => $now]
        );

        return response()->json(['success' => true, 'message' => 'Postingan disembunyikan dari rekomendasi kamu.']);
    }

    public function takeDown(Request $request, FreelancerPortfolioItem $item): JsonResponse
    {
        $item->loadMissing('freelancerProfile');

        abort_unless(
            $item->freelancerProfile
            && (int) $item->freelancerProfile->user_id === (int) $request->user()->id,
            403
        );

        $item->update(['visibility' => 'private']);

        return response()->json(['success' => true, 'message' => 'Karya berhasil diturunkan dari publik. File dan data karya tetap tersimpan.']);
    }

    private function assertPublicPost(FreelancerPortfolioItem $item): void
    {
        $item->loadMissing('freelancerProfile.user');

        abort_unless(
            in_array($item->visibility, ['public', null], true)
            && $item->processing_status === 'ready'
            && !$item->is_sensitive
            && $item->freelancerProfile
            && $item->freelancerProfile->is_published
            && $item->freelancerProfile->user
            && $item->freelancerProfile->user->account_type === 'freelancer',
            404
        );
    }
}
