@extends('public.layouts.app')

@section('title', 'Tutorial Klaim Jatah Kecap 192gr (Bijian) | MyWoWin')
@section('meta_description', 'Tutorial lengkap cara daftar akun, checkout (CO) jatah Kecap Manis Wowin 192 Gram BIJIAN (minimal 2 biji, maksimal 4 biji — BUKAN PER KARTON), dan tata cara klaim nota reimburse ke pabrik PT. Wowin Purnomo Putera.')

@section('head')
<link rel="icon" href="{{ asset('images/lg-h.png') }}" type="image/png">
<style>
    /* Styling interaktif zoomable screenshot */
    .zoomable-container {
        position: relative;
        cursor: pointer;
        overflow: hidden;
        border-radius: 1.25rem;
        background: #f8fafc;
        transition: all 0.3s ease;
    }
    .zoomable-container:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px -8px rgba(22, 120, 45, 0.22);
    }
    .zoom-overlay {
        position: absolute;
        inset: 0;
        background: rgba(10, 74, 26, 0.6);
        backdrop-filter: blur(2px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.25s ease;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.875rem;
    }
    .zoomable-container:hover .zoom-overlay {
        opacity: 1;
    }
    .zoom-badge {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(22, 120, 45, 0.92);
        color: white;
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0,0,0,0.25);
        display: flex;
        align-items: center;
        gap: 5px;
        pointer-events: none;
        transition: transform 0.2s ease;
    }
    .zoomable-container:hover .zoom-badge {
        transform: scale(1.06);
    }
    .tab-btn.active {
        background-color: #16782d;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(22, 120, 45, 0.35);
    }
</style>
@endsection

@section('content')
<div x-data="tutorialViewer()" @keydown.escape.window="closeModal()" class="min-h-screen pb-16">

    <!-- Breadcrumb -->
    <div class="container mx-auto px-4 py-4 max-w-7xl">
        <div class="flex items-center space-x-2 bg-white px-4 py-3 rounded-2xl shadow-xs border-l-4 border-[#16782d] text-sm text-gray-600">
            <a href="/" class="hover:text-[#16782d] flex items-center gap-1 font-medium transition-colors">
                <i class="ri-home-4-line text-[#16782d]"></i> Beranda
            </a>
            <i class="ri-arrow-right-s-line text-gray-400"></i>
            <a href="{{ route('faq') }}" class="hover:text-[#16782d] transition-colors">Pusat Bantuan</a>
            <i class="ri-arrow-right-s-line text-gray-400"></i>
            <span class="text-[#16782d] font-bold">Tutorial Klaim Jatah Kecap 192gr</span>
        </div>
    </div>

    <!-- Hero Header Banner (Ubah Total Spesifik Jatah Kecap 192gr) -->
    <div class="container mx-auto px-4 max-w-7xl mt-1 mb-8">
        <div class="bg-gradient-to-br from-[#0A4A1A] via-[#16782d] to-[#1e8236] text-white rounded-3xl p-6 md:p-10 shadow-xl relative overflow-hidden">
            <div class="absolute -right-8 -bottom-10 opacity-15 pointer-events-none">
                <img src="{{ asset('images/wwn-cr.webp') }}" class="w-88 h-88 object-contain">
            </div>

            <div class="relative z-10 max-w-4xl">
                <div class="inline-flex items-center gap-2 bg-amber-400 text-gray-950 px-4 py-1.5 rounded-full text-xs font-black mb-3 uppercase tracking-wider shadow">
                    <i class="ri-shield-star-fill text-sm"></i> PANDUAN RESMI KLAIM JATAH KECAP
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold leading-tight">
                    Tutorial Klaim Jatah Kecap 192 Gram (Satuan Bijian)
                </h1>
                <p class="text-green-100 text-sm md:text-base mt-3 leading-relaxed">
                    Panduan khusus tata cara Checkout (CO) jatah <strong>Kecap Manis Wowin 192 Gram BIJIAN (Minimal 2 Biji, Maksimal 4 Biji — BUKAN PER KARTON)</strong> melalui aplikasi mobile ataupun website, hingga cara klaim <strong>Nota (Invoice) ke pabrik untuk di-reimburse (pencairan uang 100%)</strong>.
                </p>

                <!-- Box Peringatan Super Penting: BIJIAN BUKAN KARTON -->
                <div class="mt-6 bg-red-600/90 border-2 border-yellow-300 rounded-2xl p-4 text-white shadow-lg">
                    <div class="flex items-start gap-3">
                        <i class="ri-error-warning-fill text-yellow-300 text-2xl mt-0.5 flex-shrink-0"></i>
                        <div class="text-xs sm:text-sm leading-relaxed">
                            <strong class="font-black text-yellow-200 uppercase tracking-wide block text-sm sm:text-base mb-1">
                                ATURAN MUTLAK KLAIM JATAH KECAP:
                            </strong>
                            <ul class="space-y-1 list-disc pl-4 text-white/95">
                                <li><strong>INI BIJIAN, BUKAN PER KARTON:</strong> Klaim jatah dihitung satuan <strong>BIJIAN (BOTOL / PCS)</strong>. Jangan memilih karton/dus, karena pembelian kartonan tidak berlaku untuk program jatah!</li>
                                <li><strong>BATAS CO:</strong> <strong>Minimal Checkout 2 Biji</strong> dan <strong>Maksimal Checkout 4 Biji</strong> kecap 192 gram.</li>
                                <li><strong>NOTA UNTUK REIMBURSE:</strong> Setelah checkout selesai, <strong>simpan Nota (Invoice)</strong> yang diterbitkan untuk diajukan ke Bagian Keuangan Pabrik PT. Wowin agar biayanya <strong>di-reimburse (diganti penuh 100%)</strong>.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Navigasi Tab Switcher -->
                <div class="mt-6 flex flex-wrap items-center gap-2.5 text-xs sm:text-sm font-semibold">
                    <button @click="currentTab = 'all'" :class="currentTab === 'all' ? 'tab-btn active' : 'bg-white/15 hover:bg-white/25 text-white'" class="px-5 py-2.5 rounded-xl transition-all">
                        Semua Panduan
                    </button>
                    <button @click="currentTab = 'app'" :class="currentTab === 'app' ? 'tab-btn active' : 'bg-white/15 hover:bg-white/25 text-white'" class="px-5 py-2.5 rounded-xl transition-all flex items-center gap-1.5">
                        <i class="ri-smartphone-line"></i> Klaim di Aplikasi Mobile
                    </button>
                    <button @click="currentTab = 'web'" :class="currentTab === 'web' ? 'tab-btn active' : 'bg-white/15 hover:bg-white/25 text-white'" class="px-5 py-2.5 rounded-xl transition-all flex items-center gap-1.5">
                        <i class="ri-global-line"></i> Klaim di Website
                    </button>
                    <a href="#reimburse-section" class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-gray-950 font-black transition-all flex items-center gap-1.5 ml-auto shadow">
                        <i class="ri-file-invoice-dollar-line"></i> Panduan Reimburse Nota ke Pabrik
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT CONTAINER -->
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- ========================================================================= -->
        <!-- BAGIAN 1: TUTORIAL VIA APLIKASI MOBILE (FLUTTER) -->
        <!-- ========================================================================= -->
        <section x-show="currentTab === 'all' || currentTab === 'app'" x-transition class="mb-14">
            
            <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-green-100 text-[#16782d] flex items-center justify-center text-xl font-bold shadow-xs">
                        <i class="ri-smartphone-line"></i>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-gray-900">1. Alur Klaim Jatah via Aplikasi Mobile MyWoWin</h2>
                        <p class="text-xs text-gray-500">Langkah demi langkah di aplikasi HP: Dari daftar, pilih kecap 192gr bijian, CO (2-4 biji), hingga unduh nota reimburse</p>
                    </div>
                </div>
                <a href="https://play.google.com/store/apps/details?id=com.wowinfood.mywowin" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-xl text-xs font-semibold shadow transition">
                    <i class="ri-google-play-fill text-yellow-400 text-sm"></i> Download Aplikasi
                </a>
            </div>

            <div class="space-y-8">
                
                <!-- STEP 1 MOBILE: REGISTER -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="inline-flex items-center gap-2 bg-emerald-50 text-[#16782d] px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 1 (APLIKASI)
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Daftar Akun Baru Penerima Jatah</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Buka aplikasi MyWoWin lalu klik tombol <strong>"Daftar Akun Baru"</strong> pada layar awal. Isi data pemohon jatah dengan benar:
                        </p>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <i class="ri-checkbox-circle-fill text-[#16782d] text-base mt-0.5 flex-shrink-0"></i>
                                <span><strong>Nama Lengkap & Unit/Toko:</strong> Masukkan nama pemohon sesuai identitas resmi.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="ri-checkbox-circle-fill text-[#16782d] text-base mt-0.5 flex-shrink-0"></i>
                                <span><strong>Nomor WhatsApp Aktif:</strong> Nomor ini akan menerima kode OTP aktivasi dan notifikasi invoice pesanan jatah.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="ri-checkbox-circle-fill text-[#16782d] text-base mt-0.5 flex-shrink-0"></i>
                                <span><strong>Kantor Cabang / Pabrik Terdekat:</strong> Pilih <em>Trenggalek (Pabrik Pusat)</em> atau kantor cabang Wowin terdekat Anda.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="ri-checkbox-circle-fill text-[#16782d] text-base mt-0.5 flex-shrink-0"></i>
                                <span><strong>Alamat Pengiriman Penerima:</strong> Pilih alamat berjenjang (*Provinsi ➔ Kota/Kabupaten ➔ Kecamatan ➔ Kelurahan/Desa ➔ RT/RW*) agar subsidi ongkir pabrik aktif otomatis.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="zoomable-container max-w-[280px] w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/01_app_daftar_mitra.png') }}', 'Form Pendaftaran Akun Klaim Jatah Kecap di Aplikasi Mobile')">
                            <img src="{{ asset('images/tutorial/01_app_daftar_mitra.png') }}" alt="Pendaftaran Akun Baru Aplikasi Mobile" class="w-full h-auto object-contain">
                            <div class="zoom-overlay">
                                <i class="ri-zoom-in-line text-3xl mb-1"></i>
                                <span>Klik untuk Zoom</span>
                            </div>
                            <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2 MOBILE: CARI PRODUK KECAP 192GR BIJIAN -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5 flex justify-center order-2 lg:order-1">
                        <div class="zoomable-container max-w-[280px] w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/02_app_beranda_katalog.png') }}', 'Beranda Aplikasi: Pilih Produk Kecap 192 Gram Bijian')">
                            <img src="{{ asset('images/tutorial/02_app_beranda_katalog.png') }}" alt="Beranda Aplikasi Klaim Jatah Kecap" class="w-full h-auto object-contain">
                            <div class="zoom-overlay">
                                <i class="ri-zoom-in-line text-3xl mb-1"></i>
                                <span>Klik untuk Zoom</span>
                            </div>
                            <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                        </div>
                    </div>
                    <div class="lg:col-span-7 space-y-4 order-1 lg:order-2">
                        <div class="inline-flex items-center gap-2 bg-emerald-50 text-[#16782d] px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 2 (APLIKASI)
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Temukan Produk: Kecap Manis Wowin 192 Gram</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Setelah login, masuk ke Beranda atau kolom pencarian. Ketikkan <strong>"Kecap Manis Wowin 192 Gram"</strong>.
                        </p>
                        <div class="bg-amber-50 border-2 border-amber-400 rounded-2xl p-4 text-xs text-amber-950 space-y-2">
                            <div class="font-black text-sm text-amber-900 flex items-center gap-1.5">
                                <i class="ri-alert-fill text-amber-600 text-base"></i> PERHATIAN: PILIH SATUAN BIJIAN!
                            </div>
                            <p class="leading-relaxed">
                                Klaim jatah resmi pabrik hanya berlaku untuk <strong>Kecap Manis Wowin 192 Gram Satuan BIJIAN (Botol/Pcs)</strong>. Jangan memilih produk kemasan kartonan/dus.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- STEP 3 MOBILE: ATUR KUANTITAS MIN 2, MAKS 4 BIJI -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="inline-flex items-center gap-2 bg-emerald-50 text-[#16782d] px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 3 (APLIKASI)
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Atur Kuantitas: Minimal 2 Biji & Maksimal 4 Biji</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Buka detail produk <strong>Kecap Manis Wowin 192 Gram</strong>. Pilih opsi <strong>"BIJIAN (Pcs/Botol)"</strong>:
                        </p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div class="p-4 bg-emerald-50 border-2 border-[#16782d] rounded-2xl">
                                <div class="font-extrabold text-sm text-emerald-950 flex items-center gap-1.5 mb-1">
                                    <i class="ri-checkbox-circle-fill text-[#16782d]"></i> Minimal 2 Biji
                                </div>
                                <p class="text-xs text-emerald-800">
                                    Checkout minimal harus <strong>2 biji (botol)</strong>. Jika diatur 1 botol, sistem jatah tidak memenuhi syarat.
                                </p>
                            </div>
                            <div class="p-4 bg-emerald-50 border-2 border-[#16782d] rounded-2xl">
                                <div class="font-extrabold text-sm text-emerald-950 flex items-center gap-1.5 mb-1">
                                    <i class="ri-checkbox-circle-fill text-[#16782d]"></i> Maksimal 4 Biji
                                </div>
                                <p class="text-xs text-emerald-800">
                                    Checkout maksimal dibatasi <strong>4 biji (botol)</strong> per transaksi klaim jatah kecap.
                                </p>
                            </div>
                        </div>

                        <p class="text-xs text-gray-600">
                            Gunakan tombol <strong>[-]</strong> dan <strong>[+]</strong> untuk mengatur angka <strong>2, 3, atau 4 biji</strong>, lalu tekan tombol <strong>"Lanjut ke Keranjang"</strong>.
                        </p>
                    </div>
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="zoomable-container max-w-[280px] w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/03_app_detail_produk.png') }}', 'Pilihan Satuan Bijian (Bukan Karton) dan Aturan Min 2 Maks 4 Biji di Aplikasi')">
                            <img src="{{ asset('images/tutorial/03_app_detail_produk.png') }}" alt="Detail Produk Satuan Bijian 192gr" class="w-full h-auto object-contain">
                            <div class="zoom-overlay">
                                <i class="ri-zoom-in-line text-3xl mb-1"></i>
                                <span>Klik untuk Zoom</span>
                            </div>
                            <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                        </div>
                    </div>
                </div>

                <!-- STEP 4 MOBILE: CHECKOUT (CO) JATAH -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5 flex justify-center order-2 lg:order-1">
                        <div class="zoomable-container max-w-[280px] w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/04_app_keranjang_checkout.png') }}', 'Keranjang Belanja & Konfirmasi Checkout (CO) Jatah Kecap Bijian')">
                            <img src="{{ asset('images/tutorial/04_app_keranjang_checkout.png') }}" alt="Keranjang dan Checkout Jatah Kecap Bijian" class="w-full h-auto object-contain">
                            <div class="zoom-overlay">
                                <i class="ri-zoom-in-line text-3xl mb-1"></i>
                                <span>Klik untuk Zoom</span>
                            </div>
                            <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                        </div>
                    </div>
                    <div class="lg:col-span-7 space-y-4 order-1 lg:order-2">
                        <div class="inline-flex items-center gap-2 bg-emerald-50 text-[#16782d] px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 4 (APLIKASI)
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Periksa Keranjang & Konfirmasi Checkout (CO)</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Buka Keranjang Belanja. Pastikan item yang ada adalah <strong>Kecap Manis Wowin 192 Gram</strong> dengan jumlah antara 2 s/d 4 biji (satuan botol/pcs, bukan karton).
                        </p>
                        <div class="space-y-2.5 text-xs sm:text-sm text-gray-700">
                            <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-gray-900 block">Kuantitas Valid</span>
                                    <span class="text-xs text-gray-500">2 s/d 4 biji kecap 192 gram terverifikasi sistem.</span>
                                </div>
                                <span class="bg-emerald-100 text-emerald-800 font-extrabold text-xs px-2.5 py-1 rounded-lg">2 Biji Valid</span>
                            </div>
                            <div class="p-3 bg-green-50 rounded-xl border border-green-200 flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-green-950 block">Subsidi Ongkir Pabrik</span>
                                    <span class="text-xs text-green-800">Subsidi ongkir otomatis memotong biaya kirim ekspedisi.</span>
                                </div>
                                <span class="bg-green-700 text-white font-extrabold text-xs px-2.5 py-1 rounded-lg">Gratis (Rp 0)</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-600 pt-1">
                            Tekan tombol <strong>"Konfirmasi & Checkout (CO)"</strong>.
                        </p>
                    </div>
                </div>

                <!-- STEP 5 MOBILE: SIMPAN NOTA & STATUS ORDER -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="inline-flex items-center gap-2 bg-emerald-50 text-[#16782d] px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 5 (APLIKASI)
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Simpan Bukti Nota (Invoice) Resmi</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Buka tab menu <strong>"Pesanan"</strong>. Anda dapat melihat transaksi jatah yang baru saja dibuat beserta <strong>Nomor Nota (Invoice)</strong> resmi.
                        </p>
                        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-2xl text-xs text-amber-950 space-y-2">
                            <strong class="font-black text-sm text-amber-900 block uppercase">
                                📢 WAJIB SIMPAN NOTA INI UNTUK REIMBURSE KE PABRIK!
                            </strong>
                            <p>
                                Klik tombol <strong>"Unduh Nota PDF"</strong> atau ambil tangkapan layar (screenshot) bukti nota tersebut. Dokumen nota ini WAJIB diserahkan ke bagian keuangan pabrik agar uang pembelian Anda <strong>di-reimburse (diganti 100%)</strong>.
                            </p>
                        </div>
                    </div>
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="zoomable-container max-w-[280px] w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/07_app_riwayat_pesanan.png') }}', 'Riwayat Pesanan & Penerbitan Nota Reimburse Pabrik di Aplikasi Mobile')">
                            <img src="{{ asset('images/tutorial/07_app_riwayat_pesanan.png') }}" alt="Riwayat Pesanan dan Bukti Nota Reimburse" class="w-full h-auto object-contain">
                            <div class="zoom-overlay">
                                <i class="ri-zoom-in-line text-3xl mb-1"></i>
                                <span>Klik untuk Zoom</span>
                            </div>
                            <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- BAGIAN 2: TUTORIAL VIA WEBSITE MYWOWIN (WEB PORTAL) -->
        <!-- ========================================================================= -->
        <section x-show="currentTab === 'all' || currentTab === 'web'" x-transition class="mb-14">
            
            <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl font-bold shadow-xs">
                        <i class="ri-global-line"></i>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-gray-900">2. Alur Klaim Jatah via Website MyWoWin (mywowin.com)</h2>
                        <p class="text-xs text-gray-500">Panduan lengkap melalui browser PC, laptop, ataupun browser ponsel</p>
                    </div>
                </div>
                <a href="{{ route('auth.register') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-[#16782d] hover:bg-green-800 text-white px-4 py-2 rounded-xl text-xs font-semibold shadow transition">
                    <i class="ri-user-add-line"></i> Buka Halaman Daftar Web
                </a>
            </div>

            <div class="space-y-8">

                <!-- STEP 1 WEB: REGISTER -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 1 (WEB)
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Halaman: mywowin.com/register</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Pendaftaran Akun Baru Pemohon Jatah di Website</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Buka browser Anda dan akses tautan <strong>mywowin.com/register</strong>. Masukkan identitas pemohon: username, nama pemohon, email, password, nomor WhatsApp aktif, unit/toko, pilih cabang pabrik terdekat, dan alamat pengiriman lengkap. Klik <strong>"Daftar Sekarang"</strong>.
                    </p>
                    <div class="zoomable-container w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/01_web_daftar_member.png') }}', 'Form Registrasi Akun Klaim Jatah Kecap di Website mywowin.com')">
                        <img src="{{ asset('images/tutorial/01_web_daftar_member.png') }}" alt="Formulir Pendaftaran Member Web" class="w-full h-auto object-cover">
                        <div class="zoom-overlay">
                            <i class="ri-zoom-in-line text-3xl mb-1"></i>
                            <span>Klik untuk Perbesar (Zoom)</span>
                        </div>
                        <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                    </div>
                </div>

                <!-- STEP 2 WEB: KATALOG & PILIH KECAP 192GR BIJIAN -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 2 (WEB)
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Halaman: mywowin.com</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Pilih Produk Jatah: Kecap 192 Gram BIJIAN (Bukan Karton)</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Di halaman katalog beranda, temukan produk berlabel <strong>"BIJIAN (Pcs/Botol)"</strong>: <strong>Kecap Manis Wowin 192 Gram</strong>.
                        <span class="text-red-600 font-bold block mt-1">❌ JANGAN MEMILIH KEMASAN KARTON/DUS KARENA TIDAK BISA DI-REIMBURSE JATAH!</span>
                    </p>
                    <div class="zoomable-container w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/02_web_katalog_produk.png') }}', 'Katalog Web: Produk Kecap 192 Gram Satuan Bijian (Bukan Karton)')">
                        <img src="{{ asset('images/tutorial/02_web_katalog_produk.png') }}" alt="Katalog Produk Kecap 192gr Satuan Bijian Web" class="w-full h-auto object-cover">
                        <div class="zoom-overlay">
                            <i class="ri-zoom-in-line text-3xl mb-1"></i>
                            <span>Klik untuk Perbesar (Zoom)</span>
                        </div>
                        <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                    </div>
                </div>

                <!-- STEP 3 WEB: KERANJANG BELANJA (MIN 2, MAKS 4 BIJI) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 3 (WEB)
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Halaman: mywowin.com/carts</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Keranjang Belanja: Wajib Minimal 2 Biji & Maksimal 4 Biji</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Akses halaman Keranjang Belanja. Perhatikan tabel produk:
                    </p>
                    <div class="bg-red-50 border-l-4 border-red-500 rounded-r-2xl p-4 text-xs text-red-950 space-y-1">
                        <strong class="font-black text-sm text-red-900 block uppercase">
                            KETENTUAN KUANTITAS CHECKOUT BIJIAN:
                        </strong>
                        • Satuan produk wajib: <strong>BIJIAN (BOTOL)</strong> — bukan dus/karton.<br>
                        • Batas kuantitas checkout: <strong>MINIMAL 2 BIJI</strong> dan <strong>MAKSIMAL 4 BIJI</strong>.<br>
                        • Setelah kuantitas valid (2, 3, atau 4 botol), klik tombol hijau <strong>"Lanjut ke Checkout (CO)"</strong>.
                    </div>
                    <div class="zoomable-container w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/03_web_keranjang_belanja.png') }}', 'Keranjang Belanja Web: Validasi Kuantitas Bijian Min 2 Maks 4 Biji')">
                        <img src="{{ asset('images/tutorial/03_web_keranjang_belanja.png') }}" alt="Keranjang Belanja Web Kecap 192gr Satuan Bijian" class="w-full h-auto object-cover">
                        <div class="zoom-overlay">
                            <i class="ri-zoom-in-line text-3xl mb-1"></i>
                            <span>Klik untuk Perbesar (Zoom)</span>
                        </div>
                        <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                    </div>
                </div>

                <!-- STEP 4 WEB: RINGKASAN CHECKOUT (CO) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 4 (WEB)
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Halaman: mywowin.com/orders</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Ringkasan Checkout (CO) & Pembuatan Pesanan</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Halaman ini merinci detail penerima, total pembayaran jatah kecap (misal 2 biji x Rp 4.900 = Rp 9.800), serta subsidi ongkir gratis. Klik tombol hijau <strong>"Buat Pesanan & Terbitkan Nota"</strong>.
                    </p>
                    <div class="zoomable-container w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/04_web_ringkasan_checkout.png') }}', 'Halaman Ringkasan Checkout CO Jatah Kecap 192gr di Website')">
                        <img src="{{ asset('images/tutorial/04_web_ringkasan_checkout.png') }}" alt="Ringkasan Checkout Web Jatah Kecap 192gr" class="w-full h-auto object-cover">
                        <div class="zoom-overlay">
                            <i class="ri-zoom-in-line text-3xl mb-1"></i>
                            <span>Klik untuk Perbesar (Zoom)</span>
                        </div>
                        <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                    </div>
                </div>

                <!-- STEP 5 WEB: NOTA DIGITAL REIMBURSE PABRIK -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-extrabold">
                            LANGKAH 5 (WEB)
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Halaman: mywowin.com/trackings/nota/{kode}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Nota (Invoice) Resmi Terbit untuk Diklaim ke Pabrik</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Setelah pesanan selesai dibuat, sistem secara otomatis menampilkan <strong>Nota Pemesanan & Klaim Jatah Kecap</strong> dengan nomor invoice unik, rincian botol, dan cap sah PT. Wowin Purnomo Putera.
                    </p>
                    <div class="zoomable-container w-full border border-gray-200" @click="openModal('{{ asset('images/tutorial/05_web_nota_pembayaran.png') }}', 'Dokumen Nota / Invoice Sah untuk Diajukan Reimburse ke Bagian Keuangan Pabrik')">
                        <img src="{{ asset('images/tutorial/05_web_nota_pembayaran.png') }}" alt="Nota Sah Klaim Reimburse Pabrik" class="w-full h-auto object-cover">
                        <div class="zoom-overlay">
                            <i class="ri-zoom-in-line text-3xl mb-1"></i>
                            <span>Klik untuk Perbesar (Zoom)</span>
                        </div>
                        <div class="zoom-badge"><i class="ri-zoom-in-line"></i> Zoom</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- BAGIAN 3: PENJELASAN LENGKAP KLAIM REIMBURSE NOTA KE PABRIK (DI AKHIR) -->
        <!-- ========================================================================= -->
        <section id="reimburse-section" class="scroll-mt-6 mb-12">
            <div class="bg-gradient-to-br from-emerald-950 via-[#0A4A1A] to-gray-900 text-white rounded-3xl p-6 sm:p-10 shadow-2xl border-2 border-emerald-400/60 relative overflow-hidden">
                <div class="absolute -right-12 -top-12 opacity-10 pointer-events-none">
                    <i class="ri-file-invoice-dollar-line text-[240px]"></i>
                </div>

                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 bg-amber-400 text-gray-950 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider mb-4 shadow">
                        <i class="ri-alert-fill text-sm"></i> TAHAP PALING PENTING: PENCAIRAN REIMBURSE KE PABRIK
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white leading-tight">
                        Cara Klaim Nota (Invoice) ke Pabrik untuk di-Reimburse
                    </h2>

                    <p class="text-green-100 text-sm sm:text-base mt-3 max-w-3xl leading-relaxed">
                        Pemesanan <strong>Kecap Manis Wowin 192 Gram BIJIAN (2 s/d 4 biji)</strong> ini adalah program jatah resmi. 
                        <strong>Nota (Invoice)</strong> yang Anda terima setelah checkout adalah <strong>BUKTI SAH KLAIM REIMBURSEMENT</strong> untuk mendapatkan penggantian dana 100% dari pihak pabrik PT. Wowin Purnomo Putera.
                    </p>

                    <!-- 3 Langkah Pencairan Reimburse -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">
                        
                        <!-- Box 1 -->
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 flex flex-col justify-between">
                            <div>
                                <div class="w-10 h-10 rounded-xl bg-amber-400 text-gray-950 font-black flex items-center justify-center text-lg mb-3 shadow">
                                    1
                                </div>
                                <h4 class="font-extrabold text-base text-white mb-1.5">Unduh & Simpan Bukti Nota</h4>
                                <p class="text-xs text-green-100 leading-relaxed">
                                    Setelah pesanan berhasil dibuat, tekan tombol <strong>"Unduh Nota PDF"</strong> pada layar atau ambil tangkapan layar (screenshot) bukti nota tersebut secara jelas. Pastikan Nomor Invoice, Tanggal, dan Jumlah Biji terlihat jelas.
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-white/10 text-[11px] text-amber-300 font-bold flex items-center gap-1">
                                <i class="ri-file-pdf-line"></i> Simpan file PDF / Gambar Screenshot
                            </div>
                        </div>

                        <!-- Box 2 -->
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 flex flex-col justify-between">
                            <div>
                                <div class="w-10 h-10 rounded-xl bg-emerald-400 text-gray-950 font-black flex items-center justify-center text-lg mb-3 shadow">
                                    2
                                </div>
                                <h4 class="font-extrabold text-base text-white mb-1.5">Serahkan Nota ke Bagian Pabrik</h4>
                                <p class="text-xs text-green-100 leading-relaxed">
                                    Kirimkan nota digital Anda ke <strong>Admin Keuangan Pabrik</strong> melalui WhatsApp di nomor <strong>0812-106-600</strong>, atau serahkan langsung ke loket Administrasi Pabrik PT. Wowin Purnomo Putera (Trenggalek).
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-white/10 text-[11px] text-emerald-300 font-bold flex items-center gap-1">
                                <i class="ri-whatsapp-line"></i> Kirim ke WhatsApp Keuangan Pabrik
                            </div>
                        </div>

                        <!-- Box 3 -->
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 flex flex-col justify-between">
                            <div>
                                <div class="w-10 h-10 rounded-xl bg-white text-[#16782d] font-black flex items-center justify-center text-lg mb-3 shadow">
                                    3
                                </div>
                                <h4 class="font-extrabold text-base text-white mb-1.5">Pencairan Dana (Reimburse 100%)</h4>
                                <p class="text-xs text-green-100 leading-relaxed">
                                    Bagian keuangan pabrik memvalidasi nomor invoice dan kuota jatah (2 s/d 4 biji kecap 192gr). Dana pemesanan Anda langsung <strong>ditransfer kembali / dicairkan (reimburse)</strong> ke rekening Anda secara penuh tanpa potongan!
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-white/10 text-[11px] text-green-200 font-bold flex items-center gap-1">
                                <i class="ri-checkbox-circle-fill"></i> Dana Diganti Penuh 100% oleh Pabrik
                            </div>
                        </div>

                    </div>

                    <!-- Call To Action & Kontak Admin Klaim Pabrik -->
                    <div class="mt-8 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-emerald-500/30 flex items-center justify-center text-2xl text-amber-300">
                                <i class="ri-customer-service-2-fill"></i>
                            </div>
                            <div class="text-xs">
                                <span class="font-bold text-white block text-sm">Bagian Administrasi & Klaim Reimburse Pabrik:</span>
                                <span class="text-green-200">PT. Wowin Purnomo Putera &bull; Pogalan, Trenggalek</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <a href="https://wa.me/62812106600?text=Halo%20Admin%20Pabrik%20Wowin,%20saya%20ingin%20mengajukan%20reimburse%20nota%20klaim%20jatah%20kecap%20192gr%20bijian" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-emerald-600 text-white font-extrabold px-6 py-3 rounded-xl text-xs sm:text-sm shadow-lg transition">
                                <i class="ri-whatsapp-line text-lg"></i> Hubungi Admin Reimburse Pabrik (WhatsApp)
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- INFORMASI REKENING RESMI & PERUSAHAAN -->
        <!-- ========================================================================= -->
        <div class="bg-gray-900 text-white rounded-3xl p-6 md:p-8 shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div>
                    <span class="text-xs font-extrabold text-amber-400 uppercase tracking-widest block mb-1">Rekening Resmi Pembayaran Awal</span>
                    <h3 class="text-xl font-extrabold">Rekening Bank PT Wowin Purnomo Putera</h3>
                    <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                        Jika checkout memerlukan transaksi pembayaran awal sebelum di-reimburse, pastikan transfer hanya ditujukan ke rekening resmi perusahaan:
                    </p>
                    <div class="mt-4 space-y-2 text-xs">
                        <div class="bg-gray-800/80 p-3 rounded-xl border border-gray-700 flex justify-between items-center">
                            <div>
                                <span class="font-bold text-gray-200 block text-sm">BANK BCA: 0891234567</span>
                                <span class="text-[11px] text-gray-400">a.n PT WOWIN PURNOMO PUTERA</span>
                            </div>
                            <span class="text-[10px] bg-emerald-900/80 text-emerald-300 px-2.5 py-1 rounded font-bold">Rekening Sah</span>
                        </div>
                        <div class="bg-gray-800/80 p-3 rounded-xl border border-gray-700 flex justify-between items-center">
                            <div>
                                <span class="font-bold text-gray-200 block text-sm">BANK BRI: 0123-01-000456-53-0</span>
                                <span class="text-[11px] text-gray-400">a.n PT SANKE BERSINAR TERANG</span>
                            </div>
                            <span class="text-[10px] bg-emerald-900/80 text-emerald-300 px-2.5 py-1 rounded font-bold">Rekening Sah</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 space-y-4">
                    <h4 class="font-bold text-sm text-green-400 flex items-center gap-2">
                        <i class="ri-questionnaire-line text-lg"></i> Bantuan Klaim Jatah Kecap 192gr
                    </h4>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        Jika Anda membutuhkan panduan langsung saat memasukkan kuantitas 2-4 biji atau pertanyaan seputar pencairan reimbursement nota ke pabrik:
                    </p>
                    <div class="pt-1 flex flex-wrap gap-3">
                        <a href="https://wa.me/62812106600?text=Halo%20Admin%20Wowin,%20saya%20butuh%20bantuan%20klaim%20jatah%20kecap%20192gr" target="_blank" class="inline-flex items-center gap-2 bg-[#16782d] hover:bg-green-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow transition">
                            <i class="ri-whatsapp-line text-sm"></i> WhatsApp Support (0812-106-600)
                        </a>
                        <a href="{{ route('faq') }}" class="inline-flex items-center gap-1.5 border border-gray-600 hover:bg-gray-700 text-gray-200 px-4 py-2.5 rounded-xl text-xs transition">
                            Pusat Bantuan & FAQ
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- INTERACTIVE ZOOM LIGHTBOX MODAL (FULLSCREEN) -->
    <!-- ========================================================================= -->
    <div x-show="modalOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex flex-col bg-black/92 backdrop-blur-md select-none"
         style="display: none;">

        <!-- Top Action Bar -->
        <div class="w-full bg-black/60 px-4 py-3 flex items-center justify-between text-white border-b border-white/10 z-20">
            <div class="flex items-center space-x-3 min-w-0 pr-4">
                <span class="bg-[#16782d] text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Preview Detail</span>
                <h4 class="text-xs sm:text-sm font-semibold truncate text-gray-200" x-text="activeTitle"></h4>
            </div>

            <!-- Toolbar Controls -->
            <div class="flex items-center space-x-1.5 sm:space-x-2">
                <!-- Zoom Out -->
                <button @click="zoomOut()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-sm transition" title="Perkecil (-)">
                    <i class="ri-zoom-out-line"></i>
                </button>
                <!-- Zoom Level Display / Reset -->
                <button @click="resetZoom()" class="px-2.5 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-mono font-bold transition" title="Reset Ukuran (100%)">
                    <span x-text="Math.round(zoomLevel * 100) + '%'"></span>
                </button>
                <!-- Zoom In -->
                <button @click="zoomIn()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-sm transition" title="Perbesar (+)">
                    <i class="ri-zoom-in-line"></i>
                </button>
                <!-- Close Button -->
                <button @click="closeModal()" class="w-8 h-8 rounded-lg bg-red-600/85 hover:bg-red-600 flex items-center justify-center text-sm font-bold transition ml-2" title="Tutup (ESC)">
                    <i class="ri-close-line text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Zoomable Image Viewport -->
        <div class="flex-1 w-full h-full overflow-hidden flex items-center justify-center relative cursor-grab active:cursor-grabbing p-4"
             @wheel.prevent="handleWheel($event)"
             @mousedown="startPan($event)"
             @mousemove="pan($event)"
             @mouseup="endPan()"
             @mouseleave="endPan()"
             @touchstart="startTouch($event)"
             @touchmove="moveTouch($event)"
             @touchend="endTouch()">
            
            <img :src="activeSrc" 
                 :alt="activeTitle"
                 :style="`transform: translate(${panX}px, ${panY}px) scale(${zoomLevel}); transition: ${isDragging ? 'none' : 'transform 0.15s ease-out'};`"
                 class="max-h-[85vh] max-w-[90vw] object-contain select-none pointer-events-none rounded-lg shadow-2xl drop-shadow-2xl">
        </div>

        <!-- Bottom Hint -->
        <div class="w-full py-2 bg-black/60 text-center text-[11px] text-gray-400 border-t border-white/5 pointer-events-none">
            💡 Tips: Putar roda mouse untuk Zoom &bull; Klik & geser gambar untuk menggeser &bull; Tekan tombol <strong>ESC</strong> untuk menutup
        </div>

    </div>

</div>

<!-- Alpine Logic -->
<script>
function tutorialViewer() {
    return {
        currentTab: 'all',
        modalOpen: false,
        activeSrc: '',
        activeTitle: '',
        zoomLevel: 1.0,
        panX: 0,
        panY: 0,
        isDragging: false,
        startX: 0,
        startY: 0,

        openModal(src, title) {
            this.activeSrc = src;
            this.activeTitle = title || 'Screenshot Tampilan';
            this.zoomLevel = 1.0;
            this.panX = 0;
            this.panY = 0;
            this.modalOpen = true;
            document.body.style.overflow = 'hidden';
        },

        closeModal() {
            this.modalOpen = false;
            document.body.style.overflow = '';
        },

        zoomIn() {
            if (this.zoomLevel < 3.5) {
                this.zoomLevel = Math.min(3.5, parseFloat((this.zoomLevel + 0.3).toFixed(2)));
            }
        },

        zoomOut() {
            if (this.zoomLevel > 0.6) {
                this.zoomLevel = Math.max(0.6, parseFloat((this.zoomLevel - 0.3).toFixed(2)));
                if (this.zoomLevel <= 1.0) {
                    this.panX = 0;
                    this.panY = 0;
                }
            }
        },

        resetZoom() {
            this.zoomLevel = 1.0;
            this.panX = 0;
            this.panY = 0;
        },

        handleWheel(event) {
            if (event.deltaY < 0) {
                this.zoomIn();
            } else {
                this.zoomOut();
            }
        },

        startPan(event) {
            if (this.zoomLevel > 1.0) {
                this.isDragging = true;
                this.startX = event.clientX - this.panX;
                this.startY = event.clientY - this.panY;
            }
        },

        pan(event) {
            if (this.isDragging && this.zoomLevel > 1.0) {
                this.panX = event.clientX - this.startX;
                this.panY = event.clientY - this.startY;
            }
        },

        endPan() {
            this.isDragging = false;
        },

        touchDistance: 0,
        startTouch(e) {
            if (e.touches.length === 1 && this.zoomLevel > 1.0) {
                this.isDragging = true;
                this.startX = e.touches[0].clientX - this.panX;
                this.startY = e.touches[0].clientY - this.panY;
            } else if (e.touches.length === 2) {
                this.touchDistance = Math.hypot(
                    e.touches[0].clientX - e.touches[1].clientX,
                    e.touches[0].clientY - e.touches[1].clientY
                );
            }
        },
        moveTouch(e) {
            if (e.touches.length === 1 && this.isDragging && this.zoomLevel > 1.0) {
                this.panX = e.touches[0].clientX - this.startX;
                this.panY = e.touches[0].clientY - this.startY;
            } else if (e.touches.length === 2) {
                const newDist = Math.hypot(
                    e.touches[0].clientX - e.touches[1].clientX,
                    e.touches[0].clientY - e.touches[1].clientY
                );
                const diff = (newDist - this.touchDistance) / 200;
                this.zoomLevel = Math.min(3.5, Math.max(0.6, this.zoomLevel + diff));
                this.touchDistance = newDist;
            }
        },
        endTouch() {
            this.isDragging = false;
        }
    };
}
</script>
@endsection
