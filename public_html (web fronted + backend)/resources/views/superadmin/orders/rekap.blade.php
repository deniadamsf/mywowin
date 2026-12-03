@extends('superadmin.layouts.master')

@section('title', 'WOWIN - Rekap Transaksi Excel')

@section('head')
    <link rel="icon" href="{{ asset('images/lg-h.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.12.0/dist/cdn.min.js" defer></script>
@endsection

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="bg-gradient-to-r from-white to-emerald-50/40 p-6 rounded-2xl shadow-lg border border-gray-200">
        <!-- Breadcrumb -->
        <nav class="flex text-sm mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('superadmin.dashboard') }}" class="text-gray-700 hover:text-emerald-700 flex items-center transition-colors duration-200">
                        <i class="fas fa-home mr-2 text-gray-500"></i>
                        Dashboard
                    </a>
                </li>
                <li class="flex items-center text-gray-400">
                    <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('superadmin.orders.index') }}" class="text-gray-700 hover:text-emerald-700 transition-colors duration-200">Kelola Order</a>
                </li>
                <li class="flex items-center text-emerald-700 font-semibold">
                    <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" />
                    </svg>
                    Rekap Transaksi Excel
                </li>
            </ol>
        </nav>

        <!-- Header Title Banner -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-5 border-b border-gray-200">
            <div class="flex items-start gap-4">
                <div class="bg-emerald-600 p-3.5 rounded-2xl text-white shadow-md shadow-emerald-200 flex items-center justify-center">
                    <i class="fas fa-file-excel text-2xl"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Rekapitulasi Transaksi Excel</h1>
                        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-emerald-200">
                            Superadmin
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        Rekap transaksi penjualan dengan filter fleksibel (Harian, Mingguan, Bulanan, Custom) serta ekspor Excel rapi & multi-sheet resmi PT Wowin Purnomo Putera.
                    </p>
                </div>
            </div>

            <!-- Tombol Aksi Utama: Unduh Excel Sekarang -->
            <div class="flex items-center gap-2">
                <a href="{{ route('superadmin.orders.exportRekapExcel', request()->query()) }}" 
                   class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md shadow-emerald-200 hover:shadow-lg hover:shadow-emerald-300 transition-all transform active:scale-95"
                   title="Unduh Laporan Excel Sesuai Filter Terpilih">
                    <i class="fas fa-file-excel text-base"></i>
                    <span>Download Rekap Excel (.xlsx)</span>
                </a>
                <a href="{{ route('superadmin.orders.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-gray-50 text-gray-700 font-semibold text-sm border border-gray-300 shadow-sm transition">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span>Kembali ke Order</span>
                </a>
            </div>
        </div>

        <!-- Filter Control Center (Alpine.js) -->
        <div x-data="{
            activeTab: '{{ $periodType }}',
            dailyPreset: '{{ $filterParams['daily_preset'] }}',
            weeklyPreset: '{{ $filterParams['weekly_preset'] }}',
            monthlyPreset: '{{ $filterParams['monthly_preset'] }}'
        }" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 mb-6">
            
            <form action="{{ route('superadmin.orders.rekap') }}" method="GET" id="rekapFilterForm">
                <!-- Tab Pilihan Tipe Periode -->
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold tracking-wider text-gray-500 uppercase flex items-center gap-1.5">
                            <i class="fas fa-calendar-alt text-emerald-600"></i>
                            Pilih Tipe Periode Rekap:
                        </label>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100">
                            Aktif: {{ $periodTitle }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 bg-gray-100 p-1.5 rounded-xl border border-gray-200">
                        <button type="button" @click="activeTab = 'daily'" 
                            :class="activeTab === 'daily' ? 'bg-white text-emerald-700 font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900 font-medium'"
                            class="py-2.5 px-3 rounded-lg text-sm transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-sun text-amber-500"></i>
                            <span>Harian (Daily)</span>
                        </button>

                        <button type="button" @click="activeTab = 'weekly'" 
                            :class="activeTab === 'weekly' ? 'bg-white text-emerald-700 font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900 font-medium'"
                            class="py-2.5 px-3 rounded-lg text-sm transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-calendar-week text-blue-500"></i>
                            <span>Mingguan (Weekly)</span>
                        </button>

                        <button type="button" @click="activeTab = 'monthly'" 
                            :class="activeTab === 'monthly' ? 'bg-white text-emerald-700 font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900 font-medium'"
                            class="py-2.5 px-3 rounded-lg text-sm transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-calendar text-purple-600"></i>
                            <span>Bulanan (Monthly)</span>
                        </button>

                        <button type="button" @click="activeTab = 'custom'" 
                            :class="activeTab === 'custom' ? 'bg-white text-emerald-700 font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900 font-medium'"
                            class="py-2.5 px-3 rounded-lg text-sm transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-sliders-h text-gray-600"></i>
                            <span>Rentang Kustom</span>
                        </button>
                    </div>
                    <input type="hidden" name="period_type" :value="activeTab">
                </div>

                <!-- Detail Pilihan Input Berdasarkan Tab Aktif -->
                <div class="bg-gray-50/70 p-4 rounded-xl border border-gray-200 mb-5">
                    <!-- 1. TAB HARIAN -->
                    <div x-show="activeTab === 'daily'" class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-semibold text-gray-700">Opsi Harian:</span>
                        
                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="dailyPreset === 'today' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="daily_preset" value="today" x-model="dailyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="dailyPreset === 'today' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Hari Ini ({{ \Carbon\Carbon::today()->format('d/m/Y') }})</span>
                        </label>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="dailyPreset === 'yesterday' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="daily_preset" value="yesterday" x-model="dailyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="dailyPreset === 'yesterday' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Kemarin ({{ \Carbon\Carbon::yesterday()->format('d/m/Y') }})</span>
                        </label>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="dailyPreset === 'custom' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="daily_preset" value="custom" x-model="dailyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="dailyPreset === 'custom' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Pilih Tanggal Tertentu:</span>
                        </label>

                        <div x-show="dailyPreset === 'custom'" class="inline-block">
                            <input type="date" name="daily_date" value="{{ $filterParams['daily_date'] }}" 
                                   class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                        </div>
                    </div>

                    <!-- 2. TAB MINGGUAN -->
                    <div x-show="activeTab === 'weekly'" class="flex flex-wrap items-center gap-3" style="display: none;">
                        <span class="text-sm font-semibold text-gray-700">Opsi Mingguan:</span>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="weeklyPreset === 'this_week' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="weekly_preset" value="this_week" x-model="weeklyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="weeklyPreset === 'this_week' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Minggu Ini (Senin - Minggu)</span>
                        </label>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="weeklyPreset === 'last_7_days' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="weekly_preset" value="last_7_days" x-model="weeklyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="weeklyPreset === 'last_7_days' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>7 Hari Terakhir</span>
                        </label>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="weeklyPreset === 'last_week' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="weekly_preset" value="last_week" x-model="weeklyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="weeklyPreset === 'last_week' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Minggu Lalu</span>
                        </label>
                    </div>

                    <!-- 3. TAB BULANAN -->
                    <div x-show="activeTab === 'monthly'" class="flex flex-wrap items-center gap-3" style="display: none;">
                        <span class="text-sm font-semibold text-gray-700">Opsi Bulanan:</span>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="monthlyPreset === 'this_month' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="monthly_preset" value="this_month" x-model="monthlyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="monthlyPreset === 'this_month' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Bulan Ini ({{ \Carbon\Carbon::now()->format('F Y') }})</span>
                        </label>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="monthlyPreset === 'last_month' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="monthly_preset" value="last_month" x-model="monthlyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="monthlyPreset === 'last_month' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Bulan Kemarin ({{ \Carbon\Carbon::now()->subMonth()->format('F Y') }})</span>
                        </label>

                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm cursor-pointer transition bg-white"
                               :class="monthlyPreset === 'picker' ? 'border-emerald-500 ring-2 ring-emerald-100 text-emerald-800 font-bold' : 'border-gray-300 text-gray-700'">
                            <input type="radio" name="monthly_preset" value="picker" x-model="monthlyPreset" class="hidden">
                            <i class="fas fa-check-circle" :class="monthlyPreset === 'picker' ? 'text-emerald-600' : 'text-gray-300'"></i>
                            <span>Pilih Bulan & Tahun:</span>
                        </label>

                        <div x-show="monthlyPreset === 'picker'" class="inline-flex items-center gap-2">
                            <select name="month" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                                @php
                                    $namaBulan = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                @endphp
                                @foreach($namaBulan as $num => $nama)
                                    <option value="{{ $num }}" {{ ($filterParams['month'] ?? \Carbon\Carbon::now()->month) == $num ? 'selected' : '' }}>
                                        {{ $nama }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="year" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                                @for($y = \Carbon\Carbon::now()->year + 1; $y >= 2023; $y--)
                                    <option value="{{ $y }}" {{ ($filterParams['year'] ?? \Carbon\Carbon::now()->year) == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <!-- 4. TAB KUSTOM -->
                    <div x-show="activeTab === 'custom'" class="flex flex-wrap items-center gap-3" style="display: none;">
                        <span class="text-sm font-semibold text-gray-700">Rentang Tanggal Kustom:</span>
                        <div class="inline-flex items-center gap-2">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" 
                                   class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500" placeholder="Tanggal Mulai">
                            <span class="text-sm text-gray-500">s/d</span>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" 
                                   class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500" placeholder="Tanggal Akhir">
                        </div>
                    </div>
                </div>

                <!-- Filter Tambahan: Cabang, Status Order, Status Bayar, Search -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
                    <!-- Filter Kantor Cabang -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kantor Cabang:</label>
                        <select name="kantor_cabang" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">Semua Cabang PT Wowin</option>
                            @foreach($branches as $cabang)
                                <option value="{{ $cabang }}" {{ request('kantor_cabang') === $cabang ? 'selected' : '' }}>
                                    Cabang {{ $cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Status Pesanan -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status Pesanan:</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">Semua Status Pesanan</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Dalam Pengiriman</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Diproses (Lunas)</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Bayar</option>
                            <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <!-- Filter Status Pembayaran -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status Pembayaran:</label>
                        <select name="payment_status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">Semua Status Bayar</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Sudah Lunas</option>
                            <option value="waiting_confirmation" {{ request('payment_status') === 'waiting_confirmation' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="rejected" {{ request('payment_status') === 'rejected' ? 'selected' : '' }}>Bukti Ditolak</option>
                            <option value="expired" {{ request('payment_status') === 'expired' ? 'selected' : '' }}>Kadaluarsa (Expired)</option>
                        </select>
                    </div>

                    <!-- Kata Kunci Pencarian -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Cari Transaksi:</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="No. Invoice / Nama Mitra..."
                                   class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit & Reset -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <div class="flex items-center gap-2">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition flex items-center gap-2">
                            <i class="fas fa-filter"></i>
                            <span>Terapkan Filter</span>
                        </button>

                        <a href="{{ route('superadmin.orders.rekap') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-1.5 border border-gray-300">
                            <i class="fas fa-redo-alt text-xs"></i>
                            <span>Reset</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle text-emerald-600"></i>
                        <span>Data transaksi diperbarui real-time. Batalkan pesanan kedaluwarsa otomatis berjalan.</span>
                    </div>
                </div>
            </form>
        </div>

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Total Transaksi -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Transaksi</p>
                    <h3 class="text-2xl font-black text-gray-900 mt-1">
                        {{ number_format($metrics['total_transaksi'], 0, ',', '.') }}
                        <span class="text-xs font-semibold text-gray-500">Pesanan</span>
                    </h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">{{ $periodTitle }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>

            <!-- Total Omzet Lunas -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Total Omzet (Lunas)</p>
                    <h3 class="text-2xl font-black text-emerald-600 mt-1">
                        Rp {{ number_format($metrics['total_omzet_lunas'], 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Gross: Rp {{ number_format($metrics['total_omzet_gross'], 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>

            <!-- Total Item Terjual -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Produk Terjual</p>
                    <h3 class="text-2xl font-black text-purple-700 mt-1">
                        {{ number_format($metrics['total_qty_items'], 0, ',', '.') }}
                        <span class="text-xs font-semibold text-gray-500">Pcs/Botol</span>
                    </h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Kuantitas seluruh pesanan</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>

            <!-- Status Breakdown -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Ringkasan Status</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="bg-emerald-50 p-1.5 rounded-lg text-emerald-800 font-semibold flex items-center justify-between">
                        <span>Lunas:</span>
                        <span class="font-bold">{{ $metrics['count_lunas'] }}</span>
                    </div>
                    <div class="bg-amber-50 p-1.5 rounded-lg text-amber-800 font-semibold flex items-center justify-between">
                        <span>Verifikasi:</span>
                        <span class="font-bold">{{ $metrics['count_waiting_tf'] }}</span>
                    </div>
                    <div class="bg-gray-100 p-1.5 rounded-lg text-gray-700 font-semibold flex items-center justify-between">
                        <span>Belum Bayar:</span>
                        <span class="font-bold">{{ $metrics['count_pending'] }}</span>
                    </div>
                    <div class="bg-rose-50 p-1.5 rounded-lg text-rose-800 font-semibold flex items-center justify-between">
                        <span>Dibatalkan:</span>
                        <span class="font-bold">{{ $metrics['count_canceled'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Preview Data Rekapitulasi -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-gray-200 bg-gray-50/50 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-gray-800 text-base">Preview Data Transaksi</h2>
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full">
                        {{ $orders->total() }} Data Ditemukan
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Dropdown Per Halaman -->
                    <form action="{{ route('superadmin.orders.rekap') }}" method="GET" class="inline-flex items-center gap-1.5">
                        @foreach(request()->except('per_page', 'page') as $key => $val)
                            @if(is_array($val))
                                @foreach($val as $subVal)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $subVal }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach
                        <label class="text-xs text-gray-500 font-medium">Tampil:</label>
                        <select name="per_page" onchange="this.form.submit()" 
                                class="border border-gray-300 rounded-lg px-2.5 py-1 text-xs bg-white font-semibold cursor-pointer">
                            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </form>

                    <!-- Export Excel Direct Link -->
                    <a href="{{ route('superadmin.orders.exportRekapExcel', request()->query()) }}" 
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition">
                        <i class="fas fa-file-excel"></i>
                        <span>Ekspor Excel</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-800 text-white uppercase text-[11px] tracking-wider">
                        <tr>
                            <th class="px-3 py-3 text-center w-12">No</th>
                            <th class="px-3 py-3">Tanggal</th>
                            <th class="px-3 py-3">Invoice</th>
                            <th class="px-3 py-3">Pelanggan / Mitra</th>
                            <th class="px-3 py-3">Cabang</th>
                            <th class="px-3 py-3">Rincian Produk, Qty & Harga</th>
                            <th class="px-3 py-3 text-center">Qty</th>
                            <th class="px-3 py-3 text-right">Total & Subtotal</th>
                            <th class="px-3 py-3 text-center">Status Bayar</th>
                            <th class="px-3 py-3 text-center">Status Order</th>
                            <th class="px-3 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($orders as $index => $order)
                            @php
                                $itemQty = $order->orderItems->sum('quantity');
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors {{ $loop->odd ? 'bg-white' : 'bg-slate-50/40' }}">
                                <td class="px-3 py-3 text-center font-medium text-gray-500">
                                    {{ $orders->firstItem() + $index }}
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap text-gray-600">
                                    {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap font-bold text-slate-800">
                                    #{{ $order->invoice_number }}
                                </td>
                                <td class="px-3 py-3">
                                    <div class="font-bold text-gray-900">{{ $order->user->nama_lengkap ?? $order->user->username ?? '-' }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $order->user->membership->no_hp ?? '-' }}</div>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-100 text-gray-700">
                                        {{ $order->user->kantor_cabang ?? 'Trenggalek' }}
                                    </span>
                                </td>
                                @php
                                    $orderSubtotal = $order->orderItems->sum(function($it) { return $it->quantity * $it->price; });
                                    $diskonOngkirOrder = (float) ($order->shipping_discount ?? 0);
                                    $ongkirSetelahDiskonOrder = max(0, (float) ($order->shipping_cost ?? 0) - $diskonOngkirOrder);
                                    $potonganOrder = ($order->potongan_poin ?? 0) + ($order->total_potongan_retur ?? 0) + $diskonOngkirOrder;
                                @endphp
                                <td class="px-3 py-3">
                                    <div class="max-w-sm space-y-1">
                                        @foreach($order->orderItems as $item)
                                            @php
                                                $pName = $item->bundling_id ? ($item->product_name ?: 'Paket Bundling') : (optional($item->product)->nama_produk ?? $item->product_name ?? '-');
                                                $itemSubtotal = $item->quantity * $item->price;
                                            @endphp
                                            <div class="text-gray-800 text-[11px] leading-tight">
                                                <span class="font-semibold text-gray-900">• {{ $pName }}</span>
                                                <div class="text-gray-500 pl-2">
                                                    {{ $item->quantity }} pcs × Rp {{ number_format($item->price, 0, ',', '.') }} = <span class="font-bold text-emerald-700">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-center font-bold text-gray-800">
                                    {{ number_format($itemQty, 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-right whitespace-nowrap">
                                    <div class="text-[11px] text-gray-500 font-medium">
                                        Subtotal: Rp {{ number_format($orderSubtotal, 0, ',', '.') }}
                                    </div>
                                    @if($order->shipping_cost > 0)
                                        <div class="text-[10px] text-blue-600 font-medium">
                                            + Ongkir: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                                        </div>
                                    @endif
                                    @if($potonganOrder > 0)
                                        <div class="text-[10px] text-rose-600 font-medium">
                                            - Potongan: Rp {{ number_format($potonganOrder, 0, ',', '.') }}
                                        </div>
                                    @endif
                                    @if($order->shipping_cost > 0)
                                        <div class="text-[10px] text-indigo-700 font-semibold">
                                            Ongkir Setelah Diskon: Rp {{ number_format($ongkirSetelahDiskonOrder, 0, ',', '.') }}
                                        </div>
                                    @endif
                                    <div class="font-black text-sm text-emerald-700 mt-0.5 border-t border-gray-100 pt-0.5">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    @if($order->payment_status === 'paid')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-green-100 text-green-800 border border-green-200">
                                            LUNAS
                                        </span>
                                    @elseif($order->payment_status === 'waiting_confirmation')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                            VERIFIKASI
                                        </span>
                                    @elseif($order->payment_status === 'rejected')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                            DITOLAK
                                        </span>
                                    @elseif($order->payment_status === 'expired')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-gray-100 text-gray-600 border border-gray-200">
                                            EXPIRED
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                            BELUM BAYAR
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    @if($order->status === 'completed')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-100 text-blue-800">
                                            Selesai
                                        </span>
                                    @elseif($order->status === 'shipped')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-100 text-indigo-800">
                                            Dikirim
                                        </span>
                                    @elseif($order->status === 'canceled')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-red-100 text-red-800">
                                            Batal
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    <a href="{{ route('superadmin.orders.print-invoice', $order->id) }}" target="_blank"
                                       class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold transition" title="Lihat Invoice">
                                        <i class="fas fa-print mr-1"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-12">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <div class="w-16 h-16 rounded-full bg-emerald-50 flex items-center justify-center text-2xl text-emerald-500 mb-3">
                                            <i class="fas fa-search"></i>
                                        </div>
                                        <p class="font-bold text-gray-700 text-sm">Tidak ada transaksi ditemukan</p>
                                        <p class="text-xs text-gray-500 mt-1">Coba sesuaikan periode (harian, mingguan, bulanan) atau ubah kriteria filter.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            @if($orders->hasPages())
                <div class="p-4 border-t border-gray-200 bg-gray-50/50">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
