<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPengadaanBumbuDapurSkalaBesarDapurMbgSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Pengadaan Bumbu Dapur Skala Besar untuk Dapur MBG';
        $slug = 'pengadaan-bumbu-dapur-skala-besar-untuk-dapur-mbg';

        $coverPath = 'foto_artikel/cover-pengadaan-bumbu-dapur-skala-besar-dapur-mbg.jpg';
        $bodyImage1 = 'foto_artikel/komponen-bumbu-dapur-mbg-kecap-saos-cuka-wowin.jpg';
        $bodyImage2 = 'foto_artikel/aplikasi-menu-makan-bergizi-dapur-mbg-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Penyelenggaraan layanan penyediaan makanan sehat terpusat yang memproduksi ribuan porsi hidangan setiap hari menuntut tata kelola rantai pasok yang sangat disiplin, higienis, dan terukur. Bagi para pengelola Satuan Pelayanan Pemenuhan Gizi (SPPG), yayasan penyelenggara katering institusional, maupun vendor penyedia logistik pangan, merancang sistem pengadaan bumbu dapur skala besar untuk dapur MBG langsung dari pabrik manufaktur tangan pertama merupakan langkah krusial guna menjamin keamanan pangan, kecukupan nutrisi, serta efisiensi anggaran per porsi. Tanpa kepastian pasokan kondimen yang terstandarisasi BPOM dan Halal, operasional memasak harian berisiko mengalami fluktuasi cita rasa maupun pembengkakan biaya bahan baku.</p>

<p>Sebagai perusahaan manufaktur pangan nasional yang telah beroperasi sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) siap menjadi mitra strategis dalam menyuplai kebutuhan kecap manis kedelai hitam berkualitas, saos sambal higienis, serta cuka makan murni. Dengan dukungan lini produk yang diformulasikan menggunakan Garam Himalaya kaya mineral alami dan gula merah kelapa asli, setiap hidangan protein hewani maupun nabati yang disajikan menjadi lebih lezat, bernutrisi, dan disukai oleh para penerima manfaat.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Suplai Katering Institusional:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#pentingnya-standarisasi-kondimen-gizi" style="color: #b45309; text-decoration: none;">Mengapa Standarisasi Kondimen Sangat Penting pada Layanan Makan Bergizi?</a></li>
        <li><a href="#enam-keunggulan-manufaktur-wowin" style="color: #b45309; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera sebagai Produsen Resmi</a></li>
        <li><a href="#rekomendasi-produk-katering-institusi" style="color: #b45309; text-decoration: none;">Lini Produk dalam Pengadaan Bumbu Dapur Skala Besar untuk Dapur MBG</a></li>
        <li><a href="#tabel-komparasi-kemasan-operasional" style="color: #b45309; text-decoration: none;">Tabel Komparasi Kemasan Food Service &amp; Aplikasi Menu</a></li>
        <li><a href="#simulasi-efisiensi-anggaran-porsi" style="color: #b45309; text-decoration: none;">Simulasi Efisiensi Biaya Takaran per Porsi (3.000 Porsi/Hari)</a></li>
        <li><a href="#prosedur-kontrak-suplai-rutin" style="color: #b45309; text-decoration: none;">Tahapan Kerjasama Distribusi Rutin Bersama PT Wowin Purnomo Putera</a></li>
        <li><a href="#faq-suplai-katering-institusi" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Suplai Katering &amp; Yayasan</a></li>
    </ul>
</div>

<h2 id="pentingnya-standarisasi-kondimen-gizi">Mengapa Standarisasi Kondimen Sangat Penting pada Layanan Makan Bergizi?</h2>

<p>Dalam operasional katering terpusat yang melayani ribuan porsi setiap hari, tantangan terbesar tim juru masak dan ahli gizi adalah mengolah sumber protein seperti ayam, telur, ikan, tahu, dan tempe agar memiliki cita rasa yang menggugah selera tanpa melanggar batas aman konsumsi natrium maupun bahan tambahan pangan. Hidangan yang hambar sering kali menyebabkan tingginya sisa makanan (<em>food waste</em>), sedangkan penggunaan penyedap eceran yang tidak terstandarisasi berisiko menurunkan mutu kesehatan menu.</p>

<p>Melalui perencanaan pengadaan bumbu dapur skala besar untuk dapur MBG yang terintegrasi bersama PT Wowin Purnomo Putera, pengelola satuan pelayanan memperoleh jaminan mutu laboratorium di setiap <em>batch</em> pengiriman. Kekentalan kecap manis dari karamelisasi gula merah asli membuat bumbu meresap sempurna ke dalam serat daging dan tempe dengan takaran gramasi yang jauh lebih hemat, sementara legalitas resmi BPOM RI dan Halal BPJPH memastikan kepatuhan penuh terhadap standar audit keamanan pangan pemerintah.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="enam-keunggulan-manufaktur-wowin">6 Keunggulan PT Wowin Purnomo Putera sebagai Produsen Resmi</h2>

<p>Memilih pabrik pemasok untuk program pemenuhan gizi nasional membutuhkan seleksi ketat terhadap kapasitas produksi, profil nutrisi bahan baku, serta kelengkapan dokumen legalitas. Berikut adalah enam pilar keunggulan PT Wowin Purnomo Putera:</p>

<ol>
    <li><strong>Pengalaman Manufaktur Sejak Tahun 1997:</strong> Beroperasi lebih dari dua setengah dekade di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera memiliki infrastruktur pabrik berkapasitas tinggi yang teruji menyuplai kebutuhan pangan di berbagai provinsi Indonesia.</li>
    <li><strong>Inovasi Pelopor Garam Himalaya yang Lebih Sehat:</strong> Lini unggulan Wowin menggunakan garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) yang mengandung mineral alami serta memberikan rasa gurih lembut, sangat selaras dengan misi penyediaan makanan sehat dan bergizi.</li>
    <li><strong>Ekstrak Kedelai Hitam Pilihan dan Gula Merah Asli:</strong> Perpaduan kedelai hitam berkualitas dan gula kelapa murni menghasilkan warna cokelat kehitaman alami, aroma harum, serta kandungan protein nabati alami dari proses ekstraksi kedelai.</li>
    <li><strong>Proses Pengolahan Higienis Berstandar CPPOB Modern:</strong> Diproduksi melalui sistem penyaringan berlapis dan pasteurisasi tertutup menggunakan mesin <em>food-grade</em> modern yang higienis, sehingga aman dikonsumsi setiap hari oleh anak-anak usia sekolah.</li>
    <li><strong>Harga Pabrik Tangan Pertama Guna Ketepatan Anggaran:</strong> Pembelian langsung melalui skema kontrak B2B dalam kemasan jerigen komersial memangkas biaya perantara, membantu pengelola menjaga struktur biaya per porsi tetap sesuai pagu anggaran.</li>
    <li><strong>Legalitas Resmi BPOM RI dan Sertifikasi Halal:</strong> Seluruh produk telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta bersertifikat Halal dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</li>
</ol>

<h2 id="rekomendasi-produk-katering-institusi">Lini Produk dalam Pengadaan Bumbu Dapur Skala Besar untuk Dapur MBG</h2>

<p>Untuk mendukung variasi siklus menu harian—mulai dari ayam kecap, semur telur, oseng tempe kacang panjang, ikan bakar, hingga hidangan tumis sayuran—PT Wowin Purnomo Putera menyediakan pilihan produk dalam kemasan <em>food service</em> maupun kemasan ritel pendukung:</p>

<h3>1. Lini Kecap Manis Wowin (Garam Himalaya &amp; Gula Merah Asli)</h3>
<p>Merupakan rekomendasi utama bagi satuan pelayanan gizi yang mengutamakan bahan baku berkualitas tinggi dengan kandungan mineral Garam Himalaya dan ekstrak kedelai hitam pilihan. Tersedia dalam kemasan komersial <a href="/products/26">Kecap Manis Wowin Jerigen 6,2 Kg</a> dan <a href="/products/24">Kecap Manis Wowin Jerigen 26 Kg</a> untuk stasiun masak kuali besar, serta kemasan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>, <a href="/products/16">Botol Kaca 192g</a>, <a href="/products/23">Pouch 600g</a>, dan <a href="/products/11">Botol Plastik 625ml</a> untuk kebutuhan takaran meja persiapan.</p>

<h3>2. Lini Kecap Manis Rajaku (22% Sari Ekstrak Kedelai Hitam)</h3>
<p>Memiliki kandungan 22% sari ekstrak kedelai hitam yang menghasilkan cita rasa gurih alami yang mantap dan warna karamel yang mengikat kuat saat dimasak dalam jumlah ribuan porsi. Tersedia dalam kemasan <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a> serta <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a>.</p>

<h3>3. Lini Kecap Manis Jangkar (Efisiensi Anggaran Volume Tinggi)</h3>
<p>Menghadirkan keseimbangan rasa manis legit dan kepekatan warna yang stabil dengan struktur biaya paling ekonomis untuk olahan semur, baceman tahu-tempe, dan bumbu marinasi. Tersedia dalam kemasan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a> dan <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a>.</p>

<h3>4. Lini Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Untuk variasi saus asam manis atau campuran bumbu tumis yang tidak terlalu pedas, tersedia <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a> dan <a href="/products/51">Botol 500ml</a>. Sementara itu, <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a> sangat efektif digunakan pada tahap pencucian dan marinasi ikan atau ayam guna menghilangkan bau amis secara higienis sekaligus membuat tekstur daging lebih empuk.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-kemasan-operasional">Tabel Komparasi Kemasan Food Service &amp; Aplikasi Menu</h2>

<p>Tabel berikut memudahkan tim ahli gizi dan manajer logistik dalam memetakan spesifikasi produk PT Wowin Purnomo Putera sesuai peruntukan menu harian:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Lini Produk Resmi</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Katering Massal</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Pendukung Persiapan</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Keunggulan Nutrisi &amp; Aplikasi Hidangan</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Wowin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26">Jerigen 6,2 Kg</a> &amp; <a href="/products/24">Jerigen 26 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/17">Botol 380g</a>, <a href="/products/23">Pouch 600g</a>, <a href="/products/11">Botol 625ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Garam Himalaya &amp; gula merah asli; ideal untuk ayam kecap, semur daging, dan tumis sayuran bergizi.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/47">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">22% sari ekstrak kedelai hitam; memberikan rasa gurih alami pada olahan telur, tahu, dan tempe.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Jangkar</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/46">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Viskositas kental &amp; ekonomis; sangat efisien untuk marinasi ungkep dan baceman ribuan porsi.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Cabe Tani &amp; Cuka Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/52">Jerigen 6,2 Kg</a> &amp; Karton Dus</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/51">Botol 500ml</a> &amp; <a href="/products/42">Cuka 150ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Saus asam manis ringan, penghilang amis ikan/ayam, serta pembuat acar sayuran segar.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-efisiensi-anggaran-porsi">Simulasi Efisiensi Biaya Takaran per Porsi (3.000 Porsi/Hari)</h2>

<p>Melakukan pengadaan bumbu dapur skala besar untuk dapur MBG secara terpusat langsung dari pabrik memberikan penghematan anggaran yang sangat nyata dibandingkan berbelanja kemasan ritel di pasar terbuka. Berikut adalah simulasi perhitungan teknis untuk unit pelayanan berkapasitas 3.000 porsi per hari:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Perhitungan Teknis Operasional 3.000 Porsi Harian:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Kebutuhan Gramasi Harian:</strong> Dengan standar takaran rata-rata 8–10 gram kecap manis per porsi lauk (seperti ayam kecap, semur telur, atau orek tempe), satu unit pelayanan membutuhkan sekitar 24 hingga 30 kg kecap manis setiap kali jadwal menu kecap berlangsung (setara 1 unit <a href="/products/24">Jerigen 26 Kg</a> atau 4–5 unit <a href="/products/26">Jerigen 6,2 Kg</a>).</li>
        <li><strong>Penghematan Anggaran 25%–32%:</strong> Penggunaan kemasan jerigen 6,2 kg dan 26 kg dengan harga pabrik tangan pertama menekan biaya kondimen per porsi hingga di bawah Rp180–Rp220 per porsi makanan.</li>
        <li><strong>Kemudahan Penanganan &amp; Higienitas:</strong> Kemasan jerigen <em>food-grade</em> bersegel rapat mempercepat proses penuangan di stasiun masak komersial sekaligus mengurangi volume limbah sampah plastik harian.</li>
        <li><strong>Jaminan Kepatuhan Audit Gizi &amp; Halal:</strong> Dokumen spesifikasi produk, nomor izin edar BPOM RI MD, dan sertifikat Halal BPJPH selalu tersedia lengkap untuk mendukung pelaporan administrasi penyelenggara.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="prosedur-kontrak-suplai-rutin">Tahapan Kerjasama Distribusi Rutin Bersama PT Wowin Purnomo Putera</h2>

<p>Kami memahami bahwa ketepatan waktu pengiriman adalah urat nadi operasional katering institusional. Anda juga dapat mempelajari layanan kami di artikel <a href="/artikels/pabrik-kecap-manis-terpercaya-untuk-kebutuhan-industri">pabrik kecap manis terpercaya untuk kebutuhan industri</a> serta <a href="/artikels/pusat-kulakan-sembako-online-murah-langsung-dari-pabrik">pusat kulakan sembako online murah langsung dari pabrik</a> untuk melihat kapabilitas rantai pasok nasional PT Wowin Purnomo Putera.</p>

<ol>
    <li><strong>Konsultasi Kapasitas Porsi &amp; Siklus Menu:</strong> Hubungi tim B2B PT Wowin Purnomo Putera untuk menyampaikan kapasitas porsi harian unit Anda serta estimasi kebutuhan bulanan.</li>
    <li><strong>Pengiriman Sampel &amp; Dokumen Legalitas:</strong> Tim kami siap mengirimkan sampel produk beserta salinan dokumen izin edar BPOM RI dan sertifikat Halal guna keperluan verifikasi ahli gizi dan tim pengadaan Anda.</li>
    <li><strong>Penetapan Kontrak Harga Pabrik &amp; Jadwal Kirim:</strong> Kunci kesepakatan harga grosir B2B serta jadwal pengiriman rutin (mingguan atau bulanan) baik menuju satu titik lokasi maupun jaringan beberapa unit pelayanan sekaligus.</li>
    <li><strong>Distribusi Tepat Waktu &amp; Dukungan Mitra VIP:</strong> Pesanan dikirimkan langsung dari pabrik atau depo distribusi terdekat dengan jaminan stok prioritas serta pencatatan poin <em>reward</em> Mitra VIP.</li>
</ol>

<h2 id="faq-suplai-katering-institusi">Pertanyaan Umum (FAQ) Suplai Katering &amp; Yayasan</h2>

<h3>1. Apakah PT Wowin Purnomo Putera dapat menyuplai beberapa titik lokasi unit pelayanan di kabupaten/kota yang berbeda?</h3>
<p>Tentu saja. Dengan dukungan jaringan distribusi nasional, kami dapat mengatur jadwal pengiriman rutin baik ke gudang logistik yayasan/pusat maupun langsung ke masing-masing titik operasional di berbagai daerah.</p>

<h3>2. Mengapa varian Kecap Manis Wowin sangat direkomendasikan untuk menu anak sekolah?</h3>
<p>Karena <a href="/products/26">Kecap Manis Wowin</a> diformulasikan menggunakan Garam Himalaya yang kaya mineral alami, gula merah kelapa asli, serta ekstrak kedelai hitam berkualitas melalui proses pengolahan higienis berstandar BPOM RI, sehingga menghasilkan cita rasa gurih-manis yang lembut dan bernutrisi.</p>

<h3>3. Apakah tersedia faktur resmi untuk keperluan pelaporan pertanggungjawaban anggaran?</h3>
<p>Ya, setiap transaksi resmi B2B bersama PT Wowin Purnomo Putera dilengkapi dengan dokumen surat jalan, nota/faktur resmi perusahaan, serta kelengkapan administrasi yang transparan dan akuntabel.</p>

<h2>Kesimpulan: Wujudkan Hidangan Bergizi dan Lezat Bersama Produsen Terpercaya</h2>

<p>Keberhasilan penyelenggaraan makanan sehat berskala masif sangat ditentukan oleh kualitas bahan baku yang digunakan setiap hari. Mempercayakan pengadaan bumbu dapur skala besar untuk dapur MBG kepada PT Wowin Purnomo Putera memberikan jaminan cita rasa lezat yang konsisten, kandungan bahan alami yang aman bagi kesehatan, legalitas BPOM dan Halal yang lengkap, serta efisiensi anggaran langsung dari pabrik produsen tangan pertama.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Menyusun Kontrak Suplai Resmi Harga Pabrik?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan rutin Jerigen 6,2 Kg, Jerigen 26 Kg, dan kemasan pendukung untuk operasional katering institusional Anda bersama tim B2B PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20B2B%20Wowin%20Food%2C%20saya%20ingin%20konsultasi%20Pengadaan%20Bumbu%20Dapur%20Skala%20Besar%20untuk%20Dapur%20MBG." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp B2B: 0851-4770-4793</a>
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
