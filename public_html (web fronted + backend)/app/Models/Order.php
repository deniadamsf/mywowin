<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak sesuai konvensi
    protected $table = 'orders';

    // Tentukan kolom yang bisa diisi (fillable)
    protected $fillable = [
        'user_id',
        'invoice_number',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'alamat',
        'catatan',
        'paid_amount',
        'bukti_transfer',
        'paid_at',
        'delivery_date',
        'delivery_status',
        'retur_botol',
        'retur_jerigen',
        'produk_rusak_id',
        'qty_rusak',
        'foto_kerusakan',
        'tipe_retur',
        'total_potongan_retur',
        'points_used',
        'potongan_poin',
        'shipping_courier',
        'no_resi',
        'jnt_order_id',
        'jnt_des_code',
        'total_weight_kg',
        'shipping_cost',
        'shipping_discount',
        'voucher_code',
        'shipping_status',
        'payment_deadline',
        'rejection_reason',
    ];

    protected $casts = [
        'payment_deadline' => 'datetime',
        'paid_at' => 'datetime',
    ];

    /**
     * Otomatis membatalkan pesanan transfer yang BELUM dibayar (bukti transfer belum diunggah)
     * setelah melewati batas waktu (payment_deadline), lalu mengembalikan poin loyalitas secara atomik.
     * Pesanan yang sudah memiliki bukti transfer (waiting_confirmation / rejected) TIDAK dibatalkan otomatis
     * agar verifikasi pembayaran sepenuhnya berada di kendali Admin.
     */
    public static function cancelExpiredOrders(): int
    {
        $expiredIds = self::where('status', 'pending')
            ->where('payment_method', 'transfer')
            ->where('payment_status', 'pending')
            ->where(function ($q) {
                $q->whereNull('bukti_transfer')
                  ->orWhere('bukti_transfer', '');
            })
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->pluck('id');

        $count = 0;
        foreach ($expiredIds as $orderId) {
            $canceled = DB::transaction(function () use ($orderId) {
                $order = self::where('id', $orderId)->lockForUpdate()->first();
                if (
                    !$order ||
                    $order->status !== 'pending' ||
                    $order->payment_method !== 'transfer' ||
                    $order->payment_status !== 'pending' ||
                    !empty($order->bukti_transfer) ||
                    !$order->payment_deadline ||
                    !now()->isAfter($order->payment_deadline)
                ) {
                    return false;
                }

                if ($order->points_used > 0) {
                    $user = User::where('id', $order->user_id)->lockForUpdate()->first();
                    if ($user) {
                        $user->increment('total_points', $order->points_used);
                    }
                }

                $order->update([
                    'status' => 'canceled',
                    'payment_status' => 'expired',
                    'shipping_status' => 'Dibatalkan Otomatis',
                    'catatan' => trim(($order->catatan ? $order->catatan . "\n" : '') . '[Sistem: Pesanan dibatalkan otomatis karena bukti transfer belum diunggah dalam 24 jam.]'),
                ]);

                return true;
            });

            if ($canceled) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Menghapus file fisik bukti transfer dan mengosongkan kolom bukti_transfer
     * untuk pesanan yang sudah final dan usianya melewati batas bulan tertentu (default: 6 bulan).
     * Pesanan yang masih menunggu konfirmasi admin tidak disentuh.
     */
    public static function cleanupOldProofs(int $months = 6): int
    {
        $cutoff = Carbon::now()->subMonths($months);
        $orders = self::whereNotNull('bukti_transfer')
            ->where('bukti_transfer', '!=', '')
            ->where('created_at', '<', $cutoff)
            ->where(function ($q) {
                $q->whereIn('status', ['paid', 'shipped', 'completed', 'canceled'])
                  ->orWhereIn('payment_status', ['paid', 'expired', 'canceled']);
            })
            ->get();

        $count = 0;
        foreach ($orders as $order) {
            if ($order->bukti_transfer) {
                $cleanPath = str_replace(['storage/', 'public/'], '', $order->bukti_transfer);

                // Hapus dari disk public jika ada
                if (Storage::disk('public')->exists($cleanPath)) {
                    Storage::disk('public')->delete($cleanPath);
                }

                // Hapus langsung jika berada di path fisik public/storage
                $fullPath = public_path('storage/' . $cleanPath);
                if (file_exists($fullPath) && is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }

            $order->update(['bukti_transfer' => null]);
            $count++;
        }

        return $count;
    }

    // Relasi: Order dimiliki oleh User (member)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function membership()
{
    return $this->belongsTo(Membership::class);
}

// Relasi ke Produk yang Rusak/Cacat (Penting untuk ambil harga satuan)
    public function product_rusak()
    {
        // Primary key tabel product kamu adalah id_product
        return $this->belongsTo(Product::class, 'produk_rusak_id', 'id_product');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'order_id', 'id');
    }

    public function getIsReviewedAttribute()
    {
        return $this->reviews()->exists();
    }
}
