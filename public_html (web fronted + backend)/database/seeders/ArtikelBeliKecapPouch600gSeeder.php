<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelBeliKecapPouch600gSeeder extends Seeder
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

        $judul = 'Beli Kecap Manis Pouch 600 gram Murah Langsung Produsen';
        $slug = 'beli-kecap-manis-pouch-600-gram-murah-langsung-produsen';

        $fotoArtikel = [
            'foto_artikel/cover-beli-kecap-manis-pouch-600-gram-murah-langsung-produsen.jpg',
            'foto_artikel/grosir-kecap-manis-pouch-600-gram-langsung-pabrik-wowin.jpg',
            'foto_artikel/aplikasi-kuliner-kecap-manis-pouch-600-gram-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Mencari akses untuk beli kecap manis pouch 600 gram murah langsung produsen kini menjadi langkah strategis paling menguntungkan bagi para pemilik usaha katering, warung makan keluarga, pengelola depot kuliner, hingga rumah tangga hemat di seluruh Indonesia. Lonjakan harga bahan pokok di pasar tradisional dan supermarket retail kerap membebani anggaran operasional dapur, sehingga membeli bumbu masak bermutu tinggi langsung dari pabrik adalah solusi cerdas untuk memangkas biaya per porsi.</p>

<p>Kecap manis kemasan pouch berukuran 600 gram merupakan format kemasan yang paling dicari karena menawarkan keseimbangan sempurna antara kepraktisan penggunaan harian dan efisiensi volume. Berbeda dari kemasan botol kaca yang berat dan rentan pecah, kemasan *pouch refill* dengan teknologi tutup kedap udara (*autolock*) sangat fleksibel disimpan, mudah dituang tanpa tumpah, serta menghasilkan sampah kemasan yang jauh lebih ringkas.</p>

<p>Sebagai produsen kecap dan bumbu masak terpercaya di Jawa Timur, PT Wowin Purnomo Putera membuka saluran pemesanan langsung dari pabrik (*factory direct to consumer/business*) untuk varian unggulan Kecap Manis Wowin Pouch 600g Garam Himalaya. Seluruh produk kami telah resmi terdaftar di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, memberikan jaminan legalitas, higienitas, dan kehalalan mutlak bagi konsumen.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keuntungan-beli-langsung-produsen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keuntungan Beli Kecap Manis Pouch 600 gram Murah Langsung Produsen</a></li>
        <li><a href="#spesifikasi-kecap-wowin-600g" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Spesifikasi Mutu Kecap Manis Wowin Pouch 600g Garam Himalaya</a></li>
        <li><a href="#tabel-komparasi-harga-hpp" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Perbandingan Beli Retail Pasar vs Langsung Pabrik Wowin</a></li>
        <li><a href="#cocok-untuk-berbagai-segmen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Segmen Pengguna: Dari Dapur Rumah Tangga hingga Usaha Kuliner</a></li>
        <li><a href="#panduan-order-grosir-karton" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Panduan Beli Kecap Manis Pouch 600 gram Murah Langsung Produsen untuk Skala Usaha</a></li>
        <li><a href="#faq-pembelian-produsen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Populer Seputar Pembelian Langsung Produsen (FAQ)</a></li>
        <li><a href="#cara-pesan-dan-kontak" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Cara Memesan Kecap Manis Wowin Resmi</a></li>
    </ul>
</div>

<h2 id="keuntungan-beli-langsung-produsen">Keuntungan Beli Kecap Manis Pouch 600 gram Murah Langsung Produsen</h2>

<p>Dengan memutuskan untuk beli kecap manis pouch 600 gram murah langsung produsen, Anda memangkas rantai pasok distribusi konvensional yang berlapis-lapis. Berikut lima manfaat finansial dan operasional yang langsung Anda rasakan:</p>

<ul>
    <li><strong>Jaminan Harga Grosir Pabrik (Termurah):</strong> Anda mendapatkan harga tangan pertama tanpa *mark-up* margin perantara dari distributor sekunder, sub-agen, maupun toko ritel modern.</li>
    <li><strong>Produk Selalu Segar dari Batch Produksi Baru:</strong> Barang dikirim langsung dari gudang penyimpanan pabrik dengan tanggal kedaluwarsa (*expiry date*) paling panjang dan aroma kecap yang masih sangat prima.</li>
    <li><strong>Jaminan 100% Produk Asli & Bergaransi:</strong> Tidak ada risiko mendapatkan barang tiruan atau oplosan, karena pesanan diproses dan disegel langsung oleh PT Wowin Purnomo Putera.</li>
    <li><strong>Ketersediaan Pasokan Kontinu:</strong> Bebas dari kekhawatiran stok mendadak kosong di pasaran, sehingga operasional bisnis kuliner Anda dapat berjalan lancar tanpa kendala suplai bahan baku.</li>
    <li><strong>Layanan Pengiriman Cepat dan Aman:</strong> Didukung sistem ekspedisi logistik terintegrasi untuk pengiriman kartonan maupun palet ke seluruh wilayah kota dan kabupaten.</li>
</ul>

<h2 id="spesifikasi-kecap-wowin-600g">Spesifikasi Mutu Kecap Manis Wowin Pouch 600g Garam Himalaya</h2>

<p>Kecap Manis Wowin kemasan isi ulang 600 gram bukan sekadar kecap ekonomis biasa, melainkan formulasi bumbu premium yang memadukan keaslian rasa tradisional dengan keunggulan nutrisi modern:</p>

<h3 id="fitur-garam-himalaya">1. Diformulasikan dengan Garam Kristal Pink Himalaya</h3>
<p>Kecap Manis Wowin merupakan pelopor bumbu masak yang mengintegrasikan kristal garam Himalaya alami kaya 84 mineral mikro. Garam ini memberikan sensasi rasa asin gurih yang lembut (*mellow saltiness*), tidak pahit di ujung lidah, dan lebih ramah bagi keseimbangan elektrolit tubuh.</p>

<h3 id="fitur-kedelai-gula-kelapa">2. Fermentasi Alami Kedelai Pilihan & Gula Kelapa Murni</h3>
<p>Kekentalan dan aroma legit khas Wowin diperoleh murni dari rebusan karamelisasi nira kelapa segar dan sari fermentasi kedelai berkualitas tanpa penambahan zat pengental pati sintetis berlebihan. Warna hitam pekatnya melekat sempurna pada daging dan sayuran, menciptakan kilau sajian yang sangat menggugah selera.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/grosir-kecap-manis-pouch-600-gram-langsung-pabrik-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="fitur-kemasan-autolock">3. Kemasan Pouch Ergonomis dengan Teknologi AutoLock</h3>
<p>Kemasan pouch 600g Wowin dirancang dengan bahan multi-layer foil tebal yang kedap udara dan sinar matahari, menjaga kestabilan rasa dan aroma kecap selama penyimpanan. Dilengkapi moncong tuang ergonomis yang memudahkan pengisian ulang botol saji meja tanpa ceceran.</p>

<p>Selain kemasan pouch isi ulang <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a>, kami juga melayani pemesanan varian botol kaca <a href="/products/52" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 380 Gram</a>, botol meja ekonomis <a href="/products/51" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 192 Gram</a>, serta pasokan jerigen besar <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> dan <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h2 id="tabel-komparasi-harga-hpp">Tabel Perbandingan Beli Retail Pasar vs Langsung Pabrik Wowin</h2>

<p>Berikut adalah perbandingan nilai ekonomis dan efisiensi antara membeli kemasan sachet retail konvensional dengan memesan kemasan pouch langsung dari produsen:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Aspek Evaluasi</th>
                <th class="py-3 px-4">Beli Langsung Produsen Wowin</th>
                <th class="py-3 px-4">Beli Eceran di Pasar / Retail Mart</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Skema Harga Satuan</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Harga Grosir Pabrik Tangan Pertama</td>
                <td class="py-3 px-4 text-gray-600">Harga Retail Konsumen Akhir (+Margin Toko)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Efisiensi Biaya (HPP)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Hemat 20% s/d 35% per kilogram bumbu</td>
                <td class="py-3 px-4 text-gray-600">Biaya per mililiter lebih mahal</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kualitas Formula Bumbu</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Garam Himalaya Murni + Gula Kelapa Asli</td>
                <td class="py-3 px-4 text-gray-600">Garam Meja Biasa + Campuran Pemanis Tebu</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Ketahanan Simpan Kemasan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Pouch Tebal Multi-Layer Kedap Udara</td>
                <td class="py-3 px-4 text-gray-600">Sachet tipis rentan sobek dan bocor</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Dukungan Faktur & Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Faktur resmi produsen, BPOM & Halal jelas</td>
                <td class="py-3 px-4 text-gray-600">Nota toko kelontong manual tanpa faktur usaha</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Pilihan Pengiriman</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Diantar langsung ke alamat gudang / resto</td>
                <td class="py-3 px-4 text-gray-600">Harus belanja fisik dan angkut sendiri</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="cocok-untuk-berbagai-segmen">Segmen Pengguna: Dari Dapur Rumah Tangga hingga Usaha Kuliner</h2>

<p>Kecap Manis Wowin Pouch 600g menjadi pilihan bumbu multifungsi yang diandalkan oleh berbagai kalangan:</p>

<ul>
    <li><strong>Ibu Rumah Tangga Cerdas:</strong> Membeli kemasan pouch 600g kartonan untuk persediaan bulanan keluarga, menghemat belanja dapur sekaligus memberikan asupan bumbu yang lebih sehat dengan garam Himalaya alami.</li>
    <li><strong>Pengusaha Katering Pernikahan & Harian:</strong> Membutuhkan bumbu berkualitas tinggi dengan konsistensi rasa gurih manis stabil untuk memasak porsi besar ratusan tamu.</li>
    <li><strong>Warung Makan, Bakso & Mie Ayam:</strong> Sangat praktis untuk mengisi ulang wadah kecap saji meja pelanggan maupun sebagai bumbu racikan kuah dan tumisan daging.</li>
    <li><strong>Pedagang Kuliner Sate & Nasi Goreng:</strong> Tekstur kental alami Wowin melekat sempurna saat dibakar dan tidak mudah hangus berkerak pahit saat digoreng di atas wajan panas.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/aplikasi-kuliner-kecap-manis-pouch-600-gram-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="panduan-order-grosir-karton">Panduan Beli Kecap Manis Pouch 600 gram Murah Langsung Produsen untuk Skala Usaha</h2>

<p>Untuk memaksimalkan efisiensi anggaran belanja bumbu Anda, berikut beberapa tips praktis saat melakukan pembelian langsung dari produsen:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Pesan dalam Satuan Karton (Koli):</strong> Membeli per karton (isi 12 atau 24 pouch) memberikan potongan harga grosir yang jauh lebih signifikan dibandingkan pembelian satuan eceran.</li>
    <li><strong>Konsolidasikan Pesanan dengan Varian Bumbu Lainnya:</strong> Selain kecap pouch, Anda dapat menggabungkan pesanan dengan kecap jerigen besar atau saos sambal dan tomat resmi Wowin untuk mengoptimalkan kapasitas muatan ongkos kirim logistik.</li>
    <li><strong>Daftar sebagai Member / Mitra Grosir Resmi:</strong> Bergabung ke dalam program kemitraan resmi My Wowin memberikan akses ke promo potongan harga khusus, poin loyalitas (*rewards*), dan prioritas pengiriman.</li>
    <li><strong>Konsultasikan Kebutuhan Jadwal Pasokan:</strong> Tim customer care kami siap membantu menyusun jadwal pengiriman berkala agar dapur usaha Anda tidak pernah kehabisan persediaan bahan baku.</li>
</ol>

<h2 id="faq-pembelian-produsen">Pertanyaan Populer Seputar Pembelian Langsung Produsen (FAQ)</h2>

<h3>Berapa minimal pemesanan untuk mendapatkan harga grosir pabrik?</h3>
<p>Untuk pembelian kemasan pouch 600 gram dengan harga grosir langsung produsen, pemesanan dapat dimulai dari 1 karton (koli). Tersedia diskon tambahan berjenjang untuk pemesanan kuantitas besar skala pedagang grosir atau distributor daerah.</p>

<h3>Bagaimana sistem pengiriman pesanan ke luar kota?</h3>
<p>PT Wowin Purnomo Putera bekerja sama dengan jaringan ekspedisi kargo terpercaya yang melayani pengiriman darat dan laut ke seluruh kota di Pulau Jawa, Bali, Madura, hingga luar pulau dengan tarif kargo komersial yang sangat ekonomis.</p>

<h3>Apakah kecap manis pouch 600 gram ini tahan lama disimpan di suhu ruang?</h3>
<p>Tentu. Kemasan pouch kedap udara Wowin menjaga kesegaran produk hingga 24 bulan sejak tanggal produksi selama disimpan di tempat kering, sejuk, dan terhindar dari paparan sinar matahari langsung.</p>

<h2 id="cara-pesan-dan-kontak">Kesimpulan & Cara Memesan Kecap Manis Wowin Resmi</h2>

<p>Mengambil keputusan bijak untuk beli kecap manis pouch 600 gram murah langsung produsen dari PT Wowin Purnomo Putera adalah solusi efisiensi modal terbaik tanpa perlu mengorbankan kualitas dan kelezatan masakan Anda. Kemurnian garam pink Himalaya, fermentasi kedelai alami, dan manis legit nira kelapa murni siap menghadirkan cita rasa juara di setiap masakan Anda.</p>

<p>Kunjungi juga ulasan komprehensif kami mengenai <a href="/artikels/keunggulan-kecap-wowin-dengan-garam-himalaya-alami" class="text-emerald-600 font-bold hover:underline">keunggulan kecap wowin dengan garam himalaya alami</a> serta panduan efisiensi dapur pada artikel <a href="/artikels/pilihan-kecap-manis-kental-ekonomis-untuk-nasi-goreng" class="text-emerald-600 font-bold hover:underline">pilihan kecap manis kental ekonomis untuk nasi goreng</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Dapatkan Harga Grosir Kecap Manis Wowin Pouch 600g Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Pesan langsung dari pabrik PT Wowin Purnomo Putera. Nikmati jaminan harga termurah tangan pertama, produk selalu baru, dan pengiriman aman ke lokasi usaha Anda.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20untuk%20beli%20Kecap%20Manis%20Pouch%20600%20gram%20langsung%20produsen" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi WhatsApp Sales Resmi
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
