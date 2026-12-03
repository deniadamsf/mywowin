<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelSupplierSaosFriedChickenSeeder extends Seeder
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

        $judul = 'Supplier Saos Tomat & Sambal untuk Usaha Fried Chicken';
        $slug = 'supplier-saos-tomat-sambal-untuk-usaha-fried-chicken';

        $fotoArtikel = [
            'foto_artikel/cover-supplier-saos-tomat-sambal-untuk-usaha-fried-chicken.jpg',
            'foto_artikel/varian-saos-raja-tomat-dan-cabe-tani-usaha-fried-chicken.jpg',
            'foto_artikel/etalase-gerobak-fried-chicken-saos-raja-tomat-cabe-tani.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Bermitra dengan 1 supplier saos tomat & sambal untuk usaha fried chicken yang resmi dan terpercaya merupakan kunci utama menjaga kerenyahan ayam goreng tepung tetap lezat hingga suapan terakhir sekaligus menekan Harga Pokok Penjualan (HPP) harian. Dalam bisnis ayam goreng krispi (fried chicken), baik skala gerobak kaki lima, booth waralaba (franchise), hingga kedai cepat saji modern, kelezatan kulit tepung yang renyah gurih tidak akan terasa lengkap tanpa kehadiran cocolan saos tomat yang asam manis segar serta saos sambal yang pedas mantap.</p>

<p>Tidak sedikit pelaku usaha fried chicken yang mengalami penurunan pelanggan hanya karena salah memilih pasokan saos pendamping. Penggunaan saos kiloan yang terlalu encer membuat lapisan tepung krispi cepat lembek saat dicocol, sedangkan saos curah tanpa izin edar sering kali meninggalkan rasa getir dan gatal di tenggorokan pembeli, terutama anak-anak dan keluarga. Oleh sebab itu, beralih ke lini produk resmi PT Wowin Purnomo Putera melalui duet andalan <a href="/products/37" class="text-emerald-600 underline font-medium">Saos Raja Tomat</a> dan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Cabe Tani</a> memberikan jaminan kualitas pangan berstandar <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan sertifikasi <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a> dengan harga grosir pabrik tangan pertama.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Saos Usaha Fried Chicken (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#peran-saos-tomat-sambal-fried-chicken" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Duet Saos Tomat & Sambal Sangat Menentukan Kesuksesan Usaha Fried Chicken?</a></li>
        <li><a href="#kriteria-saos-fried-chicken-terbaik" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Kriteria Memilih Supplier Saos Tomat & Sambal untuk Usaha Fried Chicken</a></li>
        <li><a href="#katalog-saos-raja-tomat-dan-cabe-tani" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Katalog Kemasan Saos Raja Tomat & Saos Cabe Tani untuk Gerobak dan Kedai</a></li>
        <li><a href="#tabel-komparasi-saos-fried-chicken" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan: Saos Raja Tomat & Cabe Tani vs Saos Curah Tanpa Izin</a></li>
        <li><a href="#kreasi-saus-menu-ayam-krispi" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Rahasia Racikan Saus Barbeque & Asam Manis Kekinian Berbasis Saos Raja Tomat</a></li>
        <li><a href="#analisis-hpp-saos-fried-chicken" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Simulasi Perhitungan HPP Pemakaian Saos untuk 150 Potong Fried Chicken per Hari</a></li>
        <li><a href="#faq-supplier-saos-fried-chicken" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Pertanyaan Umum Seputar Supplier Saos untuk Usaha Fried Chicken (FAQ)</a></li>
    </ul>
</div>

<h2 id="peran-saos-tomat-sambal-fried-chicken">Mengapa Duet Saos Tomat & Sambal Sangat Menentukan Kesuksesan Usaha Fried Chicken?</h2>

<p>Segmen pasar usaha fried chicken di Indonesia sangatlah luas, mulai dari anak-anak sekolah yang membeli paket ayam krispi untuk bekal makan siang, mahasiswa dan pekerja yang mencari menu makan hemat mengenyangkan, hingga ibu rumah tangga yang membeli lauk praktis untuk keluarga di rumah. Setiap kelompok pelanggan ini memiliki preferensi rasa cocolan yang berbeda namun saling melengkapi:</p>

<ul>
    <li>Saos Tomat untuk Segmen Anak-Anak dan Keluarga: Anak-anak sangat menyukai cita rasa asam manis tomat yang lembut, segar, dan tidak pedas untuk menemani paha atau sayap ayam krispi serta kentang goreng (french fries). Kehadiran saos tomat berkualitas membuat orang tua merasa tenang saat membelikan fried chicken untuk buah hati mereka.</li>
    <li>Saos Sambal untuk Pecinta Sensasi Pedas Gurih: Mayoritas konsumen dewasa di Indonesia wajib mencocol ayam goreng tepung ke dalam saos sambal yang pedas menggigit dengan aroma bawang putih yang harum guna menyeimbangkan rasa gurih minyak goreng pada kulit ayam krispi.</li>
    <li>Penentu Kerenyahan Kulit Tepung (Coating): Tekstur saos yang kental dan tidak berair menjaga kerenyahan keriting tepung (crispy flakes) agar tidak cepat basah atau lembek ketika dicocol maupun saat disajikan di atas piring makan di kedai.</li>
    <li>Bahan Dasar Saus Siram Menu Ayam Kekinian: Selain sebagai cocolan langsung, kombinasi saos tomat dan saos sambal merupakan fondasi utama pembuatan saus fire wings, saus asam manis, saus keju pedas, hingga saus barbeque untuk menu rice bowl ayam krispi.</li>
</ul>

<h2 id="kriteria-saos-fried-chicken-terbaik">5 Kriteria Memilih Supplier Saos Tomat & Sambal untuk Usaha Fried Chicken</h2>

<p>Agar bisnis ayam goreng tepung Anda memiliki daya saing tinggi di tengah ketatnya kompetisi kuliner jalanan maupun waralaba, pastikan supplier saos tomat & sambal untuk usaha fried chicken yang Anda pilih memenuhi lima standar mutu berikut:</p>

<ol>
    <li>Viskositas Kental Stabil dan Mengkilap (Glossy): Saos yang baik tidak memisahkan cairan air di permukaan saat dituang ke dalam botol pencet (squeeze bottle), mangkuk saji, maupun plastik klip cocolan pesanan bungkus.</li>
    <li>Profil Rasa Seimbang Tanpa Getir Pemanis Sintetis: Saos tomat harus menghadirkan kesegaran asam manis alami buah tomat, sedangkan saos sambal wajib menonjolkan perpaduan cabai asli dan bawang putih tanpa meninggalkan rasa pahit di pangkal lidah.</li>
    <li>Bersertifikat Resmi BPOM RI dan Halal MUI: Mengingat produk fried chicken banyak dikonsumsi oleh anak-anak sekolah dan keluarga Muslim, legalitas izin edar BPOM RI MD dan sertifikat Halal adalah syarat mutlak yang tidak boleh ditawar.</li>
    <li>Tersedia dalam Kemasan Botol Meja dan Kemasan Isi Ulang Ekonomis: Supplier pabrik yang kapabel menyediakan pilihan botol 500 ml untuk display meja makan serta kemasan bantal (ball 600g) atau kartonan (dos) untuk isi ulang berbiaya rendah.</li>
    <li>Pasokan Langsung Pabrik yang Konsisten Sepanjang Tahun: Fluktuasi harga cabai dan tomat segar di pasar tidak boleh mengganggu operasional gerobak Anda; bermitra dengan pabrik memastikan harga beli saos tetap stabil dan stok selalu tersedia.</li>
</ol>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/varian-saos-raja-tomat-dan-cabe-tani-usaha-fried-chicken.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="katalog-saos-raja-tomat-dan-cabe-tani">Katalog Kemasan Saos Raja Tomat & Saos Cabe Tani untuk Gerobak dan Kedai</h2>

<p>PT Wowin Purnomo Putera memproduksi rangkaian lengkap saos tomat dan saos sambal yang dirancang khusus untuk menunjang efisiensi operasional outlet fried chicken, burger, sosis bakar, dan kentang goreng:</p>

<h3 id="saos-raja-tomat-500ml-600g">1. Saos Raja Tomat (Botol 500 ml, Ball 600g, & Paket Dos Grosir)</h3>
<p>Diracik dari pasta tomat pilihan dengan perpaduan rasa asam segar dan manis yang pas, Saos Raja Tomat tampil dengan warna merah merona mengkilap yang sangat menggugah selera saat disandingkan dengan ayam goreng tepung keemasan. Untuk meja makan kedai fried chicken atau display etalase gerobak, gunakan <a href="/products/37" class="text-emerald-600 underline font-medium">Saos Raja Tomat Botol 500 ml</a> yang dikemas dalam botol plastik beralur kokoh bertutup merah rapat. Untuk kebutuhan isi ulang botol pencet (dispenser saos) atau pengemasan plastik klip bawa pulang (takeaway), tersedia <a href="/products/36" class="text-emerald-600 underline font-medium">Saos Raja Tomat Ball 600 gram</a>, paket kartonan <a href="/products/38" class="text-emerald-600 underline font-medium">Raja Tomat Botol Dos</a>, serta kemasan dapur besar <a href="/products/39" class="text-emerald-600 underline font-medium">Raja Tomat Jirigen</a>.</p>

<h3 id="saos-cabe-tani-500ml-600g">2. Saos Sambal Cabe Tani (Botol 500 ml, Ball 600g, & Paket Dos Grosir)</h3>
<p>Pasangan wajib Saos Raja Tomat di setiap meja warung fried chicken adalah Saos Cabe Tani yang terkenal dengan sensasi pedas mantap, tekstur kental merata, dan kandungan biji cabai asli serta bawang putih pilihan (BPOM RI MD 256313014284). Pelanggan yang makan di tempat (dine-in) dapat menuang langsung dari <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Cabe Tani Botol 500 ml</a>, sementara pemilik outlet dapat menghemat biaya modal harian secara signifikan dengan memanfaatkan kemasan isi ulang <a href="/products/40" class="text-emerald-600 underline font-medium">Saos Cabe Tani Ball 600 gram</a>, paket grosir <a href="/products/41" class="text-emerald-600 underline font-medium">Saos Cabe Tani Dos</a>, maupun <a href="/products/43" class="text-emerald-600 underline font-medium">Saos Cabe Tani Jirigen</a> untuk produksi saus siram skala besar.</p>

<h2 id="tabel-komparasi-saos-fried-chicken">Tabel Perbandingan: Saos Raja Tomat & Cabe Tani vs Saos Curah Tanpa Izin</h2>

<p>Tabel berikut merangkum keunggulan nyata memilih produk resmi dari supplier saos tomat & sambal untuk usaha fried chicken PT Wowin Purnomo Putera dibandingkan menggunakan saos curah pasar tanpa identitas merek:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Evaluasi</th>
                <th class="py-3 px-4">Saos Raja Tomat (PT Wowin)</th>
                <th class="py-3 px-4">Saos Cabe Tani (PT Wowin)</th>
                <th class="py-3 px-4">Saos Curah Kiloan Tanpa Izin</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Izin Edar & Kehalalan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Terdaftar Resmi & Bersertifikat Halal</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">BPOM RI MD 256313014284 & Halal</td>
                <td class="py-3 px-4 text-gray-700">Tanpa nomor izin edar, status halal meragukan</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Karakter Rasa Utama</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Asam manis tomat segar, disukai anak-anak</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Pedas gurih bawang putih & cabai asli</td>
                <td class="py-3 px-4 text-gray-700">Asam cuka tajam & rasa getir pemanis buatan</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Tekstur pada Tepung Krispi</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Kental glossy, menjaga tepung tetap renyah</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Kental pekat, menempel pas di kulit ayam</td>
                <td class="py-3 px-4 text-gray-700">Encer berair, membuat tepung ayam cepat lembek</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Pilihan Kemasan Usaha</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Botol 500 ml, Ball 600g, Dos, & Jirigen</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Botol 500 ml, Ball 600g, Dos, & Jirigen</td>
                <td class="py-3 px-4 text-gray-700">Plastik kiloan tipis mudah bocor & cepat asam</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Dampak pada Citra Outlet</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Botol berlabel resmi meningkatkan kepercayaan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Tampilan meja dan etalase tampak profesional</td>
                <td class="py-3 px-4 text-gray-700">Menurunkan minat beli keluarga & pelanggan tetap</td>
            </tr>
        </tbody>
    </table>
</div>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/etalase-gerobak-fried-chicken-saos-raja-tomat-cabe-tani.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="kreasi-saus-menu-ayam-krispi">Rahasia Racikan Saus Barbeque & Asam Manis Kekinian Berbasis Saos Raja Tomat</h2>

<p>Selain disajikan langsung sebagai saus cocolan meja dan pelengkap nasi ayam krispi, Anda dapat meningkatkan nilai jual per porsi (upselling) dari Rp10.000 menjadi Rp15.000–Rp18.000 per porsi dengan menghadirkan menu Fried Chicken Saus Siram Kekinian menggunakan bahan dasar produk PT Wowin Purnomo Putera:</p>

<h3 id="racikan-saus-barbeque-pedas">1. Saus Barbeque Pedas Manis (untuk Menu Fire Chicken Wings & Rice Bowl)</h3>
<p>Tumis 3 siung bawang putih cincang dan setengah buah bawang bombay cincang menggunakan 1 sendok makan margarin hingga harum. Masukkan 200 gram <a href="/products/37" class="text-emerald-600 underline font-medium">Saos Raja Tomat</a>, 150 gram <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Cabe Tani</a>, dan 4 sendok makan <a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a> (atau <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>) untuk menghasilkan warna cokelat kemerahan yang pekat mengkilap serta aroma karamel gula kelapa. Tambahkan setengah sendok teh lada hitam bubuk dan 50 ml air hangat, masak hingga mendidih dan mengental. Siramkan di atas potongan sayap ayam krispi hangat dan taburi biji wijen sangrai.</p>

<h3 id="racikan-saus-asam-manis- segar">2. Saus Asam Manis Segar (untuk Menu Chicken Popcorn & Ayam Kuluyuk Krispi)</h3>
<p>Campurkan 250 gram Saos Raja Tomat dari kemasan bantal 600 gram dengan 3 sendok makan Saos Cabe Tani, 1 sendok makan gula pasir, 100 ml air kaldu hangat, dan 3 hingga 4 tetes <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a> untuk memunculkan aksen asam segar yang tajam namun lembut di lidah. Masukkan potongan nanas atau irisan bawang bombay, lalu kentalkan dengan sedikit larutan tepung maizena. Saus ini sangat digemari pelanggan anak-anak maupun dewasa untuk menu paket nasi chicken strip asam manis. Anda juga dapat membaca inspirasi cocolan camilan gorengan pada artikel <a href="/artikels/supplier-saos-cabe-tani-murah-untuk-pedagang-gorengan" class="text-emerald-600 underline font-medium">Supplier Saos Cabe Tani Murah untuk Pedagang Gorengan</a>.</p>

<h2 id="analisis-hpp-saos-fried-chicken">Simulasi Perhitungan HPP Pemakaian Saos untuk 150 Potong Fried Chicken per Hari</h2>

<p>Mari kita bedah seberapa hemat biaya operasional bumbu cocolan ketika Anda mengambil pasokan langsung dari supplier saos tomat & sambal untuk usaha fried chicken melalui jaringan distribusi resmi My Wowin:</p>

<ul>
    <li>Konsumsi Rata-Rata per Potong Fried Chicken: Setiap pembeli rata-rata membutuhkan sekitar 10 gram hingga 12 gram saos (baik dikemas dalam plastik klip cocolan maupun dituang dari botol meja). Untuk penjualan 150 potong ayam krispi per hari, total kebutuhan saos gabungan (tomat dan sambal) adalah sekitar 1,5 kg hingga 1,8 kg (setara dengan 3 bungkus kemasan Ball 600 gram per hari).</li>
    <li>Biaya Modal Kemasan Ball / Botol Grosir PT Wowin: Dengan harga grosir pabrik untuk Saos Raja Tomat dan Saos Cabe Tani kemasan Ball 600 gram maupun paket Dos, biaya modal per 10–12 gram porsi saos hanya berkisar Rp110 hingga Rp145 per potong ayam!</li>
    <li>Perbandingan dengan Sachet Ritel Pasaran: Jika Anda membeli saos sachet merek ritel di toko kelontong dengan harga Rp350 hingga Rp450 per sachet (isi hanya 8–9 gram), maka untuk 150 potong ayam per hari Anda menghabiskan Rp52.500 hingga Rp67.500 per hari. Dengan beralih ke Saos Raja Tomat dan Saos Cabe Tani dari My Wowin, Anda langsung menghemat lebih dari Rp30.000 per hari atau setara Rp900.000 hingga Rp1.000.000 setiap bulan per gerobak!</li>
</ul>

<p>Simak pula panduan manajemen bumbu usaha kuliner lainnya pada artikel <a href="/artikels/supplier-saos-sambal-dan-tomat-pedagang-bakso" class="text-emerald-600 underline font-medium">Supplier Saos Sambal dan Tomat Pedagang Bakso</a> untuk melihat bagaimana ratusan UMKM kuliner mengoptimalkan margin keuntungan mereka bersama PT Wowin Purnomo Putera.</p>

<h2 id="faq-supplier-saos-fried-chicken">Pertanyaan Umum Seputar Supplier Saos untuk Usaha Fried Chicken (FAQ)</h2>

<h3>1. Manakah yang lebih hemat untuk gerobak fried chicken: kemasan Botol 500 ml atau Ball 600 gram?</h3>
<p>Strategi terbaik yang diterapkan oleh ribuan mitra pedagang fried chicken adalah memadukan keduanya: sediakan masing-masing 1 atau 2 botol <a href="/products/37" class="text-emerald-600 underline font-medium">Saos Raja Tomat Botol 500 ml</a> dan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Cabe Tani Botol 500 ml</a> di atas etalase atau meja makan agar pembeli melihat merek resmi berizin BPOM, lalu gunakan kemasan <a href="/products/36" class="text-emerald-600 underline font-medium">Saos Raja Tomat Ball 600 gram</a> dan <a href="/products/40" class="text-emerald-600 underline font-medium">Saos Cabe Tani Ball 600 gram</a> untuk isi ulang harian dan pembungkusan pesanan takeaway.</p>

<h3>2. Apakah Saos Raja Tomat dan Saos Cabe Tani tahan disimpan di suhu ruang etalase gerobak yang hangat?</h3>
<p>Sangat tahan. Kedua produk diproduksi melalui proses pemasakan higienis berstandar pabrik modern dengan formulasi yang stabil, sehingga tidak mudah berair, tidak berubah warna, dan tidak cepat asam meskipun diletakkan di area gerobak penggorengan dari pagi hingga malam hari.</p>

<h3>3. Apakah PT Wowin Purnomo Putera melayani pembelian grosir kartonan (dos) untuk pemilik kemitraan franchise fried chicken?</h3>
<p>Ya, kami melayani pasokan skala grosir kartonan (dos) maupun partai besar untuk pemilik jaringan kemitraan (franchise) fried chicken, agen sembako, dan distributor kemasan plastik di berbagai kota dengan harga tangan pertama langsung dari pabrik.</p>

<h3>4. Bagaimana cara memesan paket Saos Raja Tomat dan Saos Cabe Tani untuk usaha fried chicken?</h3>
<p>Anda dapat memilih produk langsung di halaman <a href="/products" class="text-emerald-600 underline font-medium">Katalog Produk My Wowin</a>, mendaftar sebagai mitra usaha di halaman <a href="/register" class="text-emerald-600 underline font-medium">Registrasi Mitra Kuliner</a>, atau menghubungi tim penjualan B2B kami melalui tombol WhatsApp di bawah ini untuk konsultasi harga grosir dan pengiriman.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Dapatkan Harga Grosir Saos Raja Tomat & Cabe Tani untuk Fried Chicken Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Pesan langsung Saos Raja Tomat dan Saos Sambal Cabe Tani kemasan Botol 500 ml, Ball 600g, dan Paket Dos dari pabrik PT Wowin Purnomo Putera. Jaminan harga tangan pertama, berizin BPOM RI & Halal, dan pengiriman cepat.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20Supplier%20Saos%20Tomat%20dan%20Sambal%20untuk%20Usaha%20Fried%20Chicken%20(Saos%20Raja%20Tomat%20dan%20Cabe%20Tani)" 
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
