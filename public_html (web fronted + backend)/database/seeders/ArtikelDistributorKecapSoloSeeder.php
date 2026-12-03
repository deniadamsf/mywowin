<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelDistributorKecapSoloSeeder extends Seeder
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

        $judul = 'Distributor Kecap Manis Resmi di Solo & Sekitarnya';
        $slug = 'distributor-kecap-manis-resmi-di-solo-sekitarnya';

        $fotoArtikel = [
            'foto_artikel/cover-distributor-kecap-manis-resmi-di-solo-sekitarnya.jpg',
            'foto_artikel/gudang-distribusi-kecap-manis-resmi-solo-raya.jpg',
            'foto_artikel/kuliner-khas-solo-bumbu-kecap-manis-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menemukan mitra distributor kecap manis resmi di solo & sekitarnya yang tepercaya dan konsisten menjadi kebutuhan mendasar bagi para pelaku usaha kuliner di wilayah Solo Raya. Kawasan Surakarta dan daerah penyangganya sejak lama dikenal sebagai episentrum wisata kuliner Jawa Tengah dengan warisan hidangan legendaris yang sangat mengandalkan cita rasa manis gurih khas kecap tradisional.</p>

<p>Mulai dari warung sate kambing legendaris, tongseng, tengkleng rica, selat solo, gudeg solo, mie ayam gerobak, hingga pengusaha katering hajatan pernikahan berskala ribuan porsi, keberadaan pasokan kecap manis bermutu tinggi adalah nyawa utama dapur. Keterlambatan pengiriman bahan baku atau fluktuasi harga bumbu eceran yang tidak menentu kerap menjadi kendala serius yang menggerus profitabilitas pengusaha kuliner lokal.</p>

<p>Menjawab tantangan tersebut, <strong>PT Wowin Purnomo Putera</strong> menghadirkan jaringan distribusi terpadu dan keagenan resmi untuk kawasan Solo Raya. Seluruh lini produk bumbu kami, termasuk varian unggulan Kecap Manis Wowin bergaram Himalaya murni, telah resmi terdaftar di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, memberikan kepastian legalitas, pasokan stabil, dan harga pabrik tangan pertama.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Distribusi (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-distributor-resmi-solo" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keunggulan Bermitra dengan Distributor Kecap Manis Resmi di Solo & Sekitarnya</a></li>
        <li><a href="#katalog-produk-kuliner-solo" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Katalog Produk Kecap Manis Wowin untuk Segmen Usaha Kuliner Solo Raya</a></li>
        <li><a href="#tabel-komparasi-suplai-solo" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Komparasi: Pasokan Distributor Resmi vs Pembelian Eceran Pasar</a></li>
        <li><a href="#cakupan-wilayah-solo-raya" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Cakupan Area Layanan Distributor Kecap Manis Resmi di Solo & Sekitarnya</a></li>
        <li><a href="#panduan-kerjasama-keagenan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Panduan Kerjasama, Skema Grosir, dan Cara Menjadi Agen Resmi</a></li>
        <li><a href="#faq-distribusi-solo" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Populer Seputar Distributor Kecap Manis di Solo (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-agen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Kontak Resmi Layanan Distribusi Solo Raya</a></li>
    </ul>
</div>

<h2 id="keunggulan-distributor-resmi-solo">Keunggulan Bermitra dengan Distributor Kecap Manis Resmi di Solo & Sekitarnya</h2>

<p>Memilih jalur pasokan melalui distributor kecap manis resmi di solo & sekitarnya memberikan rasa aman dan stabilitas operasional yang tidak didapatkan dari pasar perantara biasa. Berikut pilar manfaat utama yang dinikmati oleh para mitra usaha:</p>

<ul>
    <li><strong>Akses Langsung Harga Pabrik Tangan Pertama:</strong> Memangkas rantai perantara grosir bertingkat, sehingga para pedagang dan pemilik restoran mendapatkan harga modal (HPP) paling efisien.</li>
    <li><strong>Karakteristik Rasa Cocok untuk Karakter Lidah Solo:</strong> Kecap Wowin memiliki kekentalan alami dari karamelisasi nira kelapa murni, menghasilkan rasa manis legit mendalam dan gurih yang tidak pahit saat terkena bara arang sate.</li>
    <li><strong>Jaminan Pasokan Kontinu Tanpa Putus:</strong> Stok selalu tersedia di fasilitas pergudangan regional, memastikan dapur Anda tetap berproduksi optimal meski di musim puncak liburan wisata (*peak season*).</li>
    <li><strong>Formula Lebih Sehat dengan Garam Himalaya:</strong> Menjadi nilai jual tambahan (*unique selling point*) bagi restoran yang mengusung menu higienis, bersih, dan ramah kesehatan keluarga.</li>
    <li><strong>Dukungan Pengiriman Terjadwal:</strong> Armada logistik siap mengantarkan pesanan kartonan maupun jerigen langsung ke pintu dapur atau gudang usaha Anda.</li>
</ul>

<h2 id="katalog-produk-kuliner-solo">Katalog Produk Kecap Manis Wowin untuk Segmen Usaha Kuliner Solo Raya</h2>

<p>PT Wowin Purnomo Putera menyediakan beragam varian kemasan yang dirancang spesifik untuk mendukung dinamika dapur komersial maupun retail sembako di Solo:</p>

<h3 id="varian-jerigen-komersial">1. Kemasan Jerigen Komersial 6,2 Kg & 26 Kg (Andalan Katering & Restoran)</h3>
<p>Format kemasan paling efisien untuk depot sate kambing, warung tongseng, rumah makan selat solo, dan industri katering hajatan. Cairan kecap pekat berkilau, tahan panas wajan api besar, dan tidak mudah berkerak gosong. Tersedia kemasan praktis <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> serta kemasan drum industri <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h3 id="varian-pouch-600g">2. Kemasan Pouch Refill 600g Garam Himalaya (Favorit Warung & Dapur)</h3>
<p>Kemasan isi ulang tebal multi-layer dengan tutup moncong *autolock* yang sangat praktis untuk mengisi botol kecap meja saji warung makan dan konsumsi rumah tangga harian. Temukan detail produk di katalog <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/gudang-distribusi-kecap-manis-resmi-solo-raya.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="varian-botol-kaca">3. Kemasan Botol Meja 380g & 192g (Sajian Meja Pelanggan Elegan)</h3>
<p>Format botol kaca higienis yang meningkatkan gengsi tampilan meja saji depot makan, bakso solo, dan warung mie ayam. Tersedia botol kaca sedang <a href="/products/52" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 380 Gram</a> dan botol mini <a href="/products/51" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 192 Gram</a>.</p>

<h2 id="tabel-komparasi-suplai-solo">Tabel Komparasi: Pasokan Distributor Resmi vs Pembelian Eceran Pasar</h2>

<p>Berikut evaluasi perbandingan antara bermitra dengan jalur distributor resmi dibanding belanja mandiri secara eceran di pasar tradisional:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Aspek Operasional</th>
                <th class="py-3 px-4">Distributor Resmi Wowin Solo Raya</th>
                <th class="py-3 px-4">Beli Eceran di Pasar / Toko Kelontong</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Tingkat Harga Satuan</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Harga Grosir Pabrik Tangan Pertama</td>
                <td class="py-3 px-4 text-gray-600">Harga Retail Pasar (+Margin Bertingkat)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Konsistensi Stok Pasokan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Terjamin kontinu dengan kontrak suplai</td>
                <td class="py-3 px-4 text-gray-600">Sering kehabisan stok saat musim liburan</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kesegaran Batch Produksi</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Barang selalu batch baru langsung pabrik</td>
                <td class="py-3 px-4 text-gray-600">Risiko barang lama tersimpan di rak toko</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Layanan Antar ke Lokasi</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Diantar langsung armada ekspedisi resmi</td>
                <td class="py-3 px-4 text-gray-600">Harus belanja fisik dan angkut sendiri</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Dukungan Faktur Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Faktur resmi badan usaha & izin BPOM/Halal</td>
                <td class="py-3 px-4 text-gray-600">Nota manual tanpa pencatatan pajak resmi</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="cakupan-wilayah-solo-raya">Cakupan Area Layanan Distributor Kecap Manis Resmi di Solo & Sekitarnya</h2>

<p>Jaringan logistik dan keagenan resmi Wowin melayani pengiriman terjadwal dan suplai grosir ke seluruh kabupaten dan kota di wilayah eks-Karesidenan Surakarta (Subosukawonosraten):</p>

<ul>
    <li><strong>Kota Surakarta (Solo):</strong> Mencakup seluruh kecamatan (Banjarsari, Jebres, Laweyan, Pasar Kliwon, dan Serengan) untuk pasokan pusat kuliner, resto, dan pasar tradisional legendaris.</li>
    <li><strong>Kabupaten Sukoharjo:</strong> Layanan suplai katering, warung makan, dan sentra industri kuliner kawasan Kartasura, Solo Baru, Grogol, hingga Sukoharjo Kota.</li>
    <li><strong>Kabupaten Karanganyar:</strong> Distribusi ke sentra kuliner wisata Tawangmangu, Ngargoyoso, Palur, Colomadu, dan Karanganyar Kota.</li>
    <li><strong>Kabupaten Klaten:</strong> Pasokan rutin bagi pedagang kuliner Delanggu, Prambanan, Klaten Utara, dan Klaten Tengah.</li>
    <li><strong>Kabupaten Boyolali:</strong> Distribusi ke warung sate, depot susu segar, katering, dan pusat oleh-oleh di sepanjang jalur utama Solo-Semarang.</li>
    <li><strong>Kabupaten Sragen:</strong> Jangkauan suplai grosir untuk toko sembako, warung kuliner soto dan bakso di Sragen Kota, Masaran, hingga Gemolong.</li>
    <li><strong>Kabupaten Wonogiri:</strong> Pengiriman berkala pasokan jerigen dan kartonan kecap untuk depot bakso wonogiri, rumah makan waduk gajah mungkur, dan katering lokal.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/kuliner-khas-solo-bumbu-kecap-manis-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="panduan-kerjasama-keagenan">Panduan Kerjasama, Skema Grosir, dan Cara Menjadi Agen Resmi</h2>

<p>Bagi pelaku bisnis yang ingin mengamankan pasokan rutin atau membuka peluang usaha keagenan bumbu di daerahnya, kami menawarkan skema kemitraan yang sangat fleksibel:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Program Suplai Horeka (Hotel, Restoran, Kafe & Katering):</strong> Pembelian jerigen 6,2 kg atau kartonan pouch dengan skema pengiriman rutin mingguan/bulanan berdiskon khusus.</li>
    <li><strong>Kemitraan Agen & Toko Grosir Sembako:</strong> Hak distribusi untuk menjual kembali produk Wowin ke warung retail di tingkat kelurahan/kecamatan dengan margin keuntungan menarik.</li>
    <li><strong>Pemesanan Mandiri via Portal Digital My Wowin:</strong> Kemudahan memesan secara online melalui platform <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Online My Wowin</a> atau mendaftarkan akun di menu <a href="/register" class="text-emerald-600 font-bold hover:underline">Registrasi Akun Kemitraan</a>.</li>
</ol>

<h2 id="faq-distribusi-solo">Pertanyaan Populer Seputar Distributor Kecap Manis di Solo (FAQ)</h2>

<h3>Berapa minimal pemesanan untuk pengiriman langsung di area Solo Raya?</h3>
<p>Untuk area Kota Surakarta dan Sukoharjo kota, pengiriman armada lokal dapat dilayani mulai dari 3 karton pouch atau 2 jerigen 6,2 kg. Untuk luar kota seperti Boyolali, Klaten, dan Sragen, pemesanan dapat dikonsolidasikan dengan armada jadwal rute mingguan kami.</p>

<h3>Apakah tersedia sampel produk untuk pengujian dapur katering atau restoran?</h3>
<p>Ya, tim perwakilan sales resmi Wowin siap mengantarkan sampel produk kecap manis varian jerigen dan pouch untuk sesi *cooking test* di dapur usaha Anda guna memastikan kecocokan rasa dan tekstur.</p>

<h3>Bagaimana cara pembayaran untuk pesanan skala komersial katering?</h3>
<p>Kami menyediakan berbagai metode pembayaran aman mulai dari transfer bank resmi perusahaan, pembayaran tunai saat pengiriman (*cash on delivery* via kurir resmi), hingga skema termin bagi mitra restoran yang telah memiliki histori kerjasama aktif.</p>

<h2 id="kesimpulan-dan-kontak-agen">Kesimpulan & Kontak Resmi Layanan Distribusi Solo Raya</h2>

<p>Keberadaan distributor kecap manis resmi di solo & sekitarnya dari PT Wowin Purnomo Putera hadir sebagai jawaban atas tingginya kebutuhan bumbu kecap manis berkualitas, halal, berizin BPOM, dan berharga tangan pertama. Dengan cita rasa manis gurih yang autentik, viskositas kental alami, dan formula garam Himalaya yang lebih sehat, produk Wowin adalah mitra terbaik kemajuan bisnis kuliner Anda di tanah Solo.</p>

<p>Simak juga ulasan mendalam kami seputar rahasia bumbu bakaran pada artikel <a href="/artikels/rekomendasi-merk-kecap-manis-yang-bagus-untuk-sate" class="text-emerald-600 font-bold hover:underline">rekomendasi merk kecap manis yang bagus untuk sate</a> serta panduan efisiensi operasional di ulasan <a href="/artikels/beli-kecap-manis-grosir-eceran-online-di-my-wowin" class="text-emerald-600 font-bold hover:underline">beli kecap manis grosir & eceran online di My Wowin</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Hubungi Distributor Kecap Manis Resmi Solo Raya Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan penawaran harga grosir pabrik, pengiriman gratis ke area tertentu, dan jadwalkan sesi uji coba sampel produk untuk restoran atau usaha katering Anda.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20layanan%20distributor%20kecap%20manis%20resmi%20di%20Solo%20dan%20sekitarnya" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi WhatsApp Sales Solo
        </a>
        <a href="/products" 
           class="px-5 py-3 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs sm:text-sm text-center border border-white/30 transition">
            Lihat Katalog Produk
        </a>
    </div>
</div>'
            ]
        ];

        Artikel::updateOrCreate(
            ['slug' => $slug],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userId,
                'judul' => $judul,
                'slug' => $slug,
                'isi' => $kontenBlok,
                'foto_artikel' => $fotoArtikel,
            ]
        );
    }
}
