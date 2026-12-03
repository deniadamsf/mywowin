<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelSupplierCukaMakanBaksoSeeder extends Seeder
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

        $judul = 'Supplier Cuka Makan Murah Berkualitas untuk Usaha Bakso';
        $slug = 'supplier-cuka-makan-murah-berkualitas-untuk-usaha-bakso';

        $fotoArtikel = [
            'foto_artikel/cover-supplier-cuka-makan-murah-berkualitas-untuk-usaha-bakso-v2.jpg',
            'foto_artikel/paket-bumbu-meja-bakso-cuka-makan-rajaku-saos-kecap-v2.jpg',
            'foto_artikel/penyajian-bakso-kuah-segar-cuka-makan-rajaku-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menemukan 1 supplier cuka makan murah berkualitas untuk usaha bakso yang mampu menjaga kesegaran kuah kaldu tanpa merusak aroma daging sapi merupakan rahasia penting di balik ramainya pelanggan warung bakso, mie ayam, hingga pempek. Di atas meja saji warung bakso, cuka makan adalah bagian dari empat sekawan bumbu wajib bersama kecap manis, saus sambal, dan sambal cabai rawit rebus. Hanya dengan menambahkan dua hingga tiga tetes cuka makan yang tepat, semangkuk kuah bakso yang kaya lemak kaldu tulang sapi langsung terasa lebih segar, ringan di tenggorokan, dan membangkitkan selera makan pelanggan dari suapan pertama hingga tetes kuah terakhir.</p>

<p>Namun, banyak pedagang bakso dan mie ayam masih menghadapi kendala saat memilih cuka meja. Penggunaan cuka curah tanpa izin edar atau cuka dengan kadar keasaman yang tidak terstandarisasi sering kali menimbulkan bau menyengat yang menusuk hidung, rasa asam getir yang mematikan gurihnya kaldu sapi, hingga risiko iritasi lambung maupun sariawan bagi konsumen. Oleh karena itu, bermitra langsung dengan pabrik bumbu pangan resmi PT Wowin Purnomo Putera melalui produk andalan <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a> adalah langkah strategis untuk memastikan setiap meja warung bakso Anda menyajikan cuka makan higienis berizin <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan bersertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a> dengan harga grosir pabrik yang sangat hemat.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Cuka Makan Usaha Bakso (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#peran-penting-cuka-makan-pada-kuah-bakso" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Cuka Makan Menentukan Kesegaran Kuah Bakso dan Mie Ayam?</a></li>
        <li><a href="#bahaya-cuka-oplosan-dan-keunggulan-cuka-bpom" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Risiko Cuka Curah Tanpa Izin dan Keunggulan Cuka Makan Rajaku BPOM</a></li>
        <li><a href="#mengenal-cuka-makan-rajaku-150ml" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Keunggulan Cuka Makan Rajaku 150 ml untuk Operasional Meja Warung Bakso</a></li>
        <li><a href="#paket-lengkap-bumbu-meja-bakso-wowin" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Sinergi Bumbu Meja Warung Bakso: Cuka Makan, Saus Cabe Tani, dan Kecap Manis</a></li>
        <li><a href="#simulasi-hpp-dan-efisiensi-biaya-cuka-bakso" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Analisis HPP Pemakaian Cuka Makan untuk 100 Porsi Bakso per Hari</a></li>
        <li><a href="#faq-supplier-cuka-makan-bakso" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Umum Seputar Supplier Cuka Makan untuk Usaha Bakso (FAQ)</a></li>
    </ul>
</div>

<h2 id="peran-penting-cuka-makan-pada-kuah-bakso">Mengapa Cuka Makan Menentukan Kesegaran Kuah Bakso dan Mie Ayam?</h2>

<p>Dalam seni meracik kuah bakso tradisional Indonesia, kaldu direbus selama berjam-jam menggunakan tulang sumsum sapi, sandung lamur, tetelan, bawang putih goreng, dan lada putih. Proses perebusan panjang ini menghasilkan kuah kaldu yang sangat gurih dan kaya akan kolagen serta lemak hewani. Meski lezat, lapisan lemak kaldu yang pekat dapat meninggalkan sensasi penuh atau enek di langit-langit mulut, terutama ketika kuah mulai menghangat di mangkuk pelanggan.</p>

<p>Di sinilah peran cuka makan berkualitas tinggi bekerja secara ilmiah di dalam mangkuk saji:</p>

<ul>
    <li>Penyeimbang Lemak Kaldu Sapi: Sifat asam pangan yang lembut dari asam asetat food grade memecah kepekatan lemak sapi dan minyak bawang di permukaan kuah, sehingga kaldu terasa jauh lebih jernih dan segar di lidah.</li>
    <li>Penguat Aroma Bawang Putih dan Seledri: Tetesan cuka makan dengan takaran yang pas membantu mengangkat profil aromatik dari taburan bawang goreng, daun seledri, dan sambal rawit rebus tanpa mendominasi rasa asli daging bakso urat maupun bakso halus.</li>
    <li>Kontrol Pemakaian yang Sangat Irit: Berbeda dengan kecap atau saus yang dituang dalam jumlah banyak, pelanggan warung bakso hanya membutuhkan beberapa tetes cuka makan per mangkuk untuk mendapatkan tingkat keasaman segar yang diinginkan.</li>
    <li>Aplikasi Kuliner Serbaguna: Selain untuk kuah bakso dan mie ayam, cuka makan juga menjadi bahan utama pembuatan acar mentimun wortel pendamping mie ayam, kuah cuko pempek Palembang, kuah asinan sayur, hingga pelengkap soto dan bakso tahu kuah.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/paket-bumbu-meja-bakso-cuka-makan-rajaku-saos-kecap-v2.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="bahaya-cuka-oplosan-dan-keunggulan-cuka-bpom">Risiko Cuka Curah Tanpa Izin dan Keunggulan Cuka Makan Rajaku BPOM</h2>

<p>Sebagai pemilik usaha kuliner yang mengutamakan kepercayaan pelanggan jangka panjang, Anda wajib berhati-hati terhadap peredaran cuka meja curah di pasaran yang menggunakan asam asetat teknis non-pangan atau diencerkan menggunakan air mentah tanpa proses sterilisasi. Cuka oplosan semacam itu memiliki tingkat keasaman yang ekstrem dan tidak stabil, menimbulkan sensasi terbakar di tenggorokan, mengubah warna kuah bakso menjadi keruh pucat, serta membahayakan kesehatan pencernaan konsumen.</p>

<p>PT Wowin Purnomo Putera menjawab kebutuhan keamanan pangan UMKM kuliner Indonesia dengan memproduksi <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a> secara higienis di fasilitas pabrik modern Trenggalek. Produk ini telah melewati pengujian mutu ketat dan mengantongi izin edar resmi BPOM RI (MD 255713054284) serta sertifikasi Halal Indonesia. Berikut adalah tabel perbandingan antara Cuka Makan Rajaku berstandar BPOM dengan cuka curah tanpa izin:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Kualitas</th>
                <th class="py-3 px-4">Cuka Makan Rajaku 150 ml (PT Wowin)</th>
                <th class="py-3 px-4">Cuka Meja Curah / Tanpa Izin Edar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Standar Keamanan Pangan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Food Grade murni, terdaftar resmi BPOM RI MD 255713054284 dan bersertifikat Halal</td>
                <td class="py-3 px-4 text-gray-700">Rawan memakai asam teknis non-pangan tanpa pengawasan sanitasi</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Karakter Rasa dan Aroma</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Asam segar yang bersih, menyatu lembut dengan kaldu sapi tanpa bau menyengat berlebihan</td>
                <td class="py-3 px-4 text-gray-700">Bau kimia tajam menusuk hidung dan meninggalkan rasa getir di lidah</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Desain Kemasan Meja</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Botol plastik putih 150 ml kokoh dengan tutup tetes (dropper nozzle) bersegel resmi WOWIN</td>
                <td class="py-3 px-4 text-gray-700">Botol polos atau botol bekas pakai ulang dengan lubang tuang terlalu besar</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Efisiensi Pemakaian Pelanggan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Keluar per tetes secara presisi sehingga tidak boros dan mencegah kuah bakso keasaman</td>
                <td class="py-3 px-4 text-gray-700">Mudah tumpah berlebihan saat dituang pelanggan sehingga kuah bakso rusak</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Citra Kebersihan Warung</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Meningkatkan rasa percaya konsumen karena botol berlabel resmi pabrik di atas meja</td>
                <td class="py-3 px-4 text-gray-700">Menurunkan persepsi higienitas warung di mata pelanggan keluarga</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="mengenal-cuka-makan-rajaku-150ml">Keunggulan Cuka Makan Rajaku 150 ml untuk Operasional Meja Warung Bakso</h2>

<p>Memilih <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a> dari supplier cuka makan murah berkualitas untuk usaha bakso memberikan nilai tambah praktis yang dirancang khusus untuk ritme pelayanan warung makan yang sibuk:</p>

<ol>
    <li>Ukuran Botol 150 ml yang Ergonomis di Meja Saji: Kapasitas 150 ml adalah ukuran paling ideal untuk diletakkan di dalam keranjang bumbu meja warung bakso. Bentuknya ringkas, tidak memakan tempat di meja makan, mudah digenggam satu tangan oleh pelanggan, dan proporsional bersanding dengan botol saus maupun kecap 500 ml.</li>
    <li>Tutup Tetes Presisi (Dropper Cap) Anti Tumpah: Salah satu keluhan terbesar pedagang bakso adalah pelanggan yang tidak sengaja menuang cuka terlalu banyak karena tutup botol yang longgar, lalu meminta ganti kuah baru. Botol Cuka Makan Rajaku dilengkapi ujung penetes terukur sehingga cairan cuka keluar tetes demi tetes secara terkendali.</li>
    <li>Kejernihan Kristal dan Stabilitas Suhu Ruang: Cairan Cuka Makan Rajaku bening bersih tanpa endapan maupun perubahan warna meskipun diletakkan di meja warung yang hangat sepanjang jam operasional siang hingga malam hari.</li>
    <li>Harga Grosir Sangat Ekonomis: Dengan harga eceran sekitar Rp6.500 per botol 150 ml (atau Rp78.000 per pack untuk stok banyak), satu botol dapat melayani ratusan mangkuk bakso sehingga biaya modal per porsinya nyaris tidak membebani kas harian warung Anda.</li>
</ol>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/penyajian-bakso-kuah-segar-cuka-makan-rajaku-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="paket-lengkap-bumbu-meja-bakso-wowin">Sinergi Bumbu Meja Warung Bakso: Cuka Makan, Saus Cabe Tani, dan Kecap Manis</h2>

<p>Keuntungan terbesar bekerja sama dengan PT Wowin Purnomo Putera sebagai supplier cuka makan murah berkualitas untuk usaha bakso adalah kemudahan berbelanja seluruh kebutuhan bumbu meja dalam satu pintu distribusi pabrik. Anda tidak perlu lagi membeli cuka, saus sambal, saus tomat, dan kecap manis dari pemasok yang berbeda-beda.</p>

<p>Berikut adalah kombinasi paket bumbu meja terbaik untuk warung bakso dan mie ayam dari lini produk resmi PT Wowin Purnomo Putera:</p>

<ul>
    <li>Cuka Meja Higienis: Gunakan <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a> kemasan botol 150 ml di setiap meja pelanggan serta di meja racik dapur untuk pembuatan acar timun cabai rawit.</li>
    <li>Saus Sambal dan Saus Tomat Kental: Padukan dengan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Cabe Tani Botol</a> 500 ml sebagai botol saji di meja dan <a href="/products/40" class="text-emerald-600 underline font-medium">Saos Cabe Tani Ball</a> 600 gram untuk isi ulang hemat. Bagi pelanggan anak-anak atau pecinta rasa asam-manis tomat segar, sediakan pula <a href="/products/37" class="text-emerald-600 underline font-medium">Saos Raja Tomat Botol</a> 500 ml serta <a href="/products/36" class="text-emerald-600 underline font-medium">Saos Raja Tomat Ball</a> 600 gram. Anda juga dapat membaca ulasan lengkapnya pada artikel <a href="/artikels/supplier-saos-sambal-dan-tomat-pedagang-bakso" class="text-emerald-600 underline font-medium">Supplier Saos Sambal dan Tomat Pedagang Bakso</a>.</li>
    <li>Kecap Manis Hitam Legit: Lengkapi meja warung bakso Anda dengan <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol</a> 500 ml yang memberikan warna kuah cokelat gelap menggugah selera, atau <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a> kemasan botol kaca berbahan kedelai pilihan, gula merah alami, dan Garam Himalaya. Simak juga panduan takaran racikannya di artikel <a href="/artikels/rekomendasi-kecap-manis-untuk-bakso-dan-mie-ayam" class="text-emerald-600 underline font-medium">Rekomendasi Kecap Manis untuk Bakso dan Mie Ayam</a>.</li>
</ul>

<h2 id="simulasi-hpp-dan-efisiensi-biaya-cuka-bakso">Analisis HPP Pemakaian Cuka Makan untuk 100 Porsi Bakso per Hari</h2>

<p>Mari kita hitung secara transparan seberapa efisien penggunaan <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a> 150 ml pada operasional warung bakso yang menjual rata-rata 100 mangkuk per hari:</p>

<ul>
    <li>Kapasitas 1 botol Cuka Makan Rajaku: 150 ml (setara kurang lebih 3.000 tetes cairan cuka).</li>
    <li>Rata-rata pemakaian pelanggan per mangkuk bakso: Sekitar 1 ml hingga 1,5 ml (15 sampai 25 tetes bagi pelanggan yang menyukai sensasi kuah asam segar).</li>
    <li>Daya jangkau 1 botol 150 ml: Mampu melayani sekitar 100 hingga 150 mangkuk bakso.</li>
    <li>Biaya modal per mangkuk bakso: Dengan harga Rp6.500 per botol 150 ml, modal cuka makan hanya berkisar Rp43 hingga Rp65 per mangkuk bakso!</li>
</ul>

<p>Dengan biaya di bawah Rp65 per porsi, Anda sudah memberikan jaminan cuka makan berstandar BPOM dan Halal dalam kemasan botol asli pabrik yang rapi di setiap meja makan. Pelanggan merasa aman, rasa kaldu bakso semakin segar, dan tidak ada lagi pemborosan akibat cuka yang tumpah berlebihan.</p>

<h2 id="faq-supplier-cuka-makan-bakso">Pertanyaan Umum Seputar Supplier Cuka Makan untuk Usaha Bakso (FAQ)</h2>

<h3>1. Apakah Cuka Makan Rajaku 150 ml sudah terdaftar di BPOM dan bersertifikat Halal?</h3>
<p>Ya, <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a> diproduksi secara resmi oleh PT Wowin Purnomo Putera dengan nomor izin edar BPOM RI MD 255713054284 dan telah bersertifikat Halal resmi, sehingga 100% aman untuk dikonsumsi pelanggan warung bakso setiap hari.</p>

<h3>2. Berapa isi per pack jika ingin membeli Cuka Makan Rajaku secara grosir untuk stok warung?</h3>
<p>Untuk pembelian grosir, Cuka Makan Rajaku dikemas dalam satuan pack berisi 12 botol (1 lusin) berukuran 150 ml per botol. Kemasan pack ini sangat praktis untuk stok cadangan meja warung bakso maupun untuk kebutuhan agen sembako dan toko bahan kue.</p>

<h3>3. Apakah Cuka Makan Rajaku cocok digunakan untuk membuat acar mentimun mie ayam dan kuah pempek?</h3>
<p>Sangat cocok. Tingkat keasaman Cuka Makan Rajaku yang bersih dan stabil membuat irisan mentimun, wortel, dan bawang merah pada acar mie ayam tetap renyah lebih lama serta tidak mudah berlendir. Produk ini juga ideal untuk menyeimbangkan rasa manis gula aren pada kuah cuko pempek.</p>

<h3>4. Bagaimana cara memesan paket Cuka Makan Rajaku beserta kecap dan saus untuk warung bakso?</h3>
<p>Anda dapat memesan langsung melalui halaman <a href="/products" class="text-emerald-600 underline font-medium">Katalog Produk My Wowin</a> atau menghubungi tim layanan kemitraan B2B PT Wowin Purnomo Putera melalui WhatsApp untuk mendapatkan harga grosir pabrik serta pengiriman rutin ke lokasi usaha Anda.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Dapatkan Harga Grosir Cuka Makan Rajaku & Paket Bumbu Bakso Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Pesan langsung Cuka Makan Rajaku 150 ml, Saos Cabe Tani, Saos Raja Tomat, dan Kecap Manis Wowin/Rajaku dari pabrik PT Wowin Purnomo Putera. Jaminan harga tangan pertama, berizin BPOM RI & Halal, dan pengiriman cepat.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20Supplier%20Cuka%20Makan%20Murah%20Berkualitas%20untuk%20Usaha%20Bakso%20(Cuka%20Makan%20Rajaku%20150ml)" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales Kuliner via WhatsApp
        </a>
        <a href="/products" 
           class="px-5 py-3 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs sm:text-sm text-center border border-white/30 transition">
            Lihat Katalog Produk
        </a>
    </div>
</div>'
            ]
        ];

        $artikel = Artikel::updateOrCreate(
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

        $artikel->created_at = now();
        $artikel->save();
    }
}
