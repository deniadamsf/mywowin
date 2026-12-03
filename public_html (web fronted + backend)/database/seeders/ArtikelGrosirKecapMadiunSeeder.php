<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelGrosirKecapMadiunSeeder extends Seeder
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

        $judul = 'Grosir Kecap Manis Jerigen di Madiun Harga Produsen';
        $slug = 'grosir-kecap-manis-jerigen-di-madiun-harga-produsen';

        $fotoArtikel = [
            'foto_artikel/kuliner-khas-madiun-sate-bumbu-kecap-manis-jerigen-wowin.jpg',
            'foto_artikel/kecap-manis-jerigen-6-kg-dapur-masak-katering.jpg',
            'foto_artikel/supplier-kecap-manis-jerigen-murah-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Mendapatkan akses grosir kecap manis jerigen di madiun harga produsen adalah strategi bisnis paling efektif bagi para pengusaha kuliner di Kota maupun Kabupaten Madiun yang ingin meningkatkan profitabilitas dapur tanpa menurunkan standar cita rasa hidangan. Madiun yang dikenal sebagai kota transit strategis di wilayah barat Jawa Timur memiliki denyut industri kuliner yang amat dinamis, mulai dari sentra Pecel Madiun legendaris, warung sate kambing dan ayam bakar, depot mie ayam dan bakso, hingga industri katering prasmanan hajatan di kawasan Caruban dan sekitarnya.</p>

<p>Dalam operasional dapur komersial berskala besar, kecap manis bukan sekadar bumbu pelengkap meja, melainkan pilar utama penentu kelezatan racikan marinasi daging, kuah tumisan bumbu pekat, serta karamelisasi bakaran. Tingginya intensitas pemakaian harian membuat pembelian kecap kemasan botol retail di pasar menjadi sangat boros dan merepotkan. Pengusaha kuliner membutuhkan suplai berformat jerigen besar yang kokoh, praktis dituang, dan yang paling utama: berharga tangan pertama langsung dari pabrik.</p>

<p>Menjawab kebutuhan tersebut, <strong>PT Wowin Purnomo Putera</strong> sebagai pabrik kecap dan bumbu masak modern yang berbasis di Jawa Timur hadir melayani kebutuhan grosir kecap manis jerigen di madiun harga produsen melalui platform resmi <strong>My Wowin</strong>. Seluruh lini produk kami terjamin aman dan higienis dengan nomor izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta bersertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, memberikan ketenangan total bagi konsumen dan pemilik resto.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Grosir Kecap Madiun (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-grosir-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keunggulan Grosir Kecap Manis Jerigen di Madiun Harga Produsen untuk Usaha Kuliner</a></li>
        <li><a href="#katalog-jerigen-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Pilihan Kemasan Jerigen Komersial dan Bumbu Dapur Andalan Madiun</a></li>
        <li><a href="#tabel-komparasi-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Komparasi: Grosir Pabrik Wowin vs Beli Eceran Toko Kelontong Madiun</a></li>
        <li><a href="#cakupan-area-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Cakupan Wilayah Pengiriman Grosir di Kota dan Kabupaten Madiun</a></li>
        <li><a href="#cara-pesan-kemitraan-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Panduan Cara Pesan Grosir dan Skema Kemitraan Horeka di Madiun</a></li>
        <li><a href="#faq-grosir-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Tanya Jawab Seputar Pasokan Kecap Manis di Madiun (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-madiun" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Kontak Pemesanan Grosir Resmi Madiun</a></li>
    </ul>
</div>

<h2 id="keunggulan-grosir-madiun">Keunggulan Grosir Kecap Manis Jerigen di Madiun Harga Produsen untuk Usaha Kuliner</h2>

<p>Bermitra langsung dengan produsen bumbu memberikan berbagai keistimewaan kompetitif yang tidak bisa Anda peroleh saat bertransaksi lewat jalur perantara biasa. Berikut sederet manfaat nyata yang dirasakan oleh mitra kuliner kami di Madiun:</p>

<ul>
    <li><strong>Harga Pabrik Tangan Pertama (HPP Terpangkas Nyata):</strong> Karena produk dikirim langsung dari fasilitas produksi PT Wowin Purnomo Putera di Jawa Timur, Anda terbebas dari margin berlapis agen perantara, sub-distributor, maupun toko retail. HPP bumbu cair dapur dapat ditekan hingga 25% s/d 35%.</li>
    <li><strong>Kekentalan Pekat & Warna Hitam Alami:</strong> Dibuat melalui proses karamelisasi gula kelapa pilihan serta sari kedelai moromi tradisional. Hasilnya adalah tekstur kental yang menempel kuat pada serat daging ayam, iga, dan sate kambing tanpa perlu penambahan pengental berlebih.</li>
    <li><strong>Tahan Panas Wajan & Bara Arang (Bebas Pahit):</strong> Karamel gula alami Wowin memiliki titik bakar yang stabil, sehingga saat dibakar di atas arang batok atau ditumis pada wajan wajan api besar (*high pressure stove*), bumbu tidak cepat berkerak hitam pahit melainkan mengeluarkan aroma karamel harum yang menggugah selera.</li>
    <li><strong>Kedekatan Lokasi Pabrik (Logistik Cepat & Segar):</strong> Pabrik kami berlokasi di Trenggalek - Jawa Timur, tepat bertetangga dengan karesidenan Madiun. Jarak tempuh yang dekat menjamin pengiriman cepat, stok produk selalu *fresh batch* dari lini produksi, serta ongkos kirim yang sangat bersahabat.</li>
    <li><strong>Stabilitas Pasokan Dapur Terjamin:</strong> Tidak ada lagi risiko kehabisan bahan baku di tengah ramainya orderan katering akhir pekan atau lonjakan pembeli saat musim mudik dan liburan kota Madiun.</li>
</ul>

<h2 id="katalog-jerigen-madiun">Pilihan Kemasan Jerigen Komersial dan Bumbu Dapur Andalan Madiun</h2>

<p>Kami memahami bahwa setiap skala usaha kuliner memiliki kapasitas dapur dan ritme pemakaian bumbu yang berbeda. Oleh karena itu, Wowin Food menyediakan pilihan kemasan jerigen industri dan bumbu pendukung yang tepat guna:</p>

<h3 id="varian-jerigen-6kg">1. Kecap Manis Wowin Jerigen 6,2 Kg (Format Paling Favorit Depot & Resto)</h3>
<p>Kemasan jerigen jinjing 6,2 kg adalah primadona bagi depot sate kambing, warung makan tenda, resto keluarga, dan katering harian di Madiun. Desain jerigen kokoh dengan gagang ergonomis memudahkan koki menuang bumbu ke wadah saji maupun langsung ke wajan masak. Dapatkan harga hemat langsung pada katalog resmi <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a>.</p>

<h3 id="varian-jerigen-26kg">2. Kecap Manis Wowin Jerigen Jumbo 26 Kg (Solusi Usaha Skala Industri & Katering Besar)</h3>
<p>Bagi produsen olahan daging, pabrik kerupuk kecap, dapur katering pernikahan massal, dan pedagang grosir sembako di Madiun Raya, jerigen drum jumbo 26 kg menawarkan efisiensi biaya tertinggi per kilogram. Kemasan bersegel rapat ini menjaga stabilitas kualitas kecap dalam jangka panjang. Cek spesifikasi pada laman <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/kecap-manis-jerigen-6-kg-dapur-masak-katering.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="varian-pouch-dan-saos">3. Kecap Pouch 600g Garam Himalaya & Aneka Saos Pendamping</h3>
<p>Untuk melengkapi kebutuhan botol meja pelanggan di warung bakso dan mie ayam Madiun, kami juga menyediakan kemasan isi ulang praktis <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a> berformula garam himalaya alami, serta bumbu pedas pendamping seperti <a href="/products/40" class="text-emerald-600 font-bold hover:underline">Saos Sambal Cabe Tani Jerigen</a> dan <a href="/products/36" class="text-emerald-600 font-bold hover:underline">Saos Raja Tomat</a> yang segar alami.</p>

<h2 id="tabel-komparasi-madiun">Tabel Komparasi: Grosir Pabrik Wowin vs Beli Eceran Toko Kelontong Madiun</h2>

<p>Berikut perbandingan mendasar antara belanja eceran harian di pasar tradisional dengan berlangganan grosir langsung pabrik Wowin Food:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Layanan</th>
                <th class="py-3 px-4">Grosir Resmi Pabrik Wowin Food</th>
                <th class="py-3 px-4">Beli Eceran di Pasar / Toko Kelontong</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Tingkat Harga Satuan</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Harga Pabrik Tangan Pertama (HPP Minimum)</td>
                <td class="py-3 px-4 text-gray-600">Harga Retail (Tertumpuk Margin Sub-Agen)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Konsistensi Rasa & Formula</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Pasti sama & seragam dari uji lab ketat</td>
                <td class="py-3 px-4 text-gray-600">Beresiko beda batch atau ganti merk mendadak</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kekuatan Glazur Bakaran</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Kental pekat karamel alami, warna cokelat hitam mengkilap</td>
                <td class="py-3 px-4 text-gray-600">Sering kali encer dan cepat mengering kusam</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Fasilitas Pengiriman Dapur</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Diantar terjadwal langsung ke lokasi usaha Anda</td>
                <td class="py-3 px-4 text-gray-600">Pemilik resto harus belanja dan angkut mandiri</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Faktur Usaha & Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Invoice resmi produsen, izin BPOM & Halal lengkap</td>
                <td class="py-3 px-4 text-gray-600">Nota manual tanpa garansi resmi produsen</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="cakupan-area-madiun">Cakupan Wilayah Pengiriman Grosir di Kota dan Kabupaten Madiun</h2>

<p>Didukung armada distribusi logistik terintegrasi di kawasan barat Jawa Timur, layanan pemesanan grosir kami menjangkau seluruh sentra kuliner dan perdagangan di Madiun:</p>

<ul>
    <li><strong>Kota Madiun (Pusat Kuliner & Wisata):</strong> Meliputi seluruh wilayah Kecamatan Kartoharjo, Manguharjo, dan Taman. Kami melayani pasokan harian bagi warung pecel legendaris di sepanjang Jalan Pahlawan dan Cokroaminoto, depot sate, katering kantor, serta kafe resto modern.</li>
    <li><strong>Caruban & Mejayan (Pusat Pemerintahan Kab. Madiun):</strong> Rute pengiriman cepat untuk katering prasmanan kedinasan, sentra kuliner Caruban, warung bakso dan mie ayam di sepanjang jalur arteri Surabaya-Madiun.</li>
    <li><strong>Madiun Bagian Barat (Jiwan & Sawahan):</strong> Pengiriman terjadwal bagi pelaku usaha kuliner di perbatasan Magetan, depot makan pedesaan, dan toko sembako grosir.</li>
    <li><strong>Madiun Bagian Selatan (Geger, Dolopo, Dagangan, Kebonsari):</strong> Suplai rutin ke sentra peternakan, depot olahan sate kambing, dan pengusaha kuliner hajatan perbatasan Ponorogo.</li>
    <li><strong>Madiun Bagian Timur & Utara (Wungu, Kare, Balerejo, Saradan, Pilangkenceng):</strong> Menjangkau rumah makan wisata alam lereng Wilis, rest area, dan warung makan jalur utama hutan Saradan.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/supplier-kecap-manis-jerigen-murah-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="cara-pesan-kemitraan-madiun">Panduan Cara Pesan Grosir dan Skema Kemitraan Horeka di Madiun</h2>

<p>Untuk mengamankan pasokan bumbu dapur Anda dengan skema grosir kecap manis jerigen di madiun harga produsen, kami menghadirkan 3 opsi pemesanan fleksibel:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Layanan WhatsApp Sales Area Madiun:</strong> Konsultasikan tonase pemakaian bulanan depot Anda, minta sampel produk cuma-cuma (*free cooking sample*), dan dapatkan skema penawaran harga pabrik terbaik sesuai kapasitas order Anda.</li>
    <li><strong>Order Digital Mandiri di Website My Wowin:</strong> Buka portal <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Produk My Wowin</a>, pilih jerigen 6,2 kg atau 26 kg, masukkan kuantiti yang dibutuhkan, dan nikmati kalkulasi ongkir hemat otomatis.</li>
    <li><strong>Registrasi Akun Kemitraan Bisnis (Horeka):</strong> Segera daftarkan nama usaha Anda di laman <a href="/register" class="text-emerald-600 font-bold hover:underline">Pendaftaran Akun Kemitraan</a> untuk mengunci status mitra tetap dengan prioritas pengiriman armada pabrik serta harga grosir terkunci jangka panjang.</li>
</ol>

<h2 id="faq-grosir-madiun">Tanya Jawab Seputar Pasokan Kecap Manis di Madiun (FAQ)</h2>

<h3>Berapa minimal order untuk mendapatkan harga grosir pabrik di Madiun?</h3>
<p>Untuk pengiriman armada langsung di area Kota Madiun, Caruban, dan sekitarnya, pembelian grosir dapat dimulai dari 2 jerigen 6,2 kg atau 1 jerigen drum 26 kg. Untuk agen sembako dan distributor wilayah yang memesan skala palet kartonan, kami sediakan potongan harga khusus berjenjang.</p>

<h3>Apakah kecap manis Wowin jerigen tahan terhadap suhu tinggi panggangan sate?</h3>
<p>Sangat tahan. Kecap Manis Wowin diformulasikan dari karamel gula kelapa murni tanpa pemanis buatan berlebih, sehingga saat terkena bara arang sate panas tidak cepat menjadi kerak arang pahit, melainkan membentuk lapisan karamel cokelat gelap mengkilap dengan aroma harum gurih menggoda.</p>

<h3>Bagaimana kebijakan jaminan keamanan jika kemasan jerigen rusak dalam perjalanan?</h3>
<p>Setiap pengiriman dari pabrik kami dilindungi garansi pergantian barang 100%. Jika ditemukan kebocoran segel tutup atau kerusakan jerigen akibat penanganan logistik, tim kami akan segera menukar jerigen baru tanpa biaya tambahan.</p>

<h2 id="kesimpulan-dan-kontak-madiun">Kesimpulan & Kontak Pemesanan Grosir Resmi Madiun</h2>

<p>Memanfaatkan layanan grosir kecap manis jerigen di madiun harga produsen langsung dari PT Wowin Purnomo Putera adalah langkah cerdas untuk mendongkrak margin keuntungan bisnis kuliner Anda di kota gadis ini. Kualitas bumbu terstandarisasi, viskositas kental pekat, izin resmi BPOM dan Halal MUI, serta kepastian suplai tangan pertama dari pabrik Jawa Timur siap mendukung kesuksesan dapur usaha Anda berkembang lebih pesat.</p>

<p>Pelajari pula wawasan bisnis bumbu dapur regional kami pada artikel <a href="/artikels/supplier-kecap-manis-dan-saos-murah-di-wilayah-kediri" class="text-emerald-600 font-bold hover:underline">supplier kecap manis dan saos murah di wilayah Kediri</a> serta ulasan kuliner bakaran pada ulasan <a href="/artikels/rekomendasi-merk-kecap-manis-yang-bagus-untuk-sate" class="text-emerald-600 font-bold hover:underline">rekomendasi merk kecap manis yang bagus untuk sate</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Amankan Pasokan Grosir Jerigen Kecap Manis Madiun Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan harga grosir tangan pertama langsung dari pabrik Jawa Timur, sampel tester gratis untuk dapur resto Anda, dan pengiriman aman terjadwal ke seluruh Kota & Kabupaten Madiun.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20layanan%20grosir%20kecap%20manis%20jerigen%20di%20Madiun%20harga%20produsen" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales Area Madiun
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
