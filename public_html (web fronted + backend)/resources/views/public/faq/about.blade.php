
@php
    $aboutUrl = route('about');
    $aboutSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => url('/') . '/#organization',
                'name' => 'PT Wowin Purnomo Putera',
                'alternateName' => ['WOWIN FOOD', 'My Wowin', 'Kecap Wowin'],
                'url' => url('/'),
                'logo' => [
                    '@type' => 'ImageObject',
                    '@id' => url('/') . '/#logo',
                    'url' => asset('images/lg-h.png'),
                    'caption' => 'PT Wowin Purnomo Putera',
                ],
                'telephone' => '+62-812-1630-1220',
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'contactType' => 'customer service',
                        'telephone' => '+62-812-1630-1220',
                        'availableLanguage' => ['Indonesian'],
                    ],
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jl. Raya No.Km 07, Duwet, Ngetal, Pogalan',
                    'addressLocality' => 'Trenggalek',
                    'addressRegion' => 'Jawa Timur',
                    'postalCode' => '66371',
                    'addressCountry' => 'ID',
                ],
                'sameAs' => [
                    'https://wowinfood.co.id',
                    'https://www.instagram.com/wowinfood',
                    'https://www.tiktok.com/@wowinfood',
                    'https://shopee.co.id/wowinfood',
                    'https://play.google.com/store/apps/details?id=com.wowinfood.mywowin',
                ],
                'brand' => [
                    ['@type' => 'Brand', 'name' => 'Wowin', 'description' => 'Kecap manis premium dengan Garam Himalaya, ekstraksi kedelai hitam pilihan, dan gula merah kelapa asli.'],
                    ['@type' => 'Brand', 'name' => 'Rajaku', 'description' => 'Kecap manis kuliner ekstra gurih sari kedelai hitam pilihan serta Cuka Makan Rajaku untuk bakso, mie ayam, dan katering.'],
                    ['@type' => 'Brand', 'name' => 'Jangkar', 'description' => 'Kecap manis ekonomis berkualitas dengan efisiensi HPP tinggi untuk usaha kuliner harian.'],
                    ['@type' => 'Brand', 'name' => 'Cabe Tani', 'description' => 'Saus sambal gurih pedas kental untuk gorengan, bakso, cilok, fried chicken, dan usaha kuliner.'],
                    ['@type' => 'Brand', 'name' => 'Raja Tomat', 'description' => 'Saus tomat manis-asam segar seimbang untuk masakan keluarga dan katering.'],
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '/#website',
                'url' => url('/'),
                'name' => 'My Wowin',
                'publisher' => ['@id' => url('/') . '/#organization'],
                'inLanguage' => 'id-ID',
            ],
            [
                '@type' => 'AboutPage',
                '@id' => $aboutUrl . '#aboutpage',
                'url' => $aboutUrl,
                'name' => 'Tentang PT Wowin Purnomo Putera & Lini Merek Resmi - My Wowin',
                'description' => 'Profil resmi PT Wowin Purnomo Putera (WOWIN FOOD), produsen kecap manis Wowin Garam Himalaya, Rajaku, Jangkar, Saus Cabe Tani & Raja Tomat berstandar CPPOB, BPOM RI & Halal.',
                'isPartOf' => ['@id' => url('/') . '/#website'],
                'mainEntity' => ['@id' => url('/') . '/#organization'],
                'inLanguage' => 'id-ID',
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $aboutUrl . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => $aboutUrl],
                ],
            ],
        ],
    ];
@endphp

@extends('public.layouts.app')

@section('title', 'Tentang PT Wowin Purnomo Putera & Lini Merek Resmi - My Wowin')
@section('meta_description', 'Profil resmi PT Wowin Purnomo Putera (WOWIN FOOD), produsen kecap manis Wowin Garam Himalaya, Rajaku, Jangkar, Saus Cabe Tani & Raja Tomat berstandar CPPOB, BPOM RI & Halal.')
@section('canonical_url', $aboutUrl)

@section('structured_data')
    <script type="application/ld+json">
    {!! json_encode($aboutSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}
    </script>
@endsection

@section('head')
<link rel="icon" href="{{ asset('images/lg-h.png') }}" type="image/png"> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"> 
<script src="https://unpkg.com/alpinejs" defer></script> 
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"> 
<style> 
    body { 
        font-family: 'Roboto', sans-serif; 
    } 
</style> 
 
@endsection 
 
@section('content') 
<!-- Breadcrumb Navigation yang Lebih Elegan --> 
<div class="container mx-auto px-4 py-4"> 
    <div class="flex items-center space-x-2 bg-white px-4 py-2 rounded-lg shadow-md w-full max-w-7xl border-l-4 border-[#16782d]"> 
        <a href="/" class="text-gray-600 hover:text-[#16782d] font-medium transition-colors duration-300 flex items-center"> 
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"> 
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /> 
            </svg> 
            Beranda 
        </a> 
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"> 
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /> 
        </svg> 
        <span class="text-[#16782d] font-semibold flex items-center"> 
            Tentang Kami
        </span> 
    </div> 
</div> 

<!-- Hero Section with Animation -->
<div class="bg-[#0A5C36] text-white py-16 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center animate__animated animate__fadeIn">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang PT Wowin Purnomo Putera &amp; My Wowin</h1>
            <div class="w-24 h-1 bg-yellow-400 mx-auto mb-6"></div>
            <p class="text-lg max-w-2xl mx-auto">Produsen Kecap Manis &amp; Bumbu Masak Higienis Berstandar CPPOB, Berizin BPOM RI &amp; Bersertifikat Halal dari Trenggalek, Jawa Timur</p>
        </div>
    </div>
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-full h-full">
        <div class="absolute top-10 left-10 w-16 h-16 rounded-full bg-[#FFD700] opacity-20 animate__animated animate__pulse animate__infinite"></div>
        <div class="absolute bottom-10 right-10 w-24 h-24 rounded-full bg-[#D32F2F] opacity-10 animate__animated animate__pulse animate__infinite animate__delay-1s"></div>
    </div>
</div>

<!-- Profil Produsen & Lini Merek Resmi -->
<section class="container mx-auto px-4 pt-10 max-w-5xl">
    <div class="bg-white rounded-2xl shadow-md border border-green-100 p-6 md:p-8">
        <h2 class="text-2xl md:text-3xl font-bold text-[#0A5C36] mb-3">Profil Produsen &amp; Lini Merek Resmi PT Wowin Purnomo Putera</h2>
        <p class="text-gray-700 text-sm md:text-base leading-relaxed mb-5">
            <strong>PT Wowin Purnomo Putera</strong> (WOWIN FOOD) mengoperasikan fasilitas produksi bumbu masak di Jl. Raya No.Km 07, Duwet, Ngetal, Pogalan, Kabupaten Trenggalek, Jawa Timur 66371. Seluruh proses manufaktur dijalankan secara higienis berstandar <strong>CPPOB</strong> (Cara Produksi Pangan Olahan yang Baik) dengan bahan baku pilihan berupa ekstraksi kedelai hitam pilihan, gula merah kelapa asli, serta formulasi <strong>Garam Himalaya</strong> pada lini produk unggulan Wowin, dan telah terdaftar resmi di <strong>BPOM RI</strong> serta bersertifikat <strong>Halal</strong>.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-green-50/70 border border-green-200 rounded-xl p-4">
                <h3 class="font-bold text-[#0A5C36] text-base mb-2">5 Lini Merek Resmi</h3>
                <ul class="text-sm text-gray-700 space-y-1.5 list-disc list-inside">
                    <li><strong>Wowin</strong>: Kecap manis premium dengan Garam Himalaya, kedelai hitam pilihan, dan gula merah kelapa asli.</li>
                    <li><strong>Rajaku</strong>: Kecap manis kuliner ekstra gurih sari kedelai hitam pilihan serta Cuka Makan Rajaku.</li>
                    <li><strong>Jangkar</strong>: Kecap manis ekonomis berkualitas dengan efisiensi HPP untuk usaha kuliner harian.</li>
                    <li><strong>Cabe Tani</strong>: Saus sambal gurih pedas kental pendamping gorengan, bakso, cilok, dan fried chicken.</li>
                    <li><strong>Raja Tomat</strong>: Saus tomat manis-asam segar seimbang untuk masakan keluarga dan katering.</li>
                </ul>
            </div>
            <div class="bg-amber-50/70 border border-amber-200 rounded-xl p-4">
                <h3 class="font-bold text-[#0A5C36] text-base mb-2">Ragam Kemasan Rumah Tangga hingga Usaha</h3>
                <ul class="text-sm text-gray-700 space-y-1.5 list-disc list-inside">
                    <li><strong>Rumah Tangga &amp; Eceran</strong>: Botol cuka 150ml, botol kaca 192g &amp; 380g, botol plastik 500ml &amp; 625ml, dan pouch 600g.</li>
                    <li><strong>Grosir, Katering, UMKM &amp; HoReCa</strong>: Kemasan karton grosir serta jerigen <strong>6,2 kg (6.200 ml)</strong> dan <strong>26 kg (26.000 ml)</strong>.</li>
                    <li><strong>Saluran Resmi</strong>: Pemesanan langsung melalui <a href="{{ route('products') }}" class="text-[#16782d] font-semibold underline">katalog My Wowin</a> atau aplikasi My Wowin di Google Play Store.</li>
                </ul>
            </div>
        </div>
    </div>
</section>


<br>
<br>
<div class="flex justify-center">
    <div class="grid md:grid-cols-2 gap-6 w-full max-w-5xl px-4">
      @foreach (['visi' => 'Visi', 'misi' => 'Misi'] as $img => $title)
        <div class="relative group h-[400px] rounded-2xl overflow-hidden shadow-xl">
          
          <!-- Background Miring Dekoratif -->
          <div class="absolute inset-0 z-[-1] transform rotate-3 scale-110 bg-[#00ede6] transition-transform duration-500 group-hover:rotate-6 group-hover:scale-125 origin-bottom-left rounded-2xl"></div>
  
          <!-- Gambar Utama -->
          <img src="{{ asset('images/' . $img . '.jpg') }}" alt="{{ $title }} MyWowin"
            class="absolute inset-0 w-full h-full object-cover z-10 transition-transform duration-700 group-hover:scale-105" />
  
          <!-- Konten Glassmorphism -->
          <div class="absolute bottom-0 left-0 right-0 p-4 backdrop-blur-md bg-white/10 text-white text-sm z-20">
            <h3 class="text-lg md:text-xl font-bold mb-1 text-[#FFFF00]">{{ $title }}</h3>
  
            @if ($title === 'Visi')
              <p class="mb-2">
                Menjadi inovasi dalam ekosistem pangan yang berkelanjutan dan memberikan dampak positif bagi Indonesia.
              </p>
              <div x-data="{ expanded: false }">
                <div x-show="expanded" class="space-y-2 animate__animated animate__fadeIn text-xs">
                  <p>MyWowin berkomitmen menciptakan masa depan pangan lebih baik melalui pendekatan holistik...</p>
                  <p>Kami membayangkan dunia dengan akses pangan berkualitas tinggi...</p>
                  <p>Menerapkan prinsip ekonomi sirkular dan praktik regeneratif...</p>
                </div>
                <button 
                  @click="expanded = !expanded" 
                  class="mt-2 text-[#FFFF00] font-semibold hover:underline flex items-center"
                >
                  <span x-text="expanded ? 'Lihat Lebih Sedikit' : 'Lihat Lebih Banyak'" class="text-sm text-[#FFFF00]"></span>
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
              </div>
            @else
              <p class="mb-2">
                Mengembangkan solusi pangan yang inovatif dan berkelanjutan melalui integrasi teknologi, kemitraan strategis...
              </p>
              <div x-data="{ expanded: false }">
                <div x-show="expanded" class="space-y-2 animate__animated animate__fadeIn text-xs">
                  <ul class="list-inside list-decimal space-y-1">
                    <li>Membangun platform teknologi pangan terintegrasi.</li>
                    <li>Pengembangan produk pangan bernutrisi tinggi.</li>
                    <li>Memberdayakan petani lokal melalui pelatihan.</li>
                    <li>Praktik ramah lingkungan dan berkelanjutan.</li>
                    <li>Edukasi masyarakat terkait pangan bertanggung jawab.</li>
                  </ul>
                  <p>Komitmen kami untuk terus berinovasi dalam setiap langkah.</p>
                </div>
                <button 
                  @click="expanded = !expanded" 
                  class="mt-2 text-[#FFFF00] font-semibold hover:underline flex items-center"
                >
                  <span x-text="expanded ? 'Lihat Lebih Sedikit' : 'Lihat Lebih Banyak'" class="text-sm text-[#FFFF00]"></span>
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
              </div>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
  
  

<br>
<br>
<!-- Nilai-nilai Perusahaan -->
<div class="py-16 bg-[#0A5C36] text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-2">Nilai-nilai Kami</h2>
            <div class="w-20 h-1 bg-[#FFD700] mx-auto mb-4"></div>
            <p class="max-w-2xl mx-auto opacity-80">Prinsip yang memandu setiap langkah dan keputusan MyWowin</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Nilai 1 -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
                <div class="h-14 w-14 rounded-full bg-[#FFD700] flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#0A5C36]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Integritas</h3>
                <p>Kami menjalankan bisnis dengan standar etika tertinggi, menjunjung transparansi dan kejujuran dalam setiap aspek operasional.</p>
            </div>
            
            <!-- Nilai 2 -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
                <div class="h-14 w-14 rounded-full bg-[#FFD700] flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#0A5C36]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Inovasi</h3>
                <p>Terus berusaha mencari solusi kreatif dan teknologi terdepan untuk menghadapi tantangan dalam industri pangan.</p>
            </div>
            
            <!-- Nilai 3 -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
                <div class="h-14 w-14 rounded-full bg-[#D32F2F] flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Keberlanjutan</h3>
                <p>Berkomitmen untuk meminimalkan dampak lingkungan dan memaksimalkan dampak sosial positif dalam semua kegiatan kami.</p>
            </div>
        </div>
    </div>
</div>
 @endsection
        