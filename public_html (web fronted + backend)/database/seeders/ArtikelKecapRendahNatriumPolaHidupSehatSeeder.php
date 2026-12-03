<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelKecapRendahNatriumPolaHidupSehatSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Kecap Rendah Natrium untuk Pola Hidup Lebih Sehat';
        $slug = 'kecap-rendah-natrium-untuk-pola-hidup-lebih-sehat';

        $coverPath = 'foto_artikel/cover-kecap-rendah-natrium-untuk-pola-hidup-lebih-sehat.jpg';
        $bodyImage1 = 'foto_artikel/kandungan-garam-himalaya-kecap-rendah-natrium-wowin.jpg';
        $bodyImage2 = 'foto_artikel/menu-masakan-pola-hidup-lebih-sehat-kecap-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Memilih kecap rendah natrium untuk pola hidup lebih sehat merupakan langkah cerdas bagi keluarga modern yang ingin tetap menikmati kelezatan masakan Nusantara sembari menjaga keseimbangan asupan mineral harian. Di tengah meningkatnya kesadaran masyarakat terhadap kebugaran jantung, kestabilan tekanan darah, serta manajemen nutrisi jangka panjang, perhatian terhadap bahan pangan kini merambah hingga ke pemilihan bumbu dapur cair yang digunakan setiap hari.</p>

<p>Sebagaimana diketahui, kecap manis adalah jiwa dari ratusan hidangan rumahan Indonesia—mulai dari tumis sayuran segar, semur daging tanpa lemak, ayam panggang karamel, hingga cocolan tahu dan tempe hangat. Namun, produk kecap dapur konvensional umumnya mengandalkan garam meja rafinasi yang didominasi oleh kristal natrium klorida murni hasil pemrosesan industri, sehingga asupan natrium harian kerap melampaui batas wajar tanpa disadari ketika kita menyantap beberapa menu berbumbu dalam sehari.</p>

<p>Menjawab kebutuhan gizi keluarga cerdas tersebut, PT Wowin Purnomo Putera (Wowin Food) yang telah berpengalaman memproduksi bumbu pangan sejak tahun 1997 di Trenggalek, Jawa Timur, menghadirkan inovasi unggulan Kecap Manis Wowin dengan kandungan Garam Kristal Pink Himalaya, ekstrak kedelai pilihan, serta gula merah kelapa asli. Seluruh proses pengolahannya menerapkan Cara Produksi Pangan Olahan yang Baik (CPPOB) dan telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta mengantongi sertifikasi dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Nutrisi &amp; Kuliner Keluarga:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#pentingnya-kontrol-natrium-harian" style="color: #b45309; text-decoration: none;">Mengapa Pengendalian Asupan Natrium dari Bumbu Dapur Sangat Penting?</a></li>
        <li><a href="#keunggulan-kecap-rendah-natrium-wowin" style="color: #b45309; text-decoration: none;">5 Keunggulan Formulasi Garam Himalaya pada Lini Produk Wowin</a></li>
        <li><a href="#pilihan-kemasan-wowin-keluarga-horeca" style="color: #b45309; text-decoration: none;">Rangkaian Kemasan Kecap Manis Wowin bagi Rumah Tangga &amp; Katering Diet</a></li>
        <li><a href="#tabel-perbandingan-nutrisi-kecap" style="color: #b45309; text-decoration: none;">Tabel Perbandingan Karakteristik Bumbu Garam Himalaya vs Garam Meja Biasa</a></li>
        <li><a href="#inspirasi-resep-sehat-harian" style="color: #b45309; text-decoration: none;">3 Inspirasi Menu Lezat &amp; Bergizi Seimbang di Meja Makan</a></li>
        <li><a href="#tips-takaran-bumbu-seimbang" style="color: #b45309; text-decoration: none;">Tips Mengatur Takaran Bumbu Harian Tanpa Mengurangi Kelezatan Rasa</a></li>
        <li><a href="#faq-kecap-sehat-wowin" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Seputar Bumbu Ramah Kebugaran Keluarga</a></li>
    </ul>
</div>

<h2 id="pentingnya-kontrol-natrium-harian">Mengapa Pengendalian Asupan Natrium dari Bumbu Dapur Sangat Penting?</h2>

<p>Organisasi kesehatan dunia maupun pedoman gizi seimbang Kementerian Kesehatan menganjurkan agar konsumsi natrium orang dewasa dibatasi secara bijak setiap harinya demi menjaga elastisitas pembuluh darah dan meringankan beban kerja ginjal. Tantangan terbesarnya terletak pada sumber natrium tersembunyi (<em>hidden sodium</em>) yang berasal dari saus cocolan, kaldu instan, maupun kecap masak konvensional.</p>

<p>Garam dapur rafinasi biasa memiliki ukuran kristal yang sangat halus dan padat serta hampir seluruhnya terdiri atas senyawa natrium klorida tunggal. Sebaliknya, kristal garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) terbentuk secara alami selama jutaan tahun di pegunungan dan menyimpan sekitar 84 jenis mineral mikro pendamping seperti kalium, magnesium, kalsium, dan zat besi. Struktur kristal mineral alami inilah yang menjadikan penggunaan kecap rendah natrium untuk masakan harian terasa jauh lebih lembut, gurih seimbang, dan tidak meninggalkan sensasi asin tajam di tenggorokan.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-kecap-rendah-natrium-wowin">Keunggulan Kecap Rendah Natrium untuk Pola Hidup Lebih Sehat dari Wowin</h2>

<p>PT Wowin Purnomo Putera merancang Kecap Manis Wowin bukan sekadar sebagai pemanis warna masakan, melainkan sebagai solusi kondimen berkualitas tinggi bagi masyarakat yang menerapkan pola makan bersih (<em>clean eating</em>). Berikut adalah lima keunggulan utamanya:</p>

<ol>
    <li><strong>Kandungan Garam Kristal Pink Himalaya Murni:</strong> Kehadiran mineral alami seperti kalium dan magnesium di dalam garam Himalaya membantu tubuh menjaga keseimbangan elektrolit cairan seluler sekaligus menghasilkan rasa gurih yang bulat (<em>mellow umami</em>) dengan kadar natrium per takaran saji yang lebih bersahabat.</li>
    <li><strong>Gula Merah Kelapa Asli Berkaramel Alami:</strong> Rasa manis legit pada Kecap Manis Wowin berasal dari sadapan nira kelapa murni pilihan yang dimasak perlahan. Gula kelapa dikenal memiliki profil glikemik yang lebih bersahabat dibandingkan gula pasir rafinasi serta kaya akan polifenol alami.</li>
    <li><strong>Ekstrak Fermentasi Kedelai Hitam Pilihan:</strong> Biji kedelai berkualitas difermentasi secara higienis guna menghasilkan asam amino esensial pembentuk cita rasa gurih alami, sehingga juru masak maupun ibu rumah tangga cukup menuangkan sedikit kecap untuk memperoleh kelezatan optimal.</li>
    <li><strong>Standar Produksi Pangan Higienis (CPPOB):</strong> Seluruh tahapan mulai dari ekstraksi sari kedelai, pemasakan tertutup pada jalur pipa <em>stainless steel food-grade</em>, penyaringan berlapis, hingga pengemasan botol dilaksanakan dengan pengawasan mutu laboratorium yang ketat.</li>
    <li><strong>Legalitas Terverifikasi BPOM RI &amp; Halal Resmi:</strong> Nomor izin edar MD serta logo Halal tercetak jelas pada setiap label hijau khas Wowin, memberikan jaminan keamanan pangan bagi anak-anak, orang dewasa, hingga kalangan lansia.</li>
</ol>

<h2 id="pilihan-kemasan-wowin-keluarga-horeca">Rangkaian Kemasan Kecap Manis Wowin bagi Rumah Tangga &amp; Katering Diet</h2>

<p>Agar setiap lapisan masyarakat maupun pelaku usaha kuliner sehat dapat menikmati manfaat kecap rendah natrium untuk keluarga dengan praktis, PT Wowin Purnomo Putera menyediakan pilihan ukuran kemasan yang lengkap dan ergonomis:</p>

<h3>1. Kemasan Botol Kaca Elegan (192g &amp; 380g) untuk Meja Makan</h3>
<p>Material kaca tebal berkualitas tinggi sangat ideal menjaga kemurnian aroma karamel gula kelapa dan kesegaran mineral Garam Himalaya dari paparan suhu ruang. Anda dapat memilih ukuran ringkas <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a> yang praktis dibawa bepergian atau ditata di meja makan minimalis, maupun ukuran keluarga <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a> yang menjadi favorit ibu rumah tangga.</p>

<h3>2. Kemasan Refill Pouch 600g AutoLock &amp; Botol Plastik 625ml</h3>
<p>Bagi dapur aktif yang rutin memasak menu sehat setiap pagi, tersedia kemasan isi ulang <a href="/products/23">Kecap Manis Wowin Pouch 600g</a> berteknologi corong <em>AutoLock</em> anti-tumpah serta <a href="/products/11">Kecap Manis Wowin Botol Plastik 625ml</a> yang ringan dan aman dari risiko pecah.</p>

<h3>3. Kemasan Komersial Jerigen (6,2 Kg &amp; 26 Kg) untuk Katering Sehat &amp; Rumah Sakit</h3>
<p>Khusus bagi penyelenggara katering diet rendah garam, instalasi gizi rumah sakit, asrama pendidikan, maupun restoran keluarga sehat, tersedia pasokan curah higienis <a href="/products/26">Kecap Manis Wowin Jerigen 6,2 Kg</a> serta ukuran industri <a href="/products/24">Kecap Manis Wowin Jerigen 26 Kg</a> dengan harga tangan pertama langsung dari pabrik.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-perbandingan-nutrisi-kecap">Tabel Perbandingan Karakteristik Bumbu Garam Himalaya vs Garam Meja Biasa</h2>

<p>Tabel berikut merangkum perbedaan mendasar antara kecap rendah natrium berbasis Garam Himalaya produksi PT Wowin Purnomo Putera dibandingkan kecap konvensional yang memakai garam rafinasi biasa:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #14532d; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Parameter Kualitas</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kecap Manis Wowin (Garam Himalaya)</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kecap Konvensional (Garam Rafinasi)</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Sumber Mineral Asin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kristal Garam Pink Himalaya alami yang tidak melalui pemutihan kimiawi.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Garam dapur rafinasi hasil kristalisasi industri bersuhu tinggi.</td>
            </tr>
            <tr style="background-color: #f0fdf4;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kandungan Mikronutrien</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Diperkaya 84 mineral mikro alami (kalium, magnesium, kalsium, zat besi).</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Didominasi natrium klorida tunggal dengan minim mineral pendamping.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Sumber Rasa Manis</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Gula merah kelapa murni dengan karamelisasi kental dan aroma wangi.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Campuran gula pasir tebu rafinasi atau pemanis cair komersial.</td>
            </tr>
            <tr style="background-color: #f0fdf4;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Sensasi Rasa di Lidah</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Manis legit berpadu gurih lembut (<em>mellow</em>), bersih di tenggorokan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Cenderung asin menyengat di akhir cecapan apabila tertuang agak banyak.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Efisiensi Takaran Masak</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Sangat pekat; cukup 1 sendok makan untuk mewarnai dan membumbui lauk.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tekstur lebih encer sehingga membutuhkan takaran tuang lebih banyak.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="inspirasi-resep-sehat-harian">3 Inspirasi Menu Lezat &amp; Bergizi Seimbang di Meja Makan</h2>

<p>Menjalani gaya hidup sehat bukan berarti harus menyantap makanan rebus yang tawar. Dengan sentuhan kecap rendah natrium dari lini Wowin Garam Himalaya, Anda dapat menghidangkan menu rumahan sekelas restoran sehat berikut ini:</p>

<h3>1. Dada Ayam Panggang Karamel Pendamping Nasi Merah</h3>
<p>Marinasi 250 gram fillet dada ayam tanpa kulit menggunakan 1,5 sendok makan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>, parutan bawang putih, sedikit jahe segar, dan perasan jeruk nipis selama 20 menit. Panggang di atas teflon anti-lengket dengan sedikit minyak zaitun hingga permukaannya berkilau cokelat keemasan, lalu sajikan bersama nasi merah hangat serta brokoli dan wortel kukus.</p>

<h3>2. Tumis Tahu Organik &amp; Buncis Wortel Renyah</h3>
<p>Potong dadu tahu putih padat lalu panggang sebentar hingga berkulit tipis. Tumis irisan bawang merah dan bawang putih, masukkan potongan buncis muda serta wortel, tambahkan sedikit air matang, lalu bumbui dengan 1 sendok makan Kecap Manis Wowin dan sejumput lada hitam. Sayuran tetap hijau segar dengan balutan saus manis-gurih yang ringan namun kaya umami.</p>

<h3>3. Ikan Kakap Kukus Jahe &amp; Cocolan Sambal Kecap Limau</h3>
<p>Kukus fillet ikan kakap atau gurame segar bersama irisan jahe dan daun bawang untuk memangkas pemakaian minyak goreng secara menyeluruh. Sajikan ikan kukus hangat bersama cocolan segar dari irisan cabai rawit, tomat ceri, kucuran jeruk limau, dan 1 sendok makan <a href="/products/16">Kecap Manis Wowin 192g</a> di piring saji.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="tips-takaran-bumbu-seimbang">Tips Mengatur Takaran Bumbu Harian Tanpa Mengurangi Kelezatan Rasa</h2>

<p>Agar manfaat pola makan rendah garam makin terasa optimal bagi seluruh anggota keluarga, terapkan empat kebiasaan dapur sederhana berikut ini. Anda juga dapat membaca ulasan lengkap kami mengenai <a href="/artikels/kecap-manis-garam-himalaya-solusi-lezat-lebih-sehat">kecap manis Garam Himalaya solusi lezat lebih sehat</a> serta <a href="/artikels/keunggulan-kecap-wowin-dengan-garam-himalaya-alami">keunggulan Kecap Wowin dengan Garam Himalaya alami</a> sebagai panduan nutrisi pelengkap.</p>

<div style="background-color: #f0fdf4; border-left: 5px solid #16a34a; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 10px;">Panduan Praktis Memasak Rendah Natrium di Rumah:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #166534;">
        <li><strong>Maksimalkan Rempah Segar Nusantara:</strong> Perkuat fondasi aroma masakan dengan bawang putih, bawang merah, lengkuas, daun salam, serai, dan ketumbar sangrai sehingga Anda tidak perlu menambahkan garam dapur berlebih.</li>
        <li><strong>Tuangkan Kecap di Tahap Akhir Pemasakan:</strong> Menambahkan Kecap Manis Wowin sesaat sebelum kompor dimatikan membuat karamel gula kelapa melapisi permukaan bahan makanan secara merata, sehingga lidah langsung merasakan kelezatan manis-gurih sejak gigitan pertama hanya dengan takaran hemat.</li>
        <li><strong>Kurangi Garam Tambahan Saat Sudah Memakai Kecap:</strong> Karena Kecap Manis Wowin sudah mengandung kristal Garam Himalaya kaya mineral, kurangi atau tiadakan taburan garam meja tambahan pada tumisan Anda.</li>
        <li><strong>Gunakan Wadah Tuang Terukur:</strong> Manfaatkan tutup botol <a href="/products/16">Wowin 192g</a> atau corong <em>AutoLock</em> pada <a href="/products/23">Wowin Pouch 600g</a> untuk menakar setiap sendok teh bumbu secara presisi dan higienis.</li>
    </ul>
</div>

<h2 id="faq-kecap-sehat-wowin">Pertanyaan Umum (FAQ) Seputar Bumbu Ramah Kebugaran Keluarga</h2>

<h3>1. Mengapa Kecap Manis Wowin cocok dijadikan pilihan utama bagi pegiat pola makan sehat?</h3>
<p>Karena Kecap Manis Wowin memadukan kristal Garam Pink Himalaya yang mengandung 84 mineral mikro alami dengan gula merah kelapa murni dan ekstrak kedelai pilihan. Kombinasi ini menghasilkan cita rasa pekat dan gurih lembut, sehingga takaran sedikit saja sudah cukup melezatkan masakan sekaligus membantu memangkas asupan natrium harian.</p>

<h3>2. Apakah orang tua atau lansia yang sedang membatasi konsumsi garam boleh mengonsumsi kecap ini?</h3>
<p>Boleh dalam takaran saji yang wajar dan terukur. Profil mineral alami dari Garam Himalaya lebih bersahabat dibandingkan garam rafinasi biasa, namun bagi individu dengan kondisi medis khusus seperti hipertensi berat atau gangguan fungsi ginjal, takaran harian tetap dianjurkan mengikuti arahan dokter atau ahli gizi pendamping.</p>

<h3>3. Bagaimana cara memesan produk asli Kecap Manis Wowin untuk kebutuhan rumah tangga maupun katering sehat?</h3>
<p>Anda dapat memesan seluruh varian resmi—mulai dari botol kaca 192g dan 380g, pouch 600g, hingga jerigen 6,2 kg untuk usaha kuliner sehat berstandar <a href="/artikels/kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran">kecap manis BPOM dan Halal resmi untuk standar restoran</a>—langsung melalui katalog website My Wowin maupun layanan WhatsApp resmi PT Wowin Purnomo Putera.</p>

<h2>Kesimpulan: Wujudkan Hidangan Lezat Bernutrisi Seimbang Mulai Hari Ini</h2>

<p>Menjaga kesehatan jantung dan kebugaran tubuh keluarga berawal dari keputusan bijak di ruang dapur setiap hari. Beralih menggunakan kecap rendah natrium untuk pola hidup lebih sehat melalui rangkaian Kecap Manis Wowin Garam Himalaya produksi PT Wowin Purnomo Putera memastikan setiap sajian di meja makan Anda tetap kaya cita rasa autentik Nusantara, terjamin legalitas BPOM serta kehalalannya, dan mendukung investasi kesehatan jangka panjang orang-orang tercinta.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Hadirkan Kebaikan Kecap Manis Wowin Garam Himalaya di Dapur Anda!</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Pesan langsung dari pabrik resmi PT Wowin Purnomo Putera untuk kebutuhan keluarga, agen toko sehat, maupun suplai katering diet dengan jaminan produk segar berizin BPOM &amp; Halal.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Wowin%20Food%2C%20saya%20tertarik%20memesan%20Kecap%20Manis%20Wowin%20Garam%20Himalaya%20untuk%20pola%20hidup%20lebih%20sehat." target="_blank" rel="noopener noreferrer" style="background-color: #eab308; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Pesan via WhatsApp Resmi: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk Wowin</a>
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
