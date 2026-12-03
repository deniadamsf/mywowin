<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelSupplierKecapGaramHimalayaResellerSeeder extends Seeder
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

        $judul = 'Supplier Kecap Manis Garam Himalaya Grosir untuk Reseller';
        $slug = 'supplier-kecap-manis-garam-himalaya-grosir-untuk-reseller';

        $fotoArtikel = [
            'foto_artikel/cover-supplier-kecap-manis-garam-himalaya-grosir-reseller.jpg',
            'foto_artikel/varian-kemasan-kecap-manis-garam-himalaya-grosir-wowin.jpg',
            'foto_artikel/peluang-usaha-reseller-kecap-manis-garam-himalaya-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Bermitra langsung dengan supplier kecap manis garam himalaya grosir untuk reseller merupakan peluang bisnis distribusi sembako dan bumbu dapur yang menawarkan perputaran stok cepat (fast moving) sekaligus margin keuntungan yang sangat kompetitif di tahun 2026. Seiring meningkatnya kesadaran masyarakat Indonesia terhadap pola makan sehat dan pemilihan bahan pangan berkualitas, permintaan pasar terhadap kecap manis berbahan mineral alami terus mengalami lonjakan signifikan dari bulan ke bulan.</p>

<p>Para pemilik toko kelontong modern, agen sembako pasar tradisional, pengelola minimarket lokal, hingga pelaku usaha koperasi dan toko online kini mulai mencari produk bumbu dapur yang memiliki nilai jual unik (Unique Selling Proposition) dibandingkan produk konvensional yang sudah jenuh perang harga. PT Wowin Purnomo Putera menjawab peluang pasar tersebut dengan menghadirkan Kecap Manis Wowin sebagai pelopor kecap manis dengan kandungan garam kristal pink Himalaya di Indonesia. Seluruh lini produk telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> (MD 243771003500832) serta bersertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjadikannya komoditas ritel dan grosir yang sangat mudah dipasarkan kepada konsumen rumah tangga maupun pelaku usaha kuliner.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Panduan Kemitraan Grosir & Reseller Kecap Garam Himalaya (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#mengapa-bisnis-reseller-kecap-himalaya-menguntungkan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Memilih Supplier Kecap Manis Garam Himalaya Grosir untuk Reseller Sangat Menguntungkan?</a></li>
        <li><a href="#lima-keunggulan-produk-wowin-bagi-mitra-reseller" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Nilai Jual Utama Kecap Manis Garam Himalaya yang Membuat Konsumen Repeat Order</a></li>
        <li><a href="#katalog-kemasan-ritel-dan-grosir-reseller" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Katalog Kemasan Terlaris untuk Reseller: Pouch Autolock 600g, Botol Kaca 380g & 192g</a></li>
        <li><a href="#tabel-komparasi-peluang-usaha-reseller" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan Bisnis: Menjual Kecap Garam Himalaya Wowin vs Merek Pasaran</a></li>
        <li><a href="#simulasi-keuntungan-dan-margin-reseller" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Perhitungan Modal & Estimasi Margin Keuntungan Agen / Reseller</a></li>
        <li><a href="#strategi-pemasaran-cepat-laku-reseller" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Strategi Pemasaran Efektif bagi Toko Sembako, Minimarket, & Reseller Komunitas</a></li>
        <li><a href="#faq-kemitraan-supplier-kecap-garam-himalaya" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Kemitraan Grosir & Reseller My Wowin (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-cara-daftar-reseller-resmi" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Cara Order Harga Pabrik Langsung untuk Reseller</a></li>
    </ul>
</div>

<h2 id="mengapa-bisnis-reseller-kecap-himalaya-menguntungkan">Mengapa Memilih Supplier Kecap Manis Garam Himalaya Grosir untuk Reseller Sangat Menguntungkan?</h2>

<p>Dalam bisnis perdagangan sembako dan kebutuhan pokok harian (FMCG), tantangan terbesar yang sering dihadapi para pemilik toko dan reseller adalah tipisnya selisih keuntungan pada merek-merek lama akibat persaingan harga antar warung yang terlalu ketat. Ketika semua toko menjual produk yang sama dengan selisih harga hanya seratus atau dua ratus rupiah, pemilik toko sulit mengembangkan arus kas usahanya secara optimal.</p>

<p>Dengan menggandeng supplier kecap manis garam himalaya grosir untuk reseller langsung dari pabrik PT Wowin Purnomo Putera, Anda mendapatkan produk inovatif berdaya saing tinggi yang memberikan ruang margin sehat sekaligus harga ritel yang tetap lebih hemat di kantong pembeli akhir. Konsumen masa kini, terutama ibu rumah tangga dan pengelola katering sehat, sangat tertarik pada produk kecap manis yang menggunakan garam kristal pink Himalaya kaya 84 mineral alami serta gula merah kelapa murni tanpa pemanis buatan.</p>

<p>Selain faktor kesehatan dan kelezatan rasa, ketersediaan kemasan modern yang menarik dengan warna hijau segar dan fitur teknologi tutup ulir maupun kemas ulang membuat produk ini tampil menonjol saat dipajang di rak etalase toko Anda. Perpaduan antara kualitas bintang lima dan harga pabrik yang bersahabat menciptakan tingkat pembelian berulang (repeat order) yang sangat tinggi.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/cover-supplier-kecap-manis-garam-himalaya-grosir-reseller.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="lima-keunggulan-produk-wowin-bagi-mitra-reseller">5 Nilai Jual Utama Kecap Manis Garam Himalaya yang Membuat Konsumen Repeat Order</h2>

<p>Agar mudah meyakinkan pelanggan baru di toko maupun jaringan distribusi Anda, penting untuk memahami lima keunggulan fundamental dari formula kecap manis produksi Wowin Food ini:</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">1. Pelopor Inovasi Garam Kristal Pink Himalaya Kaya 84 Mineral</h3>
<p>Berbeda dengan kecap konvensional yang memakai garam rafinasi biasa, produk ini diformulasikan dengan garam pink Himalaya murni yang mengandung 84 elemen mineral mikro alami seperti zat besi, magnesium, kalium, dan kalsium. Kandungan mineral ini menghasilkan profil rasa gurih asin yang lembut (mellow saltiness), tidak menusuk di tenggorokan, serta lebih ramah bagi pola hidup sehat keluarga.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">2. Perpaduan Sari Kedelai Pilihan & Gula Kelapa Murni Alami</h3>
<p>Daya pikat utama masakan nusantara terletak pada kepekatan karamel dan aroma umami kedelai. Kecap Manis Wowin diolah melalui proses fermentasi kedelai alami yang dipadukan dengan gula merah kelapa murni pilihan, menghasilkan tekstur kental alami yang lezat untuk bumbu oles bakaran, semur, tumisan, hingga cocolan sate.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">3. Teknologi Kemasan Modern Autolock Anti Tumpah</h3>
<p>Pada varian kemasan pouch, Wowin menghadirkan fitur inovatif Autolock di bagian corong tuang. Fitur cerdas ini memungkinkan cairan kecap berhenti mengalir secara otomatis ketika kemasan ditegakkan kembali, menjaga dapur tetap bersih dari tetesan lengket serta melindungi isi kecap dari kontaminasi udara luar.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">4. Harga Jual Eceran Terjangkau dengan Margin Grosir Terbaik</h3>
<p>Karena dipasok langsung dari fasilitas pabrik PT Wowin Purnomo Putera tanpa rantai perantara yang panjang, mitra reseller memperoleh struktur harga beli grosir kartonan yang sangat rendah. Anda dapat menjualnya kembali ke konsumen akhir atau warung binaan dengan harga yang jauh lebih ekonomis dibandingkan produk sekelasnya di supermarket besar.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">5. Jaminan Masa Simpan Panjang & Legalitas Pangan Lengkap</h3>
<p>Setiap batch produksi melewati pengawasan mutu laboratorium ketat berstandar Cara Produksi Pangan Olahan yang Baik (CPPOB). Dengan izin edar BPOM RI MD dan sertifikat Halal MUI yang tercetak jelas beserta kode QR pada label kemasan, produk ini sangat aman disimpan di gudang toko dan mudah masuk ke jaringan ritel modern.</p>

<h2 id="katalog-kemasan-ritel-dan-grosir-reseller">Katalog Kemasan Terlaris untuk Reseller: Pouch Autolock 600g, Botol Kaca 380g & 192g</h2>

<p>Sebagai supplier kecap manis garam himalaya grosir untuk reseller terpercaya, My Wowin menyediakan lini ukuran kemasan yang telah disesuaikan dengan segmen daya beli konsumen di berbagai lini pasar:</p>

<ul class="list-disc pl-6 space-y-2 text-gray-700 my-4">
    <li><a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a>: Primadona penjualan ritel rumah tangga dan warung sembako. Kemasan standing pouch hijau ergonomis berfitur Autolock dengan isi bersih 600 gram yang memberikan nilai hemat maksimal bagi ibu rumah tangga. Pelajari juga detail kemasannya di ulasan <a href="/artikels/beli-kecap-manis-pouch-600g-harga-pabrik" class="text-emerald-600 underline font-medium">Beli Kecap Manis Pouch 600g Harga Pabrik</a>.</li>
    <li><a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Botol Kaca 380 Gram</a>: Kemasan botol kaca klasik eksklusif dengan tutup segel merah yang menjaga kesegaran aroma kedelai dan karamel. Sangat diminati oleh konsumen keluarga, rumah makan, dan depot kuliner yang mengutamakan higienitas penyajian di meja makan.</li>
    <li><a href="/products/51" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Botol Kaca 192 Gram</a>: Ukuran botol kaca ringkas dan ekonomis dengan harga eceran yang sangat terjangkau. Menjadi produk fast-moving di warung kelontong pemukiman, koperasi karyawan, serta paket sembako murah.</li>
    <li><a href="/products/12" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Botol Plastik 625 ml (690 gram)</a>: Kemasan botol plastik antipanas dan antipecah yang praktis untuk operasional dapur aktif maupun stok bulanan rumah tangga.</li>
    <li><a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen 6,2 Kg</a>: Kemasan komersial kapasitas besar bagi reseller yang turut menyuplai kebutuhan pengusaha katering, restoran ayam bakar, dan pedagang kuliner di wilayahnya.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/varian-kemasan-kecap-manis-garam-himalaya-grosir-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tabel-komparasi-peluang-usaha-reseller">Tabel Perbandingan Bisnis: Menjual Kecap Garam Himalaya Wowin vs Merek Pasaran</h2>

<p>Bagi Anda yang sedang menimbang potensi perputaran modal di toko sembako atau keagenan distribusi, tabel berikut menyajikan perbandingan keuntungan bisnis antara memasarkan lini produk Wowin dibandingkan kecap ritel konvensional pada umumnya:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-emerald-900 text-white">
            <tr>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Aspek Kemitraan & Ritel</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Kemitraan Reseller Kecap Wowin Garam Himalaya</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Menjual Kecap Ritel Konvensional Pasaran</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Nilai Keunikan Produk (USP)</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Pelopor Garam Pink Himalaya (84 Mineral) & Kemasan Autolock</td>
                <td class="py-3 px-4 border border-gray-300">Garam meja biasa, fitur kemasan standar umum</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Persentase Margin Keuntungan</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Tinggi (15% hingga 25%+ tergantung volume grosir)</td>
                <td class="py-3 px-4 border border-gray-300">Sangat tipis (3% hingga 7% akibat perang harga warung)</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Akses Harga Pabrik Langsung</td>
                <td class="py-3 px-4 border border-gray-300">Tersedia langsung melalui distribusi resmi My Wowin</td>
                <td class="py-3 px-4 border border-gray-300">Harus melewati berlapis sub-distributor dan grosir besar</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Segmen Pasar sasaran</td>
                <td class="py-3 px-4 border border-gray-300">Keluarga sehat, warung kelontong, paket sembako, & UMKM kuliner</td>
                <td class="py-3 px-4 border border-gray-300">Terbatas pada kompetisi harga di rak ritel umum</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Fleksibilitas Paket Order</td>
                <td class="py-3 px-4 border border-gray-300">Bisa mix varian (botol kaca, pouch, jerigen, saos, & cuka)</td>
                <td class="py-3 px-4 border border-gray-300">Kaku per item dengan kuota minimal yang berat</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-keuntungan-dan-margin-reseller">Simulasi Perhitungan Modal & Estimasi Margin Keuntungan Agen / Reseller</h2>

<p>Untuk memberikan gambaran konkret mengenai potensi laba bersih bulanan, berikut adalah simulasi sederhana bagi toko sembako atau agen reseller aktif yang mendistribusikan produk ke pelanggan ritel maupun warung-warung sekitar:</p>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 my-6">
    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
        <i class="fas fa-chart-line text-emerald-600"></i> Simulasi Potensi Laba Penjualan Ritel & Sub-Grosir Bulanan
    </h3>
    <ul class="space-y-2 text-sm text-gray-700">
        <li><strong>Penjualan Kemasan Pouch 600g:</strong> Rata-rata terjual 15 pcs per hari (450 pcs / 37,5 karton per bulan). Dengan estimasi margin bersih sekitar Rp2.500 hingga Rp3.500 per pouch, memberikan potensi laba sekitar <strong>Rp1.125.000 s/d Rp1.575.000</strong>.</li>
        <li><strong>Penjualan Botol Kaca 380g & 192g:</strong> Rata-rata terjual 20 botol per hari (600 botol per bulan) untuk pelanggan rumah tangga dan warung makan. Dengan rata-rata margin Rp2.000 hingga Rp3.000 per botol, menyumbang laba sekitar <strong>Rp1.200.000 s/d Rp1.800.000</strong>.</li>
        <li><strong>Penjualan Kemasan Jerigen 6,2 Kg ke Pedagang Kuliner:</strong> Menyuplai 20 jerigen per bulan ke pengusaha katering atau warung sate sekitar dengan margin Rp15.000 hingga Rp20.000 per jerigen, menambah laba sebesar <strong>Rp300.000 s/d Rp400.000</strong>.</li>
        <li><strong>Total Estimasi Tambahan Laba Bersih Toko:</strong> Mencapai <strong>Rp2.625.000 hingga Rp3.775.000 per bulan</strong> hanya dari satu lini merek bumbu dapur berkualitas!</li>
    </ul>
</div>

<p>Anda juga dapat membagikan informasi edukasi nutrisi produk kepada calon pembeli Anda dengan merujuk pada artikel <a href="/artikels/keunggulan-kecap-wowin-dengan-garam-himalaya-alami" class="text-emerald-600 underline font-medium">Keunggulan Kecap Wowin dengan Garam Himalaya Alami</a> serta menawarkan solusi penghematan bagi mitra warung makan melalui panduan <a href="/artikels/cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen" class="text-emerald-600 underline font-medium">Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/peluang-usaha-reseller-kecap-manis-garam-himalaya-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="strategi-pemasaran-cepat-laku-reseller">Strategi Pemasaran Efektif bagi Toko Sembako, Minimarket, & Reseller Komunitas</h2>

<p>Setelah menerima stok dari supplier kecap manis garam himalaya grosir untuk reseller, terapkan empat langkah taktis berikut agar perputaran barang di tempat usaha Anda berjalan semakin kencang:</p>

<ul class="list-disc pl-6 space-y-3 text-gray-700 my-4">
    <li><strong>Penempatan Display Eye-Level di Meja Kasir & Rak Utama:</strong> Susun jajaran Botol Kaca 380g, 192g, dan Standing Pouch 600g di area rak yang sejajar dengan pandangan mata pengunjung atau tepat di dekat meja kasir. Warna hijau cerah dengan tulisan Garam Himalaya akan langsung memancing rasa ingin tahu pembeli.</li>
    <li><strong>Paket Bundling Sembako Hemat Rumah Tangga:</strong> Buat paket belanja hemat akhir pekan dengan menggabungkan Kecap Manis Wowin Pouch 600g bersama beras, minyak goreng, atau telur ayam. Strategi bundling ini terbukti meningkatkan nilai transaksi rata-rata (average basket size) pelanggan toko Anda.</li>
    <li><strong>Pemasaran via Grup WhatsApp RT/RW & Komunitas Ibu Rumah Tangga:</strong> Manfaatkan saluran komunikasi digital di lingkungan perumahan dengan membagikan foto produk beserta keunggulan kandungan 84 mineral garam Himalaya dan fitur kemasan Autolock anti tumpah. Tawarkan layanan pesan antar gratis untuk area sekitar toko.</li>
    <li><strong>Penawaran Kemitraan ke Warung Sayur & Pedagang Keliling:</strong> Jadikan toko Anda sebagai titik suplai bagi tukang sayur keliling, warung angkringan, dan penjual bakso di kelurahan Anda dengan memberikan harga khusus pembelian minimal setengah lusin.</li>
</ul>

<h2 id="faq-kemitraan-supplier-kecap-garam-himalaya">Tanya Jawab Seputar Kemitraan Grosir & Reseller My Wowin (FAQ)</h2>

<div class="space-y-4 my-6">
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">1. Berapa minimal order untuk mendapatkan harga grosir reseller dari My Wowin?</h3>
        <p class="text-sm text-gray-600">PT Wowin Purnomo Putera menyediakan skema pembelian yang sangat fleksibel, mulai dari paket kartonan untuk reseller pemula dan toko kelontong hingga partai besar bagi agen distributor daerah. Hubungi tim sales kami untuk rincian tier harga sesuai kuota pesanan Anda.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">2. Apakah reseller bisa mencampur berbagai varian produk dalam satu pengiriman?</h3>
        <p class="text-sm text-gray-600">Tentu bisa. Anda dapat mengombinasikan pesanan Kecap Manis Wowin Garam Himalaya (Pouch 600g, Botol Kaca 380g, 192g, Botol Plastik 625ml) bersama varian Kecap Rajaku, Kecap Jangkar, Saos Cabe Tani, Saos Raja Tomat, hingga Cuka Makan Rajaku.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">3. Bagaimana jaminan keaslian dan masa kedaluwarsa produk yang dikirim?</h3>
        <p class="text-sm text-gray-600">Seluruh barang dikirim langsung dari gudang distribusi resmi pabrik PT Wowin Purnomo Putera (First Expired First Out / Fresh Batch), sehingga memiliki masa simpan (shelf life) yang panjang serta terjamin keaslian segel kemasannya.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">4. Ke wilayah mana saja pengiriman grosir My Wowin dapat dilayani?</h3>
        <p class="text-sm text-gray-600">Kami melayani pengiriman pasokan grosir untuk mitra toko sembako, agen, dan distributor di berbagai kota di Pulau Jawa maupun luar pulau melalui armada logistik pabrik serta ekspedisi kargo rekanan terpercaya.</p>
    </div>
</div>

<h2 id="kesimpulan-dan-cara-daftar-reseller-resmi">Kesimpulan & Cara Order Harga Pabrik Langsung untuk Reseller</h2>

<p>Memilih mitra supplier kecap manis garam himalaya grosir untuk reseller langsung dari produsen tangan pertama adalah kunci membangun bisnis distribusi sembako yang tahan banting dan berkelanjutan. Dengan mengandalkan keunggulan nutrisi garam kristal pink Himalaya, kelezatan gula kelapa murni, inovasi kemasan modern, serta dukungan harga pabrik dari PT Wowin Purnomo Putera, toko Anda siap memenangkan hati pelanggan sekaligus melipatgandakan omzet penjualan setiap bulan.</p>

<p>Jangan lewatkan momentum pertumbuhan pasar bumbu sehat ini. Lengkapi etalase usaha Anda dengan <a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a>, <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a>, serta <a href="/products/51" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 192 Gram</a> sekarang juga dan nikmati kemudahan layanan kemitraan resmi kami.</p>

<div class="my-8 p-6 bg-gradient-to-r from-emerald-800 to-teal-900 rounded-2xl text-white shadow-xl">
    <div class="max-w-2xl mx-auto text-center space-y-4">
        <span class="inline-block px-3 py-1 bg-emerald-700/80 rounded-full text-xs font-semibold tracking-wider uppercase border border-emerald-500/50">
            Program Kemitraan Grosir & Reseller Resmi My Wowin
        </span>
        <h3 class="text-xl md:text-2xl font-bold tracking-tight">
            Siap Menjadi Reseller & Dapatkan Katalog Harga Grosir Pabrik?
        </h3>
        <p class="text-sm text-emerald-100 leading-relaxed">
            Hubungi tim manajemen kemitraan PT Wowin Purnomo Putera hari ini. Dapatkan penawaran diskon grosir kartonan, konsultasi pemilihan produk fast-moving, dan pengiriman aman langsung ke lokasi toko atau gudang Anda.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6285147704793?text=Halo%20Admin%20Wowin%2C%20saya%20tertarik%20menjadi%20Reseller%20Grosir%20Kecap%20Manis%20Garam%20Himalaya%20Wowin.%20Mohon%20info%20katalog%20harga%20grosirnya." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition duration-200 shadow-lg shadow-emerald-900/40">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>Hubungi WhatsApp Kemitraan (0851-4770-4793)</span>
            </a>
            <a href="/products" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-xl border border-white/20 transition duration-200">
                <span>Eksplorasi Katalog Produk Resmi</span>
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
