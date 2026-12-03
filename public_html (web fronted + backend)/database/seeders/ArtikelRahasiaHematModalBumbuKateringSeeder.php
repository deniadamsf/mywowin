<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Support\Str;

class ArtikelRahasiaHematModalBumbuKateringSeeder extends Seeder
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

        $judul = 'Rahasia Hemat Modal Bumbu Dapur untuk Pemilik Katering';
        $slug = 'rahasia-hemat-modal-bumbu-dapur-untuk-pemilik-katering';

        $fotoArtikel = [
            'foto_artikel/cover-rahasia-hemat-modal-bumbu-dapur-untuk-pemilik-katering.jpg',
            'foto_artikel/paket-lengkap-bumbu-katering-jerigen-dan-botol.jpg',
            'foto_artikel/operasional-prasmanan-katering-bumbu-resmi-wowin.jpg',
        ];

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => '<p>Membongkar rahasia hemat modal bumbu dapur untuk pemilik katering merupakan strategi krusial bagi para pelaku bisnis jasa boga, katering pernikahan, nasi kotak kantor, hingga katering harian pabrik dalam mengamankan margin laba bersih di tengah persaingan harga yang ketat. Dalam operasional katering berskala ratusan hingga ribuan porsi per hari, bumbu cair seperti kecap manis, saus sambal, saus tomat, dan cuka makan menyumbang frekuensi pemakaian yang sangat masif di setiap menu unggulan.</p>

<p>Banyak pengusaha katering yang tanpa sadar mengalami kebocoran anggaran belanja karena staf dapur masih sering membeli bumbu dalam kemasan eceran atau botol kecil di pasar tradisional dan supermarket terdekat saat pesanan membeludak. Padahal, selisih harga antara kemasan ritel eceran dengan pasokan kemasan jerigen langsung dari produsen resmi seperti PT Wowin Purnomo Putera dapat menghemat biaya operasional bumbu hingga lebih dari 40% setiap bulannya. Melalui lini produk unggulan berstandar <a href="https://cekbpom.pom.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">BPOM RI</a> dan sertifikasi <a href="https://halal.go.id/" target="_blank" rel="nofollow noopener noreferrer" class="text-emerald-600 underline font-medium">Halal Kemenag RI / MUI</a> seperti <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin</a>, <a href="/products/28" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku</a>, <a href="/products/43" class="text-emerald-600 underline font-medium">Saos Cabe Tani</a>, <a href="/products/39" class="text-emerald-600 underline font-medium">Saos Raja Tomat</a>, dan <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku</a>, dapur katering Anda dapat menyajikan cita rasa lezat berkelas hotel dengan modal produksi yang jauh lebih efisien.</p>

<div class="p-5 my-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950">
    <h3 class="text-base font-bold text-emerald-900 mb-2 flex items-center gap-2">
        <i class="fas fa-list-ul text-emerald-600"></i> Daftar Isi Panduan Bumbu Dapur Katering (Navigasi Cepat)
    </h3>
    <ul class="space-y-1.5 text-xs sm:text-sm">
        <li><a href="#titik-bocor-anggaran-bumbu-katering" class="text-emerald-800 hover:text-emerald-950 underline font-medium">1. Mengapa Pos Belanja Bumbu Dapur Sering Menjadi Sumber Kebocoran Anggaran Katering?</a></li>
        <li><a href="#5-rahasia-hemat-modal-bumbu-katering" class="text-emerald-800 hover:text-emerald-950 underline font-medium">2. 5 Prinsip Rahasia Hemat Modal Bumbu Dapur untuk Pemilik Katering</a></li>
        <li><a href="#paket-lengkap-bumbu-katering-wowin" class="text-emerald-800 hover:text-emerald-950 underline font-medium">3. Paket Lengkap Bumbu Dapur Katering dari PT Wowin Purnomo Putera</a></li>
        <li><a href="#tabel-komparasi-belanja-eceran-vs-jerigen-pabrik" class="text-emerald-800 hover:text-emerald-950 underline font-medium">4. Tabel Analisis Biaya: Belanja Eceran vs Pasokan Jerigen Pabrik per 1.000 Porsi Katering</a></li>
        <li><a href="#standarisasi-sop-takaran-bumbu-dapur" class="text-emerald-800 hover:text-emerald-950 underline font-medium">5. Trik Standarisasi Resep & Pengawasan Dapur Produksi (SOP Takaran Bumbu)</a></li>
        <li><a href="#faq-bumbu-dapur-katering" class="text-emerald-800 hover:text-emerald-950 underline font-medium">6. Pertanyaan Umum Seputar Pengadaan Bumbu Dapur Katering (FAQ)</a></li>
        <li><a href="#kesimpulan-dan-kemitraan-grosir-pabrik" class="text-emerald-800 hover:text-emerald-950 underline font-medium">7. Kesimpulan & Cara Kemitraan Pasokan Grosir Pabrik Wowin Food</a></li>
    </ul>
</div>

<h2 id="titik-bocor-anggaran-bumbu-katering">Mengapa Pos Belanja Bumbu Dapur Sering Menjadi Sumber Kebocoran Anggaran Katering?</h2>

<p>Dalam kalkulasi Harga Pokok Penjualan (HPP) usaha katering, perhatian pemilik usaha sering kali terpusat pada harga daging sapi, ayam, telur, beras, dan sayuran segar. Padahal, bumbu cair seperti kecap manis, saus sambal, saus tomat, dan cuka meja adalah bahan yang selalu dikonsumsi dalam volume tinggi di hampir seluruh siklus menu mingguan.</p>

<p>Berikut adalah tiga kesalahan fatal yang kerap menguras modal operasional katering:</p>

<ul>
    <li>Ketergantungan pada Belanja Eceran Dadakan: Saat order katering melonjak tiba-tiba, tim dapur kerap membeli bumbu kemasan botol atau pouch sachet kecil di toko ritel. Akibatnya, pemilik katering membayar premi biaya kemasan ritel yang mahal dan memangkas margin keuntungan per kotak nasi.</li>
    <li>Kualitas Bumbu Encer Menuntut Takaran Ganda: Menggunakan kecap atau saus berkualitas rendah yang encer membuat juru masak harus menuangkan bumbu dalam jumlah dua kali lipat lebih banyak agar warna dan rasa masakan keluar, sehingga persediaan bumbu cepat habis.</li>
    <li>Pemborosan Saat Penuangan Tanpa Alat Takar Terstandar: Menuang bumbu langsung dari wadah besar tanpa botol dispenser atau sendok takar membuat takaran antar koki menjadi tidak konsisten dan boros bumbu di setiap wajan masakan.</li>
</ul>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/paket-lengkap-bumbu-katering-jerigen-dan-botol.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="5-rahasia-hemat-modal-bumbu-katering">5 Prinsip Rahasia Hemat Modal Bumbu Dapur untuk Pemilik Katering</h2>

<p>Menerapkan rahasia hemat modal bumbu dapur untuk pemilik katering secara sistematis terbukti mampu menstabilkan biaya produksi dapur tanpa mengorbankan kualitas rasa dan kepuasan tamu undangan:</p>

<ol>
    <li>Alihkan Seluruh Pasokan ke Format Jerigen Komersial: Gantilah kebiasaan membeli kemasan kecil dengan kemasan jerigen 6,2 kg hingga 26 kg. Membeli dalam format jerigen pabrik memangkas biaya kemasan secara radikal dan memberikan harga modal per kilogram yang jauh lebih murah.</li>
    <li>Gunakan Bumbu Berkonsentrat Pekat dan Berkaramelisasi Alami: Pilih kecap manis berbahan gula kelapa murni dan kedelai hitam pilihan dengan viskositas kental seperti <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jirigen 6,2 Kg</a>. Satu sendok makan kecap kental mampu melapisi hidangan ayam bakar, bistik, atau semur daging secara mengkilap tanpa membutuhkan penuangan berulang kali.</li>
    <li>Bermitra dengan Satu Pabrik Produsen Multi-Produk: Mengambil seluruh kebutuhan kecap manis, saus sambal, saus tomat, dan cuka makan dari satu pintu distribusi PT Wowin Purnomo Putera menyederhanakan proses penagihan, mempermudah kontrol stok, dan memberikan potongan harga grosir bundle.</li>
    <li>Terapkan Sistem Refill Dispenser Pompa Bumbu: Gunakan botol dispenser berpompa terukur di meja persiapan dapur agar staf koki mengeluarkan bumbu dengan takaran mililiter yang presisi sesuai lembar resep menu.</li>
    <li>Jadwalkan Pengadaan Rutin Sesuai Kalender Pesanan: Hitung kebutuhan bumbu bulanan berdasarkan kalender order prasmanan dan nasi kotak, lalu manfaatkan pasokan rutin grosir dari distributor My Wowin untuk menghindari pembelian mendesak di toko eceran.</li>
</ol>

<h2 id="paket-lengkap-bumbu-katering-wowin">Paket Lengkap Bumbu Dapur Katering dari PT Wowin Purnomo Putera</h2>

<p>PT Wowin Purnomo Putera menyediakan portofolio lengkap bumbu dapur komersial berizin resmi BPOM RI dan Halal yang dirancang khusus untuk memenuhi standar dapur katering profesional:</p>

<h3 id="kecap-katering-wowin-rajaku-jangkar">1. Lini Kecap Manis Jerigen: Wowin, Rajaku, dan Jangkar</h3>
<p>Dapur katering memerlukan variasi kecap manis sesuai tingkatan menu. Untuk menu prasmanan pernikahan mewah, bistik sapi, dan semur daging hajatan, gunakan <a href="/products/16" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jirigen 6,2 Kg</a> atau jerigen drum industri <a href="/products/17" class="text-emerald-600 underline font-medium">Kecap Manis Wowin Jirigen Jumbo 26 Kg</a> yang diperkaya garam pink Himalaya alami. Untuk menu ungkepan ayam katering, baceman, dan tumisan sayur, gunakan <a href="/products/28" class="text-emerald-600 underline font-medium">Kecap Manis Rajaku Jerigen 6.200 ml</a> dengan kandungan sari kedelai tinggi 22%. Sedangkan untuk menu nasi goreng hajatan dan bakmi wajan besar, andalkan <a href="/products/45" class="text-emerald-600 underline font-medium">Kecap Manis Jangkar Jerigen 6.200 ml</a> yang tahan panas tinggi (*high wok-heat*). Simak pula panduan efisiensi modal pada artikel <a href="/artikels/cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen" class="text-emerald-600 underline font-medium">Cara Menekan HPP Usaha Kuliner dengan Kecap Jerigen</a>.</p>

<h3 id="saos-sambal-dan-tomat-katering">2. Lini Saus Sambal & Saus Tomat: Cabe Tani dan Raja Tomat</h3>
<p>Katering acara sering kali menyajikan menu pelengkap seperti rolade asam manis, ayam saus padang, fuyunghai, pastel, kroket, hingga risoles mayo. Gunakan <a href="/products/43" class="text-emerald-600 underline font-medium">Saos Cabe Tani Jirigen</a> dan kemasan isi ulang <a href="/products/40" class="text-emerald-600 underline font-medium">Saos Cabe Tani Ball 600 gram</a> untuk sensasi pedas gurih bawang alami, serta padukan dengan <a href="/products/39" class="text-emerald-600 underline font-medium">Raja Tomat Jirigen</a> atau <a href="/products/36" class="text-emerald-600 underline font-medium">Saos Raja Tomat Ball 600 gram</a> untuk saus siram asam manis yang segar merona. Baca juga ulasannya di artikel <a href="/artikels/supplier-saos-sambal-dan-tomat-pedagang-bakso" class="text-emerald-600 underline font-medium">Supplier Saos Sambal dan Tomat Pedagang Bakso</a>.</p>

<h3 id="cuka-makan-katering">3. Cuka Makan Rajaku 150 ml untuk Acar & Kuah Segar</h3>
<p>Setiap paket nasi kotak katering pernikahan dan syukuran hampir selalu menyertakan acar mentimun wortel segar atau sambal acar nanas. Gunakan <a href="/products/35" class="text-emerald-600 underline font-medium">Cuka Makan Rajaku 150 ml</a> berstandar BPOM dalam kemasan botol putih dengan tutup penetes rapat. Keasaman cuka makan yang higienis menjaga acar katering tetap renyah, segar, dan tidak mudah basi hingga acara hajatan selesai.</p>

<h2 id="tabel-komparasi-belanja-eceran-vs-jerigen-pabrik">Tabel Analisis Biaya: Belanja Eceran vs Pasokan Jerigen Pabrik per 1.000 Porsi Katering</h2>

<p>Berikut adalah simulasi perbandingan pengeluaran modal bumbu dapur cair antara pembelian eceran dengan pasokan jerigen resmi PT Wowin Purnomo Putera untuk pengolahan 1.000 porsi menu katering ayam bakar, semur daging, rolade asam manis, dan acar segar:</p>

<div class="overflow-x-auto my-6">
    <table class="w-full text-xs sm:text-sm text-left border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-emerald-900 text-white font-semibold">
            <tr>
                <th class="py-3 px-4">Komponen Bumbu Cair</th>
                <th class="py-3 px-4">Kebutuhan per 1.000 Porsi</th>
                <th class="py-3 px-4">Biaya Belanja Eceran Toko</th>
                <th class="py-3 px-4">Biaya Jerigen Pabrik Wowin</th>
                <th class="py-3 px-4">Laba Bersih yang Dihemat</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Kecap Manis Masak</td>
                <td class="py-3 px-4 text-gray-700">25 kg (menu semur & bakar)</td>
                <td class="py-3 px-4 text-red-600 font-medium">Rp1.000.000 (pouch 550g @Rp22.000)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rp540.000 (Jerigen Jumbo 26 Kg)</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Hemat Rp460.000</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Saus Tomat Asam Manis</td>
                <td class="py-3 px-4 text-gray-700">15 kg (saus rolade/fuyunghai)</td>
                <td class="py-3 px-4 text-red-600 font-medium">Rp450.000 (botol/pouch ritel)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rp240.000 (Raja Tomat Jerigen/Ball)</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Hemat Rp210.000</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Saus Sambal Cocolan</td>
                <td class="py-3 px-4 text-gray-700">12 kg (snack box & meja)</td>
                <td class="py-3 px-4 text-red-600 font-medium">Rp380.000 (sachet ritel)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rp200.000 (Cabe Tani Jerigen/Ball)</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Hemat Rp180.000</td>
            </tr>
            <tr class="hover:bg-emerald-50/50">
                <td class="py-3 px-4 font-semibold text-gray-800">Cuka Makan Higienis</td>
                <td class="py-3 px-4 text-gray-700">6 botol (acar 1.000 porsi)</td>
                <td class="py-3 px-4 text-red-600 font-medium">Rp60.000 (toko kelontong)</td>
                <td class="py-3 px-4 text-emerald-800 font-medium">Rp39.000 (Rajaku 150ml grosir)</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Hemat Rp21.000</td>
            </tr>
            <tr class="bg-emerald-50 font-bold">
                <td class="py-3 px-4 text-emerald-950">Total Anggaran Bumbu Cair</td>
                <td class="py-3 px-4 text-emerald-950">1.000 Porsi Hajatan</td>
                <td class="py-3 px-4 text-red-600">Rp1.890.000</td>
                <td class="py-3 px-4 text-emerald-800">Rp1.019.000</td>
                <td class="py-3 px-4 text-emerald-800 font-bold">Hemat Rp871.000 (46%)</td>
            </tr>
        </tbody>
    </table>
</div>'
            ],
            [
                'type' => 'image',
                'value' => 'foto_artikel/operasional-prasmanan-katering-bumbu-resmi-wowin.jpg'
            ],
            [
                'type' => 'text',
                'value' => '<h2 id="standarisasi-sop-takaran-bumbu-dapur">Trik Standarisasi Resep & Pengawasan Dapur Produksi (SOP Takaran Bumbu)</h2>

<p>Mengendalikan pengeluaran bumbu tidak hanya bertumpu pada harga beli, melainkan pada kedisiplinan eksekusi di dapur masak. Dengan mempraktikkan rahasia hemat modal bumbu dapur untuk pemilik katering, Anda perlu menanamkan tiga langkah standarisasi operasional dapur berikut:</p>

<ul>
    <li>Buat Kartu Resep Standar (Standard Recipe Card): Tentukan takaran gramasi atau mililiter pasti untuk setiap menu katering. Misalnya, untuk mengolah 50 kilogram ayam semur katering, tetapkan takaran baku 2 liter Kecap Manis Wowin atau Rajaku, tanpa mengandalkan perkiraan koki semata.</li>
    <li>Gunakan Botol Pencet Bergaris Ukur: Setelah bumbu dipindahkan dari jerigen 6,2 kg ke botol kerja harian dapur, gunakan wadah yang memiliki indikator volume agar juru masak dapat mengontrol penuangan secara akurat.</li>
    <li>Audit Inventaris Berkala Setiap Minggu: Lakukan pencatatan fisik jerigen yang masuk dan keluar untuk mencocokkan jumlah porsi pesanan katering dengan volume bumbu yang terpakai. Jika terjadi lonjakan pemakaian, evaluasi proses kerja staf dapur segera.</li>
</ul>

<h2 id="faq-bumbu-dapur-katering">Pertanyaan Umum Seputar Pengadaan Bumbu Dapur Katering (FAQ)</h2>

<h3>1. Mengapa bumbu kemasan jerigen dari PT Wowin lebih menguntungkan dibanding saos curah pasar kiloan?</h3>
<p>Meskipun saos curah pasar terlihat murah, produk tanpa izin edar sering kali encer, menggunakan pewarna berbahaya, dan mudah basi. Produk PT Wowin Purnomo Putera resmi berizin BPOM RI, bersertifikat Halal, memiliki viskositas kental stabil, dan memberikan ketenangan bagi klien katering Anda.</p>

<h3>2. Apakah kemasan jerigen 6,2 kg dan 26 kg praktis untuk disimpan di dapur katering rumahan?</h3>
<p>Sangat praktis. Jerigen 6,2 kg dilengkapi gagang jinjing yang kokoh dan mudah dituang, sedangkan jerigen 26 kg dapat diletakkan di sudut gudang bahan kering dengan memasang pompa bumbu tekan (drum pump) untuk pengisian ulang botol kerja dapur setiap pagi.</p>

<h3>3. Berapa lama masa simpan kecap, saos, dan cuka jerigen PT Wowin setelah segel dibuka?</h3>
<p>Seluruh produk bumbu cair Wowin Food memiliki ketahanan simpan 12 hingga 24 bulan di suhu ruang dapur yang kering dan sejuk, asalkan tutup ulirnya selalu diputar rapat kembali setelah penuangan.</p>

<h3>4. Bagaimana cara memesan paket grosir bumbu katering secara teratur dari My Wowin?</h3>
<p>Anda dapat memilih produk langsung di halaman <a href="/products" class="text-emerald-600 underline font-medium">Katalog Produk My Wowin</a>, melakukan pendaftaran akun kemitraan di <a href="/register" class="text-emerald-600 underline font-medium">Registrasi Mitra Kuliner</a>, atau menghubungi tim layanan B2B melalui WhatsApp untuk mendapatkan jadwal pengiriman rutin dan harga grosir khusus katering.</p>

<h2 id="kesimpulan-dan-kemitraan-grosir-pabrik">Kesimpulan & Cara Kemitraan Pasokan Grosir Pabrik Wowin Food</h2>

<p>Kunci sukses bisnis jasa boga jangka panjang terletak pada kemampuan menjaga konsistensi cita rasa juara seraya menekan biaya modal serendah mungkin. Mempraktikkan rahasia hemat modal bumbu dapur untuk pemilik katering dengan mempercayakan pasokan bumbu kepada PT Wowin Purnomo Putera adalah langkah strategis untuk mempertebal margin keuntungan usaha katering Anda di setiap gelaran acara.</p>

<div class="p-6 my-8 rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
    <div>
        <h3 class="text-lg font-bold text-yellow-400 mb-1">Siap Menghemat Modal Bumbu Dapur Katering Anda Sekarang?</h3>
        <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Dapatkan harga grosir tangan pertama untuk paket lengkap Kecap Manis Jerigen (Wowin, Rajaku, Jangkar), Saos Cabe Tani, Saos Raja Tomat, dan Cuka Makan Rajaku. Resmi BPOM RI & Halal, siap kirim langsung ke dapur katering Anda.</p>
    </div>
    <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Wowin,%20saya%20pemilik%20usaha%20katering%20ingin%20konsultasi%20paket%20hemat%20bumbu%20dapur%20(Kecap%20Jerigen,%20Saos,%20Cuka)" 
           target="_blank" 
           class="px-5 py-3 rounded-full bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-xs sm:text-sm text-center shadow-lg transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-1.5 text-base"></i> Hubungi Tim Sales B2B via WhatsApp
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
