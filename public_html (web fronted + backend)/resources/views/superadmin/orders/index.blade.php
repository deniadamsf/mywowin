@extends('superadmin.layouts.master')

@section('title', 'WOWINFood - Kelola Order')

@section('head')
    <link rel="icon" href="{{ asset('images/lg-h.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')
@php use Illuminate\Support\Str; @endphp
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.12.0/dist/cdn.min.js" defer></script>

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-gradient-to-r from-white to-purple-50 p-6 rounded-2xl shadow-lg border border-gray-200">
        <!-- Breadcrumb -->
        <nav class="flex text-sm mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('superadmin.dashboard') }}" class="text-gray-700 hover:text-purple-700 flex items-center transition-colors duration-200">
                        <i class="fas fa-home mr-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="flex items-center text-gray-500">
                    <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('superadmin.orders.index') }}" class="hover:text-purple-700 transition-colors duration-200">Kelola Order</a>
                </li>
                <li class="flex items-center text-gray-400">
                    <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" />
                    </svg>
                    Master Order
                </li>
            </ol>
        </nav>

        <div class="flex items-center mb-6">
            <div class="bg-purple-700 p-3 rounded-full mr-4 shadow-md">
                <i class="fas fa-shopping-cart text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Kelola Order</h1>
                <p class="text-gray-600">Halaman ini merupakan Data Master untuk Mengelola Order yang digunakan untuk membuat, update, delete order.</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
                <div class="bg-blue-100 p-3 rounded-full mr-3">
                    <i class="fas fa-shopping-bag text-blue-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Order</p>
                    <p class="text-xl font-bold">{{ $orders->total() }}</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
                <div class="bg-purple-100 p-3 rounded-full mr-3">
                    <i class="fas fa-calendar-check text-purple-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Hari Ini</p>
                    <p class="text-xl font-bold">{{ $orders->where('created_at', '>=', \Carbon\Carbon::today())->count() }}</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
                <div class="bg-purple-100 p-3 rounded-full mr-3">
                    <i class="fas fa-calendar-week text-purple-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Minggu Ini</p>
                    <p class="text-xl font-bold">{{ $orders->where('created_at', '>=', \Carbon\Carbon::now()->startOfWeek())->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="flex gap-3 mt-4">
            <a href="{{ route('superadmin.dashboard') }}" class="text-sm font-medium text-purple-700 border border-purple-700 px-4 py-2 rounded-lg hover:bg-purple-700/10 transition flex items-center">
                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
            </a>
            <a href="{{ route('superadmin.orders.index') }}" class="text-sm font-medium text-white bg-purple-700 px-4 py-2 rounded-lg hover:bg-purple-800 transition flex items-center">
                <i class="fas fa-shopping-cart mr-2"></i> Master Order
            </a>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-table text-purple-700 mr-2"></i> Data Order
            </h2>
            
            <!-- Search Box -->
            <div class="relative">
                <form action="{{ route('superadmin.orders.index') }}" method="GET">
                    @if(request()->has('per_page'))
                        <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                    @endif
                    @if(request()->has('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    @if(request()->has('payment_status'))
                        <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari order..." 
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-700 focus:border-purple-700 w-64 text-sm">
                    <button type="submit" class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Quick Status Tabs -->
        <div class="flex flex-wrap items-center gap-2 mb-4 pb-3 border-b border-gray-100">
            <a href="{{ route('superadmin.orders.index', request()->has('per_page') ? ['per_page' => request('per_page')] : []) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ !request('payment_status') && !request('status') ? 'bg-purple-700 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua Pesanan
            </a>
            <a href="{{ route('superadmin.orders.index', array_merge(['payment_status' => 'waiting_confirmation'], request()->has('per_page') ? ['per_page' => request('per_page')] : [])) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 {{ request('payment_status') === 'waiting_confirmation' ? 'bg-amber-500 text-white shadow-sm ring-2 ring-amber-300' : 'bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100' }}">
                <i class="fas fa-clock"></i>
                <span>Menunggu Konfirmasi Bayar</span>
                @if(($pendingVerificationsCount ?? 0) > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ request('payment_status') === 'waiting_confirmation' ? 'bg-white text-amber-700' : 'bg-amber-500 text-white' }}">
                        {{ $pendingVerificationsCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('superadmin.orders.index', array_merge(['payment_status' => 'paid'], request()->has('per_page') ? ['per_page' => request('per_page')] : [])) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ request('payment_status') === 'paid' ? 'bg-green-700 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Sudah Dibayar (Lunas)
            </a>
            <a href="{{ route('superadmin.orders.index', array_merge(['payment_status' => 'pending'], request()->has('per_page') ? ['per_page' => request('per_page')] : [])) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ request('payment_status') === 'pending' ? 'bg-yellow-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Belum Dibayar
            </a>
        </div>

        <!-- Filter & Export -->
        <div class="flex justify-between mb-4">
           <!-- Replace existing filter section with this improved version -->
<div class="flex flex-wrap justify-between mb-4 w-full">
    <div class="flex flex-wrap gap-2 mb-2 md:mb-0">
        <!-- Date Range Filter -->
        <form action="{{ route('superadmin.orders.index') }}" method="GET" class="flex flex-wrap gap-2">
            <!-- Hidden input to preserve other possible filters -->
            @if(request()->has('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request()->has('payment_status'))
                <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
            @endif
            @if(request()->has('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            @if(request()->has('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">Periode:</span>
                <input type="date" name="start_date" value="{{ request('start_date') }}" 
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-purple-700 focus:border-purple-700">
                <span class="text-sm">s/d</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}" 
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-purple-700 focus:border-purple-700">
                
                <button type="submit" class="bg-blue-700 text-white px-3 py-2 rounded-lg text-sm hover:bg-blue-800 transition">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                
                @if(request()->hasAny(['start_date', 'end_date', 'status', 'payment_status', 'search']))
                    <a href="{{ route('superadmin.orders.index', request()->has('per_page') ? ['per_page' => request('per_page')] : []) }}" class="bg-gray-500 text-white px-3 py-2 rounded-lg text-sm hover:bg-gray-600 transition">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
    
    <div class="flex flex-wrap items-center gap-2">
        <!-- Per Page Filter -->
        <form action="{{ route('superadmin.orders.index') }}" method="GET" class="inline-block">
            @if(request()->has('start_date'))
                <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            @endif
            @if(request()->has('end_date'))
                <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            @endif
            @if(request()->has('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request()->has('payment_status'))
                <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
            @endif
            @if(request()->has('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            <select name="per_page" onchange="this.form.submit()" 
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-purple-700 focus:border-purple-700 font-semibold bg-white cursor-pointer" title="Jumlah pesanan per halaman">
                <option value="25" {{ request('per_page', 25) == 25 ? 'selected' : '' }}>25 / hal</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 / hal</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 / hal</option>
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 / hal</option>
            </select>
        </form>

        <!-- Order Status Filter -->
        <form action="{{ route('superadmin.orders.index') }}" method="GET" class="inline-block">
            @if(request()->has('start_date'))
                <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            @endif
            @if(request()->has('end_date'))
                <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            @endif
            @if(request()->has('payment_status'))
                <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
            @endif
            @if(request()->has('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            @if(request()->has('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            
            <select name="status" onchange="this.form.submit()" 
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-purple-700 focus:border-purple-700">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Dibayar</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dalam Pengiriman</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </form>
        
        <!-- Payment Status Filter -->
        <form action="{{ route('superadmin.orders.index') }}" method="GET" class="inline-block">
            @if(request()->has('start_date'))
                <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            @endif
            @if(request()->has('end_date'))
                <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            @endif
            @if(request()->has('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request()->has('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            @if(request()->has('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            
            <select name="payment_status" onchange="this.form.submit()" 
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-purple-700 focus:border-purple-700">
                <option value="">Semua Status Pembayaran</option>
                <option value="waiting_confirmation" {{ request('payment_status') == 'waiting_confirmation' ? 'selected' : '' }}>Menunggu Konfirmasi ({{ $pendingVerificationsCount ?? 0 }})</option>
                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                <option value="rejected" {{ request('payment_status') == 'rejected' ? 'selected' : '' }}>Bukti Ditolak</option>
                <option value="expired" {{ request('payment_status') == 'expired' ? 'selected' : '' }}>Kadaluarsa (Expired)</option>
            </select>
        </form>

        <a href="{{ route('superadmin.orders.create') }}" class="bg-yellow-400 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-500 transition flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Order
        </a>
    
        <a href="{{ route('superadmin.orders.exportPdf') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" target="_blank" class="bg-red-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-800 transition flex items-center">
            <i class="fas fa-file-pdf mr-2"></i> Export PDF
        </a>  
    
        <!-- Rekap Excel Dropdown Menu (Harian, Mingguan, Bulanan & Menu Rekap) -->
        <div x-data="{ openExcelMenu: false }" class="relative inline-block text-left">
            <button @click="openExcelMenu = !openExcelMenu" @click.away="openExcelMenu = false" type="button" 
                    class="bg-emerald-600 text-white px-3.5 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-700 transition flex items-center gap-1.5 shadow-sm"
                    title="Menu Rekap Transaksi Excel (Harian, Mingguan, Bulanan)">
                <i class="fas fa-file-excel text-base"></i>
                <span>Rekap Excel</span>
                <i class="fas fa-chevron-down text-xs ml-1 transition-transform" :class="openExcelMenu ? 'rotate-180' : ''"></i>
            </button>

            <div x-show="openExcelMenu" x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-72 rounded-xl shadow-xl bg-white ring-1 ring-black ring-opacity-5 divide-y divide-gray-100 focus:outline-none z-50">
                <div class="px-4 py-3 bg-emerald-50/70 rounded-t-xl">
                    <p class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                        <i class="fas fa-file-spreadsheet text-emerald-600"></i>
                        Rekapitulasi Transaksi Excel
                    </p>
                    <p class="text-[11px] text-emerald-700 mt-0.5">Pilih periode unduh cepat atau buka halaman rekap:</p>
                </div>
                <div class="py-1">
                    <a href="{{ route('superadmin.orders.rekap') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-800 hover:bg-emerald-50 hover:text-emerald-800 font-bold transition">
                        <i class="fas fa-chart-line text-emerald-600 w-4"></i>
                        <span>Buka Menu Rekap Transaksi Lengkap</span>
                    </a>
                </div>
                <div class="py-1 text-xs">
                    <a href="{{ route('superadmin.orders.exportRekapExcel', ['period_type' => 'daily', 'daily_preset' => 'today']) }}" 
                       class="flex items-center justify-between px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-sun text-amber-500 w-4"></i>
                            <span>Rekap Harian (Hari Ini)</span>
                        </span>
                        <span class="text-[10px] text-gray-400 font-mono">.xlsx</span>
                    </a>
                    <a href="{{ route('superadmin.orders.exportRekapExcel', ['period_type' => 'weekly', 'weekly_preset' => 'this_week']) }}" 
                       class="flex items-center justify-between px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-calendar-week text-blue-500 w-4"></i>
                            <span>Rekap Mingguan (Minggu Ini)</span>
                        </span>
                        <span class="text-[10px] text-gray-400 font-mono">.xlsx</span>
                    </a>
                    <a href="{{ route('superadmin.orders.exportRekapExcel', ['period_type' => 'monthly', 'monthly_preset' => 'this_month']) }}" 
                       class="flex items-center justify-between px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-purple-600 w-4"></i>
                            <span>Rekap Bulanan (Bulan Ini)</span>
                        </span>
                        <span class="text-[10px] text-gray-400 font-mono">.xlsx</span>
                    </a>
                </div>
                <div class="py-1 text-xs">
                    <a href="{{ route('superadmin.orders.exportExcel') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" 
                       class="flex items-center justify-between px-4 py-2 text-gray-600 hover:bg-gray-100 transition">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-filter text-gray-400 w-4"></i>
                            <span>Unduh Sesuai Filter Tabel Saat Ini</span>
                        </span>
                        <span class="text-[10px] text-gray-400 font-mono">.xlsx</span>
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('superadmin.orders.cleanup-proofs') }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membersihkan semua berkas bukti transfer lama yang berumur lebih dari 6 bulan? Berkas foto fisik akan dihapus dari storage untuk menghemat ruang disk, tetapi data transaksi & laporan pesanan tetap aman.');">
            @csrf
            <button type="submit" class="bg-gray-700 text-white px-3.5 py-2 rounded-lg text-sm hover:bg-gray-800 transition flex items-center shadow-sm" title="Bersihkan foto bukti transfer yang usianya lebih dari 6 bulan">
                <i class="fas fa-broom mr-2 text-yellow-400"></i> Bersihkan Bukti > 6 Bln
            </button>
        </form>
    </div>
</div>
            
        </div>
        

        <!-- Bulk Action Bar J&T Express -->
        <div id="bulk-action-bar" class="hidden mb-4 p-4 bg-gradient-to-r from-purple-800 via-indigo-900 to-purple-900 text-white rounded-xl shadow-lg border border-purple-600 flex flex-wrap justify-between items-center gap-3 animate__animated animate__fadeIn">
            <div class="flex items-center gap-3">
                <span class="bg-white/20 px-3 py-1.5 rounded-full text-xs font-bold text-white border border-white/20">
                    <span id="selected-count">0</span> Pesanan Dipilih
                </span>
                <span class="text-xs text-purple-200">Operasional Masal J&T:</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <!-- Form Buat Resi Masal -->
                <form id="form-bulk-resi" action="{{ route('superadmin.orders.bulk-jnt-generate') }}" method="POST" onsubmit="return confirmBulkResi()">
                    @csrf
                    <input type="hidden" name="order_ids" id="bulk-resi-ids">
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg text-xs font-bold hover:from-red-700 hover:to-red-800 transition flex items-center shadow-md">
                        <i class="fas fa-truck-loading mr-1.5"></i> 📦 Request Pick Up Masal (J&T)
                    </button>
                </form>

                <!-- Tombol Cetak Label Thermal Masal -->
                <button type="button" onclick="submitBulkPrint()" class="px-4 py-2 bg-gradient-to-r from-emerald-600 to-green-700 text-white rounded-lg text-xs font-bold hover:from-emerald-700 hover:to-green-800 transition flex items-center shadow-md">
                    <i class="fas fa-barcode mr-1.5"></i> 🖨️ Cetak Label Masal (Thermal)
                </button>

                <!-- Batalkan Pilihan -->
                <button type="button" onclick="deselectAll()" class="px-3 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg text-xs transition border border-white/20">
                    ✕ Batal
                </button>
            </div>
        </div>

        <!-- Hidden Form for Bulk Print -->
        <form id="form-bulk-print" action="{{ route('superadmin.orders.bulk-jnt-label') }}" method="POST" target="_blank" class="hidden">
            @csrf
            <input type="hidden" name="order_ids" id="bulk-print-ids">
        </form>

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-100">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-700 border-b">
                        <th class="px-3 py-3 text-center w-10">
                            <input type="checkbox" id="check-all" class="rounded text-purple-700 focus:ring-purple-500 w-4 h-4 cursor-pointer" onchange="toggleSelectAll(this)" title="Pilih Semua">
                        </th>
                        <th class="px-6 py-3 text-left">
                            <div class="flex items-center">
                                <i class="fas fa-image mr-2 text-purple-700"></i>
                                Bukti Transfer
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <div class="flex items-center">
                                <i class="fas fa-user mr-2 text-purple-700"></i>
                                Nama Lengkap
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <div class="flex items-center">
                                <i class="fas fa-file-invoice mr-2 text-purple-700"></i>
                                No. Invoice
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <div class="flex items-center">
                                <i class="fas fa-shopping-basket mr-2 text-purple-700"></i>
                                Produk
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt mr-2 text-purple-700"></i>
                                Tanggal
                            </div>
                        </th>
                        <th class="px-6 py-3 text-center">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-cogs mr-2 text-purple-700"></i>
                                Aksi
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-50 border-b border-gray-100 transition-colors duration-200">
                            <td class="px-3 py-4 text-center">
                                <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="order-check rounded text-purple-700 focus:ring-purple-500 w-4 h-4 cursor-pointer" onchange="updateBulkBar()">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col justify-center items-center">
                                    @if (!empty($order->bukti_transfer)) 
                                        <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" class="block group relative">
                                            <img src="{{ asset('storage/' . $order->bukti_transfer) }}" 
                                                 class="w-16 h-16 object-cover rounded-lg border border-gray-200 shadow-sm group-hover:scale-105 transition-transform" 
                                                 alt="{{ $order->bukti_transfer}}">
                                            <div class="absolute inset-0 bg-black/30 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                                <i class="fas fa-search-plus"></i>
                                            </div>
                                        </a>
                                        @if($order->payment_status === 'waiting_confirmation' || ($order->status === 'pending' && !in_array($order->payment_status, ['paid', 'rejected', 'expired', 'canceled'])))
                                            <span class="mt-1 px-1.5 py-0.5 text-[9px] font-extrabold bg-amber-500 text-white rounded shadow-xs uppercase tracking-wider animate-pulse">
                                                Perlu Verifikasi
                                            </span>
                                        @elseif($order->payment_status === 'paid')
                                            <span class="mt-1 px-1.5 py-0.5 text-[9px] font-bold bg-green-600 text-white rounded shadow-xs">
                                                Lunas
                                            </span>
                                        @elseif($order->payment_status === 'rejected')
                                            <span class="mt-1 px-1.5 py-0.5 text-[9px] font-bold bg-red-600 text-white rounded shadow-xs">
                                                Ditolak
                                            </span>
                                        @elseif($order->payment_status === 'expired')
                                            <span class="mt-1 px-1.5 py-0.5 text-[9px] font-bold bg-gray-500 text-white rounded shadow-xs">
                                                Kadaluarsa
                                            </span>
                                        @endif
                                    @else
                                        <div class="w-16 h-16 flex flex-col items-center justify-center bg-gray-100 rounded-lg border border-gray-200 text-gray-400">
                                            <i class="fas fa-image text-xl mb-1"></i>
                                            <span class="text-[9px]">Kosong</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $order->user->nama_lengkap }}</div>
                                <div class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-900 block">{{ $order->invoice_number }}</span>
                                @if(!empty($order->no_resi))
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-700 bg-red-50 border border-red-200 px-2 py-0.5 rounded-full mt-1 shadow-xs">
                                        <i class="fas fa-truck text-red-600"></i> J&T: {{ $order->no_resi }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs max-w-xs overflow-hidden">
                                    @forelse ($order->orderItems->take(2) as $item)
                                        <div class="mb-1">
                                             {{ $item->quantity }}x {{ Str::limit($item->product_name, 20) }}
                                        </div>
                                    @empty
                                        <span class="text-gray-500">Tidak ada produk</span>
                                    @endforelse
                                    
                                    @if ($order->orderItems->count() > 2)
                                        <div class="text-xs text-gray-500">+ {{ $order->orderItems->count() - 2 }} produk lainnya</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span>{{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('d M Y, H:i') : '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center items-center gap-1.5">
                                    @if(!empty($order->no_resi) && $order->shipping_status !== 'Resi Dibatalkan')
                                        <!-- Tombol Cepat Cetak Label Thermal J&T -->
                                        <a href="{{ route('superadmin.orders.jnt-label', $order->id) }}" target="_blank" class="px-2.5 py-1.5 text-white text-xs bg-emerald-600 rounded-md hover:bg-emerald-700 transition flex items-center shadow-xs font-semibold" title="Cetak Label Thermal J&T">
                                            <i class="fas fa-barcode mr-1"></i> Label
                                        </a>
                                    @elseif($order->status !== 'canceled')
                                        <!-- Tombol Cepat Request Pick Up J&T -->
                                        <form action="{{ route('superadmin.orders.jnt-generate', $order->id) }}" method="POST" onsubmit="return confirm('Request pick up kurir & terbitkan resi resmi J&T Express untuk pesanan #{{ $order->invoice_number }} sekarang?')" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 text-white text-xs bg-red-600 hover:bg-red-700 rounded-md transition flex items-center shadow-xs font-bold whitespace-nowrap" title="Request Pick Up & Terbitkan Resi J&T">
                                                <i class="fas fa-truck-loading mr-1"></i> Pick Up J&T
                                            </button>
                                        </form>
                                    @endif
                                    @if($order->payment_status === 'waiting_confirmation' || ($order->status === 'pending' && !empty($order->bukti_transfer) && !in_array($order->payment_status, ['paid', 'rejected', 'expired', 'canceled'])))
                                        <div x-data="{ openVerify: false }" class="inline-block">
                                            <button x-on:click="$dispatch('open-detail-{{ $order->id }}')" class="px-2.5 py-1.5 text-white text-xs bg-amber-500 hover:bg-amber-600 rounded-md transition flex items-center font-bold shadow-xs animate-pulse" title="Verifikasi Pembayaran">
                                                <i class="fas fa-check-double mr-1"></i> Verifikasi
                                            </button>
                                        </div>
                                    @endif
                                    <!-- Detail Button -->
<div x-data="{ open: false }" x-on:open-detail-{{ $order->id }}.window="open = true" class="relative">
    <button x-on:click="open = true" class="px-3 py-1.5 text-white text-xs bg-purple-700 rounded-md hover:bg-purple-800 transition flex items-center">
        <i class="fas fa-eye mr-1"></i> Detail
    </button>
    
    <!-- Modal Content -->
    <template x-if="open">
        <div class="fixed inset-0 z-50" x-cloak>                                        
            <!-- Overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-50" x-on:click="open = false"></div>
            
            <!-- Wider Centered Modal Panel -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white w-full max-w-5xl rounded-xl shadow-2xl p-6 max-h-[90vh] overflow-y-auto animate__animated animate__fadeIn animate__faster">
                <!-- Header dengan Logo Brand -->
                <div class="flex justify-between items-center pb-4 border-b border-gray-200 mb-6">
                    <h2 class="text-xl font-bold text-purple-700 flex items-center">
                        <i class="fas fa-clipboard-list mr-2"></i> Detail Pesanan #{{ $order->invoice_number }}
                    </h2>
                    <button x-on:click="open = false" class="text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-full p-2 transition-colors duration-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <!-- Status Banner -->
                <div class="mb-6 p-3 rounded-lg 
                    @if($order->status == 'completed') bg-purple-50 border-l-4 border-purple-500 @endif
                    @if($order->status == 'pending') bg-yellow-50 border-l-4 border-yellow-500 @endif
                    @if($order->status == 'canceled') bg-red-50 border-l-4 border-red-500 @endif
                    @if($order->status == 'shipped') bg-blue-50 border-l-4 border-blue-500 @endif
                    @if($order->status == 'paid') bg-purple-50 border-l-4 border-purple-500 @endif
                ">
                    <div class="flex items-center">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full 
                            @if($order->status == 'completed') bg-purple-100 text-purple-600 @endif
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-600 @endif
                            @if($order->status == 'canceled') bg-red-100 text-red-600 @endif
                            @if($order->status == 'shipped') bg-blue-100 text-blue-600 @endif
                            @if($order->status == 'paid') bg-purple-100 text-purple-600 @endif
                        ">
                            @if($order->status == 'completed')
                                <i class="fas fa-check-circle"></i>
                            @elseif($order->status == 'pending')
                                <i class="fas fa-clock"></i>
                            @elseif($order->status == 'canceled')
                                <i class="fas fa-times-circle"></i>
                            @elseif($order->status == 'shipped')
                                <i class="fas fa-shipping-fast"></i>
                            @elseif($order->status == 'paid')
                                <i class="fas fa-money-bill-wave"></i>
                            @endif
                        </span>
                        <div class="ml-3">
                            <h3 class="font-semibold text-gray-800">
                                Status Pesanan: 
                                <span class="font-bold
                                    @if($order->status == 'completed') text-purple-600 @endif
                                    @if($order->status == 'pending') text-yellow-600 @endif
                                    @if($order->status == 'canceled') text-red-600 @endif
                                    @if($order->status == 'shipped') text-blue-600 @endif
                                    @if($order->status == 'paid') text-purple-600 @endif
                                ">
                                    @if($order->status == 'completed') SELESAI @endif
                                    @if($order->status == 'pending') MENUNGGU @endif
                                    @if($order->status == 'canceled') DIBATALKAN @endif
                                    @if($order->status == 'shipped') DIKIRIM @endif
                                    @if($order->status == 'paid') DIBAYAR @endif
                                </span>
                            </h3>
                            <p class="text-sm text-gray-600">
                                @if($order->status == 'completed')
                                    Pesanan telah selesai dan sudah diterima pelanggan.
                                @elseif($order->status == 'pending')
                                    Pesanan sedang menunggu pembayaran dari pelanggan.
                                @elseif($order->status == 'canceled')
                                    Pesanan telah dibatalkan.
                                @elseif($order->status == 'shipped')
                                    Pesanan dalam proses pengiriman ke pelanggan.
                                @elseif($order->status == 'paid')
                                    Pembayaran diterima, pesanan siap diproses.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Grid Layout untuk Informasi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Kolom 1: Informasi Pelanggan -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-user-circle mr-2 text-purple-700"></i> Informasi Pelanggan
                            </h3>
                        </div>
                        <div class="p-4 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nama Lengkap</label>
                                <div class="flex items-center">
                                    <i class="fas fa-user text-gray-400 mr-2"></i>
                                    <span class="font-medium">{{ $order->user->nama_lengkap }}</span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Alamat Pengiriman</label>
                                <div class="flex">
                                    <i class="fas fa-map-marker-alt text-gray-400 mr-2 mt-1"></i>
                                    <div class="text-sm">
                                        {!! nl2br(e($order->alamat)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kolom 2: Detail Pembayaran -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-credit-card mr-2 text-purple-700"></i> Detail Pembayaran
                            </h3>
                        </div>
                        <div class="p-4 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nomor Invoice</label>
                                <div class="flex items-center">
                                    <i class="fas fa-file-invoice text-gray-400 mr-2"></i>
                                    <span class="font-medium">{{ $order->invoice_number }}</span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Metode Pembayaran</label>
                                <div class="flex items-center">
                                    <i class="fas fa-money-check-alt text-gray-400 mr-2"></i>
                                    <span>{{ $order->payment_method }}</span>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Total Tagihan</label>
                                    <div class="flex items-center text-gray-900">
                                        <i class="fas fa-money-bill-wave text-gray-400 mr-2"></i>
                                        <span class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Total Pembayaran</label>
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-gray-400 mr-2"></i>
                                        <span class="font-semibold @if($order->paid_amount >= $order->total) text-purple-600 @endif">
                                            Rp {{ number_format($order->paid_amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kolom 3: Bukti & Catatan -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-image mr-2 text-purple-700"></i> Bukti & Catatan
                            </h3>
                        </div>
                        <div class="p-4 space-y-4">
                            <!-- Bukti Transfer -->
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <label class="block text-xs font-bold text-gray-700">Bukti Transfer</label>
                                    @if($order->payment_status === 'waiting_confirmation' || ($order->status === 'pending' && !empty($order->bukti_transfer) && !in_array($order->payment_status, ['paid', 'rejected', 'expired', 'canceled'])))
                                        <span class="px-2 py-0.5 text-[10px] font-extrabold bg-amber-500 text-white rounded-full animate-pulse">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($order->payment_status === 'paid')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-green-600 text-white rounded-full">
                                            Lunas / Disetujui
                                        </span>
                                    @elseif($order->payment_status === 'rejected')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-red-600 text-white rounded-full">
                                            Ditolak
                                        </span>
                                    @endif
                                </div>
                                <div class="flex justify-center">
                                    <div class="w-full h-48 rounded-lg overflow-hidden border border-gray-200 shadow-sm flex items-center justify-center bg-gray-50 relative group">
                                        @if (!empty($order->bukti_transfer)) 
                                            <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" class="w-full h-full block">
                                                <img src="{{ asset('storage/' . $order->bukti_transfer) }}" 
                                                    class="w-full h-full object-contain hover:scale-105 transition-transform" 
                                                    alt="Bukti Transfer">
                                            </a>
                                            <div class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2 py-1 rounded">
                                                <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" class="text-white hover:underline flex items-center gap-1">
                                                    <i class="fas fa-external-link-alt"></i> Buka Penuh
                                                </a>
                                            </div>
                                        @else
                                            <div class="text-center text-gray-400">
                                                <i class="fas fa-image text-3xl mb-2"></i>
                                                <p class="text-xs">Tidak ada bukti transfer</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if(!empty($order->rejection_reason))
                                    <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs text-red-700">
                                        <strong>Alasan Penolakan:</strong> {{ $order->rejection_reason }}
                                    </div>
                                @endif

                                <!-- Action Verifikasi Pembayaran -->
                                @if(!empty($order->bukti_transfer) && $order->payment_status !== 'paid')
                                    <div class="mt-4 p-3 bg-purple-50 border border-purple-200 rounded-lg" x-data="{ showRejectInput: false }">
                                        <p class="text-xs font-bold text-purple-900 mb-2">Aksi Verifikasi Pembayaran:</p>
                                        <div class="flex items-center gap-2">
                                            <form action="{{ route('superadmin.orders.confirm-payment', $order->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Konfirmasi dan setujui pembayaran pesanan #{{ $order->invoice_number }} senilai Rp {{ number_format($order->total, 0, ',', '.') }}?')">
                                                @csrf
                                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-3 rounded-lg text-xs flex items-center justify-center gap-1.5 shadow-sm transition">
                                                    <i class="fas fa-check-circle"></i> Setujui Pembayaran
                                                </button>
                                            </form>
                                            <button type="button" @click="showRejectInput = !showRejectInput" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-3 rounded-lg text-xs flex items-center justify-center gap-1.5 shadow-sm transition">
                                                <i class="fas fa-times-circle"></i> Tolak
                                            </button>
                                        </div>

                                        <!-- Form Input Alasan Penolakan -->
                                        <div x-show="showRejectInput" x-cloak class="mt-3 pt-3 border-t border-purple-200">
                                            <form action="{{ route('superadmin.orders.reject-payment', $order->id) }}" method="POST">
                                                @csrf
                                                <label class="block text-[11px] font-semibold text-gray-700 mb-1">Alasan Penolakan (akan tampil ke pembeli):</label>
                                                <textarea name="reason" rows="2" required placeholder="Contoh: Nominal transfer kurang / Rekening pengirim tidak cocok / Gambar buram..." class="w-full text-xs p-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-red-500 mb-2"></textarea>
                                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-1.5 rounded text-xs transition">
                                                    Kirim Penolakan Bukti
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Catatan -->
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Catatan Pelanggan</label>
                                <div class="border border-gray-200 rounded p-3 bg-gray-50 min-h-12 text-sm">
                                    @if(!empty($order->catatan))
                                        {!! nl2br(e($order->catatan)) !!}
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada catatan</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Ekspedisi & Pengiriman J&T Express -->
                <div class="mt-6 bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-xl p-4 shadow-sm">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-3 border-b border-red-100">
                        <div class="flex items-center gap-3">
                            <div class="bg-red-600 text-white font-black text-xs px-2.5 py-1.5 rounded-md tracking-wider">
                                J&T EXPRESS
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm">Pengiriman & Logistik Resmi</h4>
                                <p class="text-xs text-gray-600">Layanan Reguler (EZ) &bull; Tarif Flat VIP J&T Jawara</p>
                            </div>
                        </div>
                        <div>
                            @if(!empty($order->no_resi))
                                <span class="bg-green-100 text-green-800 border border-green-300 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5">
                                    <i class="fas fa-check-circle text-green-600"></i> Resi Aktif: {{ $order->no_resi }}
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 border border-yellow-300 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5">
                                    <i class="fas fa-clock text-yellow-600"></i> Resi Belum Diterbitkan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-3 text-xs">
                        <div>
                            <span class="text-gray-500 block">No. Resi (AWB):</span>
                            <span class="font-bold text-gray-800 text-sm select-all">{{ $order->no_resi ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Kode Sortir (DesCode):</span>
                            <span class="font-bold text-gray-800">{{ $order->jnt_des_code ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Estimasi Berat Total:</span>
                            <span class="font-bold text-gray-800">{{ ceil($order->total_weight_kg ?? 1) }} Kg</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Status Pengiriman:</span>
                            <span class="font-semibold text-gray-800">{{ $order->shipping_status ?? ($order->no_resi ? 'Dalam Pengiriman' : 'Menunggu Diproses') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Produk yang Dipesan -->
                <div class="mt-6">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-shopping-cart mr-2 text-purple-700"></i> Daftar Produk
                            </h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-3 text-left font-medium text-gray-600">Produk</th>
                                        <th class="px-4 py-3 text-center font-medium text-gray-600 w-20">Jumlah</th>
                                        <th class="px-4 py-3 text-right font-medium text-gray-600">Harga Satuan</th>
                                        <th class="px-4 py-3 text-right font-medium text-gray-600">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($order->orderItems as $item)
                                    <tr class="border-t border-gray-100 hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-gray-800">{{ $item->product_name }}</div>
                                            <div class="text-xs text-gray-500">SKU: {{ $item->product_id }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="inline-flex items-center justify-center h-6 w-10 rounded bg-gray-100 text-gray-800 font-medium">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right font-medium">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-gray-500 italic">Tidak ada data produk</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50 font-medium text-gray-800">
                                        <td colspan="3" class="px-4 py-3 text-right">Total Pesanan:</td>
                                        <td class="px-4 py-3 text-right font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mt-6">
                    <!-- Tombol Kiri (Update Status, Resi J&T & Cetak) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Tombol Cetak Nota -->
                        <a href="{{ route('superadmin.orders.print-invoice', $order->id) }}" target="_blank" class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition flex items-center text-xs font-semibold">
                            <i class="fas fa-print mr-1.5"></i> Cetak Nota
                        </a>

                        @if(!empty($order->no_resi) && $order->shipping_status !== 'Resi Dibatalkan')
                            <!-- Tombol Cetak Thermal Label J&T -->
                            <a href="{{ route('superadmin.orders.jnt-label', $order->id) }}" target="_blank" class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition flex items-center text-xs font-semibold shadow-sm">
                                <i class="fas fa-barcode mr-1.5"></i> 🖨️ Cetak Label J&T (Thermal)
                            </a>
                            <!-- Tombol Lacak J&T -->
                            <a href="{{ \App\Services\JntService::getTrackingUrl($order->no_resi) }}" target="_blank" class="px-3 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition flex items-center text-xs font-semibold">
                                <i class="fas fa-truck mr-1.5"></i> Lacak J&T
                            </a>
                            <!-- Tombol Batal Resi J&T -->
                            <form action="{{ route('superadmin.orders.jnt-cancel', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan resi J&T ini?')" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition flex items-center text-xs font-semibold">
                                    <i class="fas fa-ban mr-1"></i> Batal Resi J&T
                                </button>
                            </form>
                        @elseif($order->status !== 'canceled')
                            <!-- Tombol Generate Resi J&T Otomatis -->
                            <form action="{{ route('superadmin.orders.jnt-generate', $order->id) }}" method="POST" onsubmit="return confirm('Request pick up kurir & terbitkan nomor resi resmi J&T Express untuk order ini sekarang?')" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-md hover:from-red-700 hover:to-red-800 transition flex items-center text-xs font-bold shadow-md">
                                    <i class="fas fa-truck-loading mr-1.5"></i> 📦 Request Pick Up & Buat Resi J&T
                                </button>
                            </form>
                        @endif
                        
                        @if($order->status == 'pending')
                        <button class="px-3 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition flex items-center text-xs font-semibold">
                            <i class="fas fa-check-circle mr-1"></i> Konfirmasi Pembayaran
                        </button>
                        @endif
                        
                        @if($order->status == 'paid')
                        <button class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition flex items-center text-xs font-semibold">
                            <i class="fas fa-shipping-fast mr-1"></i> Kirim Pesanan
                        </button>
                        @endif
                        
                        @if($order->status == 'pending')
                        <button class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition flex items-center text-xs font-semibold">
                            <i class="fas fa-times-circle mr-1"></i> Batalkan Pesanan
                        </button>
                        @endif
                    </div>
                    
                    <!-- Tombol Tutup (Kanan) -->
                    <div>
                        <button x-on:click="open = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition flex items-center">
                            <i class="fas fa-times mr-1"></i> Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>                               
                                        <!-- Edit -->
                                        <div x-data="{ showEditModal: false }">
                                            <button type="button" @click="showEditModal = true"
                                                class="px-4 py-2 text-white rounded-md text-xs bg-blue-500 hover:bg-blue-600">
                                                Edit
                                            </button>
                                    
                                            <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                                <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6">
                                                    <h2 class="text-xl font-bold text-gray-800 mb-4">Edit Data Member</h2>
                                                    @if ($errors->any())
                                                    <div class="text-red-500 mb-4">
                                                        <ul class="list-disc pl-5">
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif

                                                    <form method="POST" action="{{ route('superadmin.orders.update', $order->id) }}" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="grid grid-cols-2 gap-4">
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Nama Lengkap :</label>
                                                                <input type="text" name="nama_lengkap" value="{{ $order->user->nama_lengkap}}"
                                                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Metode Pembayaran</label>
                                                                <select name="payment_method" id="payment_method" style="width: 100%; padding: 8px; border: 1px solid #ccc;">
                                                                    <option value="wa" {{ old('payment_method', $order->payment_method) == 'wa' ? 'selected' : '' }}>WhatsApp</option>
                                                                    <option value="cod" {{ old('payment_method', $order->payment_method) == 'cod' ? 'selected' : '' }}>Cash On Delivery (COD)</option>
                                                                    <option value="transfer" {{ old('payment_method', $order->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Rekening Bank</option>
                                                                </select>
                                                            </div>
                                                           <div>
                                                            <label class="block text-sm font-medium text-gray-700 text-left">Status Pesanan</label>
                                                            <select name="status" id="status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                                {{-- Pastikan atribut 'selected' memeriksa data dari database ($order->status) --}}
                                                                <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="paid" {{ old('status', $order->status) == 'paid' ? 'selected' : '' }}>Dibayar</option>
                                                                <option value="shipped" {{ old('status', $order->status) == 'shipped' ? 'selected' : '' }}>Dalam Pengiriman</option>
                                                                <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Pesanan Selesai</option>
                                                                <option value="canceled" {{ old('status', $order->status) == 'canceled' ? 'selected' : '' }}>Pesanan Batal</option>
                                                            </select>
                                                        </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Status Pembayaran</label>
                                                                <select name="payment_status" class="w-full border border-gray-300 rounded-md px-3 py-2">
                                                                    <option value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>Belum Dibayar</option>
                                                                    <option value="waiting_confirmation" {{ old('payment_status', $order->payment_status) == 'waiting_confirmation' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                                                    <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                                                                    <option value="rejected" {{ old('payment_status', $order->payment_status) == 'rejected' ? 'selected' : '' }}>Bukti Ditolak</option>
                                                                    <option value="expired" {{ old('payment_status', $order->payment_status) == 'expired' ? 'selected' : '' }}>Kadaluarsa</option>
                                                                    <option value="canceled" {{ old('payment_status', $order->payment_status) == 'canceled' ? 'selected' : '' }}>Dibatalkan</option>
                                                                </select>
                                                            </div>
                                                            
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Jumlah yang dibayarkan :</label>
                                                                <input type="text" name="paid_amount" value="{{ $order->paid_amount}}"
                                                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Total :</label>
                                                                <input type="text" name="total" value="{{ $order->total}}"
                                                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                            </div>
                                                            
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Terbayar Pada :</label>
                                                                <input type="datetime-local" name="paid_at"
                                                                value="{{ old('paid_at', $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('Y-m-d\TH:i') : '') }}"
                                                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200" />
                                                            
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Alamat :</label>
                                                                <input type="text" name="alamat" value="{{ $order->alamat}}"
                                                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 text-left">Catatan :</label>
                                                                <input type="text" name="catatan" value="{{ $order->catatan}}"
                                                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                            </div>
                                                            <div>
                                                            <label class="block text-sm font-medium text-gray-700 text-left">Gambar</label>
                                                            
                                                            <div class="w-24 h-24 mx-auto mb-2 rounded-full overflow-hidden border border-gray-300">
                                                                @if (!empty($order->bukti_transfer)) 
                                                                <img src="{{ asset('storage/' . $order->bukti_transfer) }}" 
                                                                class="w-full h-full object-cover" 
                                                                alt="{{ $order->bukti_transfer}}">
                                                                @else
                                                                    <span class="text-gray-500 flex items-center justify-center h-full">No Image</span>
                                                                @endif
                                                            </div>
                                                            
                                                                <input type="file" name="bukti_transfer"
                                                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-200">
                                                            
                                                            <p class="text-xs text-gray-500 mt-1 text-left">Kosongkan jika tidak ingin mengubah foto.</p>
                                                            </div>
                                                            
                                                            

                                                        </div>
                                                        <div class="flex justify-end mt-4 space-x-2">
                                                            <button type="button" @click="showEditModal = false"
                                                                class="px-4 py-2 text-white rounded-md text-xs bg-gray-400 hover:bg-gray-500">
                                                                Batal
                                                            </button>
                                                            <button type="submit"
                                                                class="px-4 py-2 text-white rounded-md text-xs bg-blue-600 hover:bg-blue-700">
                                                                Simpan Perubahan
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>                                      
                                            </div>
                                        </div>
                                
                                    <!-- Hapus -->
                                    <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus?');"
                                        action="{{ route('superadmin.orders.destroy', $order->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-4 py-2 text-white rounded-md text-xs bg-red-500 hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                                
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 py-6">Belum ada data pesanan yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="text-xs text-gray-500 font-medium">
                Menampilkan <span class="font-bold text-gray-700">{{ $orders->firstItem() ?? 0 }}</span> - <span class="font-bold text-gray-700">{{ $orders->lastItem() ?? 0 }}</span> dari <span class="font-bold text-gray-700">{{ $orders->total() }}</span> pesanan ({{ $orders->perPage() }} per halaman)
            </div>
            <div>
                {{ $orders->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
<!-- Toast Notification -->
<div id="toast-success" class="fixed top-20 right-4 flex items-center w-full max-w-md p-4 mb-4 text-gray-800 bg-white rounded-xl shadow-xl border border-emerald-300 hidden z-50 animate__animated animate__fadeInDown" role="alert">
    <div class="inline-flex items-center justify-center shrink-0 w-9 h-9 text-emerald-600 bg-emerald-100 rounded-lg mr-3">
        <i class="fas fa-check-circle text-lg"></i>
    </div>
    <div class="text-sm font-semibold text-gray-800 flex-1">{{ session('success') ?? 'Data berhasil diperbaharui' }}</div>
    <button type="button" id="close-toast" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
    </button>
</div>

<div id="toast-error" class="fixed top-20 right-4 flex items-center w-full max-w-md p-4 mb-4 text-red-900 bg-red-50 rounded-xl shadow-xl border border-red-300 hidden z-50 animate__animated animate__shakeX" role="alert">
    <div class="inline-flex items-center justify-center shrink-0 w-9 h-9 text-red-600 bg-red-100 rounded-lg mr-3">
        <i class="fas fa-exclamation-triangle text-lg"></i>
    </div>
    <div class="text-sm font-semibold text-red-800 flex-1">{{ session('error') }}</div>
    <button type="button" onclick="document.getElementById('toast-error').classList.add('hidden')" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-400 hover:text-red-900 rounded-lg p-1.5 hover:bg-red-100 inline-flex items-center justify-center h-8 w-8">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
    </button>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if (session('success'))
            document.getElementById('toast-success')?.classList.remove('hidden');
            if (typeof toastr !== 'undefined') { toastr.success("{{ session('success') }}"); }
            setTimeout(() => {
                document.getElementById('toast-success')?.classList.add('hidden');
            }, 6000);
        @endif
        @if (session('error'))
            document.getElementById('toast-error')?.classList.remove('hidden');
            if (typeof toastr !== 'undefined') { toastr.error("{{ session('error') }}"); }
        @endif
        @if (session('warning'))
            if (typeof toastr !== 'undefined') { toastr.warning("{{ session('warning') }}"); }
        @endif

        document.getElementById('close-toast')?.addEventListener('click', function() {
            document.getElementById('toast-success')?.classList.add('hidden');
        });
    });

    // --- MANAJEMEN CHECKBOX & AKSI MASAL J&T EXPRESS ---
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.order-check');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkBar();
    }

    function deselectAll() {
        const master = document.getElementById('check-all');
        if (master) master.checked = false;
        document.querySelectorAll('.order-check').forEach(cb => cb.checked = false);
        updateBulkBar();
    }

    function updateBulkBar() {
        const checked = document.querySelectorAll('.order-check:checked');
        const bar = document.getElementById('bulk-action-bar');
        const countSpan = document.getElementById('selected-count');
        const master = document.getElementById('check-all');

        if (countSpan) countSpan.textContent = checked.length;

        if (checked.length > 0) {
            bar.classList.remove('hidden');
        } else {
            bar.classList.add('hidden');
            if (master) master.checked = false;
        }
    }

    function getSelectedIds() {
        const checked = document.querySelectorAll('.order-check:checked');
        const ids = [];
        checked.forEach(cb => ids.push(cb.value));
        return ids;
    }

    function confirmBulkResi() {
        const ids = getSelectedIds();
        if (ids.length === 0) {
            alert('Pilih minimal satu pesanan terlebih dahulu!');
            return false;
        }
        if (!confirm('Terbitkan resi resmi J&T Express otomatis untuk ' + ids.length + ' pesanan terpilih sekarang?')) {
            return false;
        }
        document.getElementById('bulk-resi-ids').value = ids.join(',');
        return true;
    }

    function submitBulkPrint() {
        const ids = getSelectedIds();
        if (ids.length === 0) {
            alert('Pilih minimal satu pesanan terlebih dahulu!');
            return;
        }
        document.getElementById('bulk-print-ids').value = ids.join(',');
        document.getElementById('form-bulk-print').submit();
    }
</script>
@endsection
