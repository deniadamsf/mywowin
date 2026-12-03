<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelKecapManisRajakuGoldSeeder extends Seeder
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

        $judul = 'Kecap Manis Rajaku Gold: Kualitas Bintang Lima Murah';
        $slug = 'kecap-manis-rajaku-gold-kualitas-bintang-lima-murah';

        $fotoArtikel = [
            'foto_artikel/cover-kecap-manis-rajaku-gold-kualitas-bintang-lima-murah-v2.jpg',
            'foto_artikel/varian-lengkap-kemasan-kecap-manis-rajaku-gold-v2.jpg',
            'foto_artikel/dapur-resto-eksekutif-kecap-manis-rajaku-gold-v2.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Mengenal keunggulan kecap manis rajaku gold: kualitas bintang lima murah merupakan rahasia penting bagi para chef hotel, pemilik restoran keluarga, pengusaha katering hajatan, hingga pedagang kuliner nusantara yang ingin menyajikan masakan bercita rasa mewah tanpa membebani biaya modal harian. Di tengah tuntutan pelanggan yang semakin kritis terhadap kelezatan makanan, bumbu kecap dengan karakter umami kedelai pekat dan kilau karamel menggoda menjadi penentu utama apakah hidangan Anda layak dinilai sebagai kuliner kelas atas.</p>

<p>Kerap kali pelaku usaha kuliner dihadapkan pada dilema pelik: memilih kecap bermerek impor atau merek ritel premium yang harganya sangat mahal sehingga mengikis margin keuntungan, atau beralih ke kecap murah pasaran yang encer, manis buatan, dan cepat gosong di wajan. Menjawab tantangan tersebut, PT Wowin Purnomo Putera mempersembahkan lini unggulan <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold</a>. Diformulasikan dengan ekstrak sari kacang kedelai pilihan berstandar tinggi hingga 22%, berpadu dengan gula merah kelapa murni, kecap ini telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> (MD 257213005284) serta mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menghadirkan kemewahan rasa bintang lima dengan harga grosir pabrik yang sangat bersahabat bagi kas usaha Anda.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Ulasan Kecap Rajaku Gold (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#alasan-kualitas-bintang-lima-rajaku-gold" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Rajaku Premium Gold Menghadirkan Kualitas Rasa Setara Bintang Lima?</a></li>
        <li><a href="#keunggulan-sari-kedelai-22-persen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Keunggulan Kandungan Sari Kedelai 22% & Gula Kelapa Murni Alami</a></li>
        <li><a href="#katalog-kemasan-rajaku-gold" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Pilihan Kemasan Lengkap: Pouch Autolock 780g, Botol Meja 500 ml, & Jerigen 6,2 Kg</a></li>
        <li><a href="#tabel-komparasi-rajaku-gold-vs-kecap-biasa" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan Spesifikasi: Rajaku Gold vs Kecap Manis Pasaran</a></li>
        <li><a href="#aplikasi-menu-kuliner-istimewa" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Aplikasi Menu Istimewa: Iga Bakar Karamel, Bistik Daging, & Mie Ayam Premium</a></li>
        <li><a href="#analisis-efisiensi-biaya-modal-rajaku-gold" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Analisis Efisiensi Finansial: Rasa Mewah dengan Biaya Bumbu Lebih Hemat</a></li>
        <li><a href="#faq-kecap-manis-rajaku-gold" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Kecap Manis Rajaku Premium Gold (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-cara-order-pabrik" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Cara Memesan Rajaku Gold Langsung dari Pabrik Wowin</a></li>
    </ul>
</div>

<h2 id="alasan-kualitas-bintang-lima-rajaku-gold">Mengapa Rajaku Premium Gold Menghadirkan Kualitas Rasa Setara Bintang Lima?</h2>

<p>Kecap manis kelas atas di dapur restoran bintang lima tidak sekadar dinilai dari rasa manisnya, melainkan dari kedalaman rasa gurih alami (umami) yang mampu mengangkat cita rasa bahan baku utama seperti daging sapi, unggas, dan ikan laut. Pada masakan berkelas, kecap manis bertindak sebagai katalis yang melunakkan serat protein sekaligus mengunci sari rempah aromatik selama proses pematangan.</p>

<p>Terdapat tiga parameter utama yang menjadikan produk ini unggul:</p>

<ul>
    <li>Keseimbangan Manis Gurih Alami: Tidak seperti kecap murahan yang mendominasi lidah dengan manis pekat gula tebu rafinasi atau pemanis sintetis, produk ini memberikan harmoni rasa manis legit gula kelapa yang lembut bersanding dengan gurihnya sari kedelai hitam fermentasi tradisional.</li>
    <li>Kekentalan Pekat Tanpa Pengental Buatan Berlebih: Viskositas alaminya memastikan bumbu melekat sempurna pada permukaan hidangan bakar dan tumisan, menciptakan lapisan karamel mengkilap (*glistening glaze*) yang tidak mudah luntur atau berair.</li>
    <li>Aroma Asap Panggang yang Menggugah Selera: Saat bersentuhan dengan panas wajan wajan baja (*wok*) atau pemanggang arang, kandungan gula alami dan asam amino kedelainya memicu reaksi Maillard yang menghasilkan aroma harum khas panggangan hotel bintang lima.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/varian-lengkap-kemasan-kecap-manis-rajaku-gold-v2.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="keunggulan-sari-kedelai-22-persen">Keunggulan Kandungan Sari Kedelai 22% & Gula Kelapa Murni Alami</h2>

<p>Rahasia utama di balik keistimewaan rasa kecap manis rajaku gold: kualitas bintang lima murah terletak pada komposisi bahan baku autentik yang tidak pernah dikompromikan oleh PT Wowin Purnomo Putera:</p>

<ol>
    <li>Ekstraksi Kedelai Hitam Pilihan Sebesar 22%: Mayoritas kecap ekonomis di pasaran hanya memuat ekstrak kedelai di bawah 10% hingga 15%, sehingga rasanya lebih menyerupai sirup gula hitam. Dengan konsentrasi sari kedelai mencapai 22%, setiap tetes bumbu ini meresapkan rasa gurih umami yang intens hingga ke bagian terdalam daging ungkep, baceman, maupun kuah semur.</li>
    <li>Gula Kelapa Tradisional Bermutu Tinggi: Menggunakan nira kelapa murni yang dimasak perlahan menghasilkan warna hitam karamel alami yang elegan dan berkilau, tanpa membutuhkan zat pewarna sintetis berbahaya.</li>
    <li>Proses Fermentasi Moromi Alami yang Higienis: Kacang kedelai melewati tahap fermentasi alami berbulan-bulan di bawah pengawasan ketat ahli teknologi pangan pabrik Trenggalek, menghasilkan profil asam amino esensial yang memperkaya aroma masakan secara alami.</li>
    <li>Irit Takaran Pemakaian Dapur: Berkat kepekatan sari kedelai dan gula kelapanya, juru masak hanya perlu menuangkan takaran 20% hingga 30% lebih sedikit dibandingkan kecap biasa untuk mencapai warna cokelat keemasan dan rasa lezat yang diinginkan.</li>
</ol>

<h2 id="katalog-kemasan-rajaku-gold">Pilihan Kemasan Lengkap: Pouch Autolock 780g, Botol Meja 500 ml, & Jerigen 6,2 Kg</h2>

<p>Untuk menunjang beragam skala kebutuhan dapur kuliner dan kenyamanan pelanggan, lini produk ini hadir dalam tiga format kemasan resmi yang sangat ergonomis:</p>

<h3 id="rajaku-gold-botol-500ml">1. Rajaku Premium Gold Botol 500 ml (Saji Meja & Dapur Praktis)</h3>
<p>Dikemas dalam botol plastik beralur modern yang kokoh dan berbobot mantap dengan tutup ulir merah bersegel rapat. Sangat ideal diletakkan di atas meja saji pelanggan restoran, warung bakso, depot mie ayam, maupun di samping kompor juru masak untuk penuangan cepat tanpa risiko pecah. Pesan langsung di <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a> atau dalam kemasan grosir kartonan <a href="/products/27" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol Dos</a>.</p>

<h3 id="rajaku-gold-pouch-780g">2. Rajaku Premium Gold Pouch 780 Gram (Isi Ulang Dapur & Rumah Makan)</h3>
<p>Format kemasan bantal berdiri (*standing pouch*) tebal berkapasitas besar 780 gram yang dilengkapi fitur segel gunting autolock di sudut atas. Kemasan ini menjadi favorit utama pengusaha rumah makan dan katering karena sangat hemat biaya kemasan, mudah disimpan bertumpuk, dan praktis saat dituang ke botol dispenser harian. Dapatkan produk resminya di <a href="/products/25" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Pouch 700 gr</a>.</p>

<h3 id="rajaku-gold-jerigen-6kg">3. Rajaku Jerigen Komersial 6,2 Kg & 26 Kg (Dapur Sentral & Katering Akbar)</h3>
<p>Bagi pelaku bisnis katering prasmanan pesta, restoran waralaba banyak cabang, atau industri olahan daging ungkep, format jerigen komersial 6,2 kg menghadirkan efisiensi modal produksi paling maksimal. Jerigen plastik HDPE tebal bertutup ulir ganda anti bocor menjamin keamanan stok bumbu selama penyimpanan gudang. Dapatkan penawaran grosir pabrik di <a href="/products/28" class="text-emerald-600 underline font-medium">Rajaku Jerigen 6.200 ml</a>. Anda juga dapat memadukannya dengan varian unggulan <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jirigen 6,2 Kg</a>.</p>

<h2 id="tabel-komparasi-rajaku-gold-vs-kecap-biasa">Tabel Perbandingan Spesifikasi: Rajaku Gold vs Kecap Manis Pasaran</h2>

<p>Berikut adalah perbandingan objektif antara spesifikasi Rajaku Premium Gold dengan kecap manis pasaran umum:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Kualitas</th>
                <th class="py-3 px-4">Rajaku Premium Gold (PT Wowin)</th>
                <th class="py-3 px-4">Kecap Manis Pasaran Biasa</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Konsentrasi Ekstrak Kedelai</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Tinggi mencapai 22% (sari kedelai pilihan)</td>
                <td class="py-3 px-4 text-gray-700">Rendah, rata-rata hanya 8% - 14%</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Karakter Rasa Utama</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Umami kedelai dalam, manis gula kelapa seimbang</td>
                <td class="py-3 px-4 text-gray-700">Manis tajam gula tebu, minim rasa gurih kedelai</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Tekstur & Kilau Masakan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Kental alami, menghasilkan karamel berkilau tahan lama</td>
                <td class="py-3 px-4 text-gray-700">Encer berair atau kental karena pengental sintetis</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Ketahanan terhadap Panas Wajan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Tahan panas tinggi, tidak pahit saat terkaramelisasi</td>
                <td class="py-3 px-4 text-gray-700">Cepat hangus menjadi kerak arang hitam pahit</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Legalitas & Keamanan Pangan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Resmi BPOM RI MD 257213005284 & Halal Resmi</td>
                <td class="py-3 px-4 text-gray-700">Bervariasi di pasaran tradisional</td>
            </tr>
        </tbody>
    </table>
</div>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/dapur-resto-eksekutif-kecap-manis-rajaku-gold-v2.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="aplikasi-menu-kuliner-istimewa">Aplikasi Menu Istimewa: Iga Bakar Karamel, Bistik Daging, & Mie Ayam Premium</h2>

<p>Karakter rasa serbaguna yang dimiliki bumbu ini menjadikannya bumbu rahasia di balik suksesnya aneka menu andalan di berbagai restoran dan depot kuliner:</p>

<h3 id="resep-iga-bakar-madu">1. Iga Bakar Madu Karamel Mengkilap (Signature Dish Resto)</h3>
<p>Rebus iga sapi bersama bumbu rempah hingga empuk. Siapkan olesan karamel yang terdiri dari 150 ml Rajaku Premium Gold, 2 sendok makan madu murni, 1 sendok makan minyak bawang putih, dan sedikit ketumbar bubuk. Oleskan secara merata pada iga sapi sesaat sebelum dipanggang di atas bara arang. Sari kedelai 22% dan gula kelapanya akan mengunci sari daging dan membentuk lapisan glazur berkilau yang harum tanpa hangus pahit.</p>

<h3 id="resep-bistik-daging-semur">2. Bistik Daging Sapi & Semur Jawa Legendaris</h3>
<p>Tumis irisan bawang bombay dan pala bubuk dengan mentega, masukkan potongan daging has dalam atau lidah sapi, lalu tuangkan Rajaku Premium Gold dan kaldu daging sapi. Masak dengan api kecil hingga kuah bistik menyusut kental. Rasa manis gurih alaminya meresap sempurna ke dalam serat daging, menghasilkan kuah berwarna cokelat gelap pekat yang sangat mewah disajikan bersama kentang tumbuk atau nasi hangat.</p>

<h3 id="resep-kuah-mie-ayam-bakso">3. Kuah Topping Ayam Jamur pada Mie Ayam & Bakso Komplit</h3>
<p>Untuk racikan topping semur ayam jamur khas mie ayam premium, bumbu ini memberikan warna cokelat pekat mengkilap yang merata dan meresap ke dalam daging ayam cincang. Padukan pula dengan semangkuk bakso kuah segar yang dilengkapi tetesan <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a> dan cocolan pedas <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Cabe Tani Botol 500 ml</a>. Simak panduan racikan lengkapnya di artikel <a href="/artikels/rekomendasi-kecap-manis-untuk-bakso-dan-mie-ayam" class="text-emerald-600 underline font-medium">Rekomendasi Kecap Manis untuk Bakso dan Mie Ayam</a>.</p>

<h2 id="analisis-efisiensi-biaya-modal-rajaku-gold">Analisis Efisiensi Finansial: Rasa Mewah dengan Biaya Bumbu Lebih Hemat</h2>

<p>Memilih kecap manis rajaku gold: kualitas bintang lima murah memberikan keuntungan ganda bagi manajemen keuangan usaha kuliner Anda:</p>

<ul>
    <li>Harga Grosir Tangan Pertama dari Pabrik: Dengan harga beli mulai sekitar Rp9.100 per botol 500 ml dan belasan ribu rupiah untuk kemasan pouch besar 780g, biaya modal bumbu Anda jauh lebih murah hingga 35% dibandingkan membeli kecap botol kaca merek ritel di supermarket.</li>
    <li>Efisiensi Takaran per Porsi Hidangan: Karena konsentrasi sari kedelai dan kekentalannya sangat pekat, Anda hanya membutuhkan sekitar 15 ml hingga 20 ml per porsi tumisan atau panggangan. Biaya bumbu kecap per porsi hanya berkisar Rp250 sampai Rp350!</li>
    <li>Meningkatkan Nilai Jual Hidangan (Upselling): Rasa dan tampilan masakan yang setara hidangan hotel bintang lima memungkinkan Anda menaikkan harga jual menu dari level standar menjadi menu *signature* premium, sehingga margin keuntungan kotor per porsi melonjak signifikan.</li>
</ul>

<p>Pelajari juga strategi manajemen biaya bumbu lainnya pada artikel <a href="/artikels/cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen" class="text-emerald-600 underline font-medium">Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</a> serta panduan usaha angkringan di <a href="/artikels/pilihan-kecap-manis-gurih-untuk-usaha-angkringan-warteg" class="text-emerald-600 underline font-medium">Pilihan Kecap Manis Gurih untuk Usaha Angkringan & Warteg</a>.</p>

<h2 id="faq-kecap-manis-rajaku-gold">Tanya Jawab Seputar Kecap Manis Rajaku Premium Gold (FAQ)</h2>

<h3>1. Apa perbedaan utama antara Rajaku Premium Gold dengan varian Kecap Manis Wowin Garam Himalaya?</h3>
<p>Kecap Manis Wowin diformulasikan secara khusus dengan garam pink Himalaya alami yang memberikan rasa manis gurih lembut untuk segmen kesehatan dan premium banquet. Sedangkan Rajaku Premium Gold mengutamakan konsentrasi sari kedelai tinggi 22% dengan perpaduan rasa umami kedelai yang lebih kuat, sangat serbaguna untuk aneka masakan daging, tumisan, dan panggangan komersial.</p>

<h3>2. Apakah Rajaku Premium Gold aman dikonsumsi anak-anak dan keluarga?</h3>
<p>Sangat aman. Produk ini diproduksi di pabrik higienis bersertifikasi modern, terdaftar resmi di BPOM RI MD 257213005284, dan mengantongi sertifikat Halal resmi Kemenag RI, serta bebas dari zat kimia berbahaya.</p>

<h3>3. Apakah kemasan standing pouch 780g memiliki penutup rapat?</h3>
<p>Kemasan pouch 780g dilengkapi instruksi potong sudut dan fitur autolock yang rapat, memudahkan penuangan ke botol dispenser saji tanpa tumpah dan menjaga sisa bumbu tetap higienis terlindung dari udara luar.</p>

<h3>4. Bagaimana cara membeli Rajaku Premium Gold secara grosir per karton (dos) untuk stok resto?</h3>
<p>Anda dapat memesan langsung melalui katalog di website My Wowin, mendaftarkan akun kemitraan di halaman <a href="/register" class="text-emerald-600 underline font-medium">Registrasi Mitra Kuliner</a>, atau menghubungi tim penjualan B2B melalui WhatsApp untuk mendapatkan potongan harga kartonan dan jadwal pengiriman langsung ke alamat usaha Anda.</p>

<h2 id="kesimpulan-dan-cara-order-pabrik">Kesimpulan & Cara Memesan Rajaku Gold Langsung dari Pabrik Wowin</h2>

<p>Menghadirkan hidangan berkualitas bintang lima tidak lagi harus dibayar mahal dengan mengorbankan keuntungan bisnis. Memilih kecap manis rajaku gold: kualitas bintang lima murah dari PT Wowin Purnomo Putera adalah solusi cerdas untuk menyajikan masakan beraroma harum, berwarna cokelat karamel berkilau, dan bercita rasa gurih umami tinggi yang membuat pelanggan Anda selalu setia kembali.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Tingkatkan Kualitas Masakan Resto Anda dengan Rajaku Gold Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan harga grosir pabrik untuk Kecap Manis Rajaku Premium Gold kemasan Botol 500 ml, Pouch 780g, dan Jerigen 6,2 Kg. Berizin BPOM RI & Halal, ekstrak kedelai tinggi 22%, siap kirim ke seluruh Indonesia.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20Kecap%20Manis%20Rajaku%20Gold%20kualitas%20bintang%20lima%20kemasan%20Botol%20500ml,%20Pouch,%20dan%20Jerigen" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales B2B via WhatsApp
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
