<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelSupplierKecapSaosKediriSeeder extends Seeder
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

        $judul = 'Supplier Kecap Manis dan Saos Murah di Wilayah Kediri';
        $slug = 'supplier-kecap-manis-dan-saos-murah-di-wilayah-kediri';

        $fotoArtikel = [
            'foto_artikel/cover-supplier-kecap-manis-dan-saos-murah-di-wilayah-kediri.jpg',
            'foto_artikel/gudang-suplai-kecap-manis-dan-saos-wilayah-kediri.jpg',
            'foto_artikel/kuliner-bakso-tahu-takwa-bumbu-kecap-saos-kediri.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menemukan supplier kecap manis dan saos murah di wilayah kediri yang mampu menjamin stabilitas pasokan serta harga pabrik tangan pertama adalah kunci keberhasilan bagi ratusan pedagang kuliner di Kota maupun Kabupaten Kediri. Kawasan Kediri Raya dikenal luas sebagai sentra gastronomi Jawa Timur dengan aneka hidangan ikonik seperti Tahu Takwa, Tahu Pong, Soto Kediri kuah santan gurih, Bakso Sapi, Mie Ayam, Sate Kambing, hingga kuliner malam nasi goreng arang.</p>

<p>Dalam operasional dapur komersial, kecap manis dan saos sambal/tomat adalah dua bumbu cair utama yang paling cepat habis terpakai. Jika pemilik usaha harus membeli bumbu secara eceran dari toko perantara dengan harga retail pasar yang fluktuatif, Harga Pokok Penjualan (HPP) per porsi makanan akan membengkak drastis. Belum lagi risiko ketidakkonsistenan rasa akibat berganti-ganti merek bumbu yang tidak terstandarisasi.</p>

<p>Sebagai produsen bumbu terpercaya yang berbasis di Trenggalek—wilayah tetangga yang berbatasan langsung dengan Kediri—<strong>PT Wowin Purnomo Putera</strong> melalui platform <strong>My Wowin</strong> hadir sebagai mitra pasokan utama. Seluruh lini produk kecap manis, saos sambal Cabe Tani, dan saos Raja Tomat kami telah resmi berizin <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan bersertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, menjamin legalitas, keamanan pangan, dan kehalalan bagi konsumen.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Suplai Bumbu Kediri (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#keunggulan-supplier-kediri" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Keuntungan Bermitra dengan Supplier Kecap Manis dan Saos Murah di Wilayah Kediri</a></li>
        <li><a href="#katalog-produk-kediri" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. Katalog Produk Komprehensif: Kecap Manis & Saos Unggulan Wowin Food</a></li>
        <li><a href="#tabel-komparasi-kediri" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Tabel Komparasi: Pasokan Langsung Pabrik vs Beli Eceran Toko Kelontong</a></li>
        <li><a href="#cakupan-area-kediri" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Cakupan Area Layanan Pengiriman di Kota & Kabupaten Kediri</a></li>
        <li><a href="#panduan-pemesanan-grosir" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Panduan Pemesanan Grosir dan Kemitraan Usaha Kuliner</a></li>
        <li><a href="#faq-suplai-kediri" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Populer Seputar Supplier Kecap & Saos di Kediri (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Kontak Pemesanan Resmi Area Kediri</a></li>
    </ul>
</div>

<h2 id="keunggulan-supplier-kediri">Keuntungan Bermitra dengan Supplier Kecap Manis dan Saos Murah di Wilayah Kediri</h2>

<p>Keberadaan kami sebagai supplier kecap manis dan saos murah di wilayah kediri memberikan kepastian suplai tanpa hambatan perantara. Karena lokasi pabrik yang sangat dekat, para pengusaha kuliner di Kediri menikmati sejumlah keunggulan istimewa:</p>

<ul>
    <li><strong>Jarak Dekat & Pengiriman Cepat (Same-Day / Next-Day Delivery):</strong> Kedekatan geografis Trenggalek-Kediri memungkinkan armada logistik kami mengirimkan pasokan dalam waktu singkat tanpa risiko keterlambatan bahan baku di dapur Anda.</li>
    <li><strong>Harga Pabrik Tangan Pertama Paling Kompetitif:</strong> Membeli paket kombo kecap dan saos langsung dari produsen memangkas margin grosir bertingkat hingga 25% s/d 35%, membuat HPP menu Anda jauh lebih hemat.</li>
    <li><strong>Sinergi Rasa Sempurna di Meja Makan:</strong> Kecap manis kental alami Wowin berpadu serasi dengan pedas segarnya Saos Cabe Tani dan asam manisnya Saos Raja Tomat, menciptakan racikan kuah bakso, soto, dan cocolan tahu takwa yang digemari pelanggan.</li>
    <li><strong>Kualitas Selalu Segar (*Fresh from Factory*):</strong> Barang dikirim langsung dari batch produksi terbaru dengan masa simpan paling panjang dan aroma bumbu yang masih sangat harum.</li>
    <li><strong>Pilihan Pembelian Paket Fleksibel:</strong> Anda dapat menggabungkan pesanan jerigen kecap, saos bantal kartonan, serta pouch garam himalaya dalam satu faktur pengiriman terpadu.</li>
</ul>

<h2 id="katalog-produk-kediri">Katalog Produk Komprehensif: Kecap Manis & Saos Unggulan Wowin Food</h2>

<p>PT Wowin Purnomo Putera menyediakan paket bumbu lengkap yang dirancang khusus untuk memenuhi kebutuhan meja saji dan proses masak dapur komersial Kediri:</p>

<h3 id="kecap-jerigen-resto">1. Kecap Manis Jerigen Komersial 6,2 Kg & 26 Kg</h3>
<p>Kecap manis kental pekat dengan aroma karamel gula kelapa murni dan fermentasi kedelai pilihan. Tahan terhadap panas wajan nasi goreng dan tidak mudah hangus saat dibakar di atas arang sate. Pilihan tersedia pada kemasan jinjing <a href="/products/16" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen 6,2 Kg</a> dan kemasan drum industri <a href="/products/17" class="text-emerald-600 font-bold hover:underline">Manis Wowin Jirigen Jumbo 26 Kg</a>.</p>

<h3 id="saos-cabe-tani">2. Saos Sambal Cabe Tani: Pedas Segar Menggigit</h3>
<p>Diformulasikan dari cabai merah segar dan bawang putih alami, menghasilkan saos dengan warna merah menyala yang menggugah selera dan viskositas yang mudah berbaur di kuah bakso panas tanpa menggumpal. Tersedia dalam kemasan bantal hemat <a href="/products/40" class="text-emerald-600 font-bold hover:underline">Saos Cabe Tani Ball 600 gram</a> dan kemasan botol meja saji <a href="/products/42" class="text-emerald-600 font-bold hover:underline">Saos Cabe Tani Botol 500 ml</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/gudang-suplai-kecap-manis-dan-saos-wilayah-kediri.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h3 id="saos-raja-tomat">3. Saos Raja Tomat: Asam Manis Penyeimbang Kaldu Daging</h3>
<p>Dibuat dari konsentrat pasta tomat berkualitas tinggi yang memberikan cita rasa asam manis lembut dan menyegarkan, sangat cocok sebagai penyeimbang lemak gurih kuah soto daging maupun pelengkap cocolan tahu pong goreng. Tersedia varian kemasan bantal <a href="/products/36" class="text-emerald-600 font-bold hover:underline">Saos Raja Tomat Ball 660 ml</a> dan botol saji <a href="/products/37" class="text-emerald-600 font-bold hover:underline">Saos Raja Tomat Botol 500 ml</a>.</p>

<h3 id="kecap-pouch-himalaya">4. Kecap Manis Wowin Pouch 600g (Garam Himalaya Alami)</h3>
<p>Inovasi kecap manis bergaram pink Himalaya murni kaya 84 mineral mikro. Sangat disukai oleh pengusaha katering sehat dan ibu rumah tangga yang mengutamakan cita rasa lezat sekaligus ramah kesehatan keluarga. Cek produk di <a href="/products/11" class="text-emerald-600 font-bold hover:underline">Kecap Manis Wowin Pouch 600g</a>.</p>

<h2 id="tabel-komparasi-kediri">Tabel Komparasi: Pasokan Langsung Pabrik vs Beli Eceran Toko Kelontong</h2>

<p>Berikut perbandingan efisiensi operasional antara berlangganan pasokan supplier resmi dibanding belanja mandiri ke pasar grosir umum:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Parameter Suplai</th>
                <th class="py-3 px-4">Supplier Resmi Wowin Food Kediri</th>
                <th class="py-3 px-4">Beli Eceran di Toko / Pasar Tradisional</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Skema Harga Produk</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Harga Grosir Pabrik Langsung (Hemat HPP)</td>
                <td class="py-3 px-4 text-gray-600">Harga Retail (+Margin Toko & Perantara)</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Pilihan Paket Kombo Bumbu</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Bisa gabung Kecap + Saos Sambal + Saos Tomat</td>
                <td class="py-3 px-4 text-gray-600">Terbatas pada stok yang tersedia di rak</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Jaminan Kestabilan Stok</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Terjamin kontinu dengan jadwal kirim rutin</td>
                <td class="py-3 px-4 text-gray-600">Sering kehabisan stok saat akhir pekan/hari libur</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Layanan Antar ke Alamat Dapur</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Diantar langsung armada resmi pabrik</td>
                <td class="py-3 px-4 text-gray-600">Harus belanja fisik, antre, dan angkut sendiri</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Garansi Produk & Legalitas</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">100% Asli, Izin Resmi BPOM & Halal MUI</td>
                <td class="py-3 px-4 text-gray-600">Tanpa faktur usaha resmi pabrik</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="cakupan-area-kediri">Cakupan Area Layanan Pengiriman di Kota & Kabupaten Kediri</h2>

<p>Jaringan armada distribusi Wowin Food melayani pengiriman terjadwal ke seluruh sentra kuliner dan kawasan niaga di Kediri Raya:</p>

<ul>
    <li><strong>Kota Kediri:</strong> Mencakup seluruh kecamatan (Kecamatan Kota, Mojoroto, dan Pesantren), termasuk kawasan kuliner Dhoho, Setono Gedong, dan pusat oleh-oleh Tahu Takwa.</li>
    <li><strong>Kecamatan Pare & Kampung Inggris:</strong> Suplai rutin harian bagi ratusan warung makan, depot mie, katering pelajar, dan kafe di kawasan Kampung Inggris Pare.</li>
    <li><strong>Kawasan Kediri Selatan & Barat:</strong> Meliputi Ngadiluwih, Kras, Kandat, Ringinrejo, Mojo, dan Semen dengan jadwal pengiriman berkala.</li>
    <li><strong>Kawasan Kediri Timur & Utara:</strong> Meliputi Gurah, Pagu, Gampengrejo, Papar, Purwoasri, Plemahan, Kunjang, Wates, dan Ngancar.</li>
    <li><strong>Daerah Perbatasan:</strong> Pengiriman dapat dikonsolidasikan dengan rute penyangga Tulungagung utara, Blitar barat, dan Nganjuk timur.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/kuliner-bakso-tahu-takwa-bumbu-kecap-saos-kediri.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="panduan-pemesanan-grosir">Panduan Pemesanan Grosir dan Kemitraan Usaha Kuliner</h2>

<p>Untuk memulai kerjasama suplai bumbu dengan kami, pemilik usaha dapat memilih kanal yang paling praktis:</p>

<ol class="space-y-2 text-sm text-gray-700 pl-4 list-decimal">
    <li><strong>Pemesanan Langsung via WhatsApp Sales Regional:</strong> Hubungi kontak customer care kami untuk konsultasi kebutuhan volume dapur, meminta sampel produk (*cooking test*), dan penawaran harga khusus partai besar.</li>
    <li><strong>Pemesanan Mandiri via Website My Wowin:</strong> Kunjungi <a href="/products" class="text-emerald-600 font-bold hover:underline">Katalog Produk My Wowin</a>, pilih varian kecap jerigen dan saos kartonan, lalu selesaikan pemesanan dengan kalkulasi ongkos kirim otomatis.</li>
    <li><strong>Pendaftaran Akun Kemitraan Bisnis:</strong> Daftarkan usaha Anda di menu <a href="/register" class="text-emerald-600 font-bold hover:underline">Registrasi Akun Kemitraan</a> untuk mengunci harga grosir pabrik dan mendapatkan prioritas jadwal pengiriman.</li>
</ol>

<h2 id="faq-suplai-kediri">Pertanyaan Populer Seputar Supplier Kecap & Saos di Kediri (FAQ)</h2>

<h3>Berapa minimal order untuk mendapatkan fasilitas pengiriman di Kediri?</h3>
<p>Untuk rute pengiriman armada lokal Kediri dan Pare, pemesanan dapat dimulai dari kombinasi 3 karton saos/kecap pouch atau 2 jerigen 6,2 kg. Untuk pesanan kuantitas besar, tersedia fasilitas bebas biaya pengiriman sesuai syarat dan ketentuan berlaku.</p>

<h3>Apakah saya bisa memesan sampel bumbu kecap dan saos terlebih dahulu?</h3>
<p>Tentu. Kami menyediakan paket sampel untuk pengujian rasa (*tester*) langsung di dapur Anda agar koki dapat memvalidasi kecocokan rasa bumbu pada menu soto, bakso, atau olahan tahu takwa.</p>

<h3>Bagaimana daya tahan simpan saos dan kecap Wowin di botol meja saji?</h3>
<p>Produk saos Cabe Tani dan kecap Wowin dirancang dengan stabilitas tinggi untuk iklim tropis, sehingga tetap segar, tidak berbusa, dan tidak berubah aroma selama pemakaian harian di botol meja warung.</p>

<h2 id="kesimpulan-dan-kontak">Kesimpulan & Kontak Pemesanan Resmi Area Kediri</h2>

<p>Memilih PT Wowin Purnomo Putera sebagai supplier kecap manis dan saos murah di wilayah kediri adalah langkah strategis terbaik untuk meningkatkan margin profit usaha kuliner Anda tanpa mengorbankan kualitas cita rasa. Didukung legalitas resmi BPOM RI, sertifikasi Halal MUI, dan jarak pengiriman pabrik yang sangat dekat, kami siap menjadi sahabat setia kesuksesan dapur Anda.</p>

<p>Simak juga panduan operasional bumbu kuliner kami lainnya pada ulasan <a href="/artikels/supplier-saos-sambal-dan-tomat-untuk-pedagang-bakso" class="text-emerald-600 font-bold hover:underline">supplier saos sambal dan tomat untuk pedagang bakso</a> serta rekomendasi bumbu kuah pada artikel <a href="/artikels/rekomendasi-kecap-manis-untuk-usaha-bakso-mie-ayam" class="text-emerald-600 font-bold hover:underline">rekomendasi kecap manis untuk usaha bakso & mie ayam</a>.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Amankan Pasokan Kecap & Saos Murah Kediri Sekarang!</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan harga grosir pabrik tangan pertama, sampel produk gratis untuk usaha Anda, dan layanan pengiriman cepat ke seluruh wilayah Kota & Kabupaten Kediri.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20tertarik%20dengan%20layanan%20supplier%20kecap%20manis%20dan%20saos%20murah%20di%20wilayah%20Kediri" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Sales Area Kediri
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
