<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Membership;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Fungsi untuk meng-generate No. Pesanan
    public function generateOrderNumber()
    {
        $tanggal = Carbon::now()->format('Ymd');
        $orderCountToday = Order::whereDate('created_at', Carbon::today())->count();
        $hurufAkhir = $this->numberToLetters($orderCountToday); // Panggil dengan $this->
        $orderNumber = 'O-' . $tanggal . '-' . $hurufAkhir;

        return $orderNumber;
    }

    private function numberToLetters($number)
    {
        $letters = '';
        while ($number >= 0) {
            $letters = chr($number % 26 + 65) . $letters;
            $number = floor($number / 26) - 1;
            if ($number < 0) break;
        }
        return str_pad($letters, 4, 'A', STR_PAD_LEFT);
    }




    public function index(Request $request)
    {
        $user = Auth::user(); // User yang sedang login
        $membership = Membership::where('user_id', $user->id)->first();
        if (!$membership) {
            // Jangan auto-approve atau membuat record Membership palsu di DB (bypass ACC Admin).
            // Gunakan objek placeholder sementara khusus tampilan form checkout.
            $membership = new Membership([
                'user_id' => $user->id,
                'nama_toko' => $user->nama_lengkap ?? $user->username ?? 'Pelanggan Wowin',
                'alamat' => '-',
                'no_hp' => $user->no_hp ?? $user->no_telp ?? '-',
                'nama_sales' => '-',
                'level_membership' => 'reguler',
                'status_acc' => 'pending',
            ]);
        }
    
        $subtotal = 0;
        $cartItems = collect(); // Kosong dulu
    
        // 1. Cek apakah ada produk quick buy
        if (session()->has('quick_order')) {
            $productId = session('quick_order');
            $product = Product::find($productId);
    
            if ($product) {
                // Buat item seperti dari keranjang
                $cartItems->push((object)[
                    'product' => $product,
                    'quantity' => 1,
                    'bundling_id' => null,
                    'bundling' => null,
                    'unit' => 'karton',
                    'price' => $product->harga,
                ]);
                $subtotal = $product->harga;
            }
    
            // Hapus dari session supaya nggak muncul terus-terusan
            session()->forget('quick_order');
        } else {
            // 2. Normal: Ambil data dari keranjang user & sinkronkan ke harga live master produk
            $cartItems = Cart::with(['product', 'bundling.products']) // pastikan relasi products ada di bundling
                ->where('user_id', $user->id)
                ->get()
                ->filter(fn($item) => $item->product !== null || $item->bundling !== null);

            foreach ($cartItems as $item) {
                $livePrice = $item->current_unit_price;
                if (abs((float) $item->price - $livePrice) > 0.001) {
                    $item->update(['price' => $livePrice]);
                    $item->price = $livePrice;
                }
            }

            $subtotal = $cartItems->sum(function ($item) {
                return $item->current_unit_price * $item->quantity;
            });


}



        $discountData = $this->getDiscountData($membership, $cartItems, $subtotal);
        $total = $discountData['finalTotal'];

        // Hitung estimasi berat pesanan (Kg) sesuai acuan timbangan fisik & J&T
        $totalWeightKg = \App\Services\JntService::calculateCartWeight($cartItems);
        $shippingCalculation = \App\Services\JntService::calculateShippingCost($totalWeightKg, $membership->alamat ?? '-', $subtotal, $user->kantor_cabang);
        $shippingCost = (float) ($shippingCalculation['shipping_cost'] ?? 0);
        $shippingDiscount = (float) ($shippingCalculation['shipping_discount'] ?? 0);
        $netShippingCost = (float) ($shippingCalculation['net_shipping_cost'] ?? $shippingCost);
        $total = $discountData['finalTotal'] + $netShippingCost;

        $orderNumber = $this->generateOrderNumber();
        $activePaymentMethods = \App\Models\PaymentMethod::where('is_active', true)->orderBy('sort_order')->get();
    
        return view('public.orders.index', compact(
            'user',
            'membership',
            'cartItems',
            'subtotal',
            'total',
            'orderNumber',
            'discountData',
            'totalWeightKg',
            'shippingCost',
            'shippingDiscount',
            'netShippingCost',
            'shippingCalculation',
            'activePaymentMethods',
        ));
    }
    

    
    public function create()
    {
        $orders = Order::all();
        return view('public.orders.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $activePaymentCodes = \App\Models\PaymentMethod::getActiveCodes();
        if (empty($activePaymentCodes)) {
            $activePaymentCodes = ['wa', 'transfer'];
        }

        $request->validate([
            'metode_pembayaran' => ['required', 'string', \Illuminate\Validation\Rule::in($activePaymentCodes)],
            'catatan' => 'nullable|string',
            'alamat' => 'nullable|string',
        ], [
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih sedang dinonaktifkan oleh Admin.',
        ]);
    
        $user = Auth::user();
        $membership = $user->membership;
        if (!$membership) {
            // Jangan auto-approve membership di DB untuk pelanggan reguler
            $membership = new Membership([
                'user_id' => $user->id,
                'nama_toko' => $user->nama_lengkap ?? $user->username ?? 'Pelanggan Wowin',
                'alamat' => '-',
                'no_hp' => $user->no_hp ?? $user->no_telp ?? '-',
                'nama_sales' => '-',
                'level_membership' => 'reguler',
                'status_acc' => 'pending',
            ]);
        }
        
        // Tentukan alamat pengiriman (prioritaskan alamat yang diisi/diubah di checkout jika ada)
        $alamatPengiriman = ($request->filled('alamat') && trim($request->alamat) !== '-')
            ? trim($request->alamat)
            : ($membership->alamat ?? '-');

        if ($request->filled('alamat') && trim($request->alamat) !== '-' && $membership && $membership->exists) {
            $membership->update(['alamat' => $alamatPengiriman]);
        }

        // Cek jika ada produk quick buy di session
        $cartItems = collect();
        $subtotal = 0;
    
        if (session()->has('quick_order')) {
            $productId = session('quick_order');
            $product = Product::find($productId);
            
            if ($product) {
                // Jika produk ada, tambahkan ke cartItems
                $cartItems->push((object)[
                    'product' => $product,
                    'quantity' => 1,
                    'bundling_id' => null,
                    'bundling' => null,
                    'unit' => 'karton',
                    'price' => $product->harga,
                ]);
                $subtotal = $product->harga;
            }
    
            // Hapus session quick buy setelah digunakan
            session()->forget('quick_order');
        } else {
          $cartItems = Cart::with(['product', 'bundling.products'])
            ->where('user_id', $user->id)
            ->get();
        
            if ($cartItems->isEmpty()) {
                return redirect()->back()->with('error', 'Keranjang Anda kosong.');
            }

            foreach ($cartItems as $item) {
                if ($item->bundling && $item->bundling->is_archived) {
                    return redirect()->back()->with('error', "Promo bundling '{$item->bundling->nama_bundling}' sudah diarsipkan dan tidak tersedia. Silakan hapus dari keranjang terlebih dahulu.");
                }
                if ($item->product || $item->bundling) {
                    $livePrice = $item->current_unit_price;
                    if (abs((float) $item->price - $livePrice) > 0.001) {
                        $item->update(['price' => $livePrice]);
                        $item->price = $livePrice;
                    }
                }
            }

            $subtotal = $cartItems->sum(function ($item) {
                return $item->current_unit_price * $item->quantity;
            });

        }
    
        // Buat nomor pesanan dan hitung diskon
        $discountData = $this->getDiscountData($membership, $cartItems, $subtotal);
        $totalAfterDiscount = $discountData['finalTotal'];

        // Hitung estimasi berat pesanan (Kg) sesuai acuan timbangan fisik & J&T
        $totalWeightKg = \App\Services\JntService::calculateCartWeight($cartItems);
        $shippingCalculation = \App\Services\JntService::calculateShippingCost($totalWeightKg, $alamatPengiriman, $subtotal, $user->kantor_cabang);
        $shippingCost = (float) ($shippingCalculation['shipping_cost'] ?? 0);
        $shippingDiscount = (float) ($shippingCalculation['shipping_discount'] ?? 0);
        $netShippingCost = (float) ($shippingCalculation['net_shipping_cost'] ?? $shippingCost);
        $voucherCode = $shippingCalculation['voucher_code'] ?? null;

        // Hitung potongan poin loyalitas (1 Poin = Rp 1) & simpan Order secara atomik
        $paymentMethod = $request->input('metode_pembayaran');
        $order = DB::transaction(function () use (
            $request,
            $user,
            $cartItems,
            $totalAfterDiscount,
            $totalWeightKg,
            $shippingCost,
            $shippingDiscount,
            $netShippingCost,
            $voucherCode,
            $alamatPengiriman,
            $paymentMethod
        ) {
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->first();
            $pointsUsed = 0;
            $potonganPoin = 0;
            $totalBeforePoints = $totalAfterDiscount + $netShippingCost;
            if ($request->has('use_points') && ($lockedUser->total_points ?? 0) > 0) {
                $pointsUsed = min((int) $lockedUser->total_points, (int) floor($totalBeforePoints));
                $potonganPoin = (float) $pointsUsed;
                $lockedUser->decrement('total_points', $pointsUsed);
            }
            $total = max(0, $totalBeforePoints - $potonganPoin);

            $invoiceNumber = 'INV-' . strtoupper(uniqid());

            $order = Order::create([
                'user_id' => $lockedUser->id,
                'invoice_number' => $invoiceNumber,
                'total' => $total,
                'points_used' => $pointsUsed,
                'potongan_poin' => $potonganPoin,
                'shipping_courier' => 'J&T Express (EZ)',
                'total_weight_kg' => $totalWeightKg,
                'shipping_cost' => $shippingCost,
                'shipping_discount' => $shippingDiscount,
                'voucher_code' => $voucherCode,
                'shipping_status' => 'Menunggu Diproses',
                'status' => 'pending',
                'bukti_transfer' => null,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'payment_deadline' => ($paymentMethod === 'transfer') ? \Carbon\Carbon::now()->addHours(24) : null,
                'alamat' => $alamatPengiriman,
                'catatan' => $request->input('catatan'),
                'paid_amount' => $total,
                'paid_at' => null,
            ]);

            foreach ($cartItems as $cart) {
                if ($cart->bundling) {
                    $bundling = $cart->bundling;

                    OrderItem::create([
                        'order_id'     => $order->id,
                        'product_id'   => null,
                        'bundling_id'  => $bundling->id_bundling,
                        'product_name' => 'Bundling: ' . $bundling->nama_bundling,
                        'quantity'     => $cart->quantity,
                        'price'        => $bundling->price ?? 0,
                    ]);
                } elseif ($cart->product) {
                    $product = $cart->product;
                    $livePrice = strtolower((string) ($cart->unit ?? 'karton')) === 'karton'
                        ? $product->harga
                        : $product->harga_pcs;

                    OrderItem::create([
                        'order_id'     => $order->id,
                        'product_id'   => $product->id_product,
                        'bundling_id'  => null,
                        'product_name' => $product->nama_produk . ' (' . Str::ucfirst($cart->unit ?? 'karton') . ')',
                        'quantity'     => $cart->quantity,
                        'price'        => $livePrice,
                    ]);
                }
            }

            // Kosongkan keranjang setelah pesanan
            $lockedUser->cart()->delete();

            return $order;
        });
    
        // Redirect dengan sukses dan ID pesanan
        return redirect()->route('public.trackings.index', ['id' => $order->id])
            ->with('orders', 'Pesanan berhasil dibuat.')
            ->with('new_order_id', $order->id);
    }
    
    public function quickBuy($productId)
    {
        // Menyimpan ID produk ke session
        session(['quick_order' => $productId]);
    
        // Redirect ke halaman selesaikan pesanan
        return redirect()->route('public.orders.index');
    }
    
    /**
     * Menghitung diskon berdasarkan skema membership.
     * (FUNGSI BARU)
     */
   private function getDiscountData($membership, $cartItems, $subtotal)
{
     $discountSchema = [
        'bronze'   => [10 => 0.015,  20 => 0.02,  30 => 0.025, 50 => 0.045],
        'silver' => [10 => 0.0185, 20 => 0.026, 30 => 0.031, 50 => 0.051],
        'gold' => [10 => 0.0195, 20 => 0.032, 30 => 0.037, 50 => 0.057],
        'platinum' => [10 => 0.0205, 20 => 0.033, 30 => 0.043, 50 => 0.063],
        'diamond' => [10 => 0.0255, 20 => 0.043, 30 => 0.058, 50 => 0.083],
    ];
    
    // --- PERBAIKAN LOGIKA DISKON (ANTI-BOBOL & ANTI-ERROR) ---
    // 1. Default: Semua orang adalah pelanggan biasa (Diskon 0%)
    $userLevel = 'reguler'; 

    // 2. Jika punya membership DAN sudah di-ACC, berikan hak diskonnya
    if ($membership && $membership->status_acc === 'approved') {
        $userLevel = strtolower($membership->level_membership);
    }
    // ------------------------------------------------------------------
    // ------------------------------------------------------------------

    // --- LOGIKA PERBAIKAN DI SINI ---
    
    // 1. Hitung Quantity HANYA untuk produk yang satuannya KARTON
    // (Bundling dilewati, Produk satuan Pcs juga dilewati)
    $kartonOnlyCount = $cartItems->filter(function($item) {
        $bundlingId = $item->bundling_id ?? null;
        $unit = strtolower((string)($item->unit ?? 'karton'));
        return empty($bundlingId) && $unit === 'karton';
    })->sum('quantity');

    // 2. Hitung Subtotal HANYA untuk produk yang satuannya KARTON
    // (Karena kamu bilang Pcs nggak dapet diskon, maka subtotal Pcs jangan ikut dikalikan diskon)
    $kartonOnlySubtotal = $cartItems->filter(function($item) {
        $bundlingId = $item->bundling_id ?? null;
        $unit = strtolower((string)($item->unit ?? 'karton'));
        return empty($bundlingId) && $unit === 'karton';
    })->sum(function($item) {
        return ($item->price ?? 0) * ($item->quantity ?? 1);
    });

    // 3. Tentukan persen diskon berdasarkan jumlah KARTON
    $percent = 0.0;
    if (isset($discountSchema[$userLevel])) {
        $levelDiscounts = $discountSchema[$userLevel];
        
        if ($kartonOnlyCount >= 50) {
            $percent = $levelDiscounts[50];
        } elseif ($kartonOnlyCount >= 30) {
            $percent = $levelDiscounts[30];
        } elseif ($kartonOnlyCount >= 20) {
            $percent = $levelDiscounts[20];
        } elseif ($kartonOnlyCount >= 10) {
            $percent = $levelDiscounts[10];
        }
    }
    
    // 4. Hitung nominal diskon (Hanya memotong harga barang-barang karton)
    $discountAmount = $kartonOnlySubtotal * $percent;
    
    // 5. Total Akhir = Subtotal (Semua) - Diskon (Khusus Karton)
    $finalTotal = $subtotal - $discountAmount;
    
    return [
        'discountPercent' => $percent * 100,
        'discountAmount'  => $discountAmount,
        'finalTotal'      => $finalTotal,
    ];
}

    public function show($id)
    {
        // Implementasi untuk menampilkan detail pesanan
    }

    public function edit($id)
    {
        // Implementasi untuk form edit pesanan
    }

    public function update(Request $request, $id)
    {
        // Implementasi untuk menyimpan update pesanan
    }

    public function destroy($id)
    {
        // Implementasi untuk menghapus pesanan
    }
}
