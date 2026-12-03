<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelRekomendasiKecapIkanBakarTerbaik2026HematHppSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Rekomendasi Kecap Ikan Bakar Terbaik 2026 yang Hemat HPP';
        $slug = 'rekomendasi-kecap-ikan-bakar-terbaik-2026-yang-hemat-hpp';

        $coverPath = 'foto_artikel/cover-rekomendasi-kecap-ikan-bakar-terbaik-2026-yang-hemat-hpp.jpg';
        $bodyImage1 = 'foto_artikel/bumbu-oles-kecap-ikan-bakar-karamel-alami-wowin.jpg';
        $bodyImage2 = 'foto_artikel/sajian-ikan-bakar-restoran-hemat-hpp-kecap-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Menemukan rekomendasi kecap ikan bakar terbaik 2026 yang hemat HPP merupakan kunci sukses bagi pengelola restoran seafood, warung tenda sari laut, pengusaha kedai gurame bakar, hingga penyedia jasa katering dalam menjaga kelezatan sajian sekaligus mengamankan margin keuntungan per porsi. Di tengah kenaikan biaya bahan baku pangan laut dan ikan air tawar segar, ketepatan memilih bumbu oles panggangan menentukan apakah cita rasa hidangan Anda mampu memikat pelanggan untuk terus datang kembali.</p>

<p>Berbeda dengan olahan daging sapi maupun ayam yang berserat tebal, daging ikan segar memiliki tekstur yang jauh lebih lembut serta kandungan air alami lebih tinggi. Apabila juru masak menggunakan bumbu encer dengan pemanis sintetis, cairan olesan akan cepat menetes ke atas bara arang tanpa membentuk lapisan karamel yang menempel di kulit ikan, bahkan rentan menghasilkan kerak gosong beraroma pahit.</p>

<p>Sebagai perusahaan manufaktur bumbu pangan nasional yang berdiri sejak tahun 1997 di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) menghadirkan solusi pasokan bumbu dapur tangan pertama berstandar Cara Produksi Pangan Olahan yang Baik (CPPOB). Seluruh lini produk kami telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta mengantongi sertifikat dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a> untuk menunjang kelancaran operasional usaha kuliner Anda.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Kuliner &amp; Efisiensi Dapur Ikan Bakar:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#karakter-khusus-kecap-ikan-bakar" style="color: #b45309; text-decoration: none;">Mengapa Bumbu Oles Ikan Bakar Memerlukan Formula Khusus?</a></li>
        <li><a href="#pilihan-produk-kecap-ikan-bakar-wowin" style="color: #b45309; text-decoration: none;">Daftar Varian Kecap Unggulan Produksi PT Wowin Purnomo Putera</a></li>
        <li><a href="#tabel-spesifikasi-kecap-ikan-bakar" style="color: #b45309; text-decoration: none;">Tabel Perbandingan Karakter Rasa, Menu Ikan, &amp; Kemasan Komersial</a></li>
        <li><a href="#rahasia-teknik-double-glaze-anti-lengket" style="color: #b45309; text-decoration: none;">Rahasia Bumbu Marinasi &amp; Teknik Bakar Double-Glaze Anti Lengket</a></li>
        <li><a href="#simulasi-penghematan-hpp-resto-sari-laut" style="color: #b45309; text-decoration: none;">Simulasi Penghematan HPP Bulanan Dapur Restoran &amp; Sari Laut</a></li>
        <li><a href="#cara-kontrak-suplai-jerigen-pabrik" style="color: #b45309; text-decoration: none;">Cara Pesan Stok Jerigen Langsung Pabrik &amp; Manfaat Mitra VIP</a></li>
        <li><a href="#faq-kecap-ikan-bakar-komersial" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Dapur Ikan Bakar &amp; Pembelian Grosir</a></li>
    </ul>
</div>

<h2 id="karakter-khusus-kecap-ikan-bakar">Mengapa Bumbu Oles Ikan Bakar Memerlukan Formula Khusus?</h2>

<p>Para pemilik rumah makan gurame, nila, kakap merah, maupun baronang bakar memahami bahwa keberhasilan hidangan panggang ditentukan oleh dua momen penting: meresapnya aroma rempah ke dalam daging putih yang lembut dan terbentuknya kilau karamel cokelat keemasan pada bagian kulit luar tanpa merobek serat ikan ketika dibalik di atas jepit kawat panggangan.</p>

<p>Mencari rekomendasi kecap ikan bakar terbaik yang tepat berarti memilih produk yang kekentalannya berasal dari karamelisasi gula merah kelapa murni dan ekstrak kedelai hitam berkualitas. Ketika olesan pekat tersebut bertemu panas arang batok kelapa, molekul gula kelapa membentuk lapisan karamel mengkilap (<em>glistening glaze</em>) yang mengunci kesegaran sari daging ikan di bagian dalam sekaligus menyebarkan aroma asap harum khas kuliner Nusantara.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="pilihan-produk-kecap-ikan-bakar-wowin">Daftar Rekomendasi Kecap Ikan Bakar Terbaik 2026 yang Hemat HPP dari PT Wowin</h2>

<p>Setiap segmen usaha boga memiliki kebutuhan profil rasa dan target harga jual per porsi yang berbeda—mulai dari kedai pecel nila dan lele kaki lima, rumah makan lesehan keluarga, hingga restoran seafood berbintang. Berikut lini produk resmi PT Wowin Purnomo Putera yang dapat disesuaikan dengan karakter dapur Anda:</p>

<h3>1. Lini Kecap Manis Wowin Garam Himalaya (Restoran Seafood &amp; Hidangan Keluarga Premium)</h3>
<p>Memadukan gula merah kelapa asli, sari kedelai hitam pilihan, dan Garam Kristal Pink Himalaya kaya mineral sehingga menghasilkan rasa manis-gurih yang halus tanpa rasa asin tajam. Untuk kebutuhan olesan dapur dalam skala besar, gunakan kemasan curah <a href="/products/16">Kecap Manis Wowin Jirigen 6,2 Kg</a> dan ukuran jumbo <a href="/products/17">Kecap Manis Wowin Jirigen 26 Kg</a>. Sementara untuk racikan sambal kecap cocolan di meja tamu, sediakan botol kaca elegan <a href="/products/52">Kecap Manis Wowin 380 Gram</a>, <a href="/products/51">Botol Kaca 192 Gram</a>, maupun kemasan isi ulang praktis <a href="/products/11">Pouch 600 gr</a>.</p>

<h3>2. Lini Kecap Manis Rajaku (22% Sari Ekstrak Kedelai Hitam — Aroma Panggang Ekstra Mantap)</h3>
<p>Mengandung 22% sari ekstrak kacang kedelai hitam yang kaya asam amino umami alami, menjadikan bumbu oles langsung harum menggugah selera pada sajian gurame bakar madu, ikan kuwe bakar kecap Jimbaran, hingga bawal bakar rempah. Pilihan favorit pelaku boga tersedia pada kemasan ekonomis dapur <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> serta botol meja persiapan <a href="/products/26">Rajaku Premium Gold 500 ml</a> dan <a href="/products/54">Kecap Manis Rajaku Hijau 500 ml</a>.</p>

<h3>3. Lini Kecap Manis Jangkar (Juara Efisiensi HPP Warung Sari Laut &amp; Lesehan)</h3>
<p>Dirancang khusus menghadapi suhu tinggi panggangan arang warung tenda sari laut, pecel lele, dan kedai nila bakar yang melayani puluhan pesanan serentak di jam makan malam. Warna cokelat karamelnya cepat merata pada kulit ikan dengan takaran oles yang sangat irit melalui varian <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a>, <a href="/products/46">KM Jangkar Jirigen 26 Kg</a>, dan <a href="/products/47">KM Jangkar Merah 500 ml</a>.</p>

<h3>4. Pelengkap Marinasi &amp; Sambal Ikan Bakar: Cuka Makan Rajaku &amp; Saos Cabe Tani</h3>
<p>Untuk menghilangkan bau lumpur pada ikan air tawar maupun amis ikan laut sebelum dibumbui, bilas sebentar ikan dengan sedikit <a href="/products/35">Cuka Makan Rajaku 150 ml</a> sebelum dioles bumbu marinasi. Sementara bagi menu ikan bakar pedas-manis dan cocolan pendamping, padukan bumbu kecap bersama <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> atau kemasan dapur <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-spesifikasi-kecap-ikan-bakar">Tabel Perbandingan Karakter Rasa, Menu Ikan, &amp; Kemasan Komersial</h2>

<p>Sebagai acuan tim dapur dan bagian pembelian usaha kuliner dalam menentukan rekomendasi kecap ikan bakar terbaik sesuai segmen menu, berikut tabel pemetaan lengkap varian PT Wowin Purnomo Putera:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Merek &amp; Varian Produk</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Dapur &amp; Meja</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Keunggulan Saat Dibakar</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Rekomendasi Jenis Ikan &amp; Konsep Usaha</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Wowin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/16">Jirigen 6,2 Kg</a>, <a href="/products/17">26 Kg</a>, <a href="/products/52">Botol 380g</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Garam Himalaya &amp; gula kelapa murni; kilau karamel mewah &amp; lembut.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kakap merah, kerapu, gurame keluarga; restoran seafood modern &amp; hotel.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Rajaku Premium Gold</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/28">Jirigen 6,2 Kg</a>, <a href="/products/26">Botol 500 ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">22% sari kedelai hitam; rasa umami gurih meresap kuat ke daging ikan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Gurame bakar madu, patin bakar, baronang; rumah makan lesehan &amp; katering.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>KM Jangkar Merah</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Jirigen 6,2 Kg</a>, <a href="/products/46">26 Kg</a>, <a href="/products/47">Botol 500 ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tahan panas bara arang tinggi &amp; warna cokelat rata paling hemat takaran.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Nila bakar, lele bakar, bawal, tongkol; warung tenda sari laut &amp; lamongan.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Cabe Tani &amp; Cuka Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/42">Cabe Tani 500 ml</a>, <a href="/products/44">5,2 Kg</a>, <a href="/products/35">Cuka 150 ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Penyeimbang asam segar penetral amis serta olesan pedas-manis cerah.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Campuran bumbu bakar pedas-manis, cocolan sambal kecap, &amp; acar timun.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="rahasia-teknik-double-glaze-anti-lengket">Rahasia Bumbu Marinasi &amp; Teknik Bakar Double-Glaze Anti Lengket</h2>

<p>Banyak juru masak mengeluhkan kulit ikan bakar yang robek menempel pada besi panggangan atau gosong hitam sebelum bagian tengah daging matang sempurna. Terapkan panduan teknik <em>double-glaze</em> profesional berikut ini untuk memaksimalkan performa rekomendasi kecap ikan bakar di dapur Anda:</p>

<ol>
    <li><strong>Belah Punggung &amp; Bilas Jeruk Nipis / Cuka:</strong> Belah ikan gurame atau kakap melebar (<em>butterfly cut</em>) agar ketebalannya seragam saat dibakar, lalu bilas singkat memakai perasan jeruk nipis atau beberapa tetes <a href="/products/35">Cuka Makan Rajaku 150 ml</a> selama 5 menit sebelum dicuci bersih guna menghilangkan lendir dan bau lumpur.</li>
    <li><strong>Bakar Awal dengan Bumbu Kuning Halus + Minyak Nabati:</strong> Pada 5 menit pertama di atas bara arang bersuhu sedang, panggang ikan hanya menggunakan olesan tipis bumbu rempah halus (bawang putih, bawang merah, ketumbar sangrai, kunyit, jahe, dan sedikit minyak sayur) hingga 70% matang agar permukaan kulit kencang dan tidak lengket di kawat penjepit.</li>
    <li><strong>Racik Glazur Kecap Kental di Tahap Kedua:</strong> Campurkan 4 sendok makan <a href="/products/28">Kecap Manis Rajaku</a> atau <a href="/products/16">Kecap Manis Wowin</a> bersama 1 sendok makan margarin cair, parutan bawang putih tumis, serta sedikit <a href="/products/42">Saos Cabe Tani 500 ml</a> bila pelanggan memesan level pedas manis.</li>
    <li><strong>Lakukan Dua Kali Olesan Singkat Menjelang Angkat:</strong> Oleskan racikan kecap pada kedua sisi ikan secara merata saat ikan hampir matang sempurna (2–3 menit terakhir di atas bara), sehingga gula kelapa alami langsung terkaramelisasi wangi mengkilap tanpa sempat gosong pahit.</li>
</ol>

<h2 id="simulasi-penghematan-hpp-resto-sari-laut">Simulasi Penghematan HPP Bulanan Dapur Restoran &amp; Sari Laut</h2>

<p>Beralih ke pasokan jerigen komersial langsung dari PT Wowin Purnomo Putera membawa dampak langsung pada efisiensi Biaya Pokok Penjualan (HPP) dapur ikan bakar Anda setiap bulan:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Perhitungan Nyata Pengendalian Food Cost Usaha Ikan Bakar:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Pemangkasan Biaya Kemasan hingga 25% per Kilogram:</strong> Membeli <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (Rp124.500), <a href="/products/28">Rajaku Premium Gold 6,2 Kg</a> (Rp145.000), maupun <a href="/products/16">Wowin Jirigen 6,2 Kg</a> memberikan harga per gram bumbu yang jauh lebih rendah ketimbang membeli kemasan ritel berulang-ulang di pasar eceran.</li>
        <li><strong>Irit Takaran Olesan 15%–20% per Ekor Ikan:</strong> Berkat viskositas kental alami sari kedelai hitam dan karamel gula merah kelapa, takaran 18–22 gram racikan bumbu oles per ekor gurame ukuran 600 gram sudah menyelimuti seluruh permukaan ikan secara berkilau tanpa menetes terbuang ke arang.</li>
        <li><strong>Efisiensi Ekstra di Kemasan Jumbo 26 Kg:</strong> Bagi rumah makan seafood berkapasitas ratusan porsi harian atau dapur sentral waralaba ikan bakar, pengadaan <a href="/products/17">Wowin Jirigen 26 Kg</a> (Rp470.800) dan <a href="/products/46">KM Jangkar Jirigen 26 Kg</a> (Rp229.800) menekan modal bumbu per porsi ke angka paling ekonomis sepanjang tahun 2026.</li>
        <li><strong>Keuntungan Poin Loyalitas Mitra VIP:</strong> Setiap pengadaan stok rutin bulanan melalui ekosistem resmi My Wowin mengumpulkan poin Mitra VIP yang bernilai ekonomis bagi pengelola restoran maupun katering.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="cara-kontrak-suplai-jerigen-pabrik">Cara Pesan Stok Jerigen Langsung Pabrik &amp; Manfaat Mitra VIP</h2>

<p>PT Wowin Purnomo Putera membuka jalur pemesanan langsung bagi pengusaha ikan bakar pemula hingga jaringan restoran seafood multi-cabang. Sebagai referensi tambahan penghematan dapur boga, pelajari pula artikel <a href="/artikels/kecap-manis-jerigen-terbaik-untuk-usaha-ayam-bakar">kecap manis jerigen terbaik untuk usaha ayam bakar</a> serta panduan <a href="/artikels/cara-menekan-hpp-usaha-kuliner-dengan-kecap-jerigen">cara menekan HPP usaha kuliner dengan kecap jerigen</a>:</p>

<ol>
    <li><strong>Konsultasi Varian &amp; Uji Rasa Resep Ikan Bakar:</strong> Hubungi tim B2B PT Wowin Purnomo Putera melalui WhatsApp resmi untuk berkonsultasi mengenai perbandingan karakter rasa antara Wowin Garam Himalaya, Rajaku 22% Kedelai Hitam, serta Jangkar Merah.</li>
    <li><strong>Gabungkan Kebutuhan Dapur Belakang &amp; Meja Saji:</strong> Pesan <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> atau <a href="/products/28">Rajaku 6,2 Kg</a> untuk stasiun pembakaran, sekaligus padukan dengan botol kaca meja <a href="/products/52">Wowin 380 Gram</a> dan <a href="/products/51">192 Gram</a> untuk racikan sambal kecap pelanggan.</li>
    <li><strong>Kelengkapan Dokumen Legalitas Pangan:</strong> Seluruh produk memenuhi standar <a href="/artikels/kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran">kecap manis BPOM dan Halal resmi untuk standar restoran</a> dan siap mendukung kelancaran proses audit kehalalan rumah makan Anda.</li>
    <li><strong>Pengiriman Terjadwal &amp; Akumulasi Poin Mitra VIP:</strong> Stok dikirimkan dalam kondisi segel jerigen maupun karton utuh dari pabrik atau cabang terdekat disertai pencatatan poin loyalitas Mitra VIP.</li>
</ol>

<h2 id="faq-kecap-ikan-bakar-komersial">Pertanyaan Umum (FAQ) Dapur Ikan Bakar &amp; Pembelian Grosir</h2>

<h3>1. Varian mana yang paling cocok jika warung ikan bakar kami mengejar rasa gurih kuat sekaligus harga modal hemat?</h3>
<p>Untuk perpaduan rasa gurih kedelai hitam yang kuat dan efisiensi biaya tinggi, Anda dapat memilih <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> atau mengombinasikannya 1:1 dengan <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a>. Kombinasi ini sangat populer dipakai kedai nila dan gurame bakar berskala ratusan porsi harian.</p>

<h3>2. Mengapa olesan bumbu ikan bakar berbahan gula merah kelapa tidak mudah pahit saat dibakar di atas arang?</h3>
<p>Gula merah kelapa murni memiliki profil karamelisasi bertahap yang menghasilkan warna cokelat keemasan berkilau dan aroma manis harum ketika terkena panas bara api, sehingga tidak cepat membentuk kerak karbon pahit selama teknik pengolesan kecap dilakukan pada tahap akhir pembakaran.</p>

<h3>3. Apakah pemilik warung atau agen sembako bisa memesan kemasan botol 500 ml maupun jerigen dalam jumlah campuran?</h3>
<p>Tentu saja. Anda dapat memesan jerigen komersial 6,2 kg atau 26 kg bersamaan dengan kemasan botol plastik praktis yang juga banyak dicari pada layanan <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml murah untuk toko agen</a> maupun memesan langsung melalui aplikasi My Wowin.</p>

<h2>Kesimpulan: Sajikan Ikan Bakar Berkualitas Restoran dengan Profit Maksimal</h2>

<p>Memilih bahan bumbu oles yang tepat memberi dampak langsung pada kepuasan lidah tamu sekaligus kesehatan laporan keuangan usaha kuliner Anda setiap bulan. Mengandalkan rekomendasi kecap ikan bakar terbaik 2026 yang hemat HPP dari rangkaian merek resmi PT Wowin Purnomo Putera—Wowin Garam Himalaya, Rajaku 22% Sari Kedelai Hitam, serta Jangkar Merah—memastikan dapur ikan bakar Anda menghadirkan kilau karamel sempurna, rasa gurih autentik bersertifikat BPOM RI serta Halal BPJPH, dan harga grosir tangan pertama langsung dari pabrik.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Tekan HPP Bumbu Dapur Restoran &amp; Warung Ikan Bakar Anda Sekarang?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan pasokan jerigen 6,2 kg, jerigen 26 kg, botol meja, dan pendaftaran Mitra VIP langsung bersama tim B2B resmi PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20B2B%20Wowin%20Food%2C%20saya%20pemilik%20usaha%20ikan%20bakar%20ingin%20tanya%20harga%20jerigen%20kecap%20langsung%20pabrik." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp B2B: 0851-4770-4793</a>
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
