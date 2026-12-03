<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPabrikProdusenKecapKedelaiHitamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Pabrik Produsen Kecap Kedelai Hitam Kualitas Terbaik';
        $slug = 'pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik';

        $fotoArtikel = [
            'foto_artikel/cover-pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik.jpg',
            'foto_artikel/bahan-baku-fermentasi-kecap-kedelai-hitam-wowin.jpg',
            'foto_artikel/aplikasi-kuliner-kecap-kedelai-hitam-kualitas-terbaik.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menemukan pabrik produsen kecap kedelai hitam kualitas terbaik merupakan kunci utama bagi para distributor sembako, pengelola jaringan restoran, pengusaha katering, hingga pelaku UMKM kuliner nusantara yang mengutamakan keaslian rasa gurih umami dan warna karamel alami pada setiap hidangannya. Sejak puluhan tahun silam, rahasia kelezatan masakan tradisional Indonesia seperti sate bakar, semur daging, nasi goreng, hingga ayam bakar terletak pada proses fermentasi biji kedelai hitam pilihan yang dipadukan bersama gula kelapa murni dan rempah-rempah aromatik.</p>

<p>Sebagai perusahaan manufaktur bumbu masak nasional yang berdiri sejak tahun 1995 di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera berkomitmen menjaga warisan cita rasa autentik tersebut melalui teknologi pengolahan modern yang higienis. Seluruh lini produk kami—mulai dari merek Wowin Garam Himalaya, Rajaku Premium Gold, hingga Jangkar Merah—telah mengantongi izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta sertifikasi <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>. Dengan pengawasan laboratorium mutu yang ketat di setiap batch pemasakan, kami memastikan konsumen rumah tangga maupun mitra bisnis B2B memperoleh pasokan bumbu berstandar tinggi secara konsisten sepanjang tahun.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Panduan Lengkap Mengenal Standar Manufaktur &amp; Kemitraan (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-fermentasi-kedelai-hitam" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Memilih Pabrik Produsen Kecap Kedelai Hitam Kualitas Terbaik Sangat Penting?</a></li>
        <li><a href="#enam-standar-produksi-pt-wowin" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 6 Standar Manufaktur PT Wowin Purnomo Putera dalam Mengolah Biji Pilihan</a></li>
        <li><a href="#katalog-produk-resmi-wowin-food" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Katalog Lini Produk Unggulan: Wowin Garam Himalaya, Rajaku, &amp; Jangkar Merah</a></li>
        <li><a href="#tabel-perbandingan-varian-dan-kemasan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan Karakteristik Varian &amp; Kemasan untuk Segmen Ritel hingga HoReCa</a></li>
        <li><a href="#simulasi-keuntungan-agen-dan-kuliner" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Efisiensi HPP Usaha Kuliner &amp; Potensi Margin Agen Distribusi</a></li>
        <li><a href="#prosedur-pemesanan-grosir-dan-mitra" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Panduan Cara Pemesanan Grosir &amp; Pendaftaran Mitra VIP Resmi</a></li>
        <li><a href="#faq-seputar-produk-dan-distribusi" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Proses Produksi &amp; Pengadaan Grosir (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-resmi" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan &amp; Saluran Konsultasi Kemitraan via WhatsApp Resmi</a></li>
    </ul>
</div>

<h2 id="keunggulan-fermentasi-kedelai-hitam">Mengapa Memilih Pabrik Produsen Kecap Kedelai Hitam Kualitas Terbaik Sangat Penting?</h2>

<p>Dalam dunia tata boga dan industri pengolahan pangan, bahan baku utama sangat menentukan karakter akhir sebuah bumbu. Biji varietas hitam dikenal memiliki kandungan antosianin alami pada kulit arinya serta profil asam amino glutamat yang tinggi ketika melalui tahapan fermentasi kapang (koji) dan perendaman larutan garam (moromi) secara tepat. Proses biologis alami inilah yang menghasilkan warna cokelat kehitaman yang berkilau, aroma harum yang khas, serta rasa gurih mendalam tanpa perlu bergantung pada pewarna karamel sintetis berlebihan.</p>

<p>Bermitra langsung dengan pabrik produsen kecap kedelai hitam kualitas terbaik memberikan kepastian bahwa setiap tetes bumbu yang digunakan di dapur restoran maupun yang dijual kembali di etalase toko grosir berasal dari proses ekstraksi sari murni. Selain lebih sehat bagi tubuh karena menggunakan bahan baku pilihan berkualitas dan nol persen kolesterol, daya rekat (viskositas) bumbu saat dipanaskan di atas bara arang maupun wajan penggorengan jauh lebih stabil dan tidak meninggalkan rasa pahit.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/cover-pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="enam-standar-produksi-pt-wowin">6 Standar Manufaktur PT Wowin Purnomo Putera dalam Mengolah Biji Pilihan</h2>

<p>Untuk mempertahankan reputasi sebagai pabrik produsen kecap kedelai hitam kualitas terbaik di tanah air, PT Wowin Purnomo Putera menerapkan enam tahapan kendali mutu terintegrasi dari hulu hingga hilir:</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">1. Sortasi Ketat Biji Utuh Pilihan &amp; Proses Fermentasi Alami</h3>
<p>Setiap pengiriman bahan baku melewati tahap penyortiran fisik dan uji kelembapan di gudang penerimaan. Hanya biji yang utuh, padat bernas, dan bebas dari kontaminasi benda asing yang masuk ke ruang fermentasi berstandar higienis guna menghasilkan ekstrak sari beraroma kaya.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">2. Perpaduan Gula Kelapa Murni &amp; Inovasi Garam Himalaya Kaya Mineral</h3>
<p>Ekstrak hasil fermentasi dimasak perlahan bersama gula kelapa (gula merah) murni pilihan dari petani lokal. Khusus pada lini unggulan Wowin, kami memelopori penggunaan kristal garam Himalaya merah muda yang kaya akan 84 jenis mineral alami, menciptakan perpaduan rasa manis-gurih yang lembut dan ramah bagi kesehatan keluarga.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">3. Kandungan Sari Ekstrak Tinggi hingga 22% pada Lini Premium</h3>
<p>Berbeda dengan produk ekonomis biasa yang encer dan dominan air gula, formulasi kami—terutama pada lini Rajaku Premium Gold—memiliki kandungan sari kacang hingga 22%. Tingginya persentase ekstrak ini membuat masakan langsung terasa gurih mantap meskipun hanya menggunakan takaran sedikit.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">4. Fasilitas Pemasakan Modern Berstandar CPPOB, BPOM RI, &amp; Halal</h3>
<p>Seluruh tangki pemasakan, pipa distribusi cairan, hingga mesin pengisian botol otomatis (automatic filling line) menggunakan material stainless steel food-grade yang disterilisasi secara berkala. Seluruh produk memiliki nomor izin edar BPOM RI MD dan sertifikat Halal yang sah.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">5. Inovasi Kemasan Lengkap: Botol Kaca, Pouch Autolock, Botol PET, &amp; Jerigen</h3>
<p>Kami merancang opsi kemasan yang menjawab seluruh segmen pasar: kemasan Pouch 600 gram dengan teknologi tutup Autolock anti-tumpah, botol kaca meja 192 gram dan 380 gram yang elegan, botol plastik PET 500 ml dan 625 ml, hingga jerigen komersial 6,2 kg dan 26 kg.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">6. Distribusi Langsung Harga Tangan Pertama via Ekosistem Digital My Wowin</h3>
<p>Melalui integrasi sistem pemesanan online dan jaringan kantor cabang di berbagai wilayah, agen sembako, reseller, maupun pengelola dapur katering dapat memesan stok langsung dengan harga kontrak tangan pertama yang transparan.</p>

<h2 id="katalog-produk-resmi-wowin-food">Katalog Lini Produk Unggulan: Wowin Garam Himalaya, Rajaku, &amp; Jangkar Merah</h2>

<p>Sebagai wujud komitmen kami dalam melayani beragam preferensi kuliner masyarakat, berikut adalah rangkaian produk resmi yang dapat Anda pesan secara eceran maupun partai karton grosir:</p>

<ul class="list-disc pl-6 space-y-2 text-gray-700 my-4">
    <li><strong>Lini Unggulan Garam Himalaya (Wowin):</strong> Pelopor inovasi bumbu masak dengan garam Himalaya kaya mineral dan gula kelapa murni, tersedia dalam <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a>, <a href="/products/51" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 192 Gram</a>, <a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a>, serta kemasan curah <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen 6,2 Kg</a> dan <a href="/products/17" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen Jumbo 26 Kg</a>.</li>
    <li><strong>Lini Ekstra Gurih 22% Ekstrak Sari (Rajaku):</strong> Pilihan utama koki restoran dan pedagang kuliner profesional melalui <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, <a href="/products/23" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 6,2 Kg</a>, dan <a href="/products/24" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 26 Kg</a>.</li>
    <li><strong>Lini Karamelisasi Pekat &amp; Ekonomis (Jangkar):</strong> Sangat populer untuk bakaran sate, ayam bakar, nasi goreng, dan semur melalui <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a>, <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 6.200 ml</a>, serta <a href="/products/46" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 26 Kg</a>.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/bahan-baku-fermentasi-kecap-kedelai-hitam-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tabel-perbandingan-varian-dan-kemasan">Tabel Perbandingan Karakteristik Varian &amp; Kemasan untuk Segmen Ritel hingga HoReCa</h2>

<p>Untuk memudahkan Anda memilih lini produk yang paling sesuai dengan target konsumen toko maupun kebutuhan resep dapur komersial Anda, simak tabel perbandingan berikut:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-emerald-900 text-white">
            <tr>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Merek Resmi</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Komposisi &amp; Keunggulan Utama</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Pilihan Ukuran Kemasan</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Rekomendasi Segmen Pasar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Wowin</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Gula kelapa murni + Garam Himalaya kaya mineral alami</td>
                <td class="py-3 px-4 border border-gray-300">Botol Kaca 192g &amp; 380g, Botol 625ml, Pouch 600g, Jerigen 6,2 Kg &amp; 26 Kg</td>
                <td class="py-3 px-4 border border-gray-300">Keluarga modern, toko sembako, hotel, &amp; katering sehat</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Rajaku</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Kandungan 22% sari ekstrak pilihan, gurih umami ekstra pekat</td>
                <td class="py-3 px-4 border border-gray-300">Botol PET 500 ml, Pouch 600g, Jerigen 6,2 Kg &amp; 26 Kg</td>
                <td class="py-3 px-4 border border-gray-300">Restoran, kedai bakso/mi ayam, central kitchen, &amp; grosir</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Jangkar</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Tekstur kental legendaris, warna cokelat keemasan, tahan panas bara</td>
                <td class="py-3 px-4 border border-gray-300">Botol PET 200ml, 250ml, 500ml, Pouch, Jerigen 6,2 Kg &amp; 26 Kg</td>
                <td class="py-3 px-4 border border-gray-300">Pedagang sate, nasi goreng, ayam bakar, warteg, &amp; angkringan</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-keuntungan-agen-dan-kuliner">Simulasi Efisiensi HPP Usaha Kuliner &amp; Potensi Margin Agen Distribusi</h2>

<p>Mengandalkan pasokan langsung dari pabrik produsen kecap kedelai hitam kualitas terbaik memberikan keuntungan finansial yang nyata bagi pelaku bisnis di sektor hilir:</p>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 my-6">
    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
        <i class="fas fa-chart-pie text-emerald-600"></i> Analisis Nilai Tambah Ekonomi bagi Mitra Kuliner &amp; Toko Grosir
    </h3>
    <ul class="space-y-2 text-sm text-gray-700">
        <li><strong>Volume Serapan Rutin Bulanan:</strong> Sebuah usaha rumah makan sate/ayam bakar atau katering dengan produksi 300 porsi per hari membutuhkan sekitar 8 hingga 12 unit jerigen ukuran 6,2 kg setiap bulan.</li>
        <li><strong>Efisiensi Biaya Pengadaan Langsung:</strong> Karena kepekatan ekstrak sari yang tinggi, juru masak dapat menghemat volume pemakaian bumbu hingga 15%–20% per porsi tanpa mengurangi kelezatan warna dan rasa masakan.</li>
        <li><strong>Konsistensi Rasa &amp; Daya Lekat Bumbu:</strong> Bumbu meresap sempurna ke dalam serat daging saat dimarinasi dan menghasilkan kilau karamel yang menggugah selera, meningkatkan nilai jual hidangan di mata pelanggan.</li>
        <li><strong>Akumulasi Margin &amp; Poin Loyalitas:</strong> Bagi agen sembako dan reseller yang menyuplai warung kelontong serta pedagang kaki lima, selisih harga modal karton/bundling ditambah perolehan poin reward Mitra VIP mampu menghasilkan tambahan laba bersih jutaan rupiah setiap bulan.</li>
    </ul>
</div>

<p>Baca juga panduan mendalam mengenai inovasi bumbu sehat pada artikel <a href="/artikels/keunggulan-kecap-manis-wowin-garam-himalaya-dibanding-kecap-biasa" class="text-emerald-600 underline font-medium">Keunggulan Kecap Manis Wowin Garam Himalaya Dibanding Kecap Biasa</a> serta informasi pengadaan industri di <a href="/artikels/pabrik-kecap-manis-terpercaya-untuk-kebutuhan-industri" class="text-emerald-600 underline font-medium">Pabrik Kecap Manis Terpercaya untuk Kebutuhan Industri</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/aplikasi-kuliner-kecap-kedelai-hitam-kualitas-terbaik.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="prosedur-pemesanan-grosir-dan-mitra">Panduan Cara Pemesanan Grosir &amp; Pendaftaran Mitra VIP Resmi</h2>

<p>Untuk memulai kerja sama pengadaan stok langsung dari PT Wowin Purnomo Putera sebagai pabrik produsen kecap kedelai hitam kualitas terbaik, Anda dapat mengikuti empat langkah praktis berikut:</p>

<ol class="list-decimal pl-6 space-y-3 text-gray-700 my-4">
    <li><strong>Konsultasi Varian &amp; Kuota Pengiriman:</strong> Hubungi tim layanan kemitraan dan grosir kami melalui WhatsApp resmi untuk menginformasikan jenis produk (Wowin, Rajaku, atau Jangkar) serta jumlah pesanan Anda.</li>
    <li><strong>Akses Katalog Harga Tangan Pertama:</strong> Tim kami akan memberikan rincian harga grosir per karton, harga jerigen komersial, serta penawaran paket bundling hemat yang sedang berlangsung.</li>
    <li><strong>Registrasi Keanggotaan Mitra VIP:</strong> Buat akun di website atau aplikasi My Wowin dan ajukan verifikasi toko untuk menikmati diskon tier agen, pendampingan sales wilayah, serta pengumpulan poin reward otomatis.</li>
    <li><strong>Distribusi Armada Cabang &amp; Ekspedisi:</strong> Pesanan Anda segera diproses dari gudang distribusi terdekat dengan pengemasan standar keamanan tinggi hingga tiba tepat waktu di alamat tujuan.</li>
</ol>

<h2 id="faq-seputar-produk-dan-distribusi">Tanya Jawab Seputar Proses Produksi &amp; Pengadaan Grosir (FAQ)</h2>

<div class="space-y-4 my-6">
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">1. Apa yang membedakan hasil olahan PT Wowin Purnomo Putera dibandingkan produk sejenis di pasaran?</h3>
        <p class="text-sm text-gray-600">Produk kami diolah dari fermentasi biji pilihan yang dipadukan dengan gula kelapa murni dan rempah alami. Khusus lini Wowin, kami menggunakan garam Himalaya kaya mineral yang menghasilkan cita rasa manis-gurih yang lembut dan khas.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">2. Apakah seluruh varian produk sudah terdaftar resmi di BPOM dan Halal?</h3>
        <p class="text-sm text-gray-600">Ya, seluruh lini produk dari kemasan botol kaca 192g, pouch 600g, botol plastik 500ml, hingga jerigen 26 kg telah memiliki izin edar resmi BPOM RI MD dan sertifikasi Halal yang sah.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">3. Varian mana yang paling direkomendasikan untuk usaha sate bakar, ayam bakar, dan nasi goreng?</h3>
        <p class="text-sm text-gray-600">Untuk bakaran dan nasi goreng yang membutuhkan warna karamel pekat serta aroma kedelai kuat, kami sangat merekomendasikan Rajaku Premium Gold (22% ekstrak sari) serta KM Jangkar Merah yang tersedia dalam kemasan botol 500 ml maupun jerigen 6,2 kg dan 26 kg.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">4. Bagaimana cara memesan untuk toko grosir sembako atau katering di luar kota?</h3>
        <p class="text-sm text-gray-600">Anda dapat langsung memesan melalui katalog online di website My Wowin atau menghubungi admin WhatsApp resmi kami di 0851-4770-4793 untuk dikoordinasikan pengirimannya melalui kantor cabang atau ekspedisi kargo rekanan.</p>
    </div>
</div>

<h2 id="kesimpulan-dan-kontak-resmi">Kesimpulan &amp; Saluran Konsultasi Kemitraan via WhatsApp Resmi</h2>

<p>Memilih pasokan langsung dari pabrik produsen kecap kedelai hitam kualitas terbaik adalah keputusan tepat untuk menjamin kelezatan hidangan kuliner sekaligus memaksimalkan keuntungan bisnis distribusi sembako Anda. Dengan pengalaman manufaktur sejak 1995, jaminan legalitas BPOM dan Halal, kemurnian bahan baku gula kelapa serta garam Himalaya, hingga ketersediaan kemasan ritel dan jerigen yang lengkap, PT Wowin Purnomo Putera siap menjadi mitra rantai pasok terpercaya Anda di seluruh Indonesia.</p>

<p>Segera pesan lini unggulan <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a>, <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, dan <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a> sekarang juga. Hubungi tim kemitraan kami melalui tombol WhatsApp di bawah ini untuk mendapatkan penawaran harga grosir terbaik hari ini!</p>

<div class="my-8 p-6 bg-gradient-to-r from-emerald-800 to-teal-900 rounded-2xl text-white shadow-xl">
    <div class="max-w-2xl mx-auto text-center space-y-4">
        <span class="inline-block px-3 py-1 bg-emerald-700/80 rounded-full text-xs font-semibold tracking-wider uppercase border border-emerald-500/50">
            Layanan Distribusi Resmi &amp; Kemitraan Grosir PT Wowin Purnomo Putera
        </span>
        <h3 class="text-xl md:text-2xl font-bold tracking-tight">
            Ingin Pesan Stok Grosir &amp; Dapatkan Harga Tangan Pertama Sekarang?
        </h3>
        <p class="text-sm text-emerald-100 leading-relaxed">
            Konsultasikan kebutuhan pasokan toko sembako, keagenan wilayah, jaringan rumah makan, atau dapur katering Anda bersama tim resmi kami. Dapatkan katalog harga grosir dan fasilitas Mitra VIP.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6285147704793?text=Halo%20Admin%20Wowin%2C%20saya%20ingin%20berkonsultasi%20dan%20memesan%20produk%20kecap%20kedelai%20hitam%20langsung%20dari%20pabrik.%20Mohon%20informasi%20katalog%20dan%20daftar%20harga%20grosirnya." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition duration-200 shadow-lg shadow-emerald-900/40">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>Hubungi Tim Resmi via WhatsApp (0851-4770-4793)</span>
            </a>
            <a href="/products" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-xl border border-white/20 transition duration-200">
                <span>Eksplorasi Katalog Produk Lengkap</span>
            </a>
        </div>
    </div>
</div>'
            ]
        ];

        Artikel::updateOrCreate(
            ['slug' => $slug],
            [
                'user_id' => $userId,
                'judul' => $judul,
                'slug' => $slug,
                'isi' => $kontenBlok,
                'foto_artikel' => $fotoArtikel,
            ]
        );

        $this->command->info("Artikel '{$judul}' berhasil di-seed!");
    }
}
