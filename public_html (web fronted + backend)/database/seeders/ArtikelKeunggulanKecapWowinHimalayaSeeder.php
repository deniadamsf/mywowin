<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelKeunggulanKecapWowinHimalayaSeeder extends Seeder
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

        $judul = 'Keunggulan Kecap Wowin dengan Garam Himalaya Alami';
        $slug = 'keunggulan-kecap-wowin-dengan-garam-himalaya-alami';

        $fotoArtikel = [
            'foto_artikel/cover-keunggulan-kecap-wowin-garam-himalaya-alami.jpg',
            'foto_artikel/manfaat-kandungan-garam-himalaya-kecap-wowin-alami.jpg',
            'foto_artikel/kreasi-kuliner-sehat-kecap-manis-wowin-garam-himalaya.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Mengenal secara mendalam keunggulan kecap wowin dengan garam himalaya alami menjadi langkah awal terbaik bagi keluarga dan pelaku kuliner yang mendambakan sajian lezat sekaligus mengutamakan kesehatan jangka panjang. Di tengah maraknya produk bumbu instan dengan kadar natrium olahan yang tinggi, kehadiran inovasi kecap manis berbasis mineral murni memberikan angin segar bagi gaya hidup sehat modern di Indonesia.</p>

<p>Kecap manis telah lama menjadi bumbu pusaka dapur Nusantara yang menyatukan beragam cita rasa masakan, mulai dari semur daging, ayam panggang, aneka tumisan, hingga sambal cocolan favorit keluarga. Akan tetapi, sebagian besar kecap konvensional di pasaran masih mengandalkan garam dapur meja rafinasi yang telah kehilangan mikronutrien alaminya akibat pemrosesan kimiawi yang berlebihan. Hal ini mendorong konsumen yang semakin sadar kesehatan untuk mencari alternatif bumbu dapur yang lebih alami dan bernutrisi.</p>

<p>Sebagai wujud dedikasi terhadap kualitas dan kesehatan masyarakat, PT Wowin Purnomo Putera meluncurkan varian inovatif Kecap Manis Wowin Pouch 600g yang secara khusus menggunakan garam kristal pink Himalaya murni. Produk ini telah resmi terdaftar di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjamin keamanan pangan, mutu bahan baku, dan kehalalan bagi seluruh keluarga Indonesia.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#mengenal-garam-himalaya-kecap" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengenal Keunggulan Kecap Wowin dengan Garam Himalaya Alami sebagai Pilihan Bumbu Sehat</a></li>
        <li><a href="#lima-pilar-keunggulan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Pilar Utama Keunggulan Kecap Wowin dengan Garam Himalaya Alami</a></li>
        <li><a href="#tabel-perbandingan-kecap" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Perbandingan: Kecap Wowin Garam Himalaya vs Kecap Konvensional</a></li>
        <li><a href="#manfaat-kesehatan-tubuh" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Manfaat Nyata Konsumsi Kecap Wowin Garam Himalaya bagi Tubuh</a></li>
        <li><a href="#inspirasi-resep-sehat" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Inspirasi Menu Sehat Keluarga dengan Kecap Manis Wowin Garam Himalaya</a></li>
        <li><a href="#faq-kecap-himalaya" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Populer Seputar Kecap Manis Garam Himalaya (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-pemesanan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Cara Mendapatkan Produk Resmi Kecap Manis Wowin</a></li>
    </ul>
</div>

<h2 id="mengenal-garam-himalaya-kecap">Mengenal Keunggulan Kecap Wowin dengan Garam Himalaya Alami sebagai Pilihan Bumbu Sehat</h2>

<p>Garam pink Himalaya dipanen dari endapan mineral alami pegunungan Himalaya yang telah terbentuk secara murni selama jutaan tahun dan terlindung dari polusi lingkungan modern. Berbeda dengan garam industri yang melalui proses pemutihan sintetis (*bleaching*) dan penambahan zat anti-gumpal, garam kristal Himalaya mempertahankan warna kemerahan alami yang mengindikasikan tingginya kandungan zat besi dan mineral esensial.</p>

<p>Ketika dipadukan ke dalam racikan kecap manis berkualitas tinggi, garam Himalaya memberikan profil rasa asin yang sangat lembut, tidak menusuk, dan tidak meninggalkan rasa pahit atau getir di langit-langit mulut. Inilah alasan utama mengapa keunggulan kecap wowin dengan garam himalaya alami begitu disukai oleh ibu rumah tangga, pegiat pola makan bersih (*clean eating*), dan koki restoran keluarga.</p>

<h2 id="lima-pilar-keunggulan">5 Pilar Utama Keunggulan Kecap Wowin dengan Garam Himalaya Alami</h2>

<p>Formulasi istimewa Kecap Manis Wowin didasarkan pada komitmen terhadap kemurnian bahan baku lokal dan nutrisi alami seimbang. Berikut adalah lima keunggulan utama yang membedakannya secara signifikan:</p>

<h3 id="pilar-mineral-alami">1. Kandungan 84 Mineral Mikro Alami dari Garam Pink Murni</h3>
<p>Setiap tetes kecap manis ini diperkaya oleh 84 mineral mikro alami seperti kalium, kalsium, magnesium, dan zat besi. Perpaduan mineral ini membantu mempertahankan keseimbangan elektrolit cairan seluler tubuh serta mencegah risiko retensi cairan yang sering dikaitkan dengan asupan garam meja berlebih.</p>

<h3 id="pilar-kedelai-pilihan">2. Kedelai Pilihan Alami Hasil Fermentasi Tradisional</h3>
<p>Kecap Manis Wowin diolah dari biji kedelai kuning pilihan yang melalui proses fermentasi moromi alami bertahap. Fermentasi alami ini memecah protein kedelai menjadi asam amino bebas yang menghasilkan rasa umami gurih alami tanpa perlu mengandalkan penyedap rasa buatan berlebih.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/manfaat-kandungan-garam-himalaya-kecap-wowin-alami.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="pilar-gula-kelapa">3. Gula Kelapa Murni dengan Indeks Glikemik Lebih Ramah</h3>
<p>Rasa manis legit yang pekat berasal dari nira kelapa murni yang dimasak secara perlahan hingga membentuk karamel alami. Gula kelapa murni memiliki indeks glikemik yang lebih moderat dibandingkan gula tebu rafinasi, membantu menjaga kestabilan kadar glukosa dalam darah setelah makan.</p>

<h3 id="pilar-tekstur-kental">4. Tekstur Kental Alami & Kilau Warna Karamel Menggoda</h3>
<p>Kekentalan Kecap Manis Wowin diperoleh dari proses reduksi karamelisasi alami tanpa penambahan bahan pengental pati kanji sintetik berlebih. Hasilnya adalah cairan hitam pekat mengkilap yang melekat sempurna pada potongan daging, tahu, maupun tempe, serta memancarkan aroma harum khas saat terkena panas wajan.</p>

<h3 id="pilar-sertifikasi-resmi">5. Sertifikasi Resmi BPOM RI & Standar Halal Kemenag RI</h3>
<p>Produk diproduksi di fasilitas pabrik modern PT Wowin Purnomo Putera yang menerapkan standar kebersihan dan sanitasi industri pangan ketat. Sertifikasi resmi menjamin bahwa setiap kemasan yang beredar di pasaran memenuhi standar mutu nasional yang aman dikonsumsi oleh seluruh anggota keluarga.</p>

<p>Untuk kebutuhan dapur praktis, tersedia kemasan pouch <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch</a> serta kemasan botol meja <a href="/products/52" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 380 Gram</a> dan <a href="/products/51" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin 192 Gram</a>.</p>

<h2 id="tabel-perbandingan-kecap">Tabel Perbandingan: Kecap Wowin Garam Himalaya vs Kecap Konvensional</h2>

<p>Berikut adalah rincian perbandingan spesifikasi mutu antara formula berbasis garam Himalaya dengan produk kecap pasaran pada umumnya:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Karakteristik</th>
                <th class="py-3 px-4">Kecap Wowin Garam Himalaya</th>
                <th class="py-3 px-4">Kecap Meja Konvensional Biasa</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Sumber Garam Utama</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Garam Kristal Pink Himalaya Murni</td>
                <td class="py-3 px-4 text-gray-600">Garam Meja Rafinasi Pabrik</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kelengkapan Trace Mineral</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Mengandung 84 mineral mikro alami</td>
                <td class="py-3 px-4 text-gray-600">Hampir murni NaCl tanpa mineral mikro</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Bahan Pemanis Utama</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">100% Gula Kelapa Alami Murni</td>
                <td class="py-3 px-4 text-gray-600">Campuran gula pasir / sirup fruktosa</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Profil Rasa Gurih Asin</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Lembut, gurih bulat, bersih di lidah</td>
                <td class="py-3 px-4 text-gray-600">Asin tajam menusuk, cenderung getir</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Dukungan Gaya Hidup Sehat</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Ramah elektrolit & ramah metabolisme</td>
                <td class="py-3 px-4 text-gray-600">Berisiko memicu retensi cairan jika berlebih</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Pilihan Kemasan Konsumen</td>
                <td class="py-3 px-4 font-bold text-emerald-700">Pouch 600g, Botol 380g, Botol 192g</td>
                <td class="py-3 px-4 text-gray-600">Botol kaca / sachet plastik umum</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="manfaat-kesehatan-tubuh">Manfaat Nyata Konsumsi Kecap Wowin Garam Himalaya bagi Tubuh</h2>

<p>Mengintegrasikan kecap manis garam himalaya ke dalam menu harian memberikan beragam keuntungan fisiologis yang nyata:</p>

<ul>
    <li><strong>Menjaga Keseimbangan Elektrolit Alami:</strong> Rasio kalium dan natrium alami dalam garam Himalaya membantu tubuh mempertahankan hidrasi seluler yang optimal sepanjang hari.</li>
    <li><strong>Lebih Ramah bagi Dinding Pembuluh Darah:</strong> Adanya mineral penyerta membantu penyerapan natrium secara lebih bertahap, sehingga tidak menimbulkan beban mendadak pada sistem kardiovaskular.</li>
    <li><strong>Mendukung Detoksifikasi Seluler:</strong> Unsur mineral esensial berperan sebagai koenzim pendukung fungsi organ pembersih racun seperti hati dan ginjal.</li>
    <li><strong>Memaksimalkan Cita Rasa Tanpa Penguat Rasa Sintetis:</strong> Karakteristik gurih umami yang kaya membuat Anda tidak lagi perlu menambahkan penyedap rasa berlebih ke dalam masakan.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/kreasi-kuliner-sehat-kecap-manis-wowin-garam-himalaya.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="inspirasi-resep-sehat">Inspirasi Menu Sehat Keluarga dengan Kecap Manis Wowin Garam Himalaya</h2>

<p>Masakan sehat tidak harus terasa tawar atau membosankan. Berikut adalah dua kreasi hidangan lezat bernutrisi tinggi yang dapat Anda coba langsung di rumah:</p>

<h3 id="resep-ayam-madu">1. Resep Tumis Ayam Fillet Madu dan Sayuran Pelangi</h3>

<p>Sajian kaya protein tanpa lemak dan serat alami yang sempurna untuk makan siang keluarga:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li>Potong dadu 400 gram dada ayam tanpa kulit. Marinasi dengan 2 sendok makan Kecap Manis Wowin, 1 sendok teh minyak wijen, dan 2 siung bawang putih cincang halus selama 15 menit.</li>
    <li>Panaskan sedikit minyak zaitun di wajan, tumis potongan ayam hingga berubah warna dan matang merata.</li>
    <li>Masukkan irisan paprika merah, wortel, brokoli, dan jamur kancing. Tambahkan 1 sendok makan madu murni dan 1 sendok makan Kecap Manis Wowin.</li>
    <li>Aduk cepat di atas api sedang selama 3 menit hingga sayuran matang renyah (*crispy tender*). Sajikan selagi hangat.</li>
</ol>

<h3 id="resep-ikan-bakar">2. Resep Ikan Bakar Sambal Kecap Rendah Natrium</h3>

<p>Kombinasi asam lemak omega-3 dari ikan segar dengan bumbu marinasi kecap yang mengkilap alami:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li>Bersihkan ikan gurame atau kakap segar, lumuri dengan perasan air jeruk nipis dan sedikit garam Himalaya.</li>
    <li>Olesi seluruh permukaan ikan dengan racikan Kecap Manis Wowin, sedikit ketumbar bubuk, bawang putih halus, dan air asam jawa.</li>
    <li>Bakar ikan di atas pemanggang hingga matang dan bumbu kecap terkaramelisasi harum keemasan di kedua sisi.</li>
    <li>Sajikan bersama cocolan sambal segar: irisan cabai rawit, bawang merah segar, perasan jeruk limau, dan tuangan Kecap Manis Wowin yang kaya rasa gurih alami.</li>
</ol>

<h2 id="faq-kecap-himalaya">Pertanyaan Populer Seputar Kecap Manis Garam Himalaya (FAQ)</h2>

<h3>Apakah Kecap Wowin Garam Himalaya aman untuk penderita hipertensi?</h3>
<p>Kecap Manis Wowin menggunakan garam pink Himalaya yang memiliki profil mineral lebih alami dibanding garam meja rafinasi. Meski demikian, bagi mereka yang menjalani diet ketat rendah natrium di bawah pengawasan medis, konsumsi bumbu manis asin tetap disarankan dalam takaran wajar dan terukur sesuai panduan dokter atau ahli gizi.</p>

<h3>Di mana masyarakat dapat membeli produk resmi Kecap Manis Wowin Garam Himalaya?</h3>
<p>Kecap Manis Wowin kemasan pouch 600g maupun kemasan botol dapat dipesan langsung melalui platform online resmi My Wowin, agen distribusi bahan makanan terdekat, serta layanan pesanan WhatsApp customer service PT Wowin Purnomo Putera.</p>

<h3>Apakah tersedia kemasan jerigen untuk restoran dan katering sehat?</h3>
<p>Tentu saja. Untuk pelaku usaha katering diet sehat, rumah sakit, hotel, dan restoran ramah keluarga, kami menyediakan kemasan komersial hemat <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> dan <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a> dengan pasokan langsung dari pabrik.</p>

<h2 id="kesimpulan-dan-pemesanan">Kesimpulan & Cara Mendapatkan Produk Resmi Kecap Manis Wowin</h2>

<p>Memahami keunggulan kecap wowin dengan garam himalaya alami membuktikan bahwa menyajikan hidangan yang lezat, manis gurih autentik, dan ramah kesehatan bukanlah hal yang mustahil. Dengan perpaduan garam pink murni Himalaya, fermentasi kedelai alami, dan legitnya gula kelapa tanpa pengental berlebih, Kecap Manis Wowin adalah sahabat terbaik meja makan keluarga Indonesia.</p>

<p>Simak juga wawasan kuliner komersial kami lainnya pada artikel <a href="/artikels/pilihan-kecap-manis-kental-ekonomis-untuk-nasi-goreng" class="text-emerald-600 font-bold hover:underline">pilihan kecap manis kental ekonomis untuk nasi goreng</a> dan panduan <a href="/artikels/rekomendasi-merk-kecap-manis-yang-bagus-untuk-sate" class="text-emerald-600 font-bold hover:underline">rekomendasi merk kecap manis yang bagus untuk sate</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Hadirkan Kemurnian Kecap Manis Wowin Garam Himalaya Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Pilihan tepat untuk keluarga cerdas yang mengutamakan cita rasa lezat dan kesehatan prima. Dapatkan produk asli bergaransi langsung dari PT Wowin Purnomo Putera.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20Kecap%20Manis%20Wowin%20Garam%20Himalaya" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Pesan via WhatsApp Resmi
        </a>
        <a href="/products" 
           class="px-5 py-3 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs sm:text-sm text-center border border-white/30 transition">
            Katalog Produk Lengkap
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
