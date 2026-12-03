<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPaketBumbuDapurLengkapKemitraanKulinerSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Paket Bumbu Dapur Lengkap untuk Kemitraan Usaha Kuliner';
        $slug = 'paket-bumbu-dapur-lengkap-untuk-kemitraan-usaha-kuliner';

        $coverPath = 'foto_artikel/cover-paket-bumbu-dapur-lengkap-kemitraan-usaha-kuliner.jpg';
        $bodyImage1 = 'foto_artikel/komposisi-paket-bumbu-dapur-lengkap-kecap-saos-cuka-wowin.jpg';
        $bodyImage2 = 'foto_artikel/aplikasi-paket-bumbu-dapur-kemitraan-kuliner-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Mengembangkan jaringan bisnis makanan dan minuman berskala kemitraan menuntut kesiapan sistem operasional yang praktis, terukur, serta mudah diduplikasi oleh setiap mitra baru. Salah satu faktor paling krusial yang menentukan keberhasilan ekspansi gerai adalah ketersediaan paket bumbu dapur lengkap untuk kemitraan usaha kuliner yang terstandarisasi langsung dari pabrik produsen tangan pertama. Tanpa dukungan komponen penyedap rasa, marinasi, dan kondimen pendamping yang terintegrasi dalam satu pintu pengadaan, pengelola kemitraan sering kali menghadapi kendala perbedaan cita rasa antar cabang, pembengkakan biaya pengiriman logistik, hingga kerumitan administrasi akibat berurusan dengan terlalu banyak pemasok eceran.</p>

<p>Sebagai perusahaan manufaktur pangan nasional yang telah beroperasi sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) menghadirkan solusi pengadaan terpadu bagi para pemilik lisensi kemitraan, pengelola <em>booth</em> makanan kekinian, jaringan warung makan kemitraan, hingga sistem dapur terpusat (<em>central kitchen</em>). Melalui kombinasi produk kecap manis kedelai hitam berkualitas, saos sambal bertekstur kental, serta cuka makan murni dalam berbagai ukuran kemasan ritel maupun <em>food service</em>, setiap pelaku bisnis dapat merancang sistem distribusi bahan baku yang jauh lebih efisien, higienis, dan menguntungkan.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pengadaan:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#mengapa-kemitraan-butuh-paket-terpadu" style="color: #b45309; text-decoration: none;">Mengapa Jaringan Kemitraan Membutuhkan Pengadaan Satu Pintu?</a></li>
        <li><a href="#keunggulan-manufaktur-wowin-food" style="color: #b45309; text-decoration: none;">6 Keunggulan Utama PT Wowin Purnomo Putera sebagai Produsen Resmi</a></li>
        <li><a href="#komponen-produk-paket-kemitraan" style="color: #b45309; text-decoration: none;">Komponen Produk dalam Paket Bumbu Dapur Lengkap untuk Kemitraan Usaha Kuliner</a></li>
        <li><a href="#tabel-komparasi-kemasan-kemitraan" style="color: #b45309; text-decoration: none;">Tabel Komparasi Kemasan untuk Starter Kit Mitra &amp; Dapur Operasional</a></li>
        <li><a href="#simulasi-efisiensi-hpp-kemitraan" style="color: #b45309; text-decoration: none;">Simulasi Penghematan HPP &amp; Margin Distribusi Manajemen Pusat</a></li>
        <li><a href="#tahapan-kerjasama-pengadaan" style="color: #b45309; text-decoration: none;">Tahapan Menyusun Kontrak Suplai Rutin Bersama Wowin Food</a></li>
        <li><a href="#faq-paket-bumbu-kemitraan" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Pengadaan Kemitraan Kuliner</a></li>
    </ul>
</div>

<h2 id="mengapa-kemitraan-butuh-paket-terpadu">Mengapa Jaringan Kemitraan Membutuhkan Pengadaan Satu Pintu?</h2>

<p>Dalam model bisnis kemitraan atau lisensi merek dagang, investor yang membeli paket usaha mengharapkan sistem operasional yang siap jalan (<em>turnkey system</em>). Ketika manajemen pusat menyerahkan urusan belanja kecap, saos sambal, dan cuka makan kepada masing-masing pengelola gerai di daerah, risiko pergantian merek secara sepihak di lapangan menjadi sangat tinggi. Akibatnya, standar rasa menu unggulan yang telah dibangun dengan susah payah dapat berubah drastis dan menurunkan kepercayaan konsumen terhadap reputasi merek secara keseluruhan.</p>

<p>Dengan menyusun paket bumbu dapur lengkap untuk kemitraan usaha kuliner langsung bersama pabrik produsen seperti PT Wowin Purnomo Putera, manajemen pusat memperoleh kendali penuh atas kualitas rasa sekaligus menikmati margin distribusi yang sehat. Seluruh kebutuhan dasar mulai dari bumbu olesan panggangan, kecap tumisan, saos cocolan pedas, hingga cuka pengatur keasaman acar dapat dikonsolidasikan dalam satu faktur pemesanan pabrik dengan jaminan ketersediaan stok sepanjang tahun.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-manufaktur-wowin-food">6 Keunggulan Utama PT Wowin Purnomo Putera sebagai Produsen Resmi</h2>

<p>Memilih pabrik manufaktur yang tepat sebagai tulang punggung rantai pasok kemitraan memerlukan evaluasi menyeluruh terhadap rekam jejak produksi, standar bahan baku, serta kepatuhan regulasi pangan. Berikut adalah enam fondasi utama yang menjadikan PT Wowin Purnomo Putera mitra strategis bagi ratusan jaringan bisnis makanan di Indonesia:</p>

<ol>
    <li><strong>Pengalaman Manufaktur Sejak Tahun 1997:</strong> Berdiri lebih dari dua setengah dekade di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera memiliki infrastruktur pabrik modern dengan kapasitas produksi skala besar yang teruji melayani distribusi nasional secara berkesinambungan.</li>
    <li><strong>Inovasi Pelopor Garam Himalaya yang Kaya Mineral:</strong> Lini kecap manis premium Wowin diformulasikan menggunakan garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) yang menghasilkan profil rasa gurih alami yang lembut di tenggorokan serta memberi nilai tambah kesehatan bagi menu gerai Anda.</li>
    <li><strong>Ekstrak Kedelai Hitam Pilihan dan Gula Merah Asli:</strong> Proses karamelisasi alami dari perpaduan ekstrak kedelai hitam berkualitas tinggi dan gula kelapa murni menghasilkan viskositas kecap yang kental, warna hitam pekat berkilau, serta daya rekat bumbu yang sempurna saat dipanaskan di atas wajan maupun panggangan.</li>
    <li><strong>Proses Pengolahan Higienis Berstandar CPPOB Modern:</strong> Seluruh varian diproduksi melalui tahapan penyaringan berlapis dan pasteurisasi tertutup menggunakan peralatan <em>food-grade</em> berstandar tinggi, sehingga kualitas dan kebersihannya terjaga untuk dikonsumsi setiap hari.</li>
    <li><strong>Jaminan Harga Pabrik Tangan Pertama untuk Efisiensi HPP:</strong> Skema pembelian terintegrasi langsung dari jalur distribusi resmi pabrik memangkas rantai tengkulak berlapis, memberikan ruang margin yang optimal bagi pemilik merek kemitraan maupun mitra gerai di daerah.</li>
    <li><strong>Legalitas Resmi BPOM RI dan Sertifikasi Halal:</strong> Seluruh lini produk telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta mengantongi sertifikat Halal resmi dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>, memudahkan manajemen kemitraan saat menjalani audit kepatuhan halal.</li>
</ol>

<h2 id="komponen-produk-paket-kemitraan">Komponen Produk dalam Paket Bumbu Dapur Lengkap untuk Kemitraan Usaha Kuliner</h2>

<p>Setiap konsep bisnis makanan memiliki karakteristik menu dan kebutuhan takaran yang spesifik. Gerai nasi goreng, mie ayam, bakso, sate, ayam bakar, hingga <em>booth</em> jajanan krispi membutuhkan kombinasi produk yang saling melengkapi. PT Wowin Purnomo Putera menyediakan portofolio produk lintas kategori yang dapat dikemas menjadi <em>starter kit</em> pembukaan cabang baru maupun paket <em>repeat order</em> bulanan:</p>

<h3>1. Lini Kecap Manis Premium Wowin (Menggunakan Garam Himalaya)</h3>
<p>Dirancang khusus untuk konsep restoran dan gerai kemitraan yang mengedepankan kualitas rasa kelas atas serta klaim bahan baku alami. Tersedia dalam kemasan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a> dan <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a> yang tampak eksklusif saat dipajang di meja saji maupun etalase depan gerai. Untuk kebutuhan isi ulang harian, tersedia <a href="/products/23">Kecap Manis Wowin Pouch 600g</a> dan <a href="/products/11">Kecap Manis Wowin Botol Plastik 625ml</a>, sedangkan untuk produksi skala komersial tersedia <a href="/products/26">Kecap Manis Wowin Jerigen 6,2 Kg</a> serta <a href="/products/24">Kecap Manis Wowin Jerigen 26 Kg</a>.</p>

<h3>2. Lini Kecap Manis Rajaku (Ekstra Gurih 22% Sari Kedelai Hitam)</h3>
<p>Memiliki kandungan 22% sari ekstrak kedelai hitam yang memberikan ledakan rasa <em>umami</em> dan aroma karamel yang kuat ketika bersentuhan dengan suhu tinggi. Produk ini sangat ideal untuk menu tumisan cepat (<em>stir-fry</em>), nasi goreng kemitraan, mie tek-tek, dan olesan bakaran. Pilihan kemasannya mencakup <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> untuk takaran praktis di stasiun masak serta <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a> untuk efisiensi biaya bahan baku.</p>

<h3>3. Lini Kecap Manis Jangkar (Solusi Ekonomis Volume Tinggi)</h3>
<p>Bagi jaringan kemitraan dengan harga jual menu yang sangat kompetitif seperti paket nasi kotak hemat, warung tenda kemitraan, atau angkringan modern, lini Jangkar menawarkan keseimbangan warna cokelat kehitaman yang pekat dan rasa manis legit dengan struktur harga paling bersahabat. Tersedia dalam varian <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a>.</p>

<h3>4. Lini Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Kelengkapan kondimen pendamping disempurnakan oleh <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a> dan <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a> yang diracik dari cabai segar pilihan dengan kekentalan stabil—cocok untuk cocolan gorengan, <em>topping</em> mie pedas, maupun campuran saus asam manis. Sementara itu, <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a> berfungsi menjaga kesegaran acar timun, kuah bakso, pempek, serta marinasi daging agar bebas bau amis dan memiliki cita rasa asam yang bersih.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-kemasan-kemitraan">Tabel Komparasi Kemasan untuk Starter Kit Mitra &amp; Dapur Operasional</h2>

<p>Agar divisi operasional dan pengembangan bisnis Anda dapat merancang struktur paket awal maupun pengiriman rutin secara presisi, tabel berikut memetakan kombinasi produk resmi PT Wowin Purnomo Putera berdasarkan skala gerai:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kategori Produk</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Starter Kit / Booth</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Resto &amp; Central Kitchen</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Karakteristik &amp; Aplikasi Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Wowin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/17">Botol 380g</a>, <a href="/products/16">Botol 192g</a>, <a href="/products/23">Pouch 600g</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26">Jerigen 6,2 Kg</a> &amp; <a href="/products/24">Jerigen 26 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Garam Himalaya kaya mineral &amp; karamelisasi gula merah alami untuk olesan bakaran &amp; hidangan utama.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/47">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">22% sari ekstrak kedelai hitam, rasa gurih kuat, tahan suhu tinggi untuk nasi goreng &amp; mie.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Jangkar</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/46">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Warna pekat &amp; manis seimbang, sangat ekonomis untuk semur, kuah celup, dan paket hemat.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Saos Sambal Cabe Tani</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/51">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/52">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pedas mantap bertekstur kental untuk cocolan <em>fried chicken</em>, sosis bakar, &amp; bakso.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Cuka Makan Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/42">Botol 150ml</a> (Paket Karton)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/42">Botol 150ml</a> (Grosir Dus)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tingkat keasaman presisi &amp; higienis untuk pembuatan acar segar dan pelengkap hidangan berkuah.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-efisiensi-hpp-kemitraan">Simulasi Penghematan HPP &amp; Margin Distribusi Manajemen Pusat</h2>

<p>Mengonsolidasikan paket bumbu dapur lengkap untuk kemitraan usaha kuliner melalui skema grosir B2B memberikan keuntungan finansial ganda: menekan Harga Pokok Penjualan (HPP) per porsi di tingkat gerai sekaligus menciptakan sumber pendapatan berulang (<em>recurring revenue</em>) bagi manajemen pusat dari selisih harga distribusi.</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Simulasi Operasional Jaringan 30 Gerai Aktif:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Volume Serapan Rutin Bulanan:</strong> Rata-rata setiap gerai menghabiskan 3 unit <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a>, 3 unit <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a>, dan 12 botol <a href="/products/42">Cuka Makan Rajaku 150ml</a> per bulan (total setara lebih dari 1.100 kg kondimen cair untuk 30 gerai).</li>
        <li><strong>Efisiensi Kemasan Food Service vs Eceran:</strong> Beralih dari pembelian botol kecil di pasar ritel ke kemasan jerigen 6,2 kg dan 26 kg dari pabrik memangkas biaya bahan baku sebesar <strong>22% hingga 30% per kilogram</strong>.</li>
        <li><strong>Kestabilan Takaran Sajian:</strong> Viskositas kecap dan saos yang kental membuat penggunaan takaran per porsi (12–15 gram) lebih hemat hingga 18% karena warna dan rasa langsung mengikat kuat pada makanan tanpa perlu penuangan berlebih.</li>
        <li><strong>Kemudahan Perangkat Pembukaan Gerai Baru:</strong> Untuk setiap mitra baru yang bergabung, manajemen pusat dapat menyertakan paket perdana berisi botol 500ml dan 380g sebagai perangkat <em>display</em> meja saji yang rapi dan profesional.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="tahapan-kerjasama-pengadaan">Tahapan Menyusun Kontrak Suplai Rutin Bersama Wowin Food</h2>

<p>Bagi Anda yang sedang merintis konsep kemitraan baru maupun yang tengah mengelola puluhan cabang di berbagai kota, membangun sistem rantai pasok langsung dengan pabrik produsen kini sangat mudah. Anda juga dapat mempelajari strategi pengelolaan rantai pasok di artikel kami mengenai <a href="/artikels/suplai-bahan-baku-bumbu-untuk-usaha-franchise-kuliner">suplai bahan baku bumbu untuk usaha franchise kuliner</a> serta panduan memilih <a href="/artikels/pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik">pabrik produsen kecap kedelai hitam kualitas terbaik</a> untuk memperluas wawasan operasional bisnis Anda.</p>

<ol>
    <li><strong>Konsultasi Komposisi Menu &amp; Pemetaan Kebutuhan:</strong> Hubungi tim pemasaran B2B PT Wowin Purnomo Putera untuk mendiskusikan profil menu unggulan Anda, jumlah cabang eksisting, serta target harga HPP per porsi yang ingin dicapai.</li>
    <li><strong>Pengujian Sampel oleh Tim R&amp;D (Uji Masak):</strong> Lakukan pengujian aplikatif terhadap produk Kecap Manis Wowin, Rajaku, Jangkar, Saos Sambal Cabe Tani, dan Cuka Makan Rajaku guna mengunci rumus takaran gramasi yang paling pas untuk buku SOP mitra Anda.</li>
    <li><strong>Penetapan Bundling Starter Kit &amp; Repeat Order:</strong> Susun daftar kombinasi kemasan—misalnya kombinasi botol 380g/500ml untuk paket perdana pembukaan gerai dan kemasan jerigen 6,2 kg atau 26 kg untuk suplai isi ulang bulanan.</li>
    <li><strong>Penjadwalan Pengiriman Terpusat atau Multi-Titik:</strong> Sepakati jadwal pengiriman berkala menuju gudang logistik pusat Anda maupun distribusi ke titik depo regional agar seluruh mitra tidak pernah mengalami kekosongan stok di saat jam sibuk.</li>
</ol>

<h2 id="faq-paket-bumbu-kemitraan">Pertanyaan Umum (FAQ) Pengadaan Kemitraan Kuliner</h2>

<h3>1. Apakah PT Wowin Purnomo Putera dapat melayani kombinasi kecap, saos sambal, dan cuka dalam satu pengiriman?</h3>
<p>Tentu saja. Keunggulan utama bermitra langsung dengan PT Wowin Purnomo Putera adalah tersedianya lini produk terpadu mulai dari Kecap Manis (Wowin, Rajaku, Jangkar), Saos Sambal Cabe Tani, hingga Cuka Makan Rajaku yang dapat digabungkan dalam satu pesanan distribusi resmi.</p>

<h3>2. Kemasan apa yang paling direkomendasikan untuk dimasukkan ke dalam paket perdana (starter kit) mitra baru?</h3>
<p>Untuk paket pembukaan gerai baru, kami sangat merekomendasikan kombinasi <a href="/products/17">Kecap Manis Wowin Botol 380g</a> atau <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> bersama <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a> dan <a href="/products/42">Cuka Makan Rajaku 150ml</a> karena praktis ditata di gerobak/meja kerja, kemudian diikuti pengiriman <a href="/products/26">Jerigen 6,2 Kg</a> untuk stok cadangan produksi.</p>

<h3>3. Bagaimana jaminan konsistensi rasa untuk cabang kemitraan yang tersebar di luar kota?</h3>
<p>Seluruh produk diproduksi secara terpusat di fasilitas pabrik PT Wowin Purnomo Putera dengan pengawasan kualitas laboratorium yang ketat pada setiap nomor <em>batch</em>, sehingga tingkat kemanisan, kekentalan, warna, dan kepedasan dijamin 100% seragam di seluruh Indonesia.</p>

<h2>Kesimpulan: Perkuat Fondasi Ekspansi Kemitraan Anda Sekarang</h2>

<p>Keberhasilan jangka panjang sebuah jaringan bisnis kuliner tidak hanya ditentukan oleh pemasaran yang masif, melainkan oleh ketahanan rantai pasok dan keseragaman cita rasa di setiap porsi makanan yang disajikan kepada pelanggan. Mengamankan paket bumbu dapur lengkap untuk kemitraan usaha kuliner langsung dari pabrik terpercaya seperti PT Wowin Purnomo Putera adalah langkah strategis untuk melindungi reputasi merek, menyederhanakan manajemen inventaris, dan memaksimalkan profitabilitas seluruh ekosistem mitra Anda.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Menyusun Paket Suplai Bumbu Kemitraan Harga Pabrik?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan starter kit cabang baru dan kontrak suplai rutin kecap manis, saos sambal, serta cuka makan untuk jaringan kemitraan Anda bersama tim B2B PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20B2B%20Wowin%20Food%2C%20saya%20ingin%20konsultasi%20pengadaan%20Paket%20Bumbu%20Dapur%20Lengkap%20untuk%20Kemitraan%20Usaha%20Kuliner." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp B2B: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk Lengkap</a>
    </div>
</div>
HTML;

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => $blokText1,
            ],
            [
                'type' => 'image',
                'value' => $coverPath,
            ],
            [
                'type' => 'text',
                'value' => $blokText2,
            ],
            [
                'type' => 'image',
                'value' => $bodyImage1,
            ],
            [
                'type' => 'text',
                'value' => $blokText3,
            ],
            [
                'type' => 'image',
                'value' => $bodyImage2,
            ],
            [
                'type' => 'text',
                'value' => $blokText4,
            ],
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
