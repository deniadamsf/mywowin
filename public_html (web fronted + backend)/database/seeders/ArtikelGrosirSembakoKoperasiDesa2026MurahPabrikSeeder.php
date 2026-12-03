<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelGrosirSembakoKoperasiDesa2026MurahPabrikSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Grosir Sembako Koperasi Desa 2026 Murah Langsung Pabrik';
        $slug = 'grosir-sembako-koperasi-desa-2026-murah-langsung-pabrik';

        $coverPath = 'foto_artikel/cover-grosir-sembako-koperasi-desa-2026-murah-langsung-pabrik.jpg';
        $bodyImage1 = 'foto_artikel/etalase-bumbu-dapur-koperasi-desa-kecap-rajaku-saos-cabe-tani.jpg';
        $bodyImage2 = 'foto_artikel/pengiriman-stok-koperasi-desa-jerigen-jangkar-botol-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Grosir sembako koperasi desa 2026 murah langsung pabrik menjadi solusi pengadaan paling efisien bagi pengurus KUD, BUMDes, dan gerai sembako desa yang ingin menyediakan kebutuhan bumbu dapur berkualitas dengan harga terjangkau bagi masyarakat. Memangkas rantai distribusi perantara memungkinkan gerai desa menekan harga jual eceran sekaligus menjaga Sisa Hasil Usaha (SHU) tetap bertumbuh sehat.</p>

<p>Sepanjang tahun 2026, peran unit usaha perdagangan di tingkat desa semakin vital sebagai pusat belanja bahan pokok harian warga, penyalur paket sembako anggota, hingga pemasok bahan baku bagi pedagang makanan lokal. Di antara seluruh komoditas kebutuhan dapur, kecap manis, saus sambal, saus tomat, dan cuka makan termasuk kelompok produk cepat laku (fast-moving) yang dibeli ulang warga setiap minggu.</p>

<p>Bekerja sama langsung dengan produsen resmi PT Wowin Purnomo Putera yang telah berdiri sejak 1997 di Trenggalek memberi pengurus unit usaha desa kepastian stok, harga karton tangan pertama, serta pencatatan faktur digital yang transparan untuk kebutuhan pertanggungjawaban bendahara.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi &amp; Navigasi Cepat Pembahasan:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#keunggulan-pasokan-langsung-pabrik" style="color: #15803d; text-decoration: none;">Mengapa Unit Usaha Desa Membutuhkan Pasokan Bumbu Langsung dari Pabrik?</a></li>
        <li><a href="#tiga-paket-produk-gerai-desa" style="color: #15803d; text-decoration: none;">Pemetaan 3 Paket Produk Bumbu Paling Cepat Laku untuk Gerai Desa</a></li>
        <li><a href="#tabel-katalog-karton-koperasi" style="color: #15803d; text-decoration: none;">Tabel Harga Acuan Karton Pabrik, Isi Dus, &amp; Posisi di Etalase Gerai</a></li>
        <li><a href="#simulasi-anggaran-dan-shu" style="color: #15803d; text-decoration: none;">Simulasi Anggaran Belanja Stok dan Estimasi Tambahan SHU Bulanan</a></li>
        <li><a href="#dukungan-9-cabang-dan-pembukuan" style="color: #15803d; text-decoration: none;">Jaringan 9 Cabang Resmi, Nota Digital My Wowin, &amp; Akuntabilitas Bendahara</a></li>
        <li><a href="#langkah-pengadaan-resmi" style="color: #15803d; text-decoration: none;">5 Langkah Praktis Pengadaan Stok Pabrik &amp; Aktivasi Mitra VIP</a></li>
        <li><a href="#faq-pengadaan-koperasi-desa" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Pengadaan &amp; Pengiriman ke Wilayah Desa (FAQ)</a></li>
    </ul>
</div>

<h2 id="keunggulan-pasokan-langsung-pabrik">Mengapa Koperasi Desa Membutuhkan Pasokan Bumbu Langsung dari Pabrik?</h2>

<p>Tantangan terbesar yang sering dihadapi pengelola gerai sembako milik desa adalah selisih harga beli yang terlalu tipis ketika kulakan masih bergantung pada pedagang tingkat ketiga. Jika harga beli sudah tinggi, gerai sulit menjual di bawah harga pasar ritel sehingga anggota kurang merasakan manfaat ekonomi dari berbelanja di koperasi desa sendiri.</p>

<p>Dengan menggandeng jalur distribusi langsung dari PT Wowin Purnomo Putera, pengurus memperoleh produk berstandar produksi higienis CPPOB dari ekstraksi kedelai hitam pilihan dan gula merah kelapa asli. Seluruh lima merek resmi perusahaan pun telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta bersertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a> bernomor ID 35410000004080320 sehingga aman untuk konsumsi warga maupun pengadaan program resmi desa.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="tiga-paket-produk-gerai-desa">Grosir Sembako Koperasi Desa 2026: 3 Paket Produk Bumbu Paling Cepat Laku</h2>

<p>Agar rak gerai desa tidak hanya ramai pada awal bulan, pengurus perlu menyusun kombinasi kemasan sesuai profil pembeli di lingkungan sekitar. Melalui skema grosir sembako koperasi desa 2026 dari PT Wowin Purnomo Putera, stok dapat dibagi ke dalam tiga kategori utama berikut:</p>

<h3>1. Paket Sembako Anggota &amp; Dapur Rumah Tangga (Lini Kecap Manis Wowin)</h3>
<p>Untuk penjualan eceran harian di etalase gerai maupun isian paket sembako anggota menjelang hari besar, lini Wowin dengan kandungan Garam Himalaya menjadi primadona keluarga. Kemasan paling laris adalah <a href="/products/51">Kecap Manis Wowin Botol Kaca 192 Gram</a> (isi 48 pcs/karton, Rp426.624/karton atau Rp8.888/pcs, BPOM RI MD 223771000400832) serta <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> (isi 24 pcs/karton, Rp359.976/karton atau Rp14.999/pcs).</p>

<p>Selain botol kaca, ibu rumah tangga desa sangat menyukai kemasan isi ulang praktis yang tidak mudah pecah. Anda dapat menyediakan <a href="/products/11">Kecap Manis Wowin Pouch 600 Gram</a> berfitur Autolock (isi 12 pcs/karton, Rp306.000/karton atau Rp25.500/pcs, BPOM RI MD 243771003500832) dan <a href="/products/12">Wowin Botol Plastik 625 ml</a> (isi 20 pcs/karton, Rp499.980/karton) sebagai pilihan hemat keluarga besar.</p>

<h3>2. Pasokan Warung Kelontong, Bakso, &amp; Gorengan Desa (Lini Rajaku, Jangkar, &amp; Saos 500 ml)</h3>
<p>Salah satu sumber perputaran uang tercepat bagi koperasi desa adalah menyuplai pedagang kuliner mikro di sekitar pasar desa, mulai dari penjual bakso, mie ayam, nasi goreng, sate, hingga lapak gorengan sore. Sediakan <a href="/products/26">Rajaku Premium Gold Botol 500 ml</a> (isi 20 pcs/karton, Rp182.000/karton atau Rp9.100/botol, BPOM RI MD 257213005284), <a href="/products/54">Kecap Manis Rajaku Hijau 500 ml</a> (Rp286.000/karton), serta <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (isi 20 pcs/karton, Rp199.980/karton).</p>

<p>Lengkapi pula satu rak pendamping berisi <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> (isi 30 pcs/karton, Rp209.970 atau Rp6.999/botol, BPOM RI MD 256313014284), <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> (Rp209.970/karton isi 30 pcs), <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> (Rp71.988/karton isi 12 pcs), dan <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (Rp78.000/karton isi 12 pcs, BPOM RI MD 255713054284) agar seluruh pedagang desa cukup belanja di satu tempat.</p>

<h3>3. Kebutuhan Dapur Umum, Hajatan Warga, &amp; Program Gizi (Lini Jerigen 6,2 Kg &amp; 26 Kg)</h3>
<p>Ketika musim hajatan warga, kerja bakti desa, maupun pengadaan dapur program makan bergizi berlangsung, permintaan kecap dan saus ukuran besar meningkat tajam. Pengurus dapat menyiapkan stok <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (isi 2 jerigen/karton, Rp249.000 atau Rp124.500/jerigen, BPOM RI MD 257213024284), <a href="/products/46">KM Jangkar Jirigen 26 Kg</a> (Rp229.800/jerigen), <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> (Rp290.000/karton isi 2 jerigen, BPOM RI MD 257213032284), maupun <a href="/products/16">Kecap Manis Wowin Jirigen 6,2 Kg</a> (Rp397.998/karton isi 2 jerigen).</p>

<p>Simak pula acuan komposisi paket sosial dan dapur berskala besar pada panduan <a href="/artikels/paket-sembako-bumbu-dapur-untuk-pengadaan-bansos-murah">paket sembako bumbu dapur untuk pengadaan bansos</a> serta <a href="/artikels/pengadaan-bumbu-dapur-skala-besar-untuk-dapur-mbg">pengadaan bumbu dapur skala besar untuk dapur MBG</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-katalog-karton-koperasi">Tabel Harga Acuan Karton Pabrik, Isi Dus, &amp; Posisi di Gerai Koperasi Desa</h2>

<p>Sebagai acuan penyusunan Rencana Anggaran Belanja (RAB) pengurus pengadaan sembako di tingkat desa, berikut ringkasan spesifikasi isi karton dan harga acuan katalog resmi dari pabrik PT Wowin Purnomo Putera:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Produk Resmi Wowin Food</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Isi / Karton</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Harga Acuan Katalog</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Fungsi Utama di Gerai Desa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Botol Kaca 192 gr</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">48 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp426.624 (Rp8.888/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Isian paket sembako anggota &amp; eceran ekonomis</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Botol Kaca 380 gr</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">24 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp359.976 (Rp14.999/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rak sembako harian rumah tangga &amp; bingkisan SHU</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Pouch 600 gr Autolock</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">12 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp306.000 (Rp25.500/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Isi ulang hemat keluarga &amp; aman anti-pecah</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku Gold &amp; Jangkar 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">20 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp182.000 – Rp199.980</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Pasokan warung makan, bakso, &amp; nasi goreng desa</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Cabe Tani &amp; Raja Tomat 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">30 pcs / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp209.970 (Rp6.999/pcs)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Pelengkap pedagang gorengan, cilok, &amp; mie ayam</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Jangkar &amp; Rajaku Jirigen 6,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">2 jerigen / karton</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp249.000 – Rp290.000</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Dapur umum hajatan, katering, &amp; dapur gizi desa</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-anggaran-dan-shu">Simulasi Anggaran Belanja Stok dan Estimasi Tambahan SHU Koperasi Desa</h2>

<p>Salah satu kelebihan sistem pengadaan langsung di PT Wowin Purnomo Putera adalah fleksibilitas pemesanan campur varian (mix order) sehingga kas unit usaha tidak tersendat pada satu produk saja. Meskipun gerai menjual ke anggota dengan selisih tipis sekitar 10% hingga 15% agar harga tetap ramah di kantong warga, volume perputaran rutin menghasilkan tambahan Sisa Hasil Usaha (SHU) yang nyata setiap bulan:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Skala Gerai Unit Usaha Desa</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Anggaran Stok Awal</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Perputaran Bulanan</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Estimasi Tambahan SHU / Bulan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Skala Rintisan (&lt;150 KK)</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp4.000.000 – Rp6.000.000</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">35 – 50 karton + 10 jerigen</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rp1.100.000 – Rp1.850.000</strong></td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Skala Menengah Aktif</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp12.000.000 – Rp20.000.000</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">110 karton + 35 jerigen</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rp3.400.000 – Rp5.200.000</strong></td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Skala Pusat / Kecamatan</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp35.000.000 – Rp55.000.000+</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">300+ karton + 90+ jerigen</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rp9.500.000 – Rp14.500.000+</strong></td>
            </tr>
        </tbody>
    </table>
</div>

<p>Potensi laba tersebut masih dapat dimaksimalkan lagi melalui akumulasi poin loyalitas Mitra VIP yang otomatis masuk pada setiap transaksi pemesanan stok. Pelajari pula rincian manfaat keanggotaan dan strategi distribusi pada artikel <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako">keuntungan gabung Mitra VIP My Wowin</a> serta <a href="/artikels/panduan-jadi-agen-kecap-2026-untung-besar-dari-pabrik">panduan jadi agen kecap 2026 untung besar dari pabrik</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="dukungan-9-cabang-dan-pembukuan">Jaringan 9 Cabang Resmi, Nota Digital My Wowin, &amp; Akuntabilitas Bendahara</h2>

<p>Pengelolaan usaha milik bersama seperti koperasi desa menuntut transparansi dokumen belanja yang rapi agar mudah diaudit saat Rapat Anggota Tahunan (RAT). Platform resmi My Wowin menjawab kebutuhan tersebut dengan menyediakan riwayat transaksi, rincian harga satuan karton yang jelas, hingga e-nota digital otomatis untuk setiap pesanan yang tercatat.</p>

<p>Dari sisi kelancaran logistik, layanan pengadaan stok pabrik ini didukung penuh oleh sembilan kantor cabang resmi PT Wowin Purnomo Putera di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang. Pengiriman dari cabang terdekat menjaga ongkos angkut tetap ekonomis sekaligus memastikan produk tiba dalam kondisi batch produksi terbaru. Anda dapat membaca informasi selengkapnya di <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>, <a href="/artikels/pusat-kulakan-sembako-online-murah-langsung-dari-pabrik">pusat kulakan sembako online langsung pabrik</a>, serta <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">profil pabrik resmi sejak tahun 1997</a>.</p>

<h2 id="langkah-pengadaan-resmi">5 Langkah Praktis Pengadaan Grosir Sembako Koperasi Desa 2026 &amp; Aktivasi Mitra VIP</h2>

<p>Pengurus unit perdagangan desa, KUD, maupun pengelola BUMDes dapat langsung memulai pengadaan stok bumbu dapur tangan pertama melalui lima tahapan ringkas berikut:</p>

<ol>
    <li><strong>Daftarkan Akun Resmi Unit Usaha:</strong> Buat akun gratis di mywowin.com atau aplikasi Android My Wowin di Google Play Store atas nama gerai desa dengan nomor WhatsApp aktif pengurus pengadaan.</li>
    <li><strong>Pilih Cabang Wilayah Terdekat:</strong> Tentukan satu dari sembilan kantor cabang resmi terdekat agar armada pengiriman cabang maupun ekspedisi kargo dapat menjangkau lokasi desa secara cepat dan hemat.</li>
    <li><strong>Ajukan Verifikasi Akun Mitra VIP:</strong> Hubungi tim kemitraan grosir melalui WhatsApp resmi untuk mengaktifkan status Mitra VIP, memperoleh daftar harga partai karton, dan mendapatkan pendampingan petugas sales wilayah.</li>
    <li><strong>Susun Pesanan Campur Sesuai Kebutuhan Warga:</strong> Gabungkan stok eceran warga (Wowin 192g, 380g, Pouch 600g), stok pedagang pasar desa (Rajaku, Jangkar 500 ml, Saos Cabe Tani, Saos Raja Tomat, Cuka 150 ml), dan jerigen 6,2 kg dalam satu nota.</li>
    <li><strong>Simpan E-Nota Digital untuk Arsip RAT:</strong> Manfaatkan bukti transaksi digital dan pelacakan pengiriman di dasbor akun sebagai lampiran resmi laporan keuangan bendahara setiap bulan.</li>
</ol>

<h2 id="faq-pengadaan-koperasi-desa">Pertanyaan Umum Seputar Pengadaan Grosir Sembako Koperasi Desa (FAQ)</h2>

<h3>1. Apakah ada biaya pendaftaran kemitraan bagi pengurus koperasi desa atau BUMDes?</h3>
<p>Tidak ada biaya pendaftaran maupun pungutan administrasi apa pun (100% gratis). Seluruh anggaran pengadaan sepenuhnya digunakan untuk pembelian stok barang fisik sesuai kebutuhan gerai desa Anda.</p>

<h3>2. Apakah unit usaha desa dapat memesan berbagai merek dan ukuran dalam satu pengiriman?</h3>
<p>Ya, sistem mix order kami memungkinkan pengurus menggabungkan kecap botol kaca, pouch 600g, botol plastik 500 ml, saus sambal, saus tomat, cuka makan, hingga jerigen 6,2 kg dalam satu faktur pengiriman terpadu.</p>

<h3>3. Bagaimana cara memastikan pengiriman menjangkau wilayah desa di luar Jawa Timur?</h3>
<p>Selain sembilan kantor cabang resmi yang menjangkau Jawa Timur, Jawa Tengah, DIY, Jawa Barat, dan Banten, tim logistik kami juga bermitra dengan ekspedisi kargo terpercaya untuk pengiriman rapi ke seluruh kecamatan hingga luar pulau Jawa.</p>

<h3>4. Apakah dokumen izin edar BPOM dan sertifikat Halal tersedia untuk keperluan audit pengadaan?</h3>
<p>Seluruh produk resmi PT Wowin Purnomo Putera (Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat) telah memiliki nomor izin edar BPOM RI MD serta sertifikasi Halal BPJPH yang tercetak jelas di label setiap kemasan dan dapat diverifikasi langsung secara daring.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Keberhasilan gerai sembako desa dalam menyejahterakan anggota sekaligus menumbuhkan SHU sangat bergantung pada kekuatan rantai pasok barang kebutuhan pokok. Memilih layanan grosir sembako koperasi desa 2026 murah langsung pabrik dari PT Wowin Purnomo Putera menghadirkan kombinasi ideal berupa harga karton tangan pertama, pilihan lengkap lintas segmen warga dan pedagang, legalitas BPOM RI serta Halal, hingga transparansi e-nota digital yang siap mendukung tata kelola modern di desa Anda.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Lengkapi Gerai Sembako Desa Anda dengan Stok Harga Pabrik?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan RAB pengadaan karton kecap, saus, cuka makan, dan aktivasi akun Mitra VIP bersama tim grosir resmi PT Wowin Purnomo Putera sekarang juga.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20pengurus%20koperasi%20desa%20ingin%20tanya%20daftar%20harga%20grosir%20sembako%20langsung%20pabrik%202026." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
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
