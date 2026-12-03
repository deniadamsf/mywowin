<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    use HasFactory;

    protected $table = 'memberships';

    protected $primaryKey = 'id_membership';

    protected $fillable = [
        'user_id',
        'nama_toko',
        'alamat',
        'no_hp',
        'nama_sales',
        'level_membership',
        'last_upgrade',
        'status_acc',
    ];

    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }
    // Di dalam model User
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    /**
     * Hitung ulang akumulasi belanja bulan berjalan (pesanan completed) dan naikkan level membership secara otomatis.
     */
    public static function updateTotalBelanja(int $userId, float $amount = 0): void
    {
        $membership = self::where('user_id', $userId)->first();
        if (!$membership || $membership->status_acc !== 'approved') {
            return;
        }

        $totalBulanIni = (float) Order::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $tierOrder = ['bronze' => 0, 'silver' => 1, 'gold' => 2, 'platinum' => 3, 'diamond' => 4];
        $newLevel = 'bronze';
        if ($totalBulanIni >= 150000000) {
            $newLevel = 'diamond';
        } elseif ($totalBulanIni >= 50000000) {
            $newLevel = 'platinum';
        } elseif ($totalBulanIni >= 10000000) {
            $newLevel = 'gold';
        } elseif ($totalBulanIni >= 5000000) {
            $newLevel = 'silver';
        }

        $currentLevel = strtolower((string) ($membership->level_membership ?? 'bronze'));
        if (($tierOrder[$newLevel] ?? 0) > ($tierOrder[$currentLevel] ?? 0)) {
            $membership->update([
                'level_membership' => $newLevel,
                'last_upgrade' => now(),
            ]);
        }
    }
}
