<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelGrosirKecapBotolKaca380gDepotRestoSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Grosir Kecap Botol Kaca 380g Murah untuk Depot & Resto';
        $slug = 'grosir-kecap-botol-kaca-380g-murah-untuk-depot-resto';

        $coverPath = 'foto_artikel/cover-grosir-kecap-botol-kaca-380g-murah-untuk-depot-resto.jpg';
        $bodyImage1 = 'foto_artikel/setup-meja-depot-resto-kecap-botol-kaca-380g-cuka-saos-wowin.jpg';
        $bodyImage2 = 'foto_artikel/stok-grosir-karton-kecap-botol-kaca-380g-wowin-untuk-resto.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Grosir kecap botol kaca 380g murah untuk depot &amp; resto langsung dari pabrik resmi PT Wowin Purnomo Putera membantu pemilik rumah makan menjaga estetika meja makan, higienitas kondimen, sekaligus efisiensi biaya belanja harian. Kemasan kaca beling berdesain kokoh menghadirkan kesan rapi dan profesional di setiap meja tamu.</p>

<p>Bagi pengelola depot soto, warung rawon, kedai bakso, rumah makan sate, hingga restoran keluarga, pilihan wadah bumbu di atas meja turut membentuk persepsi kualitas hidangan di mata pelanggan. Botol kaca berdiri stabil tanpa mudah terguling seperti kemasan plastik tipis, sehingga area makan senantiasa bersih dan nyaman dipandang.</p>

<p>Seluruh produk kecap botol kaca produksi PT Wowin Purnomo Putera asal Trenggalek, Jawa Timur, dirancang khusus memadukan tampilan berkelas dengan daya tahan rasa yang konsisten. Setiap karton terisi 24 botol siap tata sehingga memudahkan manajemen stok baik untuk depot satu cabang maupun jaringan rumah makan modern.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pasokan Kecap Botol Kaca Depot &amp; Resto:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#alasan-botol-kaca-depot-resto" style="color: #15803d; text-decoration: none;">Mengapa Depot &amp; Resto Memilih Kemasan Botol Kaca Berizin BPOM?</a></li>
        <li><a href="#keunggulan-kecap-wowin-380g" style="color: #15803d; text-decoration: none;">6 Keunggulan Paket Karton Botol Kaca 380g Wowin Food</a></li>
        <li><a href="#strategi-refill-dan-kombinasi-produk" style="color: #15803d; text-decoration: none;">Strategi Efisiensi Meja Makan &amp; Kombinasi Refill Dapur Restoran</a></li>
        <li><a href="#tabel-perbandingan-kemasan" style="color: #15803d; text-decoration: none;">Tabel Perbandingan Varian Kemasan Kecap Manis Wowin</a></li>
        <li><a href="#simulasi-kebutuhan-stok" style="color: #15803d; text-decoration: none;">Simulasi Kebutuhan Stok Karton &amp; Jaringan 9 Cabang Resmi</a></li>
        <li><a href="#cara-pesan-karton" style="color: #15803d; text-decoration: none;">Cara Pemesanan Partai Karton &amp; Standar Packing Aman</a></li>
        <li><a href="#faq-botol-kaca-380g" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Kemasan Botol Kaca 380g (FAQ)</a></li>
    </ul>
</div>

<h2 id="alasan-botol-kaca-depot-resto">Mengapa Depot &amp; Resto Memilih Grosir Kecap Botol Kaca Berizin BPOM?</h2>

<p>Dalam operasional rumah makan bertrafik tinggi, ketahanan material wadah bumbu berpengaruh langsung pada mutu cita rasa yang sampai ke lidah pengunjung. Kemasan beling kaca bersifat inert sehingga tidak bereaksi terhadap suhu ruang makan yang hangat, tidak menyerap bau kuah atau asap dapur, serta melindungi aroma karamel kedelai hitam agar tetap utuh hingga tetes terakhir.</p>

<p>Selain faktor keawetan rasa, pelanggan restoran modern semakin teliti memeriksa identitas merek resmi pada botol kondimen yang tersedia di meja. Menyajikan merek kecap yang jelas legalitasnya jauh lebih meyakinkan dibandingkan botol plastik polos tanpa label atau wadah isi ulang curah yang meragukan kebersihannya.</p>

<p>Kemasan resmi <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> telah mengantongi nomor izin edar BPOM RI MD 223771000400832 dan sertifikat Halal Indonesia. Pengusaha kuliner maupun auditor keamanan pangan dapat mengecek keabsahannya kapan saja melalui portal <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta direktori resmi <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-kecap-wowin-380g">6 Keunggulan Wowin sebagai Pusat Grosir Kecap Botol Kaca 380g Murah untuk Depot &amp; Resto</h2>

<p>Diproduksi langsung di fasilitas pangan berstandar Cara Produksi Pangan Olahan yang Baik (CPPOB) milik PT Wowin Purnomo Putera yang telah berdiri sejak tahun 1997, lini botol kaca 380 gram menghadirkan enam keunggulan nyata bagi kelancaran bisnis kuliner Anda:</p>

<ol>
    <li><strong>Ekstraksi Kedelai Hitam Pilihan &amp; Gula Merah Kelapa Asli:</strong> Menghasilkan tekstur kental mengilap dengan warna cokelat pekat alami serta aroma karamel menggugah selera yang menyatu serasi pada soto daging, rawon, bakso, gulai, hingga hidangan sate dan ikan bakar.</li>
    <li><strong>Sentuhan Garam Himalaya untuk Profil Rasa Gurih-Manis Seimbang:</strong> Formulasi khas Wowin memadukan sari kedelai hitam dan gula kelapa murni bersama Garam Himalaya berkualitas, memberikan cita rasa gurih lembut tanpa meninggalkan rasa tajam berlebih di tenggorokan pelanggan.</li>
    <li><strong>Desain Botol Kaca Berlekuk Cincin Ergonomis &amp; Segel Merah Higienis:</strong> Leher botol bermotif lekuk cincin membuat genggaman tangan pramusaji maupun pengunjung tetap mantap dan antiselip meski di dekat meja berminyak, sementara segel shrink-wrap merah bertuliskan WOWIN menjamin keaslian isi sebelum dibuka.</li>
    <li><strong>Kapasitas Ideal 380 Gram Anti-Sering Isi Ulang saat Jam Ramai:</strong> Dibandingkan botol kecil yang cepat kosong ketika rombongan keluarga datang bersamaan, bobot isi 380 gram tahan melayani banyak meja secara berturut-turut sehingga meringankan beban kerja staf pengisian ulang.</li>
    <li><strong>Jaminan Legalitas Lengkap BPOM RI MD 223771000400832 &amp; Halal BPJPH:</strong> Seluruh keterangan kode produksi, komposisi bahan alami, tanggal kedaluwarsa, izin edar BPOM, dan sertifikasi Halal tercetak tajam pada label hijau botol untuk ketenangan pengelola resto.</li>
    <li><strong>Harga Tangan Pertama Paket 1 Karton Isi 24 Botol &amp; Poin Mitra VIP:</strong> Pengambilan dalam satuan karton langsung melalui jaringan pabrik maupun cabang resmi menekan selisih margin per unit dibandingkan beli eceran di pasar sekaligus mengumpulkan poin reward Mitra VIP.</li>
</ol>

<p>Kombinasi estetika meja yang berkelas dan ketahanan stok inilah yang menjadikan grosir kecap botol kaca 380g dari Wowin Food banyak diandalkan pengelola depot dan rumah makan. Simak standar mutu restoran selengkapnya di panduan <a href="/artikels/kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran">kecap manis BPOM dan Halal resmi untuk standar restoran</a> serta profil <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">pabrik resmi PT Wowin Purnomo Putera sejak tahun 1997</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="strategi-refill-dan-kombinasi-produk">Strategi Efisiensi Meja Makan &amp; Kombinasi Refill Dapur Restoran</h2>

<p>Manajer restoran dan pemilik depot berpengalaman menerapkan strategi kombinasi kemasan agar biaya belanja tetap efisien tanpa mengurangi tampilan mewah di ruang makan. Di meja tamu berkapasitas empat hingga delapan orang, letakkan <a href="/products/52">Kecap Manis Wowin 380 Gram</a> (1 karton isi 24 pcs, harga acuan katalog Rp14.999/pcs), sementara untuk meja berdua atau bilik kasir tersedia pilihan lebih mungil <a href="/products/51">Kecap Manis Wowin 192 Gram</a> (1 karton isi 48 pcs, harga acuan Rp8.888/pcs).</p>

<p>Untuk menjaga ketersediaan stok bumbu utama di bagian dapur memasak maupun kebutuhan isi ulang terukur, pengelola resto dapat memadukannya bersama <a href="/products/11">Kecap Manis Wowin Pouch 600 gr</a> (Rp25.500), <a href="/products/12">Wowin Botol Plastik 625 ml</a> (Rp24.999), ataupun kemasan ekonomis dapur besar <a href="/products/16">Kecap Manis Wowin Jirigen 6,2 Kg</a> (Rp198.999) dan <a href="/products/17">Jirigen 26 Kg</a> (Rp470.800). Sementara itu, area panggangan sate atau wajan nasi goreng api tinggi juga dapat dilengkapi lini kuliner khusus seperti <a href="/products/54">Rajaku Hijau 500 ml</a>, <a href="/products/26">Rajaku Premium Gold 500 ml</a>, dan <a href="/products/47">KM Jangkar Merah 500 ml</a>.</p>

<p>Satu meja makan depot yang lengkap tentu membutuhkan pelengkap rasa pedas, asam segar, dan gurih dalam satu kesatuan tampilan yang serasi. Anda cukup menyandingkan botol kaca Wowin 380g bersama <a href="/products/35">Cuka Makan Rajaku 150 ml</a> bertutup lancip anti-tumpah, <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> (atau isi ulang <a href="/products/40">Saos Cabe Tani Ball 600 gr</a>), serta <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> dan <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> dalam satu faktur kulakan.</p>

<h3>Penerapan Kebersihan Meja Tamu dan Tata Letak Kondimen Resto</h3>
<p>Kebiasaan mengelap leher botol kaca serta tutupnya menggunakan kain bersih lembap setiap pergantian tamu menjaga seluruh noda saus atau kecap tidak mengering lengket di permukaan kaca. Dengan label berbahan tahan percikan ringan dan warna hijau cerah yang kontras, meja makan rumah makan Anda senantiasa tampak higienis, terawat, dan siap difoto oleh pelanggan yang berkunjung.</p>

<h3 id="tabel-perbandingan-kemasan">Tabel Perbandingan Varian Kemasan Kecap Manis Wowin untuk Depot &amp; Resto</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Varian Kemasan Wowin</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Isi Partai Karton / Unit</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Harga Acuan Katalog</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Rekomendasi Penggunaan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Botol Kaca 380 Gram</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 24 botol kaca</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp14.999 / botol (promo karton tersedia)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Meja utama depot soto, bakso, rawon, sate, resto keluarga</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Botol Kaca 192 Gram</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 48 botol kaca</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp8.888 / botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Meja kecil berdua, meja tunggu, stok rak minimarket depot</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Pouch 600 gr &amp; Plastik 625 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kemasan isi ulang fleksibel / botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp24.999 – Rp25.500</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Cadangan tuang dapur harian &amp; bumbu tumis koki</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Jirigen 6,2 Kg &amp; 26 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kemasan curah higienis bersegel</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp198.999 (6,2 Kg) / Rp470.800 (26 Kg)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Dapur utama resto sibuk, katering besar, bumbu oles panggangan</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-kebutuhan-stok">Simulasi Kebutuhan Stok Karton &amp; Jaringan 9 Cabang Resmi</h2>

<p>Agar perencanaan belanja bulanan terukur rapi, pemilik depot berkapasitas 15 meja cukup menyiapkan satu karton (24 botol) sebagai stok penataan meja awal—15 botol langsung ditempatkan di masing-masing meja tamu dan 9 botol sisanya disimpan sebagai rotasi cadangan di rak kasir. Sementara itu, restoran berkapasitas 30 hingga 40 meja idealnya mengamankan 2 hingga 3 karton per siklus pengiriman bersamaan dengan jerigen dapur.</p>

<p>Kemudahan mendapatkan grosir kecap botol kaca 380g secara terjadwal juga ditunjang oleh sembilan kantor cabang resmi PT Wowin Purnomo Putera yang tersebar di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang. Pesanan dapat dikelola cepat melalui <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>, sekaligus menggabungkan kebutuhan <a href="/artikels/grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner">grosir cuka makan 150 ml</a>, pasokan <a href="/artikels/supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner">saos bantal 600g untuk kuliner</a>, serta program poin <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako">Mitra VIP My Wowin</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="cara-pesan-karton">Cara Pemesanan Partai Karton &amp; Standar Packing Aman Botol Kaca</h2>

<p>Banyak pemilik restoran luar kota sempat khawatir mengenai keamanan pengiriman wadah beling kaca dalam jumlah banyak. PT Wowin Purnomo Putera menerapkan standar pengemasan karton bergelombang bersekat khusus agar setiap botol tersusun kokoh tanpa saling berbenturan selama perjalanan. Berikut empat langkah mudah memulai pemesanan partai:</p>

<ol>
    <li><strong>Tentukan Cabang &amp; Daftar Akun My Wowin:</strong> Registrasikan akun toko atau restoran Anda melalui situs mywowin.com atau aplikasi Android My Wowin, lalu pilih satu dari sembilan cabang resmi terdekat dengan kota usaha Anda.</li>
    <li><strong>Hitung Jumlah Karton &amp; Pelengkap Meja:</strong> Masukkan jumlah karton botol kaca 380g (isi 24 botol per karton) beserta kebutuhan cuka makan 150 ml, saos cabe, saos tomat, atau kecap jerigen dapur ke daftar rencana belanja.</li>
    <li><strong>Konfirmasi Penawaran Grosir via WhatsApp B2B:</strong> Hubungi admin grosir resmi untuk mendapatkan konfirmasi harga partai terbaru, jadwal pengiriman armada cabang, serta aktivasi poin Mitra VIP.</li>
    <li><strong>Penerimaan Barang dengan Packing Bersekat Rapi:</strong> Tim gudang menyiapkan pengemasan dus bersekat pabrik yang dilengkapi pelabelan penanganan barang pecah belah hingga pesanan tiba aman di gudang restoran Anda.</li>
</ol>

<h2 id="faq-botol-kaca-380g">Pertanyaan Umum Seputar Kemasan Botol Kaca 380g (FAQ)</h2>

<h3>1. Berapa isi botol dalam satu karton kemasan kaca 380 gram?</h3>
<p>Setiap satu karton resmi <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> berisi tepat 24 botol kaca bersegel merah pabrik, sedangkan varian lebih kecil <a href="/products/51">192 Gram</a> berisi 48 botol per karton.</p>

<h3>2. Apakah botol kaca aman dikirim ke luar Trenggalek melalui armada atau ekspedisi?</h3>
<p>Aman. Botol dikemas rapat di dalam dus karton bergelombang bersekat dari pabrik sehingga setiap botol kaca terlindungi dari benturan antarsisi selama distribusi. Selain pengiriman langsung armada cabang resmi di sembilan wilayah operasional, tim gudang juga menyiapkan penataan dus yang rapi untuk kargo ekspedisi antarkota maupun gudang penyimpanan resto.</p>

<h3>3. Apakah kecap botol kaca Wowin memenuhi syarat legalitas audit hotel dan katering?</h3>
<p>Ya, seluruh kemasan botol kaca 380g dan 192g memiliki izin resmi BPOM RI MD 223771000400832 serta sertifikat Halal BPJPH yang datanya tertera jelas di label sehingga siap menunjang kebutuhan verifikasi dapur restoran maupun katering institusi.</p>

<h3>4. Bisakah satu kali pengiriman digabung dengan cuka makan, saos, dan kecap jerigen dapur?</h3>
<p>Sangat bisa. Pemilik depot dan resto bebas mengombinasikan karton botol kaca 380g dengan cuka makan Rajaku 150 ml, saos Cabe Tani atau Raja Tomat, serta kecap jerigen 6,2 kg maupun 26 kg dalam satu pesanan terpadu agar ongkos kirim lebih hemat.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Memilih kemasan kaca resmi di setiap meja makan adalah investasi citra yang meningkatkan kenyamanan tamu tanpa membebani kas operasional. Mengandalkan grosir kecap botol kaca 380g murah untuk depot &amp; resto langsung dari pabrik PT Wowin Purnomo Putera memastikan rumah makan Anda memperoleh stok kecap manis kedelai hitam dan Garam Himalaya yang gurih konsisten, berizin BPOM RI serta Halal resmi, dengan harga kartonan paling bersaing untuk pertumbuhan usaha jangka panjang.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Pesan Kecap Botol Kaca 380g Harga Pabrik untuk Depot &amp; Resto Anda Sekarang!</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan partai karton isi 24 botol, kombinasi cuka &amp; saos meja, hingga kecap jerigen dapur bersama tim grosir resmi PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20minta%20daftar%20harga%20grosir%20karton%20Kecap%20Botol%20Kaca%20380g%20untuk%20depot%20dan%20resto." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products/52" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Produk Wowin 380 Gram</a>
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
