<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPanduanJadiAgenKecap2026UntungBesarPabrikSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Panduan Jadi Agen Kecap 2026 Untung Besar dari Pabrik';
        $slug = 'panduan-jadi-agen-kecap-2026-untung-besar-dari-pabrik';

        $coverPath = 'foto_artikel/cover-panduan-jadi-agen-kecap-2026-untung-besar-dari-pabrik.jpg';
        $bodyImage1 = 'foto_artikel/stok-karton-agen-kecap-wowin-rajaku-jangkar-siap-distribusi.jpg';
        $bodyImage2 = 'foto_artikel/distribusi-jerigen-agen-kecap-rajaku-jangkar-kuliner-horeca.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Panduan jadi agen kecap 2026 untung besar dari pabrik ini membantu pemilik toko sembako, reseller daerah, hingga perintis usaha distribusi meraih margin tebal dengan akses pasokan langsung PT Wowin Purnomo Putera. Memotong rantai perantara berlapis adalah kunci utama agar harga jual Anda tetap kompetitif di pasar lokal.</p>

<p>Kecap manis merupakan komoditas bumbu masak harian dengan perputaran uang yang sangat cepat di seluruh Indonesia. Mulai dari dapur rumah tangga, warung kelontong desa, pedagang bakso, gerobak nasi goreng, hingga dapur katering skala besar selalu melakukan pembelian ulang setiap pekan tanpa mengenal musim sepi.</p>

<p>Memulai langkah sebagai penyalur tangan pertama di tahun 2026 kini jauh lebih terstruktur karena dukungan katalog digital dan pengiriman pabrik yang transparan. Bersama PT Wowin Purnomo Putera yang telah berpengalaman sejak 1997 di Trenggalek, Anda dapat menyediakan lima lini merek resmi sekaligus dalam satu saluran kulakan terpadu.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi &amp; Navigasi Cepat Pembahasan:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#peluang-usaha-distribusi-2026" style="color: #15803d; text-decoration: none;">Mengapa Peluang Penyalur Kecap Manis Tahun 2026 Tetap Stabil dan Menjanjikan?</a></li>
        <li><a href="#pilihan-lini-produk-wowin" style="color: #15803d; text-decoration: none;">Pemetaan 3 Segmen Produk Kecap Fast-Moving PT Wowin untuk Etalase Mitra</a></li>
        <li><a href="#tabel-katalog-karton-pabrik" style="color: #15803d; text-decoration: none;">Tabel Harga Acuan Karton Pabrik, Isi Dus, &amp; Target Pembeli Utama</a></li>
        <li><a href="#simulasi-modal-dan-laba" style="color: #15803d; text-decoration: none;">Simulasi Paket Modal Awal dan Proyeksi Keuntungan Bulanan Mitra</a></li>
        <li><a href="#distribusi-9-cabang-my-wowin" style="color: #15803d; text-decoration: none;">Dukungan 9 Cabang Resmi &amp; Kemudahan Belanja via Aplikasi My Wowin</a></li>
        <li><a href="#langkah-daftar-mitra-resmi" style="color: #15803d; text-decoration: none;">5 Langkah Praktis Memulai Distribusi &amp; Aktivasi Keanggotaan Mitra VIP</a></li>
        <li><a href="#faq-keagenan-kecap" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Syarat, Modal, dan Pengiriman Stok (FAQ)</a></li>
    </ul>
</div>

<h2 id="peluang-usaha-distribusi-2026">Mengapa Peluang Agen Kecap di Tahun 2026 Tetap Stabil dan Menjanjikan?</h2>

<p>Berbeda dengan produk tren sesaat yang mudah turun peminatnya, bumbu dasar kuliner memiliki tingkat permintaan inelastis yang terus bertumbuh seiring bertambahnya jumlah warung makan dan UMKM kuliner. Setiap rumah tangga rata-rata menghabiskan satu hingga dua kemasan kecap per bulan, sementara satu warung nasi goreng atau penyetan dapat menghabiskan beberapa jerigen setiap minggu.</p>

<p>Keunggulan lain saat Anda memutuskan jadi agen kecap langsung dari produsen resmi adalah kepastian legalitas dan konsistensi mutu barang yang mudah diterima pasar. Seluruh produk PT Wowin Purnomo Putera diproses higienis mengikuti standar CPPOB menggunakan ekstraksi kedelai hitam pilihan serta gula merah kelapa asli, terdaftar di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a>, dan bersertifikat resmi dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a> bernomor ID 35410000004080320.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="pilihan-lini-produk-wowin">Panduan Jadi Agen Kecap 2026: Memilih Lini Produk Fast-Moving PT Wowin</h2>

<p>Salah satu kesalahan pemula dalam bisnis grosir bumbu adalah hanya menyetok satu segmen harga saja sehingga kehilangan calon pembeli dari kelas daya beli berbeda. Melalui panduan jadi agen kecap 2026 ini, Anda sangat disarankan membagi komposisi stok ke dalam tiga segmen pasar utama agar seluruh pembeli di wilayah Anda dapat terlayani dari satu gudang:</p>

<h3>1. Segmen Rumah Tangga &amp; Warung Kelontong (Lini Kecap Manis Wowin)</h3>
<p>Segmen ini mengutamakan cita rasa manis legit kental, tampilan kemasan rapi, serta nilai tambah kesehatan dari kandungan Garam Himalaya pada lini Wowin. Varian botol kaca paling dicari di warung sembako dan minimarket lokal meliputi <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> (isi 24 pcs/karton, Rp359.976 per karton atau Rp14.999/pcs, BPOM RI MD 223771000400832) serta <a href="/products/51">Kecap Manis Wowin Botol Kaca 192 Gram</a> (isi 48 pcs/karton, Rp426.624/karton).</p>

<p>Untuk pelanggan keluarga yang gemar membeli isi ulang praktis, lengkapi rak Anda dengan <a href="/products/11">Kecap Manis Wowin Pouch 600 Gram</a> berfitur Autolock (isi 12 pcs/karton, Rp306.000/karton, BPOM RI MD 243771003500832) dan <a href="/products/12">Wowin Botol Plastik 625 ml</a> (isi 20 pcs/karton, Rp499.980/karton) yang ringan serta tahan benturan saat pengiriman.</p>

<h3>2. Segmen Kuliner Menengah, Bakso, &amp; Mie Ayam (Lini Kecap Manis Rajaku)</h3>
<p>Pelaku usaha kedai bakso, mie ayam, soto, dan rumah makan keluarga menyukai kecap yang kaya sari kedelai hitam agar kuah maupun olesan masakan terasa ekstra gurih. Anda dapat menawarkan <a href="/products/26">Rajaku Premium Gold Botol 500 ml</a> (isi 20 pcs/karton, Rp182.000/karton atau Rp9.100/botol, BPOM RI MD 257213005284), <a href="/products/54">Kecap Manis Rajaku Hijau 500 ml</a> (isi 20 pcs/karton, Rp286.000/karton), hingga <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> (isi 2 jerigen/karton, Rp290.000/karton atau Rp145.000/jerigen, BPOM RI MD 257213032284).</p>

<h3>3. Segmen Ekonomis Pedagang Harian &amp; Katering (Lini Kecap Manis Jangkar)</h3>
<p>Untuk pasar pedagang kaki lima, gerobak nasi goreng, tukang sate, pecel lele, dan dapur katering bervolume besar, efisiensi biaya bahan baku menjadi penentu utama pembelian berulang. Lini unggulan yang paling cepat habis di rak distributor adalah <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (isi 20 pcs/karton, Rp199.980/karton atau Rp9.999/botol), <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (isi 2 jerigen/karton, Rp249.000/karton atau Rp124.500/jerigen, BPOM RI MD 257213024284), serta kemasan industri <a href="/products/46">KM Jangkar Jirigen 26 Kg</a> (Rp229.800/jerigen) dan <a href="/products/16">Wowin Jirigen 6,2 Kg</a> maupun <a href="/products/17">Wowin Jirigen 26 Kg</a> (Rp470.800/jerigen).</p>

<p>Sebagai strategi tambahan untuk menaikkan nilai transaksi setiap nota pembeli, lengkapi pula stok etalase dengan lini saus dan cuka resmi satu pabrik seperti <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> (isi 30 pcs/karton, Rp209.970), <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> (isi 30 pcs/karton, Rp209.970), serta <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (isi 12 pcs/karton, Rp78.000). Simak juga referensi kemasan populer lainnya di ulasan <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml</a> dan <a href="/artikels/grosir-kecap-botol-kaca-380g-murah-untuk-depot-resto">grosir kecap botol kaca 380g untuk depot dan resto</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-katalog-karton-pabrik">Tabel Harga Acuan Karton Pabrik, Isi Dus, &amp; Target Pasar Agen Kecap</h2>

<p>Untuk memudahkan perencanaan kulakan perdana maupun negosiasi harga jual kembali ke warung binaan, perhatikan ringkasan daftar kemasan karton resmi beserta segmentasi pembelinya pada tabel berikut:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Produk Resmi Wowin Food</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Isi / Karton</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Harga Acuan Katalog</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Target Pembeli Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Botol Kaca 380 gr</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">24 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp359.976 (Rp14.999/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Warung kelontong, minimarket, depot makan</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Pouch 600 gr Autolock</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">12 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp306.000 (Rp25.500/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Ibu rumah tangga &amp; toko sembako modern</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku Premium Gold 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">20 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp182.000 (Rp9.100/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Pedagang bakso, mie ayam, warung tenda</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar Merah 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">20 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp199.980 (Rp9.999/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Gerobak nasi goreng, sate, pecel lele</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku Gold Jirigen 6,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">2 jerigen / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp290.000 (Rp145.000/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rumah makan, katering, stan bakar</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar Jirigen 6,2 Kg &amp; 26 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">2 pcs / 1 drum</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp249.000 / Rp229.800</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Dapur katering besar, warteg, franchise</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-modal-dan-laba">Simulasi Modal Awal dan Proyeksi Keuntungan Bulanan Jadi Agen Kecap Pabrik</h2>

<p>Banyak calon mitra mengira memulai usaha distribusi kecap dari pabrik harus langsung menyiapkan modal ratusan juta rupiah serta gudang besar. Faktanya, dalam praktik jadi agen kecap skala rintisan, Anda sudah bisa memulai dengan kombinasi paket campur (mix order) menyesuaikan luas toko atau ruang penyimpanan di rumah.</p>

<p>Dengan mengambil skema harga grosir dan diskon tier Mitra VIP, rata-rata penyalur mampu mengambil selisih margin sehat sekitar 10% hingga 18% di tingkat grosir warung, atau sekitar Rp20.000 hingga Rp35.000 per karton serta Rp15.000 hingga Rp25.000 per jerigen. Berikut simulasi tiga skala permodalan yang realistis diterapkan tahun ini:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Skala Kemitraan</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Estimasi Modal Stok Awal</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Target Penjualan / Bulan</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Proyeksi Laba Bersih / Bulan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rintisan / Reseller Rumahan</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp3.000.000 – Rp5.000.000</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">40 – 60 karton + 15 jerigen</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rp1.400.000 – Rp2.400.000</strong></td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Toko Grosir Kecamatan</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp10.000.000 – Rp20.000.000</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">140 karton + 50 jerigen</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rp4.500.000 – Rp6.800.000</strong></td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Distributor / Sub-Grosir Kota</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp35.000.000 – Rp60.000.000+</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">350+ karton + 120+ jerigen</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rp11.500.000 – Rp18.000.000+</strong></td>
            </tr>
        </tbody>
    </table>
</div>

<p>Angka proyeksi keuntungan di atas belum termasuk bonus poin loyalitas dari setiap transaksi belanja di aplikasi My Wowin yang dapat ditukarkan dengan potongan belanja maupun hadiah tahunan. Anda bisa meninjau detail fasilitas lengkapnya pada artikel <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako">keuntungan gabung Mitra VIP My Wowin</a> dan <a href="/artikels/tempat-kulakan-kecap-manis-terdekat-untuk-usaha-toko">tempat kulakan kecap manis terdekat untuk usaha toko</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="distribusi-9-cabang-my-wowin">Dukungan 9 Cabang Resmi &amp; Sistem Order Digital untuk Agen Kecap</h2>

<p>Kelancaran perputaran modal seorang agen kecap sangat bergantung pada kecepatan restock serta biaya ongkos kirim yang ringan. Menjawab tantangan logistik tersebut, PT Wowin Purnomo Putera mengoperasikan sembilan kantor cabang resmi yang tersebar strategis di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang.</p>

<p>Kehadiran jaringan cabang resmi tersebut menjamin barang selalu dikirim dalam kondisi batch produksi terbaru dengan masa simpan panjang, sekaligus memudahkan koordinasi bersama petugas sales lapangan di wilayah Anda. Seluruh proses pemesanan mix order, pengecekan riwayat nota, hingga pelacakan status pengiriman dapat dilakukan dari ponsel melalui situs web resmi dan <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>, serta Anda dapat mengenal rekam jejak perusahaan di ulasan <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">profil pabrik resmi PT Wowin sejak tahun 1997</a>.</p>

<h2 id="langkah-daftar-mitra-resmi">5 Langkah Praktis Panduan Jadi Agen Kecap 2026 &amp; Aktivasi Mitra VIP</h2>

<p>Siap langsung mengeksekusi rencana bisnis distribusi bumbu di wilayah Anda tanpa prosedur berbelit? Ikuti lima tahapan ringkas pendaftaran mitra resmi pabrik berikut ini:</p>

<ol>
    <li><strong>Registrasi Akun Usaha di My Wowin:</strong> Buat akun gratis melalui situs mywowin.com atau unduh aplikasi Android My Wowin di Google Play Store memakai email dan nomor WhatsApp aktif pemilik usaha.</li>
    <li><strong>Pilih Kantor Cabang Terdekat &amp; Lengkapi Profil Toko:</strong> Tentukan cabang distribusi terdekat dari sembilan wilayah operasional kami agar jadwal pengiriman cepat dan ongkos angkut paling hemat.</li>
    <li><strong>Ajukan Verifikasi Status Mitra VIP:</strong> Hubungi tim kemitraan grosir melalui WhatsApp resmi untuk mengaktifkan akun Mitra VIP sehingga Anda memperoleh akses daftar harga partai, paket bundling B2B, dan pendampingan sales lapangan.</li>
    <li><strong>Susun Komposisi Belanja Perdana (Mix Order):</strong> Kombinasikan varian rumah tangga (Wowin 380g &amp; Pouch 600g), varian kuliner 500 ml (Rajaku &amp; Jangkar Merah), serta jerigen 6,2 kg agar seluruh tipe pembeli di sekitar Anda langsung terlayani.</li>
    <li><strong>Bangun Rute Penawaran Rutin ke Warung &amp; Pedagang Kuliner:</strong> Mulailah menawarkan stok dengan sistem antar terjadwal mingguan ke 20 hingga 30 warung kelontong, pedagang bakso, tukang nasi goreng, dan depot makan terdekat agar tercipta pesanan ulang otomatis setiap pekan.</li>
</ol>

<h2 id="faq-keagenan-kecap">Pertanyaan Umum Seputar Syarat dan Margin Agen Kecap (FAQ)</h2>

<h3>1. Apakah ada biaya pendaftaran atau uang jaminan untuk jadi agen kecap PT Wowin?</h3>
<p>Tidak ada biaya pendaftaran maupun uang jaminan apa pun (100% gratis). Seluruh dana yang Anda siapkan murni dipakai untuk membelanjakan stok produk fisik sesuai kebutuhan pasar di wilayah Anda.</p>

<h3>2. Berapa minimal pesanan awal agar mendapatkan harga grosir pabrik?</h3>
<p>Anda dapat memulai dari pembelian satuan karton dengan sistem campur varian (mix order) langsung melalui katalog mywowin.com atau mengonsultasikan paket pemula bersama tim WhatsApp grosir resmi untuk memperoleh potongan harga tier volume terbaik.</p>

<h3>3. Apakah calon mitra di luar Jawa Timur tetap bisa dilayani pengirimannya?</h3>
<p>Tentu saja. Selain didukung sembilan kantor cabang resmi di Jawa Timur, Jawa Tengah, DIY, Jawa Barat, hingga Banten, pengiriman ke wilayah luar pulau juga dilayani rapi menggunakan ekspedisi kargo rekanan terpercaya dengan standar pengemasan karton pabrik yang kokoh.</p>

<h3>4. Bagaimana jaminan keamanan produk saat ditawarkan kepada pemilik toko dan restoran?</h3>
<p>Seluruh lima lini resmi perusahaan (Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat) telah mengantongi izin edar resmi BPOM RI MD dan sertifikasi Halal BPJPH yang tercetak jelas pada label setiap botol, pouch, maupun jerigen sehingga sangat mudah dipercaya pembeli.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Membangun usaha distribusi bumbu dapur tidak membutuhkan konsep rumit, melainkan pilihan pemasok pabrik yang terpercaya, produk cepat laku lintas segmen, dan kedisiplinan melayani pelanggan rutin. Dengan menerapkan panduan jadi agen kecap 2026 ini bersama PT Wowin Purnomo Putera melalui ekosistem digital My Wowin, Anda siap mengamankan harga tangan pertama pabrik, legalitas BPOM RI serta Halal yang kuat, dan arus kas keuntungan yang terus bertumbuh sepanjang tahun.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Mulai Usaha Distribusi Kecap Harga Tangan Pertama Pabrik?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan paket kulakan perdana, katalog harga karton, dan pendaftaran Mitra VIP gratis bersama tim grosir resmi PT Wowin Purnomo Putera sekarang juga.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20tanya%20panduan%20dan%20katalog%20harga%20pabrik%20untuk%20jadi%20agen%20kecap%202026." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk My Wowin</a>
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
