<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPabrikKecapManisTrenggalek1997Seeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Pabrik Kecap Manis Trenggalek Terbaik Resmi Sejak Tahun 1997';
        $slug = 'pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997';

        $coverPath = 'foto_artikel/cover-pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997.jpg';
        $bodyImage1 = 'foto_artikel/standar-produksi-cppob-pabrik-kecap-wowin-trenggalek.jpg';
        $bodyImage2 = 'foto_artikel/portofolio-produk-grosir-pt-wowin-purnomo-putera-trenggalek.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Pabrik kecap manis Trenggalek terbaik resmi sejak tahun 1997 adalah PT Wowin Purnomo Putera (Wowin Food), produsen bumbu kuliner berstandar CPPOB yang mengolah kedelai hitam pilihan, gula merah kelapa asli, dan Garam Himalaya. Seluruh lini produksinya telah mengantongi izin edar BPOM RI MD dan sertifikasi Halal resmi.</p>

<p>Memilih produsen tangan pertama dengan rekam jejak panjang adalah kunci utama kelancaran stok bagi agen sembako, toko kelontong, katering, restoran, hingga industri pangan. Kemitraan langsung bersama pabrik memberi kepastian mutu seragam sekaligus struktur harga grosir yang kompetitif.</p>

<p>Berawal dari komitmen menjaga cita rasa kuliner Nusantara, PT Wowin Purnomo Putera berkembang menjadi pusat manufaktur kecap, saus sambal, saus tomat, dan cuka makan tepercaya di Jawa Timur. Perpaduan resep tradisional dengan proses higienis membuat produknya digemari keluarga maupun dapur komersial.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Profil &amp; Panduan Kemitraan PT Wowin Purnomo Putera:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#sejarah-legalitas" style="color: #15803d; text-decoration: none;">Sejarah PT Wowin Purnomo Putera Sejak 1997 &amp; Legalitas Resmi</a></li>
        <li><a href="#standar-cppob" style="color: #15803d; text-decoration: none;">Keunggulan Standar Produksi CPPOB dan Bahan Baku Pilihan</a></li>
        <li><a href="#portofolio-merek" style="color: #15803d; text-decoration: none;">Portofolio Lima Merek Resmi dan Ragam Kemasan Produk</a></li>
        <li><a href="#tabel-produk-resmi" style="color: #15803d; text-decoration: none;">Tabel Daftar Produk, Varian Kemasan, dan Segmen Pengguna</a></li>
        <li><a href="#jaringan-cabang" style="color: #15803d; text-decoration: none;">Jaringan 9 Kantor Cabang dan Pemesanan via Aplikasi My Wowin</a></li>
        <li><a href="#langkah-kemitraan" style="color: #15803d; text-decoration: none;">Langkah Praktis Pemesanan Grosir dan Kemitraan Agen</a></li>
        <li><a href="#faq-pabrik-trenggalek" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Layanan Pemesanan Resmi (FAQ)</a></li>
    </ul>
</div>

<h2 id="sejarah-legalitas">Sejarah dan Legalitas Pabrik Kecap Manis Trenggalek PT Wowin Purnomo Putera</h2>

<p>Perjalanan PT Wowin Purnomo Putera dimulai tahun 1997 di Kabupaten Trenggalek, Jawa Timur, dengan misi menghadirkan kecap manis autentik, kental alami, dan aman dikonsumsi. Berlokasi resmi di Jl. Raya No. Km 07, Duwet, Ngetal, Kecamatan Pogalan, Kabupaten Trenggalek, Jawa Timur 66371, fasilitas utama ini melayani kebutuhan rumah tangga hingga industri.</p>

<p>Selama hampir tiga dekade, perusahaan terus memodernisasi lini pemasakan, penyaringan, dan pengemasan otomatis tanpa meninggalkan karakter karamel gurih khas Jawa. Konsistensi mutu ini menjaga kepercayaan agen grosir serta pemilik rumah makan lintas generasi di Jawa dan sekitarnya.</p>

<p>Dari sisi kepatuhan regulasi pangan nasional, setiap produk keluaran fasilitas Pogalan ini dapat diverifikasi keabsahannya secara terbuka melalui portal resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a>. Selain izin edar MD yang lengkap per varian, kehalalan seluruh bahan baku, alur pengolahan, serta fasilitas penyimpanan juga telah tersertifikasi secara sah oleh <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="standar-cppob">Keunggulan Standar Produksi CPPOB di Pabrik Kecap Manis Trenggalek Terbaik Resmi Sejak Tahun 1997</h2>

<p>Keamanan pangan tidak hanya ditentukan oleh rasa akhir di atas meja makan, melainkan oleh ketertiban setiap tahapan produksi di dalam pabrik. PT Wowin Purnomo Putera menerapkan prinsip Cara Produksi Pangan Olahan yang Baik (CPPOB) secara menyeluruh untuk menjamin mutu setiap batch produksi sebelum dikirimkan ke pasar.</p>

<h3>1. Ekstraksi Kedelai Hitam Pilihan dan Gula Merah Kelapa Asli</h3>
<p>Fondasi kelezatan kecap manis berada pada mutu biji kedelai hitam berkualitas yang melalui proses pembersihan dan fermentasi terukur guna mengeluarkan sari pati gurih alami. Ekstrak tersebut kemudian dimasak perlahan bersama gula merah kelapa asli serta rempah pilihan Nusantara sehingga menghasilkan kekentalan alami yang tidak mudah encer saat dituang maupun dipanaskan di atas wajan. Pendekatan ini dapat Anda pelajari lebih dalam pada ulasan <a href="/artikels/pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik">produsen kecap kedelai hitam kualitas terbaik</a>.</p>

<h3>2. Inovasi Garam Himalaya pada Lini Kecap Manis Wowin</h3>
<p>Sebagai diferensiasi unggulan untuk segmen keluarga modern dan dapur premium, lini kecap manis Wowin diformulasikan dengan sentuhan Garam Himalaya yang bersih dan seimbang. Kandungan mineral alaminya membantu membulatkan rasa manis legit gula kelapa menjadi profil rasa gurih yang lembut di lidah tanpa sensasi rasa tajam berlebihan. Anda dapat memilih kemasan ikonik <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> atau ukuran praktis <a href="/products/51">Kecap Manis Wowin Botol Kaca 192 Gram</a> untuk kebutuhan meja makan.</p>

<h3>3. Penerapan Higienitas CPPOB dan Pengawasan Mutu Berlapis</h3>
<p>Seluruh area pemasakan dan pengisian di dalam pabrik menggunakan perpipaan serta tangki baja nirkarat (<em>stainless steel</em>) bertaraf pangan agar bebas kontaminasi logam berat. Petugas laboratorium internal rutin mengukur tingkat kekentalan, derajat kemanisan (brix), kejernihan cairan, hingga kerapatan segel tutup pada setiap siklus produksi harian. Kepatuhan higienitas ketat tersebut juga menjadikannya rujukan bagi pengelola restoran berstandar tinggi seperti diulas dalam artikel <a href="/artikels/kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran">kecap manis BPOM dan Halal resmi untuk standar restoran</a> dan mitra B2B pada panduan <a href="/artikels/pabrik-kecap-manis-terpercaya-untuk-kebutuhan-industri">pemasok kecap manis untuk kebutuhan industri</a>.</p>

<h3>4. Konsistensi Warna, Kekentalan, dan Stabilitas Pasokan Harian</h3>
<p>Bagi pengusaha katering, warung bakaran, maupun pabrik bumbu siap saji, fluktuasi warna dan tingkat kepekatan bumbu sering kali merusak standar menu pelanggan. Kehadiran pabrik kecap manis Trenggalek terbaik dengan kapasitas produksi terukur memastikan warna cokelat pekat mengilap dan aroma karamel yang sama dari pengiriman bulan pertama hingga tahun-tahun berikutnya. Stok siap kirim selalu terjaga sehingga pelaku usaha tidak perlu khawatir menghadapi kekosongan barang saat musim ramai pesanan.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="portofolio-merek">Portofolio Lima Merek Resmi dan Ragam Kemasan PT Wowin Purnomo Putera</h2>

<p>Untuk melayani beragam segmen pasar dari pasar tradisional hingga dapur hotel dan katering besar, PT Wowin Purnomo Putera memproduksi lima merek resmi di bawah satu atap pengawasan mutu. Kelengkapan portofolio ini memudahkan agen sembako serta pedagang kuliner menghemat biaya logistik karena seluruh kebutuhan kondimen dapat dipesan dalam satu faktur pengiriman terpadu.</p>

<ol>
    <li><strong>Wowin (Lini Premium Garam Himalaya):</strong> Kecap manis andalan dengan perpaduan kedelai hitam pilihan, gula merah kelapa, dan Garam Himalaya. Tersedia dalam varian <a href="/products/51">Botol Kaca 192 Gram</a> (Rp8.888), <a href="/products/52">Botol Kaca 380 Gram</a> (Rp14.999), <a href="/products/12">Botol Plastik 625 ml</a> (Rp24.999), <a href="/products/11">Kemasan Pouch 600 gr</a> (Rp25.500), serta kemasan dapur besar <a href="/products/16">Jirigen 6,2 Kg</a> (Rp198.999) dan <a href="/products/17">Jirigen 26 Kg</a> (Rp470.800).</li>
    <li><strong>Rajaku (Lini Kuliner Ekstra Gurih &amp; Cuka Makan):</strong> Dirancang khusus dengan karakter sari kedelai hitam pekat untuk tumisan, marinasi, bakaran, dan bakso-mie ayam melalui <a href="/products/54">Rajaku Hijau Botol 500 ml</a> (Rp14.300), <a href="/products/26">Rajaku Premium Gold Botol 500 ml</a> (Rp9.100), dan <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> (Rp145.000). Lini ini juga diperkuat oleh <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (Rp6.500) yang jernih dan higienis untuk kebutuhan acar serta kuah segar.</li>
    <li><strong>Jangkar (Lini Ekonomis Juara Angkringan &amp; Warung):</strong> Pilihan favorit pedagang kaki lima, angkringan, nasi goreng keliling, serta warteg yang mengejar efisiensi harga pokok penjualan tanpa mengorbankan rasa. Pilihan kemasannya mencakup <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (Rp9.999), <a href="/products/48">KM Jangkar Biru Botol 500 ml</a>, hingga kemasan curah higienis <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (Rp124.500) dan <a href="/products/46">KM Jangkar Jirigen 26 Kg</a> (Rp229.800).</li>
    <li><strong>Cabe Tani (Lini Saus Sambal Pedas Gurih):</strong> Saus sambal bertekstur kental dan berwarna merah menggugah selera untuk gorengan, pentol, cilok, siomay, dan ayam goreng krispi. Pembeli dapat memesan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> (Rp5.999), paket grosir <a href="/products/41">Saos Cabe Tani Dos</a>, <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> (Rp6.999), serta <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a> (Rp30.400).</li>
    <li><strong>Raja Tomat (Lini Saus Tomat Manis-Asam Segar):</strong> Menghadirkan sensasi tomat segar seimbang untuk sosis bakar, camilan anak, mi ayam pangsit, dan masakan tumis asam manis melalui <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> (Rp5.999), karton <a href="/products/53">Saos Raja Tomat Dus</a>, <a href="/products/37">Botol 500 ml</a> (Rp6.999), dan <a href="/products/39">Jirigen 5,2 Kg</a> (Rp22.650).</li>
</ol>

<h3 id="tabel-produk-resmi">Tabel Perbandingan Lima Merek Resmi dan Varian Kemasan Unggulan</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Merek Resmi</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Kategori &amp; Ciri Utama</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Ragam Kemasan Tersedia</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Target Pengguna Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kecap manis premium kedelai hitam &amp; Garam Himalaya</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol kaca 192g &amp; 380g, botol plastik 625ml, pouch 600g, jerigen 6,2 kg &amp; 26 kg</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Keluarga, toko ritel modern, katering premium, restoran</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kecap manis kuliner gurih &amp; cuka makan higienis</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol 500 ml (Hijau &amp; Premium Gold), jerigen 6,2 kg, cuka botol 150 ml</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Warung bakso, mie ayam, katering nasi kotak, toko sembako</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Jangkar</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kecap manis ekonomis tahan karamelisasi api besar</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol 500 ml (Merah &amp; Biru), jerigen 6,2 kg &amp; 26 kg</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Angkringan, sate, ikan bakar, nasi goreng, warteg, agen</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Cabe Tani</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Saus sambal pedas gurih kental stabil anti-encer</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kemasan bantal 600g (ball &amp; dos), botol 500 ml, jerigen 5,2 kg</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Pedagang gorengan, cilok, pentol, fried chicken, kedai jajanan</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Raja Tomat</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Saus tomat segar seimbang asam-manis ramah keluarga</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kemasan bantal 600g (ball &amp; dus), botol 500 ml, jerigen 5,2 kg</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Penjual sosis bakar, burger ekonomis, mie pangsit, warung makan</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="jaringan-cabang">Jaringan 9 Kantor Cabang dan Kemudahan Belanja Grosir via My Wowin</h2>

<p>Keunggulan logistik menjadi nilai tambah krusial bagi sebuah produsen besar agar harga produk tidak tergerus ongkos kirim antarkota. Selain berbasis di pabrik pusat Kabupaten Trenggalek, PT Wowin Purnomo Putera mengelola jaringan distribusi resmi di sembilan wilayah cabang strategis meliputi Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang.</p>

<p>Kehadiran kantor cabang tersebut mempercepat waktu pengantaran ke ribuan toko kelontong, pasar induk, dan gerai kuliner di Jawa Timur, Jawa Tengah, Daerah Istimewa Yogyakarta, Jawa Barat, hingga Banten. Untuk semakin mempermudah pencatatan pesanan ulang, seluruh mitra toko maupun pembeli ritel kini dapat langsung berbelanja melalui platform digital resmi My Wowin di situs web maupun aplikasi Android. Pelajari tata cara kulakan hemat pada panduan <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako termurah untuk belanja toko</a> serta program poin loyalitas dalam ulasan <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako">keuntungan gabung Mitra VIP My Wowin</a>.</p>

<p>Bagi agen sembako atau pengusaha kuliner yang berfokus pada varian perputaran cepat, pemilihan pabrik kecap manis Trenggalek terbaik juga berarti fleksibilitas mencampur pesanan dalam satu keranjang resmi. Anda dapat mengombinasikan stok dari lini <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml</a>, pasokan rutin <a href="/artikels/supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner">saos bantal 600g untuk pedagang kuliner</a>, hingga pasokan <a href="/artikels/grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner">grosir cuka makan 150 ml</a> dengan dukungan penuh tim penjualan resmi perusahaan.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="langkah-kemitraan">Langkah Praktis Pemesanan Grosir dan Kemitraan Usaha</h2>

<p>Memulai kerja sama pengadaan stok kecap manis, saus, dan cuka makan langsung dari produsen resmi kini sangat ringkas berkat integrasi sistem penjualan daring serta dukungan layanan cabang regional. Ikuti empat langkah mudah berikut ini agar toko atau dapur usaha Anda segera mendapatkan suplai harga tangan pertama:</p>

<ol>
    <li><strong>Registrasi Akun &amp; Pilih Cabang:</strong> Daftarkan profil toko Anda di situs atau aplikasi Android My Wowin, lalu pilih satu dari sembilan cabang terdekat sesuai lokasi pengiriman.</li>
    <li><strong>Kurasi Varian Terlaris:</strong> Pilih kombinasi stok sesuai pasar sekitar, mulai dari botol kaca Wowin untuk rumah tangga, botol 500 ml Rajaku dan Jangkar, hingga jerigen 6,2 kg dan saos bantal 600g bagi warung makan.</li>
    <li><strong>Konsultasi Partai &amp; Mitra VIP:</strong> Hubungi WhatsApp B2B resmi Wowin Food untuk pembelian karton rutin atau pengadaan industri, serta aktifkan akun Mitra VIP guna mengumpulkan poin reward setiap transaksi.</li>
    <li><strong>Pengiriman Terjadwal &amp; Aman:</strong> Setelah konfirmasi, tim gudang cabang menyiapkan pengemasan karton bergelombang standar dan mengirim pesanan sesuai rute distribusi atau ekspedisi terpercaya.</li>
</ol>

<h2 id="faq-pabrik-trenggalek">Pertanyaan Umum Seputar Layanan Pemesanan Resmi (FAQ)</h2>

<h3>1. Di mana lokasi persis pabrik pusat PT Wowin Purnomo Putera?</h3>
<p>Pabrik utama dan kantor pusat PT Wowin Purnomo Putera berlokasi di Jl. Raya No. Km 07, Duwet, Ngetal, Kecamatan Pogalan, Kabupaten Trenggalek, Jawa Timur 66371, berdiri kokoh dan beroperasi resmi sejak tahun 1997.</p>

<h3>2. Apakah seluruh merek di bawah PT Wowin Purnomo Putera sudah berizin BPOM dan Halal?</h3>
<p>Benar. Kelima merek resmi yakni Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat telah memiliki nomor izin edar resmi BPOM RI MD per kemasan serta sertifikat Halal BPJPH yang nomor registrasinya tertera jelas pada setiap label produk.</p>

<h3>3. Apakah tersedia kemasan khusus bagi restoran, warung bakaran, atau katering skala besar?</h3>
<p>Tersedia lengkap. Pelaku usaha kuliner dan pabrik olahan makanan dapat memilih kemasan hemat isi ulang berupa jerigen 6,2 kg dan 26 kg untuk lini kecap manis (Wowin, Rajaku, Jangkar) serta jerigen 5,2 kg dan bantal 600g untuk lini saus Cabe Tani dan Raja Tomat.</p>

<h3>4. Bagaimana jika toko saya berada di luar wilayah Trenggalek?</h3>
<p>Selain melayani pengiriman langsung maupun melalui sembilan kantor cabang resmi (Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang), pemesanan partai grosir juga dapat dikoordinasikan bersama admin WhatsApp resmi untuk menjangkau kota-kota lain melalui jaringan ekspedisi terpercaya.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Keberhasilan usaha ritel sembako dan bisnis kuliner sangat bergantung pada kestabilan pasokan bumbu yang lezat, legal, dan bernilai jual kompetitif. Menggandeng PT Wowin Purnomo Putera sebagai pabrik kecap manis Trenggalek terbaik resmi sejak tahun 1997 memberikan ketenangan usaha jangka panjang berkat kelengkapan portofolio lima merek tepercaya, penerapan standar produksi CPPOB bersertifikat BPOM RI dan Halal, serta jaringan distribusi resmi yang siap melayani pertumbuhan bisnis Anda.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Bermitra Langsung dengan Pabrik Resmi PT Wowin Purnomo Putera?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan kulakan toko sembako, agen grosir, maupun pasokan dapur katering Anda sekarang dan dapatkan penawaran harga pabrik beserta aktivasi Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20PT%20Wowin%20Purnomo%20Putera%2C%20saya%20tertarik%20mengetahui%20daftar%20harga%20grosir%20langsung%20pabrik%20dan%20kemitraan%20My%20Wowin." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk Resmi My Wowin</a>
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
