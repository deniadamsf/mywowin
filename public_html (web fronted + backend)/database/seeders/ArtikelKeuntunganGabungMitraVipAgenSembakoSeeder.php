<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelKeuntunganGabungMitraVipAgenSembakoSeeder extends Seeder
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

        $judul = 'Keuntungan Gabung Mitra VIP My Wowin untuk Agen Sembako';
        $slug = 'keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako';

        $fotoArtikel = [
            'foto_artikel/cover-keuntungan-gabung-mitra-vip-my-wowin-agen-sembako.jpg',
            'foto_artikel/katalog-produk-lengkap-mitra-vip-my-wowin-agen-sembako.jpg',
            'foto_artikel/aktivitas-agen-sembako-mitra-vip-my-wowin-sukses.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Memahami berbagai keuntungan gabung mitra vip my wowin untuk agen sembako merupakan langkah strategis bagi para pemilik toko grosir, distributor bahan pokok daerah, hingga pengelola toko kelontong besar yang ingin meningkatkan margin laba bersih sekaligus mengamankan jalurnya langsung dari pabrik. Di tengah dinamika bisnis perdagangan kebutuhan pokok (FMCG) yang kian kompetitif, mengandalkan pasokan dari rantai tengkulak berlapis sering kali membuat harga modal barang menjadi tinggi dan sulit bersaing di pasar lokal.</p>

<p>Menjawab kebutuhan para pedagang grosir di seluruh Indonesia, PT Wowin Purnomo Putera menghadirkan ekosistem kemitraan digital terintegrasi melalui platform resmi My Wowin. Melalui program keanggotaan khusus ini, pemilik toko sembako dapat mengakses seluruh lini bumbu dapur unggulan seperti Kecap Manis Wowin Garam Himalaya, Kecap Manis Rajaku, Kecap Jangkar Merah, Saos Sambal Cabe Tani, Saos Raja Tomat, hingga Cuka Makan Rajaku dengan struktur harga tangan pertama pabrik. Seluruh produk telah mengantongi izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta sertifikasi <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>, sehingga memberikan jaminan keamanan pangan dan perputaran barang yang sangat cepat di pasaran.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Panduan Lengkap Program Kemitraan Grosir Sembako (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#mengenal-program-mitra-vip-my-wowin" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengenal Program Mitra VIP My Wowin sebagai Solusi Distribusi Agen Sembako Modern</a></li>
        <li><a href="#tujuh-keuntungan-utama-mitra-vip" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 7 Keuntungan Gabung Mitra VIP My Wowin untuk Agen Sembako & Toko Grosir</a></li>
        <li><a href="#katalog-produk-fast-moving-sembako" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Katalog Lini Produk Bumbu Fast-Moving untuk Etalase Agen Sembako</a></li>
        <li><a href="#tabel-komparasi-reguler-vs-mitra-vip" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Perbandingan: Akun Pembeli Biasa vs Keanggotaan Mitra VIP My Wowin</a></li>
        <li><a href="#simulasi-keuntungan-bulanan-agen-sembako" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Perhitungan Omzet & Tambahan Laba Bersih Bulanan Toko Grosir</a></li>
        <li><a href="#cara-daftar-dan-verifikasi-mitra-vip" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Panduan Praktis Cara Daftar & Upgrade Status Menjadi Mitra VIP Resmi</a></li>
        <li><a href="#faq-kemitraan-vip-agen-sembako" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Kemitraan Agen Sembako (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-registrasi-vip" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Saluran Pendaftaran Prioritas via WhatsApp Resmi</a></li>
    </ul>
</div>

<h2 id="mengenal-program-mitra-vip-my-wowin">Mengenal Program Mitra VIP My Wowin sebagai Solusi Distribusi Agen Sembako Modern</h2>

<p>Dalam operasional toko grosir sembako, ketersediaan komoditas bumbu masak seperti kecap manis, saus sambal, saus tomat, dan cuka makan memegang peranan krusial sebagai produk penarik pelanggan (traffic builder). Warung-warung kelontong kecil, pedagang kaki lima, penjual bakso, pemilik warteg, hingga pengusaha katering rutin berbelanja ke toko grosir setiap minggu untuk mengisi ulang persediaan bumbu dapur mereka.</p>

<p>Program kemitraan eksklusif dari PT Wowin Purnomo Putera dirancang untuk memangkas jalur distribusi konvensional yang panjang. Dengan mendaftarkan identitas toko, alamat usaha, serta berkoordinasi bersama tim pendamping lapangan di platform digital kami, pemilik toko grosir mendapatkan status keanggotaan terverifikasi yang membuka berbagai fasilitas niaga B2B (Business-to-Business) secara langsung dari pusat pergudangan pabrik.</p>

<p>Digitalisasi rantai pasok ini memastikan bahwa setiap pemilik toko sembako, baik yang berada di pusat kota maupun di tingkat kecamatan, memperoleh kesetaraan akses harga pabrik yang transparan, dukungan promosi berkelanjutan, serta kepastian stok sepanjang tahun.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/cover-keuntungan-gabung-mitra-vip-my-wowin-agen-sembako.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tujuh-keuntungan-utama-mitra-vip">7 Keuntungan Gabung Mitra VIP My Wowin untuk Agen Sembako & Toko Grosir</h2>

<p>Banyak pemilik usaha distribusi bahan pokok yang telah beralih ke ekosistem resmi kami karena merasakan dampak positif langsung terhadap arus kas toko mereka. Berikut adalah tujuh rincian keuntungan gabung mitra vip my wowin untuk agen sembako yang akan langsung memperkuat daya saing bisnis Anda:</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">1. Struktur Harga Khusus Tangan Pertama Pabrik (Tier Margin Tertinggi)</h3>
<p>Keunggulan paling utama adalah akses langsung ke skema harga grosir khusus member terverifikasi. Potongan harga bertingkat per karton maupun per paket bundling memungkinkan Anda menjual kembali produk ke warung binaan atau pedagang kuliner dengan harga yang sangat miring, namun tetap mengantongi selisih margin keuntungan yang tebal.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">2. Akumulasi Poin Loyalitas Belanja & Klaim Hadiah Langsung (Reward Points)</h3>
<p>Setiap transaksi pemesanan stok maupun aktivitas login harian di aplikasi dan website terintegrasi dengan sistem poin loyalitas otomatis. Poin yang terkumpul di akun toko Anda dapat ditukarkan dengan berbagai hadiah menarik, mulai dari voucher potongan belanja restock berikutnya, perlengkapan usaha, hingga program apresiasi tahunan dari pabrik.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">3. Prioritas Alokasi Stok & Jaminan Batch Produksi Terbaru (Fresh Batch)</h3>
<p>Menjelang musim ramai seperti bulan Ramadan, Idulfitri, Iduladha, maupun musim hajatan besar, permintaan bumbu dapur meningkat berlipat ganda. Anggota terverifikasi mendapatkan prioritas alokasi pengiriman barang langsung dari lini produksi terbaru, sehingga masa kedaluwarsa (shelf life) produk di gudang toko Anda selalu paling panjang dan aman dari risiko barang mengendap.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">4. Pendampingan Sales Representatif Resmi & Admin Cabang</h3>
<p>Setiap toko yang tergabung dalam jaringan kemitraan kami terhubung langsung dengan petugas sales lapangan dan admin kantor cabang wilayah masing-masing. Anda dapat berkonsultasi secara rutin mengenai tren produk yang paling laris di daerah Anda, penataan display rak toko, hingga penyelesaian kendala pengiriman secara cepat dan responsif.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">5. Kebebasan Kombinasi Varian (Mix Order) dalam Satu Pengiriman</h3>
<p>Anda tidak dibebani kewajiban membeli satu jenis barang saja dalam jumlah berlebihan. Sistem keranjang belanja kami mengizinkan toko grosir mengombinasikan pesanan botol kaca, pouch isi ulang, botol plastik 500 ml, hingga jerigen komersial 6,2 kg dari berbagai merek resmi perusahaan dalam satu nota pengiriman terpadu.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">6. Akses Program Bundling Promo Eksklusif & Diskon Musiman</h3>
<p>Pabrik secara berkala merilis katalog paket bundling hemat yang hanya dibuka untuk akun kemitraan terverifikasi. Paket promo ini sangat efektif digunakan oleh pemilik toko grosir sebagai program tebus murah atau paket hemat bagi pelanggan warung kelontong yang berbelanja rutin di toko Anda.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">7. Kemudahan Pencatatan Riwayat Transaksi & Pelacakan Pesanan Digital</h3>
<p>Seluruh riwayat belanja stok, faktur pembayaran, hingga status pengiriman armada logistik tercatat rapi di dasbor akun Anda. Fitur pembukuan digital ini sangat membantu pemilik toko dalam mengaudit perputaran modal bulanan tanpa takut kehilangan nota kertas manual.</p>

<h2 id="katalog-produk-fast-moving-sembako">Katalog Lini Produk Bumbu Fast-Moving untuk Etalase Agen Sembako</h2>

<p>Sebagai produsen bumbu terkemuka, PT Wowin Purnomo Putera membekali mitra toko grosir dengan portofolio produk lengkap yang mencakup seluruh segmen daya beli masyarakat:</p>

<ul class="list-disc pl-6 space-y-2 text-gray-700 my-4">
    <li><strong>Segmen Rumah Tangga & Ritel Warung Kelontong:</strong> Tersedia lini pelopor kecap sehat <a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a> berfitur Autolock, serta kemasan botol kaca meja <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a> dan <a href="/products/51" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 192 Gram</a> yang sangat laris dibeli konsumen keluarga setiap hari.</li>
    <li><strong>Segmen Pedagang Kuliner, Warung Makan, & Bakso:</strong> Lengkapi rak grosir Anda dengan <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a> yang kaya 22% sari kedelai, <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a> favorit pedagang nasi goreng dan sate, serta <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a> yang menjadi andalan penjual gorengan dan mi ayam.</li>
    <li><strong>Segmen Katering, Restoran, & Dapur Komersial (Kemasan Jerigen):</strong> Raih omzet partai besar dengan menyuplai kemasan jerigen komersial <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen 6,2 Kg</a> serta <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 6.200 ml</a> kepada para pelaku usaha kuliner di sekitar pasar Anda.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/katalog-produk-lengkap-mitra-vip-my-wowin-agen-sembako.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tabel-komparasi-reguler-vs-mitra-vip">Tabel Perbandingan: Akun Pembeli Biasa vs Keanggotaan Mitra VIP My Wowin</h2>

<p>Untuk melihat secara jelas nilai tambah yang diperoleh toko Anda setelah melakukan verifikasi keanggotaan, simak tabel komparasi fasilitas layanan berikut ini:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-emerald-900 text-white">
            <tr>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Parameter Fasilitas & Layanan</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Status Mitra VIP Terverifikasi</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Pembeli Eceran / Reguler Biasa</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Struktur Harga Beli Produk</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Harga Khusus Grosir Pabrik & Diskon Tier Volume</td>
                <td class="py-3 px-4 border border-gray-300">Harga ritel satuan standar katalog</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Pendampingan Bisnis</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Didampingi Sales Lapangan & Admin Cabang Khusus</td>
                <td class="py-3 px-4 border border-gray-300">Layanan pelanggan umum</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Akses Katalog Bundling B2B</td>
                <td class="py-3 px-4 border border-gray-300">Akses penuh ke seluruh paket bundling grosir hemat</td>
                <td class="py-3 px-4 border border-gray-300">Terbatas pada promo ritel konsumen</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Perolehan Poin & Reward</td>
                <td class="py-3 px-4 border border-gray-300">Akumulasi poin transaksi besar + klaim reward eksklusif</td>
                <td class="py-3 px-4 border border-gray-300">Poin belanja satuan reguler</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Prioritas Pengiriman Stok</td>
                <td class="py-3 px-4 border border-gray-300">Jalur antrean prioritas armada distribusi pabrik</td>
                <td class="py-3 px-4 border border-gray-300">Antrean pengiriman reguler standar</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-keuntungan-bulanan-agen-sembako">Simulasi Perhitungan Omzet & Tambahan Laba Bersih Bulanan Toko Grosir</h2>

<p>Mari kita hitung proyeksi keuntungan nyata bagi sebuah toko grosir sembako yang melayani sekitar 30 warung kelontong binaan dan puluhan pedagang kuliner di wilayah kecamatannya:</p>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 my-6">
    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
        <i class="fas fa-coins text-emerald-600"></i> Simulasi Arus Kas Penjualan Bumbu Wowin Food di Tingkat Agen
    </h3>
    <ul class="space-y-2 text-sm text-gray-700">
        <li><strong>Distribusi Lini Botol Kaca & Pouch Rumah Tangga:</strong> Penjualan rata-rata 80 karton per bulan (gabungan Botol Kaca 380g, 192g, dan Pouch 600g) ke warung-warung kelontong. Dengan rata-rata selisih laba bersih sekitar Rp25.000 s/d Rp35.000 per karton, menghasilkan keuntungan sekitar <strong>Rp2.000.000 s/d Rp2.800.000</strong>.</li>
        <li><strong>Distribusi Lini Botol Plastik 500 ml (Kecap & Saos):</strong> Penjualan 60 karton per bulan (Rajaku, Jangkar Merah, Cabe Tani, Raja Tomat, & Cuka Makan) ke pedagang bakso, nasi goreng, dan gorengan. Menyumbang laba bersih sekitar <strong>Rp1.500.000 s/d Rp2.100.000</strong>.</li>
        <li><strong>Distribusi Lini Jerigen Komersial 6,2 Kg & 26 Kg:</strong> Penjualan 50 jerigen per bulan ke pengusaha katering dan depot makan dengan margin Rp15.000 s/d Rp25.000 per jerigen, memberikan tambahan laba <strong>Rp750.000 s/d Rp1.250.000</strong>.</li>
        <li><strong>Total Potensi Laba Bersih Bulanan Toko:</strong> Mencapai <strong>Rp4.250.000 hingga Rp6.150.000 per bulan</strong> (belum termasuk nilai tukar poin reward tahunan!).</li>
    </ul>
</div>

<p>Baca juga panduan lengkap mengenai potensi distribusi ritel pada artikel <a href="/artikels/supplier-kecap-manis-garam-himalaya-grosir-untuk-reseller" class="text-emerald-600 underline font-medium">Supplier Kecap Manis Garam Himalaya Grosir untuk Reseller</a> serta kemudahan transaksi digital di <a href="/artikels/beli-kecap-manis-grosir-eceran-online-di-my-wowin" class="text-emerald-600 underline font-medium">Beli Kecap Manis Grosir & Eceran Online di My Wowin</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/aktivitas-agen-sembako-mitra-vip-my-wowin-sukses.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="cara-daftar-dan-verifikasi-mitra-vip">Panduan Praktis Cara Daftar & Upgrade Status Menjadi Mitra VIP Resmi</h2>

<p>Proses pendaftaran untuk menikmati seluruh keuntungan gabung mitra vip my wowin untuk agen sembako dirancang sangat mudah, cepat, dan bebas biaya administrasi pendaftaran:</p>

<ol class="list-decimal pl-6 space-y-3 text-gray-700 my-4">
    <li><strong>Buat Akun di Website atau Aplikasi Resmi:</strong> Kunjungi situs web resmi atau unduh aplikasi Android kami, lalu lakukan registrasi akun menggunakan alamat email aktif dan nomor telepon WhatsApp pemilik toko.</li>
    <li><strong>Lengkapi Formulir Data Toko di Menu Membership:</strong> Masuk ke menu keanggotaan, lalu isikan informasi Nama Toko Sembako Anda, Alamat Lengkap Pengiriman, Nomor HP Aktif, serta nama petugas sales pendamping (jika sudah pernah dikunjungi tim lapangan kami).</li>
    <li><strong>Verifikasi Cepat oleh Tim Admin Cabang:</strong> Tim manajemen kami akan memverifikasi data toko Anda dalam waktu singkat dan mengaktifkan status kemitraan toko Anda beserta akses ke katalog harga grosir khusus.</li>
    <li><strong>Mulai Pesan Stok & Kumpulkan Poin:</strong> Setelah akun aktif, Anda dapat langsung memilih produk maupun paket bundling grosir, melakukan pemesanan, dan memantau pengiriman barang langsung ke depan pintu gudang toko Anda.</li>
</ol>

<h2 id="faq-kemitraan-vip-agen-sembako">Tanya Jawab Seputar Kemitraan Agen Sembako (FAQ)</h2>

<div class="space-y-4 my-6">
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">1. Apakah ada biaya pendaftaran untuk bergabung menjadi Mitra VIP?</h3>
        <p class="text-sm text-gray-600">Tidak ada biaya pendaftaran sama sekali (100% gratis). Seluruh anggaran Anda sepenuhnya digunakan untuk belanja stok barang dagangan toko Anda.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">2. Apakah toko sembako di luar Jawa Timur bisa mendaftar sebagai mitra resmi?</h3>
        <p class="text-sm text-gray-600">Tentu saja. PT Wowin Purnomo Putera melayani jaringan keagenan dan distribusi toko sembako di berbagai provinsi di Indonesia dengan dukungan kantor cabang serta ekspedisi kargo rekanan resmi.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">3. Bagaimana jika ada produk yang mengalami kendala saat proses pengiriman?</h3>
        <p class="text-sm text-gray-600">Setiap pengiriman dilindungi oleh standar pengemasan pabrik yang kokoh dan jaminan layanan purnajual. Admin cabang dan sales pendamping siap membantu proses klaim atau penggantian sesuai prosedur resmi perusahaan.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">4. Bagaimana cara menukarkan poin belanja yang sudah terkumpul di akun?</h3>
        <p class="text-sm text-gray-600">Anda cukup membuka halaman katalog Reward di aplikasi atau website, memilih hadiah yang tersedia sesuai jumlah poin Anda, lalu menekan tombol klaim untuk diproses oleh admin cabang Anda.</p>
    </div>
</div>

<h2 id="kesimpulan-dan-kontak-registrasi-vip">Kesimpulan & Saluran Pendaftaran Prioritas via WhatsApp Resmi</h2>

<p>Mengoptimalkan potensi keuntungan gabung mitra vip my wowin untuk agen sembako adalah langkah nyata untuk membawa bisnis grosir bahan pokok Anda naik kelas di tahun 2026. Dengan kombinasi harga pabrik tangan pertama, kelengkapan produk bumbu berstandar BPOM dan Halal MUI, sistem poin hadiah yang menguntungkan, serta dukungan penuh dari tim sales resmi PT Wowin Purnomo Putera, toko sembako Anda siap menjadi pusat kulakan utama bagi warung dan pelaku kuliner di wilayah Anda.</p>

<p>Segera tingkatkan kapasitas stok toko Anda dengan memesan lini <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a>, <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, dan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a>. Hubungi tim kemitraan kami melalui tombol di bawah ini untuk dibantu proses aktivasi keanggotaan toko Anda hari ini!</p>

<div class="my-8 p-6 bg-gradient-to-r from-emerald-800 to-teal-900 rounded-2xl text-white shadow-xl">
    <div class="max-w-2xl mx-auto text-center space-y-4">
        <span class="inline-block px-3 py-1 bg-emerald-700/80 rounded-full text-xs font-semibold tracking-wider uppercase border border-emerald-500/50">
            Pendaftaran Mitra Grosir & Agen Sembako Resmi PT Wowin Purnomo Putera
        </span>
        <h3 class="text-xl md:text-2xl font-bold tracking-tight">
            Ingin Aktivasi Akun Mitra VIP & Dapatkan Daftar Harga Agen Sekarang?
        </h3>
        <p class="text-sm text-emerald-100 leading-relaxed">
            Konsultasikan kebutuhan pasokan toko sembako Anda bersama tim manajemen kemitraan resmi kami. Dapatkan akses katalog harga grosir pabrik, program bundling eksklusif, dan pendampingan sales wilayah.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6285147704793?text=Halo%20Admin%20Wowin%2C%20saya%20pemilik%20toko%20agen%20sembako%20dan%20ingin%20bergabung%20menjadi%20Mitra%20VIP%20My%20Wowin.%20Mohon%20panduan%20dan%20katalog%20harganya." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition duration-200 shadow-lg shadow-emerald-900/40">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>Daftar Mitra VIP via WhatsApp (0851-4770-4793)</span>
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
