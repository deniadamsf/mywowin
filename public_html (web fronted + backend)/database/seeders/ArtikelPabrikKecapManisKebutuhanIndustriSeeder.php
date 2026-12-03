<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPabrikKecapManisKebutuhanIndustriSeeder extends Seeder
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

        $judul = 'Pabrik Kecap Manis Terpercaya untuk Kebutuhan Industri';
        $slug = 'pabrik-kecap-manis-terpercaya-untuk-kebutuhan-industri';

        $fotoArtikel = [
            'foto_artikel/cover-pabrik-kecap-manis-terpercaya-kebutuhan-industri.jpg',
            'foto_artikel/standar-mutu-pabrik-kecap-manis-industri-wowin.jpg',
            'foto_artikel/aplikasi-kuliner-industri-katering-kecap-manis-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Menemukan pabrik kecap manis terpercaya untuk kebutuhan industri merupakan fondasi utama bagi perusahaan manufaktur pangan, pengelola dapur terpusat (central kitchen), jaringan restoran berskala nasional, hingga layanan katering korporasi dalam menjaga konsistensi cita rasa dan efisiensi biaya produksi. Dalam skala operasional masif yang mengolah ratusan hingga ribuan porsi hidangan setiap hari, fluktuasi kualitas bahan baku sekecil apa pun dapat berdampak langsung pada standar produk akhir serta kepuasan konsumen.</p>

<p>Sebagai produsen bumbu masak nasional yang telah berpengalaman puluhan tahun sejak berdiri di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera hadir menjawab tantangan rantai pasok B2B (Business-to-Business) dan HoReCa (Hotel, Restaurant, and Catering) di seluruh Indonesia. Seluruh lini produksi dikelola dengan sistem manajemen keamanan pangan modern yang telah tersertifikasi resmi oleh <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> serta mengantongi jaminan <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a>. Melalui perpaduan teknologi pengolahan higienis dan bahan baku pilihan seperti kedelai murni berkualitas tinggi, gula kelapa alami, serta kristal garam Himalaya, kami memastikan setiap tetes bumbu memberikan performa karamelisasi, viskositas, dan profil rasa umami yang presisi di setiap batch pengiriman.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Panduan Pengadaan Bumbu B2B & Manufaktur Pangan (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#mengapa-memilih-pabrik-terpercaya" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Memilih Pabrik Kecap Manis Terpercaya untuk Kebutuhan Industri Sangat Krusial?</a></li>
        <li><a href="#enam-standar-mutu-wowin-food" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 6 Standar Mutu PT Wowin Purnomo Putera sebagai Produsen Skala B2B</a></li>
        <li><a href="#lini-kemasan-komersial-dan-horeca" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Lini Produk & Kemasan Komersial untuk Central Kitchen, Katering, serta Manufaktur</a></li>
        <li><a href="#tabel-spesifikasi-produk-b2b" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Spesifikasi Produk PT Wowin Purnomo Putera untuk Sektor Komersial</a></li>
        <li><a href="#simulasi-efisiensi-anggaran-b2b" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Simulasi Efisiensi Anggaran Bahan Baku Dapur Komersial & Manufaktur</a></li>
        <li><a href="#prosedur-kontrak-suplai-partai-besar" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Prosedur Pengadaan Kontrak Suplai Rutin & Pemesanan Partai Besar</a></li>
        <li><a href="#faq-suplai-bumbu-industri" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Tanya Jawab Seputar Pengadaan Bumbu Skala Besar (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kontak-b2b" class="text-emerald-800 hover:text-emerald-950 underline font-medium">8. Kesimpulan & Saluran Konsultasi Pengadaan B2B Resmi</a></li>
    </ul>
</div>

<h2 id="mengapa-memilih-pabrik-terpercaya">Mengapa Memilih Pabrik Kecap Manis Terpercaya untuk Kebutuhan Industri Sangat Krusial?</h2>

<p>Berbeda dengan pembelian skala rumah tangga yang bersifat fleksibel, divisi pengadaan (purchasing) dan tim riset pengembangan produk (R&amp;D) pada perusahaan kuliner maupun pengolahan makanan olahan menuntut parameter teknis yang ketat. Ketika sebuah dapur komersial memproduksi ribuan paket katering karyawan, bumbu marinasi daging beku (frozen food), atau saus pelengkap makanan ringan setiap hari, ketidakkonsistenan tingkat kekentalan (Brix) dan warna bumbu akan mengacaukan standar resep baku (Standard Recipe).</p>

<p>Bekerja sama langsung dengan pabrik kecap manis terpercaya untuk kebutuhan industri menghilangkan risiko ketergantungan pada perantara yang tidak memiliki kontrol terhadap kondisi penyimpanan barang. Produsen resmi menjamin ketertelusuran bahan baku (traceability), stabilitas mikrobiologi pangan, kepastian jadwal pengiriman kuota tonase besar, serta harga kontrak langsung dari lini manufaktur utama yang mampu menekan Harga Pokok Produksi (HPP) perusahaan mitra secara signifikan.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/cover-pabrik-kecap-manis-terpercaya-kebutuhan-industri.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="enam-standar-mutu-wowin-food">6 Standar Mutu PT Wowin Purnomo Putera sebagai Pabrik Kecap Manis Terpercaya</h2>

<p>Untuk memenuhi ekspektasi tinggi dari para mitra korporasi, jaringan waralaba kuliner, dan pabrik pengolahan makanan di seluruh nusantara, PT Wowin Purnomo Putera menerapkan enam pilar kendali mutu terpadu:</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">1. Kepatuhan Penuh terhadap CPPOB, BPOM RI, dan Sertifikasi Halal</h3>
<p>Setiap tahapan proses di fasilitas manufaktur kami dijalankan sesuai pedoman Cara Produksi Pangan Olahan yang Baik (CPPOB). Seluruh varian produk memiliki nomor izin edar resmi BPOM RI dan sertifikat Halal, sebuah syarat mutlak bagi perusahaan makanan olahan maupun penyedia jasa boga korporasi yang wajib mematuhi audit keamanan pangan nasional.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">2. Fermentasi Kedelai Murni & Bahan Baku Pilihan Berkualitas</h3>
<p>Kualitas rasa autentik berasal dari proses fermentasi sari kedelai pilihan yang dipadukan dengan gula kelapa murni berkualitas tinggi dan rempah-rempah nusantara. Khusus pada lini unggulan Wowin, penggunaan garam Himalaya kaya mineral memberikan kedalaman rasa gurih alami yang bersih di lidah tanpa meninggalkan rasa getir saat dimasak dalam suhu tinggi.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">3. Konsistensi Viskositas (Kekentalan) dan Daya Karamelisasi Presisi</h3>
<p>Laboratorium kendali mutu (Quality Control) kami menguji tingkat kekentalan, warna cokelat keemasan, dan keseimbangan profil rasa pada setiap tangki pemasakan sebelum proses pengemasan. Hasilnya adalah daya lekat bumbu yang stabil untuk proses pemanggangan (roasting), penumisan (stir-frying), perebusan lambat (braising), maupun pencampuran adonan bumbu marinasi.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">4. Ragam Kemasan Fungsional dari Botol Komersial hingga Jerigen Tonase</h3>
<p>Kami memahami bahwa setiap lini operasional membutuhkan format kemasan yang berbeda. Tersedia kemasan jerigen HDPE food-grade ukuran 6,2 kg dan 26 kg untuk penggunaan curah di dapur pusat, botol plastik 500 ml dan 625 ml untuk operasional outlet cabang, hingga botol kaca 380 gram dan 192 gram untuk penyajian meja (tabletop condiment).</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">5. Kapasitas Produksi Masif & Jaminan Keberlanjutan Pasokan (Supply Continuity)</h3>
<p>Didukung fasilitas pabrik berkapasitas besar serta jaringan kantor cabang distribusi di berbagai wilayah strategis, kami menjamin ketersediaan stok sepanjang tahun. Mitra perusahaan tidak perlu khawatir mengalami kelangkaan bahan baku saat terjadi lonjakan permintaan pasar di musim hari raya maupun akhir tahun.</p>

<h3 class="text-lg font-bold text-gray-900 mt-4 mb-2">6. Struktur Harga Kontrak B2B Tangan Pertama yang Efisien</h3>
<p>Pengadaan langsung melalui jalur kemitraan resmi memangkas seluruh biaya distribusi berlapis. Efisiensi anggaran belanja bahan baku ini secara langsung memperlebar margin keuntungan bersih perusahaan mitra tanpa sedikit pun mengorbankan kualitas hidangan.</p>

<h2 id="lini-kemasan-komersial-dan-horeca">Lini Produk & Kemasan Komersial untuk Central Kitchen, Katering, serta Manufaktur</h2>

<p>Sebagai pabrik kecap manis terpercaya untuk kebutuhan industri, PT Wowin Purnomo Putera menyediakan portofolio produk terintegrasi yang dapat disesuaikan dengan karakteristik olahan pangan Anda:</p>

<ul class="list-disc pl-6 space-y-2 text-gray-700 my-4">
    <li><strong>Lini Premium Sehat Garam Himalaya:</strong> Tersedia dalam kemasan curah <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen 6,2 Kg</a> dan <a href="/products/17" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen Jumbo 26 Kg</a> untuk katering sehat, rumah sakit, hotel bintang lima, dan restoran keluarga, serta kemasan ritel/meja <a href="/products/52" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 380 Gram</a> dan <a href="/products/51" class="text-emerald-600 underline font-medium">Kecap Manis Wowin 192 Gram</a>.</li>
    <li><strong>Lini Ekstra Gurih 22% Sari Kedelai (Rajaku):</strong> Dirancang bagi olahan kuliner yang menuntut aroma kedelai pekat melalui <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>, <a href="/products/23" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 6,2 Kg</a>, dan <a href="/products/24" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 26 Kg</a>.</li>
    <li><strong>Lini Karamelisasi Kuat & Ekonomis (Jangkar):</strong> Pilihan favorit untuk industri pengolahan daging bakar, semur, sate, dan katering pabrik melalui <a href="/products/47" class="text-emerald-600 underline font-medium">KM Jangkar Merah Botol 500 ml</a>, <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 6.200 ml</a>, serta <a href="/products/46" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 26 Kg</a>.</li>
    <li><strong>Lini Pelengkap Saus & Cuka Dapur Komersial:</strong> Lengkapi kebutuhan bumbu dapur pusat Anda dengan <a href="/products/42" class="text-emerald-600 underline font-medium">Saos Sambal Cabe Tani Botol 500 ml</a>, <a href="/products/50" class="text-emerald-600 underline font-medium">Saos Raja Tomat Botol 500 ml</a>, dan <a href="/products/48" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a> dalam satu pintu pengadaan terpadu.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/standar-mutu-pabrik-kecap-manis-industri-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="tabel-spesifikasi-produk-b2b">Tabel Spesifikasi Produk PT Wowin Purnomo Putera untuk Sektor Komersial</h2>

<p>Untuk memudahkan tim pengadaan (procurement) dan chef kepala dalam memetakan varian produk yang paling tepat bagi lini produksi masing-masing, berikut adalah tabel spesifikasi ringkasnya:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-emerald-900 text-white">
            <tr>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Varian & Lini Merek Resmi</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Keunggulan Karakteristik Teknis</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Opsi Kemasan Komersial</th>
                <th class="py-3 px-4 border border-gray-300 text-left font-semibold">Rekomendasi Aplikasi Utama</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Wowin Garam Himalaya</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Gula kelapa murni + Garam Himalaya kaya mineral, 0% kolesterol</td>
                <td class="py-3 px-4 border border-gray-300">Jerigen 26 Kg, Jerigen 6,2 Kg, Pouch 600g, Botol 380g &amp; 192g</td>
                <td class="py-3 px-4 border border-gray-300">Restoran premium, hotel, katering rumah sakit, &amp; marinasi sehat</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Rajaku Premium Gold</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Kandungan 22% sari kedelai pilihan, gurih umami ekstra kuat</td>
                <td class="py-3 px-4 border border-gray-300">Jerigen 26 Kg, Jerigen 6,2 Kg, Botol Plastik 500 ml</td>
                <td class="py-3 px-4 border border-gray-300">Central kitchen waralaba, bumbu kuah/tumis, &amp; pabrik makanan olahan</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Jangkar Merah</td>
                <td class="py-3 px-4 border border-gray-300 text-emerald-700 font-semibold">Viskositas kental, warna cokelat pekat, tahan pemanasan tinggi</td>
                <td class="py-3 px-4 border border-gray-300">Jerigen 26 Kg, Jerigen 6,2 Kg, Botol Plastik 500 ml</td>
                <td class="py-3 px-4 border border-gray-300">Katering karyawan, olahan bakaran/semur, &amp; depot kuliner masif</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="py-3 px-4 border border-gray-300 font-medium">Lini Cabe Tani &amp; Raja Tomat</td>
                <td class="py-3 px-4 border border-gray-300">Tekstur saus stabil, rasa pedas/asam segar konsisten</td>
                <td class="py-3 px-4 border border-gray-300">Botol Plastik 500 ml &amp; Kemasan Karton Grosir</td>
                <td class="py-3 px-4 border border-gray-300">Pelengkap katering boks, outlet mi/bakso, &amp; jaringan fast food</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-efisiensi-anggaran-b2b">Simulasi Efisiensi Anggaran Bahan Baku Dapur Komersial & Manufaktur</h2>

<p>Beralih dari penggunaan kemasan ritel eceran menuju suplai kemasan komersial langsung dari produsen memberikan penghematan anggaran operasional yang sangat signifikan setiap bulannya:</p>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 my-6">
    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
        <i class="fas fa-chart-line text-emerald-600"></i> Studi Kasus Penghematan Dapur Katering Korporasi (Kapasitas 2.500 Porsi/Hari)
    </h3>
    <ul class="space-y-2 text-sm text-gray-700">
        <li><strong>Volume Serapan Bulanan:</strong> Sebuah central kitchen katering pabrik atau jaringan restoran membutuhkan rata-rata sekitar 520 kg bumbu kecap per bulan (setara dengan 20 unit kemasan Jerigen Jumbo 26 Kg atau sekitar 84 unit kemasan Jerigen 6,2 Kg).</li>
        <li><strong>Efisiensi Biaya per Kilogram:</strong> Dibandingkan membeli ratusan kemasan pouch atau botol eceran di pasar sekunder, pengadaan kontrak kemasan jerigen langsung dari lini distribusi resmi menghemat biaya bahan baku sekitar 18% hingga 25% per kilogram.</li>
        <li><strong>Pengurangan Limbah Kemasan &amp; Waktu Kerja:</strong> Penggunaan kemasan jerigen 6,2 kg dan 26 kg mempercepat proses penakaran bumbu di meja persiapan masak (prep station) serta memangkas volume sampah plastik harian di dapur produksi.</li>
        <li><strong>Akumulasi Penghematan Tahunan:</strong> Penghematan biaya belanja bumbu dapat mencapai puluhan juta rupiah per tahun untuk dialokasikan kembali pada pengembangan menu atau peningkatan profitabilitas perusahaan.</li>
    </ul>
</div>

<p>Pelajari juga strategi penghematan biaya operasional dapur secara lebih mendalam pada artikel <a href="/artikels/cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen" class="text-emerald-600 underline font-medium">Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</a> serta informasi kemitraan distribusi di <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako" class="text-emerald-600 underline font-medium">Keuntungan Gabung Mitra VIP My Wowin untuk Agen Sembako</a>.</p>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/aplikasi-kuliner-industri-katering-kecap-manis-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="prosedur-kontrak-suplai-partai-besar">Prosedur Pengadaan Kontrak Suplai Rutin & Pemesanan Partai Besar</h2>

<p>Bermitra bersama PT Wowin Purnomo Putera sebagai pabrik kecap manis terpercaya untuk kebutuhan industri dirancang dengan alur birokrasi yang ringkas, profesional, dan transparan:</p>

<ol class="list-decimal pl-6 space-y-3 text-gray-700 my-4">
    <li><strong>Konsultasi Spesifikasi &amp; Volume Pengadaan:</strong> Hubungi tim B2B dan kemitraan kami melalui saluran WhatsApp resmi untuk mendiskusikan jenis produk, ukuran kemasan (jerigen 26 kg, 6,2 kg, atau karton botol), serta estimasi volume serapan bulanan perusahaan Anda.</li>
    <li><strong>Pengajuan Sampel Uji Dapur (Kitchen Trial) &amp; Penawaran Harga:</strong> Tim kami siap membantu penyediaan informasi spesifikasi produk serta penawaran harga grosir/korporasi terbaik sesuai kuota pemesanan Anda.</li>
    <li><strong>Registrasi Akun Mitra VIP &amp; Penjadwalan Pengiriman:</strong> Daftarkan entitas usaha atau dapur komersial Anda pada ekosistem digital My Wowin untuk kemudahan pemesanan berulang (repeat order), pencatatan faktur resmi, dan pengumpulan poin loyalitas transaksi.</li>
    <li><strong>Distribusi Tepat Waktu ke Gudang Penerima:</strong> Pesanan dikirimkan melalui jaringan armada cabang resmi maupun ekspedisi kargo terintegrasi dengan standar pengemasan aman hingga tiba di fasilitas produksi Anda.</li>
</ol>

<h2 id="faq-suplai-bumbu-industri">Tanya Jawab Seputar Pengadaan Bumbu Skala Besar (FAQ)</h2>

<div class="space-y-4 my-6">
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">1. Apakah tersedia dokumen pendukung izin edar BPOM dan Halal untuk keperluan audit dapur katering/pabrik?</h3>
        <p class="text-sm text-gray-600">Ya, seluruh produk PT Wowin Purnomo Putera telah terdaftar resmi di BPOM RI dan memiliki sertifikasi Halal yang sah, sehingga sangat aman digunakan oleh perusahaan katering, hotel, rumah sakit, maupun pabrik makanan olahan yang menjalani audit kualitas berkala.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">2. Berapa ukuran kemasan terbesar yang tersedia untuk penggunaan dapur terpusat (central kitchen)?</h3>
        <p class="text-sm text-gray-600">Kami menyediakan kemasan Jerigen Jumbo 26 Kg dan Jerigen 6,2 Kg yang menggunakan material HDPE food-grade tebal dan higienis, sangat praktis untuk penyimpanan gudang bahan baku berskala besar.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">3. Apakah perusahaan dapat mengombinasikan pesanan kecap jerigen dengan saus sambal dan cuka makan?</h3>
        <p class="text-sm text-gray-600">Sangat bisa. Anda dapat menggabungkan pemesanan lini Wowin, Rajaku, Jangkar, Saos Sambal Cabe Tani, Saos Raja Tomat, hingga Cuka Makan Rajaku dalam satu faktur pengadaan terpadu.</p>
    </div>
    <div class="p-4 rounded-xl border border-gray-200 bg-white">
        <h3 class="font-bold text-gray-900 text-base mb-1">4. Bagaimana jaminan konsistensi rasa untuk pengiriman rutin setiap bulan?</h3>
        <p class="text-sm text-gray-600">Setiap batch produksi melewati tahapan uji laboratorium Quality Control yang ketat untuk memastikan kekentalan, warna, dan profil rasa manis-gurih selalu identik dari waktu ke waktu.</p>
    </div>
</div>

<h2 id="kesimpulan-dan-kontak-b2b">Kesimpulan & Saluran Konsultasi Pengadaan B2B Resmi</h2>

<p>Menjalin kerja sama jangka panjang dengan pabrik kecap manis terpercaya untuk kebutuhan industri adalah investasi strategis yang menentukan daya saing produk kuliner dan efisiensi operasional perusahaan Anda. Dengan dukungan fasilitas produksi berstandar nasional, bahan baku alami berkualitas tinggi, ragam kemasan jerigen komersial yang lengkap, serta kepastian suplai dari PT Wowin Purnomo Putera, bisnis Anda memiliki fondasi rantai pasok bumbu yang kokoh dan menguntungkan.</p>

<p>Optimalkan efisiensi biaya bahan baku perusahaan Anda sekarang juga melalui pengadaan <a href="/products/17" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jerigen Jumbo 26 Kg</a>, <a href="/products/46" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 26 Kg</a>, dan <a href="/products/26" class="text-emerald-600 underline font-medium">Rajaku Premium Gold Botol 500 ml</a>. Hubungi divisi layanan kemitraan B2B kami melalui tombol WhatsApp di bawah ini untuk mendapatkan penawaran harga terbaik!</p>

<div class="my-8 p-6 bg-gradient-to-r from-emerald-800 to-teal-900 rounded-2xl text-white shadow-xl">
    <div class="max-w-2xl mx-auto text-center space-y-4">
        <span class="inline-block px-3 py-1 bg-emerald-700/80 rounded-full text-xs font-semibold tracking-wider uppercase border border-emerald-500/50">
            Layanan Pengadaan B2B, HoReCa, &amp; Manufaktur PT Wowin Purnomo Putera
        </span>
        <h3 class="text-xl md:text-2xl font-bold tracking-tight">
            Butuh Suplai Rutin Skala Besar dengan Harga Kontrak Langsung Produsen?
        </h3>
        <p class="text-sm text-emerald-100 leading-relaxed">
            Konsultasikan spesifikasi kebutuhan bumbu dapur pusat, katering korporasi, jaringan restoran, atau manufaktur pangan Anda bersama tim resmi kami. Tersedia pengiriman terjadwal untuk seluruh wilayah Indonesia.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6285147704793?text=Halo%20Admin%20B2B%20Wowin%2C%20saya%20ingin%20berkonsultasi%20mengenai%20pengadaan%20kecap%20manis%20untuk%20kebutuhan%20industri%20%2F%20katering%20kami.%20Mohon%20informasi%20katalog%20dan%20penawaran%20harganya." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition duration-200 shadow-lg shadow-emerald-900/40">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>Hubungi Tim B2B via WhatsApp (0851-4770-4793)</span>
            </a>
            <a href="/products" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-xl border border-white/20 transition duration-200">
                <span>Eksplorasi Katalog Produk B2B</span>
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
