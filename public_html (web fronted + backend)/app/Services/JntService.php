<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class JntService
{
    /**
     * Hitung tanda tangan keamanan (data_sign) sesuai spesifikasi J&T Express:
     * base64(md5(data_param + key))
     */
    public static function generateSignature(string $dataParam, string $key): string
    {
        return base64_encode(md5($dataParam . $key));
    }

    /**
     * Daftar kode destinasi J&T Express untuk wilayah Jawa Timur & Madura
     */
    private const JATIM_MADURA_CODES = [
        'TGK', 'TLA', 'KDR', 'BLT', 'NGK', 'MDN', 'MTX', 'PNO', 'BJE',
        'TBN', 'LMG', 'MJK', 'JBG', 'SUB', 'SDA', 'GSK', 'MLG', 'PSR',
        'PRO', 'LMJ', 'JBR', 'BWS', 'SBD', 'BWX', 'SPG', 'PKS',
    ];

    /**
     * Daftar kode destinasi J&T Express untuk wilayah Pulau Jawa Non-Jatim (Jateng, DIY, Jabar, DKI, Banten)
     */
    private const JAWA_NON_JATIM_CODES = [
        'JKT', 'BGR', 'DPK', 'TGR', 'BKS', 'SEG', 'CIL', 'RKS',
        'BDO', 'CIM', 'SUM', 'GRT', 'CJR', 'SMI', 'KRW', 'PWK',
        'SBG', 'CRN', 'IDM', 'SRG', 'KDS', 'JPR', 'PTI', 'PKL',
        'TGL', 'BRB', 'CLP', 'SOC', 'SUJ', 'KAA', 'SRN', 'BYL',
        'KLT', 'JOG', 'SLM', 'BTL',
    ];

    /**
     * Cek apakah alamat tujuan berada di Jawa Timur & Madura (Paket VIP Jawara Rp 4.500/kg)
     */
    public static function isJatimDanMadura(?string $alamat, ?string $userBranch = null): bool
    {
        return self::determineShippingZone($alamat, $userBranch) === 'jatim_madura';
    }

    /**
     * Cek apakah alamat tujuan berada di Pulau Jawa
     */
    public static function isPulauJawa(?string $alamat, ?string $userBranch = null): bool
    {
        return self::determineShippingZone($alamat, $userBranch) !== 'luar_jawa';
    }

    /**
     * Tentukan kode zona pengiriman: 'jatim_madura', 'jawa_non_jatim', atau 'luar_jawa'
     * Terintegrasi penuh dengan resolveDestinationAndArea() dan kantor_cabang mitra.
     */
    public static function determineShippingZone(?string $alamat, ?string $userBranch = null): string
    {
        $cleanAlamat = trim((string) ($alamat ?? ''));
        $cleanBranch = trim((string) ($userBranch ?? ''));

        if (($cleanAlamat === '' || $cleanAlamat === '-') && $cleanBranch === '') {
            return 'jatim_madura';
        }

        // Gunakan mesin resolusi destinasi J&T yang mengenali kota, kabupaten, kecamatan, perumahan, dan cabang mitra
        $resolved = self::resolveDestinationAndArea($cleanAlamat, $cleanBranch ?: null);
        $desCode = $resolved['destination_code'] ?? 'TGK';

        if (in_array($desCode, self::JATIM_MADURA_CODES, true)) {
            return 'jatim_madura';
        }

        if (in_array($desCode, self::JAWA_NON_JATIM_CODES, true)) {
            return 'jawa_non_jatim';
        }

        return 'luar_jawa';
    }

    /**
     * Hitung berat kotor satu item produk (dalam Gram)
     * Menggunakan acuan resmi HARGA WEB.xlsx atau kalkulasi otomatis berdasarkan isi_ml
     */
    public static function getProductGrossWeightGram($product): float
    {
        if (!$product) {
            return 500.0;
        }

        $beratG = (float) ($product->berat ?? 0);
        if ($beratG > 0) {
            return $beratG;
        }

        // Fallback formula jika data berat di database belum terisi:
        $isi = (float) ($product->isi_ml ?? 0);
        $satuan = strtolower($product->satuan_isi ?? 'ml');

        if ($satuan === 'gr' || $satuan === 'g') {
            if ($isi >= 5000) {
                return (float) round($isi * 1.05);
            } elseif ($isi > 0) {
                return (float) max(150.0, round($isi * 1.15));
            }
        } else {
            if ($isi >= 5000) {
                return (float) round($isi * 1.15);
            } elseif ($isi > 0) {
                return (float) max(200.0, round($isi * 1.2));
            }
        }

        return 500.0;
    }

    /**
     * Hitung berat kotor satu paket bundling (dalam Gram)
     */
    public static function getBundlingGrossWeightGram($bundling): float
    {
        if (!$bundling) {
            return 1000.0;
        }

        $beratG = (float) ($bundling->berat ?? 0);
        if ($beratG > 0) {
            return $beratG;
        }

        // Jika bundling memiliki relasi produk penyusun, akumulasikan
        if ($bundling->relationLoaded('products') && $bundling->products && $bundling->products->isNotEmpty()) {
            $sum = 0.0;
            foreach ($bundling->products as $p) {
                $sum += self::getProductGrossWeightGram($p);
            }
            if ($sum > 0) {
                return $sum;
            }
        }

        return 1000.0; // Fallback rata-rata bundling 1 Kg
    }

    /**
     * Hitung total estimasi berat pesanan (Order) dalam kilogram (Kg)
     */
    public static function calculateTotalWeight(Order $order): float
    {
        $totalGram = 0.0;

        foreach ($order->orderItems as $item) {
            $qty = (int) ($item->quantity ?: 1);

            if ($item->product) {
                $isKarton = str_contains(strtolower($item->product_name ?? ''), 'karton')
                    || (isset($item->unit) && strtolower($item->unit) === 'karton');
                $beratSatuanG = self::getProductGrossWeightGram($item->product);

                if ($isKarton) {
                    $isiKarton = (int) ($item->product->isi_karton ?: 12);
                    $totalGram += ($beratSatuanG * $isiKarton) * $qty;
                } else {
                    $totalGram += $beratSatuanG * $qty;
                }
            } elseif ($item->bundling) {
                $beratBundlingG = self::getBundlingGrossWeightGram($item->bundling);
                $totalGram += $beratBundlingG * $qty;
            } else {
                $totalGram += 500.0 * $qty;
            }
        }

        $totalKg = $totalGram / 1000.0;
        // Minimal hitungan pengiriman J&T Express adalah 1.0 Kg
        return max(1.0, round($totalKg, 2));
    }

    /**
     * Hitung total estimasi berat keranjang belanja (Cart) dalam kilogram (Kg)
     */
    public static function calculateCartWeight($cartItems): float
    {
        $totalGram = 0.0;

        foreach ($cartItems as $cart) {
            $qty = (int) ($cart->quantity ?: 1);

            if ($cart->product) {
                $isKarton = strtolower($cart->unit ?? '') === 'karton'
                    || str_contains(strtolower($cart->product->nama_produk ?? ''), 'karton');
                $beratSatuanG = self::getProductGrossWeightGram($cart->product);

                if ($isKarton) {
                    $isiKarton = (int) ($cart->product->isi_karton ?: 12);
                    $totalGram += ($beratSatuanG * $isiKarton) * $qty;
                } else {
                    $totalGram += $beratSatuanG * $qty;
                }
            } elseif ($cart->bundling) {
                $beratBundlingG = self::getBundlingGrossWeightGram($cart->bundling);
                $totalGram += $beratBundlingG * $qty;
            } else {
                $totalGram += 500.0 * $qty;
            }
        }

        $totalKg = $totalGram / 1000.0;
        return max(1.0, round($totalKg, 2));
    }

    /**
     * Hitung ongkir berdasarkan alamat dan berat (Paket VIP J&T Jawara):
     * - Jatim + Madura: Rp 4.500 / Kg
     * - Pulau Jawa lainnya: Rp 9.500 / Kg
     * - Luar Jawa: Rp 25.000 / Kg
     * Serta evaluasi voucher diskon ongkir (Rp 4.500 untuk min belanja Rp 10.000).
     */
    public static function calculateShippingCost(float $weightKg, ?string $alamat, float $subtotal = 0.0, ?string $userBranch = null): array
    {
        $weightRounded = (int) ceil($weightKg);
        $zone = self::determineShippingZone($alamat, $userBranch);

        $voucher = class_exists(\App\Models\ShippingVoucher::class) ? \App\Models\ShippingVoucher::getActiveVoucher() : null;
        $rateJatimMadura = $voucher ? (float)$voucher->base_rate_per_kg : (float)config('jnt.vip_jawara_jatim_madura', 4500);
        $rateJawaNonJatim = ($voucher && isset($voucher->rate_jawa_non_jatim)) ? (float)$voucher->rate_jawa_non_jatim : (float)config('jnt.vip_jawara_jawa_non_jatim', 9500);
        $rateLuarJawa = (float)config('jnt.regular_rate_luar_jawa', 25000);

        if ($zone === 'jatim_madura') {
            $applicableRate = $rateJatimMadura;
            $grossCost = $weightRounded * $applicableRate;
            $deskripsi = "Tarif VIP J&T Jawara Rp " . number_format($applicableRate, 0, ',', '.') . "/Kg (Jatim & Madura)";
        } elseif ($zone === 'jawa_non_jatim') {
            $applicableRate = $rateJawaNonJatim;
            $grossCost = $weightRounded * $applicableRate;
            $deskripsi = "Tarif VIP J&T Jawara Rp " . number_format($applicableRate, 0, ',', '.') . "/Kg (Pulau Jawa)";
        } else {
            $applicableRate = $rateLuarJawa;
            $grossCost = $weightRounded * $applicableRate;
            $deskripsi = "Tarif Reguler J&T Luar Pulau Jawa";
        }

        // Evaluasi Diskon Voucher Ongkir
        $discountOngkir = 0.0;
        $voucherApplied = false;
        $voucherCode = null;
        $voucherName = $voucher ? $voucher->name : 'Voucher Gratis Ongkir';
        $shortfall = 0.0;

        if ($voucher) {
            if ($subtotal >= $voucher->min_purchase) {
                // Potongan ongkir maksimal sebesar nominal voucher (misal Rp 4.500 untuk gratis 1 Kg pertama)
                $discountOngkir = min((float)$grossCost, (float)$voucher->discount_amount);
                $voucherApplied = $discountOngkir > 0;
                $voucherCode = $voucher->code;
            } else {
                $shortfall = max(0.0, $voucher->min_purchase - $subtotal);
            }
        }

        $netCost = max(0.0, $grossCost - $discountOngkir);

        return [
            'zone' => $zone,
            'is_jawa' => $zone !== 'luar_jawa',
            'is_jatim_madura' => $zone === 'jatim_madura',
            'weight_kg' => $weightKg,
            'weight_rounded' => $weightRounded,
            'rate_per_kg' => $applicableRate,
            'shipping_cost' => $grossCost,
            'shipping_discount' => $discountOngkir,
            'net_shipping_cost' => $netCost,
            'voucher_applied' => $voucherApplied,
            'voucher_code' => $voucherCode,
            'voucher_name' => $voucherName,
            'voucher_shortfall' => $shortfall,
            'voucher_min_purchase' => $voucher ? $voucher->min_purchase : 10000.0,
            'voucher_discount_amount' => $voucher ? $voucher->discount_amount : 4500.0,
            'description' => $deskripsi,
        ];
    }

    /**
     * Terbitkan Resi Otomatis (Create Order) ke API J&T Express
     */
    public static function createOrder(Order $order): array
    {
        try {
            $key = config('jnt.key') ?: env('JNT_ORDER_KEY', '');
            $username = config('jnt.username') ?: env('JNT_USERNAME', '');
            $apiKey = config('jnt.api_key') ?: env('JNT_API_KEY', '');
            $endpoint = config('jnt.order_endpoint') ?: env('JNT_ORDER_ENDPOINT', 'https://ecommerce.jntexpress.id/jts-idn-ecommerce-api/api/order/create');

            if (empty($key) || empty($username) || empty($apiKey) || empty($endpoint)) {
                return [
                    'success' => false,
                    'message' => 'Konfigurasi kredensial J&T Express belum lengkap.'
                ];
            }

            // Cegah duplikasi resi jika pesanan sudah memiliki resi aktif
            if (!empty($order->no_resi) && $order->shipping_status !== 'Resi Dibatalkan') {
                return [
                    'success' => false,
                    'message' => 'Pesanan ini sudah memiliki nomor resi J&T (' . $order->no_resi . '). Batalkan resi terlebih dahulu jika ingin membuat resi baru.'
                ];
            }

            // Hitung berat
            $weightKg = self::calculateTotalWeight($order);
            $weightCeil = (int) max(1, ceil($weightKg));

            // Bersihkan data penerima
            $user = $order->user;
            $receiverName = $user->nama_lengkap ?? 'Mitra Pelanggan Wowin';
            $rawPhone = $user->membership->no_hp ?? $user->no_telp ?? null;
            if (empty($rawPhone) && preg_match('/(\b08\d{8,12}\b|\b628\d{8,12}\b)/', ($order->alamat . ' ' . ($order->catatan ?? '')), $phoneMatches)) {
                $rawPhone = $phoneMatches[1];
            }
            $receiverPhone = preg_replace('/[^0-9]/', '', (string)$rawPhone);
            if (str_starts_with($receiverPhone, '0')) {
                $receiverPhone = '62' . substr($receiverPhone, 1);
            }
            if (empty($receiverPhone)) {
                $receiverPhone = '6281216301220';
            }

            $receiverAddress = !empty($order->alamat) ? $order->alamat : 'Alamat mitra belum dilengkapi';

            // Resolusi kode tujuan (destination_code) & area (receiver_area) resmi J&T
            // Mendukung deteksi berbasis teks alamat dan fallback kantor cabang mitra
            $userBranch = $user->kantor_cabang ?? null;
            $routing = self::resolveDestinationAndArea($receiverAddress, $userBranch);
            $destinationCode = $routing['destination_code'];
            $receiverArea = $routing['receiver_area'];

            // Ekstraksi kodepos 5 digit secara dinamis dari teks alamat penerima
            $receiverZip = '66371';
            if (preg_match('/\b(\d{5})\b/', $receiverAddress, $matches)) {
                $receiverZip = $matches[1];
            }

            // Susun nama barang
            $itemNames = $order->orderItems ? $order->orderItems->pluck('product_name')->filter()->take(3)->implode(', ') : '';
            if (empty($itemNames)) {
                $itemNames = 'Produk Wowin Food';
            }

            // Order ID unik (disertai timestamp unik agar re-generate pasca batal resi tidak ditolak J&T)
            $orderId = 'WOWIN-' . $order->id . '-' . strtoupper(substr(md5($order->invoice_number . '-' . now()->timestamp), 0, 6));

            $shipperName = config('jnt.shipper.name') ?: env('JNT_SHIPPER_NAME', 'PT WOWIN PURNOMO PUTERA');
            $shipperContact = config('jnt.shipper.contact') ?: env('JNT_SHIPPER_CONTACT', 'William Purnomo');
            $shipperPhone = config('jnt.shipper.phone') ?: env('JNT_SHIPPER_PHONE', '081216301220');
            $shipperAddr = config('jnt.shipper.address') ?: env('JNT_SHIPPER_ADDRESS', 'Jl. Raya No. KM 07, Duwet, Ngetal, Kec. Pogalan, Kab. Trenggalek, Jawa Timur 66371');
            $originCode = config('jnt.shipper.origin_code') ?: env('JNT_SHIPPER_ORIGIN_CODE', 'TGK');

            $orderData = [
                'detail' => [
                    [
                        'username' => $username,
                        'api_key' => $apiKey,
                        'orderid' => $orderId,
                        'shipper_name' => $shipperName,
                        'shipper_contact' => $shipperContact,
                        'shipper_phone' => $shipperPhone,
                        'shipper_addr' => $shipperAddr,
                        'origin_code' => $originCode,
                        'receiver_name' => $receiverName,
                        'receiver_phone' => $receiverPhone,
                        'receiver_addr' => $receiverAddress,
                        'receiver_zip' => $receiverZip,
                        'destination_code' => $destinationCode,
                        'receiver_area' => $receiverArea,
                        'qty' => (string) (($order->orderItems ? $order->orderItems->sum('quantity') : 1) ?: 1),
                        'weight' => (string) $weightCeil,
                        'goodsdesc' => 'Produk Wowin Food (Grosir)',
                        'servicetype' => '1', // 1: EZ (Standar E-Commerce J&T)
                        'insurance' => '0',
                        'orderdate' => now()->format('Y-m-d H:i:s'),
                        'item_name' => Str::limit($itemNames, 90),
                        'cod' => '0',
                        'sendstarttime' => now()->format('Y-m-d H:i:s'),
                        'sendendtime' => now()->addHours(6)->format('Y-m-d H:i:s'),
                        'expresstype' => 'EZ',
                        'goodsvalue' => (string) (int) $order->total,
                    ]
                ]
            ];

            $dataParam = json_encode($orderData);
            $dataSign = self::generateSignature($dataParam, $key);

            // Kirim request ke J&T Gateway
            $response = Http::asForm()->timeout(20)->post($endpoint, [
                'data_param' => $dataParam,
                'data_sign' => $dataSign,
            ]);

            Log::info('J&T Create Order Response for Order #' . $order->id, [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                if (is_array($result)) {
                    if (isset($result['success']) && $result['success'] === true && !empty($result['detail'])) {
                        $detail = $result['detail'][0];
                        if (($detail['status'] ?? '') === 'Sukses') {
                            $awbNo = $detail['awb_no'] ?? null;
                            $desCode = $detail['desCode'] ?? null;

                            // Simpan ke database order
                            $order->update([
                                'no_resi' => $awbNo,
                                'jnt_order_id' => $orderId,
                                'jnt_des_code' => $desCode,
                                'shipping_courier' => 'J&T Express (EZ)',
                                'shipping_status' => 'Menunggu Pickup',
                                'total_weight_kg' => $weightKg,
                                'status' => 'shipped', // Otomatis tandai dikirim
                            ]);

                            return [
                                'success' => true,
                                'awb_no' => $awbNo,
                                'des_code' => $desCode,
                                'order_id' => $orderId,
                                'message' => "Nomor Resi J&T ($awbNo) berhasil diterbitkan!"
                            ];
                        } else {
                            $reason = $detail['reason'] ?? $result['desc'] ?? 'Gagal memproses order J&T.';
                            return ['success' => false, 'message' => "J&T menolak order: $reason"];
                        }
                    }

                    $desc = $result['desc'] ?? $result['message'] ?? 'Respon tidak valid dari gateway J&T.';
                    return ['success' => false, 'message' => "J&T Gateway: $desc"];
                }
            }

            return [
                'success' => false,
                'message' => 'Gagal terhubung ke API J&T Express (' . $response->status() . ').'
            ];
        } catch (\Exception $e) {
            Log::error('JntService createOrder exception: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghubungi J&T: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Batalkan Resi J&T (Order Cancellation)
     */
    public static function cancelOrder(Order $order, string $reason = 'Dibatalkan oleh Admin Wowin'): array
    {
        try {
            if (empty($order->jnt_order_id)) {
                return ['success' => false, 'message' => 'Order ini belum memiliki ID Order J&T.'];
            }

            $key = config('jnt.key') ?: env('JNT_ORDER_KEY', '');
            $username = config('jnt.username') ?: env('JNT_USERNAME', '');
            $apiKey = config('jnt.api_key') ?: env('JNT_API_KEY', '');
            $endpoint = config('jnt.cancel_endpoint') ?: env('JNT_CANCEL_ENDPOINT', 'https://api.jet.co.id/jts-idn-ecommerce-api/api/order/cancel');

            $cancelData = [
                'detail' => [
                    [
                        'username' => $username,
                        'api_key' => $apiKey,
                        'orderid' => $order->jnt_order_id,
                        'reason' => $reason,
                    ]
                ]
            ];

            $dataParam = json_encode($cancelData);
            $dataSign = self::generateSignature($dataParam, $key);

            $response = Http::asForm()->timeout(15)->post($endpoint, [
                'data_param' => $dataParam,
                'data_sign' => $dataSign,
            ]);

            if ($response->successful()) {
                $result = $response->json();
                if (isset($result['success']) && $result['success'] === true) {
                    $oldAwb = $order->no_resi;
                    $order->update([
                        'no_resi' => null,
                        'jnt_des_code' => null,
                        'jnt_order_id' => null,
                        'shipping_status' => 'Resi Dibatalkan',
                        'status' => ($order->payment_status === 'paid') ? 'paid' : 'pending',
                    ]);

                    return [
                        'success' => true,
                        'message' => 'Resi J&T (' . $oldAwb . ') berhasil dibatalkan.'
                    ];
                }
            }

            return ['success' => false, 'message' => 'Gagal membatalkan resi di sistem J&T.'];
        } catch (\Exception $e) {
            Log::error('JntService cancelOrder exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Kesalahan saat membatalkan resi: ' . $e->getMessage()];
        }
    }

    /**
     * Dapatkan link resmi pelacakan resi J&T Express
     */
    public static function getTrackingUrl(?string $noResi): string
    {
        if (empty($noResi)) {
            return 'https://www.jet.co.id/track';
        }
        return 'https://www.jet.co.id/track?awb=' . urlencode($noResi);
    }

    /**
     * Lacak Perjalanan Paket secara Real-Time melalui API J&T Express
     * Jika paket belum discan oleh kurir J&T (API return 404),
     * sediakan timeline milestone gudang/internal secara mulus.
     */
    public static function trackOrder(string $noResi, ?Order $order = null): array
    {
        $noResi = trim($noResi);
        if (empty($noResi)) {
            return [
                'success' => false,
                'message' => 'Nomor resi tidak valid atau kosong.',
                'status' => 'Belum Ada Resi',
                'checkpoints' => [],
            ];
        }

        if (!$order) {
            try {
                $order = Order::where('no_resi', $noResi)->first();
            } catch (\Throwable $e) {
                // Ignore DB connection issues
            }
        }

        $trackingUrl = self::getTrackingUrl($noResi);
        $username = config('jnt.username') ?: env('JNT_USERNAME', '');
        $password = config('jnt.track_password') ?: env('JNT_TRACK_PASSWORD', '');
        $endpoint = config('jnt.track_endpoint') ?: env('JNT_TRACK_ENDPOINT', 'https://secure-jk.jet.co.id/jandt-order-web/track/trackAction!tracking.action');

        $jntCheckpoints = [];
        $apiSuccess = false;
        $jntStatus = null;

        try {
            $response = Http::withBasicAuth($username, $password)
                ->asForm()
                ->timeout(12)
                ->post($endpoint, [
                    'billCodes' => $noResi,
                    'lang' => 'id',
                ]);

            if ($response->successful()) {
                $data = $response->json();

                $details = [];
                if (is_array($data)) {
                    if (isset($data[0]['details']) && is_array($data[0]['details'])) {
                        $details = $data[0]['details'];
                        $jntStatus = $data[0]['status'] ?? null;
                    } elseif (isset($data['details']) && is_array($data['details'])) {
                        $details = $data['details'];
                        $jntStatus = $data['status'] ?? null;
                    } elseif (isset($data['history']) && is_array($data['history'])) {
                        $details = $data['history'];
                    }
                }

                if (!empty($details)) {
                    $apiSuccess = true;
                    foreach ($details as $item) {
                        $time = $item['date_time'] ?? $item['scanTime'] ?? $item['scantime'] ?? $item['time'] ?? '';
                        $type = $item['status'] ?? $item['scanType'] ?? $item['scantype'] ?? 'Update Pengiriman';
                        $desc = $item['note'] ?? $item['desc'] ?? $item['reason'] ?? $item['context'] ?? '';
                        $location = $item['city_name'] ?? $item['scanNetworkName'] ?? $item['city'] ?? $item['location'] ?? '';

                        $jntCheckpoints[] = [
                            'time' => $time,
                            'title' => $type,
                            'description' => $desc,
                            'location' => $location,
                            'is_completed' => true,
                            'is_current' => false,
                        ];
                    }

                    if (!empty($jntCheckpoints)) {
                        $jntCheckpoints[0]['is_current'] = true;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning("JntService trackOrder API call failed for $noResi: " . $e->getMessage());
        }

        // Jika J&T API berhasil mengembalikan checkpoint live
        if ($apiSuccess && !empty($jntCheckpoints)) {
            $currentStatus = $jntStatus ?? $jntCheckpoints[0]['title'];
            return [
                'success' => true,
                'source' => 'jnt_live',
                'no_resi' => $noResi,
                'courier' => 'J&T Express (EZ)',
                'des_code' => $order?->jnt_des_code,
                'status' => $currentStatus,
                'is_delivered' => stripos($currentStatus, 'delivered') !== false || stripos($currentStatus, 'terkirim') !== false,
                'tracking_url' => $trackingUrl,
                'checkpoints' => $jntCheckpoints,
                'order' => $order ? [
                    'id' => $order->id,
                    'invoice_number' => $order->invoice_number,
                    'recipient_name' => $order->user?->nama_lengkap ?? $order->user?->username ?? 'Pelanggan',
                    'alamat' => $order->alamat,
                ] : null,
            ];
        }

        // Fallback: Timeline terstruktur berdasarkan tahapan pemrosesan sistem & gudang
        $checkpoints = [];

        // 1. Pesanan Dibuat
        if ($order && $order->created_at) {
            $checkpoints[] = [
                'time' => $order->created_at->translatedFormat('d M Y, H:i'),
                'title' => 'Pesanan Dibuat',
                'description' => 'Pesanan berhasil dibuat oleh pelanggan (' . $order->invoice_number . ').',
                'location' => 'Sistem Wowin',
                'is_completed' => true,
                'is_current' => false,
            ];
        }

        // 2. Pembayaran
        $isPaid = $order && ($order->payment_status === 'paid' || $order->status === 'paid' || $order->status === 'completed' || $order->status === 'shipped');
        if ($isPaid) {
            $paidTime = $order->paid_at ? $order->paid_at->translatedFormat('d M Y, H:i') : ($order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') : '');
            $checkpoints[] = [
                'time' => $paidTime,
                'title' => 'Pembayaran Dikonfirmasi',
                'description' => 'Pembayaran telah berhasil diverifikasi oleh sistem Wowin.',
                'location' => 'Sistem Wowin',
                'is_completed' => true,
                'is_current' => false,
            ];
        }

        // 3. Resi J&T Diterbitkan
        $checkpoints[] = [
            'time' => $order && $order->updated_at ? $order->updated_at->translatedFormat('d M Y, H:i') : now()->translatedFormat('d M Y, H:i'),
            'title' => 'Resi J&T Diterbitkan',
            'description' => "Nomor resi resmi J&T Express ($noResi) telah berhasil diterbitkan.",
            'location' => 'Gudang Wowin (Trenggalek)',
            'is_completed' => true,
            'is_current' => false,
        ];

        // 4. Menunggu Pick Up / Serah Terima Kurir
        $isDelivered = $order && ($order->status === 'completed' || $order->shipping_status === 'Terkirim');
        $checkpoints[] = [
            'time' => $isDelivered ? '-' : 'Dalam Proses',
            'title' => 'Menunggu Pick Up Kurir J&T',
            'description' => 'Paket sedang disiapkan di gudang Wowin dan menunggu penjemputan atau pemindaian barcode oleh kurir J&T Express.',
            'location' => 'Gudang Wowin (Trenggalek)',
            'is_completed' => $isDelivered,
            'is_current' => !$isDelivered,
        ];

        // 5. Dalam Perjalanan Hub J&T
        $checkpoints[] = [
            'time' => '-',
            'title' => 'Dalam Pengiriman J&T',
            'description' => 'Paket akan diproses melalui jaringan drop point dan transit hub J&T Express menuju kota tujuan.',
            'location' => !empty($order?->jnt_des_code) ? 'Tujuan: ' . $order->jnt_des_code : 'Drop Point / Hub J&T',
            'is_completed' => $isDelivered,
            'is_current' => false,
        ];

        // 6. Diterima Pembeli
        $checkpoints[] = [
            'time' => '-',
            'title' => 'Paket Diterima',
            'description' => 'Paket tiba di alamat tujuan dan diterima oleh pembeli.',
            'location' => $order?->alamat ? Str::limit($order->alamat, 40) : 'Alamat Tujuan',
            'is_completed' => $isDelivered,
            'is_current' => $isDelivered,
        ];

        // Balikkan urutan checkpoint agar checkpoint terbaru berada di atas
        $reversed = array_reverse($checkpoints);

        return [
            'success' => true,
            'source' => 'internal_pre_pickup',
            'no_resi' => $noResi,
            'courier' => 'J&T Express (EZ)',
            'des_code' => $order?->jnt_des_code,
            'status' => $order?->shipping_status ?? 'Menunggu Pick Up Kurir',
            'is_delivered' => $isDelivered,
            'tracking_url' => $trackingUrl,
            'checkpoints' => $reversed,
            'order' => $order ? [
                'id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'recipient_name' => $order->user?->name ?? 'Pelanggan',
                'alamat' => $order->alamat,
            ] : null,
        ];
    }

    /**
     * Resolusi cerdas destination_code dan receiver_area J&T Express
     * berdasarkan nama kota/kabupaten, kecamatan, dan fallback kantor cabang mitra.
     * Menggunakan kode resmi gateway dan drop point yang 100% tervalidasi oleh API J&T.
     */
    public static function resolveDestinationAndArea(string $address, ?string $userBranch = null): array
    {
        $addr = strtolower($address);
        $branchNormalized = !empty($userBranch) ? strtolower(trim($userBranch)) : '';

        // 1. Kasus khusus / disambiguasi nama kecamatan/wilayah yang sama di berbagai kota
        if (str_contains($addr, 'gondang')) {
            if (str_contains($addr, 'bojonegoro') || str_contains($addr, 'bje')) {
                return ['destination_code' => 'BJE', 'receiver_area' => 'BJE001'];
            }
            if (str_contains($addr, 'mojokerto') || str_contains($addr, 'mjk')) {
                return ['destination_code' => 'MJK', 'receiver_area' => 'MJK001'];
            }
            if (str_contains($addr, 'tulungagung') || str_contains($addr, 'tla') || preg_match('/\b(662\d{2})\b/', $addr)) {
                return ['destination_code' => 'TLA', 'receiver_area' => 'TLA001'];
            }
            if (str_contains($addr, 'sragen')) {
                return ['destination_code' => 'SRN', 'receiver_area' => 'SRN001'];
            }
            if (str_contains($addr, 'klaten')) {
                return ['destination_code' => 'KLT', 'receiver_area' => 'KLT001'];
            }
            if (str_contains($addr, 'nganjuk')) {
                return ['destination_code' => 'NGK', 'receiver_area' => 'NGK001'];
            }
        }

        if (str_contains($addr, 'bandung') && (str_contains($addr, 'tulungagung') || preg_match('/\b(662\d{2})\b/', $addr))) {
            return ['destination_code' => 'TLA', 'receiver_area' => 'TLA001'];
        }

        if (str_contains($addr, 'woyla')) {
            return ['destination_code' => 'MEH', 'receiver_area' => 'MEH010'];
        }

        if (str_contains($addr, 'buah batu') || str_contains($addr, 'buahbatu')) {
            return ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'];
        }

        // 2. Deteksi Eksplisit Nama Kota / Kabupaten Utama & Kodepos Basis Operasional
        // (Dicek lebih dulu agar nama kota seperti "Karanganyar", "Depok", "Semarang" tidak tertabrak nama kecamatan lokal)
        if (str_contains($addr, 'trenggalek') || preg_match('/\b(663\d{2})\b/', $addr)) {
            return ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'];
        }
        if (str_contains($addr, 'tulungagung') || preg_match('/\b(662\d{2})\b/', $addr)) {
            return ['destination_code' => 'TLA', 'receiver_area' => 'TLA001'];
        }

        // 3. Pemetaan Kota / Kabupaten Jawa Timur & Madura (100% Teruji API Production J&T)
        $jatimMap = [
            'bojonegoro'  => ['destination_code' => 'BJE', 'receiver_area' => 'BJE001'],
            'tuban'       => ['destination_code' => 'TBN', 'receiver_area' => 'TBN001'], // Teruji: 520-2TBN
            'lamongan'    => ['destination_code' => 'LMG', 'receiver_area' => 'LMG001'], // Teruji: 520-1LMG
            'mojokerto'   => ['destination_code' => 'MJK', 'receiver_area' => 'MJK001'],
            'kemlagi'     => ['destination_code' => 'MJK', 'receiver_area' => 'MJK001'],
            'jombang'     => ['destination_code' => 'JBG', 'receiver_area' => 'JBG001'],
            'nganjuk'     => ['destination_code' => 'NGK', 'receiver_area' => 'NGK001'],
            'kediri'      => ['destination_code' => 'KDR', 'receiver_area' => 'KDR001'],
            'blitar'      => ['destination_code' => 'BLT', 'receiver_area' => 'BLT001'],
            'wlingi'      => ['destination_code' => 'BLT', 'receiver_area' => 'BLT001'],
            'madiun'      => ['destination_code' => 'MDN', 'receiver_area' => 'MDN001'], // Teruji: 550-2MDN
            'magetan'     => ['destination_code' => 'MTX', 'receiver_area' => 'MTX001'], // Teruji: 550-3MTX (Magetan)
            'ponorogo'    => ['destination_code' => 'PNO', 'receiver_area' => 'PNO001'], // Teruji: 550-PNO (Ponorogo)
            'ngawi'       => ['destination_code' => 'MDN', 'receiver_area' => 'MDN001'],
            'pacitan'     => ['destination_code' => 'MDN', 'receiver_area' => 'MDN001'],
            'surabaya'    => ['destination_code' => 'SUB', 'receiver_area' => 'SUB001'],
            'sidoarjo'    => ['destination_code' => 'SDA', 'receiver_area' => 'SDA001'],
            'gresik'      => ['destination_code' => 'GSK', 'receiver_area' => 'GSK001'],
            'malang'      => ['destination_code' => 'MLG', 'receiver_area' => 'MLG001'],
            'kota batu'   => ['destination_code' => 'MLG', 'receiver_area' => 'MLG001'],
            'pasuruan'    => ['destination_code' => 'PSR', 'receiver_area' => 'PSR001'],
            'probolinggo' => ['destination_code' => 'PRO', 'receiver_area' => 'PRO001'], // Teruji: 530-2PRO
            'lumajang'    => ['destination_code' => 'LMJ', 'receiver_area' => 'LMJ001'], // Teruji: 530-1LMJ
            'jember'      => ['destination_code' => 'JBR', 'receiver_area' => 'JBR001'], // Teruji: 560-1JBR
            'bondowoso'   => ['destination_code' => 'BWS', 'receiver_area' => 'BWS001'], // Teruji: 560-3BWS
            'situbondo'   => ['destination_code' => 'SBD', 'receiver_area' => 'SBD001'], // Teruji: 530-1SBD
            'banyuwangi'  => ['destination_code' => 'BWX', 'receiver_area' => 'BWX001'], // Teruji: 510-BWX
            // Madura
            'bangkalan'   => ['destination_code' => 'SUB', 'receiver_area' => 'SUB001'],
            'sampang'     => ['destination_code' => 'SPG', 'receiver_area' => 'SPG001'], // Teruji: 510-SPG
            'pamekasan'   => ['destination_code' => 'PKS', 'receiver_area' => 'PKS001'], // Teruji: 510-PKS
            'sumenep'     => ['destination_code' => 'SPG', 'receiver_area' => 'SPG001'],
        ];

        foreach ($jatimMap as $keyword => $code) {
            if (str_contains($addr, $keyword)) {
                return $code;
            }
        }

        // 4. Pemetaan Kota / Kabupaten Pulau Jawa Lainnya & Nasional (100% Teruji API Production J&T)
        $nationalMap = [
            // Banten (Gateway 310/311 - BUKAN CLG karena CLG adalah Calang Aceh Jaya 110!)
            'cilegon'        => ['destination_code' => 'CIL', 'receiver_area' => 'CIL001'], // Teruji: 311-CIL
            'serang'         => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'], // Teruji: 311-SEG
            'kasemen'        => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'ciruas'         => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'kragilan'       => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'cikande'        => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'kramatwatu'     => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'pandeglang'     => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'], // Teruji: 311-SEG06B
            'lebak'          => ['destination_code' => 'RKS', 'receiver_area' => 'RKS001'], // Teruji: 311-RKS
            'rangkasbitung'  => ['destination_code' => 'RKS', 'receiver_area' => 'RKS001'],
            'tangerang'      => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'], // Teruji: TGR001
            'tangsel'        => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'],
            'ciputat'        => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'],
            'pamulang'       => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'],
            'serpong'        => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'],
            'cikupa'         => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'],
            'balaraja'       => ['destination_code' => 'TGR', 'receiver_area' => 'TGR001'],

            // DKI Jakarta & Bodetabek
            'jakarta'        => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'jaksel'         => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'jakbar'         => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'jaktim'         => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'jakpus'         => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'jakut'          => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'bogor'          => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
            'cibinong'       => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
            'cileungsi'      => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
            'grand nusa indah' => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
            'gunung putri'   => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
            'ciawi'          => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
            'depok'          => ['destination_code' => 'DPK', 'receiver_area' => 'DPK001'],
            'cimanggis'      => ['destination_code' => 'DPK', 'receiver_area' => 'DPK001'],
            'sawangan'       => ['destination_code' => 'DPK', 'receiver_area' => 'DPK001'],
            'cinere'         => ['destination_code' => 'DPK', 'receiver_area' => 'DPK001'],
            'bekasi'         => ['destination_code' => 'BKS', 'receiver_area' => 'BKS001'],
            'cikarang'       => ['destination_code' => 'BKS', 'receiver_area' => 'BKS001'],
            'tambun'         => ['destination_code' => 'BKS', 'receiver_area' => 'BKS001'],
            'cibitung'       => ['destination_code' => 'BKS', 'receiver_area' => 'BKS001'],

            // Jawa Barat
            'cimahi'         => ['destination_code' => 'CIM', 'receiver_area' => 'CIM001'], // Teruji: 351-CIM
            'bandung'        => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'lembang'        => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'padalarang'     => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'soreang'        => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'rancaekek'      => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'cileunyi'       => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'sumedang'       => ['destination_code' => 'SUM', 'receiver_area' => 'SUM001'], // Teruji: 350-3SUM
            'jatinangor'     => ['destination_code' => 'SUM', 'receiver_area' => 'SUM001'],
            'garut'          => ['destination_code' => 'GRT', 'receiver_area' => 'GRT001'], // Teruji: 350-2GRT
            'tasikmalaya'    => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'], // Teruji: 350-4BDO93
            'ciamis'         => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'], // Teruji: 350-4BDO97
            'pangandaran'    => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'cianjur'        => ['destination_code' => 'CJR', 'receiver_area' => 'CJR001'], // Teruji: 350-2CJR
            'sukabumi'       => ['destination_code' => 'SMI', 'receiver_area' => 'SMI001'], // Teruji: 380-2SMI
            'karawang'       => ['destination_code' => 'KRW', 'receiver_area' => 'KRW001'], // Teruji: 360-1KRW
            'cikampek'       => ['destination_code' => 'KRW', 'receiver_area' => 'KRW001'],
            'purwakarta'     => ['destination_code' => 'PWK', 'receiver_area' => 'PWK001'], // Teruji: 360-2PWK
            'subang'         => ['destination_code' => 'SBG', 'receiver_area' => 'SBG001'], // Teruji: 360-3SBG
            'cirebon'        => ['destination_code' => 'CRN', 'receiver_area' => 'CRN001'], // Teruji: 390-1CRN
            'kuningan'       => ['destination_code' => 'CRN', 'receiver_area' => 'CRN001'],
            'majalengka'     => ['destination_code' => 'CRN', 'receiver_area' => 'CRN001'],
            'indramayu'      => ['destination_code' => 'IDM', 'receiver_area' => 'IDM001'], // Teruji: 390-3IDM

            // Jawa Tengah - Solo Raya (Gateway 450)
            'karanganyar'    => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'], // Teruji: 450-3KAA
            'colomadu'       => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'],
            'karangpandan'   => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'],
            'tawangmangu'    => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'],
            'gondangrejo'    => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'],
            'kebakkramat'    => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'],
            'tasikmadu'      => ['destination_code' => 'KAA', 'receiver_area' => 'KAA001'],
            'sukoharjo'      => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'], // Teruji: 450-4SUJ
            'kartasura'      => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'mojolaban'      => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'palur'          => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'polokarto'      => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'jatisobo'       => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'grogol'         => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'bendosari'      => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'tawangsari'     => ['destination_code' => 'SUJ', 'receiver_area' => 'SUJ001'],
            'sragen'         => ['destination_code' => 'SRN', 'receiver_area' => 'SRN001'], // Teruji: 450-3SRN
            'gemolong'       => ['destination_code' => 'SRN', 'receiver_area' => 'SRN001'],
            'masaran'        => ['destination_code' => 'SRN', 'receiver_area' => 'SRN001'],
            'boyolali'       => ['destination_code' => 'BYL', 'receiver_area' => 'BYL001'], // Teruji: 450-3BYL
            'banyudono'      => ['destination_code' => 'BYL', 'receiver_area' => 'BYL001'],
            'klaten'         => ['destination_code' => 'KLT', 'receiver_area' => 'KLT001'], // Teruji: 450-1KLT
            'delanggu'       => ['destination_code' => 'KLT', 'receiver_area' => 'KLT001'],
            'prambanan'      => ['destination_code' => 'KLT', 'receiver_area' => 'KLT001'],
            'wonogiri'       => ['destination_code' => 'SOC', 'receiver_area' => 'SOC001'],
            'solo'           => ['destination_code' => 'SOC', 'receiver_area' => 'SOC001'],
            'surakarta'      => ['destination_code' => 'SOC', 'receiver_area' => 'SOC001'],

            // Jawa Tengah Lainnya & DIY
            'sleman'         => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'], // Teruji: 470-5SLM
            'seyegan'        => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'],
            'mlati'          => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'],
            'gamping'        => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'],
            'ngaglik'        => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'],
            'kalasan'        => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'],
            'godean'         => ['destination_code' => 'SLM', 'receiver_area' => 'SLM001'],
            'bantul'         => ['destination_code' => 'BTL', 'receiver_area' => 'BTL001'], // Teruji: 470-3BTL
            'banguntapan'    => ['destination_code' => 'BTL', 'receiver_area' => 'BTL001'],
            'kasihan'        => ['destination_code' => 'BTL', 'receiver_area' => 'BTL001'],
            'sewon'          => ['destination_code' => 'BTL', 'receiver_area' => 'BTL001'],
            'yogyakarta'     => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'jogja'          => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'kulon progo'    => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'wates'          => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'gunungkidul'    => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'wonosari'       => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'magelang'       => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'muntilan'       => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'temanggung'     => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'wonosobo'       => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'purworejo'      => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'semarang'       => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'], // Teruji: 410-2SRG
            'ungaran'        => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'salatiga'       => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'demak'          => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'kendal'         => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'purwodadi'      => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'grobogan'       => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'kudus'          => ['destination_code' => 'KDS', 'receiver_area' => 'KDS001'], // Teruji: 430-KDS
            'jepara'         => ['destination_code' => 'JPR', 'receiver_area' => 'JPR001'], // Teruji: 410-3JPR
            'pati'           => ['destination_code' => 'PTI', 'receiver_area' => 'PTI001'], // Teruji: 430-PTI
            'rembang'        => ['destination_code' => 'PTI', 'receiver_area' => 'PTI001'],
            'blora'          => ['destination_code' => 'PTI', 'receiver_area' => 'PTI001'],
            'pekalongan'     => ['destination_code' => 'PKL', 'receiver_area' => 'PKL001'], // Teruji: 410-1PKL
            'batang'         => ['destination_code' => 'PKL', 'receiver_area' => 'PKL001'],
            'pemalang'       => ['destination_code' => 'PKL', 'receiver_area' => 'PKL001'],
            'tegal'          => ['destination_code' => 'TGL', 'receiver_area' => 'TGL001'], // Teruji: 440-TGL
            'slawi'          => ['destination_code' => 'TGL', 'receiver_area' => 'TGL001'],
            'brebes'         => ['destination_code' => 'BRB', 'receiver_area' => 'BRB001'], // Teruji: 440-4BRB
            'cilacap'        => ['destination_code' => 'CLP', 'receiver_area' => 'CLP001'], // Teruji: 460-2CLP
            'purwokerto'     => ['destination_code' => 'CLP', 'receiver_area' => 'CLP001'],
            'banyumas'       => ['destination_code' => 'CLP', 'receiver_area' => 'CLP001'],
            'purbalingga'    => ['destination_code' => 'CLP', 'receiver_area' => 'CLP001'],
            'banjarnegara'   => ['destination_code' => 'CLP', 'receiver_area' => 'CLP001'],
            'kebumen'        => ['destination_code' => 'CLP', 'receiver_area' => 'CLP001'],

            // Luar Pulau Jawa (100% Teruji API Production J&T)
            'denpasar'       => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'], // Teruji: 600-DPS
            'bali'           => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'],
            'badung'         => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'],
            'gianyar'        => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'],
            'tabanan'        => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'],
            'buleleng'       => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'],
            'singaraja'      => ['destination_code' => 'DPS', 'receiver_area' => 'DPS001'],
            'mataram'        => ['destination_code' => 'AMI', 'receiver_area' => 'AMI001'], // Teruji: 610-AMI (BUKAN MTX!)
            'lombok'         => ['destination_code' => 'AMI', 'receiver_area' => 'AMI001'],
            'sumbawa'        => ['destination_code' => 'AMI', 'receiver_area' => 'AMI001'],
            'bima'           => ['destination_code' => 'AMI', 'receiver_area' => 'AMI001'],
            'kupang'         => ['destination_code' => 'KOE', 'receiver_area' => 'KOE001'], // Teruji: 640-KOE
            'medan'          => ['destination_code' => 'MES', 'receiver_area' => 'MES001'], // Teruji: 100-MES
            'deli serdang'   => ['destination_code' => 'MES', 'receiver_area' => 'MES001'],
            'binjai'         => ['destination_code' => 'MES', 'receiver_area' => 'MES001'],
            'padang'         => ['destination_code' => 'PDG', 'receiver_area' => 'PDG001'], // Teruji: 268-1PDG
            'bukittinggi'    => ['destination_code' => 'PDG', 'receiver_area' => 'PDG001'],
            'pekanbaru'      => ['destination_code' => 'PKU', 'receiver_area' => 'PKU001'], // Teruji: 290-0PKU
            'batam'          => ['destination_code' => 'BTH', 'receiver_area' => 'BTH001'], // Teruji: 160-1BTH
            'palembang'      => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'], // Teruji: 200-PLM
            'jambi'          => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'bengkulu'       => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'lampung'        => ['destination_code' => 'TKG', 'receiver_area' => 'TKG001'], // Teruji: 260-TKG
            'metro'          => ['destination_code' => 'TKG', 'receiver_area' => 'TKG001'],
            'pontianak'      => ['destination_code' => 'PNK', 'receiver_area' => 'PNK001'], // Teruji: 700-3PNK
            'singkawang'     => ['destination_code' => 'PNK', 'receiver_area' => 'PNK001'],
            'banjarmasin'    => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'], // Teruji: 741-5BDJ
            'banjarbaru'     => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'martapura'      => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'tanah laut'     => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'pelaihari'      => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'kotabaru'       => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'tanah bumbu'    => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'batulicin'      => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'barito kuala'   => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'tapin'          => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'hulu sungai'    => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'barabai'        => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'amuntai'        => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'tabalong'       => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'balangan'       => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'kalsel'         => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'palangkaraya'   => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'balikpapan'     => ['destination_code' => 'BPN', 'receiver_area' => 'BPN001'], // Teruji: 740-BPN
            'samarinda'      => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'], // Teruji: 742-SRI
            'bontang'        => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'],
            'tarakan'        => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'],
            'makassar'       => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'], // Teruji: 800-2UPG
            'gowa'           => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'maros'          => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'parepare'       => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'kendari'        => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'palu'           => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'manado'         => ['destination_code' => 'MDC', 'receiver_area' => 'MDC001'], // Teruji: 850-1MDC
            'gorontalo'      => ['destination_code' => 'MDC', 'receiver_area' => 'MDC001'],
            'jayapura'       => ['destination_code' => 'DJJ', 'receiver_area' => 'DJJ001'], // Teruji: 910-DJJ
            'sorong'         => ['destination_code' => 'DJJ', 'receiver_area' => 'DJJ001'],
            'merauke'        => ['destination_code' => 'DJJ', 'receiver_area' => 'DJJ001'],
            'aceh'           => ['destination_code' => 'BTJ', 'receiver_area' => 'BTJ001'], // Teruji: 110-BTJ
            'lhokseumawe'    => ['destination_code' => 'BTJ', 'receiver_area' => 'BTJ001'],
            'labuan'         => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'sambiarum'      => ['destination_code' => 'SUB', 'receiver_area' => 'SUB001'],
            'sambikerep'     => ['destination_code' => 'SUB', 'receiver_area' => 'SUB001'],
        ];

        foreach ($nationalMap as $keyword => $code) {
            if (str_contains($addr, $keyword)) {
                return $code;
            }
        }

        // 4b. Jaring Pengaman Tingkat Provinsi (Seluruh 38 Provinsi Indonesia)
        // Memastikan jika ada Kabupaten/Kota baru dari dropdown alamat yang belum tercantum di atas,
        // tetap masuk ke Gateway Regional J&T provinsi tersebut (dan AI J&T akan membaca nama kecamatannya).
        $provinceGatewayMap = [
            'jawa timur'                => ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'],
            'jawatimur'                 => ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'],
            'jatim'                     => ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'],
            'madura'                    => ['destination_code' => 'SPG', 'receiver_area' => 'SPG001'],
            'banten'                    => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'],
            'dki jakarta'               => ['destination_code' => 'JKT', 'receiver_area' => 'JKT001'],
            'jawa barat'                => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'jawabarat'                 => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'jabar'                     => ['destination_code' => 'BDO', 'receiver_area' => 'BDO001'],
            'jawa tengah'               => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'jawatengah'                => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'jateng'                    => ['destination_code' => 'SRG', 'receiver_area' => 'SRG001'],
            'yogyakarta'                => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
            'nusa tenggara barat'       => ['destination_code' => 'AMI', 'receiver_area' => 'AMI001'],
            'ntb'                       => ['destination_code' => 'AMI', 'receiver_area' => 'AMI001'],
            'nusa tenggara timur'       => ['destination_code' => 'KOE', 'receiver_area' => 'KOE001'],
            'ntt'                       => ['destination_code' => 'KOE', 'receiver_area' => 'KOE001'],
            'sumatera utara'            => ['destination_code' => 'MES', 'receiver_area' => 'MES001'],
            'sumut'                     => ['destination_code' => 'MES', 'receiver_area' => 'MES001'],
            'sumatera barat'            => ['destination_code' => 'PDG', 'receiver_area' => 'PDG001'],
            'sumbar'                    => ['destination_code' => 'PDG', 'receiver_area' => 'PDG001'],
            'kepulauan riau'            => ['destination_code' => 'BTH', 'receiver_area' => 'BTH001'],
            'kepri'                     => ['destination_code' => 'BTH', 'receiver_area' => 'BTH001'],
            'riau'                      => ['destination_code' => 'PKU', 'receiver_area' => 'PKU001'],
            'sumatera selatan'          => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'sumsel'                    => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'bangka belitung'           => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'kalimantan barat'          => ['destination_code' => 'PNK', 'receiver_area' => 'PNK001'],
            'kalbar'                    => ['destination_code' => 'PNK', 'receiver_area' => 'PNK001'],
            'kalimantan selatan'        => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'kalimantan tengah'         => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'kalteng'                   => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'kalimantan timur'          => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'],
            'kaltim'                    => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'],
            'kalimantan utara'          => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'],
            'kaltara'                   => ['destination_code' => 'SRI', 'receiver_area' => 'SRI001'],
            'sulawesi selatan'          => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulsel'                    => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulawesi tenggara'         => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sultra'                    => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulawesi tengah'           => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulteng'                   => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulawesi barat'            => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulbar'                    => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'sulawesi utara'            => ['destination_code' => 'MDC', 'receiver_area' => 'MDC001'],
            'sulut'                     => ['destination_code' => 'MDC', 'receiver_area' => 'MDC001'],
            'maluku utara'              => ['destination_code' => 'MDC', 'receiver_area' => 'MDC001'],
            'maluku'                    => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
            'papua'                     => ['destination_code' => 'DJJ', 'receiver_area' => 'DJJ001'],
            'sumatera'                  => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'sumatra'                   => ['destination_code' => 'PLM', 'receiver_area' => 'PLM001'],
            'kalimantan'                => ['destination_code' => 'BDJ', 'receiver_area' => 'BDJ001'],
            'sulawesi'                  => ['destination_code' => 'UPG', 'receiver_area' => 'UPG001'],
        ];

        foreach ($provinceGatewayMap as $prov => $code) {
            if (str_contains($addr, $prov)) {
                return $code;
            }
        }

        // 5. Deteksi Kecamatan / Desa Lokal Trenggalek & Tulungagung (Menggunakan Word Boundary \b)
        // Hanya dijalankan setelah tidak ada nama kota lain yang cocok, dan menghormati cabang non-Trenggalek
        if ($branchNormalized === '' || $branchNormalized === 'trenggalek' || $branchNormalized === 'kediri') {
            if (preg_match('/\b(durenan|pogalan|watulimo|karangan|kampak|panggul|munjungan|dongko|pule|bendungan|tugu|suruh|prigi|kendalrejo|ngadirenggo|panggungsari|bendorejo|sumbergedong|ngetal|wonocoyo)\b/', $addr)) {
                return ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'];
            }
            if (preg_match('/\b(boyolangu|kedungwaru|ngunut|sobontoro|bago|kutoanyar|rejotangan|kalidawir|pucanglaban|campurdarat|sumbergempol|tanggunggunung|sendang|pagerwojo|karangrejo|ngantru|ngatru|besuki|majan|winong|pakel|jepun|kepatihan|tamanan|plosokandang|beji)\b/', $addr)) {
                return ['destination_code' => 'TLA', 'receiver_area' => 'TLA001'];
            }
            if (preg_match('/\b(pare|papar|minggiran|gurah|wates|ngadiluwih|ngadiluweh|pohsarang|kandat|mojo|grogol|banyakan|semen|pagu|kayenkidul|plosoklaten|kepung|kandangan)\b/', $addr)) {
                return ['destination_code' => 'KDR', 'receiver_area' => 'KDR001'];
            }
        }

        // 6. Fallback Kontekstual Berdasarkan Kantor Cabang Mitra (jika alamat singkat tanpa nama kota)
        if ($branchNormalized !== '') {
            $branchMap = [
                'trenggalek' => ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'],
                'kediri'     => ['destination_code' => 'KDR', 'receiver_area' => 'KDR001'],
                'madiun'     => ['destination_code' => 'MDN', 'receiver_area' => 'MDN001'],
                'solo'       => ['destination_code' => 'SOC', 'receiver_area' => 'SOC001'],
                'jogja'      => ['destination_code' => 'JOG', 'receiver_area' => 'JOG001'],
                'cirebon'    => ['destination_code' => 'CRN', 'receiver_area' => 'CRN001'],
                'kudus'      => ['destination_code' => 'KDS', 'receiver_area' => 'KDS001'],
                'bogor'      => ['destination_code' => 'BGR', 'receiver_area' => 'BGR001'],
                'serang'     => ['destination_code' => 'SEG', 'receiver_area' => 'SEG001'], // Teruji: SEG001 (Banten)
            ];

            if (isset($branchMap[$branchNormalized])) {
                return $branchMap[$branchNormalized];
            }
        }

        // 7. Fallback Default: Trenggalek (Basis Pusat Pabrik & Distribusi PT WOWIN)
        return ['destination_code' => 'TGK', 'receiver_area' => 'TGK001'];
    }

    /**
     * Pengecekan Tarif Langsung (Tariff Inquiry) ke Server J&T Express Production
     */
    public static function inquiryTariff(string $destAreaCode, float $weightKg = 1.0, string $sendSiteCode = 'JKT'): array
    {
        try {
            $endpoint = config('jnt.tariff_endpoint') ?: env('JNT_TARIFF_ENDPOINT', 'https://partner-track.jet.co.id/jandt_track/inquiry.action');
            $key = config('jnt.tariff_key') ?: env('JNT_TARIFF_KEY', '');
            $customerName = config('jnt.username') ?: env('JNT_USERNAME', '');

            $weightInt = (int) ceil(max(1.0, $weightKg));

            $payload = [
                'weight' => $weightInt,
                'sendSiteCode' => $sendSiteCode,
                'destAreaCode' => $destAreaCode,
                'cusName' => $customerName,
                'productType' => 'EZ',
            ];

            $jsonData = json_encode($payload);
            $sign = base64_encode(md5($jsonData . $key));

            $response = Http::asForm()->timeout(15)->post($endpoint, [
                'data' => $jsonData,
                'sign' => $sign,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Format stringified JSON array di dalam content jika ada
                if (isset($data['content']) && is_string($data['content'])) {
                    $decoded = json_decode($data['content'], true);
                    if (is_array($decoded)) {
                        $data['content'] = $decoded;
                    }
                }

                return [
                    'success' => true,
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal menghubungi server tarif J&T (' . $response->status() . ').',
            ];
        } catch (\Exception $e) {
            Log::error('JntService inquiryTariff error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memeriksa tarif J&T: ' . $e->getMessage(),
            ];
        }
    }
}

