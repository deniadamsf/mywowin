<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPusatKulakanSembakoOnlineMurahPabrikSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Pusat Kulakan Sembako Online Murah Langsung dari Pabrik';
        $slug = 'pusat-kulakan-sembako-online-murah-langsung-dari-pabrik';

        $coverPath = 'foto_artikel/cover-pusat-kulakan-sembako-online-murah-langsung-pabrik.jpg';
        $bodyImage1 = 'foto_artikel/katalog-kulakan-sembako-online-kecap-saos-cuka-wowin.jpg';
        $bodyImage2 = 'foto_artikel/distribusi-agen-warung-kulakan-sembako-online-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Pertumbuhan sektor perdagangan bahan pokok dan bumbu dapur di Indonesia menuntut para pemilik toko kelontong, agen grosir daerah, hingga pengelola minimarket mandiri untuk makin cermat dalam memilih jalur pengadaan barang. Di tengah ketatnya persaingan harga eceran di tingkat konsumen akhir, menemukan pusat kulakan sembako online murah langsung dari pabrik merupakan kunci utama untuk mengamankan margin keuntungan yang sehat sekaligus menjaga kelancaran perputaran modal kerja. Dengan memotong rantai distribusi perantara yang terlalu panjang, pelaku usaha ritel maupun grosir dapat memperoleh struktur harga tangan pertama yang jauh lebih kompetitif disertai jaminan keaslian produk.</p>

<p>Sebagai perusahaan manufaktur pangan nasional yang telah berdiri sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) menghadirkan ekosistem pemesanan digital terintegrasi bagi para pedagang bahan pokok di seluruh Indonesia. Melalui platform katalog resmi dan program kemitraan B2B, kini Anda dapat memesan berbagai varian kecap manis kedelai hitam, saos sambal bertekstur kental, hingga cuka makan higienis secara praktis melalui perangkat ponsel maupun komputer tanpa harus meninggalkan tempat usaha.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pengadaan Grosir:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#transformasi-belanja-grosir-digital" style="color: #b45309; text-decoration: none;">Mengapa Pedagang Beralih ke Sistem Pemesanan Digital Tangan Pertama?</a></li>
        <li><a href="#enam-keunggulan-manufaktur-wowin" style="color: #b45309; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera sebagai Mitra Suplai Resmi</a></li>
        <li><a href="#daftar-produk-fast-moving-wowin" style="color: #b45309; text-decoration: none;">Daftar Produk Fast-Moving di Pusat Kulakan Sembako Online Murah Langsung dari Pabrik</a></li>
        <li><a href="#tabel-komparasi-kemasan-dan-segmen" style="color: #b45309; text-decoration: none;">Tabel Komparasi Kemasan &amp; Target Pasar Penjualan</a></li>
        <li><a href="#simulasi-keuntungan-dan-perputaran-stok" style="color: #b45309; text-decoration: none;">Simulasi Margin Keuntungan Agen &amp; Efisiensi Modal Kerja</a></li>
        <li><a href="#langkah-registrasi-dan-pemesanan" style="color: #b45309; text-decoration: none;">Cara Belanja Grosir &amp; Klaim Poin Reward Mitra VIP</a></li>
        <li><a href="#faq-kulakan-sembako-pabrik" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Pengadaan Grosir</a></li>
    </ul>
</div>

<h2 id="transformasi-belanja-grosir-digital">Mengapa Pedagang Beralih ke Sistem Pemesanan Digital Tangan Pertama?</h2>

<p>Selama bertahun-tahun, pemilik warung dan agen toko kelontong harus meluangkan waktu berjam-jam untuk mendatangi pasar induk atau menunggu kunjungan sales sub-distributor dengan jadwal yang tidak menentu. Pola pengadaan konvensional tersebut sering kali menimbulkan biaya transportasi tambahan, risiko kehabisan barang laris (<em>stockout</em>) pada akhir pekan, serta fluktuasi harga beli akibat berlapisnya margin tengkulak.</p>

<p>Mengandalkan pusat kulakan sembako online murah langsung dari pabrik memberikan kepastian pasokan dan transparansi harga sejak awal transaksi. Setiap pesanan yang diajukan oleh pemilik toko diproses melalui sistem manajemen inventaris resmi PT Wowin Purnomo Putera, sehingga barang yang dikirimkan selalu berasal dari <em>batch</em> produksi terbaru dengan masa kedaluwarsa (<em>expired date</em>) yang panjang dan kondisi fisik kemasan karton maupun jerigen yang utuh.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="enam-keunggulan-manufaktur-wowin">6 Keunggulan PT Wowin Purnomo Putera sebagai Mitra Suplai Resmi</h2>

<p>Keberhasilan sebuah toko grosir sangat bergantung pada kecepatan perputaran barang (<em>inventory turnover</em>) dan tingkat kepuasan pelanggan yang berbelanja ulang. Berikut adalah enam keunggulan fundamental yang menjadikan produk-produk PT Wowin Purnomo Putera pilihan utama para pedagang di berbagai daerah:</p>

<ol>
    <li><strong>Pengalaman Manufaktur Sejak Tahun 1997:</strong> Lebih dari dua dekade beroperasi di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera telah membangun reputasi kuat sebagai produsen bumbu masak nasional dengan jaringan distribusi yang menjangkau berbagai provinsi di Indonesia.</li>
    <li><strong>Inovasi Pelopor Garam Himalaya yang Bernilai Jual Tinggi:</strong> Varian kecap manis premium Wowin diformulasikan menggunakan garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) yang kaya mineral alami, memberikan daya tarik tersendiri bagi konsumen rumah tangga modern yang peduli kesehatan.</li>
    <li><strong>Perpaduan Kedelai Hitam Pilihan dan Gula Merah Asli:</strong> Proses karamelisasi alami menghasilkan tekstur kecap yang kental, warna hitam pekat berkilau, serta rasa manis legit yang meresap sempurna pada berbagai olahan masakan Nusantara.</li>
    <li><strong>Pengolahan Higienis Berstandar CPPOB Modern:</strong> Diproduksi dengan teknologi penyaringan dan pasteurisasi higienis menggunakan peralatan <em>food-grade</em> modern, menjadikannya komoditas berkualitas tinggi yang selalu dicari oleh keluarga Indonesia.</li>
    <li><strong>Struktur Harga Tangan Pertama &amp; Program Poin Mitra VIP:</strong> Setiap transaksi pembelian skala karton maupun jerigen memberikan margin penjualan kembali yang sangat menarik, ditambah perolehan poin <em>reward</em> di portal Mitra VIP yang dapat ditukarkan dengan berbagai hadiah eksklusif.</li>
    <li><strong>Legalitas Resmi BPOM RI dan Sertifikasi Halal:</strong> Seluruh produk telah mengantongi izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta sertifikat Halal dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>, memberikan rasa tenang bagi pedagang maupun pembeli.</li>
</ol>

<h2 id="daftar-produk-fast-moving-wowin">Daftar Produk Fast-Moving di Pusat Kulakan Sembako Online Murah Langsung dari Pabrik</h2>

<p>Dalam bisnis toko bahan pokok, produk penyedap seperti kecap manis, saos sambal, dan cuka makan termasuk dalam kelompok komoditas perputaran cepat (<em>Fast-Moving Consumer Goods</em>) yang dibeli konsumen setiap hari. Melalui satu saluran pengadaan terpadu di PT Wowin Purnomo Putera, Anda dapat melengkapi etalase toko dengan empat lini merek resmi berikut:</p>

<h3>1. Lini Kecap Manis Wowin (Garam Himalaya &amp; Kedelai Hitam)</h3>
<p>Menyasar segmen konsumen rumah tangga menengah ke atas serta pelaku kuliner yang mengutamakan kemurnian bahan baku. Tersedia dalam kemasan ritel <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a>, <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>, <a href="/products/23">Kecap Manis Wowin Pouch 600g</a>, dan <a href="/products/11">Kecap Manis Wowin Botol Plastik 625ml</a> yang sangat laris di rak toko kelontong. Untuk pelanggan katering dan rumah makan yang berbelanja di toko Anda, sediakan pula <a href="/products/26">Kecap Manis Wowin Jerigen 6,2 Kg</a> serta <a href="/products/24">Kecap Manis Wowin Jerigen 26 Kg</a>.</p>

<h3>2. Lini Kecap Manis Rajaku (22% Sari Ekstrak Kedelai Hitam)</h3>
<p>Dikenal luas berkat kandungan 22% sari ekstrak kedelai hitam yang menghadirkan cita rasa ekstra gurih dan aroma karamel yang harum saat dimasak. Varian <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> dan <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a> menjadi produk andalan yang selalu dicari oleh pedagang nasi goreng, mie ayam, dan warung makan harian.</p>

<h3>3. Lini Kecap Manis Jangkar (Segmen Ekonomis Perputaran Cepat)</h3>
<p>Dirancang untuk memenuhi kebutuhan pasar tradisional, warung tenda, dan konsumen yang mencari kecap manis berkualitas dengan harga paling terjangkau. Kemasan <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a> menawarkan viskositas pekat yang menghasilkan penjualan berulang setiap pekan.</p>

<h3>4. Lini Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Lengkapi penawaran paket belanja pelanggan toko Anda dengan <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a> serta <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a> yang diolah dari cabai segar pilihan dengan rasa pedas mantap. Selain itu, sediakan <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a> dalam kemasan karton grosir yang selalu dibutuhkan oleh rumah tangga maupun pedagang bakso dan pempek.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-kemasan-dan-segmen">Tabel Komparasi Kemasan &amp; Target Pasar Penjualan</h2>

<p>Untuk membantu Anda mengatur komposisi stok gudang dan penataan rak etalase toko secara optimal, tabel berikut merangkum lini produk PT Wowin Purnomo Putera beserta rekomendasi segmen pembelinya:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Merek &amp; Lini Produk</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Varian Kemasan Ritel</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Varian Kemasan Grosir / HoReCa</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Segmen Pembeli Utama di Toko Anda</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Wowin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/16">Botol 192g</a>, <a href="/products/17">Botol 380g</a>, <a href="/products/23">Pouch 600g</a>, <a href="/products/11">Botol 625ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26">Jerigen 6,2 Kg</a> &amp; <a href="/products/24">Jerigen 26 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Keluarga modern, minimarket, restoran, dan katering (Garam Himalaya &amp; gula merah asli).</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/47">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pedagang nasi goreng, mie ayam, sate, ayam bakar, dan warung makan (22% sari kedelai).</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Jangkar</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/46">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Warung kelontong, angkringan, warteg, dan usaha kuliner paket hemat.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Saos Sambal Cabe Tani</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/51">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/52">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Gerai <em>fried chicken</em>, bakso, mie pedas, sosis bakar, dan penjual gorengan.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Cuka Makan Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/42">Botol 150ml</a> (Eceran)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/42">Botol 150ml</a> (Grosir Karton)</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Ibu rumah tangga, pedagang bakso, pempek, acar nasi goreng, dan industri pengolahan boga.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-keuntungan-dan-perputaran-stok">Simulasi Margin Keuntungan Agen &amp; Efisiensi Modal Kerja</h2>

<p>Memanfaatkan layanan pusat kulakan sembako online murah langsung dari pabrik bukan sekadar mempermudah proses pemesanan, melainkan juga meningkatkan profitabilitas bersih toko Anda setiap bulan. Berikut adalah gambaran efisiensi bisnis ketika Anda mengambil barang melalui jalur distribusi resmi PT Wowin Purnomo Putera:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Potensi Keuntungan Toko Grosir &amp; Agen Daerah:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Selisih Harga Beli Lebih Hemat 15%–25%:</strong> Pemesanan karton dan jerigen melalui skema kemitraan resmi memangkas biaya perantara berlapis, sehingga Anda memiliki ruang margin yang leluasa baik saat menjual ke sub-warung maupun ke konsumen akhir.</li>
        <li><strong>Daya Serap Pasar Ganda (Ritel &amp; Kuliner):</strong> Dengan menyediakan kombinasi botol ritel (<a href="/products/17">Wowin 380g</a>, <a href="/products/48">Rajaku 500ml</a>, <a href="/products/51">Cabe Tani 500ml</a>) sekaligus kemasan <a href="/products/26">Jerigen 6,2 Kg</a>, toko Anda dapat melayani belanja bulanan ibu rumah tangga sekaligus menjadi pemasok tetap bagi puluhan pedagang makanan di sekitar lokasi Anda.</li>
        <li><strong>Akumulasi Poin Reward Mitra VIP:</strong> Setiap pembelanjaan yang tercatat pada akun Mitra VIP otomatis menghasilkan poin loyalitas yang meningkatkan nilai keuntungan tahunan toko Anda di luar selisih margin penjualan harian.</li>
        <li><strong>Keamanan Modal &amp; Kualitas Fisik Barang:</strong> Pengiriman terstandarisasi menjamin tutup botol tersegel rapat, label bersih, dan tanggal kedaluwarsa panjang sehingga meminimalkan risiko kerugian akibat barang rusak atau retur.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="langkah-registrasi-dan-pemesanan">Cara Belanja Grosir &amp; Klaim Poin Reward Mitra VIP</h2>

<p>Bagi Anda yang ingin segera mengembangkan skala usaha toko kelontong maupun keagenan bahan pokok, PT Wowin Purnomo Putera telah menyederhanakan alur kemitraan digital. Anda juga dapat membaca panduan lengkap kami mengenai <a href="/artikels/paket-bumbu-dapur-lengkap-untuk-kemitraan-usaha-kuliner">paket bumbu dapur lengkap untuk kemitraan usaha kuliner</a> serta ulasan mendalam tentang <a href="/artikels/pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik">pabrik produsen kecap kedelai hitam kualitas terbaik</a> untuk memaksimalkan potensi penjualan ke sektor boga di wilayah Anda.</p>

<ol>
    <li><strong>Eksplorasi Katalog Produk Resmi:</strong> Kunjungi halaman katalog di situs web resmi PT Wowin Purnomo Putera untuk memeriksa daftar varian ukuran kemasan yang paling sesuai dengan permintaan pelanggan di area toko Anda.</li>
    <li><strong>Konsultasi Kuota Grosir via WhatsApp B2B:</strong> Hubungi tim layanan kemitraan untuk mendapatkan informasi harga grosir per karton/jerigen, promo bundling bulanan, serta estimasi jadwal pengiriman ke kota Anda.</li>
    <li><strong>Registrasi Akun Mitra VIP:</strong> Daftarkan identitas toko atau keagenan Anda pada sistem Mitra VIP agar setiap nota transaksi tercatat secara otomatis untuk pengumpulan poin <em>reward</em> dan prioritas pengiriman stok.</li>
    <li><strong>Pengiriman Terjadwal &amp; Pendampingan Penjualan:</strong> Pesanan Anda akan segera dikemas dari gudang distribusi resmi dan dikirimkan menuju alamat toko disertai dukungan materi promosi untuk mempercepat penjualan di tingkat ritel.</li>
</ol>

<h2 id="faq-kulakan-sembako-pabrik">Pertanyaan Umum (FAQ) Pengadaan Grosir</h2>

<h3>1. Apakah pemilik warung sembako skala rintisan sudah bisa memesan melalui jalur resmi ini?</h3>
<p>Tentu saja. PT Wowin Purnomo Putera melayani pengadaan mulai dari skala warung kelontong berkembang, toko grosir pasar tradisional, koperasi karyawan, hingga agen distribusi tingkat kabupaten dan kota.</p>

<h3>2. Apakah saya bisa mencampur berbagai varian kecap, saos sambal, dan cuka makan dalam satu pengiriman?</h3>
<p>Sangat bisa. Anda dapat mengombinasikan pesanan <a href="/products/17">Kecap Manis Wowin Botol 380g</a>, <a href="/products/23">Pouch 600g</a>, <a href="/products/48">Kecap Manis Rajaku 500ml</a>, <a href="/products/45">Kecap Manis Jangkar 500ml</a>, <a href="/products/51">Saos Sambal Cabe Tani 500ml</a>, <a href="/products/42">Cuka Makan Rajaku 150ml</a>, hingga kemasan jerigen 6,2 kg dalam satu faktur pemesanan.</p>

<h3>3. Bagaimana cara memastikan keaslian dan legalitas produk yang saya jual di toko?</h3>
<p>Seluruh produk resmi PT Wowin Purnomo Putera dilengkapi segel tutup berlogo perusahaan, nomor izin edar BPOM RI MD, logo Halal resmi pada setiap label kemasan, serta kode produksi dan tanggal kedaluwarsa yang tercetak jelas.</p>

<h2>Kesimpulan: Tingkatkan Profit Toko Anda Bersama Produsen Tangan Pertama</h2>

<p>Menghadapi dinamika bisnis ritel modern memerlukan strategi pengadaan barang yang cerdas, efisien, dan terpercaya. Bermitra dengan pusat kulakan sembako online murah langsung dari pabrik seperti PT Wowin Purnomo Putera memberikan fondasi keunggulan harga, kelengkapan produk bumbu masak berkualitas tinggi, serta kepastian pasokan yang menjaga bisnis toko Anda tetap tumbuh berkelanjutan sepanjang tahun.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Belanja Grosir Harga Tangan Pertama &amp; Gabung Mitra VIP?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Dapatkan daftar harga grosir karton dan jerigen untuk lini Kecap Manis Wowin, Rajaku, Jangkar, Saos Sambal Cabe Tani, serta Cuka Makan Rajaku bersama tim distribusi resmi PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20informasi%20Pusat%20Kulakan%20Sembako%20Online%20Murah%20Langsung%20dari%20Pabrik%20dan%20pendaftaran%20Mitra%20VIP." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk Resmi</a>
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
