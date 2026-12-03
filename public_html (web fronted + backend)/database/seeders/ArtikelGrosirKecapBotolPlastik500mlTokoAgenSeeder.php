<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelGrosirKecapBotolPlastik500mlTokoAgenSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Grosir Kecap Botol Plastik 500 ml Murah untuk Toko Agen';
        $slug = 'grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen';

        $coverPath = 'foto_artikel/cover-grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen.jpg';
        $bodyImage1 = 'foto_artikel/varian-kecap-botol-plastik-500-ml-rajaku-jangkar-agen.jpg';
        $bodyImage2 = 'foto_artikel/distribusi-toko-agen-kecap-botol-plastik-500-ml-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Menyediakan stok grosir kecap botol plastik 500 ml murah untuk toko agen langsung dari pabrik produsen merupakan langkah cerdas dalam mempercepat perputaran modal harian sekaligus mempertebal keuntungan bersih usaha perdagangan bahan pokok. Format kemasan botol plastik berukuran setengah liter kini menjadi salah satu item paling cepat terjual di pasar tradisional maupun toko kelontong modern, sebab ukurannya sangat pas bagi keluarga maupun pedagang makanan skala menengah.</p>

<p>Berbeda dari kemasan botol kaca yang berbobot berat serta rawan pecah saat ditumpuk di dalam kendaraan pengangkut, botol plastik PET <em>food-grade</em> jauh lebih tangguh, aman dikirim ke berbagai daerah, dan mudah disusun rapi di rak pajangan toko. Pembeli dari kalangan ibu rumah tangga, pengelola warung makan, hingga pedagang kaki lima kerap memilih ukuran 500 ml karena praktis dituang langsung di dapur sekaligus mudah dibawa pulang tanpa risiko bocor di dalam tas belanja.</p>

<p>Berdiri sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) hadir sebagai mitra manufaktur tangan pertama untuk seluruh kebutuhan bumbu cair berkualitas tinggi. Seluruh proses produksi menerapkan standar Cara Produksi Pangan Olahan yang Baik (CPPOB) dengan jaminan izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta sertifikasi kehalalan dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>, sehingga mitra toko dan agen dapat memasarkan produk dengan rasa tenang dan penuh percaya diri.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pasokan Agen Sembako:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#mengapa-botol-plastik-500ml-paling-laris" style="color: #b45309; text-decoration: none;">Mengapa Ukuran Botol Plastik Setengah Liter Menjadi Primadona Toko Agen?</a></li>
        <li><a href="#keunggulan-kemasan-pet-500ml" style="color: #b45309; text-decoration: none;">Keunggulan Lini Kecap Botol Plastik Produksi PT Wowin Purnomo Putera</a></li>
        <li><a href="#katalog-varian-botol-plastik-agen" style="color: #b45309; text-decoration: none;">Katalog Varian Kecap Botol Plastik 500 ml &amp; Pendamping untuk Agen</a></li>
        <li><a href="#tabel-spesifikasi-dan-pasar-500ml" style="color: #b45309; text-decoration: none;">Tabel Spesifikasi Varian, Karakter Rasa, &amp; Target Konsumen Toko</a></li>
        <li><a href="#simulasi-margin-agen-botol-500ml" style="color: #b45309; text-decoration: none;">Simulasi Keuntungan Kartonan &amp; Efisiensi Logistik bagi Toko Agen</a></li>
        <li><a href="#prosedur-order-mix-karton-pabrik" style="color: #b45309; text-decoration: none;">Cara Order Partai Karton Campur Varian &amp; Keuntungan Mitra VIP</a></li>
        <li><a href="#faq-grosir-kecap-500ml-agen" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Kemitraan Agen &amp; Pengadaan Stok Karton</a></li>
    </ul>
</div>

<h2 id="mengapa-botol-plastik-500ml-paling-laris">Mengapa Ukuran Botol Plastik Setengah Liter Menjadi Primadona Toko Agen?</h2>

<p>Dalam tata kelola stok toko sembako dan agen grosir daerah, keseimbangan antara harga beli terjangkau, keamanan pengiriman, serta kecepatan laku barang menentukan sehat tidaknya arus kas bulanan. Ukuran botol 500 ml berdiri tepat di titik temu kebutuhan pasar: lebih hemat dibandingkan membeli berkali-kali kemasan sachet kecil, namun tetap jauh lebih ringan di kantong pembeli ritel daripada harus langsung menebus jerigen besar 6,2 kg.</p>

<p>Memasok grosir kecap botol plastik langsung dari pabrik memastikan toko Anda selalu siap melayani permintaan beragam segmen sekaligus. Mulai dari pedagang mie ayam keliling yang membutuhkan dua hingga tiga botol per hari untuk stok gerobak, pengelola panitia bingkisan sembako yang mengutamakan kemasan kokoh anti-pecah di dalam kantong paket, hingga keluarga besar yang memasak setiap hari, semuanya mengandalkan botol ulir berkapasitas setengah liter ini.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-kemasan-pet-500ml">6 Keunggulan Grosir Kecap Botol Plastik 500 ml Murah untuk Toko Agen dari PT Wowin</h2>

<p>Sebagai perusahaan manufaktur bumbu masak yang telah melayani pedagang dan konsumen Nusantara lebih dari dua dekade, PT Wowin Purnomo Putera merancang kemasan botol plastik komersial dengan enam keunggulan nyata bagi mitra distributor dan toko agen:</p>

<ol>
    <li><strong>Material Botol PET Food-Grade Beralur Ergonomis:</strong> Bodi botol plastik dicetak menggunakan material tebal berpola alur horizontal yang kokoh, tidak mudah penyok ketika kardus ditumpuk tinggi di gudang agen, serta nyaman digenggam saat menuangkan kecap di dapur sibuk.</li>
    <li><strong>Tutup Ulir Merah Rapat Anti-Tumpah &amp; Higienis:</strong> Sistem segel tutup ulir merah melindungi kemurnian isi kecap dari kontaminasi udara luar sekaligus menjaga kebersihan bibir botol selama proses pengantaran kargo maupun pemakaian berulang di meja saji.</li>
    <li><strong>Ekstraksi Kedelai Hitam Pilihan &amp; Gula Merah Kelapa Asli:</strong> Formula bumbu dibuat melalui fermentasi kedelai hitam berkualitas yang berpadu bersama gula kelapa murni—bahkan mencapai kandungan 22% sari ekstrak kedelai pada lini Rajaku—sehingga rasa manis-gurihnya meresap kuat di setiap masakan.</li>
    <li><strong>Efisiensi Bobot Kirim untuk Pengadaan Luar Kota:</strong> Karena bobot botol plastik jauh lebih ringan dibandingkan kaca tebal, agen grosir dapat memuat jumlah karton lebih banyak dalam satu kali pengiriman ekspedisi truk atau kargo tanpa membengkakkan ongkos kirim.</li>
    <li><strong>Harga Pabrik Tangan Pertama &amp; Poin Loyalitas Mitra VIP:</strong> Pengambilan stok langsung dari PT Wowin Purnomo Putera memotong margin tengkulak berlapis, sekaligus mencatat akumulasi poin hadiah resmi bagi akun anggota Mitra VIP.</li>
    <li><strong>Jaminan Legalitas Resmi BPOM RI &amp; Sertifikasi Halal:</strong> Setiap label botol mencantumkan nomor izin edar BPOM RI MD, logo Halal BPJPH, kode produksi, dan tanggal kedaluwarsa yang jelas guna memudahkan penjualan baik ke warung tradisional maupun minimarket modern.</li>
</ol>

<h2 id="katalog-varian-botol-plastik-agen">Katalog Varian Kecap Botol Plastik 500 ml &amp; Pendamping untuk Agen</h2>

<p>Dengan menyetok lengkap varian grosir kecap botol plastik dari PT Wowin Purnomo Putera, toko agen Anda tidak akan kehilangan pembeli karena setiap tingkatan anggaran pelanggan terlayani dalam satu tempat:</p>

<h3>1. Kecap Manis Rajaku Premium Gold &amp; Rajaku Hijau Botol 500 ml</h3>
<p>Menyasar pelanggan toko yang mengutamakan kekayaan rasa gurih umami ekstra kuat dari 22% sari kedelai hitam pilihan. Agen dapat menyetok varian andalan <a href="/products/26">Rajaku Premium Gold Botol 500 ml</a> bersama varian populer <a href="/products/54">Kecap Manis Rajaku Hijau Botol 500 ml</a> yang sama-sama dikemas rapi dalam botol plastik PET tutup merah seberat isi bersih 690 gram, lengkap dengan opsi jerigen <a href="/products/28">Rajaku Premium Gold 6,2 Kg</a>.</p>

<h3>2. Kecap Manis Jangkar Merah &amp; Jangkar Biru Botol 500 ml</h3>
<p>Merupakan produk berkecepatan putar tertinggi di toko agen berkat warna karamel cokelat pekat, daya tahan panas wajan tinggi, dan harga eceran yang sangat ekonomis bagi pedagang nasi goreng serta sate. Lengkapi etalase dengan <a href="/products/47">KM Jangkar Merah Botol 500 ml</a>, varian segar <a href="/products/48">KM Jangkar Biru Botol 500 ml</a>, hingga kemasan curah <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a>.</p>

<h3>3. Kecap Manis Wowin Botol Plastik 625 ml (Inovasi Garam Himalaya)</h3>
<p>Untuk pelanggan rumah tangga modern yang menginginkan botol plastik ekstra lega berformula Garam Kristal Pink Himalaya kaya mineral dan gula kelapa asli, sediakan <a href="/products/12">Kecap Manis Wowin Botol Plastik 625 ml</a> berdampingan dengan <a href="/products/11">Kecap Manis Wowin Pouch 600 gr</a>, botol kaca <a href="/products/52">Wowin 380 Gram</a> &amp; <a href="/products/51">Wowin 192 Gram</a>, serta <a href="/products/16">Wowin Jirigen 6,2 Kg</a>.</p>

<h3>4. Kondimen Pendamping Fast-Moving: Saos Cabe Tani, Raja Tomat, &amp; Cuka Rajaku</h3>
<p>Pedagang bakso, mie ayam, sosis bakar, dan gorengan hampir selalu membeli saos dalam satu keranjang belanja bersama kecap. Maksimalkan nilai faktur per pembeli dengan menyediakan <a href="/products/42">Saos Cabe Tani Botol 500 ml</a>, <a href="/products/37">Saos Raja Tomat Botol 500 ml</a>, serta <a href="/products/35">Cuka Makan Rajaku 150 ml</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-spesifikasi-dan-pasar-500ml">Tabel Spesifikasi Varian, Karakter Rasa, &amp; Target Konsumen Toko</h2>

<p>Memahami perbedaan karakter dari setiap SKU grosir kecap botol plastik 500 ml membantu tim penjualan toko agen memberikan rekomendasi tepat kepada warung binaan maupun pedagang kuliner yang berbelanja:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Nama Produk &amp; Merek</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan &amp; Berat</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Keunggulan Formula</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Pembeli Utama di Toko Agen</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26"><strong>Rajaku Premium Gold</strong></a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol PET 500 ml (690 gr)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">22% sari ekstrak kedelai hitam; rasa gurih manis kaya aroma.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Penjual iga bakar, sate, mie ayam, &amp; warung makan keluarga.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/54"><strong>Kecap Manis Rajaku Hijau</strong></a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol PET 500 ml (690 gr)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kental seimbang dengan rasa karamel gula merah kelapa murni.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Rumah tangga, koperasi karyawan, &amp; paket sembako reguler.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/47"><strong>KM Jangkar Merah</strong></a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol PET 500 ml (690 gr)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tahan suhu panas tinggi (<em>wok hei</em>) &amp; warna cokelat kilau merata.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pedagang nasi goreng, bakmi Jawa, angkringan, &amp; bakso.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48"><strong>KM Jangkar Biru</strong></a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol PET 500 ml</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Ekstraksi kacang kedelai mantap dengan efisiensi biaya terbaik.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Warung kelontong desa, bazar murah, &amp; panitia santunan sosial.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/12"><strong>Wowin Botol Plastik</strong></a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol PET 625 ml (690 gr)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pelopor Garam Kristal Pink Himalaya &amp; gula kelapa asli.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Keluarga modern sadar gizi &amp; dapur katering menu sehat.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/42"><strong>Saos Cabe Tani</strong></a> &amp; <a href="/products/37"><strong>Raja Tomat</strong></a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol PET 500 ml</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kental berwarna merah cerah segar, cocok untuk menu cocolan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Usaha gorengan, sosis bakar, pentol, siomay, &amp; gerai ayam goreng.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-margin-agen-botol-500ml">Simulasi Keuntungan Kartonan &amp; Efisiensi Logistik bagi Toko Agen</h2>

<p>Mengambil pasokan langsung dari PT Wowin Purnomo Putera mengubah posisi toko agen Anda dari sekadar pengecer pasif menjadi pusat kulakan paling kompetitif di kecamatan maupun pasar induk daerah:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Keuntungan Nyata Pengadaan Botol Plastik 500 ml Langsung Pabrik:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Harga Tebus Kartonan Super Kompetitif:</strong> Mengambil <a href="/products/47">KM Jangkar Merah</a> (Rp9.999/pcs eceran acuan katalog), <a href="/products/26">Rajaku Premium Gold</a> (Rp9.100/pcs), maupun <a href="/products/42">Saos Cabe Tani 500 ml</a> (Rp6.999/pcs) dalam partai grosir memberi margin leluasa bagi agen saat memasok ulang ke puluhan warung kelontong binaan.</li>
        <li><strong>Nol Risiko Pecah di Perjalanan &amp; Gudang:</strong> Berbeda dengan botol kaca yang rawan retak saat bongkar muat buruh angkut, botol PET 500 ml aman ditumpuk di lantai gudang maupun diangkut dengan sepeda motor oleh pedagang keliling.</li>
        <li><strong>Potensi Paket Bundling Cepat Laku:</strong> Agen dapat membuat paket hemat bundling berisi <a href="/products/47">Jangkar Merah 500 ml</a> ditambah <a href="/products/42">Saos Cabe Tani 500 ml</a> serta <a href="/products/35">Cuka Rajaku 150 ml</a> guna mendorong nilai transaksi setiap pembeli yang mampir ke toko.</li>
        <li><strong>Tambahan Poin Hadiah Mitra VIP:</strong> Selain laba langsung dari selisih harga jual per karton, setiap pembelanjaan rutin bulanan otomatis mengumpulkan poin di program Mitra VIP PT Wowin Purnomo Putera.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="prosedur-order-mix-karton-pabrik">Cara Order Partai Karton Campur Varian &amp; Keuntungan Mitra VIP</h2>

<p>PT Wowin Purnomo Putera memudahkan pemilik toko sembako maupun agen daerah baru untuk langsung memulai pemesanan pertama tanpa proses birokrasi rumit. Anda juga dapat memadukan strategi kulakan pada panduan <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako termurah untuk belanja toko</a> serta memahami struktur poin loyalitas di artikel <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako">keuntungan gabung Mitra VIP My Wowin untuk agen sembako</a>:</p>

<ol>
    <li><strong>Konsultasi Daftar Harga Grosir Agen via WhatsApp / Aplikasi My Wowin:</strong> Hubungi tim B2B resmi untuk meminta pricelist kartonan terbaru sesuai jumlah pengambilan toko Anda serta rekomendasi SKU terlaris di kota setempat.</li>
    <li><strong>Susun Kombinasi SKU (Mix Order) Kecap &amp; Saos:</strong> Campurkan karton <a href="/products/26">Rajaku Premium Gold 500 ml</a>, <a href="/products/47">Jangkar Merah 500 ml</a>, <a href="/products/48">Jangkar Biru 500 ml</a>, <a href="/products/42">Saos Cabe Tani 500 ml</a>, serta varian pelengkap seperti <a href="/products/11">Wowin Pouch 600 gr</a> sesuai kebutuhan pelanggan toko Anda.</li>
    <li><strong>Pengiriman Terjadwal dari Pabrik atau Cabang Terdekat:</strong> Pesanan dikirim dalam kondisi segel karton pabrik utuh menggunakan armada distribusi wilayah maupun ekspedisi kargo ekonomis ke alamat gudang toko agen.</li>
    <li><strong>Aktivasi Status Mitra VIP &amp; Layanan Repeat Order Prioritas:</strong> Nikmati pencatatan riwayat transaksi digital serta akumulasi poin loyalitas Mitra VIP setiap kali mengisi ulang stok toko.</li>
</ol>

<h2 id="faq-grosir-kecap-500ml-agen">Pertanyaan Umum (FAQ) Kemitraan Agen &amp; Pengadaan Stok Karton</h2>

<h3>1. Apa saja merek kecap botol plastik 500 ml yang tersedia untuk kulakan grosir di toko agen?</h3>
<p>PT Wowin Purnomo Putera memproduksi empat varian botol PET setengah liter paling laris bagi usaha toko dan pasar grosir, yaitu <a href="/products/26">Rajaku Premium Gold</a>, <a href="/products/54">Kecap Manis Rajaku Hijau</a>, <a href="/products/47">KM Jangkar Merah</a>, dan <a href="/products/48">KM Jangkar Biru</a>—lengkap bersama <a href="/products/12">Wowin Botol Plastik 625 ml</a> berformula Garam Himalaya. Simak pula ulasan mendalam soal kemurnian bahan di artikel <a href="/artikels/kecap-kedelai-hitam-alami-tanpa-pemanis-buatan-grosir">kecap kedelai hitam alami tanpa pemanis buatan grosir</a> dan <a href="/artikels/kecap-jangkar-merah-pilihan-ekonomis-pedagang-kuliner">Kecap Jangkar Merah pilihan ekonomis pedagang kuliner</a>.</p>

<h3>2. Apakah agen di luar Jawa Timur bisa memesan stok dalam partai kartonan dengan aman?</h3>
<p>Tentu bisa. Berkat kemasan botol plastik PET anti-pecah bersegel tutup ulir rapat serta jaringan ekspedisi kargo darat dan laut yang berpengalaman, pengiriman kartonan dari pabrik maupun kantor cabang wilayah menuju luar kota dan luar pulau berjalan aman dan efisien.</p>

<h3>3. Bisakah toko agen mencampur pembelian botol 500 ml dengan jerigen 6,2 kg dalam satu pengiriman?</h3>
<p>Sangat bisa. Sebagian besar mitra agen kami menggabungkan stok karton botol 500 ml untuk melayani pembeli rumah tangga dan warung kelontong sekaligus <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> serta <a href="/products/28">Rajaku Premium Gold 6,2 Kg</a> untuk menyuplai restoran dan pengusaha katering setempat.</p>

<h2>Kesimpulan: Perkuat Etalase Agen Anda dengan Kemasan 500 ml Cepat Laku</h2>

<p>Memilih mitra produsen yang tepat adalah kunci menjaga perputaran barang tetap kencang di tengah persaingan pasar ritel dan distribusi sembako. Dengan mengandalkan pasokan grosir kecap botol plastik 500 ml murah untuk toko agen langsung dari pabrik PT Wowin Purnomo Putera, usaha Anda memperoleh kombinasi sempurna antara kemasan PET anti-pecah yang praktis, cita rasa kedelai hitam serta gula merah kelapa berizin BPOM RI dan Halal BPJPH, harga distributor tangan pertama, dan bonus poin loyalitas Mitra VIP.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Dapatkan Pricelist Kartonan Botol Plastik 500 ml Harga Pabrik?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim grosir B2B PT Wowin Purnomo Putera sekarang untuk meminta penawaran harga agen terbaru, konsultasi paket campur varian, serta pendaftaran Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20pemilik%20toko%20agen%20ingin%20tanya%20harga%20kartonan%20Kecap%20Botol%20Plastik%20500%20ml%20dan%20pendaftaran%20Mitra%20VIP." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Agen: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Buka Katalog Produk My Wowin</a>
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
