<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelKecapJerigenAyamBakarSeeder extends Seeder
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

        $judul = 'Kecap Manis Jerigen Terbaik untuk Usaha Ayam Bakar';
        $slug = 'kecap-manis-jerigen-terbaik-untuk-usaha-ayam-bakar';

        $fotoArtikel = [
            'foto_artikel/cover-kecap-manis-jerigen-terbaik-untuk-usaha-ayam-bakar.jpg',
            'foto_artikel/pilihan-jerigen-kecap-manis-usaha-ayam-bakar.jpg',
            'foto_artikel/teknik-oles-bakar-glazur-kecap-manis-ayam-bakar.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Memilih kecap manis jerigen terbaik untuk usaha ayam bakar merupakan keputusan strategis yang secara langsung menentukan kelezatan rasa, daya pikat visual hidangan, serta efisiensi margin keuntungan operasional dapur Anda. Dalam lanskap industri kuliner Nusantara, menu ayam bakar menempati posisi istimewa sebagai hidangan favorit lintas generasi. Mulai dari warung tenda pecel lele kaki lima, depot makan siang keluarga, restoran ayam bakar khas Solo dan Kalasan, hingga jasa katering prasmanan pesta pernikahan dan nasi kotak korporat yang memproduksi ratusan porsi setiap harinya.</p>

<p>Kunci utama kesempurnaan sepotong ayam bakar tidak hanya terletak pada bumbu ungkep rempahnya, melainkan pada lapisan glazur karamel yang menyelimuti permukaan kulit dan daging ayam saat bersentuhan dengan panggangan api arang. Kecap yang terlalu encer atau menggunakan pemanis buatan akan langsung menetes terbuang ke dalam bara api, menciptakan asap pekat yang menyengat, serta menghasilkan kerak hangus hitam yang getir dan pahit. Sebaliknya, kecap manis berkualitas tinggi dengan bahan baku gula nira kelapa murni dan kedelai hitam fermentasi alami mampu menciptakan lapisan karamelisasi mengkilap (*glistening caramelized glaze*) yang merekat erat, menghadirkan aroma bakaran (*smoky aroma*) yang harum menggugah selera, dan meresapkan rasa manis gurih yang legit hingga ke serat daging terdalam.</p>

<p>Untuk mendukung produktivitas dan profitabilitas para pegiat bisnis kuliner bakar, <strong>PT Wowin Purnomo Putera</strong> melalui portal <strong>My Wowin</strong> menghadirkan rangkaian kecap manis jerigen terbaik untuk usaha ayam bakar dalam kemasan komersial 6,2 kg hingga 26 kg. Diproduksi dengan standar higienitas industri modern, seluruh produk kami telah mengantongi sertifikasi izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjamin konsistensi mutu rasa dan keamanan pangan terbaik bagi seluruh pelanggan setia Anda.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Memilih Kecap Jerigen Ayam Bakar (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#peran-vital-kecap-ayam-bakar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Peran Krusial Kecap Manis dalam Menentukan Mutu Olahan Ayam Bakar Komersial</a></li>
        <li><a href="#kriteria-kecap-jerigen-ideal" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Kriteria Mutlak Kecap Manis Jerigen Terbaik untuk Usaha Ayam Bakar</a></li>
        <li><a href="#katalog-jerigen-wowin-food" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Rekomendasi Varian Jerigen Wowin Food untuk Efisiensi Skala Usaha Kuliner</a></li>
        <li><a href="#tabel-komparasi-kecap-jerigen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Komparasi: Kecap Manis Jerigen Wowin vs Kecap Encer Pasaran</a></li>
        <li><a href="#rahasia-teknik-glazur-ayam-bakar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Rahasia Formulasi Bumbu Oles & Teknik Bakar Ayam Glazur Karamel Mengkilap</a></li>
        <li><a href="#analisis-efisiensi-hpp-dapur" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Analisis Penghematan HPP: Mengapa Beralih ke Kemasan Jerigen Komersial</a></li>
        <li><a href="#faq-kecap-ayam-bakar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Pengadaan Kecap Jerigen Ayam Bakar (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kemitraan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Cara Memesan Kecap Jerigen Langsung dari Pabrik Wowin</a></li>
    </ul>
</div>

<h2 id="peran-vital-kecap-ayam-bakar">Peran Krusial Kecap Manis dalam Menentukan Mutu Olahan Ayam Bakar Komersial</h2>

<p>Dalam bisnis kuliner daging panggang, kecap manis bukan sekadar bahan penyedap tambahan di akhir proses memasak, melainkan fondasi bumbu utama yang menjalankan dua fungsi teknis krusial: media penetrasi rasa (*marinade infusion*) dan agen karamelisasi permukaan (*surface glazing agent*).</p>

<p>Pada tahap perebusan atau ungkep, molekul gula alami dan kedelai hitam berfungsi melunakkan tekstur serat daging ayam serta mengikat sari rempah seperti bawang putih, ketumbar, lengkuas, dan serai agar menyerap hingga ke lapisan tulang. Sementara saat proses pemanggangan di atas panggangan arang batok kelapa atau gas salamander, panas tinggi memicu reaksi karamelisasi dan reaksi Maillard pada kecap manis. Hasilnya adalah pembentukan warna cokelat gelap berkilau yang menggoda, aroma asap panggang khas yang memikat dari kejauhan, serta tekstur kulit ayam yang sedikit renyah di luar namun sangat lembut dan berair (*juicy*) di dalam.</p>

<p>Kualitas kecap yang Anda gunakan akan langsung tercermin pada penilaian konsumen. Ayam bakar yang disajikan dengan bumbu kecap kental yang terkaramelisasi sempurna selalu meninggalkan kesan mewah, lezat, dan bernilai jual tinggi, mendorong pelanggan untuk melakukan pembelian ulang (*repeat order*) secara berkelanjutan.</p>

<h2 id="kriteria-kecap-jerigen-ideal">5 Kriteria Mutlak Kecap Manis Jerigen Terbaik untuk Usaha Ayam Bakar</h2>

<p>Sebelum memutuskan distributor pemasok bumbu bagi dapur resto Anda, pastikan produk yang Anda pilih memenuhi standar mutu kecap manis jerigen terbaik untuk usaha ayam bakar berikut ini:</p>

<ul>
    <li><strong>Kekentalan Alami Tanpa Pengental Buatan Berlebih:</strong> Viskositas bumbu harus cukup pekat sehingga cairan olesan menempel kokoh pada permukaan daging ayam saat dibolak-balik di atas kisi panggangan, bukan menetes jatuh ke dasar panggangan yang memicu timbunan abu hitam.</li>
    <li><strong>Kadar Karamelisasi Gula Kelapa Asli Tinggi:</strong> Bahan baku nira kelapa murni menghasilkan lapisan *glaze* mengilap alami yang tahan panas tinggi. Kecap yang didominasi sirup jagung fruktosa atau pemanis sintetis sangat rentan gosong dan meninggalkan rasa getir tajam yang merusak cita rasa hidangan.</li>
    <li><strong>Keseimbangan Rasa Gurih dan Manis (Umami Balance):</strong> Kecap berkualitas memiliki perpaduan rasa manis legit yang dalam dengan sentuhan gurih fermented bean yang kaya. Kehadiran mineral alami seperti garam pink Himalaya pada varian unggulan Wowin semakin memperkuat dimensi rasa gurih alami pada setiap olesan bumbu.</li>
    <li><strong>Daya Penetrasi Serat Daging yang Cepat:</strong> Saat dipakai untuk bumbu ungkep presto maupun marinasi basah semalaman, kecap harus mampu meresap secara merata sehingga daging bagian dalam tidak hambar atau pucat.</li>
    <li><strong>Kemasan Jerigen Ergonomis dan Higienis:</strong> Jerigen berkualitas industri terbuat dari material HDPE *food-grade* tebal dengan tutup ganda anti-bocor dan pegangan kokoh, memudahkan staf dapur saat menuang cairan bumbu ke wadah kerja harian tanpa risiko tumpah.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/pilihan-jerigen-kecap-manis-usaha-ayam-bakar.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="katalog-jerigen-wowin-food">Rekomendasi Varian Jerigen Wowin Food untuk Efisiensi Skala Usaha Kuliner</h2>

<p>PT Wowin Purnomo Putera menyediakan beragam varian kecap manis jerigen komersial yang dirancang khusus untuk memenuhi kebutuhan berbagai skala bisnis kuliner bakar:</p>

<h3 id="kecap-wowin-jerigen-6kg">1. Kecap Manis Wowin Jirigen 6,2 Kg (Pilihan Terpopuler Resto & Depot Kuliner)</h3>
<p>Varian andalan para pemilik depot makan, kedai ayam bakar, resto sate, dan katering harian. Diformulasikan dengan ekstrak kedelai hitam fermentasi tradisional dan gula kelapa bermutu tinggi, serta diperkaya mineral mikro alami garam pink Himalaya. Memiliki tekstur kental pekat berwarna hitam legam dengan kilau alami yang menawan. Sangat hemat, praktis diletakkan di rak bumbu dapur, dan mudah dituang ke mangkuk bumbu oles harian. Pesan langsung melalui <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Jirigen 6,2 Kg</a>.</p>

<h3 id="kecap-wowin-jerigen-26kg">2. Kecap Manis Wowin Jirigen Jumbo 26 Kg (Solusi Usaha Skala Industri & Katering Akbar)</h3>
<p>Pilihan paling hemat bagi dapur katering berskala ratusan hingga ribuan boks, pabrik pengolahan daging unggas marinasi, serta rantai waralaba ayam bakar dengan banyak cabang. Menghadirkan rasio biaya per kilogram terendah di kelasnya. Jerigen jumbo dilengkapi tutup ulir berpelindung dan struktur bodi polietilena ekstra tebal yang aman untuk penyimpanan bertumpuk di gudang. Dapatkan penawaran grosir di <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h3 id="kecap-rajaku-jerigen">3. Kecap Manis Rajaku Jerigen (Karakter Legit Gurih Tradisional Khas Masakan Jawa)</h3>
<p>Bagi pelaku usaha kuliner yang menyajikan Ayam Bakar Klaten, Ayam Bakar Bumbu Rujak, atau baceman khas Solo-Jogja, lini produk Rajaku menawarkan aroma rempah fermentasi yang lebih harum dengan karakter manis gurih klasik yang sangat otentik. Tersedia dalam ukuran jerigen praktis untuk menunjang kelancaran operasional dapur resto Anda.</p>

<h3 id="kecap-jangkar-jerigen">4. Kecap Manis Jangkar Jerigen (Pilihan Ekonomis Spesialis Wajan Besar & Tenda Bakaran)</h3>
<p>Kecap Manis Jangkar dirancang secara presisi bagi pengusaha warung tenda pecel ayam, nasi goreng bakaran wajan besar, dan pedagang kaki lima yang mengutamakan kecepatan karamelisasi warna dengan HPP bumbu yang sangat kompetitif. Cek katalog bumbu komersial kami lainnya pada artikel <a href="/artikels/rekomendasi-merk-kecap-manis-yang-bagus-untuk-sate" class="text-emerald-600 font-bold hover:underline">rekomendasi merk kecap manis yang bagus untuk sate</a>.</p>

<h2 id="tabel-komparasi-kecap-jerigen">Tabel Komparasi: Kecap Manis Jerigen Wowin vs Kecap Encer Pasaran</h2>

<p>Berikut perbandingan teknis antara penggunaan kecap manis jerigen resmi dari Wowin Food dengan kecap pasaran berkualitas rendah dalam operasional usaha ayam bakar:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Kualitas</th>
                <th class="py-3 px-4">Kecap Manis Jerigen Wowin Food</th>
                <th class="py-3 px-4">Kecap Pasaran / Encer Murahan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Bahan Pemanis Utama</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">100% Gula Nira Kelapa Alami Pilihan</td>
                <td class="py-3 px-4 text-gray-600">Campuran Sirup Jagung / Gula Tetes Sintetis</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Efek Glazur di Atas Panggangan</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Mengkilap keemasan pekat, menempel rapat di kulit</td>
                <td class="py-3 px-4 text-gray-600">Encer, mudah luntur menetes, warna kusam pucat</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Ketahanan Terhadap Panas Bara</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Tahan pembakaran suhu tinggi, aroma harum asap manis</td>
                <td class="py-3 px-4 text-gray-600">Cepat gosong berkerak hitam pekat dan berasa pahit</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Penetrasi Daging Ungkep</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Meresap cepat dan merata hingga ke tulang ayam</td>
                <td class="py-3 px-4 text-gray-600">Hanya mewarnai bagian luar, bagian dalam tawar</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Komposisi Garam</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Garam Pink Himalaya (Kaya Mineral Mikro)</td>
                <td class="py-3 px-4 text-gray-600">Garam dapur refinasi biasa tanpa mineral pelengkap</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Jaminan Mutu & Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Resmi BPOM RI & Halal Kemenag RI / MUI</td>
                <td class="py-3 px-4 text-gray-600">Seringkali industri rumahan tanpa izin edar resmi</td>
            </tr>
        </tbody>
    </table>
</div>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/teknik-oles-bakar-glazur-kecap-manis-ayam-bakar.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="rahasia-teknik-glazur-ayam-bakar">Rahasia Formulasi Bumbu Oles & Teknik Bakar Ayam Glazur Karamel Mengkilap</h2>

<p>Kualitas kecap manis jerigen terbaik untuk usaha ayam bakar akan menghasilkan hasil maksimal apabila dipadukan dengan teknik pengolahan dapur yang tepat. Berikut panduan praktis racikan bumbu oles profesional yang digunakan oleh para koki restoran ayam bakar terkemuka:</p>

<h3 id="tahap-ungkep-marinasi">1. Tahap Ungkep (Penguncian Rasa ke Serat Daging)</h3>
<p>Haluskan bawang merah, bawang putih, ketumbar sangrai, kemiri, kunyit, dan jahe. Tumis bumbu halus bersama daun salam, lengkuas memar, dan serai hingga matang harum. Masukkan potongan daging ayam (bagian paha atau dada), tuangkan air kelapa atau air kaldu secukupnya, lalu tambahkan Kecap Manis Wowin dengan takaran 3 sendok makan per 1 kg daging ayam. Ungkep dengan api sedang tertutup hingga air menyusut dan daging empuk. Kecap Wowin akan meresap sempurna ke dalam pori-pori daging sekaligus mengunci kelembapan alaminya (*moisture lock*).</p>

<h3 id="tahap-racikan-olesan">2. Tahap Meracik Bumbu Oles Glazur (*Master Glaze*)</h3>
<p>Siapkan wadah khusus untuk bumbu olesan pembakaran dengan perbandingan berikut:</p>
<ul>
    <li>500 ml <strong>Kecap Manis Wowin Jirigen 6,2 Kg</strong></li>
    <li>100 gram margarin atau mentega leleh (memberikan aroma gurih gurih harum dan efek kilau ekstra)</li>
    <li>100 ml sisa air kaldu ungkep kental yang telah disaring</li>
    <li>1 sendok makan air perasan jeruk limau segar (menyeimbangkan rasa manis dan mengangkat kesegaran aroma)</li>
    <li>Opsional: 2 sendok makan <a href="/products/40" class="text-emerald-600 font-bold hover:underline">Saos Sambal Cabe Tani</a> untuk varian menu Ayam Bakar Pedas Manis</li>
</ul>

<h3 id="tahap-teknik-membakar">3. Tahap Pembakaran & Pengolesan Berlapis (*Layered Glazing*)</h3>
<p>Letakkan potongan ayam ungkep di atas kisi panggangan arang yang telah membara merah rata (hindari api menyala langsung). Panggang selama 2 menit pertama hingga kulit mengering. Celupkan kuas oles ke dalam racikan *master glaze*, lalu oleskan secara merata ke seluruh permukaan ayam. Balikkan ayam, olesi sisi sebaliknya, dan ulangi proses pengolesan sebanyak 2 hingga 3 lapis tipis. Panas arang akan mengubah gula kelapa alami Kecap Wowin menjadi lapisan karamel keemasan mengkilap dengan aroma bakaran yang sangat sedap tanpa risiko gosong.</p>

<h2 id="analisis-efisiensi-hpp-dapur">Analisis Penghematan HPP: Mengapa Beralih ke Kemasan Jerigen Komersial</h2>

<p>Bagi pelaku bisnis kuliner yang mengolah rata-rata 30 hingga 50 ekor ayam per hari, penggunaan kemasan botol kaca kecil 275 ml atau kemasan eceran di warung kelontong menyebabkan inefisiensi biaya operasional yang luar biasa. Kemasan retail membebankan biaya produksi kemasan dan margin distribusi berlapis ke dalam harga jual produk.</p>

<p>Sebagai ilustrasi komparasi modal dapur:</p>
<ul>
    <li><strong>Membeli Eceran Botol / Pouch Kecil di Minimarket:</strong> Rata-rata biaya kecap manis mencapai Rp30.000 hingga Rp36.000 per kilogram. Untuk konsumsi 1,5 kg kecap per hari, pengeluaran bumbu mencapai Rp1.350.000 - Rp1.620.000 per bulan.</li>
    <li><strong>Beralih ke Kecap Manis Wowin Jerigen 6,2 Kg atau 26 Kg:</strong> Biaya belanja bumbu terpangkas menjadi sekitar Rp18.000 hingga Rp22.000 per kilogram dengan harga grosir langsung dari pabrik. Usaha Anda dapat menghemat hingga <strong>Rp450.000 - Rp650.000 per bulan</strong> hanya dari satu pos bumbu kecap manis saja!</li>
</ul>

<p>Bagi pengusaha katering dan resto besar, akumulasi efisiensi ini setara dengan penghematan modal operasional belasan juta rupiah per tahun yang dapat dialokasikan untuk pengembangan cabang atau strategi promosi usaha Anda. Pelajari juga strategi efisiensi dapur katering kami pada ulasan <a href="/artikels/kecap-manis-jerigen-6-kg-murah-katering-resto" class="text-emerald-600 font-bold hover:underline">kecap manis jerigen 6 kg murah katering resto</a>.</p>

<h2 id="faq-kecap-ayam-bakar">Tanya Jawab Pengadaan Kecap Jerigen Ayam Bakar (FAQ)</h2>

<h3>Apakah kecap manis jerigen Wowin mudah membuat panggangan arang gosong?</h3>
<p>Tidak. Formulasi Kecap Manis Wowin menggunakan 100% gula nira kelapa murni bermutu tinggi tanpa campuran sirup glukosa buatan atau tetes tebu murahan. Gula kelapa murni memiliki titik karamelisasi yang sangat stabil di atas suhu api panggangan, membentuk lapisan glazur mengilap tanpa cepat berubah menjadi kerak arang hitam yang pahit.</p>

<h3>Berapa lama masa simpan (shelf-life) Kecap Manis Wowin kemasan jerigen setelah segel dibuka?</h3>
<p>Kecap Manis Wowin memiliki masa kedaluwarsa resmi hingga 24 bulan sejak tanggal produksi. Setelah segel dibuka di dapur operasional, produk tetap aman dan stabil kualitas rasanya selama 6 hingga 12 bulan pada suhu ruang dapur yang kering dan terlindung dari paparan sinar matahari langsung, asalkan tutup jerigen selalu dirapatkan kembali setelah digunakan.</p>

<h3>Bagaimana cara memperoleh sampel tester kecap untuk uji coba resep dapur resto kami?</h3>
<p>Kami sangat memahami pentingnya uji coba resep bagi para koki dan pemilik bisnis kuliner. Anda dapat menghubungi tim sales representatif My Wowin untuk mengajukan sampel uji coba produk (*free cooking sample*) ke lokasi restoran atau katering Anda sebelum memutuskan volume pemesanan rutin.</p>

<h2 id="kesimpulan-dan-kemitraan">Kesimpulan & Cara Memesan Kecap Jerigen Langsung dari Pabrik Wowin</h2>

<p>Menggunakan kecap manis jerigen terbaik untuk usaha ayam bakar adalah investasi rasa dan efisiensi modal yang menentukan kemajuan bisnis kuliner Anda dalam jangka panjang. Lapisan glazur karamel yang mengkilap, penetrasi bumbu ungkep yang gurih hingga ke tulang, jaminan legalitas BPOM dan Halal resmi, serta efisiensi HPP tangan pertama pabrik menjadikan Kecap Wowin mitra dapur paling tepercaya bagi ratusan resto dan katering di Indonesia.</p>

<p>Untuk memesan pasokan bumbu jerigen dan produk pelengkap lainnya, silakan ikuti langkah praktis berikut:</p>
<ol class="space-y-1.5 text-xs sm:text-sm text-gray-700 pl-4 list-decimal my-3">
    <li>Kunjungi etalase resmi kami di <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Produk My Wowin</a> untuk memilih varian jerigen 6,2 kg atau 26 kg.</li>
    <li>Daftarkan entitas usaha Anda di laman <a href="/register" class="text-emerald-600 font-bold hover:underline">Registrasi Akun Kemitraan Resto</a> guna mengunci harga grosir pabrik jangka panjang dan prioritas jadwal armada pengiriman.</li>
    <li>Lakukan konsultasi tonase bumbu dapur atau ajukan pesanan langsung melalui layanan WhatsApp Sales Center kami.</li>
</ol>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Tingkatkan Kelezatan Ayam Bakar & Pangkas HPP Dapur Resto Anda!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan pasokan Kecap Manis Wowin Jerigen harga pabrik tangan pertama, gratis sampel dapur resto, dan jaminan pengiriman armada aman terjadwal langsung ke alamat dapur usaha Anda.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20Kecap%20Manis%20Jerigen%20Terbaik%20untuk%20Usaha%20Ayam%20Bakar" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales Dapur Kuliner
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
