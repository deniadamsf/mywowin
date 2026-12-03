<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelSupplierSaosBantal600gPedagangKulinerSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Supplier Saos Bantal 600g Murah untuk Pedagang Kuliner';
        $slug = 'supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner';

        $coverPath = 'foto_artikel/cover-supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner.jpg';
        $bodyImage1 = 'foto_artikel/aplikasi-warung-bakso-mie-ayam-saos-bantal-600g-cabe-tani.jpg';
        $bodyImage2 = 'foto_artikel/usaha-gorengan-kuliner-saos-bantal-600g-cabe-tani-raja-tomat.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Bermitra langsung dengan supplier saos bantal 600g murah untuk pedagang kuliner dari pabrik resmi merupakan langkah paling jitu bagi pemilik warung bakso, penjual mie ayam, gerobak gorengan, kedai sosis bakar, hingga pengelola gerai ayam krispi dalam menekan biaya operasional harian. Di tengah ketatnya persaingan harga jual per porsi jajanan rakyat, ketersediaan kondimen cocolan yang kental, merah cerah menggoda, dan berharga miring menjadi penentu utama kelancaran arus kas usaha setiap hari.</p>

<p>Berbeda dari kemasan botol kaca maupun plastik tebal yang menyisakan biaya wadah cukup tinggi, kemasan plastik bantal (<em>pillow pack</em>) isi 600 gram dirancang khusus sebagai solusi isi ulang (<em>refill</em>) paling ekonomis bagi dapur usaha maupun gerobak keliling. Pemilik warung tinggal menggunting sudut kemasan untuk mengisi botol pencet di meja pelanggan atau menuangkannya ke plastik klip cocolan gorengan tanpa ada cairan saos yang tertinggal mubazir di dinding kemasan.</p>

<p>Sebagai produsen bumbu dan kondimen pangan nasional yang berdiri sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) menghadirkan layanan pasokan tangan pertama berstandar Cara Produksi Pangan Olahan yang Baik (CPPOB). Seluruh lini <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> serta <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> dan bersertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pasokan Saos Bantal &amp; Efisiensi HPP Gerobak:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#keuntungan-saos-bantal-dibanding-curah" style="color: #b45309; text-decoration: none;">Mengapa Pedagang Wajib Memilih Saos Bantal Berizin BPOM Ketimbang Saos Curah Kiloan?</a></li>
        <li><a href="#keunggulan-pabrik-saos-bantal-wowin" style="color: #b45309; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera dalam Pengadaan Kondimen UMKM</a></li>
        <li><a href="#varian-saos-bantal-dan-pelengkap-kuliner" style="color: #b45309; text-decoration: none;">Pilihan Varian Saos Bantal 600g &amp; Pasangan Bumbu Resmi Wowin Food</a></li>
        <li><a href="#tabel-komparasi-saos-bantal-vs-curah" style="color: #b45309; text-decoration: none;">Tabel Perbandingan Kualitas: Saos Bantal Cabe Tani &amp; Raja Tomat vs Saos Curah Pasar</a></li>
        <li><a href="#simulasi-penghematan-hpp-gerobak-kuliner" style="color: #b45309; text-decoration: none;">Simulasi Penghematan Modal Harian Warung Bakso, Gorengan, &amp; Sosis Bakar</a></li>
        <li><a href="#prosedur-order-dos-dan-mitra-vip" style="color: #b45309; text-decoration: none;">Cara Pesan Partai Ball/Dos Langsung Pabrik &amp; Keuntungan Mitra VIP</a></li>
        <li><a href="#faq-saos-bantal-600g-kuliner" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Stok, Pengiriman, &amp; Ketahanan Saos Bantal</a></li>
    </ul>
</div>

<h2 id="keuntungan-saos-bantal-dibanding-curah">Mengapa Pedagang Wajib Memilih Saos Bantal Berizin BPOM Ketimbang Saos Curah Kiloan?</h2>

<p>Sebagian pedagang pemula kerap tergiur membeli saos plastik kiloan tanpa merek di pasar karena harganya tampak lebih rendah di awal. Padahal, produk curah tak berizin sering kali terlalu encer sehingga pemakaian jauh lebih boros, cepat mengendap memisahkan air dan tepungnya di dalam botol pencet, berbau asam menyengat, serta berisiko memakai pewarna tekstil berbahaya yang memicu keluhan gatal di tenggorokan pembeli.</p>

<p>Menggandeng supplier saos bantal 600g murah yang berasal langsung dari fasilitas produksi PT Wowin Purnomo Putera memberi kepastian keamanan pangan tanpa membuat biaya produksi membengkak. Dengan harga acuan katalog ritel yang sangat hemat (Rp5.999/ball) serta potongan harga grosir per karton, pedagang tetap menjaga kualitas warna merah cerah segar dan tekstur kental mantap yang membuat pembeli nyaman mengonsumsi hidangan bersama keluarga.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-pabrik-saos-bantal-wowin">6 Keunggulan PT Wowin sebagai Supplier Saos Bantal 600g Murah untuk Pedagang Kuliner</h2>

<p>Diformulasikan melalui pengawasan mutu laboratorium pangan yang ketat di Trenggalek, lini saos kemasan bantal 600 gram dari PT Wowin Purnomo Putera menghadirkan enam keunggulan nyata bagi pelaku usaha kuliner kaki lima hingga katering skala besar:</p>

<ol>
    <li><strong>Tekstur Kental Stabil Anti-Sineresis:</strong> Melalui proses pemasakan dan homogenisasi modern, cairan saos tidak mudah terpisah dari padatan meski disimpan di dekat area kompor gerobak yang hangat, sehingga tetap melekat sempurna saat disiramkan di atas gorengan maupun bakso.</li>
    <li><strong>Perpaduan Cabai Asli, Bawang Putih Alami, &amp; Tomat Pilihan:</strong> Saos Sambal Cabe Tani memadukan cabai merah pilihan dengan aroma bawang putih gurih yang menggugah selera, sementara Saos Raja Tomat menghadirkan keseimbangan asam-manis tomat segar yang lembut di lidah.</li>
    <li><strong>Kemasan Plastik Bantal Tebal Kedap Udara &amp; Anti-Bocor:</strong> Disegel dengan sistem press panas bermotif gerigi atas-bawah yang kuat, membuat kemasan ball 600g aman ditumpuk dalam dus pengiriman jarak jauh maupun disimpan di kolong gerobak tanpa mudah sobek.</li>
    <li><strong>Efisiensi Takaran Tuang Tanpa Sisa Terbuang:</strong> Saat mengisi ulang botol pencet meja atau panci racikan saus cocolan, plastik bantal fleksibel dapat diperas habis hingga tetes terakhir sehingga tidak ada bahan baku yang terbuang percuma.</li>
    <li><strong>Legalitas Lengkap BPOM RI MD &amp; Sertifikasi Halal BPJPH:</strong> Nomor izin edar resmi (MD 256313010284 untuk Cabe Tani Ball 600g serta MD 256513011284 untuk Raja Tomat Ball 600g), logo Halal Indonesia, kode QR, dan tanggal kedaluwarsa tercetak rapi pada permukaan kemasan.</li>
    <li><strong>Harga Tangan Pertama Pabrik &amp; Poin Loyalitas Mitra VIP:</strong> Pengambilan dalam jumlah karton langsung dari jaringan pabrik maupun cabang resmi memotong rantai perantara sekaligus mengumpulkan poin hadiah Mitra VIP untuk kelancaran bisnis Anda.</li>
</ol>

<h2 id="varian-saos-bantal-dan-pelengkap-kuliner">Pilihan Varian Saos Bantal 600g &amp; Pasangan Bumbu Resmi Wowin Food</h2>

<p>Dengan menggandeng satu supplier saos bantal 600g yang memiliki portofolio kondimen lengkap, pedagang kuliner maupun agen sembako dapat memenuhi seluruh selera pembeli dalam satu faktur pengiriman:</p>

<h3>1. Saos Sambal Cabe Tani Ball 600 gr &amp; Paket Grosir Dos</h3>
<p>Dikemas dalam plastik oranye cerah yang sangat praktis bagi gerobak bakso, mie ayam pedas, cilok, pentol, cireng, siomay, dan kedai ayam goreng tepung. Anda dapat memesan kemasan satuan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> maupun partai karton grosir melalui <a href="/products/41">Saos Cabe Tani Dos</a>, serta melengkapinya dengan tampilan meja saji <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> atau ukuran dapur besar <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a>.</p>

<h3>2. Saos Raja Tomat Ball 600 gr &amp; Paket Grosir Dus</h3>
<p>Hadir dalam balutan kemasan bantal hijau cerah berisi saos tomat merah kental yang disukai anak-anak hingga orang dewasa sebagai cocolan sosis bakar, nugget, kentang goreng, burger ekonomis, dan bahan racikan kuah mie pangsit atau tumisan saus asam manis. Tersedia pada varian <a href="/products/36">Saos Raja Tomat Ball 600 gr</a>, grosir dus <a href="/products/53">Saos Raja Tomat Dus</a>, botol meja <a href="/products/37">Saos Raja Tomat Botol 500 ml</a>, dan <a href="/products/39">Raja Tomat Jirigen 5,2 Kg</a>.</p>

<h3>3. Sinergi Kondimen Satu Pintu: Cuka Makan &amp; Kecap Kedelai Hitam</h3>
<p>Sebagian besar pedagang bakso, mie ayam, maupun gorengan membutuhkan cuka meja dan kecap manis sekaligus dalam setiap jadwal kulakan. Tambahkan <a href="/products/35">Cuka Makan Rajaku 150 ml</a> bertutup tetes presisi bersama kecap tahan api wajan tinggi seperti <a href="/products/47">KM Jangkar Merah Botol 500 ml</a>, <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a>, <a href="/products/26">Rajaku Premium Gold 500 ml</a>, dan botol kaca <a href="/products/52">Kecap Manis Wowin 380 Gram</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-saos-bantal-vs-curah">Tabel Perbandingan Kualitas: Saos Bantal Cabe Tani &amp; Raja Tomat vs Saos Curah Pasar</h2>

<p>Sebagai pertimbangan objektif sebelum memilih supplier saos bantal 600g murah bagi operasional dapur usaha atau toko sembako Anda, perhatikan tabel perbandingan mutu berikut ini:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Parameter Uji Kuliner</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Saos Bantal Cabe Tani &amp; Raja Tomat (PT Wowin)</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Saos Curah Kiloan Tanpa Merek</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Keamanan Bahan &amp; Pewarna</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Teruji BPOM RI MD &amp; Halal BPJPH, memakai pewarna pangan resmi yang aman.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tidak berizin edar dan rentan memakai zat pewarna tekstil berbahaya.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kekentalan &amp; Daya Cocol</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kental stabil tidak mudah mencair, menempel sempurna pada gorengan &amp; mie.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Encer berair sehingga cepat merembes membasahi plastik bungkus maupun gorengan.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Profil Rasa &amp; Aroma</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pedas gurih bawang atau asam-manis tomat segar yang bersih di tenggorokan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Asam tajam menusuk dengan sisa rasa getir pahit yang bikin serik.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Efisiensi Pemakaian Harian</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Lebih irit takaran karena cita rasa cepat terasa pada sedikit tuangan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Boros pemakaian karena encer dan rasa kurang nendang di lidah pembeli.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kebersihan Kemasan Refill</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Plastik 600g bersegel gerigi rapat pabrik, higienis hingga siap dituang.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kantong ikat karet tipis yang mudah bocor serta rawan debu pasar.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-penghematan-hpp-gerobak-kuliner">Simulasi Penghematan Modal Harian Warung Bakso, Gorengan, &amp; Sosis Bakar</h2>

<p>Mengelola biaya bahan pendamping secara disiplin merupakan cara termudah meningkatkan laba bersih tanpa harus menaikkan harga jual kepada konsumen. Perhatikan keuntungan finansial yang dirasakan pedagang kuliner ketika beralih mengambil stok partai ball maupun dos langsung dari PT Wowin Purnomo Putera:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Dampak Langsung Efisiensi Modal Usaha Kuliner &amp; Gerobak:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Biaya Modal Hanya Rp50 – Rp80 per Porsi:</strong> Dengan harga kemasan 600 gram di kisaran Rp5.999 per ball—dan jauh lebih hemat lagi lewat paket <a href="/products/41">Saos Cabe Tani Dos</a> serta <a href="/products/53">Saos Raja Tomat Dus</a>—takaran saos 8 gram untuk sepotong sosis bakar atau semangkuk bakso hanya menelan biaya puluhan rupiah.</li>
        <li><strong>Hemat Kemasan Isi Ulang hingga 18%:</strong> Membeli saos bantal 600g untuk mengisi ulang botol pencet meja memangkas biaya pembelian wadah plastik botol baru berulang kali setiap minggu.</li>
        <li><strong>Mendongkrak Penjualan Agen &amp; Warung Sembako:</strong> Bagi pemilik toko sembako, menyetok ball <a href="/products/40">Cabe Tani</a> dan <a href="/products/36">Raja Tomat</a> memastikan puluhan pedagang gorengan, cilok, dan bakso keliling di lingkungan sekitar berbelanja rutin di toko Anda.</li>
        <li><strong>Keuntungan Poin Loyalitas Mitra VIP:</strong> Setiap transaksi pengadaan rutin melalui jalur resmi My Wowin mengumpulkan poin hadiah Mitra VIP yang dapat dimanfaatkan kembali oleh pemilik usaha maupun agen toko.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="prosedur-order-dos-dan-mitra-vip">Cara Pesan Partai Ball/Dos Langsung Pabrik &amp; Keuntungan Mitra VIP</h2>

<p>Baik pedagang gerobak yang membutuhkan beberapa dos setiap pekan maupun agen grosir pasar yang menyetok dalam jumlah palet, proses pemesanan langsung di ekosistem PT Wowin Purnomo Putera dirancang sangat cepat dan transparan. Anda juga dapat membaca panduan lengkap kami pada artikel <a href="/artikels/produsen-saos-sambal-tomat-skala-besar-di-indonesia">produsen saos sambal tomat skala besar di Indonesia</a> serta trik racikan khusus pedagang camilan di artikel <a href="/artikels/supplier-saos-cabe-tani-murah-untuk-pedagang-gorengan">supplier Saos Cabe Tani murah untuk pedagang gorengan</a>:</p>

<ol>
    <li><strong>Konsultasi Daftar Harga Grosir Dos &amp; Ball via WhatsApp / Aplikasi:</strong> Hubungi tim B2B PT Wowin Purnomo Putera untuk memperoleh penawaran harga karton terbaru atau cek stok langsung lewat <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako termurah untuk belanja toko</a>.</li>
    <li><strong>Gabungkan Varian Pedas, Tomat, Cuka, &amp; Kecap (Mix Order):</strong> Dalam satu kali pengiriman, Anda bebas mengombinasikan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a>, <a href="/products/36">Saos Raja Tomat Ball 600 gr</a>, <a href="/products/35">Cuka Makan Rajaku 150 ml</a>, dan <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> sesuai kebutuhan usaha.</li>
    <li><strong>Pengiriman Terjadwal dari Pabrik atau Depo Wilayah Terdekat:</strong> Pesanan dikirim dalam kardus segel utuh dari batch produksi terbaru agar masa simpan stok tetap panjang.</li>
    <li><strong>Aktivasi Status Mitra VIP:</strong> Pastikan akun usaha Anda tercatat di program Mitra VIP agar setiap nota kulakan menghasilkan poin penghargaan loyalitas.</li>
</ol>

<h2 id="faq-saos-bantal-600g-kuliner">Pertanyaan Umum (FAQ) Stok, Pengiriman, &amp; Ketahanan Saos Bantal</h2>

<h3>1. Berapa isi per dos untuk pemesanan grosir Saos Cabe Tani dan Saos Raja Tomat kemasan bantal 600g?</h3>
<p>Tersedia opsi pembelian satuan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> / <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> maupun pembelian partai kartonan hemat pada SKU <a href="/products/41">Saos Cabe Tani Dos</a> dan <a href="/products/53">Saos Raja Tomat Dus</a>. Anda dapat menghubungi WhatsApp tim grosir kami guna mengecek rincian isi dus dan promo harga agen wilayah terbaru.</p>

<h3>2. Bagaimana cara menyimpan saos bantal 600g setelah ujung plastiknya digunting sebagian?</h3>
<p>Sangat disarankan menuangkan seluruh isi satu bantal 600 gram langsung ke dalam botol pencet (<em>squeeze bottle</em>) bersih bertutup rapat atau wadah kaca bertutup di meja gerobak agar terhindar dari debu, sekaligus menjaga aroma bawang putih serta cabai tetap segar hingga habis terpakai. Lihat pula panduan pelengkap meja warung bakso pada artikel <a href="/artikels/grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner">grosir cuka makan 150ml murah untuk agen toko &amp; kuliner</a>.</p>

<h3>3. Apakah saos kemasan bantal aman dikirim ke luar kota atau luar pulau lewat ekspedisi?</h3>
<p>Aman sekali. Kemasan plastik tebal bersegel press pabrik dikirim di dalam dus karton bergelombang yang kuat menahan guncangan selama pengiriman kargo antarkota dan antarpulau tanpa khawatir risiko pecah seperti kemasan beling.</p>

<h2>Kesimpulan: Maksimalkan Profit Usaha Kuliner dengan Saos Bantal Resmi Berkualitas</h2>

<p>Menjaga loyalitas penikmat kuliner gerobak maupun restoran berawal dari keberanian meninggalkan saos curah tak berizin dan beralih ke kondimen resmi yang terjamin kelezatan serta keamanannya. Menggandeng supplier saos bantal 600g murah untuk pedagang kuliner terpercaya dari pabrik PT Wowin Purnomo Putera memberi usaha Anda pasokan rutin Saos Cabe Tani serta Saos Raja Tomat berizin BPOM RI dan Halal BPJPH, tekstur kental hemat pemakaian, serta harga grosir tangan pertama langsung dari produsen.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Dapatkan Harga Pabrik Saos Bantal Cabe Tani &amp; Raja Tomat 600g?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim grosir PT Wowin Purnomo Putera sekarang untuk meminta daftar harga ball/dos terbaru bagi pedagang kuliner dan agen toko, sekaligus aktivasi akun Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20tanya%20harga%20grosir%20Saos%20Bantal%20600g%20Cabe%20Tani%20dan%20Raja%20Tomat%20untuk%20usaha%20kuliner." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk My Wowin</a>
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
