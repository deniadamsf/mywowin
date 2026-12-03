<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelDistributorSaosKecapSerangSeeder extends Seeder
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

        $judul = 'Distributor Saos & Kecap Manis Murah di Wilayah Serang';
        $slug = 'distributor-saos-dan-kecap-manis-murah-di-wilayah-serang';

        $fotoArtikel = [
            'foto_artikel/kuliner-khas-serang-rabeg-sate-bandeng-saos-kecap-wowin.jpg',
            'foto_artikel/saos-sambal-cabe-tani-dan-raja-tomat-racikan-bakso.jpg',
            'foto_artikel/aplikasi-kuliner-saos-dan-kecap-manis-wilayah-serang.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Keberadaan mitra distributor saos & kecap manis murah di wilayah serang yang profesional dan berkesinambungan merupakan kunci sukses operasional bagi para pengusaha kuliner di Kota maupun Kabupaten Serang. Sebagai ibu kota Provinsi Banten sekaligus simpul jalur logistik utama Jawa-Sumatera, Serang memiliki ekosistem kuliner dan industri boga yang berkembang sangat pesat. Mulai dari kelezatan kuliner tradisional seperti Sate Bandeng bakar tanpa duri, Rabeg daging kambing berkuah pekat rempah manis gurih, gerem asem, hingga ribuan depot bakso, mie ayam, rumah makan seafood Anyer, serta katering prasmanan karyawan kawasan industri Cikande dan Kragilan.</p>

<p>Karakter masakan khas Banten sangat mengandalkan perpaduan bumbu cair yang pekat: kecap manis dengan kedalaman rasa karamel alami untuk marinasi dan olahan daging, serta saos sambal dan saos tomat yang segar menggigit untuk kuah bakso dan cocolan gorengan. Membeli bumbu secara eceran botol kecil di warung kelontong menimbulkan pembengkakan Harga Pokok Penjualan (HPP) yang merugikan. Pengusaha kuliner lokal membutuhkan rantai pasok langsung yang mampu memasok paket kombo kecap jerigen komersial dan saos bal-balan dengan harga produsen tangan pertama.</p>

<p>Merespons tingginya kebutuhan pasokan bumbu tersebut, <strong>PT Wowin Purnomo Putera</strong> melalui platform <strong>My Wowin</strong> hadir sebagai jaringan pasokan terpercaya distributor saos & kecap manis murah di wilayah serang dan sekitarnya. Seluruh varian produk kami mengantongi izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan sertifikasi <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjamin higienitas, konsistensi rasa, serta legalitas keamanan pangan yang teruji.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Distribusi Serang Banten (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-distributor-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keunggulan Memilih Distributor Saos & Kecap Manis Murah di Wilayah Serang</a></li>
        <li><a href="#katalog-produk-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Katalog Produk Kombo Bumbu Unggulan Wowin Food untuk Kuliner Banten</a></li>
        <li><a href="#tabel-komparasi-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Komparasi: Pasokan Distributor Resmi Wowin vs Beli Eceran Pasar Serang</a></li>
        <li><a href="#cakupan-area-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Cakupan Wilayah Distribusi di Kota dan Kabupaten Serang</a></li>
        <li><a href="#skema-pemesanan-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Skema Pemesanan Grosir dan Program Kemitraan Resto Serang</a></li>
        <li><a href="#faq-distributor-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Tanya Jawab Pasokan Saos & Kecap di Serang (FAQ)</a></li>
        <li><a href="#kesimpulan-kontak-serang" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Kontak Pemesanan Distributor Resmi Serang Banten</a></li>
    </ul>
</div>

<h2 id="keunggulan-distributor-serang">Keunggulan Memilih Distributor Saos & Kecap Manis Murah di Wilayah Serang</h2>

<p>Bermitra langsung dengan jaringan distributor resmi Wowin Food memberikan keuntungan struktural yang memperkuat daya saing bisnis rumah makan dan katering Anda:</p>

<ul>
    <li><strong>Harga Tangan Pertama Pabrik (HPP Bumbu Terpangkas 20% - 35%):</strong> Pasokan disalurkan langsung tanpa melalui rantai perantara sub-agen berlapis, sehingga pengeluaran modal belanja bumbu cair harian menjadi jauh lebih hemat dan terkontrol.</li>
    <li><strong>Sinergi Rasa Sempurna di Meja Makan:</strong> Kecap manis kental legit Wowin berpadu serasi dengan pedas segarnya Saos Sambal Cabe Tani dan asam manis alami Saos Raja Tomat. Kombinasi ini sangat disukai pelanggan bakso, soto, mie ayam, dan aneka masakan bakar.</li>
    <li><strong>Kekuatan Glazur & Tahan Panas Tinggi:</strong> Karamelisasi nira kelapa murni pada Kecap Wowin melekat erat pada daging Sate Bandeng bakar dan kuah Rabeg Banten, tanpa menimbulkan rasa pahit arang atau kerak gosong saat dimasak lama.</li>
    <li><strong>Pasokan Terjadwal Bebas Putus Stok:</strong> Pengiriman rutin menjaga kelancaran stok bumbu dapur Anda, terutama saat lonjakan pesanan katering pabrik di hari kerja atau membludaknya wisatawan akhir pekan di Serang dan Anyer.</li>
    <li><strong>Jaminan Mutu Terstandarisasi:</strong> Produk diproduksi secara modern dengan pengawasan laboratorium ketat, memastikan setiap jerigen dan botol memiliki rasa, aroma, dan warna yang konsisten dari waktu ke waktu.</li>
</ul>

<h2 id="katalog-produk-serang">Katalog Produk Kombo Bumbu Unggulan Wowin Food untuk Kuliner Banten</h2>

<p>PT Wowin Purnomo Putera menyediakan ragam kemasan komersial dan meja saji yang fleksibel disesuaikan dengan kebutuhan operasional usaha kuliner di Serang:</p>

<h3 id="kecap-jerigen-resto">1. Kecap Manis Wowin Jerigen Komersial 6,2 Kg & 26 Kg</h3>
<p>Pilihan utama bagi dapur resto olahan daging, katering prasmanan industri, depot sate, dan warung nasi goreng wajan besar. Praktis dituang, tidak mudah tumpah, dan menawarkan efisiensi biaya tertinggi per kilogram. Temukan produk ini pada katalog <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> serta kemasan industri jumbo <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h3 id="saos-cabe-tani">2. Saos Sambal Cabe Tani: Pedas Alami Warna Merah Menggoda</h3>
<p>Dibuat dari cabai merah pilihan berpadu aroma bawang putih sedap. Saos Cabe Tani menghasilkan warna merah cerah yang menarik serta kekentalan pas yang langsung larut sempurna dalam kuah bakso panas tanpa menggumpal. Tersedia dalam kemasan bantal ekonomis <a href="/products/40" class="text-emerald-600 font-bold hover:underline">Saos Cabe Tani Ball 600 gram</a> dan kemasan meja saji <a href="/products/42" class="text-emerald-600 font-bold hover:underline">Saos Cabe Tani Botol 500 ml</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/saos-sambal-cabe-tani-dan-raja-tomat-racikan-bakso.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="saos-raja-tomat">3. Saos Raja Tomat: Asam Manis Penyeimbang Rasa Gurih</h3>
<p>Diformulasikan dari konsentrat tomat pilihan yang menyegarkan, Saos Raja Tomat menjadi pelengkap ideal untuk menetralisir lemak kaldu daging serta menjadi bumbu cocolan aneka camilan gorengan khas Serang. Tersedia pilihan kemasan bantal <a href="/products/36" class="text-emerald-600 font-bold hover:underline">Saos Raja Tomat Ball 660 ml</a> dan botol saji <a href="/products/37" class="text-emerald-600 font-bold hover:underline">Saos Raja Tomat Botol 500 ml</a>.</p>

<h3 id="kecap-pouch-himalaya">4. Kecap Manis Wowin Pouch 600g (Garam Himalaya Alami)</h3>
<p>Kemasan isi ulang tebal berpenutup putar higienis yang diperkaya mineral mikro garam pink Himalaya alami. Sangat cocok untuk isi ulang botol meja makan warung bakso dan konsumsi dapur resto keluarga. Cek detailnya di <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a>.</p>

<h2 id="tabel-komparasi-serang">Tabel Komparasi: Pasokan Distributor Resmi Wowin vs Beli Eceran Pasar Serang</h2>

<p>Berikut evaluasi komparatif antara bermitra pasokan bumbu langsung distributor dengan kebiasaan membeli eceran di pasar tradisional Serang:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Suplai</th>
                <th class="py-3 px-4">Distributor Resmi Wowin Food Serang</th>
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
                <td class="py-3 px-4 font-semibold text-gray-800">Kemudahan Paket Kombo</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Bisa gabung Kecap Manis + Saos Sambal + Saos Tomat</td>
                <td class="py-3 px-4 text-gray-600">Terbatas pada varian stok toko yang ada</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kekuatan Glazur Bakaran</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Kental pekat karamel alami, warna mengkilap menggoda</td>
                <td class="py-3 px-4 text-gray-600">Kecap encer pemanis buatan cepat hangus pahit</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Layanan Antar ke Lokasi Dapur</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Diantar terjadwal oleh armada logistik resmi</td>
                <td class="py-3 px-4 text-gray-600">Harus belanja fisik, antre pasar, dan angkut mandiri</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Faktur Usaha & Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Faktur resmi produsen, izin BPOM & Halal lengkap</td>
                <td class="py-3 px-4 text-gray-600">Nota manual tanpa garansi resmi produsen</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="cakupan-area-serang">Cakupan Wilayah Distribusi di Kota dan Kabupaten Serang</h2>

<p>Layanan distribusi bumbu komprehensif kami menjangkau seluruh sentra kuliner, pemukiman, dan kawasan industri di Serang Raya:</p>

<ul>
    <li><strong>Kota Serang (Pusat Kuliner & Niaga):</strong> Menjangkau seluruh kecamatan (Kecamatan Serang, Cipocok Jaya, Curug, Kasemen, Taktakan, dan Walantaka). Melayani sentra kuliner Pasar Lama, warung sate bandeng, resto keluarga, dan kafe modern.</li>
    <li><strong>Kawasan Industri Banten (Cikande, Kragilan, Kibin):</strong> Pasokan bumbu partai besar untuk dapur katering karyawan pabrik, kantin industri, dan pengusaha kuliner di sepanjang koridor arteri Jakarta-Merak.</li>
    <li><strong>Kabupaten Serang Timur & Tengah (Ciruas, Petir, Cikeusal, Kopo, Jawilan):</strong> Pengiriman rutin ke sentra katering hajatan pedesaan, depot mie ayam, dan toko sembako grosir.</li>
    <li><strong>Kabupaten Serang Barat & Kawasan Pesisir (Kramatwatu, Bojonegara, Anyer, Cinangka, Mancak):</strong> Menyuplai bumbu kecap bakaran dan saos cocolan bagi rumah makan seafood pantai Anyer, hotel resor, dan depot makan pelabuhan.</li>
    <li><strong>Kabupaten Serang Selatan (Baros, Padarincang, Ciomas, Pabuaran):</strong> Pasokan bagi rumah makan khas Sunda, sentra peternakan, dan warung bakso jalur wisata pegunungan.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/aplikasi-kuliner-saos-dan-kecap-manis-wilayah-serang.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="skema-pemesanan-serang">Skema Pemesanan Grosir dan Program Kemitraan Resto Serang</h2>

<p>Kami mempermudah proses pemesanan bumbu kombo bagi para pegiat bisnis kuliner di Serang melalui 3 opsi transaksi responsif:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Konsultasi & Order via WhatsApp Sales Banten:</strong> Hubungi admin pemasaran perwakilan Serang untuk mendiskusikan kebutuhan tonase dapur resto Anda, mengajukan sampel produk gratis (*free cooking sample*), dan memperoleh simulasi harga grosir terbaik.</li>
    <li><strong>Pemesanan Mandiri via Website My Wowin:</strong> Kunjungi portal resmi <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Produk My Wowin</a>, tentukan jumlah jerigen kecap dan kartonan saos yang diperlukan, lalu nikmati sistem pembayaran aman dan kalkulasi ongkir hemat otomatis.</li>
    <li><strong>Pendaftaran Akun Kemitraan Horeka:</strong> Daftarkan entitas bisnis kuliner Anda di laman <a href="/register" class="text-emerald-600 font-bold hover:underline">Registrasi Akun Kemitraan</a> guna mengunci harga grosir pabrik jangka panjang dan memperoleh fasilitas prioritas pengiriman armada.</li>
</ol>

<h2 id="faq-distributor-serang">Tanya Jawab Pasokan Saos & Kecap di Serang (FAQ)</h2>

<h3>Berapa minimal pemesanan untuk mendapatkan harga distributor di Serang?</h3>
<p>Untuk rute pengiriman armada lokal Kota Serang, Cikande, dan Ciruas, pembelian grosir dapat dimulai dari 2 jerigen 6,2 kg atau gabungan 1 jerigen kecap dan 2 karton saos. Untuk agen grosir sembako dengan pembelian volume palet, tersedia potongan harga khusus berjenjang.</p>

<h3>Apakah kecap manis Wowin cocok untuk masakan khas Serang seperti Rabeg dan Sate Bandeng?</h3>
<p>Sangat cocok. Karakter Kecap Manis Wowin memiliki manis karamel alami yang tebal dan gurih seimbang, meresap sempurna ke dalam serat daging kambing Rabeg tanpa rasa asam fermentasi, serta memberikan kilau keemasan mengkilap yang tahan api saat memanggang Sate Bandeng.</p>

<h3>Bagaimana jika terjadi kerusakan kemasan atau kebocoran saos saat pengiriman?</h3>
<p>Setiap pengiriman armada Wowin Logistics dilindungi garansi retur 100%. Apabila ditemukan segel bocor atau kemasan rusak saat serah terima, kami akan langsung mengganti produk baru tanpa memungut biaya tambahan apapun.</p>

<h2 id="kesimpulan-kontak-serang">Kesimpulan & Kontak Pemesanan Distributor Resmi Serang Banten</h2>

<p>Menjalin kerja sama dengan distributor saos & kecap manis murah di wilayah serang resmi dari PT Wowin Purnomo Putera adalah solusi efisiensi bumbu paling menguntungkan bagi para pengusaha kuliner di Banten. Harmoni cita rasa manis gurih karamel alami Kecap Wowin, pedas segarnya Saos Sambal Cabe Tani, serta jaminan mutu BPOM dan Halal MUI siap mengawal dapur usaha Anda berkembang semakin sukses dan menguntungkan.</p>

<p>Simak juga wawasan bumbu komersial kami lainnya pada artikel <a href="/artikels/supplier-saos-sambal-dan-tomat-pedagang-bakso" class="text-emerald-600 font-bold hover:underline">supplier saos sambal dan tomat pedagang bakso</a> serta panduan efisiensi dapur pada ulasan <a href="/artikels/kecap-manis-jerigen-6-kg-murah-katering-resto" class="text-emerald-600 font-bold hover:underline">kecap manis jerigen 6 kg murah katering resto</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Amankan Pasokan Saos & Kecap Manis Murah Serang Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan paket harga distributor tangan pertama langsung dari pabrik, sampel tester gratis untuk dapur resto Anda, dan pengiriman aman terjadwal ke seluruh wilayah Serang dan sekitarnya.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20layanan%20distributor%20saos%20dan%20kecap%20manis%20murah%20di%20wilayah%20Serang" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales Area Serang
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
