<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Membership;
use Carbon\Carbon;
use App\Exports\OrdersExport;
use App\Exports\TransactionRecapExport;
use Maatwebsite\Excel\Facades\Excel;


class SuperOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Batalkan otomatis pesanan transfer yang telah melewati 24 jam
        Order::cancelExpiredOrders();

        $query = Order::with(['user', 'orderItems']);
    
        // Apply date range filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($request->filled('start_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $query->where('created_at', '>=', $startDate);
        } elseif ($request->filled('end_date')) {
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->where('created_at', '<=', $endDate);
        }
    
        // Apply order status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    
        // Apply payment status filter
        if ($request->filled('payment_status')) {
            if ($request->payment_status === 'waiting_confirmation') {
                $query->where(function ($q) {
                    $q->where('payment_status', 'waiting_confirmation')
                      ->orWhere(function ($sub) {
                          $sub->where('status', 'pending')
                              ->whereNotNull('bukti_transfer')
                              ->where('bukti_transfer', '!=', '')
                              ->whereNotIn('payment_status', ['paid', 'rejected', 'expired', 'canceled']);
                      });
                });
            } else {
                $query->where('payment_status', $request->payment_status);
            }
        }
    
        // Apply search if present
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }
    
        // Hitung berapa pesanan yang membutuhkan verifikasi pembayaran
        $pendingVerificationsCount = Order::where(function ($q) {
            $q->where('payment_status', 'waiting_confirmation')
              ->orWhere(function ($sub) {
                  $sub->where('status', 'pending')
                      ->whereNotNull('bukti_transfer')
                      ->where('bukti_transfer', '!=', '')
                      ->whereNotIn('payment_status', ['paid', 'rejected', 'expired', 'canceled']);
              });
        })->count();

        // Get the paginated results (Default 25 per halaman, fleksibel via parameter per_page)
        $perPage = (int) $request->input('per_page', 25);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 25;
        }
        $orders = $query->latest()->paginate($perPage)->withQueryString();
    
        // Pass to the view
        return view('superadmin.orders.index', compact('orders', 'pendingVerificationsCount', 'perPage'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superadmin.orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'total' => 'required|numeric',
        'status' => 'required|string',
        'payment_method' => 'required|string',
        'payment_status' => 'required|string',
        'alamat' => 'required|string',
        'catatan' => 'nullable|string',
        'paid_amount' => 'nullable|numeric',
        'bukti_transfer' => 'nullable|image|max:2048',
    ]);

    // Generate Invoice Number
    function numberToLetters($number)
    {
        $letters = '';
        while ($number >= 0) {
            $letters = chr($number % 26 + 65) . $letters;
            $number = floor($number / 26) - 1;
            if ($number < 0) break;
        }
        return str_pad($letters, 4, 'A', STR_PAD_LEFT);
    }

    $tanggal = Carbon::now()->format('Ymd');
    $orderCountToday = Order::whereDate('created_at', Carbon::today())->count();
    $hurufAkhir = numberToLetters($orderCountToday);
    $invoiceNumber = 'WWN-' . $tanggal . '-' . $hurufAkhir;

     // Proses unggah gambar
     $fotoPath = null;
     if ($request->hasFile('bukti_transfer')) {
         $file = $request->file("bukti_transfer");
         $fileName = time() . "_" . $file->getClientOriginalName();
         $fotoPath = $file->storeAs('bukti_transfer', $fileName, 'public');
     }

    // Simpan ke database
    Order::create([
        'user_id' => Auth::id(),
        'invoice_number' => $invoiceNumber,
        'total' => $request->total,
        'status' => $request->status,
        'payment_method' => $request->payment_method,
        'payment_status' => $request->payment_status,
        'alamat' => $request->alamat,
        'catatan' => $request->catatan,
        'paid_amount' => $request->paid_amount,
        'bukti_transfer' => $fotoPath,
        'paid_at' => now(),
    ]);

    return redirect()->route('superadmin.orders.index')->with('success', 'Order berhasil dibuat.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'total' => 'required|numeric',
            'status' => 'required|string',
            'payment_method' => 'required|string',
            'payment_status' => 'required|string',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
            'paid_amount' => 'nullable|numeric',
            'bukti_transfer' => 'nullable|image|max:2048',
        ]);
    
        // Cari order yang akan di-update
        $order = Order::findOrFail($id);
    
        // ✅ Sekarang aman update user
        if ($order->user && $request->filled('nama_lengkap')) {
            $order->user->nama_lengkap = $request->nama_lengkap;
            $order->user->save();
        }
    
        // Cek jika ada perubahan pada file bukti transfer
        $fotoPath = $order->bukti_transfer;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $fileName = time() . "_" . $file->getClientOriginalName();
            $fotoPath = $file->storeAs('bukti_transfer', $fileName, 'public');
        }
    
        // Update order secara atomik + sinkronkan pengembalian poin jika status berubah jadi canceled
        DB::transaction(function () use ($id, $request, $fotoPath) {
            $lockedOrder = Order::where('id', $id)->lockForUpdate()->firstOrFail();
            $wasCanceled = ($lockedOrder->status === 'canceled');
            $willBeCanceled = ($request->status === 'canceled');

            if (!$wasCanceled && $willBeCanceled && $lockedOrder->points_used > 0) {
                $lockedUser = User::where('id', $lockedOrder->user_id)->lockForUpdate()->first();
                if ($lockedUser) {
                    $lockedUser->increment('total_points', $lockedOrder->points_used);
                }
            } elseif ($wasCanceled && !$willBeCanceled && $lockedOrder->points_used > 0) {
                $lockedUser = User::where('id', $lockedOrder->user_id)->lockForUpdate()->first();
                if ($lockedUser && $lockedUser->total_points > 0) {
                    $deduct = min((int) $lockedOrder->points_used, (int) $lockedUser->total_points);
                    if ($deduct > 0) {
                        $lockedUser->decrement('total_points', $deduct);
                    }
                }
            }

            $paidAt = $lockedOrder->paid_at;
            if ($request->filled('paid_at')) {
                $paidAt = Carbon::parse($request->paid_at);
            } elseif ($request->payment_status === 'paid' && !$paidAt) {
                $paidAt = now();
            }

            $lockedOrder->update([
                'total' => $request->total,
                'status' => $request->status,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
                'alamat' => $request->alamat,
                'catatan' => $request->catatan,
                'paid_amount' => $request->paid_amount,
                'bukti_transfer' => $fotoPath,
                'paid_at' => $paidAt,
            ]);
        });
    
        return redirect()->route('superadmin.orders.index')->with('success', 'Order berhasil diperbarui.');
    }
    
    public function exportPdf(Request $request)
{
    // Apply the same filters as in the index method
    $query = Order::with(['user', 'orderItems']);
    
    // Apply date range filter
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        $query->whereBetween('created_at', [$startDate, $endDate]);
    } elseif ($request->filled('start_date')) {
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $query->where('created_at', '>=', $startDate);
    } elseif ($request->filled('end_date')) {
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        $query->where('created_at', '<=', $endDate);
    }
    
    // Apply order status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    // Apply payment status filter
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }
    
    // Apply search if present
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'like', "%{$search}%")
              ->orWhereHas('user', function ($userQuery) use ($search) {
                  $userQuery->where('nama_lengkap', 'like', "%{$search}%");
              });
        });
    }
    
    // Get all filtered orders
    $orders = $query->latest()->get();
    
    // Generate title based on filters
    $title = 'Laporan Order';
    $filterInfo = [];
    
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $filterInfo[] = 'Periode: ' . Carbon::parse($request->start_date)->format('d/m/Y') . ' - ' . 
                        Carbon::parse($request->end_date)->format('d/m/Y');
    } elseif ($request->filled('start_date')) {
        $filterInfo[] = 'Dari tanggal: ' . Carbon::parse($request->start_date)->format('d/m/Y');
    } elseif ($request->filled('end_date')) {
        $filterInfo[] = 'Sampai tanggal: ' . Carbon::parse($request->end_date)->format('d/m/Y');
    }
    
    if ($request->filled('status')) {
        $statuses = [
            'pending' => 'Pending',
            'paid' => 'Dibayar',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'canceled' => 'Dibatalkan'
        ];
        $filterInfo[] = 'Status: ' . ($statuses[$request->status] ?? $request->status);
    }
    
    if ($request->filled('payment_status')) {
        $paymentStatuses = [
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar'
        ];
        $filterInfo[] = 'Status Pembayaran: ' . ($paymentStatuses[$request->payment_status] ?? $request->payment_status);
    }
    
    // Generate PDF with filtered orders
    $branchSetting = \App\Models\BranchSetting::where('enum_value', 'Trenggalek')->first()
        ?? \App\Models\BranchSetting::first();
    $pdf = PDF::loadView('admin.orders.pdf', compact('orders', 'title', 'filterInfo', 'branchSetting'));
    return $pdf->download('laporan-order-' . date('Y-m-d') . '.pdf');
}

public function exportExcel(Request $request)
{
    // Apply the same filters as in the index method
    $query = Order::with(['user.membership', 'orderItems.product', 'orderItems.bundling']);
    
    // Apply date range filter
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        $query->whereBetween('created_at', [$startDate, $endDate]);
    } elseif ($request->filled('start_date')) {
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $query->where('created_at', '>=', $startDate);
    } elseif ($request->filled('end_date')) {
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        $query->where('created_at', '<=', $endDate);
    }
    
    // Apply order status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    // Apply payment status filter
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }
    
    // Apply search if present
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'like', "%{$search}%")
              ->orWhereHas('user', function ($userQuery) use ($search) {
                  $userQuery->where('nama_lengkap', 'like', "%{$search}%");
              });
        });
    }
    
    // Get all filtered orders for Excel
    $orders = $query->latest()->get();
    
    // Generate filter description
    $filterDescription = 'Semua Order';
    
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $filterDescription = 'Orders dari ' . Carbon::parse($request->start_date)->format('d/m/Y') . 
                            ' sampai ' . Carbon::parse($request->end_date)->format('d/m/Y');
    }
    
    if ($request->filled('status')) {
        $statuses = [
            'pending' => 'Pending',
            'paid' => 'Dibayar',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'canceled' => 'Dibatalkan'
        ];
        $filterDescription .= ' - Status: ' . ($statuses[$request->status] ?? $request->status);
    }
    
    if ($request->filled('payment_status')) {
        $paymentStatuses = [
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar'
        ];
        $filterDescription .= ' - Pembayaran: ' . ($paymentStatuses[$request->payment_status] ?? $request->payment_status);
    }
    
    // Create Excel export (Upgraded menggunakan TransactionRecapExport yang rapi & berbobot)
    $meta = [
        'period_title' => $filterDescription,
        'period_type'  => 'custom',
        'start_date'   => $request->start_date ?? date('d/m/Y'),
        'end_date'     => $request->end_date ?? date('d/m/Y'),
        'branch'       => 'Semua Cabang',
        'status'       => $request->status ? ucfirst($request->status) : 'Semua Status',
        'payment'      => $request->payment_status ? ucfirst($request->payment_status) : 'Semua Pembayaran',
        'printed_by'   => Auth::user()->nama_lengkap ?? Auth::user()->username ?? 'Super Admin',
        'printed_at'   => now()->format('d/m/Y H:i') . ' WIB',
    ];
    return Excel::download(new TransactionRecapExport($orders, $meta), 'laporan-order-' . date('Y-m-d') . '.xlsx');
}

    /**
     * Halaman Rekap Transaksi Khusus Super Admin (Harian, Mingguan, Bulanan, Custom)
     */
    public function rekap(Request $request)
    {
        // Batalkan otomatis pesanan transfer yang telah melewati 24 jam
        Order::cancelExpiredOrders();

        [$startDate, $endDate, $periodTitle, $periodType, $filterParams] = $this->resolveRekapDateRange($request);

        $query = $this->buildRekapQuery($request, $startDate, $endDate);

        // Hitung Metrik Ringkasan untuk data terfilter
        $baseQuery = clone $query;
        $totalTransaksi = (clone $baseQuery)->count();
        $totalOmzetLunas = (clone $baseQuery)->where('payment_status', 'paid')->sum('total');
        $totalOmzetGross = (clone $baseQuery)->sum('total');
        $countLunas = (clone $baseQuery)->where('payment_status', 'paid')->count();
        $countWaitingTf = (clone $baseQuery)->where(function ($q) {
            $q->where('payment_status', 'waiting_confirmation')
              ->orWhere(function ($sub) {
                  $sub->where('status', 'pending')
                      ->whereNotNull('bukti_transfer')
                      ->where('bukti_transfer', '!=', '')
                      ->whereNotIn('payment_status', ['paid', 'rejected', 'expired', 'canceled']);
              });
        })->count();
        $countPending = (clone $baseQuery)->where('payment_status', 'pending')->whereNull('bukti_transfer')->count();
        $countCanceled = (clone $baseQuery)->where('status', 'canceled')->count();

        // Hitung total kuantitas botol/item yang terjual
        $orderIds = (clone $baseQuery)->pluck('id');
        $totalQtyItems = \App\Models\OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        $metrics = [
            'total_transaksi'   => $totalTransaksi,
            'total_omzet_lunas' => $totalOmzetLunas,
            'total_omzet_gross' => $totalOmzetGross,
            'count_lunas'       => $countLunas,
            'count_waiting_tf'  => $countWaitingTf,
            'count_pending'     => $countPending,
            'count_canceled'    => $countCanceled,
            'total_qty_items'   => $totalQtyItems,
        ];

        // Daftar Kantor Cabang Resmi PT Wowin Purnomo Putera
        $branches = ['Trenggalek', 'Kediri', 'Madiun', 'Solo', 'Jogja', 'Cirebon', 'Kudus', 'Bogor', 'Serang'];

        // Pagination untuk tabel preview rekap
        $perPage = (int) $request->input('per_page', 25);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 25;
        }

        $orders = $query->with(['user.membership', 'orderItems.product', 'orderItems.bundling'])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('superadmin.orders.rekap', compact(
            'orders',
            'metrics',
            'branches',
            'periodTitle',
            'periodType',
            'startDate',
            'endDate',
            'filterParams',
            'perPage'
        ));
    }

    /**
     * Export Rekap Transaksi ke Format Excel (.xlsx) dengan Template Rapi & Multi-Sheet
     */
    public function exportRekapExcel(Request $request)
    {
        [$startDate, $endDate, $periodTitle, $periodType, $filterParams] = $this->resolveRekapDateRange($request);

        $query = $this->buildRekapQuery($request, $startDate, $endDate);

        $orders = $query->with(['user.membership', 'orderItems.product', 'orderItems.bundling'])
            ->latest()
            ->get();

        $cabangFilter = $request->filled('kantor_cabang') && $request->kantor_cabang !== 'all' 
            ? 'Cabang ' . $request->kantor_cabang 
            : 'Semua Cabang';

        $statusFilter = $request->filled('status') && $request->status !== 'all' 
            ? ucfirst($request->status) 
            : 'Semua Status Pesanan';

        $paymentFilter = $request->filled('payment_status') && $request->payment_status !== 'all' 
            ? ($request->payment_status === 'waiting_confirmation' ? 'Menunggu Konfirmasi' : ucfirst($request->payment_status)) 
            : 'Semua Status Bayar';

        $meta = [
            'period_title' => $periodTitle,
            'period_type'  => $periodType,
            'start_date'   => $startDate->format('d/m/Y'),
            'end_date'     => $endDate->format('d/m/Y'),
            'branch'       => $cabangFilter,
            'status'       => $statusFilter,
            'payment'      => $paymentFilter,
            'printed_by'   => Auth::user()->nama_lengkap ?? Auth::user()->username ?? 'Super Admin',
            'printed_at'   => now()->format('d/m/Y H:i') . ' WIB',
        ];

        $cleanDateSlug = $startDate->format('Ymd') . '-sd-' . $endDate->format('Ymd');
        $filename = "rekap-transaksi-{$periodType}-{$cleanDateSlug}.xlsx";

        return Excel::download(new TransactionRecapExport($orders, $meta), $filename);
    }

    /**
     * Helper: Menentukan Rentang Tanggal berdasarkan period_type (harian, mingguan, bulanan, custom)
     */
    protected function resolveRekapDateRange(Request $request): array
    {
        $periodType = $request->input('period_type', 'monthly');
        $filterParams = [
            'period_type'    => $periodType,
            'daily_preset'   => $request->input('daily_preset', 'today'),
            'daily_date'     => $request->input('daily_date', Carbon::today()->toDateString()),
            'weekly_preset'  => $request->input('weekly_preset', 'this_week'),
            'monthly_preset' => $request->input('monthly_preset', 'this_month'),
            'month'          => (int) $request->input('month', Carbon::now()->month),
            'year'           => (int) $request->input('year', Carbon::now()->year),
            'start_date'     => $request->input('start_date'),
            'end_date'       => $request->input('end_date'),
        ];

        // Format nama bulan Indonesia manual
        $namaBulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        switch ($periodType) {
            case 'daily':
                $preset = $filterParams['daily_preset'];
                if ($preset === 'yesterday') {
                    $startDate = Carbon::yesterday()->startOfDay();
                    $endDate   = Carbon::yesterday()->endOfDay();
                    $periodTitle = 'Harian: Kemarin (' . $startDate->format('d/m/Y') . ')';
                } elseif ($preset === 'custom' && $request->filled('daily_date')) {
                    $target = Carbon::parse($request->daily_date);
                    $startDate = $target->copy()->startOfDay();
                    $endDate   = $target->copy()->endOfDay();
                    $mIndo = $namaBulanIndo[(int)$target->format('n')] ?? $target->format('F');
                    $periodTitle = 'Harian: ' . $target->format('d') . ' ' . $mIndo . ' ' . $target->format('Y');
                } else {
                    $startDate = Carbon::today()->startOfDay();
                    $endDate   = Carbon::today()->endOfDay();
                    $mIndo = $namaBulanIndo[(int)Carbon::today()->format('n')] ?? Carbon::today()->format('F');
                    $periodTitle = 'Harian: Hari Ini (' . Carbon::today()->format('d') . ' ' . $mIndo . ' ' . Carbon::today()->format('Y') . ')';
                }
                break;

            case 'weekly':
                $preset = $filterParams['weekly_preset'];
                if ($preset === 'last_7_days') {
                    $startDate = Carbon::now()->subDays(6)->startOfDay();
                    $endDate   = Carbon::now()->endOfDay();
                    $periodTitle = 'Mingguan: 7 Hari Terakhir (' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y') . ')';
                } elseif ($preset === 'last_week') {
                    $startDate = Carbon::now()->subWeek()->startOfWeek();
                    $endDate   = Carbon::now()->subWeek()->endOfWeek();
                    $periodTitle = 'Mingguan: Minggu Lalu (' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y') . ')';
                } else {
                    $startDate = Carbon::now()->startOfWeek();
                    $endDate   = Carbon::now()->endOfWeek();
                    $periodTitle = 'Mingguan: Minggu Ini (' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y') . ')';
                }
                break;

            case 'monthly':
                $preset = $filterParams['monthly_preset'];
                if ($preset === 'last_month') {
                    $startDate = Carbon::now()->subMonth()->startOfMonth();
                    $endDate   = Carbon::now()->subMonth()->endOfMonth();
                    $mIndo = $namaBulanIndo[(int)$startDate->format('n')] ?? $startDate->format('F');
                    $periodTitle = 'Bulanan: ' . $mIndo . ' ' . $startDate->format('Y');
                } elseif ($preset === 'picker') {
                    $m = max(1, min(12, $filterParams['month']));
                    $y = max(2020, min(2050, $filterParams['year']));
                    $target = Carbon::createFromDate($y, $m, 1);
                    $startDate = $target->copy()->startOfMonth();
                    $endDate   = $target->copy()->endOfMonth();
                    $mIndo = $namaBulanIndo[$m] ?? $target->format('F');
                    $periodTitle = 'Bulanan: ' . $mIndo . ' ' . $y;
                } else {
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate   = Carbon::now()->endOfMonth();
                    $mIndo = $namaBulanIndo[(int)$startDate->format('n')] ?? $startDate->format('F');
                    $periodTitle = 'Bulanan: ' . $mIndo . ' ' . $startDate->format('Y');
                }
                break;

            case 'custom':
            default:
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate   = Carbon::parse($request->end_date)->endOfDay();
                } elseif ($request->filled('start_date')) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate   = Carbon::now()->endOfDay();
                } else {
                    // Default fallback: 30 hari terakhir
                    $startDate = Carbon::now()->subDays(29)->startOfDay();
                    $endDate   = Carbon::now()->endOfDay();
                }
                $periodTitle = 'Rentang: ' . $startDate->format('d/m/Y') . ' s/d ' . $endDate->format('d/m/Y');
                break;
        }

        return [$startDate, $endDate, $periodTitle, $periodType, $filterParams];
    }

    /**
     * Helper: Membangun Query Eloquent untuk Rekap Transaksi
     */
    protected function buildRekapQuery(Request $request, Carbon $startDate, Carbon $endDate)
    {
        $query = Order::query()->whereBetween('created_at', [$startDate, $endDate]);

        // Filter Cabang
        if ($request->filled('kantor_cabang') && $request->kantor_cabang !== 'all') {
            $cabang = $request->kantor_cabang;
            $query->whereHas('user', function ($q) use ($cabang) {
                $q->where('kantor_cabang', $cabang);
            });
        }

        // Filter Status Order
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter Status Pembayaran
        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            if ($request->payment_status === 'waiting_confirmation') {
                $query->where(function ($q) {
                    $q->where('payment_status', 'waiting_confirmation')
                      ->orWhere(function ($sub) {
                          $sub->where('status', 'pending')
                              ->whereNotNull('bukti_transfer')
                              ->where('bukti_transfer', '!=', '')
                              ->whereNotIn('payment_status', ['paid', 'rejected', 'expired', 'canceled']);
                      });
                });
            } else {
                $query->where('payment_status', $request->payment_status);
            }
        }

        // Search Keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('nama_lengkap', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        return $query;
    }

    public function printInvoice($id)
    {
        $order = Order::with('orderItems', 'user')->findOrFail($id);
        return view('superadmin.orders.print-invoice', compact('order'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        if ($order->bukti_transfer) {
            Storage::disk('public')->delete($order->bukti_transfer);
        }

        $order->delete();

        return redirect()->route('superadmin.orders.index')->with('success', 'Pesanan berhasil dihapus!');
    }

    public function completeOrder(Order $order)
    {
        // Langkah-langkah untuk menyelesaikan order
        $order->status = 'completed';
        $order->save();

        // Update total belanja member dan level membership
        Membership::updateTotalBelanja($order->user_id, $order->total);

        return redirect()->back()->with('success', 'Order berhasil diselesaikan');
    }

    /**
     * Terbitkan Resi J&T Express otomatis (Auto AWB)
     */
    public function generateJntAwb($id)
    {
        $order = Order::with(['orderItems.product', 'user.membership'])->findOrFail($id);
        $result = \App\Services\JntService::createOrder($order);

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }
        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Batalkan Resi J&T Express
     */
    public function cancelJntAwb($id)
    {
        $order = Order::findOrFail($id);
        $result = \App\Services\JntService::cancelOrder($order);

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }
        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Tampilan Cetak Label Resi Pengiriman J&T (Format Thermal / Standar)
     */
    public function printShippingLabel($id)
    {
        $order = Order::with(['orderItems.product', 'user.membership'])->findOrFail($id);
        $adminCabang = $order->user->kantor_cabang ?? 'Trenggalek';
        $branchSetting = \App\Models\BranchSetting::where('enum_value', $adminCabang)->first();

        return view('admin.orders.shipping_label', compact('order', 'branchSetting'));
    }

    /**
     * Terbitkan Resi J&T Express Masal (Bulk Auto AWB)
     */
    public function bulkGenerateJntAwb(Request $request)
    {
        $rawIds = $request->input('order_ids');
        $ids = is_string($rawIds) ? array_filter(explode(',', $rawIds)) : (array) $rawIds;

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu pesanan untuk membuat resi masal.');
        }

        $orders = Order::with(['orderItems.product', 'user.membership'])
            ->whereIn('id', $ids)
            ->whereNull('no_resi')
            ->where('status', '!=', 'canceled')
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada pesanan terpilih yang belum memiliki resi.');
        }

        $successCount = 0;
        $failedCount = 0;
        $failedMessages = [];

        foreach ($orders as $order) {
            $result = \App\Services\JntService::createOrder($order);
            if ($result['success']) {
                $successCount++;
            } else {
                $failedCount++;
                $failedMessages[] = "#{$order->invoice_number}: {$result['message']}";
            }
        }

        $msg = "Pembuatan Resi Masal Selesai: {$successCount} resi berhasil diterbitkan";
        if ($failedCount > 0) {
            $msg .= ", {$failedCount} gagal (" . implode('; ', array_slice($failedMessages, 0, 3)) . ")";
            return redirect()->back()->with('warning', $msg);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Cetak Label Thermal Masal J&T (Bulk Thermal 100x150mm)
     */
    public function bulkPrintShippingLabel(Request $request)
    {
        $rawIds = $request->input('order_ids') ?? $request->input('ids');
        $ids = is_string($rawIds) ? array_filter(explode(',', $rawIds)) : (array) $rawIds;

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu pesanan untuk dicetak labelnya.');
        }

        $orders = Order::with(['orderItems.product', 'user.membership'])
            ->whereIn('id', $ids)
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->back()->with('error', 'Data pesanan terpilih tidak ditemukan.');
        }

        $branchSettings = \App\Models\BranchSetting::all()->keyBy('enum_value');

        return view('admin.orders.bulk_shipping_label', compact('orders', 'branchSettings'));
    }

    /**
     * Setujui / Konfirmasi Pembayaran Bukti Transfer
     * Admin bebas mengonfirmasi pembayaran kapan saja tanpa dibatasi waktu.
     */
    public function confirmPayment(Request $request, $id)
    {
        $order = DB::transaction(function () use ($id) {
            $lockedOrder = Order::where('id', $id)->lockForUpdate()->firstOrFail();

            // Jika sebelumnya sempat berstatus canceled & poin pernah dikembalikan, potong ulang secara aman
            if ($lockedOrder->status === 'canceled' && $lockedOrder->points_used > 0) {
                $lockedUser = User::where('id', $lockedOrder->user_id)->lockForUpdate()->first();
                if ($lockedUser && $lockedUser->total_points > 0) {
                    $deduct = min((int) $lockedOrder->points_used, (int) $lockedUser->total_points);
                    if ($deduct > 0) {
                        $lockedUser->decrement('total_points', $deduct);
                    }
                }
            }

            $shippingStatus = $lockedOrder->shipping_status;
            if (empty($shippingStatus) || $shippingStatus === 'Dibatalkan Otomatis') {
                $shippingStatus = 'Menunggu Diproses';
            }

            $lockedOrder->update([
                'payment_status'   => 'paid',
                'status'           => ($lockedOrder->status === 'pending' || $lockedOrder->status === 'canceled') ? 'paid' : $lockedOrder->status,
                'shipping_status'  => $shippingStatus,
                'paid_amount'      => $lockedOrder->total,
                'paid_at'          => now(),
                'rejection_reason' => null,
            ]);

            return $lockedOrder;
        });

        return redirect()->back()->with('success', "Pembayaran pesanan #{$order->invoice_number} berhasil diverifikasi dan disetujui.");
    }

    /**
     * Tolak Bukti Transfer Pembayaran
     */
    public function rejectPayment(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ], [
            'reason.required' => 'Alasan penolakan bukti pembayaran wajib diisi.',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'payment_status'   => 'rejected',
            'rejection_reason' => $request->reason,
            'payment_deadline' => now()->addHours(24),
        ]);

        return redirect()->back()->with('warning', "Bukti transfer pesanan #{$order->invoice_number} telah ditolak.");
    }

    /**
     * Bersihkan Bukti Transfer yang berumur lebih dari 6 bulan secara manual
     */
    public function cleanupOldProofs(Request $request)
    {
        $months = (int) $request->input('months', 6);
        if ($months <= 0) {
            $months = 6;
        }

        $deletedCount = Order::cleanupOldProofs($months);

        if ($deletedCount > 0) {
            return redirect()->back()->with('success', "Berhasil membersihkan {$deletedCount} berkas bukti transfer lama (>{$months} bulan) dari server.");
        }

        return redirect()->back()->with('info', "Tidak ada berkas bukti transfer lama (>{$months} bulan) yang perlu dibersihkan.");
    }
}
