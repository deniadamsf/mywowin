<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelRekomendasiKecapPecelLeleTerbaik2026HematHppSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Rekomendasi Kecap Pecel Lele Terbaik 2026 yang Hemat HPP';
        $slug = 'rekomendasi-kecap-pecel-lele-terbaik-2026-yang-hemat-hpp';

        $coverPath = 'foto_artikel/cover-rekomendasi-kecap-pecel-lele-terbaik-2026-yang-hemat-hpp.jpg';
        $bodyImage1 = 'foto_artikel/dapur-warung-pecel-lele-jerigen-jangkar-rajaku-hemat-hpp.jpg';
        $bodyImage2 = 'foto_artikel/stok-grosir-kecap-pecel-lele-jerigen-dan-botol-500ml-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Rekomendasi kecap pecel lele terbaik 2026 yang hemat HPP langsung dari pabrik resmi PT Wowin Purnomo Putera membantu pemilik warung tenda Lamongan, kedai ayam goreng, dan rumah makan penyetan menekan biaya bahan baku tanpa menurunkan kenikmatan rasa. Pilihan kecap manis kental yang gurih manis seimbang sangat menentukan selera makan pengunjung setiap malam.</p>

<p>Di hampir seluruh warung pecel lele pinggir jalan hingga depot penyetan modern, kecap manis memegang dua peran penting sekaligus. Selain menjadi kucuran wajib di atas nasi uduk dan campuran pelembut pedas pada sambal tomat terasi Lamongan, kecap manis juga merupakan bumbu oles utama untuk menu pendamping laris seperti lele bakar, ayam bakar, bebek bakar, hingga tahu tempe bacem.</p>

<p>Apabila pemilik warung masih membeli kecap kemasan eceran dari minimarket atau menggunakan merek encer yang boros tuang, biaya belanja kondimen bulanan akan membengkak drastis. Memilih lini kecap manis resmi buatan PT Wowin Purnomo Putera asal Trenggalek memberi kualitas rasa kedelai hitam pekat dengan struktur harga pabrik yang jauh lebih menguntungkan.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Kecap Manis Hemat HPP untuk Warung Pecel Lele:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#kriteria-kecap-warung-lamongan" style="color: #15803d; text-decoration: none;">Kriteria Kecap Kental &amp; Legal yang Dicari Pemilik Warung Tenda Lamongan</a></li>
        <li><a href="#empat-pilihan-kecap-wowin" style="color: #15803d; text-decoration: none;">4 Pilihan Varian Kecap Manis PT Wowin Paling Menguntungkan Tahun 2026</a></li>
        <li><a href="#strategi-meja-vs-dapur" style="color: #15803d; text-decoration: none;">Strategi Kombinasi Kemasan Meja Makan vs Jerigen Panggangan</a></li>
        <li><a href="#tabel-perbandingan-hpp-pecel-lele" style="color: #15803d; text-decoration: none;">Tabel Perbandingan Harga Acuan, BPOM, &amp; Efisiensi per Porsi</a></li>
        <li><a href="#jaringan-cabang-resmi-wowin" style="color: #15803d; text-decoration: none;">Distribusi 9 Cabang Resmi &amp; Kemudahan Belanja Stok via My Wowin</a></li>
        <li><a href="#langkah-order-hemat-warung" style="color: #15803d; text-decoration: none;">Langkah Praktis Pesan Grosir Pabrik &amp; Aktivasi Mitra VIP</a></li>
        <li><a href="#faq-kecap-pecel-lele" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Stok Kecap Warung Pecel Lele (FAQ)</a></li>
    </ul>
</div>

<h2 id="kriteria-kecap-warung-lamongan">Mengapa Warung Tenda Lamongan Membutuhkan Rekomendasi Kecap Pecel Lele Kental &amp; Legal?</h2>

<p>Ciri khas sambal pecel lele Lamongan adalah perpaduan tomat goreng, cabai rawit segar, bawang merah, dan terasi matang yang gurih pedas. Saat pengunjung menuangkan kecap manis ke pinggir cobek sambal atau di atas nasi hangat, kecap yang terlalu encer akan membuat sambal berair dan rasanya hambar, sehingga pembeli cenderung menuang berulang kali sampai boros.</p>

<p>Sebaliknya, kecap manis bertekstur kental alami dari ekstraksi kedelai hitam pilihan dan gula merah kelapa asli cukup dituang sedikit saja untuk langsung mengangkat aroma karamel dan menyeimbangkan pedasnya sambal. Seluruh lini kecap PT Wowin Purnomo Putera diproduksi sesuai standar CPPOB sejak 1997, terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">portal BPOM RI</a> serta bersertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="empat-pilihan-kecap-wowin">4 Rekomendasi Kecap Pecel Lele Terbaik 2026 yang Hemat HPP dari PT Wowin</h2>

<p>Menyesuaikan skala omzet warung tenda kaki lima hingga depot penyetan berkapasitas puluhan meja, PT Wowin Purnomo Putera menyediakan empat pilihan lini kecap manis resmi yang teruji hemat biaya operasional:</p>

<ol>
    <li><strong>KM Jangkar Merah 500 ml &amp; Jerigen 6,2 Kg / 26 Kg (Juara Efisiensi Warung Tenda):</strong> Dirancang khusus untuk pelaku usaha makan harian yang mengutamakan penghematan HPP maksimal. Tersedia dalam kemasan praktis meja <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (Rp9.999, 1 karton isi 20 pcs), <a href="/products/48">KM Jangkar Biru 500 ml</a>, hingga isi ulang dapur hemat <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (Rp124.500, BPOM RI MD 257213024284) dan <a href="/products/46">Jirigen 26 Kg</a> (Rp229.800).</li>
    <li><strong>Kecap Manis Rajaku Hijau &amp; Rajaku Premium Gold (Ekstra Gurih untuk Sambal &amp; Bakaran):</strong> Kaya sari kedelai hitam pekat yang menghadirkan rasa manis gurih mantap di atas cobek sambal tomat maupun sebagai bahan olesan lele dan ayam bakar anti-gosong pahit. Pilih <a href="/products/26">Rajaku Premium Gold Botol 500 ml</a> (Rp9.100), <a href="/products/54">Rajaku Hijau Botol 500 ml</a> (Rp14.300), atau <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> (Rp145.000, BPOM RI MD 257213032284).</li>
    <li><strong>Kecap Manis Wowin Botol Kaca 380g &amp; 192g (Tampilan Berkelas untuk Depot Penyetan):</strong> Bagi depot pecel lele permanen yang ingin menaikkan citra meja makan, formulasi kedelai hitam, gula merah kelapa, dan Garam Himalaya pada <a href="/products/52">Wowin Botol Kaca 380 Gram</a> (Rp14.999, 1 karton isi 24 pcs, BPOM RI MD 223771000400832) serta <a href="/products/51">Botol Kaca 192 Gram</a> (Rp8.888) memberikan sentuhan premium yang disukai pelanggan keluarga.</li>
    <li><strong>Kecap Manis Wowin Jirigen 6,2 Kg &amp; 26 Kg (Andalan Dapur Bakar Skala Besar):</strong> Untuk rumah makan pecel lele bercabang banyak yang menyajikan ratusan porsi ayam dan ikan bakar per malam, <a href="/products/16">Wowin Jirigen 6,2 Kg</a> (Rp198.999, BPOM RI MD 257213002284) dan <a href="/products/17">Wowin Jirigen 26 Kg</a> (Rp470.800) menjamin konsistensi warna cokelat mengilap di setiap piring.</li>
</ol>

<p>Memilih rekomendasi kecap pecel lele terbaik sesuai segmen harga jual per porsi membantu warung Anda menjaga margin laba bersih tetap sehat meski harga ikan lele, cabai rawit, dan minyak goreng berfluktuasi. Bandingkan pula kecocokan karamelisasinya pada ulasan <a href="/artikels/rekomendasi-kecap-ikan-bakar-terbaik-2026-yang-hemat-hpp">rekomendasi kecap ikan bakar 2026 hemat HPP</a> serta profil <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">pabrik resmi PT Wowin Purnomo Putera sejak tahun 1997</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="strategi-meja-vs-dapur">Strategi Kombinasi Kemasan Meja Makan vs Jerigen Panggangan</h2>

<p>Pengusaha warung pecel lele Lamongan berpengalaman jarang mengandalkan satu jenis kemasan saja untuk seluruh kebutuhan operasional. Strategi paling irit adalah memisahkan stok meja pelanggan dengan stok racikan dapur panggangan agar pemakaian mudah dikontrol dan tidak ada botol yang cepat kotor di area arang.</p>

<p>Di atas meja lesehan maupun meja kursi warung tenda, susun botol plastik 500 ml berulir antiselip seperti <a href="/products/47">KM Jangkar Merah 500 ml</a> atau <a href="/products/26">Rajaku Premium Gold 500 ml</a> (atau botol kaca <a href="/products/52">Wowin 380 Gram</a> untuk depot modern). Sementara itu, di stasiun pembakaran ayam dan lele, tuangkan bumbu oles langsung dari <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> atau <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> ke dalam mangkuk oles agar biaya bumbu per ekor lele bakar hanya berkisar ratusan rupiah saja.</p>

<h3>Racikan Olesan Lele &amp; Ayam Bakar Kental Mengilap Tanpa Boros Kecap</h3>
<p>Agar kulit lele bakar dan ayam bakar tampil berkilau cokelat keemasan tanpa terasa hambar, campurkan kecap manis Rajaku atau Jangkar bersama margarin cair, bawang putih halus, ketumbar sangrai, dan sedikit air jeruk nipis. Lakukan pengolesan dua tahap menjelang matang di atas bara api sedang sehingga gula merah kelapa terkaramelisasi wangi menempel sempurna di daging ikan.</p>

<p>Selain sebagai olesan bakaran, kecap manis kental juga cepat diubah menjadi sambal kecap iris favorit penikmat tempe goreng, tahu goreng, dan bebek bakar. Cukup campurkan irisan tipis cabai rawit merah, bawang merah segar, potongan tomat, dan perasan jeruk limau agar pelanggan mendapatkan variasi cocolan segar yang meningkatkan nilai jual menu warung tenda Anda setiap malam.</p>

<p>Bila warung Anda juga menyediakan menu pendamping seperti soto Lamongan, bakso, atau gorengan cocolan, Anda dapat sekaligus melengkapi meja makan menggunakan <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (Rp6.500), <a href="/products/42">Saos Cabe Tani 500 ml</a> (Rp6.999), serta <a href="/products/37">Saos Raja Tomat 500 ml</a> (Rp6.999) dalam satu kali pengiriman pabrik.</p>

<h3 id="tabel-perbandingan-hpp-pecel-lele">Tabel Perbandingan Harga Acuan, BPOM, &amp; Efisiensi per Porsi</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Varian Produk Resmi</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Harga Acuan Katalog</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Estimasi Biaya / 100 gr</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Posisi Terbaik di Warung Pecel Lele</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar Jirigen 26 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp229.800</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">± Rp884 / 100 gr</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Warung ramai &amp; kemitraan multi-tenda dengan omzet besar</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar Jirigen 6,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp124.500</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">± Rp2.008 / 100 gr</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Isi ulang botol meja &amp; olesan bakar warung tenda harian</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku Premium Gold 6,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp145.000</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">± Rp2.339 / 100 gr</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Bumbu oles lele/ayam bakar ekstra gurih &amp; sambal kecap</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar / Rajaku 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp9.100 – Rp14.300</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">± Rp1.319 – Rp2.072 / 100 gr</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol saji langsung meja tenda (ringan, antiselip, anti-pecah)</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Botol Kaca 380g &amp; 6,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp14.999 / Rp198.999</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">± Rp3.210 – Rp3.947 / 100 gr</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Depot penyetan modern &amp; restoran keluarga (Garam Himalaya)</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="jaringan-cabang-resmi-wowin">Distribusi 9 Cabang Resmi &amp; Kemudahan Belanja Stok via My Wowin</h2>

<p>Ketersediaan rekomendasi kecap pecel lele terbaik tidak berhenti pada mutu rasa saja, melainkan juga pada kemudahan restock tanpa harus menutup lapak terlalu awal demi kulakan jauh ke pasar induk. PT Wowin Purnomo Putera melayani pengiriman cepat melalui sembilan kantor cabang resmi di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang.</p>

<p>Pemilik warung tenda maupun agen sembako dapat memesan stok jerigen dan karton 500 ml secara transparan melalui situs web maupun aplikasi Android My Wowin. Lihat pula referensi pasokan lainnya di panduan <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml</a>, <a href="/artikels/grosir-kecap-botol-kaca-380g-murah-untuk-depot-resto">grosir kecap botol kaca 380g untuk depot &amp; resto</a>, <a href="/artikels/supplier-bumbu-dapur-horeca-2026-murah-langsung-pabrik">pasokan bumbu dapur HORECA 2026</a>, dan <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="langkah-order-hemat-warung">Langkah Praktis Pesan Grosir Pabrik &amp; Aktivasi Mitra VIP</h2>

<p>Mengamankan harga grosir tangan pertama untuk stok mingguan maupun bulanan warung pecel lele Anda sangat mudah dilakukan dalam empat langkah berikut:</p>

<ol>
    <li><strong>Registrasi Akun &amp; Pilih Cabang Terdekat:</strong> Daftarkan profil usaha Anda di mywowin.com atau aplikasi My Wowin di Play Store, lalu pilih salah satu dari sembilan kantor cabang resmi terdekat dengan lokasi warung Anda.</li>
    <li><strong>Kombinasikan Kemasan Meja &amp; Jerigen Dapur:</strong> Pilih paket ideal seperti 1 karton KM Jangkar Merah 500 ml (isi 20 pcs) atau Wowin 380g (isi 24 pcs) digabung dengan 1 hingga 2 jerigen 6,2 kg untuk stok dapur bakar dan isi ulang.</li>
    <li><strong>Konsultasi Harga Partai &amp; Daftar Mitra VIP:</strong> Hubungi admin WhatsApp grosir resmi untuk menanyakan harga partai terkini sekaligus mengaktifkan status Mitra VIP agar setiap kulakan rutin menghasilkan poin hadiah.</li>
    <li><strong>Terima Pengiriman Rapi Langsung ke Lokasi:</strong> Pesanan dikemas dalam dus karton standar pabrik dan jerigen bersegel rapat, lalu dikirim terjadwal oleh armada cabang atau ekspedisi terpercaya.</li>
</ol>

<h2 id="faq-kecap-pecel-lele">Pertanyaan Umum Seputar Stok Kecap Warung Pecel Lele (FAQ)</h2>

<h3>1. Varian mana yang paling irit HPP untuk warung pecel lele tenda baru buka?</h3>
<p>Untuk warung tenda yang mengejar modal super ringan, kombinasi <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> di meja tamu dan <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> di dapur merupakan pasangan paling efisien dengan biaya per 100 gram yang sangat hemat.</p>

<h3>2. Jika menu andalan warung saya adalah lele bakar dan ayam bakar, kecap mana yang disarankan?</h3>
<p><a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> atau <a href="/products/16">Kecap Manis Wowin Jirigen 6,2 Kg</a> sangat direkomendasikan karena ekstraksi kedelai hitam dan gula merah kelapanya menghasilkan kilap karamel cokelat pekat yang wangi di atas bara arang.</p>

<h3>3. Apakah seluruh kecap kemasan jerigen dan botol 500 ml sudah berizin BPOM dan Halal?</h3>
<p>Benar. Seluruh lini merek resmi PT Wowin Purnomo Putera (Wowin, Rajaku, dan Jangkar) telah mengantongi izin edar resmi BPOM RI MD dan sertifikasi Halal BPJPH yang tercetak jelas pada label kemasan.</p>

<h3>4. Bagaimana cara menyimpan jerigen kecap 6,2 kg di warung tenda agar tetap higienis?</h3>
<p>Letakkan jerigen di atas alas rak bersih jauh dari percikan api kompor penggorengan, selalu kencangkan kembali tutup ulir putih rapat-rapat setelah menuang ke botol saji, dan lap mulut jerigen memakai kain bersih agar tidak lengket.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Keberhasilan menjaga loyalitas pelanggan warung pecel lele terletak pada keseimbangan antara sambal nikmat, lauk goreng atau bakar yang gurih, dan kecap manis kental yang tidak menggerus keuntungan. Memilih rekomendasi kecap pecel lele terbaik 2026 yang hemat HPP dari pabrik resmi PT Wowin Purnomo Putera melalui lini Jangkar, Rajaku, dan Wowin memberi usaha Anda kepastian rasa konsisten, legalitas BPOM RI serta Halal, dan margin laba harian yang lebih sehat.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Tekan HPP Warung Pecel Lele Anda dengan Kecap Harga Pabrik?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan paket kombinasi botol meja 500ml/380g dan jerigen 6,2 kg atau 26 kg bersama tim grosir resmi PT Wowin Purnomo Putera sekarang juga.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20pemilik%20warung%20pecel%20lele%20ingin%20tanya%20harga%20grosir%20kecap%20Jangkar%2C%20Rajaku%2C%20dan%20Wowin." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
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
