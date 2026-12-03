<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelPilihanKecapAngkringanWartegSeeder extends Seeder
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

        $judul = 'Pilihan Kecap Manis Gurih untuk Usaha Angkringan & Warteg';
        $slug = 'pilihan-kecap-manis-gurih-untuk-usaha-angkringan-warteg';

        $fotoArtikel = [
            'foto_artikel/cover-pilihan-kecap-manis-gurih-untuk-usaha-angkringan-warteg.jpg',
            'foto_artikel/varian-kecap-manis-gurih-pouch-botol-angkringan-warteg.jpg',
            'foto_artikel/etalase-warteg-bumbu-kecap-manis-gurih-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menentukan pilihan kecap manis gurih untuk usaha angkringan & warteg yang tepat merupakan langkah strategis bagi para pelaku bisnis kuliner rakyat dalam menjaga cita rasa masakan sekaligus mengoptimalkan margin keuntungan harian. Baik gerobak angkringan malam yang identik dengan aneka sate bakaran dan baceman hangat, maupun Warung Tegal (Warteg) yang menyajikan puluhan lauk rumahan di balik etalase kaca, keduanya menjadikan kecap manis sebagai bumbu kunci yang menentukan kepuasan lidah pelanggan.</p>

<p>Dalam operasional angkringan dan warteg, kecap manis memegang peran ganda yang sangat vital: sebagai bumbu masak utama di dapur (untuk baceman tahu tempe, orek tempe basah, semur telur, semur jengkol, tumis kerang, hingga bumbu oles bakaran sate usus dan telur puyuh) sekaligus sebagai kecap meja saji yang dituangkan langsung oleh pembeli ke atas piring nasi hangat. Jika menggunakan kecap yang terlalu encer, berasa manis gula sintetis semata tanpa kedalaman umami kedelai, atau meninggalkan rasa getir saat dipanaskan di atas bara arang anglo, pelanggan akan segera menyadari penurunan kualitas masakan Anda.</p>

<p>Guna menjawab kebutuhan para pemilik warung makan dan pengelola kemitraan angkringan di seluruh Indonesia, PT Wowin Purnomo Putera melalui My Wowin menghadirkan rangkaian pilihan kecap manis gurih untuk usaha angkringan & warteg dalam kemasan pouch isi ulang dan botol saji praktis dengan harga grosir langsung dari pabrik. Seluruh produk kecap resmi kami telah terdaftar di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjamin keamanan pangan, kehalalan, dan konsistensi rasa juara di setiap tetesnya.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Bumbu Angkringan & Warteg (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#peran-kecap-angkringan-warteg" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Karakter Rasa Manis Gurih Sangat Krusial bagi Angkringan & Warteg</a></li>
        <li><a href="#kriteria-kecap-manis-gurih" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Kriteria Pilihan Kecap Manis Gurih untuk Usaha Angkringan & Warteg</a></li>
        <li><a href="#rekomendasi-kemasan-pouch-botol" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Rekomendasi Varian Kemasan Pouch & Botol: Wowin, Rajaku, dan Jangkar</a></li>
        <li><a href="#tabel-komparasi-varian-kecap" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan Spesifikasi: Wowin vs Rajaku vs Jangkar (Non-Curah)</a></li>
        <li><a href="#resep-olesan-angkringan-dan-orek-warteg" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Rahasia Racikan Bumbu Oles Sate Angkringan & Orek Tempe Warteg Legit</a></li>
        <li><a href="#analisis-hpp-angkringan-warteg" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Analisis Efisiensi HPP: Penghematan Modal Belanja Kecap Bulanan</a></li>
        <li><a href="#faq-kecap-angkringan-warteg" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Pasokan Kecap Angkringan & Warteg (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-cara-order" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Cara Pesan Grosir Kemasan Pouch dan Botol Resmi</a></li>
    </ul>
</div>

<h2 id="peran-kecap-angkringan-warteg">Mengapa Karakter Rasa Manis Gurih Sangat Krusial bagi Angkringan & Warteg</h2>

<p>Berbeda dengan masakan restoran Barat yang mengandalkan saus emulsi, kekuatan utama kuliner angkringan Jawa dan masakan warteg terletak pada harmoni rasa manis legit gula merah kelapa dan gurih alami fermentasi kacang kedelai. Di gerobak angkringan, pembeli menyukai sensasi sate usus, sate telur puyuh, sate kulit, kepala ayam bacem, dan tempe tahu bacem yang dibakar ulang sebentar di atas bara arang sambil diolesi kecap kental hingga mengeluarkan aroma asap karamel yang menggugah selera.</p>

<p>Sementara itu, di etalase warteg, deretan menu favorit pelanggan seperti orek tempe basah, semur tahu kentang, telur pindang kecap, ayam kecap pedas manis, hingga tumis kerang dara sangat mengandalkan daya rekat serta warna cokelat kehitaman alami dari kecap manis. Apabila pedagang menggunakan pilihan kecap manis gurih untuk usaha angkringan & warteg yang tepat, warna masakan di etalase akan tetap tampak segar berkilau dari pagi hingga malam hari tanpa berubah pucat atau berair.</p>

<h2 id="kriteria-kecap-manis-gurih">5 Kriteria Pilihan Kecap Manis Gurih untuk Usaha Angkringan & Warteg</h2>

<p>Sebelum menentukan merek kecap untuk mengisi dapur warteg maupun gerobak angkringan Anda, pastikan produk tersebut memenuhi lima indikator mutu kuliner berikut:</p>

<ul>
    <li>Perpaduan Manis Gula Kelapa & Gurih Kedelai Seimbang: Kecap yang ideal tidak sekadar manis nyegrak di lidah, melainkan memiliki fondasi rasa gurih (umami) alami dari ekstrak fermentasi kedelai pilihan dan sentuhan garam mineral berkualitas.</li>
    <li>Viskositas Kental Pekat yang Irit Pemakaian: Tekstur kecap yang kental merata memastikan satu hingga dua sendok makan saja sudah cukup untuk menghitamkan dan membumbui satu wajan besar orek tempe atau puluhan tusuk sate angkringan.</li>
    <li>Daya Karamelisasi Sempurna di Atas Arang & Wajan: Saat terkena panas bara anglo angkringan maupun wajan tumisan warteg, kecap harus mampu terkaramelisasi menjadi lapisan mengkilap yang harum tanpa cepat gosong menghitam atau berasa pahit.</li>
    <li>Kemasan Pouch & Botol yang Praktis dan Higienis: Penggunaan kemasan standing pouch berfitur autolock dan botol saji plastik maupun kaca memudahkan penuangan di ruang gerobak yang terbatas, menjaga kebersihan meja makan pelanggan, serta mencegah risiko tumpah.</li>
    <li>Harga Pabrik Tangan Pertama yang Menjaga HPP: Mengingat harga seporsi nasi kucing angkringan dan paket nasi sayur warteg sangat terjangkau bagi kantong masyarakat luas, harga beli kecap per kemasan harus ekonomis agar margin laba bersih pedagang tetap tebal.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/varian-kecap-manis-gurih-pouch-botol-angkringan-warteg.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="rekomendasi-kemasan-pouch-botol">Rekomendasi Varian Kemasan Pouch & Botol: Wowin, Rajaku, dan Jangkar</h2>

<p>PT Wowin Purnomo Putera memproduksi tiga lini merek kecap manis legendaris dalam kemasan pouch dan botol praktis yang dapat disesuaikan dengan segmen pelanggan angkringan maupun warteg Anda:</p>

<h3 id="kecap-manis-wowin-himalaya">1. Kecap Manis Wowin Garam Himalaya (Pouch 600g, Botol 625 ml, Botol Kaca 380g & 192g)</h3>
<p>Varian unggulan premium yang menjadi pelopor kecap manis dengan kandungan garam kristal pink Himalaya kaya 84 mineral alami, berpadu dengan gula merah kelapa murni dan kedelai pilihan. Menghasilkan rasa manis legit dengan gurih asin yang lembut (mellow saltiness), sangat cocok untuk angkringan konsep modern (angkringan kafe) dan warteg bersih yang mengutamakan kelezatan kelas atas. Tersedia dalam kemasan isi ulang hemat <a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a>, kemasan botol dapur <a href="/products/12" class="text-emerald-600 underline font-medium">Wowin Botol Plastik 625 ml (690 gram)</a>, serta botol kaca elegan untuk meja pelanggan <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a> dan <a href="/products/51" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 192 Gram</a>.</p>

<h3 id="kecap-manis-rajaku-premium">2. Kecap Manis Rajaku Premium Gold & Rajaku Hijau (Pouch 780g & Botol 500 ml)</h3>
<p>Diformulasikan dengan persentase sari kacang kedelai tinggi (22%) dan gula kelapa pilihan, Kecap Manis Rajaku menawarkan karakter rasa gurih kedelai yang sangat kuat dan meresap hingga ke bagian dalam serat tahu, tempe, daging ayam, maupun telur rebus. Varian ini adalah favorit utama pemilik warteg untuk memasak semur, baceman, dan tumisan harian, sekaligus sangat praktis diletakkan di meja gerobak. Tersedia dalam kemasan isi ulang besar <a href="/products/25" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Pouch 700 gr</a>, kemasan botol beralur ergonomis <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, dan varian <a href="/products/54" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Hijau Botol 500 ml</a>.</p>

<h3 id="kecap-manis-jangkar-merah">3. Kecap Manis Jangkar Merah (Botol 500 ml & Pouch 550 ml)</h3>
<p>Solusi paling ekonomis untuk menekan HPP bumbu hingga titik terendah tanpa mengorbankan kualitas warna dan daya rekat. Kecap Kedelai Manis Jangkar memiliki ketahanan panas yang luar biasa saat digunakan membakar ratusan tusuk sate usus, sate kulit, dan sate telur puyuh di atas arang angkringan. Warna cokelat karamelnya langsung keluar merata hanya dengan olesan tipis. Dapatkan produk resminya di <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a>.</p>

<h2 id="tabel-komparasi-varian-kecap">Tabel Perbandingan Spesifikasi: Wowin vs Rajaku vs Jangkar (Non-Curah)</h2>

<p>Tabel berikut merangkum perbandingan spesifikasi ketiga merek resmi PT Wowin Purnomo Putera dalam kemasan pouch dan botol untuk memudahkan Anda memilih kombinasi produk terbaik bagi usaha kuliner Anda:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Spesifikasi</th>
                <th class="py-3 px-4">Kecap Manis Wowin</th>
                <th class="py-3 px-4">Kecap Manis Rajaku</th>
                <th class="py-3 px-4">Kecap Manis Jangkar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Keunggulan Bahan Utama</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Gula Kelapa, Kedelai & Garam Himalaya</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Gula Merah & Ekstrak Kedelai Tinggi (22%)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Gula Merah Karamel & Kedelai Pilihan</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Profil Cita Rasa</td>
                <td class="py-3 px-4 text-gray-700">Manis legit pekat, gurih lembut berkelas</td>
                <td class="py-3 px-4 text-gray-700">Gurih umami kedelai kuat, manis seimbang</td>
                <td class="py-3 px-4 text-gray-700">Manis gurih karamel, aroma bakaran kuat</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kemasan Non-Curah Tersedia</td>
                <td class="py-3 px-4 text-gray-700">Pouch 600g, Botol 625ml, Kaca 380g & 192g</td>
                <td class="py-3 px-4 text-gray-700">Pouch 700g/780g, Botol Plastik 500ml</td>
                <td class="py-3 px-4 text-gray-700">Botol Plastik 500ml, Standing Pouch 550ml</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Aplikasi Terbaik di Angkringan</td>
                <td class="py-3 px-4 text-gray-700">Kecap meja saji pelanggan & bacem premium</td>
                <td class="py-3 px-4 text-gray-700">Ungkepan tahu tempe bacem & kepala ayam</td>
                <td class="py-3 px-4 text-gray-700">Bumbu oles bakaran sate usus, kulit & puyuh</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Aplikasi Terbaik di Warteg</td>
                <td class="py-3 px-4 text-gray-700">Ayam kecap spesial, semur daging & meja saji</td>
                <td class="py-3 px-4 text-gray-700">Semur tahu telur, orek tempe basah & oseng</td>
                <td class="py-3 px-4 text-gray-700">Tumis kangkung, bihun goreng & mie goreng</td>
            </tr>
        </tbody>
    </table>
</div>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/etalase-warteg-bumbu-kecap-manis-gurih-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="resep-olesan-angkringan-dan-orek-warteg">Rahasia Racikan Bumbu Oles Sate Angkringan & Orek Tempe Warteg Legit</h2>

<p>Dengan mengandalkan pilihan kecap manis gurih untuk usaha angkringan & warteg dari PT Wowin Purnomo Putera, Anda dapat mempraktikkan dua resep andalan yang terbukti meningkatkan penjualan harian:</p>

<h3 id="racikan-olesan-sate-angkringan">1. Racikan Bumbu Oles Bakaran Sate Angkringan (Anti Gosong & Harum Menggoda)</h3>
<p>Campurkan 250 ml Kecap Manis Rajaku atau Jangkar dari kemasan botol 500 ml dengan 3 sendok makan Kecap Manis Wowin Pouch 600g, 2 siung bawang putih halus yang telah ditumis matang bersama 2 sendok makan minyak goreng, setengah sendok teh ketumbar bubuk, dan 1 sendok makan air asam jawa. Gunakan kuas bersih untuk mengoleskan racikan ini pada sate usus, sate telur puyuh, sate ati ampela, dan tempe bacem sesaat sebelum diangkat dari bara arang. Lapisan karamel gula kelapanya akan mengunci kelembapan sate dan memancarkan kilau cokelat keemasan yang memikat mata pembeli.</p>

<h3 id="racikan-orek-tempe-warteg">2. Kunci Orek Tempe Basah & Semur Tahu Telur Khas Warteg yang Tahan Seharian</h3>
<p>Untuk memasak 2 kilogram tempe potong dadu atau 30 butir telur rebus di dapur warteg, tumis bumbu iris (bawang merah, bawang putih, cabai merah besar, lengkuas, dan daun salam) hingga benar-benar matang dan bebas kandungan air mentah. Masukkan tempe atau telur bersama sedikit air kaldu, lalu tuangkan 150 ml Kecap Manis Wowin atau Rajaku kemasan pouch. Masak dengan api kecil hingga bumbu menyusut dan menyelimuti permukaan lauk secara merata. Berkat kemurnian gula kelapa dan garam Himalaya pada Kecap Wowin, orek tempe basah dan semur warteg Anda tidak mudah basi dan tetap mengkilap segar di etalase hingga malam hari.</p>

<h2 id="analisis-hpp-angkringan-warteg">Analisis Efisiensi HPP: Penghematan Modal Belanja Kecap Bulanan</h2>

<p>Dalam manajemen keuangan warung makan dan angkringan, kebocoran biaya sering terjadi akibat membeli kecap kemasan eceran di warung kelontong dengan harga ritel yang mahal. Mari kita hitung simulasi penghematan biaya operasional ketika Anda beralih ke pilihan kecap manis gurih untuk usaha angkringan & warteg langsung dari distributor resmi My Wowin:</p>

<ul>
    <li>Belanja Eceran Merek Ritel Pasaran: Harga kecap kemasan pouch 520 ml - 600g di pasaran rata-rata mencapai Rp24.000 hingga Rp28.000 per bungkus, atau botol plastik seharga Rp22.000. Untuk warteg atau angkringan ramai yang menghabiskan 2 bungkus/botol per hari (60 pcs per bulan), biaya belanja kecap mencapai Rp1.320.000 hingga Rp1.680.000 per bulan.</li>
    <li>Belanja Grosir Kemasan Pouch & Botol di My Wowin: Dengan mengkombinasikan Rajaku Botol 500 ml (mulai Rp9.100/pcs), Jangkar Merah Botol 500 ml (Rp9.999/pcs), Rajaku Pouch 700g (Rp17.500/pcs), serta Kecap Manis Wowin Pouch 600g untuk meja saji, rata-rata pengeluaran untuk 60 kemasan per bulan hanya berkisar Rp650.000 hingga Rp950.000.</li>
</ul>

<p>Artinya, pemilik usaha angkringan dan warteg dapat mengantongi penghematan bersih antara Rp450.000 hingga Rp700.000 setiap bulan per titik usaha! Bagi mitra juragan yang mengelola 5 cabang gerobak angkringan, penghematan HPP bumbu ini setara dengan tambahan laba bersih lebih dari Rp3.000.000 per bulan. Pelajari juga strategi belanja hemat lainnya pada artikel <a href="/artikels/beli-kecap-manis-pouch-600-gram-murah-langsung-produsen" class="text-emerald-600 underline font-medium">beli kecap manis pouch 600 gram murah langsung produsen</a> serta ulasan manfaat kesehatan pada <a href="/artikels/kecap-manis-garam-himalaya-solusi-lezat-lebih-sehat" class="text-emerald-600 underline font-medium">kecap manis garam himalaya solusi lezat lebih sehat</a>.</p>

<h2 id="faq-kecap-angkringan-warteg">Tanya Jawab Seputar Pasokan Kecap Angkringan & Warteg (FAQ)</h2>

<h3>Kemasan mana yang paling praktis untuk gerobak angkringan yang ruang simpannya sempit?</h3>
<p>Untuk gerobak angkringan, kombinasi terbaik adalah menggunakan kemasan botol plastik 500 ml (Rajaku atau Jangkar) untuk wadah olesan bakaran dan meja saji pembeli karena botolnya kokoh, tidak mudah pecah, dan nyaman digenggam, lalu menyediakan stok isi ulang menggunakan kemasan standing pouch 600g atau 700g yang dilengkapi tutup autolock rapat.</p>

<h3>Apakah Kecap Manis Wowin, Rajaku, dan Jangkar bisa dipesan per karton (dos) dengan harga grosir?</h3>
<p>Tentu saja. Seluruh varian kemasan botol kaca 192g & 380g, botol plastik 500 ml & 625 ml, hingga standing pouch 600g & 700g tersedia dalam satuan kartonan (koli) dengan potongan harga grosir pabrik tangan pertama yang sangat menguntungkan bagi pemilik warteg dan juragan angkringan.</p>

<h3>Apakah warna kecap pada masakan warteg akan berubah pucat jika dipajang seharian di etalase?</h3>
<p>Tidak. Kecap produksi PT Wowin Purnomo Putera menggunakan karamelisasi gula merah kelapa asli tanpa pewarna sintetis murahan, sehingga warna cokelat kehitaman pada orek tempe, semur tahu, dan baceman tetap pekat berkilau dan menggugah selera sepanjang jam operasional warung.</p>

<h2 id="kesimpulan-dan-cara-order">Kesimpulan & Cara Pesan Grosir Kemasan Pouch dan Botol Resmi</h2>

<p>Menjatuhkan pilihan kecap manis gurih untuk usaha angkringan & warteg pada lini produk resmi PT Wowin Purnomo Putera (Wowin Garam Himalaya, Rajaku Premium Gold, dan Jangkar Merah) adalah investasi cerdas untuk menjaga loyalitas pelanggan sekaligus meningkatkan keuntungan harian usaha Anda. Kemasan pouch dan botol yang praktis, legalitas resmi BPOM serta Halal MUI, dan cita rasa manis gurih autentik siap menjadikan angkringan dan warteg Anda primadona kuliner di lingkungan sekitar.</p>

<p>Untuk mendapatkan harga grosir pabrik terbaik hari ini, ikuti tiga langkah praktis berikut:</p>
<ol class="space-y-1.5 text-xs sm:text-sm text-gray-700 pl-4 list-decimal my-3">
    <li>Buka halaman <a href="/products" class="text-emerald-600 underline font-medium">Katalog Produk My Wowin</a> dan pilih varian kemasan pouch 600g/700g atau botol 500 ml/380g sesuai kebutuhan dapur Anda.</li>
    <li>Buat akun kemitraan usaha secara gratis di laman <a href="/register" class="text-emerald-600 underline font-medium">Registrasi Mitra Kuliner</a> untuk menikmati diskon grosir kartonan dan program poin rewards.</li>
    <li>Hubungi tim Sales distribusi kami melalui tombol WhatsApp di bawah ini untuk konsultasi paket sampel dan jadwal pengiriman langsung ke lokasi warung atau gerobak Anda.</li>
</ol>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Dapatkan Harga Grosir Kecap Angkringan & Warteg Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Pesan langsung Kecap Manis Wowin, Rajaku, dan Jangkar kemasan Pouch & Botol dari pabrik PT Wowin Purnomo Putera. Jaminan harga tangan pertama, halal, dan pengiriman cepat.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20Pilihan%20Kecap%20Manis%20Gurih%20untuk%20Usaha%20Angkringan%20dan%20Warteg%20kemasan%20Pouch%20dan%20Botol" 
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
