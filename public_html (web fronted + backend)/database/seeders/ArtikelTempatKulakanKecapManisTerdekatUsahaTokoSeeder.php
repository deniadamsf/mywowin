<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelTempatKulakanKecapManisTerdekatUsahaTokoSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Tempat Kulakan Kecap Manis Terdekat untuk Usaha Toko';
        $slug = 'tempat-kulakan-kecap-manis-terdekat-untuk-usaha-toko';

        $coverPath = 'foto_artikel/cover-tempat-kulakan-kecap-manis-terdekat-usaha-toko.jpg';
        $bodyImage1 = 'foto_artikel/varian-kulakan-kecap-manis-wowin-rajaku-jangkar-toko.jpg';
        $bodyImage2 = 'foto_artikel/aktivitas-usaha-toko-kulakan-kecap-manis-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Mengelola bisnis warung kelontong, minimarket mandiri, maupun keagenan bahan pokok di tingkat daerah menuntut kejelian dalam memilih komoditas yang memiliki perputaran penjualan harian paling cepat. Di antara berbagai kebutuhan dapur rumah tangga dan pedagang makanan, produk penyedap berbahan dasar kedelai hitam menempati urutan teratas sebagai barang wajib yang selalu dicari pembeli setiap hari. Oleh karena itu, bermitra dengan tempat kulakan kecap manis terdekat untuk usaha toko yang terhubung langsung dengan jaringan distribusi pabrik resmi merupakan langkah strategis agar stok barang di etalase selalu terjaga dan memberikan margin keuntungan yang optimal.</p>

<p>Sebagai perusahaan manufaktur pangan nasional yang telah beroperasi sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) menghadirkan jaringan distribusi terintegrasi yang siap melayani pengiriman ke berbagai wilayah kota dan kabupaten di Indonesia. Melalui dukungan depo logistik regional, armada pengiriman terjadwal, serta layanan pemesanan B2B digital, setiap pemilik warung dan agen grosir kini dapat mengakses pasokan produk resmi tangan pertama secara cepat layaknya memiliki gudang pabrik di dekat lokasi bisnis sendiri.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pengadaan Ritel &amp; Grosir:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#pentingnya-akses-suplai-resmi" style="color: #b45309; text-decoration: none;">Mengapa Pemilik Warung &amp; Agen Membutuhkan Jalur Distribusi Resmi?</a></li>
        <li><a href="#enam-keunggulan-pabrik-wowin" style="color: #b45309; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera sebagai Produsen Tangan Pertama</a></li>
        <li><a href="#rekomendasi-lini-produk-laris" style="color: #b45309; text-decoration: none;">Pilihan Produk di Tempat Kulakan Kecap Manis Terdekat untuk Usaha Toko</a></li>
        <li><a href="#tabel-komparasi-varian-kemasan" style="color: #b45309; text-decoration: none;">Tabel Komparasi Varian Kemasan &amp; Segmen Pelanggan Ritel</a></li>
        <li><a href="#simulasi-margin-dan-perputaran-modal" style="color: #b45309; text-decoration: none;">Simulasi Margin Penjualan Kembali &amp; Keuntungan Poin Mitra VIP</a></li>
        <li><a href="#cara-pemesanan-dan-pengiriman-daerah" style="color: #b45309; text-decoration: none;">Langkah Mudah Memesan Stok Grosir ke Lokasi Anda</a></li>
        <li><a href="#faq-pengadaan-kecap-grosir" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Kemitraan Distribusi</a></li>
    </ul>
</div>

<h2 id="pentingnya-akses-suplai-resmi">Mengapa Pemilik Warung &amp; Agen Membutuhkan Jalur Distribusi Resmi?</h2>

<p>Banyak pedagang ritel pemula masih mengandalkan pembelian stok secara eceran dari tengkulak berlapis yang mengakibatkan harga modal (HPP) menjadi terlalu tinggi. Selain menggerus persentase laba bersih pada setiap botol atau <em>pouch</em> yang terjual, ketergantungan pada perantara tidak resmi sering kali membuat pedagang kesulitan mendapatkan pasokan rutin ketika permintaan pasar sedang melonjak menjelang akhir pekan atau musim perayaan.</p>

<p>Ketika Anda menjadikan jaringan resmi PT Wowin Purnomo Putera sebagai tempat kulakan kecap manis terdekat untuk usaha toko, kendala rantai pasok tersebut dapat teratasi secara menyeluruh. Sistem distribusi kami memastikan ketersediaan barang langsung dari lini produksi pabrik dengan jadwal pengantaran yang terukur, kualitas segel kemasan yang terjamin utuh, serta masa kedaluwarsa (<em>expired date</em>) yang panjang sehingga sangat aman bagi perputaran modal kerja Anda.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="enam-keunggulan-pabrik-wowin">6 Keunggulan PT Wowin Purnomo Putera sebagai Produsen Tangan Pertama</h2>

<p>Memilih produk yang tepat untuk dipajang di rak etalase menentukan seberapa cepat barang tersebut berpindah ke tangan konsumen. Berikut adalah enam keunggulan utama yang menjadikan produk manufaktur PT Wowin Purnomo Putera sangat diminati oleh pembeli rumah tangga maupun pelaku kuliner di seluruh Nusantara:</p>

<ol>
    <li><strong>Pengalaman Manufaktur Sejak Tahun 1997:</strong> Berdiri lebih dari dua setengah dekade di Trenggalek, Jawa Timur, PT Wowin Purnomo Putera memiliki fasilitas pabrik berskala besar dengan standar kendali mutu ketat yang telah dipercaya oleh ribuan pedagang grosir di Indonesia.</li>
    <li><strong>Inovasi Pelopor Garam Himalaya yang Kaya Mineral:</strong> Lini unggulan Wowin merupakan pelopor penggunaan garam merah muda Himalaya (<em>Pink Himalayan Salt</em>) yang menghasilkan cita rasa gurih alami nan lembut, menjadikannya daya tarik utama bagi pelanggan yang mengutamakan gaya hidup sehat.</li>
    <li><strong>Perpaduan Ekstrak Kedelai Hitam Pilihan dan Gula Merah Asli:</strong> Proses karamelisasi alami dari kedelai hitam berkualitas tinggi dan gula kelapa murni menghasilkan tekstur kental, warna hitam pekat berkilau, serta aroma harum yang langsung menggugah selera.</li>
    <li><strong>Proses Pengolahan Higienis Berstandar CPPOB Modern:</strong> Diproduksi melalui tahapan penyaringan berlapis dan pasteurisasi modern menggunakan peralatan <em>food-grade</em> tertutup, sehingga mutu dan kebersihannya terjamin untuk dikonsumsi setiap hari oleh seluruh anggota keluarga.</li>
    <li><strong>Struktur Harga Pabrik &amp; Ekosistem Poin Reward Mitra VIP:</strong> Pembelian dalam satuan karton maupun jerigen memberikan selisih harga jual kembali yang sangat menguntungkan, ditambah perolehan poin loyalitas di portal Mitra VIP yang dapat ditukarkan dengan berbagai <em>reward</em> menarik.</li>
    <li><strong>Legalitas Resmi BPOM RI dan Sertifikasi Halal:</strong> Seluruh produk telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta mengantongi sertifikat Halal dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>, sehingga meningkatkan kepercayaan konsumen saat berbelanja di tempat Anda.</li>
</ol>

<h2 id="rekomendasi-lini-produk-laris">Pilihan Produk di Tempat Kulakan Kecap Manis Terdekat untuk Usaha Toko</h2>

<p>Setiap kawasan pemukiman maupun pasar tradisional memiliki profil pembeli yang beragam—mulai dari ibu rumah tangga yang membutuhkan kemasan praktis hingga pedagang warung makan yang mencari ukuran ekonomis. Agar toko Anda mampu melayani seluruh segmen pasar tanpa ada pembeli yang pulang dengan tangan kosong, sediakan rangkaian produk resmi PT Wowin Purnomo Putera berikut:</p>

<h3>1. Lini Premium Wowin (Menggunakan Garam Himalaya)</h3>
<p>Sangat diminati oleh keluarga modern, pelanggan minimarket, serta katering karena menggunakan Garam Himalaya kaya mineral dan gula merah kelapa murni. Untuk pajangan rak ritel, sediakan <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a>, <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>, <a href="/products/23">Kecap Manis Wowin Pouch 600g</a>, serta <a href="/products/11">Kecap Manis Wowin Botol Plastik 625ml</a>. Sementara untuk melayani pelanggan rumah makan di sekitar lokasi Anda, lengkapi stok gudang dengan <a href="/products/26">Kecap Manis Wowin Jerigen 6,2 Kg</a> dan <a href="/products/24">Kecap Manis Wowin Jerigen 26 Kg</a>.</p>

<h3>2. Lini Ekstra Gurih Rajaku (22% Sari Ekstrak Kedelai Hitam)</h3>
<p>Memiliki kandungan 22% sari ekstrak kedelai hitam yang memberikan rasa <em>umami</em> kuat serta daya rekat bumbu yang tahan terhadap suhu pemasakan tinggi. Produk <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> dan <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a> merupakan barang wajib yang selalu dibeli secara berulang oleh pedagang nasi goreng, mie ayam, sate, dan ayam bakar yang berbelanja di agen Anda.</p>

<h3>3. Lini Ekonomis Jangkar (Perputaran Cepat Harga Bersahabat)</h3>
<p>Menawarkan warna cokelat kehitaman yang pekat dan rasa legit seimbang dengan harga yang sangat ramah di kantong. Kemasan <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a> menjadi primadona bagi pemilik warung nasi, angkringan, warteg, dan pedagang gorengan.</p>

<h3>4. Lini Pelengkap Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Selain komoditas kedelai hitam, Anda dapat sekaligus memesan <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a>, <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a>, serta <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a> dalam satu pengiriman terpadu agar pelanggan kuliner dapat berbelanja seluruh kebutuhan kondimen di tempat Anda.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-varian-kemasan">Tabel Komparasi Varian Kemasan &amp; Segmen Pelanggan Ritel</h2>

<p>Gunakan panduan tabel di bawah ini untuk menyusun komposisi pesanan karton dan jerigen yang paling pas dengan karakteristik pembeli di wilayah Anda:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Lini Merek Resmi</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Pajangan Rak Ritel</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Kemasan Grosir / Kuliner</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Target Konsumen &amp; Keunggulan Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Premium Wowin</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/16">Botol 192g</a>, <a href="/products/17">Botol 380g</a>, <a href="/products/23">Pouch 600g</a>, <a href="/products/11">Botol 625ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/26">Jerigen 6,2 Kg</a> &amp; <a href="/products/24">Jerigen 26 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Ibu rumah tangga, minimarket, &amp; restoran (Garam Himalaya kaya mineral &amp; gula merah asli).</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Ekstra Gurih Rajaku</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/48">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/47">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pedagang nasi goreng, mie ayam, sate, &amp; bakaran (22% sari ekstrak kedelai hitam).</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Ekonomis Jangkar</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/45">Botol Plastik 500ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/46">Jerigen 6,2 Kg</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Warung kelontong, warteg, angkringan, &amp; katering harian (pekat &amp; sangat ekonomis).</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Lini Cabe Tani &amp; Cuka</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/51">Cabe Tani 500ml</a> &amp; <a href="/products/42">Cuka 150ml</a></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><a href="/products/52">Jerigen 6,2 Kg</a> &amp; Karton Dus</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Penjual gorengan, bakso, mie pedas, &amp; kebutuhan dapur rumah tangga.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-margin-dan-perputaran-modal">Simulasi Margin Penjualan Kembali &amp; Keuntungan Poin Mitra VIP</h2>

<p>Mengandalkan tempat kulakan kecap manis terdekat untuk usaha toko dari jalur resmi PT Wowin Purnomo Putera memberikan dampak positif langsung terhadap arus kas harian Anda. Berikut adalah keuntungan finansial yang diperoleh pemilik warung maupun agen grosir:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Estimasi Keuntungan Agen &amp; Warung Sembako:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Margin Penjualan Ritel &amp; Sub-Grosir 15%–25%:</strong> Harga tebus per karton dari jalur resmi pabrik memberikan ruang laba yang sehat, baik ketika dijual satuan ke konsumen rumah tangga maupun dijual per lusin ke warung-warung tetangga.</li>
        <li><strong>Perputaran Stok Cepat (Fast-Moving):</strong> Karena kecap dan saos merupakan bumbu dasar yang habis pakai setiap minggu, modal kerja tidak mengendap lama di rak dan langsung berputar menjadi kas tunai.</li>
        <li><strong>Bonus Loyalitas melalui Poin Mitra VIP:</strong> Setiap transaksi resmi yang tercatat di akun Mitra VIP mengakumulasikan poin yang dapat ditukar dengan berbagai hadiah menarik, menambah total profit tahunan Anda.</li>
        <li><strong>Daya Tarik Pelanggan Tetap:</strong> Ketersediaan kemasan lengkap mulai dari botol kaca 192g/380g, botol 500ml, pouch 600g, hingga jerigen 6,2 kg menjadikan tempat Anda rujukan belanja utama bagi warga dan pedagang makanan sekitar.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="cara-pemesanan-dan-pengiriman-daerah">Langkah Mudah Memesan Stok Grosir ke Lokasi Anda</h2>

<p>Untuk memulai pengadaan stok dengan harga pabrik, Anda tidak perlu menempuh perjalanan jauh. Anda juga dapat menyimak informasi terkait <a href="/artikels/pusat-kulakan-sembako-online-murah-langsung-dari-pabrik">pusat kulakan sembako online murah langsung dari pabrik</a> serta panduan <a href="/artikels/paket-bumbu-dapur-lengkap-untuk-kemitraan-usaha-kuliner">paket bumbu dapur lengkap untuk kemitraan usaha kuliner</a> guna memperluas cakupan pelanggan B2B di daerah Anda.</p>

<ol>
    <li><strong>Pilih Kombinasi Produk di Katalog Resmi:</strong> Tentukan varian kemasan yang paling dibutuhkan oleh pelanggan Anda, baik lini Wowin Garam Himalaya, Rajaku 22% sari kedelai, maupun Jangkar.</li>
    <li><strong>Hubungi Admin Distribusi via WhatsApp:</strong> Konsultasikan jumlah karton atau jerigen yang ingin dipesan untuk mendapatkan rincian harga grosir terbaru beserta jadwal rute pengiriman ke kecamatan atau kota Anda.</li>
    <li><strong>Aktivasi Keanggotaan Mitra VIP:</strong> Pastikan data keagenan Anda terdaftar di sistem Mitra VIP PT Wowin Purnomo Putera agar setiap pembelian tercatat dalam program poin <em>reward</em> resmi.</li>
    <li><strong>Penerimaan Barang &amp; Penataan Etalase:</strong> Tim logistik atau distributor wilayah terdekat akan mengantarkan pesanan dalam kondisi prima langsung ke depan pintu ruko atau warung Anda.</li>
</ol>

<h2 id="faq-pengadaan-kecap-grosir">Pertanyaan Umum (FAQ) Kemitraan Distribusi</h2>

<h3>1. Bagaimana cara mendapatkan pengiriman cepat ke lokasi ruko atau warung saya?</h3>
<p>PT Wowin Purnomo Putera memiliki jaringan distribusi resmi dan depo wilayah di berbagai kota. Cukup hubungi layanan WhatsApp B2B kami dan sebutkan alamat lengkap Anda agar tim kami menghubungkan pesanan Anda dengan jalur pengiriman terdekat.</p>

<h3>2. Apakah pembelian grosir bisa menggabungkan kemasan botol kecil, pouch, dan jerigen sekaligus?</h3>
<p>Sangat bisa. Anda bebas menyusun kombinasi pesanan seperti <a href="/products/16">Wowin Botol 192g</a>, <a href="/products/17">Botol 380g</a>, <a href="/products/23">Pouch 600g</a>, <a href="/products/48">Rajaku 500ml</a>, <a href="/products/45">Jangkar 500ml</a>, hingga <a href="/products/26">Jerigen 6,2 Kg</a> dalam satu nota pengiriman.</p>

<h3>3. Apakah produk PT Wowin Purnomo Putera aman disimpan di suhu ruang warung kelontong?</h3>
<p>Ya, seluruh kemasan botol kaca, botol plastik HDPE/PET, <em>pouch</em>, maupun jerigen telah melalui proses pengemasan higienis bersegel rapat yang tahan disimpan di suhu ruang toko selama terhindar dari paparan sinar matahari langsung.</p>

<h2>Kesimpulan: Maksimalkan Keuntungan Ritel Bersama Produsen Resmi</h2>

<p>Memilih tempat kulakan kecap manis terdekat untuk usaha toko yang terhubung langsung dengan pabrik produsen PT Wowin Purnomo Putera adalah kunci keberhasilan menjaga daya saing harga dan kesetiaan pembeli. Dengan dukungan produk berkualitas berbahan kedelai hitam pilihan, inovasi Garam Himalaya, sertifikasi resmi BPOM dan Halal, serta program Mitra VIP, bisnis ritel dan grosir Anda siap berkembang lebih pesat dan menguntungkan.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Pesan Stok Grosir Harga Pabrik ke Lokasi Anda?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim distribusi PT Wowin Purnomo Putera sekarang untuk informasi harga karton/jerigen, jadwal pengiriman terdekat, dan registrasi poin Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Distribusi%20Wowin%20Food%2C%20saya%20ingin%20informasi%20Tempat%20Kulakan%20Kecap%20Manis%20Terdekat%20untuk%20Usaha%20Toko%20dan%20pendaftaran%20Mitra%20VIP." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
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
