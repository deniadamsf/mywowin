<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelCaraMenekanHppKecapJerigenSeeder extends Seeder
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

        $judul = 'Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen';
        $slug = 'cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen';

        $fotoArtikel = [
            'foto_artikel/cover-cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen.jpg',
            'foto_artikel/varian-tiga-merek-kecap-manis-jerigen-hemat-hpp.jpg',
            'foto_artikel/efisiensi-dapur-katering-komersial-kecap-jerigen.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Mempelajari cara menekan hpp usaha kuliner dengan kecap jerigen merupakan langkah fundamental bagi para pemilik restoran, pengusaha katering, kedai ayam bakar, hingga pedagang nasi goreng dalam mengamankan margin profit di tengah kenaikan harga bahan pokok pangan. Dalam bisnis makanan, kecap manis bukan sekadar pelengkap meja makan, melainkan bumbu masak inti berdaya pakai volume tinggi yang menentukan aroma, warna karamelisasi, dan kelezatan gurih masakan harian.</p>

<p>Sayangnya, banyak pengelola dapur kuliner yang tanpa sadar mengalami kebocoran biaya operasional akibat terus-menerus membeli kecap manis dalam kemasan botol kaca kecil atau pouch eceran di warung kelontong dan supermarket. Pembelian kemasan eceran membebankan biaya kemasan (packaging cost) ritel ke dalam kas dapur, sehingga harga modal per mililiter kecap membengkak tinggi. Oleh karena itu, beralih ke kemasan komersial jerigen 6,2 kg hingga 26 kg dari PT Wowin Purnomo Putera melalui merek resmi <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin</a>, <a href="/products/28" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku</a>, dan <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar</a> yang telah mengantongi izin edar <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a> adalah solusi paling efektif untuk melipatgandakan keuntungan bersih usaha Anda.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Efisiensi HPP Kecap Jerigen (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#mengapa-hpp-bumbu-sering-bocor" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Biaya Bumbu Kecap Menjadi Titik Kebocoran HPP Usaha Kuliner?</a></li>
        <li><a href="#5-strategi-menekan-hpp-kecap-jerigen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Strategi Praktis Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</a></li>
        <li><a href="#tiga-pilihan-kecap-jerigen-wowin-food" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Karakteristik 3 Varian Jerigen Resmi: Wowin, Rajaku, dan Jangkar</a></li>
        <li><a href="#tabel-komparasi-kemasan-eceran-vs-jerigen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan Biaya: Kemasan Ritel Eceran vs Jerigen Komersial 6,2 Kg & 26 Kg</a></li>
        <li><a href="#simulasi-hitung-hemat-usaha-kuliner" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Penghematan Nyata: Resto Ayam Bakar, Nasi Goreng, dan Jasa Katering</a></li>
        <li><a href="#tips-manajemen-penyimpanan-jerigen-dapur" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Tips Manajemen Penggunaan & Penyimpanan Kecap Jerigen di Dapur Usaha</a></li>
        <li><a href="#faq-menekan-hpp-kecap-jerigen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Pengadaan Kecap Jerigen untuk Efisiensi Bisnis (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kemitraan-grosir" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Cara Pesan Kecap Jerigen Pabrik Tangan Pertama</a></li>
    </ul>
</div>

<h2 id="mengapa-hpp-bumbu-sering-bocor">Mengapa Biaya Bumbu Kecap Menjadi Titik Kebocoran HPP Usaha Kuliner?</h2>

<p>Banyak pengusaha kuliner pemula hanya fokus menghitung HPP pada bahan baku utama seperti daging ayam, daging sapi, beras, atau minyak goreng, namun mengabaikan pos bumbu cair seperti kecap manis. Padahal, bumbu cair yang digunakan secara rutin tanpa takaran terstandar dan dibeli secara eceran dapat mengikis margin keuntungan hingga 5% sampai 10% setiap bulannya.</p>

<p>Terdapat tiga faktor utama penyebab kebocoran kas dapur terkait penggunaan kecap:</p>

<ul>
    <li>Premi Biaya Kemasan Eceran: Membeli kecap dalam kemasan botol kaca 380g atau pouch 500g berarti Anda membayar biaya botol, label ritel, serta margin berlapis dari distributor rantai toko, bukan murni membayar isi kecapnya.</li>
    <li>Kekentalan Rendah Menuntut Takaran Lebih Banyak: Kecap murah yang encer memaksa juru masak menuangkan kecap berkali-kali agar warna hidangan menjadi cokelat gelap dan rasanya manis, sehingga botol cepat habis dan biaya per porsi melambung tinggi.</li>
    <li>Sisa Bumbu yang Tertinggal dan Terbuang: Kemasan pouch plastik tanpa tutup ulir sering kali menyisakan cairan kental di sudut-sudut kantong yang terbuang percuma, berbeda dengan jerigen berpenutup rapat yang dapat dituang tuntas ke botol dispenser kerja.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/varian-tiga-merek-kecap-manis-jerigen-hemat-hpp.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="5-strategi-menekan-hpp-kecap-jerigen">5 Strategi Praktis Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</h2>

<p>Menerapkan cara menekan hpp usaha kuliner dengan kecap jerigen bukan berarti menurunkan kualitas rasa masakan Anda. Sebaliknya, pendekatan ini mengombinasikan efisiensi skala belanja dengan keunggulan mutu formula kecap kental:</p>

<ol>
    <li>Beli Langsung Skala Pabrik Tangan Pertama: Membeli jerigen 6,2 kg atau jerigen drum 26 kg langsung dari distributor resmi memangkas rantai perantara, memberikan harga modal terendah per kilogram yang mustahil didapatkan di toko kelontong umum.</li>
    <li>Pilih Kecap Kental Berdaya Rekat Tinggi: Kecap berkualitas dengan ekstraksi gula kelapa murni dan kedelai tinggi memiliki viskositas pekat. Cukup 1 hingga 2 sendok makan sudah mampu membumbui satu porsi panggangan atau tumisan, menghemat volume pemakaian hingga 30% dibanding kecap encer.</li>
    <li>Terapkan Sistem Refill Dispenser Terukur: Tuangkan kecap dari jerigen besar ke dalam botol pencet (squeeze bottle) atau teko ukur dengan garis mililiter. Hal ini mencegah staf dapur menuang bumbu secara berlebihan dan menjaga konsistensi resep (SOP dapur).</li>
    <li>Sesuaikan Varian Kecap dengan Kebutuhan Menu: Gunakan kecap grade premium untuk hidangan panggangan dan meja saji, serta gunakan kecap spesialis tahan wajan besar untuk menu tumisan nasi goreng atau mie guna menekan biaya bumbu ke batas paling efisien.</li>
    <li>Manfaatkan Program Kemitraan Grosir Berkelanjutan: Daftarkan bisnis kuliner Anda dalam program langganan pasokan berkala di My Wowin untuk mendapatkan diskon kartonan, fasilitas pengiriman terjadwal, dan poin reward usaha.</li>
</ol>

<h2 id="tiga-pilihan-kecap-jerigen-wowin-food">Karakteristik 3 Varian Jerigen Resmi: Wowin, Rajaku, dan Jangkar</h2>

<p>PT Wowin Purnomo Putera menyediakan tiga lini merek resmi kemasan jerigen komersial yang dirancang untuk menjawab spesifikasi dapur usaha kuliner yang beragam:</p>

<h3 id="wowin-jerigen-premium">1. Kecap Manis Wowin Jirigen 6,2 Kg & 26 Kg (Grade Tertinggi & Garam Himalaya)</h3>
<p>Varian unggulan yang memadukan gula merah kelapa murni, kedelai pilihan, dan garam kristal pink Himalaya kaya 84 mineral alami. Memiliki viskositas paling kental dengan warna hitam pekat berkilau dan aroma karamel yang sangat harum saat terkena panas api. Sangat cocok untuk restoran ayam bakar, sate premium, hidangan katering pernikahan, dan semur daging sapi. Tersedia dalam ukuran <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jirigen 6,2 Kg</a> dan <a href="/products/17" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jirigen Jumbo 26 Kg</a>. Simak juga ulasan khusus menu bakar pada artikel <a href="/artikels/kecap-manis-jerigen-terbaik-untuk-usaha-ayam-bakar" class="text-emerald-600 underline font-medium">Kecap Manis Jerigen Terbaik untuk Usaha Ayam Bakar</a>.</p>

<h3 id="rajaku-jerigen-seimbang">2. Kecap Manis Rajaku Jerigen 6.200 ml & 26 Kg (Kandungan Sari Kedelai Tinggi 22%)</h3>
<p>Diformulasikan khusus bagi pengusaha kuliner yang mengutamakan kedalaman rasa gurih umami kedelai alami. Dengan kandungan sari kedelai hingga 22%, Kecap Rajaku sangat cepat meresap ke dalam pori-pori tahu tempe bacem, daging ungkep presto, dan kuah mie ayam bakso tanpa memerlukan tambahan bumbu penyedap berlebih. Pesan produk resminya di <a href="/products/28" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 6.200 ml</a>.</p>

<h3 id="jangkar-jerigen-ekonomis">3. Kecap Manis Jangkar Jerigen 6.200 ml & 26 Kg (Spesialis Wajan Besar & Juara HPP)</h3>
<p>Solusi pamungkas bagi pengusaha warung nasi goreng, bakmi Jawa, katering pabrik ratusan boks, dan warung makan rakyat yang membutuhkan bumbu tahan api wajan besar (*high wok heat*). Warna karamelnya langsung keluar merata tanpa menimbulkan kerak pahit. Menawarkan rasio penghematan modal paling agresif. Tersedia dalam kemasan <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 6.200 ml</a> dan <a href="/products/46" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 26 Kg</a>. Pelajari pula aplikasinya di artikel <a href="/artikels/pilihan-kecap-manis-gurih-untuk-usaha-angkringan-warteg" class="text-emerald-600 underline font-medium">Pilihan Kecap Manis Gurih untuk Usaha Angkringan & Warteg</a>.</p>

<h2 id="tabel-komparasi-kemasan-eceran-vs-jerigen">Tabel Perbandingan Biaya: Kemasan Ritel Eceran vs Jerigen Komersial 6,2 Kg & 26 Kg</h2>

<p>Berikut adalah perbandingan matematis struktur biaya antara pembelian kemasan eceran ritel dengan pembelian jerigen komersial Wowin Food:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Evaluasi</th>
                <th class="py-3 px-4">Kemasan Pouch Eceran Pasaran (500g-600g)</th>
                <th class="py-3 px-4">Kecap Jerigen Wowin Food (6,2 Kg)</th>
                <th class="py-3 px-4">Kecap Jerigen Jumbo Wowin Food (26 Kg)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Biaya Kemasan Terhitung</td>
                <td class="py-3 px-4 text-red-600 font-medium">Tinggi (membayar kemasan per 500g)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Sangat Rendah (jerigen HDPE kuat)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Paling Minimal (drum industri)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Harga Modal per Kilogram</td>
                <td class="py-3 px-4 text-red-600 font-medium">Rp35.000 - Rp45.000 / kg</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rp18.000 - Rp22.500 / kg</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rp16.000 - Rp19.500 / kg</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kemudahan Takar & Refill</td>
                <td class="py-3 px-4 text-gray-700">Rentan robek & tersisa di sudut plastik</td>
                <td class="py-3 px-4 text-gray-700">Gagang kokoh, mudah dituang ke dispenser</td>
                <td class="py-3 px-4 text-gray-700">Ideal untuk dapur sentral via pompa bumbu</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Legalitas & Keamanan Pangan</td>
                <td class="py-3 px-4 text-gray-700">Bervariasi di pasaran</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">BPOM RI MD & Sertifikat Halal</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">BPOM RI MD & Sertifikat Halal</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Efisiensi Kas Operasional</td>
                <td class="py-3 px-4 text-red-600 font-medium">Boros hingga 40% per bulan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Hemat 35% - 45% setiap bulan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Hemat hingga 50% setiap bulan</td>
            </tr>
        </tbody>
    </table>
</div>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/efisiensi-dapur-katering-komersial-kecap-jerigen.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="simulasi-hitung-hemat-usaha-kuliner">Simulasi Penghematan Nyata: Resto Ayam Bakar, Nasi Goreng, dan Jasa Katering</h2>

<p>Mari kita bedah angka konkret implementasi cara menekan hpp usaha kuliner dengan kecap jerigen pada tiga jenis usaha kuliner populer di Indonesia:</p>

<h3 id="simulasi-ayam-bakar">1. Usaha Resto / Kedai Ayam Bakar (Kapasitas 100 Ekor Ayam per Hari)</h3>
<p>Untuk mengungkep dan membuat bumbu oles karamel pada 100 ekor ayam (400 potong), dapur rata-rata membutuhkan 3 kg kecap manis per hari (90 kg per bulan):</p>
<ul>
    <li>Biaya Belanja Pouch Eceran: 90 kg x Rp38.000 = Rp3.420.000 per bulan.</li>
    <li>Biaya Belanja Jerigen 6,2 Kg (Wowin / Rajaku): Membutuhkan sekitar 15 jerigen per bulan dengan total biaya sekitar Rp1.950.000.</li>
    <li>Laba Bersih yang Terselamatkan: Rp1.470.000 per bulan (setara Rp17.640.000 per tahun untuk satu cabang outlet!).</li>
</ul>

<h3 id="simulasi-nasi-goreng">2. Usaha Nasi Goreng & Bakmi Jawa (Kapasitas 120 Porsi per Malam)</h3>
<p>Warung nasi goreng yang menghabiskan 1,5 kg kecap per malam untuk bumbu tumis wajan besar:</p>
<ul>
    <li>Biaya Belanja Botol / Pouch Eceran: 45 kg x Rp36.000 = Rp1.620.000 per bulan.</li>
    <li>Biaya Belanja Jerigen Jangkar Merah 6,2 Kg: Hanya menghabiskan sekitar Rp900.000 per bulan.</li>
    <li>Penghematan Bersih: Rp720.000 per bulan langsung menambah pendapatan bersih pedagang.</li>
</ul>

<h3 id="simulasi-jasa-katering">3. Jasa Katering Prasmanan & Nasi Kotak (Produksi 1.000 Porsi per Minggu)</h3>
<p>Dapur katering berskala besar yang menggunakan jerigen jumbo 26 kg untuk menu bistik, semur daging, ayam kecap madu, dan oseng tempe mampu memangkas pengeluaran bumbu cair lebih dari Rp3.500.000 setiap bulannya, sekaligus mempermudah kontrol inventaris gudang.</p>

<h2 id="tips-manajemen-penyimpanan-jerigen-dapur">Tips Manajemen Penggunaan & Penyimpanan Kecap Jerigen di Dapur Usaha</h2>

<p>Agar kebersihan dan masa simpan kecap jerigen di dapur Anda tetap optimal, terapkan prosedur operasional standar (SOP) berikut:</p>

<ul>
    <li>Simpan di Tempat Kering dan Sejuk: Letakkan jerigen bumbu di atas palet kayu atau rak stainless steel, hindari meletakkannya langsung di atas lantai basah atau terpapar sinar matahari langsung dari jendela dapur.</li>
    <li>Gunakan Corong Khusus yang Higienis: Saat memindahkan kecap dari jerigen ke botol kerja harian, gunakan corong food grade bersih yang kering. Pastikan tidak ada tetesan air mentah yang masuk ke dalam jerigen guna mencegah penurunan keawetan alami kecap.</li>
    <li>Tutup Rapat Setelah Digunakan: Desain tutup jerigen PT Wowin Purnomo Putera dilengkapi segel ulir ganda. Selalu pastikan tutup diputar kencang untuk menjaga aroma karamel kelapa tetap terkunci segar.</li>
    <li>Terapkan Prinsip FIFO (First In, First Out): Gunakan stok jerigen yang datang lebih awal terlebih dahulu untuk memastikan kualitas kesegaran kecap selalu seragam di setiap batch masakan.</li>
</ul>

<h2 id="faq-menekan-hpp-kecap-jerigen">Tanya Jawab Pengadaan Kecap Jerigen untuk Efisiensi Bisnis (FAQ)</h2>

<h3>1. Apakah kualitas kecap kemasan jerigen sama enaknya dengan kemasan botol kaca kecil?</h3>
<p>Kualitas rasa, warna, kekentalan, dan aromanya 100% sama persis. Seluruh kemasan botol kaca, botol plastik, pouch, maupun jerigen diproduksi di lini fasilitas pabrik yang sama di Trenggalek dengan standar mutu bahan baku yang identik. Perbedaannya murni terletak pada efisiensi skala wadah kemasan.</p>

<h3>2. Berapa masa simpan (shelf life) Kecap Manis Wowin kemasan jerigen setelah dibuka?</h3>
<p>Kecap Manis Wowin, Rajaku, dan Jangkar dalam kemasan jerigen memiliki daya simpan hingga 12 sampai 24 bulan di suhu ruang dapur normal berkat proses karamelisasi gula kelapa alami dan standar higienitas pabrik yang ketat tanpa memerlukan pendingin lemari es.</p>

<h3>3. Apakah pelaku UMKM kuliner perorangan bisa membeli kecap jerigen secara langsung?</h3>
<p>Tentu saja. Kami melayani pemesanan untuk pemilik warung mandiri, UMKM kuliner gerobak, depot makan, hingga restoran dan katering besar tanpa syarat minimum yang memberatkan.</p>

<h3>4. Bagaimana cara memesan kecap jerigen Wowin, Rajaku, atau Jangkar dengan harga grosir pabrik?</h3>
<p>Anda dapat memilih produk langsung di halaman <a href="/products" class="text-emerald-600 underline font-medium">Katalog Produk My Wowin</a>, mendaftar di halaman <a href="/register" class="text-emerald-600 underline font-medium">Registrasi Mitra Usaha</a>, atau menghubungi tim layanan pelanggan B2B melalui WhatsApp untuk mendapatkan daftar harga distributor dan opsi pengiriman ke dapur Anda.</p>

<h2 id="kesimpulan-dan-kemitraan-grosir">Kesimpulan & Cara Pesan Kecap Jerigen Pabrik Tangan Pertama</h2>

<p>Menerapkan cara menekan hpp usaha kuliner dengan kecap jerigen adalah keputusan finansial paling cerdas bagi para juragan kuliner yang ingin usahanya tumbuh sehat dan berumur panjang. Dengan mengganti kebiasaan belanja eceran menjadi pasokan jerigen resmi PT Wowin Purnomo Putera, Anda tidak hanya menghemat jutaan rupiah setiap bulan, tetapi juga menyajikan hidangan lezat berstandar BPOM dan Halal yang membuat pelanggan selalu setia kembali.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Siap Menekan HPP Dapur Usaha Kuliner Anda Sekarang?</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan harga grosir pabrik untuk Kecap Manis Wowin, Rajaku, dan Jangkar kemasan Jerigen 6,2 Kg dan 26 Kg. Jaminan legalitas BPOM RI & Halal, hemat biaya, siap kirim ke dapur Anda.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20ingin%20berkonsultasi%20mengenai%20Cara%20Menekan%20HPP%20Usaha%20Kuliner%20dengan%20Kecap%20Jerigen%20(Wowin,%20Rajaku,%20Jangkar)" 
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
