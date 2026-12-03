<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelResepBumbuBaksoBakar2026KecapKentalSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Resep Bumbu Bakso Bakar 2026 Mantap Pakai Kecap Kental';
        $slug = 'resep-bumbu-bakso-bakar-2026-mantap-pakai-kecap-kental';

        $coverPath = 'foto_artikel/cover-resep-bumbu-bakso-bakar-2026-mantap-pakai-kecap-kental.jpg';
        $bodyImage1 = 'foto_artikel/proses-bakar-oles-bakso-bakar-jerigen-rajaku-jangkar-wowin.jpg';
        $bodyImage2 = 'foto_artikel/sajian-bakso-bakar-pedas-manis-kecap-kental-saos-cabe-tani.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Resep bumbu bakso bakar 2026 mantap pakai kecap kental menjadi kunci utama bagi ibu rumah tangga maupun pedagang jajanan panggangan untuk menghasilkan tusukan bakso berkilau cokelat karamel yang meresap hingga ke dalam daging. Penggunaan kecap manis kental berkualitas dari ekstraksi kedelai hitam dan gula merah kelapa membuat olesan tidak mudah menetes jatuh ke bara arang.</p>

<p>Bakso bakar khas Malang dan aneka kedai angkringan modern selalu menjadi camilan favorit lintas usia karena perpaduan aroma asap bakaran, gurihnya daging sapi atau ayam, serta balutan bumbu manis-pedas yang lengket menggoda. Namun, banyak pemula mengeluhkan hasil panggangan yang tampak pucat kering atau justru cepat menghitam pahit sebelum bumbunya sempat meresap.</p>

<p>Rahasia gerobak bakso bakar laris sebenarnya bukan pada bahan mahal yang rumit, melainkan pada komposisi kecap manis kental, saus cabai gurih, margarin, dan teknik pengolesan bertahap. Seluruh lini kecap manis dan saus resmi PT Wowin Purnomo Putera (Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat) diformulasikan dengan kekentalan stabil berstandar CPPOB sejak 1997 sehingga hasil bakaran selalu konsisten.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Racikan &amp; Usaha Bakso Bakar 2026:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#rahasia-karamel-anti-gosong" style="color: #15803d; text-decoration: none;">Rahasia Tekstur Karamel pada Olesan Bakso Bakar agar Tidak Gosong Pahit</a></li>
        <li><a href="#tiga-varian-resep-bakso-bakar" style="color: #15803d; text-decoration: none;">3 Varian Racikan Bumbu Bakso Bakar Terlaris (Manis Gurih, Pedas Gila, &amp; Madu Limau)</a></li>
        <li><a href="#teknik-pembakaran-bertahap" style="color: #15803d; text-decoration: none;">Teknik Pengolesan Bertahap dan Pemilihan Kecap Kental Hemat HPP</a></li>
        <li><a href="#tabel-komparasi-bumbu-bakso-bakar" style="color: #15803d; text-decoration: none;">Tabel Rekomendasi Produk PT Wowin &amp; Estimasi Modal per 100 Tusuk</a></li>
        <li><a href="#pasokan-grosir-9-cabang" style="color: #15803d; text-decoration: none;">Pasokan Langsung Pabrik via 9 Cabang Resmi &amp; Aplikasi My Wowin</a></li>
        <li><a href="#tips-jualan-bakso-bakar" style="color: #15803d; text-decoration: none;">Langkah Memulai Stok Bumbu Usaha Bakso Bakar &amp; Mitra VIP</a></li>
        <li><a href="#faq-bumbu-bakso-bakar" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Racikan &amp; Ketahanan Bumbu Bakso Bakar (FAQ)</a></li>
    </ul>
</div>

<h2 id="rahasia-karamel-anti-gosong">Rahasia Tekstur Karamel pada Resep Bumbu Bakso Bakar agar Tidak Gosong Pahit</h2>

<p>Kesalahan paling umum saat memanggang bakso adalah memakai kecap encer berkadar air tinggi yang langsung meluncur turun dari permukaan bakso begitu terkena panas bara. Akibatnya, olesan harus diulang berkali-kali hingga boros bahan, sementara lapisan luar cepat terbakar pahit tanpa meninggalkan kilap karamel yang cantik.</p>

<p>Kecap manis kental hasil ekstraksi kedelai hitam pilihan dan gula merah kelapa asli melekat erat pada guratan permukaan bakso yang telah dikerat tipis, lalu berubah menjadi lapisan glasir wangi saat bertemu margarin cair. Keamanan seluruh bahan bumbu produksi PT Wowin Purnomo Putera pun terjamin karena telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta bersertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="tiga-varian-resep-bakso-bakar">3 Varian Resep Bumbu Bakso Bakar 2026 Mantap Pakai Kecap Kental</h2>

<p>Untuk memudahkan Anda mempraktikkan di dapur rumah maupun langsung menerapkannya sebagai menu andalan gerobak jualan, berikut tiga varian takaran favorit yang dirancang khusus untuk 50 butir bakso (sekitar 12 hingga 15 tusuk) menggunakan rangkaian kecap kental dan saus resmi Wowin Food:</p>

<h3>1. Varian Manis Gurih Klasik (Favorit Anak &amp; Keluarga)</h3>
<p>Haluskan 4 siung bawang putih, 5 butir bawang merah, 1/2 sendok teh ketumbar sangrai, dan 1/2 sendok teh merica butiran, lalu tumis sebentar bersama 2 sendok makan margarin hingga harum. Matikan api dan aduk rata dengan 6 sendok makan <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> (Rp14.999, mengandung Garam Himalaya) serta 2 sendok makan <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> (Rp6.999) hingga membentuk glasir mengilap.</p>

<h3>2. Varian Pedas Manis Nendang (Juara Gerobak &amp; Angkringan)</h3>
<p>Tumis bumbu halus terdiri dari 5 siung bawang putih, 6 butir bawang merah, dan 10 buah cabai rawit merah dengan 2 sendok makan margarin sampai matang tidak langu. Campurkan 5 sendok makan <a href="/products/54">Kecap Manis Rajaku Hijau 500 ml</a> (Rp14.300) atau <a href="/products/26">Rajaku Premium Gold 500 ml</a> (Rp9.100) bersama 4 sendok makan <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> (Rp6.999) yang kaya aroma bawang putih pedas gurih.</p>

<h3>3. Varian Barbeque Pedas Limau (Kekinian untuk Stan Jajanan)</h3>
<p>Padukan 4 sendok makan <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (Rp9.999), 3 sendok makan <a href="/products/42">Saos Cabe Tani 500 ml</a>, 2 sendok makan <a href="/products/37">Saos Raja Tomat 500 ml</a>, 1 sendok makan margarin leleh, 1/2 sendok teh lada hitam tumbuk kasar, dan perasan 1 buah jeruk limau segar. Aroma segar jeruk limau berpadu kilap kecap kental menjadikan varian ini sangat diminati pelanggan muda.</p>

<p>Ketiga formulasi resep bumbu bakso bakar 2026 di atas sangat fleksibel dikalikan sepuluh kali lipat untuk persiapan stok olesan harian usaha kuliner Anda. Anda juga dapat membandingkan teknik olesan karamelisasi serupa pada panduan <a href="/artikels/rekomendasi-kecap-ikan-bakar-terbaik-2026-yang-hemat-hpp">rekomendasi kecap ikan bakar hemat HPP</a> dan <a href="/artikels/rekomendasi-kecap-pecel-lele-terbaik-2026-yang-hemat-hpp">rekomendasi kecap pecel lele 2026</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="teknik-pembakaran-bertahap">Teknik Pengolesan Bertahap dan Pemilihan Kecap Kental Hemat HPP</h2>

<p>Selain komposisi bumbu, teknik memanggang sangat menentukan apakah bakso bakar terasa kenyal berair di dalam atau keras kering di luar. Sebelum ditusuk menggunakan tusuk sate yang telah direndam air agar tidak terbakar, rebus atau kukus bakso sebentar selama tiga menit lalu kerat tipis menyilang di kedua sisinya supaya bumbu kecap kental cepat meresap ke pori-pori daging.</p>

<p>Gunakan api bara arang sedang atau pemanggang gas tanpa asap, lalu lakukan pengolesan dalam dua tahap terpisah. Olesan pertama dilakukan tipis merata di awal pembakaran saat bakso mulai hangat, sedangkan olesan kedua yang lebih tebal diberikan menjelang matang sambil dibolak-balik cepat selama 30 hingga 45 detik agar gula merah kelapa membentuk karamel wangi mengilap tanpa gosong.</p>

<h3>Saran Saus Cocolan Pendamping untuk Meningkatkan Nilai Jual</h3>
<p>Selain bumbu oles utama di atas bara, sediakan pilihan saus cocolan segar dari campuran Saos Cabe Tani dan perasan jeruk limau, atau sambal kecap iris cabai rawit bersama potongan bawang merah mentah. Taburan bawang merah goreng renyah di atas bakso bakar yang baru diangkat dari panggangan langsung mengangkat aroma sekaligus membuat porsi jualan terlihat lebih premium di mata pelanggan.</p>

<p>Bagi pedagang bakso bakar yang menjual ratusan tusuk setiap sore dan malam, mengganti kemasan eceran ke ukuran jerigen dapur adalah strategi paling ampuh memangkas HPP. Anda bisa memilih <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> (Rp145.000, BPOM RI MD 257213032284), <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (Rp124.500, BPOM RI MD 257213024284), atau <a href="/products/16">Kecap Manis Wowin Jirigen 6,2 Kg</a> (Rp198.999, BPOM RI MD 257213002284), lalu memadukannya dengan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> (Rp5.999) maupun <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a> (Rp30.400) serta <a href="/products/39">Raja Tomat Jirigen 5,2 Kg</a> (Rp22.650).</p>

<h3 id="tabel-komparasi-bumbu-bakso-bakar">Tabel Rekomendasi Produk PT Wowin &amp; Estimasi Modal Bumbu per 100 Tusuk</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Produk Resmi Wowin Food</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Kemasan &amp; Harga Acuan</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Karakter pada Panggangan</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Skala Usaha Ideal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Wowin</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kaca 380g (Rp14.999) / Jirigen 6,2 Kg (Rp198.999)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Paling kental legit, sentuhan Garam Himalaya, kilap karamel mewah</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Keluarga, kafe, kedai bakso bakar premium</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku Premium Gold</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol 500 ml (Rp9.100) / Jirigen 6,2 Kg (Rp145.000)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Ekstra gurih kedelai hitam pekat, seimbang untuk bumbu pedas manis</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Stan bakso bakar ramai, angkringan modern</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar Merah / Jirigen</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol 500 ml (Rp9.999) / Jirigen 6,2 Kg (Rp124.500)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Tahan api panggangan tinggi, super hemat modal per tusuk</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Gerobak bakso bakar keliling &amp; sekolah</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Cabe Tani &amp; Raja Tomat</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol 500 ml (Rp6.999) / Ball 600g (Rp5.999) / 5,2 Kg</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Kental merah cerah, menyatu sempurna saat dicampur kecap oles</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Campuran bumbu bakar pedas &amp; saus cocolan</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="pasokan-grosir-9-cabang">Pasokan Langsung Pabrik via 9 Cabang Resmi &amp; Aplikasi My Wowin</h2>

<p>Menerapkan resep bumbu bakso bakar 2026 secara konsisten untuk usaha jualan harian membutuhkan pemasok kecap dan saus yang selalu siap kirim dengan harga stabil. PT Wowin Purnomo Putera mengoperasikan sembilan kantor cabang resmi di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang sehingga pedagang di berbagai kota mudah mendapatkan stok tangan pertama.</p>

<p>Seluruh pemesanan partai karton botol 500 ml, bantal 600g, hingga jerigen 6,2 kg dapat dilakukan langsung melalui situs web dan aplikasi Android My Wowin. Pelajari juga panduan hemat lainnya pada artikel <a href="/artikels/supplier-saos-pentol-cilok-500ml-murah-untuk-pedagang">pasokan saos pentol cilok 500ml</a>, <a href="/artikels/supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner">pasokan saos bantal 600g untuk kuliner</a>, <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">profil pabrik resmi sejak tahun 1997</a>, dan <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="tips-jualan-bakso-bakar">Langkah Memulai Stok Bumbu Usaha Bakso Bakar &amp; Mitra VIP</h2>

<p>Ingin menjadikan bakso bakar sebagai sumber penghasilan harian atau menambah varian menu di gerobak pentol Anda? Ikuti empat langkah praktis pengadaan stok bumbu langsung dari pabrik PT Wowin Purnomo Putera berikut ini:</p>

<ol>
    <li><strong>Daftar Akun &amp; Pilih Cabang Terdekat:</strong> Registrasikan akun di mywowin.com atau aplikasi My Wowin di Google Play Store, lalu tentukan satu dari sembilan kantor cabang resmi terdekat agar ongkos pengiriman hemat.</li>
    <li><strong>Kombinasikan Kecap Kental &amp; Saos Pendamping:</strong> Pesan paket seimbang berisi kecap jerigen 6,2 kg atau botol 500 ml (Wowin, Rajaku, atau Jangkar) beserta Saos Cabe Tani dan Saos Raja Tomat untuk meracik level pedas sesuai selera pembeli.</li>
    <li><strong>Aktivasi Akun Mitra VIP via WhatsApp Grosir:</strong> Hubungi tim B2B resmi untuk meminta daftar harga karton maupun jerigen terbaru sekaligus mengumpulkan poin hadiah Mitra VIP dari setiap transaksi kulakan rutin.</li>
    <li><strong>Siapkan Batch Bumbu Matang Harian:</strong> Tumis bumbu halus bawang-cabai di pagi hari sebelum dicampur kecap kental dan saus agar aroma bumbu lebih matang, tahan segar sepanjang jam jualan, dan siap pakai ketika antrean pembeli ramai.</li>
</ol>

<h2 id="faq-bumbu-bakso-bakar">Pertanyaan Umum Seputar Racikan &amp; Ketahanan Bumbu Bakso Bakar (FAQ)</h2>

<h3>1. Mengapa bumbu halus bawang dan cabai sebaiknya ditumis dulu sebelum dicampur kecap kental?</h3>
<p>Menumis bumbu halus dengan margarin hingga harum menghilangkan bau langu bawang dan cabai mentah, sekaligus membuat rasa pedas gurih lebih menyatu saat diaduk bersama kecap manis kental sehingga hasil bakaran lebih harum dan sedap.</p>

<h3>2. Berapa lama stok bumbu oles bakso bakar yang sudah diracik dapat disimpan?</h3>
<p>Jika bumbu halus sudah ditumis matang lalu dicampur kecap manis kental dan saus di wadah tertutup bersih, racikan olesan dapat bertahan segar selama 3 hingga 5 hari di dalam lemari pendingin (chiller) sehingga menghemat waktu persiapan pedagang.</p>

<h3>3. Kecap mana yang paling hemat untuk jualan bakso bakar harga Rp2.000 per tusuk?</h3>
<p>Untuk segmen harga ekonomis, <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> atau <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> sangat direkomendasikan karena biaya per 100 gramnya rendah sementara warna karamel bakaran tetap cokelat pekat menggoda.</p>

<h3>4. Apakah seluruh produk kecap dan saus PT Wowin Purnomo Putera sudah berizin BPOM dan Halal?</h3>
<p>Ya, seluruh lima merek resmi perusahaan (Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat) telah mengantongi izin edar resmi BPOM RI MD dan sertifikasi Halal BPJPH yang tercetak jelas di label setiap kemasan.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Kelezatan bakso bakar yang membuat pelanggan ketagihan selalu berawal dari perpaduan bumbu halus matang, teknik pemanggangan bertahap, serta kecap manis yang pekat berkilau. Menerapkan resep bumbu bakso bakar 2026 mantap pakai kecap kental produksi resmi PT Wowin Purnomo Putera—baik melalui lini Wowin, Rajaku, maupun Jangkar bersama Saos Cabe Tani dan Raja Tomat—memberikan cita rasa karamel juara sekaligus menjaga keuntungan usaha kuliner Anda tetap optimal.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Belanja Kecap Kental &amp; Saos Harga Pabrik untuk Usaha Bakso Bakar Anda?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan stok kecap botol 380g/500ml, jerigen 6,2 kg, serta Saos Cabe Tani &amp; Raja Tomat bersama tim grosir resmi PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20tanya%20harga%20grosir%20kecap%20kental%20dan%20saos%20untuk%20usaha%20bakso%20bakar." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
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
