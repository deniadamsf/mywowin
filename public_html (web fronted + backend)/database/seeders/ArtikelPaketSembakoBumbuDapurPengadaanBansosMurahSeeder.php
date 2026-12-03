<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelPaketSembakoBumbuDapurPengadaanBansosMurahSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Paket Sembako Bumbu Dapur untuk Pengadaan Bansos Murah';
        $slug = 'paket-sembako-bumbu-dapur-untuk-pengadaan-bansos-murah';

        $coverPath = 'foto_artikel/cover-paket-sembako-bumbu-dapur-pengadaan-bansos-murah.jpg';
        $bodyImage1 = 'foto_artikel/komposisi-paket-sembako-bumbu-dapur-bansos-wowin.jpg';
        $bodyImage2 = 'foto_artikel/distribusi-pengadaan-bansos-bumbu-dapur-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Penyelenggaraan program bantuan sosial pemerintah daerah, kegiatan <em>Corporate Social Responsibility</em> (CSR) perusahaan, santunan yayasan filantropi, hingga bazar tebus hemat menjelang hari raya menuntut perencanaan logistik yang cermat agar kuota bantuan dapat menjangkau lebih banyak keluarga penerima manfaat. Selain beras, minyak goreng, dan gula pasir, menyertakan paket sembako bumbu dapur untuk pengadaan bansos murah langsung dari pabrik produsen resmi terbukti meningkatkan nilai guna bingkisan secara signifikan karena kecap manis, saos sambal, dan cuka makan merupakan kebutuhan memasak harian di setiap rumah tangga Indonesia.</p>

<p>Sebagai perusahaan manufaktur pangan nasional yang telah beroperasi sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) melayani penyediaan komoditas penyedap masakan dalam skala ratusan hingga puluhan ribu unit bingkisan. Dengan struktur harga pabrik tangan pertama, variasi ukuran kemasan yang fleksibel menyesuaikan pagu anggaran per kantong, serta kelengkapan dokumen legalitas BPOM RI dan Halal BPJPH, panitia penyelenggara maupun vendor rekanan dapat merealisasikan program distribusi bantuan secara transparan, tepat waktu, dan berkualitas tinggi.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Logistik Bantuan Sosial &amp; CSR:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#pentingnya-komponen-penyedap-bingkisan" style="color: #b45309; text-decoration: none;">Mengapa Komoditas Penyedap Masakan Penting dalam Bingkisan Pangan?</a></li>
        <li><a href="#enam-keunggulan-manufaktur-wowin" style="color: #b45309; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera sebagai Mitra Suplai Resmi</a></li>
        <li><a href="#rekomendasi-kombinasi-produk-bingkisan" style="color: #b45309; text-decoration: none;">Pilihan Produk dalam Paket Sembako Bumbu Dapur untuk Pengadaan Bansos Murah</a></li>
        <li><a href="#tabel-komparasi-kemasan-sesuai-pagu" style="color: #b45309; text-decoration: none;">Tabel Komparasi Ukuran Kemasan Sesuai Pagu Anggaran Bingkisan</a></li>
        <li><a href="#simulasi-efisiensi-anggaran-ribuan-kantong" style="color: #b45309; text-decoration: none;">Simulasi Penghematan Anggaran (Kuota 1.000 – 10.000 Kantong)</a></li>
        <li><a href="#prosedur-pemesanan-vendor-dan-instansi" style="color: #b45309; text-decoration: none;">Tahapan Pemesanan Partai Besar bagi Instansi, Yayasan, &amp; Vendor</a></li>
        <li><a href="#faq-logistik-bantuan-sosial" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Suplai Bantuan Pangan &amp; CSR</a></li>
    </ul>
</div>

<h2 id="pentingnya-komponen-penyedap-bingkisan">Mengapa Komoditas Penyedap Masakan Penting dalam Bingkisan Pangan?</h2>

<p>Dalam penyusunan komposisi bingkisan bantuan masyarakat maupun paket pasar murah, panitia sering kali menghadapi dilema antara menjaga nilai nominal per kantong agar tetap efisien dan memastikan isi tas bingkisan tampak penuh serta bermanfaat nyata bagi keluarga penerima. Menambahkan produk kecap manis kedelai hitam dan saos sambal kemasan botol maupun <em>pouch</em> merupakan solusi paling efektif untuk melengkapi karbohidrat dan minyak goreng dengan biaya tambahan yang sangat terjangkau.</p>

<p>Mengandalkan paket sembako bumbu dapur untuk pengadaan bansos murah langsung dari jalur distribusi PT Wowin Purnomo Putera menghindarkan penyelenggara dari risiko pembengkakan anggaran akibat berbelanja di tingkat pengecer. Selain itu, karena barang dikirimkan langsung dari fasilitas pabrik, seluruh produk dijamin berasal dari <em>batch</em> produksi terbaru dengan masa simpan (<em>shelf life</em>) yang panjang hingga 12–24 bulan serta kemasan yang tahan banting selama proses pengangkutan menuju titik pembagian di lapangan.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="enam-keunggulan-manufaktur-wowin">6 Keunggulan PT Wowin Purnomo Putera sebagai Mitra Suplai Resmi</h2>

<p>Bagi instansi pemerintah, BUMN, perusahaan swasta penyelenggara CSR, maupun perusahaan vendor pemenang tender logistik, kredibilitas pabrik pemasok adalah jaminan kelancaran proyek. Berikut adalah enam keunggulan utama PT Wowin Purnomo Putera:</p>

<ol>
    <li><strong>Pengalaman Manufaktur Sejak Tahun 1997:</strong> Lebih dari dua setengah dekade beroperasi di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera memiliki kapasitas produksi industri berskala besar yang mampu memenuhi permintaan ribuan karton dalam waktu singkat.</li>
    <li><strong>Inovasi Pelopor Garam Himalaya yang Kaya Mineral:</strong> Lini unggulan Wowin diformulasikan menggunakan garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) yang kaya mineral alami, memberikan nilai prestise tersendiri ketika disertakan dalam bingkisan CSR korporasi maupun parsel hari raya.</li>
    <li><strong>Ekstrak Kedelai Hitam Pilihan dan Gula Merah Asli:</strong> Proses karamelisasi alami dari kedelai hitam berkualitas tinggi dan gula kelapa murni menghasilkan tekstur kecap yang kental, warna hitam pekat berkilau, serta cita rasa manis-gurih yang disukai seluruh lapisan masyarakat.</li>
    <li><strong>Proses Pengolahan Higienis Berstandar CPPOB Modern:</strong> Diproduksi menggunakan rangkaian mesin penyaringan dan pasteurisasi tertutup berstandar <em>food-grade</em> tinggi, menjamin keamanan pangan dan ketahanan produk selama penyimpanan di gudang logistik.</li>
    <li><strong>Harga Pabrik Tangan Pertama &amp; Keuntungan Poin Mitra VIP:</strong> Skema pembelian grosir partai besar memangkas rantai perantara secara signifikan, memberikan efisiensi pagu anggaran terbaik sekaligus perolehan poin <em>reward</em> di ekosistem Mitra VIP bagi vendor rekanan.</li>
    <li><strong>Legalitas Resmi BPOM RI dan Sertifikasi Halal:</strong> Seluruh produk telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta mengantongi sertifikat Halal dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>, memenuhi syarat mutlak administrasi verifikasi pengadaan barang.</li>
</ol>

<h2 id="rekomendasi-kombinasi-produk-bingkisan">Pilihan Produk dalam Paket Sembako Bumbu Dapur untuk Pengadaan Bansos Murah</h2>

<p>Setiap program bantuan sosial memiliki alokasi anggaran per paket yang berbeda—mulai dari paket ekonomis 30 ribuan hingga parsel lengkap 100 ribuan. PT Wowin Purnomo Putera menyediakan beragam varian ukuran yang mudah dikombinasikan ke dalam kantong <em>goodie bag</em> maupun kardus bingkisan:</p>

<h3>1. Lini Kecap Manis Wowin (Garam Himalaya &amp; Gula Merah Asli)</h3>
<p>Sangat ideal untuk bingkisan CSR perusahaan, parsel karyawan, maupun bazar sembako berkualitas. Tersedia dalam ukuran ringkas <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a> dan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a> yang tampak elegan di dalam bingkisan, serta kemasan anti-pecah yang sangat praktis untuk transportasi jarak jauh yaitu <a href="/products/23">Kecap Manis Wowin Pouch 600g</a> dan <a href="/products/11">Kecap Manis Wowin Botol Plastik 625ml</a>. Untuk kebutuhan dapur umum bencana atau panti sosial, tersedia pula <a href="/products/26">Kecap Manis Wowin Jerigen 6,2 Kg</a> dan <a href="/products/24">Jerigen 26 Kg</a>.</p>

<h3>2. Lini Kecap Manis Rajaku (22% Sari Ekstrak Kedelai Hitam)</h3>
<p>Menghadirkan cita rasa ekstra gurih berkat kandungan 22% sari ekstrak kedelai hitam dalam kemasan botol plastik PET yang kokoh dan aman ditumpuk di dalam tas bingkisan. Produk <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> merupakan pilihan favorit panitia karena ukurannya yang besar (setengah liter) dengan harga pabrik yang sangat efisien, didukung pula varian <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a> untuk suplai dapur komunal.</p>

<h3>3. Lini Kecap Manis Jangkar (Solusi Paling Ekonomis Kuota Besar)</h3>
<p>Dirancang khusus untuk memaksimalkan jumlah kantong bingkisan pada anggaran yang ketat tanpa mengorbankan kualitas rasa manis legit dan kepekatan warna. Varian <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a> sangat diandalkan oleh vendor rekanan untuk program pembagian ribuan paket di berbagai daerah.</p>

<h3>4. Lini Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Agar isi bingkisan makin lengkap dan disukai keluarga penerima, padukan kecap manis dengan <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a> (tersedia juga ukuran <a href="/products/52">Jerigen 6,2 Kg</a> untuk dapur umum) serta <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a>. Kombinasi tiga produk (kecap manis, saos sambal, dan cuka makan) dalam satu tas bingkisan memberikan kesan paket bantuan yang komplit dan bernilai tinggi.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-kemasan-sesuai-pagu">Tabel Komparasi Ukuran Kemasan Sesuai Pagu Anggaran Bingkisan</h2>

<p>Gunakan tabel referensi di bawah ini untuk memilih kombinasi produk PT Wowin Purnomo Putera yang paling selaras dengan spesifikasi teknis dan pagu anggaran program Anda:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kategori Program</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Rekomendasi Kombinasi Produk</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Keunggulan Fisik Kemasan</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Peruntukan Distribusi Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Bingkisan Ekonomis Massal</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Jangkar Botol 500ml</a> + <a href="/products/51">Cabe Tani 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol plastik PET anti-pecah, ringan, &amp; volume besar 500ml.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Bantuan pangan desa, pasar tebus hemat, &amp; santunan masyarakat.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Bingkisan Reguler Keluarga</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48">Rajaku Botol 500ml</a> + <a href="/products/51">Cabe Tani 500ml</a> + <a href="/products/42">Cuka 150ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tiga item lengkap dalam kemasan plastik kokoh bersegel rapat.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Program CSR perusahaan, koperasi karyawan, &amp; yayasan sosial.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Bingkisan Eksklusif / Hari Raya</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/17">Wowin Botol 380g</a> / <a href="/products/23">Pouch 600g</a> + <a href="/products/51">Cabe Tani 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Garam Himalaya kaya mineral, tampilan botol kaca/pouch elegan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Parsel Lebaran/Natal, bingkisan mitra binaan, &amp; instansi.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Suplai Posko &amp; Panti Sosial</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26">Wowin Jerigen 6,2 Kg</a> / <a href="/products/47">Rajaku 6,2 Kg</a> + <a href="/products/52">Cabe Tani 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Jerigen HDPE tebal dengan pegangan kokoh kapasitas komersial.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Penanganan tanggap darurat, pesantren, &amp; panti asuhan.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-efisiensi-anggaran-ribuan-kantong">Simulasi Penghematan Anggaran (Kuota 1.000 – 10.000 Kantong)</h2>

<p>Menyusun paket sembako bumbu dapur untuk pengadaan bansos murah melalui kontrak langsung dengan pabrik PT Wowin Purnomo Putera memberikan penghematan anggaran yang signifikan sehingga kuota penerima manfaat dapat ditingkatkan:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Keuntungan Logistik &amp; Anggaran Pemesanan Langsung Pabrik:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Efisiensi Pagu Anggaran 18%–28%:</strong> Harga tebus karton langsung dari pabrik memangkas biaya distribusi berlapis, memungkinkan panitia menghemat puluhan juta rupiah pada pengadaan skala 5.000 hingga 10.000 bingkisan.</li>
        <li><strong>Kemasan Aman Distribusi Lapangan:</strong> Pilihan botol plastik 500ml (<a href="/products/48">Rajaku</a>, <a href="/products/45">Jangkar</a>, <a href="/products/51">Cabe Tani</a>) dan <a href="/products/23">Wowin Pouch 600g</a> sangat tahan terhadap guncangan kendaraan logistik dan tidak mudah bocor saat ditumpuk bersama beras dan minyak goreng.</li>
        <li><strong>Ketersediaan Stok Seragam Satu Merek:</strong> Seluruh kantong bingkisan berisi produk dengan merek, ukuran, dan tanggal kedaluwarsa yang 100% seragam, menghindari kecemburuan antar warga penerima manfaat.</li>
        <li><strong>Kelengkapan Dokumen Administrasi:</strong> Dilengkapi faktur resmi perusahaan, surat jalan, serta salinan izin edar BPOM RI dan sertifikat Halal BPJPH guna mendukung kelancaran laporan pertanggungjawaban (LPJ) panitia.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="prosedur-pemesanan-vendor-dan-instansi">Tahapan Pemesanan Partai Besar bagi Instansi, Yayasan, &amp; Vendor</h2>

<p>PT Wowin Purnomo Putera siap mendampingi kelancaran proyek distribusi pangan Anda mulai dari tahap perencanaan hingga pengiriman ke titik lokasi. Anda juga dapat meninjau panduan kami mengenai <a href="/artikels/pengadaan-bumbu-dapur-skala-besar-untuk-dapur-mbg">pengadaan bumbu dapur skala besar untuk dapur MBG</a> serta layanan <a href="/artikels/pusat-kulakan-sembako-online-murah-langsung-dari-pabrik">pusat kulakan sembako online murah langsung dari pabrik</a> untuk melihat jangkauan distribusi nasional kami.</p>

<ol>
    <li><strong>Konsultasi Kuota Bingkisan &amp; Pagu Anggaran:</strong> Hubungi tim B2B PT Wowin Purnomo Putera via WhatsApp untuk menginformasikan target jumlah kantong bingkisan, spesifikasi item yang diinginkan, serta jadwal pelaksanaan kegiatan.</li>
    <li><strong>Penerbitan Penawaran Harga Resmi (Quotation):</strong> Tim kami akan menyusun penawaran harga grosir pabrik terbaik berdasarkan volume karton beserta rincian spesifikasi produk dan dokumen legalitas pendukung.</li>
    <li><strong>Penjadwalan Produksi &amp; Pengemasan Karton:</strong> Pesanan partai besar Anda disiapkan langsung dari jalur produksi terbaru dengan pengemasan karton tebal yang rapi guna memudahkan proses <em>packing</em> oleh tim relawan atau gudang vendor.</li>
    <li><strong>Pengiriman Tepat Waktu &amp; Pencatatan Mitra VIP:</strong> Armada logistik kami mengirimkan pesanan langsung ke gudang pengemasan atau titik distribusi yang ditentukan, disertai pencatatan poin <em>reward</em> Mitra VIP bagi mitra vendor terdaftar.</li>
</ol>

<h2 id="faq-logistik-bantuan-sosial">Pertanyaan Umum (FAQ) Suplai Bantuan Pangan &amp; CSR</h2>

<h3>1. Berapa lama waktu persiapan pengiriman untuk pesanan skala ribuan botol atau pouch?</h3>
<p>Dengan kapasitas pabrik manufaktur skala nasional, PT Wowin Purnomo Putera memiliki ketersediaan stok siap kirim yang memadai. Untuk kuota ribuan hingga puluhan ribu unit, kami menyarankan koordinasi 3–7 hari kerja sebelum jadwal <em>packing</em> agar pengaturan armada kargo berjalan optimal.</p>

<h3>2. Kemasan mana yang paling tahan banting jika bingkisan harus dikirim ke daerah pelosok?</h3>
<p>Untuk pengiriman jarak jauh atau medan yang menantang, kami sangat merekomendasikan kemasan plastik fleksibel dan PET seperti <a href="/products/23">Kecap Manis Wowin Pouch 600g</a>, <a href="/products/11">Wowin Botol Plastik 625ml</a>, <a href="/products/48">Rajaku Botol 500ml</a>, <a href="/products/45">Jangkar Botol 500ml</a>, serta <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a> karena ringan dan anti-pecah.</p>

<h3>3. Apakah perusahaan vendor rekanan atau koperasi bisa mendapatkan faktur resmi untuk keperluan LPJ?</h3>
<p>Tentu saja. Setiap transaksi resmi bersama PT Wowin Purnomo Putera disertai faktur pembelian resmi, surat jalan pengiriman, serta lampiran dokumen BPOM RI MD dan sertifikat Halal BPJPH sesuai kebutuhan audit instansi maupun korporasi.</p>

<h2>Kesimpulan: Sukseskan Program Bantuan Pangan &amp; CSR Bersama Produsen Tangan Pertama</h2>

<p>Keberhasilan sebuah program penyaluran bantuan sosial maupun CSR perusahaan diukur dari ketepatan sasaran, efisiensi anggaran, serta kualitas barang yang diterima oleh masyarakat. Mempercayakan penyediaan paket sembako bumbu dapur untuk pengadaan bansos murah kepada PT Wowin Purnomo Putera memastikan setiap kantong bingkisan berisi produk kecap manis, saos sambal, dan cuka makan berkualitas tinggi dengan harga langsung dari pabrik produsen resmi.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Menyusun Penawaran Harga Pabrik untuk Program CSR &amp; Bantuan Pangan?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kuota kebutuhan bingkisan instansi, yayasan, atau tender vendor Anda bersama tim B2B PT Wowin Purnomo Putera untuk mendapatkan harga tangan pertama dan jadwal pengiriman prioritas.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20B2B%20Wowin%20Food%2C%20saya%20ingin%20konsultasi%20Paket%20Sembako%20Bumbu%20Dapur%20untuk%20Pengadaan%20Bansos%20Murah." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp B2B: 0851-4770-4793</a>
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
