<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelSuplaiBahanBakuBumbuFranchiseKulinerSeeder extends Seeder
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

        $judul = 'Suplai Bahan Baku Bumbu untuk Usaha Franchise Kuliner';
        $slug = 'suplai-bahan-baku-bumbu-untuk-usaha-franchise-kuliner';

        $fotoArtikel = [
            'foto_artikel/cover-suplai-bahan-baku-bumbu-usaha-franchise-kuliner.jpg',
            'foto_artikel/paket-lengkap-bumbu-kecap-saos-cuka-franchise-wowin.jpg',
            'foto_artikel/operasional-outlet-franchise-kuliner-indonesia-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Mengamankan jalur suplai bahan baku bumbu untuk usaha franchise kuliner merupakan faktor krusial yang menentukan kesuksesan ekspansi jaringan kemitraan makanan dan minuman di seluruh Indonesia. Ketika sebuah merek waralaba (franchisor) maupun penerima waralaba (franchisee) mulai bertumbuh dari satu gerai menjadi puluhan hingga ratusan cabang di berbagai kota, tantangan terbesar yang dihadapi bukan lagi sekadar menciptakan menu yang lezat, melainkan menjaga agar cita rasa di setiap outlet tetap seragam seratus persen sekaligus mempertahankan Harga Pokok Produksi (HPP) yang rendah.</p>

<p>Memahami kebutuhan rantai pasok bisnis waralaba modern, PT Wowin Purnomo Putera hadir sebagai mitra manufaktur nasional yang memproduksi rangkaian lengkap kecap manis, saus sambal, hingga cuka makan dari fasilitas pabrik di Trenggalek, Jawa Timur. Seluruh produk unggulan kami—meliputi Kecap Manis Wowin Garam Himalaya, Kecap Manis Rajaku, Kecap Jangkar Merah, Saos Sambal Cabe Tani, hingga Cuka Makan Rajaku—telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta mengantongi sertifikat <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>. Dengan sistem pengadaan langsung tangan pertama pabrik, pemilik merek waralaba dapat menstandarkan resep dapur pusat (central kitchen) maupun paket bahan kiriman ke seluruh gerai mitra dengan jaminan mutu tertinggi.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Panduan Strategis Rantai Pasok Bisnis Waralaba Makanan (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#tantangan-standarisasi-waralaba" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Suplai Bahan Baku Bumbu untuk Usaha Franchise Kuliner Menentukan Keberlangsungan Merek?</a></li>
        <li><a href="#enam-keunggulan-mitra-pabrik-wowin" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 6 Keunggulan Bermitra dengan PT Wowin Purnomo Putera bagi Jaringan Waralaba</a></li>
        <li><a href="#katalog-produk-satu-pintu-waralaba" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Katalog Produk Terpadu Satu Pintu untuk Central Kitchen &amp; Outlet Cabang</a></li>
        <li><a href="#tabel-pemetaan-produk-per-konsep-gerai" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Rekomendasi Produk Berdasarkan Kategori Bisnis Waralaba</a></li>
        <li><a href="#simulasi-penghematan-hpp-jaringan-outlet" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Penghematan Anggaran pada Jaringan 10 hingga 50 Gerai</a></li>
        <li><a href="#prosedur-kontrak-pengadaan-dan-mitra-vip" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Prosedur Kontrak Pengadaan Rutin &amp; Aktivasi Akun Mitra VIP</a></li>
        <li><a href="#faq-kemitraan-waralaba-makanan" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Pengadaan untuk Bisnis Waralaba (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-b2b-waralaba" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan &amp; Saluran Konsultasi Kemitraan B2B via WhatsApp Resmi</a></li>
    </ul>
</div>

<h2 id="tantangan-standarisasi-waralaba">Mengapa Suplai Bahan Baku Bumbu untuk Usaha Franchise Kuliner Menentukan Keberlangsungan Merek?</h2>

<p>Dalam sistem bisnis waralaba, kepercayaan konsumen dibangun di atas konsistensi pengalaman bersantap. Pelanggan yang membeli seporsi mi pedas, ayam bakar, nasi goreng, bakso kuah, atau ayam krispi di cabang kota A mengharapkan profil rasa manis-gurih, tingkat kepedasan, dan aroma karamel yang sama persis ketika mereka berkunjung ke cabang kota B. Apabila masing-masing mitra cabang dibiarkan membeli kondimen secara acak di pasar eceran lokal, standar resep baku (Standard Operating Procedure) akan langsung terganggu.</p>

<p>Oleh sebab itu, menata sistem suplai bahan baku bumbu untuk usaha franchise kuliner secara terpusat langsung dari pabrik produsen adalah langkah wajib bagi manajemen pusat. Selain mengunci standar rasa agar tidak pernah berubah antar-cabang, pengadaan terpusat dengan harga tangan pertama memungkinkan manajemen waralaba mendistribusikan kembali paket kondimen ke mitra gerai dengan margin yang sehat tanpa membebani HPP per porsi di tingkat outlet.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/cover-suplai-bahan-baku-bumbu-usaha-franchise-kuliner.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="enam-keunggulan-mitra-pabrik-wowin">6 Keunggulan Bermitra dengan PT Wowin Purnomo Putera bagi Jaringan Waralaba</h2>

<p>Sebagai produsen nasional yang telah melayani ribuan pelaku boga sejak 1995, PT Wowin Purnomo Putera menawarkan enam fondasi rantai pasok yang dirancang khusus untuk mendukung pertumbuhan bisnis waralaba di Indonesia:</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">1. Standarisasi Mutu Laboratorium untuk Keseragaman Rasa 100% di Seluruh Cabang</h3>
<p>Setiap batch produksi melewati pengujian tingkat kekentalan (viskositas), kepekatan warna karamel, dan profil rasa di laboratorium Quality Control pabrik. Hal ini memastikan bahwa takaran gramasi resep di buku panduan operasional waralaba Anda selalu menghasilkan cita rasa hidangan yang identik di seluruh gerai.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">2. Ekosistem Produk Lengkap dalam Satu Pintu Pengadaan (One-Stop Seasoning Supply)</h3>
<p>Tim purchasing Anda tidak perlu lagi berurusan dengan banyak pemasok yang berbeda. Dalam satu faktur pemesanan, Anda langsung mendapatkan varian kecap manis kedelai hitam, saus sambal biji cabai asli, hingga cuka makan higienis dengan kualitas pabrikan yang terjamin.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">3. Pilihan Kemasan Fleksibel: Jerigen Central Kitchen &amp; Botol Operasional Booth</h3>
<p>Untuk rumah produksi pusat (central kitchen) yang meracik bumbu biang atau marinasi daging terpusat, tersedia kemasan jerigen 6,2 kg dan jerigen jumbo 26 kg yang sangat ekonomis. Sementara untuk distribusi langsung ke meja kerja kru outlet atau booth kemitraan, tersedia kemasan botol plastik 500 ml, pouch 600 gram, dan botol kaca 380 gram.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">4. Legalitas Pangan Resmi BPOM RI MD &amp; Sertifikasi Halal</h3>
<p>Di era modern, jaringan waralaba wajib mengantongi sertifikat Halal untuk seluruh menu yang dijualnya. Karena seluruh lini produk PT Wowin Purnomo Putera telah memiliki nomor izin edar BPOM RI MD dan sertifikat Halal resmi, proses pengurusan audit Halal untuk merek waralaba Anda menjadi jauh lebih mudah dan lancar.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">5. Stabilitas Harga Kontrak Pabrik Tanpa Terdampak Fluktuasi Pasar</h3>
<p>Dengan beralih ke produk pabrikan berskala besar, biaya kondimen per porsi di setiap outlet menjadi biaya tetap (fixed cost) yang terukur sepanjang tahun. Anda terbebas dari risiko lonjakan harga cabai rawit atau gula merah musiman yang kerap menggerus margin keuntungan mitra gerai.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">6. Jaringan Distribusi Nasional &amp; Sistem Poin Reward Mitra VIP</h3>
<p>Didukung kantor cabang wilayah dan mitra logistik antarpulau, pengiriman stok dapat diarahkan ke gudang pusat Anda maupun langsung ke titik-titik cabang daerah. Setiap transaksi juga terakumulasi menjadi poin reward di platform digital My Wowin.</p>

<h2 id="katalog-produk-satu-pintu-waralaba">Katalog Produk Terpadu Satu Pintu untuk Central Kitchen &amp; Outlet Cabang</h2>

<p>Dalam memenuhi kebutuhan suplai bahan baku bumbu untuk usaha franchise kuliner, berikut adalah lini produk unggulan PT Wowin Purnomo Putera yang siap menopang operasional dapur dan gerai Anda:</p>

<ul class="list-disc pl-6 space-y-2 text-gray-700 my-4">
    <li><strong>Lini Sehat Garam Himalaya (Wowin):</strong> Nilai jual tambah (unique selling point) bagi waralaba modern yang mengusung konsep hidangan berkualitas dengan garam Himalaya kaya mineral dan gula kelapa asli. Tersedia dalam <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen 6,2 Kg</a>, <a href="/products/17" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen Jumbo 26 Kg</a>, <a href="/products/11" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Pouch 600 gram</a>, dan <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a>.</li>
    <li><strong>Lini Ekstra Gurih 22% Sari Ekstrak (Rajaku):</strong> Dirancang dengan kepekatan 22% sari kacang pilihan untuk racikan bumbu kuah, mi pedas, dan tumisan melalui <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, <a href="/products/23" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 6,2 Kg</a>, serta <a href="/products/24" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 26 Kg</a>.</li>
    <li><strong>Lini Karamelisasi Pekat &amp; Ekonomis (Jangkar):</strong> Andalan utama untuk olesan bakaran, nasi goreng, dan marinasi daging melalui <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a>, <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 6.200 ml</a>, dan <a href="/products/46" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 26 Kg</a>.</li>
    <li><strong>Lini Kondimen Pedas &amp; Cuka Segar:</strong> Lengkapi paket kiriman outlet Anda dengan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a> yang kaya biji cabai asli dan bawang putih (1%), serta <a href="/products/48" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a>.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/paket-lengkap-bumbu-kecap-saos-cuka-franchise-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tabel-pemetaan-produk-per-konsep-gerai">Tabel Rekomendasi Produk Berdasarkan Kategori Bisnis Waralaba</h2>

<p>Setiap konsep bisnis makanan memiliki kebutuhan spesifikasi kondimen dan format kemasan yang berbeda. Gunakan tabel panduan berikut untuk menyusun paket standar gerai Anda:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-emerald-900 text-white">
            <tr>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Kategori Konsep Gerai</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Rekomendasi Varian Utama</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Format Kemasan Ideal</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Fungsi Operasional di Dapur / Booth</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Gerai Mie Pedas, Bakso, &amp; Dimsum</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Rajaku Premium Gold, Cabe Tani, &amp; Cuka Rajaku</td>
                <td class="py-3 px-4 border border-gray-300">Jerigen 6,2 Kg + Botol 500 ml &amp; 150 ml</td>
                <td class="py-3 px-4 border border-gray-300">Racikan minyak/kuah mi, saus cocolan pedas, &amp; kondimen meja</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Gerai Ayam Bakar, Sate, &amp; Rice Bowl</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Wowin Garam Himalaya &amp; KM Jangkar Merah</td>
                <td class="py-3 px-4 border border-gray-300">Jerigen 26 Kg &amp; 6,2 Kg + Botol 380g</td>
                <td class="py-3 px-4 border border-gray-300">Marinasi daging di central kitchen &amp; olesan karamelisasi panggangan</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Booth Fried Chicken, Sosis Bakar, &amp; Snack</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Cabe Tani 500 ml &amp; KM Jangkar Merah 500 ml</td>
                <td class="py-3 px-4 border border-gray-300">Karton Botol PET 500 ml</td>
                <td class="py-3 px-4 border border-gray-300">Olesan bakaran sosis/pentol &amp; cocolan gorengan krispi</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Restoran Nasi Goreng &amp; Katering Kemitraan</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Rajaku Jerigen &amp; Wowin Jerigen + Cabe Tani</td>
                <td class="py-3 px-4 border border-gray-300">Jerigen 26 Kg &amp; 6,2 Kg + Karton Botol</td>
                <td class="py-3 px-4 border border-gray-300">Bumbu tumis wajan panas berskala besar &amp; pelengkap paket boks</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-penghematan-hpp-jaringan-outlet">Simulasi Penghematan Anggaran pada Jaringan 10 hingga 50 Gerai</h2>

<p>Mengintegrasikan suplai bahan baku bumbu untuk usaha franchise kuliner langsung ke jalur distribusi resmi pabrik menghasilkan efisiensi biaya tahunan yang sangat besar bagi manajemen pusat:</p>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 my-6">
    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
        <i class="fas fa-chart-line text-emerald-600"></i> Studi Kasus Jaringan Waralaba Mie Ayam &amp; Ayam Bakar (20 Cabang Aktif)
    </h3>
    <ul class="space-y-2 text-sm text-gray-700">
        <li><strong>Volume Serapan Jaringan Outlet:</strong> Setiap cabang rata-rata membutuhkan 3 jerigen ukuran 6,2 kg dan 2 karton saus sambal botol 500 ml per bulan. Untuk 20 cabang, total serapan mencapai 60 jerigen dan 40 karton botol setiap bulan.</li>
        <li><strong>Penghematan Anggaran Belanja Pusat:</strong> Dengan skema harga grosir tangan pertama pabrik serta paket bundling kemitraan, divisi purchasing pusat dapat menghemat biaya pengadaan sekitar 20% hingga 26% dibandingkan belanja melalui sub-agen pasar sekunder.</li>
        <li><strong>Standarisasi Rasa Lintas Cabang:</strong> Pengiriman botol dan jerigen bersegel resmi pabrik ke setiap cabang mencegah praktik pengoplosan di tingkat gerai serta menjaga kualitas rasa tetap 100% sesuai standar pusat.</li>
        <li><strong>Akumulasi Margin &amp; Poin Loyalitas:</strong> Selain memperoleh margin distribusi internal dari penyaluran paket ke franchisee, akun manajemen pusat juga mengumpulkan poin reward Mitra VIP yang dapat ditukarkan dengan berbagai hadiah operasional.</li>
    </ul>
</div>

<p>Pelajari juga strategi penghematan biaya dapur secara mendalam pada artikel <a href="/artikels/cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen" class="text-emerald-600 underline font-medium">Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</a> serta panduan skala manufaktur di <a href="/artikels/pabrik-kecap-manis-terpercaya-untuk-kebutuhan-industri" class="text-emerald-600 underline font-medium">Pabrik Kecap Manis Terpercaya untuk Kebutuhan Industri</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/operasional-outlet-franchise-kuliner-indonesia-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="prosedur-kontrak-pengadaan-dan-mitra-vip">Prosedur Kontrak Pengadaan Rutin &amp; Aktivasi Akun Mitra VIP</h2>

<p>Untuk mulai membangun sistem suplai bahan baku bumbu untuk usaha franchise kuliner bersama PT Wowin Purnomo Putera, ikuti empat tahapan kerja sama yang praktis berikut ini:</p>

<ol class="list-decimal pl-6 space-y-3 text-gray-700 my-4">
    <li><strong>Konsultasi Kuota &amp; Varian Produk:</strong> Hubungi tim kemitraan B2B kami melalui WhatsApp resmi untuk mendiskusikan konsep menu gerai Anda, jumlah cabang aktif, serta estimasi kebutuhan bulanan.</li>
    <li><strong>Penawaran Harga Kontrak Tangan Pertama:</strong> Dapatkan penawaran harga khusus korporasi/grosir untuk kemasan jerigen 26 kg, 6,2 kg, maupun karton botol 500 ml sesuai volume serapan jaringan Anda.</li>
    <li><strong>Registrasi Akun Mitra VIP Digital:</strong> Daftarkan profil perusahaan atau manajemen waralaba Anda di platform My Wowin untuk mengakses katalog harga khusus, riwayat faktur digital, dan akumulasi poin loyalitas.</li>
    <li><strong>Distribusi Terjadwal ke Gudang / Outlet:</strong> Pesanan dikirimkan tepat waktu dari pabrik atau gudang cabang wilayah terdekat menuju central kitchen maupun titik distribusi jaringan kemitraan Anda.</li>
</ol>

<h2 id="faq-kemitraan-waralaba-makanan">Tanya Jawab Seputar Pengadaan untuk Bisnis Waralaba (FAQ)</h2>

<div class="space-y-4 my-6">
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">1. Apakah merek waralaba yang baru memiliki 3–5 cabang sudah bisa memesan dengan harga grosir?</h3>
        <p class="text-sm text-gray-600">Tentu saja. PT Wowin Purnomo Putera sangat mendukung pertumbuhan UMKM dan merek waralaba rintisan. Anda dapat langsung mendaftar sebagai Mitra VIP dan menikmati harga grosir karton maupun paket bundling hemat sejak awal ekspansi.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">2. Apakah seluruh produk sudah dilengkapi nomor BPOM dan Halal untuk syarat pendaftaran Halal waralaba kami?</h3>
        <p class="text-sm text-gray-600">Ya, seluruh lini produk kami memiliki nomor izin edar BPOM RI MD dan sertifikat Halal resmi yang aktif, sehingga sangat memudahkan merek waralaba Anda saat mendaftarkan sertifikasi Halal menu di BPJPH/MUI.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">3. Apakah bisa mengombinasikan pesanan jerigen untuk dapur pusat dan botol 500 ml untuk outlet cabang?</h3>
        <p class="text-sm text-gray-600">Sangat bisa. Anda bebas melakukan mix order (kombinasi kemasan jerigen 26 kg, 6,2 kg, pouch 600g, botol 500 ml, hingga cuka makan 150 ml) dalam satu nota pengiriman terpadu.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">4. Bagaimana jika jaringan cabang kami tersebar di beberapa kota atau provinsi?</h3>
        <p class="text-sm text-gray-600">Tim distribusi dan admin cabang kami siap membantu mengoordinasikan pengiriman baik secara terpusat ke gudang utama Anda maupun pengiriman ke berbagai kota tujuan di seluruh Indonesia.</p>
    </div>
</div>

<h2 id="kesimpulan-dan-kontak-b2b-waralaba">Kesimpulan &amp; Saluran Konsultasi Kemitraan B2B via WhatsApp Resmi</h2>

<p>Membangun sistem suplai bahan baku bumbu untuk usaha franchise kuliner langsung bersama produsen resmi adalah langkah strategis untuk memastikan ekspansi cabang berjalan mulus, standar rasa terjaga konsisten, dan profitabilitas bisnis meningkat maksimal. Dengan dukungan kelengkapan produk berstandar BPOM dan Halal, harga pabrik tangan pertama, serta layanan distribusi nasional dari PT Wowin Purnomo Putera, jaringan kemitraan Anda memiliki fondasi rantai pasok yang tangguh untuk bersaing di industri F&amp;B Indonesia.</p>

<p>Segera standarkan kualitas dapur pusat dan seluruh gerai mitra Anda dengan memesan <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen 6,2 Kg</a>, <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, dan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a>. Hubungi tim kemitraan B2B kami melalui tombol WhatsApp di bawah ini untuk mendapatkan penawaran harga khusus jaringan waralaba hari ini!</p>

<div class="my-8 p-6 bg-gradient-to-r from-emerald-800 to-teal-900 rounded-2xl text-white shadow-xl">
    <div class="max-w-2xl mx-auto text-center space-y-4">
        <span class="inline-block px-3 py-1 bg-emerald-700/80 rounded-full text-xs font-semibold tracking-wider uppercase border border-emerald-500/50">
            Mitra Rantai Pasok Resmi Waralaba &amp; Central Kitchen PT Wowin Purnomo Putera
        </span>
        <h3 class="text-xl md:text-2xl font-bold tracking-tight">
            Siap Standarkan Rantai Pasok Jaringan Outlet Anda dengan Harga Pabrik?
        </h3>
        <p class="text-sm text-emerald-100 leading-relaxed">
            Konsultasikan kebutuhan rutin central kitchen, paket bahan mitra gerai, serta jadwal pengiriman jaringan cabang Anda bersama tim B2B resmi kami. Dapatkan akses harga grosir tangan pertama dan fasilitas Mitra VIP.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6285147704793?text=Halo%20Admin%20B2B%20Wowin%2C%20saya%20pengelola%20usaha%20franchise%20kuliner%20dan%20ingin%20berkonsultasi%20mengenai%20suplai%20rutin%20bumbu%20kecap%20dan%20saos%20untuk%20jaringan%20outlet%20kami.%20Mohon%20informasi%20katalog%20dan%20harganya." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition duration-200 shadow-lg shadow-emerald-900/40">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>Konsultasi Suplai B2B via WhatsApp (0851-4770-4793)</span>
            </a>
            <a href="/products" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-xl border border-white/20 transition duration-200">
                <span>Eksplorasi Katalog Produk Lengkap</span>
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
