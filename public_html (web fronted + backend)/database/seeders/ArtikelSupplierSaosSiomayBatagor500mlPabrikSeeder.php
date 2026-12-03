<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelSupplierSaosSiomayBatagor500mlPabrikSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Supplier Saos Siomay Batagor 500ml Murah Langsung Pabrik';
        $slug = 'supplier-saos-siomay-batagor-500ml-murah-langsung-pabrik';

        $coverPath = 'foto_artikel/cover-supplier-saos-siomay-batagor-500ml-murah-langsung-pabrik.jpg';
        $bodyImage1 = 'foto_artikel/pelengkap-saus-kecap-gerobak-siomay-batagor-bandung-wowin.jpg';
        $bodyImage2 = 'foto_artikel/stok-grosir-karton-saos-siomay-batagor-500ml-pabrik-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Supplier saos siomay batagor 500ml murah langsung pabrik dari PT Wowin Purnomo Putera membantu pedagang kuliner Bandung, gerobak keliling, dan stan jajanan mendapatkan saus sambal serta saus tomat kental berizin BPOM dengan biaya modal harian super hemat. Kemasan botol plastik 500 ml berulir kuat ini praktis ditata rapi di atas gerobak maupun dibawa berjualan setiap hari.</p>

<p>Dalam penyajian siomay ikan kukus maupun batagor goreng renyah, siraman bumbu kacang gurih selalu terasa kurang sempurna tanpa kucuran saus merah kental dan kecap manis di atasnya. Perpaduan rasa pedas gurih saus cabai, segar manis-asam saus tomat, serta legitnya kecap manis menciptakan dimensi rasa khas yang langsung memikat pembeli sejak suapan pertama.</p>

<p>Memilih kemasan botol plastik ukuran 500 ml langsung dari produsen tangan pertama memberi keuntungan ganda bagi pemilik lapak. Selain tekstur saus tetap stabil di dekat uap panas dandang siomay maupun penggorengan batagor, struktur harga per karton isi 30 botol menekan pengeluaran kondimen harian secara signifikan dibandingkan membeli eceran di warung sekitar.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pasokan Saos 500ml untuk Usaha Siomay &amp; Batagor:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#alasan-saos-bpom-siomay-batagor" style="color: #15803d; text-decoration: none;">Mengapa Pedagang Kuliner Bandung Wajib Memilih Saos Berizin BPOM?</a></li>
        <li><a href="#keunggulan-saos-500ml-pabrik" style="color: #15803d; text-decoration: none;">6 Keunggulan Saos Cabe Tani &amp; Raja Tomat 500ml Langsung Pabrik</a></li>
        <li><a href="#kombinasi-saus-kecap-gerobak" style="color: #15803d; text-decoration: none;">Teknik Penyajian Saos &amp; Kecap untuk Gerobak Siomay Batagor Laris</a></li>
        <li><a href="#tabel-komparasi-modal-saos" style="color: #15803d; text-decoration: none;">Tabel Perbandingan Varian Saos 500ml, Bantal 600g, &amp; Kecap Gerobak</a></li>
        <li><a href="#jaringan-cabang-resmi-mywowin" style="color: #15803d; text-decoration: none;">Jaringan 9 Cabang Resmi &amp; Kemudahan Belanja via Aplikasi My Wowin</a></li>
        <li><a href="#langkah-order-kartonan-pabrik" style="color: #15803d; text-decoration: none;">Langkah Praktis Pemesanan Kartonan Langsung Pabrik &amp; Mitra VIP</a></li>
        <li><a href="#faq-saos-siomay-batagor" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Stok Saos Botol 500ml (FAQ)</a></li>
    </ul>
</div>

<h2 id="alasan-saos-bpom-siomay-batagor">Mengapa Pedagang Kuliner Bandung Memilih Supplier Saos Siomay Batagor Berizin BPOM?</h2>

<p>Pembeli siomay dan batagor modern—mulai dari karyawan perkantoran, keluarga, hingga orang tua murid di kantin sekolah—kini sangat memperhatikan kebersihan bahan pelengkap yang dikucurkan di atas makanan. Penggunaan saus kiloan tanpa merek kerap menimbulkan masalah klasik berupa warna merah menyolok tak wajar, konsistensi encer yang cepat memisahkan air, serta rasa getir di tenggorokan.</p>

<p>Beralih ke lini kondimen resmi buatan PT Wowin Purnomo Putera menjaga reputasi gerobak Anda sekaligus memastikan keamanan konsumsi pelanggan. Varian <a href="/products/42">Saos Cabe Tani 500 ml</a> mengantongi izin resmi BPOM RI MD 256313014284, sementara <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> juga terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">portal BPOM RI</a> serta bersertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-saos-500ml-pabrik">6 Keunggulan Wowin Food sebagai Supplier Saos Siomay Batagor 500ml Murah Langsung Pabrik</h2>

<p>Berdiri sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, dengan penerapan sistem Cara Produksi Pangan Olahan yang Baik (CPPOB), PT Wowin Purnomo Putera merancang lini saus botol 500 ml agar menjawab seluruh kebutuhan nyata pedagang siomay, batagor, dan jajanan kaki lima:</p>

<ol>
    <li><strong>Tekstur Kental Mantap Menyatu Sempurna dengan Bumbu Kacang:</strong> Kekentalan seimbang membuat saus tidak mudah tenggelam mencair saat dikucurkan di atas bumbu kacang kental maupun potongan batagor goreng panas, sehingga tampilan sepiring hidangan tampak jauh lebih menggugah selera.</li>
    <li><strong>Karakter Pedas Bawang Putih Gurih &amp; Tomat Manis-Asam Segar:</strong> Saos Cabe Tani menghadirkan sentuhan pedas gurih beraroma bawang putih yang memperkuat gurihnya ikan tenggiri pada siomay, sedangkan Saos Raja Tomat memberi warna merah cerah segar bagi penikmat rasa manis-asam yang ramah anak.</li>
    <li><strong>Desain Botol Plastik 500 ml Berulir Bawah Antiselip &amp; Anti-Pecah:</strong> Lima lekuk ulir horizontal pada bagian bawah botol membuat genggaman tetap mantap meski tangan terkena minyak gorengan batagor, ringan diangkut menggunakan sepeda motor keliling, serta tahan benturan di dalam kotak gerobak.</li>
    <li><strong>Harga Tangan Pertama Paket 1 Karton Isi 30 Botol:</strong> Dengan harga acuan katalog satuan Rp6.999 per botol 500 ml dan potongan grosir khusus pembelian per karton isi 30 pcs langsung dari jaringan pabrik, modal kondimen per porsi dapat ditekan seminimal mungkin.</li>
    <li><strong>Legalitas BPOM RI MD &amp; Halal BPJPH Tercetak Jelas pada Label:</strong> Kejelasan identitas pabrik PT Wowin Purnomo Putera, kode produksi, tanggal kedaluwarsa, izin edar BPOM, dan logo Halal meningkatkan rasa percaya konsumen ketika melihat botol tersusun rapi di etalase lapak.</li>
    <li><strong>Stok Kontinyu via 9 Kantor Cabang &amp; Keuntungan Mitra VIP:</strong> Ketersediaan barang langsung dari pabrik dan sembilan cabang regional mencegah gangguan stok saat pesanan ramai, sekaligus memberikan tambahan poin loyalitas Mitra VIP untuk setiap transaksi rutin.</li>
</ol>

<p>Sinergi mutu rasa yang seragam dan harga langsung pabrik inilah yang menjadikan peran supplier saos siomay batagor 500ml dari PT Wowin Purnomo Putera pilihan utama pedagang UMKM maupun agen sembako. Pelajari sejarah serta standar kualitas fasilitas produksinya melalui profil <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">pabrik resmi PT Wowin Purnomo Putera sejak tahun 1997</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="kombinasi-saus-kecap-gerobak">Teknik Penyajian Saos &amp; Kecap untuk Gerobak Siomay Batagor Laris</h2>

<p>Kunci kelezatan seporsi siomay dan batagor ala pedagang profesional terletak pada keselarasan tiga kondimen utama: bumbu kacang gurih, saus merah kental, dan kecap manis pekat beraroma karamel. Untuk melayani beragam selera pembeli di meja gerobak, sediakan <a href="/products/42">Saos Cabe Tani 500 ml</a> bagi pencinta pedas gurih dan <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> untuk pembeli yang menyukai rasa segar manis-asam.</p>

<p>Sebagai pasangan kucuran terakhir di atas bumbu kacang dan perasan jeruk limau, pedagang siomay batagor sangat disarankan memakai kecap manis kemasan 500 ml seragam agar penataan gerobak tetap ringkas sekaligus hemat modal. Anda dapat memadukannya bersama <a href="/products/54">Kecap Manis Rajaku Hijau 500 ml</a> (Rp14.300), <a href="/products/26">Rajaku Premium Gold 500 ml</a> (Rp9.100), ataupun pilihan ekonomis favorit gerobak keliling <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (Rp9.999, 1 karton isi 20 pcs).</p>

<p>Bagi kedai batagor kuah atau gerai yang telah memiliki omzet puluhan kilogram adonan setiap hari, efisiensi isi ulang botol pencet dapat ditingkatkan lagi menggunakan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> (Rp5.999, 1 karton isi 12 pcs), paket karton <a href="/products/41">Saos Cabe Tani Dos</a>, <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> (Rp5.999), <a href="/products/53">Saos Raja Tomat Dus</a>, hingga kemasan dapur besar <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a> (Rp30.400) dan <a href="/products/39">Raja Tomat Jirigen 5,2 Kg</a> (Rp22.650). Jika gerai Anda juga menyajikan menu berkuah segar, tambahkan <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (Rp6.500) dalam satu pengiriman.</p>

<h3>Pengaturan Stok Mingguan agar Kesegaran Saus dan Perputaran Kas Tetap Ideal</h3>
<p>Rata-rata gerobak siomay batagor ramai menghabiskan dua hingga tiga botol saus 500 ml per hari operasional. Dengan menyetok satu karton isi 30 botol Saos Cabe Tani dan setengah hingga satu karton Saos Raja Tomat setiap dua minggu, modal belanja tidak mengendap terlalu lama sementara gerobak selalu siap melayani lonjakan pesanan acara kantor maupun arisan keluarga.</p>

<h3 id="tabel-komparasi-modal-saos">Tabel Perbandingan Varian Saos 500ml, Bantal 600g, &amp; Kecap Gerobak</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Produk Resmi Wowin Food</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Isi Partai Karton</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Harga Acuan Katalog</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Rekomendasi Penggunaan di Lapak</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Cabe Tani 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 30 botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp6.999 / botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Saus cabai pedas gurih kucuran utama siomay &amp; batagor</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Raja Tomat 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 30 botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp6.999 / botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Saus tomat manis-asam segar bagi pembeli anak &amp; keluarga</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Ball 600 gr (Cabe / Tomat)</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 12 bantal</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp5.999 / ball</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Opsi isi ulang botol pencet paling irit untuk lapak ramai</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Jirigen 5,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Satuan jerigen higienis</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp22.650 – Rp30.400</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Produksi multi-gerobak, katering siomay, &amp; stan mal</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar / Rajaku 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 20 botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp9.100 – Rp14.300</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kecap manis pekat penyeimbang gurih bumbu kacang &amp; jeruk limau</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="jaringan-cabang-resmi-mywowin">Jaringan 9 Cabang Resmi &amp; Kemudahan Belanja via Aplikasi My Wowin</h2>

<p>Memperoleh pasokan langsung dari supplier saos siomay batagor 500ml yang memiliki cabang distribusi dekat dengan kota usaha Anda sangat efektif memangkas ongkos kirim. PT Wowin Purnomo Putera mengoperasikan sembilan kantor cabang resmi mencakup Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang.</p>

<p>Seluruh pemesanan partai karton maupun campuran varian dapat dilakukan cepat lewat situs resmi dan aplikasi Android My Wowin. Baca juga panduan pengadaan pelengkap lainnya pada artikel <a href="/artikels/supplier-saos-pentol-cilok-500ml-murah-untuk-pedagang">pasokan saos pentol cilok 500ml</a>, <a href="/artikels/supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner">pasokan saos bantal 600g</a>, <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml</a>, serta cara belanja praktis di <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="langkah-order-kartonan-pabrik">Langkah Praktis Pemesanan Kartonan Langsung Pabrik &amp; Mitra VIP</h2>

<p>Baik untuk kebutuhan gerobak pribadi, jaringan franchise siomay batagor, maupun agen sembako yang memasok pedagang kaki lima di pasar induk, berikut empat langkah praktis memulai kemitraan belanja grosir resmi:</p>

<ol>
    <li><strong>Daftar Akun &amp; Pilih Cabang Wilayah Terdekat:</strong> Buat akun di mywowin.com atau aplikasi My Wowin di Play Store, lalu tentukan satu dari sembilan kantor cabang resmi terdekat guna mendapatkan rute pengiriman tercepat.</li>
    <li><strong>Susun Kombinasi Karton Saos &amp; Kecap:</strong> Masukkan jumlah karton Saos Cabe Tani 500 ml (isi 30 botol) dan Saos Raja Tomat 500 ml sesuai kebutuhan mingguan, lalu gabungkan dengan kecap manis 500 ml Jangkar atau Rajaku.</li>
    <li><strong>Konsultasi Harga Partai &amp; Aktivasi Mitra VIP:</strong> Hubungi tim WhatsApp grosir resmi untuk mengecek promo pembelian dus terbaru sekaligus memastikan akun Anda aktif mengumpulkan poin hadiah Mitra VIP.</li>
    <li><strong>Pengiriman Karton Kokoh Siap Jual &amp; Pakai:</strong> Tim gudang memproses pengemasan menggunakan dus karton bergelombang standar pabrik yang aman ditumpuk dan mengirimkannya sesuai jadwal armada cabang atau ekspedisi pilihan Anda.</li>
</ol>

<h2 id="faq-saos-siomay-batagor">Pertanyaan Umum Seputar Stok Saos Botol 500ml (FAQ)</h2>

<h3>1. Berapa jumlah botol dalam 1 karton Saos Cabe Tani dan Saos Raja Tomat 500 ml?</h3>
<p>Setiap satu karton resmi <a href="/products/42">Saos Cabe Tani 500 ml</a> maupun <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> berisi tepat 30 botol plastik bersegel pabrik sehingga sangat hemat untuk stok rutin lapak maupun dijual kembali oleh agen sembako.</p>

<h3>2. Apakah rasa Saos Cabe Tani cocok dipadukan dengan bumbu kacang siomay dan batagor?</h3>
<p>Sangat cocok. Tekstur kentalnya tidak mudah meleleh di atas bumbu kacang, sementara aroma bawang putih dan pedas gurihnya menyatu harmonis bersama gurihnya kacang tanah goreng, kecap manis, serta perasan jeruk limau.</p>

<h3>3. Bagaimana cara menyimpan stok karton saus 500 ml di rumah atau kios agar tetap prima?</h3>
<p>Simpan dus karton di atas alas kering atau rak bersih yang sejuk dan terhindar dari sinar matahari langsung. Saat berjualan di gerobak, selalu tutup rapat ulir merah botol setelah menuang dan bersihkan bibir botol di akhir hari agar tampilan tetap higienis.</p>

<h3>4. Bisakah memesan campur antara saos 500 ml, bantal 600g, jerigen 5,2 kg, dan kecap 500 ml?</h3>
<p>Sangat bisa. Anda bebas mengombinasikan seluruh merek resmi PT Wowin Purnomo Putera (Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat) dalam satu nota pengiriman agar biaya angkut lebih irit.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Mempertahankan pelanggan setia siomay dan batagor dimulai dari ketepatan memilih pelengkap saus yang kental, harum, aman, dan berharga miring. Menggandeng PT Wowin Purnomo Putera sebagai supplier saos siomay batagor 500ml murah langsung pabrik memberikan usaha Anda jaminan pasokan Saos Cabe Tani serta Saos Raja Tomat berizin BPOM RI dan Halal BPJPH dengan harga kartonan paling bersaing untuk mendongkrak laba harian.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Dapatkan Harga Pabrik Saos Siomay &amp; Batagor 500ml per Karton?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi admin grosir resmi PT Wowin Purnomo Putera sekarang untuk meminta daftar harga dus isi 30 botol, paket kecap 500ml, dan pendaftaran akun Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20tanya%20harga%20grosir%20karton%20Saos%20Cabe%20Tani%20dan%20Raja%20Tomat%20500ml%20untuk%20usaha%20siomay%20batagor." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products/42" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Saos Cabe Tani 500ml</a>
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
