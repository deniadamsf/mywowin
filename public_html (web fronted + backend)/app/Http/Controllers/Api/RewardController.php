<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reward;
use App\Models\ClaimedReward;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{
    // Mengirim daftar reward ke Flutter
    public function index(Request $request)
    {
        $query = Reward::query();
        
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_reward', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }
        
        // Mengurutkan dari yang terbaru
        $rewards = $query->latest()->get(); 
        
        return response()->json([
            'status' => 'success',
            'data' => $rewards
        ], 200);
    }

    // Memproses klaim reward dari Flutter secara atomik (anti double-claim / poin minus)
    public function claim(Request $request)
    {
        $request->validate(['reward_id' => 'required|exists:rewards,id']);

        $userId = Auth::id();
        $reward = Reward::findOrFail($request->reward_id);

        $claimed = DB::transaction(function () use ($userId, $reward) {
            $lockedUser = User::where('id', $userId)->lockForUpdate()->first();
            if (!$lockedUser || ($lockedUser->total_points ?? 0) < $reward->points_required) {
                return false;
            }

            ClaimedReward::create([
                'user_id' => $lockedUser->id,
                'reward_id' => $reward->id,
                'claimed_at' => now(),
            ]);

            $lockedUser->decrement('total_points', $reward->points_required);

            return true;
        });

        if (!$claimed) {
            return response()->json([
                'status' => 'error',
                'message' => 'Poin Anda tidak cukup untuk mengklaim reward ini.'
            ], 400);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Hore! Reward berhasil diklaim!'
        ], 200);
    }

    // Mengambil riwayat klaim reward user
    public function history()
    {
        $user = Auth::user();
        $history = ClaimedReward::where('user_id', $user->id)
            ->with('reward')
            ->latest('claimed_at')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $history
        ], 200);
    }
}