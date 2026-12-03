<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelGrosirKecapJogjaSeeder extends Seeder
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

        $judul = 'Grosir Kecap Manis Murah di Jogja untuk Usaha Kuliner';
        $slug = 'grosir-kecap-manis-murah-di-jogja-untuk-usaha-kuliner';

        $fotoArtikel = [
            'foto_artikel/cover-grosir-kecap-manis-murah-jogja-usaha-kuliner.jpg',
            'foto_artikel/kecap-manis-wowin-pouch-600g-warung-kuliner-jogja.jpg',
            'foto_artikel/kuliner-khas-jogja-baceman-sate-kecap-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menemukan pusat grosir kecap manis murah di jogja untuk usaha kuliner yang konsisten menyediakan bumbu berkualitas tinggi dan harga pabrik tangan pertama adalah prioritas utama bagi para pengusaha makanan di Daerah Istimewa Yogyakarta. Sebagai salah satu destinasi wisata kuliner paling tersohor di Indonesia, Jogja memiliki kekayaan kuliner khas yang identik dengan profil cita rasa manis gurih yang medok dan berkarakter.</p>

<p>Mulai dari deretan sentra Gudeg Wijilan dan Barek, warung Sate Klatak Jejeran Bantul, aneka Angkringan legendaris dengan sate usus dan baceman tahu tempe, Mie Ayam tumis kecap kental khas Jogja, hingga ratusan pengusaha katering pernikahan dan prasmanan mahasiswa di Sleman, kecap manis merupakan bumbu cair paling vital. Konsumsi kecap manis yang sangat tinggi menuntut pemilik usaha untuk cermat menekan Harga Pokok Penjualan (HPP) tanpa mengorbankan kelezatan resep warisan.</p>

<p>Menjawab kebutuhan efisiensi dan stabilitas suplai tersebut, <strong>PT Wowin Purnomo Putera</strong> melalui platform <strong>My Wowin</strong> menghadirkan layanan pasokan grosir kecap manis langsung dari pabrik untuk wilayah Yogyakarta dan sekitarnya. Seluruh varian kecap kami telah resmi berizin <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjamin keamanan pangan, mutu terstandarisasi, dan kehalalan mutlak.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Grosir Kecap Jogja (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-grosir-jogja" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keunggulan Memilih Grosir Kecap Manis Murah di Jogja untuk Usaha Kuliner</a></li>
        <li><a href="#katalog-produk-kuliner-jogja" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Katalog Produk Kecap Manis Grosir untuk Dapur Usaha Kuliner Jogja</a></li>
        <li><a href="#tabel-komparasi-grosir-jogja" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Komparasi: Pasokan Grosir Pabrik Wowin vs Belanja Pasar Retail</a></li>
        <li><a href="#cakupan-area-diy" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Cakupan Area Layanan Pengiriman Grosir di Seluruh Wilayah DIY</a></li>
        <li><a href="#panduan-pemesanan-kemitraan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Panduan Pemesanan Grosir dan Skema Kemitraan Resto di Jogja</a></li>
        <li><a href="#faq-grosir-jogja" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Populer Seputar Pasokan Kecap Manis di Jogja (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-jogja" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Kontak Pemesanan Grosir Resmi Yogyakarta</a></li>
    </ul>
</div>

<h2 id="keunggulan-grosir-jogja">Keunggulan Memilih Grosir Kecap Manis Murah di Jogja untuk Usaha Kuliner</h2>

<p>Dengan memanfaatkan akses grosir kecap manis murah di jogja untuk usaha kuliner dari PT Wowin Purnomo Putera, para pedagang dan pengelola resto mendapatkan stabilitas biaya yang berdampak langsung pada kelangsungan usaha. Berikut keuntungan utama yang Anda dapatkan:</p>

<ul>
    <li><strong>Harga Grosir Tangan Pertama (Langsung Produsen):</strong> Memangkas rantai perantara sub-distributor dan agen retail, memberikan penghematan HPP bumbu cair hingga 20% s/d 35% per porsi masakan.</li>
    <li><strong>Karakter Manis Gurih Alami yang Klop dengan Selera Jogja:</strong> Dihasilkan murni dari karamelisasi nira kelapa pilihan dan fermentasi moromi kedelai tradisional, menghasilkan warna hitam mengkilap pekat dan rasa manis legit yang tidak asam.</li>
    <li><strong>Tahan Panas Bara Arang & Wajan Api Besar:</strong> Tekstur kental pekat alami melekat erat pada daging sate bakar atau baceman, serta tidak mudah hangus berkerak pahit saat ditumis di wajan panas.</li>
    <li><strong>Inovasi Formula Garam Himalaya:</strong> Varian kemasan pouch diperkaya kristal garam pink Himalaya kaya 84 mineral mikro, memberikan nilai tambah kesehatan bagi resto keluarga dan kafe modern.</li>
    <li><strong>Pasokan Terjadwal Bebas Putus Stok:</strong> Menjamin dapur usaha Anda tetap beroperasi lancar tanpa khawatir kehabisan bahan baku saat musim liburan wisatawan (*peak holiday season*).</li>
</ul>

<h2 id="katalog-produk-kuliner-jogja">Katalog Produk Kecap Manis Grosir untuk Dapur Usaha Kuliner Jogja</h2>

<p>PT Wowin Purnomo Putera menyediakan format kemasan komersial dan isi ulang yang dirancang spesifik untuk kecepatan kerja dapur restoran:</p>

<h3 id="varian-jerigen-resto">1. Kecap Manis Jerigen Komersial 6,2 Kg & 26 Kg (Andalan Katering & Resto)</h3>
<p>Format kemasan paling favorit untuk depot sate kambing, warung gudeg, katering prasmanan mahasiswa, dan pedagang nasi goreng wajan besar. Praktis dituang, kokoh disimpan, dan memiliki harga per kilogram paling ekonomis. Pilihan tersedia pada kemasan jinjing <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> dan kemasan drum industri <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h3 id="varian-pouch-himalaya">2. Kecap Manis Wowin Pouch 600g (Formula Garam Himalaya Alami)</h3>
<p>Kemasan isi ulang tebal dengan tutup ulir *autolock* yang higienis. Sangat praktis untuk mengisi ulang botol meja makan warung bakso dan mie ayam, serta stok dapur rumah tangga. Temukan spesifikasi produk pada katalog resmi <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/kecap-manis-wowin-pouch-600g-warung-kuliner-jogja.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="varian-botol-kaca">3. Kecap Manis Wowin Botol Kaca 380g & 192g (Meja Saji Pelanggan)</h3>
<p>Kemasan botol kaca anggun yang higienis dan elegan, meningkatkan daya tarik visual meja saji rumah makan tradisional maupun kafe modern. Tersedia ukuran reguler <a href="/products/52" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 380 Gram</a> dan botol mini praktis <a href="/products/51" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 192 Gram</a>.</p>

<h2 id="tabel-komparasi-grosir-jogja">Tabel Komparasi: Pasokan Grosir Pabrik Wowin vs Belanja Pasar Retail</h2>

<p>Berikut evaluasi perbandingan antara berlangganan pasokan grosir langsung produsen dibanding membeli eceran di pasar tradisional Jogja:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Pasokan</th>
                <th class="py-3 px-4">Grosir Resmi Pabrik Wowin Food</th>
                <th class="py-3 px-4">Beli Eceran di Pasar / Toko Kelontong</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Skema Harga Satuan</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Harga Grosir Pabrik Tangan Pertama (HPP Hemat)</td>
                <td class="py-3 px-4 text-gray-600">Harga Retail (+Margin Toko & Sub-Agen)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Konsistensi Mutu & Rasa</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Terstandarisasi laboratorium pabrik modern</td>
                <td class="py-3 px-4 text-gray-600">Sering berganti merek jika stok toko kosong</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Ketahanan Panas Bakaran</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Karamel alami tidak mudah gosong pahit</td>
                <td class="py-3 px-4 text-gray-600">Kecap encer pemanis buatan cepat berkerak hitam</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Fasilitas Antar ke Dapur</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Diantar langsung armada logistik resmi</td>
                <td class="py-3 px-4 text-gray-600">Harus belanja fisik, antre, dan angkut sendiri</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Faktur Usaha & Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Faktur resmi produsen, BPOM & Halal jelas</td>
                <td class="py-3 px-4 text-gray-600">Nota manual tanpa pencatatan pembukuan usaha</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="cakupan-area-diy">Cakupan Area Layanan Pengiriman Grosir di Seluruh Wilayah DIY</h2>

<p>Jaringan logistik terintegrasi Wowin Food melayani pengiriman terjadwal bagi mitra usaha kuliner di seluruh kabupaten dan kota di Daerah Istimewa Yogyakarta:</p>

<ul>
    <li><strong>Kota Yogyakarta:</strong> Meliputi seluruh kemantren (Danurejan, Gondokusuman, Gondomanan, Jetis, Kotagede, Kraton, Mantrijeron, Mergangsan, Ngampilan, Pakualaman, Tegalrejo, Umbulharjo, dan Wirobrajan) untuk suplai sentra gudeg, warung soto, bakso, dan kafe.</li>
    <li><strong>Kabupaten Sleman:</strong> Pengiriman rutin ke kawasan kuliner mahasiswa dan keluarga di Depok, Mlati, Ngaglik, Kaliurang, Godean, Berbah, hingga Prambanan.</li>
    <li><strong>Kabupaten Bantul:</strong> Menjangkau sentra sate klatak Jejeran Wonokromo, Kasihan, Sewon, Banguntapan, Piyungan, hingga Bantul Kota.</li>
    <li><strong>Kabupaten Kulon Progo:</strong> Pasokan bagi rumah makan bandara YIA, Wates, Sentolo, Pengasih, dan destinasi wisata kuliner perbukitan Menoreh.</li>
    <li><strong>Kabupaten Gunungkidul:</strong> Pengiriman berkala untuk rumah makan wisata pantai, Wonosari, Semanu, dan Playen.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/kuliner-khas-jogja-baceman-sate-kecap-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="panduan-pemesanan-kemitraan">Panduan Pemesanan Grosir dan Skema Kemitraan Resto di Jogja</h2>

<p>Kami mempermudah proses pemesanan bumbu bagi pengusaha kuliner Jogja melalui kanal resmi yang responsif:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Konsultasi & Order via WhatsApp Sales DIY:</strong> Hubungi admin perwakilan resmi kami untuk mendiskusikan kebutuhan tonase dapur, meminta sampel produk (*cooking test*), dan mendapatkan simulasi penawaran harga grosir partai besar.</li>
    <li><strong>Pemesanan Mandiri via Website My Wowin:</strong> Buka portal <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Produk My Wowin</a>, pilih varian jerigen atau kartonan pouch, lalu nikmati kemudahan kalkulasi ongkir dan pembayaran otomatis.</li>
    <li><strong>Pendaftaran Akun Kemitraan Horeka:</strong> Daftarkan entitas bisnis Anda di laman <a href="/register" class="text-emerald-600 font-bold hover:underline">Registrasi Akun Kemitraan</a> untuk mengunci harga grosir pabrik jangka panjang dan fasilitas prioritas pengiriman.</li>
</ol>

<h2 id="faq-grosir-jogja">Pertanyaan Populer Seputar Pasokan Kecap Manis di Jogja (FAQ)</h2>

<h3>Berapa minimal pembelian untuk mendapatkan harga grosir di Jogja?</h3>
<p>Untuk rute pengiriman armada lokal Kota Jogja, Sleman, dan Bantul, pembelian grosir dapat dimulai dari 2 jerigen 6,2 kg atau 3 karton pouch. Tersedia diskon berjenjang tambahan untuk pemesanan kuantitas besar skala katering dan agen grosir sembako.</p>

<h3>Apakah kecap manis Wowin cocok untuk masakan khas Jogja seperti Gudeg dan Baceman?</h3>
<p>Sangat cocok. Kecap Manis Wowin memiliki karakter manis legit alami dari gula kelapa murni tanpa rasa asam fermentasi berlebih, sehingga mampu meresap sempurna ke dalam serat tahu, tempe, dan daging ayam serta menghasilkan warna merah kecokelatan yang pekat menggoda.</p>

<h3>Apakah ada jaminan garansi jika kemasan rusak saat pengiriman?</h3>
<p>Ya. Kami memberikan jaminan retur dan penggantian barang 100% jika terjadi kebocoran jerigen atau kerusakan kemasan selama perjalanan pengiriman ekspedisi resmi kami.</p>

<h2 id="kesimpulan-dan-kontak-jogja">Kesimpulan & Kontak Pemesanan Grosir Resmi Yogyakarta</h2>

<p>Bermitra dengan pusat grosir kecap manis murah di jogja untuk usaha kuliner dari PT Wowin Purnomo Putera adalah solusi efisiensi modal paling cerdas bagi para pegiat bisnis kuliner di Yogyakarta. Kombinasi manis gurih karamel alami, viskositas kental pekat, legalitas resmi BPOM dan Halal MUI, serta harga grosir langsung pabrik siap mengawal usaha kuliner Anda berkembang pesat di kota gudeg ini.</p>

<p>Simak juga wawasan bumbu sate komersial kami pada ulasan <a href="/artikels/rekomendasi-merk-kecap-manis-yang-bagus-untuk-sate" class="text-emerald-600 font-bold hover:underline">rekomendasi merk kecap manis yang bagus untuk sate</a> serta panduan efisiensi dapur pada artikel <a href="/artikels/pilihan-kecap-manis-kental-ekonomis-untuk-nasi-goreng" class="text-emerald-600 font-bold hover:underline">pilihan kecap manis kental ekonomis untuk nasi goreng</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Dapatkan Pasokan Grosir Kecap Manis Murah Jogja Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Amankan harga grosir pabrik tangan pertama, sampel produk tester gratis untuk dapur resto Anda, dan pengiriman aman terjadwal ke seluruh wilayah Yogyakarta.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20layanan%20grosir%20kecap%20manis%20murah%20di%20Jogja%20untuk%20usaha%20kuliner" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales Area Jogja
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
