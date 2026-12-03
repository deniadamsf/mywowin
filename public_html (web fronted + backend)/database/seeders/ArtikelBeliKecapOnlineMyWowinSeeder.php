<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelBeliKecapOnlineMyWowinSeeder extends Seeder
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

        $judul = 'Beli Kecap Manis Grosir & Eceran Online di My Wowin';
        $slug = 'beli-kecap-manis-grosir-eceran-online-di-my-wowin';

        $fotoArtikel = [
            'foto_artikel/cover-beli-kecap-manis-grosir-eceran-online-di-my-wowin.jpg',
            'foto_artikel/fitur-aplikasi-belanja-online-kecap-manis-my-wowin.jpg',
            'foto_artikel/pengiriman-pesanan-kecap-manis-grosir-eceran-my-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Kemudahan untuk beli kecap manis grosir & eceran online di my wowin kini menjadi solusi belanja modern yang praktis dan efisien bagi para pelaku usaha kuliner, pengelola katering, pedagang makanan, hingga keluarga di seluruh Nusantara. Di era serba digital saat ini, memesan pasokan bumbu dapur berkualitas tidak lagi mengharuskan Anda membuang waktu dan tenaga untuk datang ke pasar fisik atau menghadapi antrean di toko grosir.</p>

<p>My Wowin hadir sebagai ekosistem niaga elektronik resmi yang didirikan langsung oleh <strong>PT Wowin Purnomo Putera</strong>, produsen bumbu masak terpercaya asal Trenggalek, Jawa Timur. Platform ini dirancang khusus untuk memfasilitasi kebutuhan belanja dalam dua skema fleksibel sekaligus: pembelian partai besar (grosir) untuk suplai bisnis Horeka (Hotel, Restoran, Kafe), serta pembelian satuan (eceran) untuk stok dapur harian rumah tangga dengan jaminan harga tangan pertama dari pabrik.</p>

<p>Seluruh varian produk yang dipasarkan melalui situs resmi dan aplikasi Android My Wowin telah terverifikasi secara resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>. Ini membuktikan bahwa setiap transaksi Anda menghasilkan pasokan bumbu yang terjamin mutu, higienitas, dan kehalalannya.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Belanja (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-belanja-online-mywowin" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keunggulan Utama Beli Kecap Manis Grosir & Eceran Online di My Wowin</a></li>
        <li><a href="#katalog-produk-lengkap" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Katalog Lengkap Varian Kecap Manis yang Tersedia di My Wowin</a></li>
        <li><a href="#tabel-komparasi-grosir-eceran" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Komparasi: Skema Pembelian Grosir vs Eceran di My Wowin</a></li>
        <li><a href="#fitur-dan-kemudahan-aplikasi" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Kemudahan Bertransaksi via Website dan Aplikasi Android My Wowin</a></li>
        <li><a href="#panduan-langkah-pemesanan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Panduan Praktis Beli Kecap Manis Grosir & Eceran Online di My Wowin</a></li>
        <li><a href="#faq-belanja-online" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Populer Seputar Belanja Online di My Wowin (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-cara-daftar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Panduan Menjadi Member Resmi My Wowin</a></li>
    </ul>
</div>

<h2 id="keunggulan-belanja-online-mywowin">Keunggulan Utama Beli Kecap Manis Grosir & Eceran Online di My Wowin</h2>

<p>Saat Anda memilih beli kecap manis grosir & eceran online di my wowin, Anda mendapatkan akses langsung ke katalog produk resmi pabrik tanpa perantara pedagang ketiga. Berikut sejumlah keunggulan utama yang membedakan platform kami:</p>

<ul>
    <li><strong>Jaminan Produk 100% Asli Langsung Produsen:</strong> Setiap barang diambil langsung dari lini produksi pabrik PT Wowin Purnomo Putera, bebas dari risiko produk tiruan atau barang oplosan.</li>
    <li><strong>Batch Produksi Selalu Baru (*Fresh Batch*):</strong> Mengingat barang dikirim dari pusat pergudangan pabrik, masa kedaluwarsa (*expired date*) produk selalu yang paling panjang dan kondisi kualitas kecap berada dalam performa terbaik.</li>
    <li><strong>Fleksibilitas Tanpa Batas Minimal Ekstrem:</strong> Pembeli eceran dapat memesan satuan pouch atau botol meja, sementara pengusaha kuliner dapat memesan puluhan karton maupun jerigen industri dalam satu keranjang belanja.</li>
    <li><strong>Sistem Membership & Loyalitas Menguntungkan:</strong> Pelanggan terdaftar berhak menikmati poin belanja (*rewards point*), diskon kupon berkala, dan penawaran harga grosir eksklusif bagi mitra usaha.</li>
    <li><strong>Jaringan Pengiriman Luas & Terlindungi:</strong> Pengemasan dilengkapi pengaman standar pabrik (*bubble wrap* dan dus tebal) yang bekerja sama dengan ekspedisi kargo terpercaya ke seluruh pelosok Indonesia.</li>
</ul>

<h2 id="katalog-produk-lengkap">Katalog Lengkap Varian Kecap Manis yang Tersedia di My Wowin</h2>

<p>My Wowin menyediakan aneka varian kecap manis dengan ukuran dan karakteristik formula yang disesuaikan untuk berbagai kebutuhan dapur:</p>

<h3 id="varian-pouch-600g">1. Kecap Manis Wowin Pouch 600g (Formula Garam Himalaya)</h3>
<p>Kemasan isi ulang (*refill*) paling populer yang memadukan garam pink Himalaya alami kaya 84 mineral mikro dengan fermentasi kedelai pilihan dan gula kelapa murni. Dilengkapi teknologi moncong tutup *autolock* yang higienis dan anti tumpah. Lihat detail produk pada tautan resmi <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a>.</p>

<h3 id="varian-botol-kaca">2. Kecap Manis Wowin Botol Kaca 380g & 192g</h3>
<p>Format kemasan botol kaca anggun yang sangat ideal disajikan di atas meja makan rumah maupun meja saji warung bakso dan mie ayam. Tersedia dalam ukuran reguler <a href="/products/52" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 380 Gram</a> dan ukuran mini <a href="/products/51" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 192 Gram</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/fitur-aplikasi-belanja-online-kecap-manis-my-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="varian-jerigen-komersial">3. Kecap Manis Jerigen Komersial 6,2 Kg & 26 Kg</h3>
<p>Diformulasikan khusus untuk kebutuhan operasional dapur skala tinggi seperti pengusaha katering, depot Chinese food, pedagang nasi goreng wajan besar, dan penjual sate bakar. Memiliki daya tahan karamelisasi api wajan tinggi dan harga per kilogram paling hemat. Pilihan tersedia pada kemasan jinjing <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> dan kemasan drum industri <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h2 id="tabel-komparasi-grosir-eceran">Tabel Komparasi: Skema Pembelian Grosir vs Eceran di My Wowin</h2>

<p>Berikut panduan perbandingan antara opsi belanja eceran dan pesanan grosir di platform My Wowin untuk membantu Anda menentukan skema terbaik:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Layanan</th>
                <th class="py-3 px-4">Skema Belanja Eceran (Retail)</th>
                <th class="py-3 px-4">Skema Pembelian Grosir (Wholesale)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Target Pelanggan</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rumah tangga, pecinta kuliner, dapur keluarga</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Katering, restoran, warung makan, agen sembako</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kuantitas Minimum</td>
                <td class="py-3 px-4 text-gray-700">Mulai dari 1 pouch / botol tanpa batasan</td>
                <td class="py-3 px-4 text-emerald-700 font-semibold">Mulai dari 1 karton (koli) atau 1 jerigen besar</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Struktur Harga</td>
                <td class="py-3 px-4 text-gray-700">Harga eceran resmi kompetitif</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Potongan harga grosir bertingkat (HPP hemat)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kemasan Utama</td>
                <td class="py-3 px-4 text-gray-700">Pouch 600g, Botol Kaca 192g & 380g</td>
                <td class="py-3 px-4 text-gray-700">Kartonan Pouch (isi 12/24), Jerigen 6,2kg & 26kg</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Pilihan Kurir & Logistik</td>
                <td class="py-3 px-4 text-gray-700">Kurir instan, ekspedisi reguler cepat</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Ekspedisi kargo darat/laut, armada truk pabrik</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Benefit Tambahan</td>
                <td class="py-3 px-4 text-gray-700">Promo gratis ongkir & poin loyalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Faktur usaha resmi & konsultasi jadwal pasokan</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="fitur-dan-kemudahan-aplikasi">Kemudahan Bertransaksi via Website dan Aplikasi Android My Wowin</h2>

<p>PT Wowin Purnomo Putera senantiasa berinvestasi pada kemudahan pengalaman pelanggan (*user experience*). Anda dapat mengakses layanan belanja ini melalui dua kanal resmi:</p>

<ul>
    <li><strong>Situs Web Resmi (mywowin.com):</strong> Teroptimasi ringan untuk semua perangkat peramban (*desktop* dan *mobile browser*). Anda dapat langsung mengecek katalog produk, membaca ulasan, dan menghitung estimasi biaya pengiriman secara otomatis.</li>
    <li><strong>Aplikasi Android di Google Play:</strong> Tersedia di <a href="https://play.google.com/store/apps/details?id=com.wowinfood.mywowin" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Google Play Store</a> dengan fitur notifikasi pesanan *real-time*, pelacakan resi instan, serta integrasi dompet digital yang memudahkan proses pembayaran hanya dalam hitungan detik.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/pengiriman-pesanan-kecap-manis-grosir-eceran-my-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="panduan-langkah-pemesanan">Panduan Praktis Beli Kecap Manis Grosir & Eceran Online di My Wowin</h2>

<p>Bagi Anda yang baru pertama kali berbelanja di My Wowin, ikuti empat tahapan mudah berikut untuk menyelesaikan pesanan:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Daftarkan Akun Anda:</strong> Kunjungi halaman <a href="/register" class="text-emerald-600 font-bold hover:underline">Registrasi Member My Wowin</a> untuk membuat akun dalam waktu kurang dari 2 menit. Jika Anda pemilik usaha kuliner, pilih opsi akun bisnis untuk membuka akses harga khusus kemitraan.</li>
    <li><strong>Pilih Varian & Jumlah Produk:</strong> Buka menu <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Produk</a>, tentukan varian kecap manis yang dibutuhkan, dan masukkan jumlah yang diinginkan ke keranjang belanja (*Shopping Cart*).</li>
    <li><strong>Isi Alamat & Tentukan Ekspedisi:</strong> Masukkan alamat pengiriman secara akurat. Sistem cerdas kami akan otomatis menghitung tarif ongkos kirim terbaik berdasarkan berat total pesanan dan lokasi gudang terdekat.</li>
    <li><strong>Lakukan Pembayaran Aman:</strong> Selesaikan transaksi melalui berbagai kanal pembayaran resmi terpercaya seperti transfer bank virtual account, dompet digital (e-wallet), maupun metode transfer manual yang terverifikasi otomatis.</li>
</ol>

<h2 id="faq-belanja-online">Pertanyaan Populer Seputar Belanja Online di My Wowin (FAQ)</h2>

<h3>Apakah My Wowin melayani pengiriman pesanan ke luar Pulau Jawa?</h3>
<p>Ya. My Wowin melayani pengiriman ke seluruh penjuru Nusantara melalui jaringan logistik kargo darat dan laut terintegrasi, memastikan pesanan grosir maupun eceran sampai dengan selamat di alamat Anda.</p>

<h3>Bagaimana jika barang yang saya terima mengalami kerusakan saat transit?</h3>
<p>PT Wowin Purnomo Putera memberikan jaminan garansi penggantian barang 100% jika terjadi kebocoran atau kerusakan akibat proses pengiriman ekspedisi, dengan menyertakan video pembukaan paket (*unboxing*) yang jelas.</p>

<h3>Apakah saya bisa berkonsultasi terlebih dahulu mengenai kebutuhan pasokan restoran?</h3>
<p>Tentu saja. Tim sales dan customer service kami siap membantu Anda menyusun perencanaan suplai bahan baku dapur, rekomendasi varian produk, dan perhitungan kalkulasi HPP masakan Anda.</p>

<h2 id="kesimpulan-dan-cara-daftar">Kesimpulan & Panduan Menjadi Member Resmi My Wowin</h2>

<p>Menjadikan platform resmi My Wowin sebagai tempat utama untuk beli kecap manis grosir & eceran online di my wowin adalah keputusan cerdas yang menyatukan efisiensi anggaran belanja dengan kemudahan teknologi masa kini. Dari dapur rumah tangga hingga dapur komersial berkapasitas besar, Kecap Manis Wowin siap menjadi mitra andalan yang menyempurnakan kelezatan setiap masakan.</p>

<p>Pelajari juga strategi efisiensi suplai dapur lainnya pada ulasan <a href="/artikels/beli-kecap-manis-pouch-600-gram-murah-langsung-produsen" class="text-emerald-600 font-bold hover:underline">beli kecap manis pouch 600 gram murah langsung produsen</a> serta wawasan keunggulan formula garam pink pada artikel <a href="/artikels/keunggulan-kecap-wowin-dengan-garam-himalaya-alami" class="text-emerald-600 font-bold hover:underline">keunggulan kecap wowin dengan garam himalaya alami</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Mulai Belanja Kecap Manis Online di My Wowin Hari Ini!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Daftar sekarang untuk mendapatkan promo eksklusif member, harga grosir pabrik tangan pertama, dan pengiriman aman bergaransi langsung ke pintu Anda.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20ingin%20tanya%20seputar%20pembelian%20kecap%20manis%20grosir%20dan%20eceran%20online" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Customer Service
        </a>
        <a href="/products" 
           class="px-5 py-3 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs sm:text-sm text-center border border-white/30 transition">
            Buka Katalog My Wowin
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
