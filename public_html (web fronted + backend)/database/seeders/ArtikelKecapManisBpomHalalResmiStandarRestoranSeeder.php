<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelKecapManisBpomHalalResmiStandarRestoranSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Kecap Manis BPOM dan Halal Resmi untuk Standar Restoran';
        $slug = 'kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran';

        $coverPath = 'foto_artikel/cover-kecap-manis-bpom-halal-resmi-standar-restoran-v2.jpg';
        $bodyImage1 = 'foto_artikel/varian-kecap-manis-bpom-halal-standar-restoran-wowin.jpg';
        $bodyImage2 = 'foto_artikel/aplikasi-menu-standar-restoran-kecap-manis-wowin-v2.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Penggunaan kecap manis BPOM dan Halal resmi untuk standar restoran merupakan fondasi utama dalam menjaga konsistensi cita rasa, keamanan pangan, serta reputasi bisnis kuliner profesional di Indonesia. Baik pengelola jaringan rumah makan keluarga, kafe kontemporer, dapur hotel berbintang, maupun penyedia jasa boga korporasi wajib memastikan setiap bahan baku bumbu telah terverifikasi secara hukum guna menjamin kualitas sajian sekaligus melancarkan proses audit sertifikasi menu secara menyeluruh. Memilih bumbu curah tanpa identitas manufaktur yang jelas bukan hanya membahayakan standar resep dapur, melainkan juga dapat menghambat proses pengurusan Sistem Jaminan Produk Halal (SJPH) pada unit usaha Anda.</p>

<p>Sebagai perusahaan manufaktur pangan nasional yang telah berdiri sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) berkomitmen penuh menghadirkan rangkaian produk penyedap masakan yang diproduksi sesuai Cara Produksi Pangan Olahan yang Baik (CPPOB). Melalui perpaduan ekstraksi kedelai hitam pilihan, gula merah kelapa asli, serta inovasi Garam Himalaya kaya mineral, para <em>executive chef</em> dan manajer pengadaan kini memperoleh solusi pasokan tangan pertama yang memenuhi kriteria kuliner profesional di seluruh Indonesia.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Mutu Tata Boga Profesional:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#pentingnya-legalitas-audit-dapur" style="color: #b45309; text-decoration: none;">Mengapa Legalitas Pangan Menjadi Syarat Mutlak Operasional Boga?</a></li>
        <li><a href="#enam-keunggulan-manufaktur-wowin" style="color: #b45309; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera sebagai Mitra Produsen</a></li>
        <li><a href="#rekomendasi-lini-produk-horeca" style="color: #b45309; text-decoration: none;">Rekomendasi Lini Produk Kondimen &amp; Bumbu Dapur HoReCa</a></li>
        <li><a href="#tabel-spesifikasi-varian-horeca" style="color: #b45309; text-decoration: none;">Tabel Spesifikasi Varian &amp; Aplikasi Dapur Komersial</a></li>
        <li><a href="#simulasi-efisiensi-hpp-horeca" style="color: #b45309; text-decoration: none;">Simulasi Efisiensi Gramasi Bumbu &amp; Penghematan HPP Dapur</a></li>
        <li><a href="#prosedur-kontrak-suplai-b2b" style="color: #b45309; text-decoration: none;">Langkah Menyusun Kontrak Suplai Langsung Pabrik</a></li>
        <li><a href="#faq-audit-pangan-horeca" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Kepatuhan Pangan &amp; Suplai HoReCa</a></li>
    </ul>
</div>

<h2 id="pentingnya-legalitas-audit-dapur">Mengapa Legalitas Pangan Menjadi Syarat Mutlak Operasional Boga?</h2>

<p>Transformasi regulasi pangan di Indonesia mewajibkan setiap pelaku usaha makanan dan minuman memastikan seluruh rantai bahan baku pendukungnya tercatat dalam matriks bahan yang terverifikasi. Saat auditor memeriksa gudang penyimpanan kering (<em>dry store</em>), setiap botol maupun jerigen bumbu wajib mencantumkan nomor izin edar MD yang aktif, logo kehalalan yang sah, kode <em>batch</em> produksi, serta batas waktu kedaluwarsa yang jelas.</p>

<p>Menggunakan kecap manis BPOM dan Halal resmi untuk standar restoran dari PT Wowin Purnomo Putera memberikan ketenangan penuh bagi manajemen operasional. Selain aspek kepatuhan hukum, proses pemasakan dan penyaringan tertutup di pabrik modern menghasilkan viskositas karamel yang konsisten sepanjang tahun, sehingga juru masak di seluruh cabang dapat menyajikan profil rasa manis-gurih serta kilau hidangan (<em>food glaze</em>) yang seragam pada setiap piring pelanggan.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="enam-keunggulan-manufaktur-wowin">6 Keunggulan PT Wowin Purnomo Putera sebagai Mitra Produsen</h2>

<p>Memilih pemasok utama bagi dapur komersial membutuhkan penilaian ketat terhadap rekam jejak pabrik, stabilitas karakteristik fisik produk saat dipanaskan, hingga ketepatan distribusi. Berikut adalah enam keunggulan utama yang ditawarkan oleh PT Wowin Purnomo Putera:</p>

<ol>
    <li><strong>Pengalaman Manufaktur Sejak Tahun 1997:</strong> Lebih dari dua setengah dekade beroperasi di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera memiliki infrastruktur pabrik modern berkapasitas besar yang telah teruji melayani sektor HoReCa (Hotel, Rumah Makan, Katering) berskala nasional.</li>
    <li><strong>Inovasi Pelopor Garam Himalaya Kaya Mineral:</strong> Lini unggulan Wowin memadukan kristal garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) yang mengandung mineral alami, menghasilkan cita rasa gurih lembut tanpa rasa getir meskipun dimasak pada suhu wajan tinggi (<em>high-heat wok cooking</em>).</li>
    <li><strong>Ekstrak Kedelai Hitam Pilihan &amp; Gula Merah Kelapa Murni:</strong> Proses karamelisasi alami dari kedelai hitam berkualitas dan gula kelapa asli menciptakan daya rekat bumbu yang kuat pada serat daging sapi, unggas, maupun hidangan laut bakar.</li>
    <li><strong>Pengolahan Higienis Berbasis CPPOB Modern:</strong> Seluruh tahapan mulai dari fermentasi, pemasakan, penyaringan berlapis, hingga pengisian kemasan dijalankan pada jalur pipa <em>stainless steel food-grade</em> tertutup yang menjamin kebersihan produk.</li>
    <li><strong>Struktur Harga Tangan Pertama &amp; Program Mitra VIP:</strong> Pengadaan skala karton maupun jerigen komersial langsung melalui jalur distribusi pabrik memangkas biaya perantara, sekaligus memberikan akumulasi poin <em>reward</em> di portal Mitra VIP.</li>
    <li><strong>Dokumen Izin Edar Terverifikasi:</strong> Seluruh lini produk telah terdaftar di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta mengantongi sertifikasi dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>, memudahkan kelengkapan dokumen matriks bahan dapur Anda.</li>
</ol>

<h2 id="rekomendasi-lini-produk-horeca">Pilihan Kecap Manis BPOM dan Halal Resmi untuk Standar Restoran</h2>

<p>Setiap konsep kuliner memiliki kebutuhan karakter bumbu dan format penyajian yang berbeda—mulai dari pemakaian curah di stasiun kuali utama hingga botol kaca elegan sebagai kondimen di meja tamu (<em>tabletop condiment</em>). PT Wowin Purnomo Putera menghadirkan rangkaian produk terpadu berikut:</p>

<h3>1. Lini Wowin Garam Himalaya (Segmen Fine-Casual &amp; Hidangan Utama)</h3>
<p>Dirancang bagi dapur profesional yang mengutamakan kemurnian rasa karamel gula kelapa dan sentuhan gurih lembut Garam Himalaya. Untuk penataan meja makan tamu yang eksklusif, tersedia <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a> dan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>. Sementara untuk operasional stasiun masak, tersedia <a href="/products/23">Kecap Manis Wowin Pouch 600g</a>, <a href="/products/11">Botol Plastik 625ml</a>, <a href="/products/26">Jerigen 6,2 Kg</a>, hingga ukuran jumbo <a href="/products/24">Jerigen 26 Kg</a>.</p>

<h3>2. Lini Rajaku (22% Sari Ekstrak Kedelai Hitam Ekstra Gurih)</h3>
<p>Mengandung 22% sari ekstrak kedelai hitam yang menghadirkan profil rasa <em>umami</em> mendalam serta aroma panggangan yang sangat harum ketika terkena bara api atau wajan panas. Sangat direkomendasikan untuk menu iga bakar, sate, nasi goreng spesial, dan aneka tumisan melalui kemasan <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> serta <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a>.</p>

<h3>3. Lini Jangkar (Karamelisasi Pekat Volume Tinggi)</h3>
<p>Memberikan warna cokelat kehitaman yang berkilau dan tingkat kemanisan legit yang pas dengan efisiensi biaya terbaik bagi dapur katering korporasi, prasmanan hotel, maupun rumah makan berkapasitas ratusan porsi harian. Tersedia dalam varian <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a>.</p>

<h3>4. Lini Pendamping Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Satu pintu pemesanan untuk melengkapi kebutuhan kondimen dapur Anda dengan <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a>, <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a>, serta <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a> yang menjaga kesegaran acar dan marinasi bahan segar.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-spesifikasi-varian-horeca">Tabel Spesifikasi Varian &amp; Aplikasi Dapur Komersial</h2>

<p>Tabel berikut membantu kepala juru masak (<em>head chef</em>) dan tim <em>purchasing</em> memetakan varian produk PT Wowin Purnomo Putera berdasarkan fungsi aplikasinya di dapur:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Lini Produk</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Meja Saji &amp; Prep</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Dapur Utama</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Karakteristik Kuliner &amp; Rekomendasi Menu</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Unggulan Wowin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/16">Botol 192g</a>, <a href="/products/17">Botol 380g</a>, <a href="/products/23">Pouch 600g</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26">Jerigen 6,2 Kg</a> &amp; <a href="/products/24">Jerigen 26 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Garam Himalaya &amp; gula kelapa murni; ideal sebagai cocolan meja tamu, gurame bakar, &amp; bistik.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Ekstra Gurih Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/47">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">22% sari ekstrak kedelai hitam; sangat kuat pada menu iga bakar, nasi goreng wajan panas, &amp; mie.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Ekonomis Jangkar</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/46">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Warna pekat berkilau; efisien pada bumbu ungkep, semur daging, &amp; prasmanan berkapasitas besar.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Cabe Tani &amp; Cuka Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/51">Botol 500ml</a> &amp; <a href="/products/42">Cuka 150ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/52">Jerigen 6,2 Kg</a> &amp; Karton Dus</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Saus cocolan kental, bahan saus asam manis, &amp; pengatur keasaman acar segar.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-efisiensi-hpp-horeca">Simulasi Efisiensi Gramasi Bumbu &amp; Penghematan HPP Dapur</h2>

<p>Beralih menggunakan kecap manis BPOM dan Halal resmi dalam kemasan jerigen <em>food service</em> langsung dari PT Wowin Purnomo Putera membantu manajemen mengendalikan <em>food cost</em> bulanan secara signifikan:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Analisis Pengendalian Food Cost Operasional Boga:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Hemat Takaran Gramasi 15%–20%:</strong> Berkat kepekatan sari kedelai hitam serta karamelisasi gula merah murni, takaran 12 gram per porsi sudah menghasilkan warna keemasan serta rasa manis-gurih yang kuat tanpa perlu penuangan berlebih.</li>
        <li><strong>Efisiensi Kemasan Curah Food-Grade:</strong> Pembelian <a href="/products/26">Jerigen 6,2 Kg</a> atau <a href="/products/24">Jerigen 26 Kg</a> memangkas harga per kilogram hingga 25% dibandingkan penggunaan kemasan ritel kecil.</li>
        <li><strong>Kesiapan Dokumen Audit Sepanjang Waktu:</strong> Nomor registrasi produk yang tercetak rapi pada setiap label kemasan mempercepat proses inspeksi berkala oleh tim penjamin mutu internal maupun auditor eksternal.</li>
        <li><strong>Keuntungan Tambahan Poin Mitra VIP:</strong> Setiap faktur belanja rutin bulanan tercatat dalam sistem Mitra VIP yang menghasilkan poin <em>reward</em> bernilai ekonomis bagi perusahaan mitra.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="prosedur-kontrak-suplai-b2b">Langkah Menyusun Kontrak Suplai Langsung Pabrik</h2>

<p>PT Wowin Purnomo Putera mempermudah divisi pengadaan HoReCa dalam membangun jalur distribusi rutin tanpa risiko kekosongan stok di puncak kunjungan akhir pekan. Anda juga dapat membaca ulasan kami mengenai <a href="/artikels/pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik">pabrik produsen kecap kedelai hitam kualitas terbaik</a> serta <a href="/artikels/suplai-bahan-baku-bumbu-untuk-usaha-franchise-kuliner">suplai bahan baku bumbu untuk usaha franchise kuliner</a> sebagai referensi pengelolaan <em>central kitchen</em>.</p>

<ol>
    <li><strong>Konsultasi Kebutuhan Menu &amp; Volume Bulanan:</strong> Hubungi tim B2B PT Wowin Purnomo Putera melalui WhatsApp guna mendiskusikan profil menu andalan serta estimasi kebutuhan jerigen dan botol meja per bulan.</li>
    <li><strong>Uji Aplikasi Resep (Kitchen Test) &amp; Verifikasi Dokumen:</strong> Dapatkan sampel produk untuk diuji langsung oleh tim koki Anda sekaligus lampiran dokumen izin edar guna keperluan registrasi matriks bahan baku.</li>
    <li><strong>Penetapan Harga Kontrak B2B:</strong> Kunci kesepakatan harga pabrik tangan pertama beserta kombinasi pengiriman kemasan jerigen dapur dan botol <em>display</em> meja saji.</li>
    <li><strong>Pengiriman Terjadwal &amp; Aktivasi Mitra VIP:</strong> Pesanan dikirimkan tepat waktu dari pabrik atau depo wilayah terdekat menuju gudang penerima Anda disertai pencatatan poin loyalitas Mitra VIP.</li>
</ol>

<h2 id="faq-audit-pangan-horeca">Pertanyaan Umum (FAQ) Kepatuhan Pangan &amp; Suplai HoReCa</h2>

<h3>1. Apakah nomor izin edar serta sertifikat kehalalan produk PT Wowin Purnomo Putera dapat diverifikasi secara daring?</h3>
<p>Tentu saja. Seluruh produk kami memiliki nomor registrasi MD aktif serta sertifikat kehalalan yang dapat diverifikasi langsung pada portal daring pemerintah, serta kami siap melampirkan salinan dokumen pendukung bagi mitra B2B.</p>

<h3>2. Varian mana yang paling tahan terhadap suhu panggangan arang agar olesan tidak cepat gosong dan pahit?</h3>
<p>Baik <a href="/products/26">Kecap Manis Wowin</a>, <a href="/products/47">Kecap Manis Rajaku</a>, maupun <a href="/products/46">Kecap Manis Jangkar</a> menggunakan gula kelapa asli yang memiliki titik karamelisasi stabil, sehingga menghasilkan kilau cokelat keemasan yang harum dan lezat pada hidangan bakar.</p>

<h3>3. Bisakah kami memesan kombinasi jerigen 6,2 kg bagi dapur belakang sekaligus botol kaca 192g bagi meja makan tamu?</h3>
<p>Sangat bisa. Anda bebas menggabungkan pesanan kemasan curah dapur belakang (6,2 kg / 26 kg) bersama botol kaca meja makan (192g / 380g), saos sambal, hingga cuka makan dalam satu pengiriman terpadu.</p>

<h2>Kesimpulan: Tingkatkan Kredibilitas &amp; Cita Rasa Hidangan Anda Bersama Wowin Food</h2>

<p>Menjaga kepercayaan tamu terhadap kelezatan dan keamanan setiap hidangan berawal dari ketelitian memilih mitra manufaktur bahan baku. Mengandalkan kecap manis BPOM dan Halal resmi untuk standar restoran produksi PT Wowin Purnomo Putera memastikan dapur Anda memperoleh perpaduan sempurna antara kepatuhan regulasi pangan nasional, kemewahan cita rasa kedelai hitam pilihan, serta efisiensi biaya langsung dari pabrik tangan pertama.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Standarkan Bahan Baku Dapur Profesional Anda dengan Harga Pabrik?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim B2B HoReCa PT Wowin Purnomo Putera sekarang guna mendapatkan penawaran harga kontrak jerigen komersial, kelengkapan dokumen audit pangan, serta pendaftaran Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20B2B%20Wowin%20Food%2C%20saya%20ingin%20konsultasi%20pengadaan%20Kecap%20Manis%20BPOM%20dan%20Halal%20Resmi%20untuk%20Standar%20Restoran." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp B2B: 0851-4770-4793</a>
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
