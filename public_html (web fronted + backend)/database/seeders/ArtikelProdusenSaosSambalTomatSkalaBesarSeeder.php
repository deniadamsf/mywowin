<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelProdusenSaosSambalTomatSkalaBesarSeeder extends Seeder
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

        $judul = 'Produsen Saos Sambal & Tomat Skala Besar di Indonesia';
        $slug = 'produsen-saos-sambal-tomat-skala-besar-di-indonesia';

        $fotoArtikel = [
            'foto_artikel/cover-produsen-saos-sambal-tomat-skala-besar-indonesia.jpg',
            'foto_artikel/varian-produk-saos-sambal-cabe-tani-raja-tomat-wowin.jpg',
            'foto_artikel/aplikasi-kuliner-horeca-saos-sambal-tomat-skala-besar.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Bermitra langsung dengan produsen saos sambal &amp; tomat skala besar di Indonesia merupakan langkah strategis bagi distributor sembako, jaringan waralaba kuliner cepat saji (fast food), pengelola katering korporasi, hingga pedagang bakso, mi ayam, dan gorengan yang membutuhkan kepastian stok serta harga modal tangan pertama. Sebagai salah satu komoditas pelengkap hidangan dengan tingkat perputaran paling cepat (fast-moving consumer goods) di pasar nusantara, kualitas tekstur, kejernihan warna, dan konsistensi rasa pedas-segar menjadi penentu utama loyalitas pelanggan.</p>

<p>Menjawab tingginya permintaan pasar nasional, PT Wowin Purnomo Putera yang berbasis di Trenggalek, Jawa Timur, mengoperasikan fasilitas manufaktur bumbu dan kondimen modern berkapasitas masif. Melalui dua lini andalannya, yaitu Saos Sambal Cabe Tani dan Saos Raja Tomat, perusahaan menghadirkan produk berkualitas tinggi yang telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta bersertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>. Seluruh proses pengolahan menggunakan bahan baku pilihan dengan pengawasan laboratorium kendali mutu yang ketat, menjamin setiap botol yang tiba di tangan mitra usaha memiliki standar higienitas dan cita rasa terbaik.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Panduan Suplai Kondimen Grosir &amp; Industri Kuliner (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#peran-penting-produsen-skala-besar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Memilih Produsen Saos Sambal &amp; Tomat Skala Besar di Indonesia Sangat Penting?</a></li>
        <li><a href="#enam-keunggulan-pabrik-wowin-food" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 6 Keunggulan Manufaktur PT Wowin Purnomo Putera dalam Produksi Kondimen</a></li>
        <li><a href="#katalog-lini-cabe-tani-dan-raja-tomat" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Mengenal Lini Produk Unggulan: Cabe Tani, Raja Tomat, &amp; Kondimen Pelengkap</a></li>
        <li><a href="#tabel-spesifikasi-produk-kondimen" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Spesifikasi Produk untuk Segmen Agen Grosir, HoReCa, &amp; UMKM Kuliner</a></li>
        <li><a href="#simulasi-keuntungan-distribusi-dan-hpp" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Efisiensi HPP Dapur Kuliner &amp; Margin Keuntungan Agen Distribusi</a></li>
        <li><a href="#cara-pemesanan-partai-besar-dan-mitra" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Prosedur Pemesanan Partai Karton &amp; Pendaftaran Kemitraan Resmi</a></li>
        <li><a href="#faq-suplai-saos-skala-besar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Pengadaan &amp; Distribusi Kondimen (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-pemesanan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan &amp; Saluran Konsultasi Pengadaan via WhatsApp Resmi</a></li>
    </ul>
</div>

<h2 id="peran-penting-produsen-skala-besar">Mengapa Memilih Produsen Saos Sambal &amp; Tomat Skala Besar di Indonesia Sangat Penting?</h2>

<p>Dalam ekosistem kuliner nusantara, kehadiran kondimen pedas dan asam-manis hampir tidak pernah terpisahkan dari meja makan konsumen. Mulai dari gerai ayam goreng tepung (fried chicken), kedai bakso dan mi ayam, penjual gorengan, depot nasi goreng, hingga dapur katering pabrik dan hotel, semuanya membutuhkan pasokan kondimen dalam jumlah ratusan hingga ribuan botol setiap bulan.</p>

<p>Mengandalkan pasokan dari produsen saos sambal &amp; tomat skala besar di Indonesia memberikan perlindungan menyeluruh bagi keberlangsungan bisnis Anda. Pertama, Anda terhindar dari risiko produk tidak berizin yang menggunakan bahan pewarna tekstil atau pemanis sintetis berbahaya. Kedua, kapasitas pabrik yang masif memastikan ketersediaan barang tetap stabil meskipun terjadi kelangkaan atau lonjakan harga cabai segar di pasar tradisional. Ketiga, pembelian langsung melalui jaringan distribusi resmi pabrik memberikan struktur harga grosir paling kompetitif yang menjaga margin keuntungan usaha tetap optimal.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/cover-produsen-saos-sambal-tomat-skala-besar-indonesia.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="enam-keunggulan-pabrik-wowin-food">6 Keunggulan Manufaktur PT Wowin Purnomo Putera dalam Produksi Kondimen</h2>

<p>Sebagai perusahaan manufaktur pangan nasional yang dipercaya oleh ribuan agen sembako dan pelaku usaha boga, PT Wowin Purnomo Putera menerapkan enam standar kualitas utama pada setiap lini produksinya:</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">1. Formulasi Biji Cabai Asli, Bawang Putih Pilihan, &amp; Pasta Segar Berkualitas</h3>
<p>Cita rasa autentik berasal dari perpaduan cabai segar pilihan yang masih mempertahankan bulir biji cabai asli, dipadukan dengan aroma bawang putih alami (1%) yang menggugah selera. Untuk varian pasta merah, digunakan bahan pilihan yang menghasilkan keseimbangan rasa asam-manis segar tanpa meninggalkan rasa getir di tenggorokan.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">2. Legalitas Keamanan Pangan Lengkap (BPOM RI MD &amp; Halal Resmi)</h3>
<p>Setiap kemasan botol yang keluar dari lini pabrik telah mengantongi nomor izin edar resmi BPOM RI MD (termasuk BPOM RI MD 256313014284) dan sertifikat Halal. Jaminan legalitas ini memberikan ketenangan penuh bagi pengusaha restoran, katering korporasi, maupun distributor yang menyuplai pasar modern dan tradisional.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">3. Tekstur Kental Stabil yang Tidak Mudah Mengencer (Anti-Sineresis)</h3>
<p>Melalui teknologi pemasakan dan homogenisasi modern, produk memiliki tingkat kekentalan (viskositas) yang presisi dan stabil. Cairan tidak mudah memisah dari padatan meskipun disimpan di suhu ruang dapur yang hangat, sehingga sangat hemat saat dituangkan sebagai cocolan maupun bahan campuran masakan.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">4. Kemasan Botol PET 500 ml Ergonomis, Higienis, &amp; Tahan Benturan</h3>
<p>Menggunakan kemasan botol plastik PET food-grade berdesain ulir (ribbed bottle) ukuran 500 ml dengan tutup ulir rapat bersegel. Desain botol ini sangat kokoh saat dikirimkan lintas pulau, nyaman digenggam oleh koki maupun pelanggan di meja makan, serta melindungi isi produk dari kontaminasi udara luar.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">5. Kapasitas Produksi Berkesinambungan &amp; Harga Stabil Sepanjang Tahun</h3>
<p>Fluktuasi harga komoditas pertanian sering kali menyulitkan pelaku usaha kuliner jika harus meracik sambal sendiri setiap hari. Dengan beralih ke suplai pabrikan berkapasitas tinggi, biaya bahan baku per porsi menjadi tetap (fixed cost), terukur, dan bebas dari risiko lonjakan harga cabai musiman.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">6. Satu Pintu Pengadaan Terpadu Bersama Lini Kecap &amp; Cuka Makan</h3>
<p>Keunggulan terbesar bermitra dengan PT Wowin Purnomo Putera adalah kelengkapan portofolio produk dalam satu ekosistem pengiriman. Agen sembako dan dapur terpusat dapat memesan kondimen pedas, varian asam-manis, cuka makan, hingga kecap manis secara bersamaan dalam satu nota faktur pabrik.</p>

<h2 id="katalog-lini-cabe-tani-dan-raja-tomat">Mengenal Lini Produk Unggulan: Cabe Tani, Raja Tomat, &amp; Kondimen Pelengkap</h2>

<p>Sebagai produsen saos sambal &amp; tomat skala besar di Indonesia, kami menghadirkan rangkaian produk komersial yang dirancang khusus untuk memenuhi selera masyarakat nusantara:</p>

<ul class="list-disc pl-6 space-y-2 text-gray-700 my-4">
    <li><strong>Varian Pedas Mantap Biji Cabai Asli:</strong> <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a> hadir dengan warna oranye-merah cerah yang menggugah selera, mengandung bulir biji cabai asli dan bawang putih pilihan. Sangat cocok untuk cocolan gorengan, bakso, mi ayam, dimsum, dan ayam krispi.</li>
    <li><strong>Varian Segar Asam-Manis Seimbang:</strong> <a href="/products/50" class="text-emerald-600 underline font-medium">Saos Raja Tomat Botol 500 ml</a> menawarkan tekstur lembut dan profil rasa asam-manis yang pas. Menjadi bahan utama pembuatan masakan asam manis (seafood, gurami, udang, koloke), olesan burger/sosis bakar, serta cocolan kentang goreng.</li>
    <li><strong>Varian Pelengkap Cuka &amp; Bumbu Kecap:</strong> Lengkapi meja saji dan dapur produksi Anda dengan <a href="/products/48" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a> untuk kuah bakso dan acar segar, serta lini kecap unggulan seperti <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a>, dan <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a>.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/varian-produk-saos-sambal-cabe-tani-raja-tomat-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tabel-spesifikasi-produk-kondimen">Tabel Spesifikasi Produk untuk Segmen Agen Grosir, HoReCa, &amp; UMKM Kuliner</h2>

<p>Berikut adalah panduan ringkas spesifikasi teknis produk kondimen produksi PT Wowin Purnomo Putera untuk memudahkan perencanaan stok gudang maupun dapur komersial Anda:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-emerald-900 text-white">
            <tr>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Nama Produk Resmi</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Ukuran &amp; Jenis Kemasan</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Karakteristik Rasa &amp; Tekstur</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Segmen Pengguna Utama</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Cabe Tani</td>
                <td class="py-3 px-4 border border-gray-300">Botol PET Ulir 500 ml (Grosir Karton)</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Pedas mantap, aroma bawang putih, dengan biji cabai asli</td>
                <td class="py-3 px-4 border border-gray-300">Kedai bakso, mi ayam, fried chicken, gorengan, &amp; toko sembako</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Raja</td>
                <td class="py-3 px-4 border border-gray-300">Botol PET Ulir 500 ml (Grosir Karton)</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Asam-manis segar, tekstur kental lembut, warna merah cerah</td>
                <td class="py-3 px-4 border border-gray-300">Restoran Chinese food, katering, booth sosis bakar, &amp; fast food</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Cuka Makan Rajaku</td>
                <td class="py-3 px-4 border border-gray-300">Botol Plastik 150 ml Tutup Lancip</td>
                <td class="py-3 px-4 border border-gray-300">Asam bersih dan segar, jernih, praktis diteteskan</td>
                <td class="py-3 px-4 border border-gray-300">Pedagang bakso, soto, pempek, pembuatan acar, &amp; ritel warung</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Kecap Rajaku &amp; Jangkar</td>
                <td class="py-3 px-4 border border-gray-300">Botol 500 ml, Jerigen 6,2 Kg &amp; 26 Kg</td>
                <td class="py-3 px-4 border border-gray-300">Gurih kedelai pekat &amp; karamelisasi cokelat keemasan</td>
                <td class="py-3 px-4 border border-gray-300">Dapur katering, depot nasi goreng, sate, &amp; grosir bahan pokok</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-keuntungan-distribusi-dan-hpp">Simulasi Efisiensi HPP Dapur Kuliner &amp; Margin Keuntungan Agen Distribusi</h2>

<p>Mengandalkan suplai langsung dari produsen saos sambal &amp; tomat skala besar di Indonesia memberikan dampak finansial ganda, baik bagi pemilik usaha kuliner yang ingin menekan biaya produksi maupun bagi agen grosir yang mendistribusikannya kembali:</p>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 my-6">
    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
        <i class="fas fa-calculator text-emerald-600"></i> Analisis Penghematan &amp; Potensi Keuntungan Usaha
    </h3>
    <ul class="space-y-2 text-sm text-gray-700">
        <li><strong>Volume Serapan Bulanan:</strong> Jaringan 5 outlet ayam goreng krispi atau depot bakso rata-rata menghabiskan sekitar 120 hingga 200 botol ukuran 500 ml per bulan untuk layanan makan di tempat (dine-in) dan bungkus (takeaway).</li>
        <li><strong>Efisiensi Anggaran Pembelian Karton:</strong> Pembelian dalam satuan karton grosir melalui akun kemitraan resmi memangkas harga modal per botol hingga 20%–28% dibandingkan membeli satuan di warung eceran, sekaligus menghemat biaya tenaga kerja dapur karena tidak perlu merebus dan menggiling cabai manual.</li>
        <li><strong>Stabilitas Rasa &amp; Daya Tahan Simpan:</strong> Berbeda dengan sambal racikan manual yang mudah basi dalam 1–2 hari di suhu ruang, produk pabrikan berstandar BPOM memiliki masa simpan panjang sehingga menekan angka bahan terbuang (food waste) hingga mendekati 0%.</li>
        <li><strong>Potensi Penghematan Tahunan:</strong> Bagi agen sembako yang mendistribusikan 100–150 karton per bulan ke pedagang kuliner lokal, perputaran komoditas ini menyumbang arus kas harian yang cepat serta akumulasi poin reward belanja yang menguntungkan.</li>
    </ul>
</div>

<p>Simak juga panduan aplikatif bagi pelaku kuliner pada artikel <a href="/artikels/rekomendasi-saos-sambal-dan-tomat-untuk-usaha-fried-chicken" class="text-emerald-600 underline font-medium">Rekomendasi Saos Sambal dan Tomat untuk Usaha Fried Chicken</a> serta ulasan mendalam mengenai <a href="/artikels/keunggulan-saos-sambal-cabe-tani-untuk-pedagang-bakso-dan-gorengan" class="text-emerald-600 underline font-medium">Keunggulan Saos Sambal Cabe Tani untuk Pedagang Bakso dan Gorengan</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/aplikasi-kuliner-horeca-saos-sambal-tomat-skala-besar.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="cara-pemesanan-partai-besar-dan-mitra">Prosedur Pemesanan Partai Karton &amp; Pendaftaran Kemitraan Resmi</h2>

<p>Untuk memulai pengadaan langsung dari PT Wowin Purnomo Putera sebagai produsen saos sambal &amp; tomat skala besar di Indonesia, ikuti empat langkah mudah berikut ini:</p>

<ol class="list-decimal pl-6 space-y-3 text-gray-700 my-4">
    <li><strong>Konsultasi Kuota &amp; Varian Produk:</strong> Hubungi tim pemasaran B2B dan kemitraan kami melalui WhatsApp resmi untuk menginformasikan lokasi usaha Anda serta rincian jumlah karton yang dibutuhkan.</li>
    <li><strong>Penawaran Harga Kontrak Grosir/Pabrik:</strong> Dapatkan rincian harga grosir tangan pertama, informasi paket bundling hemat, serta jadwal distribusi dari kantor cabang terdekat di wilayah Anda.</li>
    <li><strong>Aktivasi Kemitraan VIP Digital:</strong> Daftarkan toko sembako, usaha katering, atau jaringan restoran Anda di platform digital My Wowin agar setiap transaksi tercatat otomatis dan menghasilkan poin loyalitas yang dapat ditukar hadiah.</li>
    <li><strong>Pengiriman Terjadwal Lintas Provinsi:</strong> Tim logistik pabrik maupun ekspedisi rekanan resmi akan mengirimkan pesanan langsung ke gudang atau lokasi dapur operasional Anda dengan pengemasan karton tebal yang aman.</li>
</ol>

<h2 id="faq-suplai-saos-skala-besar">Tanya Jawab Seputar Pengadaan &amp; Distribusi Kondimen (FAQ)</h2>

<div class="space-y-4 my-6">
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">1. Apakah produk Cabe Tani dan Raja Tomat sudah memiliki izin edar BPOM dan Halal?</h3>
        <p class="text-sm text-gray-600">Ya, seluruh lini produk PT Wowin Purnomo Putera telah terdaftar resmi di BPOM RI dan mengantongi sertifikat Halal yang sah, sehingga 100% aman untuk dikonsumsi masyarakat luas maupun digunakan oleh usaha kuliner profesional.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">2. Apakah bisa memesan kombinasi karton Cabe Tani, Raja Tomat, Cuka, dan Kecap sekaligus?</h3>
        <p class="text-sm text-gray-600">Tentu saja. Kami menyediakan fasilitas mix order (kombinasi varian) sehingga agen sembako maupun pemilik restoran dapat memesan seluruh kebutuhan bumbu dapur dalam satu pengiriman terpadu.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">3. Bagaimana karakteristik rasa pedas pada varian Cabe Tani 500 ml?</h3>
        <p class="text-sm text-gray-600">Varian ini diformulasikan dengan bulir biji cabai asli dan bawang putih (1%) yang menghasilkan sensasi pedas-gurih yang mantap dan sangat disukai oleh pecinta kuliner berkuah maupun gorengan di seluruh wilayah nusantara.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">4. Apakah melayani pengiriman untuk distributor dan agen di luar Pulau Jawa?</h3>
        <p class="text-sm text-gray-600">Ya, jaringan distribusi PT Wowin Purnomo Putera melayani pengiriman partai grosir dan keagenan ke berbagai kota dan provinsi di seluruh wilayah nusantara melalui dukungan armada cabang serta kargo logistik terpercaya.</p>
    </div>
</div>

<h2 id="kesimpulan-dan-kontak-pemesanan">Kesimpulan &amp; Saluran Konsultasi Pengadaan via WhatsApp Resmi</h2>

<p>Bekerja sama secara langsung dengan produsen saos sambal &amp; tomat skala besar di Indonesia adalah kunci utama untuk mengamankan rantai pasok bumbu berkualitas tinggi dengan harga modal paling efisien. Melalui jaminan mutu BPOM RI, sertifikasi Halal, tekstur kental yang stabil, serta dukungan distribusi nasional dari PT Wowin Purnomo Putera, usaha kuliner maupun toko grosir sembako Anda siap tumbuh lebih pesat dan menguntungkan.</p>

<p>Segera lengkapi persediaan gudang dan dapur usaha Anda dengan memesan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a>, <a href="/products/50" class="text-emerald-600 underline font-medium">Saos Raja Tomat Botol 500 ml</a>, serta <a href="/products/48" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a>. Hubungi tim layanan kemitraan dan grosir kami melalui tombol WhatsApp di bawah ini untuk mendapatkan katalog harga pabrik hari ini!</p>

<div class="my-8 p-6 bg-gradient-to-r from-emerald-800 to-teal-900 rounded-2xl text-white shadow-xl">
    <div class="max-w-2xl mx-auto text-center space-y-4">
        <span class="inline-block px-3 py-1 bg-emerald-700/80 rounded-full text-xs font-semibold tracking-wider uppercase border border-emerald-500/50">
            Layanan Distribusi Grosir &amp; Kemitraan B2B PT Wowin Purnomo Putera
        </span>
        <h3 class="text-xl md:text-2xl font-bold tracking-tight">
            Siap Amankan Pasokan Cabe Tani &amp; Raja Tomat Harga Tangan Pertama Pabrik?
        </h3>
        <p class="text-sm text-emerald-100 leading-relaxed">
            Konsultasikan kebutuhan stok toko grosir sembako, jaringan gerai kuliner, katering, atau keagenan wilayah Anda bersama tim resmi kami. Dapatkan penawaran harga karton terbaik dan program poin Mitra VIP.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6285147704793?text=Halo%20Admin%20Wowin%2C%20saya%20ingin%20memesan%20grosir%20Saos%20Sambal%20Cabe%20Tani%20dan%20Saos%20Raja%20Tomat%20langsung%20dari%20produsen.%20Mohon%20informasi%20katalog%20dan%20daftar%20harganya." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition duration-200 shadow-lg shadow-emerald-900/40">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>Pesan Grosir via WhatsApp (0851-4770-4793)</span>
            </a>
            <a href="/products" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-xl border border-white/20 transition duration-200">
                <span>Lihat Katalog Produk Lengkap</span>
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
